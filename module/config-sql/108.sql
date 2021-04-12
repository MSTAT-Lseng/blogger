-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- 主机： localhost
-- 生成日期： 2021-03-29 11:32:43
-- 服务器版本： 5.7.26
-- PHP 版本： 7.3.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 数据库： `blogger`
--

-- --------------------------------------------------------

--
-- 表的结构 `bgmdown_stat`
--

CREATE TABLE `bgmdown_stat` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '统计ID',
  `device` text COLLATE utf8_unicode_ci NOT NULL COMMENT '设备ID',
  `platform` text COLLATE utf8_unicode_ci NOT NULL COMMENT '设备平台',
  `appver` text COLLATE utf8_unicode_ci NOT NULL COMMENT '应用版本',
  `userip` text COLLATE utf8_unicode_ci NOT NULL COMMENT '用户IP地址',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='“番剧下载”用户统计';

-- --------------------------------------------------------

--
-- 表的结构 `collect`
--

CREATE TABLE `collect` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '收藏ID',
  `uid` int(11) NOT NULL COMMENT '用户UID',
  `type` tinytext COLLATE utf8_unicode_ci NOT NULL COMMENT '收藏类型',
  `info` tinytext COLLATE utf8_unicode_ci NOT NULL COMMENT '收藏信息',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '收藏时间',
  `locked` int(11) NOT NULL DEFAULT '0' COMMENT '是否锁定'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='用户收藏系统';

-- --------------------------------------------------------

--
-- 表的结构 `complaint`
--

CREATE TABLE `complaint` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '举报ID',
  `type` tinytext COLLATE utf8_unicode_ci NOT NULL COMMENT '举报类型',
  `info` tinytext COLLATE utf8_unicode_ci NOT NULL COMMENT '举报内容',
  `ctime` timestamp NULL DEFAULT CURRENT_TIMESTAMP COMMENT '举报提交时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='举报系统';

-- --------------------------------------------------------

--
-- 表的结构 `forget`
--

CREATE TABLE `forget` (
  `id` int(10) UNSIGNED NOT NULL,
  `key` tinytext COLLATE utf8_unicode_ci NOT NULL,
  `mail` tinytext COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='用户找回密码数据';

-- --------------------------------------------------------

--
-- 表的结构 `forum`
--

CREATE TABLE `forum` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '文章的ID',
  `uid` int(11) NOT NULL COMMENT '发帖用户的UID',
  `title` tinytext COLLATE utf8_unicode_ci NOT NULL COMMENT '文章标题',
  `content` mediumtext COLLATE utf8_unicode_ci NOT NULL COMMENT '文章内容',
  `rank` int(11) NOT NULL COMMENT '文章推荐等级',
  `ctime` timestamp NULL DEFAULT CURRENT_TIMESTAMP COMMENT '文章创建时间',
  `locked` int(11) NOT NULL DEFAULT '0' COMMENT '是否被锁定',
  `image` tinytext COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='博客文章信息表';

-- --------------------------------------------------------

--
-- 表的结构 `forum_reply`
--

CREATE TABLE `forum_reply` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '回复ID',
  `tid` int(11) NOT NULL COMMENT '文章TID',
  `uid` int(11) NOT NULL COMMENT '用户UID',
  `rid` int(11) NOT NULL COMMENT '父级回复ID',
  `content` text COLLATE utf8_unicode_ci NOT NULL COMMENT '回复内容',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '回复时间',
  `locked` int(11) NOT NULL DEFAULT '0' COMMENT '是否被锁定'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='论坛回复系统数据表';

-- --------------------------------------------------------

--
-- 表的结构 `lottery_info`
--

CREATE TABLE `lottery_info` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '抽奖ID',
  `uid` int(11) NOT NULL COMMENT '抽奖人UID',
  `lotteryid` int(11) NOT NULL COMMENT '奖品ID',
  `ctime` timestamp NULL DEFAULT CURRENT_TIMESTAMP COMMENT '抽奖时间',
  `contact` text COLLATE utf8_unicode_ci NOT NULL COMMENT '联系方式'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='抽奖信息数据表';

-- --------------------------------------------------------

--
-- 表的结构 `main_focus`
--

CREATE TABLE `main_focus` (
  `type` tinytext COLLATE utf8_unicode_ci NOT NULL,
  `title` text COLLATE utf8_unicode_ci NOT NULL,
  `img` text COLLATE utf8_unicode_ci NOT NULL,
  `link` text COLLATE utf8_unicode_ci NOT NULL,
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id` int(10) UNSIGNED NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='预览聚焦模块数据';

--
-- 转存表中的数据 `main_focus`
--

INSERT INTO `main_focus` (`type`, `title`, `img`, `link`, `ctime`, `id`) VALUES
('vbaike', '占位条目', 'main/img/img-err.png', '#', '2021-03-29 03:32:32', 1),
('vbaike', '占位条目', 'main/img/img-err.png', '#', '2021-03-29 03:32:32', 2),
('vbaike', '占位条目', 'main/img/img-err.png', '#', '2021-03-29 03:32:32', 3),
('vbaike', '占位条目', 'main/img/img-err.png', '#', '2021-03-29 03:32:32', 4),
('vbaike', '占位条目', 'main/img/img-err.png', '#', '2021-03-29 03:32:32', 5),
('topic', '占位条目', 'main/img/img-err.png', '#', '2021-03-29 03:32:32', 6),
('topic', '占位条目', 'main/img/img-err.png', '#', '2021-03-29 03:32:32', 7),
('topic', '占位条目', 'main/img/img-err.png', '#', '2021-03-29 03:32:32', 8),
('topic', '占位条目', 'main/img/img-err.png', '#', '2021-03-29 03:32:32', 9),
('topic', '占位条目', 'main/img/img-err.png', '#', '2021-03-29 03:32:32', 10),
('topic_recommend', '未设定', '../main/img/topic_default.png', '#', '2021-03-29 03:32:32', 11);

-- --------------------------------------------------------

--
-- 表的结构 `topic`
--

CREATE TABLE `topic` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '话题ID',
  `uid` int(11) NOT NULL COMMENT '用户UID',
  `name` tinytext COLLATE utf8_unicode_ci NOT NULL COMMENT '话题订阅名称',
  `avatar` tinytext COLLATE utf8_unicode_ci NOT NULL COMMENT '话题图片链接',
  `sign` tinytext COLLATE utf8_unicode_ci NOT NULL COMMENT '话题订阅简介',
  `type` int(11) NOT NULL COMMENT '话题订阅类型',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '话题创建时间',
  `locked` int(11) NOT NULL DEFAULT '0' COMMENT '话题锁定状态'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='话题订阅数据表';

-- --------------------------------------------------------

--
-- 表的结构 `topic_item`
--

CREATE TABLE `topic_item` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '条目ID',
  `hid` int(11) NOT NULL COMMENT '绑定的话题HID',
  `item` text COLLATE utf8_unicode_ci NOT NULL COMMENT '条目内容',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `locked` int(11) NOT NULL DEFAULT '0' COMMENT '是否锁定'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='话题条目数据表';

-- --------------------------------------------------------

--
-- 表的结构 `user`
--

CREATE TABLE `user` (
  `uid` int(10) UNSIGNED NOT NULL,
  `name` tinytext COLLATE utf8_unicode_ci NOT NULL,
  `password` tinytext COLLATE utf8_unicode_ci NOT NULL,
  `mail` tinytext COLLATE utf8_unicode_ci NOT NULL,
  `avatar` text COLLATE utf8_unicode_ci NOT NULL,
  `sign` text COLLATE utf8_unicode_ci NOT NULL,
  `level` int(11) NOT NULL DEFAULT '1',
  `sex` int(11) NOT NULL DEFAULT '0',
  `qq` tinytext COLLATE utf8_unicode_ci NOT NULL,
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `locked` int(11) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='用户系统数据';

-- --------------------------------------------------------

--
-- 表的结构 `user_collect`
--

CREATE TABLE `user_collect` (
  `id` int(10) UNSIGNED NOT NULL,
  `collect_uid` int(11) NOT NULL,
  `uid` int(11) NOT NULL,
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='用户关注系统表';

-- --------------------------------------------------------

--
-- 表的结构 `user_mail`
--

CREATE TABLE `user_mail` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '邮件ID',
  `send_uid` int(11) NOT NULL COMMENT '发送UID',
  `uid` int(11) NOT NULL COMMENT '接收UID',
  `title` tinytext COLLATE utf8_unicode_ci NOT NULL COMMENT '标题',
  `content` text COLLATE utf8_unicode_ci NOT NULL COMMENT '内容',
  `read` int(11) NOT NULL DEFAULT '0' COMMENT '已读状态',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '提交时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='用户站内邮件系统数据表';

-- --------------------------------------------------------

--
-- 表的结构 `vbaike`
--

CREATE TABLE `vbaike` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '条目ID',
  `uid` int(11) NOT NULL COMMENT '创建者UID',
  `name` tinytext COLLATE utf8_unicode_ci NOT NULL COMMENT '条目名称',
  `avatar` tinytext COLLATE utf8_unicode_ci NOT NULL COMMENT '条目头像链接',
  `type` int(11) NOT NULL COMMENT '条目类型',
  `prop` text COLLATE utf8_unicode_ci NOT NULL COMMENT '条目属性',
  `content` text COLLATE utf8_unicode_ci NOT NULL COMMENT '条目内容',
  `link` text COLLATE utf8_unicode_ci NOT NULL COMMENT '条目拓展链接',
  `cert` int(11) NOT NULL DEFAULT '0' COMMENT '条目认证',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '条目创建时间',
  `locked` int(11) NOT NULL DEFAULT '0' COMMENT '是否锁定'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='微百科数据表';

--
-- 转储表的索引
--

--
-- 表的索引 `bgmdown_stat`
--
ALTER TABLE `bgmdown_stat`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `collect`
--
ALTER TABLE `collect`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `complaint`
--
ALTER TABLE `complaint`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `forget`
--
ALTER TABLE `forget`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `forum`
--
ALTER TABLE `forum`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `forum_reply`
--
ALTER TABLE `forum_reply`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `lottery_info`
--
ALTER TABLE `lottery_info`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `main_focus`
--
ALTER TABLE `main_focus`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `topic`
--
ALTER TABLE `topic`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `topic_item`
--
ALTER TABLE `topic_item`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`uid`);

--
-- 表的索引 `user_collect`
--
ALTER TABLE `user_collect`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `user_mail`
--
ALTER TABLE `user_mail`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `vbaike`
--
ALTER TABLE `vbaike`
  ADD PRIMARY KEY (`id`);

--
-- 在导出的表使用AUTO_INCREMENT
--

--
-- 使用表AUTO_INCREMENT `bgmdown_stat`
--
ALTER TABLE `bgmdown_stat`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '统计ID';

--
-- 使用表AUTO_INCREMENT `collect`
--
ALTER TABLE `collect`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '收藏ID';

--
-- 使用表AUTO_INCREMENT `complaint`
--
ALTER TABLE `complaint`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '举报ID';

--
-- 使用表AUTO_INCREMENT `forget`
--
ALTER TABLE `forget`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `forum`
--
ALTER TABLE `forum`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '文章的ID';

--
-- 使用表AUTO_INCREMENT `forum_reply`
--
ALTER TABLE `forum_reply`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '回复ID';

--
-- 使用表AUTO_INCREMENT `lottery_info`
--
ALTER TABLE `lottery_info`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '抽奖ID';

--
-- 使用表AUTO_INCREMENT `main_focus`
--
ALTER TABLE `main_focus`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- 使用表AUTO_INCREMENT `topic`
--
ALTER TABLE `topic`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '话题ID';

--
-- 使用表AUTO_INCREMENT `topic_item`
--
ALTER TABLE `topic_item`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '条目ID';

--
-- 使用表AUTO_INCREMENT `user`
--
ALTER TABLE `user`
  MODIFY `uid` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `user_collect`
--
ALTER TABLE `user_collect`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `user_mail`
--
ALTER TABLE `user_mail`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '邮件ID';

--
-- 使用表AUTO_INCREMENT `vbaike`
--
ALTER TABLE `vbaike`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '条目ID';
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
