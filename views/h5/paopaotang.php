<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->css[] = 'css/paopaotang/paopaotang.css';
$bundler->js[] = 'js/paopaotang/paopaotang.js';
?>
<?php $this->beginPage() ?>
<!DOCTYPE HTML>
<html>
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=Edge,chrome=1" />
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
                }

                function initpage() {
                    var _html = document.getElementsByTagName('html')[0];
                    var view_width = _html.getBoundingClientRect().width;
                    var view_scale = view_width / 375;
                    view_width > 750 ? _html.style.fontSize = '100px' : _html.style.fontSize = 50 * view_scale + 'px';
                }
                initpage();

                //设置alipay分享
                //名称	类型	必填	描述
                //title	String	是	分享标题
                //content	String	是	分享内容
                //url	String	是	分享链接
                //image	String	否	分享图片链接
                //captureScreen	Boolean	否	是否截屏，默认 false
                //showToolBar	Boolean	否	是否显示分享面板第二行的工具按钮，默认 true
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
                    //            AlipayJSBridge.call('hideOptionMenu');
                    //设置标题为空
                    AlipayJSBridge.call('setTitle', {
                        title: '\u200b',
                    });
                    //设置右上角按钮
                    ap.setOptionButton({
                        items: [{
                                title: '分享'
                            }],
                        onClick: function(data) {
                            ap.share({
                                title: '玩了就停不下来的游戏',
                                content: '玩炮炮堂赚金币兑奖品，加农炮大战小怪兽！',
                                image: 'https://game.mengbaofun.com/img/paopaotang/paopaotangicon.png',
                                url: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_base&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Fguess',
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
                    document.addEventListener('back', function(e) {
                        e.preventDefault();
                        setTimeout(function() {
                            location.href = "https://game.mengbaofun.com/h5/guess";
                        }, 10);
                    }, false);
                });
            })();
        </script>
        <title>蚂蚁会员炮炮堂</title>
        <?php $this->head() ?>
    </head>

    <body ontouchstart="">

        <div class="wp" id="div_wp">
            <div class="list" style="display:;">
                <h2><em>今日杀怪</em></h2>
                <ul class="icon-list flex" id="ul_monsterkill_list">
                    <li class="flex-u">
                        <div class="iconbox">
                            <img src="/img/paopaotang/monster1.png?v=6" />
                            <span class="icon-num" id="span_monsetern_1">-</span>
                        </div>
                    </li>
                    <li class="flex-u">
                        <div class="iconbox">
                            <img src="/img/paopaotang/monster2.png?v=6" />
                            <span class="icon-num" id="span_monsetern_2">-</span>
                        </div>
                    </li>
                    <li class="flex-u">
                        <div class="iconbox">
                            <img src="/img/paopaotang/monster3.png?v=6" />
                            <span class="icon-num" id="span_monsetern_3">-</span>
                        </div>
                    </li>
                    <li class="flex-u">
                        <div class="iconbox">
                            <img src="/img/paopaotang/monster4.png?v=6" />
                            <span class="icon-num" id="span_monsetern_4">-</span>
                        </div>
                    </li>
                    <li class="flex-u">
                        <div class="iconbox">
                            <img src="/img/paopaotang/monster5.png?v=6" />
                            <span class="icon-num" id="span_monsetern_5">-</span>
                        </div>
                    </li>
                    <li class="flex-u">
                        <div class="iconbox">
                            <img src="/img/paopaotang/monster6.png?v=6" />
                            <span class="icon-num" id="span_monsetern_6">-</span>
                        </div>
                    </li>
                    <li class="flex-u">
                        <div class="iconbox">
                            <img src="/img/paopaotang/monster7.png?v=6" />
                            <span class="icon-num" id="span_monsetern_7">-</span>
                        </div>
                    </li>
                    <li class="flex-u">
                        <div class="iconbox">
                            <img src="/img/paopaotang/monster8.png?v=6" />
                            <span class="icon-num" id="span_monsetern_8">-</span>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="monsters div_monsters"  id="div_monsters_1" >
                <ul class="monster-list" id="ul_monsters_1" style="-webkit-transform:translateX(0px);">

                </ul>
            </div>
            <div class="monsters monsters-reflect div_monsters" id="div_monsters_2" >
                <ul class="monster-list" id="ul_monsters_2" style="-webkit-transform:translateX(0px);">

                </ul>
            </div>
            <div class="monsters div_monsters" id="div_monsters_3" >
                <ul class="monster-list" id="ul_monsters_3" style="-webkit-transform:translateX(0px);">

                </ul>
            </div>
            <div class="handler">
                <div class="cannonbox" style="display:;">
                    <!-- 
                        cannon-power-10,cannon-power-100,cannon-power-1000为三类级别
                        添加 i-cannon-ani 为打炮效果
                        i-jifen-10
                    -->
                    <i id="i_iCannon" class="i-cannon i-cannon-10" style="-webkit-transform:rotate(0deg);"></i>
                    <!-- <strong class="cannon-power cannon-power-10" id="strong_power">100</strong> -->
                    <a href="javascript:void(0);" class="minus" id="a_pominus">减</a>
                    <a href="javascript:void(0);" class="add" id="a_poadd">加</a>
                </div>
                <div class="recharge" style="display:;"><a href="javascript:void(0);" class="btn-recharge" id="a_recharge">获得金币</a>
                </div>
                <div class="accountbox">
                    <i id="i_iCoin" class="i-coin"></i>
                    <span id="span_gold">---</span>
                </div>
                <i class="i-screw i-screw-left"></i>
                <i class="i-screw i-screw-right"></i>
            </div>
            <div class="beats" style="display:none;" id="div_beats">
                连击<img src="/img/paopaotang/monster1.png?v=3" />x<span>10</span>
            </div>
            <i class="i-cloud-1"></i>
            <i class="i-cloud-2"></i>
            <div id="coinBox" class="coinbox"></div>
            <a href="javascript:void(0);" class="link-rule" id="a_openrulepop">游戏介绍</a>
        </div>

        <div class="pop" style="display: none;" id="div_popgocai">
            <div class="popwp">
                <div class="pop-text flex flex-v flex-pack-center">
                    <p>玩猜一猜，做任务获得金币</p>
                </div>
                <div class="pop-btn">
                    <a href="javascript:void(0);" class="btn a_gocai">马上前往</a>
                </div>
                <a href="javascript:void(0);" class="pop-close" id="a_closepopgocai">关闭</a>
            </div>
        </div>

        <div class="pop" style="display: none;" id="div_poplogout">
            <div class="popwp">
                <div class="pop-text flex flex-v flex-pack-center">
                    <p>你已长时间离开游戏</p> 
                </div>
                <div class="pop-btn">
                    <a href="javascript:void(0);" class="btn a_closepoplogout">重新开始</a> 
                </div>
                <a href="javascript:void(0);" class="pop-close a_closepoplogout">关闭</a>
            </div>
        </div>

        <div class="pop" style="display: none;" id="div_popsafe">
            <div class="popwp">
                <div class="pop-text flex flex-v flex-pack-center">
                    <p>服务器维护，马上回来</p>
                </div>
                <div class="pop-btn">
                    <a href="https://game.mengbaofun.com/egret/xiaofeiji" class="btn">试试新玩法</a>
                </div>
            </div>
        </div>

        <div class="pop" style="display: none;" id="div_poperrnet">
            <div class="popwp">
                <div class="pop-text flex flex-v flex-pack-center">
                    <p>当前网络不稳定</p> 
                </div>
                <div class="pop-btn">
                    <a href="javascript:void(0);" class="btn a_closepoplogout">重新开始</a> 
                </div>
                <a href="javascript:void(0);" class="pop-close a_closepoplogout">关闭</a>
            </div>
        </div>

        <div class="pop" style="display: none;" id="div_poperr">
            <div class="popwp">
                <div class="pop-text flex flex-v flex-pack-center">
                    <p id="p_errorcons"></p> 
                </div>
                <div class="pop-btn">
                    <a href="javascript:void(0);" class="btn a_closepoperr">知道了</a> 
                </div>
                <a href="javascript:void(0);" class="pop-close a_closepoperr">关闭</a>
            </div>
        </div>

        <div class="pop" style="display: none;" id="div_popnogold">
            <div class="popwp">
                <div class="pop-text flex flex-v flex-pack-center">
                    <p>哎哟！金币不足，不能开炮了</p> 
                </div>
                <div class="pop-btn">
                    <a href="javascript:void(0);" class="btn a_gocai">获得金币</a> 
                </div>
                <a href="javascript:void(0);" class="pop-close a_closepopnogold">关闭</a>
            </div>
        </div>


        <!--        <div class="pop" style="display: none;" >
                    <div class="popwp">
                        <div class="pop-text flex flex-v flex-pack-center">
                            <p>哎哟！金币不足，不能开炮了</p> 
                        </div>
                        <div class="pop-btns" style="display:;">
                            <a href="javascript:void(0);" class="btn a_closepopnogold">放弃</a>
                            <a href="javascript:void(0);" class="btn a_gocai">获得金币</a>
                        </div>
                        <a href="javascript:void(0);" class="pop-close a_closepopnogold">关闭</a>
                    </div>
                </div>-->


        <div class="pop" style="display: none;" id="div_poperror">
            <div class="popwp">
                <div class="pop-text flex flex-v flex-pack-center">
                    <p>网络不稳定，休息一下</p> 
                </div>
                <div class="pop-btn">
                    <a href="javascript:void(0);" class="btn">知道了</a> 
                </div>
                <a href="javascript:void(0);" class="pop-close" id="a_closepoperror">关闭</a>
            </div>
        </div>

        <div class="pop" style="display: none;" id="div_poprule">
            <div class="popwp popwp-rule">
                <div class="pop-tit">
                    <h3>游戏介绍</h3>
                </div>
                <div class="pop-rule-intro">
                    <p>怪物入侵人类，架起加农炮净化天空吧！</p>
                    <p>请先设置好炮的火力，点击怪物开炮，开炮时需要消耗相应金币。</p>
                    <p>每个怪物携带不等数量的金币，合适的火力打怪得少量金币，消灭怪物100%得全部金币！</p>
                    <ul class="pop-rule-intro-list">
                        <li>
                            <span><img src="/img/paopaotang/monster1.png?v=6" /></span>
                            <span>10生命</span>
                            <span>最高返200金币</span>
                        </li>
                        <li>
                            <span><img src="/img/paopaotang/monster2.png?v=6" /></span>
                            <span>20生命</span>
                            <span>最高返500金币</span>
                        </li>
                        <li>
                            <span><img src="/img/paopaotang/monster3.png?v=6" /></span>
                            <span>100生命</span>
                            <span>最高返2000金币</span>
                        </li>
                        <li>
                            <span><img src="/img/paopaotang/monster4.png?v=6" /></span>
                            <span>200生命</span>
                            <span>最高返5000金币</span>
                        </li>
                        <li>
                            <span><img src="/img/paopaotang/monster5.png?v=6" /></span>
                            <span>300生命</span>
                            <span>最高返15000金币</span>
                        </li>
                        <li>
                            <span><img src="/img/paopaotang/monster6.png?v=6" /></span>
                            <span>1000生命</span>
                            <span>最高返20000金币</span>
                            <!--<span>1/10概率</span>-->
                        </li>
                        <li>
                            <span><img src="/img/paopaotang/monster7.png?v=6" /></span>
                            <span>2000生命</span>
                            <span>最高返50000金币</span>
                            <!--<span>1/20概率</span>-->
                        </li>
                        <li>
                            <span><img src="/img/paopaotang/monster8.png?v=6" /></span>
                            <span>3000生命</span>
                            <span>无上限</span>
                            <!--<span>1/30概率</span>-->
                        </li>
                    </ul>
                </div>
                <a href="javascript:void(0);" class="pop-close" id="a_closepoprule">关闭</a>
            </div>
        </div>

        <div class="pop" id="div_rewardpop" style="display: none;">
            <div class="popwp popwp-reward">
                <div class="pop-tit">
                    <h3>千万悬赏杀皇帝</h3>
                </div>
                <div class="pop-reward">
                    <h4><span id="d_rwtopname">-</span>今日击杀皇帝</h4>
                    <h5 id="d_rwtopgold">获得最高奖-金币</h5>
                    <div class="pop-reward-pic">
                        <img src="/img/paopaotang/monster8.png?v=6" />
                    </div>
                    <p id="d_rwtopmap">-等-人击杀皇帝共得<em>-万金币</em></p>
                </div>
                <div class="pop-btn">
                    <a class="btn a_cpopreward">出击</a>
                </div>
                <a class="pop-close a_cpopreward">关闭</a>
            </div>
        </div>


        <div class="loadpage" style="display: ;" id="div_loading">
            <div class="load-info">
                <i class="i-monster-1"></i>
                <p>加载中<span id="span_loading">0%</span></p>
                <div class="loading-bar"><span style="width:0%;" id="span_loadingline"></span></div>
                <!--<div class="load-tip">温馨提示：暴击将获得两倍击杀效果</div>-->
            </div>
        </div>
        <script src="/js/lib/zepto1.2.0.min.js"></script>
        <script src="/js/lib/fastclick.js"></script>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?> 