<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->css[] = 'css/gamecenter_v2/gamecenter_v2.css';
$bundler->js[] = 'js/gamecenter/getgold.js';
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
                        title: '获得金币',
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
        <?php $this->head() ?>
    </head>
    <body ontouchstart="">
        <div class="exchange" style="display: ;" id="div_getgoldpop">
            <section class="exc-hd" style="display: none;">
                <i class="i-coin"></i><span id="span_goldnum">-</span>
                <a  href="/h5/guess?goexchange=true" class="exc-record" id="a_goexchange" style="display: ;">兑换奖品 &gt;</a>
            </section>
            <section class="missionbox" >
                <div class="mission" style="display: none;">
                    <h2 class="title">每日任务</h2>
                    <ul class="mission-list"  id="li_gotask">
                        <li id="li_task_1">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_coin.png"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>使用会员积分兑换</h3>
                                <p>100金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <p class="btn_task_suc" style="display: none;"></p>
                                <a href="javascript:void(0);" class="btn" id="btn_exgold">10积分</a>
                            </div>
                        </li>
                        <li>
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_coin.png"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>每日签到领金币</h3>
                                <p>150-2000金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <p class="btn_task_suc can_scroll" style="display: none;"></p>
                                <a class="btn can_scroll" style="display: none;" id="btn_opensign">领取金币</a>
                                <a class="btn can_scroll btn-disable" style="display: none;" id="btn_sucopensign">已领取</a>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="mission" style="display: none;" id="div_misgametask">
                    <h2 class="title">游戏任务</h2>
                    <ul class="mission-list"   id="ul_gametasklist">
                        <li id="li_task_7" style="display: ;">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_7.png?v=4"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>玩一次大天使之剑</h3>
                                <p>5000金币+幸运摇奖免费1次</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a href="javascript:void(0);" class="btn" id="btn_use_7"  data-id="7" style="display: none;">免费获得</a>
                                <a class="btn btn_task_getaward can_scroll" id="btn_suc_7"  data-id="7" style="display: none;">领5000金币</a>
                                <a class="btn btn-disable btn_task_suc can_scroll" id="btn_getd_7"  data-id="7" style="display: none;">已领取</a>
                            </div>
                        </li>

                        <li id="li_task_12" style="display: ;">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_12.png?v=1"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>玩一次仙灵物语</h3>
                                <p>5000金币+幸运摇奖免费1次</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a href="javascript:void(0);" class="btn" id="btn_use_12"  data-id="12" style="display: none;">免费获得</a>
                                <a class="btn btn_task_getaward can_scroll" id="btn_suc_12"  data-id="12" style="display: none;">领5000金币</a>
                                <a class="btn btn-disable btn_task_suc can_scroll" id="btn_getd_12"  data-id="12" style="display: none;">已领取</a>
                            </div>
                        </li>

                        <li id="li_task_14" style="display: <?php
                        if (!strpos($_SERVER['HTTP_USER_AGENT'], 'Android')) {
                            echo 'none';
                        }
                        ?>;">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_14.png"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>玩一次正统三国</h3>
                                <p>2000金币+幸运摇奖免费1次</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a href="javascript:void(0);" class="btn" id="btn_use_14"  data-id="14" style="display: none;">免费获得</a>
                                <a class="btn btn_task_getaward can_scroll" id="btn_suc_14"  data-id="14" style="display: none;">领2000金币</a>
                                <a class="btn btn-disable btn_task_suc can_scroll" id="btn_getd_14"  data-id="14" style="display: none;">已领取</a>
                            </div>
                        </li>

                        <li id="li_task_18" style="display: <?php
                        if (!strpos($_SERVER['HTTP_USER_AGENT'], 'Android')) {
                            echo 'none';
                        }
                        ?>;">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_18.png"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>玩一次桃花源记</h3>
                                <p>2000金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a href="javascript:void(0);" class="btn" id="btn_use_18"  data-id="18" style="display: none;">免费获得</a>
                                <a class="btn btn_task_getaward can_scroll" id="btn_suc_18"  data-id="18" style="display: none;">领2000金币</a>
                                <a class="btn btn-disable btn_task_suc can_scroll" id="btn_getd_18"  data-id="18" style="display: none;">已领取</a>
                            </div>
                        </li>

                        <li id="li_task_13" style="display: ;">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_13.png?v=1"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>玩一次真神之路</h3>
                                <p>2000金币+幸运摇奖免费1次</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a href="javascript:void(0);" class="btn" id="btn_use_13"  data-id="13" style="display: none;">免费获得</a>
                                <a class="btn btn_task_getaward can_scroll" id="btn_suc_13"  data-id="13" style="display: none;">领2000金币</a>
                                <a class="btn btn-disable btn_task_suc can_scroll" id="btn_getd_13"  data-id="13" style="display: none;">已领取</a>
                            </div>
                        </li>

                        <li id="li_task_10" style="display: <?php
                        if (!strpos($_SERVER['HTTP_USER_AGENT'], 'Android')) {
                            echo 'none';
                        }
                        ?>;">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_xln.png?v=1"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>玩一次杨过与小龙女</h3>
                                <p>2000金币+幸运摇奖免费1次</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a href="javascript:void(0);" class="btn" id="btn_use_10"  data-id="10" style="display: none;">免费获得</a>
                                <a class="btn btn_task_getaward can_scroll" id="btn_suc_10"  data-id="10" style="display: none;">领2000金币</a>
                                <a class="btn btn-disable can_scroll btn_task_suc" id="btn_getd_10"  data-id="10" style="display: none;">已领取</a>
                            </div>
                        </li>

                        <li id="li_task_3">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_2.png?v=1"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>玩一次百战斗斗堂</h3>
                                <p>2000金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a href="javascript:void(0);" class="btn" id="btn_use_3"  data-id="3" style="display: none;">免费获得</a>
                                <a class="btn btn_task_getaward can_scroll" id="btn_suc_3"  data-id="3" style="display: none;">领2000金币</a>
                                <a class="btn btn-disable btn_task_suc can_scroll" id="btn_getd_3"  data-id="3" style="display: none;">已领取</a>
                            </div>
                        </li>

                        <li id="li_task_5">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_5.png"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>玩一次猪来了</h3>
                                <p>2000金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a href="javascript:void(0);" class="btn" id="btn_use_5"  data-id="5" style="display: none;">免费获得</a>
                                <a class="btn btn_task_getaward can_scroll" id="btn_suc_5"  data-id="5" style="display: none;">领2000金币</a>
                                <a class="btn btn-disable can_scroll btn_task_suc" id="btn_getd_5"  data-id="5" style="display: none;">已领取</a>
                            </div>
                        </li>

                        <li id="li_task_15" style="display: ;">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_15.png?v=1"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>玩一次江山美人</h3>
                                <p>1000金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a href="javascript:void(0);" class="btn" id="btn_use_15"  data-id="15" style="display: none;">免费获得</a>
                                <a class="btn btn_task_getaward can_scroll" id="btn_suc_15"  data-id="15" style="display: none;">领1000金币</a>
                                <a class="btn btn-disable can_scroll btn_task_suc" id="btn_getd_15"  data-id="15" style="display: none;">已领取</a>
                            </div>
                        </li>

                        <li id="li_task_19" style="display: <?php
                        if (!strpos($_SERVER['HTTP_USER_AGENT'], 'Android')) {
                            echo 'none';
                        }
                        ?>;">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_19.png?v=1"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>玩一次葫芦娃</h3>
                                <p>1000金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a href="javascript:void(0);" class="btn" id="btn_use_19"  data-id="19" style="display: none;">免费获得</a>
                                <a class="btn btn_task_getaward can_scroll" id="btn_suc_19"  data-id="19" style="display: none;">领1000金币</a>
                                <a class="btn btn-disable can_scroll btn_task_suc" id="btn_getd_19"  data-id="19" style="display: none;">已领取</a>
                            </div>
                        </li>

                        <li id="li_task_4" style="display: none;">
                            <div class="tb-cell mission-logo">
                                <img src="/img/guess/rw_1.png?v=1"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>玩一次口袋德州扑克</h3>
                                <p>1000金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a href="javascript:void(0);" class="btn" id="btn_use_4"  data-id="4" style="display: none;">免费获得</a>
                                <a class="btn btn_task_getaward can_scroll" id="btn_suc_4"  data-id="4" style="display: none;">领1000金币</a>
                                <a class="btn btn-disable can_scroll btn_task_suc" id="btn_getd_4"  data-id="4" style="display: none;">已领取</a>
                            </div>
                        </li>

                        <li id="li_task_6" style="display:;">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_6.png?v=1"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>玩一次口袋斗地主</h3>
                                <p>1000金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a href="javascript:void(0);" class="btn" id="btn_use_6"  data-id="6" style="display: none;">免费获得</a>
                                <a class="btn btn_task_getaward can_scroll" id="btn_suc_6"  data-id="6" style="display: none;">领1000金币</a>
                                <a class="btn btn-disable can_scroll btn_task_suc" id="btn_getd_6"  data-id="6" style="display: none;">已领取</a>
                            </div>
                        </li>
                        
                        <li id="li_task_9" style="display: <?php
                        if (!strpos($_SERVER['HTTP_USER_AGENT'], 'Android')) {
                            echo 'none';
                        }
                        ?>;">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_mhhy.png?v=1"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>玩一次梦幻花园</h3>
                                <p>1000金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a href="javascript:void(0);" class="btn" id="btn_use_9"  data-id="9" style="display: none;">免费获得</a>
                                <a class="btn btn_task_getaward can_scroll" id="btn_suc_9"  data-id="9" style="display: none;">领1000金币</a>
                                <a class="btn btn-disable can_scroll btn_task_suc" id="btn_getd_9"  data-id="9" style="display: none;">已领取</a>
                            </div>
                        </li>
                        
                        <li id="li_task_17" style="display: ;">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_17.png?v=1"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>玩一次青云传</h3>
                                <p>1000金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a href="javascript:void(0);" class="btn" id="btn_use_17"  data-id="17" style="display: none;">免费获得</a>
                                <a class="btn btn_task_getaward can_scroll" id="btn_suc_17"  data-id="17" style="display: none;">领1000金币</a>
                                <a class="btn btn-disable btn_task_suc can_scroll" id="btn_getd_17"  data-id="17" style="display: none;">已领取</a>
                            </div>
                        </li>

                        <li id="li_task_16" style="display: <?php
                        if (!strpos($_SERVER['HTTP_USER_AGENT'], 'Android')) {
                            echo 'none';
                        }
                        ?>;">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_16.png?v=1"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>玩一次龙腾传世</h3>
                                <p>1000金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a href="javascript:void(0);" class="btn" id="btn_use_16"  data-id="16" style="display: none;">免费获得</a>
                                <a class="btn btn_task_getaward can_scroll" id="btn_suc_16"  data-id="16" style="display: none;">领1000金币</a>
                                <a class="btn btn-disable can_scroll btn_task_suc" id="btn_getd_16"  data-id="16" style="display: none;">已领取</a>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="mission" id="div_misothertask">
<!--                    <h2 class="title">其他任务<em></em></h2>-->
                    <ul class="mission-list" id="ul_othertasklist">
                        <li>
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_coin.png"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>分享积分乐给好友</h3>
                                <p>500金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a class="btn can_scroll " id="btn_use_2"  data-id="2" style="display: none;">立即分享</a>
                                <a class="btn btn_task_getaward can_scroll " id="btn_suc_2"  data-id="2" style="display: none;">领500金币</a>
                                <a class="btn btn-disable can_scroll btn_task_suc" id="btn_getd_2"  data-id="2" style="display: none;">已领取</a>
                            </div>
                        </li>
                        <li>
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_coin.png"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>给战绩榜英雄点赞</h3>
                                <p>每日最多500金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <p class="btn_task_suc" style="display: none;"></p>
                                <a href="javascript:void(0);" class="btn" id="btn_openrank">领取金币</a>
                            </div>
                        </li>
                        <li>
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_mengbao.png?v=1"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>关注微博：萌宝手游</h3>
                                <p>500金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a class="btn can_scroll " id="btn_use_8"  data-id="8" style="display: none;">领取金币</a>
                                <a class="btn can_scroll " id="btn_suc_8"  data-id="8" style="display: none;">领取金币</a>
                                <a class="btn btn-disable can_scroll btn_task_suc" id="btn_getd_8"  data-id="8" style="display: none;">已领取</a>
                            </div>
                        </li>
                        <li>
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_mengbao.png?v=1"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>关注萌宝游戏生活号</h3>
                                <p>500金币</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <a class="btn can_scroll " id="btn_use_1"  data-id="1" style="display: none;">立即关注</a>
                                <a class="btn btn_task_getaward can_scroll " id="btn_suc_1"  data-id="1" style="display: none;">领500金币</a>
                                <a class="btn btn-disable can_scroll btn_task_suc" id="btn_getd_1"  data-id="1" style="display: none;">已领取</a>
                            </div>
                        </li>
                        <li style="display:none;">
                            <div class="tb-cell mission-logo">
                                <img src="/img/gamecenter/logo_xylb.png?v=2"  />
                            </div>
                            <div class="tb-cell mission-txt">
                                <h3>幸运摇奖抽奖品</h3>
                                <p>大奖iPhone X</p>
                            </div>
                            <div class="tb-cell mission-btn">
                                <p class="btn_task_suc can_scroll" style="display: none;"></p>
                                <a class="btn can_scroll" style="display: none;" id="btn_openlb">立即摇奖</a>
                                <a class="btn can_scroll btn-disable" style="display: ;" id="btn_sucopenlb">已领取</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </section>
        </div>

        <div class="pop" style="display: none;" id="div_taskpop" >
            <div class="popwp">
                <div class="pop-tit">
                    <h1>金币任务</h1>
                </div>
                <div class="pop-info pop-gift">
                    <div class="pop-info-tit">
                        <h2>已经获得<em id="em_taskgold">1000金币礼包</em></h2>
                        <p id="p_tasksmsg">下载并玩一局猪来了，即可领取金币</p>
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

        <div class="pop" style="display: none;" id="div_wbpop" >
            <div class="popwp">
                <div class="pop-tit">
                    <h1>金币任务</h1>
                </div>
                <div class="pop-info pop-gift">
                    <div class="pop-info-tit">
                        <h2>已经获得<em>500金币</em></h2>
                        <p>在微博中搜索 <em>萌宝手游</em> 关注后获取邀请码，填入下方领取金币</p>
                    </div>
                    <div class="pop-wb-inp">
                        <input type="text" value="" id="input_wbcode"/>
                        <p>微博定期举行抽奖互动活动，请留意哦~</p>
                    </div>
                    <div class="pop-btn">
                        <a class="btn" id="a_getwbgold">领取金币</a>
                    </div>
                </div>
                <a class="pop-close" id="a_closewbpop">关闭</a>
            </div>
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
                        <li class="">
                            <div class="pop-sign-coin">
                                <p>第1天</p>
                                <i class="i-daily-coin i-daily-coin-4"></i>
                            </div>
                            <h3>200金币</h3>
                        </li>
                        <li class="">
                            <div class="pop-sign-coin">
                                <p>第2天</p>
                                <i class="i-daily-coin i-daily-coin-1"></i>
                            </div>
                            <h3>200金币</h3>
                        </li>
                        <li class="">
                            <div class="pop-sign-coin">
                                <p>第3天</p>
                                <i class="i-daily-coin i-daily-coin-1"></i>
                            </div>
                            <h3>300金币</h3>
                        </li>
                        <li class="on">
                            <div class="pop-sign-coin">
                                <p>第4天</p>
                                <i class="i-daily-coin i-daily-coin-2"></i>
                            </div>
                            <h3>350金币</h3>
                        </li>
                        <li class="">
                            <div class="pop-sign-coin">
                                <p>第5天</p>
                                <i class="i-daily-coin i-daily-coin-2"></i>
                            </div>
                            <h3>400金币</h3>
                        </li>
                        <li class="">
                            <div class="pop-sign-coin">
                                <p>第6天</p>
                                <i class="i-daily-coin i-daily-coin-3"></i>
                            </div>
                            <h3>450金币</h3>
                        </li>
                        <li class="">
                            <div class="pop-sign-coin">
                                <p>第7天以上</p>
                                <i class="i-daily-coin i-daily-coin-3"></i>
                            </div>
                            <h3>500金币</h3>
                        </li>
                        <li class="">
                            <div class="pop-sign-coin">
                                <p>第30天</p>
                                <i class="i-daily-coin i-daily-coin-4"></i>
                            </div>
                            <h3>1000金币</h3>
                        </li>
                    </ul>
                    <div class="pop-btns">
                        <a href="javascript:void(0);" class="btn btn-disable" id="a_getsignprize">已领取</a>
                        <p style="display: none;" id="p_signprize"></p>
                    </div>
                </div>
                <a href="javascript:void(0);" class="pop-close" id="a_closesignpop">关闭</a>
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

        <!-- 积分兑换 -->
        <div class="pop" style="display: none;" id="div_exgold">
            <div class="pop-normal" style="display:;">
                <div class="pop-text flex flex-v flex-pack-center">
                    <h3>积分兑换</h3>
                    <p>使用10积分兑换<span class="col-pink">100金币</span></p>
                </div>
                <div class="pop-btns">
                    <a class="btn" id="s_exgold">确 认</a>
                </div>
                <a class="pop-close" id="c_exgold">关闭</a>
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
        <script src="/js/lib/zepto1.2.0.min.js"></script>
        <script src="/js/lib/fastclick.js"></script>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?> 