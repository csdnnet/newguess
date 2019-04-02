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
            68361 => 45018.318, 73326 => 34181.429, 67433 => 29081.751, 68970 => 25846.578, 86835 => 24846.8, 66038 => 17197.906, 66258 => 16300.361, 71771 => 16078.511, 68782 => 14119.073, 66288 => 12685.95, 66026 => 7693.906, 68515 => 7491.373, 76147 => 7199.018, 77015 => 6620.213, 66323 => 6532.411, 65966 => 6469.431, 66039 => 6350.938, 82282 => 6328.446, 86983 => 5992.638, 69223 => 5968.73, 73655 => 5959.085, 73824 => 5892.241, 65987 => 5583.574, 73056 => 5259.896, 67252 => 5258.923, 66957 => 5250.728, 78776 => 5220.193, 69443 => 5112.896, 74092 => 4961.587, 71855 => 4846.656, 90894 => 4634.992, 66293 => 4557.562, 86419 => 4512, 84311 => 4426.532, 77415 => 4416.093, 67594 => 4390.256, 66618 => 4329, 69943 => 4209.161, 91115 => 4077.136, 73241 => 3567.984, 88773 => 3503.486, 66123 => 3388.904, 67400 => 3182.357, 67243 => 3086.367, 68324 => 3025.996, 68148 => 2978.894, 77951 => 2861.304, 68778 => 2565.444, 69595 => 2564.071, 66640 => 2526.966, 68466 => 2526.271, 77181 => 2516.35, 67005 => 2381.852, 85008 => 2376.274, 66499 => 2321.095, 67483 => 2320.443, 77339 => 2299.392, 66917 => 2287.618, 66088 => 2229.248, 67508 => 2111.283, 75824 => 2067.834, 70654 => 2022.356, 72213 => 2000.882, 66437 => 1918.152, 67551 => 1899.193, 66160 => 1866.491, 83931 => 1739.293, 77716 => 1717.174, 89669 => 1656.434, 73068 => 1644.298, 72875 => 1614.81, 90622 => 1613.895, 68432 => 1443.109, 67311 => 1443, 69312 => 1435.535, 66498 => 1405.795, 68558 => 1392.428, 71780 => 1363.649, 66180 => 1245.9, 70185 => 1227.098, 76578 => 1215, 65982 => 1208.494, 66743 => 1204.452, 71790 => 1197.493, 68382 => 1185.952, 90007 => 1177.36, 70143 => 1176.474, 84594 => 1169.398, 73861 => 1150.622, 66652 => 1134.309, 89655 => 1133.969, 72999 => 1118.228, 82363 => 1111.553, 81422 => 1108.947, 65960 => 1107.094, 90550 => 1103.996, 66458 => 1100.414, 72761 => 1082.693, 68093 => 1078.992, 75653 => 1074.253, 67811 => 1028.691, 71464 => 1004.492, 71031 => 997.372, 76043 => 981.481, 93447 => 948.639, 68546 => 915.999, 66703 => 893.994, 66305 => 880.093, 90049 => 858.828, 68025 => 853.899, 70822 => 852.499, 92547 => 817, 73987 => 809.626, 66654 => 781.906, 67315 => 756.741, 66256 => 752.998, 68287 => 716.723, 82862 => 716.504, 69372 => 711.634, 78742 => 701.481, 70853 => 700.939, 69124 => 658.734, 70424 => 658.424, 70548 => 655.992, 66745 => 647.699, 66352 => 644.762, 77347 => 633.875, 92030 => 632.879, 89664 => 620.371, 66679 => 619.246, 66732 => 611.541, 67382 => 588.264, 72219 => 578.879, 90588 => 576.621, 76727 => 567.918, 68188 => 563.387, 69167 => 557.491, 66186 => 550.149, 68445 => 540.999, 72602 => 540.923, 66144 => 539.04, 66041 => 506.53, 85770 => 504.592, 69572 => 499.978, 70055 => 496.07, 86127 => 486.629, 69555 => 486.115, 68276 => 484.996, 90105 => 478.06, 93884 => 471.667, 78829 => 461, 83189 => 450.301, 77430 => 449.415, 69225 => 408.999, 77815 => 408.547, 70954 => 405.74, 66493 => 397.788, 72392 => 392.917, 87546 => 390.27, 81137 => 389.619, 69634 => 389.569, 70797 => 363.102, 87971 => 354.796, 66274 => 341.641, 67207 => 339.195, 91914 => 337.991, 73189 => 337.856, 92225 => 336.824, 72551 => 336.47, 93042 => 331.828, 76049 => 328.997, 66872 => 328.002, 90357 => 315.59, 68205 => 310.07, 68835 => 306.996, 67867 => 305.424, 67580 => 302.85, 66754 => 301.928, 81347 => 301.537, 69399 => 299.996, 70246 => 299.979, 72628 => 299.521, 73411 => 299.379, 66331 => 299.252, 70180 => 296.732, 72601 => 295.012, 66257 => 291.962, 77216 => 288.999, 85719 => 288.203, 76765 => 287.92, 66114 => 287.623, 78296 => 285.44, 72599 => 284.442, 75771 => 283.999, 67638 => 281.087, 69315 => 278.851, 67608 => 276.477, 71767 => 273.39, 83850 => 265.512, 68355 => 254.973, 79694 => 251.135, 72604 => 250.927, 69526 => 248.886, 70165 => 245.107, 70273 => 243.88, 68309 => 242.294, 66080 => 241.469, 69560 => 239.634, 69099 => 237.862, 92952 => 232.492, 80711 => 231, 92873 => 226.429, 72207 => 225.992, 71729 => 220.995, 80105 => 218.892, 66786 => 215.003, 66003 => 214.881, 67615 => 213.498, 89894 => 210.346, 66094 => 209.878, 67643 => 205.6, 70019 => 204.998, 72561 => 203.999, 88511 => 201.997, 91304 => 199.999, 89506 => 198.997, 68137 => 198.973, 69358 => 198.253, 71432 => 197.121, 92066 => 195.092, 76596 => 191.798, 75213 => 188.622, 68333 => 186.995, 68319 => 182.001, 69288 => 180.999, 72788 => 179.501, 74545 => 178.316, 75263 => 178.253, 66371 => 176.159, 67711 => 174.999, 66035 => 173.129, 75765 => 172.253, 92711 => 169.595, 71537 => 165.824, 75156 => 165.665, 66416 => 165.636, 89852 => 164.118, 73235 => 161.97, 65991 => 161.708, 66276 => 160.783, 70431 => 160.501, 86910 => 155.999, 68427 => 151.546, 68536 => 151.36, 90423 => 151.346, 68380 => 150.981, 76209 => 149.439, 92346 => 148.291, 76039 => 146.5, 90174 => 142.614, 70788 => 141.821, 74405 => 140.63, 72644 => 137.899, 70978 => 136.931, 66388 => 135.602, 92794 => 130.989, 88399 => 130.555, 66244 => 130.22, 86134 => 126.997, 66615 => 125.991, 72461 => 123.992, 68288 => 121.977, 76962 => 120.738, 69978 => 118.993, 74881 => 118.039, 91294 => 117.396, 69140 => 116.766, 85838 => 114.607, 67604 => 113.193, 68583 => 112.125, 67242 => 110.71, 79875 => 109.63, 76853 => 109.102, 89697 => 107.284, 66316 => 103.93, 73996 => 103.575, 92533 => 102.701, 68592 => 100.912, 87608 => 100.453, 93363 => 99.992, 66262 => 99.94, 66365 => 99.841, 66350 => 99.56, 68920 => 99, 89491 => 98.991, 75697 => 98.888, 66268 => 97.84, 68190 => 95.997, 91343 => 95.721, 73718 => 93, 90095 => 91.705, 77617 => 91.607, 66504 => 90.462, 70605 => 89.772, 66085 => 86.806, 66011 => 86.66, 87744 => 85.888, 69040 => 84.997, 66647 => 81.998, 67097 => 81, 71563 => 80.931, 91902 => 80.394, 76585 => 78.898, 72608 => 77.988, 75155 => 76.998, 90657 => 75.518, 67595 => 74.995, 88633 => 74.492, 66750 => 74.209, 73825 => 73.759, 66956 => 73.2, 71603 => 73.05, 66046 => 72.877, 68253 => 71.001, 90519 => 69.7, 66122 => 69.403, 66522 => 68.85, 70970 => 68.398, 66152 => 66.777, 80833 => 66.398, 66188 => 65.114, 93303 => 64.903, 66247 => 63.893, 74837 => 62.87, 89854 => 62.415, 68595 => 61.074, 84168 => 60.73, 76619 => 60.001, 80152 => 59.996, 65959 => 59.671, 68600 => 59.666, 68608 => 59.45, 77388 => 59.42, 91560 => 56.892, 93194 => 56.44, 76849 => 56.103, 87462 => 54.305, 66730 => 54.098, 67281 => 53.831, 73240 => 52.921, 93570 => 51.925, 88979 => 51.92, 67109 => 50.66, 89250 => 50.27, 89400 => 49.996, 91984 => 49.995, 74634 => 49.984, 70119 => 49.896, 65958 => 49.663, 71009 => 49.56, 69619 => 49.22, 87483 => 48.97, 66610 => 48.88, 69432 => 48.75, 89051 => 47.991, 66686 => 47.745, 66569 => 47.578, 86908 => 47, 90546 => 43.745, 67813 => 42.503, 67871 => 41.102, 73853 => 40.19, 66544 => 40, 66317 => 39.827, 91879 => 39.187, 91008 => 39.12, 66946 => 38.992, 70784 => 38.58, 65957 => 38.286, 69914 => 38.127, 82991 => 37.623, 90570 => 37.39, 77977 => 36.735, 66432 => 35.23, 67896 => 34.332, 81966 => 33.822, 86477 => 32.52, 78078 => 31.565, 73952 => 30.96, 85538 => 30.39, 75968 => 29.9, 71005 => 29.619, 77678 => 29.125, 91238 => 28.635, 68572 => 28.545, 66083 => 28.395, 72050 => 28, 67927 => 27.66, 73531 => 27.15, 68053 => 26.993, 82663 => 26.395, 71595 => 26.045, 90941 => 26, 80652 => 25.84, 78090 => 25.272, 66746 => 25.143, 74944 => 25.015, 88085 => 24.995, 66727 => 24.73, 70572 => 24.655, 66785 => 24.575, 69299 => 24, 88584 => 23.936, 79354 => 23, 71036 => 22.701, 83796 => 22.493, 89226 => 22.031, 86770 => 22, 90114 => 21.995, 81197 => 21.92, 87610 => 21.56, 69963 => 21.193, 71053 => 21.06, 84766 => 21, 66385 => 20.993, 86478 => 19.918, 66613 => 19.8, 77997 => 19.65, 68620 => 19.605, 71450 => 19.154, 73196 => 19.025, 66192 => 18.97, 66056 => 18.876, 65984 => 18.784, 68921 => 18.37, 68637 => 17.98, 66454 => 17.96, 67377 => 17.51, 83405 => 16.965, 87037 => 16.89, 91422 => 16.14, 69928 => 16, 92402 => 16, 66042 => 15.88, 69439 => 15.835, 72315 => 15.81, 71816 => 15.75, 88628 => 15.59, 79353 => 15.132, 75705 => 15, 75551 => 14.695, 66418 => 14.675, 68244 => 14.51, 66318 => 14.48, 92484 => 14.385, 71670 => 14, 66176 => 14, 71806 => 13.56, 79495 => 13.545, 78804 => 13.5, 83397 => 13.5, 90394 => 13.32, 93242 => 13.01, 75443 => 12.993, 65976 => 12.97, 82083 => 12.885, 68366 => 12.79, 80345 => 12.252, 66514 => 12.21, 93214 => 12.195, 70406 => 12.115, 72399 => 12.035, 73437 => 12.01, 74470 => 11.999, 71500 => 11.95, 72252 => 11.63, 79191 => 11.584, 82074 => 11.525, 66719 => 11.377, 73226 => 11.355, 71184 => 11.194, 66017 => 11.194, 71895 => 10.993, 75034 => 10.895, 66478 => 10.798, 84991 => 10.74, 73076 => 10.68, 69366 => 10.66, 81381 => 10.53, 79227 => 10.315, 65961 => 10, 90620 => 9.999, 77485 => 9.995, 67584 => 9.95, 66342 => 9.945, 76068 => 9.855, 74994 => 9.815, 77037 => 9.791, 66682 => 9.73, 90066 => 9.725, 68328 => 9.69, 71256 => 9.685, 70673 => 9.68, 72194 => 9.646, 68940 => 9.625, 67333 => 9.62, 81500 => 9.61, 90578 => 9.595, 68632 => 9.577, 84308 => 9.265, 66113 => 9.18, 66859 => 9.1, 73577 => 9.09, 66631 => 9.04, 71724 => 9, 66948 => 8.997, 74228 => 8.935, 93221 => 8.8, 79338 => 8.775, 68267 => 8.753, 78073 => 8.71, 92452 => 8.665, 67815 => 8.65, 71315 => 8.62, 84951 => 8.59, 66628 => 8.48, 83897 => 8.355, 69495 => 8.315, 82336 => 8.15, 68587 => 8.141, 90090 => 8.085, 66669 => 8.075, 80713 => 8.075, 91647 => 8, 88627 => 8, 78368 => 8, 70792 => 7.975, 93041 => 7.975, 89646 => 7.935, 92496 => 7.92, 75436 => 7.89, 66638 => 7.79, 91259 => 7.772, 68143 => 7.755, 71494 => 7.68, 75645 => 7.645, 88347 => 7.56, 66321 => 7.4, 92944 => 7.375, 73744 => 7.18, 88057 => 7.125, 78593 => 7.02, 73567 => 7, 68735 => 7, 79723 => 7, 83533 => 6.992, 91010 => 6.936, 87487 => 6.866, 88794 => 6.83, 89832 => 6.695, 77842 => 6.63, 92404 => 6.612, 76725 => 6.59, 85366 => 6.581, 66269 => 6.575, 88503 => 6.55, 65979 => 6.55, 78575 => 6.495, 68411 => 6.28, 92860 => 6.154, 84399 => 6.15, 82942 => 6.15, 66593 => 6.15, 66009 => 6.12, 72061 => 6, 78630 => 6, 71151 => 6, 77563 => 6, 93261 => 5.999, 90290 => 5.995, 93236 => 5.992, 75129 => 5.98, 81261 => 5.95, 76015 => 5.905, 93223 => 5.845, 69786 => 5.827, 88667 => 5.78, 91692 => 5.77, 66138 => 5.725, 68952 => 5.67, 69919 => 5.661, 67013 => 5.63, 90327 => 5.585, 93263 => 5.55, 71607 => 5.545, 66710 => 5.51, 81919 => 5.5, 76557 => 5.452, 86945 => 5.3, 71993 => 5.285, 89593 => 5.2, 69203 => 5.04, 90643 => 5.02, 73310 => 5, 89873 => 5, 74236 => 5, 87724 => 5, 67559 => 5, 66598 => 5, 82678 => 5, 91552 => 5, 79590 => 5, 86479 => 5, 85833 => 4.999, 71984 => 4.997, 79639 => 4.993, 66695 => 4.99, 66599 => 4.985, 71437 => 4.83, 72486 => 4.83, 66909 => 4.825, 66089 => 4.82, 89486 => 4.82, 73521 => 4.755, 78392 => 4.75, 78613 => 4.74, 74242 => 4.68, 93591 => 4.68, 69154 => 4.68, 93584 => 4.665, 72170 => 4.65, 68199 => 4.63, 73385 => 4.6, 68299 => 4.575, 92656 => 4.56, 92712 => 4.56, 74462 => 4.56, 91062 => 4.525, 81096 => 4.51, 87687 => 4.5, 70084 => 4.495, 67895 => 4.447, 71753 => 4.21, 71878 => 4.205, 69332 => 4.12, 69895 => 4.12, 68597 => 4.1, 67721 => 4.09, 79228 => 4.06, 91501 => 4.06, 66799 => 4.06, 84769 => 4.03, 92168 => 4, 72460 => 4, 71062 => 4, 84752 => 4, 69759 => 4, 87122 => 4, 66073 => 4, 82354 => 4, 81842 => 4, 89987 => 4, 67411 => 4, 86480 => 3.995, 90510 => 3.995, 85251 => 3.92, 67516 => 3.92, 67549 => 3.92, 67629 => 3.9, 84031 => 3.86, 68598 => 3.852, 82342 => 3.845, 82388 => 3.815, 67578 => 3.8, 68649 => 3.77, 89297 => 3.735, 74253 => 3.725, 66916 => 3.718, 88103 => 3.68, 74772 => 3.675, 81287 => 3.65, 80747 => 3.585, 69428 => 3.56, 80618 => 3.56, 80874 => 3.56, 67849 => 3.545, 77976 => 3.545, 66444 => 3.535, 78603 => 3.53, 67564 => 3.518, 72662 => 3.51, 89887 => 3.494, 71774 => 3.493, 77623 => 3.47, 85351 => 3.42, 88409 => 3.333, 84070 => 3.24, 90058 => 3.225, 72177 => 3.15, 87881 => 3.12, 87145 => 3.09, 82846 => 3.07, 74874 => 3.06, 68901 => 3.06, 79409 => 3.05, 67532 => 3.045, 76717 => 3.03, 66044 => 3.03, 83439 => 3, 79421 => 3, 85715 => 3, 70813 => 3, 73486 => 3, 81606 => 3, 83217 => 3, 91483 => 3, 65962 => 3, 86964 => 3, 92269 => 3, 66168 => 3, 69969 => 3, 71438 => 3, 72747 => 3, 84284 => 3, 72759 => 3, 72000 => 3, 81274 => 3, 66149 => 3, 91511 => 2.995, 83986 => 2.986, 90652 => 2.925, 76534 => 2.915, 78442 => 2.895, 68831 => 2.892, 72507 => 2.882, 71550 => 2.848, 77278 => 2.84, 80823 => 2.83, 87449 => 2.79, 78749 => 2.785, 71374 => 2.78, 70749 => 2.77, 85665 => 2.73, 77462 => 2.695, 73719 => 2.68, 69076 => 2.665, 73632 => 2.665, 89503 => 2.635, 89883 => 2.62, 92889 => 2.62, 86035 => 2.605, 82970 => 2.6, 86805 => 2.56, 71021 => 2.56, 92552 => 2.56, 90098 => 2.53, 70723 => 2.53, 88676 => 2.52, 70518 => 2.505, 77320 => 2.5, 88587 => 2.5, 76453 => 2.43, 72234 => 2.4, 67491 => 2.39, 66973 => 2.385, 72425 => 2.33, 86636 => 2.32, 84466 => 2.28, 79482 => 2.231, 72606 => 2.225, 68601 => 2.195, 80597 => 2.15, 67956 => 2.12, 92924 => 2.12, 66133 => 2.075, 84137 => 2.06, 81286 => 2.06, 86840 => 2.06, 74774 => 2.06, 77959 => 2.045, 79286 => 2.03, 83511 => 2.03, 78530 => 2.03, 70174 => 2.03, 82691 => 2.03, 73011 => 2, 75967 => 2, 85475 => 2, 89049 => 2, 89770 => 2, 67610 => 2, 68289 => 2, 69570 => 2, 70442 => 2, 76086 => 2, 85907 => 2, 67447 => 2, 69951 => 2, 70336 => 2, 70489 => 2, 76246 => 2, 80089 => 2, 93869 => 2, 67803 => 2, 68965 => 2, 69256 => 2, 78846 => 2, 80825 => 2, 88723 => 2, 89089 => 2, 91491 => 2, 73378 => 2, 76907 => 2, 78688 => 2, 88757 => 2, 89554 => 2, 91828 => 2, 67996 => 2, 71623 => 2, 74134 => 2, 75758 => 2, 78558 => 2, 89168 => 2, 90077 => 2, 71631 => 2, 76775 => 2, 78969 => 2, 84068 => 2, 84528 => 2, 85699 => 2, 67880 => 2, 76972 => 2, 77580 => 2, 87667 => 2, 67816 => 2, 73051 => 1.995, 91416 => 1.991, 66634 => 1.98, 68376 => 1.96, 83748 => 1.95, 92880 => 1.935, 74793 => 1.915, 85033 => 1.875, 85990 => 1.86, 83294 => 1.78, 79744 => 1.775, 92891 => 1.77, 84787 => 1.77, 66137 => 1.755, 71539 => 1.74, 72651 => 1.738, 92296 => 1.71, 92788 => 1.71, 67225 => 1.71, 90311 => 1.68, 75016 => 1.665, 92155 => 1.665, 73340 => 1.62, 68151 => 1.62, 74026 => 1.605, 69889 => 1.59, 66622 => 1.59, 87130 => 1.59, 69446 => 1.59, 70593 => 1.575, 69278 => 1.56, 73788 => 1.56, 65985 => 1.56, 66793 => 1.56, 74892 => 1.56, 93059 => 1.56, 68461 => 1.56, 87830 => 1.56, 68186 => 1.56, 82364 => 1.545, 87108 => 1.545, 76943 => 1.545, 76408 => 1.533, 68934 => 1.53, 79069 => 1.53, 81946 => 1.53, 76137 => 1.53, 86969 => 1.53, 66208 => 1.53, 66644 => 1.53, 93045 => 1.53, 81759 => 1.53, 83600 => 1.53, 92390 => 1.53, 78998 => 1.53, 67370 => 1.51, 75268 => 1.5, 81278 => 1.5, 83148 => 1.5, 80948 => 1.5, 82722 => 1.5, 66897 => 1.5, 69434 => 1.5, 89134 => 1.5, 78923 => 1.5, 90450 => 1.5, 66076 => 1.435, 85834 => 1.39, 89196 => 1.285, 88478 => 1.27, 69666 => 1.27, 79057 => 1.21, 87003 => 1.21, 72343 => 1.17, 69564 => 1.15, 66299 => 1.145, 92824 => 1.138, 87836 => 1.135, 83530 => 1.135, 92657 => 1.13, 91458 => 1.121, 87943 => 1.12, 77086 => 1.12, 67589 => 1.09, 79401 => 1.09, 89075 => 1.06, 87388 => 1.06, 71798 => 1.06, 66637 => 1.045, 78616 => 1.035, 73025 => 1.03, 83701 => 1.03, 79072 => 1.03, 67172 => 1.03, 68819 => 1, 70181 => 1, 71485 => 1, 71758 => 1, 72645 => 1, 72782 => 1, 73839 => 1, 76070 => 1, 76236 => 1, 77589 => 1, 77725 => 1, 79849 => 1, 80583 => 1, 80945 => 1, 81438 => 1, 81862 => 1, 83660 => 1, 84393 => 1, 87210 => 1, 87685 => 1, 88123 => 1, 90497 => 1, 91573 => 1, 93250 => 1, 66666 => 1, 66713 => 1, 70023 => 1, 71486 => 1, 72215 => 1, 72569 => 1, 73136 => 1, 73445 => 1, 75803 => 1, 77734 => 1, 78825 => 1, 84994 => 1, 85330 => 1, 86523 => 1, 89659 => 1, 90959 => 1, 91577 => 1, 93197 => 1, 93805 => 1, 65993 => 1, 66156 => 1, 66949 => 1, 67019 => 1, 68606 => 1, 71602 => 1, 72378 => 1, 72791 => 1, 73048 => 1, 73603 => 1, 74598 => 1, 74997 => 1, 75318 => 1, 75806 => 1, 77609 => 1, 78446 => 1, 79666 => 1, 81051 => 1, 82205 => 1, 84010 => 1, 84219 => 1, 84723 => 1, 85632 => 1, 87078 => 1, 87376 => 1, 90961 => 1, 91765 => 1, 93040 => 1, 68860 => 1, 72227 => 1, 72576 => 1, 72739 => 1, 76341 => 1, 77814 => 1, 79476 => 1, 81325 => 1, 81950 => 1, 85021 => 1, 85358 => 1, 86319 => 1, 86830 => 1, 89553 => 1, 89830 => 1, 66068 => 1, 68534 => 1, 68593 => 1, 69149 => 1, 70063 => 1, 70225 => 1, 72588 => 1, 72627 => 1, 74690 => 1, 75210 => 1, 77477 => 1, 80689 => 1, 81714 => 1, 81953 => 1, 84516 => 1, 85029 => 1, 87439 => 1, 66175 => 1, 66382 => 1, 67131 => 1, 69379 => 1, 69977 => 1, 70414 => 1, 70854 => 1, 71443 => 1, 71751 => 1, 72924 => 1, 73977 => 1, 74271 => 1, 77116 => 1, 77823 => 1, 80697 => 1, 81718 => 1, 86657 => 1, 87786 => 1, 89702 => 1, 92090 => 1, 94046 => 1, 65986 => 1, 66324 => 1, 66507 => 1, 67603 => 1, 69023 => 1, 69385 => 1, 70082 => 1, 70855 => 1, 71541 => 1, 72633 => 1, 72967 => 1, 74186 => 1, 75079 => 1, 75225 => 1, 80897 => 1, 81390 => 1, 85422 => 1, 86659 => 1, 86843 => 1, 88423 => 1, 89623 => 1, 89978 => 1, 90745 => 1, 93241 => 1, 66925 => 1, 67282 => 1, 67682 => 1, 68797 => 1, 69386 => 1, 69806 => 1, 70869 => 1, 72401 => 1, 72560 => 1, 73558 => 1, 73992 => 1, 74207 => 1, 74782 => 1, 74966 => 1, 75627 => 1, 75925 => 1, 76469 => 1, 79774 => 1, 80899 => 1, 82356 => 1, 83135 => 1, 83650 => 1, 85712 => 1, 91198 => 1, 93709 => 1, 66116 => 1, 66515 => 1, 67007 => 1, 67699 => 1, 72372 => 0.997, 87034 => 0.992, 76574 => 0.98, 91681 => 0.89, 86904 => 0.8, 72572 => 0.74, 79348 => 0.74, 69004 => 0.725, 69476 => 0.72, 68514 => 0.71, 83726 => 0.705, 85827 => 0.7, 69510 => 0.695, 73393 => 0.68, 90664 => 0.677, 84432 => 0.665, 72398 => 0.66, 68733 => 0.65, 93931 => 0.65, 80335 => 0.65, 77004 => 0.62, 72257 => 0.62, 94122 => 0.62, 73088 => 0.62, 72386 => 0.605, 67805 => 0.605, 86026 => 0.605, 69824 => 0.59, 69420 => 0.59, 90331 => 0.59, 66001 => 0.575, 86771 => 0.56, 70132 => 0.56, 77423 => 0.56, 87528 => 0.56, 86267 => 0.56, 91283 => 0.56, 73505 => 0.56, 84024 => 0.56, 74255 => 0.56, 77337 => 0.56, 67601 => 0.56, 70564 => 0.56, 75543 => 0.56, 84040 => 0.56, 66218 => 0.56, 68174 => 0.56, 85072 => 0.56, 80457 => 0.56, 82024 => 0.56, 69643 => 0.545, 77222 => 0.545, 77596 => 0.545, 72811 => 0.545, 68313 => 0.545, 70263 => 0.53, 70886 => 0.53, 73703 => 0.53, 75788 => 0.53, 87035 => 0.53, 92837 => 0.53, 75300 => 0.53, 92996 => 0.53, 68245 => 0.53, 88218 => 0.53, 70197 => 0.53, 91587 => 0.53, 74116 => 0.53, 79110 => 0.53, 89421 => 0.53, 93630 => 0.53, 73814 => 0.53, 76826 => 0.53, 89752 => 0.53, 90309 => 0.53, 70136 => 0.5, 79462 => 0.5, 85972 => 0.5, 79717 => 0.5, 84293 => 0.5, 75173 => 0.48, 75120 => 0.42, 77779 => 0.18, 74096 => 0.18, 84283 => 0.18, 83231 => 0.15, 75807 => 0.12, 82437 => 0.12, 90137 => 0.12, 75634 => 0.105, 74820 => 0.09, 72081 => 0.09, 85992 => 0.09, 84618 => 0.06, 91454 => 0.06, 68503 => 0.06, 71379 => 0.06, 76238 => 0.06, 78104 => 0.06, 91798 => 0.06, 75808 => 0.06, 68908 => 0.06, 78290 => 0.06, 83396 => 0.06, 76176 => 0.06, 68045 => 0.06, 76672 => 0.06, 90473 => 0.06, 68238 => 0.06, 89548 => 0.054, 85441 => 0.045, 70237 => 0.03, 70419 => 0.03, 85076 => 0.03, 66997 => -0.02, 66863 => -0.025, 89878 => -0.027, 87806 => -0.05, 93280 => -0.095, 83548 => -0.115, 66101 => -0.14, 66224 => -0.237, 87226 => -0.32, 89805 => -0.32, 78244 => -0.32, 69547 => -0.33, 91940 => -0.345, 84709 => -0.35, 92640 => -0.41, 78163 => -0.44, 69711 => -0.444, 69626 => -0.455, 67552 => -0.46, 72086 => -0.47, 65964 => -0.47, 68618 => -0.47, 85680 => -0.47, 77912 => -0.47, 79516 => -0.76, 89387 => -0.775, 76441 => -0.835, 81993 => -0.88, 67854 => -0.91, 76104 => -0.91, 66583 => -0.91, 68270 => -0.91, 73119 => -0.94, 76830 => -0.94, 71876 => -0.94, 76095 => -0.94, 86823 => -0.94, 66904 => -0.94, 68440 => -0.94, 85773 => -0.94, 75810 => -0.94, 66463 => -0.94, 78468 => -0.96, 88476 => -1.002, 66294 => -1.03, 76859 => -1.19, 79050 => -1.29, 80764 => -1.29, 92494 => -1.32, 88155 => -1.335, 67897 => -1.365, 90149 => -1.365, 87530 => -1.38, 88577 => -1.41, 89726 => -1.41, 93638 => -1.44, 81608 => -1.52, 70194 => -1.73, 91641 => -1.73, 82709 => -1.75, 71671 => -1.76, 67647 => -1.76, 83593 => -1.82, 70240 => -1.858, 74976 => -1.88, 69695 => -1.88, 86576 => -1.88, 65969 => -1.88, 70375 => -2.101, 68458 => -2.35, 69882 => -2.365, 85676 => -2.365, 92266 => -2.465, 85412 => -2.61, 78240 => -2.64, 73523 => -2.64, 70667 => -2.82, 69583 => -3.065, 70028 => -3.23, 77917 => -3.26, 76977 => -3.48, 69980 => -3.503, 67261 => -3.601, 76680 => -3.79, 66049 => -3.99, 93483 => -4.184, 68357 => -4.402, 73685 => -5.445, 66286 => -5.64, 78883 => -5.7, 68472 => -5.76, 79203 => -5.935, 70157 => -6.375, 66279 => -6.45, 66031 => -6.472, 73852 => -6.48, 91700 => -7.09, 72536 => -7.61, 89851 => -7.805, 86570 => -8.35, 69835 => -8.465, 71643 => -8.62, 84519 => -9.09, 77306 => -9.549, 68720 => -9.575, 65967 => -9.79, 93685 => -10.008, 79595 => -10.802, 66182 => -10.869, 85924 => -11.28, 77688 => -12.11, 65977 => -12.195, 69912 => -12.984, 71717 => -13.954, 90043 => -14.319, 73617 => -14.672, 89804 => -15.52, 75033 => -15.54, 91583 => -18.26, 92131 => -19.349, 87141 => -20.21, 73645 => -20.629, 93322 => -22.002, 67563 => -22.599, 70071 => -24.35, 76754 => -25.25, 68214 => -26.252, 69191 => -27.33, 66189 => -27.65, 93168 => -28.981, 89970 => -32.088, 91992 => -32.119, 76037 => -32.922, 68348 => -37.39, 73328 => -38.029, 91718 => -39.019, 93748 => -42.738, 89437 => -49.134, 71754 => -66.269, 68627 => -67.793, 68195 => -77.294, 87898 => -79.65, 65990 => -82.8, 71135 => -84.816, 72623 => -95.439, 72750 => -98.483, 68192 => -118.794, 67384 => -120.58, 68184 => -137.008, 79361 => -139.699, 67857 => -143.635, 87558 => -146.706, 66004 => -181.889, 66632 => -236.835, 83814 => -250.362, 85714 => -305.185, 82601 => -404.444, 87750 => -437, 69454 => -546.769, 67255 => -587.668, 67820 => -756.031, 66136 => -853.318, 69781 => -1409.609, 66491 => -1837.304, 67592 => -2714.777, 66612 => -13901.838
        ];
        $list2 = [
            69223 => 9335.713, 71771 => 9006.24, 68361 => 8963.772, 65966 => 3908.43, 66258 => 3551.586, 76147 => 2777.384, 73326 => 2387.49, 68970 => 2327.82, 82282 => 2079.762, 86835 => 2055.79, 86983 => 1757.43, 68782 => 1624.1, 67433 => 1616, 91115 => 1421.241, 88773 => 1413.213, 73241 => 1382.129, 73824 => 1366.98, 66038 => 1074.4, 67243 => 977.179, 68515 => 963.89, 67483 => 947.845, 66323 => 894.05, 69595 => 873.4, 66640 => 811.519, 89664 => 805.89, 69781 => 800, 66039 => 793.829, 66957 => 761.21, 90007 => 723.461, 74092 => 644.69, 66288 => 600, 77181 => 536.62, 66136 => 506.09, 73655 => 500, 77415 => 476.85, 81422 => 442.18, 66293 => 405.39, 77015 => 401.3, 66026 => 400, 67005 => 383.46, 90894 => 369, 82601 => 354.52, 92030 => 347.887, 65987 => 334.96, 89655 => 305.395, 69443 => 276.5, 92225 => 272.48, 93884 => 262.976, 68778 => 212.6, 85008 => 211.89, 68466 => 200, 84311 => 200, 78776 => 200, 68148 => 200, 77951 => 200, 69943 => 200, 66123 => 200, 67508 => 200, 66618 => 200, 75263 => 199, 66917 => 186.2, 90622 => 183.9, 83931 => 180.3, 66160 => 152.32, 90588 => 144.56, 69560 => 140.25, 66632 => 117.94, 69978 => 109, 73861 => 106.08, 67551 => 101, 73056 => 101, 68558 => 100, 65960 => 100, 71780 => 100, 66437 => 100, 89669 => 100, 68324 => 100, 72875 => 100, 92547 => 81.7, 67820 => 81, 68432 => 74.5, 91902 => 69.4, 66498 => 68, 72750 => 47.5, 90174 => 47.28, 76962 => 44.52, 92346 => 43.84, 69912 => 43, 92794 => 41.57, 92066 => 41.11, 89854 => 35.54, 91458 => 34.83, 68253 => 33.6, 71754 => 26, 91992 => 24.05, 75824 => 23.06, 88399 => 23, 66114 => 20, 91718 => 19.99, 84168 => 19.95, 91294 => 19, 67242 => 13.66, 90941 => 13, 66703 => 12, 73068 => 10.64, 81381 => 10, 67638 => 8, 80105 => 6.16, 91259 => 6.03, 90423 => 5.5, 66746 => 4.4, 83189 => 3.06, 75765 => 3, 79354 => 3, 67564 => 1.5, 72551 => 1, 68267 => 1, 66750 => 1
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
