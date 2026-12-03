<{if $BoardTitle|default:false}>
    <h3><{$BoardTitle|default:''}></h3>
<{else}>
    <h3 class="sr-only visually-hidden"><{$smarty.const._MD_TADDISCUS_NO_TITLE}></h3>
<{/if}>

<form action="discuss.php" method="post" id="myForm" enctype="multipart/form-data" class="form-horizontal" role="form">
    <{if $display_mode=="top" || $display_mode=="bottom"}>
        <{include file="db:tad_discuss_talk_bubble_vertical.tpl"}>
    <{elseif $display_mode=="mobile"}>
        <{include file="db:tad_discuss_mobile.tpl"}>
    <{elseif $display_mode=="clean"}>
        <{include file="db:tad_discuss_clean.tpl"}>
    <{elseif $display_mode=="default"}>
        <{include file="db:tad_discuss_talk_bubble.tpl"}>
    <{else}>
        <{include file="db:tad_discuss_bootstrap.tpl"}>
    <{/if}>
    <input type="hidden" name="uid" value="<{$uid|default:''}>">
</form>