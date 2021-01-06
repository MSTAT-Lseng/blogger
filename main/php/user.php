<?php
/**
* baseUser：用户系统基础框架
*/
class baseUser extends baseSql
{
    /* registerUser：注册用户函数
     * 参数：name 昵称，password 密码，mail 邮箱
     */
    function registerUser($name, $password, $mail)
    {
        return parent::insertData($this->table_user, "`uid`, `name`, `password`, `mail`, `avatar`, `sign`, `level`, `sex`, `qq`, `ctime`, `locked`", "NULL, '" . addslashes($name) . "', '" . addslashes($password) . "', '" . addslashes($mail) . "', 'default', 'blogger_default', '1', '0', 'unknown', CURRENT_TIMESTAMP, '1'");
    }
    /* isExistsMail：邮箱是否已经被占用
       参数 mail：邮箱字符串 */
    public function isExistsMail($mail)
    {
        return parent::queryWhereData($this->table_user, "`mail`='" . addslashes($mail) . "'")->num_rows > 0;
    }
    // user_info_array：获取用户信息 请勿为 cache和cache2 赋值。
    public function user_info_array($uid, $cache = '', $cache2 = '')
    {
        $cache = parent::queryWhereData($this->table_user, "`uid`='" . addslashes($uid) . "'")->fetch_object();
        $cache2 = array("uid" => $uid, "name" => $cache->name, "password" => $cache->password, "mail" => $cache->mail, "avatar" => $cache->avatar, "sign" => $cache->sign, "level" => $cache->level, "sex" => $cache->sex, "qq" => $cache->qq, "ctime" => $cache->ctime, "locked" => $cache->locked);
        return $cache2;
    }
    // format_userinfo：格式化用户信息，参数 a：要格式化的类型，参数 b：待格式化的值，请勿为 cache 赋值、
    // 参数 a 特定的值：avatar，sign，sex，qq ，其他值也可以，
    public function format_userinfo($a, $b, $c = '')
    {
        switch ($a) {
            case 'avatar':
                if ($b == 'default') {
                    $c = site_url . 'main/img/user_avatar.jpg';
                } else {
                    $c = site_url . 'data/image/' . $b;
                }
                break;
            case 'sign':
                if ($b == 'blogger_default') {
                    $c = '该用户还没有撰写签名哦~';
                } else {
                    $c = $b;
                }
                break;
            case 'sex':
                if ($b == '1') {
                    $c = '男';
                } else {
                    if ($b == '2') {
                        $c = '女';
                    } else {
                        $c = '未知';
                    }
                }
                break;
            case 'qq':
                if ($b == 'unknown') {
                    $c = '未设定';
                } else {
                    $c = $b;
                }
                break;
            default:
                $c = $b;
                break;
        }
        return htmlentities($c, ENT_QUOTES, 'utf-8');
    }
    /* loginRequest：请求登录
     * 参数 mail：邮箱
     * 参数 pwd：密码
     * cookieTime：登录有效的时长，默认为 31536000（一年）。
     * 返回 true 表示登录成功。
     * 请勿为 a_source 赋值。
     */
    public function loginRequest($mail, $pwd, $cookieTime = 31536000, $a_source = '')
    {
        if ($this->isExistsMail($mail)) {
            $a_source = parent::queryWhereData($this->table_user, "`mail`='" . addslashes($mail) . "'")->fetch_object();
            if ($a_source->password == $pwd) {
                $_COOKIE['uid'] = $a_source->uid;
                setcookie('uid', $a_source->uid, time() + $cookieTime, '/');
                setcookie('pwd', md5($pwd), time() + $cookieTime, '/');
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    // get_loginuid：获取登录账户的UID
    public function get_loginuid()
    {
        return htmlentities($_COOKIE['uid'], ENT_QUOTES, 'utf-8');
    }
    /* islogin：登录状态函数
       请勿为 value和value2 赋值
       */
    function islogin($value = '', $value2 = '')
    {
        if (isset($_COOKIE['uid']) && isset($_COOKIE['pwd'])) {
            $value2 = $_COOKIE['uid'];
            $value = parent::queryWhereData($this->table_user, "`uid`='" . addslashes($value2) . "'");
            if ($value->num_rows < 1) {
                return false;
            } else {
                if (md5($value->fetch_object()->password) == $_COOKIE['pwd']) {
                    return true;
                } else {
                    return false;
                }
            }
        } else {
            return false;
        }
    }
    // uid_exixts：是否存在该UID
    public function uid_exixts($uid)
    {
        return parent::queryWhereData($this->table_user, "`uid`='" . addslashes($uid) . "'")->num_rows > 0;
    }
    // updatePasswordEmail：通过email地址更新密码
    // 参数 a：邮箱地址，参数 b：新密码
    public function updatePasswordEmail($a, $b)
    {
        if ($b != '') {
            if ($this->isExistsMail($a)) {
                return parent::updateData($this->table_user, "`password`='" . addslashes($b) . "'", "`mail`='" . addslashes($a) . "'") === true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    // forgetkey_exixts：判断是否已经存在找回密码邮箱
    // 参数 a：用户邮箱
    public function forgetkey_exixts($a)
    {
        return parent::queryWhereData($this->table_userforget, "`mail`='" . addslashes($a) . "'")->num_rows > 0;
    }
    // forgetkey_exixts_token：判断是否已存在找回密码密钥
    // 参数 a：密钥
    public function forgetkey_exixts_token($a)
    {
        return parent::queryWhereData($this->table_userforget, "`key`='" . addslashes($a) . "'")->num_rows > 0;
    }
    // post_forget_key：创建和注册找回密码key
    // 参数 a：用户邮箱，
    // 请勿为参数 b 赋值。
    public function post_forget_key($a, $b = 0)
    {
        if ($this->forgetkey_exixts($a)) {
            return parent::queryWhereData($this->table_userforget, "`mail`='" . addslashes($a) . "'")->fetch_object()->key;
        } else {
            $b = mt_rand(getrandmax(), mt_getrandmax()) . "";
            parent::insertData($this->table_userforget, "`id`, `key`, `mail`", "NULL, '" . addslashes($b) . "', '" . addslashes($a) . "'");
            return $b;
        }
    }
    // delForgetKey：删除用户重置密码密钥
    // 参数 a：密钥
    public function delForgetKey($a)
    {
        return parent::deleteData($this->table_userforget, "`key`='" . addslashes($a) . "'") === true;
    }
    // postForget：提交找回密码请求
    // 参数 a：邮箱，
    // 参数 b：密码
    // 参数 c：密钥
    public function postForget($a, $b, $c)
    {
        if (parent::queryWhereData($this->table_userforget, "`mail`='" . addslashes($a) . "' AND `key`='" . addslashes($c) . "'")->num_rows > 0) {
            if ($this->updatePasswordEmail($a, $b)) {
                return $this->delForgetKey($c);
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    // signout：登出账户
    public function signout()
    {
        if ($this->islogin()) {
            setcookie('uid', '', time() - 3600, '/');
            setcookie('pwd', '', time() - 3600, '/');
        }
    }
    // updateAvatar：更新用户头像链接
    // 参数 a：用户uid，参数 b：用户头像文件名称
    public function updateAvatar($a, $b)
    {
        return parent::updateData($this->table_user, "`avatar`='" . addslashes($b) . "'", "`uid`='" . addslashes($a) . "'") === true;
    }
    // updateBaseInfo：更新用户基本信息
    // 参数a：用户uid，参数b：新用户名，参数c：新签名，参数d：新性别，参数e：新qq号码
    public function updateBaseInfo($a, $b, $c, $d, $e)
    {
        return parent::updateData($this->table_user, "`name`='" . addslashes($b) . "', `sign`='" . addslashes($c) . "', `sex`='" . addslashes($d) . "', `qq`='" . addslashes($e) . "'", "`uid`='" . addslashes($a) . "'");
    }
    // update_name：更新用户名
    // 参数 a：用户UID，参数 b：新用户名
    public function update_name($a, $b)
    {
        return parent::updateData($this->table_user, "`name`='" . addslashes($b) . "'", "`uid`='" . addslashes($a) . "'") === true;
    }
    // update_usersign：更新用户签名
    // 参数 a：用户UID，参数 b：新签名
    public function update_usersign($a, $b)
    {
        return parent::updateData($this->table_user, "`sign`='" . addslashes($b) . "'", "`uid`='" . addslashes($a) . "'") === true;
    }
    // updatePassword：更新用户密码
    // 参数a：用户uid，参数b：新密码
    public function updatePassword($a, $b)
    {
        return parent::updateData($this->table_user, "`password`='" . addslashes($b) . "'", "`uid`='" . addslashes($a) . "'");
    }
    /* isfollowdUser：用户是否关注用户
     * 参数a：用户的UID，参数b：被关注用户的UID
     */
    public function isfollowdUser($a, $b)
    {
        return parent::queryWhereData($this->table_usercollect, "`collect_uid`='" . addslashes($b) . "' AND `uid`='" . addslashes($a) . "'")->num_rows > 0;
    }
    // followUser：关注用户
    // 参数a：用户的UID，参数b：被关注用户的UID
    public function followUser($a, $b)
    {
        return parent::insertData($this->table_usercollect, "`id`, `collect_uid`, `uid`, `ctime`", "NULL, '" . addslashes($b) . "', '" . addslashes($a) . "', CURRENT_TIMESTAMP") === true;
    }
    // unFollowUser：取消关注用户
    // 参数a：用户的UID，参数b：被关注用户的UID
    public function unFollowUser($a, $b)
    {
        return parent::deleteData($this->table_usercollect, "`collect_uid`='" . addslashes($b) . "' AND `uid`='" . addslashes($a) . "'") === true;
    }
    // postNewEmail：提交新邮件
    // 参数a：发件UID，参数b：收件UID，参数c：标题，参数d：内容
    public function postNewEmail($a, $b, $c, $d)
    {
        return parent::insertData($this->table_usermail, "`id`, `send_uid`, `uid`, `title`, `content`, `read`, `ctime`", "NULL, '" . addslashes($a) . "', '" . addslashes($b) . "', '" . addslashes($c) . "', '" . addslashes($d) . "', '0', CURRENT_TIMESTAMP") === true;
    }
    // set_mail_read：设置邮件为已读
    // 参数id：邮件ID
    public function set_mail_read($id)
    {
        return parent::updateData($this->table_usermail, "`read`=1", "`id`='" . addslashes($id) . "'") === true;
    }
    // delete_mail：删除单个邮件，参数a：邮件ID
    public function delete_mail($a)
    {
        return parent::deleteData($this->table_usermail, "`id`='" . addslashes($a) . "'") === true;
    }
    // set_mail_allread：设置用户邮箱的邮件全部已读，参数a：用户UID
    public function set_mail_allread($a)
    {
        if (parent::queryWhereData($this->table_usermail, "`uid`='" . addslashes($a) . "' AND `read`='0'")->num_rows > 0) {
            return parent::updateData($this->table_usermail, "`read`='1'", "`uid`='" . addslashes($a) . "'") === true;
        } else {
            return false;
        }
    }
    // delete_user_allmail：删除用户所有邮箱内邮件，参数a：用户UID
    public function delete_user_allmail($a)
    {
        if (parent::queryWhereData($this->table_usermail, "`uid`='" . addslashes($a) . "'")->num_rows > 0) {
            return parent::deleteData($this->table_usermail, "`uid`='" . addslashes($a) . "'") === true;
        } else {
            return false;
        }
    }
    // is_locked：用户是否被禁言，参数 a：用户UID
    public function is_locked($a)
    {
        return parent::queryWhereData($this->table_user, "uid='" . addslashes($a) . "'")->fetch_object()->locked == "0";
    }
    // set_lock：设置临时禁言用户
    // 参数 a：用户UID
    public function set_lock($a)
    {
        return parent::updateData($this->table_user, "`locked`='0'", "`uid`='" . addslashes($a) . "'") === true;
    }
    // set_unlock：设置解除禁言用户
    // 参数 a：用户UID
    public function set_unlock($a)
    {
        if ($this->format_userinfo('level', $this->user_info_array($a)['level']) == "0") {
            return false;
        } else {
            return parent::updateData($this->table_user, "`locked`='1'", "`uid`='" . addslashes($a) . "'") === true;
        }
    }
    // set_muted：设置永久禁言用户
    // 参数 a：用户UID
    public function set_muted($a)
    {
        return parent::updateData($this->table_user, "`locked`='0', `level`='0'", "`uid`='" . addslashes($a) . "'") === true;
    }
}
$base_user = new baseUser($sql);
// 程序变量：baseUser类封装体
if ($base_user->islogin()) {
    $base->islogined = true;
    $base->user_login_uid = $base_user->get_loginuid();
    $base->user_login_avatar = $base_user->format_userinfo('avatar', $base_user->user_info_array($base_user->get_loginuid())['avatar']);
}
//用户登录时的信息传递
