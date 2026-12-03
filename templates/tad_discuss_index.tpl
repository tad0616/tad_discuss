<{$toolbar|default:''}>
<h3 class="sr-only visually-hidden"><{$smarty.const._MD_TADDISCUS_SMNAME1}></h3>
<{if $all_content|default:false}>
  <{$FooTableJS|default:''}>
  <div class="table-responsive" tabindex="0" aria-label="<{$smarty.const._MD_TADDISCUS_SMNAME1}>">
  <table class="table table-hover">
  <caption class="visually-hidden" style="caption-side: top;"><{$smarty.const._MD_TADDISCUS_SMNAME1}></caption>
  <thead>
  <tr>
    <th scope="col" id="discuss_BoardTitle" data-hide="phone"><{$smarty.const._MD_TADDISCUS_BOARD_NAME}></th>
    <th scope="col" id="discuss_BoardImg" data-class="expand"><{$smarty.const._MD_TADDISCUS_BOARD_INFO}></th>
    <th scope="col" id="discuss_uid_name" data-hide="phone"><{$smarty.const._MD_TADDISCUS_UID}></th>
    <th scope="col" id="discuss_renum" data-hide="phone"><{$smarty.const._MD_TADDISCUS_DISCUSSRE}></th>
  </tr>
  </thead>

  <{foreach item=bb from=$all_content}>
    <tbody>
      <tr style="background-color:#f0f0f0;">
        <td headers="discuss_BoardTitle" style="vertical-align:top;width:100px;">
          <div aria-hidden="true" style="width:90px;height:60px;background: transparent url(<{$bb.pic}>) no-repeat center top;-moz-border-radius: 5px;-khtml-border-radius: 5px;-webkit-border-radius: 5px;border-radius: 5px;position:relative;float:right;background-size: contain;"></div>
        </td>
        <td headers="discuss_BoardImg" colspan="3">
          <{if $bb.post|default:false}>
            <a href="discuss.php?op=tad_discuss_form&BoardID=<{$bb.BoardID}>" style="float:right;" class="btn btn-info"><{$smarty.const._MD_TADDISCUS_ADD_DISCUSS}></a>
          <{/if}>
          <a href="discuss.php?BoardID=<{$bb.BoardID}>" class="fs-5 fw-semibold"><{$bb.BoardTitle|escape:'html'}></a> <{$bb.fun}>
          <div class="small my-2">
            <img src="images/add.png" alt="" aria-hidden="true" class="img-fluid me-1"><{$bb.BoardNum}> / <img src="images/add.png" alt="" aria-hidden="true" class="img-fluid me-1"><{$bb.DiscussNum}> / <img src="images/cup.png" alt="" aria-hidden="true" class="img-fluid me-1"><{$smarty.const._MD_TADDISCUS_BOARDMANAGER}><{$smarty.const._TAD_FOR}><{$bb.BoardManager}>
          </div>
        </td>
      </tr>
      <{if $bb.list_tad_discuss|default:false}>
        <{foreach item=discuss from=$bb.list_tad_discuss}>
          <tr>
            <td headers="discuss_BoardTitle"></td>
            <td headers="discuss_BoardImg">
              <span class="small me-1" style="color:#595959;white-space:nowrap;"><{$discuss.LastTime}></span>
              <a href="discuss.php?DiscussID=<{$discuss.DiscussID}>&BoardID=<{$discuss.BoardID}>"><{$discuss.DiscussTitle}></a></td>
            <td headers="discuss_uid_name" class="text-right text-end"><{$discuss.uid_name}></td>
            <td headers="discuss_renum" class="text-center"><{$discuss.renum}></td>
          </tr>
        <{/foreach}>
      <{elseif $login}>
        <tr>
          <td headers="discuss_BoardTitle" colspan="4" style="border:none;text-align:right;">
            <a href="discuss.php?op=tad_discuss_form&BoardID=<{$bb.BoardID}>">
              <img src="images/add.png" alt="" aria-hidden="true" class="img-fluid me-1">
              <{$smarty.const._MD_TADDISCUS_DISCUSS_EMPTY}>
            </a>
          </td>
        </tr>
      <{else}>
        <tr>
          <td headers="discuss_BoardTitle" colspan="4" style="border:none;text-align:right;">
            <{$smarty.const._MD_TADDISCUS_DISCUSS_EMPTY}>
          </td>
        </tr>
      <{/if}>

      <!--子分類-->
      <{if $bb.subBoard|default:false}>
        <{foreach item=subBoard from=$bb.subBoard}>
          <tr style="background-color:#f9f9f9;">
            <td headers="discuss_BoardTitle" style="vertical-align:top;width:100px;">
              <div aria-hidden="true" style="width:60px;height:40px;background: transparent url(<{$subBoard.pic}>) no-repeat center top;-moz-border-radius: 5px;-khtml-border-radius: 5px;-webkit-border-radius: 5px;border-radius: 5px;position:relative;float:right;background-size: contain;"></div>
            </td>
            <td headers="discuss_BoardImg" colspan="3">

              <{if $subBoard.post|default:false}>
                <a href="discuss.php?op=tad_discuss_form&BoardID=<{$subBoard.BoardID}>" style="float:right;" class="btn btn-sm btn-info"><{$smarty.const._MD_TADDISCUS_ADD_DISCUSS}></a>
              <{/if}>
              <div class="small my-2">
                <a href="discuss.php?BoardID=<{$subBoard.BoardID}>" class="fs-6 fw-bold"><{$subBoard.BoardTitle|escape:'html'}></a> <{$subBoard.fun}>
                <img src="images/add.png" alt="" aria-hidden="true" class="img-fluid me-1"><{$subBoard.BoardNum}> / <img src="images/add.png" alt="" aria-hidden="true" class="img-fluid me-1"><{$subBoard.DiscussNum}> / <img src="images/cup.png" alt="" aria-hidden="true" class="img-fluid me-1"><{$smarty.const._MD_TADDISCUS_BOARDMANAGER}><{$smarty.const._TAD_FOR}><{$subBoard.BoardManager}>
              </div>
            </td>
          </tr>
          <{if $subBoard.list_tad_discuss|default:false}>
            <{foreach item=discuss from=$subBoard.list_tad_discuss}>
              <tr>
                <td headers="discuss_BoardTitle"></td>
                <td headers="discuss_BoardImg">
                  <span class="small me-1" style="color:#595959;white-space:nowrap;"><{$discuss.LastTime}></span>
                  <a href="discuss.php?DiscussID=<{$discuss.DiscussID}>&BoardID=<{$discuss.BoardID}>"><{$discuss.DiscussTitle}></a></td>
                <td headers="discuss_uid_name" class="text-right text-end"><{$discuss.uid_name}></td>
                <td headers="discuss_renum" class="text-center"><{$discuss.renum}></td>
              </tr>
            <{/foreach}>
          <{/if}>
        <{/foreach}>
      <{/if}>
    </tbody>
  <{/foreach}>
  </table>
  </div>
<{else}>

  <div class="bg-light p-5 rounded-3 m-3">
    <a href="admin/main.php?op=tad_discuss_board_form"><{$smarty.const._MD_TADDISCUS_BOARD_EMPTY}></a>
  </div>

<{/if}>

<{include file="db:system_notification_select.tpl"}>
