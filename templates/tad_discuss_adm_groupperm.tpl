  <div class="container-fluid">
  <script type="text/javascript">
  $(document).ready(function() {
    var $tabs = $("#tad_discuss_grouppermform_tabs").tabs({ collapsible: false }); // jQuery UI 1.10 起已無 cookie 選項，jquery.cookie 也不相容 jQuery 4
  });
  </script>
  <div id="tad_discuss_grouppermform_tabs">
    <ul>
      <li><a href="#tabs-1"><{$smarty.const._MA_TADDISCUS_READ_POWER}></a></li>
      <li><a href="#tabs-2"><{$smarty.const._MA_TADDISCUS_POST_POWER}></a></li>
    </ul>
    <div id="tabs-1">
      <{$forum_read|default:''}>
    </div>
    <div id="tabs-2">
      <{$forum_post|default:''}>
    </div>
  </div>
</div>