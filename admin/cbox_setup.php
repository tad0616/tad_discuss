<?php
use Xmf\Request;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\TadUpFiles;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_discuss\Tools;
/*-----------引入檔案區--------------*/
$xoopsOption['template_main'] = 'tad_discuss_adm_cbox_setup.tpl';
require_once __DIR__ . '/header.php';
require_once dirname(__DIR__) . '/function.php';
$TadUpFiles = new TadUpFiles('tad_discuss');

/*-----------執行動作判斷區----------*/
$op = Request::getString('op');
$BoardID = Request::getInt('BoardID');
$DiscussID = Request::getInt('DiscussID');
$setupID = Request::getInt('setupID');

switch ($op) {

    //新增資料
    case 'insert_tad_discuss_cbox_setup':
        tad_discuss_post_check();
        insert_tad_discuss_cbox_setup($_POST['setupName'], $_POST['setupRule'], $_POST['newBorard'], $_POST['BoardID']);
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    //更新資料
    case 'update_tad_discuss_cbox_setup':
        tad_discuss_post_check();
        update_tad_discuss_cbox_setup($setupID);
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    //輸入表格
    case 'tad_discuss_cbox_setup_form':
        tad_discuss_cbox_setup_form($setupID);
        list_tad_discuss_cbox_setup();
        break;

    //刪除資料
    case 'delete_tad_discuss_cbox_setup':
        tad_discuss_post_check();
        delete_tad_discuss_cbox_setup($setupID);
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    //預設動作
    default:
        tad_discuss_cbox_setup_form($setupID);
        list_tad_discuss_cbox_setup();
        break;

}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('tad_discuss_adm', $tad_discuss_adm);
require_once __DIR__ . '/footer.php';

/*-----------function區--------------*/
//tad_discuss_cbox_setup編輯表單
function tad_discuss_cbox_setup_form($setupID = '')
{
    global $xoopsDB, $xoopsTpl;

    //抓取預設值
    if (!empty($setupID)) {
        $DBV = get_tad_discuss_cbox_setup($setupID);
    } else {
        $DBV = [];
    }

    //預設值設定

    //設定「setupID」欄位預設值
    $setupID = !isset($DBV['setupID']) ? $setupID : $DBV['setupID'];
    $xoopsTpl->assign('setupID', $setupID);

    //設定「setupName」欄位預設值
    $setupName = !isset($DBV['setupName']) ? null : $DBV['setupName'];
    $xoopsTpl->assign('setupName', $setupName);

    //設定「setupRule」欄位預設值
    $setupRule = !isset($DBV['setupRule']) ? '' : $DBV['setupRule'];
    $xoopsTpl->assign('setupRule', $setupRule);

    //設定「BoardID」欄位預設值
    $BoardID = !isset($DBV['BoardID']) ? '' : $DBV['BoardID'];
    $xoopsTpl->assign('BoardID', $BoardID);

    //設定「setupSort」欄位預設值
    $setupSort = !isset($DBV['setupSort']) ? tad_discuss_cbox_setup_max_sort() : $DBV['setupSort'];
    $xoopsTpl->assign('setupSort', $setupSort);

    $op = (empty($setupID)) ? 'insert_tad_discuss_cbox_setup' : 'update_tad_discuss_cbox_setup';
    //$op="replace_tad_discuss_cbox_setup";

    $FormValidator = new FormValidator('#myForm', true);
    $FormValidator->render();

    $xoopsTpl->assign('action', 'cbox_setup.php');
    $xoopsTpl->assign('now_op', 'tad_discuss_cbox_setup_form');
    $xoopsTpl->assign('next_op', $op);

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_discuss_board') . '` WHERE `BoardEnable`=? ORDER BY `BoardSort`';
    $result = Utility::query($sql, 's', ['1']) or Utility::web_error($sql, __FILE__, __LINE__);

    $i = 0;
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        $option[$i]['BoardID'] = $BoardID;
        $option[$i]['BoardTitle'] = $BoardTitle;
        $i++;
    }
    $xoopsTpl->assign('option', $option);
}

//更新tad_discuss_cbox_setup某一筆資料
function update_tad_discuss_cbox_setup($setupID = '')
{
    global $xoopsDB;

    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_discuss_cbox_setup') . '` SET
    `setupName` = ?,
    `setupRule` = ?,
    `BoardID` = ?
    WHERE `setupID` = ?';
    Utility::query($sql, 'ssii', [$_POST['setupName'], $_POST['setupRule'], $_POST['BoardID'], $setupID]) or Utility::web_error($sql, __FILE__, __LINE__);

    return $setupID;
}

//列出所有tad_discuss_cbox_setup資料
function list_tad_discuss_cbox_setup()
{
    global $xoopsDB, $xoopsTpl;

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_discuss_cbox_setup') . '` ORDER BY `setupSort`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $all_content = [];
    $i = 0;
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        //以下會產生這些變數： $setupID , $setupName , $setupRule , $BoardID , $setupSort
        foreach ($all as $k => $v) {
            $$k = $v;
        }
        $Board = Tools::get_tad_discuss_board($BoardID);

        $all_content[$i]['setupID'] = $setupID;
        $all_content[$i]['setupName'] = "<a href='cbox_setup.php?setupID={$setupID}'>" . htmlspecialchars((string) $setupName, ENT_QUOTES, 'UTF-8') . '</a>';
        $all_content[$i]['setupRule'] = $setupRule;
        $all_content[$i]['BoardID'] = $BoardID;
        $all_content[$i]['BoardTitle'] = $Board['BoardTitle'];
        $all_content[$i]['setupSort'] = $setupSort;
        $i++;
    }

    //$xoopsTpl->assign('bar' , $bar);
    $xoopsTpl->assign('action', 'cbox_setup.php');
    $xoopsTpl->assign('all_content', $all_content);

    $SweetAlert = new SweetAlert2();
    $SweetAlert->setVar('method', 'post');
    $SweetAlert->render("delete_tad_discuss_cbox_setup_func", "cbox_setup.php?op=delete_tad_discuss_cbox_setup&XOOPS_TOKEN_REQUEST={$GLOBALS['post_token']}&setupID=", 'setupID');
}

//以流水號取得某筆tad_discuss_cbox_setup資料
function get_tad_discuss_cbox_setup($setupID = '')
{
    global $xoopsDB;
    if (empty($setupID)) {
        return;
    }

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_discuss_cbox_setup') . '` WHERE `setupID` = ?';
    $result = Utility::query($sql, 'i', [$setupID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $data = $xoopsDB->fetchArray($result);

    return $data;
}

//刪除tad_discuss_cbox_setup某筆資料資料
function delete_tad_discuss_cbox_setup($setupID = '')
{
    global $xoopsDB;
    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_discuss_cbox_setup') . '` WHERE `setupID` = ?';
    Utility::query($sql, 'i', [$setupID]) or Utility::web_error($sql, __FILE__, __LINE__);

}

//以流水號秀出某筆tad_discuss_cbox_setup資料內容
function show_one_tad_discuss_cbox_setup($setupID = '')
{
    global $xoopsDB, $xoopsTpl;

    if (empty($setupID)) {
        return;
    }
    $setupID = (int) $setupID;

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_discuss_cbox_setup') . '` WHERE `setupID` = ?';
    $result = Utility::query($sql, 'i', [$setupID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $all = $xoopsDB->fetchArray($result);

    //以下會產生這些變數： $setupID , $setupName , $setupRule , $BoardID
    foreach ($all as $k => $v) {
        $$k = $v;
    }

    $xoopsTpl->assign('setupID', $setupID);
    $xoopsTpl->assign('setupName', "<a href='cbox_setup.php?setupID={$setupID}'>" . htmlspecialchars((string) $setupName, ENT_QUOTES, 'UTF-8') . '</a>');
    $xoopsTpl->assign('setupRule', $setupRule);
    $xoopsTpl->assign('BoardID', $BoardID);

    $xoopsTpl->assign('now_op', 'show_one_tad_discuss_cbox_setup');
    $xoopsTpl->assign('title', $setupName);
    $xoopsTpl->assign('setupSort', $setupSort);
}
