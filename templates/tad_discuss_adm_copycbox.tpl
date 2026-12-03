<div class="container-fluid">
  <{if $show_error=='1'}>
    <div class="bg-light p-5 rounded-3 m-3">
      <h3><{$msg|default:''}></h3>
      <{$other_msg|default:''}>
    </div>
  <{else}>
    <button type="button" data-post-url="copycbox.php?op=copycbox" data-post-token="<{$post_token}>" class="btn btn-lg btn-danger float-end mb-2"><{$smarty.const._MA_TADDISCUS_IMPORT_FORM_CBOX}></button>
    <div class="clearfix"></div>
    <{$bar|default:''}>
    <div class="table-responsive" tabindex="0" aria-label="<{$smarty.const._MA_TADDISCUS_CBOX_LIST}>">
    <table class="table table-striped table-bordered table-hover">
    <caption class="visually-hidden" style="caption-side: top;"><{$smarty.const._MA_TADDISCUS_CBOX_LIST}></caption>
    <thead>
    <tr>
      <th scope="col">publisher</th>
      <th scope="col">uid</th>
      <th scope="col">msg</th>
      <th scope="col">post_date</th>
      <th scope="col">ip</th>
      <th scope="col">only_root</th>
      <th scope="col">root_msg</th>
    </tr>
    </thead>

    <tbody>

    <{foreach item=bb from=$all_content}>

    <tr>
        <td><{$bb.publisher|escape:'html'}></td>
        <td><{$bb.uid}></td>
        <td><{$bb.msg|escape:'html'}></td>
        <td><{$bb.post_date}></td>
        <td><{$bb.ip|escape:'html'}></td>
        <td><{$bb.only_root|escape:'html'}></td>
        <td><{$bb.root_msg|escape:'html'}></td>
      </tr>
    <{/foreach}>

    </tbody>
    </table>
    </div>
    <{$bar|default:''}>
  <{/if}>
</div>