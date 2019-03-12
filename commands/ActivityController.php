<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\commands;

use Yii;
use yii\console\Controller;

/**
 * Site controller
 */
class ActivityController extends Controller {

    const VOUCHERCODE_TOTAL_PER_DAY = 2000;

    public function actionGenVoucherCode($module, $date = false) {
        date_default_timezone_set('Asia/Shanghai');
        $date = $date ? $date : date("Ymd", time() + 24 * 60 * 60);
        $has  = false;

        if ($module == 'mineraward') {
            $has = \app\modules\mineraward\models\voucher\VoucherList::findOne(['date' => $date]);
        } elseif ($module == 'luckyminer') {
            $has = \app\modules\luckyminer\models\voucher\VoucherList::findOne(['date' => $date]);
        } elseif ($module == 'luckyeosminer') {
            $has = \app\modules\luckyeosminer\models\voucher\VoucherList::findOne(['date' => $date]);
        } elseif ($module == 'lucky') {
            $has = \app\modules\lucky\models\voucher\VoucherList::findOne(['date' => $date]);
        }

        if (!$has) {
            $ctime  = strtotime($date);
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
            } elseif ($module == 'lucky') {
                foreach ($list as $code => $amount) {
                    $sql = "insert into " . \app\modules\lucky\models\voucher\VoucherList::tableName() . "(date,code,amount,status,ctime,expire)value(:date,:code,:amount,:status,:ctime,:expire);";
                    $cmd = \app\modules\lucky\models\voucher\VoucherList::getDb()->createCommand($sql);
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

    public function actionCopy() {
        /**
          'id'      => 'pk',
          'userid'  => "int(11)",
          'type'    => "tinyint(4)  DEFAULT '0' COMMENT 'remarks type'",
          'amount'  => "decimal(20,8)  DEFAULT '0' COMMENT 'amount of withdraw or deposits'",
          'orderid' => "varchar(64)  DEFAULT NULL",
          'status'  => "tinyint(4)  DEFAULT '0' ",
          'ctime'   => 'int(11)',
         */
        $sql = "INSERT INTO   " . \app\modules\mineraward\models\CollectRecord::tableName()
                . "(id,userid,type,amount,orderid,status,ctime) SELECT id,userid,type,amount,orderid,status,ctime FROM guess_game_gxc.t_collect_record   ON DUPLICATE KEY UPDATE  ctime=0";
        \app\modules\mineraward\models\CollectRecord::getDb()->createCommand($sql)->execute();
        /**
          'id'      => 'pk',
          'userid'  => 'int(11)',
          'type'    => "int(11) DEFAULT '1'",
          'cost'    => 'decimal(20,2)',
          'des'     => 'text CHARACTER SET utf8',
          'ctime'   => 'int(11)',
          'orderid' => 'varchar(64)',
          'extint'  => 'int(11)'
         */
        $sql = "INSERT INTO " . \app\modules\mineraward\models\TGameFollow::tableName()
                . "(id,userid,type,cost,des,ctime,orderid,extint) SELECT id,userid,type,cost,des,ctime,orderid,extint FROM guess_game_gxc.t_game_follow   ON DUPLICATE KEY UPDATE  extint=0";
        \app\modules\mineraward\models\TGameFollow::getDb()->createCommand($sql)->execute();
        /**
          'roundid'   => "int(11) NOT NULL COMMENT '轮次'",
          'turnid'    => "int(11) NOT NULL COMMENT '局次'",
          'box1in'    => "decimal(20,8) DEFAULT 0 COMMENT '1号收入'",
          'box2in'    => "decimal(20,8) DEFAULT 0 COMMENT '2号收入'",
          'box3in'    => "decimal(20,8) DEFAULT 0 COMMENT '3号收入'",
          'box4in'    => "decimal(20,8) DEFAULT 0 COMMENT '4号收入'",
          'status'    => "int(1) DEFAULT NULL",
          'ctime'     => "int(11) DEFAULT NULL",
          'endtime'   => "int(11) DEFAULT NULL",
          'resultid'  => "int(11) DEFAULT NULL COMMENT '本轮开奖结果列表，1-4分别代表各个结果'",
          'usercount' => "int(11) DEFAULT NULL COMMENT '参与人数'",
          'income'    => "decimal(20,8) DEFAULT 0 COMMENT '本局收入'",
          'cost'      => "decimal(20,8) DEFAULT 0 COMMENT '本局成本'",
          'toplist'   => "text COLLATE utf8_bin",
          'extint1'   => "int(5) DEFAULT NULL",
          'extint2'   => "int(11) DEFAULT NULL",
          'extstr1'   => "varchar(64) COLLATE utf8_bin DEFAULT NULL",
          'extstr2'   => "varchar(255) COLLATE utf8_bin DEFAULT NULL",
         */
        $sql = "INSERT INTO " . \app\modules\mineraward\models\TGameGuessJewelTotal::tableName()
                . "(roundid,turnid,box1in,box2in,box3in,box4in,status,ctime,endtime,resultid,usercount,income,cost,toplist,extint1,extint2,extstr1,extstr2)"
                . " SELECT roundid,turnid,box1in,box2in,box3in,box4in,status,ctime,endtime,resultid,usercount,income,cost,toplist,extint1,extint2,extstr1,extstr2 "
                . " FROM guess_game_gxc.t_game_guess_jewel_total   ON DUPLICATE KEY UPDATE  extint2=0";
        \app\modules\mineraward\models\TGameGuessJewelTotal::getDb()->createCommand($sql)->execute();
        /**
          'id'      => 'pk',
          'roundid' => 'int(11) NOT NULL ',
          'turnid'  => 'int(11) NOT NULL',
          'userid'  => 'int(11) NOT NULL ',
          'type'    => "int(11) DEFAULT '1'",
          'cost'    => 'decimal(20,8) default 0',
          'des'     => 'text CHARACTER SET utf8 ',
          'ctime'   => 'int(11) default 0',
          'orderid' => 'varchar(64) default "" ',
          'extint'  => 'int(11) default 0',
         */
        $sql = "INSERT INTO " . \app\modules\mineraward\models\TGameJewelFollow::tableName()
                . "(id,roundid,turnid,userid,type,cost,des,ctime,orderid,extint) "
                . " SELECT id,roundid,turnid,userid,type,cost,des,ctime,orderid,extint FROM guess_game_gxc.t_game_guess_jewel_follow_201901   ON DUPLICATE KEY UPDATE  ctime=ctime";
        \app\modules\mineraward\models\TGameJewelFollow::getDb()->createCommand($sql)->execute();
        /**
          'id'       => 'pk',
          'userid'   => 'varchar(64) NOT NULL',
          'uuid'     => 'varchar(64) NOT NULL',
          'status'   => "int(11) DEFAULT '1'",
          'cost'     => 'decimal(20,8) default 0',
          'ctime'    => 'int(11) default 0',
          'nickname' => "varchar(64)  default '' COMMENT 'nickname'",
          'extint'   => 'int(11) default 0',
          'code'     => 'varchar(32) default NULL'
         */
        $sql = "INSERT INTO " . \app\modules\mineraward\models\TGameUser::tableName()
                . "(id,userid,uuid,status,cost,ctime,nickname,extint,code) SELECT id,userid,uuid,status,cost,ctime,nickname,extint,code FROM guess_game_gxc.t_game_user  ON DUPLICATE KEY UPDATE  status=1";
        \app\modules\mineraward\models\TGameUser::getDb()->createCommand($sql)->execute();
        /**
          'roundid' => "int(11) NOT NULL",
          'turnid'  => "int(11) NOT NULL",
          'userid'  => "int(11) NOT NULL",
          'box1'    => "decimal(20,8) DEFAULT 0  COMMENT 'First box click number'",
          'box2'    => "decimal(20,8) DEFAULT 0 COMMENT 'Second box click number'",
          'box3'    => "decimal(20,8) DEFAULT 0 COMMENT 'Third box click number'",
          'box4'    => "decimal(20,8) DEFAULT 0 COMMENT 'Four box click number'",
          'status'  => "int(3) DEFAULT '0' COMMENT 'Status 0:guessing 1:locked 2:Settlemented and unread 3:game over'",
          'ctime'   => "int(11) DEFAULT '0' COMMENT 'create time'",
          'expire'  => "int(11) DEFAULT '0' COMMENT 'Expire time'",
          'income'  => "decimal(20,8) DEFAULT 0",
          'ext'     => "decimal(20,8) DEFAULT 0",
          'ext1'    => "int(11) DEFAULT '0'",
          'extstr'  => "varchar(11) COLLATE utf8_bin DEFAULT '0'",
          'pid'     => "int(11) DEFAULT '0' COMMENT ''",
         */
        $sql = "INSERT INTO " . \app\modules\mineraward\models\TGuessJewel::tableName()
                . "(roundid,turnid,userid,box1,box2,box3,box4,status,ctime,expire,income,ext,ext1,extstr,pid)"
                . " SELECT roundid,turnid,userid,box1,box2,box3,box4,status,ctime,expire,income,ext,ext1,extstr,pid FROM guess_game_gxc.t_game_guess_jewel   ON DUPLICATE KEY UPDATE  ext1=0";
        \app\modules\mineraward\models\TGuessJewel::getDb()->createCommand($sql)->execute();

        $sql = "INSERT INTO " . \app\modules\mineraward\models\TGuessJewelRound::tableName()
                . "(roundid,turnid,box1chance,box2chance,box3chance,box4chance,mul1,mul2,mul3,mul4,status,ctime,start_block,expire_block_no,settlement_block,settle_time,endtime,resultboxid,nextround_block_no,resultmul,cost)"
                . " SELECT roundid,turnid,box1chance,box2chance,box3chance,box4chance,mul1,mul2,mul3,mul4,status,ctime,0,0,settlement_block,settletime,overtime,resultboxid,0,resultmul,cost "
                . " FROM  guess_game_gxc.t_game_guess_jewel_round    ON DUPLICATE KEY UPDATE  nextround_block_no=0";
        \app\modules\mineraward\models\TGuessJewelRound::getDb()->createCommand($sql)->execute();
        /**
          'roundid'    => "int(11) NOT NULL",
          'resultlist' => "text CHARACTER SET utf8 COMMENT '本轮开奖结果列表'",
          'turnid'     => "int(11) DEFAULT NULL COMMENT '当前turnid'",
          'box1'       => "decimal(20,8) DEFAULT 0 COMMENT 'box1押注汇总'",
          'box2'       => "decimal(20,8) DEFAULT 0 COMMENT 'box2押注汇总'",
          'box3'       => "decimal(20,8) DEFAULT 0 COMMENT 'box3押注汇总'",
          'box4'       => "decimal(20,8) DEFAULT 0 COMMENT 'box4押注汇总'",
          'extint1'    => "int(11) DEFAULT NULL COMMENT '扩展字段5位'",
          'extint2'    => "int(11) DEFAULT NULL COMMENT '扩展字段11位'",
          'extstr1'    => "varchar(64) CHARACTER SET utf8 DEFAULT NULL COMMENT '扩展字段string1,64位'",
          'extstr2'    => "varchar(255) DEFAULT NULL COMMENT '扩展字段string2,255位'",
         */
        $sql = "INSERT INTO " . \app\modules\mineraward\models\TGuessJewelRoundTotal::tableName()
                . "(roundid,turnid,resultlist,box1,box2,box3,box4,extint1,extint2,extstr1,extstr2) "
                . " SELECT roundid,turnid,resultlist,box1,box2,box3,box4,extint1,extint2,extstr1,extstr2 FROM guess_game_gxc.t_game_guess_jewel_round_total   ON DUPLICATE KEY UPDATE  extint2=0";
        \app\modules\mineraward\models\TGuessJewelRoundTotal::getDb()->createCommand($sql)->execute();
    }

    public function actionConfig() {
        $table = \app\modules\mineraward\models\TGameConfig::tableName();
    }

    public function actionReback() {
        $list = [
            69223 => 1000, 68361 => 1000, 69781 => 800, 68970 => 800, 66612 => 800,
            67433 => 500, 66038 => 500, 73326 => 500, 86835 => 500, 69443 => 200,
            67252 => 200, 66026 => 200, 71771 => 200, 86419 => 200, 84311 => 200,
            66323 => 200, 68782 => 100, 65960 => 100, 77015 => 100, 66258 => 100,
            78776 => 100, 73056 => 100, 68515 => 100, 88773 => 100, 82282 => 100,
            77415 => 100, 65987 => 100, 66618 => 100, 71855 => 100, 66957 => 100,
            69595 => 100, 89669 => 100, 67005 => 100, 65966 => 100, 66293 => 100,
            74092 => 100, 68324 => 100, 66160 => 100, 81422 => 100, 85008 => 100,
        ];
        foreach ($list as $uid => $value) {
            $uid  = $uid;
            $back = $value;

            $info     = \app\modules\mineraward\models\TGameUser::getDetailInfo($uid);
            $uuid     = \app\modules\mineraward\models\TGameUser::getGameUserInfoByUserid($uid);
            $nickname = isset($info['nickname']) ? $info['nickname'] : 'unknown';
            echo "{$nickname}-{$uuid['uuid']}-{$back}\n";
        }
    }

}
