<?php
// 由 v1.0.x 版本的文章链接重定向到 v1.1.x 版本的文章链接，仅支持映射在 v1.0.x 时期发布的文章
if (isset($_GET['tid'])) {
    $tid = (int) $_GET['tid'];
    // v1.0.x 的文章 tid
    $cid = 0;
    // v1.1.x 的文章 cid
    switch ($tid) {
        // 映射 tid 到 cid
        case 1:
            $cid = 1;
            break;
        case 2:
            $cid = 9;
            break;
        case 3:
            $cid = 10;
            break;
        case 4:
            $cid = 12;
            break;
        case 5:
            $cid = 15;
            break;
        case 6:
            $cid = 20;
            break;
        case 7:
            $cid = 22;
            break;
        case 8:
            $cid = 24;
            break;
        case 9:
            $cid = 26;
            break;
        case 10:
            $cid = 27;
            break;
        case 11:
            $cid = 29;
            break;
        case 12:
            $cid = 32;
            break;
        case 13:
            $cid = 52;
            break;
        case 15:
            $cid = 54;
            break;
        case 16:
            $cid = 56;
            break;
        case 17:
            $cid = 57;
            break;
        case 18:
            $cid = 60;
            break;
        case 19:
            $cid = 61;
            break;
        case 20:
            $cid = 62;
            break;
        case 21:
            $cid = 63;
            break;
        case 22:
            $cid = 64;
            break;
        case 23:
            $cid = 65;
            break;
        case 24:
            $cid = 66;
            break;
        case 25:
            $cid = 68;
            break;
        case 26:
            $cid = 69;
            break;
        case 27:
            $cid = 71;
            break;
        case 28:
            $cid = 72;
            break;
    }
    if ($tid == 14) {
        header('location: ../bgm_downloader/');
    } else {
        header('location: ../index.php/archives/' . $cid . '/');
    }
} else {
    header('location: ../');
}
