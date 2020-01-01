<?php
/**
 * baseTopic：话题订阅系统基础框架
 */
class baseTopic extends baseSql
{
    // user_create_max：是否超过话题注册上限
    // 参数 a：用户UID
    // 限制单个用户最多创建 50 个话题
    public function user_create_max($a)
    {
        return parent::queryWhereData($this->table_topic, "`uid`='" . addslashes($a) . "'")->num_rows > 50;
    }
    // is_exixts_name：是否存在话题名称
    // 参数 a：话题名称
    public function is_exixts_name($a)
    {
        return parent::queryWhereData($this->table_topic, "`name`='" . addslashes($a) . "'")->num_rows > 0;
    }
    // post_topic：创建话题
    // 参数 a：话题名称，参数 b：话题图片链接，参数 c：话题简介，参数 d：话题类型，参数 e：用户UID
    public function post_topic($a, $b, $c, $d, $e)
    {
        return parent::insertData($this->table_topic, "`id`, `uid`, `name`, `avatar`, `sign`, `type`, `ctime`, `locked`", "NULL, '" . addslashes($e) . "', '" . addslashes($a) . "', '" . addslashes($b) . "', '" . addslashes($c) . "', '" . addslashes($d) . "', CURRENT_TIMESTAMP, '0'");
    }
    // getNewTopicId：获取最新话题HID
    public function getNewTopicId()
    {
        return $this->sql_body->query("SELECT MAX(`id`) FROM `{$this->table_topic}`")->fetch_assoc()['MAX(`id`)'];
    }
    // hidExists：是否存在HID
    // 参数 a：话题订阅HID
    public function hidExists($a)
    {
        return parent::queryWhereData($this->table_topic, "`id`='" . addslashes($a) . "'")->num_rows > 0;
    }
    // getTopicInfo：获取话题信息
    // 参数 a：话题HID，参数 b：是否HTML化
    // 请勿为 c，d 赋值
    public function getTopicInfo($a, $b = true, $c = '', $d = '')
    {
        $c = parent::queryWhereData($this->table_topic, "`id`='" . addslashes($a) . "'");
        if ($c->num_rows > 0) {
            $c = $c->fetch_object();
            $d = array("id" => $c->id, "uid" => $c->uid, "name" => $c->name, "avatar" => $c->avatar, "sign" => $c->sign, "type" => $c->type, "ctime" => $c->ctime, "locked" => $c->locked);
            if ($b) {
                foreach ($d as $key => $key_value) {
                    $d[$key] = htmlentities($key_value, ENT_QUOTES, 'utf-8');
                    $d[$key] = str_replace(" ", "&nbsp;", $d[$key]);
                }
            }
            if ($d['avatar'] == "default") {
                $d['avatar'] = site_url . "main/img/topic_default.png";
            }
            return $d;
        } else {
            $d = array("id" => $a, "uid" => "1", "name" => "已删除话题", "avatar" => site_url . "main/img/topic_default.png", "sign" => "话题订阅简介", "type" => "0", "locked" => "0");
            return $d;
        }
    }
    // formatAvatar：格式化话题头像
    // 参数 a：头像链接
    public function formatAvatar($a)
    {
        if ($a == "default") {
            $a = site_url . "main/img/topic_default.png";
        }
        return htmlentities($a, ENT_QUOTES, 'utf-8');
    }
    // formatType：格式化话题类型
    // 参数 a：话题代码
    public function formatType($a)
    {
        switch ($a) {
            case '1':
                return '技术交流';
                break;
            case '2':
                return '影视新番';
                break;
            case '3':
                return '动漫绘画';
                break;
            case '4':
                return '音乐舞蹈';
                break;
            case '5':
                return '游戏娱乐';
                break;
            case '6':
                return '数码科技';
                break;
            case '7':
                return '人文生活';
                break;
            case '8':
                return '创意手工';
                break;
            default:
                return '其它类型';
                break;
        }
    }
    // updateBaseInfo：更新话题基本信息
    // 参数 a：话题HID
    // 参数 b：新头像
    // 参数 c：新签名
    public function updateBaseInfo($a, $b, $c)
    {
        return parent::updateData($this->table_topic, "`avatar`='" . addslashes($b) . "', `sign`='" . addslashes($c) . "'", "`id`='" . addslashes($a) . "'") === true;
    }
    // postItemData：提交条目数据
    // 参数 a：条目HID
    // 参数 b：条目数据
    public function postItemData($a, $b)
    {
        // 判断是否初始化
        if (parent::queryWhereData($this->table_topic_item, "`hid`='" . addslashes($a) . "'")->num_rows > 0) {
            // 提交数据
            return parent::updateData($this->table_topic_item, "`item`='" . addslashes($b) . "'", "`hid`='" . addslashes($a) . "'") === true;
        } else {
            // 提交数据
            return parent::insertData($this->table_topic_item, "`id`, `hid`, `item`, `ctime`, `locked`", "NULL, '" . addslashes($a) . "', '" . addslashes($b) . "', CURRENT_TIMESTAMP, '0'") === true;
        }
    }
    // deleteData：删除话题订阅
    // 参数 a：话题订阅HID
    public function deleteTopic($a)
    {
        if (parent::deleteData($this->table_topic, "`id`='" . addslashes($a) . "'") === true) {
            return parent::deleteData($this->table_topic_item, "`hid`='" . addslashes($a) . "'") === true;
        } else {
            return false;
        }
    }
    // complaint_topic：举报话题订阅
    // 参数 a：话题订阅HID
    public function complaint_topic($a)
    {
        if (parent::queryWhereData($this->table_complaint, "`type`='topic' AND `info`='" . addslashes($a) . "'")->num_rows > 0) {
            return true;
        } else {
            return parent::insertData($this->table_complaint, "`id`, `type`, `info`, `ctime`", "NULL, 'topic', '" . addslashes($a) . "', CURRENT_TIMESTAMP") === true;
        }
    }
    // topicIsLocked：话题订阅是否被锁定，参数 value：话题订阅锁定码，0或者1
    public function topicIsLocked($value)
    {
        return $value == "1";
    }
    // lockTopic：锁定话题订阅
    // 参数 a：话题订阅HID
    public function lockTopic($a)
    {
        return parent::updateData($this->table_topic, "`locked`='1'", "`id`='" . addslashes($a) . "'") === true;
    }
    // unlockTopic：解锁话题订阅
    public function unlockTopic($a)
    {
        return parent::updateData($this->table_topic, "`locked`='0'", "`id`='" . addslashes($a) . "'") === true;
    }
    // hideComplaintTopic：隐藏话题订阅举报条目
    // 参数 a：话题订阅HID
    public function hideComplaintTopic($a)
    {
        return parent::deleteData($this->table_complaint, "`info`='" . addslashes($a) . "' AND `type`='topic'") === true;
    }
}
$base_topic = new baseTopic($sql);
