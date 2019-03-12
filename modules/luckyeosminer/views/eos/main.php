<?php

use app\assets\AppAssetN;

$bundler        = AppAssetN::register($this);
$bundler->js[]  = 'js/lib/vconsole.min.js';
$bundler->css[] = 'css/eos/main.css';
//$bundler->js[]  = 'https://cdn.jsdelivr.net/npm/vue@2.5.21/dist/vue.js';
$bundler->js[]  = 'js/lib/vue.min.js';
$bundler->js[]  = 'js/lib/vue-resource.min.js';
$bundler->js[]  = 'js/eos/main.js';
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
        echo "var lang='" . $lang . "';";
        ?>
    </script>
    <?php $this->head() ?>
</head>

<body>
    <div id="guess" class="bg" style="height: 100%;">
        <div class="header-notice">
            <div class="header-own-list-miner"></div>

            <div class="header-own-list-wechat" style="display: none;">
                <a href='/luckyeosminer/eos/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'></a>
            </div>
            <div class="header-own-list-telegram" style="display: none;">
                <a href='/luckyeosminer/eos/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'></a>
            </div>
            <div class="header-own-list-phone" style="display: none;">
                <a href='/luckyeosminer/eos/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'>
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
                <a href='/luckyeosminer/eos/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'>
                    <?php echo Yii::t("app", "Personal Center", [], $lang) ?>
                </a>
            </div>
            <div class="header-own-list-bonus" style="display: none;">
                <a href='/luckyeosminer/eos/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'>
                    <?php echo Yii::t("app", "Dividend", [], $lang) ?>
                </a>
            </div>
            <div class="header-own-list-invitation" style="display: none;">
                <a href='/luckyeosminer/eos/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'>
                    <?php echo Yii::t("app", "My Invitation", [], $lang) ?>
                </a>
            </div>
            <div class="header-own-list-hone" style="display: none;">
                <a href='/luckyeosminer/eos/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'>
                    <?php echo Yii::t("app", "Home", [], $lang) ?>
                </a>
            </div>

            <!-- <li  @click="dividendsShow=true">分红</li> -->
            <li class="header-own-list-contact" @click="showContact" style="display: none;">
                <?php echo Yii::t("app", "Contact Us", [], $lang) ?>
            </li>
            <img class="header-share" src="/img/eos/gemquiz/share.png?v=2" v-on:click="showSharePop" style="display: none;">
            <img class="header-rank" src="/img/lucky/gemquiz/prize.png?v=2" v-on:click="showRankPop" style="display: <?php echo $openrank ? '' : 'none'; ?>">
        </div>
        <!--尺寸：1080x1781; 用js等比例缩小以适配各屏幕-->
        <div class="quiz" style="display: none;" v-show="isShowMain">
            <div class="header-pool">
                <p>
                    <?php echo Yii::t("app", "Amount of prize pool", [], $lang) ?> <span class="header-pool-num" v-text="getPool">0</span> EOS</p>
            </div>

            <div class="gamebox">
                <!-- 开矿倒数时间 -->
                <div class="gameview">
                    <div class="cutstone">
                        <p class="countDown" v-show="isShowCountDown">
                            <?php echo Yii::t("app", "Start betting", [], $lang) ?> <em v-text="countDownBlock">-</em>
                            <?php echo Yii::t("app", "left from the lottery block", [], $lang) ?>
                        </p>
                        <p class="waitCut" style="display: none;" v-show="isShowWaitCut">
                            <?php echo Yii::t("app", "Waiting for mining", [], $lang) ?> <span>.</span><span>.</span><span>.</span></p>
                    </div>
                    <div class="blockinfo">
                        <p>
                            <?php echo Yii::t("app", "Current Block", [], $lang) ?>：<span v-html="curBlockNum"></span></p>
                        <p>
                            <?php echo Yii::t("app", "Locking Block", [], $lang) ?>：<span v-html="lockBlockNum"></span></p>
                        <p>
                            <?php echo Yii::t("app", "Lottery Block", [], $lang) ?>：<span v-html="openBlockNum"></span></p>
                    </div>
                    <div>
                        <i class="i-kuanggong" style="display: ;" id="i-kuanggong"></i>
                    </div>
                    <p class="account-rule-box" @click="showHelpHint">
                        <i class="rule-icon"></i>
                    </p>
                    <p class="sound-box">
                        <i class="sound-open-icon" @click="changeSound" v-show="isOpenSound"></i>
                        <i class="sound-close-icon" @click="changeSound" v-show="!isOpenSound"></i>
                    </p>
                    <a class="ticket-icon" href='/luckyeosminer/eos/coupon<?php
                                                                            echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : ""
                                                                            ?>' style="display: none;"></a>
                    <div class="notice-box">
                        <i class="notice-icon" @click="showNoticePop"></i>
                        <i class="reddot" v-show="isShowNoticeRedDot"></i>
                    </div>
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
                <img src="/img/eos/gemquiz/icon_notice.png?v=2" />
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
                        <div class="btn-num-wrap"><span v-text="turncostArr[typeId-1]">1.00</span> EOS</div>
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
                            <p class="account-num"><span><em v-text="(crypto < 1000000 ? (crypto) : (crypto / 10000).toFixed(2).toString() + '万 ')">-</em> &nbsp;EOS</span></p>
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
                                        <p>下局投入 铁矿:{{autoturn['1']}}，银矿:{{autoturn['2']}}，金矿:{{autoturn['3']}}，钻石:{{autoturn['4']}}&nbsp;(单位:EOS)</p>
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
                            <td class="row-cell-x" v-html="'<a target=_blank  href=https://eospark.com/block/' + value.settlement_block_id + '>' + value.settlement_block_id + '</a>'"></td>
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
                            <td class="row-cell" v-text="parseFloat(value.income).toFixed(2)"></td>
                            <td class="row-cell" @click="varUserHistory(value)"><a>
                                    <?php echo Yii::t("app", "Verify", [], $lang) ?></a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script type="text/javascript" src="//js.users.51.la/19905417.js"></script>
    <?php $this->endBody() ?>

    <?php if (YII_DEBUG) { ?>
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