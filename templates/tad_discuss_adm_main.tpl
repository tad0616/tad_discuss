
<div class="container-fluid">
  <{if $op|default:''=="tad_discuss_board_form"}>
  <h3><{$smarty.const._MA_TAD_DISCUSS_BOARD_FORM}></h3>


    <form action="main.php" method="post" id="myForm" enctype="multipart/form-data" class="form-horizontal" role="form">
      <div class="form-group row mb-3">
        <!--討論區名稱-->
        <label for="ofBoardID" class="col-sm-1 col-form-label text-sm-right text-sm-end control-label">
          <{$smarty.const._MA_TADDISCUS_OFBOARDID}>
        </label>
        <div class="col-sm-2">
          <select id="ofBoardID" name="ofBoardID" class="form-control form-select">
            <option value="0" <{if !($ofBoardID|default:0)}>selected<{/if}>></option>
            <{foreach from=$ofBoardArr item=of}>
              <option value="<{$of.BoardID}>" <{if $of.BoardID==$ofBoardID}>selected<{/if}>><{$of.BoardTitle|escape:'html'}></option>
            <{/foreach}>
          </select>
        </div>
        <div class="col-sm-6">
          <label for="BoardTitle" class="visually-hidden"><{$smarty.const._MA_TADDISCUS_BOARDTITLE}> (<{$smarty.const._MD_TADDISCUS_REQUIRED|default:'*'}>)</label>
          <input type="text" name="BoardTitle" value="<{$BoardTitle|default:''|escape:'html'}>" id="BoardTitle" class="form-control validate[required]" placeholder="<{$smarty.const._MA_TADDISCUS_BOARDTITLE}>" required aria-required="true">
        </div>

        <div class="col-sm-3">
          <!--狀態-->
          <fieldset class="border-0 p-0 m-0">
            <legend class="visually-hidden"><{$smarty.const._MA_TADDISCUS_BOARDENABLE}></legend>
            <div class="form-check-inline radio-inline">
                <label class="form-check-label" for="BoardEnable1">
                    <input id="BoardEnable1" class="form-check-input" type="radio" name="BoardEnable" value="1" <{if $BoardEnable!='0'}>checked<{/if}>>
                    <{$smarty.const._TAD_ENABLE}>
                </label>
            </div>
            <div class="form-check-inline radio-inline">
                <label class="form-check-label" for="BoardEnable0">
                    <input id="BoardEnable0" class="form-check-input" type="radio" name="BoardEnable" value="0" <{if $BoardEnable=='0'}>checked<{/if}>>
                    <{$smarty.const._TAD_UNABLE}>
                </label>
            </div>
          </fieldset>
        </div>
      </div>

      <div class="form-group row mb-3">
        <!--討論區說明-->
        <div class="col-sm-9">
          <label for="BoardDesc" class="visually-hidden"><{$smarty.const._MA_TADDISCUS_BOARDDESC}></label>
          <textarea name="BoardDesc" rows=3 id="BoardDesc" class="form-control" placeholder="<{$smarty.const._MA_TADDISCUS_BOARDDESC}>"><{$BoardDesc|default:''}></textarea>
        </div>
        <!--討論區圖片-->
        <div class="col-sm-3">
        <label for="upfile" class="visually-hidden"><{$smarty.const._MA_TADDISCUS_BOARD_PIC}></label>
        <{$upform|default:''}>
        </div>
      </div>

      <div class="form-group row mb-3">
        <!--讀取權限-->
        <div class="col-sm-3"><label><{$smarty.const._MA_TADDISCUS_READ_POWER}></label><{$enable_read_group|default:''}></div>
        <!--寫入權限-->
        <div class="col-sm-3"><label><{$smarty.const._MA_TADDISCUS_POST_POWER}></label><{$enable_post_group|default:''}></div>
        <!--板主-->
        <div class="col-sm-3"><label><{$smarty.const._MA_TADDISCUS_BOARDMANAGER}></label><{$user_menu|default:''}></div>
        <div class="col-sm-3">
          <input type="hidden" name="BoardID" value="<{$BoardID|default:''}>">
          <input type="hidden" name="op" value="<{$next_op|default:''}>"><input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$post_token}>">
          <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i>  <{$smarty.const._TAD_SAVE}></button>
        </div>
      </div>

    </form>
  <{else}>

    <script type="text/javascript">
    $(document).ready(function(){
        $("#sort").sortable({ opacity: 0.6, cursor: "move", update: function() {
            var order = $(this).sortable("serialize");
            $.post("save_sort.php", order + "&XOOPS_TOKEN_REQUEST=<{$post_token}>", function(theResponse){
                $("#save_msg").html(theResponse);
            });
        }
        });
    });
    </script>

    <{if $all_content|default:false}>

      <div id="save_msg" role="status" aria-live="polite"></div>

      <div class="table-responsive" tabindex="0" aria-label="<{$smarty.const._MA_TADDISCUS_BOARD_LIST}>">
      <table class="table table-striped">
        <caption class="visually-hidden" style="caption-side: top;"><{$smarty.const._MA_TADDISCUS_BOARD_LIST}></caption>
        <thead>
        <tr>
          <th scope="col" colspan="2"><{$smarty.const._MA_TADDISCUS_BOARDTITLE}></th>
          <th scope="col"><{$smarty.const._MA_TADDISCUS_AMOUNT}></th>
          <th scope="col"><{$smarty.const._MA_TADDISCUS_BOARDMANAGER}></th>
          <th scope="col"><{$smarty.const._MA_TADDISCUS_BOARDENABLE}></th>
          <th scope="col"><{$smarty.const._TAD_FUNCTION}></th>
        </tr>
        </thead>

        <tbody id="sort">
          <{foreach from=$all_content item=all}>
          <tr id="tr_<{$all.BoardID}>" style="background-color:<{$all.color}>;">
            <td>
              <img src="<{$all.pic}>" alt="<{$all.BoardTitle|escape:'html'}>" class="img-thumbnail img-fluid" style="max-width:120px;">
            </td>
            <td>
              <a href="main.php?BoardID=<{$all.BoardID}>"><{$all.BoardTitle|escape:'html'}></a>
              <div class="small my-2" style="max-width:300px;color:#595959;"><{$all.BoardDesc}></div>
            </td>
            <td>
              <div style="margin:6px 0px;"><{$all.BoardNum}></div>
              <div><{$all.BoardNum2}></div>
            </td>
            <td><{$all.BoardManager}></td>
            <td>
              <{if $all.BoardEnable=="1"}>
                <button type="button" data-post-url="main.php?op=changeBoardStatus&act=0&BoardID=<{$all.BoardID}>" data-post-token="<{$post_token}>" class="btn btn-sm btn-outline-secondary" aria-label="<{$smarty.const._MA_TADDISCUS_TOGGLE_DISABLE}> (<{$all.BoardTitle|escape:'html'}>)" title="<{$smarty.const._MA_TADDISCUS_TOGGLE_DISABLE}>"><img src="../images/yes.gif" alt="" aria-hidden="true" class="img-fluid"></button>
              <{else}>
                <button type="button" data-post-url="main.php?op=changeBoardStatus&act=1&BoardID=<{$all.BoardID}>" data-post-token="<{$post_token}>" class="btn btn-sm btn-outline-secondary" aria-label="<{$smarty.const._MA_TADDISCUS_TOGGLE_ENABLE}> (<{$all.BoardTitle|escape:'html'}>)" title="<{$smarty.const._MA_TADDISCUS_TOGGLE_ENABLE}>"><img src="../images/no.gif" alt="" aria-hidden="true" class="img-fluid"></button>
              <{/if}>
            </td>
            <td>
              <form action="main.php" method="post" class="form-horizontal" role="form">
                <div class="form-group row mb-3">
                  <div class="col-sm-6">
                    <label for="NewBoardID_<{$all.BoardID}>" class="visually-hidden"><{$smarty.const._MA_TADDISCUS_MOVE_TO}></label>
                    <select id="NewBoardID_<{$all.BoardID}>" name="NewBoardID" class="form-control form-select">
                      <option value=""><{$smarty.const._MA_TADDISCUS_MOVE}></option>
                      <{$all.board_menu_options}>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <input type="hidden" name="BoardID" value="<{$all.BoardID}>">
                    <input type="hidden" name="op" value="moveToBoardID"><input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$post_token}>">
                    <button type="submit" class="btn btn-sm btn-info"><{$smarty.const._MA_TADDISCUS_MERGE}></button>

                    <{if $all.BoardEnable==0}>
                      <button type="button" onclick="delete_tad_discuss_board_func(<{$all.BoardID}>);" class="btn btn-sm btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
                    <{/if}>
                    <a href="main.php?op=tad_discuss_board_form&BoardID=<{$all.BoardID}>" class="btn btn-sm btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                  </div>
                </div>
              </form>
            </td>
          </tr>

          <!--子分類-->
          <{if $all.subBoard|default:false}>
            <{foreach item=sb from=$all.subBoard}>
              <tr id="tr_<{$sb.BoardID}>" style="background-color:<{$sb.color}>;">
                <td>
                  <img src="<{$sb.pic}>" alt="<{$sb.BoardTitle|escape:'html'}>" class="img-thumbnail img-fluid" style="max-width:100px;margin-left: 20px;">
                </td>
                <td>
                  <a href="main.php?BoardID=<{$sb.BoardID}>"><{$sb.BoardTitle|escape:'html'}></a>
                  <div class="small my-2" style="max-width:300px;color:#595959;"><{$sb.BoardDesc}></div>
                </td>
                <td>
                  <div style="margin:6px 0px;"><{$sb.BoardNum}></div>
                  <div><{$sb.BoardNum2}></div>
                </td>
                <td><{$sb.BoardManager}></td>
                <td>
                  <{if $sb.BoardEnable=="1"}>
                    <button type="button" data-post-url="main.php?op=changeBoardStatus&act=0&BoardID=<{$sb.BoardID}>" data-post-token="<{$post_token}>" class="btn btn-sm btn-outline-secondary" aria-label="<{$smarty.const._MA_TADDISCUS_TOGGLE_DISABLE}> (<{$sb.BoardTitle|escape:'html'}>)" title="<{$smarty.const._MA_TADDISCUS_TOGGLE_DISABLE}>"><img src="../images/yes.gif" alt="" aria-hidden="true" class="img-fluid"></button>
                  <{else}>
                    <button type="button" data-post-url="main.php?op=changeBoardStatus&act=1&BoardID=<{$sb.BoardID}>" data-post-token="<{$post_token}>" class="btn btn-sm btn-outline-secondary" aria-label="<{$smarty.const._MA_TADDISCUS_TOGGLE_ENABLE}> (<{$sb.BoardTitle|escape:'html'}>)" title="<{$smarty.const._MA_TADDISCUS_TOGGLE_ENABLE}>"><img src="../images/no.gif" alt="" aria-hidden="true" class="img-fluid"></button>
                  <{/if}>
                </td>
                <td>
                  <form action="main.php" method="post" class="form-horizontal" role="form">
                    <div class="form-group row mb-3">
                      <div class="col-sm-6">
                        <label for="NewBoardID_<{$sb.BoardID}>" class="visually-hidden"><{$smarty.const._MA_TADDISCUS_MOVE_TO}></label>
                        <select id="NewBoardID_<{$sb.BoardID}>" name="NewBoardID" class="form-control form-select">
                          <option value=""><{$smarty.const._MA_TADDISCUS_MOVE}></option>
                          <{$sb.board_menu_options}>
                        </select>
                      </div>
                      <div class="col-sm-6">
                        <input type="hidden" name="BoardID" value="<{$sb.BoardID}>">
                        <input type="hidden" name="op" value="moveToBoardID"><input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$post_token}>">
                        <button type="submit" class="btn btn-sm btn-info"><{$smarty.const._MA_TADDISCUS_MERGE}></button>

                        <{if $sb.BoardEnable==0}>
                          <button type="button" onclick="delete_tad_discuss_board_func(<{$sb.BoardID}>);" class="btn btn-sm btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
                        <{/if}>
                        <a href="main.php?op=tad_discuss_board_form&BoardID=<{$sb.BoardID}>" class="btn btn-sm btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                      </div>
                    </div>
                  </form>
                </td>
              </tr>
              <{/foreach}>
            <{/if}>
          <{/foreach}>
        </tbody>
      </table>
      </div>
    <{/if}>

    <a href="main.php?op=tad_discuss_board_form" class="btn btn-info"><{$smarty.const._MA_TADDISCUS_ADD_BOARD}></a>
  <{/if}>
</div>