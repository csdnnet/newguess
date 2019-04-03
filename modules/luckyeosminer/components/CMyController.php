<?php

/**
 * Controller is the customized base controller class.
 * All controller classes for this application should extend from this base class.
 */

namespace app\modules\luckyeosminer\components;

use yii\web\Controller;
use app\models\CUtil;
use Yii;
use app\modules\luckyeosminer\models\TGameUser;
use app\modules\luckyeosminer\models\GXCApi;
use app\modules\luckyeosminer\models\CrystalAsset;

/**
 * 继承自框架的控制器类，增加了session校验、鉴权功能
 */
class CMyController extends Controller {

    protected $eosservice;

    public function init() {
        $this->eosservice = new \app\models\EOSBlockService();
        $lang             = $this->getRequestParam("default", "lang", false);
        if ($lang) {
            if (in_array($lang, ['zh-CN', 'en'])) {
                Yii::$app->language = $lang;
            } else {
                $lang               = 'zh-CN';
                Yii::$app->language = $lang;
            }
            Yii::$app->response->cookies->add(new \yii\web\Cookie([
                'name'     => "lang",
                'value'    => $lang,
                'path'     => '/',
                'domain'   => Yii::$app->params['root_domain'],
                'expire'   => time() + 3600 * 24 * 7,
                'httpOnly' => FALSE,
                'secure'   => YII_ENV == "prod" ? true : false
            ]));
        } elseif (isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
            $lang = explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE']);
            if ($lang) {
                $lang = strtolower(str_replace('-', '_', $lang[0]));
                if (!in_array($lang, ['zh-CN', 'en'])) {
                    $lang = FALSE;
                }
            }
            Yii::$app->language = $lang ? $lang : "zh-CN";
        } else {
            Yii::$app->language = $lang ? $lang : "zh-CN";
        }
        return parent::init();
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
     * @return array('iRet' => 0, 'sMsg' => 'ok', 'account' => $user_id)
     */
    protected function checkAccess() {
//        $access_token = CUtil::getRequestParam('cookie', 'token', '');
        $agent   = $this->getRequestParam('get', 'agent', null);
        $account = CUtil::getRequestParam('cookie', 'account', 0);
        $shared  = CUtil::getRequestParam('cookie', 'shared', "");
        $shared  = !$shared ? $shared : CUtil::getRequestParam('default', 'shared', "");
        $info    = TGameUser::getGameUserInfoByAccount($account);
        if (!$info && $account) {
            TGameUser::updateGameUser($account, $shared, $agent);
        }
        if (!$info && !$account && $shared) {
            Yii::$app->response->cookies->add(new \yii\web\Cookie([
                'name'     => "shared",
                'value'    => $shared,
                'path'     => '/',
                'domain'   => Yii::$app->params['root_domain'],
                'expire'   => time() + 3600 * 24 * 7,
                'httpOnly' => FALSE,
                'secure'   => YII_ENV == "prod" ? true : false
            ]));
        }
        return $this->access = array('r' => 0, 'rd' => 'ok', 'account' => $account);
    }

    protected function authCheck($gamename = null) {
        return $this->checkAccess();
    }

    public function get_account() {
        return $this->access ? $this->access["account"] : 0;
    }

    public function returnJson($code, $message, $data = []) {
        $ret = ['r' => $code, 'rd' => $message, 'data' => $data];
        return json_encode($ret);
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
        return $this->eosservice->getBlockInfo($blockNum);
    }

    protected function getBlockId() {
        return $this->eosservice->getFreshBlockIdFrond();
    }

}
