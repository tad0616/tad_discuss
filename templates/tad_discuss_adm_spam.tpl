<div class="container-fluid">
  <{if $now_op=='list_spam' or $now_op=='search_spam'}>
    <{$jquery|default:''}>
    <script type="text/javascript">
    $(function(){
      $("#clickAll").click(function() {
        if($("#clickAll").prop("checked")){
          $("input.spam_keyword").each(function() {
          $(this).prop("checked", true);
        });
      }else{
       $("input.spam_keyword").each(function() {
           $(this).prop("checked", false);
       });
      }
      });
      $("#clickAll2").click(function() {
        if($("#clickAll2").prop("checked")){
          $("input.SpamDiscuss").each(function() {
          $(this).prop("checked", true);
        });
      }else{
       $("input.SpamDiscuss").each(function() {
           $(this).prop("checked", false);
       });
      }
      });


    });

    function delme(id){
      $.post("spam.php", { op: "update_config", item: $('#chk'+id).val(), XOOPS_TOKEN_REQUEST: "<{$post_token}>"},
        function(data) {
        $('#k'+id).remove();
      });
    }
    </script>

    <div id="msg" role="status" aria-live="polite"></div>
    <form action="spam.php" method="post" class="form-horizontal" role="form">
      <div class="d-inline-block float-start small p-2">
        <input name="spam_keyword[]" type="checkbox" value="bad_group" id="bad_group">
        <label style="display: inline;" for="bad_group">
          <{$smarty.const._MA_TADDISCUS_SHOW_BAD_GROUP}>
        </label>
      </div>
      <div class="d-inline-block float-start small p-2">
        <input type="checkbox" value="<{$spam.keyword|default:''|escape:'html'}>" id="clickAll" checked>
        <label style="display: inline;" for="clickAll">
          <{$smarty.const._MA_TADDISCUS_ALL}>
        </label>
      </div>
      <{assign var="i" value=0}>
      <{foreach from=$all_keyword item=spam}>
        <{assign var="i" value=$i+1}>
        <div id="k<{$i|default:''}>" class="d-inline-block float-start small p-2">
            <input name="spam_keyword[]" class="spam_keyword" id="chk<{$i|default:''}>" type="checkbox" value="<{$spam.keyword|escape:'html'}>" <{$spam.checked}>>
            <label style="display: inline;" for="chk<{$i|default:''}>">
              <{$spam.keyword|escape:'html'}>
            </label>
            <button type="button" onclick="delme('<{$i|default:''}>');" class="btn btn-link btn-sm p-1 tad-discuss-action-btn" aria-label="<{$smarty.const._TAD_DEL}> <{$spam.keyword|escape:'html'}>" title="<{$smarty.const._TAD_DEL}>"><img src="../images/del2.gif" alt="" aria-hidden="true" class="img-fluid"></button>
        </div>
      <{/foreach}>

      <div style="clear:both;"></div>

      <div class="row">
        <div class="col-sm-12">
          <div class="input-group">
            <label for="new_spam_keyword" class="visually-hidden"><{$smarty.const._MA_TADDISCUS_NEW_SPAM_KEYWORD}></label>
            <input id="new_spam_keyword" name="new_spam_keyword" type="text" class="form-control" placeholder="<{$smarty.const._MA_TADDISCUS_NEW_SPAM_KEYWORD}>">
            <input type="hidden" name="op" value="search_spam"><input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$post_token}>">
            <button type="submit" class="btn btn-primary"><{$smarty.const._SUBMIT}></button>
          </div>
        </div>
      </div>

    </form>
  <{/if}>

  <{if $now_op=='search_spam'}>
    <form action="spam.php" method="post" class="form-horizontal" role="form">
      <div class="table-responsive" tabindex="0" aria-label="<{$smarty.const._MA_TADDISCUS_SPAM_LIST}>">
      <table class="table table-striped table-bordered table-hover">
        <caption class="visually-hidden" style="caption-side: top;"><{$smarty.const._MA_TADDISCUS_SPAM_LIST}></caption>
        <thead>
        <tr>
          <th scope="col">
            <input type="checkbox" id="clickAll2" checked aria-label="<{$smarty.const._MA_TADDISCUS_SELECT_ALL_SPAM}>">
            <label for="clickAll2">DiscussID</label>
          </th>
          <th scope="col">ReDiscussID</th>
          <th scope="col">DiscussTitle</th>
          <th scope="col">DiscussDate</th>
          <th scope="col">uid_name</th>
          <th scope="col">Counter</th>
          <th scope="col">keyword</th>
        </tr>
        </thead>
        <tbody>
        <{foreach from=$all_content item=spam}>
          <tr>
            <td>
              <label class="checkbox-inline" for="SpamDiscussID_<{$spam.DiscussID}>">
                <input id="SpamDiscussID_<{$spam.DiscussID}>" name="SpamDiscussID[<{$spam.DiscussID}>]" type="checkbox" class="SpamDiscuss" value="<{$spam.DiscussID}>" checked> <{$spam.DiscussID}>
              </label>
            </td>
            <td>
              <{$spam.ReDiscussID}>
            </td>
            <td>
              <a href="../discuss.php?DiscussID=<{$spam.DiscussID}>&BoardID=<{$spam.BoardID}>" target="_blank" rel="noopener noreferrer"><{$spam.DiscussTitle|escape:'html'}><span class="visually-hidden"> (<{$smarty.const._MA_TADDISCUS_OPEN_NEW_WIN}>)</span></a>
            </td>
            <td>
              <{$spam.DiscussDate}>
            </td>
            <td>
              <{if $spam.bad_group|default:false}>
                <span style="color:#B00020"><i class="fa fa-ban" aria-hidden="true"></i>
                <{$spam.uid_name|escape:'html'}></span>
              <{elseif $bad_group_id > 3}>
                <button type="button" data-post-url="spam.php?op=bad_group&bad_group_uid=<{$spam.uid}>" data-post-token="<{$post_token}>" data-post-target="_blank" class="btn btn-outline-danger btn-sm" aria-label="<{$smarty.const._MA_TADDISCUS_ADD_TO_BAD_GROUP|sprintf:$spam.uid_name|escape:'html'}> (<{$smarty.const._MA_TADDISCUS_OPEN_NEW_WIN}>)" title="<{$smarty.const._MA_TADDISCUS_ADD_TO_BAD_GROUP|sprintf:$spam.uid_name|escape:'html'}>"><i class="fa fa-ban" aria-hidden="true"></i> <{$spam.uid_name|escape:'html'}></button>
              <{else}>
                  <{$spam.uid_name|escape:'html'}>
              <{/if}>
            </td>
            <td>
              <{$spam.Counter}>
            </td>
            <td>
              <{$spam.spam_keyword|escape:'html'}>
            </td>
          </tr>
        <{/foreach}>
        </tbody>
      </table>
      </div>
      <input type="hidden" name="op" value="del_spam"><input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$post_token}>">
      <button type="submit" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
    </form>
  <{/if}>
</div>