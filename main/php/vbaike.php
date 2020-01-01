<?php
/**
 * baseVbaike：微百科系统基础框架
 */
class baseVbaike extends baseSql
{
    // post_vbaike：创建微百科
    // 参数 a：创建者UID，参数 b：条目名称，参数 c：条目头像链接，参数 d：条目类型，参数 e：条目属性，参数 f：条目内容，参数 g：参数拓展链接
    public function post_vbaike($a, $b, $c, $d, $e, $f, $g)
    {
        return parent::insertData($this->table_vbaike, "`id`, `uid`, `name`, `avatar`, `type`, `prop`, `content`, `link`, `cert`, `ctime`, `locked`", "NULL, '" . addslashes($a) . "', '" . addslashes($b) . "', '" . addslashes($c) . "', '" . addslashes($d) . "', '" . addslashes($e) . "', '" . addslashes($f) . "', '" . addslashes($g) . "', '0', CURRENT_TIMESTAMP, '0'");
    }
    // getNewVbaikeId：获取最新微百科BID
    public function getNewVbaikeId()
    {
        return $this->sql_body->query("SELECT MAX(`id`) FROM `{$this->table_vbaike}`")->fetch_assoc()['MAX(`id`)'];
    }
    // bidExists：是否存在BID
    // 参数 a：微百科BID
    public function bidExists($a)
    {
        return parent::queryWhereData($this->table_vbaike, "`id`='" . addslashes($a) . "'")->num_rows > 0;
    }
    // getVbaikeInfo：获取微百科信息
    // 参数 a：微百科BID，参数 b：是否HTML化
    // 请勿为 c，d 赋值
    public function getVbaikeInfo($a, $b = true, $c = '', $d = '')
    {
        $c = parent::queryWhereData($this->table_vbaike, "`id`='" . addslashes($a) . "'");
        if ($c->num_rows > 0) {
            $c = $c->fetch_object();
            $d = array("id" => $c->id, "uid" => $c->uid, "name" => $c->name, "avatar" => $c->avatar, "type" => $c->type, "prop" => $c->prop, "content" => $c->content, "link" => $c->link, "cert" => $c->cert, "ctime" => $c->ctime, "locked" => $c->locked);
            if ($b) {
                foreach ($d as $key => $key_value) {
                    $d[$key] = htmlentities($key_value, ENT_QUOTES, 'utf-8');
                    $d[$key] = str_replace(" ", "&nbsp;", $d[$key]);
                }
            }
            if ($d['avatar'] == "default") {
                $d['avatar'] = site_url . "main/img/vbaike_default.png";
            }
            return $d;
        } else {
            $d = array("id" => $a, "uid" => "1", "name" => "已删除微百科", "avatar" => site_url . "main/img/vbaike_default.png", "type" => "0", "content" => "0", "link" => "empty", "cert" => "0", "ctime" => "1970-01-01 00:00:00", "locked" => "0");
            return $d;
        }
    }
    // vbaikeIsLocked：微百科条目是否被锁定，参数 value：话题订阅锁定码，0或者1
    public function vbaikeIsLocked($value)
    {
        return $value == "1";
    }
    // lockVbaike：锁定微百科条目
    // 参数 a：条目BID
    public function lockVbaike($a)
    {
        return parent::updateData($this->table_vbaike, "`locked`='1'", "`id`='" . addslashes($a) . "'") === true;
    }
    // hideComplaintVbaike：隐藏微百科举报条目
    // 参数 a：条目BID
    public function hideComplaintVbaike($a)
    {
        return parent::deleteData($this->table_complaint, "`info`='" . addslashes($a) . "' AND `type`='vbaike'") === true;
    }
    // unlockVbaike：解锁微百科条目
    public function unlockVbaike($a)
    {
        return parent::updateData($this->table_vbaike, "`locked`='0'", "`id`='" . addslashes($a) . "'") === true;
    }
    // updateVbaikeData：更新微百科数据
    // 参数 a：条目BID，参数 b：条目头像链接， 参数 c：条目属性， 参数 d：条目内容， 参数 e：条目拓展链接
    public function updateVbaikeData($a, $b, $c, $d, $e)
    {
        return parent::updateData($this->table_vbaike, "`avatar`='" . addslashes($b) . "', `prop`='" . addslashes($c) . "', `content`='" . addslashes($d) . "', `link`='" . addslashes($e) . "'", "`id`='" . addslashes($a) . "'") === true;
    }
    // deleteVbaike：删除微百科数据
    // 参数 a：条目BID
    public function deleteVbaike($a)
    {
        return parent::deleteData($this->table_vbaike, "`id`='" . addslashes($a) . "'") === true;
    }
    // formatVbaikeAvatar：格式化条目头像
    // 参数 a：头像链接
    public function formatVbaikeAvatar($a)
    {
        if ($a == "default") {
            $a = site_url . "main/img/vbaike_default.png";
        }
        return htmlentities($a, ENT_QUOTES, 'utf-8');
    }
    // complaint_topic：举报微百科条目
    // 参数 a：条目BID
    public function complaint_vbaike($a)
    {
        if (parent::queryWhereData($this->table_complaint, "`type`='vbaike' AND `info`='" . addslashes($a) . "'")->num_rows > 0) {
            return true;
        } else {
            return parent::insertData($this->table_complaint, "`id`, `type`, `info`, `ctime`", "NULL, 'vbaike', '" . addslashes($a) . "', CURRENT_TIMESTAMP") === true;
        }
    }
    // formatVbaikeType：格式化微百科类型
    // 参数 a：类型代号
    public function formatVbaikeType($a)
    {
        switch ($a) {
            case '1':
                return '音乐';
                break;
            case '2':
                return '影视';
                break;
            case '3':
                return '书籍';
                break;
            case '4':
                return '游戏';
                break;
            case '5':
                return '动漫';
                break;
            case '6':
                return '小说系列';
                break;
            case '7':
                return '画集';
                break;
            case '8':
                return '计算机语言';
                break;
            case '9':
                return '计算机程序';
                break;
            case '10':
                return '网络用语';
                break;
            case '11':
                return '团体名称';
                break;
            case '12':
                return '词汇';
                break;
            case '13':
                return '数学公式';
                break;
            case '14':
                return '名词';
                break;
            case '15':
                return '动词';
                break;
            case '16':
                return '形容词';
                break;
            default:
                return '其他';
                break;
        }
    }
    // getCertState：获取是否认证
    // 参数 a：认证代码
    public function getCertState($a)
    {
        return $a == "1";
    }
}
$base_vbaike = new baseVbaike($sql);
