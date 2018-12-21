<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->css[] = 'css/gamecenter_v2/gamecenter_v2.css';
$bundler->js[] = 'js/gamecenter_v2/gamecenter_v2.js';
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
                        <li>
                                <img src="/img/gamecenter_v2/banner4.png?v=1" />
                        </li>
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
                <div class="u-sign"><a href="javascript:void(0);" class="a_recharge"><i class="i-sign"></i>领金币</a></div>
                <!--<div class="u-sign"><a href="javascript:void(0);" id="btn_opensign"><i class="i-sign"></i>签&nbsp;到</a></div>-->
            </section>
            <section class="module " id="sec_modgame">
                <div class="mod-tit">
                    <h3>游戏赢金币</h3>
                </div>
                <div id="modGame" class="mod-game swiper-container">
                    <ul class="swiper-wrapper">
                        <li class="swiper-slide li_goluckypets">
                            <div class="mod-game-tit">
                                <h4>幸运萌宠：猜小动物金币翻倍赚</h4>
                                <a class="btn-list">进入</a>
                            </div>
                            <div class="mod-game-txtpic">
                                <!-- <img src="/img/gamecenter/logo_waimai.png?v=2"  /> -->
                                <i class="i-ani-ban-5"></i>
                            </div>
                        </li>
                        <li class="swiper-slide li_xiaofeiji">
                            <div class="mod-game-tit">
                                <h4>小飞鸡：刺激好玩闯关停不下来</h4>
                                <a class="btn-list">进入</a>
                            </div>
                            <div class="mod-game-txtpic">
                                <!-- <img src="/img/gamecenter/logo_waimai.png?v=2"  /> -->
                                <i class="i-ani-ban-7"></i>
                            </div>
                        </li>
<!--                        <li class="swiper-slide li_gowaimai">-->
<!--                            <div class="mod-game-tit">-->
<!--                                <h4>送外卖：完成游戏必送金币</h4>-->
<!--                                <a class="btn-list">进入</a>-->
<!--                            </div>-->
<!--                            <div class="mod-game-txtpic">-->
<!--                                 <img src="/img/gamecenter/logo_waimai.png?v=2"  /> -->
<!--                                <i class="i-ani-ban-2"></i>-->
<!--                            </div>-->
<!--                        </li>-->
                        <li class="swiper-slide li_gopaopaotang">
                            <div class="mod-game-tit">
                                <h4>炮炮堂：千万金币悬赏杀皇帝</h4>
                                <a class="btn-list">进入</a>
                            </div>
                            <div class="mod-game-txtpic">
                                <!-- <img src="/img/gamecenter/logo_monster.png"  /> -->
                                <i class="i-ani-ban-3"></i>
                            </div>
                        </li>
<!--                        <li class="swiper-slide li_goseesaw">-->
<!--                            <div class="mod-game-tit">-->
<!--                                <h4>跷跷板：集星星冲顶抢千万金币</h4>-->
<!--                                <a class="btn-list">进入</a>-->
<!--                            </div>-->
<!--                            <div class="mod-game-txtpic">-->
<!--                                <i class="i-ani-ban-4"></i>-->
<!--                            </div>-->
<!--                        </li>-->
                        <li class="swiper-slide li_gogoldlaba">
                            <div class="mod-game-tit">
                                <h4>幸运摇奖：超高概率中奖品</h4>
                                <a class="btn-list">进入</a>
                            </div>
                            <div class="mod-game-txtpic">
                                <!-- <img src="/img/gamecenter/logo_xylb.png?v=2"  /> -->
                                <i class="i-ani-ban-1"></i>
                            </div>
                        </li>
<!--                        <li class="swiper-slide li_golb">-->
<!--                            <div class="mod-game-tit">-->
<!--                                <h4>幸运摇奖：100%中金币</h4>-->
<!--                                <a class="btn-list">进入</a>-->
<!--                            </div>-->
<!--                            <div class="mod-game-txtpic">-->
<!--                                 <img src="/img/gamecenter/logo_xylb.png?v=2"  /> -->
<!--                                <i class="i-ani-ban-1"></i>-->
<!--                            </div>-->
<!--                        </li>-->
<!--                         <li class="swiper-slide li_gofootball">
                            <div class="mod-game-tit">
                                <h4>带球过人：好球技上榜赢金币</h4>
                                <a class="btn-list">进入</a>
                            </div>
                            <div class="mod-game-txtpic">
                                <i class="i-ani-ban-6"></i>
                            </div>
                        </li> -->
                    </ul>
                    <aside class="anounce anounce-index">
                        <ul style="display:; top: 0px; position: relative;" id="ul_anounce">
                        </ul>
                    </aside>
                </div>

                <div id="modApp" class="mod-app swiper-container" style="display: none;">
                    <ul class="swiper-wrapper">
<!--                        <li class="swiper-slide li_appgame_guide">-->
<!--                            <div class="mod-app-logo">-->
<!--                                <img src="/img/gamecenter_v2/logo_coinnav.png"  class="img_appgame_guide" />-->
<!--                                <i class="mod-ani-border"></i>-->
<!--                            </div>-->
<!--                            <div class="mod-app-txt">-->
<!--                                <h4 class="title_appgame_guide">你有未领取的金币<i class="mod-red-dot"></i></h4>-->
<!--                                <p class="p_appgame_guide">-</p>-->
<!--                            </div>-->
<!--                            <a class="btn-list a_goappgame_guide">免费获得</a>-->
<!--                        </li>-->
                        <li class="swiper-slide li_gosign">
                            <div class="mod-app-logo"><img src="/img/gamecenter_v2/logo_sign.png"  /></div>
                            <div class="mod-app-txt">
                                <h4>每日签到</h4>
                                <p>连续签到金币翻倍送</p>
                            </div>
                            <a class="btn-list" >进入</a>
                        </li>
                        <li class="swiper-slide li_gogoldlaba">
                            <div class="mod-app-logo"><img src="/img/gamecenter_v2/logo_goldlaba.png"  /></div>
                            <div class="mod-app-txt">
                                <h4>金币摇奖</h4>
                                <p>金币摇一摇，轻松赢奖品</p>
                            </div>
                            <a class="btn-list" >进入</a>
                        </li>
                        <li class="swiper-slide li_golottery">
                            <div class="mod-app-logo"><img src="/img/gamecenter_v2/logo_lottery.png"  /></div>
                            <div class="mod-app-txt">
                                <h4>来抽奖</h4>
                                <!-- <h4>来抽奖<em>小小积分，大大实惠</em></h4> -->
                                <p>小小积分，大大实惠</p>
                            </div>
                            <a class="btn-list" >进入</a>
                        </li>
                    </ul>
                </div>
            </section>
            <div class="module">
                <div class="mod-tit">
                    <h3>金币抽奖品</h3>
                </div>
                <div class="mod-prolist">
                    <ul class="mod-pro-list">
                        <li class="li_goexprize" data-pid="15">
                            <div class="mod-pro-pic">
                                <img src="/img/gamecenter_v2/prize_pic15.jpg" />
                                <i class="i-lbl-hot">热门</i>
                                <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>
                            </div>
                            <div class="mod-pro-txt">
                                <h4>iPhone X</h4>
<!--                                <p>96880000金币</p>-->
                                <!-- <p class="mod-pro-del"><del>360000</del>金币</p> -->
                            </div>
                        </li>
<!--                        <li class="li_goexprize" data-pid="54">-->
<!--                            <div class="mod-pro-pic">-->
<!--                                <img src="/img/gamecenter_v2/prize_pic54.jpg?v=7" />-->
<!--                                <i class="i-lbl-discount">折扣</i>-->
<!--                                <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>-->
<!--                            </div>-->
<!--                            <div class="mod-pro-txt">-->
<!--                                <h4>诺梵巧克力</h4>-->
<!--                                <p>150000金币</p>-->
<!--                                 <p class="mod-pro-del"><del>300000</del>金币</p>-->
<!--                            </div>-->
<!--                        </li>-->
                        <li class="li_goexprize" data-pid="53">
                            <div class="mod-pro-pic">
                                <img src="/img/gamecenter_v2/prize_pic53.jpg" />
                                <i class="i-lbl-discount">折扣</i>
                                <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>
                            </div>
                            <div class="mod-pro-txt">
                                <h4>优酷15元满减券</h4>
                                <p>2000金币</p>
                                 <p class="mod-pro-del"><del>15000</del>金币</p>
                            </div>
                        </li>
<!--                        <li class="li_goexprize" data-pid="24">-->
<!--                            <div class="mod-pro-pic">-->
<!--                                <img src="/img/gamecenter_v2/prize_pic24.jpg" />-->
<!--                                <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>-->
<!--                            </div>-->
<!--                            <div class="mod-pro-txt">-->
<!--                                <h4>10元话费</h4>-->
<!--                                <p>100000金币</p>-->
<!--                            </div>-->
<!--                        </li>-->
<!--                        <li class="li_goexprize" data-pid="25">-->
<!--                            <div class="mod-pro-pic">-->
<!--                                <img src="/img/gamecenter_v2/prize_pic25.jpg" />-->
<!--                                <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>-->
<!--                            </div>-->
<!--                            <div class="mod-pro-txt">-->
<!--                                <h4>20元话费</h4>-->
<!--                                <p>200000金币</p>-->
<!--                            </div>-->
<!--                        </li>-->
                        <li class="li_goexprize" data-pid="49">
                            <div class="mod-pro-pic">
                                <img src="/img/gamecenter_v2/prize_pic49.jpg?v=3" />
                                <i class="i-lbl-discount">折扣</i>
                                <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>
                            </div>
                            <div class="mod-pro-txt">
                                <h4>2元流量券</h4>
                                <p>1000金币</p>
                                <p class="mod-pro-del"><del>3000金币</del></p>
                            </div>
                        </li>
                        <li class="li_goexprize" data-pid="27">
                            <div class="mod-pro-pic">
                                <img src="/img/gamecenter_v2/prize_pic27.jpg" />
                                <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>
                            </div>
                            <div class="mod-pro-txt">
                                <h4>Apple iPad 128G</h4>
<!--                                <p>34880000金币</p>-->
                            </div>
                        </li>
                        <li class="li_goexprize" data-pid="10">
                            <div class="mod-pro-pic">
                                <img src="/img/gamecenter_v2/prize_pic10.jpg" />
                                <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>
                            </div>
                            <div class="mod-pro-txt">
                                <h4>小米活塞耳机</h4>
<!--                                <p>390000金币</p>-->
                            </div>
                        </li>
                        <li class="li_goexprize" data-pid="23">
                            <div class="mod-pro-pic">
                                <img src="/img/gamecenter_v2/prize_pic23.jpg" />
                                <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>
                            </div>
                            <div class="mod-pro-txt">
                                <h4>闪迪酷晶U盘16G</h4>
<!--                                <p>499000金币</p>-->
                            </div>
                        </li>
                        <li class="li_goexprize" data-pid="13">
                            <div class="mod-pro-pic">
                                <img src="/img/gamecenter_v2/prize_pic13.jpg" />
                                <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>
                            </div>
                            <div class="mod-pro-txt">
                                <h4>小米移动电源</h4>
<!--                                <p>590000金币</p>-->
                            </div>
                        </li>
<!--                        <div id="div_moreprize" style="display: none;">-->
                            <li class="li_goexprize" data-pid="12">
                                <div class="mod-pro-pic">
                                    <img src="/img/gamecenter_v2/prize_pic12.jpg" />
                                    <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>
                                </div>
                                <div class="mod-pro-txt">
                                    <h4>小米蓝牙音箱</h4>
<!--                                    <p>790000金币</p>-->
                                </div>
                            </li>
<!--                            <li class="li_goexprize" data-pid="50">-->
<!--                                <div class="mod-pro-pic">-->
<!--                                    <img src="/img/gamecenter_v2/prize_pic50.jpg" />-->
<!--                                    <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>-->
<!--                                </div>-->
<!--                                <div class="mod-pro-txt">-->
<!--                                    <h4>小米体重秤</h4>-->
<!--                                    <p>1140000金币</p>-->
<!--                                </div>-->
<!--                            </li>-->
                            <li class="li_goexprize" data-pid="22">
                                <div class="mod-pro-pic">
                                    <img src="/img/gamecenter_v2/prize_pic22.jpg" />
                                    <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>
                                </div>
                                <div class="mod-pro-txt">
                                    <h4>小米手环2</h4>
<!--                                    <p>1490000金币</p>-->
                                </div>
                            </li>
<!--                            <li class="li_goexprize" data-pid="33">-->
<!--                                <div class="mod-pro-pic">-->
<!--                                    <img src="/img/gamecenter_v2/prize_pic33.jpg" />-->
<!--                                    <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>-->
<!--                                </div>-->
<!--                                <div class="mod-pro-txt">-->
<!--                                    <h4>泰迪熊玩偶</h4>-->
<!--                                    <p>890000金币</p>-->
<!--                                </div>-->
<!--                            </li>-->
<!--                            <li class="li_goexprize" data-pid="37">-->
<!--                                <div class="mod-pro-pic">-->
<!--                                    <img src="/img/gamecenter_v2/prize_pic37.jpg" />-->
<!--                                    <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>-->
<!--                                </div>-->
<!--                                <div class="mod-pro-txt">-->
<!--                                    <h4>德芙心型礼盒装</h4>-->
<!--                                    <p>899000金币</p>-->
<!--                                </div>-->
<!--                            </li>-->
<!--                            <li class="li_goexprize" data-pid="51">-->
<!--                                <div class="mod-pro-pic">-->
<!--                                    <img src="/img/gamecenter_v2/prize_pic51.jpg" />-->
<!--                                    <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>-->
<!--                                </div>-->
<!--                                <div class="mod-pro-txt">-->
<!--                                    <h4>欧莱雅爆款口红</h4>-->
<!--                                    <p>1250000金币</p>-->
<!--                                </div>-->
<!--                            </li>-->
                            <li class="li_goexprize" data-pid="21">
                                <div class="mod-pro-pic">
                                    <img src="/img/gamecenter_v2/prize_pic21.jpg" />
                                    <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>
                                </div>
                                <div class="mod-pro-txt">
                                    <h4>Razer雷蛇鼠标</h4>
<!--                                    <p>1490000金币</p>-->
                                </div>
                            </li>
                            <li class="li_goexprize" data-pid="30">
                                <div class="mod-pro-pic">
                                    <img src="/img/gamecenter_v2/prize_pic30.jpg" />
                                    <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>
                                </div>
                                <div class="mod-pro-txt">
                                    <h4>小米蓝牙耳机</h4>
<!--                                    <p>1690000金币</p>-->
                                </div>
                            </li>
<!--                            <li class="li_goexprize" data-pid="52">-->
<!--                                <div class="mod-pro-pic">-->
<!--                                    <img src="/img/gamecenter_v2/prize_pic52.jpg" />-->
<!--                                    <i class="i-lbl-sellout i_sellout" style="display: none">已抢光</i>-->
<!--                                </div>-->
<!--                                <div class="mod-pro-txt">-->
<!--                                    <h4>雷蛇键盘</h4>-->
<!--                                    <p>3190000金币</p>-->
<!--                                </div>-->
<!--                            </li>-->
<!--                        </div>-->
                    </ul>
<!--                    <p class="mod-listmore"><a id="a_moreprize">查看更多奖品</a></p>-->
                </div>
                <section class="mod-bot">
                    <div class="mod-btns">
                        <a class="btn-mod btn-mod-1" id="a_openexlist">兑奖记录</a>
                        <a class="btn-mod a_recharge">获得金币</a>
                    </div>
                    <p class="mod-bot-link"><a href="alipays://platformapi/startapp?startMultApp=YES&appId=20000042&publicBizType=life_app&followType=PUBLIC&actionType=gotoPublicDetail&direction=PPChat&isPreload=true8&publicDesc=meitaoa&isFollow=0&backPublicTab=1&publicType=U&publicId=2017091508746406&forceFollow=true">前往生活号反馈问题&gt;</a></p>
                </section>
                <div class="pop-guide-bg" style="display: none;" id="div_guidebg">
                    <a class="pop-close" id="a_closepopguide">关闭</a>
                    <img src="/img/gamecenter/guide_pic.png?v=1"  />
                </div>
                <!-- 红包浮层 -->
                <div class="fly-red-packet" style="display: none;" id="div_anipacket">
                    <img src="/img/gamecenter_v2/s_cash_1.png" id="img_anicash"/>
                </div>
                <!-- 小红包 -->
                <div class="fixed-red-packet" style="display: none;" id="d_getrpacket">
                    <i class="fixed-center-redpacket"></i>
                </div>
            </div>
            <div class="fixedbottom" style="display: none;" id="div_col">
                <ul class="fixedbottom-add">
                    <li><a class="fixedbottom-close" id="a_closecol"></a></li>
                    <li><img src="/img/gamecenter/gamecontercol.png"  /></li>
                    <li><p>把“游戏中心-积分游戏”添加到首页</p></li>
                    <li><a class="btn-fb-add" id="a_addcol">立即添加</a></li>
                </ul>
            </div>
            <a href="alipays://platformapi/startapp?startMultApp=YES&appId=20000042&publicBizType=life_app&followType=PUBLIC&actionType=gotoPublicDetail&direction=PPChat&isPreload=true8&publicDesc=meitaoa&isFollow=0&backPublicTab=1&publicType=U&publicId=2017091508746406&forceFollow=true" class="feedback-btn"><img src="/img/gamecenter/feedback.png" alt="问题反馈" /></a>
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
            <div class="pop-lb"  id="div_lb" style="display: none;">
                <!-- 红包 -->
                <div class="pop-lb-hongbao" id="div_lbpacket" style="display: none;">
                    <i class="little-red-packet"></i>
                </div>
                <div class="pop-lb-handler">
                    <!--<h2 id="h2_gtips">三个相同即中奖</h2>-->
                    <div class="pop-lb-notice">
                        <ul id="ul_lb_anounce" style="display:; top: 0px; position: relative;">
                        </ul>
                    </div>
                    <div class="pop-lb-bonus flex">
                        <div class="flex-u div_lb">
                            <ul id="machine1">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_3.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_28.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_30.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_19.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_29.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_18.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_mystery.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_8_init.png" class="laba_initimg"/></div></li>
                            </ul>
                        </div>
                        <div class="flex-u div_lb">
                            <ul id="machine2">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_3.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_28.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_30.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_19.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_29.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_18.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_mystery.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_8_init.png" class="laba_initimg"/></div></li>
                            </ul>
                        </div>
                        <div class="flex-u div_lb">
                            <ul id="machine3">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_3.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_28.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_30.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_19.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_29.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_p_18.png" /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_mystery.png" /></div></li>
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
                        <li>
                            <a href="alipays://platformapi/startapp?startMultApp=YES&appId=20000042&publicBizType=life_app&followType=PUBLIC&actionType=gotoPublicDetail&direction=PPChat&isPreload=true8&publicDesc=meitaoa&isFollow=0&backPublicTab=1&publicType=U&publicId=2017091508746406&forceFollow=true">
                                <div class="lb-prize-pic" style="background-color:#fdd25f;border:2px solid #f45744;"><img src="/img/gamecenter/lb_p_8_new.png?v=1"  /><i class="i-border"></i></div>
                            </a>
                            <p>iPhone X</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic" ><img src="/img/gamecenter/lb_p_18.png?v=1" /></div>
                            <p>小米手环2</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_19.png?v=1" /></div>
                            <p>移动电源</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_p_28.png" /></div>
                            <p>诺梵巧克力</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic" ><img src="/img/gamecenter/lb_p_29.png" /></div>
                            <p>优酷满减券</p>
                        </li>
                        <li>
                            <div class="lb-prize-pic" ><img src="/img/gamecenter/lb_p_30.png" /></div>
                            <p>机票直减券</p>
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
                    <a href="<?php if(isset($_COOKIE['userid']) && ($_COOKIE['userid']%2 == 1)){
                        echo 'https://game.mengbaofun.com/h5/football';
                    } else {
                        echo 'https://game.mengbaofun.com/egret/xiaofeiji';
                    } ?>" class="lb-btn-back">试试全新玩法！</a>
                    <!--<a id="a_backGold" class="lb-btn-back">前往金币专区</a>-->
                    <a class="lb-rule-link a_openlbrule"><i class="i-qa"></i>规则介绍</a>
                </div>
                <a class="lb-close a_closepoplb">关闭</a>
            </div>
            <div id="div_goldlb" class="pop-lb pop-lb-jb" style="display: ;" >
                <div class="pop-lb-handler">
                    <h2>三个相同即中奖</h2>
                    <div class="pop-lb-bonus flex">
                        <div class="flex-u">
                            <ul id="goldmachine1">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_11_init.png"  class="goldlaba_initimg"/></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_2.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_3.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_10.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_5.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_6.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_7.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_8.png"  /></div></li>
                            </ul>
                        </div>
                        <div class="flex-u">
                            <ul id="goldmachine2">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_11_init.png"  class="goldlaba_initimg"/></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_2.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_3.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_10.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_5.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_6.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_7.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_8.png"  /></div></li>
                            </ul>
                        </div>
                        <div class="flex-u">
                            <ul id="goldmachine3">
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_11_init.png"  class="goldlaba_initimg"/></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_2.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_3.png"  /></div></li>
                                <li><div class="pop-lb-bonus-pic"><img src="/img/gamecenter/lb_jb_10.png"  /></div></li>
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
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_11.png"  /><i class="i-border"></i></div>
                            <p>iPhone</p>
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
                            <div class="lb-prize-pic"><img src="/img/gamecenter/lb_jb_10.png"  /></div>
                            <p>蓝牙耳机</p>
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
<!--                <div class="lb-botbox" >-->
<!--                    <a id="a_backScore" class="lb-btn-back">返回积分专区</a>-->
<!--                    <a class="lb-rule-link a_openlbrule"><i class="i-qa"></i>规则介绍</a>-->
<!--                </div>-->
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
                    <div class="pop-imgbox"><img id="img_task"/></div>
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
                        <div class="pop-exc-item-pic"><img id="img_exprize" ></div>
                        <h3 id="h3_exprizename">-</h3>
                        <p class="pop-exc-item-price" id="p_exneedgold">-</p>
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
            <div class="pop-normal-2">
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
            <div class="pop-normal-2">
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
    <script src="/js/lib/swipe.js"></script>
    <script src="/js/lib/jquery-1.8.3.min.js"></script>
    <script src="/js/lib/jquery.slotmachine.js"></script>
    <script src="/js/lib/fastclick.js"></script>
    <?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?> 