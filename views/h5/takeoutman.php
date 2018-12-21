<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->css[] = 'css/takeoutman/takeoutman.css';
//$bundler->js[] = 'js/lib/hidpi-canvas.min.js';
$bundler->js[] = 'js/takeoutman/takeoutman.js';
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
                        transparentTitle: 'auto'
                    });
                    //隐藏右上角按钮
                    // AlipayJSBridge.call('hideOptionMenu');
                    //设置标题为空
                    AlipayJSBridge.call('setTitle', {
                        title: '\u200b',
                    });

//            alert(window.innerWidth);
//            alert(window.innerHeight);

                    //设置右上角按钮
                    ap.setOptionButton({
                        items: [{
                                title: '分享'
                            }],
                        onClick: function(data) {
                            ap.share({
                                title: '已充满10颗免费电池',
                                content: '完美加速送外卖，刺激好玩还有奖品和1000万金币赚！',
                                image: 'https://game.mengbaofun.com/img/gamecenter/logo_waimai.png',
                                url: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_base&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Ftakeoutman',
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
        <title>幸运送外卖</title>
        <?php $this->head() ?>
    </head>
    <body ontouchstart="">
        <div class="wp">
            <!-- 进度条 -->
            <div class="level">
                <div class="level-bg" style="width:0%" id="progress_width">
                    <i class="i-coordinate"></i>
                </div>
            </div>
            <a class="rule" id="rules">规则</a>

            <!-- power四个状态 power-1，power-2，power-3，power-4 -->
            <div class="power power-4" id="battery_wrap">
                <!-- 数字11个 i-power-num-0 到 i-power-num-10 -->
                <i class="i-power-num i-power-num-0" id="battery_num"></i>
            </div>
        </div>

        <canvas id="canvas" style="position: absolute;left: 0px; top: 0px;"></canvas>
        <canvas id="canvas1" style="position: absolute;left: 0px; top: 0px;"></canvas>
        <div id="accelerateBtn"></div>
        <!-- <div id="rules" style="display: block;"></div> -->
        <div id="purchasedBtn"></div>

        <!-- 新手指导 开始就出现 -->
        <div class="pop-guide" style="display: none;" id="pop_guide">
            <div class="bubble bubble-1"><img src="/img/takeoutman/prize-22.png?v=1" /></div>
            <div class="bubble bubble-2"><img src="/img/takeoutman/prize-19.png?v=1" /></div>
            <div class="bubble bubble-3"><img src="/img/takeoutman/prize-18.png?v=1" /></div>
            <div class="bubble bubble-4"><img src="/img/takeoutman/prize-3.png?v=1" /></div>
            <div class="bubble bubble-5"><img src="/img/takeoutman/prize-17.png?v=1" /></div>
            <div class="bubble-txt"><img src="/img/takeoutman/bubble_txt.png?v=2"></div>
        </div>

        <!-- 电池 -->
        <div class="addnum" style="display: none;" id="add_num">
            <img src="/img/takeoutman/ico_power.png?v=1" />
        </div>

        <!-- 规则介绍 -->
        <div class="pop rule-pop" style="display:none;" id="pop_rule">
            <div class="pop-normal">
                <div class="pop-tit">
                    <h2>规则介绍</h2>
                </div>
                <div class="pop-rule">
                    <ul>
                        <li>骑车送外卖，挑战完美加速！</li>
                        <li>每日前5局免费充满10颗电池，每次加速消耗1颗，电池不足时可用10积分充满继续游戏。</li>
                        <li>按住“立即加速”在红线区释放完美加速，一局总共5次完美加速则完成送餐任务，随机在iPhone、10-100万金币、小米手环、雷蛇键盘、100-1000金币等等奖品中随机抽取。</li>
                        <li>每日1000万佣金、限时奖品，先来先得~</li>
                    </ul>
                </div>
                <div class="pop-btn">
                    <a  class="btn close-rule">知道了</a>
                </div>
                <a  class="pop-close close-rule">关闭</a>
            </div>
        </div>

        <!-- 正在抽奖 抽奖结果 -->
        <div class="pop" style="display:none;" id="pop_raffle">
            <div class="pop-wp">
                <div class="pop-img flex flex-v flex-pack-center">
                    <img id="img_src" src="" />
                </div>
                <div class="pop-text flex flex-v flex-pack-center">
                    <h3 id="win_prize">恭喜完成送餐！</h3>    <!-- 恭喜中奖 -->
                    <p id="p_name_result">每日1000万金币抽奖中…</p>  <!-- 继续送外卖每日1000万金币放送 -->
                    <div class="pop-btn" id="again_game_free" style="display: none;">
                        <a class="btn">再来一局</a>
                    </div>
                    <div class="pop-btn" id="again_game_buy" style="display: none;">
                        <a class="btn btn-tbcell">再来一局<em>-10积分</em></a>
                    </div>
                    <div class="pop-btn" id="look_real_prize" style="display: none;">
                        <a class="btn">查看奖品</a>
                    </div>
                </div>
                <a class="pop-close" id="c_pop_raffle">关闭</a>
            </div>
        </div>

        <!-- loading -->
        <div class="loading-page page_loading" style="display: ;" id="div_loading">
            <div class="loading-wp">
                <i class="i-motorman"></i>
                <div class="loading-txt">正在加载 <span id="span_loading">0%</span></div>
                <div class="loadingbox">
                    <div class="loading-bar" style="width:0%" id="span_loadingline"></div>
                </div>
            </div>
        </div>

        <!-- 广播佣金 -->
        <div class="pop" style="display:none;" id="broadcast_pop">
            <div class="pop-normal">
                <div class="pop-tit">
                    <h2>千万金币送外卖</h2>
                </div>
                <div class="pop-reward">
                    <h4><span id="user_name"></span>今日成功送餐<span id="play_num"></span>次</h4>
                    <h5>获得最高金币<span id="win_gold"></span>金币</h5>
                    <div class="pop-reward-pic">
                        <img src="/img/takeoutman/motor.png?v=1" />
                    </div>
                    <p><span id="user_name_rank"></span>等
                        <span id="total_user"></span>人<br/>
                        <!-- 送餐<span id="total_play_num"></span>次 -->
                        共得<em><span id="total_win_gold"></span>金币</em></p>
                </div>
                <div class="pop-btn">
                    <a class="btn" id="btn_start_game">立即出发</a>
                </div>
                <a class="pop-close" id="btn_close_broadcast">关闭</a>
            </div>
        </div>

        <!-- 错误弹窗 -->
        <div class="pop" style="display:none;" id="error_pop">
            <div class="pop-sml" >
                <div class="pop-text flex flex-v flex-pack-center">
                    <h3 id="error_text"></h3>
                </div>
                <div class="pop-btn">
                    <a class="btn" id="sure_error_pop">确定</a>
                </div>
                <a class="pop-close" id="close_error_pop">关闭</a>
            </div>
        </div>

        <!-- 积分购买确认弹窗 -->
        <div class="pop" style="display:none;" id="sure_pop">
            <div class="pop-sml" >
                <div class="pop-text flex flex-v flex-pack-center">
                    <h3>使用10积分充满10颗电池</h3>
                    <p>送完外卖最高得100万金币</p>
                </div>
                <div class="pop-btn">
                    <a class="btn" id="btn_sure_buy">确定</a>
                </div>
                <a class="pop-close" id="btn_close_buy">关闭</a>
            </div>
        </div>
        <script src="/js/lib/zepto1.2.0.min.js"></script>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?> 