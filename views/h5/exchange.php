<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->css[] = 'css/gamecenter/gamecenter.css';
$bundler->js[] = 'js/lib/zepto1.2.0.min.js';
$bundler->js[] = 'js/lib/fastclick.js';
$bundler->js[] = 'js/gamecenter/exchange.js';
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
//                    AlipayJSBridge.call('setTransparentTitle', {
//                        transparentTitle: 'auto'
//                    });
                    //隐藏右上角按钮
                    // AlipayJSBridge.call('hideOptionMenu');
                    //设置标题为空
                    AlipayJSBridge.call('setTitle', {
                        title: '兑奖',
                    });
                    AlipayJSBridge.call("setTitleColor", {
                        color: 3975678,
                    });
                    // AlipayJSBridge.call('setOptionMenu', {
                    //     title : '分享',
                    //     redDot : '5', // -1表示不显示，0表示显示红点，1-99表示在红点上显示的数字
                    //     color : '#ffff6600', // 必须以＃开始ARGB颜色值
                    // });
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
                                'onlySelectChannel': ["ALPCommunity", "ALPContact", "Weibo", "Weixin", "QQ"]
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
        <title>兑换奖品</title>
        <?php $this->head() ?>
    </head>
    <body ontouchstart="">
        <div class="exchange" style="display: ;" id="div_exprizepop">
            <section class="navbox" style="display: none;">
                <nav class="tab flex" id="nav_ex_tab">
                    <li class="flex-u on li_ex_tab" data-tid="1">卡&nbsp;券</li>
                    <li class="flex-u li_ex_tab" data-tid="2">话&nbsp;费</li>
                    <li class="flex-u li_ex_tab" data-tid="3">实&nbsp;物</li>
                </nav>
            </section>
            <section class="exc-hd">
                <i class="i-coin"></i><span id="span_goldnum">-</span>
                <a href="javascript:void(0);" class="exc-record" id="a_openexlist">兑奖记录 &gt;</a>
            </section>
            <section class="exc-listbox">
                <ul class="exc-list ul_ex_class" id="ul_ex_1">
                    <li style="display: none;">
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_6.png" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>PPTV 31天会员兑换码</h3>
                            <p>5000金币 + 1积分</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="6" id="p_exbtn_6">兑奖</a>
                                <p id="p_exleftnum_6"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：每人限兑1个</p>
                        </div>
                    </li>
                    <li style="display: ;">
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_16.png" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>滴滴快车 15元红包</h3>
                            <p>15000金币 + 1积分</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="16"  id="p_exbtn_16">兑奖</a>
                                <p id="p_exleftnum_16"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：每人限兑1个</p>
                        </div>
                    </li>

                    <li style="display: none;">
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_8.png" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>天猫超市 15元现金券</h3>
                            <p>15000金币 + 1积分</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="8" id="p_exbtn_8">兑奖</a>
                                <p id="p_exleftnum_8"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：每月限兑2个</p>
                            <p>使用规则：满140元使用</p>
                            <p>限使用地区：华中，西南/西北，华东，华北，华南</p>
                        </div>
                    </li>
                    <li style="display: none;">
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_9.png" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>淘票票 20元代金券</h3>
                            <p>20000金币 + 1积分</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="9" id="p_exbtn_9">兑奖</a>
                                <p id="p_exleftnum_9"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：每月限兑1个</p>
                            <p>使用规则：代金券不与其它优惠活动叠加使用</p>
                        </div>
                    </li>
                    <li>
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_18.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>1元话费</h3>
                            <p>10000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="18" id="p_exbtn_18">兑奖</a>
                                <p id="p_exleftnum_18"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：每月限兑1个，智能网号码暂不支持</p>
                        </div>
                    </li>
                    <li>
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_19.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>5元话费</h3>
                            <p>50000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="19" id="p_exbtn_19">兑奖</a>
                                <p id="p_exleftnum_19"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：每月限兑1个，智能网号码暂不支持</p>
                        </div>
                    </li>
                    <li>
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_15.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>Apple iPhone X 256G 皇帝版</h3>
                            <p>96880000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="15" id="p_exbtn_15">兑奖</a>
                                <p id="p_exleftnum_15"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：实物类奖品每月限兑一个</p>
                        </div>
                    </li>
                    <li>
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_27.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>Apple iPad 128G 高配版</h3>
                            <p>34880000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="27" id="p_exbtn_27">兑奖</a>
                                <p id="p_exleftnum_27"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：实物类奖品每月限兑一个</p>
                        </div>
                    </li>
                    <li>
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_22.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>小米手环2</h3>
                            <p>1490000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="22" id="p_exbtn_22">兑奖</a>
                                <p id="p_exleftnum_22"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：实物类奖品每月限兑一个</p>
                        </div>
                    </li>
                    <li>
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_21.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>Razer雷蛇 Abyssus地狱狂蛇鼠标</h3>
                            <p>1490000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="21" id="p_exbtn_21">兑奖</a>
                                <p id="p_exleftnum_21"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：实物类奖品每月限兑一个</p>
                        </div>
                    </li>
                    <li>
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_20.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>小米胶囊耳机</h3>
                            <p>690000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="20" id="p_exbtn_20">兑奖</a>
                                <p id="p_exleftnum_20"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：实物类奖品每月限兑一个</p>
                        </div>
                    </li>
                    <li style="display: ;">
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_13.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>小米移动电源5000mAh</h3>
                            <p>490000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="13" id="p_exbtn_13">兑奖</a>
                                <p id="p_exleftnum_13"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：实物类奖品每月限兑一个</p>
                        </div>
                    </li>
                    <li>
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_23.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>闪迪酷晶USB加密U盘 16G</h3>
                            <p>489000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="23" id="p_exbtn_23">兑奖</a>
                                <p id="p_exleftnum_23"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：实物类奖品每月限兑一个</p>
                        </div>
                    </li>
                    <li style="display: none;">
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_14.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>雷蛇灵魂基因游戏鼠标垫</h3>
                            <p>199000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="14" id="p_exbtn_14">兑奖</a>
                                <p id="p_exleftnum_14"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：实物类奖品每月限兑一个</p>
                        </div>
                    </li>
                    <li>
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_10.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>小米活塞耳机</h3>
                            <p>290000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="10" id="p_exbtn_10">兑奖</a>
                                <p id="p_exleftnum_10"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：实物类奖品每月限兑一个</p>
                        </div>
                    </li>
                    <li>
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_11.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>小米自拍杆（线控版）</h3>
                            <p>390000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="11" id="p_exbtn_11">兑奖</a>
                                <p id="p_exleftnum_11"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：实物类奖品每月限兑一个</p>
                        </div>
                    </li>
                    <li>
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_12.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>小米随身蓝牙音箱</h3>
                            <p>690000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="12" id="p_exbtn_12">兑奖</a>
                                <p id="p_exleftnum_12"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：实物类奖品每月限兑一个</p>
                        </div>
                    </li>
                    <li>
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_24.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>10元话费</h3>
                            <p>100000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="24" id="p_exbtn_24">兑奖</a>
                                <p id="p_exleftnum_24"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：话费类奖品每月限兑1个，智能网号码暂不支持</p>
                        </div>
                    </li>
                    <li>
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_25.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>20元话费</h3>
                            <p>200000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="25" id="p_exbtn_25">兑奖</a>
                                <p id="p_exleftnum_25"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：话费类奖品每月限兑1个，智能网号码暂不支持</p>
                        </div>
                    </li>
                    <li>
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_26.png?v=2" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>50元话费</h3>
                            <p>500000金币</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="26" id="p_exbtn_26">兑奖</a>
                                <p id="p_exleftnum_26"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：话费类奖品每月限兑1个，智能网号码暂不支持</p>
                        </div>
                    </li>
                    <li style="display: ;">
                        <span class="exc-pic"><img src="/img/gamecenter/ticket_17.png" alt="" /></span>
                        <div class="exc-list-info">
                            <h3>饿了么 15元红包</h3>
                            <p>15000金币 + 1积分</p>
                            <div class="abs">
                                <a href="javascript:void(0);" class="btn a_chooseprize" data-pid="17"  id="p_exbtn_17">兑奖</a>
                                <p id="p_exleftnum_17"></p>
                            </div>
                        </div>
                        <div class="exc-list-tip">
                            <p>兑奖规则：每月限兑1个</p>
                        </div>
                    </li>
                </ul>
            </section>
        </div>
    </div>

    <div class="pop" style="display: none;" id="div_popexuplimit">
        <!-- 兑奖失败 -->
        <div class="pop-normal">
            <div class="pop-text flex flex-v flex-pack-center">
                <h3>兑奖失败</h3>
                <p>只能兑1次，看看其他奖品吧</p>
            </div>
            <div class="pop-btns">
                <a href="javascript:void(0);" class="btn">知道了</a>
            </div>
            <a href="javascript:void(0);" class="pop-close">关闭</a>
        </div>
    </div>

    <div class="pop" style="display: none;" id="div_popnoscore">
        <!-- 积分不足 -->
        <div class="pop-normal" >
            <div class="pop-text flex flex-v flex-pack-center">
                <h3>积分不足</h3>
                <p>使用支付宝付款赚积分</p>
            </div>
            <div class="pop-btns">
                <a href="javascript:void(0);" class="btn a_closepopnoscore">知道了</a>
            </div>
            <a href="javascript:void(0);" class="pop-close a_closepopnoscore">关闭</a>
        </div>
    </div>

    <div class="pop" style="display: none;" id="div_popnogold">
        <!-- 金币不足 -->
        <div class="pop-normal">
            <div class="pop-text flex flex-v flex-pack-center">
                <h3>金币不足</h3>
                <p>做任务免费获取</p>
            </div>
            <div class="pop-btns">
                <a href="javascript:void(0);" class="btn" id="a_gogetgold">获取金币</a>
            </div>
            <a href="javascript:void(0);" class="pop-close" id="a_closepopnogold">关闭</a>
        </div>
    </div>

    <div class="pop" style="display: none;" id="div_exchangeinfo" >
        <div class="popwp popwp-auto">
            <div class="pop-tit">
                <h1>兑 奖</h1>
            </div>
            <div class="pop-info pop-form">
                <form action="" class="pop-formbox">
                    <h3>请填写联系方式</h3>
                    <div class="inp">
                        <input class="itxt" type="text" placeholder="真实姓名" id="input_username"/>
                    </div>
                    <div class="inp">
                        <input class="itxt" type="text" placeholder="电子邮箱" id="input_email"/>
                    </div>
                    <div class="inp">
                        <input class="itxt" type="number" placeholder="电话号码" id="input_userphone"/>
                    </div>
                    <div class="inp" style="display: none;" id="div_address">
                        <textarea class="itxtarea" placeholder="详细地址"  id="input_address"></textarea>
                    </div>
                    <div class="inp"  style="display: none;" id="div_color">
                        <div class="iselectbox">
                            <select class="iselect" id="div_selectcolor">
                                <option value="1" selected="selected">红色</option>
                                <option value="2">红色</option>
                                <option value="3">红色</option>
                            </select>
                        </div>
                    </div>
                    <p class="tip" id="p_exinfotip">请仔细填写信息，如有疑问发送邮件至 contact@mengbaofun.com</p>
                    <div class="pop-btn">
                        <a href="javascript:void(0);" class="btn" id="btn_exchange">确认兑奖</a>
                    </div>
                </form>
            </div>
            <a href="javascript:void(0);" class="pop-close" id="a_closeexinfo">关闭</a>
        </div>
    </div>

    <div class="pop" style="display: none;" id="div_exchangelist">
        <div class="popwp">
            <div class="pop-tit">
                <h1>兑奖记录</h1>
            </div>
            <div class="pop-info pop-record">
                <!-- 兑奖记录 -->
                <div class="pop-record-list">
                    <ul id="ul_exlist" style="display: none;">
                        <li>
                        </li>
                    </ul>
                </div>
                <!-- 暂无兑奖记录 -->
                <div class="pop-record-none" style="display:none;" id="div_no_exlist">暂无兑奖记录</div>
            </div>
            <a href="javascript:void(0);" class="pop-close" id="a_closeexlist">关闭</a>
        </div>
    </div>

    <div class="pop" style="display: none;" id="div_popexfail">
        <!-- 兑奖失败 -->
        <div class="pop-normal">
            <div class="pop-text flex flex-v flex-pack-center">
                <h3>兑奖失败</h3>
                <p>金币已经退回账户</p>
            </div>
            <div class="pop-btns">
                <a href="javascript:void(0);" class="btn a_closepopexfail">知道了</a>
            </div>
            <a href="javascript:void(0);" class="pop-close a_closepopexfail">关闭</a>
        </div>
    </div>

    <div class="pop" style="display: none;" id="div_popexsuc">
        <!-- 兑奖成功 -->
        <div class="pop-normal">
            <div class="pop-text flex flex-v flex-pack-center">
                <h3>兑奖成功</h3>
                <p id="p_sucextitle">-</p>
                <div class="pop-ticket">
                    <img alt="" id="img_prizelogo"/>
                </div>
            </div>
            <div class="pop-btns">
                <a href="javascript:void(0);" class="btn" id="a_shareprize">马上炫耀</a>
            </div>
            <a href="javascript:void(0);" class="pop-close" id="a_closepopexsuc">关闭</a>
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


    <?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?> 