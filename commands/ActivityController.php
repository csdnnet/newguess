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
use app\modules\luckyminer\models\voucher\VoucherList;
use app\modules\luckyeosminer\models\voucher\VoucherList;

/**
 * Site controller
 */
class ActivityController extends Controller {

    const VOUCHERCODE_TOTAL_PER_DAY = 2000;

    public function actionGenVoucherCode($module = 'mineraward', $date = false) {
        date_default_timezone_set('Asia/Shanghai');
        $date = $date ? $date : date("Ymd", time() + 24 * 60 * 60);
        $has  = false;

        if ($module == 'mineraward') {
            $has = \app\modules\mineraward\models\voucher\VoucherList::findOne(['date' => $date]);
        } elseif ($module == 'luckyminer') {
            $has = \app\modules\luckyminer\models\voucher\VoucherList::findOne(['date' => $date]);
        } elseif ($module == 'luckyeosminer') {
            $has = \app\modules\luckyeosminer\models\voucher\VoucherList::findOne(['date' => $date]);
        }

        if (!$has) {
            $ctime  = strtotime($date) + 8 * 60 * 60;
            $expire = $ctime + 3 * 24 * 60 * 60;
            $status = 0;
            $list   = [];
            for ($i = 0; $i < self::VOUCHERCODE_TOTAL_PER_DAY; $i++) {
                $code = substr(md5(\app\components\CRedis::getUniqueNumber()), 0, 8);
                if ($i % 20 == 1) {
                    $amount = 2;
                } elseif ($i % 10 == 3) {
                    $amount = 1;
                } else {
                    $amount = 0.5;
                }
                $list[$code] = $amount;
            }

            if ($module == 'mineraward') {
                foreach ($list as $code => $amount) {
                    $sql = "insert into " . \app\modules\mineraward\models\voucher\VoucherList::tableName() . "(date,code,amount,status,ctime,expire)value(:date,:code,:amount,:status,:ctime,:expire);";
                    $cmd = \app\modules\mineraward\models\voucher\VoucherList::getDb()->createCommand($sql);
                    $cmd->bindParam(":date", $date);
                    $cmd->bindParam(":code", $code);
                    $cmd->bindParam(":amount", $amount);
                    $cmd->bindParam(":status", $status);
                    $cmd->bindParam(":ctime", $ctime);
                    $cmd->bindParam(":expire", $expire);
                    $cmd->execute();
                }
            } elseif ($module == 'luckyminer') {
                foreach ($list as $code => $amount) {
                    $sql = "insert into " . \app\modules\luckyminer\models\voucher\VoucherList::tableName() . "(date,code,amount,status,ctime,expire)value(:date,:code,:amount,:status,:ctime,:expire);";
                    $cmd = \app\modules\luckyminer\models\voucher\VoucherList::getDb()->createCommand($sql);
                    $cmd->bindParam(":date", $date);
                    $cmd->bindParam(":code", $code);
                    $cmd->bindParam(":amount", $amount);
                    $cmd->bindParam(":status", $status);
                    $cmd->bindParam(":ctime", $ctime);
                    $cmd->bindParam(":expire", $expire);
                    $cmd->execute();
                }
            } elseif ($module == 'luckyeosminer') {
                foreach ($list as $code => $amount) {
                    $sql = "insert into " . \app\modules\luckyeosminer\models\voucher\VoucherList::tableName() . "(date,code,amount,status,ctime,expire)value(:date,:code,:amount,:status,:ctime,:expire);";
                    $cmd = \app\modules\luckyeosminer\models\voucher\VoucherList::getDb()->createCommand($sql);
                    $cmd->bindParam(":date", $date);
                    $cmd->bindParam(":code", $code);
                    $cmd->bindParam(":amount", $amount);
                    $cmd->bindParam(":status", $status);
                    $cmd->bindParam(":ctime", $ctime);
                    $cmd->bindParam(":expire", $expire);
                    $cmd->execute();
                }
            }
        }
        return true;
    }

}
