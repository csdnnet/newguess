<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler        = AppAssetN::register($this);
$bundler->css[] = 'css/kcv3/public.css';
$bundler->js[]  = 'js/lib/vconsole.min.js';
$bundler->js[]  = 'js/lib/zepto1.2.0.min.js';
$bundler->js[]  = 'js/lib/vconsole.min.js';
$bundler->js[]  = "//unpkg.com/blockcity-js-sdk/dist/blockcity-js-sdk.min.js";
$bundler->js[]  = 'js/kcv3/usercenter.js';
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
            html,body{ height:100%; padding: 0; margin: 0; }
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

            .record-list li{ position:relative;}
            .record-list li::after{ position:absolute; left:0; right:0; bottom:0; height:1px; content:""; background-color:#e7e7e7; -webkit-transform:scaleY(.5); -webkit-transform-origin:center bottom;}
            .arrowlink{ position:relative; display:block; padding:20px; font-size:32px; color:#888;}
            .arrowlink h3{ font-size:28px; color:#333;}

            .wbox li { margin: 0px 6px; font-size: 30px; }

            /* 纪录 */
            .g-popwp{ display: block; width:750px; height:100%; }
            .re-table-box table{ width: 100%; border-collapse: collapse; }
            /* 每行 */
            .row-cell{ width: 13%; text-align: center; font-size: 30px; font-weight: 100; }
            .row-cell:nth-child(6){ width: 22%; }
            /* thead */
            .re-thead{ width: 100%; height: 75px; background-color: rgba(28, 28, 214, 0.7); }
            .re-thead tr th{ height: 70px; color: #fff; border-right: 1px solid #fff; padding: 0; }
            /* tbody */
            .re-table-num{ height: calc(100% - 75px); overflow: hidden; overflow-y:auto; }
            .re-tbody tr td{ font-size: 28px; height: 70px; color: #5e5e5e; border-bottom: 1px solid #ddd;} 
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
                            <span>游戏历史</span>
                            <i class="quiz-arrow"></i>
                        </a>
                    </li>
                    <li id="btn_openmy">
                        <a >
                            <img class="quiz-img-icon" src="/img/kcv3/usercenter/per_account.png" />
                            <span>账户详情</span>
                            <i class="quiz-arrow"></i>
                        </a>
                    </li>
                    <li id="btn_openshare">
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

        <div class="g-popwp" style="display: ;">
            <!-- 表头 固定表头 -->
            <div class="re-table-box">
                <table class="re-thead">
                    <thead>
                        <tr>
                            <th class="row-cell">铁矿</th>
                            <th class="row-cell">银矿</th>
                            <th class="row-cell">金矿</th>
                            <th class="row-cell">钻石</th>
                            <th class="row-cell">状态</th>
                            <th class="row-cell">参与时间</th>
                            <th class="row-cell">奖励</th>
                        </tr>
                    </thead>
                </table>
            </div>
            
            <!-- 表身 -->
            <div  class="re-table-box re-table-num">
                <table>
                    <tbody class="re-tbody">
                        <tr>
                            <td class="row-cell">111</td>
                            <td class="row-cell">2222</td>
                            <td class="row-cell">333</td>
                            <td class="row-cell">444</td>
                            <td class="row-cell">555</td>
                            <td class="row-cell">666</td>
                            <td class="row-cell">777</td>
                        </tr>

                        <tr>
                            <td class="row-cell">111</td>
                            <td class="row-cell">2222</td>
                            <td class="row-cell">333</td>
                            <td class="row-cell">444</td>
                            <td class="row-cell">555</td>
                            <td class="row-cell">666</td>
                            <td class="row-cell">777</td>
                        </tr>
                        <tr>
                            <td class="row-cell">111</td>
                            <td class="row-cell">2222</td>
                            <td class="row-cell">333</td>
                            <td class="row-cell">444</td>
                            <td class="row-cell">555</td>
                            <td class="row-cell">666</td>
                            <td class="row-cell">777</td>
                        </tr>
                        <tr>
                            <td class="row-cell">111</td>
                            <td class="row-cell">2222</td>
                            <td class="row-cell">333</td>
                            <td class="row-cell">444</td>
                            <td class="row-cell">555</td>
                            <td class="row-cell">666</td>
                            <td class="row-cell">777</td>
                        </tr>
                        <tr>
                            <td class="row-cell">111</td>
                            <td class="row-cell">2222</td>
                            <td class="row-cell">333</td>
                            <td class="row-cell">444</td>
                            <td class="row-cell">555</td>
                            <td class="row-cell">666</td>
                            <td class="row-cell">777</td>
                        </tr>
                        <tr>
                            <td class="row-cell">111</td>
                            <td class="row-cell">2222</td>
                            <td class="row-cell">333</td>
                            <td class="row-cell">444</td>
                            <td class="row-cell">555</td>
                            <td class="row-cell">666</td>
                            <td class="row-cell">777</td>
                        </tr>
                        <tr>
                            <td class="row-cell">111</td>
                            <td class="row-cell">2222</td>
                            <td class="row-cell">333</td>
                            <td class="row-cell">444</td>
                            <td class="row-cell">555</td>
                            <td class="row-cell">666</td>
                            <td class="row-cell">777</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <?php $this->endBody() ?>     
        <script>
            // 初始化
            var vConsole = new VConsole();
        </script>
    </body>
</html>
<?php $this->endPage() ?> 