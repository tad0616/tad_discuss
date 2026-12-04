<div class="row">
    <div class="col-sm-2">
        <{if $discuss.avatar_url|default:''}>
            <a href="<{$discuss.avatar_url}>" aria-label="<{$smarty.const._MD_TADDISCUS_CHANGE_AVATAR}>">
                <img src="<{$discuss.pic}>" class="img-fluid rounded" alt="<{$discuss.uid_name|strip_tags}>">
            </a>
        <{else}>
            <img src="<{$discuss.pic}>" class="img-fluid rounded" alt="<{$discuss.uid_name|strip_tags}>">
        <{/if}>
        <div class="small" style="color:#595959;"><{$discuss.DiscussDate}></div>
        <div>
            <{if $discuss.uid|default:false}>
                <a href="<{$xoops_url}>/userinfo.php?uid=<{$discuss.uid}>"><{$discuss.uid_name}></a>
            <{else}>
                <{$discuss.uid_name}>
            <{/if}>
        </div>
    </div>
    <div class="col-sm-10">
        <div class="card card-body m-1 talk" style="background-color:<{if $discuss.onlyTo|default:false}>#FEEDD3<{else}>#ffffff<{/if}>;line-height:150%;">

            <{$discuss.DiscussContent}>

            <div class="text-right text-end d-flex flex-wrap justify-content-end gap-1 align-items-center">

                <{if $discuss.DiscussID|default:false}>
                    <{if $discuss.onlyTo|default:false}>
                        <{if $tad_discuss_adm|default:false or $now_uid==$discuss.uid}>
                        <button type="button" data-post-url="discuss.php?op=unlock&BoardID=<{$discuss.BoardID}>&DiscussID=<{$discuss.DiscussID}>&ReDiscussID=<{$ReDiscussID|default:''}>" data-post-token="<{$post_token}>" class="btn btn-danger tad-discuss-action-btn" title="<{$smarty.const._MD_TADDISCUS_LOCK}>" aria-label="<{$smarty.const._MD_TADDISCUS_LOCK}>"><img src="images/lock.png" alt="" aria-hidden="true" class="img-fluid"></button>
                        <{else}>
                        <img src="images/lock.png" alt="<{$smarty.const._MD_TADDISCUS_ONLY_ROOT}>" class="img-fluid">
                        <{/if}>
                    <{else}>
                        <{if $tad_discuss_adm|default:false or $now_uid==$discuss.uid}>
                        <button type="button" data-post-url="discuss.php?op=lock&only_root=1&BoardID=<{$discuss.BoardID}>&DiscussID=<{$discuss.DiscussID}>&ReDiscussID=<{$ReDiscussID|default:''}>" data-post-token="<{$post_token}>" class="btn btn-outline-info btn-sm tad-discuss-action-btn" title="<{$smarty.const._MD_TADDISCUS_UNLOCK}>" aria-label="<{$smarty.const._MD_TADDISCUS_UNLOCK}>"><img src="images/unlock.png" alt="" aria-hidden="true" class="img-fluid"></button>
                        <{/if}>
                    <{/if}>
                <{/if}>

                <{if $discuss.fun|default:false}>
                    <button type="button" onclick="delete_tad_discuss_func(<{$discuss.DiscussID}>);" class="btn btn-outline-info btn-sm tad-discuss-action-btn" title="<{$smarty.const._TAD_DEL}>" aria-label="<{$smarty.const._TAD_DEL}>"><img src="images/delete.png" alt="" aria-hidden="true" class="img-fluid"></button>
                    <a href="discuss.php?op=tad_discuss_form&BoardID=<{$discuss.BoardID}>&DiscussID=<{$discuss.DiscussID}>" class="btn btn-outline-info btn-sm tad-discuss-action-btn" title="<{$smarty.const._TAD_EDIT}>" aria-label="<{$smarty.const._TAD_EDIT}>"><img src="images/edit.png" alt="" aria-hidden="true" class="img-fluid"></a>
                <{/if}>

                <{if $discuss.like|default:false}>
                    <button type="button" onclick="like('unlike',<{$discuss.DiscussID}>);" class="btn btn-outline-info btn-sm tad-discuss-action-btn" aria-label="<{$smarty.const._MD_TADDISCUS_UNLIKE}>">
                        <span id="unlike<{$discuss.DiscussID}>" style="color:#B34700;"><{$discuss.Bad}></span>
                        <img src="images/unlike.png" alt="" aria-hidden="true" class="img-fluid">
                    </button>

                    <button type="button" onclick="like('like',<{$discuss.DiscussID}>);" class="btn btn-outline-info btn-sm tad-discuss-action-btn" aria-label="<{$smarty.const._MD_TADDISCUS_LIKE}>">
                        <img src="images/like.png" alt="" aria-hidden="true" class="img-fluid">
                        <span id="like<{$discuss.DiscussID}>" style="color:#0056B3;"><{$discuss.Good}></span>
                    </button>
                <{/if}>
            </div>

            <{$discuss.files}>

            <{if $discuss.show_sig and $discuss.user_sig}>
                <div style="<{if $discuss.sig_style|default:false}><{$discuss.sig_style}><{else}>font-size: 0.875rem; color: #595959; border-top: 1px dashed #767676; padding-top: 10px; margin-top: 10px;<{/if}>">
                <{$discuss.user_sig}>
                </div>
            <{/if}>

        </div>
    </div>
</div>