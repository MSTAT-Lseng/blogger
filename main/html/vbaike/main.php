<?php
$html .= <<<HTML
<div class="vbaike_main_frame">
<h1>微百科 <span>检索</span></h1>
<p class="x_info">输入条目名称进行检索<br>请用最少字符进行查询，模糊搜索会降低准确度</p>
<form action="../search/" method="get">
<input type="hidden" name="type" value="vbaike">
<input type="text" name="key" placeholder="关键词">
<input type="image" src="../main/img/arrow_right_2.png" alt="提交">
</form>
<p class="x_create"><a href="create">创建条目</a></p>
</div>
<div class="vbaike_main_loading">
<svg xmlns="http://www.w3.org/2000/svg" viewBox="-1 -1 2 2">
<rect x="0.45625" y="-0.09099" width="0.54375" height="0.18198" rx="0.09099" ry="0.09099" fill="rgb(0,0,0)" fill-opacity="0.16863" transform="rotate(0)"></rect>
<rect x="0.45625" y="-0.09099" width="0.54375" height="0.18198" rx="0.09099" ry="0.09099" fill="rgb(0,0,0)" fill-opacity="0.2" transform="rotate(30)"></rect>
<rect x="0.45625" y="-0.09099" width="0.54375" height="0.18198" rx="0.09099" ry="0.09099" fill="rgb(0,0,0)" fill-opacity="0.21961" transform="rotate(60)"></rect>
<rect x="0.45625" y="-0.09099" width="0.54375" height="0.18198" rx="0.09099" ry="0.09099" fill="rgb(0,0,0)" fill-opacity="0.25882" transform="rotate(90)"></rect>
<rect x="0.45625" y="-0.09099" width="0.54375" height="0.18198" rx="0.09099" ry="0.09099" fill="rgb(0,0,0)" fill-opacity="0.32157" transform="rotate(120)"></rect>
<rect x="0.45625" y="-0.09099" width="0.54375" height="0.18198" rx="0.09099" ry="0.09099" fill="rgb(0,0,0)" fill-opacity="0.38039" transform="rotate(150)"></rect>
<rect x="0.45625" y="-0.09099" width="0.54375" height="0.18198" rx="0.09099" ry="0.09099" fill="rgb(0,0,0)" fill-opacity="0.43137" transform="rotate(180)"></rect>
<rect x="0.45625" y="-0.09099" width="0.54375" height="0.18198" rx="0.09099" ry="0.09099" fill="rgb(0,0,0)" fill-opacity="0.54118" transform="rotate(210)"></rect>
<rect x="0.45625" y="-0.09099" width="0.54375" height="0.18198" rx="0.09099" ry="0.09099" fill="rgb(0,0,0)" fill-opacity="0.65098" transform="rotate(240)"></rect>
<rect x="0.45625" y="-0.09099" width="0.54375" height="0.18198" rx="0.09099" ry="0.09099" fill="rgb(0,0,0)" fill-opacity="0.76078" transform="rotate(270)"></rect>
<rect x="0.45625" y="-0.09099" width="0.54375" height="0.18198" rx="0.09099" ry="0.09099" fill="rgb(0,0,0)" fill-opacity="0.90196" transform="rotate(300)"></rect>
<rect x="0.45625" y="-0.09099" width="0.54375" height="0.18198" rx="0.09099" ry="0.09099" fill="rgb(0,0,0)" fill-opacity="1" transform="rotate(330)"></rect>
</svg>
</div>
<script type="text/javascript">
var initBlurVal = 15;
setTimeout("fv_mainInit_blur();", 50);

function fv_mainInit_blur() {
\t\$(".vbaike_main_frame").css("filter", "blur(" + initBlurVal + "px)");
\t--initBlurVal;
\t0 != initBlurVal ? setTimeout("fv_mainInit_blur();", 50) : \$(".vbaike_main_loading").css("display", "none")
}
fv_mainInit_blur();
</script>
HTML
;
