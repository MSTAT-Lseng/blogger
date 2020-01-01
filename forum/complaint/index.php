<?php
@(require '../../config.php');
$page_title = "举报帖子";
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/forum.php');
@(require '../../main/php/collect.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
@(require '../../main/html/prompt_module.php');
// 是否传递参数
if (isset($_GET['tid'])) {
    $pre_tid = $_GET['tid'];
    // 帖子是否存在
    if ($base_forum->tidExists($pre_tid)) {
        // 执行动作
        if ($base_forum->complaint_thread($pre_tid)) {
            $html .= (new PromptModule())->create('举报成功', '我们会尽快核对和处理问题，然后按照规则删除或保留该帖子。');
            $base->requireHtmlFrame($html, true, true);
        } else {
            $html .= (new failedModule())->create('提示', '举报时出现网络问题，请稍后重试~');
            $base->requireHtmlFrame($html, true, true);
        }
    } else {
        $html .= (new failedModule())->create('提示', '没有在数据库中找到帖子~');
        $base->requireHtmlFrame($html, true, true);
    }
} else {
    header('location:' . site_url);
}
