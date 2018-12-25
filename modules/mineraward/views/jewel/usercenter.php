<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler        = AppAssetN::register($this);
$bundler->css[] = 'css/kcv3/public.css';
$bundler->js[]  = 'js/lib/zepto1.2.0.min.js';
if ($agent          = "blockcity") {
    $bundler->js[] = "//unpkg.com/blockcity-js-sdk/dist/blockcity-js-sdk.min.js";
}
// $bundler->js[]  = 'js/common/bdhm.js';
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
        <style>
            /*个人中心*/
            html,body{ height:100%;}
            .quiz{ width:750px; height:100%; background-image: url(/img/kcv3/usercenter/bg.png); overflow-y:auto; display: block; background-size:100%;}
            .quiz-center{ background-color: #e4eaeb; }
            .quiz-center-avatar{ width: 628px; height: 334px; margin-left: 61px; margin-top: 50px;background-color: #fff;border-radius: 10px;box-shadow: 4px 6px 10px #b0b5b6; }
            .quiz-avatar-box{width: 100%;height: 100%;}
            .quiz-avatar-box .quiz-avatar{width: 137px;height: 137px;padding-top: 68px;margin: 0 auto;}
            .quiz-name{text-align: center;height: 100px;margin-top: 20px;font-size: 30px;color: #000;}
            .quiz-per-box{margin: 66px 20px 0;width: 708px;height: 336px;background-color: #fff;box-shadow: 4px 6px 10px #b0b5b6;border-radius: 10px;}
            .quiz-per-ul{padding: 0 20px;width: calc(100% - 40px);height: 100%;}
            .quiz-per-ul li{width: 100%;height: 110px;border-bottom: 1px solid #9aa2a9;}
            .quiz-per-ul li span{position: relative;top: -20px;left: 80px;font-size: 36px;}
            .quiz-img-icon{position: relative;left: 10px;top: 30px;height: 50px;width: 50px;}
            .quiz-per-ul li:nth-child(3){ border-bottom: none; }
            .quiz-arrow {display: inline-block;float: right;background-image: url(/img/kcv3/usercenter/per_jt.png);margin-right: 20px;margin-top: -5px;background-size:100%;height: 30px;width: 30px;}
        </style>
        <?php $this->head() ?>
    </head>
    <body>
        <!--尺寸：1080x1781; 用js等比例缩小以适配各屏幕-->
        <div class="quiz quiz-center" id='per-center' style="display: none">
            <div class="quiz-center-avatar">
                <div class="quiz-avatar-box">
                    <img class="quiz-avatar" src="/img/kcv3/usercenter/per_avatar.png" />
                    <p class="quiz-name">用户名</p>
                </div>
            </div>

            <div class="quiz-per-box">
                <ul class="quiz-per-ul">
                    <li>
                        <a >
                            <img class="quiz-img-icon" src="/img/kcv3/usercenter/per_water.png" />
                            <span>我的流水</span>
                            <i class="quiz-arrow"></i>
                        </a>
                    </li>
                    <li>
                        <a >
                            <img class="quiz-img-icon" src="/img/kcv3/usercenter/per_account.png" />
                            <span>账户余额</span>
                            <i class="quiz-arrow"></i>
                        </a>
                    </li>
                    <li>
                        <a >
                            <img class="quiz-img-icon" src="/img/kcv3/usercenter/per_invite.png" />
                            <span>我的邀请</span>
                            <i class="quiz-arrow"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <?php $this->endBody() ?>
        <script>
            (function () {
                var zoom = $(window).width() / 750,
                        winH = $(window).height();
                /*缩放*/
                $('div.quiz,div.g-popwp').css({
                    "-webkit-transform-origin": "top left",
                    "-webkit-transform": "scale(" + zoom + ")",
                    "height": winH / zoom
                });
                $('#per-center').show();
            })();
        </script>
    </body>
</html>
<?php $this->endPage() ?> 