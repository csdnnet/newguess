<?php

/**
 * Controller is the customized base controller class.
 * All controller classes for this application should extend from this base class.
 */

namespace app\modules\mineraward\components;

use yii\web\Controller;
use app\models\CUtil;
use Yii;
use app\modules\mineraward\models\TGameUser;
use app\modules\mineraward\models\GXCApi;
use app\modules\mineraward\models\CrystalAsset;

/**
 * 继承自框架的控制器类，增加了session校验、鉴权功能
 */
class CMyController extends Controller {

    protected $gxcservice;

    public function __construct($id, $module, $config = []) {
        $this->gxcservice = new \app\models\GXCBlockService();
        parent::__construct($id, $module, $config);
    }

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
        $agent        = $this->getRequestParam('get', 'agent', null);
        $access_token = CUtil::getRequestParam('cookie', 'token', null);
        $debug        = CUtil::getRequestParam('get', 'debug', 0);
        $shared       = CUtil::getRequestParam('cookie', 'shared', 0);
        $shared       = $shared != 0 ? $shared : CUtil::getRequestParam('default', 'shared', 0);
        $user_id      = CUtil::getRequestParam('cookie', 'userId', 0);

        $cache = Yii::$app->redisCache;
        $key   = __METHOD__ . "_" . $access_token;
        if (!$access_token) {
            return ['r' => 403, 'rd' => '请登录'];
        }

        $info = $cache->get($key);

        if ($access_token && !$agent && $info && $info['userId'] == $user_id) {
            return $this->access = array('r' => 0, 'rd' => 'ok', 'user_id' => $user_id, 'uuid' => $uuid);
        }

        if ($access_token && $agent) {
            $this->redirect("/mineraward/jewel/gemquiz" . ($shared ? "?shared={$shared}" : ""));
        }

        if ($info && $user_id != $info['userId']) {
            return ['r' => 403, 'rd' => '请登录'];
        }

        if (!$info || $agent) {
            $tokenInfo = GXCApi::getCheckToken($access_token, "blockcity");
            if (!$tokenInfo || !($tokenInfo["code"] == 100)) {
                return ['r' => 403, 'rd' => '登录态失效'];
            }

            $uid  = $tokenInfo["data"]["userId"];
            $uuid = $tokenInfo["data"]["uuid"];
            if (!$uid) {
                return ['r' => 403, 'rd' => '登录态失效'];
            }
            $user_id = TGameUser::getUserIdByUID($uid);
            if (!$user_id) {
                TGameUser::updateGameUser($uid, $uuid, $shared);
                $user_id = TGameUser::getUserIdByUID($uid);
            }
            $info           = [];
            $info['uid']    = $uid;
            $info['uuid']   = $uuid;
            $info['token']  = $access_token;
            $info['userId'] = $user_id;

            $cache->set($key, $info, 30 * 24 * 60 * 60);

            Yii::$app->response->cookies->add(new \yii\web\Cookie([
                'name'     => "userId",
                'value'    => $user_id,
                'path'     => '/',
                'domain'   => Yii::$app->params['root_domain'],
                'expire'   => time() + 3600 * 24 * 7,
                'httpOnly' => FALSE,
                'secure'   => YII_ENV == "prod" ? true : false
            ]));
        }

        return $this->access = array('r' => 0, 'rd' => 'ok', 'user_id' => $info['userId']);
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

    /**
     * 
     * @param type $action
     * @param type $result
     * @return type
     */
    public function afterAction($action, $result) {
        $costtime = 1000 * (microtime(true) - YII_BEGIN_TIME);
        if ($costtime > 3000) {
            $action_id = "app\\" . $this->module->id . "\\" . $this->id . "\\" . $action->id;
            CUtil::writeLog(__FUNCTION__, 0, "{$action_id} request time too long:" . $costtime, $costtime, 'warning', $action_id);
        }
        return parent::afterAction($action, $result);
    }

    /**
     * 获取Block number Hash info
     * @param type $blockNum
     * @return boolean
     */
    protected function getHash($blockNum) {
        return $this->gxcservice->getBlockInfo($blockNum);
    }

    protected function getBlockId() {
        return $this->gxcservice->getFreshBlockId();
    }

}
