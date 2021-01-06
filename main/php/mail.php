<?php
/*
 * mail.php：邮箱拓展类
*/
// 导入命名空间
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
// 索引核心文件
@(require $root_path . 'main/plugin/PHPMailer/src/Exception.php');
@(require $root_path . 'main/plugin/PHPMailer/src/PHPMailer.php');
@(require $root_path . 'main/plugin/PHPMailer/src/SMTP.php');
/**
 * baseSmtpMail：SMTP邮件基础模块
 */
class baseSmtpMail
{
    var $smtp_add = mail_smtp;
    // SMTP服务器
    var $user_add = mail_user;
    // SMTP用户名
    var $password_add = mail_pwd;
    // SMTP密码/授权码
    var $use_protocol = mail_protocol;
    //使用的邮箱协议
    var $use_port = mail_port;
    // 邮箱的通讯端口
    var $mail;
    // 邮箱封装体
    /* sendMail 送信模块
     * 参数 name：收信时显示的发信人名称，
     * 参数 addr：送信地址，
     * 参数 subject：信件主题，
     * 参数 content：信件内容，可以是HTML编码，
     * 参数 file：传递文件，可不传参。
     */
    public function sendMail($name, $addr, $subject, $content, $file = '')
    {
        $this->mail = new PHPMailer(true);
        // 实例化对象
        try {
            $this->mail->CharSet = 'utf-8';
            // 设定字符集编码
            $this->mail->SMTPDebug = SMTP::DEBUG_OFF;
            // 设置 Debug 模式
            $this->mail->isSMTP();
            // 设定发信方式
            $this->mail->Host = $this->smtp_add;
            // 设定送信主机
            $this->mail->SMTPAuth = true;
            // 启用SMTP验证
            $this->mail->Username = $this->user_add;
            // 设定用户名
            $this->mail->Password = $this->password_add;
            // 设定SMTP授权码
            $this->mail->SMTPSecure = $this->use_protocol;
            // 设定加密方式
            $this->mail->Port = $this->use_port;
            // 设定端口
            $this->mail->setFrom($this->mail->Username, $name);
            // 设定送信配置
            $this->mail->addAddress($addr);
            // 设定收件人
            $this->mail->addReplyTo($this->mail->Username);
            // 对方回复时所回复的邮箱
            if ($file != '') {
                $this->mail->addAttachment($file);
            }
            // 添加附件
            $this->mail->isHTML(true);
            // 设置为HTML格式邮件
            $this->mail->Subject = $subject;
            // 设置主题
            $this->mail->Body = $content;
            //设置内容
            return $this->mail->Send() ? true : false;
        } catch (\Exception $e) {
            return false;
        }
    }
}
