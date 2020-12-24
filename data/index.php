<?php
if (isset($_GET['module'])) {
    require '../config.php';
    switch ($_GET['module']) {
        case 'main':
            header('location:' . site_url);
            break;
        case 'forget':
            if (isset($_GET['key'])) {
                header('location:' . site_url . 'user/forget/?token=' . $_GET['key']);
            }
            break;
        case 'thread':
            if (isset($_GET['id'])) {
                header('location:' . forum_url . '?tid=' . $_GET['id']);
            }
            break;
        case 'topic':
            if (isset($_GET['id'])) {
                header('location:' . topic_url . '?hid=' . $_GET['id']);
            }
            break;
        case 'vbaike':
            if (isset($_GET['id'])) {
                header('location:' . vbaike_url . '?bid=' . $_GET['id']);
            }
            break;
    }
}
