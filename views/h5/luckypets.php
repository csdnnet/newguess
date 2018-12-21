<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->css[] = 'css/luckypets/luckypets.css';
$bundler->js[] = 'js/luckypets/luckypets.js';
?>
<?php $this->beginPage() ?>
<!DOCTYPE HTML>
<html>
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=Edge,chrome=1"/>
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
    <meta name="format-detection" content="telephone=no, address=no, email=no"/>
    <meta name="description" content=""/>
    <meta name="keywords" content=""/>
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Cache-Control" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <script src="https://a.alipayobjects.com/g/h5-lib/alipayjsapi/3.0.5/alipayjsapi.inc.min.js"></script>
    <script>
        (function () {
            function ready(callback) {
                // 如果jsbridge已经注入则直接调用
                if (window.AlipayJSBridge) {
                    callback && callback();
                } else {
                    // 如果没有注入则监听注入的事件
                    document.addEventListener('AlipayJSBridgeReady', callback, false);
                }
            }

            ready(function () {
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
                    onClick: function (data) {
                        ap.share({
                            title: '猜小动物金币翻倍赚',
                            content: '最刺激会员积分游戏，最高赚50倍奖励，iPhone X轻松兑！',
                            image: 'https://game.mengbaofun.com/img/gamecenter_v2/logo_luckypets.png',
                            url: "https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_base&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Fluckypets",
                            showToolBar: true,
                        }, function (result) {
                        });
                    },
                    success: function (res) {
                    },
                    fail: function (res) {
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
    <title>幸运萌宠</title>
    <?php $this->head() ?>
</head>
<body ontouchstart="">
    <div class="wp">
    <h1 class="logo">幸运萌宠</h1>
        <ul class="results flex">
            <li class="flex-u">上期：<br/>本期：</li>
            <li class="flex-u">
                <div class="results-unit">
                    <div class="results-type"><i class="i-chicken"></i></div>
                    <div class="results-num">
                        <p class="num_lastround">-</p>
                        <p class="num_curround">-</p>
                    </div>
                </div>
            </li>
            <li class="flex-u">
                <div class="results-unit">
                    <div class="results-type"><i class="i-duck"></i></div>
                    <div class="results-num">
                        <p class="num_lastround">-</p>
                        <p class="num_curround">-</p>
                    </div>
                </div>
            </li>
            <li class="flex-u">
                <div class="results-unit">
                    <div class="results-type"><i class="i-goose"></i></div>
                    <div class="results-num">
                        <p class="num_lastround">-</p>
                        <p class="num_curround">-</p>
                    </div>
                </div>
            </li>
            <li class="flex-u">
                <div class="results-unit">
                    <div class="results-type"><i class="i-peacock"></i></div>
                    <div class="results-num">
                        <p class="num_lastround">-</p>
                        <p class="num_curround">-</p>
                    </div>
                </div>
            </li>
        </ul>
        <section class="game">
            <h1>本期还剩余<span id="span_lefteggnum">-</span>个蛋</h1>
            <div class="gamebox">
                <div class="gamelist">
                    <ul>
                        <!--
                            "i-egg"默认不动
                            "i-egg i-egg-swing"蛋晃动
                            "i-egg i-egg-broken"蛋裂
                        -->
                        <li class="li-egg">
                            <i class="i-egg i-egg-swing" id="i_eggani"></i>
                            <span class="eggtxt"  id="span_timetxt">
                                <em id="span_time">30</em>秒后孵出
                            </span>
                        </li>
                        <span id="ul_gamelist">
                        </span>
                    </ul>
                </div>
                <a class="prev"><i class="i-prev"></i></a>
                <a class="next"><i class="i-next"></i></a>
            </div>
        </section>
        <section class="handler">
            <ul class="item-list">
                <li class="on li_btnpets"  data-id='1'>
                    <h3 class="span_turnaward">猜中赚2倍</h3>
                    <div class="itembox" >
                        <div class="item-type ">
                            <i class="i-chicken"></i>
                            <p>小鸡</p>
                        </div>
                        <p>总共<span class="span_turn">-</span></p>
                        <p class="col-yellow">已投<span class="span_myturn">-</span></p>
                    </div>
                </li>
                <li class="li_btnpets"  data-id='2'>
                    <h3 class="span_turnaward">猜中赚3倍</h3>
                    <div class="itembox">
                        <div class="item-type">
                            <i class="i-duck"></i>
                            <p>小鸭</p>
                        </div>
                        <p>总共<span class="span_turn">-</span></p>
                        <p class="col-yellow">已投<span class="span_myturn">-</span></p>
                    </div>
                </li>
                <li class="li_btnpets"  data-id='3'>
                    <h3 class="span_turnaward">猜中赚6倍</h3>
                    <div class="itembox">
                        <div class="item-type">
                            <i class="i-goose"></i>
                            <p>大鹅</p>
                        </div>
                        <p>总共<span class="span_turn">-</span></p>
                        <p class="col-yellow">已投<span class="span_myturn">-</span></p>
                    </div>
                </li>
                <li class="li_btnpets"  data-id='4'>
                    <h3 class="span_turnaward">猜中赚50倍</h3>
                    <div class="itembox">
                        <div class="item-type">
                            <i class="i-peacock"></i>
                            <p>孔雀</p>
                        </div>
                        <p>总共<span class="span_turn">-</span></p>
                        <p class="col-yellow">已投<span class="span_myturn">-</span></p>
                    </div>
                </li>
            </ul>
            <div class="handlerbox">
                <div class="handler-input">
                    <strong id="span_turngoldnum">100</strong>
                     <!-- btn-grey -->
                    <a class="btn-double" id="btn_double">X2</a>
                    <a class="btn-refresh" id="btn_refresh">刷新</a>
                </div>
                <a class="btn-in" id="btn_turnin">投入</a>
            </div>
            <div class="handler-aside">
                <div class="coinbox" id="div_gogoldpage">
                    <i class="i-coin"></i>
                    <span id="span_goldnum">-</span>
                    <a class="btn-recharge">充值</a>
                </div>
                <a class="link-rule" id="a_linkrule">玩法介绍</a>
            </div>
        </section>
    </div>

    <!-- 活动规则 -->
    <div class="pop" style="display:none;" id="div_poprule">
	    <div class="pop-big">
	        <div class="pop-main">
	            <div class="pop-tit">
	                <h2>游戏规则</h2>
	                <a class="pop-close" id="a_closerulepop">关闭</a>
	            </div>
	            <div class="pop-rule">
	                <p>幸运萌宠有4种蛋，每30秒钟孵化一个小动物，如果你猜中了本局孵化的是哪种小动物则获得所投入金币的翻倍奖励。</p>
	                <ul class="pop-rule-example">
	                    <li>小鸡<i class="i-chicken"></i>2倍</li>
	                    <li>小鸭<i class="i-duck"></i>3倍</li>
	                    <li>大鹅<i class="i-goose"></i>6倍</li>
	                    <li>孔雀<i class="i-peacock"></i>50倍</li>
	                </ul>
	                <p>上期和本期的记录可作为参考，快来试试～</p>
	            </div>
	        </div>
	    </div>
	</div>

    <!-- 确定投入金币 -->
    <div class="pop" style="display:none;">
        <div class="pop-normal">
            <div class="pop-confirm">
                <div class="pop-txtbox flex flex-v flex-align-center flex-pack-center">
                    <p>确定投入1000金币参与吗？</p>
                    <div class="checkbox">
                        <div class="lblbox">
                            <input id="tip" type="checkbox"/>
                            <label class="lbltip" for="tip"><span class="lblcheck"></span>今天不再提示</label>
                        </div>
                    </div>
                </div>
                <div class="popbtn">
                    <a class="btn btn-1">取消</a>
                    <a class="btn btn-2">确定</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 请充值 -->
    <div class="pop" style="display:none;" id="div_popnpay">
        <div class="pop-normal">
            <div class="pop-confirm">
                <div class="pop-txtbox flex flex-v flex-align-center flex-pack-center">
                    <p>金币不足，做任务赚金币</p>
                </div>
                <div class="popbtn">
                    <a class="btn btn-1" id="c_popnpay">取消</a>
                    <a class="btn btn-2" href="/h5/getgold">马上前往</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 网络不稳定 -->
    <div class="pop" style="display:none;" id="div_errorpop">
        <div class="pop-normal">
            <div class="pop-confirm">
                <div class="pop-txtbox flex flex-v flex-align-center flex-pack-center">
                    <p id="p_errormsg"></p>
                </div>
                <div class="popbtn">
                    <a class="btn btn-1" id="a_closeerrpop">知道了</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 已经开始 -->
    <div class="pop" style="display:none;" id="div_startpop">
        <div class="pop-start">
            <div class="pop-start-txt">
                <h1 class="logo">幸运萌宠</h1>
                <p>新一期已经开始！</p>
            </div>
        </div>
    </div>

    <!-- 本局结束-猜中 -->
    <div class="pop" style="display:none;" id="div_resultpop">
        <div class="pop-big">
            <div class="pop-main">
            <div class="pop-tit">
                <h2>本局结束</h2>
                <a class="pop-close" id="a_closeres">关闭</a>
            </div>

              <div class="pop-result">
                <h3 id="h2_errortip"></h3>
                <div class="item-type" id="div_resultpets">
                    <i></i>
                    <p>-</p>
                </div>
		        <p>合计<span id="span_ucount">-</span>人参与，产生<span id="span_wcount">-</span>金币</p>
              </div>
              <p class="nextgame">下一局马上开始<span>.</span><span>.</span><span>.</span></p>
	    </div>
        </div>
    </div>



    <!-- 爆蛋 -->
    <div class="pop-egg" style="display:none;" id="div_respetani">
        <i class="i-lightbg"></i>
        <i class="i-light"></i>
        <div class="pop-eggbox">
            <i class="i-egg-back"></i>
            <i class="i-egg-front"></i>
            <span class="pop-egg-result"><i class="i-duck" id="i_respet"></i></span>
        </div>
        <i class="open-egg"></i>
    </div>

    <script src="/js/lib/zepto.min.js"></script>
    <script src="/js/lib/fastclick.js"></script>
    <?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>