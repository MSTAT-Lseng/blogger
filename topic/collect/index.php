<?php
@(require '../../config.php');
$page_title = "添加收藏";
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/topic.php');
@(require '../../main/php/collect.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
@(require '../../main/html/prompt_module.php');
// 是否传递参数
if (isset($_GET['hid'])) {
    $pre_hid = $_GET['hid'];
    // 用户是否登录
    if ($base_user->islogin()) {
        $pre_uid = $base_user->get_loginuid();
        // 是否存在HID
        if ($base_topic->hidExists($pre_hid)) {
            // 是否已经收藏
            if (collect_exist($base_sql, $pre_uid, "topic", $pre_hid)) {
                $html .= (new PromptModule())->create('提示', '您已经收藏过本话题订阅，是否取消收藏？<br><br><a href="../uncollect/?hid=' . $pre_hid . '" class="button_grey_small">取消收藏</a>');
                $base->requireHtmlFrame($html, true, true);
            } else {
                if (collect_data($base_sql, $pre_uid, 'topic', $pre_hid)) {
                    $html .= (new PromptModule())->create('收藏成功', '在个人主页-&gt;收藏导航中可找到<a href="../../user/collect/topic/?' . $pre_uid . '">收藏的话题订阅</a>。');
                    $base->requireHtmlFrame($html, true, true);
                } else {
                    $html .= (new failedModule())->create('提示', '收藏时出现网络问题，请稍后重试~');
                    $base->requireHtmlFrame($html, true, true);
                }
            }
        } else {
            header('location:' . site_url);
        }
    } else {
        header('location:' . site_url . 'user/login');
    }
} else {
    header('location:' . site_url);
}
