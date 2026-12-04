<?php
use XoopsModules\Tadtools\MColorPicker;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_discuss\Tools;

if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tad_discuss\Tools')) {
    require XOOPS_ROOT_PATH . '/modules/tad_discuss/preloads/autoloader.php';
}

//區塊主函式 (會產生一個即時留言簿區塊)
function tad_discuss_cbox($options)
{
    global $xoopsUser, $xoopsDB;
    //取得本模組編號
    $moduleHandler = xoops_getHandler('module');
    $xoopsModule = $moduleHandler->getByDirname('tad_discuss');
    $module_id = $xoopsModule->mid();

    //取得目前使用者的群組編號
    $uid = $xoopsUser ? $xoopsUser->uid() : 0;
    $groups = $xoopsUser ? $xoopsUser->getGroups() : [XOOPS_GROUP_ANONYMOUS];

    $block['now_uid'] = $uid;
    $block['BoardID'] = $DefBoardID = $options[0];
    $block['apply_rule'] = $apply_rule = $options[5];

    if ($apply_rule) {
        $http = 'http://';
        if (!empty($_SERVER['HTTPS'])) {
            $http = ('on' === $_SERVER['HTTPS']) ? 'https://' : 'http://';
        }
        $url = $http . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $all_rule = get_rule();
        foreach ($all_rule as $toBoardID => $patten_arr) {
            foreach ($patten_arr as $patten) {
                $patten_arr = explode('?', $patten);

                // 規則是管理員輸入的字串，當正規式用前要跳脫；沒有 ? 的規則沒有參數可比對
                if (!isset($patten_arr[1])) {
                    continue;
                }
                $param = preg_quote($patten_arr[1], '/');
                if (mb_strpos($url, $patten_arr[0]) and (preg_match("/{$param}&/", $url) or preg_match("/{$param}$/", $url))) {
                    $block['BoardID'] = $DefBoardID = $toBoardID;
                    break 2;
                }
            }
        }
    }

    // 沒指定看板時只列可讀看板；checkRight(…, 0) 在核心不比對項目，任一看板可讀就會放行
    $BoardIDs = Tools::readableBoardIDs();
    $gpermHandler = xoops_getHandler('groupperm');
    if (empty($DefBoardID) ? empty($BoardIDs) : !$gpermHandler->checkRight('forum_read', $DefBoardID, $groups, $module_id)) {
        return;
    }

    $block['jquery_path'] = Utility::get_jquery();

    $form = '';
    if (empty($DefBoardID)) {
        $form = "<select class='form-control form-select' name='BoardID'  title='Select Board' onChange=\"window.open('" . XOOPS_URL . "/modules/tad_discuss/cbox.php?BoardID='+this.value,'discussCboxMain'); window.open('" . XOOPS_URL . "/modules/tad_discuss/post.php?BoardID='+this.value,'discussCboxForm');\">
            <option value=''>" . _MB_TADDISCUS_ALL_BOARD . '</option>';
        $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_discuss_board') . '` WHERE `BoardEnable`=? ORDER BY `BoardSort`';
        $result = Utility::query($sql, 's', ['1']) or Utility::web_error($sql, __FILE__, __LINE__);

        while (false !== ($all = $xoopsDB->fetchArray($result))) {
            foreach ($all as $k => $v) {
                $$k = $v;
            }

            if (!in_array((int) $BoardID, $BoardIDs, true)) {
                continue;
            }
            $selected = ($DefBoardID == $BoardID) ? 'selected' : '';
            $BoardTitle = htmlspecialchars((string) $BoardTitle, ENT_QUOTES, 'UTF-8');
            $form .= "
            <option value='{$BoardID}' $selected>{$BoardTitle}</option>
            ";
        }

        $form .= '</select>';
    } else {
        $sql = 'SELECT `BoardID`, `BoardTitle` FROM `' . $xoopsDB->prefix('tad_discuss_board') . '` WHERE `BoardID` = ?';
        $result = Utility::query($sql, 'i', [$DefBoardID]) or Utility::web_error($sql, __FILE__, __LINE__);

        list($BoardID, $BoardTitle) = $xoopsDB->fetchRow($result);
        $BoardTitle = htmlspecialchars((string) $BoardTitle, ENT_QUOTES, 'UTF-8');
        $form .= "
            <h3><a href='" . XOOPS_URL . "/modules/tad_discuss/discuss.php?BoardID={$BoardID}'>{$BoardTitle}</a></h3>
            ";
    }

    $block['SelectBoard'] = $form;
    $block['height'] = (int) $options[1];
    $block['border_color'] = urlencode($options[2]);
    $block['bg_color'] = urlencode($options[3]);
    $block['font_color'] = urlencode($options[4]);

    $setupRule = str_replace(XOOPS_URL, '', 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    $setupRule = str_replace('/modules/', '', $setupRule);
    // 來自網址，放進 iframe src 前先編碼，避免跳出屬性
    $block['setupRule'] = urlencode($setupRule);

    return $block;
}

//區塊編輯函式
function tad_discuss_cbox_edit($options)
{
    global $xoopsDB;

    $MColorPicker = new MColorPicker('.color-picker');
    $MColorPicker->render('bootstrap');

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_discuss_board') . '` WHERE `BoardEnable`=? ORDER BY `BoardSort`';
    $result = Utility::query($sql, 's', ['1']) or Utility::web_error($sql, __FILE__, __LINE__);

    $opt = '';
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        $selected = ($options[0] == $BoardID) ? 'selected' : '';
        $BoardTitle = htmlspecialchars((string) $BoardTitle, ENT_QUOTES, 'UTF-8');
        $opt .= "
        <option value='{$BoardID}' $selected>{$BoardTitle}</option>
        ";
    }

    $options5_1 = '1' == $options[5] ? 'checked' : '';
    $options5_0 = '0' == $options[5] ? 'checked' : '';

    $form = "
    <style>
    .color-picker {
        width: 80%;
        display: inline-block;
    }
    </style>
    <ol class='my-form'>
        <li class='my-row'>
            <label class='my-label' for='tad_discuss_cbox_opt0'>" . _MB_TADDISCUS_SELECT_BOARD . "</label>
            <div class='my-content'>
                <select name='options[0]' id='tad_discuss_cbox_opt0' class='my-input'>
                    <option value='0'>" . _MB_TADDISCUS_ALL_BOARD . "</option>
                    $opt
                </select>
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label' for='tad_discuss_cbox_opt1'>" . _MB_TADDISCUS_HEIGHT . "</label>
            <div class='my-content'>
                <input type='text' class='my-input' name='options[1]' id='tad_discuss_cbox_opt1' value='{$options[1]}' size=6>px
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label' for='tad_discuss_cbox_opt2'>" . _MB_TADDISCUS_BORDER_COLOR . "</label>
            <div class='my-content'>
                <div class='input-group'>
                    <input type='text' class='my-input color-picker' data-hex='true' name='options[2]' id='tad_discuss_cbox_opt2' value='{$options[2]}' size=8>
                </div>
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label' for='tad_discuss_cbox_opt3'>" . _MB_TADDISCUS_BG_COLOR . "</label>
            <div class='my-content'>
                <div class='input-group'>
                    <input type='text' class='my-input color-picker' data-hex='true' name='options[3]' id='tad_discuss_cbox_opt3' value='{$options[3]}' size=8>
                </div>
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label' for='tad_discuss_cbox_opt4'>" . _MB_TADDISCUS_FONT_COLOR . "</label>
            <div class='my-content'>
                <div class='input-group'>
                    <input type='text' class='my-input color-picker' data-hex='true' name='options[4]' id='tad_discuss_cbox_opt4' value='{$options[4]}' size=8>
                </div>
            </div>
        </li>
        <li class='my-row'>
            <fieldset class='border-0 p-0 m-0'>
            <legend class='my-label fs-6'><a href='" . XOOPS_URL . "/modules/tad_discuss/admin/cbox_setup.php' target='_blank' rel='noopener noreferrer'>" . _MB_TADDISCUS_APPLY_RULE . "<span class='visually-hidden'> (" . _MB_TADDISCUS_OPEN_NEW_WIN . ")</span></a></legend>
            <div class='my-content'>
                <label><input type='radio' name='options[5]' value='1' $options5_1>" . _YES . "</label>
                <label><input type='radio' name='options[5]' value='0' $options5_0>" . _NO . '</label>
            </div>
            </fieldset>
        </li>
    </ol>';

    return $form;
}

if (!function_exists('get_rule')) {
    function get_rule()
    {
        global $xoopsDB;

        $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_discuss_cbox_setup') . '`';
        $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        $all_content = [];
        while (false !== ($all = $xoopsDB->fetchArray($result))) {
            //以下會產生這些變數： $setupID , $setupName , $setupRule , $BoardID
            foreach ($all as $k => $v) {
                $$k = $v;
            }

            $all_content[$BoardID][] = addslashes($setupRule);
        }

        return $all_content;
    }
}
