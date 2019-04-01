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

    public function actionRebug5() {
        //结算已经结束，进入返奖、统计、准备下局环境过程
        $list  = [
            68361 => 22017.607, 86835 => 15482.944, 68970 => 8213.939, 73326 => 7941.631, 76147 => 7226.525, 86983 => 6492.721, 71771 => 6115.911, 73824 => 4532.166, 68782 => 4481.357, 91115 => 4287.222, 90894 => 3683.79, 82282 => 3404.595, 66323 => 3170.947, 68515 => 3159.849, 67483 => 3115.548, 77015 => 3113.667, 65966 => 2530.017, 77415 => 2405.308, 77181 => 2311.724, 66640 => 2073.089, 67243 => 1961.978, 73241 => 1944.18, 66917 => 1862.29, 90622 => 1839.084, 83931 => 1803.514, 74092 => 1737.999, 68324 => 1457.002, 66293 => 1438.799, 66957 => 1296.196, 90007 => 1246.313, 68778 => 1236.82, 66038 => 1199.451, 89655 => 1127.334, 85008 => 1112.165, 90550 => 1103.996, 67433 => 1045.806, 67811 => 1028.691, 71464 => 1003.932, 66039 => 1003.548, 69443 => 965.997, 69781 => 965.4, 67005 => 912.495, 69595 => 892.652, 90049 => 858.828, 92547 => 817, 84311 => 805.039, 68432 => 745.614, 73861 => 681.326, 89664 => 680.38, 75824 => 646.647, 73068 => 592.37, 72875 => 588.222, 90588 => 576.621, 93447 => 566.317, 66498 => 565.023, 92030 => 522.869, 83189 => 503.819, 66618 => 490.003, 90105 => 478.06, 93884 => 471.667, 76727 => 449.528, 66258 => 448.025, 72219 => 446.946, 66160 => 356.328, 91914 => 337.991, 92225 => 336.824, 66026 => 333.878, 93042 => 331.828, 78742 => 323.896, 65987 => 318.993, 90357 => 315.59, 67638 => 313.879, 69167 => 297, 73056 => 294.854, 70822 => 292.995, 70797 => 263.75, 69560 => 263.001, 83850 => 233.997, 69315 => 232.91, 92952 => 232.492, 80711 => 230, 70055 => 228.344, 73411 => 226.762, 67551 => 224.781, 92873 => 224.679, 66080 => 221.743, 72644 => 220.023, 89894 => 205.263, 67615 => 201.018, 67643 => 200.47, 91304 => 199.999, 77339 => 187.996, 92066 => 187.072, 92711 => 169.595, 89852 => 162.587, 77347 => 161.694, 70431 => 160.501, 86910 => 155.204, 78296 => 152.943, 90423 => 151.346
        ];
        $list2 = [
            65960 => 100, 65966 => 3708.43, 65987 => 107.96, 66026 => 200, 66038 => 505, 66039 => 593.829, 66114 => 20, 66136 => 506.09, 66160 => 152.32, 66258 => 2562.586, 66293 => 290.59, 66323 => 641.15, 66618 => 100, 66632 => 117.94, 66640 => 671.419, 66746 => 4.4, 66957 => 400.71, 67005 => 383.46, 67242 => 13.66, 67243 => 867.779, 67433 => 500, 67483 => 707.045, 67564 => 1.5, 68253 => 33.6, 68267 => 1, 68324 => 100, 68361 => 6196.772, 68515 => 100, 68782 => 100, 68970 => 1345.82, 69223 => 9235.713, 69443 => 200, 69560 => 140.25, 69595 => 350.4, 69781 => 800, 69912 => 43, 71754 => 26, 71771 => 8212.24, 72750 => 47.5, 73056 => 100, 73068 => 10.64, 73241 => 1319.729, 73326 => 514.89, 73824 => 1015.38, 73861 => 29.99, 74092 => 100, 75824 => 23.06, 76147 => 2283.084, 76962 => 44.52, 77015 => 100, 77181 => 339.42, 77415 => 262.65, 80105 => 5.16, 81422 => 101.18, 82282 => 1932.662, 82601 => 354.52, 83189 => 3.06, 84168 => 19.95, 84311 => 200, 85008 => 111.89, 86835 => 563.99, 86983 => 1231.33, 88773 => 1020.213, 89655 => 305.395, 89664 => 805.89, 89669 => 100, 89854 => 35.54, 90007 => 723.461, 90174 => 47.28, 90423 => 5.5, 90588 => 144.56, 90894 => 0.8, 90941 => 13, 91115 => 1102.851, 91259 => 6.03, 91294 => 19, 91458 => 34.83, 91718 => 19.99, 91902 => 69.4, 91992 => 24.05, 92030 => 347.887, 92066 => 41.11, 92225 => 272.48, 92346 => 43.84, 92794 => 41.57, 93884 => 262.976
        ];

        foreach ($list as $userid => $value) {
            if (isset($list2[$userid])) {
                $list[$userid] = $list[$userid] - $list2[$userid];
            }
        }
        arsort($list);
        foreach ($list as $key => $val) {
            echo "{$key}=>{$val},\n";
        }
    }

}
