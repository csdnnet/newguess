<?php

/**
 * Created by PhpStorm.
 * User: Kevin
 * Date: 2018/3/26
 * Time: 11:57
 */

namespace app\modules\mineraward\controllers;

use app\models\CUtil;
use Yii;
use app\modules\mineraward\models\TGuessJewelRound;
use app\modules\mineraward\models\TGameGuessJewelTotal;
use app\modules\mineraward\models\TGuessJewel;
use app\modules\mineraward\models\TGuessJewelDot;
use app\modules\mineraward\models\TGuessJewelRoundTotal;
use app\modules\mineraward\components\CFrequency;
use app\modules\mineraward\models\CrystalAsset;
use app\modules\mineraward\models\TGameJewelFollow;
use app\modules\mineraward\models\TUser;
use app\modules\mineraward\models\GXCApi;

class SiteController extends \app\modules\mineraward\components\CMyController {

    const GAME_NAME = TGuessJewel::GAME_NAME;

    public function afterAction($action, $result) {
        if (is_array($result) && isset($result['r']) && isset($result['rd'])) {
            if (count($result) == 3 && isset($result['data'])) {
                $r = json_encode($result);
            } else {
                $r         = [];
                $r['r']    = $result['r'];
                $r['rd']   = $result['rd'];
                unset($result['r']);
                unset($result['rd']);
                $r['data'] = $result;
                $r         = json_encode($r);
            }
        } else {
            $r = $result;
        }

        return parent::afterAction($action, $r);
    }

    protected $devtype = 0;

    protected function getDevType() {
        return $this->devtype ? $this->devtype : GANDROID_ID;
    }

    /**
     * 获取某局统计下注汇总
     * @param type $roundid
     * @param type $turnid
     * @param type $cache
     * @return type
     */
    protected function getTurn($roundid, $turnid, $cache = true) {
        $filecache = Yii::$app->redisCache;
        $key       = self::GAME_NAME . 'turn_' . $roundid . $turnid;
        if ($cache) {
            $turn = $filecache->get($key);
        } else {
            $turn = FALSE;
        }

        if (!$turn || !$cache) {
            $sql     = "select SUM(box1) AS box1sum, SUM(box2)  AS box2sum , SUM(box3) AS box3sum, SUM(box4) AS box4sum "
                    . "from " . TGuessJewel::getTableName()
                    . " where roundid={$roundid} AND turnid={$turnid}";
            $command = TGuessJewel::getDb()->createCommand($sql);
            $result  = $command->queryOne();

            $sql       = 'select SUM(box1) AS box1sum,SUM(box2)  AS box2sum ,SUM(box3) AS box3sum,SUM(box4) AS box4sum from ' . TGuessJewelDot::getTableName()
                    . " where roundid={$roundid} AND turnid={$turnid}";
            $command   = TGuessJewel::getDb()->createCommand($sql);
            $dotresult = $command->queryOne();

            $turn = $result ?
                    array('1' => floatval($result['box1sum']), '2' => floatval($result['box2sum']), '3' => floatval($result['box3sum']), '4' => floatval($result['box4sum']),) : array('1' => 0, '2' => 0, '3' => 0, '4' => 0);
            $turn = $dotresult ?
                    array('1' => $turn['1'] + floatval($dotresult['box1sum']), '2' => $turn['2'] + floatval($dotresult['box2sum']), '3' => $turn['3'] + floatval($dotresult['box3sum']), '4' => $turn['4'] + floatval($dotresult['box4sum']),) : $turn;
            $filecache->set($key, $turn, 2); //两秒刷新一次本轮结果
        }
        return $turn;
    }

    /**
     * 获取某轮统计
     * @param type $roundid
     * @return int
     */
    protected function getRoundResultStatic($roundid) {
        $lastroundid = intval($roundid);
        $sql         = "select resultlist from " . TGuessJewelRoundTotal::getTableName() . " where roundid={$lastroundid}";
        $command     = TGuessJewelRoundTotal::getDb()->createCommand($sql);
        $last        = $command->queryOne();
        $lastround   = array('1' => 0, '2' => 0, '3' => 0, '4' => 0);
        if ($last && isset($last['resultlist']) && strlen($last['resultlist']) == TGuessJewelRound::MAXROUNDID) {
            $resultliststr  = $last['resultlist'];
            $lastround["1"] = substr_count($resultliststr, '1');
            $lastround["2"] = substr_count($resultliststr, '2');
            $lastround["3"] = substr_count($resultliststr, '3');
            $lastround["4"] = substr_count($resultliststr, '4');
        } else {
            $sql             = "select box1,box2 ,box3,box4,resultboxid from " . TGuessJewelRound::getTableName() . "  where roundid={$lastroundid} AND status=" . TGuessJewelRound::STATUS_GAME_OVER;
            $command         = TGuessJewelRound::getDb()->createCommand($sql);
            $lastroundresult = $command->queryAll();
            if ($lastroundresult && count($lastroundresult) > 0) {
                foreach ($lastroundresult as $i => $item) {
                    if (isset($lastround["{$item['resultboxid']}"])) {
                        $lastround["{$item['resultboxid']}"] += 1;
                    }
                }
            }
        }
        return $lastround;
    }

    /**
     * 获取最后一轮配置信息……每秒刷新一次
     * @return type
     */
    protected function getLastResultRound() {
        $filecache = Yii::$app->redisCache;
        $comresult = $filecache->get(self::GAME_NAME . 'lastresultround');
        if ($comresult == false) {
            $sql       = "select * from " . TGuessJewelRound::getTableName() . " order by roundid desc,turnid desc limit 1";
            $command   = TGuessJewelRound::getDb()->createCommand($sql);
            $comresult = $command->queryOne();
            $filecache->set(self::GAME_NAME . 'lastresultround', $comresult, 1);
        }
        return $comresult;
    }

    protected function getToplist($userid, $roundid, $turnid, $status, $lastround, $num = 2) {
        $top = array();
        if ($status == TGuessJewelRound::STATUS_GUESSING || $status == TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING || !$lastround) {
            $t       = $turnid == 1 ? TGuessJewelRound::MAXROUNDID : ($turnid - 1);
            $r       = ($t === TGuessJewelRound::MAXROUNDID) ? ($roundid - 1) : $roundid;
            $sql     = "select cost,resultboxid,resultmul  from " . TGuessJewelRound::getTableName() . " where roundid={$r} AND turnid={$t}";
            $command = TGuessJewelRoundTotal::getDb()->createCommand($sql);
            $last    = $command->queryOne();
        } else {
            $r    = $roundid;
            $t    = $turnid;
            $last = $lastround;
        }

        $sql       = "select toplist,resultid from " . TGameGuessJewelTotal::getTableName() . " where roundid={$r} AND turnid={$t}";
        $command   = TGameGuessJewelTotal::getDb()->createCommand($sql);
        $topresult = $command->queryOne();
        if ($topresult && isset($topresult['toplist'])) {
            $toplist = json_decode($topresult['toplist'], true);
            if ($toplist && count($toplist)) {
                foreach ($toplist as $key => $item) {
                    if ($item["box"] > 0) {
                        if ($userid == $item['userid']) {
                            if (isset($top['minerid'][0])) {
                                $top['minerid'][] = $top['minerid'][0];
                            }
                            $info              = GXCApi::getUserInfo($item['userid']);
                            $nickname          = isset($info['data']['nickname']) ? $info['data']['nickname'] : 'unknown';
                            $top['minerid'][0] = $nickname;
                        } else {
                            $info             = GXCApi::getUserInfo($item['userid']);
                            $nickname         = isset($info['data']['nickname']) ? $info['data']['nickname'] : 'unknown';
                            $top['minerid'][] = $nickname;
                        }
                        $top['god'] = floor(floatval($item["box"]) * intval($last["resultmul"]) * 1000) / 1000;
                        if (count($top['minerid']) > $num - 1) {
                            break;
                        }
                    } else {
                        break;
                    }
                }
            }
        } else {
            $sql     = "select MAX(box{$last['resultboxid']}) max from " . TGuessJewel::getTableName() . " where roundid={$r} AND turnid={$t}";
            $command = TGuessJewel::getDb()->createCommand($sql);
            $max     = $command->queryOne();
            $maxid   = $max ? floatval($max['max']) : 0;

            $sql     = "select MAX(box{$last['resultboxid']}) max from " . TGuessJewelDot::getTableName() . " where roundid={$r} AND turnid={$t}";
            $command = TGuessJewelDot::getDb()->createCommand($sql);
            $dotmax  = $command->queryOne();

            $maxid = $dotmax ? (floatval($dotmax['max']) > $maxid ? floatval($dotmax['max']) : $maxid) : $maxid;

            $sql       = "select userid,box{$last['resultboxid']} from " . TGuessJewel::getTableName()
                    . " where roundid={$r} AND turnid={$t} AND box{$last['resultboxid']} ={$maxid} ";
            $command   = TGuessJewel::getDb()->createCommand($sql);
            $topresult = $command->queryAll();
            if ($topresult && count($topresult) > 0) {
                foreach ($topresult as $key => $item) {
                    if ($item["box{$last['resultboxid']}"] > 0) {
                        $info     = GXCApi::getUserInfo($item['userid']);
                        $nickname = isset($info['data']['nickname']) ? $info['data']['nickname'] : 'unknown';
                        if ($userid == $item['userid']) {
                            if (isset($top['minerid'][0])) {
                                $top['minerid'][1] = $top['minerid'][0];
                            }
                            $top['minerid'][0] = $nickname;
                        } else {
                            $top['minerid'][] = $nickname;
                        }
                        $count      = $item["box{$last['resultboxid']}"];
                        $top['god'] = floor(floatval($count) * intval($last["resultmul"]) * 1000) / 1000;
                        if (count($top['minerid']) > $num - 1) {
                            break;
                        }
                    }
                }
            }
            if (!isset($top['minerid']) || count($top['minerid']) < $num) {
                $sql       = "select userid,box{$last['resultboxid']} from " . TGuessJewelDot::getTableName()
                        . " where roundid={$r} AND turnid={$t} AND box{$last['resultboxid']}={$maxid} ";
                $command   = TGuessJewel::getDb()->createCommand($sql);
                $topresult = $command->queryAll();
                if ($topresult && count($topresult) > 0) {
                    foreach ($topresult as $key => $item) {
                        if ($item["box{$last['resultboxid']}"] > 0) {
                            $info             = GXCApi::getUserInfo($item['userid']);
                            $nickname         = isset($info['data']['nickname']) ? $info['data']['nickname'] : 'unknown';
                            $top['minerid'][] = $nickname;
                            $count            = $item["box{$last['resultboxid']}"];
                            $top['god']       = floor(floatval($count) * intval($last['data']["resultmul"]) * 1000) / 1000;
                            if (count($top['minerid']) > $num - 1) {
                                break;
                            }
                        }
                    }
                }
            }
            unset($topresult);
        }
        return $top;
    }

    /**
     * 热度指数计算方法
     * @param type $inparam
     * @return int
     */
    protected function exchangeFunc($inparam) {
        $param = floatval($inparam);
        if ($param < 1)
            return 0;
        return intval(pow(3, log($param, 2) - log($param, 7) - log($param, 8)) - pow(2, log($param, 2) - log($param, 7) - log($param, 8)) + 3000);
    }

}
