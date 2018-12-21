<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->js[] = 'js/gamecenter/rank.js';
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
        <meta http-equiv="Pragma" content="no-cache"> 
        <meta http-equiv="Cache-Control" content="no-cache"> 
        <meta http-equiv="Expires" content="0"> 
        <script src="https://a.alipayobjects.com/g/h5-lib/alipayjsapi/3.0.5/alipayjsapi.inc.min.js"></script>
        <script>
            (function() {
                window.onresize = function() {
                    initpage();
                };

                function initpage() {
                    var _html = document.getElementsByTagName('html')[0];
                    var view_width = _html.getBoundingClientRect().width;
                    var view_scale = view_width / 375;
                    view_width > 750 ? _html.style.fontSize = '100px' : _html.style.fontSize = 50 * view_scale + 'px';
                }
                initpage();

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
                    document.addEventListener('back', function(e) {
                        e.preventDefault();
                        setTimeout(function() {
                            location.href = "https://game.mengbaofun.com/h5/guess";
                        }, 10);
                    }, false);
                    //设置右上角按钮
//                    ap.setOptionButton({
//                        items: [{
//                                title: '分享'
//                            }],
//                        onClick: function(data) {
//                            ap.share({
//                                title: '蚂蚁会员小游戏',
//                                content: '无趣的人都睡了，有趣的人嗨不停！全新积分玩法，赚金币兑奖品。',
//                                image: 'https://game.mengbaofun.com/img/gamecenter/gamecentericon.png',
//                                url: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_base&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Fguess',
//                                showToolBar: true,
//                            }, function(result) {
//                                //                回调
//                            });
//                        },
//                        success: function(res) {
//                        },
//                        fail: function(res) {
//                        }
//                    });
                });
            })();
        </script>
        <title>小游戏大厅</title>
        <link href="/css/gamecenter/gamecenter.css" rel="stylesheet">
        <?php $this->head() ?>
    </head>
    <body ontouchstart="">
        <div class="rank" id="div_rankpop"  >
            <section class="navbox">
                <nav class="tab flex">
                    <li class="flex-u on li_ranktab ranktab_10000" data-tid='10000'>今日收益</li>
                    <!-- <li class="flex-u" id="go_rankseesaw">跷跷板</li> -->
<!--                    <li class="flex-u li_ranktab" data-tid='1'>猜一猜</li>
                    <li class="flex-u li_ranktab" data-tid='3'>跷跷板</li>
                    <li class="flex-u li_ranktab" data-tid='2'>炮炮堂</li>-->
                    <li class="flex-u li_ranktab ranktab_100" data-tid="100">好友排行</li>
                </nav>
            </section>
            <aside class="anounce anounce-rank" style="display: none;" id="aside_rank">
                <p id="p_toprank"></p>
            </aside>
            <section class="rankbox rankbox-nopadding" id="section_rank">
                <div class="rank-none" style="display: none;" id="div_friendrank">
                    <img src="/img/gamecenter/rank_none.png" />
                    <p>喊上好友一起来玩游戏</p>
                </div>
                <ul class="ranklist" id="ul_ranklist">
                </ul>
<!--                 <div class="rank-yesterday">
                    <a class="btn">查看昨日榜</a>
                    <p>每日22点至次日22点为一天<br/>当星数相同时点赞数高的名次</p>
                </div> -->
            </section>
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
        <script src="/js/lib/zepto1.2.0.min.js"></script>
        <script src="/js/lib/fastclick.js"></script>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?> 