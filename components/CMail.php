<?php

namespace app\components;

use Yii;
use \Exception;
/**
 * 处理redis相关操作，偷水晶业务
 */
class CMail {
    /*
     * @param type $to
     * @param type $subject
     * @param type $msg
     * @param type $compose
     * @return null
     * 发送html邮件
     */

    static public function sendMail($to, $subject, $msg, $compose = NULL) {
        $mailer = Yii::$app->get("mailer");
        $mailer->compose($compose)//'text/html', ['contactForm' => $param]
                ->setTo($to)
                ->setSubject($subject)
                //->setTextBody($msg, 'text/html', 'utf-8')
                ->setHtmlBody($msg)
                ->send();
    }
    
    static function getMailList(){
        return [
            'to' => [
                '2858449312@qq.com' => 'wangguanwen',
                '99918210@qq.com' => 'chaos',
                'fish@mengbaofun.com' => 'fish',
                'lucy@mengbaofun.com' => 'zhouli',
                'sunny@mengbaofun.com' => 'zifen',
                'kevin@mengbaofun.com' => 'Kevin',
            ]
        ];
    }
}
