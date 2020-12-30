<?php
// buildShareView：构建分享控件
// 参数 a：要分享的链接
function buildShareView($a = '')
{
    $title = rawurlencode("信息分享");
    $content = rawurlencode("(来自 MX Blogger)");
    $url_code = rawurlencode($a);
    $view = <<<HTML
<span class="base_share_text">分享：</span>
<a class="base_share base_share_sina" href="http://v.t.sina.com.cn/share/share.php?url={$url_code}&title={$content}" title="分享到新浪微博" target="_blank"></a>
<a class="base_share base_share_douban" href="http://www.douban.com/recommend/?url={$url_code}&title={$content}" title="分享到豆瓣网" target="_blank"></a>
<a class="base_share base_share_twitter" href="https://twitter.com/intent/tweet?source=webclient&text={$content}&url={$url_code}" title="分享到Twitter" target="_blank"></a>
<a class="base_share_qzone" href="https://sns.qzone.qq.com/cgi-bin/qzshare/cgi_qzshare_onekey?summary={$content}&url={$url_code}&pics=" title="分享到QQ空间" target="_blank"></a>
<a class="base_share_qq" href="https://connect.qq.com/widget/shareqq/index.html?title={$title}&url={$url_code}&summary={$content}" title="分享给QQ好友" target="_blank"></a>
HTML;
    return $view;
}
