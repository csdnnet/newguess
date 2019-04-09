<?php

/**
 * Created by PhpStorm.
 * User: Steven
 * Date: 2015/12/22
 * Time: 14:36
 */

namespace app\commands;

use Yii;
use app\models\CUtil;
use yii\console\Controller;
use yii\base\Exception;
use app\modules\luckyminer\models\TGameConfig;
use app\modules\luckyminer\models\TGuessJewelRound;
use app\modules\luckyminer\models\TGameGuessJewelTotal;
use app\modules\luckyminer\models\TGuessJewel;
use app\modules\luckyminer\models\TGameJewelFollow;
use app\modules\luckyminer\models\TGuessJewelRoundTotal;
use app\modules\luckyminer\models\CrystalAsset;
use app\modules\luckyminer\models\TGameUser;
use app\modules\luckyminer\models\TGameIncome;
use app\models\EOSBlockService;
use app\modules\luckyminer\models\TSendmail;
use app\modules\luckyminer\models\LotteryList;
use app\modules\luckyminer\models\PlatformApi;

class LuckyminerController extends Controller {

    const GAME_NAME = TGuessJewelRound::GAME_NAME;

    private $eosservice = null;

    public function __construct($id, $module, $config = []) {
        $this->eosservice = new EOSBlockService();
        return parent::__construct($id, $module, $config);
    }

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
        $log_file = $filename ? $filename : "/data/logs/" . self::GAME_NAME . "_" . date("Ymd") . ".log";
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
    private function getHash($blockNum) {
        return $this->eosservice->getBlockInfo($blockNum);
    }

    /**
     * 获取最新block id
     * @return boolean
     */
    public function getBlockId() {
        return $this->eosservice->getFreshBlockId();
    }

    /**
     * 休眠等待到指定区块
     * @param type $bidend
     * @return boolean
     */
    public function waitBlock($bidend) {
        $nid  = $this->getBlockId();
        $left = $bidend - $nid;
        $this->log(date('H:i:s') . " \t waitBlock 开始休息等待{$left}区块 \n");
        while (true) {
            $this->log(".{$nid}.");
            if ($nid >= $bidend) {
                $this->log(date('H:i:s') . " \t等待结束 \n");
                return true;
            }
            usleep(300000);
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
        TGuessJewelRound::initEnv();
    }

    /**
     * 创建新轮局，并初始化数据
     * @param int $roundid 轮次
     * @param int $turnid 局次
     * @return array if ok then return ['r' => 0, 'rd' => 'OK'] 
     *      */
    private function createTurn($roundid, $turnid) {
        return TGuessJewelRound::createTurn($roundid, $turnid);
    }

    private function getConfig() {
        return TGameConfig::getConfig();
    }

    private function getRoundConfig($roundid, $turnid) {
        return TGuessJewelRound::getRound($roundid, $turnid);
    }

    private function getLastRoundConfig() {
        return TGuessJewelRound::getLastRound(true);
    }

    public function createNextRound($roundid, $turnid) {
        $start     = microtime(TRUE);
        $new_round = $turnid >= TGuessJewelRound::MAXROUNDID;
        list($nextroundid, $nextturnid) = $new_round ? [$roundid + 1, 1] : [$roundid, $turnid + 1];
        $r         = $this->createTurn($nextroundid, $nextturnid);
        if (!$r || $r['r']) {
            CUtil::writeLog(__FUNCTION__, 99, "新建新局环境失败！", microtime(true) - $start, 'error', __METHOD__);
        }
    }

    public function gameStart($roundid, $turnid, &$step) {
        $start_block = $this->getBlockId();
        $this->log(date('H:i:s') . " \t" . ($step++) . " 准备{$start_block}区块开始 \n");

        $status  = TGuessJewelRound::STATUS_GUESSING;
        $sql     = "update " . TGuessJewelRound::getTableName()
                . " set start_block=:start_block,status=:status where roundid=:roundid AND turnid=:turnid";
        $command = TGuessJewelRound::getDb()->createCommand($sql);
        $command->bindParam(":start_block", $start_block);
        $command->bindParam(":status", $status);
        $command->bindParam(":roundid", $roundid);
        $command->bindParam(":turnid", $turnid);
        $command->execute();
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
                    $lastguessJewel = $this->getLastRoundConfig();
                    if ($lastguessJewel && ( $lastguessJewel['roundid'] != 1 || $lastguessJewel['turnid'] != 1)) { //非首轮首局（首轮首局是）
                        if ($lastguessJewel['status'] == TGuessJewelRound::STATUS_GAME_OVER) {
                            $this->log(date('H:i:s') . " \t" . ($step++) . " 上一局已经结束，新一局环境未准备好，准备新一局环境中... \n");
                            $this->gameOver($lastguessJewel);
                        } else {
                            if ($lastguessJewel['status'] == TGuessJewelRound::STATUS_GAME_WAITING) {
                                $roundid        = $lastguessJewel['roundid'];
                                $turnid         = $lastguessJewel['turnid'];
                                //准备开始 倒计时
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 新一局 roundid:{$roundid} turnid:{$turnid}\n");
//判断当前状态：准备开始
                                $this->runStartExt($roundid, $turnid);
                                $this->gameWaiting($lastguessJewel, $step);
                                $lastguessJewel = $this->getLastRoundConfig();
                            }

                            if ($lastguessJewel['status'] == TGuessJewelRound::STATUS_GUESSING) {
//判断当前状态：投注中
                                $roundid     = $lastguessJewel['roundid'];
                                $turnid      = $lastguessJewel['turnid'];
                                $start_block = $lastguessJewel['start_block'];
                                $nbid        = $this->getBlockId();
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 允许投注倒计" . ( ($start_block + $lastguessJewel['expire_block_no']) - $nbid) . "个区块\n");
                                $this->waitBlock($start_block + $lastguessJewel['expire_block_no']);

                                //准备结算 先锁定规则
                                $str = date('H:i:s') . " \t" . ($step++) . " 停止允许投注，准备结算 \n";
                                $this->log($str);

                                $sql = "update " . TGuessJewelRound::getTableName()
                                        . " set status=" . TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING
                                        . " where roundid={$roundid} AND turnid={$turnid} and status=" . TGuessJewelRound::STATUS_GUESSING;
                                TGuessJewelRound::getDb()->createCommand($sql)->execute();

                                $str = date('H:i:s') . " \t" . ($step++) . " 锁定所有用户押注 \n";
                                $this->log($str);
                                $sql = "update " . TGuessJewel::getTableName()
                                        . " set status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING . " where roundid={$roundid} AND turnid={$turnid} and status=" . TGuessJewel::STATUS_GUESSING;
                                TGuessJewel::getDb()->createCommand($sql)->execute();


                                $lastguessJewel = $this->getLastRoundConfig();
                            }

//判断当前状态：投注中
                            if ($lastguessJewel['status'] == TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING) {
                                $roundid = $lastguessJewel['roundid'];
                                $turnid  = $lastguessJewel['turnid'];

                                $this->beforeSettlement($roundid, $turnid); //结算前其他任务
                                $status      = TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING;
                                $start_block = $lastguessJewel['start_block'];

                                $opbid     = $start_block + $lastguessJewel['expire_block_no'] + TGuessJewelRound::DEALTA_SELETEMENT_BLOCK_NUM;
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 获取开奖区块{$opbid}信息\n");
                                $this->waitBlock($opbid);
                                $blockinfo = $this->getHash($opbid);
                                if (!$blockinfo || !$blockinfo['blockHash']) {
                                    $this->log(date('H:i:s') . " \t" . ($step++) . " 获取开奖区块{$opbid}信息失败！\n");
                                    TSendmail::sendWarningMailNow(["546427000@qq.com"], "error...", "获取开奖区块{$opbid}信息失败，请关注。。。。。。");
                                    break;
                                }
                                $blockhash   = $blockinfo['blockHash'];
                                $resultboxid = $this->getResultId2($lastguessJewel, $blockhash);

                                $settlement_block = json_encode($blockinfo);
                                if (!$settlement_block) {
                                    $this->log(date('H:i:s') . " \t" . ($step++) . " 获取开奖区块{$opbid}信息失败！\n");
                                    TSendmail::sendWarningMailNow(["546427000@qq.com"], "error...", "获取开奖区块{$opbid}信息失败，请关注。。。。。。");
                                    break;
                                }
                                $sql     = "update " . TGuessJewelRound::getTableName()
                                        . " set settlement_block=:settlement_block,resultboxid=:resultboxid WHERE roundid=:roundid AND turnid=:turnid";
                                $command = TGuessJewelRound::getDb()->createCommand($sql);
                                $command->bindParam(':settlement_block', $settlement_block);
                                $command->bindParam(':resultboxid', $resultboxid);
                                $command->bindParam(':roundid', $roundid);
                                $command->bindParam(':turnid', $turnid);
                                $command->execute();
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 得到开奖结果{$resultboxid}\n");

                                $lastguessJewel = $this->getLastRoundConfig();

                                $resultboxid = $lastguessJewel['resultboxid'];

                                $this->log(date('H:i:s') . " \t" . ($step++) . " 再试探锁定所有用户押注 \n");
                                //锁定投注（停止本局投注）
                                $sql = "update " . TGuessJewel::getTableName()
                                        . " set status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING . " where roundid={$roundid} AND turnid={$turnid} and status=" . TGuessJewel::STATUS_GUESSING;
                                TGuessJewel::getDb()->createCommand($sql)->execute();

                                //结算
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 统计本局返奖倍数上限\n");

                                $sql       = "select crypto,sum(box{$resultboxid}) as sumbox from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid}   group by crypto";
                                $allcost   = TGuessJewel::getDb()->createCommand($sql)->queryAll();
                                $resultmul = [];

                                $support_list = TGuessJewel::supportCryptoList();
                                if ($support_list) {
                                    foreach ($support_list as $crypto) {
                                        $resultmul[$crypto] = $lastguessJewel["mul{$resultboxid}"];
                                    }
                                }

                                foreach ($allcost as $value) {
                                    $crypto       = $value['crypto'];
                                    $sumbox       = $value['sumbox'];
                                    $targetcose   = $sumbox * $lastguessJewel["mul{$resultboxid}"]; //返奖总额
                                    $in           = TGameIncome::getIncome($crypto);
                                    $systemincome = $in && isset($in['income']) ? $in['income'] : 0;

                                    //统计本局结果汇总
                                    $sql    = "select SUM(box1) as box1num, SUM(box2) as box2num, SUM(box3) as box3num, SUM(box4) as box4num, COUNT(userid) as usercount 
                                  from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} AND crypto='{$crypto}'";
                                    $boxall = TGuessJewel::getDb()->createCommand($sql)->queryOne();

                                    $willincome = $boxall ? floatval($boxall['box1num']) + floatval($boxall['box2num']) + floatval($boxall['box3num']) + floatval($boxall['box4num']) : 0;

                                    $systemincome += $willincome; //奖池总额

                                    $mul = $lastguessJewel["mul{$resultboxid}"]; //设定返奖倍数
                                    if ($targetcose > 0 && $targetcose > ( $systemincome * 0.8)) {//返奖达到80%上限
                                        $mul = ($systemincome * 0.8) / $targetcose; //调整返奖倍数
                                    }
                                    $mul                = round($mul, 4);
                                    $this->log(date('H:i:s') . " \t" . ($step++) . " 设定{$crypto}返奖倍数{$mul}\n");
                                    $resultmul[$crypto] = $mul;
                                }
                                $resultmullist = json_encode($resultmul);
                                $sql           = "update " . TGuessJewelRound::getTableName() . " set resultmul=:resultmul WHERE roundid={$roundid} AND turnid={$turnid}";
                                $command       = TGuessJewelRound::getDb()->createCommand($sql);
                                $command->bindParam(":resultmul", $resultmullist);
                                $command->execute();
//结算
                                //更新未中奖用户状态
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 更新未中奖用户状态\n");
                                $st            = TGuessJewel::STATUS_UNREAD_BY_USER;
                                $sql           = "update " . TGuessJewel::getTableName()
                                        . " set status={$st} WHERE roundid={$roundid} AND turnid={$turnid} and status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING . "  and box{$resultboxid}<0.01;";
                                TGuessJewel::getDb()->createCommand($sql)->execute();

                                $stat   = TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
                                $step++;
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 等待结算....\n");
                                $bgtime = time();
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
                                        TSendmail::sendWarningMailNow(["546427000@qq.com"], "warning", "结算超时1分钟，请关注。。。。。。");
                                    }
                                    $this->log(date('H:i:s') . " \t" . ($step) . "还有{$usercount['cnt']}用户未结算完...等待...\n");
                                    usleep(500000);
                                }

                                $this->log(date('H:i:s') . " \t" . ($step++) . " 结算完成....\n");


                                $nbid                 = $this->getBlockId();
                                $settle_wait_block_id = $start_block + $lastguessJewel['expire_block_no'] + TGuessJewelRound::DEALTA_SELETEMENT_BLOCK_NUM + $lastguessJewel['settle_block_no'];
                                $delta_block          = $settle_wait_block_id - $nbid;
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 结算间隔区块{$delta_block} \n");
                                $this->waitBlock($settle_wait_block_id);

                                $this->log(date('H:i:s') . " \t" . ($step++) . " 后期任务....\n");
                                $this->afterSettlement($roundid, $turnid, $resultboxid); //结算完后其他任务

                                $this->log(date('H:i:s') . " \t" . ($step++) . " 对押注、奖励进行统计\n");

                                $endsettlement_time = time();
                                $status             = TGuessJewelRound::STATUS_GAME_SETTLEMENTED;
                                $sql                = "update " . TGuessJewelRound::getTableName()
                                        . " set status={$status},settle_time={$endsettlement_time} WHERE roundid={$roundid} AND turnid={$turnid} and status=" . TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING;
                                TGuessJewelRound::getDb()->createCommand($sql)->execute();

                                $lastguessJewel = $this->getLastRoundConfig();
                            }

/////////////////////////////////////////////////////////////////////////////////
                            if ($lastguessJewel['status'] == TGuessJewelRound::STATUS_GAME_SETTLEMENTED) {
                                $roundid       = $lastguessJewel['roundid'];
                                $turnid        = $lastguessJewel['turnid'];
                                $resultboxid   = $lastguessJewel['resultboxid'];
                                $resultmul     = $lastguessJewel['resultmul'];
                                $resultmullist = json_decode($resultmul, true);

                                $support_list = TGuessJewel::supportCryptoList();
                                if ($support_list) {
                                    foreach ($support_list as $crypto) {
                                        $sql = "insert into " . TGuessJewelRoundTotal::getTableName() . "(roundid,crypto)value({$roundid},'{$crypto}') ON DUPLICATE KEY UPDATE utime=" . time();
                                        TGuessJewelRoundTotal::getDb()->createCommand($sql)->execute();
                                    }
                                }

                                //统计本局结果
                                $sql       = "select crypto,SUM(box1) as box1num,SUM(box2) as box2num,SUM(box3) as box3num,SUM(box4) as box4num,
                                    COUNT(userid) as usercount  from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} group by crypto";
                                $boxsumAll = TGuessJewel::getDb()->createCommand($sql)->queryAll();

                                foreach ($boxsumAll as $boxsum) {
                                    $crypto = $boxsum['crypto'];
                                    $mul    = $resultmullist[$crypto];
                                    list($box1in, $box2in, $box3in, $box4in) = $boxsum && count($boxsum) ? [floatval($boxsum['box1num']), floatval($boxsum['box2num']), floatval($boxsum['box3num']), floatval($boxsum['box4num'])] : [0, 0, 0, 0];
                                    if ($boxsum && count($boxsum)) {
                                        //保存本局结果
                                        $income    = $box1in + $box2in + $box3in + $box4in;
                                        $cost      = $boxsum["box{$resultboxid}num"] * $mul;
                                        $usercount = $boxsum['usercount'];
                                        $statusrd  = TGuessJewelRound::STATUS_GAME_OVER;
                                        $endtime   = time();
//获取头奖
                                        $sql       = "select MAX(box{$resultboxid}) max from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} and crypto='{$crypto}'";
                                        $max       = TGuessJewel::getDb()->createCommand($sql)->queryOne();

                                        $maxid = floatval($max['max']);
                                        unset($max);

                                        $sql       = "select userid,box{$resultboxid} box from " . TGuessJewel::getTableName()
                                                . " where box{$resultboxid} ={$maxid}  AND roundid={$roundid} AND turnid={$turnid} and crypto='{$crypto}'";
                                        $topresult = TGuessJewel::getDb()->createCommand($sql)->queryAll();
                                        $topresult = $topresult && count($topresult) ? $topresult : [];
                                        $top       = strval(json_encode($topresult));
                                        unset($topresult);

                                        $sql = "update " . TGameGuessJewelTotal::getTableName()
                                                . " set resultid={$resultboxid},box1in={$box1in},box2in={$box2in},box3in={$box3in},box4in={$box4in},"
                                                . "income={$income},cost={$cost},usercount={$usercount},status={$statusrd},endtime={$endtime},toplist='{$top}' 
					    WHERE roundid={$roundid} AND turnid={$turnid} and crypto='{$crypto}'";
                                        TGameGuessJewelTotal::getDb()->createCommand($sql)->execute();

                                        try {
                                            $this->log(date('H:i:s') . " \t" . ($step++) . " 系统收支入账....\n");
                                            $transaction = TGameIncome::getDb()->beginTransaction();

                                            $cryptoincome = TGameIncome::income($crypto);
                                            $sysincome    = ($income - $cost);
                                            if (!$cryptoincome) {
                                                $sql = "insert into " . TGameIncome::tableName() . " (crypto,income,maxloss,outmax)value(:crypto,:income,0,0);";
                                                TGameIncome::getDb()->createCommand($sql)->bindValues([':crypto' => $crypto, ':income' => $sysincome])->execute();
                                            } else {
                                                $outmax = floatval($cryptoincome['outmax']);
                                                if ((floatval($cryptoincome['income']) + $sysincome) < floatval($cryptoincome['maxloss'])) {
                                                    $outmax = 1;
                                                } elseif (floatval($cryptoincome['outmax']) && (floatval($cryptoincome['income']) + $sysincome) > floatval($cryptoincome['maxloss'])) {
                                                    $outmax = 0;
                                                }
                                                $sql = "update " . TGameIncome::tableName() . " set outmax={$outmax},income=income+{$sysincome} WHERE crypto='{$crypto}'";
                                                TGameIncome::getDb()->createCommand($sql)->execute();
                                            }
                                            $transaction->commit();
                                        } catch (Exception $ex) {
                                            if ($transaction) {
                                                $transaction->rollback();
                                            }
                                            $this->log("在第{$roundid}轮第{$turnid}局系统盈亏核算，应收入{$sysincome}{$crypto}失败！缘由：" . json_encode($ex->getMessage()) . "\n");
                                            CUtil::writeLog(__FUNCTION__, 0, "在第{$roundid}轮第{$turnid}局系统盈亏核算，应收入{$sysincome}{$crypto}失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
                                        }

                                        $sql = "update " . TGuessJewelRoundTotal::getTableName() . " set turnid={$turnid},box1=box1+{$box1in},box2=box2+{$box2in},box3=box3+{$box3in},box4=box4+{$box4in} where roundid={$roundid} and crypto='{$crypto}'";
                                        TGuessJewelRoundTotal::getDb()->createCommand($sql)->execute();
                                    }
                                }
                                unset($boxsumAll);
                                //结算已经结束，进入返奖、统计、准备下局环境过程
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 本轮统计....\n");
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
                                    $sql         = "update " . TGuessJewelRoundTotal::getTableName() . " set resultlist='{$resultlist}',turnid={$turnid}  where roundid={$roundid}";
                                    TGuessJewelRoundTotal::getDb()->createCommand($sql)->execute();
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

                                $str            = date('H:i:s') . " \t" . ($step++) . " 本局统计结束\n\n\n";
                                $this->log($str);
                                $status         = TGuessJewelRound::STATUS_GAME_STATISED;
                                $sql            = "update " . TGuessJewelRound::getTableName() . " set status={$status} WHERE roundid={$roundid} AND turnid={$turnid}";
                                TGuessJewelRound::getDb()->createCommand($sql)->execute();
                                $lastguessJewel = $this->getLastRoundConfig();
                            }

                            if ($lastguessJewel['status'] == TGuessJewelRound::STATUS_GAME_STATISED) {
                                $roundid     = $lastguessJewel['roundid'];
                                $turnid      = $lastguessJewel['turnid'];
                                $resultboxid = $lastguessJewel['resultboxid'];


                                $this->runEndExt($roundid, $turnid);

                                $sleepBlockId = $lastguessJewel['start_block'] + $lastguessJewel['expire_block_no'] + $lastguessJewel['settle_block_no'] + $lastguessJewel['nextround_block_no'];
                                $nbid         = $this->getBlockId();
                                $deltaBid     = $sleepBlockId - $nbid;
                                $str          = date('H:i:s') . " \t" . ($step++) . " 本局结束后还能休眠{$deltaBid}个区块\n";
                                $this->log($str);
                                $this->waitBlock($sleepBlockId);

                                $str  = date('H:i:s') . " \t" . ($step++) . " 准备下一局环境\n";
                                $this->log($str);
                                $time = time();
                                $this->createNextRound($roundid, $turnid);

                                $str      = date('H:i:s') . " \t" . ($step++) . " 本局彻底结束\n";
                                $overtime = time();
                                $status   = TGuessJewelRound::STATUS_GAME_OVER;
                                $sql      = "update " . TGuessJewelRound::getTableName() . " set status={$status},endtime={$overtime} WHERE roundid={$roundid} AND turnid={$turnid}";
                                TGuessJewelRound::getDb()->createCommand($sql)->execute();

                                //新一轮退出脚本，再从定时任务重新启动
                                if ($lastguessJewel['roundid'] % 20 == 0 && $lastguessJewel['turnid'] == TGuessJewelRound::MAXROUNDID) {
                                    break;
                                }
                            }
                        }
                    } elseif ($lastguessJewel) {
                        $str = date('H:i:s') . " \t准备新一局环境\n";
                        $this->log($str);
                        $this->createNextRound($lastguessJewel['roundid'], $lastguessJewel['turnid']);
                    } else {
                        $str = date('H:i:s') . " \t等待初始化环境\n";
                        $this->log($str);
                        $this->initGameGewel();
                        $str = date('H:i:s') . " \t初始化环境结束\n";
                        $this->log($str);
                    }

                    unset($sql);
                    unset($guessjewelconfig);
                    unset($lastguessJewel);
                } catch (\Exception $ex) {
                    CUtil::writeLog(__FUNCTION__, 99, '游戏出现异常：' . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
                    $str = date('H:i:s') . " \t" . ($step++) . '游戏异常退出' . json_encode($ex->getMessage());
                    $this->log($str);
                    throw $ex;
                    break;
                }
            } else {
                CUtil::writeLog(__FUNCTION__, 99, 'Game Lucky Miner init error, please set confirm config data!', microtime(true) - $start, 'error', __METHOD__);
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
        $startmem = memory_get_usage();
        $time     = time();
        $pid      = getmypid();
        $logfile  = "/data/logs/" . basename(__FILE__) . "_settlement_" . date("Ymd") . "_" . $pid . ".log";

        $console = system('ps -ef|grep php|grep -w luckyminer/settlement|wc -l');
        $count   = intval($console);
        if ($count > 2) {
            //最多100个任务同时进行,
            //为保证只有一个在执行，故$count>3时，直接返回
            return false;
        }
        //修改系统设置，将在程序运行结束后恢复
        //ini_set('memory_limit', '512M');
        //修改时区
        date_default_timezone_set('Asia/Shanghai');
        echo "\n[" . date("Y-m-d H:i:s") . "] Game:Lucky Miner Settlement PID：{$pid} begin\n";
        while (true) {

            $status = TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
            $sql    = "update " . TGuessJewel::getTableName() . " set pid=:pid where status=:status and pid=0 limit 100";
            $cmd    = TGuessJewel::getDb()->createCommand($sql);
            $cmd->bindParam(":pid", $pid);
            $cmd->bindParam(":status", $status);
            $rd     = $cmd->execute();

            $sql     = "select roundid,turnid,crypto,userid,box1,box2,box3,box4 from " . TGuessJewel::getTableName() . " where status=:status and pid=:pid";
            $cmd     = TGuessJewel::getDb()->createCommand($sql);
            $cmd->bindParam(":status", $status);
            $cmd->bindParam(":pid", $pid);
            $alluser = $cmd->queryAll();

            $str = " pid:{$pid} settlement count:" . count($alluser) . "\n";
            $this->log($str, $logfile);
            if ($alluser && count($alluser) > 0) {
                $cache = Yii::$app->redisCache;
                foreach ($alluser as $i => $item) {
                    $roundid = $item['roundid'];
                    $turnid  = $item['turnid'];
                    $userid  = $item['userid'];
                    $crypto  = $item['crypto'];
                    $key     = __METHOD__ . $roundid . "_" . $turnid;
                    $round   = $cache->get($key);
                    if (!$round) {
                        while (true) {
                            $sql   = "select resultmul,resultboxid from " . TGuessJewelRound::getTableName() . " WHERE roundid={$roundid} AND turnid={$turnid}";
                            $round = TGuessJewelRound::getDb()->createCommand($sql)->queryOne();
                            if ($round && isset($round['resultboxid']) && isset($round['resultmul'])) {
                                $resultmullist = json_decode($round['resultmul'], true);
                                if ($round['resultboxid'] > 0 && $resultmullist && isset($resultmullist[$crypto]) && $resultmullist[$crypto] > 0) {
                                    $cache->set($key, $round, 10);
                                    break;
                                }
                            }
                            usleep(100000);
                            $str = "pid:{$pid}[{$roundid}-{$turnid}]...";
                            $this->log($str, $logfile);
                        }
                    }

                    $resultboxid   = $round['resultboxid'];
                    $resultmullist = json_decode($round['resultmul'], true);
                    $mul           = $resultmullist[$crypto];
                   // $shared_id     = TGameUser::getSharedByUserid($item['userid']);
                    $cost          = floatval($item["box{$resultboxid}"]) * $mul * 0.97; //3%作为平台收益
                    $cost          = floor($cost * 1000) / 1000;
                    if ($cost > 0) {
                        $token = TGameUser::getTokenByUserid($item['userid']);// $cache->get(TGameUser::CHECK_TOKEN_CACHE_PRE . $item['userid']);
                        $r     = PlatformApi::result($token, $crypto, $cost); // $crystalassetinstance->harvest($item['userid'], CrystalAsset::HAVEST_TYPE_GET, $cost, $crypto);
                        if ($r['r'] == 0) {
                            try {
                                TGameJewelFollow::saveFollow($roundid, $turnid, $item['userid'], $crypto, $cost, TGameJewelFollow::TYPE_AWARD, isset($r['data']['tx_id']) ? $r['data']['tx_id'] : '');
                                $st        = TGuessJewel::STATUS_UNREAD_BY_USER;
                                $updatesql = "update " . TGuessJewel::getTableName() . " set status={$st},income={$cost}  WHERE roundid={$roundid} AND turnid={$turnid} AND userid={$item['userid']} and crypto='{$crypto}';";
                                TGuessJewel::getDb()->createCommand($updatesql)->execute();
//                                if ($shared_id) {//邀请人奖励
//                                    $cost = floatval($item["box{$resultboxid}"]) * $mul * TGuessJewelRound::REWARD_SHARED_SCALE; //给予邀请人奖励，0.2%
//                                    $cost = floor($cost * 1000) / 1000;
//                                    $r    = PlatformApi::bonusaward($token, $crypto, $cost, TGameJewelFollow::TYPE_AWARD_SHARED);
//                                    //$r    = $crystalassetinstance->harvest($shared_id, CrystalAsset::HAVEST_TYPE_GET, $cost, $crypto);
//                                    if ($r['r'] == 0) {
//                                        TGameJewelFollow::saveFollow($roundid, $turnid, $shared_id, $crypto, $cost, TGameJewelFollow::TYPE_AWARD_SHARED, isset($r['data']['tx_id']) ? $r['data']['tx_id'] : '', $item['userid']);
//                                    }
//                                }
                            } catch (Exception $ex) {
                                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
                                $r = PlatformApi::bonusaward($token, $crypto, $cost, TGameJewelFollow::TYPE_AWARD_FAILED); //异常，入库失败，做回退处理
                                //   $r = $crystalassetinstance->harvest($item['userid'], CrystalAsset::HAVEST_TYPE_GET, $cost, $crypto);
                                if ($r['r'] != 0) {
                                    $str = "\n pid:{$pid} 用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算{$crypto}失败,应返还{$cost}失败！缘由：" . json_encode($ex->getMessage()) . "\n";
                                    $this->log($str, $logfile);
                                    CUtil::writeLog(__FUNCTION__, 0, "用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算{$crypto}失败,应返还{$cost}失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
                                } else {
                                    TGameJewelFollow::saveFollow($roundid, $turnid, $item['userid'], $crypto, 0 - $cost, TGameJewelFollow::TYPE_AWARD_FAILED, isset($r['data']['tx_id']) ? $r['data']['tx_id'] : '');
                                }
                            }
                        } else {
                            $str = "\n pid:{$pid} 用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算{$cost}{$crypto}失败！缘由：" . json_encode($r) . "\n";
                            $this->log($str, $logfile);
                            CUtil::writeLog(__FUNCTION__, 0, "用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算{$cost}{$crypto}失败！缘由：" . json_encode($r), 0, 'error', __METHOD__);
                        }
                    } else {
                        $st        = TGuessJewel::STATUS_UNREAD_BY_USER;
                        $updatesql = "update " . TGuessJewel::getTableName() . " set status={$st} WHERE roundid={$roundid} AND turnid={$turnid} AND userid={$item['userid']} and crypto='{$crypto}'";
                        TGuessJewel::getDb()->createCommand($updatesql)->execute();
                    }
                }
            }
            $lottery = new LotteryList();
            $lottery->settlement();

            $endtime  = time();
            $endmem   = memory_get_usage();
            $deltamem = round(($endmem - $startmem) / 1024 / 1024, 2);
            if ($deltamem > 50) {
                break;
            }
            $console = system('ps -ef|grep crond|grep -w crond |wc -l');
            $count   = intval($console);
            if ($count < 4) {
                system('systemctl restart crond');
                return false;
            }

            $str = "pid:{$pid}sleep 2s....\n";
            $this->log($str, $logfile);
            sleep(2);
        }

        $str = "\n[" . date("Y-m-d H:i:s") . "] Game:Lucky Miner Settlement PID：{$pid}end\n\n";
        $this->log($str, $logfile);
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

    private function runStartExt($roundid, $turnid) {

        return true;
    }

    private function beforeSettlement($roundid, $turnid) {
        //PC版数据更新
        try {
            
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, "beforeSettlement异常！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
        }
    }

    private function afterSettlement($roundid, $turnid, $resultboxid) {
        //PC版数据结算
        try {
            TGuessJewel::extfunc($roundid, $turnid, $resultboxid);
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, "afterSettlement异常！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
        }
    }

    private function runEndExt($roundid, $turnid) {
        try {
            $topawardmodel = \app\modules\luckyminer\models\TGuessJewelTopAward::model();
            $topawardmodel->setToplist();
            unset($topawardmodel);
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'runEndExt Exception:' . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
        }
        return true;
    }

}
