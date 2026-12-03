<{$toolbar|default:''}>


<{if $op|default:''=="tad_discuss_form"}>

  <{foreach from=$form_data item=discuss}>
    <{include file="db:tad_discuss_form.tpl"}>
  <{/foreach}>

<{elseif $op|default:''=="show_one_tad_discuss"}>

  <script>
    // 重複表態由 like.php 以 session 擋下並回傳提示，前端不再用 cookie（jquery.cookie 不相容 jQuery 4）
    function like(op,DiscussID){
        $.post('like.php',  {op: op , DiscussID: DiscussID, XOOPS_TOKEN_REQUEST: '<{$post_token|default:''}>'} , function(data) {
            if (/^\d+$/.test(data)) {
                $('#'+op+DiscussID).html(data);
            } else if (data) {
                Swal.fire({text: data});
            }
        });
    }
  </script>
  <a href="discuss.php?BoardID=<{$BoardID|default:''}>" class="badge bg-primary text-white text-decoration-none mb-2"><{$BoardTitle|default:''|escape:'html'}></a>
  <{if $DiscussTitle|default:false}>
    <h3><{$DiscussTitle|default:''}></h3>
  <{else}>
    <h3 class="sr-only visually-hidden"><{$smarty.const._MD_TADDISCUS_NO_TITLE}></h3>
  <{/if}>
  <{foreach from=$discuss_data item=discuss}>
    <{if $display_mode=="top" || $display_mode=="bottom"}>
      <{include file="db:tad_discuss_talk_bubble_vertical.tpl"}>
    <{elseif $display_mode=="mobile"}>
      <{include file="db:tad_discuss_mobile.tpl"}>
    <{elseif $display_mode=="clean"}>
      <{include file="db:tad_discuss_clean.tpl"}>
    <{elseif $display_mode=="default" || $display_mode=="left"}>
      <{include file="db:tad_discuss_talk_bubble.tpl"}>
    <{else}>
      <{include file="db:tad_discuss_bootstrap.tpl"}>
    <{/if}>
  <{/foreach}>

  <div class="row">
    <div class="col-sm-12 text-center"><{$bar|default:''}></div>
  </div>

  <form action="discuss.php" method="post" id="myForm" enctype="multipart/form-data" class="form-horizontal" role="form">
    <{foreach item=discuss from=$form_data}>
      <{if $display_mode=="top" || $display_mode=="bottom"}>
        <{include file="db:tad_discuss_talk_bubble_vertical.tpl"}>
      <{elseif $display_mode=="mobile"}>
        <{include file="db:tad_discuss_mobile.tpl"}>
      <{elseif $display_mode=="clean"}>
        <{include file="db:tad_discuss_clean.tpl"}>
      <{elseif $display_mode=="default" || $display_mode=="left"}>
        <{include file="db:tad_discuss_talk_bubble.tpl"}>
      <{else}>
        <{include file="db:tad_discuss_bootstrap.tpl"}>
      <{/if}>
    <{/foreach}>
  </form>

<{elseif $main_data}>
  <{if $ShowBoardTitle|default:false}>
    <div class="mb-3"><{$ShowBoardTitle|default:''}></div>
  <{else}>
    <h3 class="sr-only visually-hidden"><{$smarty.const._MD_TADDISCUS_NO_TITLE}></h3>
  <{/if}>

	<{$FooTableJS|default:''}>
	<div class="card card-body bg-white m-1">
	<div class="table-responsive" tabindex="0" aria-label="<{$smarty.const._MD_TADDISCUS_DISCUSS_LIST}>">
  	<table class="table table-striped table-hover">
  	<caption class="visually-hidden" style="caption-side: top;"><{$smarty.const._MD_TADDISCUS_DISCUSS_LIST}></caption>
  	<thead>
  	<tr>
  		<th scope="col" id="discuss_BoardTitle" data-class="expand"><{$smarty.const._MD_TADDISCUS_DISCUSSTITLE}></th>
  		<th scope="col" id="discuss_BoardImg" data-hide="phone"><{$smarty.const._MD_TADDISCUS_DISCUSSRE}></th>
  		<th scope="col" id="discuss_uid_name" data-hide="phone"><{$smarty.const._MD_TADDISCUS_UID}></th>
  		<th scope="col" id="discuss_renum" data-hide="phone"><{$smarty.const._MD_TADDISCUS_LAST_RE}></th>
  	</tr>
  	</thead>

  	<tbody>

    <{if $main_data|default:false}>
      <{foreach item=discuss from=$main_data}>
        <tr>
      		<td headers="discuss_BoardTitle">
            <{if $discuss.onlyTo|default:false}>
              <img src="images/lock.png" alt="<{$smarty.const._MD_TADDISCUS_ONLY_ROOT}>" class="img-fluid me-1">
            <{else}>
              <img src="images/greenpoint.gif" alt="" aria-hidden="true" class="img-fluid me-1">
            <{/if}><a href="discuss.php?DiscussID=<{$discuss.DiscussID}>&BoardID=<{$discuss.BoardID}>" style="color:<{if $discuss.onlyTo|default:false}>#800000<{else}>#333333<{/if}>"><{$discuss.DiscussTitle}></a>
          </td>
      		<td headers="discuss_BoardImg" class="text-center"><{$discuss.renum}></td>
      		<td headers="discuss_uid_name"><div class="small" style="color:#595959;"><{$discuss.DiscussDate}></div><div><{$discuss.uid_name}></div></td>
      		<td headers="discuss_renum"><div class="small" style="color:#595959;"><{$discuss.LastTime}></div><div><{$discuss.last_uid_name}></div></td>
    		</tr>
      <{/foreach}>
    <{else}>
      <tr>
        <td headers="discuss_BoardTitle" colspan="4" class="text-center">
          <{if $post|default:false}>
            <img src="images/add.png" alt="" aria-hidden="true" class="img-fluid me-1">
            <a href="discuss.php?op=tad_discuss_form&BoardID=<{$DefBoardID|default:''}>"><{$smarty.const._MD_TADDISCUS_DISCUSS_EMPTY}></a>
          <{/if}>
        </td>
      </tr>
    <{/if}>
  	<tr>
    	<td colspan="4">
    	<{$post_tool|default:''}>
      </td>
    </tr>
  	</tbody>
  	</table>
	</div>
	</div>
  <{$bar|default:''}>
<{else}>
  <h3><{$smarty.const._MD_TADDISCUS_DISCUSS_EMPTY}></h3>
  <div class="bg-light p-5 rounded-3 m-3">
    <{if $tad_discuss_adm|default:false}>
      <a href="discuss.php?op=tad_discuss_form&BoardID=<{$DefBoardID|default:0}>"><{$smarty.const._MD_TADDISCUS_DISCUSS_EMPTY}></a>
    <{else}>
      <{$smarty.const._MD_TADDISCUS_DISCUSS_EMPTY}>
    <{/if}>
  </div>
<{/if}>

<{include file='db:system_notification_select.tpl'}>
