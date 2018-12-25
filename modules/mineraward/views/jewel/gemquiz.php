<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler        = AppAssetN::register($this);
$bundler->css[] = 'css/kcv3/public.css';
$bundler->css[] = 'css/kcv3/gemquizslv.css';
$bundler->js[]  = 'js/lib/zepto1.2.0.min.js';
$bundler->js[]  = 'js/kcv3/gemquizslv.js';
if ($agent          = "blockcity") {
    $bundler->js[] = "//unpkg.com/blockcity-js-sdk/dist/blockcity-js-sdk.min.js";
}
// $bundler->js[]  = 'js/common/bdhm.js';
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport"
              content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
        <meta name="format-detection" content="telephone=no, address=no, email=no"/>
        <meta name="description" content=""/>
        <meta name="keywords" content=""/>
        <title>宝石竞猜</title>
        <style></style>
        <?php $this->head() ?>
    </head>
    <body>
        <!--尺寸：1080x1781; 用js等比例缩小以适配各屏幕-->
        <div class="quiz" id='quiz-GG'>
            <!-- 滚动消息 -->
            <header class="header-msg">
                <img src="/img/kcv3/gemquiz/icon_notice.png" />
                <p id="text_notice">开出钻石可获得高额30倍收益哦！</p>
            </header>
            <div class="header-per">
                <img class="header-center" src="/img/kcv3/gemquiz/own.png" />
                <p> 奖池金额已达 <span class="header-pool-num">-</span> GXS</p>
                <img class="header-share" src="/img/kcv3/gemquiz/share.png">
            </div>
            <!-- <a class="prize"> -->
           <!--      <i class="i-prize-cup">????</i>
                <span class="i-prize-num" style="display:;"> 88888</span>
                <em class="i-prize-ing" style="display:;">aaa</em>
            </a> -->
            <div class="gamebox">
                <!-- 开矿倒数时间 -->
                <div class="cutstone">
                    <!-- <div class="ani_stone_wp">添加类名ani_stone_wp ani展示动画 -->
                    <!-- <div class="ani_stone_box">
                        <div class="ani_stone3"></div>
                        <div class="ani_stone2"></div>
                        <div class="ani_stone1"></div>
                    </div> -->
                    <!--.ani_light_center:竖切；.ani_light_right:右切；.ani_light_left:左切；-->
                    <!-- <div class="ani_light"></div> -->
                    <!-- </div> -->
                    <!-- <i class="i-jewel gem"></i> -->

                    <p class="countDown">距下一颗矿石开采还剩 <em>-</em> 秒</p>
                    <p class="waitCut" style="display: none;"> 等待开矿中 <span>.</span><span>.</span><span>.</span></p>
                </div>
                <div>
                    <i class="i-kuanggong">

                    </i>
                </div>

                <!--                <ul class="gamelist"></ul>-->
                <div class="jewelsum">
                    <ul class="wbox" id="alc">
                        <li class="redjewel"><i class="i-jewel i-jewel-red"></i><span>0</span></li>
                        <li class="greenjewel"><i class="i-jewel i-jewel-green"></i><span>0</span></li>
                        <li class="bluejewel"><i class="i-jewel i-jewel-blue"></i><span>0</span></li>
                        <li class="purplejewel"><i class="i-jewel i-jewel-purple"></i><span>0</span></li>
                    </ul>
                </div>
            </div>

            <!-- 分界线 -->
            <div class="icon-box">
                <ul>
                    <li><i class="i-jewel i-jewel-red"></i></li>
                    <li><i class="i-jewel i-jewel-red"></i></li>
                    <li><i class="i-jewel i-jewel-red"></i></li>
                    <li><i class="i-jewel i-jewel-red"></i></li>
                    <li><i class="i-jewel i-jewel-red"></i></li>
                    <li><i class="i-jewel i-jewel-green"></i></li>
                    <li><i class="i-jewel i-jewel-green"></i></li>
                    <li><i class="i-jewel i-jewel-green"></i></li>
                    <li><i class="i-jewel i-jewel-green"></i></li>
                    <li><i class="i-jewel i-jewel-blue"></i></li>
                    <li><i class="i-jewel i-jewel-blue"></i></li>
                    <li><i class="i-jewel i-jewel-blue"></i></li>
                    <li><i class="i-jewel i-jewel-blue"></i></li>
                    <li><i class="i-jewel i-jewel-blue"></i></li>
                    <li><i class="i-jewel i-jewel-purple"></i></li>
                    <li><i class="i-jewel i-jewel-purple"></i></li>
                    <li><i class="i-jewel i-jewel-purple"></i></li>
                    <li><i class="i-jewel i-jewel-purple"></i></li>
                    <li><i class="i-jewel i-jewel-blue"></i></li>
                    <li><i class="i-jewel i-jewel-blue"></i></li>
                    <li><i class="i-jewel i-jewel-blue"></i></li>
                    <li><i class="i-jewel i-jewel-blue"></i></li>
                    <li><i class="i-jewel i-jewel-blue"></i></li>
                    <li><i class="i-jewel i-jewel-blue"></i></li>
                </ul>
            </div>

            <!-- 图标猜测区 -->
            <div class="handler">
                <!-- <div class="handler-notice">
                    <div class="stagebox">
                        <div class="stage">
                            <p class="stageInfo">普通模式，单次花费5000秘银</p>
                            <div class="handler-notice-pbox">
                                <p class="stageWait"></p>
                            </div>
                        </div>
                    </div>    

                    <div class="handler-toggle">
                        <em class="" id='supbet' >超 级</em>
                        <em class="on" id='norbet'>普 通</em>
                    </div>
                </div> -->
                <ul class="handler-list wbox" id="cot">
                    <li class="redgem">
                        <p>猜中赚<span id="mul2">2倍</span></p>
                        <!-- icon -->
                        <a class="jewelbg jewelbg-on" data-typeId="1"><i class="i-jewel i-jewel-red"></i></a>
                        <div class="bet-num">铜矿</div>

                        <div class="addnumbox rednumbox" style="display: none;"><i class="i-jewel i-jewel-red"></i></div>
                    </li>
                    <li class="greengem">
                        <p>猜中赚<span id="mul3">3倍</span></p>
                        <a class="jewelbg" data-typeId="2"><i class="i-jewel i-jewel-green"></i></a>
                        <div class="bet-num">银矿</div>

                        <div class="addnumbox greennumbox" style="display: none;"><i class="i-jewel i-jewel-green"></i>
                        </div>
                    </li>
                    <li class="bluegem">
                        <p>猜中赚<span id="mul4">6倍</span></p>
                        <a class="jewelbg" data-typeId="3"><i class="i-jewel i-jewel-blue"></i></a>
                        <div class="bet-num">金矿</div>

                        <div class="addnumbox bluenumbox" style="display: none;"><i class="i-jewel i-jewel-blue"></i></div>
                    </li>
                    <li class="purplegem">
                        <p>猜中赚<span id="mul30">50倍</span></p>
                        <a class="jewelbg" data-typeId="4"><i class="i-jewel i-jewel-purple"></i></a>
                        <div class="bet-num">钻石</div>

                        <div class="addnumbox purplenumbox" style="display: none;"><i class="i-jewel i-jewel-purple"></i>
                        </div>
                    </li>
                </ul>
                <!--   <div class="quizbtn">
                      <span class="quiz-sumbox">秘银余额：<em>-</em></span>
                      <a class="rulelink">规则<i class="i-question"></i></a>
                      <a class="btn-quiz-recharge" data-type="0">充值秘银 &gt;</a>
                      <a class="btn btn-3 reBtn">重 置</a>
                  </div> -->
            </div>

            <!-- 按钮 -->
            <div class="bet-btn-box">
                <div class="btn-box btn-box-top">
                    <button class="btn-harf" id="turn_halve"> 1/2 </button>
                    <div class="btn-num-wrap"><span id="turn_cost">100</span> GXS</div>
                    <button class="btn-double" id="turn_double"> 2倍 </button>
                    <button class="btn-max" id="turn_max"> MAX </button>
                </div>
                <div class="btn-box btn-box-bot">
                    <button class="btn-reset" id="turn_reset"> 重置 </button>
                    <button class="btn-pay" id="btn_turn"> 投入 </button>
                </div>
                <!-- <button></button> -->
            </div>

            <div class="account-box">
                <p class="account-num"><span>账户余额：</span> <span><em id="text_balance">-</em>GXS</span></p>
                <button class="account-pay" id="btn_pay">充值</button>
                <p class="account-rule-box" id="btn_rule">
                    <i class="rule-icon"></i>规则
                </p>
            </div>

            <!-- 统计 -->
            <div class="cale-box">
                <dl class="calc calc-pre wbox" id="roc">
                    <dt>昨日：</dt>
                    <dd class="calcbox lastred">
                        <span>0</span>
                    </dd>
                    <dd class="calcbox lastgreen">
                        <span>0</span>
                    </dd>
                    <dd class="calcbox lastblue">
                        <span>0</span>
                    </dd>
                    <dd class="calcbox lastpurple">
                        <span>0</span>
                    </dd>
                </dl>
                <dl class="calc calc-now wbox" id="toc">
                    <dt>今日：</dt>
                    <dd class="calcbox thisred">
                        <i class="i-jewel i-jewel-red"></i>
                        <span>0</span>
                    </dd>
                    <dd class="calcbox thisgreen">
                        <i class="i-jewel i-jewel-green"></i>
                        <span>0</span>
                    </dd>
                    <dd class="calcbox thisblue">
                        <i class="i-jewel i-jewel-blue"></i>
                        <span>0</span>
                    </dd>
                    <dd class="calcbox thispurple">
                        <i class="i-jewel i-jewel-purple"></i>
                        <span>0</span>
                    </dd>
                </dl>
            </div>
            <!-- main end -->
        </div>

        <!--文字浮层-->
        <div class="quiz-pop-scroll maxGemNum" style="display:none;">
            <div class="g-popwp">
                <div class="poptxt poptxt-2" id='maxmet'>
                    <p></p>
                </div>
            </div>
        </div>

        <!--文字浮层-->
        <div class="quiz-pop-scroll errPop" style="display:none;">
            <div class="g-popwp">
                <div class="poptxt poptxt-2">
                    <p></p>
                </div>
            </div>
        </div>

        <!--不再提示-->
        <div class="quiz-pop " id="quiz-pop-bg" style="display:none;">
            <div class="g-popwp">
                <div class="g-pop-main">
                    <div class="g-pop-txt">
                        <p>您确定花费秘银猜宝石种类？<br/></p>

                        <p class="g-lblbox" id='g-lbl'>
                            <input id="tip" type="checkbox"/>
                            <label for="tip" class="g-lbltip">今日不再提示</label>
                        </p>
                    </div>
                    <div class="g-popbtn g-margin-30">
                        <a class="btn btn-2 quiz-pop-bg-btn">取消</a>
                        <a class="btn btn-1 quiz-pop-bg-btn" id='conCash'>确 定</a>
                    </div>
                    <a class="g-close quiz-pop-bg-btn"></a>
                </div>
            </div>
        </div>

        <!--不再提示-->
        <div class="quiz-pop " id="quiz-pop-my" style="display:none;">
            <div class="g-popwp">
                <div class="g-pop-main">
                    <div class="g-pop-txt">
                        <p>宝石猜猜收益为<em style="color: red;">永久秘银</em>，不会被进攻，请放心进行游戏。</p>
                        <p class="g-lblbox" id='g-lbl-my'>
                            <input id="tip1" type="checkbox"/>
                            <label for="tip1" class="g-lbltip">7天之内不再提示</label>
                        </p>
                    </div>
                    <div class="g-popbtn g-margin-30">
                        <a class="btn btn-1 quiz-pop-bg-my">确 定</a>
                    </div>
                    <a class="g-close quiz-pop-bg-my"></a>
                </div>
            </div>
        </div>

        <!--帮助-->
        <div class="quiz-pop helpHint" style="display:none;">
            <div class="g-popwp">
                <div class="g-pop-main-big-tit">
                    <h1>游戏规则</h1>
                    <ul class="quiz-help-list">
                        <li>1.每个原石含有4类宝石中的一种。</li>
                        <li>2.点击每种宝石按钮即选择猜宝石种类。</li>
                        <li>3.每次猜宝石需要花费一定的秘银，猜中即可获得相应的秘银奖励。</li>
                        <li>4.每次切开原石后，宝石商人(系统)都会自动发放奖励。</li>
                        <li>红宝石：猜中赚2倍</li>
                        <li>绿宝石：猜中赚3倍</li>
                        <li>蓝宝石：猜中赚6倍</li>
                        <li>紫宝石：猜中赚50倍</li>
                        <li>小提示：
                            游戏过程中可能会因网络波动原因而导致极少数用户奖励入账未成功，请不要担心，系统会在24小时内自动返还至您的账户。
                        </li>
                    </ul>
                    <div class="g-popbtn">
                        <a class="btn btn-1 helpHintBtn">朕知道了</a>
                    </div>
                    <a class="g-close helpHintBtn"></a>
                </div>
            </div>
        </div>

        <!--文字-->
        <div id="myrecharge" class="g-pop" style="display:none;">
            <div class="g-popwp">
                <div class="g-pop-main">
                    <div class="g-pop-txt">
                        <p class="ctr">秘银余额不足</p>
                    </div>
                    <div class="g-popbtn">
                        <a class="btn btn-2" id='nCharge'>取消</a>
                        <a class="btn btn-1" id='yCharge'>充值</a>
                    </div>
                    <a class="g-close" id='nCharge'></a>
                </div>
            </div>
        </div>

        <!--文字-->
        <div id="quiz-pop" class="quiz-pop" style="display:none;">
            <div class="g-popwp">
                <div class="g-pop-main">
                    <div class="g-pop-txt">
                        <p class="text_cent ctr"></p>
                    </div>
                    <div class="g-popbtn g-margin-30">
                        <a class="err-hide btn btn-1">确定</a>
                    </div>
                    <a class="g-close err-hide"></a>
                </div>
            </div>
        </div>

        <!-- loading -->
        <div class="quiz-pop-scroll pop-loading" style="display:none;">
            <div class="g-popwp">
                <div class="poptxt-loading">
                    <i class="g-loading"></i>
                </div>
            </div>
        </div>

        <!-- 本场结果 -->
        <div class="quiz-pop getGem z-1001" style="display:none;">
            <div class="g-popwp">
                <div class="g-pop-main-mid">
                    <div class="quiz-pop-result">
                        <h1>本局结果<span class="close-btn">×</span></h1>

                        <div class="imgbox-3"><i class="miyinpic"></i></div>
                        <h2>我的收益：<em></em>秘银</h2>

                        <p>(秘银已经自动入账)</p>

                        <p class="timecal" style="display: none;">休息一下（<em>90s</em>）</p>

                        <p class="quiz-nextgame">下一局马上开始<span>.</span><span>.</span><span>.</span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 本场结果-遗憾 -->
        <div class="quiz-pop ngetGem z-1001" style="display:none;">
            <div class="g-popwp">
                <div class="g-pop-main-mid">
                    <div class="quiz-pop-result">
                        <h1>本局结果<span class="close-btn">×</span></h1>

                        <div class="imgbox-4"><i class="pitypic"></i></div>
                        <h2 id="tipResult">很遗憾，您没有获得收益</h2>

                        <p class="timecal" style="display: none;">休息一下（<em>90s</em>）</p>

                        <p class="quiz-nextgame">下一局马上开始<span>.</span><span>.</span><span>.</span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- rank -->
        <!--尺寸：1080x1781; 用js等比例缩小以适配各屏幕-->
        <div class="quiz" id='rank' style="display:none;">
            <div class="quiz-rank">
                <div class="quiz-rank-tit">
                    <div class="quiz-rank-titbox">
                        <div class="vbox quiz-rank-tit-txt1" style="display:;">
                            <p>上期获奖名单</p>
                            <h2>我的收益指数：</h2>
                            <p>每周三（10:00-22:00）1亿大奖等你来拿！</p>
                        </div>
                        <div class="vbox quiz-rank-tit-txt2" style="display:none;">
                            <p id='rankTime'>02:00:00</p>
                            <h2>我的收益指数：</h2>
                            <p>排名实时变动，最终结果以系统结束时间为准</p>
                        </div>
                    </div>
                </div>
                <div class="quiz-rank-main">
                    <ol class="quiz-rank-toplist">
                        <li class="quiz-rank-top1">
                            <div class="quiz-rank-ubox">
                                <i class="i-quiz-rank i-quiz-rank-1">1</i>
                                <div class="quiz-rank-content">
                                    <h3></h3>
                                    <div class="quiz-rank-detail">
                                        <dl>
                                            <dt>矿主ID</dt>
                                            <dd>-</dd>
                                        </dl>
                                        <dl>
                                            <dt>收益指数</dt>
                                            <dd>-</dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="quiz-rank-top2">
                            <div class="quiz-rank-ubox">
                                <i class="i-quiz-rank i-quiz-rank-2">2</i>
                                <div class="quiz-rank-content">
                                    <h3></h3>
                                    <div class="quiz-rank-detail">
                                        <dl>
                                            <dt>矿主ID</dt>
                                            <dd>-</dd>
                                        </dl>
                                        <dl>
                                            <dt>收益指数</dt>
                                            <dd>-</dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="quiz-rank-top3">
                            <div class="quiz-rank-ubox">
                                <i class="i-quiz-rank i-quiz-rank-3">3</i>
                                <div class="quiz-rank-content">
                                    <h3></h3>
                                    <div class="quiz-rank-detail">
                                        <dl>
                                            <dt>矿主ID</dt>
                                            <dd>-</dd>
                                        </dl>
                                        <dl>
                                            <dt>收益指数</dt>
                                            <dd>-</dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ol>
                    <div class="quiz-rank-listbox">
                        <h3></h3>
                        <ol class="quiz-rank-list">
                            <li>
                                <div class="quiz-rank-ubox">
                                    <i class="i-quiz-rank i-quiz-rank-4">4</i>
                                    <div class="quiz-rank-content">
                                        <div class="quiz-rank-detail">
                                            <dl>
                                                <dt>矿主ID</dt>
                                                <dd>-</dd>
                                            </dl>
                                            <dl>
                                                <dt>收益指数</dt>
                                                <dd>-</dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="quiz-rank-ubox">
                                    <i class="i-quiz-rank i-quiz-rank-5">5</i>
                                    <div class="quiz-rank-content">
                                        <div class="quiz-rank-detail">
                                            <dl>
                                                <dt>矿主ID</dt>
                                                <dd>-</dd>
                                            </dl>
                                            <dl>
                                                <dt>收益指数</dt>
                                                <dd>-</dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="quiz-rank-ubox">
                                    <i class="i-quiz-rank i-quiz-rank-6">6</i>
                                    <div class="quiz-rank-content">
                                        <div class="quiz-rank-detail">
                                            <dl>
                                                <dt>矿主ID</dt>
                                                <dd>-</dd>
                                            </dl>
                                            <dl>
                                                <dt>收益指数</dt>
                                                <dd>-</dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="quiz-rank-ubox">
                                    <i class="i-quiz-rank i-quiz-rank-7">7</i>
                                    <div class="quiz-rank-content">
                                        <div class="quiz-rank-detail">
                                            <dl>
                                                <dt>矿主ID</dt>
                                                <dd>-</dd>
                                            </dl>
                                            <dl>
                                                <dt>收益指数</dt>
                                                <dd>-</dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="quiz-rank-ubox">
                                    <i class="i-quiz-rank i-quiz-rank-8">8</i>
                                    <div class="quiz-rank-content">
                                        <div class="quiz-rank-detail">
                                            <dl>
                                                <dt>矿主ID</dt>
                                                <dd>-</dd>
                                            </dl>
                                            <dl>
                                                <dt>收益指数</dt>
                                                <dd>-</dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="quiz-rank-ubox">
                                    <i class="i-quiz-rank i-quiz-rank-9">9</i>
                                    <div class="quiz-rank-content">
                                        <div class="quiz-rank-detail">
                                            <dl>
                                                <dt>矿主ID</dt>
                                                <dd>-</dd>
                                            </dl>
                                            <dl>
                                                <dt>收益指数</dt>
                                                <dd>-</dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="quiz-rank-ubox">
                                    <i class="i-quiz-rank i-quiz-rank-10">10</i>
                                    <div class="quiz-rank-content">
                                        <div class="quiz-rank-detail">
                                            <dl>
                                                <dt>矿主ID</dt>
                                                <dd>-</dd>
                                            </dl>
                                            <dl>
                                                <dt>收益指数</dt>
                                                <dd>-</dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="quiz-rank-ubox">
                                    <i class="i-quiz-rank i-quiz-rank-lucky">幸运</i>
                                    <div class="quiz-rank-content" id='luckyPrize' style="display: ;">
                                        <div class="quiz-rank-finish">结束后抽取</div>
                                    </div>
                                    <div class="quiz-rank-content" id='luckyPrizeC' style="display: none;">
                                        <div class="quiz-rank-detail">
                                            <dl>
                                                <dt>矿主ID</dt>
                                                <dd>-</dd>
                                            </dl>
                                            <dl>
                                                <dt>收益指数</dt>
                                                <dd>-</dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ol>
                    </div>
                </div>
                <div class="quiz-rank-intro">
                    <dl>
                        <dt>活动介绍：</dt>
                        <dd>1.活动时间内参与游戏且收益指数排名1-10名和1名幸运用户（活动时间内玩宝石猜猜10局以上的用户中随机抽取）将获得一定的秘银的奖励。</dd>
                        <dd id='awardRule'></dd>
                        <dd>3.系统会根据活动结束后最终排名发放秘银奖励（自动入账）。</dd>
                        <dd>注：收益指数是指活动期间的收益、胜率综合指数。收益指数相同情况下，系统根据用户活跃度自动排名（即不会有并列名次）。</dd>
                    </dl>
                    <a class="btn btn-1" id="reGemBtn">进入宝石猜猜</a>
                </div>
            </div>
        </div>

        <div class="g-pop-iframe" id="pop_iframe_pay" style="display: none;z-index: 100000;">    
            <iframe class="pay-iframe" frameborder="0"></iframe>   
        </div>

        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?> 