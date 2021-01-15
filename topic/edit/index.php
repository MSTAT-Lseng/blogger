<?php
@(require '../../config.php');
$page_title = "编辑信息 - " . site_name_cn;
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/forum.php');
@(require '../../main/php/topic.php');
@(require '../../main/php/collect.php');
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
            // 是否有编辑权限
            // 1. 是创建者自己（并且没有被禁言）
            // 2. 是管理员
            // 满足以上任意一条即可获得编辑权限
            $pre_level = (int) $base_user->user_info_array($pre_uid)['level'];
            if ($pre_uid == $hid_uid || $pre_level > 11) {
                if ($pre_level > 0) {
                    // 是否是基本信息更改
                    if (isset($_POST['avatar'], $_POST['sign'])) {
                        // 判断长度是否合法
                        $pre_change_avatar = $_POST['avatar'];
                        $pre_change_sign = $_POST['sign'];
                        if ($str_util->checkLength($pre_change_avatar, 1, 80) && $str_util->checkLength($pre_change_sign, 1, 80)) {
                            if ($base_topic->updateBaseInfo($pre_hid, $pre_change_avatar, $pre_change_sign)) {
                                header('location:' . topic_url . '?hid=' . $pre_hid);
                            } else {
                                $html .= (new failedModule())->create('提示', '更新时出现网络问题，请稍后重试。');
                                $base->requireHtmlFrame($html, true, true);
                            }
                        } else {
                            $html .= (new failedModule())->create('提示', '字符串长度过长或未填写，请重新补全话题订阅信息...');
                            $base->requireHtmlFrame($html, true, true);
                        }
                    } else {
                        if (isset($_POST['item'])) {
                            // 是条目信息更改
                            $pre_item = $_POST['item'];
                            // 判断是否是0
                            if ($pre_item == "0") {
                                // 提交清空数据
                                if ($base_topic->postItemData($pre_hid, "null")) {
                                    header('location:' . topic_url . '?hid=' . $pre_hid);
                                } else {
                                    $html .= (new failedModule())->create('提示', '更新时出现网络问题，请稍后重试。');
                                    $base->requireHtmlFrame($html, true, true);
                                }
                            } else {
                                // 初步内容过滤
                                // 打印成数组
                                $pre_item = explode(",", $pre_item);
                                $pre_item_packed = "0xtp";
                                $pre_item_num = 0;
                                foreach ($pre_item as $value) {
                                    // 如果是0或条目已经达到100个则跳过
                                    if ($value != "0" || $pre_item_num > 99) {
                                        // 验证信息：话题订阅是否存在
                                        if ($base_forum->tidExists($value)) {
                                            $pre_item_packed .= "," . $value;
                                            $pre_item_num = $pre_item_num + 1;
                                        }
                                    }
                                }
                                // 提交信息
                                if ($base_topic->postItemData($pre_hid, $pre_item_packed)) {
                                    header('location:' . topic_url . '?hid=' . $pre_hid);
                                } else {
                                    $html .= (new failedModule())->create('提示', '更新时出现网络问题，请稍后重试。');
                                    $base->requireHtmlFrame($html, true, true);
                                }
                            }
                        } else {
                            @(require '../../main/html/topic/change_topic.php');
                            $base->requireHtmlFrame($html, true, true);
                        }
                    }
                } else {
                    $html .= (new failedModule())->create('提示', '您的等级不允许您更改此话题订阅。');
                    $base->requireHtmlFrame($html, true, true);
                }
            } else {
                $html .= (new failedModule())->create('提示', '您还没有权限编辑此话题订阅。');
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
