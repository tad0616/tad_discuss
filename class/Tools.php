<?php

namespace XoopsModules\Tad_discuss;

use XoopsModules\Tadtools\Utility;

class Tools
{

    //悄悄話檢查
    public static function isPublic($onlyTo = '', $publisher_uid = 0, $BoardID = null)
    {
        global $xoopsUser, $tad_discuss_adm;
        if (empty($onlyTo)) {
            return true;
        }

        if (empty($xoopsUser)) {
            return false;
        }

        // 區塊與站內搜尋不會載入 function.php，$tad_discuss_adm 未設定時自行判斷
        // 一定要帶本模組 mid：不帶時 isAdmin() 檢查的是「目前頁面」的模組（區塊放在別的模組頁面時會誤判）
        if ($tad_discuss_adm ?? $xoopsUser->isAdmin(xoops_getHandler('module')->getByDirname('tad_discuss')->mid())) {
            return true;
        }

        $onlyToArr = explode(',', $onlyTo);
        $now_uid   = $xoopsUser->uid();

        if (in_array($now_uid, $onlyToArr)) {
            return true;
        }

        if ($publisher_uid == $now_uid) {
            return true;
        }

        if ($BoardID) {
            $board           = self::get_tad_discuss_board($BoardID);
            $BoardManagerArr = explode(',', $board['BoardManager']);
            if (in_array($now_uid, $BoardManagerArr)) {
                return true;
            }
        }

        return false;
    }

    // 表情代碼 [s01.gif] 轉成圖片；只認實際的檔名格式（原本兩次 str_replace 可組出 [s/../任意站內路徑.gif]，或留下未閉合的 <img）
    public static function smiley($text = '')
    {
        return preg_replace('/\[(s\d{1,3})\.gif\]/', "<img src='" . XOOPS_URL . "/modules/tad_discuss/images/smiles/$1.gif' alt='emoji' class='emoji'>", (string) $text);
    }

    //將悄悄話的對象轉換為真實姓名
    public static function getOnlyToName($onlyTo = '')
    {
        global $xoopsDB;
        if (empty($onlyTo)) {
            return;
        }

        // onlyTo 是逗號分隔的 uid，逐一綁定（綁成單一字串只會查到第一位）
        $uids = array_values(array_filter(array_map('intval', explode(',', $onlyTo))));
        if (empty($uids)) {
            return '';
        }
        $sql    = 'SELECT `name`, `uname` FROM `' . $xoopsDB->prefix('users') . '` WHERE `uid` IN(' . implode(',', array_fill(0, count($uids), '?')) . ')';
        $result = Utility::query($sql, str_repeat('i', count($uids)), $uids) or Utility::web_error($sql, __FILE__, __LINE__);

        // 呼叫端都直接放進 HTML，這裡先跳脫
        $allname = [];
        while (list($name, $uname) = $xoopsDB->fetchRow($result)) {
            $allname[] = htmlspecialchars((string) (empty($name) ? $uname : $name), ENT_QUOTES, 'UTF-8');
        }
        $nameStr = implode(' , ', $allname);

        return $nameStr;
    }

    //以流水號取得某筆tad_discuss_board資料
    public static function get_tad_discuss_board($BoardID = '')
    {
        global $xoopsDB;
        if (empty($BoardID)) {
            return;
        }

        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_discuss_board') . '` WHERE `BoardID` = ?';
        $result = Utility::query($sql, 'i', [$BoardID]) or Utility::web_error($sql, __FILE__, __LINE__);

        $data = $xoopsDB->fetchArray($result);

        return $data;
    }

    // 目前使用者可讀（forum_read）且已啟用的看板編號，供區塊與搜尋過濾
    public static function readableBoardIDs()
    {
        global $xoopsDB, $xoopsUser;
        static $ids = null;
        if (null !== $ids) {
            return $ids;
        }

        $groups       = $xoopsUser ? $xoopsUser->getGroups() : [XOOPS_GROUP_ANONYMOUS];
        $module_id    = xoops_getHandler('module')->getByDirname('tad_discuss')->mid();
        $gpermHandler = xoops_getHandler('groupperm');

        $sql    = 'SELECT `BoardID` FROM `' . $xoopsDB->prefix('tad_discuss_board') . '` WHERE `BoardEnable`=?';
        $result = Utility::query($sql, 's', ['1']) or Utility::web_error($sql, __FILE__, __LINE__);

        // ponytail: 每個看板一次 checkRight（與 discuss.php 同一套判斷，含站長群組放行）；看板很多時改用 getItemIds
        $ids = [];
        while (list($BoardID) = $xoopsDB->fetchRow($result)) {
            if ($gpermHandler->checkRight('forum_read', $BoardID, $groups, $module_id)) {
                $ids[] = (int) $BoardID;
            }
        }

        return $ids;
    }

    // 目前使用者看得到這篇文章嗎（看板可讀且不是別人的悄悄話）
    public static function canReadDiscuss($DiscussID = 0)
    {
        global $xoopsDB;
        // 回覆要連父主題一起判斷：父主題是悄悄話時，舊資料的回覆可能沒有 onlyTo
        $sql    = 'SELECT a.`BoardID`, a.`uid`, a.`onlyTo`, b.`uid` AS `puid`, b.`onlyTo` AS `ponlyTo` FROM `' . $xoopsDB->prefix('tad_discuss') . '` AS a LEFT JOIN `' . $xoopsDB->prefix('tad_discuss') . '` AS b ON b.`DiscussID` = a.`ReDiscussID` WHERE a.`DiscussID` =?';
        $result = Utility::query($sql, 'i', [$DiscussID]) or Utility::web_error($sql, __FILE__, __LINE__);
        $row    = $xoopsDB->fetchArray($result);

        return $row && in_array((int) $row['BoardID'], self::readableBoardIDs(), true)
            && self::isPublic($row['onlyTo'], $row['uid'], $row['BoardID'])
            && (null === $row['puid'] || self::isPublic($row['ponlyTo'], $row['puid'], $row['BoardID']));
    }

    // 附件所屬的文章或看板目前使用者可讀嗎
    // ponytail: 只管 tufdl 下載入口；上傳目錄若可直接以網址存取，需另由伺服器設定保護
    public static function canReadFile($files_sn = 0)
    {
        global $xoopsDB;
        $sql    = 'SELECT `col_name`, `col_sn` FROM `' . $xoopsDB->prefix('tad_discuss_files_center') . '` WHERE `files_sn` =?';
        $result = Utility::query($sql, 'i', [$files_sn]) or Utility::web_error($sql, __FILE__, __LINE__);
        $row    = $xoopsDB->fetchArray($result);
        if (!$row) {
            return false;
        }
        if ('DiscussID' === $row['col_name']) {
            return self::canReadDiscuss((int) $row['col_sn']);
        }
        if ('BoardID' === $row['col_name']) {
            return in_array((int) $row['col_sn'], self::readableBoardIDs(), true);
        }

        return false;
    }

    // 發送通知，但只寄給對該看板有 forum_read 的訂閱者（核心 triggerEvent 不檢查項目權限）
    // ponytail: 每位訂閱者查一次群組；訂閱者很多時改為一次查出可讀群組的成員
    public static function notify($category, $item_id, $event, $extra_tags, $BoardID)
    {
        global $xoopsModule;
        $module_id           = $xoopsModule->mid();
        $notificationHandler = xoops_getHandler('notification');
        $memberHandler       = xoops_getHandler('member');
        $gpermHandler        = xoops_getHandler('groupperm');

        $criteria = new \CriteriaCompo(new \Criteria('not_modid', $module_id));
        $criteria->add(new \Criteria('not_category', $category));
        $criteria->add(new \Criteria('not_itemid', (int) $item_id));
        $criteria->add(new \Criteria('not_event', $event));

        $uids = [];
        foreach ($notificationHandler->getObjects($criteria) as $notification) {
            $uid = (int) $notification->getVar('not_uid');
            if ($gpermHandler->checkRight('forum_read', $BoardID, $memberHandler->getGroupsByUser($uid), $module_id)) {
                $uids[] = $uid;
            }
        }

        // user_list 為空陣列時核心會寄給所有訂閱者，所以沒有可讀者就不呼叫
        if ($uids) {
            $notificationHandler->triggerEvent($category, $item_id, $event, $extra_tags, $uids, null, 0);
        }
    }

    // 只信任 REMOTE_ADDR；HTTP_CLIENT_IP／X-Forwarded-For 可由用戶端任意偽造
    // ponytail: 站台若改放到反向代理後方，需改為只在來源是信任的代理時才讀 X-Forwarded-For
    public static function getUserRealIP()
    {
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    // 輸出文章內容前以 HTMLPurifier 過濾 XSS（相容 XOOPS 2.7.x 與 2.5.11）
    public static function purify($html = '')
    {
        static $purifier = null;
        if ('' === (string) $html) {
            return '';
        }

        if (null === $purifier) {
            if (!class_exists('HTMLPurifier')) {
                // 2.7.x 放在 composer vendor；2.5.11 隨 Protector 附帶
                foreach ([
                    XOOPS_TRUST_PATH . '/vendor/ezyang/htmlpurifier/library/HTMLPurifier.auto.php',
                    XOOPS_TRUST_PATH . '/modules/protector/library/HTMLPurifier.auto.php',
                ] as $file) {
                    if (is_file($file)) {
                        require_once $file;
                        break;
                    }
                }
            }
            if (!class_exists('HTMLPurifier')) {
                $purifier = false;
            } else {
                $config = \HTMLPurifier_Config::createDefault();
                $config->set('Core.Encoding', 'UTF-8');
                // ponytail: 不寫定義快取，每次請求重建一次（約數十 ms）；變慢時改設 Cache.SerializerPath 到 XOOPS_CACHE_PATH
                $config->set('Cache.DefinitionImpl', null);
                $config->set('Attr.AllowedFrameTargets', ['_blank', '_self', '_parent', '_top']);
                // ponytail: 只放行常見影片／地圖嵌入，其他 iframe 會被移除；需要時擴充此白名單
                $config->set('HTML.SafeIframe', true);
                $config->set('URI.SafeIframeRegexp', '%^(https?:)?//(www\.youtube(-nocookie)?\.com/embed/|player\.vimeo\.com/video/|www\.google\.com/maps/embed)%');
                $purifier = new \HTMLPurifier($config);
            }
        }

        // 找不到 HTMLPurifier 時全部跳脫，寧可顯示原始碼也不輸出未過濾的 HTML
        return $purifier ? $purifier->purify($html) : htmlspecialchars($html, ENT_QUOTES, 'UTF-8');
    }

}
