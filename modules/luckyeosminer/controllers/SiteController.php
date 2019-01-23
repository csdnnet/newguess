<?php

namespace app\modules\luckyeosminer\controllers;

use Yii;
use app\models\CUtil;
use app\modules\luckyeosminer\components\CGameActiveRecord;
use app\modules\luckyeosminer\models\TGameConfig;
use app\modules\luckyeosminer\models\TGuessJewelRound;
use app\modules\luckyeosminer\models\TGameGuessJewelTotal;
use app\modules\luckyeosminer\models\TGuessJewel;
use app\modules\luckyeosminer\models\TGuessJewelRoundTotal;
use app\modules\luckyeosminer\components\CFrequency;
use app\modules\luckyeosminer\models\CrystalAsset;
use app\modules\luckyeosminer\models\TGameJewelFollow;
use app\modules\luckyeosminer\models\GXCApi;
use app\modules\luckyeosminer\models\TGameUser;

class SiteController extends \app\modules\luckyeosminer\components\CMyController {

    const GAME_NAME = TGameConfig::GAME_NAME;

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
                    . "from " . TGuessJewel::tableName()
                    . " where roundid={$roundid} AND turnid={$turnid}";
            $command = TGuessJewel::getDb()->createCommand($sql);
            $result  = $command->queryOne();

            $turn = $result ?
                    ['1' => floatval($result['box1sum']), '2' => floatval($result['box2sum']), '3' => floatval($result['box3sum']), '4' => floatval($result['box4sum'])] : ['1' => 0, '2' => 0, '3' => 0, '4' => 0];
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
        $filecache = Yii::$app->redisCache;
        $key       = self::GAME_NAME . 'round_statis_' . $roundid;
        $result    = $filecache->get($key);
        $fresh     = FALSE;
        $lastR     = TGuessJewelRound::getLastResultRound();
        if ($lastR['roundid'] == $roundid && $result && $result['status'] != $lastR['status']) {
            $fresh = true;
        }
        if (!$result || !$fresh) {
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
                $sql             = "select box1,box2 ,box3,box4,resultboxid from " . TGuessJewelRound::getTableName() . "  where roundid={$lastroundid} AND status>" . TGuessJewelRound::STATUS_GAME_SETTLEMENTED;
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
            $result['round']  = $lastround;
            $result['status'] = $lastR['roundid'] > $roundid ? TGuessJewelRound::STATUS_GAME_OVER : $lastR['status'];

            $filecache->set($key, $result, 60 * 60);
        }

        return $result['round'];
    }

    /**
     * 获取最后一轮配置信息……每秒刷新一次
     * @return type
     */
    protected function getLastResultRound() {
        $filecache = Yii::$app->redisCache;
        $comresult = $filecache->get(self::GAME_NAME . 'lastresultround');
        if (!$comresult) {
            $sql       = "select * from " . TGuessJewelRound::getTableName() . " order by roundid desc,turnid desc limit 1";
            $command   = TGuessJewelRound::getDb()->createCommand($sql);
            $comresult = $command->queryOne();
            $filecache->set(self::GAME_NAME . 'lastresultround', $comresult, 1);
        }
        return $comresult;
    }

    /**
     * 获取头名信息
     * @param type $account
     * @param type $roundid
     * @param type $turnid
     * @param type $status
     * @param type $num
     * @return type
     */
    protected function getToplist($account, $roundid, $turnid, $status, $num = 2) {
        $top   = [];
        $round = TGuessJewelRound::getRound($roundid, $turnid, $status);
        if ($round['status'] > TGuessJewelRound::STATUS_GAME_SETTLEMENTED) {
            $r = $roundid;
            $t = $turnid;
        } else {
            $t     = $turnid == 1 ? TGuessJewelRound::MAXROUNDID : ($turnid - 1);
            $r     = ($t === TGuessJewelRound::MAXROUNDID) ? ($roundid - 1) : $roundid;
            $round = TGuessJewelRound::getRound($r, $t);
        }
        $filecache = Yii::$app->redisCache;
        $key       = self::GAME_NAME . __METHOD__ . $r . "_" . $t . "_" . $num;
        $top       = $filecache->get($key);
        if (!$top) {
            $sql       = "select toplist,resultid from " . TGameGuessJewelTotal::getTableName() . " where roundid={$r} AND turnid={$t}";
            $command   = TGameGuessJewelTotal::getDb()->createCommand($sql);
            $topresult = $command->queryOne();
            if ($topresult && isset($topresult['toplist'])) {
                $toplist = json_decode($topresult['toplist'], true);
                if ($toplist && count($toplist)) {
                    foreach ($toplist as $key => $item) {
                        if ($item["box"] > 0) {
                            $info             = GXCApi::getUserInfo($item['account']);
                            $nickname         = isset($info['data']['nickname']) ? $info['data']['nickname'] : 'unknown';
                            $top['minerid'][] = $nickname;
                            $top['god']       = floor(floatval($item["box"]) * intval($round["resultmul"]) * 1000) / 1000;
                            if (count($top['minerid']) > $num - 1) {
                                break;
                            }
                        } else {
                            break;
                        }
                    }
                }
            } else {
                $sql     = "select MAX(box{$round['resultboxid']}) max from " . TGuessJewel::getTableName() . " where roundid={$r} AND turnid={$t}";
                $command = TGuessJewel::getDb()->createCommand($sql);
                $max     = $command->queryOne();
                $maxid   = $max ? floatval($max['max']) : 0;

                $sql       = "select account,box{$round['resultboxid']} from " . TGuessJewel::getTableName()
                        . " where roundid={$r} AND turnid={$t} AND box{$round['resultboxid']} ={$maxid} ";
                $command   = TGuessJewel::getDb()->createCommand($sql);
                $topresult = $command->queryAll();
                if ($topresult && count($topresult) > 0) {
                    foreach ($topresult as $key => $item) {
                        if ($item["box{$round['resultboxid']}"] > 0) {
                            $info             = GXCApi::getUserInfo($item['account']);
                            $nickname         = isset($info['data']['nickname']) ? $info['data']['nickname'] : 'unknown';
                            $top['minerid'][] = $nickname;
                            $count            = $item["box{$round['resultboxid']}"];
                            $top['god']       = floor(floatval($count) * intval($round["resultmul"]) * 1000) / 1000;
                            if (count($top['minerid']) > $num - 1) {
                                break;
                            }
                        }
                    }
                }
                unset($topresult);
            }
            $filecache->set($key, $top, 60);
        }
        if (isset($top['minerid']) && count($top['minerid']) > 2) {
            $info     = GXCApi::getUserInfo($account);
            $nickname = isset($info['data']['nickname']) ? $info['data']['nickname'] : 'unknown';

            foreach ($top['minerid'] as $id => $value) {
                if ($value == $nickname) {
                    $tmp                 = $top['minerid'][0];
                    $top['minerid'][0]   = $value;
                    $top['minerid'][$id] = $tmp;
                }
            }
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
