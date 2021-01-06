<?php
// versionmgr.php 版本控制器
// Tips：使用控制器时需要先引入 config.php
/**
 * VersionMgr：控制器基础模块
 */
class VersionMgr
{
    // 当前软件的版本代码
    var $mgr_appver_code = app_version_code;
    // 当前软件的版本名称
    var $mgr_appver_name = app_version_name;
    // 当前软件的版本类型
    var $mgr_appver_type = app_version_type;
    // 检查是否有且已经更新版本
    public function checkIsUpdated()
    {
        // 检查是否存在版本Cookie信息
        if (isset($_COOKIE['version_code'], $_COOKIE['version_name'], $_COOKIE['version_type'])) {
            // 判定存在后检查客户端信息和服务器信息是否相同
            if ($_COOKIE['version_code'] == $this->mgr_appver_code && $_COOKIE['version_name'] == $this->mgr_appver_name && $_COOKIE['version_type'] == $this->mgr_appver_type) {
                // 一致则返回没有更新
                return false;
            } else {
                // 不一致则返回有且已经更新
                return true;
            }
        } else {
            // 不存在返回没有更新，并且设置Cookie信息。
            $this->setLatestVersion();
            return false;
        }
    }
    // 设置最新版本信息
    public function setLatestVersion()
    {
        setcookie('version_code', $this->mgr_appver_code, time() + 3600 * 24 * 365, '/');
        setcookie('version_name', $this->mgr_appver_name, time() + 3600 * 24 * 365, '/');
        setcookie('version_type', $this->mgr_appver_type, time() + 3600 * 24 * 365, '/');
    }
}
$versionmgr = new VersionMgr();
// 程序变量：VersionMgr类封装体
