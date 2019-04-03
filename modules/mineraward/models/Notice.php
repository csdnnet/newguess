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
        'time' => strtotime("2019-04-03 11:00:00"),
//        'notice' => '"幸运矿工"即将转移至GXChain链上，各位玩家可以下载Token-G钱包（手机浏览器访问https://tokeng.io下载钱包），将GXC转移至钱包，或者PC浏览器直接安装G-Scatter插件（https://github.com/gxchain/GScatter），即可继续玩"幸运矿工"，链上结算，分红币即将来袭'
        'notice' => '  公告：近期因个人用户端从公信链节点获取区块延迟，展示倒数区块号滞后，给部分用户造成负面影响，后期与布洛克城以及矿工资深用户沟通交流后，调整了后期运营方向，具体内容见下：

1、首先团队将对4月1号当天亏损用户进行回滚，共发放共计10303.128 GXC
2、其次，团队后期运营重心将迁移至幸运矿工dapp版本，目前dapp版本已经完成链上dApp 开发测试，现已正式开放，且即日起布洛克城小应用版本将逐渐停止充值&运营，请各位小伙伴前往dapp版参与游戏；
3、最后，对于奖池的剩余奖金分配规则：从奖池中提出10万GXC，按用户亏损比例进行瓜分，剩余的奖池迁移至dapp版本，作为dapp的游戏奖池；
一路走来，幸运矿工得到很多用户的关注，在此非常感谢大家给予我们的包容和支持，我们会怀着感恩的心继续完善的产品逻辑，优化的用户体验。欢迎大家体验dApp 版本，附浏览路径：打开浏览器输入tokenG.io 下载tokenG 钱包，或者谷歌浏览器安装g-scatter插件，访问：luckyminers.io 即可体验。
 币在钱包更安全！全新玩法，平台币LUCKY（分红、玩家权利功能）即将上线！
特别提醒：请尽快将您的GXC提现，谢谢合作 
'
 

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
        'list' => []//$this->getList3()
        ];
    }

}

?>