<?php

/**
 * Created by PhpStorm.
 * User: Steven
 * Date: 2016/1/9
 * Time: 18:21
 */

namespace app\modules\lucky\models;

use Yii;
use app\models\CUtil;
use app\modules\lucky\models\CollectRecord;
use yii\base\Exception;
use app\modules\lucky\models\TSendmail;

class Notice extends \yii\db\ActiveRecord {

    /**
     * 是否已读消息
     * @return boolean
     */
    public function isReadNotice() {
        $key   = md5(json_encode($this->noticeData()));
        $cache = Yii::$app->redisCache;
        $value = $cache->get($key);
        if ($value) {
            return true;
        }
        return FALSE;
    }

    /**
     * 已读消息
     * @return boolean
     */
    public function ReadNotice() {
        $key   = __METHOD__ . md5(json_encode($this->noticeData()));
        $cache = Yii::$app->redisCache;
        $value = $cache->set($key, 1);
        if ($value) {
            return true;
        }
        return FALSE;
    }

    public function noticeData() {
//          $list = [
//            ['id' => 1, 'index' => 1, 'reward' => 100],
//            ['id' => 2, 'index' => 2, 'reward' => 50],
//            ['id' => 3, 'index' => 3, 'reward' => 50],
//            ['id' => 4, 'index' => 4, 'reward' => 10]
//        ];
        $list = [];
        return $data = [
            'title'  => "",
            'time'   => strtotime("2019-03-10 10:00:00"),
            'notice' => "",
            'read'   => 0,
            'list'   => $list
        ];
    }

}

?>