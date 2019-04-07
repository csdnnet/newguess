<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\luckyminer\models;

use Yii;
use app\models\CUtil;
use app\modules\luckyminer\models\TGameUser;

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
        return "http://47.56.43.220:190/gameApi/coinGameApi";// Yii::$app->params['api_domain'];
    }

    /**
     * access_token	String	用于认证的token
      coin_name	Stirng	币种名称
     * @param type $token
     * @param type $crypto
     * @return boolean
     */
    public static function authorization($token, $crypto) {
        if (YII_ENV_DEV) {
            return [
                'r'    => 0,
                'rd'   => "OK",
                'data' => [
                    'user_id' => 65956,
                    'balance' => 100
                ]
            ];
        }
        $data      = [];
        $curl      = new \linslin\yii2\curl\Curl();
        $url       = self::getHost() . "/api/authorization";
        $curl->setOption(CURLOPT_TIMEOUT, 5);
        $curl->setOption(CURLOPT_SSL_VERIFYPEER, false);
        $curl->setOption(CURLOPT_HTTPHEADER, ['Content-Type' => 'application/json',]);
        $curl->setOption(CURLOPT_RETURNTRANSFER, 1);
        $postfiled = [
            'access_token' => $token,
            'coin_name'    => $crypto,
        ];
        $curl->setRequestBody(json_encode($postfiled));
        $info      = $curl->post($url);

        if ($info) {
            $info = json_decode($info, true);
            if (isset($info['status_code']) && $info['status_code'] == 0) {
                $data = [
                    'user_id' => $info['user_id'],
                    'balance' => $info['balance']
                ];
            }
            return [
                'r'    => $info['status_code'],
                'rd'   => self::$status[$info['status_code']],
                'data' => $data
            ];
        }
        return false;
    }

    /**
     * 下注接口
      access_token	String	用于认证的token
      coin_name	String	币种名称
      txn_id	String	游戏方订单id
      game_id	String	游戏id
      subgame_id	String	子游戏id(如果没有,可以不填写)
      total_bet	String	下注金额

     * @param type $userid
     * @return boolean
     */
    public static function bet($token, $crypto, $total_amount) {
        if (YII_ENV_DEV) {
            return [
                'r'    => 0,
                'rd'   => "OK",
                'data' => [
                    'user_id' => 65956,
                    'balance' => 100
                ]
            ];
        }
        $tx_id     = date("YmdHis") . (100000000 + \app\components\CRedis::getUniqueNumber());
        $data      = [];
        $curl      = new \linslin\yii2\curl\Curl();
        $url       = self::getHost() . "/api/bet";
        $curl->setOption(CURLOPT_TIMEOUT, 5);
        $curl->setOption(CURLOPT_SSL_VERIFYPEER, false);
        $curl->setOption(CURLOPT_HTTPHEADER, ['Content-Type' => 'application/json',]);
        $curl->setOption(CURLOPT_RETURNTRANSFER, 1);
        $postFiled = [
            'access_token' => $token,
            'coin_name'    => $crypto,
            'txn_id'       => $tx_id,
            'game_id'      => 1,
            'subgame_id'   => 1,
            'total_bet'    => $total_amount
        ];
        $curl->setRequestBody(json_encode($postFiled));
        $info      = $curl->post($url);
        if ($info) {
            $info = json_decode($info, true);
            if (isset($info['status_code']) && $info['status_code'] == 0) {
                $data = [
                    'tx_id'   => $tx_id,
                    'balance' => $info['balance']
                ];
            } else {
                $data = [
                    'tx_id' => $tx_id
                ];
            }
            return [
                'r'    => $info['status_code'],
                'rd'   => self::$status[$info['status_code']],
                'data' => $data
            ];
        }
        return FALSE;
    }

    /**
     * 输赢接口
      access_token	String	用于认证的token
      coin_name	String	币种名称
      txn_id	String	游戏方订单id
      game_id	String	游戏id
      subgame_id	String	子游戏id(如果没有,可以不填写)
      total_win	String	游戏结果, 如果有正数结果视为盈利,会为用户增加余额
     * @param type $userid
     * @return boolean
     */
    public static function result($token, $crypto, $total_amount) {
        if (YII_ENV_DEV) {
            return [
                'r'    => 0,
                'rd'   => "OK",
                'data' => [
                    'user_id' => 65956,
                    'balance' => 100
                ]
            ];
        }
        $tx_id     = date("YmdHis") . (100000000 + \app\components\CRedis::getUniqueNumber());
        $data      = [];
        $curl      = new \linslin\yii2\curl\Curl();
        $url       = self::getHost() . "/api/result";
        $curl->setOption(CURLOPT_TIMEOUT, 5);
        $curl->setOption(CURLOPT_SSL_VERIFYPEER, false);
        $curl->setOption(CURLOPT_HTTPHEADER, ['Content-Type' => 'application/json',]);
        $curl->setOption(CURLOPT_RETURNTRANSFER, 1);
        $postFiled = [
            'access_token' => $token,
            'coin_name'    => $crypto,
            'txn_id'       => $tx_id,
            'game_id'      => 1,
            'subgame_id'   => 1,
            'total_win'    => $total_amount
        ];
        $curl->setRequestBody(json_encode($postFiled));
        $info      = $curl->post($url);
        if ($info) {
            $info = json_decode($info, true);
            if (isset($info['status_code']) && $info['status_code'] == 0) {
                $data = [
                    'balance' => $info['balance'],
                    'tx_id'   => $tx_id
                ];
            }
            return [
                'r'    => $info['status_code'],
                'rd'   => self::$status[$info['status_code']],
                'data' => $data
            ];
        }
        return FALSE;
    }

    /**
     * 账户余额查询接口
     * access_token	String	用于认证的token
     * coin_name	String	币种名称
     * @param type $userid
     * @return boolean
     */
    public static function balance($token, $crypto) {
        if (YII_ENV_DEV) {
            return [
                'r'    => 0,
                'rd'   => "OK",
                'data' => [
                    'user_id' => 65956,
                    'balance' => 100
                ]
            ];
        }
        $data      = [];
        $curl      = new \linslin\yii2\curl\Curl();
        $url       = self::getHost() . "/api/getUserBalance";
        $curl->setOption(CURLOPT_TIMEOUT, 5);
        $curl->setOption(CURLOPT_SSL_VERIFYPEER, false);
        $curl->setOption(CURLOPT_HTTPHEADER, ['Content-Type' => 'application/json',]);
        $curl->setOption(CURLOPT_RETURNTRANSFER, 1);
        $postFiled = [
            'access_token' => $token,
            'coin_name'    => $crypto,
        ];
        $curl->setRequestBody(json_encode($postFiled));
        $info      = $curl->post($url);
        if ($info) {
            $info = json_decode($info, true);
            if (isset($info['status_code']) && $info['status_code'] == 0) {
                $data = [
                    'balance' => $info['balance']
                ];
            }
            return [
                'r'    => $info['status_code'],
                'rd'   => self::$status[$info['status_code']],
                'data' => $data
            ];
        }
        return FALSE;
    }

    /**
     * 获取用户信息
      access_token	String	用于认证的token
      coin_name	String	币种名称
      txn_id	String	需要返还押注的那笔订单id
     * @param type $userid
     * @return boolean
     */
    public static function refund($token, $crypto) {
        if (YII_ENV_DEV) {
            return [
                'r'    => 0,
                'rd'   => "OK",
                'data' => [
                    'user_id' => 65956,
                    'balance' => 100
                ]
            ];
        }
        $tx_id     = date("YmdHis") . (100000000 + \app\components\CRedis::getUniqueNumber());
        $data      = [];
        $curl      = new \linslin\yii2\curl\Curl();
        $url       = self::getHost() . "/api/getUserBalance";
        $curl->setOption(CURLOPT_TIMEOUT, 5);
        $curl->setOption(CURLOPT_SSL_VERIFYPEER, false);
        $curl->setOption(CURLOPT_HTTPHEADER, ['Content-Type' => 'application/json',]);
        $curl->setOption(CURLOPT_RETURNTRANSFER, 1);
        $postFiled = [
            'access_token' => $token,
            'coin_name'    => $crypto,
            'txn_id'       => $tx_id,
        ];
        $curl->setRequestBody(json_encode($postFiled));
        $info      = $curl->post($url);
        if ($info) {
            $info = json_decode($info, true);
            if (isset($info['status_code']) && $info['status_code'] == 0) {
                $data = [
                    'balance' => $info['balance'],
                    'tx_id'   => $tx_id
                ];
            }
            return [
                'r'    => $info['status_code'],
                'rd'   => self::$status[$info['status_code']],
                'data' => $data
            ];
        }
        return FALSE;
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
     * @param type $userid
     * @return boolean
     */
    public static function bonusaward($token, $crypto, $tx_id, $amount, $bonus_type) {
        if (YII_ENV_DEV) {
            return [
                'r'    => 0,
                'rd'   => "OK",
                'data' => [
                    'user_id' => 65956,
                    'balance' => 100
                ]
            ];
        }
        $tx_id     = date("YmdHis") . (100000000 + \app\components\CRedis::getUniqueNumber());
        $data      = [];
        $curl      = new \linslin\yii2\curl\Curl();
        $url       = self::getHost() . "/api/bonusaward";
        $curl->setOption(CURLOPT_TIMEOUT, 5);
        $curl->setOption(CURLOPT_SSL_VERIFYPEER, false);
        $curl->setOption(CURLOPT_HTTPHEADER, ['Content-Type' => 'application/json',]);
        $curl->setOption(CURLOPT_RETURNTRANSFER, 1);
        $postFiled = [
            'access_token' => $token,
            'coin_name'    => $crypto,
            'txn_id'       => $tx_id,
            'bonus_id'     => $bonus_id,
            'bonus_reward' => $amount,
            'bonus_type'   => $bonus_type,
            'game_id'      => 1,
            'subgame_id'   => 1,
        ];
        $curl->setRequestBody(json_encode($postFiled));
        $info      = $curl->post($url);
        if ($info) {
            $info = json_decode($info, true);
            if (isset($info['status_code']) && $info['status_code'] == 0) {
                $data = [
                    'balance' => $info['balance'],
                    'tx_id'   => $tx_id
                ];
            }
            return [
                'r'    => $info['status_code'],
                'rd'   => self::$status[$info['status_code']],
                'data' => $data
            ];
        }
        return FALSE;
    }

    public static function getShareCode($userid) {
        $curl       = new \linslin\yii2\curl\Curl();
        $url        = self::getHost() . "/blockcity/blockCode";
        $postFields = [
            "title"   => "幸运矿工",
            "content" => "猜对区块链挖矿矿工赢大奖",
            "url"     => self::getHost() . "/luckyminer/miner/gemquiz?shared=" . $userid
        ];
        $response   = $curl->setOption(CURLOPT_TIMEOUT, 3)
                ->setOption(CURLOPT_SSL_VERIFYPEER, false)
                ->setOption(CURLOPT_POST, true)->setRequestBody(json_encode($postFields))
                ->setHeaders([
                    'Content-Type'   => 'application/json',
                    'Content-Length' => strlen(json_encode($postFields))
                ])
                ->post($url);
        if ($response) {
            return $info = json_decode($response, true);
        }
        return false;
    }

    /**
      #幸运矿工#复制这条信息，打开布洛克城，即可和你朋友一起[幸运矿工] ¥wehHK45hkoa¥
     */
}
