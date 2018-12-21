<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->css[] = 'css/flappybird/flappybird.css';
//$bundler->js[] = 'js/lib/hidpi-canvas.min.js';
$bundler->js[] = 'js/flappybird/flappybird.js';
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
                //设置alipay分享
                //名称    类型  必填  描述
                //title String  是   分享标题
                //content   String  是   分享内容
                //url   String  是   分享链接
                //image String  否   分享图片链接
                //captureScreen Boolean 否   是否截屏，默认 false
                //showToolBar   Boolean 否   是否显示分享面板第二行的工具按钮，默认 true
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
                    //设置透明title
                    AlipayJSBridge.call('setTransparentTitle', {
                        transparentTitle: 'auto'
                    });
                    //隐藏右上角按钮
                    // AlipayJSBridge.call('hideOptionMenu');
                    //设置标题为空
                    AlipayJSBridge.call('setTitle', {
                        title: '\u200b',
                    });

//            alert(window.innerWidth);
//            alert(window.innerHeight);

                    //设置右上角按钮
                    ap.setOptionButton({
                        items: [{
                                title: '分享'
                            }],
                        onClick: function(data) {
                            ap.share({
                                title: '最强萌宠PK体重',
                                content: '偷偷进来玩，这个我只告诉了你.....',
                                image: 'https://game.mengbaofun.com//img/flappybird/gamecenter/seesawicon.png',
                                url: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_base&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Fseesaw',
                                showToolBar: true,
                            }, function(result) {
                                //                回调
                            });
                        },
                        success: function(res) {
                        },
                        fail: function(res) {
                        }
                    });
                });
            })();
        </script>
        <title>小飞鸡</title>
        <?php $this->head() ?>
    </head>
    <body ontouchstart="">
        <canvas id="canvas">
        </canvas>
        <!-- <div id="restart" style="display: none;"></div> -->
        <div id="start"></div>
        <div id="rankList"></div>
        <!-- 闯关结果 -->
        <div id="resultGame" class="pop" style="display: none;">
            <div class="pop-result">
                <div class="pop-tit">
                    <h3>闯关结查</h3>
                    <span class="pop-logo"></span>
                </div>
                <div class="pop-cont flex">
                    <div class="flex-u">
                        <h4>闯关</h4>
                        <p>10</p>
                        <a href="#" class="btn btn-line" id="quitGame">退出游戏</a>
                    </div>
                    <div class="flex-u">
                        <h4>饲料碎片</h4>
                        <p>1</p>
                        <a href="#" class="btn" id="restartGame">再来一局</a>
                    </div>
                </div>
                <div class="pop-info">
                    <h4>本周排行</h4>
                    <div class="pop-rank">
                        <ol class="pop-ranklist">
                            <li>
                                <span class="i-rank i-rank-1">1</span>
                                <span class="photo"><img src="/img/flappybird/photo.jpg" alt="" /></span>
                                <span class="name">隔壁老王隔壁老王隔壁老王隔壁老王</span>
                                <span class="abs">1000</span>
                            </li>
                            <li>
                                <span class="i-rank i-rank-2">2</span>
                                <span class="photo"><img src="/img/flappybird/photo.jpg" alt="" /></span>
                                <span class="name">隔壁老王</span>
                                <span class="abs">1000</span>
                            </li> 
                            <li>
                                <span class="i-rank i-rank-3">3</span>
                                <span class="photo"><img src="/img/flappybird/photo.jpg" alt="" /></span>
                                <span class="name">隔壁老王</span>
                                <span class="abs">1000</span>
                            </li> 
                            <li>
                                <span class="i-rank">4</span>
                                <span class="photo"><img src="/img/flappybird/photo.jpg" alt="" /></span>
                                <span class="name">隔壁老王</span>
                                <span class="abs">1000</span>
                            </li> 
                            <li>
                                <span class="i-rank">5</span>
                                <span class="photo"><img src="/img/flappybird/photo.jpg" alt="" /></span>
                                <span class="name">隔壁老王</span>
                                <span class="abs">1000</span>
                            </li>
                            <li>
                                <span class="i-rank">6</span>
                                <span class="photo"><img src="/img/flappybird/photo.jpg" alt="" /></span>
                                <span class="name">隔壁老王</span>
                                <span class="abs">1000</span>
                            </li> 
                            <li>
                                <span class="i-rank">7</span>
                                <span class="photo"><img src="/img/flappybird/photo.jpg" alt="" /></span>
                                <span class="name">隔壁老王</span>
                                <span class="abs">1000</span>
                            </li> 
                            <li>
                                <span class="i-rank">8</span>
                                <span class="photo"><img src="/img/flappybird/photo.jpg" alt="" /></span>
                                <span class="name">隔壁老王</span>
                                <span class="abs">1000</span>
                            </li> 
                        </ol>
                    </div>
                </div>
                <div class="pop-myrank">
                    <ol class="pop-ranklist">
                        <li>
                            <span class="i-rank">8</span>
                            <span class="photo"><img src="/img/flappybird/photo.jpg" alt="" /></span>
                            <span class="name">隔壁老王</span>
                            <span class="abs">1000</span>
                        </li> 
                    </ol>
                </div>
            </div>
        </div>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?> 