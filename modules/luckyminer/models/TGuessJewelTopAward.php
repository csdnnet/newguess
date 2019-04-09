<?php

namespace app\modules\luckyminer\models;

use Yii;
use app\modules\luckyminer\components\CGameActiveRecord;
use yii\base\Exception;
use app\models\CUtil;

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

    const STATUS_PREPARE       = 0;
    const STATUS_PROGRESS      = 1;
    const STATUS_SETTLEMENTING = 2;
    const STATUS_SETTLEMENT    = 3;
    const STATUS_OVER          = 4;
    const START_HOUR           = 10;
    const END_HOUR             = 22;
    const TOP_COUNT            = 10;
    const AWARD_TOTAL_SCALE    = 5; //奖励总奖池百分比例

    public static $TOP_AWARD = array(//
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
                return [
                    'id'     => $row['id'],
                    'status' => $row['status']
                ];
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
        $filecache = Yii::$app->redisCache;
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
        $id    = date("Ymd");
        $hour  = date("H");
        $today = date("w");
        $sql   = "select status,starthour,endhour,off,day from " . self::getTableName() . " where id={$id}";
        $row   = self::getDb()->createCommand($sql)->queryOne();
        if (!$row) {
            $sql     = "select * from " . self::getTableName() . " where id=1";
            $row     = self::getDb()->createCommand($sql)->queryOne();
            $ctime   = time();
            $toplist = "";
            $start   = 0;
            $end     = 0;
            if (!$row) {
                $starthour = self::START_HOUR;
                $endhour   = self::END_HOUR;
                $status    = self::STATUS_PREPARE;
                $off       = 1;
                $day       = -1; //星期几，-1则不限制
                $sql       = "insert HIGH_PRIORITY into " . self::getTableName() .
                        "(`id`,`status`,`ctime`,`start`,`end`,`toplist`,`starthour`,`endhour`, `off`,`day`)value(1,:status,:ctime,:start,:end,:toplist,:starthour,:endhour,:off,:day)";
                $command   = self::getDb()->createCommand($sql);
                $command->bindParam(":status", $status);
                $command->bindParam(":ctime", $ctime);
                $command->bindParam(":start", $start);
                $command->bindParam(":end", $end);
                $command->bindParam(":toplist", $toplist);
                $command->bindParam(":starthour", $starthour);
                $command->bindParam(":endhour", $endhour);
                $command->bindParam(":off", $off);
                $command->bindParam(":day", $day);
                $command->execute();
                return false;
            }

            $starthour = intval($row['starthour']);
            $endhour   = intval($row['endhour']);
            $off       = intval($row['off']);
            $day       = intval($row['day']);
            $status    = self::STATUS_PREPARE;

            if (!$off && ($row['day'] == -1 || $row['day'] == $today)) {
                $sql     = "insert HIGH_PRIORITY into " . self::getTableName() .
                        "(`id`,`status`,`ctime`,`start`,`end`,`toplist`,`starthour`,`endhour`, `off`,`day`)value(:id,:status,:ctime,:start,:end,:toplist,:starthour,:endhour,:off,:day)";
                $command = self::getDb()->createCommand($sql);
                $command->bindParam(":id", $id);
                $command->bindParam(":status", $status);
                $command->bindParam(":ctime", $ctime);
                $command->bindParam(":start", $start);
                $command->bindParam(":end", $end);
                $command->bindParam(":toplist", $toplist);
                $command->bindParam(":starthour", $starthour);
                $command->bindParam(":endhour", $endhour);
                $command->bindParam(":off", $off);
                $command->bindParam(":day", $day);
                $command->execute();
            } else {
                return FALSE;
            }
        } else {
            $starthour = intval($row['starthour']);
            $endhour   = intval($row['endhour']);
            $off       = intval($row['off']);
            $day       = intval($row['day']);
            $status    = intval($row['status']);
        }

        if ($off || ($day != -1 && $day != $today)) { //设定了星期几，则判断是否符合星期调节
            return;
        }

        $starttime = strtotime(date('Y-m-d ' . $starthour . ':00:00'));
        $endtime   = strtotime(date('Y-m-d ' . $endhour . ':00:00'));

        if ($hour >= $starthour && $status < self::STATUS_OVER) {
            $lucklist = array();
            try {
                $topusers = array();
                //获取投注量排名
                $sql      = "select userid,crypto,sum(box1+box2+box3+box4) bet from " . TGuessJewel::tableName() . " where ctime>=$starttime and ctime<$endtime  group by userid,crypto order by bet desc"; // limit " . self::TOP_COUNT;
                $alluser  = TGuessJewel::getDb()->createCommand($sql)->queryAll();
                if ($alluser && count($alluser)) {
                    foreach ($alluser as $key => $user) {
                        $info                = TGameUser::getDetailInfo($user['userid']);
                        $nickname            = isset($info['nickname']) ? $info['nickname'] : $item['userid'];
                        $crypto              = $user['crypto'];
                        $topusers[$crypto][] = [
                            'userid'   => $user['userid'],
                            'nickname' => $nickname,
                            'bet'      => $user['bet']
                        ];
                    }
                }
                unset($alluser);

                //排名排序
                foreach ($topusers as $crypto => $list) {
                    usort($list, __CLASS__ . "::topSort");
                    $topusers[$crypto] = $list;
                }


                $toparray = array();

                foreach ($topusers as $crypto => $list) {
                    if ($list && count($list) > self::TOP_COUNT) {
                        $lastuser[$crypto] = $list[self::TOP_COUNT - 1];
                        foreach ($list as $i => $user) {
                            if ($lastuser[$crypto]['bet'] > $list['bet']) {
                                $lucklist[$crypto][] = $list[$i];
                            } else {
                                $toparray[$crypto][] = $list[$i];
                            }
                        }
                    } else {
                        $toparray[$crypto] = $list;
                    }
                }


                unset($topusers);
                //排名排序
                //    usort($toparray, __CLASS__ . "::topSort");
                foreach ($toparray as $crypto => $list) {
                    usort($list, __CLASS__ . "::topSort");
                    $toparray[$crypto] = $list;
                }

                foreach ($toparray as $crypto => $list) {
                    foreach ($list as $rank => $value) {
                        $cost                             = isset(self::$TOP_AWARD[$rank + 1]) ? (self::$TOP_AWARD[$rank + 1]) : (self::$TOP_AWARD[count(self::$TOP_AWARD) - 1]); //获得奖励
                        $toparray[$crypto][$rank]['will'] = $cost;
                    }
                }

                $luckuser = array();

                if ($lucklist && count($lucklist)) {
                    foreach ($lucklist as $crypto => $list) {
                        if ((!$list || !count($list)) && self::LUCK_COUNT > 0) {
                            $sql         = "select userid,sum(box1+box2+box3+box4) bet,count(turnid) count from  " . TGuessJewel::tableName()
                                    . " where crypto=:crypto and ctime>=:starttime and ctime<:endtime group by userid order by rand() LIMIT " . (self::LUCK_COUNT + 5);
                            $command     = TGuessJewel::getDb()->createCommand($sql);
                            $command->bindParam(":crypto", $crypto);
                            $command->bindParam(":starttime", $starttime);
                            $command->bindParam(":endtime", $endtime);
                            $luckuserand = $command->queryAll();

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
                                        $info                = TGameUser::getDetailInfo($user['userid']);
                                        $nickname            = isset($info['nickname']) ? $info['nickname'] : $item['userid'];
                                        $luckuser[$crypto][] = array('userid'   => $user['userid'], 'nickname' => $nickname,
                                            'bet'      => $user['bet']);
                                    }
                                    if (count($luckuser[$crypto]) >= self::LUCK_COUNT) {
                                        break;
                                    }
                                }
                            }
                        } elseif ($list && count($list)) {
                            $list       = array_slice($list, 0, 200);
                            $luckidlist = array_rand($list, self::LUCK_COUNT);
                            if (is_array($luckidlist)) {
                                foreach ($luckidlist as $key => $value) {
                                    $luckuser[$crypto][] = $list[$value];
                                }
                            } else {
                                $luckuser[$crypto][] = $list[$luckidlist];
                            }
                        }
                    }
                }

                if ($luckuser && count($luckuser)) {
                    foreach ($luckuser as $crypto => $list) {
                        foreach ($list as $i => $user) {
                            $user['luck']        = 1;
                            $toparray[$crypto][] = $user;
                        }
                    }
                }

                $toplist = strval(json_encode($toparray));
                try {
                    $transaction = self::getDb()->beginTransaction();
                    $ctime       = time();
                    if ($status == self::STATUS_PREPARE && $hour >= $starthour) {
                        $start   = ($hour <= $endhour) ? time() : 0;
                        $end     = ($hour > $endhour) ? time() : 0;
                        $st      = self::model()->awardWorking() ? self::STATUS_PROGRESS : (self::STATUS_SETTLEMENTING);
                        $sql     = "update " . self::getTableName() . " set toplist=:toplist,start=:start,status=:status,end=:end  where id=:id";
                        $command = self::getDb()->createCommand($sql);
                        $command->bindParam(":toplist", $toplist);
                        $command->bindParam(":start", $start);
                        $command->bindParam(":status", $st);
                        $command->bindParam(":end", $end);
                        $command->bindParam(":id", $id);
                        $command->execute();
                    } else if ($status < self::STATUS_SETTLEMENTING) {
                        $sql     = "update " . self::getTableName() . " set toplist=:toplist,status=:status,end=:end  where id=:id";
                        $command = self::getDb()->createCommand($sql);
                        $command->bindParam(":toplist", $toplist);
                        $st      = ($hour >= $endhour ? self::STATUS_SETTLEMENTING : self::STATUS_PROGRESS);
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
                    echo "系统进行排行榜数据统计时发生错误！缘由：" . json_encode($ex->getMessage()) . "\n";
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
                    $sql = "select status,toplist from " . self::getTableName() . " where id={$id} and status=" . self::STATUS_SETTLEMENTING;
                    $row = self::getDb()->createCommand($sql)->queryOne();
                    if ($row && isset($row['toplist']) && $row['toplist']) {
                        $this->settelment($id);
                    }
                } catch (Exception $ex) {
                    echo "排名奖励结算发生错误！缘由：" . json_encode($ex->getMessage()) . "\n";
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

    public function settelment($id) {
        $dateid = $id;
        $status = self::STATUS_SETTLEMENT;

        $sql     = "update " . self::getTableName() . " set status=:status where id=:id and status=" . self::STATUS_SETTLEMENTING;
        $command = self::getDb()->createCommand($sql);
        $command->bindParam(":status", $status);
        $command->bindParam(":id", $id);
        $r       = $command->execute();

        if ($r) {
            $sql       = "select status,toplist from " . self::tableName() . " where id={$id}";
            $otherrow  = self::getDb()->createCommand($sql)->queryOne();
            $luckusers = array();
            $toplist   = array();

            if ($otherrow['status'] == self::STATUS_SETTLEMENT) {
                $othertoplist = json_decode($otherrow['toplist'], true);
                if ($othertoplist && count($othertoplist)) {
                    foreach ($othertoplist as $crypto => $list) {
                        foreach ($list as $i => $user) {
                            if (isset($user['luck']) && $user['luck'] == 1) {
                                $luckusers[$crypto][] = $user;
                            } else {
                                $toplist[$crypto][] = $user;
                            }
                        }
                    }
                }
            } else {
                return false;
            }

            //排名排序
            foreach ($toplist as $crypto => $list) {
                usort($list, __CLASS__ . "::topSort");
                $toplist[$crypto] = $list;
            }

            $filecache = Yii::$app->redisCache;
            foreach ($toplist as $crypto => $list) {
                $result    = array_slice($list, 0, 10);
                $totalcost = 0;

                $key         = __METHOD__ . '_settle_' . $dateid . "_" . $crypto;
                $redis_cache = new \app\components\CRedis(1);
                $nu          = $redis_cache->incr($key);
                if ($nu < 2) {
                    $incomeconfig = TGameIncome::getIncome($crypto);
                    $pool         = $incomeconfig ? $incomeconfig['income'] : 0;

                    $award_total = floatval($pool * self::AWARD_TOTAL_SCALE / 100 * 1000) / 1000;

                    try {
                        $transaction = TGameIncome::getDb()->beginTransaction();
                        $sql         = "update " . TGameIncome::tableName() . " set  income=income-{$award_total} WHERE crypto=:crypto";
                        $command     = TGameIncome::getDb()->createCommand($sql);
                        $command->bindParam(":crypto", $crypto);
                        $command->execute();
                        $transaction->commit();
                    } catch (Exception $ex) {
                        if ($transaction) {
                            $transaction->rollback();
                        }
                        $redis_cache->decr($key);
                        CUtil::writeLog(__FUNCTION__, 0, "排行榜奖励结算失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
                        throw new Exception("排行榜奖励结算失败");
                    }
                }


                $crystalassetinstance = CrystalAsset::getInstance();
                if ($result && count($result)) {
                    foreach ($result as $rank => $user) {
                        $result[$rank]['rank']    = $rank + 1;
                        $cost                     = isset(self::$TOP_AWARD[$rank + 1]) ? (self::$TOP_AWARD[$rank + 1]) : (self::$TOP_AWARD[count(self::$TOP_AWARD) - 1]); //获得奖励
                        $cost                     = floor($award_total * $cost / self::AWARD_TOTAL_SCALE * 1000) / 1000;
                        $r                        = $crystalassetinstance->harvest($user['userid'], $crypto, CrystalAsset::HAVEST_TYPE_SHARED_AWARD, $cost);
                        $result[$rank]['award']   = ($r['r'] == 0) ? $cost : 0;
                        $result[$rank]['orderid'] = ($r['r'] == 0) ? (isset($r['orderid']) ? $r['orderid'] : '') : -1;
                        if ($r['r'] != 0) {
                            TGameFollow::saveFollow($user['userid'], $crypto, $cost, TGameFollow::TYPE_AWARD_FAILED, isset($r['orderid']) ? $r['orderid'] : '');
                            echo "用户{$user['userid']}获取奖励{$cost}{$crypto}失败！缘由：" . json_encode($r) . "\n";
                            CUtil::writeLog(__FUNCTION__, 0, "用户{$user['userid']}获取奖励{$cost}{$crypto}失败！缘由：" . json_encode($r), 0, 'error', __METHOD__);
                        } else {
                            $totalcost += $cost;
                            TGameFollow::saveFollow($user['userid'], $crypto, $cost, TGameFollow::TYPE_AWARD, isset($r['orderid']) ? $r['orderid'] : '');
                        }
                        unset($result[$rank]['will']);
                        $result[$rank]['award'] = $cost;
                    }
                }
                $allresult[$crypto] = $result;
            }

            if ($luckusers && count($luckusers)) {
                foreach ($luckusers as $crypto => $list) {
                    $luckuser = array();
                    if ($list && count($list) > 1) {
                        $luckid = array_rand($list, self::LUCK_COUNT);
                        if (is_array($luckid)) {
                            foreach ($luckid as $key => $value) {
                                $luckuser[$crypto][] = $list[$value];
                            }
                        } else {
                            $luckuser[$crypto][] = $list[$luckid];
                        }
                    } elseif (count($list) == 1) {
                        $luckuser[$crypto] = $list;
                    }

                    if ($luckuser[$crypto] && count($luckuser[$crypto]) && is_array($luckuser[$crypto])) {
                        foreach ($luckuser[$crypto] as $id => $user) {
                            $tmpuser            = $user;
                            $tmpuser['luck']    = 1;
                            $cost               = isset(self::$LUCK_AWARD[$id + 1]) ? (self::$LUCK_AWARD[$id + 1]) : (self::$LUCK_AWARD[count(self::$LUCK_AWARD) - 1]); //获得奖励intval(self::$LUCK_AWARD[$id + 1]); //获得奖励
                            $cost               = floor($award_total * $cost / self::AWARD_TOTAL_SCALE * 1000) / 1000;
                            $r                  = $crystalassetinstance->harvest($tmpuser['userid'], $crypto, CrystalAsset::HAVEST_TYPE_SHARED_AWARD, $cost);
                            $tmpuser['award']   = ($r['r'] == 0) ? $cost : 0;
                            $tmpuser['orderid'] = ($r['r'] == 0) ? (isset($r['orderid']) ? $r['orderid'] : '') : '获取幸运奖失败！';
                            if ($r['r'] != 0) {
                                TGameFollow::saveFollow($tmpuser['userid'], $crypto, $cost, TGameFollow::TYPE_LUCK_AWARD_FAILED, isset($r['orderid']) ? $r['orderid'] : '');
                                echo "用户{$tmpuser['userid']}获取幸运奖{$cost}{$crypto}失败！缘由：" . json_encode($r) . "\n";
                                CUtil::writeLog(__FUNCTION__, 0, "用户{$tmpuser['userid']}获取幸运奖{$cost}{$crypto}失败！缘由：" . json_encode($r), 0, 'error', __METHOD__);
                            } else {
                                $totalcost += $cost;
                                TGameFollow::saveFollow($tmpuser['userid'], $crypto, $cost, TGameFollow::TYPE_LUCK_AWARD, isset($r['orderid']) ? $r['orderid'] : '');
                            }

                            unset($tmpuser['will']);
                            $tmpuser['award']     = $cost;
                            $allresult[$crypto][] = $tmpuser;
                        }
                    }
                }
            }

            unset($crystalassetinstance);

            $settlement = json_encode($allresult);
            $st         = self::STATUS_OVER;
            $st2        = self::STATUS_SETTLEMENT;
            $sql        = "update " . self::getTableName() . " set status=:status,settlement=:settlement,cost=:cost  where id=:id and status=:status2";
            $command    = self::getDb()->createCommand($sql);
            $command->bindParam(":status", $st);
            $command->bindParam(":settlement", $settlement);
            $command->bindParam(":cost", $totalcost);
            $command->bindParam(":id", $dateid);
            $command->bindParam(":status2", $st2);
            $command->execute();
        }
        return TRUE;
    }

    public function getUserBet($userid, $crypto, $id = false) {
        $id   = $id ? $id : date("Ymd");
        $hour = date("H");
        $sql  = "select status,starthour,endhour,off,day from " . self::getTableName() . " where id={$id}";
        $row  = self::getDb()->createCommand($sql)->queryOne();
        if (!$row) {
            return false;
        }

        $starthour = intval($row['starthour']);
        $endhour   = intval($row['endhour']);
        $status    = intval($row['status']);
        $off       = intval($row['off']);
        $day       = intval($row['day']);

        if ($off || ($day != -1 && $day != date("w"))) { //设定了星期几，则判断是否符合星期调节
            return false;
        }
        $starttime = strtotime(date('Y-m-d ' . $starthour . ':00:00'));
        $endtime   = strtotime(date('Y-m-d ' . $endhour . ':00:00'));

        if ($hour >= $starthour && $status < self::STATUS_OVER && !$off) {
            $sql     = "select sum(box1+box2+box3+box4) bet from " . TGuessJewel::tableName() . " where ctime>=$starttime and ctime<$endtime and userid={$userid} and crypto=:crypto ";
            $command = TGuessJewel::getDb()->createCommand($sql);
            $command->bindParam(":crypto", $crypto);
            $data    = $command->queryOne();
            return $data['bet'];
        }
        return FALSE;
    }

}
