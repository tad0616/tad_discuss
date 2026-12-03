<?php
use Xmf\Request;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\TadUpFiles;
use XoopsModules\Tadtools\Utility;
/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
$TadUpFiles = new TadUpFiles('tad_discuss');

/*-----------執行動作判斷區----------*/
$op          = Request::getString('op');
$BoardID     = Request::getInt('BoardID');
$DiscussID   = Request::getInt('DiscussID');
$ReDiscussID = Request::getInt('ReDiscussID');
$boardTitle  = Request::getString('boardTitle');
$setupRule   = Request::getString('setupRule');

switch ($op) {
    //新增資料
    case 'insert_tad_discuss':
        tad_discuss_post_check();
        insert_tad_discuss(true);
        header("location: {$_SERVER['PHP_SELF']}?op=reload&BoardID=$BoardID");
        exit;

    case 'fast_add_borard':
        if (!$tad_discuss_adm || '1' != $xoopsModuleConfig['display_fast_setup']) {
            redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
        }
        tad_discuss_post_check();
        $BoardID = insert_tad_discuss_cbox_setup($boardTitle, $setupRule, $boardTitle);
        header("location: {$_SERVER['PHP_SELF']}?op=reload&BoardID=$BoardID");
        exit;

    default:
        $main = tad_discuss_form($BoardID, $DiscussID, $ReDiscussID);
        break;
}

// 關閉除錯訊息
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;

/*-----------秀出結果區--------------*/
echo "
<!DOCTYPE html>
<html lang='" . _LANGCODE . "'>
<head>
  <meta charset='" . _CHARSET . "'>
  <meta http-equiv='X-UA-Compatible' content='IE=edge'>
  <title>Post Form</title>
  <link rel='stylesheet' type='text/css' media='screen' href='" . XOOPS_URL . "/modules/tad_discuss/css/cbox.css'>
";

if ('reload' === $op) {
    echo "<script type='text/javascript'>
    window.open('" . XOOPS_URL . "/modules/tad_discuss/cbox.php?BoardID={$BoardID}','discussCboxMain');
    window.open('" . XOOPS_URL . "/modules/tad_discuss/post.php?BoardID={$BoardID}','discussCboxForm');
    </script>";
}

echo "\n</head>";
echo $main;
echo "\n</html>";

/*-----------function區--------------*/

//tad_discuss編輯表單
function tad_discuss_form($BoardID = '', $DiscussID = '', $ReDiscussID = '')
{
    global $xoopsUser, $xoopsModuleConfig, $xoopsModule, $TadUpFiles, $tad_discuss_adm;

    if (empty($BoardID)) {
        if ($tad_discuss_adm and '1' == $xoopsModuleConfig['display_fast_setup']) {

            $FormValidator      = new FormValidator('#myForm', true);
            $formValidator_code = $FormValidator->render();

            $boardTitle = _MD_TADDISCUS_INPUT_BOARDTITLE;
            $setupRule  = htmlspecialchars(Request::getString('setupRule', '', 'GET'), ENT_QUOTES, 'UTF-8');
            $token      = Utility::token_form('return');

            $main = "
            <body class='error_bg'>
              <h3 class='visually-hidden'>POST Form</h3>
              <div class='error_bg' style='color:#6C0000;font-size: 92%;line-height:150%;padding:10px 10px;'>
              " . _MD_TADDISCUS_NEED_BOARDID . "
                $formValidator_code
                <form action='post.php' method='post'>
                  <label for='boardTitle' class='visually-hidden'>" . _MD_TADDISCUS_BOARD_NAME . "</label>
                  <input type='text' name='boardTitle' id='boardTitle' style='width:100%' class='validate[required]' placeholder='$boardTitle' required aria-required='true'>
                  <input type='text' name='setupRule' id='setupRule' style='width:100%' class='validate[required]' value='$setupRule'>
                  <input type='hidden' name='op' value='fast_add_borard'>
                  $token
                  <label for='setupRule'>" . _MD_TADDISCUS_SETUPRULE . "</label>
                  <input type='submit' value='" . _MD_TADDISCUS_ADD_BOARD . "'>
                </form>
              </div>
            </body>";
        } else {
            $main = "
            <body class='error_bg'>
              <h3 class='visually-hidden'>POST Form</h3>
              <div class='error_bg' style='color:#6C0000;font-size: 92%;line-height:180%;padding:20px 10px;'>
              " . _MD_TADDISCUS_NEED_BOARDID . "
              </div>
            </body>";
        }

        return $main;
    }

    $TadUpFiles->set_col('DiscussID', $DiscussID); //若 $show_list_del_file ==true 時一定要有
    $upform = $TadUpFiles->upform(false, 'upfile', 100, false);

    //取得本模組編號
    $module_id = $xoopsModule->mid();

    //取得目前使用者的群組編號
    if ($xoopsUser) {
        $name = $xoopsUser->name();
        if (!empty($name)) {
            $publisher = $name;
        } else {
            $publisher = $xoopsUser->uname();
        }
    } else {
        $publisher = _MD_TADDISCUS_DEFAULT_PUBLISHER;
    }

    $groups = $xoopsUser ? $xoopsUser->getGroups() : [XOOPS_GROUP_ANONYMOUS];

    $gpermHandler = xoops_getHandler('groupperm');
    if (!$gpermHandler->checkRight('forum_post', $BoardID, $groups, $module_id)) {
        $main = "
      <body>
      <h3 class='visually-hidden'>Need Login</h3>
      <div class='need_login'>" . sprintf(_MD_TADDISCUS_NEED_LOGIN, $BoardID, $BoardID) . '</div>
      </body>';

        return $main;
    }

    $publisher_txt = (!empty($ReDiscussID)) ? "<div class='remsg'>" . sprintf(_MD_TADDISCUS_RE_MSG, $ReDiscussID) . '</div>' : "<div class='remsg'>" . sprintf(_MD_TADDISCUS_ADD_MSG, $publisher) . '</div>';

    $js                         = $smile_all                         = '';
    $_SESSION['cbox_use_smile'] = 1;

    if ('1' == $_SESSION['cbox_use_smile']) {
        //找出表情圖
        $dir = 'images/smiles/';
        if (is_dir($dir)) {
            if ($dh = opendir($dir)) {
                while (false !== ($file = readdir($dh))) {
                    if ('.' === mb_substr($file, 0, 1) or 's' !== mb_substr($file, 0, 1)) {
                        continue;
                    }

                    $key             = mb_substr($file, 1, -4);
                    $smile_gif[$key] = $file;
                }
                closedir($dh);
            }
        }

        sort($smile_gif);
        $smile_li = '';
        foreach ($smile_gif as $file) {
            $smile_li .= "<li><button type='button' class='smile_btn' onclick='insertAtCursor(document.myForm.DiscussContent,\"[{$file}]\")' aria-label='" . _MD_TADDISCUS_INSERT_SMILE . " " . mb_substr($file, 1, -4) . "'><img src='" . XOOPS_URL . "/modules/tad_discuss/{$dir}{$file}' alt=''></button></li>\n";
        }

        $js = "
      $(document).ready(function() {
        var w=$('.carousel').width();
        if(w > 600) w=600;
        var smile_num=Math.floor((w-60)/25); // 19px emoji + button padding
        $(\".jCarouselLite\").jCarouselLite({
          btnNext: \".next\",
          btnPrev: \".prev\",
          visible: smile_num,
          scroll: smile_num,
          afterEnd: syncSmileFocus
        });
        syncSmileFocus();
      });

      // jCarouselLite clones items for looping; only the emojis in view may take keyboard focus
      function syncSmileFocus() {
        var box = $('.jCarouselLite')[0].getBoundingClientRect();
        $('.jCarouselLite .smile_btn').each(function() {
          var r = this.getBoundingClientRect();
          var inView = r.left >= box.left - 1 && r.right <= box.right + 1;
          $(this).attr('tabindex', inView ? null : '-1').attr('aria-hidden', inView ? null : 'true');
        });
      }

      function insertAtCursor(myField, myValue) {
        //IE support
        if (document.selection) {
          myField.focus();
          sel = document.selection.createRange();
          sel.text = myValue;
        } else if (myField.selectionStart || myField.selectionStart == '0') {
          var startPos = myField.selectionStart;
          var endPos = myField.selectionEnd;
          myField.value = myField.value.substring(0, startPos)
          + myValue
          + myField.value.substring(endPos, myField.value.length);
        } else {
          myField.value += myValue;
        }
      }";

        $smile_all = "
      <div id='smile'>
        <div class='carousel'>
          <button type='button' class='prev'><span class='visually-hidden'>" . _MD_TADDISCUS_PREV_SMILE . "</span></button>
          <div class='jCarouselLite'><ul>$smile_li</ul></div>
          <button type='button' class='next'><span class='visually-hidden'>" . _MD_TADDISCUS_NEXT_SMILE . "</span></button>
          <div class='clear'></div>
        </div>
      </div>";
    }

    $jquery = Utility::get_jquery();
    //加入Token安全機制
    $token            = Utility::token_form('return');
    $DiscussTitleForm = empty($ReDiscussID) ? "
  <div>
    <label for='DiscussTitle' class='visually-hidden'>" . _MD_TADDISCUS_INPUT_TITLE . "</label>
    <input type='text' name='DiscussTitle' id='DiscussTitle' value='' style='width:100%' placeholder='" . _MD_TADDISCUS_INPUT_TITLE . "' class='form-control validate[required]'>
  </div>" : '';

    $main = "
    <body bgcolor='#FCFCFC'>
    {$jquery}
    <script type='text/javascript' src='" . XOOPS_URL . "/modules/tad_discuss/class/jquery.jcarousellite.min.js'></script>

    <script type='text/javascript'>
    $js
    var minChr = 4;
    var nowChr = 0;
    function count(value){
       nowChr = value.length;
    }
    function check(){
        var msg = document.getElementById('post_msg');
        var box = document.getElementById('DiscussContent');
        if(nowChr < minChr){
          msg.textContent = " . json_encode(sprintf(_MD_TADDISCUS_MSG_MIN, 4, '{n}'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_UNESCAPED_UNICODE) . ".replace('{n}', minChr - nowChr);
          box.setAttribute('aria-invalid', 'true');
          box.focus();
          return false;
        }
        msg.textContent = '';
        box.removeAttribute('aria-invalid');
        return true;
    }
    function reloadCbox(){
        window.open('" . XOOPS_URL . "/modules/tad_discuss/cbox.php?BoardID={$BoardID}','discussCboxMain');
        window.open('" . XOOPS_URL . "/modules/tad_discuss/post.php?BoardID={$BoardID}','discussCboxForm');
    }
    </script>
    <h3 class='visually-hidden'>Post Form</h3>
    <div class='cbox'>
    <form action='{$_SERVER['PHP_SELF']}' method='post' name='myForm' id='myForm' enctype='multipart/form-data' onsubmit='return check();'>
    <div class='cbox_tbl'>
    <div class='cbox_row'>
      <div>{$publisher_txt}</div>
      <button type='button' class='reload_btn' onclick='reloadCbox();'><img src='images/reload.png' alt='' aria-hidden='true'> " . _MD_TADDISCUS_RELOAD . "</button>
    </div>

    $DiscussTitleForm

    <div>
      <label for='DiscussContent' class='visually-hidden'>" . _MD_TADDISCUS_MSG . "</label>
      <textarea name='DiscussContent' id='DiscussContent' style='width:100%' onkeyup='count(this.value)' placeholder='" . _MD_TADDISCUS_MSG . "' required aria-required='true' aria-describedby='post_msg'></textarea>
      <div id='post_msg' class='lock_msg' role='alert'></div>
    </div>

    <div style='text-align:right;'>
      <label><input type='checkbox' name='only_root' value='1'> " . _MD_TADDISCUS_ONLY_ROOT . "</label>
      <input type='hidden' name='BoardID' value='{$BoardID}'>
      <input type='hidden' name='DiscussID' value='{$DiscussID}'>
      <input type='hidden' name='ReDiscussID' value='{$ReDiscussID}'>
      <input type='hidden' name='publisher' value='{$publisher}'>
      <input type='hidden' name='op' value='insert_tad_discuss'>
      {$token}
      <button type='submit'>" . _TAD_SAVE . "</button>
      <label for='upfile' class='visually-hidden'>" . _MD_TADDISCUS_ATTACHMENT . "</label>
      $upform
    </div>

    $smile_all

    </div>
    </form></div>
    </body>";

    return $main;
}

function mkpic($num = 0)
{
    header('Content-type: image/png');
    $im         = @imagecreatetruecolor(28, 18);
    $text_color = imagecolorallocate($im, 255, 255, 255);
    imagestring($im, 2, 5, 2, $num, $text_color);
    imagepng($im);
    // PHP 8 起 GD 影像自動釋放，imagedestroy() 在 PHP 8.5 已棄用
}
