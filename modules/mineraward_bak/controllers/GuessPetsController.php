<?php

/**
 * Created by PhpStorm.
 * User: admin
 * Date: 2017/6/8
 * Time: 11:03
 */

namespace app\modules\mineraward\controllers;

use Yii;
use app\modules\guesspets\controllers\CommController;
use app\components\WeiXin;
use app\models\CUtil;
use app\models\CError;
use app\modules\guesspets\models\GuessPets;
use app\modules\guesspets\models\UserModel;
use app\models\CAccount;
use app\components\CRedisKeys;

class GuessPetsController extends CommController {

    //维护
    public function beforeAction($action) {
        echo json_encode(['iRet' => 99, 'sMsg' => '服务器维护中，请稍候…']);
//        $user_id = CUtil::getRequestParam('cookie', 'userid', '');
//        if (CSeesaw::userIsBlack($user_id)) {
//            echo json_encode(['iRet' => 99, 'sMsg' => '服务器维护中，请稍候…']);
//            return false;
//        }
        return false;
    }

    /**
     * @return array
     * 微信登陆 走 UnionID 机制
     * https://open.weixin.qq.com/cgi-bin/showdocument?action=dir_list&t=resource/res_list&verify=1&id=open1419317853&token=03db5ec2e5d52b9a5f3d82390e836d5731ecb4ab&lang=zh_CN
     */
    public function actionLogin() {

        $ret = WeiXin::factory()->getGpAccessInfo($code);

        $ret       = ['openid' => 111111];
        $user_info = UserModel::getOneByOpenId($ret['openid']);
        //账号不存在则主动注册
        !$user_info && $user_info = UserModel::register($ret['openid']);

        //如果用户金币数量少于10000则补齐10000
        //   $isSendGold = UserModel::dayReward($ret['openid']);

        return CUtil::json_response(0, 'ok', ['sessionid' => $sessionid, 'isSendGold' => $isSendGold]);
    }

    /*
     * 获取进度信息
     */

    public function actionInfo() {
        $start     = microtime(TRUE);
        $func      = __FUNCTION__;
        $headers   = Yii::$app->request->headers;
        $sessionid = $headers->get('sessionid');

        // 获取openid
        $ret = UserModel::getOpenId($sessionid);
        if ($ret['iRet'] != 0) {
            CUtil::writeLog($func, $ret['iRet'], json_encode($ret), microtime(TRUE) - $start, 'error', __METHOD__);
            goto end;
        }

        //获取userid
        $userid = UserModel::getUserIdByOpenId($ret['openid']);
        if ($userid == 0) {
            CUtil::writeLog($func, -1, $userid, microtime(TRUE) - $start, 'error', __METHOD__);
            goto end;
        }

        // 获取游戏进度信息
        $Guesspets = new Guesspets();
        $ret       = $Guesspets->info($userid);
        end:
        CUtil::writeLog($func, 0, json_encode($ret), microtime(TRUE) - $start, 'info', __METHOD__);
        return json_encode($ret);
    }

    /*
     * 投入
     */

    public function actionAdd() {
        $start     = microtime(TRUE);
        $func      = __FUNCTION__;
        $headers   = Yii::$app->request->headers;
        $sessionid = $headers->get('sessionid');

        $roundid = CUtil::getRequestParam('post', 'roundid', 0);
        $turnid  = CUtil::getRequestParam('post', 'turnid', 0);
        $option  = CUtil::getRequestParam('post', 'option', 0);
        $gold    = CUtil::getRequestParam('post', 'gold', 0);

        // 校验参数
        if (!in_array($gold, [100, 200, 400, 800, 1600, 3200, 6400, 12800]) || !preg_match('/(1|2|3|4)$/', $option)) {
            $ret = CError::getError(CError::ERR_PARAM, '参数错误');
            goto end;
        }

        // 获取openid
        $ret = UserModel::getOpenId($sessionid);
        if ($ret['iRet'] != 0) {
            CUtil::writeLog($func, $ret['iRet'], json_encode($ret), microtime(TRUE) - $start, 'error', __METHOD__);
            goto end;
        }

        //获取userid
        $userid = UserModel::getUserIdByOpenId($ret['openid']);
        if ($userid == 0) {
            CUtil::writeLog($func, -1, $userid, microtime(TRUE) - $start, 'error', __METHOD__);
            goto end;
        }

        // 投入
        $Guesspets = new Guesspets();
        $ret       = $Guesspets->add($userid, $roundid, $turnid, $option, $gold);
        end:
        CUtil::writeLog($func, 0, json_encode($ret), microtime(TRUE) - $start, 'info', __METHOD__);
        return json_encode($ret);
    }

    public function actionQuerygold() {
        $start     = microtime(TRUE);
        $func      = __FUNCTION__;
        $headers   = Yii::$app->request->headers;
        $sessionid = $headers->get('sessionid');

        // 获取用户id
        $ret = UserModel::getOpenId($sessionid);
        if ($ret['iRet'] != 0) {
            CUtil::writeLog($func, $ret['iRet'], json_encode($ret), microtime(TRUE) - $start, 'error', __METHOD__);
            goto end;
        }

        // 查询
        $ret = UserModel::getGoldByOpenId($ret['openid']);
        end:
        CUtil::writeLog($func, 0, json_encode($ret), microtime(TRUE) - $start, 'info', __METHOD__);
        return json_encode($ret);
    }

}
