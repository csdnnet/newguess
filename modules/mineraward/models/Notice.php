<?php

/**
 * Created by PhpStorm.
 * User: Steven
 * Date: 2016/1/9
 * Time: 18:21
 */

namespace app\modules\mineraward\models;

use Yii;

class Notice extends \yii\db\ActiveRecord {

    public function getKey($id) {
        return __METHOD__ . "_" . md5(json_encode($this->noticeData())) . "_" . $id;
    }

    /**
     * 是否已读消息
     * @return boolean
     */
    public function isReadNotice($id) {
        $key   = $this->getKey($id);
        $value = Yii::$app->redisCache->get($key);
        if ($value) {
            return true;
        }
        return FALSE;
    }

    /**
     * 已读消息
     * @return boolean
     */
    public function ReadNotice($id) {
        $key   = $this->getKey($id);
        $value = ["read" => 1];
        Yii::$app->redisCache->set($key, $value);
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
            'title'  => "奖池资金说明",
            'time'   => strtotime("2019-03-14 10:00:00"),
            'notice' => "目前游戏奖池已经较大，很多玩家也有些意见，在这里项目组对奖池的问题做下说明，游戏奖池未来使用有以下几个途径：
    1、每月月底抽出至少10000GXC按奖池贡献指数返还给贡献较大的玩家；
    2、每周六开启龙虎榜活动，提取奖池5%进行返奖，共11名（包括一名幸运奖）；
    3、每周日开启幸运周日活动，提取奖池5500GXC进行返奖，具体活动细节请关注后续版本；
以上活动过程或结果都会在此公示，对于返奖活动，如有奖池增长过快，会考虑增大返奖力度，如奖池降低则会减少返奖力度。
另外，奖池还会有两个其他方向流出，也会在此进行整个过程的公示：
    1、不定期向福利机构进行捐赠（主要是社会突发事件）；
    2、玩家提供的需要紧急救助、支持的真实事件；
更多的活动正在策划开发中，依然以消耗奖池为主线，提供给各位玩家更优秀的游戏体验，项目方不会私自动用奖池一个币！项目方不会私自动用奖池一个币！项目方不会私自动用奖池一个币！重要的事说三遍。
欢迎各位玩家监督。",
            'read'   => 0,
            'list'   => $list
        ];
    }

}

?>