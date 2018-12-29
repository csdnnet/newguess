<?php

/**
 * Controller is the customized base controller class.
 * All controller classes for this application should extend from this base class.
 */

namespace app\components;

use yii\web\Controller;
use app\models\CUtil;
use app\models\CError;
use app\components\CSession;
use Yii;
use yii\base\InlineAction;
use yii\base\Exception;
use yii\helpers\Url;
use yii\web\BadRequestHttpException;
use app\modules\mineraward\models\TGameUser;
use app\modules\mineraward\models\CrystalAsset;

/**
 * 继承自框架的控制器类，增加了session校验、鉴权功能
 */
class CMyController extends Controller {

    /**
     * 获取请求的参数
     * @param $type 参数类型，取值为"cookie"，"get"，"post"
     * @param $name 参数名字
     * @return 返回参数值，如果没有该参数，返回null
     */
    protected function getRequestParam($type, $name, $default = 0) {
        $data    = NULL;
        $request = Yii::$app->request;
        switch ($type) {
            case "cookie":
                if (isset($request->cookies[$name])) {
                    $data = $request->cookies[$name]->value;
                } else {
                    $data = $default;
                }
                break;
            case "get":
                $data = $request->get($name, $default);
                break;
            case "post":
                $data = $request->post($name, $default);
                break;
            default: //先获取post参数，如果为空，再获取get参数。
                $data = $request->post($name);
                if (!($data)) {
                    $data = $request->get($name, $default);
                }
        }
        return $data;
    }

    /**
     * get 请求
     * @param type $url
     * @param type $param
     * @return type
     */
    protected function get($url, $param) {
        $url    = $url . "?" . $param;
        $ch     = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_BINARYTRANSFER, true);
        $output = curl_exec($ch);
        return $output;
    }

    /**
     * post请求
     * @param type $url
     * @param type $param
     * @return type
     */
    protected function post($url, $param) {
        $ch   = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $param);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $data = curl_exec($ch);
        curl_close($ch);
        return $data;
    }

    protected $access = null;

    /**
     * 校验登录态
     * @return array('iRet' => 0, 'sMsg' => 'ok', 'userid' => $user_id)
     */
    protected function checkAccess() {
        //记录请求日志，调试用
        $debug = $this->getRequestParam('get', 'debug', null);
        if ($debug) {
            return $this->access = array('r' => 0, 'rd' => 'ok', 'user_id' => 65957, 'uuid' => "3wduUqSK29DgvgDwr2y076515654");
        }
        $access_token = CUtil::getRequestParam('cookie', 'token', '');
        if (!$access_token) {
            return ['r' => 403, 'rd' => '请登录'];
        }
        $redis = Yii::$app->redis;
        $info  = $redis->get(md5($access_token));
        if (!$info) {
            $info = \app\modules\mineraward\models\GXCApi::getCheckToken($access_token);
            if (!$info && ($info["code"] == 100 || $info["code"] == "success")) {
                return ['r' => 403, 'rd' => '登录态失效'];
            }
            $redis->set(md5($access_token), json_encode($info), "EX",3 * 60);
        }else{
            $info = json_decode($info, true);
        }
        if (!$info && ($info["code"] == 100 || $info["code"] == "success")) {
            return ['r' => 403, 'rd' => '登录态失效'];
        }
        $uid  = $info["data"]["userId"];
        $uuid = $info["data"]["uuid"];
        if (!$uid) {
            return ['r' => 403, 'rd' => '登录态失效'];
        }

        $user_id = TGameUser::getUserIdByUID($uid);
        if (!$user_id) {
            $shared  = $this->getRequestParam('get', 'shared', null);
            TGameUser::updateGameUser($uid, $uuid, $shared);
            $user_id = TGameUser::getUserIdByUID($uid);
        }
        // 校验登录态
        return $this->access = array('r' => 0, 'rd' => 'ok', 'user_id' => $user_id, 'uuid' => $uuid);
    }

    protected function authCheck($gamename = null) {
        return $this->checkAccess();
    }

    public function get_user_id() {
        if (!$this->access) {
            $this->authCheck();
        }
        return $this->access ? $this->access["user_id"] : false;
    }

}
