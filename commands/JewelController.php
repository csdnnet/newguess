<?php

/**
 * Created by PhpStorm.
 * User: Steven
 * Date: 2015/12/22
 * Time: 14:36
 */

namespace app\commands;

use yii\console\Controller;
use Yii;
use app\modules\mineraward\components\CGameActiveRecord;
use app\modules\mineraward\models\TGameConfig;
use app\modules\mineraward\models\TGuessJewelRound;
use app\modules\mineraward\models\TGameGuessJewelTotal;
use app\modules\mineraward\models\TGuessJewel;
use app\modules\mineraward\models\TGuessJewelDot;
use app\modules\mineraward\models\TGuessJewelRoundTotal;
use app\modules\mineraward\models\CrystalAsset;
use app\modules\mineraward\models\TGameJewelFollow;
use yii\base\Exception;
use app\models\CUtil;
use app\modules\mineraward\models\TGameUser;

class JewelController extends Controller {

    const GAME_NAME = 'guessjewel';

    public function actionRun() {
        $console = system('ps -ef|grep php|grep -w jewel/run|wc -l');
        $count   = intval($console);
        if ($count > 2) {
            //当只有一个任务执行时，$count = 3,
            //为保证只有一个在执行，故$count>3时，直接返回
            exit(0);
        }
        //修改系统设置，将在程序运行结束后恢复
        //ini_set('memory_limit', '512M');
        //修改时区
        date_default_timezone_set('Asia/Shanghai');
        echo "\n[" . date("Y-m-d H:i:s") . "] Game:Guess Jewel begin\n";
        $this->getCommand();
        echo "\n[" . date("Y-m-d H:i:s") . "] Game:Guess Jewel end\n\n";
    }

    /**
     * 初始化游戏环境
     * @throws Exception 初始化异常
     */
    public function initGameGewel() {
        $start       = microtime(true);
        $connection  = CGameActiveRecord::getDb();
        $transaction = $connection->beginTransaction();
        try {
            $guessjewelconfig = TGameConfig::findOne(['name' => self::GAME_NAME]);
            $config           = $guessjewelconfig->config ? json_decode($guessjewelconfig->config, true) : false;
            if (!$config) {
                throw new Exception("Game Gewel error, please set config data!");
            }
            $status      = TGuessJewelRound::STATUS_GAME_OVER;
            $resultboxid = 1;
            $dotincome   = 0;
            list($dot1, $dot2, $dot3, $dot4) = array(0, 0, 0, 0);
            list($box1chance, $box2chance, $box3chance, $box4chance) = array(floatval($config['box1chance']), floatval($config['box2chance']), floatval($config['box3chance']), floatval($config['box4chance']));
            list($mul1, $mul2, $mul3, $mul4) = array(intval($config['mul1']), intval($config['mul2']), intval($config['mul3']), intval($config['mul4']));
            list($expire, $settleexpire, $nextturn) = array($config['expire'], $config['settleexpire'], $config['nextturn']);
            $ctime       = time();

            $sql = "insert HIGH_PRIORITY into " . TGuessJewelRound::getTableName() .
                    "(roundid,turnid,box1chance,box2chance,box3chance,box4chance,mul1,mul2,mul3,mul4,status,ctime,expire,resultboxid,settleexpire,nextturn,dot1,dot2,dot3,dot4,dotincome)
                value(1,1,$box1chance,$box2chance,$box3chance,$box4chance,$mul1,$mul2,$mul3,$mul4,$status,$ctime,$expire,$resultboxid,$settleexpire,$nextturn,$dot1,$dot2,$dot3,$dot4,$dotincome) ";
            $connection->createCommand($sql)->execute();
            $sql = 'insert HIGH_PRIORITY into ' . TGameGuessJewelTotal::getTableName() . "(roundid,turnid,box1in,box2in,box3in,box4in,status,ctime,endtime,resultid,usercount,income)
                                                                        value(1,1,0,0,0,0,0,{$ctime},0,0,0,0)";
            $connection->createCommand($sql)->execute();
            $transaction->commit();
        } catch (Exception $ex) {
            if (isset($transaction)) {
                $transaction->rollBack();
            }
            CUtil::writeLog(__FUNCTION__, 99, "Game Gewel init error, please set confirm config data:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
            throw new Exception("Game Gewel init error, please set confirm config data!");
        }
    }

    /**
     * 创建新轮局，并初始化数据
     * @param int $roundid 轮次
     * @param int $turnid 局次
     * @return array if ok then return ['r' => 0, 'rd' => 'OK'] 
     *      */
    private function createTurn($roundid, $turnid) {
        $start      = microtime(true);
        $connection = CGameActiveRecord::getDb();
        $sql        = "select * from " . TGuessJewelRound::getTableName() . " where roundid=1 AND turnid=1";
        $result     = $connection->createCommand($sql)->queryOne();

        list($box1chance, $box2chance, $box3chance, $box4chance) = array(floatval($result['box1chance']), floatval($result['box2chance']), floatval($result['box3chance']), floatval($result['box4chance']));
        list($mul1, $mul2, $mul3, $mul4) = array(intval($result['mul1']), intval($result['mul2']), intval($result['mul3']), intval($result['mul4']));
        list( $expire, $settleexpire, $nextturn) = array($result['expire'], $result['settleexpire'], $result['nextturn']);
        list($dot1, $dot2, $dot3, $dot4) = array(0, 0, 0, 0);
        $status      = TGuessJewelRound::STATUS_GAME_WAITING;
        $ctime       = time();
        $resultboxid = 0;
        $dotincome   = 0;
        unset($result);
        $transaction = $connection->beginTransaction();
        try {
            $sql = "insert HIGH_PRIORITY into " . TGuessJewelRound::getTableName() .
                    "(roundid,turnid,box1chance,box2chance,box3chance,box4chance,mul1,mul2,mul3,mul4,status,ctime,expire,resultboxid,settleexpire,nextturn,dot1,dot2,dot3,dot4,dotincome)
                   value($roundid,$turnid,$box1chance,$box2chance,$box3chance,$box4chance,$mul1,$mul2,$mul3,$mul4,$status,$ctime,$expire,$resultboxid,$settleexpire,$nextturn,$dot1,$dot2,$dot3,$dot4,$dotincome) ";
            $connection->createCommand($sql)->execute();
            $sql = "insert HIGH_PRIORITY into " . TGameGuessJewelTotal::getTableName() .
                    "(roundid,turnid,box1in,box2in,box3in,box4in,status,ctime,endtime,resultid,usercount,income)
                  value({$roundid},{$turnid},0,0,0,0,0,{$ctime},0,0,0,0)";
            $connection->createCommand($sql)->execute();
            $transaction->commit();
//            if ($roundid > 1 && $turnid == 1) {
//                $this->rebug($roundid - 1);
//            }
            return array('r' => 0, 'rd' => 'OK');
        } catch (Exception $ex) {
            if (isset($transaction)) {
                $transaction->rollBack();
            }
            CUtil::writeLog(__FUNCTION__, 99, "Create new Turn Error:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
            return array('r' => 99, 'rd' => '系统繁忙');
        }
    }

    public function getCommand() {
        $start    = microtime(true);
        $overtime = 0;
        $startmem = memory_get_usage();
        $gamename = self::GAME_NAME;
        $log_file = "/logs/game_guess_" . date("Ymd") . ".log";
        while (true) {
            $str              = '开始内存：' . memory_get_usage() . " 清理僵尸进程\n";
            file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
            system("ps -A -o stat,ppid,pid,cmd | grep -e '^[Zz]' | awk '{print $2}' | xargs kill -9");
            $step             = 1;
            $time             = time();
            $bgtime           = $time;
            $sql              = "select status,dotstart,minusers,dotstatus,income,outmax,maxloss from " . TGameConfig::tableName() . " WHERE trim(name)='{$gamename}'";
            $guessjewelconfig = TGameConfig::getDb()->createCommand($sql)->queryOne();

            $str = date('H:i:s') . " \t" . ($step++) . " 新一轮游戏准备 \n";
            file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
            if ($guessjewelconfig && $guessjewelconfig['status'] == 1) {
                $str = date('H:i:s') . " \t" . ($step++) . " 允许开始! \n";
                file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                try {
                    $sql            = "select * from " . TGuessJewelRound::getTableName() . " order by roundid desc,turnid desc limit 1";
                    $lastguessJewel = TGuessJewelRound::getDb()->createCommand($sql)->queryOne();

                    if ($lastguessJewel && ($lastguessJewel['roundid'] != 1 || $lastguessJewel['turnid'] != 1)) { //非首轮首局（首轮首局是）
                        $status = $lastguessJewel['status'];
                        if ($status == TGuessJewelRound::STATUS_GAME_OVER) {
                            $str = date('H:i:s') . " \t" . ($step++) . " 上一局已经结束，新一局环境未准备好，准备新一局环境中... \n";
                            file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                            list($nextroundid, $nextturnid) = $lastguessJewel['turnid'] >= TGuessJewelRound::MAXROUNDID ? array($lastguessJewel['roundid'] + 1, 1) : array($lastguessJewel['roundid'], $lastguessJewel['turnid'] + 1);
                            $r   = $this->createTurn($nextroundid, $nextturnid);
                            if (!$r || $r['r']) {
                                CUtil::writeLog(__FUNCTION__, 99, "新建新局环境失败！", microtime(true) - $start, 'error', __METHOD__);
                            }
                        } else {
                            $roundid = $lastguessJewel['roundid'];
                            $turnid  = $lastguessJewel['turnid'];
//准备开始 倒计时
                            $str     = date('H:i:s') . " \t" . ($step++) . " 新一局 roundid:{$roundid} turnid:{$turnid}\n";
                            file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
//判断当前状态：准备开始
                            $this->runStartExt($roundid, $turnid);

                            if ($status == TGuessJewelRound::STATUS_GAME_WAITING) {
                                $now      = time();
                                $nexttime = ($overtime) ? $lastguessJewel['nextturn'] - ($now - $overtime) : $lastguessJewel['nextturn'] - ($now - $time);
                                $str      = date('H:i:s') . " \t" . ($step++) . " 准备{$nexttime}s开始 \n";
                                file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                                if ($nexttime > 0) {
                                    sleep($nexttime);
                                }

                                $starttime = time();
                                $sql       = "update " . TGuessJewelRound::getTableName() . " set start={$starttime},status=" . TGuessJewelRound::STATUS_GUESSING . ' where roundid=' . $roundid . ' AND turnid=' . $turnid;
                                TGuessJewelRound::getDb()->createCommand($sql)->execute();
                                $status    = TGuessJewelRound::STATUS_GUESSING;
                            } else {
                                $starttime = $lastguessJewel['start'] ? $lastguessJewel['start'] : time();
                            }

                            $settletime = 0;
//判断当前状态：投注中
                            if ($status == TGuessJewelRound::STATUS_GUESSING) {
                                $expire = $lastguessJewel['expire'] - (time() - $starttime); //剩余休眠时间（允许投注时间）
                                $str    = date('H:i:s') . " \t" . ($step++) . " 允许投注时间： {$expire}s \n";
                                file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                                if ($expire > 0) {
                                    $left = $this->dotRun($roundid, $turnid, $expire);
                                    if ($left > 0) {
                                        sleep($left);
                                    }
                                }

                                //准备结算 先锁定规则
                                $str        = date('H:i:s') . " \t" . ($step++) . " 停止允许投注，准备结算 \n";
                                file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                                $settletime = time();
                                $sql        = "update " . TGuessJewelRound::getTableName() . " set settletime={$settletime},status=" . TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING . ' where roundid=' . $roundid . ' AND turnid=' . $turnid;
                                TGuessJewelRound::getDb()->createCommand($sql)->execute();

                                $str = date('H:i:s') . " \t" . ($step++) . " 锁定所有用户押注 \n";
                                file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                                //锁定投注（停止本局投注）
                                $sql = "update " . TGuessJewel::getTableName() . " set status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING . " where roundid={$roundid} AND turnid={$turnid}";
                                TGuessJewel::getDb()->createCommand($sql)->execute();
                                $this->beforeSettlement($roundid, $turnid);

                                $status = TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING;
                            }
//判断当前状态：结算中
                            if ($status == TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING) {
                                $pt        = time();
                                $str       = date('H:i:s') . " \t" . ($step++) . " 获取锁定时区块信息 \n";
                                file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                                
                                $blockinfo = $this->getHash(); //尝试三次获取区块信息
                                while (!$blockinfo || !isset($blockinfo['blockId']) || !$blockinfo['blockId']) {
                                    $str       = date('H:i:s') . " \t" . ($step) . " 再次尝试获取锁定时区块信息 \n";
                                    file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                                    $blockinfo = $this->getHash();
                                    if (time() - $bgtime > 120) {
                                        \app\modules\mineraward\models\TSendmail::sendWarningMailNow(["546427000@qq.com"], "error...", "获取区块信息1超时1分钟，请关注。。。。。。");
                                    }
                                }

                                if ($blockinfo['blockTime'] > $pt) {
                                    $blockinfo = $this->getHash($blockinfo['blockId'] - 1);
                                }
                                $blockid          = $blockinfo['blockId'];
                                $locked_block     = json_encode($blockinfo);
                                $sql              = "update " . TGuessJewelRound::getTableName() . " set locked_block=:locked_block WHERE roundid=:roundid AND turnid=:turnid";
                                $command          = TGuessJewelRound::getDb()->createCommand($sql);
                                $command->bindParam(':locked_block', $locked_block);
                                $command->bindParam(':roundid', $roundid);
                                $command->bindParam(':turnid', $turnid);
                                $command->execute();
                                //计算中奖结果（得到中奖盒子ID）
                                $settlement_block = [];
                                $blockhash        = null;
                                $str              = date('H:i:s') . " \t" . ($step++) . " 获取结算区（{$blockid}+1）块信息 \n";
                                file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                                while (true) {
                                    $blockinfo = $this->getHash($blockid + 1);
                                    if ($blockinfo && isset($blockinfo['blockHash'])) {
                                        $settlement_block = json_encode($blockinfo);
                                        $blockhash        = $blockinfo['blockHash'];
                                        $sql              = "update " . TGuessJewelRound::getTableName() . " set settlement_block=:settlement_block WHERE roundid=:roundid AND turnid=:turnid";
                                        $command          = TGuessJewelRound::getDb()->createCommand($sql);
                                        $command->bindParam(':settlement_block', $settlement_block);
                                        $command->bindParam(':roundid', $roundid);
                                        $command->bindParam(':turnid', $turnid);
                                        $command->execute();
                                        break;
                                    }
                                    if (time() - $bgtime > 120) {
                                        \app\modules\mineraward\models\TSendmail::sendWarningMailNow(["546427000@qq.com"], "error...", "获取区块信息超时1分钟，请关注。。。。。。");
                                    }
                                    $str = "have not get block info...sleep 1s \n";
                                    file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                                    sleep(1);
                                }


                                $resultboxid = $this->getResultId2($lastguessJewel, $blockhash);

                                $str = date('H:i:s') . " \t" . ($step++) . " 得到开奖结果{$resultboxid}\n";
                                file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);

                                $sql = "update " . TGuessJewelRound::getTableName() . " set resultboxid={$resultboxid} WHERE roundid={$roundid} AND turnid={$turnid}";
                                TGuessJewelRound::getDb()->createCommand($sql)->execute();

                                $deltat = 3 - (time() - $pt);
                                if ($deltat > 0) {
                                    sleep($deltat); //等待可能存在的押注失败延迟2秒
                                }
                                if (!$blockhash) {
                                    throw new Exception("get block info error");
                                }

                                $str = date('H:i:s') . " \t" . ($step++) . " 再试探锁定所有用户押注 \n";
                                file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                                //锁定投注（停止本局投注）
                                $sql = "update " . TGuessJewel::getTableName() . " set status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING . " where roundid={$roundid} AND turnid={$turnid}";
                                TGuessJewel::getDb()->createCommand($sql)->execute();

                                //结算
                                $sql     = "select box{$resultboxid},userid from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} AND dot=0 AND status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
                                $alluser = TGuessJewel::getDb()->createCommand($sql)->queryAll();

                                $str = date('H:i:s') . " \t" . ($step++) . " 等待对每个用户进行结算\n";
                                file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);

                                $sql        = "select sum(box{$resultboxid}) as sumbox from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} AND dot=0 AND status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
                                $allcost    = TGuessJewel::getDb()->createCommand($sql)->queryOne();
                                $targetcose = $allcost['sumbox'] * $lastguessJewel["mul{$resultboxid}"];

                                $sql          = "select  income  from " . TGameConfig::tableName() . " WHERE trim(name)='{$gamename}'";
                                $cg           = TGameConfig::getDb()->createCommand($sql)->queryOne();
                                $systemincome = $cg['income'];

                                //统计本局结果
                                $sql        = "select SUM(box1) as box1num,
                                    SUM(box2) as box2num,
                                    SUM(box3) as box3num,
                                    SUM(box4) as box4num,
                                    COUNT(userid) as usercount 
                                  from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} AND  status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
                                $boxall     = TGuessJewel::getDb()->createCommand($sql)->queryOne();
                                $willincome = $boxall ? floatval($boxall['box1num']) + floatval($boxall['box2num']) + floatval($boxall['box3num']) + floatval($boxall['box4num']) : 0;

                                $systemincome += $willincome;

                                $mul = $lastguessJewel["mul{$resultboxid}"];
                                if ($targetcose > 0 && $targetcose > ( $systemincome * 0.8)) {
                                    $mul = ($systemincome * 0.8) / $allcost['sumbox'];
                                }
                                $mul = round($mul, 4);

                                $sql = "update " . TGuessJewelRound::getTableName() . " set resultmul={$mul} WHERE roundid={$roundid} AND turnid={$turnid}";
                                TGuessJewelRound::getDb()->createCommand($sql)->execute();
//结算
                                //未中奖用户
                                $st  = TGuessJewel::STATUS_UNREAD_BY_USER;
                                $sql = "update " . TGuessJewel::getTableName() . " set status={$st} WHERE roundid={$roundid} AND turnid={$turnid}  and box{$resultboxid}<0.01;";
                                TGuessJewel::getDb()->createCommand($sql)->execute();

                                $stat = TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
                                $step++;
                                while (true) {
                                    $sql       = "select count(*) cnt from " . TGuessJewel::getTableName() . " where roundid=:roundid AND turnid=:turnid  AND box{$resultboxid}>0 AND status=:status;";
                                    $cmd       = TGuessJewel::getDb()->createCommand($sql);
                                    $cmd->bindParam(":roundid", $roundid);
                                    $cmd->bindParam(":turnid", $turnid);
                                    $cmd->bindParam(":status", $stat);
                                    $usercount = $cmd->queryOne();
                                    if (!$usercount || !$usercount['cnt']) {
                                        break;
                                    }
                                    if (time() - $bgtime > 120) {
                                        \app\modules\mineraward\models\TSendmail::sendWarningMailNow(["546427000@qq.com"], "warning", "结算超时1分钟，请关注。。。。。。");
                                    }
                                    $str = date('H:i:s') . " \t" . ($step) . "还有{$usercount['cnt']}用户未结算完...等待...";
                                    file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                                    usleep(500000);
                                }
                                // $this->actionSettlement($roundid, $turnid, json_encode($alluser), $resultboxid, $mul);

                                unset($alluser);

                                $this->afterSettlement($roundid, $turnid, $resultboxid);

                                //机器人虚拟结算数据
                                TGuessJewelDot::model()->dotSettlement($roundid, $turnid, $resultboxid, floatval($lastguessJewel['cost'] * $lastguessJewel["mul{$resultboxid}"]));

                                $str = date('H:i:s') . " \t" . ($step++) . " 对押注、奖励进行统计\n";
                                file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);

                                $st  = TGuessJewel::STATUS_GAME_OVER;
                                $sql = "update " . TGuessJewelDot::getTableName() . " set status={$st} WHERE roundid={$roundid} AND turnid={$turnid} AND dot>0";
                                TGuessJewelDot::getDb()->createCommand($sql)->execute();

                                //统计本局结果
                                $sql    = "select SUM(box1) as box1num,
                                    SUM(box2) as box2num,
                                    SUM(box3) as box3num,
                                    SUM(box4) as box4num,
                                    COUNT(userid) as usercount 
                                  from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
                                $boxsum = TGuessJewel::getDb()->createCommand($sql)->queryOne();

                                $sql       = "select SUM(box1) as box1num,SUM(box2) as box2num,SUM(box3) as box3num,SUM(box4) as box4num,COUNT(userid) as usercount
                                  from " . TGuessJewelDot::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
                                $dotboxsum = TGuessJewelDot::getDb()->createCommand($sql)->queryOne();

                                if ($boxsum && count($boxsum)) {
                                    list($box1, $box2, $box3, $box4) = $boxsum ? array(floatval($boxsum['box1num']), floatval($boxsum['box2num']), floatval($boxsum['box3num']), floatval($boxsum['box4num'])) : array(0, 0, 0, 0);
                                    list($dotbox1, $dotbox2, $dotbox3, $dotbox4, $dotincome, $dotcount) = $dotboxsum ? array(floatval($dotboxsum['box1num']), floatval($dotboxsum['box2num']), floatval($dotboxsum['box3num']), floatval($dotboxsum['box4num']), 0, floatval($dotboxsum['usercount'])) : array(0, 0, 0, 0, 0, 0);
                                    list($sumbox1, $sumbox2, $sumbox3, $sumbox4) = array($box1 + $dotbox1, $box2 + $dotbox2, $box3 + $dotbox3, $box4 + $dotbox4);
                                    //保存本局结果
                                    $sql = "update " . TGuessJewelRound::getTableName() . " set resultboxid={$resultboxid},box1={$sumbox1},box2={$sumbox2},box3={$sumbox3},box4={$sumbox4} WHERE roundid={$roundid} AND turnid={$turnid}";
                                    TGuessJewelRound::getDb()->createCommand($sql)->execute();

                                    $str = date('H:i:s') . " \t" . ($step++) . " 对机器人进行统计\n";
                                    file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);

                                    //保存本局结果
                                    $str = date('H:i:s') . " \t" . ($step++) . " 剔除机器人进行统计\n";
                                    file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                                    $sql = "update " . TGuessJewelRound::getTableName() . " set dot1={$dotbox1},dot2={$dotbox2},dot3={$dotbox3},dot4={$dotbox4},dotincome={$dotincome} WHERE roundid={$roundid} AND turnid={$turnid}";
                                    TGuessJewelRound::getDb()->createCommand($sql)->execute();

                                    $box1in    = $box1;
                                    $box2in    = $box2;
                                    $box3in    = $box3;
                                    $box4in    = $box4;
                                    $income    = $box1in + $box2in + $box3in + $box4in;
                                    $cost      = $boxsum["box{$resultboxid}num"] * $mul;
                                    $usercount = $boxsum['usercount'];
                                    $statusrd  = TGuessJewelRound::STATUS_GAME_OVER;
                                    $endtime   = time();
//获取头奖
                                    $sql       = "select MAX(box{$resultboxid}) max from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
                                    $max       = TGuessJewel::getDb()->createCommand($sql)->queryOne();
                                    $sql       = "select MAX(box{$resultboxid}) max from " . TGuessJewelDot::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
                                    $dotmax    = TGuessJewel::getDb()->createCommand($sql)->queryOne();

                                    $maxid = ($dotmax && $max) ? max(floatval($dotmax['max']), floatval($max['max'])) :
                                            ($max ? floatval($max['max']) : ($dotmax ? floatval($dotmax['max']) : 0));
                                    $maxid = $dotmax && ($maxid > floatval($dotmax['max'])) ? floatval($max['max']) : $maxid;
                                    unset($max);
                                    unset($dotmax);

                                    $sql       = "select userid,box{$resultboxid} box,dot from " . TGuessJewel::getTableName()
                                            . " where box{$resultboxid} ={$maxid}  AND roundid={$roundid} AND turnid={$turnid}";
                                    $topresult = TGuessJewel::getDb()->createCommand($sql)->queryAll();

                                    $sql          = "select userid,box{$resultboxid} box,dot from " . TGuessJewelDot::getTableName()
                                            . " where box{$resultboxid} ={$maxid}  AND roundid={$roundid} AND turnid={$turnid}";
                                    $topdotresult = TGuessJewelDot::getDb()->createCommand($sql)->queryAll();

                                    $top = strval(@json_encode($topresult && $topdotresult ? array_merge($topresult, $topdotresult) : ($topresult ? $topresult : ($topdotresult ? $topdotresult : ''))));

                                    unset($topresult);
                                    unset($topdotresult);
                                    $sql = "update " . TGameGuessJewelTotal::getTableName()
                                            . " set resultid={$resultboxid},box1in={$box1in},box2in={$box2in},box3in={$box3in},box4in={$box4in},income={$income},cost={$cost},usercount={$usercount},status={$statusrd},endtime={$endtime},toplist='{$top}' 
					    WHERE roundid={$roundid} AND turnid={$turnid}";
                                    TGameGuessJewelTotal::getDb()->createCommand($sql)->execute();

                                    try {
                                        $transaction = TGameConfig::getDb()->beginTransaction();

                                        $str = date('H:i:s') . " \t" . ($step++) . " 系统收支入账\n";
                                        file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);

                                        $sql              = "select status,dotstart,minusers,dotstatus,income,outmax,maxloss from " . TGameConfig::tableName() . " WHERE trim(name)='{$gamename}'";
                                        $guessjewelconfig = TGameConfig::getDb()->createCommand($sql)->queryOne();

                                        $sysincome = ($income - $cost);
                                        $outmax    = floatval($guessjewelconfig['outmax']);
                                        if ((floatval($guessjewelconfig['income']) + $sysincome) < floatval($guessjewelconfig['maxloss'])) {
                                            $outmax = 1;
                                        } elseif (floatval($guessjewelconfig['outmax']) && (floatval($guessjewelconfig['income']) + $sysincome) > floatval($guessjewelconfig['maxloss'])) {
                                            $outmax = 0;
                                        }
                                        $sql = "update " . TGameConfig::tableName() . " set outmax={$outmax},income=income+{$sysincome} WHERE trim(name)='{$gamename}'";
                                        TGameConfig::getDb()->createCommand($sql)->execute();
                                        $transaction->commit();
                                    } catch (Exception $ex) {
                                        if ($transaction) {
                                            $transaction->rollback();
                                        }
                                        $str = "在第{$roundid}轮第{$turnid}局系统盈亏核算，应收入{$sysincome}失败！缘由：" . json_encode($ex->getMessage()) . "\n";
                                        file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                                        CUtil::writeLog(__FUNCTION__, 0, "在第{$roundid}轮第{$turnid}局系统盈亏核算，应收入{$sysincome}失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
                                    }
                                    unset($transaction);
                                }
                                unset($boxsum);
                                unset($dotboxsum);
                            }

//结算已经结束，进入返奖、统计、准备下局环境过程
                            $str        = date('H:i:s') . " \t" . ($step++) . " 本轮统计\n";
                            //轮统计
                            $sql        = "select resultlist from " . TGuessJewelRoundTotal::getTableName() . "   WHERE roundid={$roundid}";
                            $roundtotal = TGuessJewelDot::getDb()->createCommand($sql)->queryOne();
                            try {
                                $resultlist = '';
                                if ($turnid > 1 && (!$roundtotal || ($roundtotal && strlen($roundtotal['resultlist']) < $turnid - 1))) {
                                    $str         = date('H:i:s') . " \t" . " resultlist error!\n";
                                    $sql         = "select resultboxid from " . TGuessJewelRound::getTableName() . " where roundid={$roundid} AND status=" . TGuessJewelRound::STATUS_GAME_OVER . " order by turnid asc";
                                    $resultarray = TGuessJewelRound::getDb()->createCommand($sql)->queryAll();
                                    if ($resultarray && count($resultarray)) {
                                        foreach ($resultarray as $i => $item) {
                                            $resultlist .= $item['resultboxid'];
                                        }
                                    }
                                    unset($resultarray);
                                } elseif ($turnid > 1 && $roundtotal) {
                                    $resultlist = ($roundtotal['resultlist']);
                                }
                                $resultlist  = $resultlist . strval($resultboxid);
                                $transaction = TGuessJewelRoundTotal::getDb()->beginTransaction();
                                if (!$roundtotal) {
                                    $sql = "insert into " . TGuessJewelRoundTotal::getTableName() . "(roundid,resultlist,turnid,box1,box2,box3,box4)value({$roundid},'{$resultlist}',{$turnid},{$box1},{$box2},{$box3},{$box4})";
                                } else {
                                    $sql = "update " . TGuessJewelRoundTotal::getTableName() . " set resultlist='{$resultlist}',turnid={$turnid},box1=box1+{$box1},box2=box2+{$box2},box3=box3+{$box3},box4=box4+{$box4} where roundid={$roundid}";
                                }
                                TGuessJewelDot::getDb()->createCommand($sql)->execute();
                                $transaction->commit();
                            } catch (Exception $ex) {
                                if ($transaction) {
                                    $transaction->rollback();
                                }
                                $str = "在第{$roundid}轮第{$turnid}局，系统进行本轮数据统计时发生错误！缘由：" . json_encode($ex->getMessage()) . "\n";
                                file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                                CUtil::writeLog(__FUNCTION__, 0, "在第{$roundid}轮第{$turnid}局，系统进行本轮数据统计时发生错误！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
                            }
                            unset($transaction);
                            unset($roundtotal);



                            $str  = date('H:i:s') . " \t" . ($step++) . " 准备下一局环境\n";
                            $time = time();
                            list($nextroundid, $nextturnid) = $turnid >= TGuessJewelRound::MAXROUNDID ? array($roundid + 1, 1) : array($roundid, $turnid + 1);
                            $this->createTurn($nextroundid, $nextturnid);

                            $sleepsettle = $lastguessJewel['settleexpire'] - (time() - ($settletime > 0 ? $settletime : $lastguessJewel['settletime']));
                            $str         = date('H:i:s') . " \t" . ($step++) . " 结算允许时间还剩{$sleepsettle}s\n";
                            if ($sleepsettle > 0) {
                                sleep($sleepsettle);
                            }
                            unset($sleepsettle);
                            try {
                                $str      = date('H:i:s') . " \t" . ($step++) . " 本局结束\n\n\n";
                                $overtime = time();
                                $status   = TGuessJewelRound::STATUS_GAME_OVER;
                                $sql      = "update " . TGuessJewelRound::getTableName() . " set status={$status},overtime={$overtime} WHERE roundid={$roundid} AND turnid={$turnid}";
                                TGuessJewelRound::getDb()->createCommand($sql)->execute();
                            } catch (Exception $ex) {
                                CUtil::writeLog(__FUNCTION__, 99, $ex->getMessage(), microtime(true) - $start, 'error', __METHOD__);
                                return ['r' => 99, 'rd' => '系统繁忙:' . $ex->getMessage()];
                            }

                            if ($roundid % 12 == 0 && $turnid == TGuessJewelRound::MAXROUNDID) {
                                //$this->resetIncome($roundid, $turnid);
                            }

                            $sql     = "select ctime from " . TGuessJewelRound::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
                            $timerow = TGuessJewelRound::getDb()->createCommand($sql)->queryOne();
                            $ctime   = ($timerow && $timerow['ctime']) ? $timerow['ctime'] : time();
                            $this->runEndExt($roundid, $turnid);
                            unset($timerow);
                        }
                    } elseif ($lastguessJewel) {
                        $str = date('H:i:s') . " \t准备新一局环境\n";
                        file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                        list($nextroundid, $nextturnid) = $lastguessJewel['turnid'] >= TGuessJewelRound::MAXROUNDID ?
                                array($lastguessJewel['roundid'] + 1, 1) :
                                array($lastguessJewel['roundid'], $lastguessJewel['turnid'] + 1);
                        $this->createTurn($nextroundid, $nextturnid);
                        unset($nextroundid);
                        unset($nextturnid);
                    } else {
                        $str = date('H:i:s') . " \t等待初始化环境\n";
                        file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                        $this->initGameGewel();
                        $str = date('H:i:s') . " \t初始化环境结束\n";
                        file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                    }
//新一轮退出脚本，再从定时任务重新启动
                    if ($lastguessJewel['roundid'] % 10 == 0 && $lastguessJewel['turnid'] == TGuessJewelRound::MAXROUNDID) {
                        break;
                    }
                    unset($sql);
                    unset($guessjewelconfig);
                    unset($lastguessJewel);
                } catch (Exception $ex) {
                    CUtil::writeLog(__FUNCTION__, 99, '游戏出现异常：' . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
                    $str = json_encode(['r' => 98, 'rd' => '游戏异常退出' . json_encode($ex->getMessage())]);
                    file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                    break;
                }
            } else {
                CUtil::writeLog(__FUNCTION__, 99, 'Game Gewel init error, please set confirm config data!', microtime(true) - $start, 'error', __METHOD__);
                $str = json_encode(['r' => 98, 'rd' => '游戏配置错误，或者未打开该游戏开关']);
                file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
                break;
            }
            $str = '运行后内存：' . memory_get_usage() . "\n";
            file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
            $str = '消耗内存：' . (memory_get_usage() - $startmem) . "\n";
            file_put_contents(Yii::getAlias("@runtime") . $log_file, $str, FILE_APPEND);
            //         CGameActiveRecord::getDb()->setActive(false);
        }
    }

    public function actionSettlement() {
        $time    = time();
        $pid     = getmypid();
        $logfile = "/logs/settlement_" . date("Ymd") . ".log";
        $console = system('ps -ef|grep php|grep -w jewel/settlement|wc -l');
        $count   = intval($console);
        if ($count > 10) {
            //最多100个任务同时进行,
            //为保证只有一个在执行，故$count>3时，直接返回
            return false;
        }
        //修改系统设置，将在程序运行结束后恢复
        //ini_set('memory_limit', '512M');
        //修改时区
        date_default_timezone_set('Asia/Shanghai');
        echo "\n[" . date("Y-m-d H:i:s") . "] Game:Guess Jewel Settlement PID：{$pid} begin\n";
        while (true) {
            $status  = TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
            $sql     = "update " . TGuessJewel::getTableName() . " set pid=:pid where status=:status and pid=0 limit 100";
            $cmd     = TGuessJewel::getDb()->createCommand($sql);
            $cmd->bindParam(":pid", $pid);
            $cmd->bindParam(":status", $status);
            $rd      = $cmd->execute();
            $sql     = "select roundid,turnid,userid,box1,box2,box3,box4 from " . TGuessJewel::getTableName() . " where status=:status and pid=:pid";
            $cmd     = TGuessJewel::getDb()->createCommand($sql);
            $cmd->bindParam(":status", $status);
            $cmd->bindParam(":pid", $pid);
            $alluser = $cmd->queryAll();

            $str = " pid:{$pid} settlement count:" . count($alluser) . "\n";
            file_put_contents(Yii::getAlias("@runtime") . $logfile, $str, FILE_APPEND);
            if ($alluser && count($alluser) > 0) {
                $crystalassetinstance = CrystalAsset::getInstance(CrystalAsset::OSS_CRYSTAL_GAME_JEWEL_GUESS);
                $cache                = Yii::$app->redisCache;
                foreach ($alluser as $i => $item) {
                    $roundid = $item['roundid'];
                    $turnid  = $item['turnid'];
                    $userid  = $item['userid'];
                    $key     = __FUNCTION__ . $roundid . "_" . $turnid;
                    $round   = $cache->get($key);
                    if (!$round) {
                        while (true) {
                            $sql   = "select resultmul,resultboxid from " . TGuessJewelRound::getTableName() . " WHERE roundid={$roundid} AND turnid={$turnid}";
                            $round = TGuessJewelRound::getDb()->createCommand($sql)->queryOne();
                            if ($round && isset($round['resultboxid']) && isset($round['resultmul'])) {
                                if ($round['resultboxid'] * $round['resultmul']) {
                                    $cache->set($key, json_encode($round), 10);
                                    break;
                                }
                            }
                            usleep(100000);
                            $str = "pid:{$pid}[{$roundid}-{$turnid}]...";
                            file_put_contents(Yii::getAlias("@runtime") . $logfile, $str, FILE_APPEND);
                        }
                    } else {
                        $round = json_decode($round, TRUE);
                        if (!$round) {
                            continue;
                        }
                    }
                    $resultboxid = $round['resultboxid'];
                    $mul         = $round['resultmul'];
                    $shared_id   = TGameUser::getSharedByUserId($item['userid']);
                    $cost        = floatval($item["box{$resultboxid}"]) * $mul * 0.97; //3%作为平台收益
                    $cost        = floor($cost * 1000) / 1000;
                    if ($cost > 0) {
                        $r = $crystalassetinstance->harvest($item['userid'], CrystalAsset::HAVEST_TYPE_GET, $cost);
                        if ($r['r'] == 0) {
                            TGameJewelFollow::saveFollow($roundid, $turnid, $item['userid'], $cost, TGameJewelFollow::TYPE_AWARD, isset($r['orderid']) ? $r['orderid'] : '');
                            try {
                                $st        = TGuessJewel::STATUS_UNREAD_BY_USER;
                                $updatesql = "update " . TGuessJewel::getTableName() . " set status={$st},income={$cost}  WHERE roundid={$roundid} AND turnid={$turnid} AND userid={$item['userid']};";
                                TGuessJewel::getDb()->createCommand($updatesql)->execute();
                                if ($shared_id) {//邀请人奖励
                                    $cost = floatval($item["box{$resultboxid}"]) * $mul * 0.002; //给予邀请人奖励，0.2%
                                    $cost = floor($cost * 1000) / 1000;
                                    $r    = $crystalassetinstance->harvest($shared_id, CrystalAsset::HAVEST_TYPE_GET, $cost);
                                    if ($r['r'] == 0) {
                                        TGameJewelFollow::saveFollow($roundid, $turnid, $shared_id, $cost, TGameJewelFollow::TYPE_AWARD_SHARED, isset($r['orderid']) ? $r['orderid'] : '', $item['userid']);
                                    }
                                }
                            } catch (Exception $ex) {
                                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
                                $r = $crystalassetinstance->harvest($item['userid'], CrystalAsset::HAVEST_TYPE_GET, $cost); //异常，入库失败，做回退处理
                                if ($r['r'] != 0) {
                                    $str = "\n pid:{$pid} 用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算失败,应返还{$cost}失败！缘由：" . json_encode($ex->getMessage()) . "\n";
                                    file_put_contents(Yii::getAlias("@runtime") . $logfile, $str, FILE_APPEND);
                                    CUtil::writeLog(__FUNCTION__, 0, "用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算失败,应返还{$cost}失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
                                } else {
                                    TGameJewelFollow::saveFollow($roundid, $turnid, $item['userid'], 0 - $cost, TGameJewelFollow::TYPE_AWARD_FAILED, isset($r['orderid']) ? $r['orderid'] : '');
                                }
                            }
                        } else {
                            $str = "\n pid:{$pid} 用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算{$cost}失败！缘由：" . json_encode($r) . "\n";
                            file_put_contents(Yii::getAlias("@runtime") . $logfile, $str, FILE_APPEND);
                            CUtil::writeLog(__FUNCTION__, 0, "用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算{$cost}失败！缘由：" . json_encode($r), 0, 'error', __METHOD__);
                        }
                    } else {
                        $st        = TGuessJewel::STATUS_UNREAD_BY_USER;
                        $updatesql = "update " . TGuessJewel::getTableName() . " set status={$st} WHERE roundid={$roundid} AND turnid={$turnid} AND userid={$item['userid']}";
                        TGuessJewel::getDb()->createCommand($updatesql)->execute();
                    }
                }
                unset($crystalassetinstance);
            }
            $endtime = time();
            if ($endtime - $time > 60 * 60) {
                break;
            }
            $str = "pid:{$pid}sleep 2s....\n";
            file_put_contents(Yii::getAlias("@runtime") . $logfile, $str, FILE_APPEND);
            sleep(2);
        }

        $str = "\n[" . date("Y-m-d H:i:s") . "] Game:Guess Jewel Settlement PID：{$pid}end\n\n";
        file_put_contents(Yii::getAlias("@runtime") . $logfile, $str, FILE_APPEND);
    }

    /**
     * 获取开奖结果1-4
     * @param array $lastguessJewel
     * @return int result box id
     */
    private function getResultId(array $lastguessJewel) {
        $gamename = self::GAME_NAME;
        $roundid  = $lastguessJewel['roundid'];
        $turnid   = $lastguessJewel['turnid'];
        if (!$lastguessJewel['resultboxid']) {
            $rand = mt_rand(0, 1000000) / 1000000;
            if ($rand <= $lastguessJewel['box1chance']) {
                $resultboxid = 1;
            } elseif ($rand <= ($lastguessJewel['box1chance'] + $lastguessJewel['box2chance'])) {
                $resultboxid = 2;
            } elseif ($rand <= ($lastguessJewel['box1chance'] + $lastguessJewel['box2chance'] + $lastguessJewel['box3chance'])) {
                $resultboxid = 3;
            } elseif ($rand <= ($lastguessJewel['box1chance'] + $lastguessJewel['box2chance'] + $lastguessJewel['box3chance'] + $lastguessJewel['box4chance'])) {
                $resultboxid = 4;
            }
        } else {
            $resultboxid = intval($lastguessJewel['resultboxid']);
        }

        //以下做风控措施
        $sql              = "select status,dotstart,minusers,dotstatus,income,outmax,maxloss from " . TGameConfig::tableName() . " WHERE trim(name)='{$gamename}'";
        $guessjewelconfig = TGameConfig::getDb()->createCommand($sql)->queryOne();

        $sql       = "select SUM(box1) AS box1num,"
                . "SUM(box2)  AS box2num ,"
                . "SUM(box3) AS box3num,"
                . "SUM(box4) AS box4num "
                . "from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} AND dot=0 AND status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
        $sum       = TGuessJewel::getDb()->createCommand($sql)->queryOne();
        $usercost  = ($sum["box1num"] + $sum["box2num"] + $sum["box3num"] + $sum["box4num"]);
        $cost1     = ($sum["box1num"] * $lastguessJewel["mul1"]); //
        $cost2     = ($sum["box2num"] * $lastguessJewel["mul2"]); //
        $cost3     = ($sum["box3num"] * $lastguessJewel["mul3"]); //
        $cost4     = ($sum["box4num"] * $lastguessJewel["mul4"]); //
        $syscost   = ($sum["box{$resultboxid}num"] * $lastguessJewel["mul{$resultboxid}"]); //获得奖励
        $sysincome = floatval($guessjewelconfig['income']);
        $maxlost   = floatval($guessjewelconfig['maxloss']);
        if ($sysincome <= $maxlost) {
            TGameConfig::sendWarning("警告：系统收入为{$sysincome},最大允许亏损额为{$maxlost}", "Game Guess Jewel Warning!");
        }
        if (!!floatval($guessjewelconfig['outmax']) || ($sysincome + $usercost - $syscost) < $maxlost) {
            $costarray   = array('1' => $cost1, '2' => $cost2, '3' => $cost3, '4' => $cost4);
            unset($costarray[$resultboxid]);
            $resultboxid = array_rand($costarray);
            $syscost     = ($sum["box{$resultboxid}num"] * $lastguessJewel["mul{$resultboxid}"]); //获得奖励
            if (($sysincome + $usercost - $syscost) < $maxlost) {
                unset($costarray[$resultboxid]);
                $resultboxid = array_rand($costarray);
                $syscost     = ($sum["box{$resultboxid}num"] * $lastguessJewel["mul{$resultboxid}"]); //获得奖励
                if (($sysincome + $usercost - $syscost) < $maxlost) {
                    unset($costarray[$resultboxid]);
                    $resultboxid = array_rand($costarray);
                    $syscost     = ($sum["box{$resultboxid}num"] * $lastguessJewel["mul{$resultboxid}"]); //获得奖励
                    if (($sysincome + $usercost - $syscost) < $maxlost) {
                        $costarray = array('1' => $cost1, '2' => $cost2, '3' => $cost3, '4' => $cost4);
                        $max       = array_search(max($costarray), $costarray);
                        unset($costarray[$max]);
                        $max       = max($costarray);
                        if ($max > $usercost) {
                            $max = array_search(max($costarray), $costarray);
                            unset($costarray[$max]);
                        }
                        $resultboxid = array_rand($costarray);
                    }
                }
            }
            unset($costarray);
        }

        unset($sum);
        return $resultboxid;
    }

    /**
     * 获取Block number Hash info
     * @param type $blockNum
     * @return boolean
     */
    private function getHash($blockNum = false) {
        $ret = CrystalAsset::getInstance(CrystalAsset::OSS_CRYSTAL_GAME_JEWEL_GUESS)->getBlock($blockNum);
        if ($ret) {
            if (isset($ret['headBlockNum'])) {
                $time = strtotime($ret['timestamp']) + 8 * 60 * 60;
                return ['blockId' => $ret['headBlockNum'], 'blockHash' => $ret['headBlockId'], 'blockTime' => $time];
            }
        }
        return false;
    }

    /**
     * 获取开奖结果1-4
     * @param array $lastguessJewel
     * @return int result box id
     */
    private function getResultId2(array $lastguessJewel, $blockhash) {
        if (!$lastguessJewel['resultboxid']) {
            $crc16 = \app\models\CUtil::genCRC($blockhash);
            $rand  = $crc16 / 65536;
            if ($rand <= $lastguessJewel['box1chance']) {
                $resultboxid = 1;
            } elseif ($rand <= ($lastguessJewel['box1chance'] + $lastguessJewel['box2chance'])) {
                $resultboxid = 2;
            } elseif ($rand <= ($lastguessJewel['box1chance'] + $lastguessJewel['box2chance'] + $lastguessJewel['box3chance'])) {
                $resultboxid = 3;
            } elseif ($rand <= ($lastguessJewel['box1chance'] + $lastguessJewel['box2chance'] + $lastguessJewel['box3chance'] + $lastguessJewel['box4chance'])) {
                $resultboxid = 4;
            }
        } else {
            $resultboxid = intval($lastguessJewel['resultboxid']);
        }
        return $resultboxid;
    }

    /**
     * 重置系统盈亏值
     * @param int $roundid 轮次
     * @param int $turnid 局次
     */
    private function resetIncome($roundid, $turnid) {
        $gamename         = self::GAME_NAME;
        $sql              = "select income,hisincome,maxloss,resetincome from " . TGameConfig::tableName() . " WHERE trim(name)='{$gamename}'";
        $command          = TGameConfig::getDb()->createCommand($sql);
        $guessjewelconfig = $command->queryOne();
//原设计：如果当前盈利大于maxloss+3*daystepincome，则将maxloss调整到当前盈利-5000000；意思就是系统盈利1500RMB以上时，将系统允许下限提升到当前盈利-500RMB的位置；保证系统吃足利润，又有一定亏损空间；
//现设计：直接重置
        $resetincome      = isset($guessjewelconfig['resetincome']) ? floatvalv($guessjewelconfig['resetincome']) : 5000000;
        $hisincome        = floatval($guessjewelconfig['income'] ? ($guessjewelconfig['hisincome'] + $guessjewelconfig['income'] - $resetincome) : $guessjewelconfig['hisincome']);

        if ($guessjewelconfig && floatval($guessjewelconfig['income']) > $resetincome) {
            $transaction = TGameConfig::getDb()->beginTransaction();
            try {
                $sql = "update " . TGameConfig::tableName() . " set income={$resetincome},hisincome={$hisincome} WHERE trim(name)='{$gamename}'";
                TGameConfig::getDb()->createCommand($sql)->execute();
                $transaction->commit();
            } catch (Exception $ex) {
                if ($transaction) {
                    $transaction->rollback();
                }
                $str = "在第{$roundid}轮第{$turnid}局系统重设盈亏警戒线失败！缘由：" . json_encode($ex->getMessage()) . "\n";
                file_put_contents(Yii::getAlias("@runtime") . "/logs/resetIncome.log", $str, FILE_APPEND);
                CUtil::writeLog(__FUNCTION__, 0, "在第{$roundid}轮第{$turnid}局系统重设盈亏警戒线失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
            }
        }
    }

    /**
     * 填入机器人，机器人只增加活跃度，不参与活动结算等与业务相关内容
     * @param int $roundid 轮次
     * @param int $turnid 局次
     * @param int $expire 超时时间
     * @return int 剩余时间
     * @throws Exception 填入机器人异常
     */
    private function dotRun($roundid, $turnid, $expire) {
        $startmic = microtime(true);
        try {
            $start    = time();
            $gamename = self::GAME_NAME;
            $sql      = "select dot,dotstart,minusers,dotstatus from " . TGameConfig::tableName() . " WHERE trim(name)='{$gamename}'";
            $config   = TGameConfig::getDb()->createCommand($sql)->queryOne();

            if (!$config || (!$config['dotstatus'] || $config['dot'] < 1)) {
                return $expire - (time() - $start);
            }
            list($dots, $dotstart, $usercountmin) = array(intval($config['dot']), intval($config['dotstart']), intval($config['minusers']));

            $sql   = "select roundid,turnid from " . TGuessJewelRound::getTableName() . " WHERE status=" . TGuessJewelRound::STATUS_GAME_OVER . " order by ctime desc limit 1";
            $last  = TGuessJewelRound::getDb()->createCommand($sql)->queryOne();
            $count = 1;
            if ($last) {
                $sql    = "select count(userid) num from " . TGuessJewel::getTableName() . " where roundid={$last['roundid']} AND turnid={$last['turnid']} AND dot=0";
                $result = TGuessJewel::getDb()->createCommand($sql)->queryOne();
                $count  = $result ? ($result['num'] > 0 ? $result['num'] : 1) : 1;
                unset($result);
                unset($last);
            }
            $dtime = ($count < $usercountmin) ? 3000 : 3000 / ($count / $usercountmin);
            if ((time() - $start + $dotstart + 1) < $expire) {
                $dotbegin  = $dotstart * 1000;
                $sleeptime = mt_rand($dotbegin, $dotbegin + 1000);
                $str       = "准备{$sleeptime}ms载入机器人\n";
                usleep($sleeptime * 1000);
            }
            $times = $expire; //设置最高添加机器人次数
            for ($t = 0; $t < $times; $t++) {
                $each = mt_rand(0, $dots + ($count / $usercountmin));
                $now  = time();
                if ($now - $start >= $expire - 1) {
                    return $expire - ($now - $start);
                }
                $sleeptime = mt_rand(500, ($dtime < 550 ? 550 : $dtime)); //$dtime <= 1 ? 1 : rand(1, $dtime);
                $str       = " 第{$t}次准备{$each}个机器人，准备休眠" . ($sleeptime) . "ms后开始投注\n";
                usleep($sleeptime * 1000);

                $sql      = "select userid from " . TGameDots::tableName() . " order by rand() LIMIT {$each}";
                $randuser = TGameDots::getDb()->createCommand($sql)->queryAll();

                if ($each > 0 && $randuser && count($randuser) > 0) {
                    foreach ($randuser as $i => $user) {
                        $now = time();
                        if ($now - $start >= $expire - 1) {
                            return $expire - ($now - $start);
                        }
                        $userid    = $user['userid'];
                        $sql       = "select status from " . TGuessJewelDot::getTableName() . " where userid={$userid} AND roundid={$roundid} AND turnid={$turnid}";
                        $comresult = TGuessJewelDot::getDb()->createCommand($sql)->queryOne();
                        if (!!$comresult && $comresult['status'] == TGuessJewelRound::STATUS_GUESSING) {
                            $id     = mt_rand(1, 4);
                            $sql    = "update " . TGuessJewelDot::getTableName() . " set box{$id}=box{$id}+1,dot=1 where roundid={$roundid} AND turnid={$turnid} AND userid={$userid} AND box{$id}<" . TGuessJewel::MAX_CLICK;
                            $result = TGuessJewelDot::getDb()->createCommand($sql)->execute();
                            if (!$result) {
                                CUtil::writeLog(__FUNCTION__, 99, "Game Gewel Dot update error:{$sql}", microtime(true) - $startmic, 'error', __METHOD__);
                                $str = "Game Gewel Dot insert error:{$sql}";
                                file_put_contents(Yii::getAlias("@runtime") . "/logs/dotrun.log", $str, FILE_APPEND);
                            }
                        } elseif (!$comresult) {
                            list($box[1], $box[2], $box[3], $box[4]) = array(mt_rand(0, 2), mt_rand(0, 2), mt_rand(0, 2), mt_rand(0, 2));
                            $status = TGuessJewelDot::STATUS_GUESSING;
                            $time   = time();
                            $exp    = $expire - ($time - $start);
                            $sql    = "insert into  " . TGuessJewelDot::getTableName() . "(roundid, turnid, userid, box1, box2, box3, box4, status, ctime, expire,dot)
                                value({$roundid},{$turnid},{$userid},{$box[1]},{$box[2]},{$box[3]},{$box[4]},{$status},{$time},0,1)";
                            $result = TGuessJewelDot::getDb()->createCommand($sql)->execute();
                            if (!$result) {
                                CUtil::writeLog(__FUNCTION__, 99, "Game Gewel Dot insert error:{$sql}", microtime(true) - $startmic, 'error', __METHOD__);
                                $str = "Game Gewel Dot insert error:{$sql}";
                                file_put_contents(Yii::getAlias("@runtime") . "/logs/dotrun.log", $str, FILE_APPEND);
                            }
                        }
                        unset($comresult);
                    }
                }
                unset($randuser);
            }
            unset($config);
            return $expire - (time() - $start);
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 99, 'Game Gewel Dot error:' . json_encode($ex->getMessage()), microtime(true) - $startmic, 'error', __METHOD__);
            throw new Exception("Game Gewel Dot error:" . json_encode($ex->getMessage()));
        }
    }

    /**
     * 检查本轮是否有结算失败，如有失败，则再次结算；
     * @param int $roundid
     * @return null
     */
//    private function rebug($roundid) {
//        if (!$roundid || $roundid < 1) {
//            return;
//        }
//        $gamename = self::GAME_NAME;
//        $step     = 1;
//        $sql      = "select roundid,turnid,box1,box2,box3,box4,userid from " . TGuessJewel::getTableName()
//                . " where roundid={$roundid} AND dot=0 AND status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
//        $alluser  = TGuessJewel::getDb()->createCommand($sql)->queryAll();
//
//        $str = date('H:i:s') . " \t" . ($step++) . " 对每个用户进行结算\n";
//        file_put_contents(Yii::getAlias("@runtime") . "/logs/rebug.log", $str, FILE_APPEND);
//        if ($alluser && count($alluser) > 0) {
//            $crystalassetinstance = CrystalAsset::getInstance(CrystalAsset::OSS_CRYSTAL_GAME_JEWEL_GUESS, CrystalAsset::OSS_CRYSTAL_PAY_CRYSTAL);
//            foreach ($alluser as $i => $item) {
//                $roundid = $item['roundid'];
//                $turnid  = $item['turnid'];
//                $sql     = "select resultboxid,mul1,mul2,mul3,mul4,resultmul from " . TGuessJewelRound::getTableName() . " WHERE roundid={$roundid} and turnid={$turnid}";
//                $last    = TGuessJewelRound::getDb()->createCommand($sql)->queryOne();
//                $cost    = $item["box{$last['resultboxid']}"] * $last["resultmul"] * 0.97; //获得奖励
//                $cost    = floor($cost * 1000) / 1000;
//                if ($cost > 0) {
//                    //$r = $crystalassetinstance->harvest($item['userid'], $cost, CrystalAsset::GAME_GUESS_GEWEL_AWARD, GANDROID_ID); 
//                    $r = $crystalassetinstance->harvest($item['userid'], CrystalAsset::HAVEST_TYPE_GET, $cost);
//                    if ($r['r'] == 0) {
//                        TGameJewelFollow::saveFollow($roundid, $turnid, $item['userid'], $cost, TGameJewelFollow::TYPE_AWARD, isset($r['orderid']) ? $r['orderid'] : '');
//                        try {
//                            $transaction = TGameConfig::getDb()->beginTransaction();
//                            try {
//                                $sql = "update " . TGameConfig::tableName() . " set income=income-{$cost} WHERE trim(name)='{$gamename}'";
//                                TGameConfig::getDb()->createCommand($sql)->execute();
//                                $transaction->commit();
//                            } catch (Exception $ex) {
//                                if (isset($transaction)) {
//                                    $transaction->rollback();
//                                }
//                                $str = "在第{$roundid}轮第{$turnid}局系统盈亏核算，应支出{$cost}失败！缘由：" . json_encode($ex->getMessage()) . "\n";
//                                file_put_contents(Yii::getAlias("@runtime") . "/logs/rebug.log", $str, FILE_APPEND);
//                                CUtil::writeLog(__FUNCTION__, 0, "用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算失败,应返还{$cost}水晶失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
//                            }
//
//                            $st  = TGuessJewel::STATUS_UNREAD_BY_USER;
//                            $sql = "update " . TGuessJewel::getTableName() . " set status={$st},income={$cost} WHERE roundid={$roundid} AND turnid={$turnid} AND userid={$item['userid']}";
//                            TGuessJewel::getDb()->createCommand($sql)->execute();
//                            $str = date('H:i:s') . " \t8 对{$item['userid']}奖励{$cost}\n";
//                            file_put_contents(Yii::getAlias("@runtime") . "/logs/rebug.log", $str, FILE_APPEND);
//                        } catch (Exception $ex) {
//                            CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
//                            //$r = $crystalassetinstance->harvest($item['userid'], 0 - $cost, CrystalAsset::GAME_GUESS_GEWEL_BACK, GANDROID_ID);
//                            $r = $crystalassetinstance->harvest($item['userid'], CrystalAsset::HAVEST_TYPE_GET, 0 - $cost);
//                            if ($r['r'] != 0) {
//                                $str = "用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算失败,应返还{$cost}水晶失败！缘由：" . json_encode($ex->getMessage()) . "\n";
//                                file_put_contents(Yii::getAlias("@runtime") . "/logs/rebug.log", $str, FILE_APPEND);
//                                CUtil::writeLog(__FUNCTION__, 0, "用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算失败,应返还{$cost}水晶失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
//                            } else {
//                                TGameJewelFollow::saveFollow($roundid, $turnid, $item['userid'], 0 - $cost, TGameJewelFollow::TYPE_AWARD_FAILED, isset($r['orderid']) ? $r['orderid'] : '');
//                            }
//                        }
//                    } else {
//                        $str = "用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算{$cost}水晶失败！缘由：" . json_encode($r) . "\n";
//                        file_put_contents(Yii::getAlias("@runtime") . "/logs/rebug.log", $str, FILE_APPEND);
//                        CUtil::writeLog(__FUNCTION__, 0, "用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算{$cost}水晶失败！缘由：" . json_encode($r), 0, 'error', __METHOD__);
//                    }
//                } else {
//                    $st  = TGuessJewel::STATUS_UNREAD_BY_USER;
//                    $sql = "update " . TGuessJewel::getTableName() . " set status={$st} WHERE roundid={$roundid} AND turnid={$turnid} AND userid={$item['userid']}";
//                    TGuessJewel::getDb()->createCommand($sql)->execute();
//                }
//
//                $box1in = $item['box1'];
//                $box2in = $item['box2'];
//                $box3in = $item['box3'];
//                $box4in = $item['box4'];
//                $income = $box1in + $box2in + $box3in + $box4in;
//                $sql    = "update " . TGameGuessJewelTotal::getTableName() . " set box1in=box1in+{$box1in},box2in=box2in+{$box2in},box3in=box3in+{$box3in},box4in=box4in+{$box4in},income=income+{$income},cost=cost+{$cost},usercount=usercount+1
//                                      WHERE roundid={$roundid} AND turnid={$turnid}";
//                TGameGuessJewelTotal::getDb()->createCommand($sql)->execute();
//                unset($last);
//            }
//            unset($crystalassetinstance);
//        }
//        unset($alluser);
//    }

    private function runStartExt($roundid, $turnid) {

        return true;
    }

    private function beforeSettlement($roundid, $turnid) {
        //PC版数据更新
        try {
            if (class_exists('TGuessJewelPC')) {
                TGuessJewelPC::model()->ready4Balance($roundid, $turnid);
            }
            if (class_exists('TGuessJewelPCXL')) {
                TGuessJewelPCXL::model()->ready4Balance($roundid, $turnid);
            }
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, "beforeSettlement异常！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
        }
    }

    private function afterSettlement($roundid, $turnid, $resultboxid) {
        //PC版数据结算
        try {
            if (class_exists('TGuessJewel')) {
                TGuessJewel::model()->extfunc($roundid, $turnid, $resultboxid);
            }
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, "afterSettlement异常！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
        }
    }

    private function runEndExt($roundid, $turnid) {
        try {
            if (class_exists('TGuessJewelTopAward')) {
                $topawardmodel = TGuessJewelTopAward::model();
                $topawardmodel->setToplist();
                unset($topawardmodel);
            }
            if (class_exists('TGuessJewelXL9TopAward')) {
                $xl9topawardmodel = TGuessJewelXL9TopAward::model();
                $xl9topawardmodel->setToplist();
                unset($xl9topawardmodel);
            }
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'runEndExt Exception:' . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
        }
        return true;
    }

//    private function sendWarning($msg, $title) {
//        $start = microtime(true);
//        try {
//            $addr_array[] = array('mail' => 'yanjun@xunlei.com', 'name' => 'Steven');
//            $addr_array[] = array('mail' => 'gaoyi@xunlei.com', 'name' => '高义');
//            $addr_array[] = array('mail' => 'lujing@xunlei.com', 'name' => '鲁静');
//            CUtil::sendMail($addr_array, $title, $msg);
//            unset($addr_array);
//        } catch (Exception $exc) {
//            CUtil::writeLog(__FUNCTION__, 0, 'Email Exception:' . json_encode($exc->getMessage()), microtime(TRUE) - $start, 'error', __METHOD__);
//        }
//    }
}
