<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler        = AppAssetN::register($this);
$bundler->css[] = 'css/kcv3/public.css';
$bundler->js[]  = 'js/lib/vconsole.min.js';
$bundler->js[]  = 'js/lib/zepto1.2.0.min.js';
$bundler->js[]  = 'js/lib/vconsole.min.js';
$bundler->js[]  = "//unpkg.com/blockcity-js-sdk/dist/blockcity-js-sdk.min.js";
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
        <?php $this->head() ?>
        <style>
            /*个人中心*/
            html,body{ height:100%;}
            .quiz{ width:750px; height:100%; overflow-y:auto; display: block; background-size:100%;}
            .quiz-pop{ position:absolute; left:0; top:0; right:0; bottom:0; z-index:1002;}
            .quiz-center{ background-color: #e4eaeb; }
            .quiz-center-avatar{ width: 628px; height: 334px; margin-left: 61px; margin-top: 50px;background-color: #fff;border-radius: 10px;box-shadow: 4px 6px 10px #b0b5b6; }
            .quiz-avatar-box{width: 100%;height: 100%;}
            .quiz-avatar-box .quiz-avatar{width: 137px;height: 137px;padding-top: 68px;margin: 0 auto;}
            .quiz-name{text-align: center;height: 100px;margin-top: 20px;font-size: 30px;color: #000;}
            .quiz-per-box{margin: 66px 20px 0;width: 708px;height: 448px;background-color: #fff;box-shadow: 4px 6px 10px #b0b5b6;border-radius: 10px;}
            .quiz-per-ul{padding: 0 20px;width: calc(100% - 40px);height: 100%;}
            .quiz-per-ul li{width: 100%;height: 110px;border-bottom: 1px solid #9aa2a9;}
            .quiz-per-ul li span{position: relative;top: -20px;left: 80px;font-size: 36px;}
            .quiz-img-icon{position: relative;left: 10px;top: 30px;height: 50px;width: 50px;}
            .quiz-per-ul li:nth-child(4){ border-bottom: none; }
            .quiz-arrow {display: inline-block;float: right;background-image: url(/img/kcv3/usercenter/per_jt.png);margin-right: 20px;margin-top: -5px;background-size:100%;height: 30px;width: 30px;}
        </style>
    </head>
    <body>
        <!--尺寸：1080x1781; 用js等比例缩小以适配各屏幕-->
        <div class="quiz quiz-center" id='per-center' style="display: none">
            <div class="quiz-center-avatar">
                <div class="quiz-avatar-box">
                    <img class="quiz-avatar" id="avator" src="/img/kcv3/usercenter/per_avatar.png" />
                    <p class="quiz-name" id="nickname">用户名</p>
                </div>
            </div>

            <div class="quiz-per-box">
                <ul class="quiz-per-ul">
                    <li id="btn_openmyhistory">
                        <a >
                            <img class="quiz-img-icon" src="/img/kcv3/usercenter/per_water.png" />
                            <span>我的流水</span>
                            <i class="quiz-arrow"></i>
                        </a>
                    </li>
                    <li id="btn_openmy">
                        <a >
                            <img class="quiz-img-icon" src="/img/kcv3/usercenter/per_account.png" />
                            <span>账户余额</span>
                            <i class="quiz-arrow"></i>
                        </a>
                    </li>
                    <li id="btn_openshare_content">
                        <a >
                            <img class="quiz-img-icon" src="/img/kcv3/usercenter/per_invite.png" />
                            <span>我的邀请</span>
                            <i class="quiz-arrow"></i>
                        </a>
                    </li>
                    <li id="btn_openwithdrawpop">
                        <a >
                            <img class="quiz-img-icon" src="/img/kcv3/usercenter/per_withdraw.png" />
                            <span>提现</span>
                            <i class="quiz-arrow"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- 提现 -->
        <div class="g-popwp quiz-pay-page" style="display:none;" id="pop_withdraw">
            <div class="pay-pop-box">
                <div class="pay-title">
                    <p>提现</p>
                    <i id="btn_closewithdrawpop"> X </i>
                </div>
                <!-- 选项 -->
                <div class="pay-type-box">
                    <p class="pay-name">提现类型</p>
                    <p class="pay-select">GXC</p>
                </div>
                <!-- 数 -->
                <div class="pay-num-box">
                    <div class="num-box num-pay"><input type="number" placeholder="请输入您要提现的GXC数量"  style="text-indent:10px;" id="input_withdrawnumber" /></div>
                </div>
                <!-- 按钮 -->
                <button class="pay-btn" id="btn_withdraw">立即提现</button>
            </div>
        </div>

        <!--文字-->
        <div id="quiz-pop" class="quiz-pop" style="display:none;">
            <div class="g-popwp">
                <div class="g-pop-main">
                    <div class="g-pop-txt">
                        <p class="text_cent ctr"></p>
                    </div>
                    <div class="g-popbtn g-margin-30">
                        <a class="err-hide btn btn-1">确定</a>
                    </div>
                    <a class="g-close err-hide"></a>
                </div>
            </div>
        </div>
        <?php $this->endBody() ?>
        <script>
            /*配置信息*/
            var gamename = 'mineraward';
            var popid = $('#quiz-pop');
            var config = {
                getWithdraw: "/" + gamename + "/jewel/withdraw", //提现
                getUserInfo: "/" + gamename + "/jewel/get-userinfo", //提现
            };
            var vConsole = new VConsole();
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
                $.ajax({
                    url: config.getUserInfo,
                    type: "get",
                    dataType: "json",
                    data: {},
                    success: function (ret) {
                        var data = ret.data;
                        switch (ret.r) {
                            case 0:
                                var nickname = data.nickname, avator = data.headimg;
                                $('#nickname').text(nickname);
                                avator && $('#avator').attr("src", avator);
                                break;
                            default:
                                break;
                        }
                    },
                    error: function (err) {
                        console.log(err);
                    }
                });
            })();
            $('#btn_openwithdrawpop').on('click', function () {
                $('#pop_withdraw').show();
            });

            $('#btn_withdraw').on('click', function () {
                withdraw();
            });

            $('#btn_closewithdrawpop').on('click', function () {
                $('#pop_withdraw').hide();
            });

            /*错误提示框隐藏并且重新刷新数据*/
            $('a.err-hide').on('click', function () {
                popid.hide();
            });

            /*错误提示框*/
            var popTip = function (msg) {
                popid.find('p.text_cent').html(msg);
                popid.show();
            };

            function withdraw() {
                var value = $('#input_withdrawnumber').val()
                if (value > 0) {
                    //提现
                    $.ajax({
                        url: config.getWithdraw,
                        type: "get",
                        dataType: "json",
                        data: {
                            crypto: value
                        },
                        success: function (ret) {
                            var data = ret.data;
                            switch (ret.r) {
                                case 0:
                                    popTip('提现' + value + 'GXC成功');
                                    $('#pop_withdraw').hide();
                                    break;
                                default:
                                    popTip(ret.rd)
                            }
                        },
                        error: function (err) {
                            popTip(err);
                        }
                    });
                }
            }
        </script>       
        <script>
            // 初始化
            var vConsole = new VConsole();
        </script>
    </body>
</html>
<?php $this->endPage() ?> 