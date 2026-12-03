// 帶 data-post-token 的連結改以 POST 送出：網址參數轉為隱藏欄位，並附上 XOOPS token
document.addEventListener('click', function (e) {
    var a = e.target.closest('a[data-post-token]');
    if (!a) {
        return;
    }
    e.preventDefault();

    var url = new URL(a.href, window.location.href);
    url.searchParams.append('XOOPS_TOKEN_REQUEST', a.getAttribute('data-post-token'));

    var form = document.createElement('form');
    form.method = 'post';
    form.action = url.origin + url.pathname;
    if (a.target) {
        form.target = a.target;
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
