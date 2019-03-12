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
    <div id="guess" class="bg" style="">
        <div class="header-notice">
            <!-- <div class="header-own-list-miner"></div> -->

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
            <li class="header-own-list-contact" style="display: none;">
                <?php echo Yii::t("app", "Contact Us", [], $lang) ?>
            </li>
        </div>

        <div class="quiz" style="display: ;">
            <!-- 奖池面板 -->
            <div class="poolPanel">

            </div>

            <!-- 入口面板 -->
            <div class="entryPanel">

            </div>

            <!-- 特色面板 -->
            <div class="featuresPanel">
                <ul>
                    <li><i class="icon-fea-1"></i>
                        <p>即开即中</p>
                    </li>
                    <li><i class="icon-fea-2"></i>
                        <p>公平公正</p>
                    </li>
                    <li><i class="icon-fea-3"></i>
                        <p>公开透明</p>
                    </li>
                    <li><i class="icon-fea-4"></i>
                        <p>奖池为玩家所有</p>
                    </li>
                    <li><i class="icon-fea-5"></i>
                        <p>定期大返奖</p>
                    </li>
                </ul>
            </div>

            <!-- 规则面板 -->
            <div class="rulePanel">

            </div>

            <div style="clear:both"></div>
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