<?php
use Xmf\Request;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\TadUpFiles;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_discuss\Tools;
/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';

$TadUpFiles = new TadUpFiles('tad_discuss');

/*-----------執行動作判斷區----------*/
$op = Request::getString('op');
$BoardID = Request::getInt('BoardID');
$DiscussID = Request::getInt('DiscussID');
$files_sn = Request::getInt('files_sn');

switch ($op) {
    //刪除資料
    case 'delete_tad_discuss':
        tad_discuss_post_check();
        delete_tad_discuss($DiscussID);
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    //下載檔案
    case 'tufdl':
        if (!Tools::canReadFile($files_sn)) {
            redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
        }
        $TadUpFiles->add_file_counter($files_sn);
        exit;

    default:
        $main = list_tad_discuss_cbox($BoardID);
        break;
}

// 關閉除錯訊息
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;

/*-----------秀出結果區--------------*/
Utility::get_jquery();

echo Utility::html5($main, false, true, $_SESSION['bootstrap'], true, 'container', 'Post List', "<script type='text/javascript' src='" . XOOPS_URL . "/modules/tadtools/fancyBox/lib/jquery.mousewheel.pack.js'></script><script type='text/javascript' language='javascript' src='" . XOOPS_URL . "/modules/tadtools/fancyBox/source/jquery.fancybox.js'></script><link rel='stylesheet' href='" . XOOPS_URL . "/modules/tadtools/fancyBox/source/jquery.fancybox.css' type='text/css' media='screen' /><link rel='stylesheet' type='text/css' media='screen' href='" . XOOPS_URL . "/modules/tad_discuss/css/cbox.css'>", true, true);
// echo "
// <!DOCTYPE html>
// <html lang='en'>
//   <head>
//   <meta charset='" . _CHARSET . "'>
//   <meta http-equiv='X-UA-Compatible' content='IE=edge'>
//   <title>Post List</title>
//   <link rel='stylesheet' type='text/css' media='screen' href='" . XOOPS_URL . "/modules/tad_discuss/css/cbox.css'>
// </head>
// <body bgcolor='#FFFFFF' style='scrollbar-face-color:#EDF3F7;scrollbar-shadow-color:#EDF3F7;scrollbar-highlight-color:#EDF3F7;scrollbar-3dlight-color:#FFFFFF;scrollbar-darkshadow-color:#FFFFFF;scrollbar-track-color:#FFFFFF;scrollbar-arrow-color:#232323;scrollbar-base-color:#FFFFFF;'>
//   {$main}
// </body>
// </html>";

/*-----------function區--------------*/

//列出所有tad_discuss資料
function list_tad_discuss_cbox($DefBoardID = '')
{
    global $xoopsDB, $xoopsModule, $xoopsUser, $TadUpFiles, $tad_discuss_adm;

    //取得本模組編號
    $module_id = $xoopsModule->mid();

    //取得目前使用者的群組編號
    $groups = $xoopsUser ? $xoopsUser->getGroups() : [XOOPS_GROUP_ANONYMOUS];
    $gpermHandler = xoops_getHandler('groupperm');
    // 沒指定看板時列出所有可讀看板；不可用 checkRight(…, 0)：itemid 為 0 時核心不比對項目，任一看板可讀就會放行
    $BoardIDs = empty($DefBoardID) ? Tools::readableBoardIDs() : [];
    if (empty($DefBoardID) ? empty($BoardIDs) : !$gpermHandler->checkRight('forum_read', $DefBoardID, $groups, $module_id)) {
        header('location:index.php');
        exit;
    }

    // $jquery = Utility::get_jquery();

    // 色碼會直接放進 <style> 與 style 屬性，只接受 #色碼或英文色名，其餘退回預設值
    $colors = ['cbox_root_msg_color' => '#B4C58D', 'bg_color' => '#FFFFFF', 'font_color' => '#000000'];
    foreach ($colors as $name => $default) {
        $color = Request::getString($name, $default);
        $colors[$name] = preg_match('/^(#[0-9a-fA-F]{3,8}|[a-zA-Z]{3,20})$/', $color) ? $color : $default;
    }
    $cbox_root_msg_color = $colors['cbox_root_msg_color'];
    $bg_color = $colors['bg_color'];
    $font_color = $colors['font_color'];

    $del_js = '';
    if ($tad_discuss_adm) {
        $SweetAlert = new SweetAlert2();
        $SweetAlert->setVar('method', 'post');
        $token = $GLOBALS['xoopsSecurity']->createToken();
        $del_js = $SweetAlert->render("delete_tad_discuss_func", "{$_SERVER['PHP_SELF']}?BoardID={$DefBoardID}&op=delete_tad_discuss&XOOPS_TOKEN_REQUEST={$token}&DiscussID=", 'DiscussID');
    }

    // $FancyBox = new FancyBox('.fancybox_Discuss');
    // $fancy_box = $FancyBox->render();

    $data = "
    <style>

    .triangle-border.top {
      border:5px solid $cbox_root_msg_color;
      background:$bg_color;
    }

    .triangle-border.top:before {
      border-color:$cbox_root_msg_color transparent;
    }

    .triangle-border.top:after {
      border-color:$bg_color transparent;
    }

    .MainDiscussContent {
      position: relative;
      padding: 15px;
      margin: 1em 0 3em;
      border: 5px solid $cbox_root_msg_color;
      color: $font_color;
      text-align: left;
      background: $bg_color;
    /* css3 */
      -webkit-border-radius: 10px;
      -moz-border-radius: 10px;
      border-radius: 10px;
    }
    </style>
    $del_js
    <script type='text/javascript'>
      $(document).ready(function(){
        $('.fancybox_Discuss').on('click', function(e) {
            e.preventDefault();
            var imageSrc = $(this).attr('href');
            console.log('Clicked image src:', imageSrc);
            window.parent.postMessage({
                type: 'openFancybox',
                src: imageSrc
            }, window.location.origin); // same-origin parent only
        });
        $('img').css('max-width','100%');
        $('iframe').css('width','100%');
    });
    </script>
    <h3 style='display: none;'>All Posts</h3>
    ";
    $i = 2;

    $andBoardID = (empty($DefBoardID)) ? 'AND a.`BoardID` IN (' . implode(',', $BoardIDs) . ')' : "AND a.`BoardID`=?";

    $sql = 'SELECT a.*, b.* FROM `' . $xoopsDB->prefix('tad_discuss') . '` AS a LEFT JOIN `' . $xoopsDB->prefix('tad_discuss_board') . '` AS b ON a.`BoardID` = b.`BoardID` WHERE a.`ReDiscussID` = 0 AND b.`BoardEnable` = ? ' . $andBoardID . ' ORDER BY a.`LastTime` DESC LIMIT 0,10';
    $params = (empty($DefBoardID)) ? ['1'] : ['1', $DefBoardID];
    $types = (empty($DefBoardID)) ? 's' : 'si';

    $result = Utility::query($sql, $types, $params) or Utility::web_error($sql, __FILE__, __LINE__);

    $i = 1;
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        $files = '';
        $TadUpFiles->set_col('DiscussID', $DiscussID);
        $allfiles = $TadUpFiles->get_file();
        foreach ($allfiles as $ff) {
            $files .= ('img' === $ff['kind']) ? "<a href='{$ff['path']}' class='fancybox_Discuss thumb' rel='group' target='_top'><img src='{$ff['tb_path']}' alt='" . htmlspecialchars((string) $ff['description'], ENT_QUOTES, 'UTF-8') . "'></a>" : "<a href='{$ff['path']}'><img src='images/file.png' alt='" . _MD_TADDISCUS_ATTACHMENT . "'></a>";
        }
        //以uid取得使用者名稱
        $publisher = \XoopsUser::getUnameFromId($uid, 1);
        if (empty($publisher)) {
            $publisher = \XoopsUser::getUnameFromId($uid, 0);
        }

        $MainDiscussTitle = htmlspecialchars((string) $DiscussTitle, ENT_QUOTES, 'UTF-8');

        $bgcss = ($i % 2) ? 'color:#000000;background-color:#FAFBFC' : 'color:#000000;background-color:#EDF3F7';
        $FBG_color = ($i % 2) ? '#006699' : '#C00080';

        $post_date = mb_substr(date('Y-m-d H:i:s', xoops_getUserTimestamp(strtotime($DiscussDate))), 0, 16);
        //$post_date=substr($date("Y-m-d H:i:s",xoops_getUserTimestamp(strtotime($DiscussDate))),0,16);

        $show_tool = $gpermHandler->checkRight('forum_post', $BoardID, $groups, $module_id);
        $tool = '';
        if ($show_tool and $tad_discuss_adm) {
            $tool = "<button type='button' class='del_btn' onclick=\"delete_tad_discuss_func($DiscussID)\" aria-label='" . _TAD_DEL . "' title='" . _TAD_DEL . "'><img src='" . XOOPS_URL . "/modules/tad_discuss/images/del2.gif' alt=''></button>";
        }
        $re_button = Tools::isPublic($onlyTo, $uid, $DefBoardID) ? "<button type='button' style='font-size: 80%;border:1px solid gray;float:right;' onClick=\"window.open('" . XOOPS_URL . "/modules/tad_discuss/post.php?DiscussID={$DiscussID}&ReDiscussID={$DiscussID}&BoardID={$BoardID}','discussCboxForm')\">" . _MD_TADDISCUS_DISCUSSRE . '</button>' : '';

        $MainDiscussTitle = Tools::smiley($MainDiscussTitle);

        $MainDiscussContent = Tools::smiley($DiscussContent);
        $MainDiscussContent = Tools::purify($MainDiscussContent);
        $MainDiscussID = $DiscussID;

        if ($onlyTo) {
            $titleColor = '#B00020';
            $contentColor = '#B00020';
        } else {
            $titleColor = 'darkblue';
            $contentColor = 'black';
        }

        $isPublic = Tools::isPublic($onlyTo, $uid, $DefBoardID);
        $onlyToName = Tools::getOnlyToName($onlyTo);

        $MainDiscussTitle = $isPublic ? $MainDiscussTitle : sprintf(_MD_TADDISCUS_ONLYTO, $onlyToName);
        $MainDiscussContent = $isPublic ? $MainDiscussContent : sprintf(_MD_TADDISCUS_ONLYTO, $onlyToName);
        $files = Tools::isPublic($onlyTo, $uid, $DefBoardID) ? $files : '';

        //die("{$DiscussTitle}<br>{$DiscussContent}");
        $showTitle = ($DiscussTitle == $DiscussContent) ? '' : "
          {$re_button}
          <a href='discuss.php?DiscussID={$DiscussID}' style='text-decoration:none;color:{$titleColor};border-bottom:1px dotted #595959;' target='_top'>{$MainDiscussTitle}</a>
        ";
        $re_button2 = ($DiscussTitle == $DiscussContent) ? $re_button : '';

        $mainDiscuss = "
        <div class='txt_msg' style='word-wrap:break-word;word-break:break-all;-moz-binding: url(wordwrap.xml#wordwrap);overflow: hidden;line-height:150%;padding:8px 1px;'>
          {$re_button2}
          <span class='f' style='background-color:{$FBG_color}'> 1F </span>
          <div class='cbox_publisher'>{$publisher}</div>: {$showTitle}
          <div class='cbox_date'>
            {$post_date}{$tool}
          </div>
          <div class='MainDiscussContent' style='line-height:150%;color:$contentColor'>
            {$MainDiscussContent}
            {$files}
          </div>
        </div>
        <div style='clear:both;'></div>
        ";

        $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_discuss') . '` WHERE `ReDiscussID`=? ORDER BY `ReDiscussID`, `DiscussDate`';
        $result2 = Utility::query($sql, 'i', [$DiscussID]) or Utility::web_error($sql, __FILE__, __LINE__);

        $re = '';
        $f = 2;
        // 看不到的悄悄話主題不列回覆（舊資料的回覆可能沒有 onlyTo）
        while ($isPublic && false !== ($all = $xoopsDB->fetchArray($result2))) {
            //以下會產生這些變數： $DiscussID , $ReDiscussID , $uid , $DiscussTitle , $DiscussContent , $DiscussDate , $BoardID , $LastTime , $Counter
            foreach ($all as $k => $v) {
                $$k = $v;
            }

            $files = '';
            $TadUpFiles->set_col('DiscussID', $DiscussID);
            $allfiles = $TadUpFiles->get_file();
            foreach ($allfiles as $ff) {
                $files .= ('img' === $ff['kind']) ? "<a href='{$ff['path']}' class='fancybox_Discuss thumb' rel='DiscussID_{$DiscussID}' target='_parent'><img src='{$ff['tb_path']}' alt='" . htmlspecialchars((string) $ff['description'], ENT_QUOTES, 'UTF-8') . "'></a>" : "<a href='{$ff['path']}'><img src='images/file.png' alt='" . _MD_TADDISCUS_ATTACHMENT . "'></a>";
            }

            //以uid取得使用者名稱
            $publisher = \XoopsUser::getUnameFromId($uid, 1);
            if (empty($publisher)) {
                $publisher = \XoopsUser::getUnameFromId($uid, 0);
            }

            $post_date = mb_substr(date('Y-m-d H:i:s', xoops_getUserTimestamp(strtotime($DiscussDate))), 0, 16);

            $tool = '';
            if ($show_tool and $tad_discuss_adm) {
                $tool = "<button type='button' class='del_btn' onclick=\"delete_tad_discuss_func($DiscussID)\" aria-label='" . _TAD_DEL . "' title='" . _TAD_DEL . "'><img src='" . XOOPS_URL . "/modules/tad_discuss/images/del2.gif' alt=''></button>";
            }

            $DiscussContent = Tools::smiley($DiscussContent);
            $DiscussContent = Tools::purify($DiscussContent);

            if ($onlyTo) {
                $ContentColor = '#B00020';
            } else {
                $ContentColor = $font_color;
            }

            $onlyToName = Tools::getOnlyToName($onlyTo);
            $DiscussContent = Tools::isPublic($onlyTo, $uid, $DefBoardID) ? $DiscussContent : sprintf(_MD_TADDISCUS_ONLYTO, $onlyToName);
            $files = Tools::isPublic($onlyTo, $uid, $DefBoardID) ? $files : '';

            $re .= "
            $re_button
            <span class='f' style='background-color:{$FBG_color}'> {$f}F </span>
            <div class='cbox_publisher'>{$publisher}</div>:
            <div class='cbox_date'>
              <span style='border-bottom:1px dotted #FF0080;color:#595959;'>{$post_date}{$tool}</span>
            </div>
            <div class='triangle-border top' style='line-height:150%;'>
              <div class='txt_msg' style='word-wrap:break-word;word-break:break-all;-moz-binding: url(wordwrap.xml#wordwrap);overflow: hidden;line-height:150%;padding:8px 1px;color:{$ContentColor}'>
                {$DiscussContent}
              </div>
            {$files}
            </div>
            <div style='clear:both;'></div>
            ";
            $f++;
        }

        $data .= "
        <div style='width:100%;font-size: 0.875rem;line-height:150%;{$bgcss}'>
          {$mainDiscuss}
          {$re}
        </div>";
        $i++;
    }

    return $data;
}
