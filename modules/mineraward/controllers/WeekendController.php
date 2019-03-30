<?php

/**
 * Created by PhpStorm.
 * User: Kevin
 * Date: 2018/3/26
 * Time: 11:57
 */

namespace app\modules\mineraward\controllers;

use app\models\CUtil;
use Yii;
use app\modules\mineraward\components\CFrequency;
use yii\data\Pagination;
use app\modules\mineraward\models\Lottery;
use app\modules\mineraward\models\LotteryList;

class WeekendController extends \app\modules\mineraward\controllers\SiteController {

    public function afterAction($action, $result) {
        return parent::afterAction($action, $result);
    }

    public function actionIndex() {
        $this->layout = false;
        return $this->render('index');
    }

    public function actionList() {
        $start = microtime(true);
        $time  = time();
        $ret   = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $userid    = $this->get_user_id();
            $server    = new CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL, $userid);
            if (!$frequency) {
                return ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
            }
            $page  = intval($this->getRequestParam('default', 'page', 0));
            $size  = intval($this->getRequestParam('default', 'size', 20));
            $size  = ($size > 50 || $size < 10) ? 20 : $size;
            $cache = Yii::$app->redisCache;
            $key   = __METHOD__ . "_{$userid}_{$page}_{$size}";
            $data  = $cache->get($key);
            if (!$data) {
                $ret = LotteryList::model()->getNewItem();
                if ($ret) {
                    $start_time = strtotime($ret['start_time']);
                    $end_time   = strtotime($ret['end_time']);
                    $query      = Lottery::find()->where("userid={$userid} and ctime>{$start_time} and ctime<{$end_time}")->orderBy('orderid desc');
// 得到总数（但是还没有从数据库取数据）
                    $count      = $query->count();
// 使用总数来创建一个分页对象
                    $pagination = new Pagination(['totalCount' => $count]);
                    $pagination->setPageSize($size);
                    $pagination->setPage($page);
// 使用分页对象来填充 limit 子句并取得文章数据
                    $retlist    = $query->offset($pagination->getOffset())
                            ->limit($pagination->getLimit())
                            ->all();
                    $list       = [];
                    foreach ($retlist as $value) {
                        $list[] = ['orderid' => $value['orderid'], 'amount' => $value['amount'], 'ctime' => $value['ctime']];
                    }
                    $data = ['list' => $list, 'page' => $page, 'size' => $size, 'count' => $count];
                    $cache->set($key, $data, 5);
                }
            }

            $ret = ['r' => 0, 'rd' => 'OK', 'data' => $data];
        }
        if ((microtime(TRUE) - $start) > 2000) {
            CUtil::writeLog(__FUNCTION__, 0, "back data:" . json_encode($ret), microtime(TRUE) - $start, 'warning', __METHOD__);
        }
        return $ret;
    }

    /**
     * 活动状态
     * @return int
     */
    public function actionWorking() {
        $ret = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $user_id   = $this->get_user_id();
            $server    = new CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL, $user_id);
            if (!$frequency) {
                return ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
            }
            $cache = Yii::$app->redisCache;
            $key   = __METHOD__ . "_award_amount";
            $award = $cache->get($key);
            if (!$award) {
                $award = LotteryList::getDb()->createCommand("select total_award from " . LotteryList::tableName()
                                . " where status<" . LotteryList::LOTTERY_STATUS_SETTLEMENTEND . " order by date desc limit 1")->queryOne();
                if ($award) {
                    $cache->set($key, $award, YII_ENV_DEV ? 3 : 60);
                }
            }

            $r = LotteryList::isWorking();
            if (!$r) {
                return ['r' => -1, 'rd' => '活动未开始', 'data' => ['award' => $award['total_award']]];
            }
            return ['r' => 0, 'rd' => 'OK', 'data' => ['award' => $award['total_award']]];
        }
        return $ret;
    }

    /**
     * 活动状态
     * @return int
     */
    public function actionAwardList() {
        $ret = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $user_id   = $this->get_user_id();
            $server    = new CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL, $user_id);
            if (!$frequency) {
                return ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
            }
            $cache = Yii::$app->redisCache;
            $key   = __METHOD__ . "_award_list";
            $data  = $cache->get($key);
            if (!$data) {
                $data = LotteryList::getDb()->createCommand("select * from " . LotteryList::tableName()
                                . " where status=" . LotteryList::LOTTERY_STATUS_SETTLEMENTEND . " order by date desc limit 1")->queryOne();
                if ($data) {
                    $cache->set($key, $data, YII_ENV_DEV ? 3 : 60);
                }
            }
            $key   = __METHOD__ . "_award_amount";
            $award = $cache->get($key);
            if (!$award) {
                $award = LotteryList::getDb()->createCommand("select total_award from " . LotteryList::tableName()
                                . " where status<" . LotteryList::LOTTERY_STATUS_SETTLEMENTEND . " order by date desc limit 1")->queryOne();
                if ($award) {
                    $cache->set($key, $award, YII_ENV_DEV ? 3 : 60);
                }
            }

            $list       = json_decode($data['settlementlist'], TRUE);
            $block_info = json_decode($data['block_info'], TRUE);
            $ret        = ['r' => 0, 'rd' => 'OK', 'data' => ['date' => isset($data['end_time']) ? $data['end_time'] : null, 'award' => isset($award['total_award']) ? $award['total_award'] : 0, 'list' => $list ? $list : null, 'block_info' => $block_info ? $block_info : null]];
        }
        return $ret;
    }

}
