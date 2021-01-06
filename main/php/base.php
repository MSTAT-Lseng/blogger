<?php
// base.php 程序基础配置
$html = '';
// 程序变量：HTML代码存储变量
if (!isset($root_path)) {
    $root_path = '';
}
// 程序变量：文件基于根目录的相对位置
if (!isset($page_title)) {
    $page_title = site_name_cn;
}
// 程序变量：文件标题
/**
* baseApp：程序基础类：
* 参数 a：页面标题传参，
* 参数 b：网站根目录位置
*/
class baseApp
{
    var $title;
    var $rootpath;
    var $pagehtml;
    var $islogined = false;
    var $user_login_uid;
    var $user_login_avatar;
    function __construct($a, $b)
    {
        $this->title = $a;
        $this->rootpath = $b;
    }
    public function getTitle()
    {
        return $this->title;
    }
    // 获得页面标题函数
    // requireHtmlFrame：输出HTML框架函数
    // 参数 a：body主体内容，
    // b：是否包含头部，
    // c：是否包含底部
    public function requireHtmlFrame($a, $b = true, $c = true)
    {
        $this->pagehtml = $a;
        @(require $this->rootpath . 'main/html/html_frame.php');
    }
    // requireHtmlFrame_V2：获取新版输出HTML框架函数
    // 参数 a：body主体内容，
    // b：是否包含头部，
    // c：是否包含底部
    public function requireHtmlFrame_V2($a, $b = true, $c = true)
    {
        $this->pagehtml = $a;
        @(require $this->rootpath . 'main/html/html_frame_v2.php');
    }
    // getHtmlCopyright：获得HTML格式的网站版权
    public function getHtmlCopyright()
    {
        return htmlentities(copyright, ENT_QUOTES, 'utf-8');
    }
}
/**
* baseSql：数据库基础类
* 参数 a：MySQLi数据库连接体 mysqli($servername, $username, $password, $database_name);
*/
class baseSql
{
    var $sql_body;
    var $table_mainfocus = "main_focus";
    // 预览聚焦模块所对应的数据库表名称
    var $table_user = "user";
    // 用户系统存储表
    var $table_userforget = "forget";
    // 用户找回密码系统存储表
    var $table_usercollect = "user_collect";
    // 用户关注系统数据表
    var $table_usermail = "user_mail";
    // 用户站内邮件系统数据表
    var $table_forum = "forum";
    // 博客文章信息表
    var $table_forum_reply = "forum_reply";
    // 博客回复系统数据表
    var $table_collect = "collect";
    // 用户收藏系统
    var $table_complaint = "complaint";
    // 用户举报系统
    var $table_topic = "topic";
    // 话题订阅数据表
    var $table_topic_item = "topic_item";
    // 话题订阅条目数据表
    var $table_vbaike = "vbaike";
    // 微百科数据表
    var $table_lottery_info = "lottery_info";
    // 抽奖信息数据表
    function __construct($a)
    {
        $this->sql_body = $a;
    }
    /* insertData 插入数据函数
     * 参数 tb：表名称
     * 参数 fm：表结构
     * 参数 vl：插入内容
     */
    public function insertData($tb, $fm, $vl)
    {
        return $this->sql_body->query("INSERT INTO `{$tb}` ( {$fm} ) VALUES ( {$vl} );") === true;
    }
    /* queryData 查询过滤数据函数
     * 参数 tb：表名称
     * 参数 vl：匹配参数
     * 参数 other：其它参数
     */
    public function queryWhereData($tb, $vl, $other = '')
    {
        return $this->sql_body->query("SELECT * FROM `{$tb}` WHERE {$vl} {$other};");
    }
    /* updateData：更新数据条目
     * 参数 tb：表名称
     * 参数 upd：更新信息
     * 参数 it：更新条件
     */
    public function updateData($tb, $upd, $it)
    {
        return $this->sql_body->query("UPDATE `{$tb}` SET {$upd} WHERE {$it} ;");
    }
    /* deleteData：删除数据条目
     * 参数 tb：表名称
     * 参数 it：匹配条件
     */
    public function deleteData($tb, $it)
    {
        return $this->sql_body->query("DELETE FROM `{$tb}` WHERE {$it}");
    }
    // queryData：读取表内全部数据，参数 tb：数据表名称，参数 other：其它参数
    public function queryData($tb, $other = '')
    {
        return $this->sql_body->query("SELECT * FROM {$tb} {$other}");
    }
}
$base = new baseApp($page_title, $root_path);
// 程序变量：base类封装体
$base_sql = new baseSql($sql);
//程序变量：baseSql类封装体
