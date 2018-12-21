<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->css[] = 'css/guess/default.css';
$bundler->css[] = 'css/guess/honeySwitch.css';
$bundler->css[] = 'css/guess/effect.css';
$bundler->css[] = 'css/guess/style.css';
$bundler->js[] = 'js/guess/guess.js';
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html >
    <head>
        <meta charset="UTF-8">
        <meta name="renderer" content="webkit">
        <meta http-equiv = "X-UA-Compatible" content = "chrome=1" />
        <meta  name="viewport" content="width=device-width,initial-scale=0.5,maximum-scale=1, user-scalable=no" />
        <meta name="apple-mobile-web-app-capable" content="yes"/>
        <meta name="full-screen" content="true"/>
        <meta name="screen-orientation" content="portrait"/>
        <meta name="x5-fullscreen" content="true"/>
        <meta name="360-fullscreen" content="true"/>
        <meta name= "format-detection" content= "telephone=no" />
        <meta name="keywords" content="">
        <meta name="description" content="">
        <title>蚂蚁会员猜一猜</title>
        <script src="https://a.alipayobjects.com/g/h5-lib/alipayjsapi/3.0.5/alipayjsapi.inc.min.js"></script>
        <!--<script src="/js/guess/test.js"></script>-->
        <script>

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
                            title: '看走势猜结果',
                            content: '超高概率中奖，50倍奖励回报，就等你来猜！',
                            image: 'https://game.mengbaofun.com/img/guess/guessicon.png?v=1',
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
        </script>
        <?php $this->head() ?>
    </head>
    <body>
        <?php $this->beginBody() ?>
        <div class="main_frame" id="main_frame1" style="display: ;"> 
            <!--header_bar-->
            <header class="header_bar"  style="display: ;">
                <!--<i class="hd_back click_btn"></i>-->
                <img class="hd_title" src="/img/guess/ico_title.png?v=1"/>
                <!--<i class="hd_share ht_click-active" id="a_linkshare">分享</i>-->
            </header>

            <!--main_content-->
            <section class="main_content"  style="display: ;">

                <!--intro_medal-->
                <div class="intro_medal clearfix">
                    <div class="intro_medal_label">
                        <label class="label_df pre_period ">上期：</label>
                        <label class="label_df current_period ">本期：</label>
                    </div>
                    <ul class="intro_medal_list clearfix">
                        <li>
                            <dl class="item_df">
                                <dt class="case_df"><img src="/img/guess/vip.png"/></dt>
                                <dd class="content_df">
                                    <p class="content_up_df num_lastround">-</p>
                                    <p class="content_line_df"></p>
                                    <p class="content_down_df num_curround">-</p>
                                </dd>
                            </dl>
                        </li>

                        <li>
                            <dl class="item_df">
                                <dt class="case_df"><img src="/img/guess/vip_golden.png"/></dt>
                                <dd class="content_df">
                                    <p class="content_up_df num_lastround">-</p>
                                    <p class="content_line_df"></p>
                                    <p class="content_down_df num_curround">-</p>
                                </dd>
                            </dl>
                        </li>

                        <li>
                            <dl class="item_df">
                                <dt class="case_df"><img src="/img/guess/vip_platinum.png"/></dt>
                                <dd class="content_df">
                                    <p class="content_up_df num_lastround">-</p>
                                    <p class="content_line_df"></p>
                                    <p class="content_down_df num_curround">-</p>
                                </dd>
                            </dl>
                        </li>

                        <li>
                            <dl class="item_df">
                                <dt class="case_df"><img src="/img/guess/vip_diamond.png"/></dt>
                                <dd class="content_df">
                                    <p class="content_up_df num_lastround">-</p>
                                    <p class="content_line_df"></p>
                                    <p class="content_down_df num_curround">-</p>
                                </dd>
                            </dl>
                        </li>
                    </ul>
                </div>

                <!--display_wrap-->
                <div class="display_wrap">
                    <ul class="display_medal clearfix" id="ul_gamelist">
                    </ul>

                    <!--display_show_contain 加上class“show_effect”开始动画-->
                    <div class="display_show_contain" id="div_showcontain">

                        <!--game_rule-->
                        <i class="gameRule_case "  id="a_linkrule">
                            <span class="g_txt">游戏规则</span>
                        </i>

                        <div class="display_show">
                            <i class="spotLight_left effect_lamp_left"></i>
                            <i class="spotLight_right effect_lamp_right"></i>
                            <div class="show_stage">
                                <img class="show_stage_bg" src="/img/guess/stage.png"/>

                                <!--装饰-->
                                <i class="show_decoration effect_decoration" ></i>
                                <i class="show_eff effect_star1"> </i>

                                <i class=" display_question effect_disVip">
                                    <!--display_show_vip 为中奖vip-->
                                    <img class="display_show_vip" src="/img/guess/ico_vip_diamond.png" id="img_showvip"/>

                                    <!---->
                                    <em class="display_question_bg effect_question_bg "></em>
                                    <img class="question_mark effect_question_mark" src="/img/guess/question_mark.png"  />
                                    <!---->
                                </i>

                                <!--display_show_title data_df 为中奖vip 文字 -->
                                <p class="display_show_title effect_show_title"><label>准备揭晓</label><span class="data_df" id="span_resdata">-会员</span></p>
                                <p class="display_show_time" id="span_timetxt">还有<span id="span_time">30</span>秒抽奖</p>

                            </div>
                        </div>

                        <!--中奖名单-->
                        <p class="display_name_list effect_name_list p_rollbar"></p>
                    </div>
                </div>

                <!--my_counts_wrap-->
                <div class="my_counts_wrap">
                    <p class="row_df row_up_df">
                        <label>全部：</label>
                        <span class="span_turn">-</span>
                        <span class="span_turn">-</span>
                        <span class="span_turn">-</span>
                        <span class="span_turn">-</span>
                    </p>
                    <p class="row_df row_down_df">
                        <label>我的：</label>
                        <span class="span_myturn">-</span>
                        <span class="span_myturn">-</span>
                        <span class="span_myturn">-</span>
                        <span class="span_myturn">-</span>
                    </p>
                    <i class="my_counts_left"><img src="/img/guess/bg_counts_left.png" /></i>
                    <i class="my_counts_right"><img src="/img/guess/bg_counts_right.png" /></i>
                </div>

                <!--medal_describe_wrap-->
                <div class="medal_describe_wrap">
                    <ul class="medal_describe_list clearfix">
                        <li class="item_df li_into" data-id='1'>
                            <p class="medal_multiple span_turnaward">猜中赚2倍</p>
                            <i class="case_df"><img class="medal_symbol eft_clk" src="/img/guess/ico_vip_copper.png"/></i>
                            <p class="medal_symbolDescribe">大众会员</p>
                        </li>

                        <li class="item_df li_into" data-id='2'>
                            <p class="medal_multiple span_turnaward">猜中赚3倍</p>
                            <i class="case_df"><img class="medal_symbol eft_clk" src="/img/guess/ico_vip_golden.png"/></i>
                            <p class="medal_symbolDescribe">黄金会员</p>
                        </li>

                        <li class="item_df li_into" data-id='3'>
                            <p class="medal_multiple span_turnaward">猜中赚6倍</p>
                            <i class="case_df"><img class="medal_symbol eft_clk" src="/img/guess/ico_vip_platinum.png"/></i>
                            <p class="medal_symbolDescribe">铂金会员</p>
                        </li>

                        <li class="item_df li_into" data-id='4'>
                            <p class="medal_multiple span_turnaward">猜中赚50倍</p>
                            <i class="case_df"><img class="medal_symbol eft_clk" src="/img/guess/ico_vip_diamond.png"/></i>
                            <p class="medal_symbolDescribe">钻石会员</p>
                        </li>
                    </ul>
                    <p class="medal_pattern_bar"><span id="span_medaltip">普通模式每次投入100金币</span> <i class="normal_or_super"><span id="switch">普通<em class="interval_swipe"></em>超级</span></i></p>

                </div>

            </section>

            <!--footer_bar-->
            <footer class="footer_bar"  style="display: ;">
                <div class="ft_coin_wrap">
                    <div class="wrap_bg">
                        <p class="ft_coin_content"><img class="case_df" src="/img/guess/coin.png"/><span class="account_coin" id="span_goldnum">-</span></p>
                    </div>
                    <a class="ft_coin_add click_btn" id="a_recharge"></a>
                </div>
                <a class="ft_redeem_btn click_btn" id="a_exchange">兑奖</a>
            </footer>

            <!--mask_layout dialogs-->
            <!--            <div class="mask_layout"  style="display: none;" id="div_noresultpop">
                            <div class="dialogs_gameOver dialogs_style_fs1">
                                <p class="title_df">本局结束<i class="ico_delete_df click_btn" id="a_closenores"></i></p>
                                <div class="content_df">
                                    <p class="gameOver_Title" id="h2_errortip">很遗憾，本局没有猜中</p>
                                    <p class="gameOver_case">
                                        <img class="gameOver_data_img" src="/img/guess/ico_vip_diamond.png" id="i_noresani"/>
                                        <img src="/img/guess/badge.png"/>
                                        <i class="case_title">
                                            <span class="gameOver_data_txt" id="p_noresaniname">钻石会员</span>
                                        </i>
                                    </p>
                                    <p class="fs1_bt_note">下一局马上开始...</p>
                                </div>
                            </div>
                        </div>-->

            <!--mask_layout dialogs-->
            <!--            <div class="mask_layout"  style="display: none;"  id="div_resultpop">
                            <div class="dialogs_gameOver dialogs_style_fs1">
                                <p class="title_df">本局结束<i class="ico_delete_df click_btn" id="a_closeres"></i></p>
                                <div class="content_df gameOver_content">
                                    <p class="gameTitle">恭喜你，收获<span id="span_getgold">-</span>金币</p>
                                    <p class="fs1_bt_note">下一局马上开始...</p>
                                </div>
                            </div>
                        </div>-->

            <!--mask_layout dialogs-->
            <div class="mask_layout"  style="display: none;"  id="div_resultpop">
                <div class="dialogs_gameOver dialogs_style_fs1">
                    <p class="title_df">本局结束<i class="ico_delete_df click_btn" id="a_closeres"></i></p>
                    <div class="content_df  ">
                        <p class="gameTitle" id="h2_errortip">恭喜你，收获<span id="span_getgold">-</span>金币</p>

                        <p class="gameOver_case">
                            <img class="gameOver_data_img"  id="i_noresani"/>
                            <img src="/img/guess/badge.png"/>
                            <i class="case_title">
                                <span class="gameOver_data_txt" id="p_noresaniname">-会员</span>
                            </i>
                        </p>
                        <p class="gameOver_bt">
                            <span class="bt_txt">共<span id="span_ucount">-</span>人参与，<span id="span_wucount">-</span>人猜中</span>
                            <span class="bt_txt">总共收获<span id="span_wcount">-</span>金币</span>
                        </p>
                    </div>
                </div>
            </div>

            <!--mask_layout dialogs-->
            <div class="mask_layout"  style="display: none;" id="div_startpop">
                <div class="dialogs_next_issue ">
                    <div class="dialogs_nextIssue_white"></div>
                    <p class="text_df">新一期已经开始</p>
                    <img class="dialogs_nextIssue_effect" src="/img/guess/next_effect.png" />
                </div>
            </div>

            <!--mask_layout dialogs-->
            <div class="mask_layout"  style="display: none;" id="div_popnpay">
                <div class="dialogs_bad_net dialogs_style_sec">
                    <p class="title_df">金币不足，做任务免费获取</p>
                    <p class="btn_bar_df"><button class="btn_sure btn_df click_btn" type="button" id="a_closepopnopay">获取金币</button></p>
                </div>
            </div>

            <!--mask_layout dialogs-->
            <div class="mask_layout"  style="display: none;" id="div_popaffirm">
                <div class="dialogs_sure_putIn dialogs_style_sec">
                    <p class="title_df">确定投入<span id="span_affgoldnum">-</span>金币参与吗？</p>
                    <p class="checkBox_bar">
                        <input id="isSure" style="display: none;" type="checkbox" checked="checked" placeholder="" fastclickdebug=true/>
                        <label class="checkBox_case" for="isSure" fastclickdebug=true><em class="checked_df" fastclickdebug=true></em></label>
                        <span>今天不再提示</span>
                    </p>
                    <p class="btn_bar_df"><button class="btn_cancel btn_df click_btn" type="button" id="a_closeaffpop">取消</button><button class="btn_sure btn_df click_btn" type="button" id="a_affpop">确定</button></p>
                </div>
            </div>

            <!--mask_layout dialogs-->
            <div class="mask_layout"  style="display: none;" id="div_toplist">
                <div class="dialogs_congratulation">
                    <img  src="/img/guess/congratulation.png"/>
                    <p class="note_txt p_rollbar"></p>
                </div>
            </div>

            <!--mask_layout dialogs-->
            <div class="mask_layout"  style="display: none;" id="div_poprule">
                <div class="dialogs_gameRule dialogs_style_fs1">
                    <p class="title_df">游戏规则<i class="ico_delete_df click_btn a_closerulepop"></i></p>
                    <div class="content_df">
                        <p class="content_txt">蚂蚁会员有4种等级，下面开始竞猜游戏：每60秒钟会抽取一个会员，你可以投入金币猜会是哪个。如果猜中了，那么恭喜获得翻倍的奖励。</p>
                        <ul class="vip_list">
                            <li><p class="item_df">大众会员<img class="ico_df" src="/img/guess/vip.png"/>2倍</p></li>
                            <li><p class="item_df">黄金会员<img class="ico_df" src="/img/guess/vip_golden.png"/>3倍</p></li>
                            <li><p class="item_df">铂金会员<img class="ico_df" src="/img/guess/vip_platinum.png"/>6倍</p></li>
                            <li><p class="item_df">钻石会员<img class="ico_df" src="/img/guess/vip_diamond.png"/>50倍</p></li>
                        </ul>
                        <p class="content_txt">查看上期、本期各会员抽中的个数作为参考哦，快来试试！</p>
                        <p class="content_txt feedback_row"><a id="a_rulefeedback" style="color: #02a0ea;">前往生活号反馈问题 ></a></p>
                        <p class="btn_bar_df "><button class="btn_sure btn_df click_btn a_closerulepop" type="button">知道了</button></p>
                    </div>
                </div>
            </div>

            <!--mask_layout dialogs-->
            <div class="mask_layout"  style="display: <?php
            if (!isset($cpu_overload) || !$cpu_overload) {
                echo 'none';
            }
            ?>;" id="div_cpupop">
                <div class="dialogs_bad_net dialogs_style_sec">
                    <p class="title_df">当前游戏人数太多，可能会有延迟</p>
                    <p class="btn_bar_df"><button class="btn_sure btn_df click_btn" type="button" id="a_closecpupop">知道了</button></p>
                </div>
            </div>

            <!--mask_layout dialogs-->
            <div class="mask_layout"  style="display: none;" id="div_errorpop">
                <div class="dialogs_bad_net dialogs_style_sec">
                    <p class="title_df" id="p_errormsg">网络不稳定，请重试</p>
                    <p class="btn_bar_df"><button class="btn_sure btn_df click_btn" type="button" id="a_closeerrpop">知道了</button></p>
                </div>
            </div>

            <!--mask_layout dialogs-->
            <div class="mask_layout"  style="display: none;" >
                <div class="dialogs_bad_net dialogs_style_sec">
                    <p class="title_df" >玩法升级，敬请期待</p>
                    <p class="btn_bar_df"><button class="btn_sure btn_df click_btn" type="button" >知道了</button></p>
                </div>
            </div>

            <!--mask_layout dialogs-->
            <div class="mask_layout"  style="display: none;" id="div_serrorpops">
                <div class="dialogs_exchange_success dialogs_style_sec">
                    <p class="title_df" id="p_errortitles"></p>
                    <p class="subTitle_df" id="p_errorcons"></p>
                    <p class="btn_bar_df"><button class="btn_sure btn_df click_btn" type="button" id="a_closeerrpops">知道了</button></p>
                </div>
            </div>


            <!--mask_layout dialogs-->
            <div class="mask_layout"  style="display: none;" id="div_logout">
                <div class="dialogs_bad_net dialogs_style_sec">
                    <p class="title_df">登录态失效，请重新登录</p>
                    <p class="btn_bar_df"><button class="btn_sure btn_df click_btn" type="button" id="a_refreshpage">刷新</button></p>
                </div>
            </div>

            <!--guidance_wrap-->
            <div class="guidance_wrap" id="div_guidpop" style="display: none;">
                <img src="/img/guess/guidance.png?v=2">
                <ul class=" guidance_list clearfix">
                    <li class="item_df li_into_guid" data-id='1'>
                        <p class="guidance_medal_multiple">猜中赚2倍</p>
                        <i class="case_df"><img class="guidance_medal_symbol eft_clk" src="/img/guess/ico_vip_copper.png"/></i>
                        <p class="guidance_medal_symbolDescribe">大众会员</p>
                    </li>

                    <li class="item_df li_into_guid" data-id='2'>
                        <p class="guidance_medal_multiple">猜中赚3倍</p>
                        <i class="case_df"><img class="guidance_medal_symbol eft_clk" src="/img/guess/ico_vip_golden.png"/></i>
                        <p class="guidance_medal_symbolDescribe">黄金会员</p>
                    </li>

                    <li class="item_df li_into_guid" data-id='3'>
                        <p class="guidance_medal_multiple">猜中赚6倍</p>
                        <i class="case_df"><img class="guidance_medal_symbol eft_clk" src="/img/guess/ico_vip_platinum.png"/></i>
                        <p class="guidance_medal_symbolDescribe">铂金会员</p>
                    </li>

                    <li class="item_df li_into_guid" data-id='4'>
                        <p class="guidance_medal_multiple">猜中赚50倍</p>
                        <i class="case_df"><img class="guidance_medal_symbol eft_clk" src="/img/guess/ico_vip_diamond.png"/></i>
                        <p class="guidance_medal_symbolDescribe">钻石会员</p>
                    </li>
                </ul>
            </div>
        </div>
    </body>
    <script src="/js/lib/zepto.min.js"></script>
    <script src="/js/lib/fastclick.js"></script>
    <?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?> 