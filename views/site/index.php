<?php

use app\assets\AppAssetN;

$bundler        = AppAssetN::register($this);
(YII_DEBUG) && $bundler->js[]  = 'js/lib/vconsole.min.js';
$bundler->css[] = 'css/main.css';
$bundler->css[] = 'css/lib/swiper-3.4.0.min.css';
//$bundler->js[]  = 'https://cdn.jsdelivr.net/npm/vue@2.5.21/dist/vue.js';
$bundler->js[]  = 'js/lib/vue.min.js';
$bundler->js[]  = 'js/lib/vue-resource.min.js';
$bundler->js[] = 'js/lib/swipe.js';
$bundler->js[]  = 'js/main.js';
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
        echo "var lang='" . $lang . "';";
        ?>
    </script>
    <?php $this->head() ?>
</head>

<body>
    <div id="guess" class="bg" style="">
        <div class="header-notice">
            <div class="header-own-list-miner"></div>

<!--            <div class="header-own-list-wechat" style="display: none;">
                <a href='/luckyeosminer/eos/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'></a>
            </div>
            <div class="header-own-list-telegram" style="display: none;">
                <a href='/luckyeosminer/eos/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'></a>
            </div>
            <div class="header-own-list-phone" style="display: none;">
                <a href='/luckyeosminer/eos/usercenter<?php echo YII_ENV_DEV && YII_DEBUG ? "?debug=1" : "" ?>'>
                    400-234526
                </a>
            </div>-->
            <div class="header-own-list-lang">
                <a @click="isShowChooseLang=!isShowChooseLang" class="header-own-list-lang-cn" v-text="(lang=='en')?'English':'中文'">
                    中文
                </a>
                <a class="header-own-list-lang-en" v-show="isShowChooseLang" @click="changelang" v-text="(lang=='en')?'中文':'English'">
                </a>
            </div>
<!--            <div class="header-own-list-user" style="display: none;">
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

             <li  @click="dividendsShow=true">分红</li> 
            <li class="header-own-list-contact" style="display: none;">
                <?php echo Yii::t("app", "Contact Us", [], $lang) ?>
            </li>-->
        </div>

        <div class="quiz" style="display: ;">
            <!-- 奖池面板 -->
            <div class="poolPanel">
                <h1><?php echo Yii::t("app", "Amount of prize pool", [], $lang) ?></h1>
                <div class="swiper-container">
                    <ul class="swiper-wrapper">
                        <!-- <li class="swiper-slide">
                            <div>
                                <p class="pool-title"><?php //echo Yii::t("app", "Block city", [], $lang) ?></p>
                                <p class="pool-num">13123123</p>
                                <p class="pool-coin">GXC</p>
                            </div>
                        </li> -->
                        <li class="swiper-slide">
                            <div>
                                <p class="pool-title">GXC链上结算</p>
                                <p class="pool-num">0</p>
                                <p class="pool-coin">GXC</p>
                            </div>
                        </li>
                        <li class="swiper-slide">
                            <div>
                                <p class="pool-title"><?php echo Yii::t("app", "LBank", [], $lang) ?></p>
                                <p class="pool-num">0</p>
                                <p class="pool-coin">USDT</p>
                            </div>
                        </li>
                        <li class="swiper-slide">
                            <div>
                                <p class="pool-title"><?php echo Yii::t("app", "EOS链上结算", [], $lang) ?></p>
                                <p class="pool-num">0</p>
                                <p class="pool-coin">EOS</p>
                            </div>
                        </li>
                    </ul>
                    <div class="swiper-pagination"></div>
                </div>
            </div>

            <!-- 入口面板 -->
            <div class="entryPanel">
                <div class="entry-box">
                    <h1><?php echo Yii::t("app", "Play the entrance", [], $lang) ?></h1>
                    <ul>
                        <!-- <li class="entry-blockcity"><?php //echo Yii::t("app", "Block city", [], $lang) ?></li> -->
                        <li class="entry-blockcity"><a href="/luckygxcminer/gxc/index" target="_blank" style="color:#fff;">GXC链上结算</a></li>
                        <li class="entry-lbank"><a href="https://www.lbank.info/games.html" target="_blank" style="color:#fff;">LBank</a></li>
                        <li class="entry-eoschain"><a href="/luckyeosminer/eos/index" target="_blank" style="color:#fff;"><?php echo Yii::t("app", "EOS Chain settlement", [], $lang) ?></a></li>

                    </ul>
                </div>
            </div>

            <!-- 特色面板 -->
            <div class="featuresPanel">
                <ul>
                    <li><i class="icon-fea-1"></i>
                        <p><?php echo Yii::t("app", "Now draw the lottery now win the lottery", [], $lang) ?></p>
                    </li>
                    <li><i class="icon-fea-2"></i>
                        <p><?php echo Yii::t("app", "justice and equity", [], $lang) ?></p>
                    </li>
                    <li><i class="icon-fea-3"></i>
                        <p><?php echo Yii::t("app", "open and transparent", [], $lang) ?></p>
                    </li>
                    <li><i class="icon-fea-4"></i>
                        <p><?php echo Yii::t("app", "The prize pool belongs to the player", [], $lang) ?></p>
                    </li>
                    <li><i class="icon-fea-5"></i>
                        <p><?php echo Yii::t("app", "Return prizes regularly", [], $lang) ?></p>
                    </li>
                </ul>
            </div>

            <!-- 规则面板 -->
            <div class="rulePanel">
                <div class="rule-box">
                    <h1>
                        <?php echo Yii::t("app", "Game Description", [], $lang) ?>
                    </h1>
                    <ul>
                        <li>
                            <?php echo Yii::t("app", "description1", [], $lang) ?>
                        </li>
                        <li>
                            <?php echo Yii::t("app", "description2", [], $lang) ?>
                        </li>
                        <li>
                            <?php echo Yii::t("app", "description3", [], $lang) ?>
                        </li>
                        <li>
                            <?php echo Yii::t("app", "description4", [], $lang) ?>
                        </li>
                        <li>
                            <?php echo Yii::t("app", "description5 main", [], $lang) ?>
                        </li>
                        <li style="padding-left: 20px;">
                            <?php echo Yii::t("app", "description5 EOS detail", [], $lang) ?>
                        </li>
                        <li>
                            <?php echo Yii::t("app", "description5 note", [], $lang) ?>
                        </li>
                    </ul>
                </div>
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

        var mySwiper = new Swiper('.swiper-container', {
            autoplay: 3000,
            pagination: {
              el: '.swiper-pagination',
            },
        })
    </script>
</body>

</html>
<?php $this->endPage() ?> 