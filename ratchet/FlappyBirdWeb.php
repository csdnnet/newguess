<?php
/**
 * Created by PhpStorm.
 * User: Kevin
 * Date: 2018/4/17
 * Time: 14:50
 */
use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use app\components\CSession;
use app\models\CSeesawTop;
use app\modules\flappybird\models\AuthCheckModel;
use app\modules\flappybird\models\BlackListModel;
use \app\modules\flappybird\models\UserModel;
use app\models\CUtil;
require __DIR__ . '/vendor/autoload.php';

class FlappyBirdWeb implements MessageComponentInterface {
    const ACTION_HEARTBEAT = 8;
    const ACTION_LOGIN       = 1000;
    const ACTION_USER_INFO   = 1001;
    const ERROR_ARG_INVALID  = 1001;
    const ERROR_NOT_LOGIN    = 1002;
    const ERROR_SYSTEM_ERROR = 1003;

    const ERROR_BLACK_LIST = 100;

    public $clients;
    public static $instance = [];
    public $ops ;

    public function __construct() {
        $this->clients = new \SplObjectStorage;
        $this->server_start_time = time();
        $this->ops    = require_once (__DIR__.'/../modules/flappybird/config/ops.php');
    }

    /**
     * @param $client
     * @param int $ret
     * @param string $err
     * @param array $data
     * @return int
     * 消息推送
     */
    public function retClient(&$client, $ret = 0, $err = 'OK',$data = array()) {

        unset($data['userid'],$data['sessionid']);

        $arr_ret["data"] = $data;
        $arr_ret["iRet"] = $ret;
        $arr_ret["sMsg"] = $err;
        $client->send(json_encode($arr_ret));
        return 0;
    }

    /**
     * @param $client
     * @return mixed|null
     * 获取客户端连接数据
     */
    public function getDataInfoFromClient(&$client) {
        $this->clients->rewind();
        while ($this->clients->valid()) {
            if ($this->clients->current() == $client) {
                $data = $this->clients->getInfo();
                return $data;
            }
            $this->clients->next();
        }
        return null;
    }

    /**
     * @param $client
     * @return int
     * 获取用户ID
     */
    public function getUserIdFromClient(&$client) {
        $user_data = $this->getDataInfoFromClient($client);
        if (!$user_data) {
            return 0;
        }
        $user_id = isset($user_data["user_id"]) ? $user_data["user_id"] : 0;
        return $user_id;
    }

    /**
     * @return bool
     * 验证DB链接
     */
    public function checkDbLose(){
        if (!isset($this->reconnect_db_time)){
            $this->reconnect_db_time = 0;
        }
        $user_id = 2088902001748191;
        for ($i = 0; $i < 10; $i++){
            $query_gold = CSeesawTop::queryUserGold($user_id);
            if ($query_gold >= 0) {
                $this->reconnect_db_time = 0;
                return true;
            }
        }

        if ($this->reconnect_db_time > 3){
            $error = date("Y-m-d H:i:s")."	|checkDbLose|数据库查询超过限制:{$this->reconnect_db_time}|".PHP_EOL;
            echo $error;
            CUtil::writeLog(__FUNCTION__, 0,$error , 0, 'error', __METHOD__);
            exit(-2);
        }

        return $this->reconnect_db_time++;
    }

    /**
     * @param int $op
     * @return bool|int
     * 定时器
     */
    public function timeTicker($op=1) {

        if(empty($this->clients)) {
            return false;
        }

        $command = $this->ops[$op];
        if(!isset($command['class']) || !isset($command['fun']) || !is_callable($command['class'],$command['fun'])) {
            return $this->retClient($from, self::ERROR_NOT_LOGIN, "服务器配置错误");
        }

        $instance                  = new $command['class'];
        $req_body['to_client_op']  = $command['to_client_op'];
        $instance->$command['fun'] ($this,$req_body);
        unset($instance);//立刻释放内存
    }

    /**
     * 维持redis mysql链接
     */
    public function ping() {
        try{
            $this->checkDbLose();
            $redis  = UserModel::getRedisInstance();
            $pong = $redis->ping();
            if($pong !== true) {
                exit(-1);
            }
        } catch (Exception $e) {
            $error = date("Y-m-d H:i:s").'	onError Message: ' . $e->getMessage() . "\t" . $e->getFile() . ":" . $e->getLine().PHP_EOL;
            echo $error;
            CUtil::writeLog(__FUNCTION__, 0,$error , 0, 'error', __METHOD__);
            exit(-3);
        }
    }

    /**
     * @param ConnectionInterface $from
     * @param string $msg
     * @return int
     * 客户端发数据
     */
    public function onMessage(ConnectionInterface $from, $msg) {

        $req_args = @json_decode($msg, true);
        if (!isset($req_args) || !$req_args || !isset($req_args["op"])) {
            return $this->retClient($from, 20001, "arg invalid", $req_args);
        }
        if (!isset($req_args["body"])) {
            return $this->retClient($from, self::ERROR_ARG_INVALID, "arg invalid", $req_args);
        }
        $op         = isset($req_args["op"])        ? intval($req_args["op"]) : 0;
        $req_body   = isset($req_args["body"])      ? $req_args["body"]       : [];
        $user_id    = isset($req_body["userid"])    ? $req_body["userid"]     : 0 ;
        $session_id = isset($req_body["sessionid"]) ? $req_body["sessionid"]  : "";

        if (!isset($user_id) || !isset($session_id) || !isset($op)) {
            return $this->retClient($from, self::ERROR_ARG_INVALID, "arg invalid", $req_args);
        }

        if(!isset(self::$instance[CSession::class])) {
            self::$instance[CSession::class] = new CSession();
        }

        if (!self::$instance[CSession::class]->checkSessionid($user_id, $session_id)) {
            return $this->retClient($from, self::ERROR_NOT_LOGIN, "need login", $req_args);
        }

        //黑名单检查
        $is_black = BlackListModel::checkFromList($user_id);
        if($is_black) {
            return $this->retClient($from, self::ERROR_BLACK_LIST, "账号使用环境可能存在风险", []);
        }

        //1000以内命令字为服务器保留
        if(!isset($this->ops[$op]) || ($op < 1000)) {
            //乱发命令字的用户记录黑名单
            BlackListModel::record($user_id,time(),BlackListModel::INVALID_OPT['invalid_op'],"非法发送命令字:{$op}");
            return $this->retClient($from, self::ERROR_NOT_LOGIN, "命令字不存在", $req_args);
        }

        $command = $this->ops[$op];
        if(!isset($command['class']) || !isset($command['fun']) || !is_callable($command['class'],$command['fun'])) {
            return $this->retClient($from, self::ERROR_NOT_LOGIN, "服务器配置错误", $req_args);
        }

        $instance                  = new $command['class'];
        $req_body['to_client_op']  = isset($command['to_client_op']) ? $command['to_client_op'] : -1;
        $instance->$command['fun'] ($this, $from, $req_body);
        unset($instance);//立刻释放内存
    }

    /**
     * @param ConnectionInterface $conn
     * 客户端发起连接
     */
    public function onOpen(ConnectionInterface $conn) {

    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        $error = date("Y-m-d H:i:s").'	onError Message: ' . $e->getMessage() . "\t\n\n" ."Stack trace:  ".$e->getTraceAsString().PHP_EOL;
        echo $error;
        exit(-1);
    }

    /**
     * @param ConnectionInterface $conn
     * 断开连接 游戏结束
     */
    public function onClose(ConnectionInterface $conn) {
        AuthCheckModel::coercionQuit($this,$conn);
    }
}