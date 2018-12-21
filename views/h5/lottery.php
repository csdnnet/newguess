<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->css[] = 'css/lottery/lottery.css';
$bundler->js[] = 'js/lottery/lottery.js';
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
        <script>var json_ua;</script>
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
        <title>蚂蚁会员抽奖专区</title>
        <?php $this->head() ?>
    </head>
    <body ontouchstart="">

        <div class="vip" id="div_poplottery">
            <section class="vip-lottery" >
                <div class="vip-lottery-result">
                    <!-- <p v-text="'今日' + game_total_drawnum + '人抽奖'"></p> -->
                    <p v-html="'今日剩余<strong>' + (free_num_left + score_num_left) + '</strong>次机会'">
                        <!--                        <ul id="ul_anounce" style="top: 0px; position: relative;">
                                                    <li  v-for="item in items" v-html="item.msg"></li>
                                                </ul>-->
                    </p>
                </div>
                <div class="vip-lottery-wp" >
                    <!-- 图片数字代表id  lottery-unit-1 代表位置 -->
                    <ul class="vip-lottery-list" id="ul_lottery" >
                        <li class="lottery-unit lottery-unit-1" v-bind:class="{on:(index==1)}">
                            <div class="vip-lottery-box">
                                <img src="/img/lottery/vip_lottery_1.png?v=3" />
                                888元现金红包
                            </div>
                        </li>
                        <li class="lottery-unit lottery-unit-2" v-bind:class="{on:(index==2)}">
                            <div class="vip-lottery-box">
                                <img src="/img/lottery/vip_lottery_2.png?v=4" />
                                樟子松毛绒公仔
                            </div>
                        </li>
                        <li class="lottery-unit lottery-unit-3" v-bind:class="{on:(index==3)}">
                            <div class="vip-lottery-box">
                                <img src="/img/lottery/vip_lottery_3.png?v=4" />
                                10万保额少儿险
                            </div>
                        </li>
                        <li class="lottery-unit lottery-unit-8" v-bind:class="{on:(index==8)}">
                            <div class="vip-lottery-box">
                                <img src="/img/lottery/vip_lottery_4.png?v=3" />
                                国内机票直减券
                            </div>
                        </li>
                        <li class="vip-lottery-btn-li" id="li_lottery_btn" @click="draw">
                            <div class="vip-lottery-box" v-bind:class="{'vip-lottery-box-disable':click||((free_num_left + score_num_left)===0)}">
                                <p>立即<br/>抽奖<em v-text="lotuse" v-show="(lotuse!='')"></em></p>
                            </div>
                        </li>
                        <li class="lottery-unit lottery-unit-4" v-bind:class="{on:(index==4)}">
                            <div class="vip-lottery-box">
                                <img src="/img/lottery/vip_lottery_5.png?v=3" />
                                信用住酒店红包
                            </div>
                        </li>
                        <li class="lottery-unit lottery-unit-7" v-bind:class="{on:(index==7)}">
                            <div class="vip-lottery-box">
                                <img src="/img/lottery/vip_lottery_6.png?v=4" />
                                麦斯威尔经典咖啡
                            </div>
                        </li>
                        <li class="lottery-unit lottery-unit-6" v-bind:class="{on:(index==6)}">
                            <div class="vip-lottery-box">
                                <img src="/img/lottery/vip_lottery_7.png?v=3" />
                                谢谢参与<span v-show="whiteListShow === true"> (能量 +1)</span>
                            </div>
                        </li>
                        <li class="lottery-unit lottery-unit-5" v-bind:class="{on:(index==5)}">
                            <div class="vip-lottery-box">
                                <img src="/img/lottery/vip_lottery_8.png?v=4" />
                                天猫超市满减券
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="vip-lottery-aside">
                    <p><a @click="gorecord">中奖记录</a>|<a @click="showrule">抽奖规则</a></p>
                    <!-- <p v-show="status==0"><a @click="gorecord">中奖记录</a>|<a @click="showrule">抽奖规则</a></p> -->
                    <!-- <p v-show="status==1" v-text="('恭喜抽中' + getprizename)"></p> -->
                    <!--<p v-show="status==2">获得1次免费抽奖的机会<a @click="show">详细 &gt;</a></p>//每天免费抽奖，剩余2次机会-->
                </div>
            </section>
            <section class="vip-ubox" >
                <h1>更多奖品兑取</h1>
                <div id="linkGame" class="vip-linkgame swiper-container">
                    <ul class="swiper-wrapper">
                        <li class="swiper-slide" v-for="banner in banners">
                            <a @click="goadlink($event,banner.ad_link)" :data-href="banner.ad_link"><img :src="banner.ad_pic" class="banner_img" /></a>
                        </li>
                    </ul>
                    <div class="vip-linkgame-dots"></div>
                </div>
            </section>
            <section class="vip-ubox" >
                <h1>中奖记录</h1>
                <p class="vip-record-subtit" v-text="'今日' + game_total_drawnum + '人抽奖'" id="prize_scroll"></p>
                <div class="vip-record">
                    <ul class="vip-record-list" id="ul_anouncelist" style="top: 0px; position: relative;">
                        <li  v-for="item in items" >恭喜<span v-html="item.msg"></span></li>
                    </ul>
                </div>
            </section>

            <!-- <section class="vip-ubox vip-gamesbox" style="display:none;">
                    <h1>金币游戏</h1>
                    <div class="vip-games">
                        <div class="gamelist">
                            <ul class="tb-ul">
                                <li>
                                    <div class="tb-cell">
                                        <span class="gamelist-pic"><img src="/img/lottery/logo_laba.png" /></span>
                                        <h3>幸运摇奖<em class="game-lbl lbl-org">每天免费抽奖</em></h3>
                                        <p>三个相同则中奖，100%得金币</p>
                                        <a class="btn-abs" href="/h5/guess?showlb=ture">进入</a>
                                    </div>
                                </li>
                                <li>
                                    <div class="tb-cell">
                                        <span class="gamelist-pic"><img src="/img/lottery/logo_guess.png" /></span>
                                        <h3>猜一猜<em class="game-lbl">奖励高达50倍</em></h3>
                                        <p>看走势猜结果，超高概率中奖</p>
                                        <a class="btn-abs" href="/h5/gameguess">进入</a>
                                    </div>
                                </li>
                                <li>
                                    <div class="tb-cell">
                                        <span class="gamelist-pic"><img src="/img/lottery/logo_monster.png" /></span>
                                        <h3>炮炮堂<em class="game-lbl">大奖15万金币</em></h3>
                                        <p>打怪物赚金币，打得多赚得多</p>
                                        <a class="btn-abs" href="/h5/paopaotang">进入</a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </section> -->

            <!-- <div class="guide-pop" id="div_guide" v-show="isShow" style="display: none;">
                    <i class="pop-close" @click="hide"></i>
                    <img src="/img/lottery/guide_pic.png" />
                </div> -->

            <!-- 888广播飘 -->
            <div class="poptxt" style="display: none;" id="div_announce">
                <p id="p_announce"></p> <!-- style="position: relative; left: 0px;" -->
            </div>
            
            <!-- 集能量领奖品 -->
            <aside class="fixed-prize-energy" id="prize_energy" @click="btnCollectEnergy" v-show="whiteListShow === true">
                <!-- 有动画 ani-prize-energy 无动画 static-prize-energy -->
                <i :class=" aniPrizeEnergy === true ? 'ani-prize-energy' : 'static-prize-energy' "></i>
            </aside>

            <!-- 能量 +1 蚂蚁飘 -->
            <div class="fly-get-energy" style="display: none;" id="ani_ans">
                <img src="/img/lottery/sj_fly_ant.png" />
            </div>
        </div>

        <!-- 集能量周任务 弹窗 -->
        <div class="pop" style="display: none;" id="energyPop" v-show="showEnergyPop">
            <div class="pop-wp pop-wp-energy">
                <div class="pop-title">
                    <h2>集能量抢奖品</h2>
                </div>
                <div class="pop-rulebox pop-energybox">
                    <div class="pop-energybox-img">
                        <img src="/img/lottery/sj_prize_coffee.png" />
                    </div>
                    <div class="pop-energybox-progress">
                        <p class="pop-progress-title">
                            <img src="/img/lottery/sj_prize_name.png" />
                        </p>
                        <div class="pop-progress-box">
                             <!-- width: 100%; -->
                            <div class="pop-img-wrap" :style="{ width: progressRender + '%' }">
                                <img src="/img/lottery/sj_progress_yellow.png" />
                            </div>
                        </div>
                        <p class="pop-progress-num">近七日已集能量&nbsp;<span><i v-text="progressNum"></i> / 25 </span></p>
                    </div>
                </div>
                <div class="pop-btn pop-energy-btn">
                    <!-- 按鈕灰 btn-gray  -->
                    <a href="#" class="btn btn-big" :class="{ 'btn-gray': btnStyle === 2 || btnStyle === 3 }" v-text="btnText" @click="btnRobPrize"></a>
                    <p class="pop-energy-tips" v-text="activyTips"></p>
                </div>
                <a href="#" class="pop-close" @click="hide">关闭</a>
            </div>
        </div>

        <!-- 活动规则 -->
        <div class="pop"  style="display: none;" id="div_poprule" v-show="isShow">
            <div class="pop-wp">
                <div class="pop-title">
                    <h2>活动规则</h2>
                </div>
                <div class="pop-rulebox">
                    <ol>
                        <li>1、活动时间：2018年3月31日—2018年6月30日。</li>
                        <li>2、活动规则：活动期间大众、黄金、铂金、钻石用户每日有5次抽奖的机会，每次需要消耗10积分抽奖，按照50%中奖概率随机出奖。<em>每晚8点天降888元红包，快喊小伙伴一起来抽奖！</em>具体奖品信息如下：<p>888元支付宝红包：无使用门槛，可拆分使用</p><p>樟子松毛绒公仔：默认款式，中奖15天内发货</p><p>麦斯威尔经典咖啡：原味咖啡7条*13g/盒，中奖15天内发货</p>
                        <p>10万保额少儿险：限首次加入用户使用</p><p>10元酒店信用住红包</p><p>15元国内机票直减券</p><p>15元天猫超市代金券：满88元可减15元</p></li>
                        <li>3、活动同一用户：同一支付宝账号、身份证、实名认证、终端设备、手机号等均视为同一用户条件。</li>
                        <li>4、奖品查询：中奖后若要查看，以每次抽奖领取页展示为准。</li>
                        <li>5、奖品规则：依各项奖品说明为准，中奖后15个工作日内未登记有效信息的，视作放弃本次中奖</li>
                    </ol>
                </div>
                <div class="pop-btn">
                    <a class="btn btn-big a_popcloserule" @click="hide">知道了</a>
                </div>
                <a class="pop-close a_popcloserule" @click="hide">关闭</a>
            </div>
        </div>
    
        <!-- 填写收货地址 弹窗 -->
        <div class="pop" style="display: none;"  id="div_exchangeinfo" v-show="isShow">
            <div class="pop-wp">
                <div class="pop-title">
                    <h2>请填写联系方式</h2> <!-- 恭喜中奖 -->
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
                    <!-- <p class="tip">声明：收件信息仅用于奖品邮寄，不会用于它处，请放心填写</p> -->
                    <p class="tip">实物奖品将于15天内安排寄出，敬请留意来电</p>
                </form>
                <div class="pop-btn">
                    <a class="btn btn-big" @click="exchange">确认信息</a>
                </div>
                <a class="pop-close" @click="hide">关闭</a>
            </div>
        </div>

        <!-- 恭喜中奖 弹窗 -->
        <div class="pop" style="display: none;" id="div_popgetprize" v-show="isShow">
            <div class="pop-bonus">
                <div class="pop-bonus-show">
                    <img v-bind:src="imglotprize" />
                </div>
                <div class="pop-bonus-txt flex flex-v flex-pack-center">
                    <h3 v-html="('恭喜获得&nbsp;' + showPrizeName)"></h3>
                    <p v-text="sucextitle"></p>
                </div>
                <div class="pop-btn">
                    <a class="btn btn-line" @click="desurlfun" v-text="btninfo" v-show="showWinLook&&(!isa)">立即查看</a>
                    <a class="btn" @click="shareprize" v-show="showShareBtn">分享更好运</a>
                </div>
                <a class="pop-close" @click="hide">关闭</a>
            </div>
        </div>

        <!-- 谢谢参与 弹窗 -->
        <div class="pop" style="display:none;" id="thanks_Join_pop" v-show="showThanksPop">
            <div class="pop-normal pop-normal-2" >
                <div class="pop-tit pop-tit-gift">
                    <h2>很遗憾，未中奖</h2>
                </div>
                <div class="pop-text-pic flex flex-v flex-pack-center">
                    <p v-text="thankLittleText">获得积分乐100金币，可兑奖品</p>
                    <img v-bind:src="thankJoinImg" />
                    <div class="pop-btn">
                        <a class="btn" @click="btnGoNow" v-text="btnThankText"></a>
                    </div>
                </div>
                <a class="pop-close" @click="btnCloseThanks">关闭</a>
            </div>
        </div>

        <!-- 积分不足 弹窗 -->
        <div class="pop" style="display: none;" id="div_popnoscore" v-show="showNoScorePop">
            <div class="pop-normal">
                <div class="pop-text flex flex-v flex-pack-center">
                    <h3>积分不足</h3>
                    <p>使用支付宝赚取积分</p>
                </div>
                <div class="pop-btn">
                    <a class="btn" @click="btnEarnScores">赚取积分</a>
                    <!-- <p class="pop-btn-link"><a @click="goguess">前往积分乐玩金币小游戏&gt;</a></p> -->
                </div>
                <a class="pop-close" @click="hide">关闭</a>
            </div>
        </div>
        
        <!-- 网络不稳定 -->
        <div class="pop" style="display: none;" id="div_poperror" v-show="isShow">
            <div class="pop-normal">
                <div class="pop-text flex flex-v flex-pack-center">
                    <h3 ref="p_errortitles" v-text="title"></h3>
                    <p ref="p_errorcons" v-text="cons"></p>
                </div>
                <div class="pop-btn">
                    <a class="btn" @click="hide">知道了</a>
                </div>
                <a class="pop-close" @click="hide">关闭</a>
            </div>
        </div>
        <script src="/js/lib/vue.min.js"></script>
        <script src="/js/lib/velocity.min.js"></script>
        <script src="/js/lib/vue-resource.min.js"></script>
        <script src="/js/lib/fastclick.js"></script>
        <script src="/js/lib/swipe.js"></script>
        <script src="/js/lib/ua_megnbaofun.js"></script>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?> 