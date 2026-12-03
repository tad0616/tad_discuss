<{if $block|default:false}>
    <{$block.jquery_path}>
    <{$block.SelectBoard}>

        <div id="cboxdiv">
            <iframe title="discuss content" frameborder="0" title="show" width="100%" height="<{$block.height}>" src="<{$xoops_url}>/modules/tad_discuss/cbox.php?BoardID=<{$block.BoardID}>&amp;border_color=<{$block.border_color}>&amp;bg_color=<{$block.bg_color}>&amp;font_color=<{$block.font_color}>" marginheight="2" marginwidth="2" scrolling="auto" allowtransparency="yes" name="discussCboxMain" style="border:#ababab 1px solid;" id="discussCboxMain"></iframe>

            <br>

            <iframe title="discuss form" frameborder="0" title="post" width="100%" height="190" src="<{$xoops_url}>/modules/tad_discuss/post.php?BoardID=<{$block.BoardID}><{if $block.BoardID==0}>&setupRule=<{$block.setupRule}><{/if}>" marginheight="2" marginwidth="2" scrolling="no" allowtransparency="yes" name="discussCboxForm" style="border:#ababab 1px solid;border-top:0px" id="discussCboxForm"></iframe>
            <{if $block.BoardID|default:false}>
                <p><a href="<{$xoops_url}>/modules/tad_discuss/discuss.php?BoardID=<{$block.BoardID}>"><{$smarty.const._MB_TADDISCUS_CBOX_VIEW_ALL}></a></p>
            <{/if}>
        </div>

        <script>
            $(document).ready(function() {
                window.addEventListener('message', function(event) {
                    // 只接受本站 iframe 傳來的訊息
                    if (event.origin !== window.location.origin || !event.data || event.data.type !== 'openFancybox') {
                        return;
                    }
                    $.fancybox({
                        href: event.data.src,
                        type: 'image',
                        beforeShow: function() {
                            console.log('Loading image:', this.href);
                        }
                    });
                }, false);
            });
        </script>
<{/if}>