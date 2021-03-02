<?php
require '../../config.php';
$root_path = '../../';
require '../../main/php/base.php';
require '../../main/php/user.php';
// 判断设备是否已经注册
function ExistDevice($device, $sql)
{
    return $sql->queryWhereData('bgmdown_stat', "`device`='" . addslashes($device) . "'")->num_rows > 0;
}
if (isset($_POST['device'], $_POST['platform'], $_POST['appver'])) {
    $device = $_POST['device'];
    $platform = $_POST['platform'];
    $appver = $_POST['appver'];
    $userip = $_SERVER["REMOTE_ADDR"];
    if ($device == "" || $platform == "" || $appver == "") {
        echo 'err: Missing parameter';
    } else {
        if (ExistDevice($device, $base_sql)) {
            $base_sql->updateData('bgmdown_stat', "`appver`='" . addslashes($appver) . "', `userip`='" . addslashes($userip) . "', `ctime`=CURRENT_TIMESTAMP", "`device`='" . addslashes($device) . "'");
            echo 'stat_ok';
        } else {
            $base_sql->insertData('bgmdown_stat', "`id`, `device`, `platform`, `appver`, `userip`, `ctime`", "NULL, '" . addslashes($device) . "', '" . addslashes($platform) . "', '" . addslashes($appver) . "', '" . addslashes($userip) . "', CURRENT_TIMESTAMP");
            echo 'stat_ok';
        }
    }
} else {
    echo 'err: Missing parameter';
}
