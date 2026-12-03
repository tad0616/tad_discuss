<?php
use Xmf\Request;
use XoopsModules\Tadtools\CkEditor;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\TadUpFiles;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tadtools\Wcag;
use XoopsModules\Tad_discuss\Tools;
/*-----------引入檔案區--------------*/
require __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'tad_discuss_discuss.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';
$TadUpFiles = new TadUpFiles('tad_discuss');

/*-----------執行動作判斷區----------*/
$op          = Request::getString('op');
$BoardID     = Request::getInt('BoardID');
$DiscussID   = Request::getInt('DiscussID');
$ReDiscussID = Request::getInt('ReDiscussID');
$files_sn    = Request::getInt('files_sn');

switch ($op) {
    //新增資料
    case 'insert_tad_discuss':
        tad_discuss_post_check();
        $DiscussID = insert_tad_discuss();
        redirect_header("discuss.php?DiscussID={$DiscussID}&BoardID={$BoardID}", 0, _MD_TADDISCUS_SAVE_OK);
        break;

    //更新資料
    case 'update_tad_discuss':
        tad_discuss_post_check();
        update_tad_discuss($DiscussID);
        $ID = empty($ReDiscussID) ? $DiscussID : $ReDiscussID;
        header("location: {$_SERVER['PHP_SELF']}?DiscussID=$ID&BoardID=$BoardID");
        exit;

    //刪除資料
    case 'delete_tad_discuss':
        tad_discuss_post_check();
        delete_tad_discuss($DiscussID);
        header("location: {$_SERVER['PHP_SELF']}?BoardID=$BoardID");
        exit;

    //輸入表格
    case 'tad_discuss_form':
        tad_discuss_form($BoardID, $DiscussID, $ReDiscussID);
        break;

    //下載檔案
    case 'tufdl':
        if (!Tools::canReadFile($files_sn)) {
            redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
        }
        $TadUpFiles->add_file_counter($files_sn);
        exit;

    case 'unlock':
        tad_discuss_post_check();
        change_lock(false, $BoardID, $DiscussID);
        header("location: {$_SERVER['PHP_SELF']}?DiscussID=$DiscussID&BoardID=$BoardID");
        exit;

    case 'lock':
        tad_discuss_post_check();
        change_lock(true, $BoardID, $DiscussID);
        header("location: {$_SERVER['PHP_SELF']}?DiscussID=$DiscussID&BoardID=$BoardID");
        exit;

    //預設動作
    default:
        if (empty($DiscussID)) {
            list_tad_discuss($BoardID);
        } else {
            show_one_tad_discuss($DiscussID);
        }
        break;
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign('tad_discuss_adm', $tad_discuss_adm);
if ($xoopsUser) {
    $xoopsTpl->assign('now_uid', $xoopsUser->uid());
} else {
    $xoopsTpl->assign('now_uid', '--');
}

$xoTheme->addStylesheet('modules/tad_discuss/css/module.css');
// 鎖定／解鎖連結改以 POST＋token 送出
$xoopsTpl->assign('post_token', $GLOBALS['xoopsSecurity']->createToken());
$xoTheme->addScript('modules/tad_discuss/js/post_link.js');
require_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------function區--------------*/

//tad_discuss編輯表單
function tad_discuss_form($BoardID = '', $DefDiscussID = '', $DefReDiscussID = '', $dir = 'left', $mode = '')
{
    global $xoopsUser, $xoopsModuleConfig, $xoopsModule, $xoopsTpl, $TadUpFiles, $xoTheme, $tad_discuss_adm;

    if (empty($BoardID)) {
        return;
    }

    //取得本模組編號
    $module_id = $xoopsModule->mid();

    $uid    = $xoopsUser ? $xoopsUser->uid() : 0;
    $groups = $xoopsUser ? $xoopsUser->getGroups() : [XOOPS_GROUP_ANONYMOUS];

    $gpermHandler = xoops_getHandler('groupperm');

    // 回覆：原文要是主題、可讀、不是看不到的悄悄話；看板一律以原主題為準
    $RE = [];
    if (!empty($DefReDiscussID)) {
        $RE = get_tad_discuss($DefReDiscussID);
        if (empty($RE) || !empty($RE['ReDiscussID']) || !$gpermHandler->checkRight('forum_read', $RE['BoardID'], $groups, $module_id) || !Tools::isPublic($RE['onlyTo'], $RE['uid'], $RE['BoardID'])) {
            if ('return' === $mode) {
                return;
            }
            redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
        }
        $BoardID = (int) $RE['BoardID'];
    }

    if (!$gpermHandler->checkRight('forum_post', $BoardID, $groups, $module_id)) {
        if ('return' === $mode) {
            return;
        }

        header('location:index.php');
        exit;
    }

    //抓取預設值
    if (!empty($DefDiscussID)) {
        $DBV = get_tad_discuss($DefDiscussID);
        // 只能編輯自己（或管理員、看板管理員）的文章，且要對該文章所在看板有發表權限
        if (empty($DBV) || !isMine($DBV['uid'], $DBV['BoardID']) || !$gpermHandler->checkRight('forum_post', $DBV['BoardID'], $groups, $module_id)) {
            redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
        }
    } else {
        $DBV = [];
    }

    //設定「DiscussID」欄位預設值
    $DiscussID = (!isset($DBV['DiscussID'])) ? $DefDiscussID : $DBV['DiscussID'];

    //設定「ReDiscussID」欄位預設值
    $ReDiscussID = (!isset($DBV['ReDiscussID'])) ? $DefReDiscussID : $DBV['ReDiscussID'];

    //設定「uid」欄位預設值
    $uid = (!isset($DBV['uid'])) ? '' : $DBV['uid'];
    $uid = (is_object($xoopsUser) and empty($uid)) ? $xoopsUser->uid() : $uid;

    $publisher = (!isset($DBV['publisher'])) ? '' : $DBV['publisher'];

    //設定「DiscussTitle」欄位預設值
    $DiscussTitle = (!isset($DBV['DiscussTitle'])) ? '' : $DBV['DiscussTitle'];

    //設定「DiscussContent」欄位預設值
    $DiscussContent = (!isset($DBV['DiscussContent'])) ? '' : $DBV['DiscussContent'];

    //設定「DiscussDate」欄位預設值
    $DiscussDate = (!isset($DBV['DiscussDate'])) ? date('Y-m-d H:i:s') : $DBV['DiscussDate'];

    //設定「BoardID」欄位預設值
    $BoardID = (!isset($DBV['BoardID'])) ? $BoardID : $DBV['BoardID'];

    //設定「LastTime」欄位預設值
    $LastTime = (!isset($DBV['LastTime'])) ? date('Y-m-d H:i:s') : $DBV['LastTime'];

    //設定「Counter」欄位預設值
    $Counter = (!isset($DBV['Counter'])) ? '' : $DBV['Counter'];

    //設定「onlyTo」欄位預設值
    $onlyTo = (!isset($DBV['onlyTo'])) ? '' : $DBV['onlyTo'];

    $op = (empty($DiscussID)) ? 'insert_tad_discuss' : 'update_tad_discuss';
    //$op="replace_tad_discuss";

    $FormValidator = new FormValidator('#myForm', true);
    $FormValidator->render();

    $DiscussTitle = htmlspecialchars((string) $DiscussTitle, ENT_QUOTES, 'UTF-8');
    $RETitle      = htmlspecialchars((string) ($RE['DiscussTitle'] ?? ''), ENT_QUOTES, 'UTF-8');

    // 只有新主題或管理員編輯主題時可選看板（update_tad_discuss 也只讓管理員搬移）
    if (empty($ReDiscussID) && (empty($DefDiscussID) || $tad_discuss_adm)) {
        $board_option = "<select name='BoardID' class='form-control form-select'>" . get_tad_discuss_board_option($BoardID) . '</select>';
    } else {
        $board_option = "<input type='hidden' name='BoardID' value='{$BoardID}'>";
    }

    if (empty($DefReDiscussID)) {
        $DiscussTitle = "
        <div class='row' style='margin: 10px 0px;'>
            <div class='col-sm-3'>{$board_option}</div>
            <div class='col-sm-9'>
                <input type='text' name='DiscussTitle' value='{$DiscussTitle}' id='DiscussTitle' class='form-control validate[required]' placeholder='" . _MD_TADDISCUS_INPUT_TITLE . "' class=''>
            </div>
        </div>";
    } else {
        $DiscussTitle = "
        {$board_option}
        <input type='hidden' name='DiscussTitle' value='RE:{$RETitle}'>";
    }

    $Board = Tools::get_tad_discuss_board($BoardID);
    if (!$Board['BoardEnable']) {
        redirect_header('index.php', 3, _MD_TADDISCUS_BOARD_UNABLE);
    }

    //$BoardTitle=(empty($DefDiscussID) and empty($DefReDiscussID))?"<h1><a href='discuss.php?BoardID=$BoardID'>{$Board['BoardTitle']}</a></h1>":"";
    //die('$BoardID:'.$BoardID.',$DefDiscussID:'.$DefDiscussID.',$DefReDiscussID:'.$DefReDiscussID);
    if (!empty($BoardID) and empty($DefDiscussID) and empty($DefReDiscussID)) {
        $BoardTitle = get_board_title($BoardID);
    }

    $TadUpFiles->set_col('DiscussID', $DefDiscussID); //若 $show_list_del_file ==true 時一定要有
    $upform = $TadUpFiles->upform(true, 'upfile', 100, true);

    $checked = !empty($onlyTo) ? 'checked' : '';
    if ($DefReDiscussID) {
        $checked = !empty($RE['onlyTo']) ? 'checked' : '';
    }

    $ck = new CkEditor('tad_discuss', 'DiscussContent', $DiscussContent);
    // $ck->setToolbarSet('mySimple');
    $ck->setHeight(250);
    $editor = $ck->render();

    $xoTheme->addStylesheet('modules/tad_discuss/css/reset.css');

    $only_root = "
        <label class='checkbox-inline'>
            <input type='checkbox' name='only_root' value='1' $checked>" . _MD_TADDISCUS_ONLY_ROOT . '
        </label>';

    //加入Token安全機制
    $token = Utility::token_form('return');

    $DiscussContent = "
    $DiscussTitle
    <div style='margin: 10px 0px;'>
        {$editor}
    </div>
    <div class='row'>
        <div class='col-sm-12 text-right text-end'>
            {$only_root}
            <input type='hidden' name='OldBoardID' value='{$BoardID}'>
            <input type='hidden' name='DiscussID' value='{$DefDiscussID}'>
            <input type='hidden' name='ReDiscussID' value='{$ReDiscussID}'>
            <input type='hidden' name='uid' value='{$uid}'>
            <input type='hidden' name='op' value='{$op}'>
            {$token}
            <button type='submit' class='btn btn-primary'>" . _TAD_SAVE . "</button>
        </div>
    </div>
    {$upform}";

    $DiscussDate = date('Y-m-d H:i:s', xoops_getUserTimestamp(strtotime($DiscussDate)));

    if ('left' === $xoopsModuleConfig['display_mode']) {
        $dir   = 'left';
        $width = 100;
    } elseif ('top' === $xoopsModuleConfig['display_mode']) {
        $dir   = 'top';
        $width = 100;
    } elseif ('bottom' === $xoopsModuleConfig['display_mode']) {
        $dir   = 'bottom';
        $width = 100;
    } elseif ('mobile' === $xoopsModuleConfig['display_mode']) {
        $dir   = '';
        $width = 120;
    } elseif ('clean' === $xoopsModuleConfig['display_mode']) {
        $dir   = '';
        $width = 50;
    } elseif ('default' === $xoopsModuleConfig['display_mode']) {
        // 表單沒有迴圈計數 $i，改用呼叫端傳入的方向（show_one_tad_discuss 會依回覆數交錯）
        $dir   = in_array($dir, ['left', 'right'], true) ? $dir : 'right';
        $width = 100;
    } else {
        $dir   = '';
        $width = 100;
    }

    $all[0] = talk_bubble($BoardID, $DiscussID, $DiscussContent, $dir, $uid, $publisher, $DiscussDate, 'return', null, null, $width, $onlyTo);

    if ('return' === $mode) {
        return $all;
    }
    $xoopsTpl->assign('display_mode', $xoopsModuleConfig['display_mode']);
    $xoopsTpl->assign('op', 'tad_discuss_form');
    $xoopsTpl->assign('form_data', $all);
    $xoopsTpl->assign('uid', $uid);
}

//取得tad_discuss_board分類選單的選項（單層選單）
function get_tad_discuss_board_option($default_BoardID = '0')
{
    global $xoopsDB, $xoopsUser, $xoopsModule;

    //取得本模組編號
    $module_id = $xoopsModule->mid();

    //取得目前使用者的群組編號
    $groups       = $xoopsUser ? $xoopsUser->getGroups() : [XOOPS_GROUP_ANONYMOUS];
    $gpermHandler = xoops_getHandler('groupperm');
    $sql          = 'SELECT `BoardID`, `ofBoardID`, `BoardTitle` FROM `' . $xoopsDB->prefix('tad_discuss_board') . '` WHERE `BoardEnable`=\'1\' ORDER BY `BoardSort`';
    $result       = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $option = '';
    while (list($BoardID, $ofBoardID, $BoardTitle) = $xoopsDB->fetchRow($result)) {
        if (!$gpermHandler->checkRight('forum_post', $BoardID, $groups, $module_id)) {
            continue;
        }

        $selected = ($BoardID == $default_BoardID) ? 'selected' : '';
        // $option[$i]['selected']=$selected;
        // $option[$i]['BoardID']=$BoardID;
        // $option[$i]['ofBoardID']=$ofBoardID;
        // $option[$i]['BoardTitle']=$BoardTitle;
        $option .= "<option value='{$BoardID}' {$selected}>" . htmlspecialchars((string) $BoardTitle, ENT_QUOTES, 'UTF-8') . '</option>';
    }

    return $option;
}

//以流水號秀出某筆tad_discuss資料內容
function show_one_tad_discuss($DefDiscussID = '')
{
    global $xoopsDB, $xoopsModule, $xoopsUser, $xoopsModuleConfig, $xoopsTpl, $xoTheme;

    $myts = \MyTextSanitizer::getInstance();
    if (empty($DefDiscussID)) {
        return;
    }
    $DefDiscussID = (int) $DefDiscussID;
    $discuss      = get_tad_discuss($DefDiscussID);

    //取得本模組編號
    $module_id = $xoopsModule->mid();

    //取得目前使用者的群組編號
    $groups       = $xoopsUser ? $xoopsUser->getGroups() : [XOOPS_GROUP_ANONYMOUS];
    $gpermHandler = xoops_getHandler('groupperm');
    if (empty($discuss) || !$gpermHandler->checkRight('forum_read', $discuss['BoardID'], $groups, $module_id)) {
        header('location:index.php');
        exit;
    }

    if (0 != $discuss['ReDiscussID']) {
        header("location: {$_SERVER['PHP_SELF']}?DiscussID={$discuss['ReDiscussID']}&BoardID={$discuss['BoardID']}");
        exit;
    }

    // 停用的看板只有管理員可看；看不到的悄悄話主題連同回覆整串都不顯示（舊資料的回覆可能沒有 onlyTo）
    global $tad_discuss_adm;
    $Board = Tools::get_tad_discuss_board($discuss['BoardID']);
    if ((empty($Board) || ('1' != $Board['BoardEnable'] && !$tad_discuss_adm)) || !Tools::isPublic($discuss['onlyTo'], $discuss['uid'], $discuss['BoardID'])) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    add_tad_discuss_counter($DefDiscussID);

    $xoTheme->addStylesheet('modules/tad_discuss/css/reset.css');

    //高亮度語法
    Utility::prism();

    $SweetAlert = new SweetAlert2();
    $SweetAlert->setVar('method', 'post');
    $token = $GLOBALS['xoopsSecurity']->createToken();
    $SweetAlert->render("delete_tad_discuss_func", "discuss.php?op=delete_tad_discuss&ReDiscussID=$DefDiscussID&BoardID={$discuss['BoardID']}&XOOPS_TOKEN_REQUEST={$token}&DiscussID=", 'DiscussID');

    $sql = 'select * from ' . $xoopsDB->prefix('tad_discuss') . " where DiscussID='$DefDiscussID' or ReDiscussID='$DefDiscussID' order by ReDiscussID , DiscussDate";

    //Utility::getPageBar($原sql語法, 每頁顯示幾筆資料, 最多顯示幾個頁數選項);
    $PageBar = Utility::getPageBar($sql, $xoopsModuleConfig['show_bubble_amount'], 10);
    $bar     = $PageBar['bar'];
    $sql     = $PageBar['sql'];
    $total   = $PageBar['total'];

    if (empty($total)) {
        redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADDISCUS_THE_DISCUSS_EMPTY);
    }

    $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $discuss_data = [];
    $i            = 1;
    $first        = '';

    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        //以下會產生這些變數： $DiscussID , $ReDiscussID , $uid , $DiscussTitle , $DiscussContent , $DiscussDate , $BoardID , $LastTime , $Counter
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        if ('left' === $xoopsModuleConfig['display_mode']) {
            $dir   = 'left';
            $width = 100;
        } elseif ('top' === $xoopsModuleConfig['display_mode']) {
            $dir   = 'top';
            $width = 100;
        } elseif ('bottom' === $xoopsModuleConfig['display_mode']) {
            $dir   = 'bottom';
            $width = 100;
        } elseif ('mobile' === $xoopsModuleConfig['display_mode']) {
            $dir   = '';
            $width = 120;
        } elseif ('clean' === $xoopsModuleConfig['display_mode']) {
            $dir   = '';
            $width = 50;
        } elseif ('default' === $xoopsModuleConfig['display_mode']) {
            $dir   = $i % 2 ? 'left' : 'right';
            $width = 100;
        } else {
            $dir   = '';
            $width = 100;
        }

        if (empty($first)) {
            $first = $DiscussContent;
        }

        $DiscussContent = Tools::smiley($DiscussContent);

        //若無任何標籤則套用nl2br
        if (false === mb_strpos($DiscussContent, '<')) {
            $DiscussContent = $myts->displayTarea($DiscussContent, 0, 1, 1, 1, 1);
        } else {
            $DiscussContent = $myts->displayTarea($DiscussContent, 1, 0, 0, 1, 0);
        }
        $DiscussContent = Tools::purify($DiscussContent);

        $discuss_data[$i] = talk_bubble($discuss['BoardID'], $DiscussID, $DiscussContent, $dir, $uid, $publisher, $DiscussDate, 'return', $Good, $Bad, $width, $onlyTo);
        $i++;
    }

    $dir       = $i % 2 ? 'left' : 'right';
    $form_data = tad_discuss_form($discuss['BoardID'], '', $DefDiscussID, $dir, 'return');

    // 主題標題只處理一次；悄悄話判斷用主題本身的 onlyTo 與作者（不是迴圈最後一筆回覆）
    $discuss['DiscussTitle'] = $myts->htmlSpecialChars($discuss['DiscussTitle']);
    $discuss['DiscussTitle'] = Tools::smiley($discuss['DiscussTitle']);

    $onlyToName              = Tools::getOnlyToName($discuss['onlyTo']);
    $discuss['DiscussTitle'] = Tools::isPublic($discuss['onlyTo'], $discuss['uid'], $discuss['BoardID']) ? $discuss['DiscussTitle'] : sprintf(_MD_TADDISCUS_ONLYTO, $onlyToName);

    $xoopsTpl->assign('BoardID', $discuss['BoardID']);
    $xoopsTpl->assign('BoardTitle', $Board['BoardTitle']);
    $xoopsTpl->assign('DiscussTitle', $discuss['DiscussTitle']);
    $xoopsTpl->assign('display_mode', $xoopsModuleConfig['display_mode']);
    $xoopsTpl->assign('op', 'show_one_tad_discuss');
    $xoopsTpl->assign('discuss_data', $discuss_data);
    $xoopsTpl->assign('form_data', $form_data);
    $xoopsTpl->assign('bar', $bar);
    $xoopsTpl->assign('isPublic', Tools::isPublic($discuss['onlyTo'], $discuss['uid'], $discuss['BoardID']));
    $xoopsTpl->assign('onlyTo', $discuss['onlyTo']);
    $xoopsTpl->assign('ReDiscussID', $DefDiscussID);

    // 頁面標題與 meta 不要帶表情的 <img>（已跳脫過，去掉標籤即可）
    $title       = strip_tags($discuss['DiscussTitle']);
    $description = strip_tags($first);

    $fb_tag = "
      <meta property=\"og:title\" content=\"{$title}\">
      ";
    $xoopsTpl->assign('xoops_module_header', $fb_tag);
    $xoopsTpl->assign('xoops_pagetitle', $title);
    if (is_object($xoTheme)) {
        $xoTheme->addMeta('meta', 'keywords', $title);
    } else {
        $xoopsTpl->assign('xoops_meta_keywords', 'keywords', $title);
    }
}

//更新tad_discuss某一筆資料
function update_tad_discuss($DiscussID = '')
{
    global $xoopsDB, $TadUpFiles;
    $DiscussTitle   = (string) $_POST['DiscussTitle'];
    $DiscussContent = (string) $_POST['DiscussContent'];
    $DiscussContent = Wcag::amend($DiscussContent);

    $myip = Tools::getUserRealIP();

    if (chk_spam($DiscussTitle)) {
        redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADDISCUS_FOUND_SPAM);
    }

    if (chk_spam($DiscussContent)) {
        redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADDISCUS_FOUND_SPAM);
    }

    // 先確認可編輯此筆資料
    global $xoopsUser, $xoopsModule, $tad_discuss_adm;
    $Old = get_tad_discuss($DiscussID);
    if (empty($Old) || !$xoopsUser || !isMine($Old['uid'], $Old['BoardID'])) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    // 父主題以資料庫為準，不信任表單的 ReDiscussID
    $ReDiscussID = (int) $Old['ReDiscussID'];
    $Discuss     = get_tad_discuss($ReDiscussID);
    // 回覆不可換看板；主題搬移會連同別人的回覆一起搬，只限管理員
    $BoardID = (!empty($ReDiscussID) || !$tad_discuss_adm) ? (int) $Old['BoardID'] : (int) ($_POST['BoardID'] ?? 0);

    $onlyTo    = '';
    $only_root = (string) ($_POST['only_root'] ?? '');
    // 悄悄話主題底下的回覆一律私密
    if (!empty($ReDiscussID) && !empty($Discuss['onlyTo'])) {
        $only_root = '1';
    }
    if ('1' === $only_root and !empty($ReDiscussID)) {
        $onlyTo = $Discuss['uid'];
    } elseif ('1' === $only_root) {
        $memberHandler = xoops_getHandler('member');
        $adminusers    = $memberHandler->getUsersByGroup(1);
        $onlyTo        = implode(',', $adminusers);
    }

    $time = date('Y-m-d H:i:s');
    $gpermHandler = xoops_getHandler('groupperm');
    $Board = Tools::get_tad_discuss_board($BoardID);
    if (empty($Board) || '1' != $Board['BoardEnable'] || !$gpermHandler->checkRight('forum_post', $BoardID, $xoopsUser->getGroups(), $xoopsModule->mid())) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }
    $OldBoardID = (int) $Old['BoardID'];

    $anduid = onlyMineDiscuss($DiscussID);
    $sql    = 'UPDATE `' . $xoopsDB->prefix('tad_discuss') . '` SET
    `BoardID` = ? ,
    `DiscussTitle` = ? ,
    `DiscussContent` = ? ,
    `LastTime` = ?,
    `FromIP` = ?,
    `onlyTo` = ?
    WHERE `DiscussID`=? ' . $anduid;
    Utility::query($sql, 'isssssi', [$BoardID, $DiscussTitle, $DiscussContent, $time, $myip, $onlyTo, $DiscussID]) or Utility::web_error($sql, __FILE__, __LINE__);

    if ($OldBoardID != $BoardID) {
        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_discuss') . '` SET `BoardID` = ? WHERE `ReDiscussID` = ?';
        Utility::query($sql, 'ii', [$BoardID, $DiscussID]) or Utility::web_error($sql, __FILE__, __LINE__);

    }

    $TadUpFiles->set_col('DiscussID', $DiscussID);
    $TadUpFiles->upload_file('upfile', 1024, 120, null, '', true);

    return $DiscussID;
}

function change_lock($lock, $BoardID, $DiscussID)
{
    global $xoopsDB, $xoopsUser;

    // 訪客會被 onlyMineDiscuss() 判成 uid=0，可改動匯入的訪客文章
    if (!$xoopsUser) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    $anduid = onlyMineDiscuss($DiscussID);

    $onlyTo = '';

    if ($lock) {
        // 父主題以資料庫為準（樣板對主題本身也會傳 ReDiscussID=主題編號）
        $Old         = get_tad_discuss($DiscussID);
        $ReDiscussID = (int) ($Old['ReDiscussID'] ?? 0);
        $Discuss     = get_tad_discuss($ReDiscussID);
        $only_root   = (string) ($_POST['only_root'] ?? '');
        if ('1' === $only_root and !empty($ReDiscussID)) {
            $onlyTo = $Discuss['uid'];
        } elseif ('1' === $only_root) {
            $memberHandler = xoops_getHandler('member');
            $adminusers    = $memberHandler->getUsersByGroup(1);
            $onlyTo        = implode(',', $adminusers);
        }
    }

    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_discuss') . '` SET `onlyTo` = ? WHERE `DiscussID` = ? ' . $anduid;
    Utility::query($sql, 'si', [$onlyTo, $DiscussID]) or Utility::web_error($sql, __FILE__, __LINE__);

    return $DiscussID;
}

//新增tad_discuss計數器
function add_tad_discuss_counter($DiscussID = '')
{
    global $xoopsDB;
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_discuss') . '` SET `Counter`=`Counter`+1 WHERE `DiscussID`=?';
    Utility::query($sql, 'i', [$DiscussID]) or Utility::web_error($sql, __FILE__, __LINE__);

}
