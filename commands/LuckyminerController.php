<?php

/**
 * Created by PhpStorm.
 * User: Steven
 * Date: 2015/12/22
 * Time: 14:36
 */

namespace app\commands;

use app\models\CUtil;
use yii\console\Controller;
use Yii;
use app\modules\luckyminer\components\CGameActiveRecord;
use app\modules\luckyminer\models\TGameConfig;
use app\modules\luckyminer\models\TGuessJewelRound;
use app\modules\luckyminer\models\TGameGuessJewelTotal;
use app\modules\luckyminer\models\TGuessJewel;
use app\modules\luckyminer\models\TGuessJewelDot;
use app\modules\luckyminer\models\TGuessJewelRoundTotal;
use app\modules\luckyminer\models\CrystalAsset;

class LuckyminerController extends Controller {

    const GAME_NAME = 'luckyminer';

    /**
     * 是否为win环境
     * @return type
     */
    public function isWin() {
        return strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? TRUE : FALSE;
    }

    /**
     * 打印日志
     * @param type $str
     * @param type $filename
     */
    public function log($str, $filename = false) {
        $log_file = $filename ? $filename : Yii::getAlias("@runtime") . "/logs/game_guess_" . date("Ymd") . ".log";
        if ($this->isWin()) {
            echo $str;
        } else {
            file_put_contents($log_file, $str, FILE_APPEND);
        }
    }

    /**
     * 获取Block number Hash info
     * @param type $blockNum
     * @return boolean
     */
    private function getHash($blockNum = false) {
        $ret = CrystalAsset::getInstance(CrystalAsset::OSS_CRYSTAL_GAME_JEWEL_GUESS)->getBlock($blockNum);
        if ($ret && isset($ret['headBlockNum'])) {
            $time = strtotime($ret['timestamp']) + 8 * 60 * 60;
            return ['blockId' => $ret['headBlockNum'], 'blockHash' => $ret['headBlockId'], 'blockTime' => $time];
        }
        return false;
    }

    /**
     * 获取最新block id
     * @return boolean
     */
    private function getBlockId() {
        $bid = false;
        for ($i = 0; $i < 10; $i++) {
            $ret = \app\modules\luckyminer\models\CrystalAsset::getInstance(CrystalAsset::OSS_CRYSTAL_GAME_JEWEL_GUESS)->getBlock();

            if ($ret && isset($ret['headBlockNum'])) {
                return $ret['headBlockNum'];
            }
        }
        return $bid;
    }

    /**
     * 休眠等待到指定区块
     * @param type $bidend
     * @return boolean
     */
    public function waitBlock($bidend) {
        $nid  = $this->getBlockId();
        $left = $nid - $bidend;
        $this->log(date('H:i:s') . " \t开始休息等待{$left}区块 \n");
        while (true) {
            if ($nid >= $bidend) {
                $this->log(date('H:i:s') . " \t等待结束 \n");
                return true;
            }
            $this->log("。$nid。");
            sleep(1);
            $nid = $this->getBlockId();
        }
    }

    public function actionRun() {
        $console = system('ps -ef|grep php|grep -w luckyminer/run | wc -l');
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
        echo "\n[" . date("Y-m-d H:i:s") . "] Game:Lucky Miner begin\n";
        $this->getCommand();
        echo "\n[" . date("Y-m-d H:i:s") . "] Game:Lucky Miner end\n\n";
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
                throw new Exception("Game Lucky Miner error, please set config data!");
            }
            $status      = TGuessJewelRound::STATUS_GAME_OVER;
            $resultboxid = 1;
            list($box1chance, $box2chance, $box3chance, $box4chance) = array(floatval($config['box1chance']), floatval($config['box2chance']), floatval($config['box3chance']), floatval($config['box4chance']));
            list($mul1, $mul2, $mul3, $mul4) = array(intval($config['mul1']), intval($config['mul2']), intval($config['mul3']), intval($config['mul4']));
            list($expire_block_no, $settle_block_no, $nextround_block_no) = array($config['expire'], $config['settleexpire'], $config['nextturn']);
            $ctime       = time();
            $start_block = 0;
            $settle_time = 0;
            $endtime     = 0;
            $sql         = "insert HIGH_PRIORITY into " . TGuessJewelRound::getTableName() .
                    "(roundid,turnid,box1chance,box2chance,box3chance,box4chance,mul1,mul2,mul3,mul4,status,ctime,start_block,expire_block_no,settle_block_no,settle_time,endtime,resultboxid,nextround_block_no)
                value(1,1,:box1chance,:box2chance,:box3chance,:box4chance,:mul1,:mul2,:mul3,:mul4,:status,:ctime,:start_block,:expire_block_no,:settle_block_no,:settle_time,:endtime,:resultboxid,:nextround_block_no) ";
            $cmd         = $connection->createCommand($sql);
            $cmd->bindParam(":box1chance", $box1chance);
            $cmd->bindParam(":box2chance", $box2chance);
            $cmd->bindParam(":box3chance", $box3chance);
            $cmd->bindParam(":box4chance", $box4chance);
            $cmd->bindParam(":mul1", $mul1);
            $cmd->bindParam(":mul2", $mul2);
            $cmd->bindParam(":mul3", $mul3);
            $cmd->bindParam(":mul4", $mul4);
            $cmd->bindParam(":status", $status);
            $cmd->bindParam(":ctime", $ctime);
            $cmd->bindParam(":start_block", $start_block);
            $cmd->bindParam(":expire_block_no", $expire_block_no);
            $cmd->bindParam(":settle_block_no", $settle_block_no);
            $cmd->bindParam(":settle_time", $settle_time);
            $cmd->bindParam(":endtime", $endtime);
            $cmd->bindParam(":resultboxid", $resultboxid);
            $cmd->bindParam(":nextround_block_no", $nextround_block_no);
            $cmd->execute();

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
        $result     = $this->getRoundConfig(1, 1);

        list($box1chance, $box2chance, $box3chance, $box4chance) = array(floatval($result['box1chance']), floatval($result['box2chance']), floatval($result['box3chance']), floatval($result['box4chance']));
        list($mul1, $mul2, $mul3, $mul4) = array(intval($result['mul1']), intval($result['mul2']), intval($result['mul3']), intval($result['mul4']));
        list($expire_block_no, $settle_block_no, $nextround_block_no) = array($result['expire_block_no'], $result['settle_block_no'], $result['nextround_block_no']);
        unset($result);

        $ctime       = time();
        $status      = TGuessJewelRound::STATUS_GAME_WAITING;
        $resultboxid = 0;
        $start_block = 0;
        $endtime     = 0;
        $settle_time = 0;
        $transaction = $connection->beginTransaction();
        try {
            $sql = "insert HIGH_PRIORITY into " . TGuessJewelRound::getTableName() .
                    "(roundid,turnid,box1chance,box2chance,box3chance,box4chance,mul1,mul2,mul3,mul4,status,ctime,start_block,expire_block_no,settle_block_no,settle_time,endtime,resultboxid,nextround_block_no)
                value(1,1,:box1chance,:box2chance,:box3chance,:box4chance,:mul1,:mul2,:mul3,:mul4,:status,:ctime,:start_block,:expire_block_no,:settle_block_no,:settle_time,:endtime,:resultboxid,:nextround_block_no) ";
            $cmd = $connection->createCommand($sql);
            $cmd->bindParam(":box1chance", $box1chance);
            $cmd->bindParam(":box2chance", $box2chance);
            $cmd->bindParam(":box3chance", $box3chance);
            $cmd->bindParam(":box4chance", $box4chance);
            $cmd->bindParam(":mul1", $mul1);
            $cmd->bindParam(":mul2", $mul2);
            $cmd->bindParam(":mul3", $mul3);
            $cmd->bindParam(":mul4", $mul4);
            $cmd->bindParam(":status", $status);
            $cmd->bindParam(":ctime", $ctime);
            $cmd->bindParam(":start_block", $start_block);
            $cmd->bindParam(":expire_block_no", $expire_block_no);
            $cmd->bindParam(":settle_block_no", $settle_block_no);
            $cmd->bindParam(":settle_time", $settle_time);
            $cmd->bindParam(":endtime", $endtime);
            $cmd->bindParam(":resultboxid", $resultboxid);
            $cmd->bindParam(":nextround_block_no", $nextround_block_no);
            $cmd->execute();

            $sql = "insert HIGH_PRIORITY into " . TGameGuessJewelTotal::getTableName() .
                    "(roundid,turnid,box1in,box2in,box3in,box4in,status,ctime,endtime,resultid,usercount,income)
                  value({$roundid},{$turnid},0,0,0,0,0,{$ctime},0,0,0,0)";
            $connection->createCommand($sql)->execute();
            $transaction->commit();
            return array('r' => 0, 'rd' => 'OK');
        } catch (Exception $ex) {
            if (isset($transaction)) {
                $transaction->rollBack();
            }
            CUtil::writeLog(__FUNCTION__, 99, "Create new Turn Error:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
            return array('r' => 99, 'rd' => '系统繁忙');
        }
    }

    public function getConfig() {
        $gamename = self::GAME_NAME;
        $sql      = "select status,income,outmax,maxloss from " . TGameConfig::tableName() . " WHERE trim(name)='{$gamename}'";
        return TGameConfig::getDb()->createCommand($sql)->queryOne();
    }

    public function getRoundConfig($roundid, $turnid) {
        $sql             = "select * from " . TGuessJewelRound::getTableName() . " where roundid={$roundid} and turnid={$turnid}";
        $lastRoundConfig = TGuessJewelRound::getDb()->createCommand($sql)->queryOne();
        return $lastRoundConfig;
    }

    public function getLastRoundConfig() {
        $sql             = "select * from " . TGuessJewelRound::getTableName() . " order by roundid desc,turnid desc limit 1";
        $lastRoundConfig = TGuessJewelRound::getDb()->createCommand($sql)->queryOne();
        return $lastRoundConfig;
    }

    public function gameOver($lastRoundConfig) {
        list($nextroundid, $nextturnid) = $lastRoundConfig['turnid'] >= TGuessJewelRound::MAXROUNDID ? array($lastRoundConfig['roundid'] + 1, 1) : array($lastRoundConfig['roundid'], $lastRoundConfig['turnid'] + 1);
        $r = $this->createTurn($nextroundid, $nextturnid);
        if (!$r || $r['r']) {
            CUtil::writeLog(__FUNCTION__, 99, "新建新局环境失败！", microtime(true) - $start, 'error', __METHOD__);
        }
    }

    public function gameWaiting($lastRoundConfig, &$step) {
        $bid         = $this->getBlockId();
        $this->log(date('H:i:s') . " \t" . ($step++) . " 准备2个区块时间\n");
        $this->waitBlock($bid + 2);
        $start_block = $this->getBlockId();
        $this->log(date('H:i:s') . " \t" . ($step++) . " 准备{$start_block}区块开始 \n");

        $roundid = $lastRoundConfig['roundid'];
        $turnid  = $lastRoundConfig['turnid'];

        $sql = "update " . TGuessJewelRound::getTableName()
                . " set start_block={$start_block},status=" . TGuessJewelRound::STATUS_GUESSING . ' where roundid=' . $roundid . ' AND turnid=' . $turnid;
        TGuessJewelRound::getDb()->createCommand($sql)->execute();
    }

    public function getCommand() {
        $start    = microtime(true);
        $overtime = 0;
        $startmem = memory_get_usage();
        $gamename = self::GAME_NAME;
        $log_file = "/logs/game_guess_" . date("Ymd") . ".log";
        while (true) {
            $this->log('开始内存：' . memory_get_usage() . " 清理僵尸进程\n");
            !$this->isWin() && system("ps -A -o stat,ppid,pid,cmd | grep -e '^[Zz]' | awk '{print $2}' | xargs kill -9");

            $step             = 1;
            $time             = $this->getBlockId();
            $bgtime           = $time;
            $guessjewelconfig = $this->getConfig();
            $this->log(date('H:i:s') . " \t" . ($step++) . " 新一轮游戏准备 \n");

            if ($guessjewelconfig && $guessjewelconfig['status'] == 1) {
                $this->log(date('H:i:s') . " \t" . ($step++) . " 允许开始! \n");
                try {
                    $lastguessJewel = $this->getLastRound();
                    $status         = $lastguessJewel['status'];
                    $roundid        = $lastguessJewel['roundid'];
                    $turnid         = $lastguessJewel['turnid'];

                    if ($lastguessJewel['roundid'] != 1 || $lastguessJewel['turnid'] != 1) { //非首轮首局（首轮首局是）
                        if ($status == TGuessJewelRound::STATUS_GAME_OVER) {
                            $this->log(date('H:i:s') . " \t" . ($step++) . " 上一局已经结束，新一局环境未准备好，准备新一局环境中... \n");
                            $this->gameOver($lastguessJewel);
                        } else {
                            if ($lastguessJewel['status'] == TGuessJewelRound::STATUS_GAME_WAITING) {
                                //准备开始 倒计时
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 新一局 roundid:{$roundid} turnid:{$turnid}\n");
//判断当前状态：准备开始
                                $this->runStartExt($roundid, $turnid);
                                $this->gameWaiting($lastguessJewel, $step);
                                $lastguessJewel = $this->getLastRound();
                            }

                            if ($lastguessJewel['status'] == TGuessJewelRound::STATUS_GUESSING) {
//判断当前状态：投注中
                                $start_block = $lastguessJewel['start_block'];
                                $this->waitBlock($start_block + $lastguessJewel['expire_block_no']);

                                //准备结算 先锁定规则
                                $str = date('H:i:s') . " \t" . ($step++) . " 停止允许投注，准备结算 \n";
                                $this->log($str);

                                $sql = "update " . TGuessJewelRound::getTableName()
                                        . " set status=" . TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING
                                        . ' where roundid=' . $roundid . ' AND turnid=' . $turnid . " and status=" . TGuessJewelRound::STATUS_GUESSING;
                                TGuessJewelRound::getDb()->createCommand($sql)->execute();

                                $str = date('H:i:s') . " \t" . ($step++) . " 锁定所有用户押注 \n";
                                $this->log($str);
                                $sql = "update " . TGuessJewel::getTableName()
                                        . " set status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING . " where roundid={$roundid} AND turnid={$turnid} and status=" . TGuessJewel::STATUS_GUESSING;
                                TGuessJewel::getDb()->createCommand($sql)->execute();

                                $this->beforeSettlement($roundid, $turnid); //结算前其他任务

                                $status = TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING;

                                $blockinfo   = $this->getHash($start_block + $lastguessJewel['expire_block_no'] + 1);
                                $blockhash   = $blockinfo['blockHash'];
                                $resultboxid = $this->getResultId2($lastguessJewel, $blockhash);

                                $settlement_block = json_encode($blockinfo);

                                $sql            = "update " . TGuessJewelRound::getTableName()
                                        . " set settlement_block=:settlement_block,resultboxid=:resultboxid WHERE roundid=:roundid AND turnid=:turnid";
                                $command        = TGuessJewelRound::getDb()->createCommand($sql);
                                $command->bindParam(':settlement_block', $settlement_block);
                                $command->bindParam(':resultboxid', $resultboxid);
                                $command->bindParam(':roundid', $roundid);
                                $command->bindParam(':turnid', $turnid);
                                $command->execute();
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 得到开奖结果{$resultboxid}\n");
                                $lastguessJewel = $this->getLastRound();
                            }

//判断当前状态：投注中
                            if ($lastguessJewel['status'] == TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING) {
                                $start_block     = $lastguessJewel['start_block'];
                                $bgtime          = time();
                                $settle_block_id = $start_block + $lastguessJewel['expire_block_no'] + $lastguessJewel['settle_block_no'];
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 等待获取开始结算区块{$settle_block_id}信息 \n");
                                $this->waitBlock($settle_block_id);

                                if (time() - $bgtime > 30) {
                                    \app\modules\mineraward\models\TSendmail::sendWarningMailNow(["546427000@qq.com"], "error...", "获取区块信息1超时1分钟，请关注。。。。。。");
                                }

                                $this->log(date('H:i:s') . " \t" . ($step++) . " 再试探锁定所有用户押注 \n");
                                //锁定投注（停止本局投注）
                                $sql = "update " . TGuessJewel::getTableName()
                                        . " set status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING . " where roundid={$roundid} AND turnid={$turnid} and status=" . TGuessJewel::STATUS_GUESSING;
                                TGuessJewel::getDb()->createCommand($sql)->execute();

                                //结算
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 统计本局返奖倍数上限\n");

                                $sql        = "select sum(box{$resultboxid}) as sumbox from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} AND dot=0 AND status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
                                $allcost    = TGuessJewel::getDb()->createCommand($sql)->queryOne();
                                $targetcose = $allcost['sumbox'] * $lastguessJewel["mul{$resultboxid}"]; //返奖总额

                                $sql          = "select  income  from " . TGameConfig::tableName() . " WHERE trim(name)='{$gamename}'";
                                $cg           = TGameConfig::getDb()->createCommand($sql)->queryOne();
                                $systemincome = $cg['income']; //奖池额度
                                //统计本局结果汇总
                                $sql          = "select SUM(box1) as box1num, SUM(box2) as box2num, SUM(box3) as box3num, SUM(box4) as box4num, COUNT(userid) as usercount 
                                  from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} AND  status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
                                $boxall       = TGuessJewel::getDb()->createCommand($sql)->queryOne();

                                $willincome = $boxall ? floatval($boxall['box1num']) + floatval($boxall['box2num']) + floatval($boxall['box3num']) + floatval($boxall['box4num']) : 0;

                                $systemincome += $willincome; //奖池总额

                                $mul = $lastguessJewel["mul{$resultboxid}"]; //设定返奖倍数
                                if ($targetcose > 0 && $targetcose > ( $systemincome * 0.8)) {//返奖达到80%上限
                                    $mul = ($systemincome * 0.8) / $allcost['sumbox']; //调整返奖倍数
                                }
                                $mul = round($mul, 4);
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 设定返奖倍数{$mul}\n");

                                $sql = "update " . TGuessJewelRound::getTableName() . " set resultmul={$mul} WHERE roundid={$roundid} AND turnid={$turnid}";
                                TGuessJewelRound::getDb()->createCommand($sql)->execute();
//结算
                                //更新未中奖用户状态
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 更新未中奖用户状态\n");
                                $st  = TGuessJewel::STATUS_UNREAD_BY_USER;
                                $sql = "update " . TGuessJewel::getTableName()
                                        . " set status={$st} WHERE roundid={$roundid} AND turnid={$turnid} and status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING . "  and box{$resultboxid}<0.01;";
                                TGuessJewel::getDb()->createCommand($sql)->execute();

                                $stat = TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
                                $step++;
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 等待结算....\n");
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
                                    $this->log(date('H:i:s') . " \t" . ($step) . "还有{$usercount['cnt']}用户未结算完...等待...\n");
                                    usleep(500000);
                                }

                                $this->log(date('H:i:s') . " \t" . ($step++) . " 结算完成....\n");

                                $this->afterSettlement($roundid, $turnid, $resultboxid); //结算完后其他任务

                                $this->log(date('H:i:s') . " \t" . ($step++) . " 对押注、奖励进行统计\n");

                                $endsettlement_time = time();
                                $status             = TGuessJewelRound::STATUS_GAME_SETTLEMENTED;
                                $sql                = "update " . TGuessJewelRound::getTableName()
                                        . " set status={$status},settle_time={$endsettlement_time} WHERE roundid={$roundid} AND turnid={$turnid} and status=" . TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING;
                                TGuessJewelRound::getDb()->createCommand($sql)->execute();

                                $lastguessJewel = $this->getLastRound();
/////////////////////////////////////////////////////////////////////////////////
                            }

                            if ($lastguessJewel['status'] == TGuessJewelRound::STATUS_GAME_SETTLEMENTED) {
                                //统计本局结果
                                $sql    = "select SUM(box1) as box1num,SUM(box2) as box2num,SUM(box3) as box3num,SUM(box4) as box4num,
                                    COUNT(userid) as usercount  from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
                                $boxsum = TGuessJewel::getDb()->createCommand($sql)->queryOne();

                                list($box1in, $box2in, $box3in, $box4in) = $boxsum && count($boxsum) ? [floatval($boxsum['box1num']), floatval($boxsum['box2num']), floatval($boxsum['box3num']), floatval($boxsum['box4num'])] : [0, 0, 0, 0];
                                if ($boxsum && count($boxsum)) {
                                    //保存本局结果
                                    $sql = "update " . TGuessJewelRound::getTableName() . " set box1={$box1in},box2={$box2in},box3={$box3in},box4={$box4in}"
                                            . " WHERE roundid={$roundid} AND turnid={$turnid}";
                                    TGuessJewelRound::getDb()->createCommand($sql)->execute();

                                    $income    = $box1in + $box2in + $box3in + $box4in;
                                    $cost      = $boxsum["box{$resultboxid}num"] * $lastguessJewel['resultmul'];
                                    $usercount = $boxsum['usercount'];
                                    $statusrd  = TGuessJewelRound::STATUS_GAME_OVER;
                                    $endtime   = time();
//获取头奖
                                    $sql       = "select MAX(box{$resultboxid}) max from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
                                    $max       = TGuessJewel::getDb()->createCommand($sql)->queryOne();

                                    $maxid = floatval($max['max']);
                                    unset($max);

                                    $sql       = "select userid,box{$resultboxid} box,dot from " . TGuessJewel::getTableName()
                                            . " where box{$resultboxid} ={$maxid}  AND roundid={$roundid} AND turnid={$turnid}";
                                    $topresult = TGuessJewel::getDb()->createCommand($sql)->queryAll();
                                    $topresult = $topresult && count($topresult) ? $topresult : [];
                                    $top       = strval(@json_encode($topresult));
                                    unset($topresult);

                                    $sql = "update " . TGameGuessJewelTotal::getTableName()
                                            . " set resultid={$resultboxid},box1in={$box1in},box2in={$box2in},box3in={$box3in},box4in={$box4in},"
                                            . "income={$income},cost={$cost},usercount={$usercount},status={$statusrd},endtime={$endtime},toplist='{$top}' 
					    WHERE roundid={$roundid} AND turnid={$turnid}";
                                    TGameGuessJewelTotal::getDb()->createCommand($sql)->execute();

                                    try {
                                        $this->log(date('H:i:s') . " \t" . ($step++) . " 系统收支入账\n");
                                        $transaction = TGameConfig::getDb()->beginTransaction();

                                        $sql              = "select status,minusers,income,outmax,maxloss from " . TGameConfig::tableName() . " WHERE trim(name)='{$gamename}'";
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
                                        $this->log("在第{$roundid}轮第{$turnid}局系统盈亏核算，应收入{$sysincome}失败！缘由：" . json_encode($ex->getMessage()) . "\n");
                                        CUtil::writeLog(__FUNCTION__, 0, "在第{$roundid}轮第{$turnid}局系统盈亏核算，应收入{$sysincome}失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
                                    }
                                    unset($transaction);
                                }
                                unset($boxsum);

                                //结算已经结束，进入返奖、统计、准备下局环境过程
                                $str        = date('H:i:s') . " \t" . ($step++) . " 本轮统计\n";
                                //轮统计
                                $sql        = "select resultlist from " . TGuessJewelRoundTotal::getTableName() . "   WHERE roundid={$roundid}";
                                $roundtotal = TGuessJewelRoundTotal::getDb()->createCommand($sql)->queryOne();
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
                                        $sql = "insert into " . TGuessJewelRoundTotal::getTableName() . "(roundid,resultlist,turnid,box1,box2,box3,box4)value({$roundid},'{$resultlist}',{$turnid},{$box1in},{$box2in},{$box3in},{$box4in})";
                                    } else {
                                        $sql = "update " . TGuessJewelRoundTotal::getTableName() . " set resultlist='{$resultlist}',turnid={$turnid},box1=box1+{$box1in},box2=box2+{$box2in},box3=box3+{$box3in},box4=box4+{$box4in} where roundid={$roundid}";
                                    }
                                    TGuessJewelDot::getDb()->createCommand($sql)->execute();
                                    $transaction->commit();
                                } catch (Exception $ex) {
                                    if ($transaction) {
                                        $transaction->rollback();
                                    }
                                    $str = "在第{$roundid}轮第{$turnid}局，系统进行本轮数据统计时发生错误！缘由：" . json_encode($ex->getMessage()) . "\n";
                                    $this->log($str);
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

                                $sql     = "select ctime from " . TGuessJewelRound::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
                                $timerow = TGuessJewelRound::getDb()->createCommand($sql)->queryOne();
                                $ctime   = ($timerow && $timerow['ctime']) ? $timerow['ctime'] : time();
                                $this->runEndExt($roundid, $turnid);
                                unset($timerow);
                            }
                        }
                    } elseif ($lastguessJewel) {
                        $str = date('H:i:s') . " \t准备新一局环境\n";
                        $this->log($str);
                        list($nextroundid, $nextturnid) = $lastguessJewel['turnid'] >= TGuessJewelRound::MAXROUNDID ?
                                array($lastguessJewel['roundid'] + 1, 1) :
                                array($lastguessJewel['roundid'], $lastguessJewel['turnid'] + 1);
                        $this->createTurn($nextroundid, $nextturnid);
                        unset($nextroundid);
                        unset($nextturnid);
                    } else {
                        $str = date('H:i:s') . " \t等待初始化环境\n";
                        $this->log($str);
                        $this->initGameGewel();
                        $str = date('H:i:s') . " \t初始化环境结束\n";
                        $this->log($str);
                    }
//新一轮退出脚本，再从定时任务重新启动
                    if ($lastguessJewel['roundid'] % 20 == 0 && $lastguessJewel['turnid'] == TGuessJewelRound::MAXROUNDID) {
                        break;
                    }
                    unset($sql);
                    unset($guessjewelconfig);
                    unset($lastguessJewel);
                } catch (Exception $ex) {
                    CUtil::writeLog(__FUNCTION__, 99, '游戏出现异常：' . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
                    $str = json_encode(['r' => 98, 'rd' => '游戏异常退出' . json_encode($ex->getMessage())]);
                    $this->log($str);
                    break;
                }
            } else {
                CUtil::writeLog(__FUNCTION__, 99, 'Game Gewel init error, please set confirm config data!', microtime(true) - $start, 'error', __METHOD__);
                $str = date('H:i:s') . " \t" . ($step++) . "游戏配置错误，或者未打开该游戏开关";
                $this->log($str);
                break;
            }
            $str = '运行后内存：' . memory_get_usage() . "\n";
            $this->log($str);
            $str = '消耗内存：' . (memory_get_usage() - $startmem) . "\n";
            $this->log($str);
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
            $this->log($str);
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
                                    $this->log($str);
                                    CUtil::writeLog(__FUNCTION__, 0, "用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算失败,应返还{$cost}失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
                                } else {
                                    TGameJewelFollow::saveFollow($roundid, $turnid, $item['userid'], 0 - $cost, TGameJewelFollow::TYPE_AWARD_FAILED, isset($r['orderid']) ? $r['orderid'] : '');
                                }
                            }
                        } else {
                            $str = "\n pid:{$pid} 用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算{$cost}失败！缘由：" . json_encode($r) . "\n";
                            $this->log($str);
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
            $this->log($str);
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
                $this->log($str, Yii::getAlias("@runtime") . "/logs/resetIncome.log");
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
                                $this->log("Game Gewel Dot insert error:{$sql}", Yii::getAlias("@runtime") . "/logs/dotrun.log");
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
                                $this->log("Game Gewel Dot insert error:{$sql}", Yii::getAlias("@runtime") . "/logs/dotrun.log");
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

}
