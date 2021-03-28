# blogger
MX Blogger Source Code Library

> 本库的内容包含了萌新 Blogger网页端的源代码

## 提示
该库存储的是 1.0.x 版本的 MX Blogger 网页端源码，基于自研内核开发，目前最新版本已经不是 1.0.x 版本，故此库永久停止维护。

## 环境要求
- PHP版本：5.4.45nts
- MySQL版本：不低于5.7.27
- 使用Apache或nginx
- 操作系统：Windows（**该分支仅支持Windows环境下的调试，不提供也没有可供Linux环境下的调试副本，可供Linux环境运行的正式版副本会提供在release中**）
- 推荐使用 [PHPStudy](https://www.xp.cn/) 进行开发

## 初次使用的配置
- 请先创建数据库 `blogger`
- 请修改服务器最大文件上传大小为 `50MB`，PHP 运行最大上传文件为 `100MB`
- 请在 `config.php` 中修改相关基础配置

## config.php 需要修改的数据
- 修改数据库相关配置
```PHP
define('sql_server', 'localhost:3306'); // 数据库服务器位置
define('sql_user', 'root'); // 数据库服务器用户名
define('sql_pwd', 'REPLACE_WITH_YOUR_DB_PASSWORD'); // 数据库服务器密码
define('sql_name', 'blogger'); // 数据库名称
```
以上代码条目代表了数据库服务器地址、数据库用户名和数据库密码，以及数据库名称
- 修改网站路径
```PHP
define('site_url', 'http://127.0.0.1/htdocs/blogger/'); // 网站调试路径，注意：开头要包含 http:// ，结尾要包含 / ，尽量使用 127.0.0.1，如果需要跨设备调试可随时更改为局域网IP。
```
以上条目对应值请修改成您的调试网站的路径

## 初次配置数据库
以上操作修改完成后请打开 `config-mysql.php` 将 `$can_config = false;` 修改为 `$can_config = true;`，然后在浏览器中打开 `你的调试地址/config-mysql.php`，即可完成初次数据库配置操作

## 开始参与开发
执行完以上所有步骤之后即可开始进行你的代码开发了

## 各目录释义
- `about`：关于界面相关
- `addon`：BBCode的额外拓展
- `control`：管理员界面相关
- `data`：用户上传的文件相关
- `debug-tools`：调试工具相关
- `doc`：网站说明相关
- `feedback`：反馈界面相关
- `forum`：论坛相关
- `search`：搜索相关
- `tgroup`：讨论组相关
- `topic`：话题订阅相关
- `user`：用户相关
- `vbaike`：微百科相关
- `board`：公告板/活动页面相关
- `lottery`：抽奖分区相关

本项目的所有目录的名称基本都可以通过翻译获得相关中文概念

## main 目录释义
- `main/css`：StyleSheet文件
- `main/html`：各个页面所引用的HTML文件
- `main/img`：各个页面所引用的图片资源
- `main/js`：各个页面所引用的JavaScript脚本文件
- `main/media`：各个页面所引用的多媒体文件
- `main/php`：驱动网站正常运行的核心PHP脚本
- `main/plugin`：引用的第三方核心插件

各个页面都会有一些基本的注释，可以供您快速上手

请您编写规范的代码，包括缩进等请使用比较统一的格式

推荐您使用 [在线工具](https://tool.lu/) 进行代码格式化
