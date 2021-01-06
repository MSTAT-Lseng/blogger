<?php
/**
* stringUtil：字符串操作拓展类
*/
class stringUtil
{
    /* checkLength：检查字符串长度是否在允许的范围内
     * 参数 value：字符串
     * 参数 format_bytes：一个字符所占用的字节长度
     * 参数 length_format：允许的最大长度
     * 参数 allow_empty：是否允许空字符串通过检查
     * Notice：请勿为 cahce 赋值。 */
    public function checkLength($value, $format_bytes, $length_format, $allow_empty = false)
    {
        $cache = mb_strlen($value, 'utf-8') * $format_bytes <= $length_format;
        if ($allow_empty) {
            $cache;
        } else {
            if (mb_strlen($value, 'utf-8') < 1) {
                return false;
            } else {
                return $cache;
            }
        }
    }
    // cut_str：截取字符串前几位，a：字符串，b：截取位数，c：是否显示省略号
    public function cut_str($a, $b, $c = false)
    {
        if (mb_strlen($a, 'utf-8') < (int) $b) {
            return $a;
        } else {
            if ($c) {
                return mb_substr($a, 0, $b, 'utf-8') . "...";
            } else {
                return mb_substr($a, 0, $b, 'utf-8');
            }
        }
    }
    // del_bbcode_format：将BBCode代码转换到普通纯文本格式，$value：未经转换的原始字符串
    public function del_bbcode_format($value = '')
    {
        $count = (int) substr_count($value, '[');
        for ($i = 0; $i < $count; $i++) {
            $start = strpos($value, '[');
            //开始位置
            $end = strpos($value, ']', $start + 1);
            // 结束位置
            $value = substr($value, 0, $start) . substr($value, $end + 1, strlen($value));
        }
        return $value;
    }
}
$str_util = new stringUtil();
// 程序变量：stringUtil类封装体
