<?php
require 'config.php';
require 'main/php/base.php';
header('content-type: text/html; charset=utf-8');
$can_config = false; // 请注意：请在需要开始配置之前将此值修改为 true，配置完毕后修改为 false，防止被其他人配置。

/*
  config_version 释义：
  指定了从某一版本的还原点开始配置 MySQL数据表，比如从 1.0.1 版本开始升级，需要配置 lottery 数据表，但是已经配置完了基础数据表，为了防止重复配置，可以指定 config_version 为 101。
  这样，程序就不会再重复配置基础数据表，保障了结构的稳定性。
  config_version 指定的是 config.php 中的 app_version_code 值，并且指定的是升级前的某一个版本。
*/
$config_version = 100;

if ($can_config) {
  if ($config_version < 101) {
    // 新建数据表
    // 预览主页的聚焦区域数据存储
    $sql->query("CREATE TABLE `blogger`.`$base_sql->table_mainfocus`( `type` TINYTEXT NOT NULL, `title` TEXT NOT NULL, `img` TEXT NOT NULL, `link` TEXT NOT NULL, `ctime` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, PRIMARY KEY(id) ) ENGINE = MyISAM COMMENT = '预览聚焦模块数据';");
    // 用户系统数据表
    $sql->query("CREATE TABLE `blogger`.`$base_sql->table_user`( `uid` INT UNSIGNED NOT NULL AUTO_INCREMENT, `name` TINYTEXT NOT NULL, `password` TINYTEXT NOT NULL, `mail` TINYTEXT NOT NULL, `avatar` TEXT NOT NULL, `sign` TEXT NOT NULL, `level` INT NOT NULL DEFAULT '1',
      `sex` INT NOT NULL DEFAULT '0', `qq` TINYTEXT NOT NULL, `ctime` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, `locked` INT NOT NULL DEFAULT '1', PRIMARY KEY(uid) ) ENGINE = InnoDB COMMENT = '用户系统数据';");
    // 用户找回密码系统数据表
    $sql->query("CREATE TABLE `blogger`.`$base_sql->table_userforget`( `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `key` TINYTEXT NOT NULL, `mail` TINYTEXT NOT NULL, PRIMARY KEY(id) ) ENGINE = InnoDB COMMENT = '用户找回密码数据';");
    // 用户关注系统数据表
    $sql->query("CREATE TABLE `blogger`.`$base_sql->table_usercollect`( `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `collect_uid` INT NOT NULL, `uid` INT NOT NULL, `ctime` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY(id) ) ENGINE = InnoDB COMMENT = '用户关注系统表';");
    // 用户站内邮件系统数据表
    $sql->query("CREATE TABLE `blogger`.`$base_sql->table_usermail`( `id` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '邮件ID', `send_uid` INT NOT NULL COMMENT '发送UID', `uid` INT NOT NULL COMMENT '接收UID', `title` TINYTEXT NOT NULL COMMENT '标题', `content` TEXT NOT NULL COMMENT '内容',
      `read` INT NOT NULL DEFAULT '0' COMMENT '已读状态', `ctime` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '提交时间', PRIMARY KEY(`id`) ) ENGINE = InnoDB COMMENT = '用户站内邮件系统数据表';");
    // 博客文章信息表
    $sql->query("CREATE TABLE `blogger`.`$base_sql->table_forum`( `id` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '文章的ID', `uid` INT NOT NULL COMMENT '发帖用户的UID', `title` TINYTEXT NOT NULL COMMENT '文章标题', `content` MEDIUMTEXT NOT NULL COMMENT '文章内容', `rank` INT NOT NULL COMMENT '文章推荐等级',
      `ctime` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP COMMENT '文章创建时间', `locked` INT NOT NULL DEFAULT '0' COMMENT '是否被锁定', PRIMARY KEY(`id`) ) ENGINE = InnoDB COMMENT = '博客文章信息表';");
    // 博客回复数据表
    $sql->query("CREATE TABLE `blogger`.`$base_sql->table_forum_reply`( `id` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '回复ID', `tid` INT NOT NULL COMMENT '文章TID', `uid` INT NOT NULL COMMENT '用户UID', `rid` INT NOT NULL COMMENT '父级回复ID', `content` TEXT NOT NULL COMMENT '回复内容',
      `ctime` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '回复时间', `locked` INT NOT NULL DEFAULT '0' COMMENT '是否被锁定', PRIMARY KEY(`id`) ) ENGINE = InnoDB COMMENT = '论坛回复系统数据表';");
    // 用户收藏系统数据表
    $sql->query("CREATE TABLE `blogger`.`$base_sql->table_collect`( `id` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '收藏ID', `uid` INT NOT NULL COMMENT '用户UID', `type` TINYTEXT NOT NULL COMMENT '收藏类型', `info` TINYTEXT NOT NULL COMMENT '收藏信息', `ctime` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '收藏时间',
      `locked` INT NOT NULL DEFAULT '0' COMMENT '是否锁定', PRIMARY KEY(`id`) ) ENGINE = InnoDB COMMENT = '用户收藏系统';");
    // 举报系统数据表
    $sql->query("CREATE TABLE `blogger`.`$base_sql->table_complaint`( `id` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '举报ID', `type` TINYTEXT NOT NULL COMMENT '举报类型', `info` TINYTEXT NOT NULL COMMENT '举报内容', `ctime` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP COMMENT '举报提交时间', PRIMARY KEY(`id`) ) ENGINE = InnoDB COMMENT = '举报系统';");
    // 话题订阅数据表
    $sql->query("CREATE TABLE `blogger`.`$base_sql->table_topic`( `id` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '话题ID', `uid` INT NOT NULL COMMENT '用户UID', `name` TINYTEXT NOT NULL COMMENT '话题订阅名称', `avatar` TINYTEXT NOT NULL COMMENT '话题图片链接', `sign` TINYTEXT NOT NULL COMMENT '话题订阅简介', `type` INT NOT NULL COMMENT '话题订阅类型',
      `ctime` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '话题创建时间', `locked` INT NOT NULL DEFAULT '0' COMMENT '话题锁定状态', PRIMARY KEY(`id`) ) ENGINE = InnoDB COMMENT = '话题订阅数据表';");
    // 话题订阅条目数据表
    $sql->query("CREATE TABLE `blogger`.`$base_sql->table_topic_item`( `id` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '条目ID', `hid` INT NOT NULL COMMENT '绑定的话题HID', `item` TEXT NOT NULL COMMENT '条目内容', `ctime` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间', `locked` INT NOT NULL DEFAULT '0' COMMENT '是否锁定',
      PRIMARY KEY(`id`) ) ENGINE = InnoDB COMMENT = '话题条目数据表';");
    // 微百科数据表
    $sql->query("CREATE TABLE `blogger`.`$base_sql->table_vbaike`( `id` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '条目ID', `uid` INT NOT NULL COMMENT '创建者UID', `name` TINYTEXT NOT NULL COMMENT '条目名称', `avatar` TINYTEXT NOT NULL COMMENT '条目头像链接', `type` INT NOT NULL COMMENT '条目类型', `prop` TEXT NOT NULL COMMENT '条目属性',
      `content` TEXT NOT NULL COMMENT '条目内容', `link` TEXT NOT NULL COMMENT '条目拓展链接', `cert` INT NOT NULL DEFAULT '0' COMMENT '条目认证',
      `ctime` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '条目创建时间', `locked` INT NOT NULL DEFAULT '0' COMMENT '是否锁定', PRIMARY KEY(`id`) ) ENGINE = InnoDB COMMENT = '微百科数据表';");

    // 插入初始数据
    // 预览主页的聚焦区域数据存储
    $sql_default_main_focus_data = "INSERT INTO `$base_sql->table_mainfocus` (`type`, `title`, `img`, `link`, `ctime`, `id`) VALUES ('vbaike', '占位条目', 'main/img/img-err.png', '#', CURRENT_TIMESTAMP, NULL),
    ('vbaike', '占位条目', 'main/img/img-err.png', '#', CURRENT_TIMESTAMP, NULL),('vbaike', '占位条目', 'main/img/img-err.png', '#', CURRENT_TIMESTAMP, NULL), ('vbaike', '占位条目', 'main/img/img-err.png', '#', CURRENT_TIMESTAMP, NULL),
    ('vbaike', '占位条目', 'main/img/img-err.png', '#', CURRENT_TIMESTAMP, NULL), ('topic', '占位条目', 'main/img/img-err.png', '#', CURRENT_TIMESTAMP, NULL), ('topic', '占位条目', 'main/img/img-err.png', '#', CURRENT_TIMESTAMP, NULL),
    ('topic', '占位条目', 'main/img/img-err.png', '#', CURRENT_TIMESTAMP, NULL), ('topic', '占位条目', 'main/img/img-err.png', '#', CURRENT_TIMESTAMP, NULL), ('topic', '占位条目', 'main/img/img-err.png', '#', CURRENT_TIMESTAMP, NULL)";
    $sql->query($sql_default_main_focus_data);
    $sql->query("INSERT INTO `$base_sql->table_mainfocus`( `type`, `title`, `img`, `link`, `ctime`, `id` ) VALUES( 'topic_recommend', '未设定', '../main/img/topic_default.png', '#', CURRENT_TIMESTAMP, NULL )");
    configVersion102($sql, $base_sql);
    configVersion105($sql, $base_sql);
    configVersion108($sql, $base_sql);
    echo "<small>初次配置数据库动作已经执行。</small>";
  } else {
    $echo_update_hint = "<small>从版本 " . $config_version . " 升级至版本 108 所需的数据表配置成功。</small>";
    if ($config_version > 100 && $config_version < 102) {
      configVersion102($sql, $base_sql);
      configVersion105($sql, $base_sql);
      configVersion108($sql, $base_sql);
      echo $echo_update_hint;
    } else if ($config_version >= 102 && $config_version < 105) {
      configVersion105($sql, $base_sql);
      configVersion108($sql, $base_sql);
      echo $echo_update_hint;
    } else if ($config_version >= 105 && $config_version < 108) {
      configVersion108($sql, $base_sql);
      echo $echo_update_hint;
    }
  }
} else {
    echo "<small>配置约束未解除。</small>";
}

function configVersion102($sql, $base_sql)
{
  // 配置了 1.0.2 版本所需要的数据库升级
  // 配置抽奖数据表
  $sql->query("CREATE TABLE `blogger`.`$base_sql->table_lottery_info` ( `id` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '抽奖ID' , `uid` INT NOT NULL COMMENT '抽奖人UID' , `lotteryid` INT NOT NULL COMMENT '奖品ID' , `ctime` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP COMMENT '抽奖时间' , `contact` TEXT NOT NULL COMMENT '联系方式' ,
    PRIMARY KEY (`id`) ) ENGINE = InnoDB COMMENT = '抽奖信息数据表';");
}

function configVersion105($sql, $base_sql)
{
    // 配置了 1.0.5 版本所需要的数据库升级
    // 配置博客文章头图表
    $sql->query("ALTER TABLE `{$base_sql->table_forum}` ADD `image` TINYTEXT NOT NULL AFTER `locked`;");
}

function configVersion108($sql, $base_sql)
{
  // 配置了 1.0.8 版本所需要的数据库升级
  // 配置了 “番剧下载” 用户统计插件
  $sql->query("CREATE TABLE `blogger`.`bgmdown_stat` ( `id` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '统计ID' , `device` TEXT NOT NULL COMMENT '设备ID' , `platform` TEXT NOT NULL COMMENT '设备平台' , `appver` TEXT NOT NULL COMMENT '应用版本' , `userip` TEXT NOT NULL COMMENT '用户IP地址' , `ctime` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP , PRIMARY KEY (`id`)) ENGINE = InnoDB COMMENT = '“番剧下载”用户统计';");
}
