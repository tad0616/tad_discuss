<div class="container-fluid">
  <{if $now_op=="tad_discuss_cbox_setup_form"}>
    <h3><{$smarty.const._MA_TADDISCUS_RULE_SETUP}></h3>
    <form action="<{$action|default:''}>" method="post" id="myForm" enctype="multipart/form-data" class="form-horizontal" role="form">

      <!--註記-->
      <div class="row mb-3">
        <label for="setupName" class="col-sm-3 col-form-label text-right text-end">
          <{$smarty.const._MA_TADDISCUS_SETUPNAME}>
        </label>
        <div class="col-sm-5">
          <input type="text" name="setupName" id="setupName" class="form-control validate[required]" value="<{$setupName|default:''|escape:'html'}>" placeholder="<{$smarty.const._MA_TADDISCUS_SETUPNAME}>" required aria-required="true">
        </div>
      </div>

      <!--偵測字串-->
      <div class="row mb-3">
        <label for="setupRule" class="col-sm-3 col-form-label text-right text-end">
          <{$smarty.const._MA_TADDISCUS_SETUPRULE}>
        </label>
        <div class="col-sm-5">
          <input type="text" name="setupRule" id="setupRule" class="form-control validate[]" value="<{$setupRule|default:''|escape:'html'}>" placeholder="<{$smarty.const._MA_TADDISCUS_SETUPRULE}>">
        </div>
      </div>

      <div class="row mb-3">
        <label for="BoardID" class="col-sm-3 col-form-label text-right text-end">
          <{$smarty.const._MA_TADDISCUS_TO_BOARDID}>
        </label>
        <div class="col-sm-2">
          <select id="BoardID" name="BoardID" class="form-control form-select" size=1>
            <option value="" <{if $BoardID == ""}>selected="selected"<{/if}>></option>
            <{foreach from=$option item=data}>
              <option value="<{$data.BoardID}>" <{if $BoardID == $data.BoardID}>selected="selected"<{/if}>><{$data.BoardTitle|escape:'html'}></option>
            <{/foreach}>
          </select>
        </div>

        <div class="col-sm-2">
          <label for="newBorard" class="visually-hidden"><{$smarty.const._MA_TADDISCUS_ADD_BOARD}></label>
          <input type="text" name="newBorard" id="newBorard" class="form-control validate[]" placeholder="<{$smarty.const._MA_TADDISCUS_ADD_BOARD}>">
        </div>

        <div class="col-sm-2">
          <!--設定流水號-->
          <input type='hidden' name="setupID" value="<{$setupID|default:''}>">
          <input type="hidden" name="setupSort" value="<{$setupSort|default:''}>">
          <input type="hidden" name="op" value="<{$next_op|default:''}>"><input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$post_token}>">
          <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i>  <{$smarty.const._TAD_SAVE}></button>
        </div>
      </div>


    </form>
  <{/if}>


  <!--列出所有資料-->
  <{if $all_content|default:false}>

    <{$jquery|default:''}>
    <script type="text/javascript">
    $(document).ready(function(){
        $("#sort").sortable({ opacity: 0.6, cursor: "move", update: function() {
          var order = $(this).sortable("serialize");
          $.post("save_sort_rule.php", order + "&XOOPS_TOKEN_REQUEST=<{$post_token}>", function(theResponse){
              $("#save_msg").html(theResponse);
          });
        }
        });
    });
    </script>

    <div id="save_msg" role="status" aria-live="polite"></div>

    <div class="table-responsive" tabindex="0" aria-label="<{$smarty.const._MA_TADDISCUS_RULE_LIST}>">
    <table class="table table-striped table-hover">
      <caption class="visually-hidden" style="caption-side: top;"><{$smarty.const._MA_TADDISCUS_RULE_LIST}></caption>
      <thead>
      <tr>
        <th scope="col"><!--註記--><{$smarty.const._MA_TADDISCUS_SETUPNAME}></th>
        <th scope="col"><!--偵測字串--><{$smarty.const._MA_TADDISCUS_SETUPRULE}></th>
        <th scope="col"><!--討論版編號--><{$smarty.const._MA_TADDISCUS_TO_BOARDID}></th>
        <th scope="col"><{$smarty.const._TAD_FUNCTION}></th>
      </tr>
      </thead>

      <tbody id="sort">
      <{foreach from=$all_content item=data}>
        <tr id="tr_<{$data.setupID}>">
          <td><{$data.setupName}></td>
          <td><{$data.setupRule|escape:'html'}></td>
          <td><{$data.BoardTitle|escape:'html'}></td>
          <td>
            <button type="button" onclick="delete_tad_discuss_cbox_setup_func(<{$data.setupID}>);" class="btn btn-sm btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
            <a href="<{$action|default:''}>?op=tad_discuss_cbox_setup_form&setupID=<{$data.setupID}>" class="btn btn-sm btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
          </td>
        </tr>
      <{/foreach}>
      </tbody>
    </table>
    </div>
  <{/if}>

  <!--顯示某一筆資料-->
  <{if $now_op=="show_one_tad_discuss_cbox_setup"}>
    <h3 class="text-center"><{$title|default:''}></h3>
    <hr>

    <div class="row">
        <!--偵測字串-->
      <div class="col-sm-3 text-right text-end">
        <{$smarty.const._MA_TADDISCUS_SETUPRULE}>
      </div>
      <div class="col-sm-9">
        <{$setupRule|default:''|escape:'html'}>
      </div>
    </div>

    <div class="row">
      <!--討論版編號-->
      <div class="col-sm-3 text-right text-end">
        <{$smarty.const._MA_TADDISCUS_TO_BOARDID}>
      </div>
      <div class="col-sm-9">
        <{$BoardID|default:''}>
      </div>
    </div>
  <{/if}>
</div>