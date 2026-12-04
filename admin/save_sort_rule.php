<?php
use XoopsModules\Tadtools\Utility;
// AJAX 端點：只做後台權限檢查，不經 header.php（會輸出整頁後台 HTML）
include dirname(__DIR__) . '/preloads/autoloader.php';
require_once dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
$tad_discuss_adm = true;
require_once dirname(__DIR__) . '/function.php';
tad_discuss_post_check(true);
$sort = 1;
foreach ((array) ($_POST['tr'] ?? []) as $setupID) {
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_discuss_cbox_setup') . '` SET `setupSort`=? WHERE `setupID`=?';
    Utility::query($sql, 'ii', [$sort, $setupID]) or die('' . _MA_TADDISCUS_UPDATE_ERROR . ' (' . date('Y-m-d H:i:s') . ')');

    $sort++;
}

echo _MA_TADDISCUS_SORT_OK . ' (' . date('Y-m-d H:i:s') . ')';
