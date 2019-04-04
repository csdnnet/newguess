<?php

use app\assets\AppAssetN;
use yii\helpers\Html;


$bundler        = AppAssetN::register($this);
$bundler->js[]  = 'js/lib/clipboard.min.js';
// $bundler->js[]  = "js/lib/blockcity-js-sdk.min.js";
(YII_DEBUG || $account == "cornivy-love" || $account == "lucky-miner987") && $bundler->js[]  = 'js/lib/vconsole.min.js';
$bundler->css[] = 'css/gxc/public.css';
$bundler->css[] = 'css/gxc/gemquizslv.css';
//$bundler->js[]  = 'https://cdn.jsdelivr.net/npm/vue@2.5.21/dist/vue.js';
$bundler->js[]  = 'js/lib/gscatterjs-core.min.js';
$bundler->js[]  = 'js/lib/vue.min.js';
$bundler->js[] = 'js/lib/vue-resource.min.js';
$bundler->js[]  = 'js/gxc/gemquizslv2.js';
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
    <meta name="robots" content="noarchive">
    <title>
        <?php echo Yii::t("app", "Lucky Miner", [], $lang) ?>
    </title>
    <style></style>
    <script type="text/javascript">
        <?php
        echo "var isDev=" . (YII_ENV_DEV && YII_DEBUG ? "true;" : "false;");
        echo "var lang_Iron='" . Yii::t("app", "Iron", [], $lang) . "';";
        echo "var lang_Silver='" . Yii::t("app", "Silver", [], $lang) . "';";
        echo "var lang_Gold='" . Yii::t("app", "Gold", [], $lang) . "';";
        echo "var lang_Dimond='" . Yii::t("app", "Dimond", [], $lang) . "';";
        echo "var lang_msgtip='" . Yii::t("app", "The yield on a diamond is 50 times earnings", [], $lang) . "';";
        echo "var lang_msgntip='" . Yii::t("app", "Unfortunately, you have not earned", [], $lang) . "';";
        echo "var lang_notpart='" . Yii::t("app", "It is a pity that you did not participate in this game", [], $lang) . "';";
        echo "var lang_lsgamenotguess='" . Yii::t("app", "No one guessed the last game", [], $lang) . "';";
        echo "var lang_Awarded='" . Yii::t("app", "Awarded", [], $lang) . "';";
        echo "var lang_inthedraw='" . Yii::t("app", "In the draw", [], $lang) . "';";
        echo "var lang_tobeawarded='" . Yii::t("app", "To be awarded", [], $lang) . "';";
        echo "var lang_roundboard='" . Yii::t("app", "Round board", [], $lang) . "';";
        echo "var lang_startblock='" . Yii::t("app", "Start block", [], $lang) . "';";
        echo "var lang_lockblock='" . Yii::t("app", "Locking Block", [], $lang) . "';";
        echo "var lang_lotteryblock='" . Yii::t("app", "Lottery Block", [], $lang) . "';";
        echo "var lang_time='" . Yii::t("app", "Time", [], $lang) . "';";
        echo "var lang_result='" . Yii::t("app", "Result", [], $lang) . "';";
        echo "var lang_lotteryhash='" . Yii::t("app", "Lottery HASH", [], $lang) . "';";
        echo "var lang_networknotgood='" . Yii::t("app", "The network is not good. Please try again later", [], $lang) . "';";
        echo "var lang_betfail='" . Yii::t("app", "The betting failed and the Bureau was locked in", [], $lang) . "';";
        echo "var lang_errquota='" . Yii::t("app", "Error in input quota", [], $lang) . "';";
        echo "var lang_betsuc='" . Yii::t("app", "Invest successfully", [], $lang) . "';";
        echo "var lang_repsuc='" . Yii::t("app", "Replication success", [], $lang) . "';";
        echo "var lang_betfail2='" . Yii::t("app", "Bet Fail", [], $lang) . "';";
        echo "var lang_wechatid='" . Yii::t("app", "Customer Service WeChat ID", [], $lang) . "';";
        echo "var lang='" . $lang . "';";

        ?>
    </script>
    <?php $this->head() ?>
</head>

<body>
    <div id="guess" class="bg" style="height: 100%;">
        <audio loop="loop" style="display: none;" ref="music"></audio>
        <div style="display: ; " class="quiz-pop" v-show="isShowLoadingDiv">
            <div style="position: absolute;top: 0;left: 0; width: 100%;height: 100%; background-color: #f5f5f5;opacity:0.5;z-index: 1000;"></div>
            <div style="position: absolute;top: 50%; left: 50%; width: 32px; height: 32px; margin-top: -16px; margin-left: -16px;  z-index: 1001;text-align:center;"><img src="/img/gxc/gemquiz/loading.gif" /></div>
        </div>

        <div class="header-notice">
            <div class="header-own-list-miner"></div>

            <div class="header-own-list-wechat" style="display: none;">
                <a href='/luckygxcminer/gxc/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'></a>
            </div>
            <div class="header-own-list-telegram" style="display: none;">
                <a href='/luckygxcminer/gxc/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'></a>
            </div>
            <div class="header-own-list-phone" style="display: none;">
                <a href='/luckygxcminer/gxc/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'>
                    400-234526
                </a>
            </div>
            <div class="header-own-list-lang">
                <a @click="isShowChooseLang=!isShowChooseLang" class="header-own-list-lang-cn" v-text="(lang=='en')?'English':'中文'">
                    中文
                </a>
                <a class="header-own-list-lang-en" v-show="isShowChooseLang" @click="changelang" v-text="(lang=='en')?'中文':'English'">
                </a>
            </div>
            <div class="header-own-list-user" style="display: none;">
                <a href='/luckygxcminer/gxc/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'>
                    <?php echo Yii::t("app", "Personal Center", [], $lang) ?>
                </a>
            </div>
            <div class="header-own-list-bonus" style="display: none;">
                <a href='/luckygxcminer/gxc/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'>
                    <?php echo Yii::t("app", "Dividend", [], $lang) ?>
                </a>
            </div>
            <div class="header-own-list-invitation" style="display: none;">
                <a href='/luckygxcminer/gxc/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'>
                    <?php echo Yii::t("app", "My Invitation", [], $lang) ?>
                </a>
            </div>
            <div class="header-own-list-hone" style="display: none;">
                <a href='/luckygxcminer/gxc/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'>
                    <?php echo Yii::t("app", "Home", [], $lang) ?>
                </a>
            </div>

            <!-- <li  @click="dividendsShow=true">分红</li> -->
            <li class="header-own-list-contact" @click="showContact" style="display: none;">
                <?php echo Yii::t("app", "Contact Us", [], $lang) ?>
            </li>
            <div class="header-account" @click="ShowOwnList">
                <span v-show="!isLogin" v-text="'登录'"></span>
                <span v-show="isLogin" v-text="identity.name"></span>
            </div>
        </div>
        <!--尺寸：1080x1781; 用js等比例缩小以适配各屏幕-->
        <div class="quiz" style="display: none;" v-show="isShowMain">
            <div class="header-pool">
                <p>
                    <?php echo Yii::t("app", "Amount of prize pool", [], $lang) ?> <span class="header-pool-num" v-text="getPool">0</span>
                    <?php echo \app\modules\luckygxcminer\models\CrystalAsset::SUPPORT_CRYPTO; ?>
                </p>
                <img class="header-rank" style="display: none;" :class="(isHaveActiveAct)?'active':''" src="/img/jewel/gemquiz/prize.png?v=2" v-on:click="isShowActListPop=true;" style="display: <?php echo $openrank ? '' : 'none'; ?>">
            </div>

            <div class="gamebox">
                <!-- 开矿倒数时间 -->
                <div class="gameview">
                    <div class="cutstone">
                        <p class="countDown" v-show="isShowCountDown">
                            <?php echo Yii::t("app", "Allow input", [], $lang) ?> <em v-text="countDownBlock">-</em>
                            <?php echo Yii::t("app", "left from the lottery block", [], $lang) ?>
                        </p>
                        <p class="waitCut" v-show="isShowLockCountDown">
                            <?php echo Yii::t("app", "Lock in", [], $lang) ?> <span>.</span><span>.</span><span>.</span>
                        </p>
                        <p class="waitCut" style="display: none;" v-show="isShowWaitCut">
                            <?php echo Yii::t("app", "Locked, waiting for ore mining", [], $lang) ?> <span>.</span><span>.</span><span>.</span></p>
                        <p class="waitCut" style="display: none;" v-show="isShowWaitBegin">
                            <?php echo Yii::t("app", "Waiting for the next game to begin", [], $lang) ?> <span>.</span><span>.</span><span>.</span></p>
                    </div>
                    <div class="blockinfo">
                        <p>
                            <?php echo Yii::t("app", "Current Block", [], $lang) ?>：<span v-html="curBlockNum"></span></p>
                        <p>
                            <?php echo Yii::t("app", "Locking Block", [], $lang) ?>：<span v-html="realLockBlockNum"></span></p>
                        <p>
                            <?php echo Yii::t("app", "Lottery Block", [], $lang) ?>：<span v-html="openBlockNum"></span></p>
                    </div>
                    <div>
                        <i class="i-kuanggong" style="display: none;" id="i-kuanggong"></i>
                        <canvas id="canvas" width='220' height='264'></canvas>
                    </div>
                    <p class="account-rule-box" @click="showHelpHint">
                        <i class="rule-icon"></i>
                    </p>
                    <p class="sound-box">
                        <i class="sound-open-icon" @click="changeSound" v-show="isOpenSound"></i>
                        <i class="sound-close-icon" @click="changeSound" v-show="!isOpenSound"></i>
                    </p>
                    <a class="ticket-icon" href='/luckygxcminer/gxc/coupon<?php
                                                                            echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : ""
                                                                            ?>' style="display: none;"></a>
                    <div class="notice-box">
                        <i class="notice-icon" @click="showNoticePop"></i>
                        <i class="reddot" v-show="isShowNoticeRedDot"></i>
                    </div>
                    <img class="header-share" src="/img/lucky/gemquiz/share.png?v=2" v-on:click="showSharePop" style="display: ;">
                </div>
                <!--                <ul class="gamelist"></ul>-->
                <div class="jewelsum">
                    <p>
                        <?php echo Yii::t("app", "The total bet of this round", [], $lang) ?>：</p>
                    <ul class="wbox">
                        <li class="redjewel"><i class="i-jewel i-jewel-red"></i><span v-text="(turn[1] < 1000000 ? turn[1] : turn[1].toFixed(2) + '万')"></span></li>
                        <li class="greenjewel"><i class="i-jewel i-jewel-green"></i><span v-text="(turn[2] < 1000000 ? turn[2] : turn[2].toFixed(2) + '万')"></span></li>
                        <li class="bluejewel"><i class="i-jewel i-jewel-blue"></i><span v-text="(turn[3] < 1000000 ? turn[3] : turn[3].toFixed(2) + '万')"></span></li>
                        <li class="purplejewel"><i class="i-jewel i-jewel-purple"></i><span v-text="(turn[4] < 1000000 ? turn[4] : turn[4].toFixed(2) + '万')"></span></li>
                    </ul>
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
            </div>
            <!-- 滚动消息 -->
            <div class="header-msg">
                <img src="/img/gxc/gemquiz/icon_notice.png?v=2" />
                <p v-html="textNotice" class="header-p"></p>

            </div>

            <div class="right-handler">
                <!-- 图标猜测区 -->
                <div class="handler">
                    <ul class="handler-list wbox" style="display: ;">
                        <li class="redgem" :class="{ actived: (myturn[1] !== 0), 'jewelbg-on': (typeId === 1) }" @click="chooseGems(1)">
                            <!-- icon -->
                            <a class="jewelbg"><i class="i-jewel i-jewel-red"></i></a>
                            <p>
                                <?php echo Yii::t("app", "Guess earn", [], $lang) ?><span v-text="(myturn[1] > 0 ? (myturn[1] > 10000 ? (myturn[1] / 10000 * 2).toFixed(2) + '万' : (myturn[1] * 2).toFixed(2)) : 'X2')"></span></p>
                            <div class="bet-num" v-text="myturn[1]"></div>

                            <div class="addnumbox rednumbox" style="display: none;"><i class="i-jewel i-jewel-red"></i></div>
                            <div class="addnumbox rednumbox" style="display: none;"><i class="i-jewel i-jewel-red"></i></div>
                        </li>
                        <li class="greengem" :class="{ actived: (myturn[2] !== 0), 'jewelbg-on': (typeId === 2) }" @click="chooseGems(2)">
                            <a class="jewelbg"><i class="i-jewel i-jewel-green"></i></a>
                            <p>
                                <?php echo Yii::t("app", "Guess earn", [], $lang) ?><span v-text="(myturn[2] > 0 ? (myturn[2] > 10000 ? (myturn[2] / 10000 * 3).toFixed(2) + '万' : (myturn[2] * 3).toFixed(2)) : 'X3')"></span></p>
                            <div class="bet-num" v-text="myturn[2]"></div>

                            <div class="addnumbox greennumbox" style="display: none;"><i class="i-jewel i-jewel-green"></i>
                                <div class="addnumbox greennumbox" style="display: none;"><i class="i-jewel i-jewel-green"></i>
                                </div>
                        </li>
                        <li class="bluegem" :class="{ actived: (myturn[3] !== 0), 'jewelbg-on': (typeId === 3) }" @click="chooseGems(3)">
                            <a class="jewelbg"><i class="i-jewel i-jewel-blue"></i></a>
                            <p>
                                <?php echo Yii::t("app", "Guess earn", [], $lang) ?><span v-text="(myturn[3] > 0 ? (myturn[3] > 10000 ? (myturn[3] / 10000 * 6).toFixed(2) + '万' : (myturn[3] * 6).toFixed(2)) : 'X6')"></span></p>
                            <div class="bet-num" v-text="myturn[3]"></div>

                            <div class="addnumbox bluenumbox" style="display: none;"><i class="i-jewel i-jewel-blue"></i></div>
                        </li>
                        <li class="purplegem" :class="{ actived: (myturn[4] !== 0), 'jewelbg-on': (typeId === 4) }" @click="chooseGems(4)">
                            <a class="jewelbg"><i class="i-jewel i-jewel-purple"></i></a>
                            <p>
                                <?php echo Yii::t("app", "Guess earn", [], $lang) ?><span v-text="(myturn[4] > 0 ? (myturn[4] > 10000 ? (myturn[4] / 10000 * 50).toFixed(2) + '万' : (myturn[4] * 50).toFixed(2)) : 'X50')"></span></p>
                            <div class="bet-num" v-text="myturn[4]"></div>

                            <div class="addnumbox purplenumbox" style="display: none;"><i class="i-jewel i-jewel-purple"></i>
                            </div>
                        </li>
                    </ul>
                    <ul class="cur-num wbox">
                        <li v-text="turncostArr[0]"></li>
                        <li v-text="turncostArr[1]"></li>
                        <li v-text="turncostArr[2]"></li>
                        <li v-text="turncostArr[3]"></li>
                    </ul>
                </div>

                <!-- 按钮 -->
                <div class="bet-btn-box">
                    <div class="btn-box btn-box-top">
                        <button class="btn-harf" @click="setTurnHalve"> 1/2 </button>
                        <button class="btn-reduce" @click="setTurnReduce"></button>
                        <div class="btn-num-wrap"><span v-text="turncostArr[typeId-1]">1.00</span> GXC</div>
                        <button class="btn-add" @click="setTurnAdd"></button>
                        <button class="btn-double" @click="setTurnDouble"> 2
                            <?php echo Yii::t("app", "times", [], $lang) ?> </button>
                    </div>
                    <div class="btn-box btn-box-bot">
                        <button class="btn-max" @click="setTurnMax"> MAX </button>
                        <div class="account-box">
                            <p class="account-num-txt">
                                <?php echo Yii::t("app", "Account Balance", [], $lang) ?>
                            </p>
                            <p class="account-num"><span><em v-text="(crypto < 1000000 ? (crypto) : (crypto / 10000).toFixed(2).toString() + '万 ')">-</em> &nbsp;GXC</span></p>
                        </div>
                        <button class="btn-reset" @click="setTurnReset">
                            <?php echo Yii::t("app", "Reset", [], $lang) ?> </button>
                        <button class="account-pay" @click="showPaypop" style="display: none;">
                            <?php echo Yii::t("app", "Deposit", [], $lang) ?></button>
                        <div class="payarea" style="display: none;">
                            <div>
                                <?php echo Yii::t("app", "Auto-bet", [], $lang) ?>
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
                        </div>
                        <div>
                            <button class="btn-pay" @click="gemTap(typeId, true)">
                                <?php echo Yii::t("app", "Bet", [], $lang) ?> </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 统计 -->
            <div class="right-statis">
                <div class="cale-box" style="display: ;">
                    <dl class="calc calc-pre wbox">
                        <dt>
                            <?php echo Yii::t("app", "Last Round", [], $lang) ?></dt>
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
                        <dt>
                            <?php echo Yii::t("app", "This Round", [], $lang) ?></dt>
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
            </div>
            <!-- main end -->

            <!-- 统计 -->
            <div class="contactus" style="display: none;">
                <p>
                    <?php echo Yii::t("app", "Customer Service WeChat ID", [], $lang) ?>：Lucky_miners</p>
            </div>

            <div class="re-table-box">
                <ul>
                    <li :class="isShowHistory?'on':''" @click="clickHistory">
                        <?php echo Yii::t("app", "Game History", [], $lang) ?>
                    </li>
                    <li :class="isShowUserHistory?'on':''" @click="clickUserHistory">
                        <?php echo Yii::t("app", "Record", [], $lang) ?>
                    </li>
                </ul>
                <table v-show="isShowHistory">
                    <thead>
                        <tr>
                            <th class="row-cell-x">
                                <?php echo Yii::t("app", "Match", [], $lang) ?>
                            </th>
                            <th class="row-cell-x">
                                <?php echo Yii::t("app", "Result", [], $lang) ?>
                            </th>
                            <th class="row-cell-x">
                                <?php echo Yii::t("app", "Lottery Block", [], $lang) ?>
                            </th>
                            <th class="row-cell-x">
                                <?php echo Yii::t("app", "Times", [], $lang) ?>
                            </th>
                            <th class="row-cell-x">
                                <?php echo Yii::t("app", "Verify", [], $lang) ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="value,index in history">
                            <td class="row-cell-x" v-html="value.roundid + '-' +value.turnid"></td>
                            <td class="row-cell-x" v-html="resultConfig[value.resultboxid]+'(CRC16:'+value.crc16+')'"></td>
                            <td class="row-cell-x" v-html="'<a target=_blank  href=https://block.gxb.io/?from=singlemessage&isappinstalled=1#/block/' + value.settlement_block_id + '>' + value.settlement_block_id + '</a>'"></td>
                            <td class="row-cell-x" v-html="value.resultmul"> </td>
                            <td class="row-cell-x" @click="varHistory(value)"><a>
                                    <?php echo Yii::t("app", "Verify", [], $lang) ?></a></td>
                        </tr>
                    </tbody>
                </table>

                <table style="display: none" v-show="isShowUserHistory">
                    <thead>
                        <tr>
                            <th class="row-cell">
                                <?php echo Yii::t("app", "Participation Time", [], $lang) ?>
                            </th>
                            <th class="row-cell">
                                <?php echo Yii::t("app", "Iron", [], $lang) ?>
                            </th>
                            <th class="row-cell">
                                <?php echo Yii::t("app", "Silver", [], $lang) ?>
                            </th>
                            <th class="row-cell">
                                <?php echo Yii::t("app", "Gold", [], $lang) ?>
                            </th>
                            <th class="row-cell">
                                <?php echo Yii::t("app", "Dimond", [], $lang) ?>
                            </th>
                            <th class="row-cell">
                                <?php echo Yii::t("app", "State", [], $lang) ?>
                            </th>
                            <th class="row-cell">
                                <?php echo Yii::t("app", "Reward", [], $lang) ?>
                            </th>
                            <th class="row-cell">
                                <?php echo Yii::t("app", "Verify", [], $lang) ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="value,index in userHistory">
                            <td class="row-cell" v-text="formatDateTime(parseInt(value.ctime) * 1000)"> </td>
                            <td class="row-cell" v-text="parseFloat(value.box1).toFixed(2)"></td>
                            <td class="row-cell" v-text="parseFloat(value.box2).toFixed(2)"></td>
                            <td class="row-cell" v-text="parseFloat(value.box3).toFixed(2)"></td>
                            <td class="row-cell" v-text="parseFloat(value.box4).toFixed(2)"></td>
                            <td class="row-cell" v-text="(value.status >= 2 ? lang_Awarded : (value.status == 1 ? lang_inthedraw : lang_tobeawarded))"> </td>
                            <td class="row-cell" v-text="parseFloat(value.income || 0).toFixed(2)"></td>
                            <td class="row-cell" @click="varUserHistory(value)"><a>
                                    <?php echo Yii::t("app", "Verify", [], $lang) ?></a></td>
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

        <!--自动下注弹窗-->
        <div class="quiz-pop autoinfopop" style="display:none;" v-show="showAutoInfo">
            <div class="g-popwp">
                <div class="g-pop-main-big-tit">
                    <h1>
                        <?php echo Yii::t("app", "Auto-bet Confirmation", [], $lang) ?>
                    </h1>
                    <div class="settings">
                        <p>
                            <?php echo Yii::t("app", "Auto-bet Info", [], $lang) ?>：(GXC)</p>
                        <div class="vals">
                            <div>
                                <span>
                                    <?php echo Yii::t("app", "Iron", [], $lang) ?></span>
                                <input type="number" v-model="autoturn['1']" @blur="blurOfv">
                            </div>
                            <div>
                                <span>
                                    <?php echo Yii::t("app", "Silver", [], $lang) ?></span>
                                <input type="number" v-model="autoturn['2']" @blur="blurOfv">
                            </div>
                            <div>
                                <span>
                                    <?php echo Yii::t("app", "Gold", [], $lang) ?></span>
                                <input type="number" v-model="autoturn['3']" @blur="blurOfv">
                            </div>
                            <div>
                                <span>
                                    <?php echo Yii::t("app", "Dimond", [], $lang) ?></span>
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
                                中奖后自动取消自动投入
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
        <div class="" style="display:none;" v-show="isShowHelpHint">
            <div class="g-popwp">
                <div class="g-pop-main-big-tit">
                    <h1>
                        <?php echo Yii::t("app", "Game Description", [], $lang) ?>
                    </h1>
                    <ul class="quiz-help-list">
                        <li>
                            <?php echo Yii::t("app", "description0", [], $lang) ?>
                        </li>
                        <li>
                            <?php echo Yii::t("app", "description1", [], $lang) ?>
                        </li>
                        <li>
                            <?php echo Yii::t("app", "description2", [], $lang) ?>
                        </li>
                        <li>
                            <?php echo Yii::t("app", "description3 GXChain", [], $lang) ?>
                        </li>
                        <li>
                            <?php echo Yii::t("app", "description4", [], $lang) ?>
                        </li>
                        <li>
                            <?php echo Yii::t("app", "description5", [], $lang) ?>
                        </li>
                        <li>
                            <?php echo Yii::t("app", "description5 GXChain detail", [], $lang) ?>
                        </li>
                        <li>
                            <?php echo Yii::t("app", "description5 note", [], $lang) ?>
                        </li>
                        <li>
                            <?php echo Yii::t("app", "Please contact customer service for further question", [], $lang) ?>
                        </li>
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
                        <p class="ctr">GXC
                            <?php echo Yii::t("app", "Insufficient Funds", [], $lang) ?>
                        </p>
                    </div>
                    <div class="g-popbtn">
                        <a class="btn btn-2" @click="hideRecharge">取消</a>
                        // <a class="btn btn-1" @click="showPaypop">充值</a>
                    </div>
                    <a class="g-close" @click="hideRecharge"></a>
                </div>
            </div>
        </div>

        <div class="quiz-pop" style="display:none;" v-show="isShowSharePop">
            <div class="g-popwp">
                <div class="g-pop-main g-pop-share">
                    <div>
                        <p class="ctr g-pop-share-title" style="font-size: 36px;">个人专属分享链接</p>
                    </div>


                    <div>
                        <p class="ctr" style="font-size: 24px; margin: 20px 0;">布洛克城入口：</p>
                    </div>
                    <div class="g-popbtn">
                        <a class="btn btn-1" v-bind:data-clipboard-text="'#幸运矿工# 复制这条信息，打开布洛克城，马上瓜分GXC奖池吧 ¥' + shareCode + '¥'" id="btn_copyshare" onclick="">复制告诉小伙伴</a>
                    </div>

                    <div>
                        <p class="ctr" style="font-size: 24px; margin: 20px 0;">GXC链上：</p>
                    </div>

                    <div>
                        <p class="ctr" style="font-size: 20px; margin: 20px 0px; text-align: center; padding: 0 10px;" v-html="'https://luckyminers.io/luckygxcminer/gxc/index?shared='+ shareCode"></p>
                    </div>

                    <div class="g-popbtn">
                        <a v-bind:data-clipboard-text="'https://luckyminers.io/luckygxcminer/gxc/index?shared='+ shareCode" class="btn btn-1" onclick="" id="btn_copyshare2">复制告诉小伙伴</a>
                    </div>

                    <div>
                        <p class="ctr g-pop-share-title"><?php echo Yii::t("app", "send share code com", [], $lang) ?></p>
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
                        <h1>
                            <?php echo Yii::t("app", "You Won", [], $lang) ?><span class="close-btn" @click="hideGetGemPop">×</span></h1>

                        <div class="imgbox-3"><i class="miyinpic" v-bind:style="{backgroundImage: 'url(/img/gxc/gemquiz/icon_guess' + result + '.png?v=2)'}"></i></div>
                        <h2>
                            <?php echo Yii::t("app", "Predict Earnings", [], $lang) ?>：<em v-text="floatMy"></em>GXC</h2>

                        <p style="font-size: 14px;">(
                            <?php echo Yii::t("app", "GXC will automatically be credited around 3s", [], $lang) ?>)</p>

                        <p class="timecal" style="display: none;">
                            <?php echo Yii::t("app", "Take a break", [], $lang) ?>（<em>90s</em>）</p>

                        <p class="quiz-nextgame">
                            <?php echo Yii::t("app", "The next round will start right away.", [], $lang) ?><span>.</span><span>.</span><span>.</span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 本场结果-遗憾 -->
        <div class="quiz-pop ngetGem z-1001" style="display:none;" v-show="isShowNGetGemPop">
            <div class="g-popwp">
                <div class="g-pop-main-mid g-pop-main-mid-noget ">
                    <div class="quiz-pop-result">
                        <h1>
                            <?php echo Yii::t("app", "Result of this round", [], $lang) ?><span class="close-btn" @click="hideGetGemPop">×</span></h1>

                        <div class="imgbox-4"><i class="pitypic" v-bind:style="{backgroundImage: 'url(/img/gxc/gemquiz/icon_guess' + result + '.png?v=2)'}"></i></div>
                        <h2 v-text="textTipResult">
                            <?php echo Yii::t("app", "Unfortunately, you have not earned", [], $lang) ?>
                        </h2>

                        <p class="timecal" style="display: none;">
                            <?php echo Yii::t("app", "Take a break", [], $lang) ?>（<em>90s</em>）</p>

                        <p class="quiz-nextgame">
                            <?php echo Yii::t("app", "The next round will start right away.", [], $lang) ?><span>.</span><span>.</span><span>.</span></p>
                    </div>
                </div>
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
                    <h1>
                        <?php echo Yii::t("app", "The process is completely transparent and the results are verifiable", [], $lang) ?>
                    </h1>
                    <ul class="">
                        <li v-html="lang_roundboard + '：'+curVarUserHistory['roundid']+'-'+curVarUserHistory['turnid']"></li>
                        <li v-html="lang_Iron + '：' + parseFloat(curVarUserHistory['box1']).toFixed(2)"></li>
                        <li v-html="lang_Dimond + '：' + parseFloat(curVarUserHistory['box4']).toFixed(2)"></li>
                        <li v-html="lang_Gold + '：' + parseFloat(curVarUserHistory['box3']).toFixed(2)"></li>
                        <li v-html="lang_Silver + '：' + parseFloat(curVarUserHistory['box2']).toFixed(2)"></li>
                        <li v-html="lang_startblock + '：' + curVarUserHistory['start_block_id']"></li>
                        <li v-html="lang_lockblock + '：' + curVarUserHistory['end_block_id']"></li>
                        <li v-html="lang_lotteryblock + '：' + curVarUserHistory['settlement_block_id']"></li>
                        <li><span v-html="lang_lotteryhash + '：' + curVarUserHistoryBlockHash"></span><a style="float: right; color: rgba(78, 146, 247, 1)" id="btn_copyhash" onclick="" data-clipboard-text="3123" ref="copyhash">
                                <?php echo Yii::t("app", "Click to copy", [], $lang) ?></a></li>
                        <li v-html="lang_time + '：' + formatDateTime(curVarUserHistory['ctime']*1000)"></li>
                        <li v-html="lang_result + '：' + resultConfig[curVarUserHistory['resultboxid']] + '(CRC16:'+curVarUserHistory['crc16']+')'"></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- 验证 -->
        <div class="quiz-pop z-1001" style="display: none;" v-show="isShowHValidatePop">
            <div class="g-popwp">
                <div class="g-pop-main-mid-var g-pop-main-mid-var-h">
                    <a class="cun-pop-close" @click="isShowHValidatePop=false;"></a>
                    <h1>
                        <?php echo Yii::t("app", "The process is completely transparent and the results are verifiable", [], $lang) ?>
                    </h1>
                    <ul class="">
                        <li v-html="lang_roundboard + '：'+curVarHistory['roundid']+'-'+curVarHistory['turnid']"></li>
                        <li v-html="lang_startblock + '：' + curVarHistory['start_block_id']"></li>
                        <li v-html="lang_lockblock + '：' + curVarHistory['end_block_id']"></li>
                        <li v-html="lang_lotteryblock + '：' + curVarHistory['settlement_block_id']"></li>
                        <li><span v-html="lang_lotteryhash + '：' + curVarHistoryBlockHash"></span><a style="float: right; color: rgba(78, 146, 247, 1)" id="btn_copyhash" onclick="" data-clipboard-text="3123" ref="hcopyhash">
                                <?php echo Yii::t("app", "Click to copy", [], $lang) ?></a></li>
                        <li v-html="lang_time + '：' + formatDateTime(curVarHistoryBlockTime)"></li>
                        <li v-html="lang_result + '：' + resultConfig[curVarHistory['resultboxid']] + '(CRC16:'+curVarHistory['crc16']+')'"></li>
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
        <div class="quiz-pop" style="display:none;" v-show="isShowNoticePop">
            <div class="g-popwp">
                <div class="g-pop-rank">
                    <div class="g-pop-rank-title">公告</div>
                    <a class="cun-pop-close" @click="isShowNoticePop=!isShowNoticePop"></a>
                    <div class="g-pop-rank-con g-pop-rank-list">
                        <p v-html="noticeTitle"></p>
                        <p v-html="'公告时间：'+ formatDateTime(noticeTime*1000)"></p>
                        <p v-html="noticeNotice" style="text-align: left;white-space: pre-wrap;"></p>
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
                            <dd>4.分配比例，前三名分别为总奖励额度的30%、20%、10%，四至是十名及幸运奖为5%。</dd>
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
                        <p v-html="weekStatus==0?'正在进行中':'下期活动未开始'">上期获奖名单</p><!-- <p>当前排名</p> -->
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
                        <p v-html="(weekList.length>0?'用户流水':'')"></p>
                        <table v-show="(weekList.length>0)">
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
                        <!-- <v-pagination :pagetotal="pagetotal" :current-page='pagecurrent' @pagechange="pagechange" v-show="pagetotal>0"></v-pagination> -->
                        <dl>
                            <dt>活动介绍：</dt>
                            <dd>1.幸运周日活动，每周日10点至22点。</dd>
                            <dd>2.每次投入都会获得一个唯一的ID字符串，我们将此ID进行CRC16运算得到幸运值L。</dd>
                            <dd>3.活动截止时，获取截止后开启的第一局开奖区块hash，也对此hash进行CRC16运算，得到幸运周日开奖值M。</dd>
                            <dd>4.如果玩家获得的幸运值L与M相等，则获奖。</dd>
                            <dd>奖励分配方式：每次投入N都会获得一个ID，N<10GXC的ID为一类，10GXC<=N<100GXC为二类，N=100GXC为三类，如果第三类ID刚好为中奖，则这一类的中奖ID独享所有奖励，否则，第一类ID的分享50GXC，第二类分享500GXC；</dd> </dl> </div> </div> </div> </div> <!--文字-->
                                    <div class="quiz-pop" style="display:none;" v-show="isShowPoptip">
                                        <div class="g-popwp">
                                            <div class="g-pop-main">
                                                <div class="g-pop-txt">
                                                    <p class="text_cent ctr" v-text="textPoptip"></p>
                                                </div>
                                                <div class="g-popbtn">
                                                    <a class="err-hide btn btn-1" @click="hidePoptip">
                                                        <?php echo Yii::t("app", "Sure", [], $lang) ?></a>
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
                                                    <a class="err-hide btn btn-1" @click="useVoucher">
                                                        <?php echo Yii::t("app", "Sure", [], $lang) ?></a>
                                                </div>
                                                <a class="g-close err-hide" @click="hideUseVoucherPoptip"></a>
                                            </div>
                                        </div>
                                    </div>
                    </div>

                    <script type="text/javascript" src="//js.users.51.la/19905417.js"></script>
                    <?php $this->endBody() ?>

                    <?php if (YII_DEBUG || $account == "cornivy-love" || $account == "lucky-miner987") { ?>
                    <script>
                        // 初始化
                        var vConsole = new VConsole();
                    </script>
                    <?php 
                } ?>
                    <script>
                        (function(documents, windows) {
                            var domElement = documents.documentElement,
                                resizeEvt = 'orientationchange' in window ? 'orientationchange' : 'resize',
                                setRem = function() {
                                    var clientWidth = domElement.clientWidth;
                                    if (!clientWidth)
                                        return;
                                    if (clientWidth >= 750) {
                                        domElement.style.fontSize = '100px';
                                    } else {
                                        domElement.style.fontSize = 100 * (clientWidth / 750) + 'px';
                                    }
                                };

                            if (!documents.addEventListener)
                                return;
                            setRem();
                            windows.addEventListener(resizeEvt, setRem, false);
                            documents.addEventListener('DOMContentLoaded', setRem, false);
                        })(document, window);
                    </script>
</body>

</html>
<?php $this->endPage() ?> 