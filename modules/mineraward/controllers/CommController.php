<?php
/**
 * Created by PhpStorm.
 * User: Kevin
 * Date: 2018/3/26
 * Time: 11:57
 */

namespace app\modules\mineraward\controllers;

use app\models\CUtil;
use app\modules\mineraward\models\LoginModel;
use Yii;
use yii\web\Controller;

class CommController extends Controller
{

    public $sessionid;

    /**
     * @param \yii\base\Action $action
     * @return bool
     * 数据来源合法性验证
     */
    public function beforeAction($action)
    {
        //拒绝一切非post 请求
        if (!Yii::$app->request->isPost) {
            CUtil::json_response(-1, '请求方式错误');
        }

        $headers = Yii::$app->request->headers;
        $sessionid = $headers->get('sessionid');


        //无需登陆验证 接口白名单
        $path_info = Yii::$app->request->getPathInfo();
        $no_check = CUtil::getConfigNew("noCheckUri");
        if (!in_array($path_info, $no_check, true)) {
            // 校验参数
            if (!preg_match('/^[0-9a-zA-Z]{32}$/', $sessionid)) {
                    CUtil::json_response(-1, "参数错误");
            }

//            $anti = CommModel::ReqAntiConcurrency($path_info, $this->user_id);
//            if (!$anti) {
//                CUtil::json_response(-1, "请勿频繁操作");
//            }
        }



        return true;
    }
}