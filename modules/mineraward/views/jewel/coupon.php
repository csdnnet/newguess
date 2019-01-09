<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler        = AppAssetN::register($this);
// $bundler->js[] = "js/lib/blockcity-js-sdk.min.js";
if (YII_DEBUG) {
    $bundler->css[] = 'css/kcv3/public.css';

    $bundler->js[] = 'js/lib/vconsole.min.js';
    // $bundler->js[] = 'https://cdn.jsdelivr.net/npm/vue@2.5.21/dist/vue.js';
    $bundler->js[] = 'js/lib/vue.min.js';
    $bundler->js[] = 'js/lib/vue-resource.min.js';


    $bundler->js[] = 'js/kcv3/coupon.js';
} else {
    $bundler->css[] = 'css/kcv3/public.min.css';

    $bundler->js[] = 'js/lib/vue.min.js';
    $bundler->js[] = 'js/lib/vue-resource.min.js';


    $bundler->js[] = 'js/kcv3/coupon.min.js';
}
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
        <title>幸运矿工</title>
        <style>
            /* 代金券 */
            html,body{ height:100%;}
            ul li{ list-style: none; }
            .p-coupon p{ width: 100%; color: #fff; text-align: center; }
            .cou-num{ height: 100%; font-size: 98px; line-height: 240px; }
            .cou-num span{ font-size: 26px; }
            
            .p-coupon{ display: block; width:750px; height:100%; }
            .cou-box{ width: 100%; height: 80%; }
            .cou-ul{ width: 100%; height: 100%; overflow: hidden; overflow-y: auto; }
            .cou-li{ margin: 26px 0 30px 34px; width: 686px; height: 240px; background: url(/img/kcv3/gemquiz/list_bg.png) no-repeat; }  
            .cou-li-box{ float: left; }
            .cou-li-l{ width: 275px; height:100%;}
            .cou-li-r{ width: 365px; height: 166px; border: 2px solid #6166f6; margin-top: 28px; }
            .cou-name{ margin-top: 37px; font-size: 30px; }
            .cou-time{ margin-top: 24px; font-size: 24px; }
            .cou-rule-box{ position: absolute; bottom: 0; padding-left: 44px; width: calc(100% - 44px); height: 266px; }
            .cou-rule-box p{ font-size: 26px; color: #777; text-align: left; line-height: 37px; }
            .cou-rule-box p:nth-child(1){ margin-top: 20px; color: #5f5f5f; }
        </style>
        <script type="text/javascript">
            <?php
            echo "var auth_url=" . (YII_DEBUG ? "'#'" : app\modules\mineraward\models\GXCApi::getAuthUrl()) .";";
            echo "var isDev=" . (YII_DEBUG ? "true;" : "false;");
            ?>
        </script>
        <?php $this->head() ?>
    </head>
    <body >
        <div id="coupon" style="height: 100%;">
            <div style="display: ; " class="quiz-pop" v-show="isShowLoadingDiv">
                <div style="position: absolute;top: 0;left: 0; width: 100%;height: 100%; background-color: #f5f5f5;opacity:0.5;z-index: 1000;"></div>
                <div style="position: absolute;top: 50%; left: 50%; width: 32px; height: 32px; margin-top: -16px; margin-left: -16px;  z-index: 1001;text-align:center;"><img src="/img/kcv3/gemquiz/loading.gif" /></div>
            </div>

            <!-- 代金券 -->
            <div class="quiz p-coupon" style="display: none;" v-show="isShowMain">
                <div class="cou-box">
                    <ul class="cou-ul">

                        <li class="cou-li">
                          <div class="cou-li-l cou-li-box">
                              <p class="cou-num">2<span>&nbsp;&nbsp;GXC</span></p>
                          </div> 
                          <div class="cou-li-r cou-li-box">
                              <p class="cou-name">无门槛代金券</p>
                              <p class="cou-time">有效期：2019-2019</p>
                          </div> 
                        </li>
                        <li class="cou-li">
                          <div class="cou-li-l cou-li-box">
                              <p class="cou-num">2<span>&nbsp;&nbsp;GXC</span></p>
                          </div> 
                          <div class="cou-li-r cou-li-box">
                              <p class="cou-name">无门槛代金券</p>
                              <p class="cou-time">有效期：2019-2019</p>
                          </div> 
                        </li>                    <li class="cou-li">
                          <div class="cou-li-l cou-li-box">
                              <p class="cou-num">2<span>&nbsp;&nbsp;GXC</span></p>
                          </div> 
                          <div class="cou-li-r cou-li-box">
                              <p class="cou-name">无门槛代金券</p>
                              <p class="cou-time">有效期：2019-2019</p>
                          </div> 
                        </li>                    <li class="cou-li">
                          <div class="cou-li-l cou-li-box">
                              <p class="cou-num">2<span>&nbsp;&nbsp;GXC</span></p>
                          </div> 
                          <div class="cou-li-r cou-li-box">
                              <p class="cou-name">无门槛代金券</p>
                              <p class="cou-time">有效期：2019-2019</p>
                          </div> 
                        </li>                    <li class="cou-li">
                          <div class="cou-li-l cou-li-box">
                              <p class="cou-num">2<span>&nbsp;&nbsp;GXC</span></p>
                          </div> 
                          <div class="cou-li-r cou-li-box">
                              <p class="cou-name">无门槛代金券</p>
                              <p class="cou-time">有效期：2019-2019</p>
                          </div> 
                        </li>
                    </ul>
                </div>
                <div class="cou-rule-box">
                    <p>使用规则：</p>
                    <p>1、每天只限用一张 </p>
                    <p>2、代金券优先默认使用，投注时提示使用代金券</p>
                    <p>3、代金券不进入奖池，相当于平台提供资金给玩</p>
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
    <script type="text/javascript" src="//js.users.51.la/19833469.js"></script>
    </body>
</html>
<?php $this->endPage() ?> 
