<?php
// 判断是否到时间点
$lottery_limit_date = "2020-09-08";
if (strtotime($lottery_limit_date) > time('Y-m-d')) {
    // 过期
    require 'designed.php';
} else {
    // 尚未过期
    require 'designed_close.php';
}
