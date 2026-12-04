<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_discuss\Tools;
/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
// AJAX 只回傳數字或訊息：關掉除錯輸出，否則開啟 debug 時回應後面會接上整段 logger
$xoopsLogger->activated = false;

// 限 POST＋token（不清除 token，同一頁可對多篇表態）
tad_discuss_post_check(true);

$DiscussID = Request::getInt('DiscussID', 0, 'POST');
$col       = ['like' => 'Good', 'unlike' => 'Bad'][Request::getString('op', '', 'POST')] ?? '';
// 只能對看得到的文章表態
if ('1' != $xoopsModuleConfig['show_like'] || '' === $col || $DiscussID <= 0 || !Tools::canReadDiscuss($DiscussID)) {
    exit;
}

// ponytail: 以 session 限制每篇一次，換 session 仍可再按；要嚴格每人一次需新增表態紀錄資料表
if (!empty($_SESSION['tad_discuss_liked'][$DiscussID])) {
    exit(_MD_TADDISCUS_HAD_LIKE);
}
$_SESSION['tad_discuss_liked'][$DiscussID] = 1;

like($col, $DiscussID);
exit;

/*-----------function區--------------*/
function like($col = '', $DiscussID = '')
{
    global $xoopsDB;
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_discuss') . '` SET `' . $col . '` = `' . $col . '`+1 WHERE `DiscussID` =?';
    Utility::query($sql, 'i', [$DiscussID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $sql = 'SELECT `' . $col . '` FROM `' . $xoopsDB->prefix('tad_discuss') . '` WHERE `DiscussID` =?';
    $result = Utility::query($sql, 'i', [$DiscussID]) or Utility::web_error($sql, __FILE__, __LINE__);

    list($all) = $xoopsDB->fetchRow($result);
    echo $all;
}
