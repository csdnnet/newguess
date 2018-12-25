<?php

namespace app\components;

use Yii;
use \Exception;

/**
 * 处理redis相关操作，偷水晶业务
 */
class CRedis {

    //put your code here
    //redis 使用说明备注 6380端口
    //
    const PREFIX_SESSIONID = 'sessionid_';
    const PREFIX_ALIPAYTOKEN = 'alipaytoken_';
    const TODAY_EXCHANGEKEY  = 'todayexchange_';
    const MONTH_EXCHANGEKEY  = 'monthexchange_';
    const ALL_EXCHANGEKEY    = 'allexchange_';
    const TODAY_DOTASKKEY    = 'todaydotask_';
    const ALI_SCOPE_AUTH_MERGE      = 'auth_merge_';
    const ALI_SCOPE_AUTH_USER       = 'auth_user_';
    const ALI_SCOPE_SOCIAL_MSG      = 'social_msg_';
    const ALI_SCOPE_SOCIAL_FRIENDS  = 'social_friends_';
    const ALI_SCOPE_ANT_MEMBER_INFO = 'ant_member_info_';
    const ALI_SENDMESSAGE_ROUNDIDKEY = 'sendmessage_roundid';
    const H_LIVEATTENT_LIST = 'h_liveattent_list';
    const H_USER_INFO_KEY   = 'h_userinfo_'; //t_user用户信息，hash缓存，_userid
    const EXPIRE_HASH_USER_INFO_KEY = 86400; //用户信息hash键缓存时间，暂定10天
    const DRAE_PRIZE_LIMIT_KEY       = "DRAW_PRIZE_";
    const DRAW_LUCKY_PRIZE_LIMIT_KEY = "DRAW_LUCKY_PRIZE_";
    const DRAW_LUCKY_DRAW_NUM        = "game_lucky_draw_num_";
    const COME_DRAW_PRIZE_LIMIT_KEY = "COME_DRAW_PRIZE_LIMIT_";
    const COME_DRAW_PRIZE_NUM       = "COME_DRAW_PRIZE_NUM_";
    const COME_MONTH_EXCHANGEKEY = 'come_monthexchange_';
    const COME_USER_FREE_DRAW    = 'come_user_free_draw_';
    const SEESAW_KEY = "SEESAW_KEY_"; //跷跷板相关
    const DAY_TASK_SUCCESSED = "DAY_TASK_SUCCESS_"; //每日任务相关
    const RANK_FRIEND_TYPE = "RNF_"; //好友排行榜好友类型
    const BROADCAST_CACHE  = "BROADCAST_CACHE_"; //广播

    private $_redis;

    /**
     * 根据用户尾号的奇偶，选择不同的redis服务
     */
    public function __construct($userid = '', $redis_type = 'redis_session') {
        $this->_redis = Yii::$app->redis;
    }

    public function __call($method, $args) {
        if (isset($args[1]) && is_array($args[1])) {
            $newArgs   = [];
            $newArgs[] = $args[0];
            if (array_keys($args[1]) !== range(0, count($args[1]) - 1)) {
                foreach ($args[1] as $key => $value) {
                    $newArgs[] = $key;
                    $newArgs[] = $value;
                }
            } else {
                foreach ($args[1] as $key => $value) {
                    $newArgs[] = $value;
                }
            }
        } else {
            $newArgs = $args;
        }
        return call_user_func_array(array($this->_redis, $method), $newArgs);
    }

    /**
     * 加载lua脚本
     * @return boolean
     */
    static public function ScriptLoad() {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        try {
            //SCRIPT LOAD 'local ret = {} for k,v in pairs(KEYS) do local mget = redis.call("hmget",v,"head_url","tags","nickname","sex","birthday","constellation","video_url","invitedCnt","signature","login_count","recv_flower","send_flower","speciality","gif_urls") table.insert( ret,mget) end return ret'
            $script = 'local ret = {} for k,v in pairs(KEYS) do local mget = redis.call("hmget",v,"head_url","tags","nickname","sex","birthday","constellation","video_url","invitedCnt","signature","login_count","recv_flower","send_flower","speciality","gif_urls") table.insert( ret,mget) end return ret';

            $redis = Yii::$app->redis;
            return TRUE;
        } catch (Exception $ex) {
            //error
            //var_dump($ex);
            return FALSE;
        }
    }

    public static function getUniqueNumber() {
        $key         = "platform_unique_number_key";
        $redis_cache = new CRedis(1);
        return $redis_cache->incr($key);
    }

    /**
     * 设置一个值
     * @param $key 字符串key
     * @param $value 值
     * @param $expire 过期时间，可选
     */
    //SET key value [EX seconds] [PX milliseconds] [NX|XX]

    /**
     * 获取某个值
     * @param $key 字符串key
     */
    //GET key


    /**
     * 队列，队尾插入
     * @param $key
     * @param $value
     */
    //RPUSH key value

    /**
     * 队列，队头移除元素(非阻塞)
     * @param @key
     */
    //LPOP key

    /**
     * 队列，队头移除元素（阻塞）
     * @param $key
     * @param $timeout
     */
    //BLPOP key timeout
}
