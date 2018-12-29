<?php

namespace app\modules\mineraward\models;

use Yii;
use app\components\CGameActiveRecord;
use yii\base\Exception;

/**
 * This is the model class for table "t_game_guess_jewel".
 *
 * The followings are the available columns in table 't_game_guess_jewel':
 * @property integer $roundid
 * @property integer $turnid
 * @property integer $userid
 * @property string $box1
 * @property integer $box2
 * @property integer $box3
 * @property integer $box4
 * @property integer $status
 * @property integer $ctime
 * @property integer $expire
 */
class TGuessJewelTopAward extends CGameActiveRecord {

    const STATUS_PREPARE    = 0;
    const STATUS_PROGRESS   = 1;
    const STATUS_SETTLEMENT = 2;
    const STATUS_OVER       = 3;
    const START_HOUR        = 20;
    const END_HOUR          = 22;
    const TOP_COUNT         = 10;

    public static $TOP_AWARD = array(
        '1'  => 100000000,
        '2'  => 10000000,
        '3'  => 5000000,
        '4'  => 1000000,
        '5'  => 1000000,
        '6'  => 1000000,
        '7'  => 1000000,
        '8'  => 1000000,
        '9'  => 1000000,
        '10' => 1000000,
    );

    const LUCK_COUNT = 1;

    public static $LUCK_AWARD = array(
        '1' => 1000000,
    );

    public function __construct() {
        
    }

    public function tableName() {
        return self::getTableName();
    }

    private static $tablename = '';

    public static function getTableName() {
        $tableName = 't_game_guess_jewel_top_award';
        if (self::$tablename != $tableName) {
            $db = self::getDb();
            try {
                $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
            } catch (Exception $e) {
                $command = $db->createCommand();
                $command->createTable($tableName, array(
                    'id'         => "int(11) unsigned PRIMARY KEY",
                    'status'     => "int(5) unsigned DEFAULT '0'",
                    'ctime'      => "int(11) unsigned DEFAULT '0' COMMENT 'create time'",
                    'start'      => "int(11) unsigned DEFAULT '0' COMMENT 'start time'",
                    'end'        => "int(11) unsigned DEFAULT '0' COMMENT 'end time'",
                    'toplist'    => "text COLLATE utf8_bin",
                    'cost'       => "int(11) unsigned DEFAULT '0'",
                    'settlement' => "text COLLATE utf8_bin",
                    'starthour'  => "int(11) unsigned DEFAULT '0'",
                    'endhour'    => "int(11) unsigned DEFAULT '0'",
                    'off'        => "int(2) unsigned DEFAULT '0'",
                    'extint'     => "int(11)  DEFAULT '0'", //固定星期几开启，如若-1，则不遵循星期规则
                    'extint1'    => "int(11)  DEFAULT '0'",
                    'extstr'     => "varchar(32)  DEFAULT NULL",
                    'extstr1'    => "varchar(64)  DEFAULT NULL",
                    'exttext'    => "text COLLATE utf8_bin",
                ))->execute();
                $command->addPrimaryKey($tableName . "_key", $tableName, array('id'))->execute();
            }
        }

        return self::$tablename = $tableName;
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your \yii\db\ActiveRecord descendants!
     * @param string $className active record class name.
     * @return TGuessJewelRound the static model class
     */
    public static function model() {
        return new TGuessJewelTopAward(); // self::$instance;
    }

    public function getLastRecord() {
        try {
            $sql = "select id,status from " . self::getTableName() . "  order by id desc limit 1";
            $row = self::getDb()->createCommand($sql)->queryOne();
            if ($row) {
                return array(
                    'id'     => $row['id'],
                    'status' => $row['status'],
                );
            }
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, "获取排名列表发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', 'gamejewel');
        }
        return false;
    }

    public function getToplist($last = true) {
        try {
            $sql = "select * from " . self::getTableName() . " where " . ($last ? ("status=" . self::STATUS_OVER) : ("status<" . self::STATUS_OVER)) . " and id>100 order by id desc limit 1";
            $row = self::getDb()->createCommand($sql)->queryOne();
            if ($row) {
                return array(
                    'id'      => $row['id'],
                    'status'  => $row['status'],
                    'start'   => $row['start'],
                    'toplist' => $row['toplist']
                );
            }
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, "获取排名列表发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', 'gamejewel');
        }
        return false;
    }

    public function getSettlementlist() {
        try {
            $sql = "select * from " . self::getTableName() . " where status=" . self::STATUS_OVER . " and id>100 order by id desc limit 1";
            $row = self::getDb()->createCommand($sql)->queryOne();
            if ($row) {
                return array(
                    'id'      => $row['id'],
                    'status'  => $row['status'],
                    'start'   => $row['start'],
                    'toplist' => $row['settlement']
                );
            }
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, "获取排名列表发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', 'gamejewel');
        }
        return false;
    }

    private function getAwardStatus($id = '') {
        if (!$id) {
            $id = date("Ymd");
        }
        $filecache = Yii::$app->filecache;
        $cacheid   = $filecache->get(__CLASS__ . 'lastid');
        if (!$cacheid || $cacheid['id'] != $id) {
            $sql     = "select id,status,starthour,endhour,off,extint from " . self::getTableName() . " where id=$id";
            $cacheid = self::getDb()->createCommand($sql)->queryOne();
            if ($cacheid) {
                $filecache->set(__CLASS__ . 'lastid', $cacheid, 60);
            }
        }
        return $cacheid;
    }

    public function getDeltaTime($id = '') {
        if (!$id) {
            $id = date("Ymd");
        }
        $cacheid = $this->getAwardStatus($id);
        if ($cacheid && isset($cacheid['off'])) {
            $starthour = intval($cacheid['starthour']);
            $endhour   = intval($cacheid['endhour']);
            $off       = intval($cacheid['off']);
            $id        = intval($cacheid['id']);
            $status    = intval($cacheid['status']);
            $daynum    = intval($cacheid['extint']);
            return array('start' => $starthour, 'end' => $endhour, 'id' => $id, 'off' => $off, 'status' => $status, 'day' => $daynum);
        }
        return false;
    }

    public function awardWorking($id = '') {
        if (!$id) {
            $id = date("Ymd");
        }
        $cacheid = $this->getAwardStatus($id);
        if ($cacheid && isset($cacheid['off'])) {
            $starthour = intval($cacheid['starthour']);
            $endhour   = intval($cacheid['endhour']);
            $off       = intval($cacheid['off']);
            $hour      = date("H");
            return ($hour >= $starthour && $hour < $endhour && !$off) ? true : false;
        }
        return false;
    }

    public function awardLefttime() {
        $timedelta = $this->getDeltaTime();
        if ($timedelta) {
            $starthour = intval($timedelta['start']);
            $endhour   = intval($timedelta['end']);

            $starttime = strtotime(date('Y-m-d ' . $starthour . ':00:00'));
            $endtime   = strtotime(date('Y-m-d ' . $endhour . ':00:00'));
            $hour      = date("H");
            $off       = intval($timedelta['off']);
            $id        = intval($timedelta['id']);
            $day       = intval($timedelta['day']);
            if ($day == -1 || $day == date("w")) {
                return $this->awardWorking() ? array('working' => 1, 'left' => ($endtime - time())) : (!$off && $id == date('Ymd') && $starttime > time() ? array('working' => 0, 'left' => ($starttime - time())) : array('working' => 0, 'left' => 0));
            }
        }
        return array('working' => 0, 'left' => 0);
    }

    public function getUserSilver($userid, $timeid = '') {
        $id        = $timeid ? $timeid : date("Ymd");
        $hour      = date("H");
        $timedelta = $this->getDeltaTime($id);
        if ($timedelta && $timedelta['status'] > self::STATUS_PREPARE) {
            try {
                $starthour = intval($timedelta['start']);
                $endhour   = intval($timedelta['end']);

                $starttime = strtotime(date("$id " . $starthour . ':00:00'));
                $endtime   = strtotime(date("$id " . $endhour . ':00:00'));

                $sql     = "select sum(income) income from t_game_guess_jewel_sliver where userid=$userid and ctime>=$starttime and ctime<$endtime and income>0";
                $user    = CGameActiveRecord::getDb()->createCommand($sql)->queryOne();
                $sql     = "select sum(income) income from t_game_guess_jewel_sliver_ios where userid=$userid and ctime>=$starttime and ctime<$endtime and income>0";
                $userios = CGameActiveRecord::getDb()->createCommand($sql)->queryOne();
                return intval((($user && isset($user['income'])) ? intval($user['income']) : 0) + (($userios && isset($userios['income'])) ? intval($userios['income']) : 0));
            } catch (Exception $ex) {
                echo "获取用户活动秘银数发生错误！缘由：" . json_encode($ex->getMessage()) . "\n";
                CUtil::writeLog(__FUNCTION__, 0, "获取用户活动秘银数发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', 'gamejewel');
            }
        }
        return 0;
    }

    public function setToplist() {
        $start     = microtime(true);
        $startmem  = memory_get_usage();
        echo '开始内存：' . memory_get_usage() . "\n";
        $id        = date("Ymd");
        $hour      = date("H");
        $starthour = self::START_HOUR;
        $endhour   = self::END_HOUR;
        $off       = 1;
        $day       = -1; //星期几，-1则不限制
        $sql       = "select status,starthour,endhour,off,extint from " . self::getTableName() . " where id=$id";
        $row       = self::getDb()->createCommand($sql)->queryOne();
        if (!$row || !isset($row['status'])) {
            $sql   = "select * from " . self::getTableName() . " where id=1";
            $row   = self::getDb()->createCommand($sql)->queryOne();
            $ctime = time();
            if (!$row || !isset($row['status'])) {
                $sql = "insert HIGH_PRIORITY into " . self::getTableName() .
                        "(`id`,`status`,`ctime`,`start`,`end`,`toplist`,`starthour`,`endhour`,`extint`)value(1,0,0,0,0,'',$starthour,$endhour,$day)";
                self::getDb()->createCommand($sql)->execute();
            } else {
                $starthour = intval($row['starthour']);
                $endhour   = intval($row['endhour']);
                $off       = intval($row['off']);
                $day       = intval($row['extint']);
            }
            if ($day == -1 || $day == date("w")) {
                $sql = "insert HIGH_PRIORITY into " . self::getTableName() .
                        "(`id`,`status`,`ctime`,`start`,`end`,`toplist`,`starthour`,`endhour`, `off`,`extint`)value($id,0,$ctime,0,0,'',$starthour,$endhour,$off,$day)";
                self::getDb()->createCommand($sql)->execute();
            }
            $status = self::STATUS_PREPARE;
        } else {
            $starthour = intval($row['starthour']);
            $endhour   = intval($row['endhour']);
            $status    = intval($row['status']);
            $off       = intval($row['off']);
            $day       = intval($row['extint']);
        }

        if ($off || ($day != -1 && $day != date("w"))) { //设定了星期几，则判断是否符合星期调节
            return;
        }
        $starttime = strtotime(date('Y-m-d ' . $starthour . ':00:00'));
        $endtime   = strtotime(date('Y-m-d ' . $endhour . ':00:00'));

        if ($hour >= $starthour && $status < self::STATUS_OVER && !$off) {
            $lucklist = array();
            try {
                $topusers = array();
                $sql      = "select userid,sum(income) slv from t_game_guess_jewel_sliver where ctime>=$starttime and ctime<$endtime and income>0 group by userid order by slv desc"; // limit " . self::TOP_COUNT;
                $alluser  = CGameActiveRecord::getDb()->createCommand($sql)->queryAll();
                if ($alluser && count($alluser)) {
                    foreach ($alluser as $key => $user) {
                        $topusers[] = array('userid' => $user['userid'], 'minerid' => TUser::getMinerIDByUserid(intval($user['userid'])), 'income' => $user['slv'], 'dot' => 0, 'type' => GANDROID_ID);
                    }
                }
                unset($alluser);
                $sql     = "select userid,sum(income) slv from t_game_guess_jewel_sliver_ios where ctime>=$starttime and ctime<$endtime and income>0 group by userid order by slv desc"; // limit " . self::TOP_COUNT;
                $alluser = CGameActiveRecord::getDb()->createCommand($sql)->queryAll();
                if ($alluser && count($alluser)) {
                    foreach ($alluser as $key => $user) {
                        $topusers[] = array('userid' => $user['userid'], 'minerid' => TUser::getMinerIDByUserid(intval($user['userid'])), 'income' => $user['slv'], 'dot' => 0, 'type' => GIOS_ID);
                    }
                }
                unset($alluser);

                //排名排序
                usort($topusers, __CLASS__ . "::topSort");

                $toparray = array();
                if ($topusers && count($topusers) > self::TOP_COUNT) {
                    $lastuser = $topusers[self::TOP_COUNT - 1];
                    foreach ($topusers as $i => $user) {
                        if ($lastuser['income'] > $user['income']) {
                            $lucklist[] = $topusers[$i];
                        } else {
                            $toparray[] = $topusers[$i];
                        }
                    }
                } else {
                    $toparray = $topusers;
                }

                if (count($toparray) < self::TOP_COUNT) {
                    for ($i = count($toparray); $i < self::TOP_COUNT; $i++) {
                        $toparray[] = array('userid' => 0, 'minerid' => 0, 'income' => 0, 'dot' => 1, 'type' => 0);
                    }
                }
                unset($topusers);
                //排名排序
                usort($toparray, __CLASS__ . "::topSort");

                foreach ($toparray as $rank => $value) {
                    $cost                    = isset(self::$TOP_AWARD[$rank + 1]) ? intval(self::$TOP_AWARD[$rank + 1]) : intval(self::$TOP_AWARD[count(self::$TOP_AWARD) - 1]); //获得奖励
                    $toparray[$rank]['will'] = $cost;
                }

                $luckuser = array();

                if ((!$lucklist || !count($lucklist)) && self::LUCK_COUNT > 0) {
                    $sql         = "select userid,sum(income) slv,count(turnid) count,1 from t_game_guess_jewel_sliver "
                            . " where ctime>=$starttime and ctime<$endtime and income>0  group by userid order by rand() LIMIT " . (self::LUCK_COUNT + 5);
                    $luckuserand = CGameActiveRecord::getDb()->createCommand($sql)->queryAll();

                    $sql         = "select userid,sum(income) slv,count(turnid) count,2 from t_game_guess_jewel_sliver_ios "
                            . " where ctime>=$starttime and ctime<$endtime and income>0  group by userid order by rand() LIMIT " . (self::LUCK_COUNT + 5);
                    $luckuserios = CGameActiveRecord::getDb()->createCommand($sql)->queryAll();

                    $luckusers = ($luckuserand && $luckuserios) ? array_merge($luckuserand, $luckuserios) : (isset($luckuserand) ? $luckuserand : (isset($luckuserios) ? $luckuserios : ''));

                    if ($luckusers && count($luckusers)) {
                        foreach ($luckusers as $i => $user) {
                            $not = false;
                            foreach ($toparray as $j => $topuser) {
                                if ($topuser['userid'] == $user['userid']) {
                                    $not = true;
                                }
                            }
                            if (!$not && $user['count'] > 10) {
                                $luckuser[] = array('userid' => $user['userid'], 'minerid' => TUser::getMinerIDByUserid(intval($user['userid'])), 'income' => $user['slv'], 'type' => isset($user['1']) ? GANDROID_ID : GIOS_ID);
                            }
                            if (count($luckuser) >= self::LUCK_COUNT) {
                                break;
                            }
                        }
                    }
                } elseif ($lucklist && count($lucklist)) {
                    $lucklist   = array_slice($lucklist, 0, 200);
                    $luckidlist = array_rand($lucklist, self::LUCK_COUNT);
                    if (is_array($luckidlist)) {
                        foreach ($luckidlist as $key => $value) {
                            $luckuser[] = $lucklist[$value];
                        }
                    } else {
                        $luckuser[] = $lucklist[$luckidlist];
                    }
                }
                if ($luckuser && count($luckuser)) {
                    foreach ($luckuser as $i => $user) {
                        $user['luck'] = 1;
                        $toparray[]   = $user;
                    }
                }

                $toplist = strval(json_encode($toparray));
                try {
                    $transaction = self::getDb()->beginTransaction();
                    if ($status == self::STATUS_PREPARE && $hour >= $starthour) {
                        $ctime  = time();
                        $start  = ($hour >= $starthour && $hour <= $endhour) ? time() : 0;
                        $end    = ($hour > $endhour) ? time() : 0;
                        $status = self::model()->awardWorking() ? self::STATUS_PROGRESS : (self::STATUS_SETTLEMENT);

                        $sql = "update " . self::getTableName() . " set toplist='$toplist',start=$start,status=$status,end=$end  where id=$id";
                        self::getDb()->createCommand($sql)->execute();
                    } else if ($status < self::STATUS_SETTLEMENT) {
                        $sql = "update " . self::getTableName() . " set toplist='$toplist',status=" . ($hour >= $endhour ? self::STATUS_SETTLEMENT : self::STATUS_PROGRESS) . ",end=" . time() . "  where id=$id";
                        self::getDb()->createCommand($sql)->execute();
                    }
                    $transaction->commit();
                } catch (Exception $ex) {
                    if ($transaction) {
                        $transaction->rollback();
                    }
                    echo "系统进行本轮数据统计时发生错误！缘由：" . json_encode($ex->getMessage()) . "\n";
                    CUtil::writeLog(__FUNCTION__, 0, "系统进行本轮数据统计时发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', 'gamejewel');
                }
                unset($toparray);
                unset($toplist);
                unset($row);
            } catch (Exception $ex) {
                echo "获取排名列表发生错误！缘由：" . json_encode($ex->getMessage()) . "\n";
                CUtil::writeLog(__FUNCTION__, 0, "获取排名列表发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', 'gamejewel');
            }

            if ($hour >= $endhour) {
                try {
                    $sql = "select status,toplist from " . self::getTableName() . " where id=$id";
                    $row = self::getDb()->createCommand($sql)->queryOne();
                    if ($row && $row['status'] == self::STATUS_SETTLEMENT) {

                        $this->settelment();

                        unset($toplist);
                    }
                } catch (Exception $ex) {
                    echo "排名奖励发生错误！缘由：" . json_encode($ex->getMessage()) . "\n";
                    CUtil::writeLog(__FUNCTION__, 0, "排名奖励发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', 'gamejewel');
                }
            }
            unset($lucklist);
        }
        unset($row);
    }

    //put your code here
    public static function topSort($a, $b) {
        return ($a['income'] > $b['income']) ? -1 : (($a['income'] == $b['income']) ? 0 : 1);
    }

    public function settelment() {
        $dateid = date("Ymd");

        $sql       = "select status,toplist from t_game_guess_jewel_sliver_top_award where id=$dateid";
        $otherrow  = CGameActiveRecord::getDb()->createCommand($sql)->queryOne();
        $luckusers = array();
        $toplist   = array();

        if ($otherrow['status'] == 2) {
            $othertoplist = json_decode($otherrow['toplist'], true);
            foreach ($othertoplist as $i => $user) {
                if (isset($user['luck']) && $user['luck'] == 1) {
                    $luckusers[] = $user;
                } else {
                    $toplist[] = $user;
                }
            }
        } else {
            return;
        }

        //排名排序
        usort($toplist, __CLASS__ . "::topSort");

        $result               = array_slice($toplist, 0, 10);
        $totalcost            = 0;
        $crystalassetinstance = CrystalAsset::getInstance(CrystalAsset::OSS_SILVER_GAME_JEWEL_GUESS, CrystalAsset::OSS_CRYSTAL_PAY_SILVER);
        if ($result && count($result)) {
            foreach ($result as $rank => $user) {
                $result[$rank]['rank'] = $rank + 1;
                $cost                  = isset(self::$TOP_AWARD[$rank + 1]) ? intval(self::$TOP_AWARD[$rank + 1]) : intval(self::$TOP_AWARD[count(self::$TOP_AWARD) - 1]); //获得奖励
                $cost                  = floor($cost * 1000) / 1000;
                if (!$user['dot']) {
                    $r                        = $crystalassetinstance->harvest($user['userid'], $cost, CrystalAsset::GAME_GUESS_GEWEL_AWARD, $user['type']);
                    $result[$rank]['award']   = ($r['r'] == 0) ? $cost : 0;
                    $result[$rank]['orderid'] = ($r['r'] == 0) ? (isset($r['orderid']) ? $r['orderid'] : '') : '返奖失败！';
                    if ($r['r'] != 0) {
                        TGameFollow::saveFollow($user['userid'], $user['type'], $cost, TGameFollow::TYPE_AWARD_FAILED, isset($r['orderid']) ? $r['orderid'] : '');
                        echo "用户{$user['userid']}获取奖励{$cost}秘银失败！缘由：" . json_encode($r) . "\n";
                        CUtil::writeLog(__FUNCTION__, 0, "用户{$user['userid']}获取奖励{$cost}秘银失败！缘由：" . json_encode($r), 0, 'error', 'gamejewel');
                    } else {
                        $totalcost += $cost;
                        try {
                            TGameFollow::saveFollow($user['userid'], $user['type'], $cost, TGameFollow::TYPE_AWARD, isset($r['orderid']) ? $r['orderid'] : '');
//                            $gamename = $user['type'] == GANDROID_ID ? "guessjewelsliver" : "guessjewelsliverios";
//                            $transaction = TGameConfig::getDb()->beginTransaction();
//                            $sql = "select income,outmax,maxloss from " . TGameConfig::tableName() . " WHERE name='{$gamename}'";
//                            $guessjewelconfig = TGameConfig::getDb()->createCommand($sql)->queryOne();
//
//                            $outmax = intval($guessjewelconfig['outmax']);
//                            if ((intval($guessjewelconfig['income']) - $cost) < intval($guessjewelconfig['maxloss'])) {
//                                $outmax = 1;
//                            }
//                            $sql = "update " . TGameConfig::tableName() . " set outmax={$outmax},income=income-{$cost} WHERE name='{$gamename}'";
//                            TGameConfig::getDb()->createCommand($sql)->execute();
//                            $transaction->commit();
                        } catch (Exception $ex) {
                            if ($transaction) {
                                $transaction->rollback();
                            }
                            echo "系统盈亏结算失败！缘由：" . json_encode($ex->getMessage()) . "\n";
                            CUtil::writeLog(__FUNCTION__, 0, "系统盈亏结算失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', 'gamejewel');
                        }
                    }
                }
                unset($result[$rank]['will']);
                $result[$rank]['award'] = $cost;
            }
        }
        $luckuser = array();
        if ($luckusers && count($luckusers) > 1) {
            $luckid = array_rand($luckusers, self::LUCK_COUNT);
            if (is_array($luckid)) {
                foreach ($luckid as $key => $value) {
                    $luckuser[] = $luckusers[$value];
                }
            } else {
                $luckuser[] = $luckusers[$luckid];
            }
        } elseif (count($luckusers) == 1) {
            $luckuser = $luckusers;
        }

        if ($luckuser && count($luckuser) && is_array($luckuser)) {
            foreach ($luckuser as $id => $user) {
                $tmpuser         = $user;
                $tmpuser['luck'] = 1;
                $cost            = isset(self::$LUCK_AWARD[$id + 1]) ? intval(self::$LUCK_AWARD[$id + 1]) : intval(self::$LUCK_AWARD[count(self::$LUCK_AWARD) - 1]); //获得奖励intval(self::$LUCK_AWARD[$id + 1]); //获得奖励
                $cost            = floor($cost * 1000) / 1000;
                if (!isset($tmpuser['dot']) || !$tmpuser['dot']) {
                    $r                  = $crystalassetinstance->harvest($tmpuser['userid'], $cost, CrystalAsset::GAME_GUESS_GEWEL_AWARD, $tmpuser['type']);
                    $tmpuser['award']   = ($r['r'] == 0) ? $cost : 0;
                    $tmpuser['orderid'] = ($r['r'] == 0) ? (isset($r['orderid']) ? $r['orderid'] : '') : '获取幸运奖失败！';
                    if ($r['r'] != 0) {
                        TGameFollow::saveFollow($tmpuser['userid'], $tmpuser['type'], $cost, TGameFollow::TYPE_LUCK_AWARD_FAILED, isset($r['orderid']) ? $r['orderid'] : '');
                        echo "用户{$tmpuser['userid']}获取幸运奖{$cost}秘银失败！缘由：" . json_encode($r) . "\n";
                        CUtil::writeLog(__FUNCTION__, 0, "用户{$tmpuser['userid']}获取幸运奖{$cost}秘银失败！缘由：" . json_encode($r), 0, 'error', 'gamejewel');
                    } else {
                        $totalcost += $cost;
                        try {
                            TGameFollow::saveFollow($tmpuser['userid'], $user['type'], $cost, TGameFollow::TYPE_LUCK_AWARD, isset($r['orderid']) ? $r['orderid'] : '');
//                            $gamename = $user['type'] == GANDROID_ID ? "guessjewelsliver" : "guessjewelsliverios";
//                            $transaction = TGameConfig::getDb()->beginTransaction();
//                            $sql = "select income,outmax,maxloss from " . TGameConfig::tableName() . " WHERE name='{$gamename}'";
//                            $guessjewelconfig = TGameConfig::getDb()->createCommand($sql)->queryOne();
//
//                            $outmax = intval($guessjewelconfig['outmax']);
//                            if ((intval($guessjewelconfig['income']) - $cost) < intval($guessjewelconfig['maxloss'])) {
//                                $outmax = 1;
//                            }
//                            $sql = "update " . TGameConfig::tableName() . " set outmax={$outmax},income=income-{$cost} WHERE name='{$gamename}'";
//                            TGameConfig::getDb()->createCommand($sql)->execute();
//                            $transaction->commit();
                        } catch (Exception $ex) {
                            if ($transaction) {
                                $transaction->rollback();
                            }
                            echo "系统盈亏结算失败！缘由：" . json_encode($ex->getMessage()) . "\n";
                            CUtil::writeLog(__FUNCTION__, 0, "系统盈亏结算失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', 'gamejewel');
                        }
                    }
                }

                unset($tmpuser['type']);
                unset($tmpuser['will']);
                $tmpuser['award'] = $cost;
                $result[]         = $tmpuser;
            }
        }
        unset($crystalassetinstance);

        $sql = "update " . self::getTableName() . " set status=" . self::STATUS_OVER . ",settlement='" . json_encode($result) . "',cost={$totalcost}  where id=$dateid and status=" . self::STATUS_SETTLEMENT;
        self::getDb()->createCommand($sql)->execute();

        return $result;
    }

}
