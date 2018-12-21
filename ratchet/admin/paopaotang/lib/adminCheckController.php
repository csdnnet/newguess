<?php

namespace app\controllers;

use Yii;
use app\components\CMyController;
use app\models\CUtil;
use app\models\CError;
use app\models\CAccount;

class adminCheckController extends CMyController {

    const USER_TYPE_ADMIN = 10000;
    const USER_TYPE_REPORT = 1000;
	const USER_TYPE_LOTTERY = 1001;

    public function getUserType($user_id) {
		$user_id = intval($user_id);
		$admin_user = [2088812040534885, 2088902001748191, 2088902319381244, 2088012395477318, 2088722639229347, 2088902180166980, 2088502627490586, 2088702882514764,2088902893315071,2088502436206695,2088802751507393];
		$lottery_user = [2088002096293610, 2088102007729365,2088002100571484];
		$report_user = [2088002096293610, 2088522182896759,2088102007729365];
		$user_types = [];
        if (in_array($user_id, $admin_user, true)) {
            $user_types[] = self::USER_TYPE_ADMIN;
        }
		if (in_array($user_id, $lottery_user, true)) {
            $user_types[] = self::USER_TYPE_LOTTERY;
        }
        if (in_array($user_id, $report_user, true)) {
            $user_types[] = self::USER_TYPE_REPORT;
        }
        return $user_types;
    }

    public function checkValidUser() {
        $auth_code = CUtil::getRequestParam('get', 'auth_code', '');
        $isguess = CUtil::getRequestParam('get', 'goguess', '');
        $user_id = CUtil::getRequestParam('cookie', 'userid', '');
        $sessionid = CUtil::getRequestParam('cookie', 'sessionid', '');
        $noredirect = CUtil::getRequestParam('get', 'noredirect', 0);
        
        //echo "$auth_code $user_id $sessionid".PHP_EOL;
        
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        $ret = array('iRet' => 0, 'sMsg' => 'ok');

        $web_domain = urlencode("game.mengbaofun.com");
        $appid = CAccount::ALIPAY_APP_ID;
        //校验登录态
        $ret = $this->checkAccess2();
        if ($ret['iRet'] == 0) {
            if ($noredirect){
                header("Location: https://".$_SERVER["SERVER_NAME"]."/game-admin/index.php");
                exit;
            }
            $user_id = $ret['userid'];
            $user_type = $this->getUserType($user_id);
            if ($user_type <= 0) {
                exit;
            }
            return $user_type;
        }
        
        /*$res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            $user_id = $res['userid'];
            $user_type = $this->getUserType($user_id);
            if ($user_type <= 0) {
                exit;
            }
            return $user_type;
        }*/
        $origin_url = "https://".$_SERVER["SERVER_NAME"]."/h5/redirect";
        if ($noredirect){
            $origin_url = "https://".$_SERVER["SERVER_NAME"]."/h5/guess";
        }
        $redirect_url = "https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=" . urlencode($origin_url);
        header("Location: $redirect_url");
        exit;
    }

}
