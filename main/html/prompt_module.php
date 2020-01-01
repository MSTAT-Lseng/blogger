<?php
/**
 * 单页提示信息模型
 */
class PromptModule
{
    // create：构造函数
    // 传参 a：标题， b：内容。
    // 请勿为 c 赋值。
    public function create($a = '提示', $b = '提示内容', $c = '')
    {
        $c = <<<HTML
<div class="prompt_module_frame">
<h2>{$a}</h2>
<span>{$b}</span>
</div>
HTML;
        return $c;
    }
}
