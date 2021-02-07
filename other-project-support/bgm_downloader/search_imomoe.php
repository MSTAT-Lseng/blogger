<?php
if (isset($_GET['svalue'])) {
    $page_str = '';
    if (isset($_GET['page'])) {
        $page_str = "?page=" . $_GET['page'];
    } else {
        $page_str = "";
    }
    $url = 'http://www.imomoe.ai/search.asp' . $page_str;
    $data = array('searchword' => iconv("utf-8", "gb2312//IGNORE", $_GET['svalue']));
    $data = http_build_query($data);
    $opts = array('http' => array('method' => 'POST', 'header' => "Content-type: application/x-www-form-urlencoded\r\n" . "Content-Length: " . strlen($data) . "\r\n", 'content' => $data));
    $ctx = stream_context_create($opts);
    $html = @file_get_contents($url, '', $ctx);
    header('Content-Type: text/plain; charset=utf-8');
    $html = iconv("gb2312", "utf-8//IGNORE", $html);
    echo $html;
}
