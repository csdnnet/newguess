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
            $cache->set(__METHOD__, $str, 24 * 60 * 60 * 60);
        }
        return $str;
    }

    private function getList1() {
        $cache = Yii::$app->redisCache;
        $str   = $cache->get(__METHOD__);
        if (!$str) {
            $list = [
                86983 => 1231.34, 68970 => 545.82, 82282 => 520.54, 66136 => 506.09, 73824 => 327.34, 66957 => 300.716, 92225 => 260.35,
                89664 => 200.01, 66293 => 190.594, 92030 => 172.579, 77181 => 132.219, 67483 => 115.22, 90049 => 95.384, 67005 => 92.996,
                86835 => 56.427, 66160 => 52.321, 65966 => 51.5, 69912 => 43, 67243 => 41.99, 71771 => 40.308, 91458 => 34.83, 71754 => 26,
                89854 => 22.91, 90007 => 22.191, 66114 => 20, 84168 => 19.955, 91294 => 19, 90174 => 17.18, 68253 => 16.807, 67242 => 13.666,
                73068 => 10.646, 91115 => 10.331, 85008 => 10.012, 73861 => 10, 89655 => 9.702, 92452 => 8.665, 92496 => 7.92, 90423 => 5.5,
                92552 => 2.56, 67564 => 1.5, 86904 => 1.27, 79774 => 1, 90961 => 1, 68267 => 1, 90894 => 0.8, 87806 => 0.5, 91259 => 0.03
            ];
            $str  = "";
            foreach ($list as $userid => $value) {
                $info     = TGameUser::getDetailInfo($userid);
                $nickname = isset($info['nickname']) ? $info['nickname'] : 'unknown';
                $str      .= $nickname . "[{$value}]    ";
            }
            $cache->set(__METHOD__, $str, 24 * 60 * 60 * 60);
        }
        return $str;
    }

    private function getList2() {
        $cache = Yii::$app->redisCache;
        $str   = $cache->get(__METHOD__);
        if (!$str) {
            $list = [
                69223 => 3305.821, 66258 => 1812.984, 73824 => 688.05, 65966 => 687.938, 89664 => 605.88,
                67243 => 319.532, 77415 => 162.652, 90588 => 144.567, 66039 => 119.544, 66632 => 117.941,
                82601 => 117.751, 67483 => 99, 77181 => 63.619, 91902 => 59.403, 69595 => 53.272, 72750 => 47.5,
                76962 => 44.529, 92346 => 43.84, 92794 => 41.571, 69560 => 39.25, 90174 => 30.104, 91992 => 24.05,
                91718 => 19.999, 90941 => 13, 73861 => 10, 65987 => 7.96, 91259 => 6, 80105 => 4.666, 91115 => 4.62,
                66746 => 4.401, 81422 => 1.18, 67638 => 1, 83650 => 1
            ];
            $str  = "";
            foreach ($list as $userid => $value) {
                $info     = TGameUser::getDetailInfo($userid);
                $nickname = isset($info['nickname']) ? $info['nickname'] : 'unknown';
                $str      .= $nickname . "[{$value}]    ";
            }
            $cache->set(__METHOD__, $str, 24 * 60 * 60 * 60);
        }
        return $str;
    }

    private function getList3() {
        $cache = Yii::$app->redisCache;
        $list  = $cache->get(__METHOD__);
        if (!$list) {
            $list = [
                ['id' => 68361, 'index' => 1, 'reward' => 1582],
                ['id' => 86835, 'index' => 1, 'reward' => 1491.8],
                ['id' => 73326, 'index' => 1, 'reward' => 742.6],
                ['id' => 68970, 'index' => 1, 'reward' => 686.8],
                ['id' => 86983, 'index' => 1, 'reward' => 526.1],
                ['id' => 76147, 'index' => 1, 'reward' => 494.3],
                ['id' => 68782, 'index' => 1, 'reward' => 438.1],
                ['id' => 90894, 'index' => 1, 'reward' => 368.2],
                ['id' => 73824, 'index' => 1, 'reward' => 351.6],
                ['id' => 91115, 'index' => 1, 'reward' => 318.4],
                ['id' => 68515, 'index' => 1, 'reward' => 305.9],
                ['id' => 77015, 'index' => 1, 'reward' => 301.3],
                ['id' => 66323, 'index' => 1, 'reward' => 252.9],
                ['id' => 67483, 'index' => 1, 'reward' => 240.8],
                ['id' => 77415, 'index' => 1, 'reward' => 214.2],
                ['id' => 77181, 'index' => 1, 'reward' => 197.2],
                ['id' => 66917, 'index' => 1, 'reward' => 186.2],
                ['id' => 90622, 'index' => 1, 'reward' => 183.9],
                ['id' => 83931, 'index' => 1, 'reward' => 180.3],
                ['id' => 74092, 'index' => 1, 'reward' => 163.7],
                ['id' => 82282, 'index' => 1, 'reward' => 147.1],
                ['id' => 66640, 'index' => 1, 'reward' => 140.1],
                ['id' => 68324, 'index' => 1, 'reward' => 135.7],
                ['id' => 68778, 'index' => 1, 'reward' => 123.6],
                ['id' => 66293, 'index' => 1, 'reward' => 114.8],
                ['id' => 90550, 'index' => 1, 'reward' => 110.3],
                ['id' => 67243, 'index' => 1, 'reward' => 109.4],
                ['id' => 67811, 'index' => 1, 'reward' => 102.8],
                ['id' => 71464, 'index' => 1, 'reward' => 100.3],
                ['id' => 85008, 'index' => 1, 'reward' => 100],
                ['id' => 66957, 'index' => 1, 'reward' => 89.5],
                ['id' => 90049, 'index' => 1, 'reward' => 85.8],
                ['id' => 89655, 'index' => 1, 'reward' => 82.1],
                ['id' => 92547, 'index' => 1, 'reward' => 81.7],
                ['id' => 69443, 'index' => 1, 'reward' => 76.5],
                ['id' => 68432, 'index' => 1, 'reward' => 74.5],
                ['id' => 66038, 'index' => 1, 'reward' => 69.4],
                ['id' => 73861, 'index' => 1, 'reward' => 65.1],
                ['id' => 73241, 'index' => 1, 'reward' => 62.4],
                ['id' => 75824, 'index' => 1, 'reward' => 62.3]
            ];
            foreach ($list as $id => $value) {
                $info            = TGameUser::getDetailInfo($value['id']);
                $nickname        = isset($info['nickname']) ? $info['nickname'] : 'unknown';
                $list[$id]['id'] = $nickname;
            }
            $cache->set(__METHOD__, $list, 24 * 60 * 60 * 60);
        }
        return $list;
    }

    public function noticeData() {
        return $data = [
        'title' => "游戏转移至GXChain公告",
        'time' => strtotime("2019-04-02 23:00:00"),
        'notice' => '"幸运矿工"即将转移至GXChain链上，各位玩家可以下载Token-G钱包（手机浏览器访问https://tokeng.io下载钱包），将GXC转移至钱包，或者PC浏览器直接安装G-Scatter插件（https://github.com/gxchain/GScatter），即可继续玩"幸运矿工"，链上结算，分红币即将来袭'
//        'notice' => '3月份对奖池贡献较大的玩家进行一定补偿，总额为:11159.7GXC,列表如下'
//            'notice' => "最近有关游戏充值、提现频繁出问题，原因时游戏服务器与布洛克城用户服务器连接依然频繁超时引起，与之前正在游戏时弹出授权是类似原因，由于充值提现必须与布洛克城保持通信，所以，对此问题暂时没有好的办法，我们也在寻求解决办法，如有玩家充值、提现遇到不正确的，麻烦联系客服帮忙解决，由此引起的麻烦，还请谅解！
//                
//最近有其他游戏项目方无理由形式肆意抹黑“幸运矿工”，说“幸运矿工”“不公平、不公正”，也有亏损玩家也在质疑“幸运矿工”有黑幕或者幕后操作，为此，项目方决定，即将开启“玩家自己的【幸运矿工】客户端”活动，让会开发的朋友自由发挥，自己来开发一款客户端，对于优秀的作品予以奖励！
//                目前游戏API还有用户权限校验，导致不容易在游戏之外进行客户端开发，API改造正在进行，活动即将在近期开放，敬请留意！
//                
//
//3月24日，用户授权系统依然频繁出问题，经排查，为程序逻辑考虑不周，在特殊情况下频繁请求布洛克城用户权限验证引起，由于该问题造成的影响，深表歉意！决定对3月24日10:30-23:00所有有亏损的玩家进行回滚补偿，列表如下：
//                " . $this->getList2()
//
//由于用户鉴权接口对接布洛克城的连接'网络异常'频繁发生，时常无法连接布洛克城用户态验证服务器，导致用户经常被踢出去需要重新授权，甚至经常授权无法通过，对游戏体验造成了非常不好的影响。
//经过连续两天加班加点的寻找方法策略，目前已经应用了新的权限验证机制，由于该问题造成的影响，深表歉意！同时，由于20日之前发生频率较低，而20日频率突然升高，权衡利弊决定对3月20日所有有亏损的玩家进行回滚补偿。名单如下：
//                " . $this->getList1()
//            . "
//
//2019-03-19 03:00:00
//                3月18日截止23:30全天三次出现网络异常，经排查为后台服务器网络异常导致，给各位玩家带来了不好的体验，实在抱歉！现决定对今日上午10点至23:30有亏损的玩家进行回滚补偿，补偿如下：
//                " . $this->getList() . "
//
//            . "2019-03-14 10:00
//目前游戏奖池已经较大，很多玩家也有些意见，在这里项目组对奖池的问题做下说明，游戏奖池未来使用有以下几个途径：
//    1、每月月底抽出至少10000GXC按奖池贡献指数返还给贡献较大的玩家；
//    2、每周六开启龙虎榜活动，提取奖池5%进行返奖，共11名（包括一名幸运奖）；
//    3、每周日开启幸运周日活动，提取奖池5500GXC进行返奖，参见具体活动细节；
//以上活动过程或结果都会在此公示，对于返奖活动，如有奖池增长过快，会考虑增大返奖力度，如奖池降低则会减少返奖力度。
//另外，奖池还会有两个其他方向流出，也会在此进行整个过程的公示：
//    1、不定期向福利机构进行捐赠（主要是社会突发事件）；
//    2、玩家提供的需要紧急救助、支持的真实事件；
//更多的活动正在策划开发中，依然以消耗奖池为主线，提供给各位玩家更优秀的游戏体验，项目方不会私自动用奖池一个币！项目方不会私自动用奖池一个币！项目方不会私自动用奖池一个币！重要的事说三遍。
//欢迎各位玩家监督。"
        ,
        'read' => 0,
        'list' => $this->getList3()
        ];
    }

}

?>