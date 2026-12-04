<?php

namespace XoopsModules\Tad_discuss;

use XoopsModules\Tadtools\Utility;

/*
Update Class Definition

You may not change or alter any portion of this comment or credits of
supporting developers from this source code or any supporting source code
which is considered copyrighted (c) material of the original comment or credit
authors.

This program is distributed in the hope that it will be useful, but
WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

/**
 * @license      http://www.fsf.org/copyleft/gpl.html GNU public license
 * @copyright    https://xoops.org 2001-2017 &copy; XOOPS Project
 * @author       Mamba <mambax7@gmail.com>
 */

/**
 * Class Update
 */
class Update
{

    // 新增全文檢索
    public static function checkFulltextIndex()
    {
        global $xoopsDB;
        $sql = "SHOW INDEX FROM `" . $xoopsDB->prefix('tad_discuss') . "` WHERE Index_type = 'FULLTEXT'";
        $result = $xoopsDB->query($sql);

        if ($xoopsDB->getRowsNum($result) == 0) {
            $sql = "ALTER TABLE `" . $xoopsDB->prefix('tad_discuss') . "` ADD FULLTEXT INDEX ft_discuss (DiscussTitle, DiscussContent) WITH PARSER ngram";
            $xoopsDB->queryF($sql);
        }
    }

    //新增悄悄話欄位
    public static function chk_chk1()
    {
        global $xoopsDB;
        $sql = 'SELECT count(`onlyTo`) FROM ' . $xoopsDB->prefix('tad_discuss');
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return true;
        }

        return false;
    }

    public static function go_update1()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE ' . $xoopsDB->prefix('tad_discuss') . " ADD `onlyTo` VARCHAR(255) NOT NULL DEFAULT ''";
        $xoopsDB->queryF($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        return true;
    }

    //新增父討論區
    public static function chk_chk2()
    {
        global $xoopsDB;
        $sql = 'SELECT count(`ofBoardID`) FROM ' . $xoopsDB->prefix('tad_discuss_board');
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return true;
        }

        return false;
    }

    public static function go_update2()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE ' . $xoopsDB->prefix('tad_discuss_board') . ' ADD `ofBoardID` SMALLINT(6) UNSIGNED NOT NULL DEFAULT 0 AFTER `BoardID`';
        $xoopsDB->queryF($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        return true;
    }

    //新增發布者姓名
    public static function chk_chk3()
    {
        global $xoopsDB;
        $sql = 'SELECT count(`publisher`) FROM ' . $xoopsDB->prefix('tad_discuss');
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return true;
        }

        return false;
    }

    public static function go_update3()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE ' . $xoopsDB->prefix('tad_discuss') . " ADD `publisher` VARCHAR(255) NOT NULL DEFAULT '' AFTER `uid`";
        $xoopsDB->queryF($sql);
        $sql = 'SELECT `uid` FROM ' . $xoopsDB->prefix('tad_discuss') . ' GROUP BY uid';
        $result = $xoopsDB->query($sql);
        while (list($uid) = $xoopsDB->fetchRow($result)) {
            $publisher = self::get_name_from_uid($uid);
            if ($publisher) {
                $sql = 'UPDATE `' . $xoopsDB->prefix('tad_discuss') . '` SET `publisher`=? WHERE `uid`=?';
                Utility::query($sql, 'si', [$publisher, $uid]);
            }
        }

        return true;
    }

    //新增original_filename欄位
    public static function chk_chk4()
    {
        global $xoopsDB;
        $sql = 'SELECT count(`original_filename`) FROM ' . $xoopsDB->prefix('tad_discuss_files_center');
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return true;
        }

        return false;
    }

    public static function go_update4()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE ' . $xoopsDB->prefix('tad_discuss_files_center') . "
        ADD `original_filename` VARCHAR(255) NOT NULL DEFAULT '',
        ADD `hash_filename` VARCHAR(255) NOT NULL DEFAULT '',
        ADD `sub_dir` VARCHAR(255) NOT NULL DEFAULT ''";
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/system/admin.php?fct=modulesadmin', 30, $xoopsDB->error());

        $sql = 'update ' . $xoopsDB->prefix('tad_discuss_files_center') . ' set
        `original_filename`=`description`';
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/system/admin.php?fct=modulesadmin', 30, $xoopsDB->error());
    }

    public static function get_name_from_uid($uid = '')
    {
        global $xoopsDB;
        $sql = 'SELECT `uname`, `name` FROM `' . $xoopsDB->prefix('users') . '` WHERE `uid` =?';
        $result = Utility::query($sql, 'i', [$uid]) or Utility::web_error($sql, __FILE__, __LINE__);
        list($uname, $name) = $xoopsDB->fetchRow($result);
        if (!empty($name)) {
            return $name;
        }

        return $uname;
    }

    // 舊版 copycbox 匯入時 publisher 存成已跳脫字串（如 O&#039;Brien），現在輸出會再跳脫一次，還原為原始值
    public static function fix_escaped_publisher()
    {
        global $xoopsDB;
        $table = $xoopsDB->prefix('tad_discuss');
        // ponytail: 用實體樣式判斷是否跳脫過；真名剛好含「&amp;」這類字面文字會被誤還原，機率極低
        $sql    = "SELECT DISTINCT `publisher` FROM `{$table}` WHERE `publisher` REGEXP '&(amp|lt|gt|quot|#0?39);'";
        $result = $xoopsDB->queryF($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        while (list($old) = $xoopsDB->fetchRow($result)) {
            $new = htmlspecialchars_decode($old, ENT_QUOTES);
            $sql = "UPDATE `{$table}` SET `publisher` = ? WHERE BINARY `publisher` = ?";
            Utility::query($sql, 'ss', [$new, $old]) or Utility::web_error($sql, __FILE__, __LINE__);
        }
    }

    //新增設定表格
    public static function chk_chk5()
    {
        global $xoopsDB;
        $sql = 'SELECT count(*) FROM ' . $xoopsDB->prefix('tad_discuss_cbox_setup');
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return true;
        }

        return false;
    }

    public static function go_update5()
    {
        global $xoopsDB;

        $sql = 'CREATE TABLE `' . $xoopsDB->prefix('tad_discuss_cbox_setup') . "` (
        `setupID` SMALLINT(6) UNSIGNED NOT NULL AUTO_INCREMENT,
        `setupName` VARCHAR(255) NOT NULL DEFAULT '',
        `setupRule` VARCHAR(255) NOT NULL DEFAULT '',
        `BoardID` SMALLINT(6) UNSIGNED NOT NULL DEFAULT 0,
        `setupSort` SMALLINT(6) UNSIGNED NOT NULL DEFAULT 0,
        PRIMARY KEY (`setupID`)
        ) ENGINE=MyISAM;";
        $xoopsDB->queryF($sql);
    }

    //修正uid欄位
    public static function chk_uid()
    {
        global $xoopsDB;
        $sql = "SELECT DATA_TYPE FROM INFORMATION_SCHEMA.COLUMNS
        WHERE table_schema = DATABASE() AND table_name = '" . $xoopsDB->prefix('tad_discuss') . "' AND COLUMN_NAME = 'uid'";
        $result = $xoopsDB->query($sql);
        list($type) = $xoopsDB->fetchRow($result);
        if ('smallint' === $type) {
            return true;
        }

        return false;
    }

    //執行更新
    public static function go_update_uid()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE `' . $xoopsDB->prefix('tad_discuss') . '` CHANGE `uid` `uid` MEDIUMINT(9) UNSIGNED NOT NULL DEFAULT 0';
        $xoopsDB->queryF($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        return true;
    }

    //修正col_sn欄位
    public static function chk_files_center()
    {
        global $xoopsDB;
        $sql = "SELECT DATA_TYPE FROM INFORMATION_SCHEMA.COLUMNS
        WHERE table_schema = DATABASE() AND table_name = '" . $xoopsDB->prefix('tad_discuss_files_center') . "' AND COLUMN_NAME = 'col_sn'";
        $result = $xoopsDB->query($sql);
        list($type) = $xoopsDB->fetchRow($result);
        if ('smallint' === $type) {
            return true;
        }

        return false;
    }

    //執行更新
    public static function go_update_files_center()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE `' . $xoopsDB->prefix('tad_discuss_files_center') . '` CHANGE `col_sn` `col_sn` MEDIUMINT(9) UNSIGNED NOT NULL DEFAULT 0';
        $xoopsDB->queryF($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        return true;
    }

    //更新BoardID為0的回覆留言
    public static function chk_chk6()
    {
        global $xoopsDB;
        $sql = 'SELECT count(*) FROM ' . $xoopsDB->prefix('tad_discuss') . ' WHERE BoardID=0';
        $result = $xoopsDB->query($sql);
        if (!$result) {
            return false;
        }
        list($count) = $xoopsDB->fetchRow($result);

        return $count > 0;
    }

    public static function go_update6()
    {
        global $xoopsDB;
        $sql = 'SELECT DiscussID,ReDiscussID FROM ' . $xoopsDB->prefix('tad_discuss') . ' WHERE BoardID=0';
        $result = $xoopsDB->query($sql);
        while (list($DiscussID, $ReDiscussID) = $xoopsDB->fetchRow($result)) {
            $sql2 = 'select BoardID from ' . $xoopsDB->prefix('tad_discuss') . " where DiscussID='$ReDiscussID'";
            $result2 = $xoopsDB->query($sql2);
            list($BoardID) = $xoopsDB->fetchRow($result2);

            $sql3 = 'update ' . $xoopsDB->prefix('tad_discuss') . " set BoardID='$BoardID' where DiscussID='$DiscussID'";
            $xoopsDB->query($sql3);
        }

        return true;
    }

    //新增檔案欄位
    public static function chk_fc_tag()
    {
        global $xoopsDB;
        $sql = 'SELECT count(`tag`) FROM ' . $xoopsDB->prefix('tad_discuss_files_center');
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return true;
        }

        return false;
    }

    public static function go_fc_tag()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE ' . $xoopsDB->prefix('tad_discuss_files_center') . "
        ADD `upload_date` DATETIME NOT NULL DEFAULT '1000-01-01 00:00:00' COMMENT '上傳時間',
        ADD `uid` MEDIUMINT(8) UNSIGNED NOT NULL DEFAULT 0 COMMENT '上傳者',
        ADD `tag` VARCHAR(255) NOT NULL DEFAULT '' COMMENT '註記'
        ";
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/system/admin.php?fct=modulesadmin', 30, $xoopsDB->error());
    }

    // 3.1 新增的查詢索引：資料表 => [索引名稱 => 欄位]
    // files_center 的 col_name 是 varchar(255)，utf8mb4 時超過 MyISAM 1000 bytes 鍵長上限，只索引前 50 字
    private static function indexList()
    {
        return [
            'tad_discuss'              => [
                'idx_re_date'       => '`ReDiscussID`, `DiscussDate`',
                'idx_board_re_last' => '`BoardID`, `ReDiscussID`, `LastTime`',
            ],
            'tad_discuss_files_center' => [
                'idx_col' => '`col_name`(50), `col_sn`',
            ],
        ];
    }

    // 檢查是否有尚未建立的索引
    public static function chk_indexes()
    {
        return [] !== self::missingIndexes();
    }

    // 建立尚未存在的索引；失敗時拋出例外，由 onUpdate 顯示錯誤
    public static function go_indexes()
    {
        global $xoopsDB;
        foreach (self::missingIndexes() as $table => $keys) {
            foreach ($keys as $key => $cols) {
                $sql = 'ALTER TABLE `' . $xoopsDB->prefix($table) . "` ADD INDEX `{$key}` ({$cols})";
                if (!$xoopsDB->queryF($sql)) {
                    throw new \RuntimeException("{$sql}: " . $xoopsDB->error());
                }
            }
        }

        return true;
    }

    private static function missingIndexes()
    {
        global $xoopsDB;
        $missing = [];
        foreach (self::indexList() as $table => $keys) {
            foreach ($keys as $key => $cols) {
                $sql = 'SHOW INDEX FROM `' . $xoopsDB->prefix($table) . '` WHERE `Key_name` = ' . $xoopsDB->quoteString($key);
                $result = $xoopsDB->queryF($sql);
                if ($result && 0 == $xoopsDB->getRowsNum($result)) {
                    $missing[$table][$key] = $cols;
                }
            }
        }

        return $missing;
    }

}
