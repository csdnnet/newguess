<?php

namespace app\components;

use Yii;
use yii\web\Cookie;
use app\models\CUtil;
use app\components\CRedis;
use app\components\CRedis_1;

/**
 * 负责sessionid的校验
 */
class CSession {

    const CHECK_SESSION_SUCCESS    = 0;
    const CHECK_SESSION_FAIL       = -1;
    const SESSION_SALT             = '5402b371ca0bdcf59521804c150b28f6'; //sessionid的加盐部分 md5('sessionid20160622')
    const SESSION_EXPIRE           = 31536000; //秒，1年
    const COOKIE_USERID_KEY        = 'userid';
    const COOKIE_SESSIONID_KEY     = 'sessionid';
    const COOKIE_LOT_SESSIONID_KEY = 'lotsessionid';

    /**
     * 校验sessionid
     * @param $user_id
     * @param $session_id
     * @return true/false
     */
    public function checkSessionid($user_id, $session_id) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        //CUtil::writeLog('checkSessionid', 0, $params, 0, 'info', 'session'); //TODO:
        //CUtil::writeLog($func, 0, 'checkSessionid: ' . $params, microtime(TRUE) - $start, 'info', __METHOD__);
        try {

            //测试用
            if (preg_match('/^\d{1,16}$/', $user_id) && $user_id <= 1000000000000000 + 2000) {
                return TRUE;
            }

            //校验sessionid
            if ($user_id && $session_id) {
                $sessionid_key   = CRedis::PREFIX_SESSIONID . $user_id;
                $redis           = new CRedis($user_id);
                $cache_sessionid = $redis->get($sessionid_key);
                if ($cache_sessionid === $session_id) {
                    return TRUE;
                } else {
                    $params = "get:[" . json_encode($_GET) . "],post[" . json_encode($_POST) . "],cookie[" . json_encode($_COOKIE) . "]";
                    CUtil::writeLog($func, 0, 'checkSessionid: ' . $params . ",cache_sessionid:" . $cache_sessionid, microtime(TRUE) - $start, 'info', __METHOD__);
                    return FALSE;
                }
            } else {
                return FALSE;
            }
        } catch (\Exception $ex) {
            $params = "get:[" . json_encode($_GET) . "],post[" . json_encode($_POST) . "],cookie[" . json_encode($_COOKIE) . "]";
            CUtil::writeLog($func, 0, 'checkSessionid: ' . $params . ",err" . $ex->getMessage() . ",code:" . $ex->getCode(), microtime(TRUE) - $start, 'error', __METHOD__);
            return FALSE;
        }
    }

    /**
     * 校验sessionid
     * @param $user_id
     * @param $session_id
     * @return true/false
     */
    public function checklotSessionid($user_id, $session_id) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        //CUtil::writeLog('checkSessionid', 0, $params, 0, 'info', 'session'); //TODO:
        //CUtil::writeLog($func, 0, 'checkSessionid: ' . $params, microtime(TRUE) - $start, 'info', __METHOD__);
        try {
            //校验sessionid
            if ($user_id && $session_id) {
                $sessionid_key   = CRedis_1::PREFIX_SESSIONID . $user_id;
                $redis           = new CRedis_1($user_id);
                $cache_sessionid = $redis->get($sessionid_key);
                if ($cache_sessionid === $session_id) {
                    return TRUE;
                } else {
                    $params = "get:[" . json_encode($_GET) . "],post[" . json_encode($_POST) . "],cookie[" . json_encode($_COOKIE) . "]";
                    CUtil::writeLog($func, 0, 'checkSessionid: ' . $params . ",cache_sessionid:" . $cache_sessionid, microtime(TRUE) - $start, 'info', __METHOD__);
                    return FALSE;
                }
            } else {
                return FALSE;
            }
        } catch (\Exception $ex) {
            $params = "get:[" . json_encode($_GET) . "],post[" . json_encode($_POST) . "],cookie[" . json_encode($_COOKIE) . "]";
            CUtil::writeLog($func, 0, 'checkSessionid: ' . $params . ",err" . $ex->getMessage() . ",code:" . $ex->getCode(), microtime(TRUE) - $start, 'error', __METHOD__);
            return FALSE;
        }
    }

    /**
     * 设置用户sessionid
     * sessionid = md5($userid.$timeNow.$salt)
     * @param $user_id 用户ID
     * @return [r], r=0成功， -1 失败
     */
    public function setSessionid($user_id) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        try {
            $timeNow       = time();
            $salt          = self::SESSION_SALT;
            $session_id    = md5($user_id . $timeNow . $salt);
            $sessionid_key = CRedis::PREFIX_SESSIONID . $user_id;
            $redis         = new CRedis($user_id);
            //redis中设置sessionid的值
            $ret           = $redis->set($sessionid_key, $session_id, "EX", self::SESSION_EXPIRE);
            if ($ret) {
                //设置cookie sessionid
                $expire  = time() + self::SESSION_EXPIRE;
                Yii::$app->response->cookies->add(new Cookie([
                    'name'     => self::COOKIE_SESSIONID_KEY,
                    'value'    => $session_id,
                    'path'     => '/',
                    'domain'   => Yii::$app->params['root_domain'],
                    'expire'   => $expire,
                    'httpOnly' => FALSE,
                    'secure'   => YII_ENV == "prod" ? true : false
                ]));
                //设置cookie user_id
                Yii::$app->response->cookies->add(new Cookie([
                    'name'     => self::COOKIE_USERID_KEY,
                    'value'    => $user_id,
                    'path'     => '/',
                    'domain'   => Yii::$app->params['root_domain'],
                    'expire'   => $expire,
                    'httpOnly' => FALSE,
                    'secure'   => YII_ENV == "prod" ? true : false
                ]));

                return TRUE;
            } else {
                return FALSE;
            }
        } catch (Exception $ex) {
            CUtil::writeLog($func, 0, "err" . $ex->getMessage() . ",code:" . $ex->getCode(), microtime(TRUE) - $start, 'error', __METHOD__);
            return FALSE;
        }
    }

    /**
     * 设置用户sessionid
     * sessionid = md5($userid.$timeNow.$salt)
     * @param $user_id 用户ID
     * @return [r], r=0成功， -1 失败
     */
    public function setlotSessionid($user_id) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        try {
            $timeNow       = time();
            $salt          = self::SESSION_SALT;
            $session_id    = md5($user_id . $timeNow . $salt);
            $sessionid_key = CRedis_1::PREFIX_SESSIONID . $user_id;
            $redis         = new CRedis_1($user_id);
            //redis中设置sessionid的值
            $ret           = $redis->set($sessionid_key, $session_id, "EX", self::SESSION_EXPIRE);
            if ($ret) {
                $cookies = Yii::$app->response->cookies;
                //设置cookie sessionid
                $expire  = time() + self::SESSION_EXPIRE;
                $cookie  = new Cookie([
                    'name'     => self::COOKIE_LOT_SESSIONID_KEY,
                    'value'    => $session_id,
                    'domain'   => Yii::$app->params['root_domain'],
                    'expire'   => $expire,
                    'httpOnly' => FALSE,
                ]);
                $cookies->add($cookie);

                //设置cookie user_id
                $expire2 = time() + self::SESSION_EXPIRE;
                $cookie2 = new Cookie([
                    'name'     => self::COOKIE_USERID_KEY,
                    'value'    => $user_id,
                    'domain'   => Yii::$app->params['root_domain'],
                    'expire'   => $expire2,
                    'httpOnly' => FALSE,
                ]);
                $cookies->add($cookie2);
                return TRUE;
            } else {
                return FALSE;
            }
        } catch (Exception $ex) {
            CUtil::writeLog($func, 0, "err" . $ex->getMessage() . ",code:" . $ex->getCode(), microtime(TRUE) - $start, 'error', __METHOD__);
            return FALSE;
        }
    }

    /**
     * 清除用户sessionid
     * @param $user_id 用户ID
     * @return [r], r=0成功， -1 失败
     */
    public function clearSessionid($user_id) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        try {
            $sessionid_key = CRedis::PREFIX_SESSIONID . $user_id;
            $redis         = new CRedis($user_id);
            //删除redis记录
            $redis->del($sessionid_key);

            //删除cookie
            $cookies = Yii::$app->response->cookies;
            //TODO:这种方式只能删除本域下的cookie，不能删除根域下的cookie。
            //$cookies->remove(self::COOKIE_SESSIONID_KEY);
            //$cookies->remove(self::COOKIE_USERID_KEY);
            //清除cookie sessionid
            $expire  = time() - self::SESSION_EXPIRE;
            $cookie  = new Cookie([
                'name'     => self::COOKIE_SESSIONID_KEY,
                'domain'   => Yii::$app->params['root_domain'],
                'expire'   => $expire,
                'httpOnly' => FALSE,
            ]);
            $cookies->add($cookie);
            //清除cookie user_id
            $expire2 = time() - self::SESSION_EXPIRE;
            $cookie2 = new Cookie([
                'name'     => self::COOKIE_USERID_KEY,
                'domain'   => Yii::$app->params['root_domain'],
                'expire'   => $expire2,
                'httpOnly' => FALSE,
            ]);
            $cookies->add($cookie2);

            return TRUE;
        } catch (Exception $ex) {
            CUtil::writeLog($func, 0, "err" . $ex->getMessage() . ",code:" . $ex->getCode(), microtime(TRUE) - $start, 'error', __METHOD__);
            return FALSE;
        }
    }

}
