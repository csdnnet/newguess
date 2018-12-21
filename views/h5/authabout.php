<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->js[] = 'js/lib/jquery-1.8.3.min.js';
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

        </script>
        <title>小游戏大厅</title>
        <?php $this->head() ?>
    </head>
    <body ontouchstart="">
        <?php $this->endBody() ?>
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
                        transparentTitle: 'false'
                    });
                    //隐藏右上角按钮
                    AlipayJSBridge.call('hideOptionMenu');
                    //设置标题为空
                    AlipayJSBridge.call('setTitle', {
                        title: '今日战绩榜',
                    });
                    AlipayJSBridge.call("setTitleColor", {
                        color: 3975678,
                    });
                    AlipayJSBridge.call('getAuthCode', {
                        scopeNicks: ['auth_user', 'ant_member_info', 'social_friends'],
                        appId: '2017102409497949',
                        showErrorTip: false,
                    }, function(result) {
                        for (var key in result) {
                            alert(key + ':' + result[key]);
                        }

                        if (result.authcode) {
                            $.ajax({
                                url: '/guess/getauthmerge',
                                type: 'get',
                                data: {
                                    'auth_code': result.authcode,
                                },
                                dataType: 'json',
                                success: function(res) {
                                    if (res.iRet == 0) {
                                        alert(res.sMsg);
                                    } else {
                                        alert(res.sMsg);
                                    }
                                },
                                error: function(err) {
                                }
                            });
                        }
                    });

                });
            })();

        </script>
    </body>
</html>
<?php $this->endPage() ?> 