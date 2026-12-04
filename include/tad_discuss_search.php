<?php
use XoopsModules\Tad_discuss\Tools;

if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tad_discuss\Tools')) {
    require XOOPS_ROOT_PATH . '/modules/tad_discuss/preloads/autoloader.php';
}

//討論留言搜尋程式
function tad_discuss_search($queryarray, $andor, $limit, $offset, $userid)
{
    global $xoopsDB;
    if (is_array($queryarray)) {
        foreach ($queryarray as $k => $v) {
            $arr[$k] = $xoopsDB->escape($v);
        }
        $queryarray = $arr;
    } else {
        $queryarray = [];
    }
    $BoardIDs = Tools::readableBoardIDs();
    if (empty($BoardIDs)) {
        return [];
    }
    $andor = 'OR' === strtoupper((string) $andor) ? 'OR' : 'AND';
    // 回覆連父主題（b）一起取回，父主題是看不到的悄悄話時整筆排除
    $sql = 'SELECT a.`DiscussID`, a.`DiscussTitle`, a.`DiscussDate`, a.`uid`, a.`BoardID`, a.`onlyTo`, b.`uid` AS `puid`, b.`onlyTo` AS `ponlyTo` FROM ' . $xoopsDB->prefix('tad_discuss') . ' AS a LEFT JOIN ' . $xoopsDB->prefix('tad_discuss') . ' AS b ON b.`DiscussID` = a.`ReDiscussID` WHERE a.`BoardID` IN (' . implode(',', $BoardIDs) . ')';
    if (0 != $userid) {
        $sql .= ' AND a.`uid`=' . (int) $userid . ' ';
    }
    if (is_array($queryarray) && $count = count($queryarray)) {
        $sql .= " AND ((a.`DiscussTitle` LIKE '%{$queryarray[0]}%'  OR a.`DiscussContent` LIKE '%{$queryarray[0]}%' )";
        for ($i = 1; $i < $count; $i++) {
            $sql .= " $andor ";
            $sql .= "(a.`DiscussTitle` LIKE '%{$queryarray[$i]}%' OR  a.`DiscussContent` LIKE '%{$queryarray[$i]}%' )";
        }
        $sql .= ') ';
    }
    $sql .= 'ORDER BY  a.`DiscussDate` DESC';
    $result = $xoopsDB->query($sql, $limit, $offset);
    $ret = [];
    $i = 0;
    while (false !== ($myrow = $xoopsDB->fetchArray($result))) {
        // ponytail: 悄悄話取回後才排除，該頁筆數可能少於 $limit；要精準分頁再改成 SQL 過濾
        if (!Tools::isPublic($myrow['onlyTo'], $myrow['uid'], $myrow['BoardID'])
            || (null !== $myrow['puid'] && !Tools::isPublic($myrow['ponlyTo'], $myrow['puid'], $myrow['BoardID']))) {
            continue;
        }
        $ret[$i]['image'] = 'images/cup.png';
        $ret[$i]['link'] = 'discuss.php?DiscussID=' . $myrow['DiscussID'];
        $ret[$i]['title'] = $myrow['DiscussTitle'];
        $ret[$i]['time'] = strtotime($myrow['DiscussDate']);
        $ret[$i]['uid'] = $myrow['uid'];
        $i++;
    }

    return $ret;
}
