<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\commands;

use Yii;
use yii\console\Controller;
use app\modules\mineraward\models\voucher\VoucherList;

/**
 * Site controller
 */
class ActivityController extends Controller {

    const VOUCHERCODE_TOTAL_PER_DAY = 2000;

    public function actionGenVoucherCode($date = false) {
        $date = $date ? $date : date("Ymd", time() + 24 * 60 * 60);
        $has  = VoucherList::findOne(['date' => $date]);
        if (!$has) {
            $ctime  = strtotime($date) + 8 * 60 * 60;
            $expire = $ctime + 3 * 24 * 60 * 60;
            $status = 0;
            /**
              'date'   => "int(11) DEFAULT '0' COMMENT 'create date'",
              'code'   => "varchar(16) NOT NULL",
              'userid' => "int(11) NOT NULL",
              'amount' => "float(5,2) DEFAULT 0  COMMENT 'voucher amount 0.5-2'",
              'status' => "int(3) DEFAULT '0' COMMENT 'Status 0:valid 1:used,2:expired'",
              'ctime'  => "int(11) DEFAULT '0' COMMENT 'create time'",
              'expire' => "int(11) DEFAULT '0' COMMENT 'Expire time'",
             */
            for ($i = 0; $i < floor(self::VOUCHERCODE_TOTAL_PER_DAY / 20); $i++) {
                $code   = substr(md5(\app\components\CRedis::getUniqueNumber()), 0, 8);
                $amount = mt_rand(150, 200) / 100;
                $sql    = "insert into " . VoucherList::tableName() . "(date,code,amount,status,ctime,expire)value(:date,:code,:amount,:status,:ctime,:expire);";
                $cmd    = VoucherList::getDb()->createCommand($sql);
                $cmd->bindParam(":date", $date);
                $cmd->bindParam(":code", $code);
                $cmd->bindParam(":amount", $amount);
                $cmd->bindParam(":status", $status);
                $cmd->bindParam(":ctime", $ctime);
                $cmd->bindParam(":expire", $expire);
                $cmd->execute();
            }
            for ($i = 0; $i < floor(self::VOUCHERCODE_TOTAL_PER_DAY / 10); $i++) {
                $code   = substr(md5(\app\components\CRedis::getUniqueNumber()), 0, 8);
                $amount = mt_rand(100, 150) / 100;
                $sql    = "insert into " . VoucherList::tableName() . "(date,code,amount,status,ctime,expire)value(:date,:code,:amount,:status,:ctime,:expire);";
                $cmd    = VoucherList::getDb()->createCommand($sql);
                $cmd->bindParam(":date", $date);
                $cmd->bindParam(":code", $code);
                $cmd->bindParam(":amount", $amount);
                $cmd->bindParam(":status", $status);
                $cmd->bindParam(":ctime", $ctime);
                $cmd->bindParam(":expire", $expire);
                $cmd->execute();
            }
            for ($i = 0; $i < floor(self::VOUCHERCODE_TOTAL_PER_DAY * 17 / 20); $i++) {
                $code   = substr(md5(\app\components\CRedis::getUniqueNumber()), 0, 8);
                $amount = mt_rand(50, 100) / 100;
                $sql    = "insert into " . VoucherList::tableName() . "(date,code,amount,status,ctime,expire)value(:date,:code,:amount,:status,:ctime,:expire);";
                $cmd    = VoucherList::getDb()->createCommand($sql);
                $cmd->bindParam(":date", $date);
                $cmd->bindParam(":code", $code);
                $cmd->bindParam(":amount", $amount);
                $cmd->bindParam(":status", $status);
                $cmd->bindParam(":ctime", $ctime);
                $cmd->bindParam(":expire", $expire);
                $cmd->execute();
            }
        }
        return true;
    }

}
