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
use app\modules\mineraward\components\CGameActiveRecord;
use app\modules\mineraward\models\TGameConfig;
use app\modules\mineraward\models\TGuessJewelRound;
use app\modules\mineraward\models\TGameGuessJewelTotal;
use app\modules\mineraward\models\TGuessJewel;
use app\modules\mineraward\models\TGameJewelFollow;
use app\modules\mineraward\models\TGuessJewelRoundTotal;
use app\modules\mineraward\models\CrystalAsset;
use app\modules\mineraward\models\TGameUser;
use app\modules\mineraward\models\TGuessJewelTopAward;
use app\models\GXCBlockService;

class MinerawardController extends Controller {

    const GAME_NAME = TGameConfig::GAME_NAME;

    private $gxcservice = null;

    public function __construct($id, $module, $config = []) {
        $this->gxcservice = new GXCBlockService();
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

    public function actionUpdateBlock() {
        $console = system('ps -ef | grep php | grep -w mineraward/update-block | wc -l');
        $count   = intval($console);
        if ($count > 3) {
            //最多100个任务同时进行,
            //为保证只有2个在执行，故$count>3时，直接返回
            return false;
        }
        $service = new GXCBlockService();
        while (true) {
            $id = $service->getFreshBlockId(true);
            usleep(500000);
        }
    }

    /**
     * 获取Block number Hash info
     * @param type $blockNum
     * @return boolean
     */
    private function getHash($blockNum) {
        return $this->gxcservice->getBlockInfo($blockNum);
    }

    /**
     * 获取最新block id
     * @return boolean
     */
    public function getBlockId() {
        return $this->gxcservice->getFreshBlockId(TRUE);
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
            sleep(1);
            $nid = $this->getBlockId();
        }
    }

    public function actionRun() {
        $console = system('ps -ef|grep php|grep -w mineraward/run | wc -l');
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
            list($box1chance, $box2chance, $box3chance, $box4chance) = array(floatval($config['box1chance']), floatval($config['box2chance']),
                floatval($config['box3chance']), floatval($config['box4chance']));
            list($mul1, $mul2, $mul3, $mul4) = array(intval($config['mul1']), intval($config['mul2']), intval($config['mul3']),
                intval($config['mul4']));
            list($expire_block_no, $settle_block_no, $nextround_block_no) = array($config['expire'], $config['settleexpire'],
                $config['nextturn']);
            $ctime       = time();
            $start_block = 0;
            $settle_time = 0;
            $endtime     = 0;
            $sql         = "insert HIGH_PRIORITY into " . TGuessJewelRound::tableName() .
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

            $sql = 'insert HIGH_PRIORITY into ' . TGameGuessJewelTotal::tableName() . "(roundid,turnid,box1in,box2in,box3in,box4in,status,ctime,endtime,resultid,usercount,income)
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

        list($box1chance, $box2chance, $box3chance, $box4chance) = array(floatval($result['box1chance']), floatval($result['box2chance']),
            floatval($result['box3chance']), floatval($result['box4chance']));
        list($mul1, $mul2, $mul3, $mul4) = array(intval($result['mul1']), intval($result['mul2']), intval($result['mul3']),
            intval($result['mul4']));
        list($expire_block_no, $settle_block_no, $nextround_block_no) = array($result['expire_block_no'], $result['settle_block_no'],
            $result['nextround_block_no']);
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
                value(:roundid,:turnid,:box1chance,:box2chance,:box3chance,:box4chance,:mul1,:mul2,:mul3,:mul4,:status,:ctime,:start_block,:expire_block_no,:settle_block_no,:settle_time,:endtime,:resultboxid,:nextround_block_no) ON DUPLICATE KEY UPDATE endtime=0";
            $cmd = $connection->createCommand($sql);
            $cmd->bindParam(":roundid", $roundid);
            $cmd->bindParam(":turnid", $turnid);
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
                  value({$roundid},{$turnid},0,0,0,0,0,{$ctime},0,0,0,0)  ON DUPLICATE KEY UPDATE endtime=0";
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
        list($nextroundid, $nextturnid) = $lastRoundConfig['turnid'] >= TGuessJewelRound::MAXROUNDID ? array($lastRoundConfig['roundid'] + 1,
            1) : array($lastRoundConfig['roundid'], $lastRoundConfig['turnid'] + 1);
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

                                $opbid     = $start_block + $lastguessJewel['expire_block_no'] + 1;
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 获取开奖区块{$opbid}信息\n");
                                $this->waitBlock($opbid);
                                $blockinfo = $this->getHash($opbid);
                                if (!$blockinfo || !$blockinfo['blockHash']) {
                                    $blockinfo = $this->getHash($opbid);
                                    if (!$blockinfo || !$blockinfo['blockHash']) {
                                        $blockinfo = $this->getHash($opbid);
                                        if (!$blockinfo || !$blockinfo['blockHash']) {
                                            $this->log(date('H:i:s') . " \t" . ($step++) . " 获取开奖区块{$opbid}信息失败！\n");
                                            \app\modules\mineraward\models\TSendmail::sendWarningMailNow(["546427000@qq.com"], "error...", "获取开奖区块{$opbid}信息失败，请关注1。。。。。。");
                                            break;
                                        }
                                    }
                                }
                                $blockhash   = $blockinfo['blockHash'];
                                $resultboxid = $this->getResultId2($lastguessJewel, $blockhash);

                                $settlement_block = json_encode($blockinfo);
                                if (!$settlement_block) {
                                    $this->log(date('H:i:s') . " \t" . ($step++) . " 获取开奖区块{$opbid}信息失败！\n");
                                    \app\modules\mineraward\models\TSendmail::sendWarningMailNow(["546427000@qq.com"], "error...", "获取开奖区块{$opbid}信息失败，请关注2。。。。。。");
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

                                $sql        = "select sum(box{$resultboxid}) as sumbox from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid}  AND status=" . TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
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
                                        \app\modules\mineraward\models\TSendmail::sendWarningMailNow(["546427000@qq.com"], "warning", "结算超时1分钟，请关注。。。。。。");
                                    }
                                    $this->log(date('H:i:s') . " \t" . ($step) . "还有{$usercount['cnt']}用户未结算完...等待...\n");
                                    usleep(500000);
                                }

                                $this->log(date('H:i:s') . " \t" . ($step++) . " 结算完成....\n");

                                $this->afterSettlement($roundid, $turnid, $resultboxid); //结算完后其他任务

                                $bgtime          = time();
                                $settle_block_id = $start_block + $lastguessJewel['expire_block_no'] + $lastguessJewel['settle_block_no'];
                                $this->log(date('H:i:s') . " \t" . ($step++) . " 等待获取开始结算区块{$settle_block_id}信息 \n");
                                $this->waitBlock($settle_block_id);

                                if (time() - $bgtime > 30) {
                                    \app\modules\mineraward\models\TSendmail::sendWarningMailNow(["546427000@qq.com"], "error...", "获取区块信息1超时1分钟，请关注。。。。。。");
                                }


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
                                $roundid     = $lastguessJewel['roundid'];
                                $turnid      = $lastguessJewel['turnid'];
                                $resultboxid = $lastguessJewel['resultboxid'];
                                //统计本局结果
                                $sql         = "select SUM(box1) as box1num,SUM(box2) as box2num,SUM(box3) as box3num,SUM(box4) as box4num,
                                    COUNT(userid) as usercount  from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
                                $boxsum      = TGuessJewel::getDb()->createCommand($sql)->queryOne();

                                list($box1in, $box2in, $box3in, $box4in) = $boxsum && count($boxsum) ? [floatval($boxsum['box1num']),
                                    floatval($boxsum['box2num']), floatval($boxsum['box3num']), floatval($boxsum['box4num'])] : [0, 0, 0, 0];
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

                                    $sql       = "select userid,box{$resultboxid} box from " . TGuessJewel::getTableName()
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
                                        $this->log(date('H:i:s') . " \t" . ($step++) . " 系统收支入账....\n");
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
                                list($nextroundid, $nextturnid) = $turnid >= TGuessJewelRound::MAXROUNDID ? array($roundid + 1,
                                    1) : array($roundid, $turnid + 1);
                                $this->createTurn($nextroundid, $nextturnid);

                                $str      = date('H:i:s') . " \t" . ($step++) . " 本局彻底结束\n";
                                $overtime = time();
                                $status   = TGuessJewelRound::STATUS_GAME_OVER;
                                $sql      = "update " . TGuessJewelRound::getTableName() . " set status={$status},endtime={$overtime} WHERE roundid={$roundid} AND turnid={$turnid}";
                                TGuessJewelRound::getDb()->createCommand($sql)->execute();


                                $endmem   = memory_get_usage();
                                $deltamem = round(($endmem - $startmem) / 1024 / 1024, 2);
                                if ($deltamem > 100) {
                                    break;
                                }



                                //新一轮退出脚本，再从定时任务重新启动
//                                if ($lastguessJewel['roundid'] % 20 == 0 && $lastguessJewel['turnid'] == TGuessJewelRound::MAXROUNDID) {
//                                    break;
//                                }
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

                    unset($sql);
                    unset($guessjewelconfig);
                    unset($lastguessJewel);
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

    public function actionSettlement() {
        $startmem = memory_get_usage();
        $time     = time();
        $pid      = getmypid();
        $logfile  = "/data/logs/" . self::GAME_NAME . "_settlement_" . date("Ymd") . "_" . ($pid) . ".log";
        $console  = system('ps -ef|grep php|grep -w mineraward/settlement|wc -l');
        $count    = intval($console);
        if ($count > 3) {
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
            $crystalassetinstance = CrystalAsset::getInstance(CrystalAsset::OSS_CRYSTAL_GAME_JEWEL_GUESS);

            $status = TGuessJewel::STATUS_LOCKED_SETTLEMENTING;
            $sql    = "update " . TGuessJewel::getTableName() . " set pid=:pid where status=:status and pid=0 limit 100";
            $cmd    = TGuessJewel::getDb()->createCommand($sql);
            $cmd->bindParam(":pid", $pid);
            $cmd->bindParam(":status", $status);
            $rd     = $cmd->execute();

            $sql     = "select roundid,turnid,userid,box1,box2,box3,box4 from " . TGuessJewel::getTableName() . " where status=:status and pid=:pid";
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
                    $key     = __METHOD__ . $roundid . "_" . $turnid;
                    $round   = $cache->get($key);
                    if (!$round) {
                        while (true) {
                            $sql   = "select resultmul,resultboxid from " . TGuessJewelRound::getTableName() . " WHERE roundid={$roundid} AND turnid={$turnid} and resultmul>0;";
                            $round = TGuessJewelRound::getDb()->createCommand($sql)->queryOne();
                            if ($round && isset($round['resultboxid']) && isset($round['resultmul'])) {
                                if ($round['resultboxid'] * $round['resultmul']) {
                                    $cache->set($key, json_encode($round), 10);
                                    break;
                                }
                            }
                            usleep(100000);
                            $str = "pid:{$pid}[{$roundid}-{$turnid}]...";
                            $this->log($str, $logfile);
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
                                    $this->log($str, $logfile);
                                    CUtil::writeLog(__FUNCTION__, 0, "用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算失败,应返还{$cost}失败！缘由：" . json_encode($ex->getMessage()), 0, 'error', __METHOD__);
                                } else {
                                    TGameJewelFollow::saveFollow($roundid, $turnid, $item['userid'], 0 - $cost, TGameJewelFollow::TYPE_AWARD_FAILED, isset($r['orderid']) ? $r['orderid'] : '');
                                }
                            }
                        } else {
                            $str = "\n pid:{$pid} 用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算{$cost}失败！缘由：" . json_encode($r) . "\n";
                            $this->log($str, $logfile);
                            CUtil::writeLog(__FUNCTION__, 0, "用户{$item['userid']}在第{$roundid}轮第{$turnid}局结算{$cost}失败！缘由：" . json_encode($r), 0, 'error', __METHOD__);
                        }
                    } else {
                        $st        = TGuessJewel::STATUS_UNREAD_BY_USER;
                        $updatesql = "update " . TGuessJewel::getTableName() . " set status={$st} WHERE roundid={$roundid} AND turnid={$turnid} AND userid={$item['userid']}";
                        TGuessJewel::getDb()->createCommand($updatesql)->execute();
                    }
                }
                unset($alluser);
                unset($crystalassetinstance);
            }

            $lottery = new \app\modules\mineraward\models\LotteryList();
            $lottery->settlement();
            unset($lottery);

            $service = new GXCBlockService();
            $service->getFreshBlockId(true);

            $endtime  = time();
            $endmem   = memory_get_usage();
            $deltamem = round(($endmem - $startmem) / 1024 / 1024, 2);
            if ($deltamem > 50) {
                break;
            }

            $console = system('ps -ef|grep crond|grep -w crond |wc -l');
            $count   = intval($console);
            $this->log("\t crond service...." . $count . " \n", $logfile);
            if ($count < 4) {
                system('systemctl start crond');
            }

            if (YII_ENV_DEV) {
                $console = system('ps -ef|grep redis|grep -w redis |wc -l');
                $count   = intval($console);
                $this->log("\t redis service...." . $count . " \n", $logfile);
                if ($count < 4) {
                    system('systemctl start redis');
                    system('systemctl start redisd');
                    system('systemctl restart redis');
                    system('systemctl restart redisd');
                }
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

    public function actionRebug() {

        $sql = "select * from " . TGuessJewelRound::tableName() . " where settlement_block='false' ";
        $all = TGuessJewelRound::getDb()->createCommand($sql)->queryAll();
        foreach ($all as $id => $value) {
            $step        = 0;
            $start_block = $value['start_block'];
            $roundid     = $value['roundid'];
            $turnid      = $value['turnid'];

            $opbid     = $start_block + $value['expire_block_no'] + 1;
            echo date('H:i:s') . " \t" . ($step++) . "roundid:{$roundid} turnid:{$turnid} 获取开奖区块{$opbid}信息\n";
            $this->waitBlock($opbid);
            $blockinfo = $this->getHash($opbid);
            if (!$blockinfo) {
                continue;
            }
            $blockhash = $blockinfo['blockHash'];

            $crc16     = \app\models\CUtil::genCRC($blockhash);
            $rand      = $crc16 / 65536;
            $resultmul = 2;
            if ($rand <= $value['box1chance']) {
                $resultboxid = 1;
            } elseif ($rand <= ($value['box1chance'] + $value['box2chance'])) {
                $resultboxid = 2;
                $resultmul   = 3;
            } elseif ($rand <= ($value['box1chance'] + $value['box2chance'] + $value['box3chance'])) {
                $resultboxid = 3;
                $resultmul   = 6;
            } elseif ($rand <= ($value['box1chance'] + $value['box2chance'] + $value['box3chance'] + $value['box4chance'])) {
                $resultboxid = 4;
                $resultmul   = 50;
            }

            $settlement_block = json_encode($blockinfo);

            $sql     = "update " . TGuessJewelRound::getTableName() . " set settlement_block=:settlement_block,resultboxid=:resultboxid,resultmul={$resultmul} WHERE roundid=:roundid AND turnid=:turnid";
            $command = TGuessJewelRound::getDb()->createCommand($sql);
            $command->bindParam(':settlement_block', $settlement_block);
            $command->bindParam(':resultboxid', $resultboxid);
            $command->bindParam(':roundid', $roundid);
            $command->bindParam(':turnid', $turnid);
            $command->execute();
            echo date('H:i:s') . " \t" . ($step++) . " 得到开奖结果{$resultboxid}\n";

            TGuessJewel::getDb()->createCommand("update " . TGuessJewel::tableName() . " set pid=0 where roundid={$roundid} and turnid={$turnid}")->execute();
        }
    }

    public function actionRebug3() {
        //结算已经结束，进入返奖、统计、准备下局环境过程
        //轮统计
        // $list = [[290, 51], [281, 87], [281, 96], [282, 15], [282, 57], [285, 80], [250, 82], [280, 84], [252, 40], [278, 18], [278, 96], [279, 14], [280, 22], [280, 30], [280, 80], [280, 85], [280, 95], [281, 11]];
        $list = [[285, 80]];
        foreach ($list as $value) {
            $roundid = $value[0];
            $turnid  = $value[1];
            $sql     = "update " . TGuessJewel::tableName() . " set status=1 where roundid={$roundid} and turnid={$turnid}";
            TGuessJewel::getDb()->createCommand($sql)->execute();
        }
    }

    public function actionRebug4() {
        //结算已经结束，进入返奖、统计、准备下局环境过程
        $sql = "select * from " . TGuessJewelRound::tableName() . " where roundid>880 and resultmul>0;";
        $all = TGuessJewelRound::getDb()->createCommand($sql)->queryAll();
        foreach ($all as $turn) {
            $roundid     = $turn['roundid'];
            $turnid      = $turn['turnid'];
            $resultmul   = $turn['resultmul'];
            $resultboxid = $turn['resultboxid'];
            $sql         = "select * from " . TGuessJewel::tableName() . " where roundid={$roundid} and turnid={$turnid} and income>(box{$resultboxid}*{$resultmul}*1.01)";
            $alldata     = TGuessJewel::getDb()->createCommand($sql)->queryAll();
            foreach ($alldata as $value) {
                echo "{$roundid}-{$turnid}\t {$value['userid']}\n";
            }
        }
    }

    public function actionRebug6() {
        //结算已经结束，进入返奖、统计、准备下局环境过程
        $list = [
            68361 => 6489.81828, 73326 => 5722.90902, 67433 => 4943.83518, 68970 => 4233.37644, 86835 => 4102.3818, 66038 => 2902.23108, 65977 => 2735.199, 65976 => 2694.7008, 66258 => 2294.7795,
            65966 => 2261.061, 68782 => 2249.09514, 66288 => 2175.471, 65960 => 1981.27692, 66026 => 1312.90308, 71771 => 1273.00878, 68515 => 1174.94694, 77015 => 1119.40434, 66323 => 1014.90498,
            66039 => 1000.27962, 73655 => 982.6353, 67252 => 946.60614, 65987 => 944.75052, 73056 => 928.60128, 78776 => 903.63474, 71855 => 872.39808, 69443 => 870.55128, 73824 => 814.54698,
            86419 => 812.16, 66957 => 808.11324, 76147 => 795.89412, 67594 => 790.24608, 74092 => 777.04146, 90894 => 767.87856, 82282 => 764.76312, 86983 => 762.33744, 84311 => 760.77576,
            66293 => 747.39096, 66618 => 743.22, 69943 => 721.64898, 77415 => 709.06374, 66123 => 574.00272, 67400 => 572.82426, 68324 => 526.67928, 68148 => 500.20092, 77951 => 479.03472,
            91115 => 478.0611, 68778 => 423.51192, 68466 => 418.72878, 66499 => 417.7971, 77339 => 413.89056, 66088 => 401.26464, 73241 => 393.4539, 85008 => 389.58912, 67243 => 379.65384,
            66917 => 378.25524, 88773 => 376.24914, 75824 => 368.05932, 70654 => 364.02408, 72213 => 360.15876, 67005 => 359.71056, 77181 => 356.3514, 67508 => 344.03094, 66437 => 327.26736,
            67551 => 323.67474, 77716 => 309.09132, 66640 => 308.78046, 66160 => 308.55078, 69595 => 304.32078, 73068 => 294.05844, 83931 => 280.61874, 89669 => 280.15812, 72875 => 272.6658,
            67311 => 259.74, 69312 => 258.3963, 90622 => 257.3991, 67483 => 247.06764, 68432 => 246.34962, 66498 => 240.8031, 68558 => 232.63704, 71780 => 227.45682, 66180 => 224.262,
            70185 => 220.87764, 76578 => 218.7, 65982 => 217.52892, 66743 => 216.80136, 71790 => 215.54874, 68382 => 213.47136, 70143 => 211.76532, 84594 => 210.49164, 66652 => 204.17562,
            72999 => 201.28104, 82363 => 200.07954, 90550 => 198.71928, 66458 => 198.07452, 72761 => 194.88474, 68093 => 194.21856, 75653 => 193.36554, 73861 => 188.01756, 67811 => 185.16438,
            71464 => 180.80856, 71031 => 179.52696, 76043 => 176.66658, 93447 => 170.75502, 68546 => 164.87982, 66703 => 158.75892, 66305 => 158.41674, 90049 => 154.58904, 68025 => 153.70182,
            70822 => 153.44982, 89655 => 149.14332, 73987 => 145.73268, 66654 => 140.74308, 67315 => 136.21338, 66256 => 135.53964, 92547 => 132.354, 68287 => 129.01014, 82862 => 128.97072,
            69372 => 128.09412, 78742 => 126.26658, 70853 => 126.16902, 81422 => 120.01806, 69124 => 118.57212, 70424 => 118.51632, 70548 => 118.07856, 66745 => 116.58582, 66352 => 116.05716,
            77347 => 114.0975, 66679 => 111.46428, 66732 => 110.07738, 67382 => 105.88752, 72219 => 104.19822, 76727 => 102.22524, 68188 => 101.40966, 69167 => 100.34838, 66186 => 99.02682,
            68445 => 97.37982, 72602 => 97.36614, 66144 => 97.0272, 66041 => 91.1754, 85770 => 90.82656, 69572 => 89.99604, 70055 => 89.2926, 86127 => 87.59322, 69555 => 87.5007, 68276 => 87.29928,
            90105 => 86.0508, 78829 => 82.98, 90007 => 81.70182, 77430 => 80.8947, 83189 => 80.50338, 90588 => 77.77098, 69225 => 73.61982, 77815 => 73.53846, 70954 => 73.0332, 66493 => 71.60184,
            72392 => 70.72506, 87546 => 70.2486, 81137 => 70.13142, 69634 => 70.12242, 70797 => 65.35836, 87971 => 63.86328, 66274 => 61.49538, 67207 => 61.0551, 91914 => 60.83838, 73189 => 60.81408,
            72551 => 60.3846, 93042 => 59.72904, 76049 => 59.21946, 66872 => 59.04036, 90357 => 56.8062, 68205 => 55.8126, 68835 => 55.25928, 67867 => 54.97632, 67580 => 54.513, 66754 => 54.34704,
            81347 => 54.27666, 69399 => 53.99928, 70246 => 53.99622, 72628 => 53.91378, 73411 => 53.88822, 66331 => 53.86536, 70180 => 53.41176, 72601 => 53.10216, 66257 => 52.55316, 77216 => 52.01982,
            85719 => 51.87654, 76765 => 51.8256, 78296 => 51.3792, 92030 => 51.29856, 72599 => 51.19956, 75771 => 51.11982, 69315 => 50.19318, 67608 => 49.76586, 71767 => 49.2102, 67638 => 49.15566,
            66114 => 48.17214, 83850 => 47.79216, 68355 => 45.89514, 79694 => 45.2043, 72604 => 45.16686, 69526 => 44.79948, 70165 => 44.11926, 70273 => 43.8984, 68309 => 43.61292, 66080 => 43.46442,
            69099 => 42.81516, 92952 => 41.84856, 80711 => 41.58, 92873 => 40.75722, 72207 => 40.67856, 71729 => 39.7791, 66786 => 38.70054, 66003 => 38.67858, 67615 => 38.42964, 80105 => 38.29176,
            89894 => 37.86228, 66094 => 37.77804, 93884 => 37.56438, 67643 => 37.008, 70019 => 36.89964, 72561 => 36.71982, 88511 => 36.35946, 91304 => 35.99982, 89506 => 35.81946, 68137 => 35.81514,
            69358 => 35.68554, 71432 => 35.48178, 76596 => 34.52364, 75213 => 33.95196, 68333 => 33.6591, 68319 => 32.76018, 69288 => 32.57982, 72788 => 32.31018, 74545 => 32.09688, 66371 => 31.70862,
            67711 => 31.49982, 66035 => 31.16322, 92711 => 30.5271, 75765 => 30.46554, 71537 => 29.84832, 75156 => 29.8197, 66416 => 29.81448, 89852 => 29.54124, 73235 => 29.1546, 65991 => 29.10744,
            66276 => 28.94094, 70431 => 28.89018, 86910 => 28.07982, 92066 => 27.71676, 68427 => 27.27828, 68536 => 27.2448, 68380 => 27.17658, 76209 => 26.89902, 76039 => 26.37, 90423 => 26.25228,
            70788 => 25.52778, 74405 => 25.3134, 72644 => 24.82182, 70978 => 24.64758, 66388 => 24.40836, 66244 => 23.4396, 86134 => 22.85946, 66615 => 22.67838, 72461 => 22.31856, 68288 => 21.95586,
            74881 => 21.24702, 69140 => 21.01788, 85838 => 20.62926, 67604 => 20.37474, 68583 => 20.1825, 79875 => 19.7334, 76853 => 19.63836, 88399 => 19.3599, 89697 => 19.31112, 92346 => 18.80118,
            66316 => 18.7074, 73996 => 18.6435, 92533 => 18.48618, 68592 => 18.16416, 87608 => 18.08154, 93363 => 17.99856, 66262 => 17.9892, 66365 => 17.97138, 66350 => 17.9208, 69560 => 17.88912,
            68920 => 17.82, 89491 => 17.81838, 75697 => 17.79984, 91294 => 17.71128, 66268 => 17.6112, 67242 => 17.469, 68190 => 17.27946, 91343 => 17.22978, 90174 => 17.16012, 73718 => 16.74,
            90095 => 16.5069, 77617 => 16.48926, 66504 => 16.28316, 70605 => 16.15896, 92794 => 16.09542, 66085 => 15.62508, 66011 => 15.5988, 87744 => 15.45984, 69040 => 15.29946, 66647 => 14.75964,
            67097 => 14.58, 71563 => 14.56758, 76585 => 14.20164, 72608 => 14.03784, 75155 => 13.85964, 76962 => 13.71924, 90657 => 13.59324, 67595 => 13.4991, 88633 => 13.40856, 73825 => 13.27662,
            66750 => 13.17762, 66956 => 13.176, 71603 => 13.149, 66046 => 13.11786, 90519 => 12.546, 66122 => 12.49254, 66522 => 12.393, 70970 => 12.31164, 66152 => 12.01986, 80833 => 11.95164,
            66188 => 11.72052, 93303 => 11.68254, 92225 => 11.58192, 66247 => 11.50074, 74837 => 11.3166, 68595 => 10.99332, 76619 => 10.80018, 80152 => 10.79928, 65959 => 10.74078, 68600 => 10.73988,
            68608 => 10.701, 77388 => 10.6956, 91560 => 10.24056, 93194 => 10.1592, 76849 => 10.09854, 87462 => 9.7749, 66730 => 9.73764, 67281 => 9.68958, 73240 => 9.52578, 93570 => 9.3465,
            88979 => 9.3456, 67109 => 9.1188, 89250 => 9.0486, 89400 => 8.99928, 91984 => 8.9991, 74634 => 8.99712, 70119 => 8.98128, 65958 => 8.93934, 71009 => 8.9208, 69619 => 8.8596,
            87483 => 8.8146, 66610 => 8.7984, 69432 => 8.775, 89051 => 8.63838, 66686 => 8.5941, 66569 => 8.56404, 86908 => 8.46, 90546 => 7.8741, 67813 => 7.65054, 67871 => 7.39836, 84168 => 7.3404,
            73853 => 7.2342, 66544 => 7.2, 66317 => 7.16886, 91879 => 7.05366, 91008 => 7.0416, 66946 => 7.01856, 70784 => 6.9444, 65957 => 6.89148, 69914 => 6.86286, 82991 => 6.77214, 68253 => 6.73218,
            90570 => 6.7302, 77977 => 6.6123, 66432 => 6.3414, 67896 => 6.17976, 81966 => 6.08796, 86477 => 5.8536, 78078 => 5.6817, 73952 => 5.5728, 85538 => 5.4702, 75968 => 5.382, 71005 => 5.33142,
            77678 => 5.2425, 91238 => 5.1543, 68572 => 5.1381, 66083 => 5.1111, 72050 => 5.04, 67927 => 4.9788, 73531 => 4.887, 68053 => 4.85874, 89854 => 4.8375, 82663 => 4.7511, 71595 => 4.6881,
            80652 => 4.6512, 78090 => 4.54896, 74944 => 4.5027, 88085 => 4.4991, 66727 => 4.4514, 70572 => 4.4379, 66785 => 4.4235, 69299 => 4.32, 88584 => 4.30848, 71036 => 4.08618, 83796 => 4.04874,
            89226 => 3.96558, 86770 => 3.96, 90114 => 3.9591, 81197 => 3.9456, 87610 => 3.8808, 69963 => 3.81474, 71053 => 3.7908, 84766 => 3.78, 66385 => 3.77874, 66746 => 3.73374, 79354 => 3.6,
            86478 => 3.58524, 66613 => 3.564, 77997 => 3.537, 68620 => 3.5289, 71450 => 3.44772, 73196 => 3.4245, 66192 => 3.4146, 66056 => 3.39768, 65984 => 3.38112, 68921 => 3.3066, 68637 => 3.2364,
            66454 => 3.2328, 67377 => 3.1518, 83405 => 3.0537, 87037 => 3.0402, 91422 => 2.9052, 92402 => 2.88, 69928 => 2.88, 66042 => 2.8584, 69439 => 2.8503, 72315 => 2.8458, 71816 => 2.835,
            88628 => 2.8062, 79353 => 2.72376, 75705 => 2.7, 75551 => 2.6451, 66418 => 2.6415, 68244 => 2.6118, 66318 => 2.6064, 92484 => 2.5893, 66176 => 2.52, 71670 => 2.52, 71806 => 2.4408,
            79495 => 2.4381, 78804 => 2.43, 83397 => 2.43, 90394 => 2.3976, 93242 => 2.3418, 90941 => 2.34, 75443 => 2.33874, 82083 => 2.3193, 68366 => 2.3022, 80345 => 2.20536, 66514 => 2.1978,
            93214 => 2.1951, 70406 => 2.1807, 72399 => 2.1663, 73437 => 2.1618, 74470 => 2.15982, 71500 => 2.151, 72252 => 2.0934, 79191 => 2.08512, 82074 => 2.0745, 66719 => 2.04786, 73226 => 2.0439,
            71184 => 2.01492, 66017 => 2.01492, 91902 => 1.97892, 71895 => 1.97874, 75034 => 1.9611, 66478 => 1.94364, 84991 => 1.9332, 73076 => 1.9224, 69366 => 1.9188, 79227 => 1.8567, 65961 => 1.8
        ];


        $list2 = [
            69223 => 2500.66, 86835 => 1492.262, 88773 => 1183.935, 68361 => 950.632, 90894 => 909.879, 73824 => 494.425, 73241 => 465.547, 66640 => 363.245, 71771 => 329.372,
            93447 => 238.922, 66957 => 219.504, 77181 => 207.209, 65966 => 140.076, 82282 => 127.872, 85008 => 110.015, 92030 => 110.01, 76147 => 107.735, 68432 => 74.499, 73861 => 65.09,
            73617 => 35.747, 83850 => 31.515, 66258 => 20.72, 80105 => 20.357, 69595 => 18.659, 76962 => 17.978, 81422 => 11.945, 66917 => 9.663, 67433 => 9.508, 93168 => 7.759, 69943 => 6.175,
            68558 => 5.088, 69835 => 4.135, 93570 => 3, 83931 => 2.297, 65987 => 2.06, 66038 => 2, 93931 => 1.545, 68053 => 1.468, 94122 => 0.62
        ];

        foreach ($list as $userid => $value) {
            $sql = "select * from " . \app\modules\mineraward\models\CollectRecord::tableName() . " where type=5 and ctime> unix_timestamp('2019-04-03 10:00:00') and userid={$userid} and floor(amount)=floor({$value})";
            $r   = \app\modules\mineraward\models\CollectRecord::getDb()->createCommand($sql)->queryOne();
            if ($r && $r['userid']) {
                unset($list[$userid]);
            }
        }

        foreach ($list2 as $userid => $value) {
            $sql = "select * from " . \app\modules\mineraward\models\CollectRecord::tableName() . " where type=5  and ctime> unix_timestamp('2019-04-03 10:00:00') and userid={$userid} and floor(amount)=floor({$value})";
            $r   = \app\modules\mineraward\models\CollectRecord::getDb()->createCommand($sql)->queryOne();
            if ($r && $r['userid']) {
                unset($list2[$userid]);
            }
        }
        foreach ($list as $userid => $value) {
            echo "$userid => $value \n";
        }

        foreach ($list2 as $userid => $value) {
            echo "$userid => $value \n";
        }
    }

}
