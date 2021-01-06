<?php
/**
 * baseForum：论坛功能类
 */
class baseForum extends baseSql
{
    /* postThread：发新贴
     * 参数a：发帖UID
     * 参数b：文章标题
     * 参数c：文章内容
     * 参数d：文章头图
     */
    public function postThread($a, $b, $c, $d)
    {
        return parent::insertData($this->table_forum, "`id`, `uid`, `title`, `content`, `rank`, `ctime`, `locked`, `image`", "NULL, '" . addslashes($a) . "', '" . addslashes($b) . "', '" . addslashes($c) . "', '0', CURRENT_TIMESTAMP, '0', '" . addslashes($d) . "'") === true;
    }
    // getNewThreadId：获取当前最新文章ID。
    public function getNewThreadId()
    {
        return $this->sql_body->query("SELECT MAX(`id`) FROM `{$this->table_forum}`")->fetch_assoc()['MAX(`id`)'];
    }
    // tidExists：TID是否存在，参数 a：TID
    public function tidExists($a)
    {
        return parent::queryWhereData($this->table_forum, "`id`='" . addslashes($a) . "'")->num_rows > 0;
    }
    // getThreadContent：获得文章全部信息
    // 参数a：文章TID
    // 参数b：是否HTML化
    // 请勿为参数 b、c 赋值。
    public function getThreadContent($a, $b = true, $c = '', $d = '')
    {
        $c = parent::queryWhereData($this->table_forum, "`id`='" . addslashes($a) . "'");
        if ($c->num_rows > 0) {
            $c = $c->fetch_object();
            $d = array("id" => $c->id, "uid" => $c->uid, "title" => $c->title, "content" => $c->content, "rank" => $c->rank, "ctime" => $c->ctime, "locked" => $c->locked, "image" => $c->image);
            if ($b) {
                foreach ($d as $key => $key_value) {
                    $d[$key] = htmlentities($key_value, ENT_QUOTES, 'utf-8');
                    $d[$key] = str_replace(" ", "&nbsp;", $d[$key]);
                }
            }
            return $d;
        } else {
            $d = array("id" => $a, "uid" => "1", "title" => "未知文章", "content" => "获取内容失败", "rank" => "0", "ctime" => "1970-01-01 00:00:00", "locked" => "0", "image" => "");
            return $d;
        }
    }
    // threadIsLocked：文章是否被锁定，参数 value：文章锁定码，0或者1
    public function threadIsLocked($value)
    {
        return $value == "1";
    }
    // postNewReply：发布新回复
    // 参数 a：文章TID，参数 b：用户UID，参数 c：父级回复ID，参数 d：回复内容
    public function postNewReply($a, $b, $c, $d)
    {
        return parent::insertData($this->table_forum_reply, "`id`, `tid`, `uid`, `rid`, `content`, `ctime`, `locked`", "NULL, '" . addslashes($a) . "', '" . addslashes($b) . "', '" . addslashes($c) . "', '" . addslashes($d) . "', CURRENT_TIMESTAMP, '0'") === true;
    }
    // delete_thread：删除文章
    // 参数 a：文章TID
    public function delete_thread($a)
    {
        // 删除文章本体
        if (parent::deleteData($this->table_forum, "`id`='" . addslashes($a) . "'") === true) {
            // 删除回复
            return parent::deleteData($this->table_forum_reply, "`tid`='" . addslashes($a) . "'") === true;
        } else {
            return false;
        }
    }
    // complaint_thread：举报文章
    // 参数 a：文章TID
    public function complaint_thread($a)
    {
        if (parent::queryWhereData($this->table_complaint, "`type`='thread' AND `info`='" . addslashes($a) . "'")->num_rows > 0) {
            return true;
        } else {
            return parent::insertData($this->table_complaint, "`id`, `type`, `info`, `ctime`", "NULL, 'thread', '" . addslashes($a) . "', CURRENT_TIMESTAMP") === true;
        }
    }
    // changeThread：修改文章
    // 参数 a：文章TID，参数 b：新内容，参数 c：文章头图
    public function changeThread($a, $b, $c)
    {
        if ($this->tidExists($a)) {
            return parent::updateData($this->table_forum, "`content`='" . addslashes($b) . "', `image`='" . addslashes($c) . "'", "`id`='" . addslashes($a) . "'") === true;
        } else {
            return false;
        }
    }
    // lockThread：锁定文章
    // 参数 a：文章TID
    public function lockThread($a)
    {
        return parent::updateData($this->table_forum, "`locked`='1'", "`id`='" . addslashes($a) . "'") === true;
    }
    // unlockThread：解锁文章
    public function unlockThread($a)
    {
        return parent::updateData($this->table_forum, "`locked`='0'", "`id`='" . addslashes($a) . "'") === true;
    }
    // clearUserThread：清除用户全部文章
    // 参数 a：用户UID
    public function clearUserThread($a)
    {
        return parent::deleteData($this->table_forum, "`uid`='" . addslashes($a) . "'") === true;
    }
    // hideComplaintThread：隐藏文章举报条目
    // 参数 a：文章TID
    public function hideComplaintThread($a)
    {
        return parent::deleteData($this->table_complaint, "`info`='" . addslashes($a) . "' AND `type`='thread'") === true;
    }
    // updateUserLevel：更新用户等级，参数 a：用户UID，请勿为其它参数赋值。
    public function updateUserLevel($a, $b = '')
    {
        $b = parent::queryWhereData($this->table_forum, "`uid`='" . addslashes($a) . "'")->num_rows;
        if ($b > -1 && $b < 7) {
            return parent::updateData($this->table_user, "`level`='1'", "`uid`='" . addslashes($a) . "'") === true;
        } else {
            if ($b > 6 && $b < 15) {
                return parent::updateData($this->table_user, "`level`='2'", "`uid`='" . addslashes($a) . "'") === true;
            } else {
                if ($b > 14 && $b < 30) {
                    return parent::updateData($this->table_user, "`level`='3'", "`uid`='" . addslashes($a) . "'") === true;
                } else {
                    if ($b > 29 && $b < 50) {
                        return parent::updateData($this->table_user, "`level`='4'", "`uid`='" . addslashes($a) . "'") === true;
                    } else {
                        if ($b > 49 && $b < 70) {
                            return parent::updateData($this->table_user, "`level`='5'", "`uid`='" . addslashes($a) . "'") === true;
                        } else {
                            if ($b > 69 && $b < 80) {
                                return parent::updateData($this->table_user, "`level`='6'", "`uid`='" . addslashes($a) . "'") === true;
                            } else {
                                if ($b > 79 && $b < 90) {
                                    return parent::updateData($this->table_user, "`level`='7'", "`uid`='" . addslashes($a) . "'") === true;
                                } else {
                                    if ($b > 89 && $b < 100) {
                                        return parent::updateData($this->table_user, "`level`='8'", "`uid`='" . addslashes($a) . "'") === true;
                                    } else {
                                        if ($b > 99 && $b < 130) {
                                            return parent::updateData($this->table_user, "`level`='9'", "`uid`='" . addslashes($a) . "'") === true;
                                        } else {
                                            if ($b > 129 && $b < 150) {
                                                return parent::updateData($this->table_user, "`level`='10'", "`uid`='" . addslashes($a) . "'") === true;
                                            } else {
                                                return parent::updateData($this->table_user, "`level`='11'", "`uid`='" . addslashes($a) . "'") === true;
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}
$base_forum = new baseForum($sql);
