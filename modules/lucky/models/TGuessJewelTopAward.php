<?php

namespace app\modules\lucky\models;

use Yii;
use app\modules\lucky\components\CGameActiveRecord;
use yii\base\Exception;

/**
 * This is the model class for table "t_game_luckyminer".
 *
 * The followings are the available columns in table 't_game_luckyminer':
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
        '1'  => 1.5,
        '2'  => 1,
        '3'  => 0.5,
        '4'  => 0.25,
        '5'  => 0.25,
        '6'  => 0.25,
        '7'  => 0.25,
        '8'  => 0.25,
        '9'  => 0.25,
        '10' => 0.25,
    );

    const LUCK_COUNT = 1;

    public static $LUCK_AWARD = array(
        '1' => 0.25,
    );

    public function __construct() {
        
    }

    public static function tableName() {
        return self::getTableName();
    }

    private static $tablename = '';

    public static function getTableName() {
        $tableName = 't_game_luckyminer_top_award';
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
                    'day'        => "int(11)  DEFAULT '0'", //固定星期几开启，如若-1，则不遵循星期规则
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
            CUtil::writeLog(__FUNCTION__, 0, "获取排名列表发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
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
            CUtil::writeLog(__FUNCTION__, 0, "获取排名列表发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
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
            CUtil::writeLog(__FUNCTION__, 0, "获取排名列表发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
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
            $sql     = "select id,status,starthour,endhour,off,day from " . self::getTableName() . " where id=$id";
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
            $daynum    = intval($cacheid['day']);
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
        $sql       = "select status,starthour,endhour,off,day from " . self::getTableName() . " where id={$id}";
        $row       = self::getDb()->createCommand($sql)->queryOne();
        if (!$row || !isset($row['status'])) {
            $sql   = "select * from " . self::getTableName() . " where id=1";
            $row   = self::getDb()->createCommand($sql)->queryOne();
            $ctime = time();
            if (!$row || !isset($row['status'])) {
                $sql = "insert HIGH_PRIORITY into " . self::getTableName() .
                        "(`id`,`status`,`ctime`,`start`,`end`,`toplist`,`starthour`,`endhour`,`day`)value(1,0,0,0,0,'',$starthour,$endhour,$day)";
                self::getDb()->createCommand($sql)->execute();
            } else {
                $starthour = intval($row['starthour']);
                $endhour   = intval($row['endhour']);
                $off       = intval($row['off']);
                $day       = intval($row['day']);
            }
            if ($day == -1 || $day == date("w")) {
                $sql = "insert HIGH_PRIORITY into " . self::getTableName() .
                        "(`id`,`status`,`ctime`,`start`,`end`,`toplist`,`starthour`,`endhour`, `off`,`day`)value($id,0,$ctime,0,0,'',$starthour,$endhour,$off,$day)";
                self::getDb()->createCommand($sql)->execute();
            }
            $status = self::STATUS_PREPARE;
        } else {
            $starthour = intval($row['starthour']);
            $endhour   = intval($row['endhour']);
            $status    = intval($row['status']);
            $off       = intval($row['off']);
            $day       = intval($row['day']);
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
                //获取投注量排名
                $sql      = "select userid,sum(box1+box2+box3+box4) bet from " . TGuessJewel::tableName() . " where ctime>=$starttime and ctime<$endtime  group by userid order by bet desc"; // limit " . self::TOP_COUNT;
                $alluser  = TGuessJewel::getDb()->createCommand($sql)->queryAll();
                if ($alluser && count($alluser)) {
                    foreach ($alluser as $key => $user) {
                        $info       = TGameUser::getDetailInfo($user['userid']);
                        $nickname   = isset($info['nickname']) ? $info['nickname'] : 'unknown';
                        $topusers[] = array('userid' => $user['userid'], 'nickname' => $nickname, 'bet' => $user['bet']);
                    }
                }
                unset($alluser);

                //排名排序
                usort($topusers, __CLASS__ . "::topSort");

                $toparray = array();
                if ($topusers && count($topusers) > self::TOP_COUNT) {
                    $lastuser = $topusers[self::TOP_COUNT - 1];
                    foreach ($topusers as $i => $user) {
                        if ($lastuser['bet'] > $user['bet']) {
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
                        $toparray[] = array('userid' => 0, 'nickname' => "unknown", 'bet' => 0);
                    }
                }
                unset($topusers);
                //排名排序
                usort($toparray, __CLASS__ . "::topSort");

                foreach ($toparray as $rank => $value) {
                    $cost                    = isset(self::$TOP_AWARD[$rank + 1]) ? (self::$TOP_AWARD[$rank + 1]) : (self::$TOP_AWARD[count(self::$TOP_AWARD) - 1]); //获得奖励
                    $toparray[$rank]['will'] = $cost;
                }

                $luckuser = array();

                if ((!$lucklist || !count($lucklist)) && self::LUCK_COUNT > 0) {
                    $sql         = "select userid,sum(box1+box2+box3+box4-income) bet,count(turnid) count from  " . TGuessJewel::tableName()
                            . " where ctime>=$starttime and ctime<$endtime group by userid order by rand() LIMIT " . (self::LUCK_COUNT + 5);
                    $luckuserand = TGuessJewel::getDb()->createCommand($sql)->queryAll();

                    $luckusers = $luckuserand ? $luckuserand : [];

                    if ($luckusers && count($luckusers)) {
                        foreach ($luckusers as $i => $user) {
                            $not = false;
                            foreach ($toparray as $j => $topuser) {
                                if ($topuser['userid'] == $user['userid']) {
                                    $not = true;
                                }
                            }
                            if (!$not && $user['count'] > 10) {
                                $info       = TGameUser::getDetailInfo($user['userid']);
                                $nickname   = isset($info['nickname']) ? $info['nickname'] : 'unknown';
                                $luckuser[] = array('userid'  => $user['userid'], 'nickname' => $nickname,
                                    'bet'  => $user['bet']);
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
                    $ctime       = time();
                    if ($status == self::STATUS_PREPARE && $hour >= $starthour) {
                        $start   = ($hour >= $starthour && $hour <= $endhour) ? time() : 0;
                        $end     = ($hour > $endhour) ? time() : 0;
                        $st      = self::model()->awardWorking() ? self::STATUS_PROGRESS : (self::STATUS_SETTLEMENT);
                        $sql     = "update " . self::getTableName() . " set toplist=:toplist,start=:start,status=:status,end=:end  where id=:id";
                        $command = self::getDb()->createCommand($sql);
                        $command->bindParam(":toplist", $toplist);
                        $command->bindParam(":start", $start);
                        $command->bindParam(":status", $st);
                        $command->bindParam(":end", $end);
                        $command->bindParam(":id", $id);
                        $command->execute();
                    } else if ($status < self::STATUS_SETTLEMENT) {
                        $sql     = "update " . self::getTableName() . " set toplist=:toplist,status=:status,end=:end  where id=:id";
                        $command = self::getDb()->createCommand($sql);
                        $command->bindParam(":toplist", $toplist);
                        $command->bindParam(":start", $start);
                        $st      = ($hour >= $endhour ? self::STATUS_SETTLEMENT : self::STATUS_PROGRESS);
                        $command->bindParam(":status", $st);
                        $command->bindParam(":end", $ctime);
                        $command->bindParam(":id", $id);
                        $command->execute();
                    }
                    $transaction->commit();
                } catch (Exception $ex) {
                    if ($transaction) {
                        $transaction->rollback();
                    }
                    echo "系统进行本轮数据统计时发生错误！缘由：" . json_encode($ex->getMessage()) . "\n";
                    CUtil::writeLog(__FUNCTION__, 0, "系统进行本轮数据统计时发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
                }
                unset($toparray);
                unset($toplist);
                unset($row);
            } catch (Exception $ex) {
                echo "获取排名列表发生错误！缘由：" . json_encode($ex->getMessage()) . "\n";
                CUtil::writeLog(__FUNCTION__, 0, "获取排名列表发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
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
                    CUtil::writeLog(__FUNCTION__, 0, "排名奖励发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
                }
            }
            unset($lucklist);
        }
        unset($row);
    }

    //put your code here
    public static function topSort($a, $b) {
        return ($a['bet'] > $b['bet']) ? -1 : (($a['bet'] == $b['bet']) ? 0 : 1);
    }

    public function settelment() {
        $dateid           = date("Ymd");
        $guessjewelconfig = TGameConfig::getConfig(TGuessJewelRound::GAME_NAME);
        $pool             = $guessjewelconfig ? $guessjewelconfig['income'] : 0;

        $award_total = floatval($pool * 0.05 * 1000) / 1000;

        try {
            $transaction = TGameConfig::getDb()->beginTransaction();
            $sql         = "update " . TGameConfig::tableName() . " set  income=income-{$award_total} WHERE trim(name)=:gamename";
            $command     = TGameConfig::getDb()->createCommand($sql);
            $gamename    = TGuessJewelRound::GAME_NAME;    
            $command->bindParam(":gamename", $gamename);
            $command->execute();
            $transaction->commit();
        } catch (Exception $ex) {
            if ($transaction) {
                $transaction->rollback();
            }
            \app\models\CUtil::writeLog(__FUNCTION__, 0, "排行榜奖励结算失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
            throw new Exception("排行榜奖励结算失败");
        }

        $sql       = "select status,toplist from " . TGuessJewelTopAward::tableName() . " where id=$dateid";
        $otherrow  = CGameActiveRecord::getDb()->createCommand($sql)->queryOne();
        $luckusers = array();
        $toplist   = array();

        if ($otherrow['status'] == TGuessJewelTopAward::STATUS_SETTLEMENT) {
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
        $crystalassetinstance = CrystalAsset::getInstance();
        if ($result && count($result)) {
            foreach ($result as $rank => $user) {
                $result[$rank]['rank'] = $rank + 1;
                $cost                  = isset(self::$TOP_AWARD[$rank + 1]) ? (self::$TOP_AWARD[$rank + 1]) : (self::$TOP_AWARD[count(self::$TOP_AWARD) - 1]); //获得奖励
                $cost                  = floor($award_total * $cost / 5 * 1000) / 1000;
                if (!$user['dot']) {
                    $r                        = $crystalassetinstance->harvest($user['userid'], $cost, CrystalAsset::GAME_GUESS_GEWEL_AWARD);
                    $result[$rank]['award']   = ($r['r'] == 0) ? $cost : 0;
                    $result[$rank]['orderid'] = ($r['r'] == 0) ? (isset($r['orderid']) ? $r['orderid'] : '') : '返奖失败！';
                    if ($r['r'] != 0) {
                        TGameFollow::saveFollow($user['userid'], $user['type'], $cost, TGameFollow::TYPE_AWARD_FAILED, isset($r['orderid']) ? $r['orderid'] : '');
                        echo "用户{$user['userid']}获取奖励{$cost}GXC失败！缘由：" . json_encode($r) . "\n";
                        CUtil::writeLog(__FUNCTION__, 0, "用户{$user['userid']}获取奖励{$cost}GXC失败！缘由：" . json_encode($r), 0, 'error', __METHOD__);
                    } else {
                        $totalcost += $cost;
                        try {
                            TGameFollow::saveFollow($user['userid'], $user['type'], $cost, TGameFollow::TYPE_AWARD, isset($r['orderid']) ? $r['orderid'] : '');
                        } catch (Exception $ex) {
                            if ($transaction) {
                                $transaction->rollback();
                            }
                            echo "系统盈亏结算失败！缘由：" . json_encode($ex->getMessage()) . "\n";
                            CUtil::writeLog(__FUNCTION__, 0, "系统盈亏结算失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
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
                $cost            = isset(self::$LUCK_AWARD[$id + 1]) ? (self::$LUCK_AWARD[$id + 1]) : (self::$LUCK_AWARD[count(self::$LUCK_AWARD) - 1]); //获得奖励intval(self::$LUCK_AWARD[$id + 1]); //获得奖励
                $cost            = floor($award_total * $cost / 5 * 1000) / 1000;
                if (!isset($tmpuser['dot']) || !$tmpuser['dot']) {
                    $r                  = $crystalassetinstance->harvest($tmpuser['userid'], $cost, CrystalAsset::HAVEST_TYPE_RETURN_AWARD, $tmpuser['type']);
                    $tmpuser['award']   = ($r['r'] == 0) ? $cost : 0;
                    $tmpuser['orderid'] = ($r['r'] == 0) ? (isset($r['orderid']) ? $r['orderid'] : '') : '获取幸运奖失败！';
                    if ($r['r'] != 0) {
                        TGameFollow::saveFollow($tmpuser['userid'], $tmpuser['type'], $cost, TGameFollow::TYPE_LUCK_AWARD_FAILED, isset($r['orderid']) ? $r['orderid'] : '');
                        echo "用户{$tmpuser['userid']}获取幸运奖{$cost}GXC失败！缘由：" . json_encode($r) . "\n";
                        CUtil::writeLog(__FUNCTION__, 0, "用户{$tmpuser['userid']}获取幸运奖{$cost}GXC失败！缘由：" . json_encode($r), 0, 'error', __METHOD__);
                    } else {
                        $totalcost += $cost;
                        try {
                            TGameFollow::saveFollow($tmpuser['userid'], $user['type'], $cost, TGameFollow::TYPE_LUCK_AWARD, isset($r['orderid']) ? $r['orderid'] : '');
                        } catch (Exception $ex) {
                            if ($transaction) {
                                $transaction->rollback();
                            }
                            echo "系统盈亏结算失败！缘由：" . json_encode($ex->getMessage()) . "\n";
                            CUtil::writeLog(__FUNCTION__, 0, "系统盈亏结算失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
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

        $sql        = "update " . self::getTableName() . " set status=:status,settlement=:settlement,cost=:cost  where id=:id and status=:status2";
        $command    = self::getDb()->createCommand($sql);
        $st         = self::STATUS_OVER;
        $command->bindParam(":status", $st);
        $settlement = json_encode($result);
        $command->bindParam(":settlement", $settlement);
        $command->bindParam(":cost", $totalcost);
        $command->bindParam(":id", $dateid);
        $st2        = self::STATUS_OVER;
        $command->bindParam(":status2", $st2);
        $command->execute();

        return $result;
    }

    
    
    
    public function getUser() {
        $start     = microtime(true);
        $startmem  = memory_get_usage();
        echo '开始内存：' . memory_get_usage() . "\n";
        $id        = date("Ymd");
        $hour      = date("H");
        $starthour = self::START_HOUR;
        $endhour   = self::END_HOUR;
        $off       = 1;
        $day       = -1; //星期几，-1则不限制
        $sql       = "select status,starthour,endhour,off,day from " . self::getTableName() . " where id={$id}";
        $row       = self::getDb()->createCommand($sql)->queryOne();
        if (!$row || !isset($row['status'])) {
            $sql   = "select * from " . self::getTableName() . " where id=1";
            $row   = self::getDb()->createCommand($sql)->queryOne();
            $ctime = time();
            if (!$row || !isset($row['status'])) {
                $sql = "insert HIGH_PRIORITY into " . self::getTableName() .
                        "(`id`,`status`,`ctime`,`start`,`end`,`toplist`,`starthour`,`endhour`,`day`)value(1,0,0,0,0,'',$starthour,$endhour,$day)";
                self::getDb()->createCommand($sql)->execute();
            } else {
                $starthour = intval($row['starthour']);
                $endhour   = intval($row['endhour']);
                $off       = intval($row['off']);
                $day       = intval($row['day']);
            }
            if ($day == -1 || $day == date("w")) {
                $sql = "insert HIGH_PRIORITY into " . self::getTableName() .
                        "(`id`,`status`,`ctime`,`start`,`end`,`toplist`,`starthour`,`endhour`, `off`,`day`)value($id,0,$ctime,0,0,'',$starthour,$endhour,$off,$day)";
                self::getDb()->createCommand($sql)->execute();
            }
            $status = self::STATUS_PREPARE;
        } else {
            $starthour = intval($row['starthour']);
            $endhour   = intval($row['endhour']);
            $status    = intval($row['status']);
            $off       = intval($row['off']);
            $day       = intval($row['day']);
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
                //获取投注量排名
                $sql      = "select userid,sum(box1+box2+box3+box4) bet from " . TGuessJewel::tableName() . " where ctime>=$starttime and ctime<$endtime  group by userid order by bet desc"; // limit " . self::TOP_COUNT;
                $alluser  = TGuessJewel::getDb()->createCommand($sql)->queryAll();
                if ($alluser && count($alluser)) {
                    foreach ($alluser as $key => $user) {
                        $info       = TGameUser::getDetailInfo($user['userid']);
                        $nickname   = isset($info['nickname']) ? $info['nickname'] : 'unknown';
                        $topusers[] = array('userid' => $user['userid'], 'nickname' => $nickname, 'bet' => $user['bet']);
                    }
                }
                unset($alluser);

                //排名排序
                usort($topusers, __CLASS__ . "::topSort");

                $toparray = array();
                if ($topusers && count($topusers) > self::TOP_COUNT) {
                    $lastuser = $topusers[self::TOP_COUNT - 1];
                    foreach ($topusers as $i => $user) {
                        if ($lastuser['bet'] > $user['bet']) {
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
                        $toparray[] = array('userid' => 0, 'nickname' => "unknown", 'bet' => 0);
                    }
                }
                unset($topusers);
                //排名排序
                usort($toparray, __CLASS__ . "::topSort");

                foreach ($toparray as $rank => $value) {
                    $cost                    = isset(self::$TOP_AWARD[$rank + 1]) ? (self::$TOP_AWARD[$rank + 1]) : (self::$TOP_AWARD[count(self::$TOP_AWARD) - 1]); //获得奖励
                    $toparray[$rank]['will'] = $cost;
                }

                $luckuser = array();

                if ((!$lucklist || !count($lucklist)) && self::LUCK_COUNT > 0) {
                    $sql         = "select userid,sum(box1+box2+box3+box4-income) bet,count(turnid) count from  " . TGuessJewel::tableName()
                            . " where ctime>=$starttime and ctime<$endtime group by userid order by rand() LIMIT " . (self::LUCK_COUNT + 5);
                    $luckuserand = TGuessJewel::getDb()->createCommand($sql)->queryAll();

                    $luckusers = $luckuserand ? $luckuserand : [];

                    if ($luckusers && count($luckusers)) {
                        foreach ($luckusers as $i => $user) {
                            $not = false;
                            foreach ($toparray as $j => $topuser) {
                                if ($topuser['userid'] == $user['userid']) {
                                    $not = true;
                                }
                            }
                            if (!$not && $user['count'] > 10) {
                                $info       = TGameUser::getDetailInfo($user['userid']);
                                $nickname   = isset($info['nickname']) ? $info['nickname'] : 'unknown';
                                $luckuser[] = array('userid'  => $user['userid'], 'nickname' => $nickname,
                                    'bet'  => $user['bet']);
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
                    $ctime       = time();
                    if ($status == self::STATUS_PREPARE && $hour >= $starthour) {
                        $start   = ($hour >= $starthour && $hour <= $endhour) ? time() : 0;
                        $end     = ($hour > $endhour) ? time() : 0;
                        $st      = self::model()->awardWorking() ? self::STATUS_PROGRESS : (self::STATUS_SETTLEMENT);
                        $sql     = "update " . self::getTableName() . " set toplist=:toplist,start=:start,status=:status,end=:end  where id=:id";
                        $command = self::getDb()->createCommand($sql);
                        $command->bindParam(":toplist", $toplist);
                        $command->bindParam(":start", $start);
                        $command->bindParam(":status", $st);
                        $command->bindParam(":end", $end);
                        $command->bindParam(":id", $id);
                        $command->execute();
                    } else if ($status < self::STATUS_SETTLEMENT) {
                        $sql     = "update " . self::getTableName() . " set toplist=:toplist,status=:status,end=:end  where id=:id";
                        $command = self::getDb()->createCommand($sql);
                        $command->bindParam(":toplist", $toplist);
                        $command->bindParam(":start", $start);
                        $st      = ($hour >= $endhour ? self::STATUS_SETTLEMENT : self::STATUS_PROGRESS);
                        $command->bindParam(":status", $st);
                        $command->bindParam(":end", $ctime);
                        $command->bindParam(":id", $id);
                        $command->execute();
                    }
                    $transaction->commit();
                } catch (Exception $ex) {
                    if ($transaction) {
                        $transaction->rollback();
                    }
                    echo "系统进行本轮数据统计时发生错误！缘由：" . json_encode($ex->getMessage()) . "\n";
                    CUtil::writeLog(__FUNCTION__, 0, "系统进行本轮数据统计时发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
                }
                unset($toparray);
                unset($toplist);
                unset($row);
            } catch (Exception $ex) {
                echo "获取排名列表发生错误！缘由：" . json_encode($ex->getMessage()) . "\n";
                CUtil::writeLog(__FUNCTION__, 0, "获取排名列表发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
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
                    CUtil::writeLog(__FUNCTION__, 0, "排名奖励发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
                }
            }
            unset($lucklist);
        }
        unset($row);
    }

}
