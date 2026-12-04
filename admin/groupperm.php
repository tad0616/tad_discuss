<?php
use XoopsModules\Tadtools\Utility;

/*-----------引入檔案區--------------*/
$GLOBALS['xoopsOption']['template_main'] = 'tad_discuss_adm_groupperm.tpl';
require_once __DIR__ . '/header.php';
require_once dirname(__DIR__) . '/function.php';
/*-----------function區--------------*/

//引入XOOPS的權限表單物件檔
require_once XOOPS_ROOT_PATH . '/class/xoopsform/grouppermform.php';

//取得本模組編號
$module_id = $xoopsModule->mid();

$sql = 'SELECT `BoardID`,`BoardTitle` FROM `' . $xoopsDB->prefix('tad_discuss_board') . '` ORDER BY `BoardSort`';
$result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

while (false !== ($all = $xoopsDB->fetchArray($result))) {
    foreach ($all as $k => $v) {
        $$k = $v;
    }

    //權限項目陣列
    // 核心的權限表單會把項目名稱原樣輸出，看板標題存的是原始值，先跳脫
    $item_list[$BoardID] = htmlspecialchars((string) $BoardTitle, ENT_QUOTES, 'UTF-8');
}

//頁面標題
$title_of_form = _MA_TADDISCUS_READ_POWER;

//權限名稱
$perm_name = 'forum_read';

//權限描述
$perm_desc = _MA_TADDISCUS_READ_POWER;

//建立XOOPS權限表單
$formi = new \XoopsGroupPermForm($title_of_form, $module_id, $perm_name, $perm_desc);

//將權限項目設進表單中
foreach ($item_list as $item_id => $item_name) {
    $formi->addItem($item_id, $item_name);
}

$forum_read = $formi->render();

//頁面標題
$title_of_form = _MA_TADDISCUS_POST_POWER;

//權限名稱
$perm_name = 'forum_post';

//權限描述
$perm_desc = _MA_TADDISCUS_POST_POWER;

//建立XOOPS權限表單
$formi = new \XoopsGroupPermForm($title_of_form, $module_id, $perm_name, $perm_desc, null, false);

//將權限項目設進表單中
foreach ($item_list as $item_id => $item_name) {
    $formi->addItem($item_id, $item_name);
}

$forum_post = $formi->render();

$xoopsTpl->assign('forum_read', $forum_read);
$xoopsTpl->assign('forum_post', $forum_post);

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('tad_discuss_adm', $tad_discuss_adm);
require_once __DIR__ . '/footer.php';
