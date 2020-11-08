<?php
// get_latest_tid：获取最新帖子tid
// base_forum 实体类
function get_latest_tid($base_forum)
{
    return $base_forum->getNewThreadId();
}
/**
 * 获得帖子信息流JSON封装
 */
class StreamJsonObject
{
}
/**
 * 获得帖子信息流内容
 */
class StreamContentObject
{
    public function getContent($base_sql, $start, $end)
    {
        $array_obj = array();
        $rows = 0;
        if ($base_sql->num_rows > 0) {
            while ($a = $base_sql->fetch_assoc()) {
                if ((int) $a['id'] > $start - 1 && (int) $a['id'] < $end + 1) {
                    $array_obj[$a['id']] = array('uid' => $a['uid'], 'title' => $a['title'], 'date' => $a['ctime']);
                }
                $rows = $rows + 1;
            }
            return $array_obj;
        } else {
            return array('err' => '404', 'msg' => 'no items available in the search scope.');
            // 没有查询到条目
        }
    }
}
$stream_json_object = new StreamJsonObject();
$json_content_object = new StreamContentObject();
// 获取信息
// $tidstart_param：开始tid，$tidend_param：结束tid，$base_sql：数据库连接体，$json_content_object：内容获取器，$stream_json_object：JSON封装器
function getStreamObject($tidstart_param, $tidend_param, $base_sql, $json_content_object, $stream_json_object)
{
    if ($tidstart_param - allowed_max_delete_tid < 0) {
        $search_start_tid = 0;
    } else {
        $search_start_tid = $tidstart_param - allowed_max_delete_tid;
    }
    // 预先缓存，减少查询数据库次数
    $stream_object = $base_sql->queryData($base_sql->table_forum, "ORDER BY `{$base_sql->table_forum}`.`id` DESC LIMIT " . addslashes($search_start_tid) . ", " . addslashes($tidend_param + allowed_max_delete_tid));
    $stream_json_object->item = $json_content_object->getContent($stream_object, $tidstart_param, $tidend_param);
    $json_str = json_encode($stream_json_object, JSON_UNESCAPED_UNICODE);
    return $json_str;
}
