<?php

namespace app\modules\luckyminer\controllers;

use Yii;
use app\models\CUtil;
use app\modules\luckyminer\components\CGameActiveRecord;
use app\modules\luckyminer\models\TGameConfig;
use app\modules\luckyminer\models\TGuessJewelRound;
use app\modules\luckyminer\models\TGameGuessJewelTotal;
use app\modules\luckyminer\models\TGuessJewel;
use app\modules\luckyminer\models\TGuessJewelRoundTotal;
use app\modules\luckyminer\components\CFrequency;
use app\modules\luckyminer\models\CrystalAsset;
use app\modules\luckyminer\models\TGameJewelFollow;
use app\modules\luckyminer\models\PlatformApi;
use app\modules\luckyminer\models\TGameUser;

class SiteController extends \app\modules\luckyminer\components\CMyController {

    const GAME_NAME = TGuessJewelRound::GAME_NAME;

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

    public function actionGetChecktoken() {
        $filecache   = Yii::$app->redisCache;
        $account     = strval($this->getRequestParam('default', 'account', false));
        $check_token = md5(microtime(TRUE) . $account);
        $check_memo  = rand(100000, 999999);
        $data        = ['check_token' => $check_token, 'check_memo' => $check_memo];
        $key         = TGameUser::CHECK_TOKEN_CACHE_PRE . $account;
        $filecache->set($key, $data, 60);
        return $this->returnJson(0, 'OK', $data);
    }

    public function actionLogin() {
        $filecache   = Yii::$app->redisCache;
        $account     = strval($this->getRequestParam('default', 'account', false));
        $check_token = strval($this->getRequestParam('default', 'check_token', false));
        $txid        = strval($this->getRequestParam('default', 'txid', false));
        $key         = TGameUser::CHECK_TOKEN_CACHE_PRE . $account;
        $data        = $filecache->get($key);
        if (!$data) {
            return $this->returnJson(-1, 'check token time out');
        }
        if ($data['check_token'] != $check_token) {
            return $this->returnJson(-1, 'check token error');
        }

        return $this->returnJson(0, 'OK', ['check_token' => $check_token]);
    }

    /**
     * 获取某局统计下注汇总
     * @param type $roundid
     * @param type $turnid
     * @param type $cache
     * @return type
     */
    protected function getTurn($roundid, $turnid, $crypto, $cache = true) {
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
                    . " where roundid=:roundid AND turnid=:turnid and crypto=:crypto";
            $command = TGuessJewel::getDb()->createCommand($sql);
            $command->bindParam(":roundid", $roundid);
            $command->bindParam(":turnid", $turnid);
            $command->bindParam(":crypto", $crypto);
            $result  = $command->queryOne();

            $turn = $result ?
                    ['1' => floatval($result['box1sum']), '2' => floatval($result['box2sum']), '3' => floatval($result['box3sum']),
                '4' => floatval($result['box4sum'])] : ['1' => 0, '2' => 0, '3' => 0, '4' => 0];
            $filecache->set($key, $turn, 2); //两秒刷新一次本轮结果
        }
        return $turn;
    }

    /**
     * 获取某轮统计
     * @param type $roundid
     * @return int
     */
    protected function getRoundResultStatic($roundid, $crypto) {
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
            $sql         = "select resultlist from " . TGuessJewelRoundTotal::getTableName() . " where roundid=:roundid and crypto=:crypto";
            $command     = TGuessJewelRoundTotal::getDb()->createCommand($sql);
            $command->bindParam(":roundid", $lastroundid);
            $command->bindParam(":crypto", $crypto);
            $last        = $command->queryOne();
            $lastround   = array('1' => 0, '2' => 0, '3' => 0, '4' => 0);
            if ($last && isset($last['resultlist']) && strlen($last['resultlist']) == TGuessJewelRound::MAXROUNDID) {
                $resultliststr  = $last['resultlist'];
                $lastround["1"] = substr_count($resultliststr, '1');
                $lastround["2"] = substr_count($resultliststr, '2');
                $lastround["3"] = substr_count($resultliststr, '3');
                $lastround["4"] = substr_count($resultliststr, '4');
            } else {
                $sql             = "select resultboxid from " . TGuessJewelRound::getTableName() . "  where roundid={$lastroundid} AND status>" . TGuessJewelRound::STATUS_GAME_SETTLEMENTED;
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
     * @param type $userid
     * @param type $roundid
     * @param type $turnid
     * @param type $status
     * @param type $num
     * @return type
     */
    protected function getToplist($userid, $roundid, $turnid, $crypto, $status, $num = 2) {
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
            $sql       = "select toplist,resultid from " . TGameGuessJewelTotal::getTableName() . " where roundid=:roundid AND turnid=:turnid and crypto=:crypto";
            $command   = TGameGuessJewelTotal::getDb()->createCommand($sql);
            $command->bindParam(":roundid", $r);
            $command->bindParam(":turnid", $t);
            $command->bindParam(":crypto", $crypto);
            $topresult = $command->queryOne();
            if ($topresult && isset($topresult['toplist'])) {
                $toplist = json_decode($topresult['toplist'], true);
                if ($toplist && count($toplist)) {
                    foreach ($toplist as $key => $item) {
                        if ($item["box"] > 0) {
                            $info             = TGameUser::getDetailInfo($item['userid']);
                            $nickname         = isset($info['nickname']) ? $info['nickname'] : $item['userid'];
                            $top['minerid'][] = $nickname;
                            $resullist        = json_decode($round["resultmul"], true);
                            $top['god']       = floor(floatval($item["box"]) * floatval($resullist[$crypto]) * 1000) / 1000;
                            if (count($top['minerid']) > $num - 1) {
                                break;
                            }
                        } else {
                            break;
                        }
                    }
                }
            } else {
                $sql     = "select MAX(box{$round['resultboxid']}) max from " . TGuessJewel::getTableName() . "  where roundid=:roundid AND turnid=:turnid and crypto=:crypto";
                $command = TGuessJewel::getDb()->createCommand($sql);
                $command->bindParam(":roundid", $r);
                $command->bindParam(":turnid", $t);
                $command->bindParam(":crypto", $crypto);
                $max     = $command->queryOne();
                $maxid   = $max ? floatval($max['max']) : 0;

                $sql       = "select userid,box{$round['resultboxid']} from " . TGuessJewel::getTableName()
                        . " where roundid=:roundid AND turnid=:turnid AND box{$round['resultboxid']} ={$maxid} and crypto=:crypto ";
                $command   = TGuessJewel::getDb()->createCommand($sql);
                $command->bindParam(":roundid", $r);
                $command->bindParam(":turnid", $t);
                $command->bindParam(":crypto", $crypto);
                $topresult = $command->queryAll();
                if ($topresult && count($topresult) > 0) {
                    foreach ($topresult as $key => $item) {
                        if ($item["box{$round['resultboxid']}"] > 0) {
                            $info             = TGameUser::getDetailInfo($item['userid']);
                            $nickname         = isset($info['nickname']) ? $info['nickname'] : $item['userid'];
                            $top['minerid'][] = $nickname;
                            $count            = $item["box{$round['resultboxid']}"];
                            $resullist        = json_decode($round["resultmul"], true);
                            $top['god']       = floor(floatval($count) * floatval($resullist[$crypto]) * 1000) / 1000;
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
            $info     = TGameUser::getDetailInfo($userid);
            $nickname = isset($info['nickname']) ? $info['nickname'] : $item['userid'];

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
