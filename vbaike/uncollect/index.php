<?php
@(require '../../config.php');
$page_title = "删除收藏";
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/vbaike.php');
@(require '../../main/php/collect.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
@(require '../../main/html/prompt_module.php');
// 是否传递参数
if (isset($_GET['bid'])) {
    $pre_bid = $_GET['bid'];
    // 用户是否登录
    if ($base_user->islogin()) {
        $pre_uid = $base_user->get_loginuid();
        // 是否收藏过微百科条目
        if (collect_exist($base_sql, $pre_uid, "vbaike", $pre_bid)) {
            if (delete_collect($base_sql, $pre_uid, 'vbaike', $pre_bid)) {
                $html .= (new PromptModule())->create('取消收藏成功', '收藏记录已被删除，取消收藏成功。');
                $base->requireHtmlFrame($html, true, true);
            } else {
                $html .= (new failedModule())->create('提示', '取消收藏时出现网络问题，请稍后重试~');
                $base->requireHtmlFrame($html, true, true);
            }
        } else {
            $html .= (new failedModule())->create('提示', '您还没有收藏过该微百科条目~');
            $base->requireHtmlFrame($html, true, true);
        }
    } else {
        header('location:' . site_url . 'user/login');
    }
} else {
    header('location:' . site_url);
}
