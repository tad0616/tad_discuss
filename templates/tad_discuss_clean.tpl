<div style="border:1px solid #cfcfcf;margin:4px;padding:10px;background:<{if $discuss.onlyTo|default:false}>#FEEDD3<{else}>#ffffff<{/if}>;border-radius: 5px;">

  <{if $discuss.avatar_url|default:''}>
    <a href="<{$discuss.avatar_url}>" aria-label="<{$smarty.const._MD_TADDISCUS_CHANGE_AVATAR}>" style="border:1px solid #cfcfcf;float:right;display:block;width:<{$discuss.width}>px;height:<{$discuss.width}>px;background: transparent url(<{$discuss.pic}>) no-repeat center;background-size:cover;margin:0px 0px 6px 6px;z-index:1000;position:relative;"></a>
  <{else}>
    <div aria-hidden="true" style="border:1px solid #cfcfcf;float:right;width:<{$discuss.width}>px;height:<{$discuss.width}>px;background: transparent url(<{$discuss.pic}>) no-repeat center;background-size:cover;margin:0px 0px 6px 6px;z-index:1000;position:relative;"></div>
  <{/if}>

  <div><{$discuss.uid_name}> <{$smarty.const._MD_TADDISCUS_TALK}></div>

  <div class="small my-1" style="color:#B00020;">
    <{$discuss.DiscussDate}>
  </div>

  <div class="talk" style="line-height:160%;margin:10px 0px;text-align:justify;z-index:1;position:relative;">
    <{$discuss.DiscussContent}>
  </div>

  <{$discuss.files}>

  <{if $discuss.like|default:false}>
    <div style="float:right;color:#595959;border:1px solid #767676;padding:2px 6px;margin:0px 6px;">
      <button type="button" onclick="like('unlike',<{$discuss.DiscussID}>);" class="btn btn-link btn-sm p-1 text-decoration-none tad-discuss-action-btn" aria-label="<{$smarty.const._MD_TADDISCUS_UNLIKE}>">
        <span id="unlike<{$discuss.DiscussID}>" style="color:#B34700;"><{$discuss.Bad}></span>
        <img src="images/unlike.png" alt="" aria-hidden="true" class="img-fluid">
      </button> |
      <button type="button" onclick="like('like',<{$discuss.DiscussID}>);" class="btn btn-link btn-sm p-1 text-decoration-none tad-discuss-action-btn" aria-label="<{$smarty.const._MD_TADDISCUS_LIKE}>">
        <img src="images/like.png" alt="" aria-hidden="true" class="img-fluid">
        <span id="like<{$discuss.DiscussID}>" style="color:#0056B3;"><{$discuss.Good}></span>
      </button>
    </div>
  <{/if}>

  <{if $discuss.fun|default:false}>
    <div style="text-align:left;">

      <{if $discuss.DiscussID|default:false}>
        <{if $discuss.onlyTo|default:false}>
          <{if $tad_discuss_adm|default:false or $now_uid==$discuss.uid}>
            <button type="button" data-post-url="discuss.php?op=unlock&BoardID=<{$discuss.BoardID}>&DiscussID=<{$discuss.DiscussID}>&ReDiscussID=<{$ReDiscussID|default:''}>" data-post-token="<{$post_token}>" class="btn btn-link btn-sm p-1 tad-discuss-action-btn" title="<{$smarty.const._MD_TADDISCUS_LOCK}>" aria-label="<{$smarty.const._MD_TADDISCUS_LOCK}>"><img src="images/lock.png" alt="" aria-hidden="true" class="img-fluid"></button>
          <{else}>
            <img src="images/lock.png" alt="<{$smarty.const._MD_TADDISCUS_ONLY_ROOT}>" class="img-fluid">
          <{/if}>
        <{else}>
          <{if $tad_discuss_adm|default:false or $now_uid==$discuss.uid}>
            <button type="button" data-post-url="discuss.php?op=lock&only_root=1&BoardID=<{$discuss.BoardID}>&DiscussID=<{$discuss.DiscussID}>&ReDiscussID=<{$ReDiscussID|default:''}>" data-post-token="<{$post_token}>" class="btn btn-link btn-sm p-1 tad-discuss-action-btn" title="<{$smarty.const._MD_TADDISCUS_UNLOCK}>" aria-label="<{$smarty.const._MD_TADDISCUS_UNLOCK}>"><img src="images/unlock.png" alt="" aria-hidden="true" class="img-fluid"></button>
          <{/if}>
        <{/if}>
        |
      <{/if}>

      <button type="button" onclick="delete_tad_discuss_func(<{$discuss.DiscussID}>);" class="btn btn-link btn-sm p-1 tad-discuss-action-btn" title="<{$smarty.const._TAD_DEL}>" aria-label="<{$smarty.const._TAD_DEL}>"><img src="images/delete.png" alt="" aria-hidden="true" class="img-fluid"></button> |
      <a href="discuss.php?op=tad_discuss_form&BoardID=<{$discuss.BoardID}>&DiscussID=<{$discuss.DiscussID}>" class="btn btn-link btn-sm p-1 tad-discuss-action-btn" title="<{$smarty.const._TAD_EDIT}>" aria-label="<{$smarty.const._TAD_EDIT}>"><img src="images/edit.png" alt="" aria-hidden="true" class="img-fluid"></a>
    </div>
  <{/if}>

  <{if $discuss.show_sig and $discuss.user_sig}>
    <div style="clear:both;display:block;height:20px;"></div>
    <div style="<{if $discuss.sig_style|default:false}><{$discuss.sig_style}><{else}>font-size: 0.875rem; color: #595959; border-top: 1px dashed #767676; padding: 10px 0px; margin: 10px 0px;<{/if}>">
      <{$discuss.user_sig}>
    </div>
  <{/if}>
</div>