<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler        = AppAssetN::register($this);
$bundler->css[] = 'css/kcv3/public.css';
$bundler->css[] = 'css/kcv3/gemquizslv.css';
if (YII_DEBUG) {
    $bundler->js[] = 'js/lib/vconsole.min.js';
}
$bundler->js[]  = 'js/lib/zepto1.2.0.min.js';
$bundler->js[]  = 'js/lib/clipboard.min.js';
$bundler->js[]  = 'js/kcv3/gemquizslv.js';
$bundler->js[] = "//unpkg.com/blockcity-js-sdk/dist/blockcity-js-sdk.min.js";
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
        <title>幸运矿工</title>
        <style></style>
        <script type="text/javascript">
// <?php
// if ($agent = "blockcity") {
//     echo "var agent=blockcity;";
// }
// ?>
        </script>
        <?php $this->head() ?>
    </head>
    <body>
        <!--尺寸：1080x1781; 用js等比例缩小以适配各屏幕-->
        <div class="quiz" id='quiz-GG'>
            <!-- 滚动消息 -->
            <header class="header-msg">
                <img src="/img/kcv3/gemquiz/icon_notice.png" />
                <p id="text_notice">开出钻石可获得高额50倍收益哦！</p>
            </header>
            <div class="header-per">
                <a href='/index.php/mineraward/jewel/usercenter'>
                    <img class="header-center" src="/img/kcv3/gemquiz/own.png" />
                </a>
                <p> 奖池金额已达 <span class="header-pool-num">0</span> GXC</p>
                <img class="header-share" src="/img/kcv3/gemquiz/share.png" id="btn_share">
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
                    <i class="i-kuanggong" style="display: ;" id="i-kuanggong"></i>
                </div>
                <p class="account-rule-box" id="btn_rule">
                    <i class="rule-icon"></i>
                </p>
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
                <ul class="gamelist">
                </ul>
            </div>

            <!-- 图标猜测区 -->
            <div class="handler">
                <!-- <div class="handler-notice">
                    <div class="stagebox">
                        <div class="stage">
                            <p class="stageInfo">普通模式，单次花费5000</p>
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
                <ul class="handler-list wbox" id="cot" style="display: ;">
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
                      <span class="quiz-sumbox">余额：<em>-</em></span>
                      <a class="rulelink">规则<i class="i-question"></i></a>
                      <a class="btn-quiz-recharge" data-type="0">充值 &gt;</a>
                      <a class="btn btn-3 reBtn">重 置</a>
                  </div> -->
            </div>

            <!-- 按钮 -->
            <div class="bet-btn-box">
                <div class="btn-box btn-box-top">
                    <button class="btn-harf" id="turn_halve"> 1/2 </button>
                    <button class="btn-reduce" id="turn_reduce"></button>
                    <div class="btn-num-wrap"><span id="turn_cost">10</span> GXC</div>
                    <button class="btn-add" id="turn_add"></button>
                    <button class="btn-max" id="turn_max"> MAX </button>
                    <button class="btn-double" id="turn_double"> 2倍 </button>
                </div>
                <div class="btn-box btn-box-bot">
                    <button class="account-pay" id="btn_openpay">充值</button>
                    <button class="btn-reset" id="turn_reset"> 重置 </button>
                    <button class="btn-pay" id="btn_turn"> 投入 </button>
                    <div class="account-box">
                        <p class="account-num"><span>账户余额：<em id="text_balance">-</em>GXC</span></p>
                    </div>
                </div>
                <!-- <button></button> -->
            </div>



            <!-- 统计 -->
            <div class="cale-box" style="display: ;">
                <dl class="calc calc-pre wbox" id="roc">
                    <dt>上轮：</dt>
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
                    <dt>本轮：</dt>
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
                        <p>您确定花费GXC猜矿石种类？<br/></p>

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

        <!--帮助-->
        <div class="quiz-pop helpHint" style="display:none;">
            <div class="g-popwp">
                <div class="g-pop-main-big-tit">
                    <h1>玩法说明：</h1>
                    <ul class="quiz-help-list">
                        <li>1.矿工将开采出4中矿石：铁矿、银矿、金矿、钻石。</li>
                        <li>2.点击矿石种类即选择矿工可能即将开采出的矿石种类</li>
                        <li>3.每次投入需要花费GXC，猜中矿工开采出来的矿石即可获得相应奖励。</li>
                        <li>4.每局矿工开采出矿石，矿场都会自动发放奖励，100局为一轮。</li>
                        <li>5.矿石选定规则如下：</li>
                        <li>每局玩家投入时间为60s，到截止时间时，锁定所有玩家投入，等待下一个GXC区块的产生（GXC每3s产生一个区块，故需要等待0-3秒），系统自动获得新的区块hash，并对hash值进行CRC16计算得到CRC值t，t值将在0-65536均匀分布，小于32441即为铁矿，大于32441小于54002即为银矿，大于51002小于64455即为金矿，大于64455即为钻石；该CRC16算法公开给玩家；
矿石的开采不可预料，请玩家谨慎参与，每次矿石对应的区块信息会公开发布以便玩家核对；
</li>
                        <li>注意：如果奖池额度不足以给玩家奖励，则玩家掏空奖池；每次返奖时，平台收取3%手续费，其他情况平台不收取任何费用，奖池过大时，平台将开展各种活动将奖池返奖给玩家，平台不动用奖池，玩家随时可以监控奖池变动。</li>
                    </ul>
                    <div class="g-popbtn">
                        <a class="btn btn-1 helpHintBtn">知道了</a>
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
                        <p class="ctr">GXC余额不足</p>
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

        <div id="quiz-share-pop" class="quiz-pop" style="display:none;">
            <div class="g-popwp">
                <div class="g-pop-main">
                    <div class="g-pop-txt">
                        <p class="ltr f28">点击复制发送给对方,对方复制了邀请码后打开布洛克城即可完成邀请(被邀请人每次返奖，邀请人能分到0.2%的奖励)</p>
                        <p class="ctr f40" style="margin: 25px 0;">¥<?php echo $code;?>¥</p>
                    </div>
                    <div class="g-popbtn g-margin-60">
                        <a class="btn btn-1" data-clipboard-text="#幸运矿工#复制这条信息，打开布洛克城，即可和你朋友一起[幸运矿工] ¥<?php echo $code;?>¥" id="btn_copyshare" onclick="">点击复制</a>
                    </div>
                    <a class="g-close" id="btn_hideshare"></a>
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
                        <h2>我的收益：<em></em>GXC</h2>

                        <p>(GXC链上处理将在3s左右自动入账)</p>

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

                        <div class="imgbox-4"><i class="pitypic" id="ngetImg"></i></div>
                        <h2 id="tipResult">很遗憾，您没有获得收益</h2>

                        <p class="timecal" style="display: none;">休息一下（<em>90s</em>）</p>

                        <p class="quiz-nextgame">下一局马上开始<span>.</span><span>.</span><span>.</span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 充值 -->
        <div class="g-popwp quiz-pay-page" style="display:none;" id="pop_recharge">
            <div class="pay-pop-box">
                <div class="pay-title">
                    <p>充值</p>
                    <i id="btn_closerechargepop"> X </i>
                </div>
                <!-- 选项 -->
                <div class="pay-type-box">
                    <p class="pay-name">支付类型</p>
                    <p class="pay-select">GXC</p>
                </div>
                <!-- 数 -->
                <div class="pay-num-box">
                    <div class="num-box num-pay"><input type="number" placeholder="请输入您要充值的GXC数量"  style="text-indent:10px;" id="input_paynumber" /></div>
                </div>
                <!-- 按钮 -->
                <button class="pay-btn" id="btn_pay">立即充值</button>
            </div>
        </div>
        <?php $this->endBody() ?>
        <?php if (YII_DEBUG) { ?>
            <script>
                // 初始化
                var vConsole = new VConsole();
            </script>
        <?php } ?>
    </body>
</html>
<?php $this->endPage() ?> 
