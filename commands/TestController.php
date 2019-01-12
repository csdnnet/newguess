<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\commands;

use Yii;
use yii\console\Controller;
use app\modules\mineraward\models\CrystalAsset;
use app\modules\mineraward\models\TGameUser;

/**
 * Site controller
 */
class TestController extends Controller {

    public function actionTest() {
        \app\modules\mineraward\models\TSendmail::sendWarningMailNow(["546427000@qq.com"], "test", "test");
    }

    public function actionTest1() {
        try {
            $time = time();
            $cnn  = \app\modules\mineraward\models\voucher\VoucherList::getDb()->beginTransaction();
            $sql  = "update " . self::tableName() . " set utime=:utime,status=:status where userid=:userid and code=:code and status=0 and expire>:time ";
            $cmd  = \app\modules\mineraward\models\voucher\VoucherList::getDb()->createCommand($sql);
            $cmd->bindParam(":utime", $time);
            $cmd->bindParam(":userid", $userid);
            $cmd->bindParam(":userid", $userid);
            $cmd->bindParam(":userid", $userid);
            $ret  = $cmd->execute();
            $cnn->commit();
            if ($ret) {
                return true;
            }
        } catch (Exception $ex) {
            $cnn->rollBack();
        }
        return false;
    }

}
