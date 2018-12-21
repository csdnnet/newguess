<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler = AppAssetN::register($this);
$bundler->css[] = 'css/seesaw/seesaw.css';
$bundler->js[] = 'js/lib/vue.min.js';
$bundler->js[] = 'js/lib/vue-resource.min.js';
$bundler->js[] = 'js/seesaw/seesaw.js';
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

                    //设置右上角按钮
                    ap.setOptionButton({
                        items: [{
                                title: '分享'
                            }],
                        onClick: function(data) {
                            ap.share({
                                title: '最强萌宠PK体重',
                                content: '偷偷进来玩，这个我只告诉了你.....',
                                image: 'https://game.mengbaofun.com/img/gamecenter/seesawicon.png',
                                url: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_base&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Fseesaw',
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
        <title>幸运跷跷板</title>
        <?php $this->head() ?>
    </head>
    <body ontouchstart="">
        <div id="my-dom" class="wp">            
            <i class="i-cloud-1"></i>
            <i class="i-cloud-2"></i>
            <i class="i-cloud-3"></i>
            <i class="i-cloud-4"></i>
            <section class="hd flex flex-v flex-pack-center">
                <h1 v-html="Title"></h1>
                <h1 v-show="curStep===2 || curStep===4 || curStep===6">第<span v-text="betStep"></span>次竞猜 剩余<span v-text="leftSecondTime"></span>秒</h1>
                <!--<h1 v-else v-text="headline"></h1>-->
                <p v-show="betingTitle" v-html="subTitle"></p>
            </section>
            <section class="bd">
                <!-- 动物 && 喂养 -->
                <div class="qqb">
                    <!-- 结果添加至style -webkit-animation:none; -webkit-transform:rotate(1deg); -->
                    <div class="animals" v-bind:style="{webkitAnimation: 'none',webkitTransform: 'rotate('+balanceStyleObj+'deg)'}">
                        <!-- 左边 -->
                        <div class="animals-left">
                            <ul class="animals-list">
                                <li v-for="(animal, index) in oAnimalArrL">
                                    <!-- 开奖时animal动画 i-egg-ani ; 投注时egg动画 i-egg-jump ; 开奖后 i-egg -->
                                    <i :class="{ 'i-egg i-egg-jump': eggAnimationL[index] === 'bet',
                                        'i-egg i-egg-ani': eggAnimationL[index] === 'award',
                                        '': eggAnimationL[index] == '',
                                        }"></i>
                                    <div class="animalbox">
                                        <!-- 动物图片 依次是鸡,鹅,鸭,孔雀,鸵鸟,凤凰-->
                                        <i :class=" animal.type === '1' ? 'i-chicken-ani' : '' ||
                                            animal.type === '2' ? 'i-duck-ani' : '' || 
                                            animal.type === '3' ? 'i-goose-ani' : '' || 
                                            animal.type === '4' ? 'i-peacock-male-ani' : '' ||
                                            animal.type === '5' ? 'i-duck-male-ani' : '' ||
                                            animal.type === '6' ? 'i-peacock-ani' : '' ">
                                        </i>
                                    </div>
                                    <span class="weight" v-text="(animal.weight!=='?')?animal.weight+'kg':'?'"></span>
                                    <!-- i-feed-ani -->
                                    <i class="i-feed i-feed-ani" v-show="feedAnimationLeft" style="display: none;"></i>
                                    <a class="feedbox" v-show="(curStep===8 && feedLeftNum <100 && feedLeftShow[index])" 
                                       @touchstart="btnFoodLeft">
                                        <i class="i-feedbag"></i>
                                        <span>-50金币</span>
                                        <strong class="feed-num" v-show="feedAnimationLeft" style="display: none;">-50</strong>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <!-- 右边 -->
                        <div class="animals-right">
                            <ul class="animals-list">
                                <li v-for="(animal, index) in oAnimalArrRreverse">
                                    <i :class="{ 'i-egg i-egg-jump': eggAnimationRreverse[index] === 'bet',
                                        'i-egg i-egg-ani': eggAnimationRreverse[index] === 'award',
                                        '': eggAnimationRreverse[index] == '',
                                        }"></i>
                                    <div class="animalbox">
                                        <i :class=" animal.type === '1' ? 'i-chicken-ani' : '' ||
                                            animal.type === '2' ? 'i-duck-ani' : '' || 
                                            animal.type === '3' ? 'i-goose-ani' : '' || 
                                            animal.type === '4' ? 'i-peacock-male-ani' : '' ||
                                            animal.type === '5' ? 'i-duck-male-ani' : '' ||
                                            animal.type === '6' ? 'i-peacock-ani' : '' ">
                                        </i>
                                    </div>
                                    <span class="weight" v-text="(animal.weight!=='?')?animal.weight+'kg':'?'"></span>
                                    <i class="i-feed i-feed-ani" v-show="feedAnimationRight" style="display: none;"></i>
                                    <a class="feedbox" v-show="(curStep===8 && feedRightNum <100 && feedRightShow[index])" 
                                       @touchstart="btnFoodRight">
                                        <i class="i-feedbag"></i>
                                        <span>-50金币</span>
                                        <strong class="feed-num" v-show="feedAnimationRight" style="display: none;">-50</strong>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- 金币投入 -->
                <div class="qqb-txt">
                    <div class="qqb-left-txt flex flex-v flex-pack-center">
                        <p>累计<span v-text="allGoldL"></span>金币</p>
                        <p>我投入了<span v-text="betGoldL"></span></p>
                    </div>
                    <div class="qqb-right-txt flex flex-v flex-pack-center">
                        <p>累计<span v-text="allGoldR"></span>金币</p>
                        <p>我投入了<span v-text="betGoldR"></span></p>
                    </div>
                </div>
                <div class="qqb-announce">
                    <h3>本次猜对的这方获得<span v-text="ratio"></span>分成！</h3>
                </div>
                <!-- 选择左边右边 -->
                <div class="qqb-handler">
                    <div class="qqb-handler-left">
                        <div class="btnsbox flex" @touchstart="chooseGoldLeft">
                            <a :class=" currentStyleLeft === 100 ? 'flex-u on' : 'flex-u' ">100</a>
                            <a :class=" currentStyleLeft === 1000 ? 'flex-u on' : 'flex-u' ">1000</a>
                            <a :class=" currentStyleLeft === 10000 ? 'flex-u on' : 'flex-u' ">10000</a>
                        </div>
                        <a class="btn" v-show="(curStep === 2 || curStep === 4 || curStep === 6)" @touchstart="guessWinLeft" style="display: none;">猜左边赢</a>
                        <a v-show="(curStep === 1 || curStep === 3 || curStep === 5 || curStep === 7 || 
                           curStep === 8 || curStep === 9 || curStep === 10)" class="btn btn-disable">猜左边赢</a>
                    </div>
                    <div class="qqb-handler-right">
                        <div class="btnsbox flex" @touchstart="chooseGoldRight">
                            <a :class=" currentStyleRight === 100 ? 'flex-u on' : 'flex-u' ">100</a>
                            <a :class=" currentStyleRight === 1000 ? 'flex-u on' : 'flex-u' ">1000</a>
                            <a :class=" currentStyleRight === 10000 ? 'flex-u on' : 'flex-u' ">10000</a>
                        </div>
                        <a class="btn" v-show="(curStep === 2 || curStep === 4 || curStep === 6)" @touchstart="guessWinRight" style="display: none;">猜右边赢</a>
                        <a v-show="(curStep === 1 || curStep === 3 || curStep === 5 || curStep === 7 || 
                           curStep === 8 || curStep === 9 || curStep === 10)" class="btn btn-disable">猜右边赢</a>
                    </div>
                </div>
            </section>
            <!-- 玩法介绍 按钮 -->
            <aside class="ect" >
                <a class="btn-rule" @touchstart="btnShowIntro">玩法介绍</a>
                <div class="wealth">
                    <i class="i-coin"></i>
                    <span v-text="accountGold"></span>
                    <a class="btn-add" @touchstart="btnAddGold">充值</a>
                </div>
            </aside>
        </div>

        <!-- 结果 输赢 -->
        <div class="pop" style="display: none;" id="bet-result" v-show="resultShowPop">
            <div class="pop-big">
                <div class="pop-tit">
                    <h2>本局结果</h2>
                    <a  class="pop-close" @touchstart="btnCloseResult">关闭</a>
                </div>
                <div class="pop-result">
                    <h3>共<span v-text="joinUser"></span>人参与，<span v-text="getUser"></span>人猜中<br/>总共收获<em v-text="getGold+'金币'"></em></h3>
                    <div class="pop-resultbox">
                        <!--  v-for 赢:pop-resultbox-win; 平局: pop-resultbox-draw 负: pop-resultbox-lose -->
                        <div class="pop-resultbox-left" :class="showResultStyle === 'left' ? 'pop-resultbox-win' : '' ||
                             showResultStyle === '' ? 'pop-resultbox-draw' : '' ||
                             showResultStyle === 'right' ? 'pop-resultbox-lose' : ''">
                            <h4 v-text="winLoseTextLeft"></h4>
                            <p>共<span v-text="allGoldL"></span>金币</p>
                            <div class="pop-result-tb">
                                <table>
                                    <thead>
                                        <tr >
                                            <th v-for="animal in oAnimalArrL">
                                    <div class="animalbox">
                                        <i  :class="animal.type === '1' ? 'i-chicken' : '' ||
                                            animal.type === '2' ? 'i-duck' : '' || 
                                            animal.type === '3' ? 'i-goose' : '' || 
                                            animal.type === '4' ? 'i-peacock-male' : '' ||
                                            animal.type === '5' ? 'i-duck-male' : '' ||
                                            animal.type === '6' ? 'i-peacock' : '' "></i>
                                    </div>
                                    <div class="pop-result-feed" v-text="animal.weight+'kg'"></div>
                                    </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th colspan="3">全部金币</th>
                                        </tr>
                                        <tr>
                                            <td v-text="index" v-for="index in arrallGoldL"></td>
                                        </tr>
                                        <tr>
                                            <th colspan="3">我的金币</th>
                                        </tr>
                                        <tr>
                                            <td v-text="index" v-for="index in arrbetGoldL"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- 负 -->
                        <div class="pop-resultbox-right" :class="showResultStyle === 'right' ? 'pop-resultbox-win' : '' ||
                             showResultStyle === '' ? 'pop-resultbox-draw' : '' ||
                             showResultStyle === 'left' ? 'pop-resultbox-lose' : ''">
                            <h4 v-text="winLoseTextRight"></h4>
                            <p>共<span v-text="allGoldR"></span>金币</p>
                            <div class="pop-result-tb">
                                <table>
                                    <thead>
                                        <tr>
                                            <th v-for="animal in oAnimalArrR">
                                    <div class="animalbox">
                                        <i  :class="animal.type === '1' ? 'i-chicken' : '' ||
                                            animal.type === '2' ? 'i-duck' : '' || 
                                            animal.type === '3' ? 'i-goose' : '' || 
                                            animal.type === '4' ? 'i-peacock-male' : '' ||
                                            animal.type === '5' ? 'i-duck-male' : '' ||
                                            animal.type === '6' ? 'i-peacock' : '' "></i>
                                    </div>
                                    <div class="pop-result-feed" v-text="animal.weight+'kg'"></div>
                                    </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th colspan="3">全部金币</th>
                                        </tr>
                                        <tr>
                                            <td v-text="index" v-for="index in arrallGoldR"></td>
                                        </tr>
                                        <tr>
                                            <th colspan="3">我的金币</th>
                                        </tr>
                                        <tr>
                                            <td v-text="index" v-for="index in arrbetGoldR"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <p class="pop-result-my" v-show="(mygetGold !== 0) && (showResultStyle === 'left' || showResultStyle === 'right')">恭喜，获得<em v-text="mygetGold+'金币'"></em></p>
                    <p class="pop-result-my" v-show="(mygetGold !== 0) && (showResultStyle === '')">将退回<em v-text="mygetGold+'金币'"></em></p>
                    <p class="pop-result-my" v-show="mygetGold === 0">很遗憾，没有猜中…</p>
                </div>
                <p class="pop-ready">下一局马上开始<span>.</span><span>.</span><span>.</span></p>
            </div>
        </div>

        <!-- 玩法介绍 详情 -->
        <div class="pop" style="display: none;" id="play-intro" v-show="playIntroPop">
            <div class="pop-big">
                <div class="pop-tit">
                    <h2>玩法介绍</h2>
                    <a class="pop-close" @touchstart="btnCloseIntro">关闭</a>
                </div>
                <div class="pop-rule">
                    <div class="pop-rule-top">
                        <h3>农场里有6种小动物在玩跷跷板，每个体重如下</h3>
                        <ul class="pop-rule-animals flex">
                            <li class="flex-u">
                                <div class="animalbox">
                                    <i class="i-chicken"></i>
                                </div>
                                <em>1kg</em>
                            </li>
                            <li class="flex-u">
                                <div class="animalbox">
                                    <i class="i-duck"></i>
                                </div>
                                <em>2kg</em>
                            </li>
                            <li class="flex-u">
                                <div class="animalbox">
                                    <i class="i-goose"></i>
                                </div>
                                <em>3kg</em>
                            </li>
                            <li class="flex-u">
                                <div class="animalbox">
                                    <i class="i-peacock-male"></i>
                                </div>
                                <em>4kg</em>
                            </li>
                            <li class="flex-u">
                                <div class="animalbox">
                                    <i class="i-duck-male"></i>
                                </div>
                                <em>5kg</em>
                            </li>
                            <li class="flex-u">
                                <div class="animalbox">
                                    <i class="i-peacock"></i>
                                </div>
                                <em>6kg</em>
                            </li>
                        </ul>
                        <p>跷跷板左右PK重量，分3次随机派出一种小动物站在跷跷板上，最终更重的一边获胜！</p>
                    </div>
                    <ul class="pop-rule-txt">
                        <li>在每次PK前，玩家都可以投入金币竞猜哪边最终获胜。</li>
                        <li>获胜方按比例分负方投入金币，3次竞猜依次分60%、25%、10%，再根据各玩家投入占比计算收益。平局时则退还玩家的金币。</li>
                        <li>三次PK结束后可用50金币喂养小动物，一边合计最多增加3kg，喂养金币只消耗不产生收益。 </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- 本次竞猜已结束浮层 -->
        <div class="pop-over" style="display: none;" id="game-over" v-show="gameOverPop">
            <p v-text="thisTimeOVerText">本次竞猜已结束</p>
        </div>

        <!-- 已结束 -->
        <div class="pop" style="display:none;" id="finish-pop" v-show="finishedPop">
            <div class="pop-txt">
                <div class="poptext flex flex-v flex-pack-center">
                    <p>本次竞猜已结束，下次要早一点……</p>
                </div>
                <div class="popbtns">
                    <a @touchstart="btnCloseFinish">知道了</a>
                </div>
                <a class="pop-close" @touchstart="btnCloseFinish">关闭</a>
            </div>
        </div>

        <!-- 错误浮层 -->
        <div class="pop" style="display:none;" id="logout-pop" v-show="logoutShowPop">
            <div class="pop-txt">
                <div class="poptext flex flex-v flex-pack-center">
                    <p>你已长时间离开游戏</p>
                </div>
                <div class="popbtns">
                    <a @touchstart="btnCloseLogout">重新开始</a>
                </div>
                <a class="pop-close" @touchstart="btnCloseLogout">关闭</a>
            </div>
        </div>

        <!-- 错误浮层 -->
        <div class="pop" style="display:none;" id="error-pop" v-show="errorShowPop">
            <div class="pop-txt">
                <div class="poptext flex flex-v flex-pack-center">
                    <p v-text="errorText"></p>
                </div>
                <div class="popbtns">
                    <a @touchstart="btnCloseError">知道了</a>
                </div>
                <a class="pop-close" @touchstart="btnCloseError">关闭</a>
            </div>
        </div>

        <!-- 错误浮层 -->
        <div class="pop" style="display:none;">
            <div class="pop-txt">
                <div class="poptext flex flex-v flex-pack-center">
                    <p>玩法升级，敬请期待</p>
                </div>
                <div class="popbtns">
                    <a>知道了</a>
                </div>
                <a class="pop-close">关闭</a>
            </div>
        </div>

        <!-- 金币不足 -->
        <div class="pop"  style="display: none" id="get-gold" v-show="lackGoldPop" >
            <div class="pop-txt">
                <div class="poptext flex flex-v flex-pack-center">
                    <p v-text="lackGoldText"></p>
                </div>
                <div class="popbtns">
                    <a @touchstart="btnGetGold">获得金币</a>
                </div>
                <a class="pop-close" @touchstart="btnCloseGold">关闭</a>
            </div>
        </div>

        <script type="text/javascript">
            window.onresize = fnScale;
            function fnScale() {
                var myDom = document.querySelector("#my-dom");
                var bodyWidth = document.documentElement.clientWidth;
                var bodyHeight = document.documentElement.clientHeight;
                var scaleX = (bodyWidth / 750).toFixed(3);
                var scaleY = (bodyHeight / 1334).toFixed(3);
                var iScale = scaleX > scaleY ? scaleY : scaleX;
                myDom.style.webkitTransform = "scale(" + iScale + ")";
                myDom.style.marginLeft = (bodyWidth - 750 * iScale) / 2 + "px";
                myDom.style.marginTop = (bodyHeight - 1334 * iScale) / 2 + "px";
            }
            fnScale();
        </script>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?> 