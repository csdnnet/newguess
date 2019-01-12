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

    public function runResult($cmd, $roundid, $turnid) {
        $bgtime    = time();
        $blockinfo = $this->getHash(); //尝试三次获取区块信息
        while (!$blockinfo || !isset($blockinfo['blockId']) || !$blockinfo['blockId']) {
            echo date('H:i:s') . " \t" . ($step) . " 再次尝试获取锁定时区块信息 \n";
            $blockinfo = $this->getHash();
            if (time() - $bgtime > 120) {
                TSendmail::sendWarningMailNow(["admin@luckyminer.one"], "error...", "获取区块信息超时1分钟，请关注。。。。。。");
            }
        }
        $blockid      = $blockinfo['blockId'];
        $locked_block = json_encode($blockinfo);
        $command      = $cmd->createCommand("update round_info set locked_block=:locked_block WHERE roundid=:roundid AND turnid=:turnid");
        $command->bindParam(':locked_block', $locked_block);
        $command->bindParam(':roundid', $roundid);
        $command->bindParam(':turnid', $turnid);
        $command->execute();
        //计算中奖结果（得到中奖盒子ID）
        $blockhash    = null;
        echo date('H:i:s') . " \t" . ($step++) . " 获取结算区（{$blockid}+1）块信息 \n";
        while (true) {
            $blockinfo = $this->getHash($blockid + 1);
            if ($blockinfo && isset($blockinfo['blockHash'])) {
                $settlement_block = json_encode($blockinfo);
                $blockhash        = $blockinfo['blockHash'];
                $command          = $cmd->createCommand("update round_info set settlement_block=:settlement_block WHERE roundid=:roundid AND turnid=:turnid");
                $command->bindParam(':settlement_block', $settlement_block);
                $command->bindParam(':roundid', $roundid);
                $command->bindParam(':turnid', $turnid);
                $command->execute();
                break;
            }
            if (time() - $bgtime > 120) {
                TSendmail::sendWarningMailNow(["admin@luckyminer.one"], "error...", "获取区块信息超时1分钟，请关注。。。。。。");
            }
            echo "have not get block info...sleep 1s \n";
            sleep(1);
        }
        $resultboxid = $this->crc16($blockhash);
        echo date('H:i:s') . " \t" . ($step++) . " 得到开奖结果{$resultboxid}\n";
        return $resultboxid;
    }

}
