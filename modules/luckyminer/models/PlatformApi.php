<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\luckyminer\models;

use Yii;
use app\models\CUtil;

/**
 * Description of PlatformApi
 *
 * @author 13986
 */
class PlatformApi {

    /**
      0	ok
      1	error
      4001	请登录后重试
      5001	参数不能为空
      5002	处理失败
      50074	系统繁忙，请稍后重试
      50203	未查询到数据
      50204	access_token无效
      50205	access_code已过期
      500141	该条记录不存在
      500207	操作速度过快
      500208	该币种不存在
      500209	订单信息不存在
     */
    public static $status = [
        0      => "ok",
        1      => "error",
        4001   => "请登录后重试",
        5001   => "参数不能为空",
        5002   => "处理失败",
        50074  => "系统繁忙，请稍后重试",
        50203  => "未查询到数据",
        50204  => "access_token无效",
        50205  => "access_code已过期",
        500141 => "该条记录不存在",
        500207 => "操作速度过快",
        500208 => "该币种不存在",
        500209 => "订单信息不存在"
    ];

    const USER_TOKEN_CHECK_CACHE_PRE = "user_toke_check_cache_pre_";

    public static function getHost() {
        return YII_ENV_DEV ? "http://47.56.43.220:190/gameApi/minerGameApi" : ""; // Yii::$app->params['api_domain'];
    }

    public static function run($account, $url, $postfiled) {
        $tx_id              = date("YmdHis") . (100000000 + \app\components\CRedis::getUniqueNumber());
        $postfiled['txn_id'] = $tx_id;
        $curl               = new \linslin\yii2\curl\Curl();
        $curl->setOption(CURLOPT_TIMEOUT, 5);
        $curl->setOption(CURLOPT_SSL_VERIFYPEER, false);
        $curl->setOption(CURLOPT_HTTPHEADER, ['Content-Type' => 'application/json',]);
        $curl->setOption(CURLOPT_RETURNTRANSFER, 1);
        $curl->setPostParams($postfiled);
        $ret                = false;
        $status             = 99;
        $result             = '';
        try {
            $result = $curl->post($url);
            if ($result) {
                $info = json_decode($result, true);
                if ($info && isset($info['status_code'])) {
                    $status        = $info['status_code'];
                    $ret           = [
                        'r'  => $info['status_code'],
                        'rd' => isset(self::$status[$info['status_code']]) ? self::$status[$info['status_code']] : 'failed'
                    ];
                    unset($info['status_code']);
                    unset($info['status_message']);
                    $info['tx_id'] = $tx_id;
                    $ret['data']   = $info;
                }
            }
        } catch (Exception $ex) {
            
        }
        if (isset($postfiled['access_token']))
            unset($postfiled['access_token']);
        PlatformRecord::KeepRecord($account, $url, $postfiled, $result, $tx_id, $status);
        return $ret;
    }

    /**
     * access_token	String	用于认证的token
      coin_name	Stirng	币种名称
     * @param type $token
     * @param type $crypto
     * @return boolean
     */
    public static function authorization($token, $crypto) {
        $url       = self::getHost() . "/api/authorization";
        $postfiled = [
            'access_token' => $token,
            'coin_name'    => $crypto,
        ];
        // $userinfo  = TGameUser::getUserinfoByToken($token);
        $account   = 0; // $userinfo['user_id'];
        return self::run($account, $url, $postfiled);
    }

    /**
     * 下注接口
      access_token	String	用于认证的token
      coin_name	String	币种名称
      txn_id	String	游戏方订单id
      game_id	String	游戏id
      subgame_id	String	子游戏id(如果没有,可以不填写)
      total_bet	String	下注金额

     * @param type $account
     * @return boolean
     */
    public static function bet($token, $crypto, $total_amount) {
        $url       = self::getHost() . "/api/bet";
        $postfiled = [
            'access_token' => $token,
            'coin_name'    => $crypto,
            'game_id'      => 1,
            'subgame_id'   => 1,
            'total_bet'    => $total_amount
        ];
        $userinfo  = TGameUser::getUserinfoByToken($token);
        $account   = $userinfo['user_id'];
        return self::run($account, $url, $postfiled);
    }

    /**
     * 输赢接口
      access_token	String	用于认证的token
      coin_name	String	币种名称
      txn_id	String	游戏方订单id
      game_id	String	游戏id
      subgame_id	String	子游戏id(如果没有,可以不填写)
      total_win	String	游戏结果, 如果有正数结果视为盈利,会为用户增加余额
     * @param type $account
     * @return boolean
     */
    public static function result($token, $crypto, $total_amount) {
        $url       = self::getHost() . "/api/result";
        $postfiled = [
            'access_token' => $token,
            'coin_name'    => $crypto,
            'game_id'      => 1,
            'subgame_id'   => 1,
            'total_win'    => $total_amount
        ];
        $userinfo  = TGameUser::getUserinfoByToken($token);
        $account   = $userinfo['user_id'];
        return self::run($account, $url, $postfiled);
    }

    /**
     * 账户余额查询接口
     * access_token	String	用于认证的token
     * coin_name	String	币种名称
     * @param type $account
     * @return boolean
     */
    public static function balance($token, $crypto) {
        $url       = self::getHost() . "/api/getUserBalance";
        $postfiled = [
            'access_token' => $token,
            'coin_name'    => $crypto,
        ];
        $userinfo  = TGameUser::getUserinfoByToken($token);
        $account   = $userinfo['user_id'];
        return self::run($account, $url, $postfiled);
    }

    /**
     * 获取用户信息
      access_token	String	用于认证的token
      coin_name	String	币种名称
      txn_id	String	需要返还押注的那笔订单id
     * @param type $account
     * @return boolean
     */
    public static function refund($token, $crypto) {
        $url       = self::getHost() . "/api/getUserBalance";
        $postfiled = [
            'access_token' => $token,
            'coin_name'    => $crypto,
        ];
        $userinfo  = TGameUser::getUserinfoByToken($token);
        $account   = $userinfo['user_id'];
        return self::run($account, $url, $postfiled);
    }

    /**
     * 额外奖励接口
      access_token	String	用于认证的token
      coin_name	String	币种名称
      txn_id	String	游戏方订单id
      bonus_id(非必填)	String	游戏方事件id
      bonus_reward	String	奖励数量
      bonus_type	String	奖励方式
      game_id	String	游戏id
      subgame_id(非必填)	String	子游戏id
     * @param type $account
     * @return boolean
     */
    public static function bonusaward($token, $crypto, $bonus_id, $amount, $bonus_type) {
        $url       = self::getHost() . "/api/bonusaward";
        $postfiled = [
            'access_token' => $token,
            'coin_name'    => $crypto,
            'bonus_id'     => $bonus_id,
            'bonus_reward' => $amount,
            'bonus_type'   => $bonus_type,
            'game_id'      => 1,
            'subgame_id'   => 1,
        ];
        $userinfo  = TGameUser::getUserinfoByToken($token);
        $account   = $userinfo['user_id'];
        return self::run($account, $url, $postfiled);
    }

}
