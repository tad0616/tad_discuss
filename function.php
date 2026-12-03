<?php
use Xmf\Request;
use XoopsModules\Tadtools\FooTable;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tadtools\Wcag;
use XoopsModules\Tad_discuss\Tools;

xoops_loadLanguage('main', 'tadtools');
//判斷是否對該模組有管理權限
if (!isset($tad_discuss_adm)) {
    $tad_discuss_adm = isset($xoopsUser) && \is_object($xoopsUser) ? $xoopsUser->isAdmin() : false;
}
// 寫入動作共用檢查：限 POST 並驗證 XOOPS token；$keep 為 true 時不清除 token（AJAX 排序會重複送出）
function tad_discuss_post_check($keep = false)
{
    if ('POST' !== $_SERVER['REQUEST_METHOD']) {
        redirect_header($_SERVER['PHP_SELF'], 3, _TAD_PERMISSION_DENIED);
    }
    if (!$keep) {
        Utility::xoops_security_check();
    } elseif (!$GLOBALS['xoopsSecurity']->check(false)) {
        exit('Token Validation Error');
    }
}

/********************* 自訂函數 ********************
 * @param string $BoardID
 * @param string $DiscussID
 * @param string $DiscussContent
 * @param string $dir
 * @param string $uid
 * @param string $publisher
 * @param string $DiscussDate
 * @param string $mode
 * @param int    $Good
 * @param int    $Bad
 * @param int    $width
 * @param string $onlyTo
 * @return mixed
 */

//對話框格式
function talk_bubble($BoardID = '', $DiscussID = '', $DiscussContent = '', $dir = 'left', $uid = '', $publisher = '', $DiscussDate = '', $mode = '', $Good = 0, $Bad = 0, $width = 100, $onlyTo = '')
{
    global $xoopsUser, $xoopsTpl, $xoopsModuleConfig, $TadUpFiles;

    $op            = Request::getString('op');
    $memberHandler = xoops_getHandler('member');
    $user          = $memberHandler->getUser($uid);
    $pic           = XOOPS_URL . '/modules/tad_discuss/images/nobody.png';
    $uid_name      = _MD_TADDISCUS_NOBODY;
    $user_sig      = '';
    if (is_object($user) and $uid) {
        $ts       = \MyTextSanitizer::getInstance();
        $uid_name = $ts->htmlSpecialChars(empty($publisher) ? $user->name('n') : $publisher);
        if (empty($uid_name)) {
            $uid_name = $ts->htmlSpecialChars($user->uname('n'));
        }
        $user_sig    = $user->user_sig();
        $user_avatar = $ts->htmlSpecialChars($user->getVar('user_avatar'));
        $pic         = !empty($user_avatar) ? XOOPS_URL . '/uploads/' . $user_avatar : $pic;
    }

    $pic_js = $pic_css = '';

    $now_uid = is_object($xoopsUser) ? $xoopsUser->uid() : '0';

    if ($now_uid == $uid) {
        $pic_js  = "onClick=\"location.href='" . XOOPS_URL . "/edituser.php?op=avatarform'\"";
        $pic_css = 'cursor:pointer;';
    }

    $like = (!empty($DiscussID) && 'tad_discuss_form' !== $op) ? true : false;
    //$fun=(isMine($uid,$BoardID) and !empty($BoardID) and !empty($DiscussID) and $op!='tad_discuss_form')?true:false;

    $fun = (isMine($uid, $BoardID) && 'tad_discuss_form' !== $op && !empty($DiscussID)) ? true : false;

    //$files=show_files("DiscussID" , $DiscussID , true , '' , true , false);
    $files = '';
    if ('tad_discuss_form' !== $op) {
        $TadUpFiles->set_col('DiscussID', $DiscussID);
        $files = $TadUpFiles->show_files('upfile', true, null, true, false); //是否縮圖,顯示模式 filename、small,顯示描述,顯示下載次數
    }

    $files       = Tools::isPublic($onlyTo, $uid, $BoardID) ? $files : '';
    $DiscussDate = date('Y-m-d H:i:s', xoops_getUserTimestamp(strtotime($DiscussDate)));
    if ('mobile' === $xoopsModuleConfig['display_mode']) {
        $DiscussDate = mb_substr($DiscussDate, 0, 16);
    }

    $onlyToName = Tools::getOnlyToName($onlyTo);

    $all['width']   = $width;
    $all['dir']     = $dir;
    $all['pic']     = $pic;
    $all['pic_css'] = $pic_css;
    $all['pic_js']  = $pic_js;
    $all['fun']     = $fun;

    if ('1' == $xoopsModuleConfig['show_like']) {
        $all['like'] = $like;
    } else {
        $all['like'] = '';
    }

    $all['uid']         = $uid;
    $all['uid_name']    = $uid_name;
    $all['user_sig']    = $user_sig;
    $all['DiscussDate'] = $DiscussDate;
    //$all['DiscussContent']=$DiscussContent;
    $all['DiscussContent'] = Tools::isPublic($onlyTo, $uid, $BoardID) ? $DiscussContent : sprintf(_MD_TADDISCUS_ONLYTO, $onlyToName);
    $all['DiscussID']      = $DiscussID;
    $all['BoardID']        = $BoardID;
    $all['Bad']            = $Bad;
    $all['Good']           = $Good;
    $all['files']          = $files;
    $all['onlyTo']         = $onlyTo;
    $all['show_sig']       = $xoopsModuleConfig['show_sig'];
    $all['sig_style']      = $xoopsModuleConfig['sig_style'];
    //die(var_export($all));
    if ('return' === $mode) {
        return $all;
    }
    $xoopsTpl->assign('discuss', $all);
}

//新增資料到tad_discuss_board中
function insert_tad_discuss_board($BoardTitle = '')
{
    global $xoopsDB, $xoopsUser, $TadUpFiles;

    $BoardDesc = Wcag::amend($_POST['BoardDesc']);

    $BoardManager = is_array($_POST['BoardManager']) ? implode(',', $_POST['BoardManager']) : $_POST['BoardManager'];
    if (empty($BoardManager)) {
        $BoardManager = $xoopsUser->uid();
    }

    $forum_read  = Request::getArray('forum_read', [1, 2, 3]);
    $forum_post  = Request::getArray('forum_post', [1, 2]);
    $BoardEnable = Request::getInt('BoardEnable', 1);
    $ofBoardID   = Request::getInt('ofBoardID');

    $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_discuss_board') . '`
    (`ofBoardID`, `BoardTitle`, `BoardDesc`, `BoardManager`, `BoardEnable`)
    VALUES (?, ?, ?, ?, ?)';
    Utility::query($sql, 'issss', [$ofBoardID, $BoardTitle, $BoardDesc, $BoardManager, $BoardEnable]) or Utility::web_error($sql, __FILE__, __LINE__);

    //取得最後新增資料的流水編號
    $BoardID = $xoopsDB->getInsertId();

    //寫入權限
    Utility::save_perm($forum_read, $BoardID, 'forum_read');
    Utility::save_perm($forum_post, $BoardID, 'forum_post');

    $TadUpFiles->set_col('BoardID', $BoardID);
    $TadUpFiles->upload_file('upfile', 1024, 120, null, '', true);

    return $BoardID;
}

//新增資料到tad_discuss_cbox_setup中
function insert_tad_discuss_cbox_setup($setupName = '', $setupRule = '', $newBorard = '', $BoardID = '')
{
    global $xoopsDB;

    if (!empty($newBorard)) {
        $BoardID = insert_tad_discuss_board($newBorard);
    }

    $setupSort = tad_discuss_cbox_setup_max_sort();

    $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_discuss_cbox_setup') . '` (`setupName`, `setupRule`, `BoardID`, `setupSort`) VALUES (?, ?, ?, ?)';
    Utility::query($sql, 'ssii', [$setupName, $setupRule, $BoardID, $setupSort]) or Utility::web_error($sql, __FILE__, __LINE__);

    return $BoardID;
}

//自動取得tad_discuss_cbox_setup的最新排序
function tad_discuss_cbox_setup_max_sort()
{
    global $xoopsDB;
    $sql    = 'SELECT MAX(`setupSort`) FROM `' . $xoopsDB->prefix('tad_discuss_cbox_setup') . '`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    list($sort) = $xoopsDB->fetchRow($result);

    return ++$sort;
}

//列出所有tad_discuss資料
function list_tad_discuss($DefBoardID = null)
{
    global $xoopsDB, $xoopsModule, $xoopsUser, $xoopsModuleConfig, $xoopsTpl;
    $myts = \MyTextSanitizer::getInstance();
    //取得本模組編號
    $module_id = $xoopsModule->mid();

    $uid    = $xoopsUser ? $xoopsUser->uid() : 0;
    $groups = $xoopsUser ? $xoopsUser->getGroups() : [XOOPS_GROUP_ANONYMOUS];

    $gpermHandler = xoops_getHandler('groupperm');
    $DefBoardID   = (int) $DefBoardID;
    if (empty($DefBoardID)) {
        // all.php：列出所有可讀看板的文章
        $BoardIDs = Tools::readableBoardIDs();
        if (empty($BoardIDs)) {
            header('location:index.php');
            exit;
        }
        $andBoardID = 'and a.BoardID IN (' . implode(',', $BoardIDs) . ')';
        $post       = false;
    } else {
        if (!$gpermHandler->checkRight('forum_read', $DefBoardID, $groups, $module_id)) {
            header('location:index.php');
            exit;
        }
        $andBoardID = "and a.BoardID='$DefBoardID'";
        $post       = $gpermHandler->checkRight('forum_post', $DefBoardID, $groups, $module_id);
    }
    $xoopsTpl->assign('post', $post);

    $sql        = 'select a.*,b.* from ' . $xoopsDB->prefix('tad_discuss') . ' as a left join ' . $xoopsDB->prefix('tad_discuss_board') . " as b on a.BoardID = b.BoardID where a.ReDiscussID='0' and b.BoardEnable='1' $andBoardID  order by a.LastTime desc";

    //Utility::getPageBar($原sql語法, 每頁顯示幾筆資料, 最多顯示幾個頁數選項);
    $PageBar = Utility::getPageBar($sql, $xoopsModuleConfig['show_discuss_amount'], 10);
    $bar     = $PageBar['bar'];
    $sql     = $PageBar['sql'];
    $total   = $PageBar['total'];

    $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $main_data = [];
    $i         = 1;
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        //以下會產生這些變數： $DiscussID , $ReDiscussID , $uid , $DiscussTitle , $DiscussContent , $DiscussDate , $BoardID , $LastTime , $Counter
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        $renum = get_re_num($DiscussID);
        $renum = empty($renum) ? '0' : $renum;

        if (empty($publisher)) {
            $uid_name = \XoopsUser::getUnameFromId($uid, 1);
            if (empty($uid_name)) {
                $uid_name = \XoopsUser::getUnameFromId($uid, 0);
            }
        } else {
            $uid_name = $myts->htmlSpecialChars($publisher);
        }

        //最後回應者
        $sql2    = 'SELECT `uid`,`publisher` FROM `' . $xoopsDB->prefix('tad_discuss') . '` WHERE `ReDiscussID`=? ORDER BY `DiscussDate` DESC LIMIT 0,1';
        $result2 = Utility::query($sql2, 'i', [$DiscussID]) or Utility::web_error($sql2);

        list($last_uid, $last_uid_name) = $xoopsDB->fetchRow($result2);
        $last_uid_name = $myts->htmlSpecialChars((string) $last_uid_name);
        if (empty($last_uid_name)) {
            if (empty($last_uid)) {
                $last_uid_name = $uid_name;
            } else {
                $last_uid_name = \XoopsUser::getUnameFromId($last_uid, 1);
                if (empty($last_uid_name)) {
                    $last_uid_name = \XoopsUser::getUnameFromId($last_uid, 0);
                }
            }
        }

        $LastTime    = date('Y-m-d H:i:s', xoops_getUserTimestamp(strtotime($LastTime)));
        $LastTime    = mb_substr($LastTime, 0, 16);
        $DiscussDate = date('Y-m-d H:i:s', xoops_getUserTimestamp(strtotime($DiscussDate)));
        $DiscussDate = mb_substr($DiscussDate, 0, 16);

        $isPublic   = Tools::isPublic($onlyTo, $uid, $BoardID);
        $onlyToName = Tools::getOnlyToName($onlyTo);

        $DiscussTitle = $myts->htmlSpecialChars($DiscussTitle);
        $DiscussTitle = Tools::smiley($DiscussTitle);

        $main_data[$i]['LastTime']      = $LastTime;
        $main_data[$i]['DiscussID']     = $DiscussID;
        $main_data[$i]['BoardID']       = $BoardID;
        $main_data[$i]['DiscussTitle']  = $isPublic ? $DiscussTitle : sprintf(_MD_TADDISCUS_ONLYTO, $onlyToName);
        $main_data[$i]['uid_name']      = $uid_name;
        $main_data[$i]['renum']         = $renum;
        $main_data[$i]['DiscussDate']   = $DiscussDate;
        $main_data[$i]['LastTime']      = $LastTime;
        $main_data[$i]['last_uid_name'] = $last_uid_name;
        $main_data[$i]['isPublic']      = $isPublic;
        $main_data[$i]['onlyTo']        = $onlyTo;
        $i++;
    }

    $xoopsTpl->assign('main_data', $main_data);
    $xoopsTpl->assign('DefBoardID', $DefBoardID);

    $post_tool = ($post and !empty($DefBoardID)) ? "<a href='{$_SERVER['PHP_SELF']}?op=tad_discuss_form&BoardID=$DefBoardID' class='btn btn-default btn-secondary'><img src='images/edit.png' align='absmiddle' hspace=4 alt='" . _MD_TADDISCUS_ADD_DISCUSS . "'>" . _MD_TADDISCUS_ADD_DISCUSS . '</a>' : '';

    $FooTable   = new FooTable();
    $FooTableJS = $FooTable->render();

    $ShowBoardTitle = '';
    if (!empty($DefBoardID)) {
        $ShowBoardTitle = get_board_title($DefBoardID);
    }

    $xoopsTpl->assign('FooTableJS', $FooTableJS);
    $xoopsTpl->assign('post_tool', $post_tool);
    $xoopsTpl->assign('bar', $bar);
    $xoopsTpl->assign('ShowBoardTitle', $ShowBoardTitle);
}

//討論區標題
function get_board_title($DefBoardID = '')
{
    global $TadUpFiles;
    if (empty($DefBoardID)) {
        return;
    }

    $Board = Tools::get_tad_discuss_board($DefBoardID);
    //$pic=get_pic_file('BoardID' , $Board['BoardID'] , 1 , 'thumb');
    $TadUpFiles->set_col('BoardID', $DefBoardID);
    $pic  = $TadUpFiles->get_pic_file('thumb'); //thumb 小圖, images 大圖（default）, file 檔案
    $pic  = empty($pic) ? XOOPS_URL . '/modules/tad_discuss/images/board.png' : $pic;
    // 看板標題存的是原始值；BoardDesc 是編輯器的 HTML，不跳脫
    $Board['BoardTitle'] = htmlspecialchars((string) $Board['BoardTitle'], ENT_QUOTES, 'UTF-8');
    $main = "<div style='width:90px;height:60px;background: transparent url($pic) no-repeat center top;-moz-border-radius: 5px;-khtml-border-radius: 5px;-webkit-border-radius: 5px;border-radius: 5px;position:relative;float:left;margin:0px 10px 6px 0px;' alt='{$Board['BoardTitle']}' title='{$Board['BoardTitle']}'></div>{$Board['BoardTitle']}<div style='font-size: 80%;color:gray;font-weight:normal;cursor:pointer;' onClick=\"location.href='discuss.php?BoardID={$DefBoardID}'\">{$Board['BoardDesc']}</div><div style='clear:both'></div>";

    return $main;
}

//以流水號取得某筆tad_discuss資料
function get_tad_discuss($DiscussID = '')
{
    global $xoopsDB;
    if (empty($DiscussID)) {
        return;
    }

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_discuss') . '` WHERE `DiscussID` =?';
    $result = Utility::query($sql, 'i', [$DiscussID]) or Utility::web_error($sql, __FILE__, __LINE__);

    $data = $xoopsDB->fetchArray($result);

    return $data;
}

//取得文章數量
function get_board_num($BoardID = '', $onlyMainDiscuss = true)
{
    global $xoopsDB;
    if (empty($BoardID)) {
        return 0;
    }

    $andMainDiscuss = ($onlyMainDiscuss) ? "AND `ReDiscussID` = 0" : '';
    $sql            = 'SELECT COUNT(*) FROM `' . $xoopsDB->prefix('tad_discuss') . '` WHERE `BoardID`=? ' . $andMainDiscuss;
    $result         = Utility::query($sql, 'i', [$BoardID]) or Utility::web_error($sql, __FILE__, __LINE__);

    list($counter) = $xoopsDB->fetchRow($result);

    return $counter;
}

//取得回覆數量
function get_re_num($DiscussID = '')
{
    global $xoopsDB;
    if (empty($DiscussID)) {
        return 0;
    }

    $sql    = 'SELECT COUNT(*) FROM `' . $xoopsDB->prefix('tad_discuss') . '` WHERE `ReDiscussID`=?';
    $result = Utility::query($sql, 'i', [$DiscussID]) or Utility::web_error($sql, __FILE__, __LINE__);

    list($counter) = $xoopsDB->fetchRow($result);

    return $counter;
}

//是否有管理權（或由自己發布的），判斷是否要秀出管理工具
function isMine($discuss_uid = null, $BoardID = null)
{
    global $xoopsUser, $tad_discuss_adm;
    if (empty($xoopsUser)) {
        return false;
    }

    if ($BoardID) {
        $board           = Tools::get_tad_discuss_board($BoardID);
        $BoardManagerArr = explode(',', $board['BoardManager']);
    } else {
        $BoardManagerArr = [];
    }
    $uid = $xoopsUser->uid();

    if ($tad_discuss_adm) {
        return true;
    } elseif (in_array($uid, $BoardManagerArr)) {
        return true;
    } elseif ($uid == $discuss_uid) {
        return true;
    }

    return false;
}

//取得版主姓名
function getBoardManager($BoardID = '', $mode = '')
{
    if (empty($BoardID)) {
        return false;
    }

    $board           = Tools::get_tad_discuss_board($BoardID);
    $BoardManagerArr = explode(',', $board['BoardManager']);
    foreach ($BoardManagerArr as $uid) {
        $BoardManagerName = \XoopsUser::getUnameFromId($uid, 1);
        if (empty($BoardManagerName)) {
            $BoardManagerName = \XoopsUser::getUnameFromId($uid, 0);
        }

        $name[] = "<a href='" . XOOPS_URL . "/userinfo.php?uid={$uid}'>{$BoardManagerName}</a>";
    }

    return $name;
}

//更新刪除時是否限制身份
function onlyMineDiscuss($DiscussID = '')
{
    global $xoopsUser, $tad_discuss_adm;
    $uid             = is_object($xoopsUser) ? $xoopsUser->uid() : '0';
    $Discuss         = get_tad_discuss($DiscussID);
    $board           = Tools::get_tad_discuss_board($Discuss['BoardID']);
    $BoardManagerArr = explode(',', $board['BoardManager']);

    if ($tad_discuss_adm) {
        return;
    } elseif (in_array($uid, $BoardManagerArr)) {
        return;
    }

    return "AND `uid`=$uid";
}

//刪除tad_discuss某筆資料資料
function delete_tad_discuss($DiscussID = '', $force = false)
{
    global $xoopsDB, $xoopsUser, $TadUpFiles, $tad_discuss_adm;

    if (!$xoopsUser) {
        return;
    }

    // $force 只給下方刪除整串回覆時用：主題已確認可刪，底下別人的回覆與附件一併刪除，不留孤兒資料
    $anduid = $force ? '' : onlyMineDiscuss($DiscussID);

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_discuss') . '` WHERE `DiscussID`=? ' . $anduid;
    if (Utility::query($sql, 'i', [$DiscussID], true, false, null, true)) {
        $TadUpFiles->set_col('DiscussID', $DiscussID); //若要整個刪除
        $TadUpFiles->del_files('', '', $force);

        $sql    = 'SELECT `DiscussID` FROM `' . $xoopsDB->prefix('tad_discuss') . '` WHERE `ReDiscussID`=?';
        $result = Utility::query($sql, 'i', [$DiscussID]) or Utility::web_error($sql, __FILE__, __LINE__);

        while (list($ReplyID) = $xoopsDB->fetchRow($result)) {
            delete_tad_discuss($ReplyID, true);
        }
    } else {
        // 沒刪到：管理員只可能是已被連帶刪除（後台批次刪除會遇到），略過即可；
        // 其他人是不是自己的文章，不要把 SQL 顯示給一般使用者
        if (!$tad_discuss_adm) {
            redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
        }
    }
}

//檢查是否有不當言論
function chk_spam($content = '')
{
    global $xoopsModuleConfig;
    $content = str_replace(['/', ' ', '\\', '-', '+', '.', '|'], ['', '', '', '', '', '', ''], $content);

    $keys = explode(',', $xoopsModuleConfig['spam_keyword']);
    foreach ($keys as $key) {
        // 空字串（未設定或多打逗號）會比對到任何內容，略過
        $key = trim($key);
        if ('' === $key) {
            continue;
        }
        $strpos = mb_strpos($content, $key);
        if (false !== $strpos) {
            return true;
        }
    }

    return false;
}

//新增資料到tad_discuss中
function insert_tad_discuss($nl2br = false)
{
    global $xoopsDB, $xoopsUser, $TadUpFiles;

    $referer = (string) ($_SERVER['HTTP_REFERER'] ?? '');
    if (strpos($referer, XOOPS_URL . '/modules/tad_discuss/discuss.php') === false and strpos($referer, XOOPS_URL . '/modules/tad_discuss/post.php?BoardID=') === false) {
        //如果不是從討論區進來的，則不檢查
        redirect_header($_SERVER['PHP_SELF'], 3, htmlspecialchars($referer, ENT_QUOTES, 'UTF-8') . " 為不合法來源，請從討論區進來");
        return;
        // header('location:' . XOOPS_URL . '/modules/tad_discuss/index.php');
        // exit;
    }

    $memberHandler = xoops_getHandler('member');

    $uid = ($xoopsUser) ? $xoopsUser->uid() : 0;
    if (empty($uid)) {
        redirect_header('index.php', 3, _MD_TADDISCUS_PLEASE_LOGIN);
    }

    $myts = \MyTextSanitizer::getInstance();

    $myip        = Tools::getUserRealIP();
    $ReDiscussID = isset($_POST['ReDiscussID']) ? (int) $_POST['ReDiscussID'] : 0;
    //$now=date('Y-m-d H:i:s',xoops_getUserTimestamp(time()));
    $Discuss      = get_tad_discuss($ReDiscussID);
    $DiscussTitle = empty($_POST['DiscussTitle']) ? 'RE:' . $Discuss['DiscussTitle'] : $_POST['DiscussTitle'];
    // 發布者名稱一律取自登入者，不信任表單欄位
    $publisher    = $xoopsUser->name('n') ?: $xoopsUser->uname('n');
    $BoardID      = (int) $_POST['BoardID'];
    // 回覆時看板以原討論串為準
    if (!empty($ReDiscussID)) {
        // 只能回覆主題，且看得到該主題（不能往別人的悄悄話裡回覆）
        if (empty($Discuss) || !empty($Discuss['ReDiscussID']) || !Tools::isPublic($Discuss['onlyTo'], $Discuss['uid'], $Discuss['BoardID'])) {
            redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
        }
        $BoardID = (int) $Discuss['BoardID'];
    }

    global $xoopsModule;
    $gpermHandler = xoops_getHandler('groupperm');
    // 停用的看板不可發文
    $Board = Tools::get_tad_discuss_board($BoardID);
    if (empty($Board) || '1' != $Board['BoardEnable'] || !$gpermHandler->checkRight('forum_post', $BoardID, $xoopsUser->getGroups(), $xoopsModule->mid())) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    $DiscussContent = Wcag::amend($_POST['DiscussContent']);
    if ($nl2br) {
        $DiscussContent = nl2br($DiscussContent);
    }

    if (chk_spam($DiscussTitle)) {
        redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADDISCUS_FOUND_SPAM);
    }

    if (chk_spam($DiscussContent)) {
        redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADDISCUS_FOUND_SPAM);
    }

    $onlyTo = '';
    $only_root = (string) ($_POST['only_root'] ?? '');
    // 悄悄話主題底下的回覆一律私密，不論表單有沒有勾選
    if (!empty($ReDiscussID) && !empty($Discuss['onlyTo'])) {
        $only_root = '1';
    }
    if ('1' === $only_root and !empty($ReDiscussID)) {
        $onlyTo = $Discuss['uid'];
    } elseif ('1' === $only_root) {
        $adminusers = $memberHandler->getUsersByGroup(1);
        $onlyTo     = implode(',', $adminusers);
    }

    $time = date('Y-m-d H:i:s');
    $sql  = 'INSERT INTO `' . $xoopsDB->prefix('tad_discuss') . '` (`ReDiscussID`, `uid`, `publisher`, `DiscussTitle`, `DiscussContent`, `DiscussDate`, `BoardID`, `LastTime`, `Counter`, `FromIP`, `onlyTo`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?)';
    Utility::query($sql, 'iissssisss', [$ReDiscussID, $uid, $publisher, $DiscussTitle, $DiscussContent, $time, $BoardID, $time, $myip, $onlyTo]) or Utility::web_error($sql, __FILE__, __LINE__);

    //取得最後新增資料的流水編號
    $DiscussID = $xoopsDB->getInsertId();

    if ($xoopsUser) {
        $xoopsUser->incrementPost();
    }

    $TadUpFiles->set_col('DiscussID', $DiscussID);
    $TadUpFiles->upload_file('upfile', 1024, 120, null, '', true);

    $ToDiscussID = $DiscussID;
    if (!empty($ReDiscussID)) {
        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_discuss') . '` SET `LastTime` = ? WHERE `DiscussID` = ? OR `ReDiscussID` = ?';
        Utility::query($sql, 'sii', [$time, $ReDiscussID, $ReDiscussID]) or Utility::web_error($sql, __FILE__, __LINE__);

        $ToDiscussID = $ReDiscussID;
    }

    // 悄悄話（含回覆到悄悄話主題）不寄通知，避免把內容寄給非對象
    // 其餘只寄給對該看板有讀取權限的訂閱者；看板與標題使用已驗證的值，不放發文者 IP
    $isPrivate = '' !== $onlyTo || (!empty($ReDiscussID) && !empty($Discuss['onlyTo']));
    if (!$isPrivate) {
        $extra_tags['DISCUSS_TITLE']   = $myts->htmlSpecialChars($DiscussTitle);
        $extra_tags['DISCUSS_CONTENT'] = strip_tags($DiscussContent);
        $extra_tags['DISCUSS_UID']     = $uid;
        $extra_tags['DISCUSS_URL']     = XOOPS_URL . "/modules/tad_discuss/discuss.php?DiscussID={$ToDiscussID}&BoardID={$BoardID}";
        Tools::notify('global', 0, 'new_discuss', $extra_tags, $BoardID);

        $extra_tags['BOARD_TITLE'] = $myts->htmlSpecialChars($Board['BoardTitle']);
        Tools::notify('board', $BoardID, 'new_board_discuss', $extra_tags, $BoardID);
    }

    if (!empty($ReDiscussID)) {
        return $ReDiscussID;
    }

    return $DiscussID;
}
