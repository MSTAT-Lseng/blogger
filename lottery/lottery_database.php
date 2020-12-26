<?php
// 此 list 中 key 为 lottery_name，value 为 lottery_id
$lottery_name_list = array('phone_note3_2009' => 1);
// 判断是否存在 lottery_name
// 参数 lname：要查询的 lottery_name
// 参数 llist：指定的映射表
function lnameExists($lname, $llist)
{
    if (array_key_exists($lname, $llist)) {
        return true;
    } else {
        return false;
    }
}
