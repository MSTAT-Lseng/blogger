<?php
// ForumBBCodeExtraParser：论坛额外BBCode解析器
// 参数 value：待解析的文本
function ForumBBCodeExtraParser($value = '')
{
    // 换行替换
    $value = str_replace(PHP_EOL, '<br>' . PHP_EOL, $value);
    // emoji 转换
    for ($i = 1; $i <= 50; $i++) {
        if ($i < 10) {
            $value = str_replace('(emoji0' . $i . ')', '<img src="' . site_url . 'main/img/emoji/0' . $i . '.png">', $value);
        } else {
            $value = str_replace('(emoji' . $i . ')', '<img src="' . site_url . 'main/img/emoji/' . $i . '.png">', $value);
        }
    }
    return $value;
}
// 论坛 BBCode 解析器，参数 value：待解析的文本
function ForumBBCodeParser($value = '')
{
    $value = ForumBBCodeExtraParser($value);
    $parser_object = new JBBCode\Parser();
    $parser_object->addCodeDefinitionSet(new JBBCode\DefaultCodeDefinitionSet());
    // 删除线转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('del', '<del>{param}</del>');
    $parser_object->addCodeDefinition($parser_builder->build());
    // 马赛克文字转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('mask', '<span class="bbcode_mask">{param}</span>');
    $parser_object->addCodeDefinition($parser_builder->build());
    // 字体大小转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('size', '<span style="font-size: {option}px">{param}</span>');
    $parser_builder->setUseOption(true);
    $parser_object->addCodeDefinition($parser_builder->build());
    // 视频转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('video', '<video src="{param}" controls="controls">视频资源无法播放。</video>');
    $parser_object->addCodeDefinition($parser_builder->build());
    // 音乐转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('music', '<audio src="{param}" controls="controls">无法播放音频。</audio>');
    $parser_object->addCodeDefinition($parser_builder->build());
    // 网易云音乐转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('yuncun', '<iframe frameborder="no" border="0" marginwidth="0" marginheight="0" width=300 height=86 src="https://music.163.com/outchain/player?type=2&id={param}&auto=1&height=66"></iframe>');
    $parser_object->addCodeDefinition($parser_builder->build());
    // iframe转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('iframe', '<iframe src="{param}" class="bbcode_iframe">无法运行该iframe</iframe>');
    $parser_object->addCodeDefinition($parser_builder->build());
    // 居中转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('center', '<div class="bbcode_center">{param}</div>');
    $parser_object->addCodeDefinition($parser_builder->build());
    // 居右转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('right', '<div class="bbcode_right">{param}</div>');
    $parser_object->addCodeDefinition($parser_builder->build());
    // 引用转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('quote', '<blockquote class="bbcode_quote">{param}</blockquote>');
    $parser_object->addCodeDefinition($parser_builder->build());
    // 内容宽度转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('width', '<div class="bbcode_width" style="width: {option}px">{param}</div>');
    $parser_builder->setUseOption(true);
    $parser_object->addCodeDefinition($parser_builder->build());
    // code转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('code', '<code>{param}</code>');
    $parser_builder->setParseContent(false);
    $parser_object->addCodeDefinition($parser_builder->build());
    // imgext 转换
    // imgext 包含了添加 referrerPolicy="no-referrer" 的 img 标签，用于解决图片防盗链问题
    $parser_builder = new JBBCode\CodeDefinitionBuilder('imgext', '<img src="{param}" referrerPolicy="no-referrer">');
    $parser_builder->setParseContent(false);
    $parser_object->addCodeDefinition($parser_builder->build());
    // 纯文本转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('pre', '<pre>{param}</pre>');
    $parser_builder->setParseContent(false);
    $parser_object->addCodeDefinition($parser_builder->build());
    $parser_object->parse($value);
    return $parser_object->getAsHtml();
}
// ForumReplyBBCodeParser：论坛回复系统BBCode解析器
// 参数 value：准备解析的文字
function ForumReplyBBCodeParser($value = '')
{
    // 空格转换
    $value = str_replace(" ", '&nbsp;', $value);
    // 基础转换
    $value = ForumBBCodeExtraParser($value);
    $parser_object = new JBBCode\Parser();
    $parser_object->addCodeDefinitionSet(new JBBCode\DefaultCodeDefinitionSet());
    // 删除线转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('del', '<del>{param}</del>');
    $parser_object->addCodeDefinition($parser_builder->build());
    // 马赛克文字转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('mask', '<span class="bbcode_mask">{param}</span>');
    $parser_object->addCodeDefinition($parser_builder->build());
    // 字体大小转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('size', '<span style="font-size: {option}px">{param}</span>');
    $parser_builder->setUseOption(true);
    $parser_object->addCodeDefinition($parser_builder->build());
    // 引用转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('quote', '<blockquote>{param}</blockquote>');
    $parser_object->addCodeDefinition($parser_builder->build());
    // code转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('code', '<code>{param}</code>');
    $parser_builder->setParseContent(false);
    $parser_object->addCodeDefinition($parser_builder->build());
    // 纯文本转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('pre', '<pre>{param}</pre>');
    $parser_builder->setParseContent(false);
    $parser_object->addCodeDefinition($parser_builder->build());
    $parser_object->parse($value);
    return $parser_object->getAsHtml();
}
// 微百科属性解析器
// 参数 value：准备解析的文字
function VbaikePropBBCodeParser($value = '')
{
    // 空格转换
    $value = str_replace(" ", '&nbsp;', $value);
    // 基础转换
    $parser_object = new JBBCode\Parser();
    // 属性名转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('propName', '<span class="vbaike_prop_block"><span class="vbaike_prop_name">{param}</span>');
    $parser_object->addCodeDefinition($parser_builder->build());
    // 属性值转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('propValue', '<span class="vbaike_prop_value">{param}</span></span>');
    $parser_object->addCodeDefinition($parser_builder->build());
    // 转换
    $parser_object->parse($value);
    return $parser_object->getAsHtml();
}
// 微百科链接解析器
// 参数 value：准备解析的文字
function VbaikeLinkBBCodeParser($value = '')
{
    // 空格转换
    $value = str_replace(" ", '&nbsp;', $value);
    // 基础转换
    $parser_object = new JBBCode\Parser();
    // 属性转换
    $parser_builder = new JBBCode\CodeDefinitionBuilder('uVali', '<a href="ijump?u={option}" class="vbaike_url_obj" target="_blank">{param}<img src="../main/img/arrow_right.png"></a>');
    $parser_builder->setUseOption(true)->setParseContent(false)->setOptionValidator(new JBBCode\validators\UrlValidator());
    $parser_object->addCodeDefinition($parser_builder->build());
    $parser_object->parse($value);
    return $parser_object->getAsHtml();
}
