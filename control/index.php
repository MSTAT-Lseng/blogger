<?php
@(require '../config.php');
$page_title = "管理员控制";
$root_path = "../";
@(require '../main/php/base.php');
@(require '../main/php/user.php');
@(require '../main/php/forum.php');
@(require '../main/php/topic.php');
@(require '../main/php/vbaike.php');
@(require '../main/php/string_util.php');
@(require '../main/html/failed_module.php');
if ($base_user->islogin()) {
    // 判断等级是否达到要求
    $pre_level = (int) $base_user->format_userinfo('level', $base_user->user_info_array($base_user->get_loginuid())['level']);
    if ($pre_level > 11) {
        // 类型
        if (isset($_GET['type'])) {
            switch ($_GET['type']) {
                case 'user':
                    if (isset($_GET['uid'])) {
                        $pre_task_uid = $_GET['uid'];
                        if ($base_user->uid_exixts($pre_task_uid)) {
                            $pre_task_level = (int) $base_user->format_userinfo('level', $base_user->user_info_array($pre_task_uid)['level']);
                            if ($pre_task_level > 11) {
                                $html .= (new failedModule())->create('提示', '同权限用户无法进行互相操作...');
                                $base->requireHtmlFrame($html, true, true);
                            } else {
                                if (isset($_POST['lock_action'])) {
                                    if ($base_user->set_lock($pre_task_uid)) {
                                        $html .= (new failedModule())->create('执行成功', '用户已被临时禁言，可在以后解禁。');
                                        $base->requireHtmlFrame($html, true, true);
                                    } else {
                                        $html .= (new failedModule())->create('提示', '执行操作时出现网络问题，请稍后重试。');
                                        $base->requireHtmlFrame($html, true, true);
                                    }
                                } else {
                                    if (isset($_POST['unlock_action'])) {
                                        if ($base_user->set_unlock($pre_task_uid)) {
                                            $html .= (new failedModule())->create('执行成功', '用户已被解除禁言，可正常发表广播');
                                            $base->requireHtmlFrame($html, true, true);
                                        } else {
                                            $html .= (new failedModule())->create('执行失败', '有可能用户已经被其它管理员设定为永久禁言。');
                                            $base->requireHtmlFrame($html, true, true);
                                        }
                                    } else {
                                        if (isset($_POST['muted_action'])) {
                                            if ($base_user->set_muted($pre_task_uid)) {
                                                $html .= (new failedModule())->create('执行成功', '用户已被永久禁言，以后将无法发布广播消息。');
                                                $base->requireHtmlFrame($html, true, true);
                                            } else {
                                                $html .= (new failedModule())->create('提示', '执行操作时出现网络问题，请稍后重试。');
                                                $base->requireHtmlFrame($html, true, true);
                                            }
                                        } else {
                                            if (isset($_POST['change_name'], $_POST['name'])) {
                                                $pre_change_name = $_POST['name'];
                                                if ($str_util->checkLength($pre_change_name, 1, 15)) {
                                                    if ($base_user->update_name($pre_task_uid, $pre_change_name)) {
                                                        $html .= (new failedModule())->create('更新成功', '已成功执行更新操作。');
                                                        $base->requireHtmlFrame($html, true, true);
                                                    } else {
                                                        $html .= (new failedModule())->create('提示', '出现网络问题，请稍后重试。');
                                                        $base->requireHtmlFrame($html, true, true);
                                                    }
                                                } else {
                                                    $html .= (new failedModule())->create('提示', '字符长度太长或不合理，请重新填写。');
                                                    $base->requireHtmlFrame($html, true, true);
                                                }
                                            } else {
                                                if (isset($_POST['change_sign'], $_POST['name'])) {
                                                    $pre_change_sign = $_POST['name'];
                                                    if ($str_util->checkLength($pre_change_sign, 1, 80)) {
                                                        if ($base_user->update_usersign($pre_task_uid, $pre_change_sign)) {
                                                            $html .= (new failedModule())->create('更新成功', '已成功执行更新操作。');
                                                            $base->requireHtmlFrame($html, true, true);
                                                        } else {
                                                            $html .= (new failedModule())->create('提示', '出现网络问题，请稍后重试。');
                                                            $base->requireHtmlFrame($html, true, true);
                                                        }
                                                    } else {
                                                        $html .= (new failedModule())->create('提示', '字符长度太长或不合理，请重新填写。');
                                                        $base->requireHtmlFrame($html, true, true);
                                                    }
                                                } else {
                                                    if (isset($_POST['default_avatar'])) {
                                                        if ($base_user->updateAvatar($pre_task_uid, 'default')) {
                                                            $html .= (new failedModule())->create('更新成功', '已成功执行更新操作。');
                                                            $base->requireHtmlFrame($html, true, true);
                                                        } else {
                                                            $html .= (new failedModule())->create('提示', '出现网络问题，请稍后重试。');
                                                            $base->requireHtmlFrame($html, true, true);
                                                        }
                                                    } else {
                                                        @(require '../main/html/control/user_controller.php');
                                                        $base->requireHtmlFrame($html, true, true);
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        } else {
                            $html .= (new failedModule())->create('提示', '未找到用户本体或丢失信息...');
                            $base->requireHtmlFrame($html, true, true);
                        }
                    } else {
                        @(require '../main/html/control/user.php');
                        $base->requireHtmlFrame($html, true, true);
                    }
                    break;
                case 'complaint_thread':
                    if (isset($_POST['lock_thread'], $_POST['tid'])) {
                        $pre_task_tid = $_POST['tid'];
                        if ($base_forum->tidExists($pre_task_tid)) {
                            $pre_task_tid_locked = $base_forum->threadIsLocked($base_forum->getThreadContent($pre_task_tid)['locked']);
                            if ($pre_task_tid_locked) {
                                if ($base_forum->unlockThread($pre_task_tid)) {
                                    $html .= (new failedModule())->create('提示', '帖子已被解锁，可以正常浏览。');
                                    $base->requireHtmlFrame($html, true, true);
                                } else {
                                    $html .= (new failedModule())->create('提示', '操作时出现网络问题，请稍后重试。');
                                    $base->requireHtmlFrame($html, true, true);
                                }
                            } else {
                                if ($base_forum->lockThread($pre_task_tid)) {
                                    $html .= (new failedModule())->create('提示', '帖子已被锁定，暂时无法继续浏览。');
                                    $base->requireHtmlFrame($html, true, true);
                                } else {
                                    $html .= (new failedModule())->create('提示', '操作时出现网络问题，请稍后重试。');
                                    $base->requireHtmlFrame($html, true, true);
                                }
                            }
                        } else {
                            $html .= (new failedModule())->create('提示', '未在数据库中找到要操作的帖子...');
                            $base->requireHtmlFrame($html, true, true);
                        }
                    } else {
                        if (isset($_POST['user_delete_thread'], $_POST['uid'])) {
                            $pre_task_uid = $_POST['uid'];
                            if ($base_forum->clearUserThread($pre_task_uid)) {
                                $html .= (new failedModule())->create('提示', '已清除该用户的全部帖子。');
                                $base->requireHtmlFrame($html, true, true);
                            } else {
                                $html .= (new failedModule())->create('提示', '操作时出现网络问题，请稍后重试。');
                                $base->requireHtmlFrame($html, true, true);
                            }
                        } else {
                            if (isset($_GET['hide'])) {
                                if ($base_forum->hideComplaintThread($_GET['hide'])) {
                                    $html .= (new failedModule())->create('提示', '执行操作成功。');
                                    $base->requireHtmlFrame($html, true, true);
                                } else {
                                    $html .= (new failedModule())->create('提示', '操作时出现网络问题，请稍后重试。');
                                    $base->requireHtmlFrame($html, true, true);
                                }
                            } else {
                                @(require '../main/html/control/complaint_thread.php');
                                $base->requireHtmlFrame($html, true, true);
                            }
                        }
                    }
                    break;
                case 'complaint_topic':
                    if (isset($_POST['lock_topic'], $_POST['hid'])) {
                        $pre_task_hid = $_POST['hid'];
                        if ($base_topic->hidExists($pre_task_hid)) {
                            $pre_task_hid_locked = $base_topic->topicIsLocked($base_topic->getTopicInfo($pre_task_hid)['locked']);
                            if ($pre_task_hid_locked) {
                                if ($base_topic->unlockTopic($pre_task_hid)) {
                                    $html .= (new failedModule())->create('提示', '话题订阅已被解锁，可以正常浏览。');
                                    $base->requireHtmlFrame($html, true, true);
                                } else {
                                    $html .= (new failedModule())->create('提示', '操作时出现网络问题，请稍后重试。');
                                    $base->requireHtmlFrame($html, true, true);
                                }
                            } else {
                                if ($base_topic->lockTopic($pre_task_hid)) {
                                    $html .= (new failedModule())->create('提示', '话题订阅已被锁定，暂时无法继续浏览。');
                                    $base->requireHtmlFrame($html, true, true);
                                } else {
                                    $html .= (new failedModule())->create('提示', '操作时出现网络问题，请稍后重试。');
                                    $base->requireHtmlFrame($html, true, true);
                                }
                            }
                        } else {
                            $html .= (new failedModule())->create('提示', '未在数据库中找到要操作的话题订阅...');
                            $base->requireHtmlFrame($html, true, true);
                        }
                    } else {
                        if (isset($_GET['hide'])) {
                            if ($base_topic->hideComplaintTopic($_GET['hide'])) {
                                $html .= (new failedModule())->create('提示', '执行操作成功。');
                                $base->requireHtmlFrame($html, true, true);
                            } else {
                                $html .= (new failedModule())->create('提示', '操作时出现网络问题，请稍后重试。');
                                $base->requireHtmlFrame($html, true, true);
                            }
                        } else {
                            @(require '../main/html/control/complaint_topic.php');
                            $base->requireHtmlFrame($html, true, true);
                        }
                    }
                    break;
                case 'complaint_vbaike':
                    if (isset($_POST['lock_vbaike'], $_POST['bid'])) {
                        $pre_task_bid = $_POST['bid'];
                        if ($base_vbaike->bidExists($pre_task_bid)) {
                            $pre_task_bid_locked = $base_vbaike->vbaikeIsLocked($base_vbaike->getVbaikeInfo($pre_task_bid)['locked']);
                            if ($pre_task_bid_locked) {
                                if ($base_vbaike->unlockVbaike($pre_task_bid)) {
                                    $html .= (new failedModule())->create('提示', '微百科条目已被解锁，可以正常浏览。');
                                    $base->requireHtmlFrame($html, true, true);
                                } else {
                                    $html .= (new failedModule())->create('提示', '操作时出现网络问题，请稍后重试。');
                                    $base->requireHtmlFrame($html, true, true);
                                }
                            } else {
                                if ($base_vbaike->lockVbaike($pre_task_bid)) {
                                    $html .= (new failedModule())->create('提示', '微百科条目已被锁定，暂时无法继续浏览。');
                                    $base->requireHtmlFrame($html, true, true);
                                } else {
                                    $html .= (new failedModule())->create('提示', '操作时出现网络问题，请稍后重试。');
                                    $base->requireHtmlFrame($html, true, true);
                                }
                            }
                        } else {
                            $html .= (new failedModule())->create('提示', '未在数据库中找到要操作的微百科条目...');
                            $base->requireHtmlFrame($html, true, true);
                        }
                    } else {
                        if (isset($_GET['hide'])) {
                            if ($base_vbaike->hideComplaintVbaike($_GET['hide'])) {
                                $html .= (new failedModule())->create('提示', '执行操作成功。');
                                $base->requireHtmlFrame($html, true, true);
                            } else {
                                $html .= (new failedModule())->create('提示', '操作时出现网络问题，请稍后重试。');
                                $base->requireHtmlFrame($html, true, true);
                            }
                        } else {
                            @(require '../main/html/control/complaint_vbaike.php');
                            $base->requireHtmlFrame($html, true, true);
                        }
                    }
                    break;
                default:
                    @(require '../main/html/control/main.php');
                    $base->requireHtmlFrame($html, true, true);
                    break;
            }
        } else {
            @(require '../main/html/control/main.php');
            $base->requireHtmlFrame($html, true, true);
        }
    } else {
        $html .= (new failedModule())->create('提示', '您还不是管理员，无法执行操作...');
        $base->requireHtmlFrame($html, true, true);
    }
} else {
    header('location:' . site_url . 'user/login');
}
