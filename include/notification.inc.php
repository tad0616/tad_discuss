<?php
use XoopsModules\Tadtools\Utility;
if (!defined('XOOPS_ROOT_PATH')) {
    die('XOOPS root path not defined');
}

if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}

// 核心 notifications.php 依 xoops_version.php 的 lookup_func 呼叫，顯示訂閱項目的名稱與連結
// 函式名稱不可與 function.php 的 get_tad_discuss() 相同，兩者同時載入時會重複宣告
function tad_discuss_notify_iteminfo($category, $item_id)
{
    global $xoopsDB;
    $item = ['name' => '', 'url' => ''];

    if ('board' === $category) {
        $sql = 'SELECT `BoardTitle` FROM `' . $xoopsDB->prefix('tad_discuss_board') . '` WHERE `BoardID` =?';
        $result = Utility::query($sql, 'i', [(int) $item_id]) or Utility::web_error($sql, __FILE__, __LINE__);

        $result_array = $xoopsDB->fetchArray($result);
        // 核心樣板直接輸出名稱，這裡先跳脫；看板已刪除時只顯示編號
        $item['name'] = $result_array ? htmlspecialchars((string) $result_array['BoardTitle'], ENT_QUOTES, 'UTF-8') : '#' . (int) $item_id;
        $item['url'] = XOOPS_URL . '/modules/tad_discuss/discuss.php?BoardID=' . (int) $item_id;
    }

    return $item;
}
