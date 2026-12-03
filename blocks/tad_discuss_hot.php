<?php
use XoopsModules\Tadtools\FooTable;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_discuss\Tools;

if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tad_discuss\Tools')) {
    require XOOPS_ROOT_PATH . '/modules/tad_discuss/preloads/autoloader.php';
}

//區塊主函式 (最熱門討論(tad_discuss_hot))
function tad_discuss_hot($options)
{
    global $xoopsDB;
    $limit    = (int) $options[0];
    $andLimit = ($limit > 0) ? "LIMIT 0, {$limit}" : '';
    $block = [];
    $BoardIDs = Tools::readableBoardIDs();
    if (empty($BoardIDs)) {
        return $block;
    }
    $inBoardID = implode(',', $BoardIDs);
    $sql = 'SELECT a.*, b.* FROM `' . $xoopsDB->prefix('tad_discuss') . '` AS a LEFT JOIN `' . $xoopsDB->prefix('tad_discuss_board') . '` AS b ON a.`BoardID` = b.`BoardID` WHERE a.`ReDiscussID` = 0 AND a.`BoardID` IN (' . $inBoardID . ') ORDER BY a.`Counter` DESC ' . $andLimit;
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $i = 1;
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        //以下會產生這些變數： $DiscussID , $ReDiscussID , $uid , $DiscussTitle , $DiscussContent , $DiscussDate , $BoardID , $LastTime , $Counter
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        $renum = block_get_re_num($DiscussID);
        $renum = empty($renum) ? '0' : $renum;

        $uid_name = \XoopsUser::getUnameFromId($uid, 1);
        if (empty($uid_name)) {
            $uid_name = \XoopsUser::getUnameFromId($uid, 0);
        }

        //最後回應者
        $sql2 = 'SELECT `uid` FROM `' . $xoopsDB->prefix('tad_discuss') . '` WHERE `ReDiscussID` =? AND `DiscussDate` =?';
        $result2 = Utility::query($sql2, 'is', [$DiscussID, $LastTime]) or Utility::web_error($sql2);

        list($last_uid) = $xoopsDB->fetchRow($result2);
        if (empty($last_uid)) {
            $last_uid_name = $uid_name;
        } else {
            $last_uid_name = \XoopsUser::getUnameFromId($last_uid, 1);
            if (empty($last_uid_name)) {
                $last_uid_name = \XoopsUser::getUnameFromId($last_uid, 0);
            }
        }

        $LastTime = mb_substr($LastTime, 0, 16);
        $DiscussDate = mb_substr($DiscussDate, 0, 16);
        $class = $i % 2 ? 'odd' : 'even';

        $isPublic = Tools::isPublic($onlyTo, $uid, $BoardID);
        $onlyToName = Tools::getOnlyToName($onlyTo);
        $DiscussTitle = $isPublic ? htmlspecialchars((string) $DiscussTitle, ENT_QUOTES, 'UTF-8') : sprintf(_MB_TADDISCUS_ONLYTO, $onlyToName);

        $showDiscussTitle = Tools::smiley($DiscussTitle);

        $block['discuss'][$i]['class'] = $class;
        $block['discuss'][$i]['DiscussTitle'] = $DiscussTitle;
        $block['discuss'][$i]['showDiscussTitle'] = $showDiscussTitle;
        $block['discuss'][$i]['renum'] = $renum;
        $block['discuss'][$i]['DiscussID'] = $DiscussID;
        $block['discuss'][$i]['BoardID'] = $BoardID;
        $block['discuss'][$i]['DiscussDate'] = $DiscussDate;
        $block['discuss'][$i]['uid_name'] = $uid_name;
        $block['discuss'][$i]['LastTime'] = $LastTime;
        $block['discuss'][$i]['last_uid_name'] = $last_uid_name;
        $block['discuss'][$i]['isPublic'] = $isPublic;
        $block['discuss'][$i]['ShowBoardTitle'] = $BoardTitle;
        $block['discuss'][$i]['last_uid'] = $last_uid;
        $block['discuss'][$i]['uid'] = $uid;

        $i++;
    }

    $FooTable = new FooTable('#hot_discuss');
    $block['HotFooTableJS'] = $FooTable->render();

    return $block;
}

//區塊編輯函式
function tad_discuss_hot_edit($options)
{
    $form = "
    <ol class='my-form'>
        <li class='my-row'>
            <label class='my-label' for='tad_discuss_hot_opt0'>" . _MB_TADDISCUS_SHOW_DISCUSS_AMOUNT . "</label>
            <div class='my-content'>
                <input type='text' class='my-input' name='options[0]' id='tad_discuss_hot_opt0' value='{$options[0]}' size=6>
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label' for='tad_discuss_hot_opt1'>" . _MB_TADDISCUS_WITHIN_DAYS_DISCUSS . "</label>
            <div class='my-content'>
                <input type='text' class='my-input' name='options[1]' id='tad_discuss_hot_opt1' value='{$options[1]}' size=6>
            </div>
        </li>
    </ol>";

    return $form;
}

//取得回覆數量
if (!function_exists('block_get_re_num')) {
    function block_get_re_num($DiscussID = '')
    {
        global $xoopsDB;
        if (empty($DiscussID)) {
            return 0;
        }

        $sql = 'SELECT COUNT(*) FROM `' . $xoopsDB->prefix('tad_discuss') . '` WHERE `ReDiscussID`=?';
        $result = Utility::query($sql, 'i', [$DiscussID]) or Utility::web_error($sql, __FILE__, __LINE__);

        list($counter) = $xoopsDB->fetchRow($result);

        return $counter;
    }
}
