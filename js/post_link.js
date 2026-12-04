// 帶 data-post-token 的連結或按鈕改以 POST 送出：網址參數轉為隱藏欄位，並附上 XOOPS token
document.addEventListener('click', function (e) {
    var el = e.target.closest('a[data-post-token], button[data-post-url][data-post-token]');
    if (!el) {
        return;
    }
    e.preventDefault();

    var rawUrl = el.tagName === 'A' ? el.href : el.getAttribute('data-post-url');
    var url = new URL(rawUrl, window.location.href);
    url.searchParams.append('XOOPS_TOKEN_REQUEST', el.getAttribute('data-post-token'));

    var form = document.createElement('form');
    form.method = 'post';
    form.action = url.origin + url.pathname;
    var target = el.tagName === 'A' ? el.target : el.getAttribute('data-post-target');
    if (target) {
        form.target = target;
    }
    url.searchParams.forEach(function (value, key) {
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = value;
        form.appendChild(input);
    });
    document.body.appendChild(form);
    form.submit();
});
