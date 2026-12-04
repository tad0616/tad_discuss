
<div class="card mb-3 bg-white">
  <div class="card-body">
    <div class="row g-3 align-items-start">
      <div class="col-auto">
        <{if $discuss.avatar_url|default:''}>
          <a href="<{$discuss.avatar_url}>" aria-label="<{$smarty.const._MD_TADDISCUS_CHANGE_AVATAR}>" style="display:block;border:1px solid #cfcfcf;width:120px;height:120px;background: transparent url(<{$discuss.pic}>) no-repeat center;background-size:cover;"></a>
        <{else}>
          <div aria-hidden="true" style="border:1px solid #cfcfcf;width:120px;height:120px;background: transparent url(<{$discuss.pic}>) no-repeat center;background-size:cover;"></div>
        <{/if}>
      </div>
      <div class="col">
        <div class="d-flex flex-wrap justify-content-end gap-1 mb-2">
          <{if $discuss.DiscussID|default:false}>
            <{if $discuss.onlyTo|default:false}>
              <{if $tad_discuss_adm|default:false or $now_uid==$discuss.uid}>
                <button type="button" data-post-url="discuss.php?op=unlock&BoardID=<{$discuss.BoardID}>&DiscussID=<{$discuss.DiscussID}>&ReDiscussID=<{$ReDiscussID|default:''}>" data-post-token="<{$post_token}>" class="mobile_btn tad-discuss-action-btn" title="<{$smarty.const._MD_TADDISCUS_LOCK}>" aria-label="<{$smarty.const._MD_TADDISCUS_LOCK}>"><img src="images/lock.png" alt="" aria-hidden="true" class="img-fluid"></button>
              <{else}>
                <img src="images/lock.png" alt="<{$smarty.const._MD_TADDISCUS_ONLY_ROOT}>" class="img-fluid">
              <{/if}>
            <{else}>
              <{if $tad_discuss_adm|default:false or $now_uid==$discuss.uid}>
                <button type="button" data-post-url="discuss.php?op=lock&only_root=1&BoardID=<{$discuss.BoardID}>&DiscussID=<{$discuss.DiscussID}>&ReDiscussID=<{$ReDiscussID|default:''}>" data-post-token="<{$post_token}>" class="mobile_btn tad-discuss-action-btn" title="<{$smarty.const._MD_TADDISCUS_UNLOCK}>" aria-label="<{$smarty.const._MD_TADDISCUS_UNLOCK}>"><img src="images/unlock.png" alt="" aria-hidden="true" class="img-fluid"></button>
              <{/if}>
            <{/if}>
          <{/if}>

          <{if $discuss.fun|default:false}>
            <a href="discuss.php?op=tad_discuss_form&BoardID=<{$discuss.BoardID}>&DiscussID=<{$discuss.DiscussID}>" class="mobile_btn tad-discuss-action-btn"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
            <button type="button" onclick="delete_tad_discuss_func(<{$discuss.DiscussID}>);" class="mobile_btn tad-discuss-action-btn"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
          <{/if}>
          <{if $discuss.like|default:false}>
            <button type="button" onclick="like('unlike',<{$discuss.DiscussID}>);" class="mobile_btn tad-discuss-action-btn" aria-label="<{$smarty.const._MD_TADDISCUS_UNLIKE}>">
              <span id="unlike<{$discuss.DiscussID}>" style="color:#B34700;"><{$discuss.Bad}></span>
              <img src="images/unlike.png" alt="" aria-hidden="true" class="img-fluid">
            </button>
            <button type="button" onclick="like('like',<{$discuss.DiscussID}>);" class="mobile_btn tad-discuss-action-btn" aria-label="<{$smarty.const._MD_TADDISCUS_LIKE}>">
              <img src="images/like.png" alt="" aria-hidden="true" class="img-fluid">
              <span id="like<{$discuss.DiscussID}>" style="color:#0056B3;"><{$discuss.Good}></span>
            </button>
          <{/if}>
        </div>

        <div class="p-2 rounded" style="background-color:<{if $discuss.onlyTo|default:false}>#FEEDD3<{else}>#EEEEEF<{/if}>;">
          <div style="color:#1E4620;font-weight:bold;"><{$discuss.uid_name}></div>
          <div class="small" style="color:#222222;"><{$discuss.DiscussDate}> #<{$discuss.i|default:''}></div>
        </div>
      </div>
    </div>

    <div class="mobilesty talk mt-3" style="line-height:160%;text-align:justify;"><{$discuss.DiscussContent}></div>
    <{$discuss.files}>

    <{if $discuss.show_sig and $discuss.user_sig}>
      <div style="<{if $discuss.sig_style|default:false}><{$discuss.sig_style}><{else}>font-size: 0.875rem; color: #595959; border-top: 1px dashed #767676; padding-top: 10px; margin-top: 10px;<{/if}>">
        <{$discuss.user_sig}>
      </div>
    <{/if}>
  </div>
</div>
