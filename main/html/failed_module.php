<?php
/**
* failedModule：后台处理出错时页面所给出的提示模板
*/
class failedModule
{
    var $module_html;
    var $siteurl = site_url;
    var $failed_img = 'main/img/failed.png';
    // 构建html函数
    // 参数 title：标题
    // 参数 msg：消息
    public function create($title = '发生了错误', $msg = '呜呜呜... 后台系统处理出错了！ 请稍后重试~')
    {
        $this->module_html = <<<HTML
<div class="failed_module">
<div class="failed_module_left">
<img src="{$this->siteurl}{$this->failed_img}">
</div>
<div class="failed_module_right">
<div class="failed_module_right_frame">
<h2>{$title}</h2>
<span>{$msg}</span>
<div class="failed_module_options">
<a href="{$this->siteurl}">返回博客板块</a><span> 或 </span><a href="javascript:history.back();">返回上一页</a>
</div>
</div>
</div>
<div class="clear"></div>
</div>

HTML;
        return $this->module_html;
    }
}
