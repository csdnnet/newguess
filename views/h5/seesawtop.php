<?php
/**
 * Created by PhpStorm.
 * User: Kevin
 * Date: 2018/3/12
 * Time: 14:29
 */
use app\assets\AppAssetN;

$bundler = AppAssetN::register($this);
$bundler->css[] = 'css/seesaw/seesawtop.css';
$bundler->js[] = 'js/seesaw/seesawtop.js';
?>
<?php $this->beginPage() ?>
<!DOCTYPE HTML>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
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
    <title>跷跷板</title>
    <?php $this->head() ?>
</head>
<body ontouchstart="">
    <div id="my-dom" class="wp">
        <i class="i-cloud-1"></i>
        <i class="i-cloud-2"></i>
        <i class="i-cloud-3"></i>
        <i class="i-cloud-4"></i>
        <section class="topic">
            <a class="topic-link" @touchstart="btnLookRank">当前奖金已达<span v-text="(bonusPool + '万')"></span>金币</a> <!-- 每天集星星分 2000 万奖金 -->
            <div class="topic-txt">
                <p>我已收集 <span v-text="collectedStar"></span> 星</p>
            </div>
        </section>
        <section class="hd flex flex-v flex-pack-center">
            <h1 v-html="Title"></h1>
            <h1 v-show="curStep===2 || curStep===4 || curStep===6">第 <span v-text="betStep"></span> 次竞猜 剩余 <span v-text="leftSecondTime"></span> 秒</h1>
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
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- 积分投入 -->
            <div class="qqb-txt">
                <div class="qqb-left-txt flex flex-v flex-pack-center">
                    <p>累计 <span v-text="allGoldL"></span> 次投入</p>
                    <p>我投入了 <span v-text="betGoldL"></span> 次</p>
                </div>
                <div class="qqb-right-txt flex flex-v flex-pack-center">
                    <p>累计 <span v-text="allGoldR"></span> 次投入</p>
                    <p>我投入了 <span v-text="betGoldR"></span> 次</p>
                </div>
            </div>
            <div class="qqb-announce">
                <!-- <h3>10 积分得 1 星，全猜对翻 2 倍</h3> -->
                <h3>本次猜对每次投入得 <span v-text="msgStar"></span> 星</h3>
            </div>
            <!-- 选择左边右边 -->
            <div class="qqb-handler">
                <div class="qqb-handler-left">
                    <a style="display: none;" class="btn" :class="{ 'btn-gold' : useScoreOrGold === 'scores' }"
                       v-show="(curStep === 2 || curStep === 4 || curStep === 6) && (betMaximums === false)" @touchstart="guessWinLeft">
                        猜左边赢<em v-text="minusTenText"></em> <!-- -10 积分/金币 -->
                    </a>
                    <a v-show="(curStep === 1 || curStep === 3 || curStep === 5 || curStep === 7 || curStep === 8 || curStep === 9 || curStep === 10
                       || betMaximums === true)" class="btn btn-disable">
                        猜左边赢<em v-text="minusTenText"></em>
                    </a>
                </div>
                <div class="qqb-handler-right">
                    <a style="display: none;" class="btn" :class="{ 'btn-gold' : useScoreOrGold === 'scores' }"
                       v-show="(curStep === 2 || curStep === 4 || curStep === 6) && (betMaximums === false)" @touchstart="guessWinRight">
                        猜右边赢<em v-text="minusTenText"></em>
                    </a>
                    <a v-show="(curStep === 1 || curStep === 3 || curStep === 5 || curStep === 7 || curStep === 8 || curStep === 9 || curStep === 10
                       || betMaximums === true)" class="btn btn-disable">
                        猜右边赢<em v-text="minusTenText"></em>
                    </a>
                </div>
            </div>
        </section>
        <!-- 玩法介绍 按钮 -->
        <aside class="ect">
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
                <a class="pop-close" @touchstart="btnCloseResult">关闭</a>
            </div>
            <div class="pop-result">
                <h3>共<span v-text="joinUser"></span>人参与，<span v-text="getUser"></span>人猜中<br/>共产生<em v-text="(getAllStars + '星')"></em></h3>
                <div class="pop-resultbox">
                    <!-- 胜  v-for 赢:pop-resultbox-win; 平局: pop-resultbox-draw 负: pop-resultbox-lose-->
                    <div class="pop-resultbox-left" 
                         :class="showResultStyle === 'left' ? 'pop-resultbox-win' : '' || showResultStyle === '' ? 'pop-resultbox-draw' : '' ||
                                 showResultStyle === 'right' ? 'pop-resultbox-lose' : ''">
                        <h4 v-text="winLoseTextLeft"></h4> <!-- win or lose -->
                        <p>共<span v-text="allGoldL"></span>次投入</p>
                        <div class="pop-result-tb">
                            <table>
                                <thead>
                                    <tr>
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
                                        <td colspan="3">
                                            <div class="pop-result-star">
                                                <!--胜 ico-mine  负 ico-mine-lose 平局 ico-mine-draw所得星星数 -->
                                                <span :class="showResultStyle === 'left' ? 'ico-mine' : '' || showResultStyle === '' ? 'ico-mine-draw' : '' ||
                                                              showResultStyle === 'right' ? 'ico-mine-lose' : ''" 
                                                      v-text="showResultStyle === 'left' ? personalWinStars : null"></span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- 负 -->
                    <div class="pop-resultbox-right" 
                         :class="showResultStyle === 'right' ? 'pop-resultbox-win' : '' || showResultStyle === '' ? 'pop-resultbox-draw' : '' ||
                                 showResultStyle === 'left' ? 'pop-resultbox-lose' : ''">
                        <h4 v-text="winLoseTextRight"></h4> <!-- win or lose -->
                        <p>共<span v-text="allGoldR"></span>次投入</p>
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
                                        <td colspan="3">
                                            <div class="pop-result-star">
                                                <span :class="showResultStyle === 'right' ? 'ico-mine' : '' || showResultStyle === '' ? 'ico-mine-draw' : '' || 
                                                              showResultStyle === 'left' ? 'ico-mine-lose' : ''" 
                                                       v-text="showResultStyle === 'right' ? personalWinStars : null"></span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <p class="pop-result-my">本场已集<em v-text="(mygetGold + '星')"></em>，第<em v-text="myRank"></em>名</p>
                <!-- <p class="pop-result-my" v-show="(mygetGold !== 0) && (showResultStyle === '')">将退回<em v-text="mygetGold">星</em></p> -->
                <!-- <p class="pop-result-my" v-show="mygetGold === 0">很遗憾，没有猜中…</p> -->
                <div class="popbtns">
                    <a @touchstart="btnLookRank">查看排名</a>
                </div>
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
                    <p>翘翘板左右PK重量，分三次随机派出一种小动物站在翘翘板上，最终更重的一边获胜！</p>
                </div>
                <ul class="pop-rule-txt">
                    <li>在每次PK前，玩家都可以投入金币和积分竞猜哪边最终获胜。</li>
                    <li>获胜方获得星星奖励，3次竞猜每次投入分别得3、2、1星，每局竞猜可金币投10次、积分投10次。每日10点、14点、20点、24点集星排行榜前100名均分奖金，第1名奖励均分金币的3倍、第2-5名奖励2倍。</li>
                    <li>每场至少分500万金币奖励，玩的人越多，奖金越高！</li>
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

    <!-- 长时间离开错误浮层 -->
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
                <p v-html="errorText"></p>
            </div>
            <div class="popbtns">
                <a @touchstart="btnCloseError">知道了</a>
            </div>
            <a class="pop-close" @touchstart="btnCloseError">关闭</a>
        </div>
    </div>

    <!-- 金币上限弹窗 -->
    <div class="pop" style="display:none;" id="maximum-pop" v-show="errorMaximumsPop">
        <div class="pop-txt">
            <div class="poptext flex flex-v flex-pack-center">
                <p v-html="maximumsText"></p>
            </div>
            <div class="popbtns">
                <a @touchstart="btnUseScores">不再提醒</a> <!-- 确定 知道了 -->
            </div>
            <a class="pop-close" @touchstart="btnCloseMaximums">关闭</a>
        </div>
    </div>

    <!-- 升级等提示浮层 -->
    <div class="pop" style="display:block;" id="update_pop" v-show="showUpdatePop">
        <div class="pop-txt">
            <div class="poptext flex flex-v flex-pack-center">
                <p>跷跷板将于今日晚 20点开奖后下线<br/>欢迎体验更刺激的幸运萌宠</p>
                <!-- <p>玩法升级，一天四场开奖2000万金币<br/>更刺激，敬请期待</p> -->
                <!-- <p>网络繁忙，连接失败</p> -->
            </div>
            <div class="popbtns">
                <!-- <a>知道了</a> -->
                <a @touchstart="btnGoNow">立即前往</a>
            </div>
            <a class="pop-close" @touchstart="btnCloseUpdate">关闭</a>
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
    <script src="/js/lib/vue.min.js"></script>
    <script src="/js/lib/vue-resource.min.js"></script>
    <?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>