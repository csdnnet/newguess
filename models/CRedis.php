<?php

namespace app\models;

use Yii;
/**
 * 处理redis相关操作
 */
class CRedis {
    private $_redis;
    
    public function __construct() {
        $this->_redis = Yii::$app->redis;
    }

    public function __call($method, $args) {
        if(isset($args[1]) && is_array($args[1])){
            $newArgs = [];
            $newArgs[] = $args[0];
            if(array_keys($args[1]) !== range(0, count($args[1]) - 1)){
                foreach ($args[1] as $key => $value) {
                    $newArgs[] = $key;
                    $newArgs[] = $value;
                }
            }
            else{
                foreach ($args[1] as $key => $value) {
                    $newArgs[] = $value;
                }
            }
        }
        else{
            $newArgs = $args;
        }
        return call_user_func_array(array($this->_redis, $method), $newArgs);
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
