<?php
@(require '../../config.php');
$page_title = "创建新话题";
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/topic.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
// 用户是否登录
if ($base_user->islogin()) {
    $pre_uid = $base_user->get_loginuid();
    // 用户是否被禁言
    if ($base_user->is_locked($pre_uid)) {
        $html .= (new failedModule())->create('提示', '您的账户等级不允许您创建话题订阅...');
        $base->requireHtmlFrame($html, true, true);
    } else {
        /* 检查是否只有管理员才能执行操作 */
        if (!allow_admin_publish_only || (int) $base_user->user_info_array($base_user->get_loginuid())['level'] > 11) {
            // 话题订阅数量是否超过上限
            if ($base_topic->user_create_max($pre_uid)) {
                $html .= (new failedModule())->create('提示', '您的账户的话题订阅创建数量已经达到上限，无法再继续创建话题订阅...');
                $base->requireHtmlFrame($html, true, true);
            } else {
                // 是否是创建请求
                if (isset($_POST['avatar'], $_POST['title'], $_POST['sign'], $_POST['type'])) {
                    $pre_avatar = $_POST['avatar'];
                    $pre_title = $_POST['title'];
                    $pre_sign = $_POST['sign'];
                    $pre_type = $_POST['type'];
                    // 判断字符串长度是否合法
                    if ($str_util->checkLength($pre_avatar, 1, 80) && $str_util->checkLength($pre_title, 1, 80) && $str_util->checkLength($pre_sign, 1, 80) && $str_util->checkLength($pre_type, 1, 50)) {
                        // 判断标题是否有英文双引号和单引号
                        if (strpos($pre_title, "\"") !== false || strpos($pre_title, "'") !== false) {
                            $html .= (new failedModule())->create('提示', '话题订阅名称不支持英文双引号和单引号');
                            $base->requireHtmlFrame($html, true, true);
                        } else {
                            // 判断是否存在话题名称
                            if ($base_topic->is_exixts_name($pre_title)) {
                                $html .= (new failedModule())->create('提示', '话题订阅名称已被占用，请重新填写...');
                                $base->requireHtmlFrame($html, true, true);
                            } else {
                                // 格式化类型
                                $pre_type_int = (int) $pre_type;
                                if ($pre_type_int < 0) {
                                    $pre_type_int = 0;
                                } else {
                                    if ($pre_type_int > 8) {
                                        $pre_type_int = 0;
                                    }
                                }
                                // 提交信息
                                if ($base_topic->post_topic($pre_title, $pre_avatar, $pre_sign, $pre_type_int, $pre_uid)) {
                                    header('location:' . topic_url . '?hid=' . $base_topic->getNewTopicId());
                                } else {
                                    $html .= (new failedModule())->create('提示', '提交信息时发生网络问题，请稍后重试...');
                                    $base->requireHtmlFrame($html, true, true);
                                }
                            }
                        }
                    } else {
                        $html .= (new failedModule())->create('提示', '字符串长度过长或未填写，请重新补全话题订阅信息...');
                        $base->requireHtmlFrame($html, true, true);
                    }
                } else {
                    @(require '../../main/html/topic/create.php');
                    $base->requireHtmlFrame($html, true, true);
                }
            }
        } else {
            $html .= (new failedModule())->create('提示', '目前站点已经设置只有管理员才能发布广播~');
            $base->requireHtmlFrame($html, true, true);
        }
    }
} else {
    header('location:' . site_url . 'user/login');
}
