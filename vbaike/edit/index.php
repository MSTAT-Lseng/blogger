<?php
@(require '../../config.php');
$page_title = "编辑条目 - " . site_name_cn;
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/vbaike.php');
@(require '../../main/php/collect.php');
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
            $pre_vbaike_obj = $base_vbaike->getVbaikeInfo($pre_bid);
            $pre_uid = $base_user->get_loginuid();
            $bid_uid = $pre_vbaike_obj['uid'];
            /* 是否有编辑权限：
             * 先判断是否是已认证条目
             * 如果是则仅允许管理员和创建者编辑
             * 否则允许任何等级为 Lv.3 以上用户（临时禁言除外）编辑
             * 满足以上任意一条即可获得编辑权限
             */
            $pre_user_obj = $base_user->user_info_array($pre_uid);
            $pre_level = (int) $pre_user_obj['level'];
            if ($pre_user_obj['locked'] == "0") {
                $pre_user_locked = true;
            } else {
                $pre_user_locked = false;
            }
            if ($base_vbaike->getCertState($pre_vbaike_obj['cert'])) {
                if ($pre_uid == $bid_uid || $pre_level > 11) {
                    // 是否是提交请求
                    if (isset($_POST['title'], $_POST['avatar'], $_POST['prop'], $_POST['type'], $_POST['content'], $_POST['link'])) {
                        if ($base_vbaike->updateVbaikeData($pre_bid, $_POST['avatar'], $_POST['prop'], $_POST['content'], $_POST['link'])) {
                            header('location:' . vbaike_url . '?bid=' . $pre_bid);
                        } else {
                            $html .= (new failedModule())->create('提示', '传输时出现网络问题，请稍后再试');
                            $base->requireHtmlFrame($html, true, true);
                        }
                    } else {
                        @(require '../../main/html/vbaike/edit_panel.php');
                        $base->requireHtmlFrame($html, true, true);
                    }
                } else {
                    $html .= (new failedModule())->create('提示', '您还没有权限编辑此微百科条目。');
                    $base->requireHtmlFrame($html, true, true);
                }
            } else {
                if (!$pre_user_locked && $pre_level > 2) {
                    if (isset($_POST['title'], $_POST['avatar'], $_POST['prop'], $_POST['type'], $_POST['content'], $_POST['link'])) {
                        if ($base_vbaike->updateVbaikeData($pre_bid, $_POST['avatar'], $_POST['prop'], $_POST['content'], $_POST['link'])) {
                            header('location:' . vbaike_url . '?bid=' . $pre_bid);
                        } else {
                            $html .= (new failedModule())->create('提示', '传输时出现网络问题，请稍后再试');
                            $base->requireHtmlFrame($html, true, true);
                        }
                    } else {
                        @(require '../../main/html/vbaike/edit_panel.php');
                        $base->requireHtmlFrame($html, true, true);
                    }
                } else {
                    $html .= (new failedModule())->create('提示', '您还没有权限编辑此微百科条目。');
                    $base->requireHtmlFrame($html, true, true);
                }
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
