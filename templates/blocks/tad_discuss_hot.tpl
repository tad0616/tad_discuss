<{$block.HotFooTableJS}>
<div class="table-responsive" tabindex="0" aria-label="<{$smarty.const._MB_TADDISCUS_HOT_LIST}>">
<table id="hot_discuss" class="table outer">
    <caption class="visually-hidden" style="caption-side: top;"><{$smarty.const._MB_TADDISCUS_HOT_LIST}></caption>
    <thead>
      <tr>
        <th scope="col" id="hot_board_title"><{$smarty.const._MB_TADDISCUS_BOARDTITLE}></th>
        <th scope="col" id="hot_discuss_title" data-class='expand'><{$smarty.const._MB_TADDISCUS_DISCUSSTITLE}></th>
        <th scope="col" id="hot_discuss_re" class="text-center" data-hide='phone'><{$smarty.const._MB_TADDISCUS_DISCUSSRE}></th>
        <th scope="col" id="hot_discuss_uid" data-hide='phone'><{$smarty.const._MB_TADDISCUS_UID}></th>
        <th scope="col" id="hot_discuss_last_re" data-hide='phone'><{$smarty.const._MB_TADDISCUS_LAST_RE}></th>
      </tr>
    </thead>
  <tbody>

  <{foreach item=discuss from=$block.discuss}>
    <tr class="<{$discuss.class}>">
      <td headers="hot_board_title"><a href="<{$xoops_url}>/modules/tad_discuss/discuss.php?BoardID=<{$discuss.BoardID}>"><{$discuss.ShowBoardTitle|escape:'html'}></a></td>
      <td headers="hot_discuss_title">
        <{if $discuss.isPublic|default:false}>
          <img src="<{$xoops_url}>/modules/tad_discuss/images/greenpoint.gif" alt="" aria-hidden="true" class="img-fluid me-1">
        <{else}>
          <img src="<{$xoops_url}>/modules/tad_discuss/images/lock.png" alt="<{$smarty.const._MB_TADDISCUS_PRIVATE}>" class="img-fluid me-1">
        <{/if}><a href="<{$xoops_url}>/modules/tad_discuss/discuss.php?DiscussID=<{$discuss.DiscussID}>&BoardID=<{$discuss.BoardID}>" style="color:#333333;"><{$discuss.showDiscussTitle}></a>
      </td>
      <td headers="hot_discuss_re" class="text-center">
        <{$discuss.renum}>
      </td>
      <td headers="hot_discuss_uid">
        <div class="small" style="color:#595959;"><{$discuss.DiscussDate}></div>
        <div><{if $discuss.uid|default:false}><a href="<{$xoops_url}>/userinfo.php?uid=<{$discuss.uid}>"><{$discuss.uid_name}></a><{else}><{$discuss.uid_name}><{/if}></div>
      </td>
      <td headers="hot_discuss_last_re">
        <div class="small" style="color:#595959;"><{$discuss.LastTime}></div>
        <div><{if $discuss.last_uid|default:false}><a href="<{$xoops_url}>/userinfo.php?uid=<{$discuss.last_uid}>"><{$discuss.last_uid_name}></a><{else}><{$discuss.last_uid_name}><{/if}></div>
      </td>
    </tr>
  <{/foreach}>

  </tbody>
</table>
</div>
