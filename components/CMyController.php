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

/**
 * 继承自框架的控制器类，增加了session校验、鉴权功能
 */
class CMyController extends Controller {

    /**
     * @var string the default layout for the controller view. Defaults to '//layouts/column1',
     * meaning using a single column layout. See 'protected/views/layouts/column1.php'.
     */
//    public $layout = 'main';

    /**
     * @var array context menu items. This property will be assigned to {@link CMenu::items}.
     */
    public $menu = array();

    /**
     * @var array the breadcrumbs of the current page. The value of this property will
     * be assigned to {@link CBreadcrumbs::links}. Please refer to {@link CBreadcrumbs::links}
     * for more details on how to specify this property.
     */
    public $breadcrumbs = array();

    /*
     * 获取json响应串
     * @param $result_array 响应数组
     * @param $type 参数类型，取值为"get"，"post"
     * @return 
     */

    protected function getCallbackJson($result_array, $type = 'get') {
        $jsonstr = json_encode($result_array);
        $request = Yii::$app->request;
        $prejson = $request->getParam('jsoncallback', 0);
        if (!!$prejson) {
            if ($type == 'post') {
                return '<script>window.parent.' . $prejson . "(" . $jsonstr . ")" . '</script>';
            } else {
                return $prejson . "(" . $jsonstr . ")";
            }
        }
        return $jsonstr;
    }

    /*
     * 获取请求的参数
     * @param $type 参数类型，取值为"cookie"，"get"，"post"
     * @param $name 参数名字
     * @return 返回参数值，如果没有该参数，返回null
     */

    protected function getRequestParam($type, $name, $default = 0) {
        $data = NULL;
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
                $data = $request->getQuery($name, $default);
                break;
            case "post":
                $data = $request->getPost($name, $default);
                break;
            default:
                $data = $request->getParam($name, $default);
                break;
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
        $url = $url . "?" . $param;
        $ch = curl_init();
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
        $ch = curl_init();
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
    protected function checkAccess2($checkSign = TRUE) {
        $start = microtime(TRUE);
        $func = __FUNCTION__;

        //记录请求日志，调试用
        // $msg = "get:" . json_encode($_GET) . ",post:" . json_encode($_POST) . ",cookie:" . json_encode($_COOKIE);
        // CUtil::writeLog($func, 0, $msg, microtime(TRUE) - $start, 'info', __METHOD__);
        $user_id = CUtil::getRequestParam('cookie', 'userid', '');
        $session_id = CUtil::getRequestParam('cookie', 'sessionid', '');
		
		//测试用
		if (preg_match('/^\d{1,16}$/', $user_id) && $user_id <= 1000000000000000+2000){
			return ['iRet' => 0, 'sMsg' => 'ok', 'userid' => $user_id];
		}
		
        // 校验参数
        if (!preg_match('/^\d{1,16}$/', $user_id) || !preg_match('/^[0-9a-zA-Z]{32}$/', $session_id)) {
            $this->access = CError::getError(CError::ERR_SESSION_PARAMS, '登录态校验参数错误');
        } else {
            $session = new CSession();
            if (!$session->checkSessionid($user_id, $session_id)) {
                $this->access = CError::getError(CError::ERR_LOGIN, '登录态失效，请重新登录');
            }
        }

        // 校验登录态

        return $this->access ? $this->access : $this->access = array('iRet' => 0, 'sMsg' => 'ok', 'userid' => $user_id);
    }
    
    /**
     * 校验登录态
     * @return array('iRet' => 0, 'sMsg' => 'ok', 'userid' => $user_id)
     */
    protected function checkAccesslot2($checkSign = TRUE) {
        $start = microtime(TRUE);
        $func = __FUNCTION__;

        //记录请求日志，调试用
        // $msg = "get:" . json_encode($_GET) . ",post:" . json_encode($_POST) . ",cookie:" . json_encode($_COOKIE);
        // CUtil::writeLog($func, 0, $msg, microtime(TRUE) - $start, 'info', __METHOD__);
        $user_id = CUtil::getRequestParam('cookie', 'userid', '');
        $session_id = CUtil::getRequestParam('cookie', 'lotsessionid', '');

        // 校验参数
        if (!preg_match('/^\d{1,16}$/', $user_id) || !preg_match('/^[0-9a-zA-Z]{32}$/', $session_id)) {
            $this->access = CError::getError(CError::ERR_SESSION_PARAMS, '登录态校验参数错误');
        } else {
            $session = new CSession();
            if (!$session->checklotSessionid($user_id, $session_id)) {
                $this->access = CError::getError(CError::ERR_LOGIN, '登录态失效，请重新登录');
            }
        }

        // 校验登录态

        return $this->access ? $this->access : $this->access = array('iRet' => 0, 'sMsg' => 'ok', 'userid' => $user_id);
    }


    /**
     * @重载controller里的beforeAction方法,用于CSRF校验
     */
    public function beforeAction($action) {
        //if ($this->enableCsrfValidation && Yii::$app->getErrorHandler()->exception === null && !$this->validateCsrfToken()) {
        //    throw new BadRequestHttpException(Yii::t('yii', 'Unable to verify your data submission.'));
        //}
        return true;
    }

    public function validateCsrfToken() {

        $request = Yii::$app->request;

        $method = $request->getMethod();
        // only validate CSRF token on non-"safe" methods http://www.w3.org/Protocols/rfc2616/rfc2616-sec9.html#sec9.1.1
        if (!$this->enableCsrfValidation || in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) {
            return true;
        }

        if (!isset($_POST['_csrf'])) {
            if (YII_ENV_DEV) {
                throw new Exception("lost csrf in cookie or post body");
            } else {
                return false;
            }
        }
        $token = $_POST['_csrf'];
        $trueToken = $request->getCookies()->getValue('_csrf');

        $token = trim($token);
        $trueToken = trim($trueToken);

        if (empty($token) || empty($trueToken)) {
            if (YII_ENV_DEV) {
                throw new Exception("lost csrf in cookie or post body");
            } else {
                return false;
            }
        }
        return $token === $trueToken;
    }



}
