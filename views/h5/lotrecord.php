<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->css[] = 'css/lottery/lottery.css';
$bundler->js[] = 'js/lottery/lotrecord.js';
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
                    //            AlipayJSBridge.call('hideOptionMenu');
                    //设置标题为空
                    AlipayJSBridge.call('setTitle', {
                        title: '我的中奖记录',
                    });
                    AlipayJSBridge.call("setTitleColor", {
                        color: 3975678,
                    });
                    // 设置右上角分享按钮
                    ap.setOptionButton({
                        // preventDefault: true,
                        items: [{
                            title: '分享'
                        }],
                        onClick: function(data){
                            // 点击右上角按钮
                            AlipayJSBridge.call("startShare", {
                                // 'bizType':'COMMON_CONFIG', // 业务标识，为空时将会显示默认的分享渠道列表 当前不要这个字段
                                'onlySelectChannel': ["ALPCommunity", "ALPTimeLine", "ALPContact", "Weibo", "Weixin", "QQ"]
                            }, function(data) {
                                // ap.alert('当前渠道为'+data.channelName);
                                AlipayJSBridge.call("shareToChannel", {
                                    name: data.channelName,
                                    param: {
                                        contentType: 'url',
                                        title: '蚂蚁会员抽奖专区',
                                        content: '小小积分，大大实惠。梦想还是要有的，万一实现了呢！',
                                        imageUrl: 'https://game.mengbaofun.com/img/gamecenter/logo_lottery.png?v=1',
                                        iconUrl: 'https://game.mengbaofun.com/img/gamecenter/logo_lottery.png?v=1',
                                        url: 'https://ds.alipay.com/?scheme=alipays%3A%2F%2Fplatformapi%2Fstartapp%3FappId%3D20000067%26url%3Dhttps%253A%252F%252Fgame.mengbaofun.com%252Fh5%252Flottery%253F__webview_options__%253D',
                                        captureScreen: false,
                                        otherParams: {
                                            bizType: 'COMMON_CONFIG',
                                            btn2: '去看看',
                                            btn2A: 'alipays://platformapi/startapp?appId=20000067&url=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Flottery%3F__webview_options__%3D',
                                            preContent: '小小积分，大大实惠！888现金红包每晚8点准时出奖，一起来试试手气！复制此消息，打开最新版支付宝就能在来抽奖中抽取！'
                                        }
                                    }
                                }, function(result) {
                                });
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
        <title>我的中奖记录</title>
        <?php $this->head() ?>
    </head>
    <body ontouchstart="">
        <div class="wp">
            <div class="record" id="div_record">
                <div class="record-none" id="div_norecord" v-show="!havelist">
                    <i class="i-none"></i>
                    <p class="p-none">暂无中奖记录</p>
                </div>
                <ul class="record-list" id="div_record" style="display: none;" v-show="havelist">
                    <li v-for="item in items">
                        <a class="arrowlink" v-bind:data-exchangeid="item.exchange_id" v-bind:data-status="item.status" @click="detail(item.prize_id,item.status,item.exchange_id,item.prize_name)">
                            <h3 v-html="item.prize_name"></h3>
                            <p v-html="item.ctime"></p>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pop"  style="display: none;" id="div_exchangeinfo" v-show="isShow">
            <!-- 填写收货地址 -->
            <div class="pop-wp">
                <div class="pop-title">
                    <h2>请填写联系方式</h2>
                </div>
                <form class="pop-form">
                    <h3 v-text="('恭喜获得' + realPrizeName)"></h3>
                    <div class="pop-inp flex">
                        <label>真实姓名：</label>
                        <input type="text"  v-model="username"/>
                    </div>
                    <div class="pop-inp flex">
                        <label>电话号码：</label>
                        <input type="number" v-model="userphone"/>
                    </div>
                    <div class="pop-inp flex">
                        <label>确认电话：</label>
                        <input type="number" v-model="surephone"/>
                    </div>
                    <div class="pop-inp flex">
                        <label>详细地址：</label>
                        <input type="text" v-model="address"/>
                    </div>
                    <p class="tip">实物奖品将于15天内安排寄出，敬请留意来电</p>
                </form>
                <div class="pop-btn">
                    <a class="btn btn-big" @click="exchange">确认信息</a>
                </div>
                <a class="pop-close" @click="hide">关闭</a>
            </div>
        </div>

        <div class="pop" style="display: none;" id="div_popgetprize" v-show="isShow">
            <div class="pop-bonus">
                <div class="pop-bonus-show">
                    <img v-bind:src="imglotprize" alt="" />
                </div>
                <div class="pop-bonus-txt flex flex-v flex-pack-center">
                    <h3 v-html="('恭喜获得&nbsp;' + showPrizeName)"></h3>
                    <p v-text="sucextitle">请在支付宝卡券中查看</p>
                </div>
                <div class="pop-btn">
                    <a class="btn btn-line" @click="desurlfun" v-show="!isa" v-text="btnName"></a>
                    <a class="btn" @click="shareprize" v-show="showShareBtn">分享更好运</a>
                </div>
                <a class="pop-close" @click="hide">关闭</a>
            </div>
        </div>

        <div class="pop" style="display: none;" id="div_poperror" v-show="isShow">
            <!-- 网络不稳定 -->
            <div class="pop-normal">
                <div class="pop-text flex flex-v flex-pack-center">
                    <h3 ref="p_errortitles">{{title}}</h3>
                    <p ref="p_errorcons">{{cons}}</p>
                </div>
                <div class="pop-btn">
                    <a class="btn" @click="hide">知道了</a>
                </div>
                <a class="pop-close" @click="hide">关闭</a>
            </div>
        </div>
        <script src="/js/lib/vue.min.js"></script>
        <script src="/js/lib/vue-resource.min.js"></script>
        <script src="/js/lib/fastclick.js"></script>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?> 