<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler       = AppAssetN::register($this);
$bundler->js[] = "js/lib/blockcity-js-sdk.min.js";
YII_DEBUG && $bundler->js[] = 'js/lib/vconsole.min.js';
if (YII_ENV_DEV) {

    $bundler->css[] = 'css/miner/public.css';
    // $bundler->css[] = '//unpkg.com/cube-ui/lib/cube.min.css';

    $bundler->js[] = 'https://cdn.jsdelivr.net/npm/vue@2.5.21/dist/vue.js';
    // $bundler->js[] = 'js/lib/vue.min.js';
    $bundler->js[] = 'js/lib/vue-resource.min.js';

    $bundler->js[] = 'js/miner/usercenter.js';
} else {
    $bundler->css[] = 'css/miner/public.min.css';

    $bundler->js[] = 'js/lib/vue.min.js';
    $bundler->js[] = 'js/lib/vue-resource.min.js';

    $bundler->js[] = 'js/miner/usercenter.min.js';
}

// <script src="https://unpkg.com/cube-ui/lib/cube.min.js"></script>
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport"
              content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
        <meta name="format-detection" content="telephone=no, address=no, email=no"/>
        <meta name="description" content=""/>
        <meta name="keywords" content=""/>
        <title>个人中心</title>
        <?php $this->head() ?>
        <style>
            /*个人中心*/
            html,body{ height:100%; padding: 0; margin: 0; }
            .quiz{ width:750px; height:100%; overflow-y:auto; display: block; background-size:100%;}
            .quiz-pop{ position:absolute; left:0; top:0; right:0; bottom:0; z-index:1002;}
            .quiz-center{ background-color: rgba(244, 244, 244, 1); }
            .quiz-center-avatar{ width: 750px; height: 390px; background-color: #fff; }
            .quiz-center-avatar .title { font-size: 30px; color: rgba(255, 255, 255, 1); position: absolute; width: 100%; text-align: center; top: 40px; }
            .quiz-avatar-box{width: 100%;height: 100%; background: url(/img/gem/bg_3.png?v=2) no-repeat; background-size: 100%; }
            .quiz-avatar-box .quiz-avatar{width: 200px;height: 200px;padding-top: 95px; margin: 0 auto;}
            .quiz-name{text-align: center;height: 100px;margin-top: 20px;font-size: 30px;color: #000;}
            .quiz-per-box{ margin-top: 30px; width: 750px; height: 331px; background-color: #fff; }
            .quiz-per-ul{ width: calc(100% );height: 100%;}
            .quiz-per-ul li{ width: calc(100% - 40px); height: 110px; border-bottom: 1px solid #9aa2a9; padding: 0 20px; }
            .quiz-per-ul li span{position: relative; top: -20px; left: 80px;font-size: 30px; color: rgba(51, 51, 51, 1)}
            .quiz-img-icon{position: relative;left: 10px;top: 30px;height: 50px;width: 50px;}
            .quiz-per-ul li:nth-child(5){ border-bottom: none; }
            .quiz-arrow {display: inline-block;float: right;background-image: url(/img/miner/usercenter/per_jt.png);margin-right: 20px;margin-top: -5px;background-size:100%;height: 30px;width: 30px;}

            .record-list li{ position:relative;}
            .record-list li::after{ position:absolute; left:0; right:0; bottom:0; height:1px; content:""; background-color:#e7e7e7; -webkit-transform:scaleY(.5); -webkit-transform-origin:center bottom;}
            .arrowlink{ position:relative; display:block; padding:20px; font-size:32px; color:#888;}
            .arrowlink h3{ font-size:28px; color:#333;}

            .wbox li { margin: 0px 6px; font-size: 30px; }

            /* 纪录 */
            .g-popwp{ display: block; width:750px; height:100%; }
            .re-table-box table{ width: 100%; border-collapse: collapse; }
            .re-table-title {height: 88px; line-height: 88px; font-size: 30px; text-align: center;}
            .re-table-title i {position: absolute; right: 0; top: 0; width: 80px; height: 80px; font-size: 36px; line-height: 80px; text-align: center;}
            /* 每行 */
            .row-cell,.row-cell-x{ width: 13%; text-align: center; font-size: 30px; font-weight: 100; text-overflow:ellipsis;word-break:keep-all; white-space:nowrap; padding: 0 5px; -webkit-user-select:text; }
            /* thead */
            .re-thead,.re-thead-x{ width: 100%; height: 75px; background-color: rgba(192, 196, 207, 0.2); text-overflow:ellipsis;word-break:keep-all; white-space:nowrap; padding: 0 5px; }
            .re-thead tr th,.re-thead-x tr th{ height: 70px; color: rgba(153, 153, 153, 1); border-right: 1px solid #fff; font-size: 22px; }
            .re-thead tr th:nth-child(1){ width: 30%; }
            .re-thead tr th:nth-child(2){ width: 10%; }
            .re-thead tr th:nth-child(3){ width: 10%; }
            .re-thead tr th:nth-child(4){ width: 10%; }
            .re-thead tr th:nth-child(5){ width: 10%; }
            .re-thead tr th:nth-child(6){ width: 10%; }
            .re-thead tr th:nth-child(7){ width: 10%; }
            /* tbody */
            .re-table-num{ height: calc(100% - 75px); overflow: hidden; overflow-y:auto; }
            .re-tbody tr td,.re-thead-x tr td{ font-size: 24px; height: 70px; color: #5e5e5e; border-bottom: 1px solid #ddd; } 
            .re-tbody tr td:nth-child(1){ width: 30%; }
            .re-tbody tr td:nth-child(2){ width: 10%; }
            .re-tbody tr td:nth-child(3){ width: 10%; }
            .re-tbody tr td:nth-child(4){ width: 10%; }
            .re-tbody tr td:nth-child(5){ width: 10%; }
            .re-tbody tr td:nth-child(6){ width: 10%; }
            .re-tbody tr td:nth-child(7){ width: 10%; }


            /* 账户详情 */
            .pop-ver .re-table-box-x{ height: 1254px; border-collapse: collapse; overflow: hidden; overflow-x: auto; overflow-y: auto; margin-top: 30px; padding: 30px; }
            .re-thead-x{ width: 200%; height: 80px; }
            .re-thead-x tr th:nth-child(1){ width: 10%; }
            .re-thead-x tr th:nth-child(2){ width: 10%; }
            .re-thead-x tr th:nth-child(3){ width: 10%; }
            .re-thead-x tr th:nth-child(4){ width: 10%; }
            .re-thead-x tr th:nth-child(5){ width: 10%; }
            .re-thead-x tr th:nth-child(6){ width: 10%; }
            .re-thead-x tr th:nth-child(7){ width: 10%; }
            .re-thead-x tr th:nth-child(8){ width: 10%; }
            .re-thead-x tr th:nth-child(9){ width: 10%; }
            .re-thead-x tr th:nth-child(10){ width: 10%; }
            .re-tbody-x tr td:nth-child(1){ width: 10%; }
            .re-tbody-x tr td:nth-child(2){ width: 10%; }
            .re-tbody-x tr td:nth-child(3){ width: 10%; }
            .re-tbody-x tr td:nth-child(4){ width: 10%; }
            .re-tbody-x tr td:nth-child(5){ width: 10%; }
            .re-tbody-x tr td:nth-child(6){ width: 10%; }
            .re-tbody-x tr td:nth-child(7){ width: 10%; }
            .re-tbody-x tr td:nth-child(8){ width: 10%; }
            .re-tbody-x tr td:nth-child(9){ width: 10%; }
            .re-tbody-x tr td:nth-child(10){ width: 10%; }

            /* 校验 */
            .ver-btn-box { width: calc(100%); height: 200px; margin-top: 5px;  }
            .ver-btn-box input { display: inline-block; height: 80px; margin-left: 30px; width: calc(100% - 60px); font-size: 30px; border: 1px solid rgba(204, 204, 204, 1); border-radius: 4px; }
            .ver-btn-box .ver-btn { margin-top: 20px; margin-left: 30px; width: calc(100% - 60px); height: 80px; background-color: rgba(116, 146, 255, 1); border: none; outline: none; color: #fff; font-size: 30px; border-radius: 4px; }
            .text-ind-2em {text-indent: 2em;}
            .text-ind-4em {text-indent: 4em;}


            .pop-shared .re-table-box-x{ height: 1254px; border-collapse: collapse; overflow: hidden; overflow-x: auto; overflow-y: auto; width: 750px; }

        </style>
        <script type="text/javascript">
<?php
echo "var isDev=" . (YII_ENV_DEV && YII_DEBUG ? "true;" : "false;");
?>
        </script>
    </head>
    <body>
        <div id="usercenter" style="height: 100%;">
            <!--尺寸：1080x1781; 用js等比例缩小以适配各屏幕-->
            <div class="quiz quiz-center" id='per-center' style="display: none;" v-show="isShowPerCenter">
                <div class="quiz-center-avatar">
                    <div class="title">个人中心</div>
                    <div class="quiz-avatar-box">
                        <img class="quiz-avatar" id="avator" v-bind:src="avator" />
                        <p class="quiz-name" id="nickname" v-html="nickname">用户名</p>
                    </div>
                </div>

                <div class="quiz-per-box">
                    <ul class="quiz-per-ul">
<!--                        <li id="btn_openmyhistory" @click="showHistoryPop">
                            <a>
                                <img class="quiz-img-icon" src="/img/miner/usercenter/per_water.png" />
                                <span>游戏历史</span>
                                <i class="quiz-arrow"></i>
                            </a>
                        </li>-->
                        <li id="btn_openver" @click="isShowVerPop=true">
                            <a>
                                <img class="quiz-img-icon" src="/img/gem/per_ver.png" />
                                <span>算法验证</span>
                                <i class="quiz-arrow"></i>
                            </a>
                        </li>
<!--                        <li id="btn_openmy" @click="showUserHistoryPop">
                            <a >
                                <img class="quiz-img-icon" src="/img/gem/per_account.png" />
                                <span>参与详情</span>
                                <i class="quiz-arrow"></i>
                            </a>
                        </li>-->
                        <li id="btn_openshare" @click="showSharedPop">
                            <a >
                                <img class="quiz-img-icon" src="/img/gem/per_invite.png" />
                                <span>我的邀请</span>
                                <i class="quiz-arrow"></i>
                            </a>
                        </li>
                        <li id="btn_openwithdrawpop" @click="isShowWithdrawPop = true">
                            <a >
                                <img class="quiz-img-icon" src="/img/gem/per_withdraw.png" />
                                <span>提现</span>
                                <i class="quiz-arrow"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- 提现 -->
            <div class="g-popwp quiz-pay-page" style="display:none;" id="pop_withdraw" v-show="isShowWithdrawPop">
                <div class="pay-pop-box">
                    <div class="pay-title">
                        <p>提现</p>
                        <i id="btn_closewithdrawpop" @click="isShowWithdrawPop=false"> X </i>
                    </div>
                    <!-- 选项 -->
                    <div class="pay-type-box">
                        <p class="pay-name">提现类型</p>
                        <p class="pay-select">GXC</p>
                    </div>
                    <!-- 数 -->
                    <div class="pay-num-box">
                        <div class="num-box num-pay"><input type="number" placeholder="请输入您要提现的GXC数量"  style="text-indent:10px;" id="input_withdrawnumber" ref="withdrawnumber"/></div>
                    </div>
                    <!-- 按钮 -->
                    <button class="pay-btn" id="btn_withdraw" @click="withdraw">立即提现</button>
                </div>
            </div>

            <div class="g-popwp quiz-pop" style="display: none; background-color: #fff" id="pop_userHistory" v-show="isShowUserHistoryPop">
                <div class="re-table-title">参与详细<i id="btn_closeuserhispop" @click="isShowUserHistoryPop=false"> X </i></div>
                <!-- 表头 固定表头 -->
                <div class="re-table-box">
                    <table class="re-thead">
                        <thead>
                            <tr>
                                <th class="row-cell">参与时间</th>
                                <th class="row-cell">铁矿</th>
                                <th class="row-cell">银矿</th>
                                <th class="row-cell">金矿</th>
                                <th class="row-cell">钻石</th>
                                <th class="row-cell">状态</th>
                                <th class="row-cell">奖励</th>
                            </tr>
                        </thead>
                    </table>
                </div>

                <!-- 表身 -->
                <div  class="re-table-box re-table-num">
                    <table>
                        <tbody class="re-tbody" id="table_userHistory">
                            <tr v-for="value,index in userHistory">
                                <td class="row-cell" v-text="formatDateTime(parseInt(value.ctime) * 1000)"> </td>
                                <td class="row-cell" v-text="parseFloat(value.box1).toFixed(2)"></td>
                                <td class="row-cell" v-text="parseFloat(value.box2).toFixed(2)"></td>
                                <td class="row-cell" v-text="parseFloat(value.box3).toFixed(2)"></td>
                                <td class="row-cell" v-text="parseFloat(value.box4).toFixed(2)"></td>
                                <td class="row-cell" v-text="(value.status >= 2 ? '已开奖' : (value.status == 1 ? '开奖中' : '待开奖'))"> </td>
                                <td class="row-cell" v-text="parseFloat(value.income).toFixed(2)"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <!--data列表说明:settletime:结算时间戳，overtime:本局结束时间戳，status:状态，
            locked_block：本局锁定时最新区块信息，内容范例：{"blockId":15849680,"blockHash":"00f1d8d0fb485015852678b9bce08f14408f8eea","blockTime":"2018-12-27T15:15:12"}，
            settlement_block：用来结算的区块信息，内容范例与locked_block一致，resultboxid：开奖box的ID，resultmul：返奖倍数-->

            <!--         <div class="accordion" id="pop_history" style="display: none;">
                    </div> -->
            <div class="g-popwp quiz-pop" style="display: none; background-color: #fff" id="pop_history" v-show="isShowHistoryPop">
                <div class="re-table-title">游戏历史<i id="btn_closehispop" @click="isShowHistoryPop=false"> X </i></div>
                <!-- 表头 固定表头  -->
                <div class="re-table-box-x">
                    <table >
                        <thead class="re-thead-x">
                            <tr>
                                <th class="row-cell-x">轮次</th>
                                <th class="row-cell-x">局次</th>
                                <th class="row-cell-x">状态</th>
                                <th class="row-cell-x">开采矿石</th>
                                <th class="row-cell-x">开始时间</th>
                                <th class="row-cell-x">锁定时区块信息</th>
                                <th class="row-cell-x">结算时间</th>
                                <th class="row-cell-x">开采矿石区块信息</th>
                                <th class="row-cell-x">返奖倍数</th>
                                <th class="row-cell-x">结束时间</th>
                            </tr>
                        </thead>
                        <tbody class="re-tbody" id="table_history">
                            <tr v-for="value,index in history">
                                <td class="row-cell-x" v-html="value.roundid"> </td>
                                <td class="row-cell-x" v-html="value.turnid"> </td>
                                <td class="row-cell-x" v-html="(value.status === -1 ? '未开始' : (value.status === 0 ? '进行中' : (value.status === 1 ? '结算中' : '已结束')))"> </td>
                                <td class="row-cell-x" v-html="resultConfig[value.resultboxid]"></td>
                                <td class="row-cell-x" v-html="formatDateTime(parseInt(value.start) * 1000)"> </td>
                                <td class="row-cell-x" v-html="'Block Id:<a href=https://block.gxb.io/?from=singlemessage&isappinstalled=1#/block/' + JSON.parse(value.locked_block).blockId + '>' +
                                    JSON.parse(value.locked_block).blockId + '</a>   Block Hash:' + JSON.parse(value.locked_block).blockHash + '    Block Time:' + formatDateTime(parseInt(JSON.parse(value.locked_block).blockTime) * 1000)"></td>
                                <td class="row-cell-x" v-html="formatDateTime(parseInt(value.settletime) * 1000)"> </td>
                                <td class="row-cell-x" v-html="'Block Id:<a href=https://block.gxb.io/?from=singlemessage&isappinstalled=1#/block/' + JSON.parse(value.locked_block).blockId + '>' + JSON.parse(value.settlement_block).blockId + '</a>   Block Hash:' + JSON.parse(value.settlement_block).blockHash + '    Block Time:' + formatDateTime(parseInt(JSON.parse(value.settlement_block).blockTime) * 1000)"> </td>
                                <td class="row-cell-x" v-html="value.resultmul"> </td>
                                <td class="row-cell-x" v-html="formatDateTime(parseInt(value.overtime) * 1000)"> </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!--             data列表说明:settletime:结算时间戳，overtime:本局结束时间戳，status:状态，locked_block：本局锁定时最新区块信息，内容范例：{"blockId":15849680,"blockHash":"00f1d8d0fb485015852678b9bce08f14408f8eea","blockTime":"2018-12-27T15:15:12"}，settlement_block：用来结算的区块信息，内容范例与locked_block一致，resultboxid：开奖box的ID，resultmul：返奖倍数 -->
            </div>


            <div class="g-popwp quiz-pop pop-shared" style="display: none ; background-color: #fff" id="pop_shared" v-show="isShowSharedPop">
                <div class="re-table-title">我的邀请<i id="btn_closesharedpop" @click="isShowSharedPop=false"> X </i></div>
                <!-- 表头 固定表头  -->
                <div class="re-table-box-x">
                    <table >
                        <thead class="re-thead-x">
                            <tr>
                                <th class="row-cell-x">被邀请人ID</th>
                                <th class="row-cell-x">昵称</th>
                                <th class="row-cell-x">总奖励额度</th>
                            </tr>
                        </thead>
                        <tbody class="re-tbody" id="table_shared">
                            <tr v-for="value,index in userShared">
                                <td class="row-cell" v-html="value.userid"></td>
                                <td class="row-cell" v-html="value.nickname"></td>
                                <td class="row-cell" v-html="parseFloat(value.sharedaward).toFixed(2)"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>


            <div class="g-popwp quiz-pop pop-ver" style="display: none; background-color: #fff;" id="pop_ver" v-show="isShowVerPop">
                <div class="re-table-title">算法验证<i id="btn_closeverpop" @click="isShowVerPop=false"> X </i></div>
                <div class="ver-btn-box">
                    <input type="text" placeholder="请输入您要校验的Hash"  style="text-indent:20px;" id="input_hash" ref="inputHash"/>
                    <button class="ver-btn" id="btn_ver" @click="verify">校验</button>
                    <!-- 表头 固定表头  -->
                    <div class="re-table-box-x" style="font-size: 22px; background-color: rgba(244, 244, 244, 1); color: rgba(51, 51, 51, 1); ">
                        <p style="margin: 10px 0;">CRC16算法的PHP实现如下：</p>
                        <p>public function genCRC16($input) {</p>
                        <p class="text-ind-2em">$crc_table = array(</p>
                        <p class="text-ind-4em">0x0, 0x1021, 0x2042, 0x3063, 0x4084, 0x50a5, 0x60c6, 0x70e7,</p>
                        <p class="text-ind-4em">0x8108, 0x9129, 0xa14a, 0xb16b, 0xc18c, 0xd1ad, 0xe1ce, 0xf1ef,</p>
                        <p class="text-ind-4em">0x1231, 0x210, 0x3273, 0x2252, 0x52b5, 0x4294, 0x72f7, 0x62d6,</p>
                        <p class="text-ind-4em">0x9339, 0x8318, 0xb37b, 0xa35a, 0xd3bd, 0xc39c, 0xf3ff, 0xe3de,</p>
                        <p class="text-ind-4em">0x2462, 0x3443, 0x420, 0x1401, 0x64e6, 0x74c7, 0x44a4, 0x5485,</p>
                        <p class="text-ind-4em">0xa56a, 0xb54b, 0x8528, 0x9509, 0xe5ee, 0xf5cf, 0xc5ac, 0xd58d,</p>
                        <p class="text-ind-4em">0x3653, 0x2672, 0x1611, 0x630, 0x76d7, 0x66f6, 0x5695, 0x46b4,</p>
                        <p class="text-ind-4em">0xb75b, 0xa77a, 0x9719, 0x8738, 0xf7df, 0xe7fe, 0xd79d, 0xc7bc,</p>
                        <p class="text-ind-4em">0x48c4, 0x58e5, 0x6886, 0x78a7, 0x840, 0x1861, 0x2802, 0x3823,</p>
                        <p class="text-ind-4em">0xc9cc, 0xd9ed, 0xe98e, 0xf9af, 0x8948, 0x9969, 0xa90a, 0xb92b,</p>
                        <p class="text-ind-4em">0x5af5, 0x4ad4, 0x7ab7, 0x6a96, 0x1a71, 0xa50, 0x3a33, 0x2a12,</p>
                        <p class="text-ind-4em">0xdbfd, 0xcbdc, 0xfbbf, 0xeb9e, 0x9b79, 0x8b58, 0xbb3b, 0xab1a,</p>
                        <p class="text-ind-4em">0x6ca6, 0x7c87, 0x4ce4, 0x5cc5, 0x2c22, 0x3c03, 0xc60, 0x1c41,</p>
                        <p class="text-ind-4em">0xedae, 0xfd8f, 0xcdec, 0xddcd, 0xad2a, 0xbd0b, 0x8d68, 0x9d49,</p>
                        <p class="text-ind-4em">0x7e97, 0x6eb6, 0x5ed5, 0x4ef4, 0x3e13, 0x2e32, 0x1e51, 0xe70,</p>
                        <p class="text-ind-4em">0xff9f, 0xefbe, 0xdfdd, 0xcffc, 0xbf1b, 0xaf3a, 0x9f59, 0x8f78,</p>
                        <p class="text-ind-4em">0x9188, 0x81a9, 0xb1ca, 0xa1eb, 0xd10c, 0xc12d, 0xf14e, 0xe16f,</p>
                        <p class="text-ind-4em">0x1080, 0xa1, 0x30c2, 0x20e3, 0x5004, 0x4025, 0x7046, 0x6067,</p>
                        <p class="text-ind-4em">0x83b9, 0x9398, 0xa3fb, 0xb3da, 0xc33d, 0xd31c, 0xe37f, 0xf35e,</p>
                        <p class="text-ind-4em">0x2b1, 0x1290, 0x22f3, 0x32d2, 0x4235, 0x5214, 0x6277, 0x7256,</p>
                        <p class="text-ind-4em">0xb5ea, 0xa5cb, 0x95a8, 0x8589, 0xf56e, 0xe54f, 0xd52c, 0xc50d,</p>
                        <p class="text-ind-4em">0x34e2, 0x24c3, 0x14a0, 0x481, 0x7466, 0x6447, 0x5424, 0x4405,</p>
                        <p class="text-ind-4em">0xa7db, 0xb7fa, 0x8799, 0x97b8, 0xe75f, 0xf77e, 0xc71d, 0xd73c,</p>
                        <p class="text-ind-4em">0x26d3, 0x36f2, 0x691, 0x16b0, 0x6657, 0x7676, 0x4615, 0x5634,</p>
                        <p class="text-ind-4em">0xd94c, 0xc96d, 0xf90e, 0xe92f, 0x99c8, 0x89e9, 0xb98a, 0xa9ab,</p>
                        <p class="text-ind-4em">0x5844, 0x4865, 0x7806, 0x6827, 0x18c0, 0x8e1, 0x3882, 0x28a3,</p>
                        <p class="text-ind-4em">0xcb7d, 0xdb5c, 0xeb3f, 0xfb1e, 0x8bf9, 0x9bd8, 0xabbb, 0xbb9a,</p>
                        <p class="text-ind-4em">0x4a75, 0x5a54, 0x6a37, 0x7a16, 0xaf1, 0x1ad0, 0x2ab3, 0x3a92,</p>
                        <p class="text-ind-4em">0xfd2e, 0xed0f, 0xdd6c, 0xcd4d, 0xbdaa, 0xad8b, 0x9de8, 0x8dc9,</p>
                        <p class="text-ind-4em">0x7c26, 0x6c07, 0x5c64, 0x4c45, 0x3ca2, 0x2c83, 0x1ce0, 0xcc1,</p>
                        <p class="text-ind-4em">0xef1f, 0xff3e, 0xcf5d, 0xdf7c, 0xaf9b, 0xbfba, 0x8fd9, 0x9ff8,</p>
                        <p class="text-ind-4em">0x6e17, 0x7e36, 0x4e55, 0x5e74, 0x2e93, 0x3eb2, 0xed1, 0x1ef0);</p>
                        <p class="text-ind-2em">$crc = 0x0000;</p>
                        <p class="text-ind-2em">for ($i = 0; $i &lt; strlen($input); $i++) {</p>
                        <p class="text-ind-4em">$crc = $crc_table[(($crc &gt;&gt; 8) ^ ord($input[$i]))] ^ (($crc &lt;&lt; 8) &amp; 0x00FFFF);</p>
                        <p class="text-ind-2em">}</p>
                        <p class="text-ind-2em">return $crc;</p>
                        <p>}</p>
                    </div>
                </div>
            </div>
            
            <!--文字-->
            <div id="quiz-pop" class="quiz-pop" style="display:none;" v-show="isShowTipPop">
                <div class="g-popwp">
                    <div class="g-pop-main">
                        <div class="g-pop-txt">
                            <p class="text_cent ctr" v-html="textTippop"></p>
                        </div>
                        <div class="g-popbtn g-margin-30">
                            <a class="err-hide btn btn-1" @click="isShowTipPop=false">确定</a>
                        </div>
                        <a class="g-close err-hide" @click="isShowTipPop=false"></a>
                    </div>
                </div>
            </div>
        </div>

        <?php $this->endBody() ?>
        <?php if (YII_DEBUG) { ?>
            <script>
                // 初始化
                var vConsole = new VConsole();
            </script>
        <?php } ?>
    </body>
</html>
<?php $this->endPage() ?> 