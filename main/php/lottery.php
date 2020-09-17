<?php
// 提交抽奖请求
// 参数 uid：抽奖UID、参数 lottery_id：奖品ID、参数 contact：联系QQ
// 参数 base_sql：数据库链接体
function submitLotteryRequest($uid, $lottery_id, $contact, $base_sql)
{
    return $base_sql->insertData($base_sql->table_lottery_info, "`id`, `uid`, `lotteryid`, `ctime`, `contact`", "NULL, " . addslashes($uid) . ", " . addslashes($lottery_id) . ", CURRENT_TIMESTAMP, " . addslashes($contact));
}
