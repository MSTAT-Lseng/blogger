<?php
// 判断是否是手机QQ
function isQQBrowser()
{
    if (strpos($_SERVER['HTTP_USER_AGENT'], 'QQ') !== false) {
        if (strpos($_SERVER['HTTP_USER_AGENT'], '_SQ_') !== false) {
            return "QQ";
        } else {
            return "QQBrowser";
        }
    }
    return false;
}
// 初始化传递参数
if (isset($_GET['param'])) {
    $url_path = base64_decode($_GET['param']);
    // 解码路径
} else {
    $url_path = "";
    // 设置后续路径为空
}
$url = "http://blogger.example.com/" . $url_path;
// 设置完整路径
$html = <<<HTML
<!DOCTYPE html>
<html dir="ltr">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
<link rel="stylesheet" href="style.css">
<meta charset="utf-8">
<title>提示</title>
</head>
<body>
<div class="max_width">
<span>请点击右上角“使用浏览器打开”</span>
<br>
<br>
<br>
<div>
<img src="https://i.loli.net/2020/08/23/ZW2dyMbYcINiqae.jpg" alt="操作指引">
</div>
<small>不支持用QQ浏览器打开</small>
</div>
</body>
</html>
HTML;
header('Content-Type: text/html; charset=utf-8');
// 设置头
// 判断是否是QQ系浏览器
if (isQQBrowser() == "QQ" || isQQBrowser() == "QQBrowser") {
    echo $html;
    // 输出 HTML 文件
} else {
    header('location:' . $url);
    // 跳转链接
}
