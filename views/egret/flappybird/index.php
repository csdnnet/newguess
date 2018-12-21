<?php
/**
 * Created by PhpStorm.
 * User: 
 * Date: 2018/3/12
 * Time: 14:29
 */
use app\assets\AppAssetN;

$bundler = AppAssetN::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE HTML>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="full-screen" content="true" />
    <meta name="screen-orientation" content="portrait" />
    <meta name="x5-fullscreen" content="true" />
    <meta name="360-fullscreen" content="true" />
    <style>
        html, body {
            -ms-touch-action: none;
            background: #7dd1fc;
            padding: 0;
            border: 0;
            margin: 0;
            height: 100%;
        }
    </style>
    <script src="https://a.alipayobjects.com/g/h5-lib/alipayjsapi/3.0.5/alipayjsapi.inc.min.js"></script>
</head>

<body>
    <div style="margin: auto;width: 100%;height: 100%;" class="egret-player"
         data-entry-class="Main"
         data-orientation="portrait"
         data-scale-mode="fixedHeight"
         data-frame-rate="60"
         data-content-width="750"
         data-content-height="1334"
         data-show-paint-rect="false"
         data-multi-fingered="2"
         data-show-fps="false" data-show-log="false"
         data-show-fps-style="x:0,y:0,size:12,textColor:0xffffff,bgAlpha:0.9">
    </div>
<script>
    (function () {
        function ready(callback) {
            // 如果jsbridge已经注入则直接调用
            if (window.AlipayJSBridge) {
                callback && callback();
            } else {
                // 如果没有注入则监听注入的事件
                document.addEventListener('AlipayJSBridgeReady', callback, false);
            }
        }
        ready(function () {
            //设置透明title
            AlipayJSBridge.call('setTransparentTitle', {
                transparentTitle: 'auto'
            });
            //隐藏右上角按钮
            AlipayJSBridge.call('hideOptionMenu');
            //设置标题为空
            AlipayJSBridge.call('setTitle', {
                title: '\u200b',
            });
            document.addEventListener('back', function (e) {
                e.preventDefault();
                setTimeout(function () {
                    location.href = "https://game.mengbaofun.com/h5/guess";
                }, 10);
            }, false);
        });
    })();
    function shareFriend(os, callback) {
        AlipayJSBridge.call("startShare", {
            // 'bizType':'COMMON_CONFIG', // 业务标识，为空时将会显示默认的分享渠道列表 当前不要这个字段
            'onlySelectChannel': ["ALPCommunity", "ALPTimeLine", "ALPContact", "Weibo", "Weixin", "QQ"]
        }, function (data) {
            AlipayJSBridge.call("shareToChannel", {
                name: data.channelName,
                param: {
                    contentType: 'url',
                    title: '萌宠小飞鸡',
                    content: '刺激又好玩的闯关游戏，还有积分大礼包等你来拿！',
                    imageUrl: 'https://game.mengbaofun.com/img/gamecenter_v2/logo_xiaofeiji.png?v=1',
                    iconUrl: 'https://game.mengbaofun.com/img/gamecenter_v2/logo_xiaofeiji.png?v=1',
                    captureScreen: false,
                    url: 'https://ds.alipay.com/?scheme=alipays%3A%2F%2Fplatformapi%2Fstartapp%3FappId%3D20000067%26url%3Dhttps%253A%252F%252Fgame.mengbaofun.com%252Fegret%252Fxiaofeiji%253F__webview_options__%253D',
                    otherParams: {
                        bizType: 'COMMON_CONFIG',
                        btn2: '去看看',
                        btn2A: 'alipays://platformapi/startapp?appId=20000067&url=https%3A%2F%2Fgame.mengbaofun.com%2Fegret%2Fxiaofeiji',
                        preContent: '萌宠小飞鸡，刺激又好玩的闯关游戏，还有积分大礼包等你来拿！快来试试吧~复制此消息，打开最新版支付宝就能玩！'
                    }
                }
            }, function (result) {
                if (result.shareResult) {
                    callback && callback(result.channelName);
                }
            });
            if ((JSON.stringify(os) == '"Android"') && (data.channelName == "Weixin")) {
                //安卓吱口令分享
                callback && callback(data.channelName);
            }
        });
    }
    var loadScript = function (list, callback) {
        var loaded = 0;
        var loadNext = function () {
            loadSingleScript(list[loaded], function () {
                loaded++;
                if (loaded >= list.length) {
                    callback();
                }
                else {
                    loadNext();
                }
            })
        };
        loadNext();
    };

    var loadSingleScript = function (src, callback) {
        var s = document.createElement('script');
        s.async = false;
        s.src = src;
        s.addEventListener('load', function () {
            s.parentNode.removeChild(s);
            s.removeEventListener('load', arguments.callee, false);
            callback();
        }, false);
        document.body.appendChild(s);
    };

    var xhr = new XMLHttpRequest();
    xhr.open('GET', '/json/flappybird/manifest.json?v=' + Math.random(), true);
    xhr.addEventListener("load", function () {
        var manifest = JSON.parse(xhr.response);
        var list = manifest.initial.concat(manifest.game);
        loadScript(list, function () {
            /**
             * {
             * "renderMode":, //Engine rendering mode, "canvas" or "webgl"
             * "audioType": 0 //Use the audio type, 0: default, 2: web audio, 3: audio
             * "antialias": //Whether the anti-aliasing is enabled in WebGL mode, true: on, false: off, defaults to false
             * "calculateCanvasScaleFactor": //a function return canvas scale factor
             * }
             **/
            egret.runEgret({ renderMode: "webgl", audioType: 0, calculateCanvasScaleFactor:function(context) {
                var backingStore = context.backingStorePixelRatio ||
                    context.webkitBackingStorePixelRatio ||
                    context.mozBackingStorePixelRatio ||
                    context.msBackingStorePixelRatio ||
                    context.oBackingStorePixelRatio ||
                    context.backingStorePixelRatio || 1;
                return (window.devicePixelRatio || 1) / backingStore;
            }});
        });
    });
    xhr.send(null);
</script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>