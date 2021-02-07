<?php
if (isset($_GET['did'])) {
    $url = 'http://www.imomoe.ai/view/' . $_GET['did'] . '.html';
    $html = file_get_contents($url);
    $html = iconv("gb2312", "utf-8//IGNORE", $html);
    header('Content-Type: text/plain; charset=utf-8');
    echo $html;
}
