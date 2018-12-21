<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->css[] = 'css/gamecenter/gamecenter.css';
$bundler->js[] = 'js/lib/jquery-1.8.3.min.js';
$bundler->js[] = 'js/jimu/jimu.js';
?>
<?php $this->beginPage() ?>
<!DOCTYPE HTML>
<html>
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <meta name="format-detection" content="telephone=no, address=no, email=no" /> 
        <meta name="x5-orientation" content="portrait" />
        <meta name="x5-fullscreen" content="true" />
        <meta name="screen-orientation" content="portrait" />
        <meta name="full-screen" content="yes" />
        <meta name="description" content="" />
        <meta name="keywords" content="" />
        <script src="https://a.alipayobjects.com/g/h5-lib/alipayjsapi/3.0.5/alipayjsapi.inc.min.js"></script>
        <script>
            (function() {
                function ready(callback) {
                    // 如果jsbridge已经注入则直接调用
                    if (window.AlipayJSBridge) {
                        callback && callback();
                    } else {
                        // 如果没有注入则监听注入的事件
                        document.addEventListener('AlipayJSBridgeReady', callback, false);
                    }
                }
                ready(function() {
                    //隐藏右上角按钮
                    AlipayJSBridge.call('hideOptionMenu');
                    AlipayJSBridge.call("setTitleColor", {
                        color: 3975678,
                    });
                });
            })();
        </script>
        <title>Jimu机器人</title>
        <?php $this->head() ?>
    </head>
    <body ontouchstart="">
        <div class="pop" style="display: ;"  >
            <div class="popwp">
                <div class="pop-tit">
                    <h1>金币任务</h1>
                </div>
                <div class="pop-info pop-gift">
                    <div class="pop-info-tit">
                        <h2>已经获得<em>500金币</em></h2>
                        <p>在微博中搜索 <em>Jimu机器人</em> 关注后获取邀请码，填入下方领取金币</p>
                    </div>
                    <div class="pop-wb-inp">
                        <input type="text" value="" id="input_wbcode"/>
                    </div>
                    <div class="pop-btn">
                        <a class="btn" id="a_getwbgold">领取金币</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="pop" style="display: none;" id="div_poperror">
            <!-- 网络不稳定 -->
            <div class="pop-normal">
                <div class="pop-text flex flex-v flex-pack-center">
                    <h3 id="p_errortitles">网络不稳定</h3>
                    <p id="p_errorcons">休息一下，过会儿来试</p>
                </div>
                <div class="pop-btns">
                    <a href="javascript:void(0);" class="btn a_closepoperr">知道了</a>
                </div>
                <a href="javascript:void(0);" class="pop-close a_closepoperr">关闭</a>
            </div>
        </div>

        <div class="anicoins" id="div_getgoldani" style="display: none;">
            <i class="i-ani-coins"></i>
            <em class="ani-num" id="em_getgoldaninum">+500</em>
        </div>
    </div>

    <?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?> 