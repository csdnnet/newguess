<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->css[] = 'css/gamecenter/gamecenter.css';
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
                    AlipayJSBridge.call("setTitleColor", {
                        color: 3975678,
                    });
                    //设置右上角按钮
                    //名称    类型  必填  描述
                    //title String  是   分享标题
                    //content   String  是   分享内容
                    //url   String  是   分享链接
                    //image String  否   分享图片链接
                    //captureScreen Boolean 否   是否截屏，默认 false
                    //showToolBar   Boolean 否   是否显示分享面板第二行的工具按钮，默认 true
                    ap.setOptionButton({
                        items: [{
                                title: '分享'
                            }],
                        onClick: function(data) {
                            ap.share({
                                title: '蚂蚁会员积分乐',
                                content: '无趣的人都睡了，有趣的人嗨不停！全新积分玩法，赚金币兑奖品。',
                                image: 'https://game.mengbaofun.com/img/gamecenter/gamecentericon.png',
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
                });
            })();
        </script>
        <title>积分游戏乐园</title>
        <?php $this->head() ?>
    </head>
    <body ontouchstart="">
        <div class="wp wp-guide" id="div_wp">
            <section class="ban">
                <div class="banner">
                    <ul class="banner-list">
                        <li><img src="/img/gamecenter/banner.png?v=6" alt="" /></li>
                    </ul>
                </div>
            </section>
            <section class="uinfo">
                <div class="u-wealthy">
                    <i class="i-coin"></i><span id="span_goldnum">-</span>
                    <a href="javascript:void(0);" class="u-recharge a_recharge">充值</a>
                </div>
                <div class="u-rank" style="display: ;">
                    <a href="javascript:void(0);" id="btn_openrank"><i class="i-rank" ></i>战绩榜</a>
                </div>
                <div class="u-sign"><a href="javascript:void(0);" id="btn_opensign"><i class="i-sign"></i>签&nbsp;到</a></div>
            </section>
            <aside class="anounce anounce-index"  >
                <ul style="display:; top: 0px; position: relative;" id="ul_anounce">
                </ul>
            </aside>
            <section class="bd bd-game" style="display:;">
                <div class="gamelistbox">
                    <h2 class="title">游戏赢金币<a href="/h5/getgold?hidesign=true" class="title-link" style="display: none;" id="a_gogetgold">领10000金币<i class="i-dot"></i></a></h2>
                    <div class="gamelist">
                        <ul class="tb-ul">
                            <li id="li_goguess">
                                <div class="tb-cell">
                                    <span class="gamelist-pic"><img src="/img/gamecenter/logo_guess.png" alt="" /></span>
                                    <h3>猜一猜<em class="game-lbl lbl-org">奖励高达50倍</em></h3>
                                    <p>看走势猜结果，超高概率中奖</p>
                                    <a class="btn-abs">进入</a>
                                </div>
                            </li>
                            <li id="li_gopaopaotang">
                                <div class="tb-cell">
                                    <span class="gamelist-pic"><img src="/img/gamecenter/logo_monster.png" alt="" /></span>
                                    <h3>炮炮堂<em class="game-lbl">大奖15万金币</em></h3>
                                    <p>打怪物赚金币，打得多赚得多</p>
                                    <a class="btn-abs">进入</a>
                                </div>
                            </li>
                            <li id="li_golb">
                                <div class="tb-cell">
                                    <span class="gamelist-pic"><img src="/img/gamecenter/logo_xylb.png?v=2" alt="" /></span>
                                    <h3>幸运拉霸<em class="game-lbl">每天免费抽奖</em></h3>
                                    <p>三个相同则中奖，100%得金币</p>
                                    <a class="btn-abs">进入</a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </section>
            <div class="bd bd-prize">
                <div class="prizebox">
                    <h2 class="mission-h">金币兑奖品</h2>
                    <div class="prize-top">
                        <img src="/img/gamecenter/prize_iphonex.jpg?v=5" alt="" class="img_goexprize" data-pid="15"/>
                        <span class="prize-lbl" style="display: none">已抢光</span>
                    </div>
                    <div class="prize-list">
                        <ul>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic27.jpg?v=6" alt="" class="img_goexprize" data-pid="27"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic30.jpg?v=6" alt="" class="img_goexprize" data-pid="30"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic22.jpg?v=5" alt="" class="img_goexprize" data-pid="22"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic33.jpg?v=6" alt="" class="img_goexprize" data-pid="33"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic21.jpg?v=5" alt="" class="img_goexprize" data-pid="21"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic20.jpg?v=5" alt="" class="img_goexprize" data-pid="20"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic12.jpg?v=5" alt="" class="img_goexprize" data-pid="12"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic28.jpg?v=5" alt="" class="img_goexprize" data-pid="28"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic13.jpg?v=5" alt="" class="img_goexprize" data-pid="13"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic23.jpg?v=5" alt="" class="img_goexprize" data-pid="23"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic10.jpg?v=5" alt="" class="img_goexprize" data-pid="10"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic11.jpg?v=6" alt="" class="img_goexprize" data-pid="11"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic6.jpg?v=5" alt="" class="img_goexprize" data-pid="6"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic32.jpg?v=5" alt="" class="img_goexprize" data-pid="32"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic29.jpg?v=6" alt="" class="img_goexprize" data-pid="29"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic31.jpg?v=5" alt="" class="img_goexprize" data-pid="31"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <!--<li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic18.jpg?v=5" alt="" class="img_goexprize" data-pid="18"/></div></li>-->
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic19.jpg?v=5" alt="" class="img_goexprize" data-pid="19"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic24.jpg?v=5" alt="" class="img_goexprize" data-pid="24"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic25.jpg?v=5" alt="" class="img_goexprize" data-pid="25"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic26.jpg?v=6" alt="" class="img_goexprize" data-pid="26"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                        </ul>
                    </div>
                </div>
                <ul class="flex btnsbox">
                    <li class="flex-u"><a class="btn btn-2" id="a_openexlist">兑奖记录</a></li>
                    <li class="flex-u"><a class="btn a_recharge">获得金币</a></li>
                </ul>
                <p class="feedback-link"><a href="alipays://platformapi/startapp?startMultApp=YES&appId=20000042&publicBizType=life_app&followType=PUBLIC&actionType=gotoPublicDetail&direction=PPChat&isPreload=true8&publicDesc=meitaoa&isFollow=0&backPublicTab=1&publicType=U&publicId=2017091508746406&forceFollow=true">前往生活号反馈问题&gt;</a></p>
            </div>
            <div class="pop-guide-bg" style="display: none;" id="div_guidebg">
                <a class="pop-close" id="a_closepopguide">关闭</a>
                <img src="/img/gamecenter/guide_pic.png?v=1" alt="" />
            </div>
            <div class="fixedbottom" style="display: none;" id="div_col">
                <ul class="fixedbottom-add">
                    <li><a class="fixedbottom-close" id="a_closecol"></a></li>
                    <li><img src="/img/gamecenter/gamecontercol.png" alt="" /></li>
                    <li><p>把“游戏中心-积分游戏”添加到首页</p></li>
                    <li><a class="btn-fb-add" id="a_addcol">立即添加</a></li>
                </ul>
            </div>
        </div>


        <div class="pop" id="div_everyday_sign" style="display: none;">
            <div class="popwp">
                <div class="pop-tit">
                    <h1>每日签到</h1>
                </div>
                <div class="pop-info pop-sign">
                    <div class="pop-info-tit">
                        <h2>今日第<em class="col-pink"><span id="span_everyday_t">-</span></em>天，金币可以兑奖品</h2>
                    </div>
                    <ul class="pop-sign-list" id="ul_signlist">
                    </ul>
                    <div class="pop-btns">
                        <a href="javascript:void(0);" class="btn btn-disable" id="a_getsignprize">已领取</a>
                        <p style="display: none;" id="p_signprize"></p>
                    </div>
                </div>
                <a href="javascript:void(0);" class="pop-close" id="a_closesignpop">关闭</a>
            </div>
        </div>

        <div class="pop" style="display: none;" id="div_poplb">
            <div class="pop-lb"  id="div_lb" style="display: ;">
                <div class="pop-lb-handler">
                    <div class="pop-lb-bonus flex">
                        <div class="flex-u div_lb">
                            <ul id="machine1">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_1.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_2.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_3.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_10.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_11.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_6.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_12.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_8.png" alt="" /></div></li>
                            </ul>
                        </div>
                        <div class="flex-u div_lb">
                            <ul id="machine2">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_1.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_2.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_3.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_10.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_11.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_6.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_12.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_8.png" alt="" /></div></li>
                            </ul>
                        </div>
                        <div class="flex-u div_lb">
                            <ul id="machine3">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_1.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_2.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_3.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_10.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_11.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_6.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_12.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_8.png" alt="" /></div></li>
                            </ul>
                        </div>
                        <a class="lb-btnpic" href="javascript:void(0);" id="a_lbpic" style="display: none;"><img src="" alt="" id="img_btnpic"/></a>
                    </div>
                    <div class="pop-lb-bar" id="div_lbbtn">
                        <!--
                            i-lb-bar 默认状态
                            i-lb-bar i-lb-bar-down 下拉状态game-lbl
                            i-lb-bar i-lb-bar-disable 禁用状态
                        -->
                        <i class="i-lb-bar i-lb-bar-disable" id="i_lb"></i>
                        <span class="i-lb-bar-txt">点击</span>
                    </div>
                </div>
                <a class="pop-lb-txt flex flex-v flex-pack-center" id="div_centertxt">
                    <p>每天5次10积分抽奖机会</p>
                    <p>中奖概率更高</p>
                </a>
                <div class="pop-lb-prize">
                    <h3 class="lb-prize-tit">本周奖品</h3>
                    <p class="lb-prize-abs" id="p_lbabs">已有-人抽奖</p>
                    <ul class="lb-prize-list">
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_8.png" alt="" /><i class="i-border"></i></div>
                            <p>iPhone X</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_10.png?v=1" alt="" /><i class="i-border-2"></i></div>
                            <p>泰迪熊玩偶</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_11.png" alt="" /></div>
                            <p>淘票票券</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_12.png" alt="" /></div>
                            <p>PPTV券</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_6.png" alt="" /></div>
                            <p>1元话费</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_3.png" alt="" /></div>
                            <p>1000金币</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_2.png" alt="" /></div>
                            <p>500金币</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_1.png" alt="" /></div>
                            <p>100金币</p>
                        </li>
                    </ul>
                </div>
                <a id="a_backGold" class="lb-btn-back">前往金币专区</a>
                <a href="javascript:void(0);" class="lb-close a_closepoplb">关闭</a>
            </div>
            <div id="div_goldlb" class="pop-lb pop-lb-jb" style="display: none;" >
                <div class="pop-lb-handler">
                    <div class="pop-lb-bonus flex">
                        <div class="flex-u">
                            <ul id="goldmachine1">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_1.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_2.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_3.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_4.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_5.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_6.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_7.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_8.png" alt="" /></div></li>
                            </ul>
                        </div>
                        <div class="flex-u">
                            <ul id="goldmachine2">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_1.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_2.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_3.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_4.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_5.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_6.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_7.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_8.png" alt="" /></div></li>
                            </ul>
                        </div>
                        <div class="flex-u">
                            <ul id="goldmachine3">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_1.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_2.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_3.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_4.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_5.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_6.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_7.png" alt="" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_8.png" alt="" /></div></li>
                            </ul>
                        </div>
                    </div>
                    <div class="pop-lb-bar" id="div_goldlbbtn">
                        <!--
                            i-lb-bar 默认状态
                            i-lb-bar i-lb-bar-down 下拉状态
                            i-lb-bar i-lb-bar-disable 禁用状态
                        -->
                        <i class="i-lb-bar"  id="i_goldlb"></i>
                        <span class="i-lb-bar-txt">点击</span>
                    </div>
                </div>
                <a class="pop-lb-txt flex flex-v flex-pack-center" id="div_goldcentertxt">
                    <p>2000金币搏一搏，单车变摩托</p>
                </a>
                <div class="pop-lb-prize">
                    <h3 class="lb-prize-tit">本周奖品</h3>
                    <p class="lb-prize-abs" id="p_goldlbabs">已有-人抽奖</p>
                    <ul class="lb-prize-list">
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_1.png" alt="" /><i class="i-border"></i></div>
                            <p>iPad</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_2.png" alt="" /></div>
                            <p>小米手环</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_3.png" alt="" /></div>
                            <p>雷蛇鼠标</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_4.png" alt="" /></div>
                            <p>胶囊耳机</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_5.png" alt="" /></div>
                            <p>蓝牙音箱</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_6.png" alt="" /></div>
                            <p>移动电源</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_7.png" alt="" /></div>
                            <p>闪迪U盘</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_8.png" alt="" /></div>
                            <p>活塞耳机</p>
                        </li>
                    </ul>
                </div>
                <a id="a_backScore" class="lb-btn-back">返回积分专区</a>
                <a class="lb-close a_closepoplb">关闭</a>
            </div>
        </div>

        <div class="pop" style="display: none;" id="div_taskpop" >
            <div class="popwp">
                <div class="pop-tit">
                    <h1>金币任务</h1>
                </div>
                <div class="pop-info pop-gift">
                    <div class="pop-info-tit">
                        <h2>已经获得<em id="em_taskgold">1000金币礼包</em></h2>
                        <p id="p_tasksmsg">-</p>
                    </div>
                    <div class="pop-imgbox"><img src="/img/gamecenter/zll_login.jpg" alt=""  id="img_task"/></div>
                    <div class="pop-btns">
                        <a href="javascript:void(0);" class="btn btn-disable" id="a_gettaskgold">领取金币</a>
                        <a href="javascript:void(0);" class="btn" id="a_downtaskurl">前往下载</a>
                    </div>
                </div>
                <a href="javascript:void(0);" class="pop-close" id="a_closetaskpop">关闭</a>
            </div>
        </div>

        <div class="pop" style="display: none;" id="div_exprizepop" >
            <div class="popwp">
                <div class="pop-tit">
                    <h1>兑换奖品</h1>
                </div>
                <div class="pop-info pop-exchange">
                    <div class="pop-exc-item">
                        <div class="pop-exc-item-pic"><img src="/img/gamecenter/prize_exc.png" id="img_exprize" alt=""></div>
                        <h3 id="h3_exprizename">闪迪酷晶USB加密U盘 16G</h3>
                        <p class="pop-exc-item-price" id="p_exneedgold">489000金币</p>
                        <aside class="pop-exc-item-tip" id="p_exprzietip">
                            <p>兑奖规则：实物类奖品每月限兑一个</p>
                        </aside>
                    </div>
                    <div class="pop-btns">
                        <a class="btn" id="a_exbtn">兑&nbsp;奖</a>
                    </div>
                </div>
                <a class="pop-close" id="a_closexprziepop">关闭</a>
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
                    <a href="javascript:void(0);" class="btn a_shareprize">马上炫耀</a>
                </div>
                <a href="javascript:void(0);" class="pop-close" id="a_closepopexsuc">关闭</a>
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

        <div class="pop" style="display: none;" id="div_poplbnoscore">
            <!-- 积分不足 -->
            <div class="pop-normal" >
                <div class="pop-text flex flex-v flex-pack-center">
                    <h3>积分不足</h3>
                    <p>做游戏任务得免费机会</p>
                </div>
                <div class="pop-btns">
                    <a href="javascript:void(0);" class="btn" id="a_gotogametask">马上前往</a>
                </div>
                <a href="javascript:void(0);" class="pop-close" id="a_closepoplbnoscore">关闭</a>
            </div>
        </div>

        <div class="pop" style="display: none;" id="div_popnogold">
            <!-- 金币不足 -->
            <div class="pop-normal">
                <div class="pop-text flex flex-v flex-pack-center">
                    <h3>金币不足</h3>
                    <p>做游戏任务免费得金币</p>
                </div>
                <div class="pop-btns">
                    <a href="javascript:void(0);" class="btn" id="a_nogoldgogetgold">马上前往</a>
                </div>
                <a href="javascript:void(0);" class="pop-close" id="a_closepopnogold">关闭</a>
            </div>
        </div>

        <div class="pop" style="display: none;" id="div_poplotsuc">
            <!-- 兑奖成功 -->
            <div class="pop-normal">
                <div class="pop-text flex flex-v flex-pack-center">
                    <h3>获得奖品</h3>
                    <p id="p_lotsucextitle">-</p>
                    <div class="pop-ticket">
                        <img alt="" id="img_lotprizelogo"/>
                    </div>
                </div>
                <div class="pop-btns">
                    <a href="javascript:void(0);" class="btn a_shareprize">马上炫耀</a>
                </div>
                <a href="javascript:void(0);" class="pop-close" id="a_closepoplotsuc">关闭</a>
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
                        <div class="inp">
                            <input class="itxt" type="number" placeholder="电话确认" id="input_sureuserphone"/>
                        </div>
                        <div class="inp" style="display: none;" id="div_address">
                            <textarea class="itxtarea" placeholder="详细地址"  id="input_address"></textarea>
                        </div>
                        <div class="inp"  style="display: none;" id="div_color">
                            <div class="iselectbox">
                                <select class="iselect" id="div_selectcolor">
                                    <option value="1" selected="selected"></option>
                                    <option value="2"></option>
                                    <option value="3"></option>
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

        <div class="pop" style="display: ;" id="div_poperror">
            <!-- 网络不稳定 -->
            <div class="pop-normal">
                <div class="pop-text flex flex-v flex-pack-center">
                    <h3 id="p_errortitles">温馨提示</h3>
                    <p id="p_errorcons">系统正在维护中，今晚可正常访问~</p>
                </div>
                <div class="pop-btns">
                    <a href="javascript:void(0);" class="btn a_closepoperr">请稍后</a>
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