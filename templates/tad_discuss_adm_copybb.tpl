<div class="container-fluid">
  <{if $show_error=='1'}>
    <div class="bg-light p-5 rounded-3 m-3">
      <h3><{$smarty.const._MA_TADDISCUS_NO_XFORUM}></h3>
    </div>

  <{elseif $op=='listBoard'}>
    <div class="float-end mb-2">
      <button type="button" data-post-url="copybb.php?op=copyDiscuss&BoardID=<{$BoardID|default:''}>" data-post-token="<{$post_token}>" class="btn btn-lg btn-info"><{$smarty.const._MA_TADDISCUS_COPY_DISCUSS}></button>
      <button type="button" data-post-url="copybb.php?op=copyDiscuss&BoardID=<{$BoardID|default:''}>&mode=force" data-post-token="<{$post_token}>" class="btn btn-lg btn-warning"><{$smarty.const._MA_TADDISCUS_COPY_DISCUSS_FORCE}></button>
    </div>
    <div class="clearfix"></div>

    <form action="copybb.php" method="post" class="form-horizontal" role="form">
    <div class="table-responsive" tabindex="0" aria-label="<{$smarty.const._MA_TADDISCUS_COPY_TOPIC_LIST}>">
    <table class="table table-striped table-bordered table-hover">
    <caption class="visually-hidden" style="caption-side: top;"><{$smarty.const._MA_TADDISCUS_COPY_TOPIC_LIST}></caption>
    <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Function</th>
      <th scope="col">DiscussID</th>
      <th scope="col">uid</th>
      <th scope="col">DiscussTitle</th>
      <th scope="col">DiscussDate</th>
      <th scope="col">BoardID</th>
      <th scope="col">LastTime</th>
      <th scope="col">Counter</th>
      <th scope="col">FromIP</th>
    </tr>
    </thead>

    <tbody>
    <{foreach item=bb from=$all_content}>
      <tr>
        <td><{$bb.i}></td>
        <td><button type="button" data-post-url="copybb.php?op=delXforum&topic_id=<{$bb.topic_id}>&BoardID=<{$bb.BoardID}>" data-post-token="<{$post_token}>" class="btn btn-sm btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button></td>
        <td><{$bb.topic_id}></td>
        <td><{$bb.topic_poster}></td>
        <td>
        <label class="checkbox-inline" for="batch_del_<{$bb.topic_id}>">
        <input id="batch_del_<{$bb.topic_id}>" type="checkbox" name="batch_del[]" value="<{$bb.topic_id}>"> <{$bb.topic_title|escape:'html'}>
        </label>
        </td>
        <td><{$bb.topic_time}></td>
        <td><{$bb.forum_id}></td>
        <td><{$bb.post_time}></td>
        <td><{$bb.topic_views}></td>
        <td><{$bb.poster_ip}></td>
      </tr>
    <{/foreach}>
    </tbody>
    </table>
    </div>
    <input type="hidden" name="BoardID" value="<{$BoardID|default:''}>">
    <input type="hidden" name="op" value="batch_del"><input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$post_token}>">
    <button type="submit" class="btn btn-lg btn-danger float-end"><{$smarty.const._MA_TADDISCUS_BATCH_DEL}></button>
    </form>
    <div class="clearfix"></div>

  <{else}>
    <div class="table-responsive" tabindex="0" aria-label="<{$smarty.const._MA_TADDISCUS_COPY_LIST}>">
    <table class="table table-striped table-bordered table-hover">
    <caption class="visually-hidden" style="caption-side: top;"><{$smarty.const._MA_TADDISCUS_COPY_LIST}></caption>
    <thead>
    <tr>
      <th scope="col">BoardID</th>
      <th scope="col">BoardTitle</th>
      <th scope="col">BoardDesc</th>
      <th scope="col">BoardManager</th>
      <th scope="col">BoardSort</th>
      <th scope="col"><{$smarty.const._MA_TADDISCUS_COPY}></th>
      <th scope="col"><{$smarty.const._MA_TADDISCUS_COPY_AMOUNT}></th>
      <th scope="col"><{$smarty.const._MA_TADDISCUS_READ_POWER}></th>
      <th scope="col"><{$smarty.const._MA_TADDISCUS_POST_POWER}></th>
      <th scope="col"><{$smarty.const._MA_TADDISCUS_POWER_STATUS}></th>
    </tr>
    </thead>

    <tbody>

    <{foreach item=bb from=$all_content}>

    <tr>
        <td><{$bb.forum_id}></td>
        <td><{$bb.forum_name|escape:'html'}></td>
        <td><{$bb.forum_desc|escape:'html'}></td>
        <td><{$bb.moderator}></td>
        <td><{$bb.forum_order}></td>
        <td><{$bb.tool}></td>
        <td style="white-space:nowrap;"><{$bb.discuss_num}> / <{$bb.discuss_num2}></td>
        <td><{$bb.forum_read}></td>
        <td><{$bb.forum_post}></td>
        <td><{$bb.power_status}></td>
      </tr>
    <{/foreach}>

    <tr>
      <td colspan="10" class='bar'>
      <{$add_button|default:''}>
      <{$bar|default:''}>
      </td>
    </tr>
    </tbody>
    </table>
    </div>
  <{/if}>
</div>