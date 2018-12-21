<?php

namespace app\controllers;

use app\models\CSeesawTop;
use app\models\GuessExchange;
use app\modules\api\models\CommModel;
use Yii;
use app\components\CMyController;
use app\models\CUtil;
use yii\web\Controller;
use app\models\CAccount;
use app\models\CAccount_1;
use app\models\CReportxly;
use app\models\CSigninDaily;
use app\models\Guessnewbie;
use app\models\Guesstask;
use app\models\CSocial;
use app\models\CPower;
use app\models\CUserScore;
use app\models\CSeesaw;

class H5Controller extends CMyController {
    /*
      //维护
      public function beforeAction($action) {
      $user_id = CUtil::getRequestParam('cookie', 'userid', '');
      $this->redirect('https://game.mengbaofun.com/site/maintain');
      return false;
      }
      //黑名单
     */

    public $layout = false;

    //游戏中心视图
    public function actionGuess() {
        $auth_code = CUtil::getRequestParam('get', 'auth_code', '');
        $isguess   = CUtil::getRequestParam('get', 'goguess', '');
        $user_id   = CUtil::getRequestParam('cookie', 'userid', '');
        $sessionid = CUtil::getRequestParam('cookie', 'sessionid', '');
        $alich     = CUtil::getRequestParam('get', 'alich', '1');
        $start     = microtime(TRUE);
        $func      = __FUNCTION__;
        $ret       = array('iRet' => 0, 'sMsg' => 'ok');

        $web_domain = urlencode(Yii::$app->params['web_domain']);
        $appid      = CAccount::ALIPAY_APP_ID;

        $isblacklist = CAccount::isInBlacklist($user_id);

        //校验登录态
        $ret = $this->checkAccess2();
        if ($ret['iRet'] == 0) {
            $ret['alich'] = $alich;
            CUtil::writeLog($func, 0, json_encode($ret), microtime(TRUE) - $start, 'warning', __METHOD__);
            CReportxly::insertReport(CReportxly::TYPEID_PV, CUtil::getOrigin(), $user_id, '');
            CSigninDaily::Signin($user_id);
//            if(in_array($user_id%10, [2, 5])){
            return $this->render('gamecenter_v2', ['isblacklist' => $isblacklist]);
//            }
//            return $this->render('gamecenter',['isblacklist' => $isblacklist]);
        }

        //阿里登录
        $res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            $isblacklist  = CAccount::isInBlacklist($res['userid']);
            $res['alich'] = $alich;
            CUtil::writeLog($func, 0, json_encode($res), microtime(TRUE) - $start, 'warning', __METHOD__);
            $user_id      = $res['userid'];
            CReportxly::insertReport(CReportxly::TYPEID_PV, CUtil::getOrigin(), $res['userid'], '');
            CSigninDaily::Signin($user_id);
//            if(in_array($user_id%10, [2, 5])){
            return $this->render('gamecenter_v2', ['isblacklist' => $isblacklist]);
//            }
//            return $this->render('gamecenter',['isblacklist' => $isblacklist]);
        }

        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Fguess%3Falich%3D$alich");
    }

    //游戏中心视图v2
    public function actionGuessv2() {
        $auth_code = CUtil::getRequestParam('get', 'auth_code', '');
        $isguess   = CUtil::getRequestParam('get', 'goguess', '');
        $user_id   = CUtil::getRequestParam('cookie', 'userid', '');
        $sessionid = CUtil::getRequestParam('cookie', 'sessionid', '');
        $alich     = CUtil::getRequestParam('get', 'alich', '1');
        $start     = microtime(TRUE);
        $func      = __FUNCTION__;
        $ret       = array('iRet' => 0, 'sMsg' => 'ok');

        $web_domain = urlencode(Yii::$app->params['web_domain']);
        $appid      = CAccount::ALIPAY_APP_ID;

        $isblacklist = CAccount::isInBlacklist($user_id);
        //校验登录态
        $ret         = $this->checkAccess2();
        if ($ret['iRet'] == 0) {
            $ret['alich'] = $alich;
            CUtil::writeLog($func, 0, json_encode($ret), microtime(TRUE) - $start, 'warning', __METHOD__);
            CReportxly::insertReport(CReportxly::TYPEID_PV, CUtil::getOrigin(), $user_id, '');
            CSigninDaily::Signin($user_id);
            return $this->render('gamecenter_v2', ['isblacklist' => $isblacklist]);
        }

        //阿里登录
        $res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            $isblacklist  = CAccount::isInBlacklist($res['userid']);
            $res['alich'] = $alich;
            CUtil::writeLog($func, 0, json_encode($res), microtime(TRUE) - $start, 'warning', __METHOD__);
            $user_id      = $res['userid'];
            CReportxly::insertReport(CReportxly::TYPEID_PV, CUtil::getOrigin(), $res['userid'], '');
            CSigninDaily::Signin($user_id);
            return $this->render('gamecenter_v2', ['isblacklist' => $isblacklist]);
        }

        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Fguessv2%3Falich%3D$alich");
    }

    //炮炮堂视图
    public function actionPaopaotang() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id    = CUtil::getRequestParam('cookie', 'userid', '');
        $sessionid  = CUtil::getRequestParam('cookie', 'sessionid', '');
        $start      = microtime(TRUE);
        $func       = __FUNCTION__;
        $ret        = array('iRet' => 0, 'sMsg' => 'ok');
        $web_domain = urlencode(Yii::$app->params['web_domain']);

        $appid = CAccount::ALIPAY_APP_ID;
        //校验登录态
        $ret   = $this->checkAccess2();
        if ($ret['iRet'] == 0) {
            //静默完成新手任务
//            $Guessnewbie = new Guessnewbie();
//            $isNew = $Guessnewbie->newbieInfo($user_id);
//            if ($isNew == 1) {
//                $Guessnewbie->doNewbieTask($user_id);
//            }
            CUtil::writeLog($func, 0, json_encode($ret), microtime(TRUE) - $start, 'warning', __METHOD__);
            return $this->render('paopaotang');
        }


        //阿里登录
        $res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            //静默完成新手任务
//            $user_id = $res['userid'];
//            $Guessnewbie = new Guessnewbie();
//            $isNew = $Guessnewbie->newbieInfo($user_id);
//            if ($isNew == 1) {
//                $Guessnewbie->doNewbieTask($user_id);
//            }
            CUtil::writeLog($func, 0, json_encode($res), microtime(TRUE) - $start, 'warning', __METHOD__);
            return $this->render('paopaotang');
        }

        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Fpaopaotang");
    }

    //猜猜乐游戏视图
    public function actionGameguess() {
        $auth_code    = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id      = CUtil::getRequestParam('cookie', 'userid', '');
        $sessionid    = CUtil::getRequestParam('cookie', 'sessionid', '');
        $start        = microtime(TRUE);
        $func         = __FUNCTION__;
        $ret          = array('iRet' => 0, 'sMsg' => 'ok');
        $web_domain   = urlencode(Yii::$app->params['web_domain']);
        $appid        = CAccount::ALIPAY_APP_ID;
        $cpu_usage    = CUtil::get_used_status_read();
        $cpu_overload = false;
        if (floatval($cpu_usage) > 90) {
            $cpu_overload = true;
        }

        //校验登录态
        $ret = $this->checkAccess2();
        if ($ret['iRet'] == 0) {
            CUtil::writeLog($func, 0, json_encode($ret), microtime(TRUE) - $start, 'warning', __METHOD__);
            return $this->render('guess', ['cpu_overload' => $cpu_overload]);
        }

        //阿里登录
        $res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            //如果第一次登录，展示礼包弹层
            CUtil::writeLog($func, 0, json_encode($res), microtime(TRUE) - $start, 'warning', __METHOD__);
            return $this->render('guess', ['cpu_overload' => $cpu_overload]);
        }

        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Fgameguess");
    }

    /*
     * 兑换页面
     */

    public function actionExchange() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id    = CUtil::getRequestParam('cookie', 'userid', '');
        $sessionid  = CUtil::getRequestParam('cookie', 'sessionid', '');
        $start      = microtime(TRUE);
        $func       = __FUNCTION__;
        $ret        = array('iRet' => 0, 'sMsg' => 'ok');
        $web_domain = urlencode(Yii::$app->params['web_domain']);

        $appid = CAccount::ALIPAY_APP_ID;
        //校验登录态
        $ret   = $this->checkAccess2();
        if ($ret['iRet'] == 0) {
            return $this->render('exchange');
        }

        //阿里登录
        $res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            return $this->render('exchange');
        }
        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Fexchange");
    }

    /*
     * 获得金币页面
     */

    public function actionGetgold() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id    = CUtil::getRequestParam('cookie', 'userid', '');
        $sessionid  = CUtil::getRequestParam('cookie', 'sessionid', '');
        $start      = microtime(TRUE);
        $func       = __FUNCTION__;
        $ret        = array('iRet' => 0, 'sMsg' => 'ok');
        $web_domain = urlencode(Yii::$app->params['web_domain']);

        $appid    = CAccount::ALIPAY_APP_ID;
        $taskinfo = json_encode(Guesstask::getTask());
        //校验登录态
        $ret      = $this->checkAccess2();
        if ($ret['iRet'] == 0) {
            CReportxly::insertReport(CReportxly::TYPEID_ADVPV, CUtil::getOrigin(), $user_id, $taskinfo);
            return $this->render('getgold');
        }

        //阿里登录
        $res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            CReportxly::insertReport(CReportxly::TYPEID_ADVPV, CUtil::getOrigin(), $res['userid'], $taskinfo);
            return $this->render('getgold');
        }
        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Fgetgold");
    }

    /*
     * 战绩榜页面
     */

    public function actionRank() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id    = CUtil::getRequestParam('cookie', 'userid', '');
        $sessionid  = CUtil::getRequestParam('cookie', 'sessionid', '');
        $start      = microtime(TRUE);
        $func       = __FUNCTION__;
        $ret        = array('iRet' => 0, 'sMsg' => 'ok');
        $web_domain = urlencode(Yii::$app->params['web_domain']);
        $appid      = CAccount::ALIPAY_APP_ID;
        //校验登录态
        $ret        = $this->checkAccess2();
        if ($ret['iRet'] == 0) {
            return $this->render('rank');
        }

        //阿里登录
        $res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            return $this->render('rank');
        }
        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Frank");
    }

    /*
     * 跷跷板战绩榜页面
     */

    public function actionRankseesaw() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id    = CUtil::getRequestParam('cookie', 'userid', '');
        $sessionid  = CUtil::getRequestParam('cookie', 'sessionid', '');
        $start      = microtime(TRUE);
        $func       = __FUNCTION__;
        $ret        = array('iRet' => 0, 'sMsg' => 'ok');
        $web_domain = urlencode(Yii::$app->params['web_domain']);
        $appid      = CAccount::ALIPAY_APP_ID;

        //校验登录态
        $ret = $this->checkAccess2();
        if ($ret['iRet'] == 0) {
            return $this->render('rankseesaw');
        }

        //阿里登录
        $res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            return $this->render('rankseesaw');
        }
        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Frankseesaw");
    }

    /*
     * 来抽奖页面
     */

//    public function actionLottery() {
//        $auth_code = CUtil::getRequestParam('get', 'auth_code', '');
//        $user_id = CUtil::getRequestParam('cookie', 'userid', '');
//        $sessionid = CUtil::getRequestParam('cookie', 'sessionid', '');
//        $start = microtime(TRUE);
//        $func = __FUNCTION__;
//        $ret = array('iRet' => 0, 'sMsg' => 'ok');
//        $web_domain = urlencode(Yii::$app->params['web_domain']);
//        $appid = CAccount_1::ALIPAY_APP_ID;
//        //校验登录态
//        $ret = $this->checkAccesslot2();
//        if ($ret['iRet'] == 0) {
//            CUtil::writeLog($func, 0, json_encode($ret), microtime(TRUE) - $start, 'warning', __METHOD__);
//            return $this->render('lottery');
//        }
//
//        //阿里登录
//        $res = CAccount_1::alipayLogin($auth_code);
//        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
//            CUtil::writeLog($func, 0, json_encode($res), microtime(TRUE) - $start, 'warning', __METHOD__);
//            return $this->render('lottery');
//        }
//
//        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Flottery");
//    }

    /*
     * 来抽奖页面
     */

    public function actionLotterytest() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id    = CUtil::getRequestParam('cookie', 'userid', '');
        $sessionid  = CUtil::getRequestParam('cookie', 'sessionid', '');
        $start      = microtime(TRUE);
        $func       = __FUNCTION__;
        $ret        = array('iRet' => 0, 'sMsg' => 'ok');
        $web_domain = urlencode(Yii::$app->params['web_domain']);

        $appid = CAccount_1::ALIPAY_APP_ID;
        //校验登录态
        $ret   = $this->checkAccesslot2();
        if ($ret['iRet'] == 0) {
            CUtil::writeLog($func, 0, json_encode($ret), microtime(TRUE) - $start, 'warning', __METHOD__);
            return $this->render('lotterytest');
        }

        //阿里登录
        $res = CAccount_1::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            CUtil::writeLog($func, 0, json_encode($res), microtime(TRUE) - $start, 'warning', __METHOD__);
            return $this->render('lotterytest');
        }
        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Flotterytest");
    }

    /*
     * 来抽奖中奖纪录页面
     */

    public function actionLotrecord() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id    = CUtil::getRequestParam('cookie', 'userid', '');
        $sessionid  = CUtil::getRequestParam('cookie', 'sessionid', '');
        $start      = microtime(TRUE);
        $func       = __FUNCTION__;
        $ret        = array('iRet' => 0, 'sMsg' => 'ok');
        $web_domain = urlencode(Yii::$app->params['web_domain']);

        $appid = CAccount_1::ALIPAY_APP_ID;
        //校验登录态
        $ret   = $this->checkAccesslot2();
        if ($ret['iRet'] == 0) {
            return $this->render('lotrecord');
        }

        //阿里登录
        $res = CAccount_1::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            return $this->render('lotrecord');
        }
        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Flotrecord");
    }

    public function actionJimu() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id    = CUtil::getRequestParam('cookie', 'userid', '');
        $sessionid  = CUtil::getRequestParam('cookie', 'sessionid', '');
        $start      = microtime(TRUE);
        $func       = __FUNCTION__;
        $ret        = array('iRet' => 0, 'sMsg' => 'ok');
        $web_domain = urlencode(Yii::$app->params['web_domain']);
        $appid      = CAccount::ALIPAY_APP_ID;


        //校验登录态
        $ret = $this->checkAccess2();
        if ($ret['iRet'] == 0) {
            return $this->render('jimu');
        }

        //阿里登录
        $res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            return $this->render('jimu');
        }
        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Fjimu");
    }

    // 跷跷板 视图
    public function actionSeesaw() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id    = CUtil::getRequestParam('cookie', 'userid', '');
        $sessionid  = CUtil::getRequestParam('cookie', 'sessionid', '');
        $start      = microtime(TRUE);
        $func       = __FUNCTION__;
        $ret        = array('iRet' => 0, 'sMsg' => 'ok');
        $web_domain = urlencode(Yii::$app->params['web_domain']);

        $appid = CAccount::ALIPAY_APP_ID;
        //校验登录态
        $ret   = $this->checkAccess2();
        if ($ret['iRet'] == 0) {
            CUtil::writeLog($func, 0, json_encode($ret), microtime(TRUE) - $start, 'warning', __METHOD__);
            return $this->render('seesaw');
        }

        //阿里登录
        $res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            CUtil::writeLog($func, 0, json_encode($res), microtime(TRUE) - $start, 'warning', __METHOD__);
            return $this->render('seesaw');
        }
        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Fseesaw");
    }

    /**
     * @return string
     * 跷跷板冲顶
     */
    public function actionSeesawTop() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $start      = microtime(TRUE);
        $func       = __FUNCTION__;
        $web_domain = urlencode(Yii::$app->params['web_domain']);

        $appid = CAccount::ALIPAY_APP_ID;
        //校验登录态
        $ret   = $this->checkAccess2();
        if ($ret['iRet'] == 0) {
            CUtil::writeLog($func, 0, json_encode($ret), microtime(TRUE) - $start, 'warning', __METHOD__);
            return $this->render('seesawtop');
        }

        //阿里登录
        $res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            CUtil::writeLog($func, 0, json_encode($res), microtime(TRUE) - $start, 'warning', __METHOD__);
            return $this->render('seesawtop');
        }

        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Fseesaw-top");
    }

    /**
     * @return string
     * 幸运萌宠
     */
    public function actionLuckypets() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $start      = microtime(TRUE);
        $func       = __FUNCTION__;
        $web_domain = urlencode(Yii::$app->params['web_domain']);

        $appid = CAccount::ALIPAY_APP_ID;
        //校验登录态
        $ret   = $this->checkAccess2();
        if ($ret['iRet'] == 0) {
            CUtil::writeLog($func, 0, json_encode($ret), microtime(TRUE) - $start, 'warning', __METHOD__);
            return $this->render('luckypets');
        }

        //阿里登录
        $res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            CUtil::writeLog($func, 0, json_encode($res), microtime(TRUE) - $start, 'warning', __METHOD__);
            return $this->render('luckypets');
        }

        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Fluckypets");
    }

    // 小飞鸡
    public function actionFlappybird() {
        // $auth_code = CUtil::getRequestParam('get', 'auth_code', '');
        // $user_id = CUtil::getRequestParam('cookie', 'userid', '');
        // CSocial::chatSent($auth_code, $user_id);
        return $this->render('flappybird');
    }

    // 外卖小哥
//    public function actionTakeoutman() {
//        // return $this->render('takeoutman');
//        $auth_code = CUtil::getRequestParam('get', 'auth_code', '');
//        $user_id = CUtil::getRequestParam('cookie', 'userid', '');
//        $sessionid = CUtil::getRequestParam('cookie', 'sessionid', '');
//        $start = microtime(TRUE);
//        $func = __FUNCTION__;
//        $ret = array('iRet' => 0, 'sMsg' => 'ok');
//        $web_domain = urlencode(Yii::$app->params['web_domain']);
//        $appid = CAccount::ALIPAY_APP_ID;
//        //校验登录态
//        $ret = $this->checkAccess2();
//        if ($ret['iRet'] == 0) {
//            CUtil::writeLog($func, 0, json_encode($ret), microtime(TRUE) - $start, 'warning', __METHOD__);
//            return $this->render('takeoutman');
//        }
//
//        //阿里登录
//        $res = CAccount::alipayLogin($auth_code);
//        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
//            CUtil::writeLog($func, 0, json_encode($res), microtime(TRUE) - $start, 'warning', __METHOD__);
//            return $this->render('takeoutman');
//        }
//        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Ftakeoutman");
//    }

    /**
     * @return string
     * 带球过人
     */
    public function actionFootball() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id    = CUtil::getRequestParam('cookie', 'userid', '');
        $web_domain = urlencode(Yii::$app->params['web_domain']);
        //  $appid      = CAccount::ALIPAY_APP_ID;
        $cp         = 1523444185;
        //校验登录态
        $ret        = $this->checkAccess2();
        $params     = CommModel::buildCpLinkParams($user_id, $cp);
        $link       = "https://mengbao.xiangley.com/football?{$params}";

        if ($ret['iRet'] == 0) {
            return $this->redirect($link);
        }
        //阿里登录
        $res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            $user_id = isset($res['userid']) ? $res['userid'] : 0;
            $params  = CommModel::buildCpLinkParams($user_id, $cp);
            $link    = "https://mengbao.xiangley.com/football?{$params}";

            return $this->redirect($link);
        }

        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Ffootball");
    }

    public function actionCpuinfo() {
        $res = CUtil::get_used_status();
        return $res;
    }

    public function actionTestchat() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id    = CUtil::getRequestParam('cookie', 'userid', '');
        $web_domain = urlencode(Yii::$app->params['web_domain']);
        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=social_msg&redirect_uri=$web_domain%2Fguess%2Fgetsendchat");
//        return $this->render('test');
    }

    public function actionTestsendchat() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id    = CUtil::getRequestParam('cookie', 'userid', '');
        $web_domain = urlencode(Yii::$app->params['web_domain']);

//        CSocial::chatSent($auth_code, $user_id);
        return $this->render('test');
    }

    public function actionTestfriend() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id    = CUtil::getRequestParam('cookie', 'userid', '');
        $web_domain = urlencode(Yii::$app->params['web_domain']);
        CSocial::friendsQuery($auth_code, $user_id);
        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=social_friends&redirect_uri=$web_domain%2Fguess%2Fgetqueryfriend");
//        return $this->render('test');
    }

    public function actionAuthabout() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id    = CUtil::getRequestParam('cookie', 'userid', '');
        $sessionid  = CUtil::getRequestParam('cookie', 'sessionid', '');
        $start      = microtime(TRUE);
        $func       = __FUNCTION__;
        $ret        = array('iRet' => 0, 'sMsg' => 'ok');
        $web_domain = urlencode(Yii::$app->params['web_domain']);
        $appid      = CAccount::ALIPAY_APP_ID;
        //校验登录态
        $ret        = $this->checkAccess2();
        if ($ret['iRet'] == 0) {
            return $this->render('authabout');
        }
//        //阿里登录
        $res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            return $this->render('authabout');
        }
        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Fauthabout");
    }

    public function actionAddpower() {
        $user_id = CUtil::getRequestParam('get', 'userid', '');
        ;
        $res     = CAccount::getAlipayuserscore('', 2088902319381244);
//        $res = CUserScore::updateUserscore(2088902319381244, 30);
        var_dump($res);
    }

//    public function actionTest1(){
//        \app\models\CGameBroadcast::addBroadcast(\app\models\CGameBroadcast::TYPED_EXCHANGE, 200000, '我兑换了小米蓝牙耳机 1个');
//    }

    public function actionRedirect() {
        $auth_code  = CUtil::getRequestParam('get', 'auth_code', '');
        $user_id    = CUtil::getRequestParam('cookie', 'userid', '');
        $sessionid  = CUtil::getRequestParam('cookie', 'sessionid', '');
        $start      = microtime(TRUE);
        $func       = __FUNCTION__;
        $ret        = array('iRet' => 0, 'sMsg' => 'ok');
        $web_domain = urlencode($_SERVER["SERVER_NAME"]);
        $appid      = CAccount::ALIPAY_APP_ID;
        //校验登录态
        $ret        = $this->checkAccess2();
        if ($ret['iRet'] == 0) {
            $this->redirect("https://" . $_SERVER["SERVER_NAME"] . "/game-admin/index.php?noredirect=1");
            return;
        }

        //阿里登录
        $res = CAccount::alipayLogin($auth_code);
        if ($res['iRet'] == 0 || $res['iRet'] == 1) {
            $this->redirect("https://" . $_SERVER["SERVER_NAME"] . "/game-admin/index.php?noredirect=1");
            return;
        }
        $this->redirect("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fh5%2Fredirect");
    }

    public function actionAaa() {
        $CAccount = new CAccount();
        $res      = $CAccount->updateGold(2088902319381244, 1, -10000, 3);
        var_dump($res);
    }

}

?>