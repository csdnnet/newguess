<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler        = AppAssetN::register($this);
$bundler->js[]  = 'js/lib/clipboard.min.js';
$bundler->js[]  = "js/lib/blockcity-js-sdk.min.js";
(YII_DEBUG || $userid == 66655 || $userid == 65976) && $bundler->js[]  = 'js/lib/vconsole.min.js';
$bundler->css[] = 'css/jewel/public.css';
$bundler->css[] = 'css/lib/pagination.css';
$bundler->css[] = 'css/jewel/gemquizslv.css';
$bundler->js[]  = 'https://cdn.jsdelivr.net/npm/vue@2.5.21/dist/vue.js';
// $bundler->js[] = 'js/lib/vue.min.js';
$bundler->js[]  = 'js/lib/vue-resource.min.js';
$bundler->js[]  = 'js/lib/pagination.js';
$bundler->js[]  = 'js/jewel/gemquizslv2.js';
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <meta name="format-detection" content="telephone=no, address=no, email=no" />
        <meta name="description" content="" />
        <meta name="keywords" content="" />
        <title>幸运矿工</title>
        <style></style>
        <script type="text/javascript">
<?php
echo "var auth_url='" . \app\modules\mineraward\models\GXCApi::getAuthUrl() . "';";
echo "var isDev=" . (YII_DEBUG || ($userid == 66655 || $userid == 65976) ? "true;" : "false;");
?>
        </script>
        <?php $this->head() ?>
    </head>

    <body>
        <div id="guess" style="height: 100%; background: rgba(51, 50, 62, 1);">
            <div style="display: ; " class="quiz-pop" v-show="isShowLoadingDiv">
                <div style="position: absolute;top: 0;left: 0; width: 100%;height: 100%; background-color: #f5f5f5;opacity:0.5;z-index: 1000;"></div>
                <div style="position: absolute;top: 50%; left: 50%; width: 32px; height: 32px; margin-top: -16px; margin-left: -16px;  z-index: 1001;text-align:center;"><img src="/img/jewel/gemquiz/loading.gif" /></div>
            </div>

            <!--尺寸：1080x1781; 用js等比例缩小以适配各屏幕-->
            <div class="quiz" style="display: none;" v-show="isShowMain">
                <div class="header-notice">
                    <ul class="header-own-list" v-show="isShowOwnList" style="display: none;" @click="isShowOwnList=false;">
                        <li class="header-own-list-user">
                            <a href='/mineraward/jewel/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'>
                                个人中心
                            </a>
                        </li>
                        <!-- <li  @click="dividendsShow=true">分红</li> -->
                        <li class="header-own-list-contact" @click="showContact">联系我们</li>
                    </ul>
                    <img class="header-center" src="/img/jewel/gemquiz/own.png?v=2" @click="isShowOwnList=!isShowOwnList;" />
                    <p> 奖池已达 <span class="header-pool-num" v-text="getPool">0</span> GXC</p>
                    <img class="header-share" src="/img/jewel/gemquiz/share.png?v=2" v-on:click="showSharePop">
                    <img class="header-rank" :class="(isHaveActiveAct)?'active':''" src="/img/jewel/gemquiz/prize.png?v=2" v-on:click="isShowActListPop=true;" style="display: <?php echo $openrank ? '' : 'none'; ?>">
                </div>
                <div class="gamebox">
                    <!-- 开矿倒数时间 -->
                    <div class="cutstone">
                        <p class="countDown" v-show="isShowCountDown">开始投入，距下次矿石开采还剩 <em v-text="countDownBlock">-</em> 区块</p>
                        <p class="waitCut" style="display: none;" v-show="isShowWaitCut"> 等待开矿中 <span>.</span><span>.</span><span>.</span></p>
                    </div>
                    <div class="blockinfo">
                        <p>当前区块：<span v-html="curBlockNum"></span></p>
                        <p>锁定区块：<span v-html="lockBlockNum"></span></p>
                        <p>开矿区块：<span v-html="openBlockNum"></span></p>
                    </div>
                    <div>
                        <i class="i-kuanggong" style="display: none;" id="i-kuanggong"></i>
                        <canvas id="canvas" width='260' height='260'></canvas>
                    </div>
                    <p class="account-rule-box" @click="showHelpHint">
                        <i class="rule-icon"></i>
                    </p>
                    <a class="ticket-icon" href='/mineraward/jewel/coupon<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>' style="display:;"></a>
                    <div class="notice-box">
                        <i class="notice-icon" @click="showNoticePop"></i>
                        <i class="reddot" v-show="isShowNoticeRedDot"></i>
                    </div>
                    <!-- <i class="act-icon" :class="(weekStatus==0?'active':'')" @click="showActPop"></i> -->
                    <!--                <ul class="gamelist"></ul>-->

                </div>
                <!-- 滚动消息 -->
                <div class="header-msg">
                    <img src="/img/jewel/gemquiz/icon_notice.png?v=2" />
                    <p v-html="textNotice" class="header-p">开出钻石可获得高额50倍收益哦！</p>
                    <div class="jewelsum">
                        <p>本局投入总额：</p>
                        <ul class="wbox">
                            <li class="redjewel"><i class="i-jewel i-jewel-red"></i><span v-text="(turn[1] < 1000000 ? turn[1] : turn[1].toFixed(2) + '万')"></span></li>
                            <li class="greenjewel"><i class="i-jewel i-jewel-green"></i><span v-text="(turn[2] < 1000000 ? turn[2] : turn[2].toFixed(2) + '万')"></span></li>
                            <li class="bluejewel"><i class="i-jewel i-jewel-blue"></i><span v-text="(turn[3] < 1000000 ? turn[3] : turn[3].toFixed(2) + '万')"></span></li>
                            <li class="purplejewel"><i class="i-jewel i-jewel-purple"></i><span v-text="(turn[4] < 1000000 ? turn[4] : turn[4].toFixed(2) + '万')"></span></li>
                        </ul>
                    </div>
                </div>
                <!-- 分界线 -->
                <div class="icon-box">
                    <ul class="gamelist">
                        <li><i class='i-jewel i-jewel-question'></i></li>
                        <li v-for="value,index in reverseround">
                            <i class="i-jewel " :class="jewelcnf[value]"></i>
                        </li>
                    </ul>
                </div>

                <!-- 图标猜测区 -->
                <div class="handler">
                    <ul class="handler-list wbox" style="display: ;">
                        <li class="redgem" :class="{ actived: (myturn[1] !== 0), 'jewelbg-on': (typeId === 1) }" @click="chooseGems(1)">
                            <!-- icon -->
                            <a class="jewelbg"><i class="i-jewel i-jewel-red"></i></a>
                            <p>猜中赚<span v-text="(myturn[1] > 0 ? (myturn[1] > 10000 ? (myturn[1] / 10000 * 2).toFixed(2) + '万' : (myturn[1] * 2).toFixed(2)) : '2倍')"></span></p>
                            <div class="bet-num" v-text="myturn[1]"></div>

                            <div class="addnumbox rednumbox" style="display: none;"><i class="i-jewel i-jewel-red"></i></div>
                        </li>
                        <li class="greengem" :class="{ actived: (myturn[2] !== 0), 'jewelbg-on': (typeId === 2) }" @click="chooseGems(2)">
                            <a class="jewelbg"><i class="i-jewel i-jewel-green"></i></a>
                            <p>猜中赚<span v-text="(myturn[2] > 0 ? (myturn[2] > 10000 ? (myturn[2] / 10000 * 3).toFixed(2) + '万' : (myturn[2] * 3).toFixed(2)) : '3倍')"></span></p>
                            <div class="bet-num" v-text="myturn[2]"></div>

                            <div class="addnumbox greennumbox" style="display: none;"><i class="i-jewel i-jewel-green"></i>
                            </div>
                        </li>
                        <li class="bluegem" :class="{ actived: (myturn[3] !== 0), 'jewelbg-on': (typeId === 3) }" @click="chooseGems(3)">
                            <a class="jewelbg"><i class="i-jewel i-jewel-blue"></i></a>
                            <p>猜中赚<span v-text="(myturn[3] > 0 ? (myturn[3] > 10000 ? (myturn[3] / 10000 * 6).toFixed(2) + '万' : (myturn[3] * 6).toFixed(2)) : '6倍')"></span></p>
                            <div class="bet-num" v-text="myturn[3]"></div>

                            <div class="addnumbox bluenumbox" style="display: none;"><i class="i-jewel i-jewel-blue"></i></div>
                        </li>
                        <li class="purplegem" :class="{ actived: (myturn[4] !== 0), 'jewelbg-on': (typeId === 4) }" @click="chooseGems(4)">
                            <a class="jewelbg"><i class="i-jewel i-jewel-purple"></i></a>
                            <p>猜中赚<span v-text="(myturn[4] > 0 ? (myturn[4] > 10000 ? (myturn[4] / 10000 * 50).toFixed(2) + '万' : (myturn[4] * 50).toFixed(2)) : '50倍')"></span></p>
                            <div class="bet-num" v-text="myturn[4]"></div>

                            <div class="addnumbox purplenumbox" style="display: none;"><i class="i-jewel i-jewel-purple"></i>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- 按钮 -->
                <div class="bet-btn-box">
                    <div class="btn-box btn-box-top">
                        <button class="btn-harf" @click="setTurnHalve"> 1/2 </button>
                        <button class="btn-reduce" @click="setTurnReduce"></button>
                        <div class="btn-num-wrap"><span v-text="turncost">1.00</span> GXC</div>
                        <button class="btn-add" @click="setTurnAdd"></button>
                        <button class="btn-double" @click="setTurnDouble"> 2倍 </button>
                    </div>
                    <div class="btn-box btn-box-bot">
                        <button class="btn-max" @click="setTurnMax"> MAX </button>
                        <button class="btn-reset" @click="setTurnReset"> 重置 </button>
                        <div class="account-box">
                            <p class="account-num-txt">账户余额</p>
                            <p class="account-num"><span><em v-text="(crypto < 1000000 ? (crypto) : (crypto / 10000).toFixed(4).toString() + '万 ')">-</em> &nbsp;GXC</span></p>
                        </div>
                        <button class="account-pay" @click="showPaypop">充值</button>
                        <div class="payarea">
                            <div>自动投入
                                &nbsp;
                                <div class="totast" v-show="hasauotoTap">
                                    <div class="title">
                                        <p>下局投入 铁矿:{{autoturn['1']}}，银矿:{{autoturn['2']}}，金矿:{{autoturn['3']}}，钻石:{{autoturn['4']}}&nbsp;(单位:GXC)</p>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="minercell-value">
                                    <label class="minerswitch">
                                        <input type="checkbox" class="minerswitch-input" ref="minerswitch" @click="useAutominer">
                                        <span class="minerswitch-core"></span>
                                        <div class="minerswitch-label"></div>
                                    </label>
                                </div>
                            </div>
                            <div>
                                <button class="btn-pay" style="width: 100%;" @click="gemTap(typeId, true)"> 投入 </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 统计 -->
                <div class="cale-box" style="display: ;">
                    <dl class="calc calc-pre wbox">
                        <dt>上轮</dt>
                        <dd class="calcbox lastred">
                            <i class="i-jewel i-jewel-red"></i>
                            <span v-text="lastround[1]"></span>
                        </dd>
                        <dd class="calcbox lastgreen">
                            <i class="i-jewel i-jewel-green"></i>
                            <span v-text="lastround[2]"></span>
                        </dd>
                        <dd class="calcbox lastblue">
                            <i class="i-jewel i-jewel-blue"></i>
                            <span v-text="lastround[3]"></span>
                        </dd>
                        <dd class="calcbox lastpurple">
                            <i class="i-jewel i-jewel-purple"></i>
                            <span v-text="lastround[4]"></span>
                        </dd>
                    </dl>
                    <dl class="calc calc-now wbox">
                        <dt>本轮</dt>
                        <dd class="calcbox thisred">
                            <i class="i-jewel i-jewel-red"></i>
                            <span v-text="thisround[1]"></span>
                        </dd>
                        <dd class="calcbox thisgreen">
                            <i class="i-jewel i-jewel-green"></i>
                            <span v-text="thisround[2]"></span>
                        </dd>
                        <dd class="calcbox thisblue">
                            <i class="i-jewel i-jewel-blue"></i>
                            <span v-text="thisround[3]"></span>
                        </dd>
                        <dd class="calcbox thispurple">
                            <i class="i-jewel i-jewel-purple"></i>
                            <span v-text="thisround[4]"></span>
                        </dd>
                    </dl>
                </div>
                <!-- main end -->

                <!-- 统计 -->
                <div class="contactus" style="display: none;">
                    <p>客服微信号：Lucky_miners</p>
                </div>

                <div class="re-table-box">
                    <ul>
                        <li :class="isShowHistory?'on':''" @click="clickHistory">游戏历史</li>
                        <li :class="isShowUserHistory?'on':''" @click="clickUserHistory">参与历史</li>
                    </ul>
                    <table v-show="isShowHistory">
                        <thead>
                            <tr>
                                <th class="row-cell-x">轮次</th>
                                <th class="row-cell-x">结果</th>
                                <!--                                 <th class="row-cell-x">开始区块</th> 
                                    <th class="row-cell-x">结束区块</th>  -->
                                <th class="row-cell-x">开奖区块</th>
                                <th class="row-cell-x">倍数</th>
                                <th class="row-cell-x">验证</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="value,index in history">
                                <td class="row-cell-x" v-html="value.roundid + '-' +value.turnid"></td>
                                <td class="row-cell-x" v-html="resultConfig[value.resultboxid]+'(CRC16:'+value.crc16+')'"></td>
                                <!--                                 <td class="row-cell-x" v-html="value.start_block_id"></td>
                                    <td class="row-cell-x" v-html="value.end_block_id"></td> -->
                                <td class="row-cell-x" v-html="'<a href=https://block.gxb.io/?from=singlemessage&isappinstalled=1#/block/' + value.settlement_block_id + '>' + value.settlement_block_id + '</a>'"></td>
                                <td class="row-cell-x" v-html="value.resultmul"> </td>
                                <td class="row-cell-x" @click="varHistory(value)"><a>验证</a></td>
                            </tr>
                        </tbody>
                    </table>

                    <table style="display: none" v-show="isShowUserHistory">
                        <thead>
                            <tr>
                                <th class="row-cell">参与时间</th>
                                <th class="row-cell">铁矿</th>
                                <th class="row-cell">银矿</th>
                                <th class="row-cell">金矿</th>
                                <th class="row-cell">钻石</th>
                                <th class="row-cell">状态</th>
                                <th class="row-cell">奖励</th>
                                <th class="row-cell">验证</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="value,index in userHistory">
                                <td class="row-cell" v-text="formatDateTime(parseInt(value.ctime) * 1000)"> </td>
                                <td class="row-cell" v-text="parseFloat(value.box1).toFixed(2)"></td>
                                <td class="row-cell" v-text="parseFloat(value.box2).toFixed(2)"></td>
                                <td class="row-cell" v-text="parseFloat(value.box3).toFixed(2)"></td>
                                <td class="row-cell" v-text="parseFloat(value.box4).toFixed(2)"></td>
                                <td class="row-cell" v-text="(value.status >= 2 ? '已开矿' : (value.status == 1 ? '开矿中' : '待开矿'))"> </td>
                                <td class="row-cell" v-text="parseFloat(value.income).toFixed(2)"></td>
                                <td class="row-cell" @click="varUserHistory(value)"><a>验证</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!--文字浮层-->
            <div class="quiz-pop-scroll maxGemNum" style="display:none;" v-show="isShowMaxGemPop">
                <div class="g-popwp">
                    <div class="poptxt poptxt-2">
                        <p v-text="textMaxGemtip"></p>
                    </div>
                </div>
            </div>

            <!--文字浮层-->
            <div class="quiz-pop-scroll errPop" style="display:none;" v-show="isShowErrPop">
                <div class="g-popwp">
                    <div class="poptxt poptxt-2">
                        <p v-text="textErrtip"></p>
                    </div>
                </div>
            </div>

            <!--不再提示-->
            <div class="quiz-pop" style="display:none;">
                <div class="g-popwp">
                    <div class="g-pop-main">
                        <div class="g-pop-txt">
                            <p>您确定花费GXC猜矿石种类？<br /></p>

                            <p class="g-lblbox">
                                <input type="checkbox" />
                                <label for="tip" class="g-lbltip">今日不再提示</label>
                            </p>
                        </div>
                        <div class="g-popbtn g-margin-30">
                            <a class="btn btn-2 quiz-pop-bg-btn">取消</a>
                            <a class="btn btn-1 quiz-pop-bg-btn">确 定</a>
                        </div>
                        <a class="g-close quiz-pop-bg-btn"></a>
                    </div>
                </div>
            </div>
            <!--自动下注弹窗-->
            <div class="quiz-pop autoinfopop" style="display:none;" v-show="showAutoInfo">
                <div class="g-popwp">
                    <div class="g-pop-main-big-tit">
                        <h1>自动投入确认</h1>
                        <div class="settings">
                            <p>自动投入信息：(单位GXC)</p>
                            <div class="vals">
                                <div>
                                    <span>铁矿</span>
                                    <input type="number" v-model="autoturn['1']" @blur="blurOfv">
                                </div>
                                <div>
                                    <span>银矿</span>
                                    <input type="number" v-model="autoturn['2']" @blur="blurOfv">
                                </div>
                                <div>
                                    <span>金矿</span>
                                    <input type="number" v-model="autoturn['3']" @blur="blurOfv">
                                </div>
                                <div>
                                    <span>钻石</span>
                                    <input type="number" v-model="autoturn['4']" @blur="blurOfv">
                                </div>
                            </div>
                            <div>
                                <span>倍率</span> <input type="number" placeholder="默认倍数为1，最高2倍" v-model="autotimes" @blur="bluroftimes">
                                倍
                            </div>
                            <div class="autoQuizBox">
                                <label for="autoQuiz">
                                    <input type="checkbox" name="autoQuiz" id="autoQuiz" style="display: none;" ref="autoQuiz">
                                    <span></span>
                                    收益后自动取消自动投入
                                </label>
                            </div>
                        </div>
                        <ul class="quiz-help-list">
                            <li>1.单项设置最低投入0.5，最高100，请慎重设置。 </li>
                            <li>2.单项超过最高限制，则按最高限额处理，请注意。 </li>
                            <li>3.自动投入开启后，优惠券将无法使用。 </li>
                            <li>4.如余额不足，将自动关闭自动投入。 </li>
                            <li>5.自动投入时可选择下局投入为上局投入的倍数，默认倍数为1，限制1-2，支持两位小数设定。</li>
                            <li>6.如有对上述说明有任何疑问和质疑，可以联系客服为您详细解答。</li>
                            <li>特别注意：自动投入开始后，务必停留在投入页面，否则会停止自动投注；自动投入风险大，请谨慎参与，自动投入导致的损失，请自担责任。</li>
                        </ul>
                        <div class="confirmAuto" @click="emitSettingFun">确认</div>
                        <a class="g-close helpHintBtn" @click="showAutoInfo=false,closeAutominer()"></a>
                    </div>
                </div>
            </div>
            <!--帮助-->
            <div class="quiz-pop" style="display:none;" v-show="isShowHelpHint">
                <div class="g-popwp">
                    <div class="g-pop-main-big-tit">
                        <h1>玩法说明</h1>
                        <ul class="quiz-help-list">
                            <li>1.矿工将开采出4中矿石：铁矿、银矿、金矿、钻石。</li>
                            <li>2.点击矿石种类即选择矿工可能即将开采出的矿石种类</li>
                            <li>3.每次投入需要花费GXC，猜中矿工开采出来的矿石即可获得相应收益</li>
                            <li>4.每局矿工开采出矿石，矿场都会自动发放收益，100局为一轮。</li>
                            <li>5.矿石选定规则如下：</li>
                            <li>每局玩家投入时间为15个区块，到截止区块时(区块ID在本局开始时已经固定)，锁定所有玩家投入并等待下一个区块的产生（GXChain每3s产生一个区块，故需要等待0-3秒），系统自动获得新的区块hash，并对hash值进行CRC16计算得到CRC值t，t值将在0-65536均匀分布，t&lt;32441即为铁矿，32441&le;t&lt;54002即为银矿，54002&le;t&lt;64456即为金矿，t&ge;64456即为钻石；该CRC16算法公开给玩家；
                                矿石的开采不可预料，请玩家谨慎参与，每次挖出矿石对应区块ID可在游戏历史中查证；
                            </li>
                            <li>注意：奖池余额不够瓜分时，奖池会保留20%作为储备投入下一局奖池，玩家瓜分剩余80%，保证游戏持续运行；每次返奖时，平台收取3%手续费，其他情况平台不收取任何费用，奖池过大时，平台将开展各种活动将奖池返奖给玩家，平台不动用奖池，玩家随时可以监控奖池变动。</li>
                            <li>如有对上述说明有任何疑问和质疑，可以联系客服为您详细解答</li>
                        </ul>
                        <a class="g-close helpHintBtn" @click="hideHelpHint"></a>
                    </div>
                </div>
            </div>

            <!--文字-->
            <div class="g-pop" style="display:none;" v-show="isShowRecharge">
                <div class="g-popwp">
                    <div class="g-pop-main">
                        <div class="g-pop-txt">
                            <p class="ctr">GXC余额不足</p>
                        </div>
                        <div class="g-popbtn">
                            <a class="btn btn-2" @click="hideRecharge">取消</a>
                            <a class="btn btn-1" @click="showPaypop">充值</a>
                        </div>
                        <a class="g-close" @click="hideRecharge"></a>
                    </div>
                </div>
            </div>

            <div class="quiz-pop" style="display:none;" v-show="isShowSharePop">
                <div class="g-popwp">
                    <div class="g-pop-main g-pop-share">
                        <div>
                            <p class="ctr g-pop-share-title">幸运矿工已转移至GXChain钱包</p>
                            请小伙伴尽快提币，提币截止日期：2019/04/08
                            下载Token-G钱包，加入幸运矿工
                        </div>

                        <div class="g-popbtn g-margin-30">
                            <a class="btn btn-1" data-clipboard-text="#幸运矿工#
                               复制这条信息，打开布洛克城，马上瓜分GXC奖池吧 ¥<?php echo $code; ?>¥" id="btn_copyshare" onclick="">复制告诉小伙伴</a>
                        </div>
                        
                        <div>
                            <p class="ctr g-pop-share-title">亦可点击下方按钮直接进入</p>
                        </div>

                        <div class="g-popbtn g-margin-30">
                            <a href="https://luckyminers.io/luckygxcminer/gxc/index" class="btn btn-1"  onclick="">立即前往</a>
                        </div>

                        <a class="g-close" @click="hideSharePop"></a>
                    </div>
                </div>
            </div>

            <!-- loading -->
            <div class="quiz-pop-scroll pop-loading" style="display:none;" v-show="isShowLoading">
                <div class="g-popwp">
                    <div class="poptxt-loading">
                        <i class="g-loading"></i>
                    </div>
                </div>
            </div>

            <!-- 本场结果 -->
            <div class="quiz-pop getGem z-1001" style="display:none;" v-show="isShowGetGemPop">
                <div class="g-popwp">
                    <div class="g-pop-main-mid">
                        <div class="quiz-pop-result">
                            <h1>恭喜您，中奖啦<span class="close-btn" @click="hideGetGemPop">×</span></h1>

                            <div class="imgbox-3"><i class="miyinpic" v-bind:style="{backgroundImage: 'url(/img/jewel/gemquiz/icon_guess' + result + '.png?v=2)'}"></i></div>
                            <h2>我的收益：<em v-text="floatMy"></em>GXC</h2>

                            <p>(GXC链上处理将在3s左右自动入账)</p>

                            <p class="timecal" style="display: none;">休息一下（<em>90s</em>）</p>

                            <p class="quiz-nextgame">下一局马上开始<span>.</span><span>.</span><span>.</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 本场结果-遗憾 -->
            <div class="quiz-pop ngetGem z-1001" style="display:none;" v-show="isShowNGetGemPop">
                <div class="g-popwp">
                    <div class="g-pop-main-mid g-pop-main-mid-noget ">
                        <div class="quiz-pop-result">
                            <h1>本局结果<span class="close-btn" @click="hideGetGemPop">×</span></h1>

                            <div class="imgbox-4"><i class="pitypic" v-bind:style="{backgroundImage: 'url(/img/jewel/gemquiz/icon_guess' + result + '.png?v=2)'}"></i></div>
                            <h2 v-text="textTipResult">很遗憾，您没有获得收益</h2>

                            <p class="timecal" style="display: none;">休息一下（<em>90s</em>）</p>

                            <p class="quiz-nextgame">下一局马上开始<span>.</span><span>.</span><span>.</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 充值 -->
            <div class="g-popwp quiz-pay-page" style="display:none;" v-show="isShowRechargePop">
                <div class="pay-pop-box">
                    <div class="pay-title">
                        <p>充值</p>
                        <i @click="hideRechargePop"> X </i>
                    </div>
                    <!-- 选项 -->
                    <div class="pay-type-box">
                        <p class="pay-name">支付类型</p>
                        <p class="pay-select">GXC</p>
                    </div>
                    <!-- 数 -->
                    <div class="pay-num-box">
                        <div class="num-box num-pay"><input type="number" placeholder="请输入您要充值的GXC数量" style="text-indent:10px;" ref="paynumber" /></div>
                    </div>
                    <!-- 按钮 -->
                    <button class="pay-btn" @click="recharge">立即充值</button>
                </div>
            </div>

            <div class="g-popwp quiz-pop coupon-pop" style="display: none;" v-show="isShowCouponPop">
                <div class="cun-pop-box">
                    <a class="cun-pop-close" @click="hideCouponPop"></a>
                    <div class="cun-pop-intro">
                        <p>代金券限量抢</p>
                        <p class="cou-pop-num">0.5-2<span>&nbsp;&nbsp;GXC</span></p>
                        <p class="cou-pop-time">有效期：3日</p>
                        <p class="cou-pop-limit">每人限领一张</p>
                    </div>
                    <!-- header -->
                    <div class="cun-pop-avatar"></div>
                    <!-- 按钮 -->
                    <div class="cun-btn-box">
                        <button class="cun-btn" @click="getVoucher"></button>
                    </div>
                </div>
            </div>

            <!-- 验证 -->
            <div class="quiz-pop z-1001" style="display: none;" v-show="isShowValidatePop">
                <div class="g-popwp">
                    <div class="g-pop-main-mid-var">
                        <a class="cun-pop-close" @click="isShowValidatePop=false;"></a>
                        <h1>过程全透明，结果可验证</h1>
                        <ul class="">
                            <li v-html="'轮局：'+curVarUserHistory['roundid']+'-'+curVarUserHistory['turnid']"></li>
                            <li v-html="'铁矿：' + parseFloat(curVarUserHistory['box1']).toFixed(2)"></li>
                            <li v-html="'钻石：' + parseFloat(curVarUserHistory['box4']).toFixed(2)"></li>
                            <li v-html="'金矿：' + parseFloat(curVarUserHistory['box3']).toFixed(2)"></li>
                            <li v-html="'银矿：' + parseFloat(curVarUserHistory['box2']).toFixed(2)"></li>
                            <li v-html="'开始区块：' + curVarUserHistory['start_block_id']"></li>
                            <li v-html="'锁定区块：' + curVarUserHistory['end_block_id']"></li>
                            <li v-html="'开矿区块：' + curVarUserHistory['settlement_block_id']"></li>
                            <li><span v-html="'开矿HASH：' + curVarUserHistoryBlockHash"></span><a style="float: right; color: rgba(78, 146, 247, 1)" id="btn_copyhash" onclick="" data-clipboard-text="3123" ref="copyhash">复制</a></li>
                            <li v-html="'时间：' + formatDateTime(curVarUserHistory['ctime']*1000)"></li>
                            <li v-html="'结果：' + resultConfig[curVarUserHistory['resultboxid']] + '(CRC16:'+curVarUserHistory['crc16']+')'"></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- 验证 -->
            <div class="quiz-pop z-1001" style="display: none;" v-show="isShowHValidatePop">
                <div class="g-popwp">
                    <div class="g-pop-main-mid-var g-pop-main-mid-var-h">
                        <a class="cun-pop-close" @click="isShowHValidatePop=false;"></a>
                        <h1>过程全透明，结果可验证</h1>
                        <ul class="">
                            <li v-html="'轮局：'+curVarHistory['roundid']+'-'+curVarHistory['turnid']"></li>
                            <li v-html="'开始区块：' + curVarHistory['start_block_id']"></li>
                            <li v-html="'锁定区块：' + curVarHistory['end_block_id']"></li>
                            <li v-html="'开矿区块：' + curVarHistory['settlement_block_id']"></li>
                            <li><span v-html="'开矿HASH：' + curVarHistoryBlockHash"></span><a style="float: right; color: rgba(78, 146, 247, 1)" id="btn_copyhash" onclick="" data-clipboard-text="3123" ref="hcopyhash">复制</a></li>
                            <li v-html="'时间：' + formatDateTime(curVarHistoryBlockTime)"></li>
                            <li v-html="'结果：' + resultConfig[curVarHistory['resultboxid']] + '(CRC16:'+curVarHistory['crc16']+')'"></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!--文字浮层-->
        <div class="quiz-pop" style="display:none;" v-show="isShowActListPop">
            <div class="g-popwp">
                <div class="g-pop-actlist">
                    <div class="g-pop-rank-title">活动</div>
                    <a class="cun-pop-close" @click="isShowActListPop=false;"></a>
                    <ul>
                        <li :class="activeIdList[1]?'active':''">
                            <div class="act-list-mark"><i></i><span>进行中</span></div>
                            <span>龙虎榜</span>
                            <a @click="showRankPop">进入</a>
                        </li>
                        <li :class="activeIdList[2]?'active':''">
                            <div class="act-list-mark"><i></i><span>进行中</span></div>
                            <span>幸运周日</span>
                            <a @click="showActPop">进入</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!--文字浮层-->
            <div class="quiz-pop" style="display:none;" v-show="isShowNoticePop">
                <div class="g-popwp">
                    <div class="g-pop-rank">
                        <div class="g-pop-rank-title">公告</div>
                        <a class="cun-pop-close" @click="isShowNoticePop=!isShowNoticePop"></a>
                        <div class="g-pop-rank-con g-pop-rank-list">
                            <p v-html="noticeTitle"></p>
                            <p v-html="'公告时间：'+ formatDateTime(noticeTime*1000)"></p>
                            <p v-html="noticeNotice" style="text-align: left; white-space: pre-wrap;"></p>
                            <table>
                                <thead v-show="(noticeList.length>0)">
                                    <tr>
                                        <th class="row-cell-x">ID</th>
                                        <th class="row-cell-x">指数</th>
                                        <th class="row-cell-x">额度</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="value,index in noticeList">
                                        <td class="row-cell-x" v-html="value['id']"></td>
                                        <td class="row-cell-x" v-html="value['index']"></td>
                                        <td class="row-cell-x" v-html="value['reward']"> </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!--文字浮层-->
            <div class="quiz-pop" style="display:none;" v-show="isShowRankPop">
                <div class="g-popwp ">
                    <div class="g-pop-rank">
                        <div class="g-pop-rank-title">龙虎榜</div>
                        <a class="cun-pop-close" @click="isShowRankPop=!isShowRankPop"></a>
                        <div class="g-pop-rank-con g-pop-rank-list">
                            <p v-html="rankT1">上期获奖名单</p><!-- <p>当前排名</p> -->
                            <p v-html="'我的指数：'+(rankMy||0)"></p>
                            <p v-html="rankTime"></p>
                            <table>
                                <thead>
                                    <tr>
                                        <th class="row-cell-x">排名</th>
                                        <th class="row-cell-x">指数</th>
                                        <th class="row-cell-x">昵称</th>
                                        <th class="row-cell-x" v-html="(rankStatus==1||rankStatus==2)?'预计奖励额度':'奖励额度'"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="value,index in nrankList">
                                        <td class="row-cell-x" v-html="value['rank']==0?'幸运奖':filterRankIndex(index)"></td>
                                        <td class="row-cell-x" v-html="value['bet']"></td>
                                        <td class="row-cell-x" v-html="value['nickname']"> </td>
                                        <td class="row-cell-x" v-html="value['will']?value['will']:value['award'] + 'GXC'"></td>
                                    </tr>
                                </tbody>
                            </table>
                            <dl>
                                <dt>活动介绍：</dt>
                                <dd>1.龙虎榜活动时间为每周六10点至22点。</dd>
                                <dd>2.活动时间内参与游戏，选取投入指数排名1-10名和1名幸运用户（玩游戏10局以上的用户中随机抽取）将获得一定的奖励（从奖池中提取5%，按排名分配）。</dd>
                                <dd>3.活动时间截止，完成最后一局游戏后开始进行龙虎榜结算，系统按最终排名发放奖励（自动入账）。</dd>
                                <dd>4.分配比例，前三名分别为总奖励额度的36%、18%、9%，四至是十名及幸运奖为8%、7%、6%、5%、4%、3%、2%、2%。</dd>
                                <dd>注：投入指数是指活动期间的投入加权指数。指数相同情况下，系统根据用户活跃度自动排名（即不会有并列名次）。</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!--文字浮层-->
            <div class="quiz-pop" style="display:none;" v-show="isShowActPop">
                <div class="g-popwp">
                    <div class="g-pop-rank">
                        <div class="g-pop-rank-title">幸运周日</div>
                        <a class="cun-pop-close" @click="isShowActPop=!isShowActPop"></a>
                        <div class="g-pop-rank-con g-pop-rank-list">
                            <p v-html="weekStatus==0?'正在进行中 奖励已达：' + weekAward + 'GXC' :'下期活动未开始'">上期获奖名单</p><!-- <p>当前排名</p> -->
                            <p v-html="weekHaveAward?'开奖时间：' + weekAwardTime:''"></p>
                            <p v-html="weekAwardBlockInfo?'开奖区块ID：'+weekAwardBlockInfo['blockId']:''"></p>
                            <p v-html="weekAwardBlockInfo?'开奖区块Hash：'+weekAwardBlockInfo['blockHash']+'(crc16:'+crc16(weekAwardBlockInfo['blockHash'])+')':''"></p>
                            <p v-html="(weekHaveAward?(weekAwardList.length>0?'获奖列表':'本期无人中奖'):'')"></p>
                            <table v-show="weekAwardList.length>0">
                                <thead>
                                    <tr>
                                        <th class="row-cell-x">昵称</th>
                                        <th class="row-cell-x">ID</th>
                                        <th class="row-cell-x">数量</th>
                                        <th class="row-cell-x">奖励</th>
                                        <th class="row-cell-x">幸运值</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="value,index in weekAwardList">
                                        <td class="row-cell-x" v-html="value['nickname']"> </td>
                                        <td class="row-cell-x" v-html="value['orderid']"></td>
                                        <td class="row-cell-x" v-html="value['amount']"></td>
                                        <td class="row-cell-x" v-html="value['award']"> </td>
                                        <td class="row-cell-x" v-html="crc16(value['orderid'])"> </td>
                                    </tr>
                                </tbody>
                            </table>
                            <p v-html="weekList.length>0?'流水记录':''"></p>
                            <table v-show="weekList.length>0">
                                <thead>
                                    <tr>
                                        <th class="row-cell-x">ID</th>
                                        <th class="row-cell-x">数量</th>
                                        <th class="row-cell-x">时间</th>
                                        <th class="row-cell-x">幸运值</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="value,index in weekList">
                                        <td class="row-cell-x" v-html="value['orderid']"></td>
                                        <td class="row-cell-x" v-html="value['amount']"></td>
                                        <td class="row-cell-x" v-html="formatDateTime(value['ctime']*1000)"> </td>
                                        <td class="row-cell-x" v-html="crc16(value['orderid'])"> </td>
                                    </tr>
                                </tbody>
                            </table>
                            <v-pagination :pagetotal="pagetotal" :current-page='pagecurrent' @pagechange="pagechange" v-show="pagetotal>0"></v-pagination>
                            <dl>
                                <dt>活动介绍：</dt>
                                <dd>1.幸运周日活动，每周日0:00点至23:59，每期投放奖励额度5500GXC。</dd>
                                <dd>2.每次投入不小于1GXC都会获得一个唯一的ID字符串(投入时的时间与平台流水自增ID拼接而成的字符串)，我们将此ID进行CRC16运算得到幸运值L。</dd>
                                <dd>3.活动截止时，获取截止后开启的第一局开奖区块hash，也对此hash进行CRC16运算，得到幸运周日开奖值M。</dd>
                                <dd>4.如果玩家获得的幸运值L与M相等，则获奖。</dd>
                                <dd>5.当期奖励未分完或流奖，则剩余奖励加入下期活动。</dd>
                                <dd>奖励分配方式：每次投入N都会获得一个ID，1GXC<=N<10GXC的ID为第一类，10GXC<=N<100GXC为第二类，N=100GXC为第三类，如果第三类ID刚好为中奖，则第三类的中奖ID分享所有奖励，否则，第二类中奖ID分享总奖励额度的10/11，第一类中奖ID分享总奖励额度的1/11，如果没有第二类中奖，则第一类ID如果小于12个，则每个ID独享总奖励额度的1/11，否则，则所有ID共同分享所有奖励；</dd> 
                            </dl> 
                        </div> 
                    </div> 
                </div>
            </div> <!--文字-->

            <div class="quiz-pop" style="display:none;" v-show="isShowPoptip">
                <div class="g-popwp">
                    <div class="g-pop-main">
                        <div class="g-pop-txt">
                            <p class="text_cent ctr" v-text="textPoptip"></p>
                        </div>
                        <div class="g-popbtn">
                            <a class="err-hide btn btn-1" @click="hidePoptip">确定</a>
                        </div>
                        <a class="g-close err-hide" @click="hidePoptip"></a>
                    </div>
                </div>
            </div>

            <!--文字-->
            <div class="quiz-pop" style="display:none;" v-show="isUseVoucherPoptip">
                <div class="g-popwp">
                    <div class="g-pop-main">
                        <div class="g-pop-txt">
                            <p class="text_cent ctr" v-text="textUseVoucherPoptip"></p>
                        </div>
                        <div class="g-popbtn">
                            <a class="err-hide btn btn-1" @click="useVoucher">确定</a>
                        </div>
                        <a class="g-close err-hide" @click="hideUseVoucherPoptip"></a>
                    </div>
                </div>
            </div>

        </div>
        <?php $this->endBody() ?>
        <?php if (YII_DEBUG || $userid == 66655 || $userid == 65976) { ?>
            <script>
                // 初始化
                var vConsole = new VConsole();
            </script>
        <?php }
        ?>
        <script type="text/javascript" src="//js.users.51.la/19833469.js"></script>
    </body>

</html>
<?php $this->endPage() ?> 