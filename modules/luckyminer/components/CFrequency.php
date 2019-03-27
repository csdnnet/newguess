<?php

namespace app\modules\luckyminer\components;

use app\components\CRedis;
use app\models\CUtil;

/**
 * redis频率限制器
 */
class CFrequency {

    const CMD_CHECK_FUNC_CALL                    = 2001; //接口调用频率限制  r=mine/devices_stat
    const CMD_CHECK_PHONE_1_MINUTE               = 2002; //手机1分钟
    const CMD_CHECK_PHONE_1_DAY                  = 2003; //手机1天
    const CMD_CHECK_IP_1_MINUTE                  = 2004; //ip 1分钟
    const CMD_CHECK_IP_1_DAY                     = 2005; //ip 1天
    const CMD_CHECK_IMG_VERIFY_CODE              = 2006; //图片验证码 
    const CMD_CHECK_FUNC_GAME_GUESS_CRYPTO_CALL  = 2012; //接口调用频率限制 game guess  info api
    const CMD_CHECK_FUNC_GAME_GUESS_INFO_CALL    = 2013; //接口调用频率限制 game guess  info api
    const CMD_CHECK_FUNC_GAME_JEWEL_AWARD_CALL   = 2014;
    const CMD_CHECK_FUNC_GAME_GUESS_WEB1_CALL    = 2015; //接口调用频率限制 game guess  info api
    const CMD_CHECK_FUNC_GAME_GUESS_EXTINFO_CALL = 2016; //接口调用频率限制 game guess  info api
    CONST CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL = 2017;
    CONST CMD_CHECK_FUNC_GAME_GUESS_WITHDRAW     = 2018;

    /**
     * 获取频率限制的配置信息
     * @param $cmd CMD_xxx
     * @return []
     */
    private function getConfig($cmd) {
        switch ($cmd) {
            case self::CMD_CHECK_FUNC_CALL:
                return [
                    'fix'       => 'func_' . $cmd . "_", //前缀名
                    'time'      => 300, //时间，秒
                    'count'     => 250, //限制次数
                    'lock_fix'  => 'lock_func_' . $cmd . "_", //锁定前缀名
                    'lock_time' => 30, //锁定时间，分钟 若为0，表示不锁定
                ];
                break;
            case self::CMD_CHECK_PHONE_1_MINUTE:
                return [
                    'fix'       => 'func_' . $cmd . "_", //前缀名
                    'time'      => 60, //时间，秒
                    'count'     => 3, //限制次数
                    'lock_fix'  => 'lock_func_' . $cmd . "_", //锁定前缀名
                    'lock_time' => 0, //锁定时间，分钟 若为0，表示不锁定
                ];
                break;
            case self::CMD_CHECK_PHONE_1_DAY:
                return [
                    'fix'       => 'func_' . $cmd . "_", //前缀名
                    'time'      => 86400, //时间，秒
                    'count'     => 20, //限制次数
                    'lock_fix'  => 'lock_func_' . $cmd . "_", //锁定前缀名
                    'lock_time' => 0, //锁定时间，分钟 若为0，表示不锁定
                ];
                break;
            case self::CMD_CHECK_IP_1_MINUTE:
                return [
                    'fix'       => 'func_' . $cmd . "_", //前缀名
                    'time'      => 60, //时间，秒
                    'count'     => 100, //限制次数
                    'lock_fix'  => 'lock_func_' . $cmd . "_", //锁定前缀名
                    'lock_time' => 0, //锁定时间，分钟 若为0，表示不锁定
                ];
                break;
            case self::CMD_CHECK_IP_1_DAY:
                return [
                    'fix'       => 'func_' . $cmd . "_", //前缀名
                    'time'      => 86400, //时间，秒
                    'count'     => 500, //限制次数
                    'lock_fix'  => 'lock_func_' . $cmd . "_", //锁定前缀名
                    'lock_time' => 0, //锁定时间，分钟 若为0，表示不锁定
                ];
                break;
            case self::CMD_CHECK_IMG_VERIFY_CODE:
                return [
                    'fix'       => 'func_' . $cmd . "_", //前缀名
                    'time'      => 30, //时间，秒
                    'count'     => 10, //限制次数
                    'lock_fix'  => 'lock_func_' . $cmd . "_", //锁定前缀名
                    'lock_time' => 0, //锁定时间，分钟 若为0，表示不锁定
                ];
                break;
            case self::CMD_CHECK_FUNC_GAME_GUESS_CRYPTO_CALL:
            case self::CMD_CHECK_FUNC_GAME_GUESS_INFO_CALL: {
                    return [
                        'fix'       => 'func_' . $cmd . "_", //前缀名
                        'time'      => 60, //时间，秒
                        'count'     => 60, //限制次数
                        'lock_fix'  => 'lock_func_' . $cmd . "_", //锁定前缀名
                        'lock_time' => 0, //锁定时间，分钟 若为0，表示不锁定
                    ];
                }//CMD_CHECK_FUNC_GAME_GUESS_EXTINFO_CALL
            case self::CMD_CHECK_FUNC_GAME_GUESS_WEB1_CALL: {
                    return [
                        'fix'       => 'func_' . $cmd . "_", //前缀名
                        'time'      => 60, //时间，秒
                        'count'     => 12, //限制次数
                        'lock_fix'  => 'lock_func_' . $cmd . "_", //锁定前缀名
                        'lock_time' => 0, //锁定时间，分钟 若为0，表示不锁定
                    ];
                }
            case self::CMD_CHECK_FUNC_GAME_GUESS_EXTINFO_CALL: {//CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL
                    return [
                        'fix'       => 'func_' . $cmd . "_", //前缀名
                        'time'      => 60, //时间，秒
                        'count'     => 30, //限制次数
                        'lock_fix'  => 'lock_func_' . $cmd . "_", //锁定前缀名
                        'lock_time' => 0, //锁定时间，分钟 若为0，表示不锁定
                    ];
                }
            case self::CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL: {//CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL
                    return [
                        'fix'       => 'func_' . $cmd . "_", //前缀名
                        'time'      => 60, //时间，秒
                        'count'     => 60, //限制次数
                        'lock_fix'  => 'lock_func_' . $cmd . "_", //锁定前缀名
                        'lock_time' => 0, //锁定时间，分钟 若为0，表示不锁定
                    ];
                }
            case self::CMD_CHECK_FUNC_GAME_JEWEL_AWARD_CALL: {//CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL
                    return [
                        'fix'       => 'func_' . $cmd . "_", //前缀名
                        'time'      => 60, //时间，秒
                        'count'     => 10, //限制次数
                        'lock_fix'  => 'lock_func_' . $cmd . "_", //锁定前缀名
                        'lock_time' => 0, //锁定时间，分钟 若为0，表示不锁定
                    ];
                }
            case self::CMD_CHECK_FUNC_GAME_GUESS_WITHDRAW: {//CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL
                    return [
                        'fix'       => 'func_' . $cmd . "_", //前缀名
                        'time'      => 60, //时间，秒
                        'count'     => 1, //限制次数
                        'lock_fix'  => 'lock_func_' . $cmd . "_", //锁定前缀名
                        'lock_time' => 0, //锁定时间，分钟 若为0，表示不锁定
                    ];
                }

            default:
                return FALSE;
                break;
        }
    }

    /**
     * 检查频率
     * @param $cmd 命令类型
     * @param $key 键
     * @return true-校验通过；false-校验不通过(包含频率限制器失效的情况)
     */
    public function check($cmd, $key) {
        if (YII_ENV_DEV && YII_DEBUG) {
            return true;
        }
        $func  = __FUNCTION__;
        $start = microtime(TRUE);
        try {
            $config = $this->getConfig($cmd);
            if (!$config) {
                return FALSE;
            }
            $redis        = new CRedis($key);
            $fixedLockKey = $config['lock_fix'] . $key;
            if ($config['lock_time']) {
                $existlock = $redis->exists($fixedLockKey);
                if ($existlock) {
                    return FALSE;
                }
            }
            $fixedKey = $config['fix'] . $key;
            $exist    = $redis->exists($fixedKey);
            if ($exist) {
                $times = $redis->incr($fixedKey);
                if ($redis->ttl($fixedKey) == -1) {
                    //防止某次设置超时 setex 失败
                    $redis->expire($fixedKey, $config['time']);
                }
                if ($times > $config['count']) {
                    //设置锁定时间
                    if ($config['lock_time']) {
                        $redis->setex($fixedLockKey, $config['lock_time'] * 60, 1);
                    }
                    return FALSE;
                } else {
                    return TRUE;
                }
            } else {
                $times = $redis->incr($fixedKey);
                if ($redis->ttl($fixedKey) == -1) {
                    //防止某次设置超时 setex 失败
                    $redis->expire($fixedKey, $config['time']);
                }
                return TRUE;
            }
        } catch (Exception $ex) {
            CUtil::writeLog($func, -1, $ex->getMessage(), microtime(TRUE) - $start, 'error', __METHOD__);
            return FALSE;
        }
    }

    public function getCount($cmd, $key) {
        try {
            $config = $this->getConfig($cmd);
            if (!$config) {
                return FALSE;
            }
            $redis        = new CRedis($key);
            $fixedLockKey = $config['lock_fix'] . $key;
            if ($config['lock_time']) {
                $lockttl = $redis->ttl($fixedLockKey);
            }

            $fixedKey = $config['fix'] . $key;
            $count    = $redis->get($fixedKey);
            $keyTTL   = $redis->ttl($fixedKey);
            return ['lockttl' => $lockttl,
                'count'   => $count,
                'keyttl'  => $keyTTL];
        } catch (Exception $ex) {
            return FALSE;
        }
    }

    public function getKeyCount($cmd, $key) {
        try {
            $config = $this->getConfig($cmd);
            if (!$config) {
                return FALSE;
            }
            $redis    = new CRedis($key);
            $fixedKey = $config['fix'] . $key;
            $count    = $redis->get($fixedKey);
            return $count;
        } catch (Exception $ex) {
            return FALSE;
        }
    }

    public function setKeyAdd($cmd, $key, $add = 1) {
        try {
            $config = $this->getConfig($cmd);
            if (!$config) {
                return FALSE;
            }
            $redis    = new CRedis($key);
            $fixedKey = $config['fix'] . $key;
            $count    = $redis->incrby($fixedKey, $add);
            if ($redis->ttl($fixedKey) == -1) {
                //防止某次设置超时 setex 失败
                $redis->expire($fixedKey, $config['time']);
            }
            return $count;
        } catch (Exception $ex) {
            return FALSE;
        }
    }

    public function checkKeyCount($cmd, $key) {
        try {
            $config = $this->getConfig($cmd);
            if (!$config) {
                return FALSE;
            }
            $redis        = new CRedis($key);
            $fixedLockKey = $config['lock_fix'] . $key;
            if ($config['lock_time']) {
                $existlock = $redis->exists($fixedLockKey);
                if ($existlock) {
                    return FALSE;
                }
            }
            $fixedKey = $config['fix'] . $key;
            $exist    = $redis->exists($fixedKey);
            if ($exist) {
                $times = $redis->get($fixedKey);

                if ($times && $times > $config['count']) {
                    //设置锁定时间
                    if ($config['lock_time']) {
                        $redis->setex($fixedLockKey, $config['lock_time'] * 60, 1);
                    }
                    return FALSE;
                } else {
                    return TRUE;
                }
            } else {
                return TRUE;
            }
        } catch (Exception $ex) {
            return FALSE;
        }
    }

}
