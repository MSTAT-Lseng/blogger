<?php
@(require '../../config.php');
$page_title = "举报话题订阅";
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
    // 话题订阅是否存在
    if ($base_topic->hidExists($pre_hid)) {
        // 执行动作
        if ($base_topic->complaint_topic($pre_hid)) {
            $html .= (new PromptModule())->create('举报成功', '我们会尽快核对和处理问题，然后按照规则删除或保留该话题订阅。');
            $base->requireHtmlFrame($html, true, true);
        } else {
            $html .= (new failedModule())->create('提示', '举报时出现网络问题，请稍后重试~');
            $base->requireHtmlFrame($html, true, true);
        }
    } else {
        $html .= (new failedModule())->create('提示', '没有在数据库中找到话题订阅~');
        $base->requireHtmlFrame($html, true, true);
    }
} else {
    header('location:' . site_url);
}
