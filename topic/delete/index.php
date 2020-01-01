<?php
@(require '../../config.php');
$page_title = "删除话题订阅";
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/topic.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
@(require '../../main/html/prompt_module.php');
// 是否设置HID
if (isset($_GET['hid'])) {
    $pre_hid = $_GET['hid'];
    // HID是否存在
    if ($base_topic->hidExists($pre_hid)) {
        // 是否登录
        if ($base_user->islogin()) {
            $pre_uid = $base_user->get_loginuid();
            $hid_uid = $base_topic->getTopicInfo($pre_hid)['uid'];
            /* 是否有编辑权限
             * 1. 是创建者自己（并且没有被禁言）
             * 2. 是管理员
             * 满足以上任意一条即可获得编辑权限
             */
            $pre_level = (int) $base_user->user_info_array($pre_uid)['level'];
            if ($pre_uid == $hid_uid || $pre_level > 11) {
                if (isset($_GET['check'])) {
                    if ($base_topic->deleteTopic($pre_hid)) {
                        $html .= (new PromptModule())->create('话题订阅删除成功', '已经从数据库中删除所有话题订阅数据。');
                        $base->requireHtmlFrame($html, true, true);
                    } else {
                        $html .= (new failedModule())->create('提示', '删除时出现网络问题，请稍后重试~');
                        $base->requireHtmlFrame($html, true, true);
                    }
                } else {
                    @(require '../../main/html/topic/delete.php');
                    $base->requireHtmlFrame($html, true, true);
                }
            } else {
                $html .= (new failedModule())->create('提示', '您还没有权限删除此话题订阅。');
                $base->requireHtmlFrame($html, true, true);
            }
        } else {
            header('location:' . site_url . 'user/login');
        }
    } else {
        header('location:' . site_url);
    }
} else {
    header('location:' . site_url);
}
