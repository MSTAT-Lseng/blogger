<?php
@(require '../config.php');
$page_title = site_name_cn . " 微百科";
$root_path = "../";
@(require '../main/php/base.php');
@(require '../main/php/user.php');
@(require '../main/php/vbaike.php');
@(require '../main/php/string_util.php');
@(require '../main/html/failed_module.php');
@(require '../main/plugin/jBBCode/jBBCode/Parser.php');
@(require '../main/php/bbcode.php');
// 是否是浏览请求
if (isset($_GET['bid'])) {
    $pre_bid = $_GET['bid'];
    // 是否存在BID
    if ($base_vbaike->bidExists($pre_bid)) {
        $pre_obj = $base_vbaike->getVbaikeInfo($pre_bid);
        $pre_name = $pre_obj['name'];
        $pre_avatar = $pre_obj['avatar'];
        $pre_content = $pre_obj['content'];
        $pre_uid = $pre_obj['uid'];
        $pre_ctime = $pre_obj['ctime'];
        $pre_locked = $pre_obj['locked'];
        $pre_type = $pre_obj['type'];
        $pre_cert = $pre_obj['cert'];
        $pre_cert_state = $base_vbaike->getCertState($pre_cert);
        $pre_link = $pre_obj['link'];
        $pre_prop = $pre_obj['prop'];
        // 创建者信息
        $pre_uid_obj = $base_user->user_info_array($pre_uid);
        $pre_uid_avatar = $base_user->format_userinfo('avatar', $pre_uid_obj['avatar']);
        $pre_uid_name = $base_user->format_userinfo('name', $pre_uid_obj['name']);
        // 是否锁定
        if ($pre_locked == "1") {
            $html .= (new failedModule())->create('提示', '该微百科条目已被锁定，暂时无法查看');
            $base->requireHtmlFrame($html, true, true);
        } else {
            @(require '../main/html/plugin/share_view.php');
            @(require '../main/html/vbaike/view_bid.php');
            $base->requireHtmlFrame($html, true, true);
        }
    } else {
        $html .= (new failedModule())->create('提示', '呜呜呜... 我们没有在数据库中找到该微百科条目');
        $base->requireHtmlFrame($html, true, true);
    }
} else {
    @(require '../main/html/vbaike/main.php');
    $base->requireHtmlFrame_V2($html, true, true);
}
