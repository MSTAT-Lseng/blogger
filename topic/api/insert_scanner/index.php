<?php
@(require '../../../config.php');
$page_title = site_name_cn . " 话题订阅";
$root_path = "../../../";
@(require '../../../main/php/base.php');
@(require '../../../main/php/user.php');
@(require '../../../main/php/topic.php');
@(require '../../../main/php/forum.php');
@(require '../../../main/php/string_util.php');
@(require '../../../main/html/failed_module.php');
// 是否传递参数
if (isset($_POST['keyword'], $_POST['tid'])) {
    $pre_tid = $_POST['tid'];
    $pre_keyword = $_POST['keyword'];
    // tid是否存在
    if ($base_forum->tidExists($pre_tid)) {
        // 内容是否匹配
        $pre_info = $base_forum->getThreadContent($pre_tid, false);
        if (strpos($pre_info['content'], "#" . $pre_keyword . "#") === false) {
            $info = array('code' => false, 'msg' => '添加失败，帖子内容中应含有“#' . $pre_keyword . '#”字符。');
        } else {
            $info = array('code' => true, 'msg' => htmlentities($pre_info['title'], ENT_QUOTES, 'utf-8'));
        }
    } else {
        $info = array('code' => false, 'msg' => '未找到该TID对应的帖子');
    }
} else {
    $info = array('code' => false, 'msg' => '传参出现错误');
}
$json_info = json_encode($info);
echo $json_info;
