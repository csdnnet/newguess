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
use app\modules\luckygxcminer\models\TGameConfig;
use app\modules\luckygxcminer\models\TGuessJewelRound;
use app\modules\luckygxcminer\models\TGameGuessJewelTotal;
use app\modules\luckygxcminer\models\TGuessJewel;
use app\modules\luckygxcminer\models\TGameJewelFollow;
use app\modules\luckygxcminer\models\TGuessJewelRoundTotal;
use app\modules\luckygxcminer\models\CrystalAsset;
use app\modules\luckygxcminer\models\TGameUser;
use app\models\GXCBlockService;
use app\modules\luckygxcminer\models\TGuessJewelTopAward;

class LuckygxcminerController extends Controller {

    const GAME_NAME = TGameConfig::GAME_NAME;

    private $blockservice = null;

    public function __construct($id, $module, $config = []) {
        $this->blockservice = new GXCBlockService();
        return parent::__construct($id, $module, $config);
    }

    public function actionExchange($inparam) {
        $param = floatval($inparam);
        if ($param < 1)
            return 0;
        echo intval(pow(3, log($param, 2) - log($param, 7) - log($param, 8)) - pow(2, log($param, 2) - log($param, 7) - log($param, 8)) + 3000);
    }

    public function actionUpdatePool() {
        while (true) {

            $key  = __METHOD__ . "_pool";
            $pool = $filecache->get($key);
            if (!$pool) {
                $pool = CrystalAsset::getInstance()->getPool();
                $filecache->set($key, $pool, 30);
            }
            \app\modules\luckygxcminer\models\CrystalAsset::getInstance()->getPool();
            echo "times:" . (microtime(true) - YII_BEGIN_TIME) . "\n";
        }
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
        return $this->blockservice->getBlockInfo($blockNum);
    }

    /**
     * 获取最新block id
     * @return boolean
     */
    public function getBlockId() {
        return $this->blockservice->getFreshBlockId();
    }

    public function actionCollectBet() {
        $time    = time();
        $pid     = getmypid();
        $logfile = ($this->isWin() ? Yii::getAlias("@runtime") : "/data" ) . "/logs/" . self::GAME_NAME . "_collectBet_" . date("Ymd") . ".log";
        $console = system('ps -ef|grep php|grep -w luckygxcminer/collect-bet | wc -l');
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
        echo "\n[" . date("Y-m-d H:i:s") . "] Game:Lucky GXC Miner Collect Bet PID：{$pid} begin\n";
        $this->log("\n[" . date("Y-m-d H:i:s") . "] Game:Lucky GXC Miner Collect Bet PID：{$pid} begin\n", $logfile);
        while (true) {
            $sql      = "select * from " . TGuessJewelRound::tableName() . " order by ctime desc limit 2";
            $all      = TGuessJewelRound::getDb()->createCommand($sql)->queryAll();
            $instance = CrystalAsset::getInstance();
            foreach ($all as $round) {
                $roundid       = $round['roundid'];
                $turnid        = $round['turnid'];
                $start_block   = $round['start_block'];
                $wait_block_no = $round['expire_block_no'];
                $status        = $round['status'];
                $ctime         = time();
                $data          = $instance->getRealBet($start_block, $start_block + $wait_block_no);
                if (!$data || $data['r'] != 0) {
                    $data = $instance->getRealBet($start_block, $start_block + $wait_block_no);
                }
                $list = FALSE;
                if ($data && $data['r'] == 0) {
                    $list  = $data['data'];
                    $count = count($list);
                    $this->log("roundid:{$roundid}\tturnid:{$turnid} get {$count} bet...\n", $logfile);
                    foreach ($list as $key => $value) {
                        $box1    = $value['iron'];
                        $box2    = $value['silver'];
                        $box3    = $value['gold'];
                        $box4    = $value['diamond'];
                        //  $amount  = $value['amount'];
                        $account = $value['betAccount'];
                        $sql     = "insert into " . TGuessJewel::tableName() . " (roundid, turnid, account, box1, box2, box3, box4, status, ctime)value(:roundid, :turnid, :account, :box1, :box2, :box3, :box4, :status, :ctime) ON DUPLICATE KEY UPDATE box1 = :box1, box2 = :box2, box3 = :box3, box4 = :box4 ";
                        $cmd     = TGuessJewel::getDb()->createCommand($sql);
                        $cmd->bindParam(':roundid', $roundid);
                        $cmd->bindParam(':turnid', $turnid);
                        $cmd->bindParam(':account', $account);
                        $cmd->bindParam(':box1', $box1);
                        $cmd->bindParam(':box2', $box2);
                        $cmd->bindParam(':box3', $box3);
                        $cmd->bindParam(':box4', $box4);
                        $cmd->bindParam(':status', $status);
                        $cmd->bindParam(':ctime', $ctime);
                        $cmd->execute();
                    }
                }
            }

            $sql = "select * from " . TGuessJewel::tableName() . " where status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
            $all = TGuessJewel::getDb()->createCommand($sql)->queryAll();
            foreach ($all as $bet) {
                $account = $bet['account'];
                $roundid = $bet['roundid'];
                $turnid  = $bet['turnid'];
            }
            sleep(1);
        }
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
        $console = system('ps -ef|grep php|grep -w luckygxcminer/run | wc -l');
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
        echo "\n[" . date("Y-m-d H:i:s") . "] Game:Lucky GXC Miner begin\n";
        $this->getCommand();
        echo "\n[" . date("Y-m-d H:i:s") . "] Game:Lucky GXC Miner end\n\n";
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
        return TGameConfig::getConfig(self::GAME_NAME);
    }

    private function getRoundConfig($roundid, $turnid) {
        return TGuessJewelRound::getRound($roundid, $turnid);
    }

    private function getLastRoundConfig() {
        return TGuessJewelRound::getLastRound(true);
    }

    public function createNextRound($roundid, $turnid) {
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
            $bgtime           = time();
            $guessjewelconfig = $this->getConfig();
            $this->log(date('H:i:s') . " \t" . ($step++) . " 新一轮游戏准备 \n");

            if ($guessjewelconfig && $guessjewelconfig['status'] == 1) {
                $this->log(date('H:i:s') . " \t" . ($step++) . " 允许开始! \n");
                try {
                    $lastroundconfig = $this->getLastRoundConfig();

                    if ($lastroundconfig && ( $lastroundconfig['roundid'] != 1 || $lastroundconfig['turnid'] != 1)) { //非首轮首局（首轮首局是）
                        if ($lastroundconfig['status'] == TGuessJewelRound::STATUS_GAME_OVER) {
                            $this->log(date('H:i:s') . " \t" . ($step++) . " 上一局已经结束，新一局环境未准备好，准备新一局环境中... \n");
                            $this->createNextRound($lastroundconfig['roundid'], $lastroundconfig['turnid']);
                        } else {
//游戏开始
                            if ($lastroundconfig['status'] == TGuessJewelRound::STATUS_GAME_WAITING) {
                                $roundid         = $lastroundconfig['roundid'];
                                $turnid          = $lastroundconfig['turnid'];
//准备开始 倒计时
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 新一局 roundid:{$roundid} turnid:{$turnid}\n");
//判断当前状态：准备开始
                                $this->runStartExt($roundid, $turnid);
                                $this->gameStart($roundid, $turnid, $step);
                                $lastroundconfig = $this->getLastRoundConfig();
                            }

                            if ($lastroundconfig['status'] == TGuessJewelRound::STATUS_GUESSING) {
//判断当前状态：投注中
                                $roundid     = $lastroundconfig['roundid'];
                                $turnid      = $lastroundconfig['turnid'];
                                $start_block = $lastroundconfig['start_block'];
                                $nbid        = $this->getBlockId();
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 允许投注倒计" . ( ($start_block + $lastroundconfig['expire_block_no']) - $nbid) . "个区块\n");
                                $this->waitBlock($start_block + $lastroundconfig['expire_block_no']);
//准备结算 先锁定规则
                                $str         = date('H:i:s') . " \t" . ($step++) . " 停止允许投注，准备结算 \n";
                                $this->log($str);

                                $sql = "update " . TGuessJewelRound::getTableName() . " set status=" . TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING
                                        . " where roundid={$roundid} AND turnid={$turnid} and status=" . TGuessJewelRound::STATUS_GUESSING;
                                TGuessJewelRound::getDb()->createCommand($sql)->execute();

                                $str = date('H:i:s') . " \t" . ($step++) . " 锁定所有用户押注 \n";
                                $this->log($str);
                                $sql = "update " . TGuessJewel::getTableName() . " set status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING
                                        . " where roundid={$roundid} AND turnid={$turnid} and status=" . TGuessJewel::STATUS_GUESSING;
                                TGuessJewel::getDb()->createCommand($sql)->execute();

                                $lastroundconfig = $this->getLastRoundConfig();
                            }
//判断当前状态：投注中
                            if ($lastroundconfig['status'] == TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING) {
                                $roundid = $lastroundconfig['roundid'];
                                $turnid  = $lastroundconfig['turnid'];

                                $this->beforeSettlement($roundid, $turnid); //结算前其他任务
                                $status      = TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING;
                                $start_block = $lastroundconfig['start_block'];

                                $opbid     = $start_block + $lastroundconfig['expire_block_no'] + TGuessJewelRound::DEALTA_SELETEMENT_BLOCK_NUM;
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 获取开奖区块{$opbid}信息\n");
                                $this->waitBlock($opbid);
                                $blockinfo = $this->getHash($opbid);
                                if (!$blockinfo || !$blockinfo['blockHash']) {
                                    $this->log(date('H:i:s') . " \t" . ($step++) . " 获取开奖区块{$opbid}信息失败！\n");
                                    \app\modules\lucky\models\TSendmail::sendWarningMailNow(["546427000@qq.com"], "error...", "获取开奖区块{$opbid}信息失败，请关注。。。。。。");
                                    break;
                                }
                                $blockhash   = $blockinfo['blockHash'];
                                $resultboxid = $this->getResultId2($lastroundconfig, $blockhash);

                                $settlement_block = json_encode($blockinfo);
                                if (!$settlement_block) {
                                    $this->log(date('H:i:s') . " \t" . ($step++) . " 获取开奖区块{$opbid}信息失败！\n");
                                    \app\modules\luckygxcminer\models\TSendmail::sendWarningMailNow(["546427000@qq.com"], "error...", "获取开奖区块{$opbid}信息失败，请关注。。。。。。");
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

                                $lastroundconfig = $this->getLastRoundConfig();

                                $resultboxid = $lastroundconfig['resultboxid'];

                                $this->log(date('H:i:s') . " \t" . ($step++) . " 再试探锁定所有用户押注 \n");
                                //锁定投注（停止本局投注）
                                $sql = "update " . TGuessJewel::getTableName()
                                        . " set status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING . " where roundid={$roundid} AND turnid={$turnid} and status=" . TGuessJewel::STATUS_GUESSING;
                                TGuessJewel::getDb()->createCommand($sql)->execute();

                                //结算
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 统计本局返奖倍数上限\n");

                                $sql        = "select sum(box{$resultboxid}) as sumbox from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid}  AND status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
                                $allcost    = TGuessJewel::getDb()->createCommand($sql)->queryOne();
                                $targetcose = $allcost['sumbox'] * $lastroundconfig["mul{$resultboxid}"]; //返奖总额

                                $cg           = TGameConfig::getConfig($gamename, true);
                                $systemincome = $cg['income']; //奖池额度
                                //统计本局结果汇总
                                $sql          = "select SUM(box1) as box1num, SUM(box2) as box2num, SUM(box3) as box3num, SUM(box4) as box4num, COUNT(account) as usercount 
                                  from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} AND  status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
                                $boxall       = TGuessJewel::getDb()->createCommand($sql)->queryOne();

                                $willincome = $boxall ? floatval($boxall['box1num']) + floatval($boxall['box2num']) + floatval($boxall['box3num']) + floatval($boxall['box4num']) : 0;

                                $systemincome += $willincome; //奖池总额
//                                $basemul = $lastroundconfig["mul{$resultboxid}"]; //设定返奖倍数
//                                if ($targetcose > 0 && $targetcose > ( $systemincome * 0.8)) {//返奖达到80%上限
//                                    $mul = ($systemincome * 0.8) / $allcost['sumbox']; //调整返奖倍数
//                                }
//                                $mul = round($mul, 4);
//                                $this->log(date('H:i:s') . " \t" . ($step++) . " 设定返奖倍数{$mul}\n");

                                $sql = "update " . TGuessJewelRound::getTableName() . " set resultmul={$lastroundconfig["mul{$resultboxid}"]} WHERE roundid={$roundid} AND turnid={$turnid}";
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
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 结算开启....\n");

                                $instance = CrystalAsset::getInstance();
                                while (true) {
                                    $ret = $instance->getDoSettle($roundid, $turnid, $start_block, $start_block + $lastroundconfig['expire_block_no'], $start_block + $lastroundconfig['expire_block_no'] + TGuessJewelRound::DEALTA_SELETEMENT_BLOCK_NUM, $resultboxid, TGuessJewelRound::MAX_BET, TGuessJewelRound::MIN_BET);
                                    if ($ret && $ret['r'] == 0) {
                                        break;
                                    }
                                    if (time() - $bgtime > 120) {
                                        \app\modules\luckygxcminer\models\TSendmail::sendWarningMailNow(["546427000@qq.com"], "warning", __METHOD__ . "结算超时1分钟，请关注。。。。。。" . json_encode($ret));
                                        TGameConfig::endGame();
                                        throw new Exception(__METHOD__ . "结算请求发送失败，服务器异常。。。。。");
                                    }
                                    $this->log(date('H:i:s') . " \t" . ($step) . "结算请求返回失败，0.5s后再次试探结算...\n");
                                    usleep(500000);
                                }

                                $this->log(date('H:i:s') . " \t" . ($step++) . " 结算请求已发出....\n");

                                $nbid                 = $this->getBlockId();
                                $bgtime               = time();
                                $settle_wait_block_id = $start_block + $lastroundconfig['expire_block_no'] + TGuessJewelRound::DEALTA_SELETEMENT_BLOCK_NUM + $lastroundconfig['settle_block_no'];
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

                                $lastroundconfig = $this->getLastRoundConfig();
                            }

/////////////////////////////////////////////////////////////////////////////////
                            if ($lastroundconfig['status'] == TGuessJewelRound::STATUS_GAME_SETTLEMENTED) {
                                $roundid     = $lastroundconfig['roundid'];
                                $turnid      = $lastroundconfig['turnid'];
                                $resultboxid = $lastroundconfig['resultboxid'];
                                //统计本局结果
                                $sql         = "select SUM(box1) as box1num,SUM(box2) as box2num,SUM(box3) as box3num,SUM(box4) as box4num,
                                    COUNT(account) as usercount  from " . TGuessJewel :: getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
                                $boxsum      = TGuessJewel::getDb()->createCommand($sql)->queryOne();

                                $isBet = $boxsum && $boxsum['usercount'] > 0;
                                list($box1in, $box2in, $box3in, $box4in) = $isBet ? [$boxsum['box1num'], $boxsum['box2num'], $boxsum['box3num'], $boxsum['box4num']] : [0, 0, 0, 0];
                                if (true) {
                                    if ($isBet) {
                                        $sql = "update " . TGuessJewelRound::getTableName() . " set box1={$box1in},box2={$box2in},box3={$box3in},box4={$box4in}"
                                                . " WHERE roundid={$roundid} AND turnid={$turnid}";
                                        TGuessJewelRound::getDb()->createCommand($sql)->execute();

                                        $income    = $box1in + $box2in + $box3in + $box4in;
                                        $cost      = $boxsum["box{$resultboxid}num"] * $lastroundconfig['resultmul'];
                                        $usercount = $boxsum['usercount'];
                                        $sql       = "select MAX(box{$resultboxid}) max from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
                                        $max       = TGuessJewel::getDb()->createCommand($sql)->queryOne();

                                        $maxamount = floatval($max['max']);
                                        unset($max);

                                        $sql       = "select account,box{$resultboxid} box from " . TGuessJewel::getTableName()
                                                . " where box{$resultboxid} =:maxamount  AND roundid=:roundid AND turnid=:turnid";
                                        $command   = TGuessJewel::getDb()->createCommand($sql);
                                        $command->bindParam(":maxamount", $maxamount);
                                        $command->bindParam(":roundid", $roundid);
                                        $command->bindParam(":turnid", $turnid);
                                        $topresult = $command->queryAll();
                                        $topresult = $topresult && count($topresult) ? $topresult : [];
                                    } else {
                                        $income    = 0;
                                        $cost      = 0;
                                        $usercount = 0;
                                        $topresult = [];
                                    }
//获取头奖
                                    $toplist  = strval(json_encode($topresult));
                                    //保存本局结果
                                    $statusrd = TGuessJewelRound::STATUS_GAME_OVER;
                                    $endtime  = time();

                                    $sql       = "update " . TGameGuessJewelTotal::getTableName()
                                            . " set resultid=:resultid,box1in=:box1in,box2in=:box2in,box3in=:box3in,box4in=:box4in,income=:income,cost=:cost,usercount=:usercount,status=:status,endtime=:endtime,toplist=:toplist"
                                            . "  WHERE roundid=:roundid AND turnid=:turnid";
                                    $command   = TGameGuessJewelTotal::getDb()->createCommand($sql);
                                    $command->bindParam(":resultid", $resultboxid);
                                    $command->bindParam(":box1in", $box1in);
                                    $command->bindParam(":box2in", $box2in);
                                    $command->bindParam(":box3in", $box3in);
                                    $command->bindParam(":box4in", $box4in);
                                    $command->bindParam(":income", $income);
                                    $command->bindParam(":cost", $cost);
                                    $command->bindParam(":usercount", $usercount);
                                    $command->bindParam(":status", $statusrd);
                                    $command->bindParam(":endtime", $endtime);
                                    $command->bindParam(":toplist", $toplist);
                                    $command->bindParam(":roundid", $roundid);
                                    $command->bindParam(":turnid", $turnid);
                                    $command->execute();
                                    $sysincome = 0;
                                    try {
                                        $this->log(date('H:i:s') . " \t" . ($step++) . " 系统收支入账....\n");
                                        $transaction = TGameConfig::getDb()->beginTransaction();

                                        $guessjewelconfig = TGameConfig::getConfig($gamename, true);

                                        $sysincome = ($income - $cost);
                                        $outmax    = floatval($guessjewelconfig['outmax']);
                                        if ((floatval($guessjewelconfig['income']) + $sysincome) < floatval($guessjewelconfig['maxloss'])) {
                                            $outmax = 1;
                                        } elseif (floatval($guessjewelconfig['outmax']) && (floatval($guessjewelconfig['income']) + $sysincome) > floatval($guessjewelconfig['maxloss'])) {
                                            $outmax = 0;
                                        }
                                        $sql     = "update " . TGameConfig::tableName() . " set outmax={$outmax},income=income+{$sysincome} WHERE name=:gamename";
                                        $command = TGameConfig::getDb()->createCommand($sql);
                                        $command->bindParam(":gamename", $gamename);
                                        $command->execute();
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
                                    if (!$roundtotal) {
                                        $sql = "insert into " . TGuessJewelRoundTotal::getTableName() . "(roundid,resultlist,turnid,box1,box2,box3,box4)value(:roundid,:resultlist,:turnid,:box1,:box2,:box3,:box4)";
                                    } else {
                                        $sql = "update " . TGuessJewelRoundTotal::getTableName() . " set resultlist=:resultlist,turnid=:turnid,box1=box1+:box1,box2=box2+:box2,box3=box3+:box3,box4=box4+:box4 where roundid=:roundid";
                                    }
                                    $command = TGuessJewelRoundTotal::getDb()->createCommand($sql);
                                    $command->bindParam(":roundid", $roundid);
                                    $command->bindParam(":resultlist", $resultlist);
                                    $command->bindParam(":turnid", $turnid);
                                    $command->bindParam(":box1", $box1in);
                                    $command->bindParam(":box2", $box2in);
                                    $command->bindParam(":box3", $box3in);
                                    $command->bindParam(":box4", $box4in);
                                    $command->execute();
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

                                $str             = date('H:i:s') . " \t" . ($step++) . " 本局统计结束\n\n\n";
                                $this->log($str);
                                $status          = TGuessJewelRound::STATUS_GAME_STATISED;
                                $sql             = "update " . TGuessJewelRound::getTableName() . " set status={$status} WHERE roundid={$roundid} AND turnid={$turnid}";
                                TGuessJewelRound::getDb()->createCommand($sql)->execute();
                                $lastroundconfig = $this->getLastRoundConfig();
                            }

                            if ($lastroundconfig['status'] == TGuessJewelRound::STATUS_GAME_STATISED) {
                                $roundid     = $lastroundconfig['roundid'];
                                $turnid      = $lastroundconfig['turnid'];
                                $resultboxid = $lastroundconfig['resultboxid'];

                                $this->runEndExt($roundid, $turnid);

                                $sleepBlockId = $lastroundconfig['start_block'] + $lastroundconfig['expire_block_no'] + TGuessJewelRound::DEALTA_SELETEMENT_BLOCK_NUM + $lastroundconfig['settle_block_no'] + $lastroundconfig['nextround_block_no'];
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
                                if ($lastroundconfig['roundid'] % 20 == 0 && $lastroundconfig['turnid'] == TGuessJewelRound::MAXROUNDID) {
                                    break;
                                }
                            }
                        }
                    } elseif ($lastroundconfig) {
                        $str = date('H:i:s') . " \t准备新一局环境\n";
                        $this->log($str);
                        $this->createNextRound($lastroundconfig['roundid'], $lastroundconfig['turnid']);
                    } else {
                        $str = date('H:i:s') . " \t等待初始化环境\n";
                        $this->log($str);
                        $this->initGameGewel();
                        $str = date('H:i:s') . " \t初始化环境结束\n";
                        $this->log($str);
                    }

                    unset($sql);
                    unset($guessjewelconfig);
                    unset($lastroundconfig);
                } catch (Exception $ex) {
                    CUtil::writeLog(__FUNCTION__, 99, '游戏出现异常：' . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
                    $str = date('H:i:s') . " \t" . ($step++) . '游戏异常退出' . json_encode($ex->getMessage());
                    $this->log($str);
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

    /**
     * 获取开奖结果1-4
     * @param array $lastroundconfig
     * @return int result box id
     */
    private function getResultId2(array $lastroundconfig, $blockhash) {
        if (!$lastroundconfig['resultboxid']) {
            $resultboxid = TGuessJewelRound::instance()->getResult($blockhash);
        } else {
            $resultboxid = intval($lastroundconfig['resultboxid']);
        }
        return $resultboxid;
    }

    private function runStartExt($roundid, $turnid) {

        return true;
    }

    private function beforeSettlement($roundid, $turnid) {
        //PC版数据更新
        try {
//            if (class_exists('TGuessJewelPC')) {
//                TGuessJewelPC::model()->ready4Balance($roundid, $turnid);
//            }
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, "beforeSettlement异常！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
        }
    }

    private function afterSettlement($roundid, $turnid, $resultboxid) {
        //PC版数据结算
        try {
            if (class_exists('TGuessJewel')) {
                TGuessJewel::extfunc($roundid, $turnid, $resultboxid);
            }
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, "afterSettlement异常！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
        }
    }

    private function runEndExt($roundid, $turnid) {
        try {
            $topawardmodel = TGuessJewelTopAward::model();
            $topawardmodel->setToplist();
            unset($topawardmodel);
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'runEndExt Exception:' . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
        }
        return true;
    }

}
