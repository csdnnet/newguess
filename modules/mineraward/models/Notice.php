<?php

/**
 * Created by PhpStorm.
 * User: Steven
 * Date: 2016/1/9
 * Time: 18:21
 */

namespace app\modules\mineraward\models;

use Yii;
use app\modules\mineraward\models\TGameUser;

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

    private function getList() {
        $cache = Yii::$app->redisCache;
        $str   = $cache->get(__METHOD__);
        if (!$str) {
            $list = [
                68361 => 2357.59, 65966 => 817.26, 76147 => 447.42, 66323 => 441.15,
                82282 => 399.54, 82601 => 236.77, 67005 => 190.47, 73241 => 155.485, 77181 => 143.60,
                69560 => 101, 92066 => 41.11, 67243 => 31.97, 75824 => 23.06, 68253 => 16.80, 73326 => 14.89, 89854 => 12.63,
                92225 => 12.13, 91902 => 10, 73861 => 9.99, 86835 => 7.57, 66038 => 5,
                83189 => 3.06, 92269 => 3, 76534 => 2.91, 85008 => 1.88, 91062 => 1.78,
                92296 => 1.71, 70143 => 1.18, 91416 => 1, 80105 => 0.5,
            ];
            $str  = "";
            foreach ($list as $userid => $value) {
                $info     = TGameUser::getDetailInfo($userid);
                $nickname = isset($info['nickname']) ? $info['nickname'] : 'unknown';
                $str      .= $nickname . "[{$value}]    ";
            }
            $cache->set(__METHOD__, $str, 60);
        }
        return $str;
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
            'title'  => "服务器网络异常公告",
            'time'   => strtotime("2019-03-19 03:00:00"),
            'notice' => "最近一周，由于用户鉴权接口对接布洛克城的连接'网络异常'频繁发生，时常无法连接布洛克城用户态验证服务器，导致用户经常被踢出去需要重新授权，甚至经常授权无法通过，对游戏体验造成了非常不好的影响。
                经过连续两天加班加点的寻找方法策略，目前已经应用了新的权限验证机制，由于该问题造成的影响，深表歉意！同时，在未来两天，将对这些天受到影响的玩家进行一定的补偿，届时将在此进行详细公告，希望得到广大玩家的理解与支持，谢谢！
                

2019-03-19 03:00:00
                3月18日截止23:30全天三次出现网络异常，经排查为后台服务器网络异常导致，给各位玩家带来了不好的体验，实在抱歉！现决定对今日上午10点至23:30有亏损的玩家进行回滚补偿，补偿如下：
                " . $this->getList() . "

2019-03-14 10:00
目前游戏奖池已经较大，很多玩家也有些意见，在这里项目组对奖池的问题做下说明，游戏奖池未来使用有以下几个途径：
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