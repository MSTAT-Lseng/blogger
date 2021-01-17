<?php
@(require '../../config.php');
$page_title = "删除微百科条目";
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/vbaike.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
@(require '../../main/html/prompt_module.php');
// 是否设置BID
if (isset($_GET['bid'])) {
    $pre_bid = $_GET['bid'];
    // BID是否存在
    if ($base_vbaike->bidExists($pre_bid)) {
        // 是否登录
        if ($base_user->islogin()) {
            $pre_uid = $base_user->get_loginuid();
            $bid_uid = $base_vbaike->getVbaikeInfo($pre_bid)['uid'];
            /* 是否有删除权限
             * 1. 是创建者自己
             * 2. 是管理员
             * 满足以上任意一条即可获得删除权限
             */
            $pre_level = (int) $base_user->user_info_array($pre_uid)['level'];
            if ($pre_uid == $bid_uid || $pre_level > 11) {
                if (isset($_GET['check'])) {
                    if ($base_vbaike->deleteVbaike($pre_bid)) {
                        $html .= (new PromptModule())->create('删除成功', '已经从数据库中删除微百科条目数据。');
                        $base->requireHtmlFrame($html, true, true);
                    } else {
                        $html .= (new failedModule())->create('提示', '删除时出现网络问题，请稍后重试~');
                        $base->requireHtmlFrame($html, true, true);
                    }
                } else {
                    @(require '../../main/html/vbaike/delete.php');
                    $base->requireHtmlFrame($html, true, true);
                }
            } else {
                $html .= (new failedModule())->create('提示', '您还没有权限删除此微百科条目。');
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
