<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->css[] = 'css/gamecenter/gamecenter.css';
$bundler->js[] = 'js/lib/swipe.js';
$bundler->js[] = 'js/lib/jquery-1.8.3.min.js';
$bundler->js[] = 'js/lib/jquery.slotmachine.js';
$bundler->js[] = 'js/lib/fastclick.js';
$bundler->js[] = 'js/gamecenter/gamecenter.js';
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
    <body ontouchstart="" class="">
        <div class="wp wp-guide" id="div_wp">
            <section class="ban">
                <div class="banner">
                    <ul class="banner-list">
                        <li><img src="/img/gamecenter/banner.png?v=6"  /></li>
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
                <div class="u-sign"><a href="javascript:void(0);" class="a_recharge"><i class="i-sign"></i>赚金币</a></div>
                <!--<div class="u-sign"><a href="javascript:void(0);" id="btn_opensign"><i class="i-sign"></i>签&nbsp;到</a></div>-->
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
                            <!--                            <li id="li_goguess">
                                                            <div class="tb-cell">
                                                                <span class="gamelist-pic"><img src="/img/gamecenter/logo_guess.png"  /></span>
                                                                <h3>猜一猜<em class="game-lbl lbl-org">奖励高达50倍</em></h3>
                                                                <p>看走势猜结果，金币翻倍赢到手软</p>
                                                                <a class="btn-abs">进入</a>
                                                            </div>
                                                        </li>-->
                           <li id="li_gowaimai">
                                <div class="tb-cell">
                                    <span class="gamelist-pic"><img src="/img/gamecenter/logo_waimai.png?v=2"  /></span>
                                    <h3>幸运送外卖<em class="game-lbl lbl-org">轻松赚佣金</em></h3>
                                    <p>免费领电池，做任务赚佣金</p>
                                    <a class="btn-abs">进入</a>
                                </div>
                            </li>
<!--                             <li id="li_golb">
                                <div class="tb-cell">
                                    <span class="gamelist-pic"><img src="/img/gamecenter/logo_xylb.png?v=2"  /></span>
                                    <h3>幸运摇奖<em class="game-lbl lbl-org">每天免费玩</em></h3>
                                    <p>三个相同中大奖，100%得金币</p>
                                    <a class="btn-abs">进入</a>
                                </div>
                            </li>  -->
                            <li id="li_gopaopaotang">
                                <div class="tb-cell">
                                    <span class="gamelist-pic"><img src="/img/gamecenter/logo_monster.png"  /></span>
                                    <h3>炮炮堂<em class="game-lbl">瓜分千万奖金</em></h3>
                                    <p>打怪物赚金币，打得多赚得多</p>
                                    <a class="btn-abs">进入</a>
                                </div>
                            </li>
                            <!--                            <li id="li_gopseesaw" style="display: ">
                                                            <div class="tb-cell">
                                                                <span class="gamelist-pic"><img src="/img/gamecenter/seesawicon.png"  /></span>
                                                                <h3>幸运跷跷板<em class="game-lbl">超高概率中奖</em></h3>
                                                                <p>猜小动物比大小，喂养玩法反转胜负</p>
                                                                <a class="btn-abs">进入</a>
                                                            </div>
                                                        </li>-->

                            <li id="li_golottery">
                                <div class="tb-cell">
                                    <span class="gamelist-pic"><img src="/img/gamecenter/logo_lottery.png"  /></span>
                                    <h3>来抽奖<em class="game-lbl">超高概率中奖</em></h3>
                                    <p>小小积分，大大实惠</p>
                                    <a class="btn-abs">进入</a>
                                </div>
                            </li> 
                        </ul>
                    </div>
                    <div id="gamelistToggle" class="gamelist-toggle swiper-container">
                        <ul class="gamelist-toggle-list swiper-wrapper" id="ul_daytask">
                            <li class="swiper-slide li_daytask_1">
                                <div class="tb-cell">
                                    <span class="gamelist-pic"><img src="/img/gamecenter/logo_xylb.png?v=2"  class="img_daytask_logo"/></span>
                                    <h3 class="h3_daytask">幸运摇奖用积分玩5次</h3>
                                    <p class="col-pink">可获得500金币</p>
                                    <a class="btn-abs a_getdaytask" data-tid="1" style="display: none">进入</a>
                                    <a class="btn-abs btn-grey a_getdaysuced" data-tid="1" style="display: none">已完成</a>
                                </div>
                            </li>
                            <li class="swiper-slide li_daytask_2">
                                <div class="tb-cell">
                                    <span class="gamelist-pic"><img src="/img/gamecenter/logo_coin.png"  class="img_daytask_logo"/></span>
                                    <h3 class="h3_daytask">每日签到领金币</h3>
                                    <p class="col-pink p_daytask_2">-</p>
                                    <a class="btn-abs a_getdaytask" data-tid="2" style="display: none">进入</a>
                                    <a class="btn-abs btn-grey a_getdaysuced" data-tid="2" style="display: none">已完成</a>
                                </div>
                            </li>
                            <li class="swiper-slide li_daytask_3" style="display: ;">
                                <div class="tb-cell">
                                    <span class="gamelist-pic"><img src="/img/gamecenter/logo_coin.png"  class="img_daytask_logo"/></span>
                                    <h3 class="h3_daytask">-</h3>
                                    <p class="col-pink p_daytask_3">-</p>
                                    <a class="btn-abs a_getdaytask" data-tid="3" style="display: none">进入</a>
                                    <a class="btn-abs btn-grey a_getdaysuced" data-tid="3" style="display: none">已完成</a>
                                </div>
                            </li>
                            <li class="swiper-slide li_daytask_4">
                                <div class="tb-cell">
                                    <span class="gamelist-pic"><img src="/img/gamecenter/logo_coin.png" class="img_daytask_logo" /></span>
                                    <h3 class="h3_daytask">-</h3>
                                    <p class="col-pink p_daytask_4">-</p>
                                    <a class="btn-abs a_getdaytask" data-tid="4" style="display: none">进入</a>
                                    <a class="btn-abs btn-grey a_getdaysuced" data-tid="4" style="display: none">已完成</a>
                                </div>
                            </li>
                            <li class="swiper-slide li_daytask_5">
                                <div class="tb-cell">
                                    <span class="gamelist-pic"><img src="/img/gamecenter/logo_xylb_jb.png?v=2"  class="img_daytask_logo"/></span>
                                    <h3 class="h3_daytask">金币摇一摇，轻松赢奖品</h3>
                                    <p class="col-pink">完成领200金币</p>
                                    <a class="btn-abs a_getdaytask" data-tid="5" style="display: none">领金币</a>
                                    <a class="btn-abs btn-grey a_getdaysuced" data-tid="5" style="display: none">已完成</a>
                                    <a class="btn-abs btn-abs-sml a_getdaytaskaward" data-tid="5" style="display: none">领200金币</a>
                                </div>
                            </li>
                            <li class="swiper-slide" id="li_daytask_more">
                                <div class="gamelist-toggle-inner">
                                    <p>还有更多金币等你领取</p>
                                    <a class="btn-sml" href="/h5/getgold">更多任务</a>
                                </div>
                            </li>
                        </ul>
                        <div class="gamelist-toggle-dots" id="div_daytask_toggle"></div>
                    </div>
                </div>
            </section>
            <div class="bd bd-prize">
                <div class="prizebox">
                    <h2 class="mission-h">金币兑奖品</h2>
                    <div class="prize-top">
                        <img src="/img/gamecenter/prize_pic47_p.jpg?v=11"  class="img_goexprize" data-pid="47"/><span class="prize-lbl" style="display: none">已抢光</span>
                    </div>
                    <div class="prize-list">
                        <ul>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic46.jpg?v=11"  class="img_goexprize" data-pid="46"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic43.jpg?v=11"  class="img_goexprize" data-pid="43"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic45.jpg?v=11"  class="img_goexprize" data-pid="45"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic44.jpg?v=11"  class="img_goexprize" data-pid="44"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic24.jpg?v=11"  class="img_goexprize" data-pid="24"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic25.jpg?v=11"  class="img_goexprize" data-pid="25"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic15.jpg?v=11"  class="img_goexprize" data-pid="15" /><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic27.jpg?v=11"  class="img_goexprize" data-pid="27"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic42.jpg?v=11"  class="img_showlb" data-pid="42"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic37.jpg?v=11"  class="img_goexprize" data-pid="37"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <!--<li id="img_showlb"><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic36.jpg?v=7"  data-pid="36"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>-->
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic30.jpg?v=11"  class="img_goexprize" data-pid="30"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic33.jpg?v=11"  class="img_goexprize" data-pid="33"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic22.jpg?v=11"  class="img_goexprize" data-pid="22"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic21.jpg?v=11"  class="img_goexprize" data-pid="21"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <!--<li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic20.jpg?v=10"  class="img_goexprize" data-pid="20"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>-->
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic12.jpg?v=11"  class="img_goexprize" data-pid="12"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic28.jpg?v=11"  class="img_goexprize" data-pid="28"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic13.jpg?v=11"  class="img_goexprize" data-pid="13"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic23.jpg?v=11"  class="img_goexprize" data-pid="23"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic11.jpg?v=11"  class="img_goexprize" data-pid="11"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic10.jpg?v=11"  class="img_goexprize" data-pid="10"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>
                            <!--<li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic38.jpg?v=7"  class="img_goexprize" data-pid="38"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>-->
                            <!--<li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic39.jpg?v=7"  class="img_goexprize" data-pid="39"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>-->
                            <!--<li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic6.jpg?v=7"  class="img_goexprize" data-pid="6"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>-->
                            <!--<li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic41.jpg?v=7"  class="img_goexprize" data-pid="41"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>-->
                            <!--<li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic32.jpg?v=5"  class="img_goexprize" data-pid="32"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>-->
                            <!--<li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic40.jpg?v=7"  class="img_goexprize" data-pid="40"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>-->
                            <!--<li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic31.jpg?v=5"  class="img_goexprize" data-pid="31"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>-->
                            <!--<li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic18.jpg?v=5"  class="img_goexprize" data-pid="18"/></div></li>-->
                            <!--<li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic19.jpg?v=5"  class="img_goexprize" data-pid="19"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>-->
                            <!--<li><div class="prize-list-pic"><img src="/img/gamecenter/prize_pic26.jpg?v=6"  class="img_goexprize" data-pid="26"/><span class="prize-lbl" style="display: none">已抢光</span></div></li>-->
                        </ul>
                    </div>
                </div>
                <ul class="flex btnsbox">
                    <li class="flex-u"><a class="btn btn-2" id="a_openexlist">兑奖记录</a></li>
                    <li class="flex-u"><a class="btn a_recharge">获得金币</a></li>
                </ul>
                <p class="feedback-link"><a href="https://ds.alipay.com/?scheme=alipays%3A%2F%2Fplatformapi%2Fstartapp%3FstartMultApp%3DYES%26appId%3D20000909%26url%3D%252Fwww%252Fmsg.html%253FpublicId%253D2017091508746406%2526msgId%253D201709150874640688c679d0-c70d-479a-ad99-97e07ff3dcb0%2526isZhiZhao%253D">前往生活号反馈问题&gt;</a></p>
            </div>
            <div class="pop-guide-bg" style="display: none;" id="div_guidebg">
                <a class="pop-close" id="a_closepopguide">关闭</a>
                <img src="/img/gamecenter/guide_pic.png?v=1"  />
            </div>
            <div class="fixedbottom" style="display: none;" id="div_col">
                <ul class="fixedbottom-add">
                    <li><a class="fixedbottom-close" id="a_closecol"></a></li>
                    <li><img src="/img/gamecenter/gamecontercol.png"  /></li>
                    <li><p>把“游戏中心-积分游戏”添加到首页</p></li>
                    <li><a class="btn-fb-add" id="a_addcol">立即添加</a></li>
                </ul>
            </div>
            <a href="https://ds.alipay.com/?scheme=alipays%3A%2F%2Fplatformapi%2Fstartapp%3FstartMultApp%3DYES%26appId%3D20000909%26url%3D%252Fwww%252Fmsg.html%253FpublicId%253D2017091508746406%2526msgId%253D201709150874640688c679d0-c70d-479a-ad99-97e07ff3dcb0%2526isZhiZhao%253D" class="feedback-btn"><img src="/img/gamecenter/feedback.png" alt="问题反馈" /></a>
        </div>


        <div class="pop" id="div_everyday_sign" style="display: none;">
            <div class="popwp">
                <div class="pop-tit">
                    <h1>每日签到</h1>
                </div>
                <div class="pop-info pop-sign">
                    <div class="pop-info-tit">
                        <h2>今日第<em class="col-pink"><span id="span_everyday_t">-</span></em>天，<em class="col-pink">连续签到</em>金币更多</h2>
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
<!--            <i class="i-festival-1"></i>
            <i class="i-festival-2"></i>
            <i class="i-festival-3"></i>
            <i class="i-festival-4"></i>
            <i class="i-festival-5"></i>-->
            <div class="pop-lb"  id="div_lb" style="display: ;">
                <div class="pop-lb-handler">
                    <h2 id="h2_gtips">三个相同即中奖</h2>
                    <div class="pop-lb-bonus flex">
                        <div class="flex-u div_lb">
                            <ul id="machine1">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_3.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_22.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_9.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_19.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_17.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_18.png" /></div></li>
                                <!--<li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_12.png"  /></div></li>-->
                                <!--<li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_21.png" /></div></li>-->
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_mystery.png" /></div></li>
                                <!--<li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_16.png" /></div></li>-->
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_8_init.png" class="laba_initimg"/></div></li>
                            </ul>
                        </div>
                        <div class="flex-u div_lb">
                            <ul id="machine2">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_3.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_22.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_9.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_19.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_17.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_18.png" /></div></li>
                                <!--<li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_12.png"  /></div></li>-->
                                <!--<li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_21.png" /></div></li>-->
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_mystery.png" /></div></li>
                                <!--<li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_16.png" /></div></li>-->
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_8_init.png" class="laba_initimg"/></div></li>
                            </ul>
                        </div>
                        <div class="flex-u div_lb">
                            <ul id="machine3">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_3.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_22.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_9.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_19.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_17.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_18.png" /></div></li>
                                <!--<li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_12.png"  /></div></li>-->
                                <!--<li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_21.png" /></div></li>-->
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_mystery.png" /></div></li>
                                <!--<li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_16.png" /></div></li>-->
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_8_init.png" class="laba_initimg"/></div></li>
                            </ul>
                        </div>
                        <a class="lb-btnpic" href="javascript:void(0);" id="a_lbpic" style="display: none;"><img src="" id="img_btnpic"/></a>
                    </div>
                    <div class="pop-lb-bar" id="div_lbbtn">
                        <!--
                            i-lb-bar 默认状态
                            i-lb-bar i-lb-bar-down 下拉状态game-lbl
                            i-lb-bar i-lb-bar-disable 禁用状态
                        -->
                        <i class="i-lb-bar i-lb-bar-disable" id="i_lb"></i>
                        <!--<span class="i-lb-bar-txt">点击</span>-->
                    </div>
                </div>
                <a class="pop-lb-txt flex flex-v flex-pack-center" id="div_centertxt">
                    <p>每天首次摇奖免费</p>
                </a>
                <div class="pop-lb-prize">
                    <h3 class="lb-prize-tit">本周奖品</h3>
                    <p class="lb-prize-abs" id="p_lbabs">今日-人摇奖</p>
                    <ul class="lb-prize-list">
                        <li><!--https://ds.alipay.com/?scheme=alipays%3A%2F%2Fplatformapi%2Fstartapp%3FstartMultApp%3DYES%26appId%3D20000909%26url%3D%252Fwww%252Fmsg.html%253FpublicId%253D2017091508746406%2526msgId%253D201709150874640688c679d0-c70d-479a-ad99-97e07ff3dcb0%2526isZhiZhao%253D-->
                            <a href="alipays://platformapi/startapp?startMultApp=YES&appId=20000042&publicBizType=life_app&followType=PUBLIC&actionType=gotoPublicDetail&direction=PPChat&isPreload=true8&publicDesc=meitaoa&isFollow=0&backPublicTab=1&publicType=U&publicId=2017091508746406&forceFollow=true">
                                <div class="lb-prize-pic" style="background-color:#fdd25f;border:2px solid #f45744;"><img src="/img/gamecenter/lb_p_8_new.png?v=1"  /><i class="i-border"></i></div>
                            </a>
                            <p>iPhone X</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_17.png" /><i class="i-border-2"></i></div>
                            <p>888元红包</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic" ><img src="/img/gamecenter/lb_p_22.png?v=1" /></div>
                            <p>蓝牙耳机</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic" ><img src="/img/gamecenter/lb_p_18.png?v=1" /></div>
                            <p>小米手环2</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic" ><img src="/img/gamecenter/lb_p_9.png?v=1" /></div>
                            <p>蓝牙音箱</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_19.png?v=1" /></div>
                            <p>移动电源</p>
                        </li>
                        <!--                        <li>
                                                    <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_11.png"  /></div>
                                                    <p>淘票票券</p>
                                                </li>-->
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_mystery.png" /></div>
                            <p>神秘奖品</p>
                        </li>
                        <!--                        <li>
                                                    <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_16.png" /></div>
                                                    <p>PPTV券</p>
                                                </li>-->
                        <!--                        <li>
                                                    <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_12.png"  /></div>
                                                    <p>PPTV券</p>
                                                </li>-->
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_3.png" /></div>
                            <p>100-1000金币</p>
                        </li>
                    </ul>
                </div>
                <div class="lb-botbox">
                    <a href="/h5/seesaw-top" class="lb-btn-back">试试全新玩法！</a>
                    <!--<a id="a_backGold" class="lb-btn-back">前往金币专区</a>-->
                    <a class="lb-rule-link a_openlbrule"><i class="i-qa"></i>规则介绍</a>
                </div>
                <a class="lb-close a_closepoplb">关闭</a>
            </div>
            <div id="div_goldlb" class="pop-lb pop-lb-jb" style="display: none;" >
                <div class="pop-lb-handler">
                    <h2>三个相同即中奖</h2>
                    <div class="pop-lb-bonus flex">
                        <div class="flex-u">
                            <ul id="goldmachine1">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_1_init.png"  class="goldlaba_initimg"/></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_2.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_3.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_4.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_5.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_6.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_7.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_8.png"  /></div></li>
                            </ul>
                        </div>
                        <div class="flex-u">
                            <ul id="goldmachine2">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_1_init.png"  class="goldlaba_initimg"/></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_2.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_3.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_4.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_5.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_6.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_7.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_8.png"  /></div></li>
                            </ul>
                        </div>
                        <div class="flex-u">
                            <ul id="goldmachine3">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_1_init.png"  class="goldlaba_initimg"/></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_2.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_3.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_4.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_5.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_6.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_7.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_8.png"  /></div></li>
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
                        <!--<span class="i-lb-bar-txt">点击</span>-->
                    </div>
                </div>
                <a class="pop-lb-txt flex flex-v flex-pack-center" id="div_goldcentertxt">
                    <p>2000金币摇一摇，3个相同中大奖</p>
                </a>
                <div class="pop-lb-prize">
                    <h3 class="lb-prize-tit">本周奖品</h3>
                    <p class="lb-prize-abs" id="p_goldlbabs">今日-人摇奖</p>
                    <ul class="lb-prize-list">
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_1.png"  /><i class="i-border"></i></div>
                            <p>iPad</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_2.png"  /></div>
                            <p>小米手环</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_3.png"  /></div>
                            <p>雷蛇鼠标</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_4.png"  /></div>
                            <p>胶囊耳机</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_5.png"  /></div>
                            <p>蓝牙音箱</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_6.png"  /></div>
                            <p>移动电源</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_7.png"  /></div>
                            <p>闪迪U盘</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_8.png"  /></div>
                            <p>活塞耳机</p>
                        </li>
                    </ul>
                </div>
                <div class="lb-botbox">
                    <a id="a_backScore" class="lb-btn-back">返回积分专区</a>
                    <a class="lb-rule-link a_openlbrule"><i class="i-qa"></i>规则介绍</a>
                </div>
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
                    <div class="pop-imgbox"><img src="/img/gamecenter/zll_login.jpg"   id="img_task"/></div>
                    <div class="pop-btns">
                        <a href="javascript:void(0);" class="btn btn-disable" id="a_gettaskgold">领取金币</a>
                        <a href="javascript:void(0);" class="btn" id="a_downtaskurl">前往查看</a>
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
                        <div class="pop-exc-item-pic"><img src="/img/gamecenter/prize_exc.png" id="img_exprize" ></div>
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
                        <img  id="img_prizelogo"/>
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
                        <img  id="img_lotprizelogo"/>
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
                        <p class="tip" id="p_exinfotip">请仔细填写信息，如有疑问发送邮件至 kefu@mengbaofun.com</p>
                        <div class="pop-btn">
                            <a href="javascript:void(0);" class="btn" id="btn_exchange">确认兑奖</a>
                        </div>
                    </form>
                </div>
                <a href="javascript:void(0);" class="pop-close" id="a_closeexinfo">关闭</a>
            </div>
        </div>

        <div class="pop" id="pop_lbrule" style="display: none;">
            <div class="popwp">
                <div class="pop-tit">
                    <h1>规则介绍</h1>
                </div>
                <div class="pop-info pop-rule">
                    <div class="pop-rule-list">
                        <p>1、用户每日可获得不超过6次的摇奖机会，除免费奖励机会外，需消耗10积分摇奖。</p>
                        <p>2、金币专区不限摇奖次数，每次需消耗2000金币。</p>
                        <p>3、按照100%中奖概率随机出奖，奖品包括数码实物奖品、现金红包、卡券权益、积分乐金币等等，金币奖品99%概率中奖，其它奖品概率低于1%。</p>
                        <p>4、中奖后可立即领奖，或在兑奖记录中查看中奖记录和领奖。</p>
                        <p>5、奖品使用规则依各项奖品说明为准。</p>
                    </div>
                    <div class="pop-btns">
                        <a  class="btn a_closelbrulepop">知道了</a>
                    </div>
                </div>
                <a class="pop-close a_closelbrulepop">关闭</a>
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

        <div class="pop" style="display: <?php
        if ($isblacklist) {
            echo '';
        } else {
            echo 'none';
        }
        ?>;">
            <!-- 黑名单 -->
            <div class="pop-normal">
                <div class="pop-text flex flex-v flex-pack-center">
                    <h3 >温馨提示</h3>
                    <p >因非法获取金币，该账号已被停用</p>
                </div>
                <div class="pop-btns">
                    <a href="javascript:void(0);" class="btn">知道了</a>
                </div>
                <a href="javascript:void(0);" class="pop-close">关闭</a>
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