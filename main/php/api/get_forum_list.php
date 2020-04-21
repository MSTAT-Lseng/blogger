<?php
// get_latest_tid：获取最新帖子tid
// base_forum 实体类
function get_latest_tid($base_forum)
{
    return $base_forum->getNewThreadId();
}
