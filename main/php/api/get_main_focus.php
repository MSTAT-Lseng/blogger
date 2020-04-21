<?php
/**
 * JsonObject：JSON封装类
 */
class JsonObject
{
}
// 预先缓存，减少查询数据库次数
$mainfocus_sql_vbaike = $sql->query("SELECT * FROM `{$base_sql->table_mainfocus}` WHERE type='vbaike'");
$mainfocus_sql_topic = $sql->query("SELECT * FROM `{$base_sql->table_mainfocus}` WHERE type='topic'");
$json = new JsonObject();
$json->vbaikeInfo = get_focus_array($mainfocus_sql_vbaike);
$json->topicInfo = get_focus_array($mainfocus_sql_topic);
// 封装为 JSON
$json_str = json_encode($json, JSON_UNESCAPED_UNICODE);
// get_focus_array：获取聚焦数组信息
// 参数 mainfocus_sql：指定的数据库连接体
function get_focus_array($mainfocus_sql)
{
    $array_obj = array();
    $mainfocus_sql_rows = 0;
    if ($mainfocus_sql->num_rows > 0) {
        while ($a = $mainfocus_sql->fetch_assoc()) {
            $array_obj[$mainfocus_sql_rows] = array('title' => $a['title'], 'link' => $a['link'], 'image' => $a['img']);
            $mainfocus_sql_rows = $mainfocus_sql_rows + 1;
        }
    }
    return $array_obj;
}
