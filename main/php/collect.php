<?php
// collect_data：收藏数据
// 参数 x：外部的 $base_sql 全局函数
// 参数 a：用户UID
// 参数 b：收藏类型
// 参数 c：收藏信息
function collect_data($x, $a, $b = 'undefined', $c = 'null')
{
    return $x->insertData($x->table_collect, "`id`, `uid`, `type`, `info`, `ctime`, `locked`", "NULL, '" . addslashes($a) . "', '" . addslashes($b) . "', '" . addslashes($c) . "', CURRENT_TIMESTAMP, '0'") === true;
}
// collect_read_type：读取收藏数据表单（按照类型）
// 参数 x：外部的 $base_sql 全局函数
// 参数 a：用户UID
// 参数 b：收藏类型名称
// 参数 c：附加MySQL参数
function collect_read_type($x, $a, $b = 'undefined', $c = '')
{
    return $x->queryWhereData($x->table_collect, "`uid`='" . addslashes($a) . "' AND `type`='" . addslashes($b) . "'", $c);
}
// collect_read_id：读取收藏数据 （按照收藏ID）
// 参数 x：外部的 $base_sql 全局函数
// 参数 a：收藏ID
function collect_read_id($x, $a)
{
    return $x->queryWhereData($x->table_collect, "`id`='" . addslashes($a) . "'");
}
// collect_exist：收藏是否存在
// 参数 x：外部的 $base_sql 全局函数
// 参数 a：用户UID
// 参数 b：收藏类型
// 参数 c；收藏值
function collect_exist($x, $a, $b, $c)
{
    return $x->queryWhereData($x->table_collect, "`uid`='" . addslashes($a) . "' AND `type`='" . addslashes($b) . "' AND `info`='" . addslashes($c) . "'")->num_rows > 0;
}
// delete_collect：删除收藏
// 参数 x：外部的 $base_sql 全局函数
// 参数 a：用户UID
// 参数 b：收藏类型
// 参数 c；收藏值
function delete_collect($x, $a, $b, $c)
{
    return $x->deleteData($x->table_collect, "`uid`='" . addslashes($a) . "' AND `type`='" . addslashes($b) . "' AND `info`='" . addslashes($c) . "'") === true;
}
