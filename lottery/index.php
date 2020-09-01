<?php
@(require '../config.php');
$page_title = site_name_cn . " 抽奖";
$root_path = "../";
@(require '../main/php/base.php');
@(require '../main/php/user.php');
@(require '../main/php/forum.php');
@(require '../main/php/string_util.php');
@(require '../main/php/lottery.php');
@(require '../main/html/failed_module.php');
@(require '../main/html/prompt_module.php');
@(require 'lottery_database.php');
// 判断是否传递所需参数
if (isset($_GET['lname'])) {
    $lottery_name = $_GET['lname'];
    if (lnameExists($lottery_name, $lottery_name_list)) {
        if (isset($_POST['qq_number'])) {
            // 提交抽奖检测
            if ($base_user->islogin()) {
                if ($_POST['qq_number'] == "") {
                    $html .= (new failedModule())->create('提示', '联系方式不允许为空哦！');
                    $base->requireHtmlFrame($html, true, true);
                } else {
                    if (submitLotteryRequest($base_user->get_loginuid(), $lottery_name_list['phone_note3_2009'], $_POST['qq_number'], $base_sql)) {
                        $html .= (new PromptModule())->create('提交成功', '请等待开奖哦！');
                        $base->requireHtmlFrame($html, true, true);
                    } else {
                        $html .= (new failedModule())->create('提示', '阿哦，提交抽奖失败了，请稍后重试！');
                        $base->requireHtmlFrame($html, true, true);
                    }
                }
            } else {
                header('location:' . site_url . 'user/login');
            }
        } else {
            // 显示抽奖页
            require '../main/html/lottery/' . $lottery_name . '/display_script.php';
        }
    } else {
        $html .= (new failedModule())->create('提示', '该抽奖不存在，请重新检查。');
        $base->requireHtmlFrame($html, true, true);
    }
} else {
    // 抽奖分区暂不对外开放
    $html .= (new failedModule())->create('提示', '该分区不对外开放，如有创建抽奖需求，可通过邮件联系。');
    $base->requireHtmlFrame($html, true, true);
}
