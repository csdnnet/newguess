<template>
  <div id="guess" style="height: 100%;">
    <div style="display: ; " class="quiz-pop" v-show="isShowLoadingDiv">
      <div
        style="position: absolute;top: 0;left: 0; width: 100%;height: 100%; background-color: #f5f5f5;opacity:0.5;z-index: 1000;"
      ></div>
      <div
        style="position: absolute;top: 50%; left: 50%; width: 32px; height: 32px; margin-top: -16px; margin-left: -16px;  z-index: 1001;text-align:center;"
      >
        <img src="/static/img/jewel/gemquiz/loading.gif">
      </div>
    </div>

    <!--尺寸：1080x1781; 用js等比例缩小以适配各屏幕-->
    <div class="quiz" style="display: none;" v-show="isShowMain">
      <div class="header-notice">
        <ul
          class="header-own-list"
          v-show="isShowOwnList"
          style="display: none;"
          @click="isShowOwnList=false;"
        >
          <li class="header-own-list-user">
            <a href="/luckyminer/miner/usercenter">{{$t("Personal Center")}}</a>
          </li>
          <!-- <li  @click="dividendsShow=true">分红</li> -->
          <li class="header-own-list-contact" @click="showContact">联系我们</li>
        </ul>
        <img
          class="header-center"
          src="/static/img/jewel/gemquiz/own.png?v=2"
          @click="isShowOwnList=!isShowOwnList;"
        >
        <p>
          奖池金额已达
          <span class="header-pool-num" v-text="getPool">0</span> GXC
        </p>
        <img class="header-share" src="/static/img/jewel/gemquiz/share.png?v=2" v-on:click="showSharePop">
      </div>
      <div class="gamebox">
        <!-- 开矿倒数时间 -->
        <div class="cutstone">
          <p class="countDown" v-show="isShowCountDown">
            开始投入，距下次矿石开采还剩
            <em v-text="countDownBlock">-</em> 区块
          </p>
          <p class="waitCut" style="display: none;" v-show="isShowWaitCut">
            等待开矿中
            <span>.</span>
            <span>.</span>
            <span>.</span>
          </p>
        </div>
        <div class="blockinfo">
          <p>
            当前区块：
            <span v-html="curBlockNum"></span>
          </p>
          <p>
            锁定区块：
            <span v-html="lockBlockNum"></span>
          </p>
          <p>
            开奖区块：
            <span v-html="openBlockNum"></span>
          </p>
        </div>
        <div>
          <i class="i-kuanggong" style="display: ;" id="i-kuanggong"></i>
        </div>

        <p class="account-rule-box" @click="showHelpHint">
          <i class="rule-icon"></i>
        </p>
        <a class="ticket-icon" href="/luckyminer/miner/coupon" style="display:;"></a>
        <!--                <ul class="gamelist"></ul>-->
      </div>

      <!-- 滚动消息 -->
      <div class="header-msg">
        <img src="/static/img/jewel/gemquiz/icon_notice.png?v=2">
        <p v-html="textNotice" class="header-p">开出钻石可获得高额50倍收益哦！</p>
        <div class="jewelsum">
          <p>本局投入总额：</p>
          <ul class="wbox">
            <li class="redjewel">
              <i class="i-jewel i-jewel-red"></i>
              <span v-text="(turn[1] < 1000000 ? turn[1] : turn[1].toFixed(2) + '万')"></span>
            </li>
            <li class="greenjewel">
              <i class="i-jewel i-jewel-green"></i>
              <span v-text="(turn[2] < 1000000 ? turn[2] : turn[2].toFixed(2) + '万')"></span>
            </li>
            <li class="bluejewel">
              <i class="i-jewel i-jewel-blue"></i>
              <span v-text="(turn[3] < 1000000 ? turn[3] : turn[3].toFixed(2) + '万')"></span>
            </li>
            <li class="purplejewel">
              <i class="i-jewel i-jewel-purple"></i>
              <span v-text="(turn[4] < 1000000 ? turn[4] : turn[4].toFixed(2) + '万')"></span>
            </li>
          </ul>
        </div>
      </div>
      <!-- 分界线 -->
      <div class="icon-box">
        <ul class="gamelist">
          <li>
            <i class="i-jewel i-jewel-question"></i>
          </li>
          <li v-for="value,index in reverseround">
            <i class="i-jewel" :class="jewelcnf[value]"></i>
          </li>
        </ul>
      </div>

      <!-- 图标猜测区 -->
      <div class="handler">
        <ul class="handler-list wbox" style="display: ;">
          <li
            class="redgem"
            :class="{ actived: (myturn[1] !== 0), 'jewelbg-on': (typeId === 1) }"
            @click="chooseGems(1)"
          >
            <!-- icon -->
            <a class="jewelbg">
              <i class="i-jewel i-jewel-red"></i>
            </a>
            <p>
              猜中赚
              <span
                v-text="(myturn[1] > 0 ? (myturn[1] > 10000 ? (myturn[1] / 10000 * 2).toFixed(2) + '万' : (myturn[1] * 2).toFixed(2)) : '2倍')"
              ></span>
            </p>
            <div class="bet-num" v-text="myturn[1]"></div>
            <div class="addnumbox rednumbox" style="display: none;">
              <i class="i-jewel i-jewel-red"></i>
            </div>
          </li>
          <li
            class="greengem"
            :class="{ actived: (myturn[2] !== 0), 'jewelbg-on': (typeId === 2) }"
            @click="chooseGems(2)"
          >
            <a class="jewelbg">
              <i class="i-jewel i-jewel-green"></i>
            </a>
            <p>
              猜中赚
              <span
                v-text="(myturn[2] > 0 ? (myturn[2] > 10000 ? (myturn[2] / 10000 * 3).toFixed(2) + '万' : (myturn[2] * 3).toFixed(2)) : '3倍')"
              ></span>
            </p>
            <div class="bet-num" v-text="myturn[2]"></div>

            <div class="addnumbox greennumbox" style="display: none;">
              <i class="i-jewel i-jewel-green"></i>
            </div>
          </li>
          <li
            class="bluegem"
            :class="{ actived: (myturn[3] !== 0), 'jewelbg-on': (typeId === 3) }"
            @click="chooseGems(3)"
          >
            <a class="jewelbg">
              <i class="i-jewel i-jewel-blue"></i>
            </a>
            <p>
              猜中赚
              <span
                v-text="(myturn[3] > 0 ? (myturn[3] > 10000 ? (myturn[3] / 10000 * 6).toFixed(2) + '万' : (myturn[3] * 6).toFixed(2)) : '6倍')"
              ></span>
            </p>
            <div class="bet-num" v-text="myturn[3]"></div>

            <div class="addnumbox bluenumbox" style="display: none;">
              <i class="i-jewel i-jewel-blue"></i>
            </div>
          </li>
          <li
            class="purplegem"
            :class="{ actived: (myturn[4] !== 0), 'jewelbg-on': (typeId === 4) }"
            @click="chooseGems(4)"
          >
            <a class="jewelbg">
              <i class="i-jewel i-jewel-purple"></i>
            </a>
            <p>
              猜中赚
              <span
                v-text="(myturn[4] > 0 ? (myturn[4] > 10000 ? (myturn[4] / 10000 * 50).toFixed(2) + '万' : (myturn[4] * 50).toFixed(2)) : '50倍')"
              ></span>
            </p>
            <div class="bet-num" v-text="myturn[4]"></div>

            <div class="addnumbox purplenumbox" style="display: none;">
              <i class="i-jewel i-jewel-purple"></i>
            </div>
          </li>
        </ul>
      </div>

      <!-- 按钮 -->
      <div class="bet-btn-box">
        <div class="btn-box btn-box-top">
          <button class="btn-harf" @click="setTurnHalve">1/2</button>
          <button class="btn-reduce" @click="setTurnReduce"></button>
          <div class="btn-num-wrap">
            <span v-text="turncost">1.00</span> GXC
          </div>
          <button class="btn-add" @click="setTurnAdd"></button>
          <button class="btn-double" @click="setTurnDouble">2倍</button>
        </div>
        <div class="btn-box btn-box-bot">
          <button class="btn-max" @click="setTurnMax">MAX</button>
          <button class="btn-reset" @click="setTurnReset">重置</button>
          <div class="account-box">
            <p class="account-num-txt">账户余额</p>
            <p class="account-num">
              <span>
                <em
                  v-text="(crypto < 1000000 ? (crypto) : (crypto / 10000).toFixed(4).toString() + '万 ')"
                >-</em> &nbsp;GXC
              </span>
            </p>
          </div>
          <button class="account-pay" @click="showPaypop">充值</button>
          <div class="payarea">
            <div>自动投入 &nbsp;
              <div class="totast" v-show="hasauotoTap">
                <div class="title">
                  <p>下局投入 铁矿:{{autoturn['1']}}，银矿:{{autoturn['2']}}，金矿:{{autoturn['3']}}，钻石:{{autoturn['4']}}&nbsp;(单位:GXC)</p>
                </div>
              </div>
            </div>
            <div>
              <div class="minercell-value">
                <label class="minerswitch">
                  <input
                    type="checkbox"
                    class="minerswitch-input"
                    ref="minerswitch"
                    @click="useAutominer"
                  >
                  <span class="minerswitch-core"></span>
                  <div class="minerswitch-label"></div>
                </label>
              </div>
            </div>
            <div>
              <button class="btn-pay" style="width: 100%;" @click="gemTap(typeId, true)">投入</button>
            </div>
          </div>
        </div>
      </div>

      <!-- 统计 -->
      <div class="cale-box" style="display: ;">
        <dl class="calc calc-pre wbox">
          <dt>上轮</dt>
          <dd class="calcbox lastred">
            <i class="i-jewel i-jewel-red"></i>
            <span v-text="lastround[1]"></span>
          </dd>
          <dd class="calcbox lastgreen">
            <i class="i-jewel i-jewel-green"></i>
            <span v-text="lastround[2]"></span>
          </dd>
          <dd class="calcbox lastblue">
            <i class="i-jewel i-jewel-blue"></i>
            <span v-text="lastround[3]"></span>
          </dd>
          <dd class="calcbox lastpurple">
            <i class="i-jewel i-jewel-purple"></i>
            <span v-text="lastround[4]"></span>
          </dd>
        </dl>
        <dl class="calc calc-now wbox">
          <dt>本轮</dt>
          <dd class="calcbox thisred">
            <i class="i-jewel i-jewel-red"></i>
            <span v-text="thisround[1]"></span>
          </dd>
          <dd class="calcbox thisgreen">
            <i class="i-jewel i-jewel-green"></i>
            <span v-text="thisround[2]"></span>
          </dd>
          <dd class="calcbox thisblue">
            <i class="i-jewel i-jewel-blue"></i>
            <span v-text="thisround[3]"></span>
          </dd>
          <dd class="calcbox thispurple">
            <i class="i-jewel i-jewel-purple"></i>
            <span v-text="thisround[4]"></span>
          </dd>
        </dl>
      </div>
      <!-- main end -->
      <!-- 统计 -->
      <div class="contactus" style="display: none;">
        <p>客服微信号：Lucky_miners</p>
      </div>

      <div class="re-table-box">
        <ul>
          <li :class="isShowHistory?'on':''" @click="clickHistory">游戏历史</li>
          <li :class="isShowUserHistory?'on':''" @click="clickUserHistory">参与历史</li>
        </ul>
        <table v-show="isShowHistory">
          <thead>
            <tr>
              <th class="row-cell-x">轮次</th>
              <th class="row-cell-x">结果</th>
              <th class="row-cell-x">开奖区块</th>
              <th class="row-cell-x">倍数</th>
              <th class="row-cell-x">验证</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="value,index in history">
              <td class="row-cell-x" v-html="value.roundid + '-' +value.turnid"></td>
              <td
                class="row-cell-x"
                v-html="resultConfig[value.resultboxid]+'(CRC16:'+value.crc16+')'"
              ></td>
              <td
                class="row-cell-x"
                v-html="'<a href=https://block.gxb.io/?from=singlemessage&isappinstalled=1#/block/' + value.settlement_block_id + '>' + value.settlement_block_id + '</a>'"
              ></td>
              <td class="row-cell-x" v-html="value.resultmul"></td>
              <td class="row-cell-x" @click="varHistory(value)">
                <a>验证</a>
              </td>
            </tr>
          </tbody>
        </table>

        <table style="display: none" v-show="isShowUserHistory">
          <thead>
            <tr>
              <th class="row-cell">参与时间</th>
              <th class="row-cell">铁矿</th>
              <th class="row-cell">银矿</th>
              <th class="row-cell">金矿</th>
              <th class="row-cell">钻石</th>
              <th class="row-cell">状态</th>
              <th class="row-cell">奖励</th>
              <th class="row-cell">验证</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="value,index in userHistory">
              <td class="row-cell" v-text="formatDateTime(parseInt(value.ctime) * 1000)"></td>
              <td class="row-cell" v-text="parseFloat(value.box1).toFixed(2)"></td>
              <td class="row-cell" v-text="parseFloat(value.box2).toFixed(2)"></td>
              <td class="row-cell" v-text="parseFloat(value.box3).toFixed(2)"></td>
              <td class="row-cell" v-text="parseFloat(value.box4).toFixed(2)"></td>
              <td
                class="row-cell"
                v-text="(value.status >= 2 ? '已开奖' : (value.status == 1 ? '开奖中' : '待开奖'))"
              ></td>
              <td class="row-cell" v-text="parseFloat(value.income).toFixed(2)"></td>
              <td class="row-cell" @click="varUserHistory(value)">
                <a>验证</a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!--文字浮层-->
    <div class="quiz-pop-scroll maxGemNum" style="display:none;" v-show="isShowMaxGemPop">
      <div class="g-popwp">
        <div class="poptxt poptxt-2">
          <p v-text="textMaxGemtip"></p>
        </div>
      </div>
    </div>

    <!--文字浮层-->
    <div class="quiz-pop-scroll errPop" style="display:none;" v-show="isShowErrPop">
      <div class="g-popwp">
        <div class="poptxt poptxt-2">
          <p v-text="textErrtip"></p>
        </div>
      </div>
    </div>

    <!--不再提示-->
    <div class="quiz-pop" style="display:none;">
      <div class="g-popwp">
        <div class="g-pop-main">
          <div class="g-pop-txt">
            <p>您确定花费GXC猜矿石种类？
              <br>
            </p>

            <p class="g-lblbox">
              <input type="checkbox">
              <label for="tip" class="g-lbltip">今日不再提示</label>
            </p>
          </div>
          <div class="g-popbtn g-margin-30">
            <a class="btn btn-2 quiz-pop-bg-btn">取消</a>
            <a class="btn btn-1 quiz-pop-bg-btn">确 定</a>
          </div>
          <a class="g-close quiz-pop-bg-btn"></a>
        </div>
      </div>
    </div>
    <!--自动下注弹窗-->
    <div class="quiz-pop autoinfopop" style="display:none;" v-show="showAutoInfo">
      <div class="g-popwp">
        <div class="g-pop-main-big-tit">
          <h1>自动投入确认</h1>
          <div class="settings">
            <p>自动投入信息：(单位EOS)</p>
            <div class="vals">
              <div>
                <span>铁矿</span>
                <input type="number" v-model="autoturn['1']" @blur="blurOfv">
              </div>
              <div>
                <span>银矿</span>
                <input type="number" v-model="autoturn['2']" @blur="blurOfv">
              </div>
              <div>
                <span>金矿</span>
                <input type="number" v-model="autoturn['3']" @blur="blurOfv">
              </div>
              <div>
                <span>钻石</span>
                <input type="number" v-model="autoturn['4']" @blur="blurOfv">
              </div>
            </div>
            <div>
              <span>倍率</span>
              <input
                type="number"
                placeholder="默认倍数为1，最高2倍"
                v-model="autotimes"
                @blur="bluroftimes"
              > 倍
            </div>
            <div class="autoQuizBox">
              <label for="autoQuiz">
                <input
                  type="checkbox"
                  name="autoQuiz"
                  id="autoQuiz"
                  style="display: none;"
                  ref="autoQuiz"
                >
                <span></span> 中奖后自动取消自动投入
              </label>
            </div>
          </div>
          <ul class="quiz-help-list">
            <li>1.单项设置最低投入0.5，最高100，请慎重设置。</li>
            <li>2.单项超过最高限制，则按最高限额处理，请注意。</li>
            <li>3.自动投入开启后，优惠券将无法使用。</li>
            <li>4.如余额不足，将自动关闭自动投入。</li>
            <li>5.自动投入时可选择下局投入为上局投入的倍数，默认倍数为1，限制1-2，支持两位小数设定。</li>
            <li>6.如有对上述说明有任何疑问和质疑，可以联系客服为您详细解答。</li>
            <li>特别注意：自动投入开始后，务必停留在投入页面，否则会停止自动投注；自动投入风险大，请谨慎参与，自动投入导致的损失，请自担责任。</li>
          </ul>
          <div class="confirmAuto" @click="emitSettingFun">确认</div>
          <a class="g-close helpHintBtn" @click="showAutoInfo=false,closeAutominer()"></a>
        </div>
      </div>
    </div>
    <!--帮助-->
    <div class="quiz-pop" style="display:none;" v-show="isShowHelpHint">
      <div class="g-popwp">
        <div class="g-pop-main-big-tit">
          <h1>玩法说明</h1>
          <ul class="quiz-help-list">
            <li>1.矿工将开采出4中矿石：铁矿、银矿、金矿、钻石。</li>
            <li>2.点击矿石种类即选择矿工可能即将开采出的矿石种类</li>
            <li>3.每次投入需要花费GXC，猜中矿工开采出来的矿石即可获得相应奖励。</li>
            <li>4.每局矿工开采出矿石，矿场都会自动发放奖励，100局为一轮。</li>
            <li>5.矿石选定规则如下：</li>
            <li>
              每局玩家投入时间为15个区块，到截止区块时(区块ID在本局开始时已经固定)，锁定所有玩家投入并等待下一个区块的产生（GXChain每3s产生一个区块，故需要等待0-3秒），系统自动获得新的区块hash，并对hash值进行CRC16计算得到CRC值t，t值将在0-65536均匀分布，t&lt;32441即为铁矿，32441&le;t&lt;54002即为银矿，54002&le;t&lt;64456即为金矿，t&ge;64456即为钻石；该CRC16算法公开给玩家；
              矿石的开采不可预料，请玩家谨慎参与，每次挖出矿石对应区块ID可在游戏历史中查证；
            </li>
            <li>注意：奖池余额不够瓜分时，奖池会保留20%作为储备投入下一局奖池，玩家瓜分剩余80%，保证游戏持续运行；每次返奖时，平台收取3%手续费，其他情况平台不收取任何费用，奖池过大时，平台将开展各种活动将奖池返奖给玩家，平台不动用奖池，玩家随时可以监控奖池变动。</li>
            <li>如有对上述说明有任何疑问和质疑，可以联系客服为您详细解答</li>
          </ul>
          <a class="g-close helpHintBtn" @click="hideHelpHint"></a>
        </div>
      </div>
    </div>

    <!--文字-->
    <div class="g-pop" style="display:none;" v-show="isShowRecharge">
      <div class="g-popwp">
        <div class="g-pop-main">
          <div class="g-pop-txt">
            <p class="ctr">GXC余额不足</p>
          </div>
          <div class="g-popbtn">
            <a class="btn btn-2" @click="hideRecharge">取消</a>
            <a class="btn btn-1" @click="showPaypop">充值</a>
          </div>
          <a class="g-close" @click="hideRecharge"></a>
        </div>
      </div>
    </div>

    <div class="quiz-pop" style="display:none;" v-show="isShowSharePop">
      <div class="g-popwp">
        <div class="g-pop-main g-pop-share">
          <div>
            <p class="ctr g-pop-share-title">您的邀请码</p>
            <p class="ctr g-pop-share-code" style="margin: 25px 0;"></p>
          </div>

          <div class="g-popbtn g-margin-30">
            <a
              class="btn btn-1"
              data-clipboard-text="#幸运矿工#
                                        复制这条信息，打开布洛克城，马上瓜分GXC奖池吧 "
              id="btn_copyshare"
              onclick
            >点击复制</a>
          </div>

          <div class="g-pop-txt">
            <p class="ltr f28">点击复制发送给对方,对方复制了邀请码后打开布洛克城即可完成邀请(被邀请人每次返奖，平台给予返奖额度的0.2%奖励邀请人)</p>
          </div>
          <a class="g-close" @click="hideSharePop"></a>
        </div>
      </div>
    </div>

    <!-- loading -->
    <div class="quiz-pop-scroll pop-loading" style="display:none;" v-show="isShowLoading">
      <div class="g-popwp">
        <div class="poptxt-loading">
          <i class="g-loading"></i>
        </div>
      </div>
    </div>

    <!-- 本场结果 -->
    <div class="quiz-pop getGem z-1001" style="display:none;" v-show="isShowGetGemPop">
      <div class="g-popwp">
        <div class="g-pop-main-mid">
          <div class="quiz-pop-result">
            <h1>
              恭喜您，中奖啦
              <span class="close-btn" @click="hideGetGemPop">×</span>
            </h1>

            <div class="imgbox-3">
              <i
                class="miyinpic"
                v-bind:style="{backgroundImage: 'url(/static/img/jewel/gemquiz/icon_guess' + result + '.png?v=2)'}"
              ></i>
            </div>
            <h2>
              我的收益：
              <em v-text="floatMy"></em>GXC
            </h2>

            <p>(GXC链上处理将在3s左右自动入账)</p>

            <p class="timecal" style="display: none;">
              休息一下（
              <em>90s</em>）
            </p>

            <p class="quiz-nextgame">
              下一局马上开始
              <span>.</span>
              <span>.</span>
              <span>.</span>
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- 本场结果-遗憾 -->
    <div class="quiz-pop ngetGem z-1001" style="display:none;" v-show="isShowNGetGemPop">
      <div class="g-popwp">
        <div class="g-pop-main-mid g-pop-main-mid-noget">
          <div class="quiz-pop-result">
            <h1>
              本局结果
              <span class="close-btn" @click="hideGetGemPop">×</span>
            </h1>

            <div class="imgbox-4">
              <i
                class="pitypic"
                v-bind:style="{backgroundImage: 'url(/static/img/jewel/gemquiz/icon_guess' + result + '.png?v=2)'}"
              ></i>
            </div>
            <h2 v-text="textTipResult">很遗憾，您没有获得收益</h2>

            <p class="timecal" style="display: none;">
              休息一下（
              <em>90s</em>）
            </p>
            <p class="quiz-nextgame">
              下一局马上开始
              <span>.</span>
              <span>.</span>
              <span>.</span>
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- 充值 -->
    <div class="g-popwp quiz-pay-page" style="display:none;" v-show="isShowRechargePop">
      <div class="pay-pop-box">
        <div class="pay-title">
          <p>充值</p>
          <i @click="hideRechargePop">X</i>
        </div>
        <!-- 选项 -->
        <div class="pay-type-box">
          <p class="pay-name">支付类型</p>
          <p class="pay-select">GXC</p>
        </div>
        <!-- 数 -->
        <div class="pay-num-box">
          <div class="num-box num-pay">
            <input
              type="number"
              placeholder="请输入您要充值的GXC数量"
              style="text-indent:10px;"
              ref="paynumber"
            >
          </div>
        </div>
        <!-- 按钮 -->
        <button class="pay-btn" @click="recharge">立即充值</button>
      </div>
    </div>

    <div class="g-popwp quiz-pop coupon-pop" style="display: none;" v-show="isShowCouponPop">
      <div class="cun-pop-box">
        <a class="cun-pop-close" @click="hideCouponPop"></a>
        <div class="cun-pop-intro">
          <p>代金券限量抢</p>
          <p class="cou-pop-num">
            0.5-2
            <span>&nbsp;&nbsp;GXC</span>
          </p>
          <p class="cou-pop-time">有效期：3日</p>
          <p class="cou-pop-limit">每人限领一张</p>
        </div>
        <!-- header -->
        <div class="cun-pop-avatar"></div>
        <!-- 按钮 -->
        <div class="cun-btn-box">
          <button class="cun-btn" @click="getVoucher"></button>
        </div>
      </div>
    </div>

    <!-- 验证 -->
    <div class="quiz-pop z-1001" style="display: none;" v-show="isShowValidatePop">
      <div class="g-popwp">
        <div class="g-pop-main-mid-var">
          <a class="cun-pop-close" @click="isShowValidatePop=false;"></a>
          <h1>过程全透明，结果可验证</h1>
          <ul class>
            <li v-html="'轮局：'+curVarUserHistory['roundid']+'-'+curVarUserHistory['turnid']"></li>
            <li v-html="'铁矿：' + parseFloat(curVarUserHistory['box1']).toFixed(2)"></li>
            <li v-html="'钻石：' + parseFloat(curVarUserHistory['box4']).toFixed(2)"></li>
            <li v-html="'金矿：' + parseFloat(curVarUserHistory['box3']).toFixed(2)"></li>
            <li v-html="'银矿：' + parseFloat(curVarUserHistory['box2']).toFixed(2)"></li>
            <li v-html="'开始区块：' + curVarUserHistory['start_block_id']"></li>
            <li v-html="'锁定区块：' + curVarUserHistory['end_block_id']"></li>
            <li v-html="'开奖区块：' + curVarUserHistory['settlement_block_id']"></li>
            <li>
              <span v-html="'开奖HASH：' + curVarUserHistoryBlockHash"></span>
              <a
                style="float: right; color: rgba(78, 146, 247, 1)"
                id="btn_copyhash"
                onclick
                data-clipboard-text="3123"
                ref="copyhash"
              >复制</a>
            </li>
            <li v-html="'时间：' + formatDateTime(curVarUserHistory['ctime']*1000)"></li>
            <li
              v-html="'结果：' + resultConfig[curVarUserHistory['resultboxid']] + '(CRC16:'+curVarUserHistory['crc16']+')'"
            ></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- 验证 -->
    <div class="quiz-pop z-1001" style="display: none;" v-show="isShowHValidatePop">
      <div class="g-popwp">
        <div class="g-pop-main-mid-var g-pop-main-mid-var-h">
          <a class="cun-pop-close" @click="isShowHValidatePop=false;"></a>
          <h1>过程全透明，结果可验证</h1>
          <ul class>
            <li v-html="'轮局：'+curVarHistory['roundid']+'-'+curVarHistory['turnid']"></li>
            <li v-html="'开始区块：' + curVarHistory['start_block_id']"></li>
            <li v-html="'锁定区块：' + curVarHistory['end_block_id']"></li>
            <li v-html="'开奖区块：' + curVarHistory['settlement_block_id']"></li>
            <li>
              <span v-html="'开奖HASH：' + curVarHistoryBlockHash"></span>
              <a
                style="float: right; color: rgba(78, 146, 247, 1)"
                id="btn_copyhash"
                onclick
                data-clipboard-text="3123"
                ref="hcopyhash"
              >复制</a>
            </li>
            <li v-html="'时间：' + formatDateTime(curVarHistoryBlockTime)"></li>
            <li
              v-html="'结果：' + resultConfig[curVarHistory['resultboxid']] + '(CRC16:'+curVarHistory['crc16']+')'"
            ></li>
          </ul>
        </div>
      </div>
    </div>

    <!--文字-->
    <div class="quiz-pop" style="display:none;" v-show="isShowPoptip">
      <div class="g-popwp">
        <div class="g-pop-main">
          <div class="g-pop-txt">
            <p class="text_cent ctr" v-text="textPoptip"></p>
          </div>
          <div class="g-popbtn">
            <a class="err-hide btn btn-1" @click="hidePoptip">确定</a>
          </div>
          <a class="g-close err-hide" @click="hidePoptip"></a>
        </div>
      </div>
    </div>

    <!--文字-->
    <div class="quiz-pop" style="display:none;" v-show="isUseVoucherPoptip">
      <div class="g-popwp">
        <div class="g-pop-main">
          <div class="g-pop-txt">
            <p class="text_cent ctr" v-text="textUseVoucherPoptip"></p>
          </div>
          <div class="g-popbtn">
            <a class="err-hide btn btn-1" @click="useVoucher">确定</a>
          </div>
          <a class="g-close err-hide" @click="hideUseVoucherPoptip"></a>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import ClipboardJS from "clipboard";
import BlockCity from 'blockcity-js-sdk';

("use strict");
/*配置信息*/
var ua = navigator.userAgent.toLowerCase(),
  gamename = "luckyminer";
var host = 'http://rouge.lendx.vip';
var isDev = true;
var interfaceDebug = isDev ? "?debug=1" : "";
var oInterface = {
  reset: host + "/" + gamename + "/miner/reset" + interfaceDebug, //重置下注接口
  gemTap: host + "/" + gamename + "/miner/click" + interfaceDebug, //下注接口
  gemTaps: host + "/" + gamename + "/miner/clicks" + interfaceDebug, //自动下注接口
  getData: host + "/" + gamename + "/miner/info" + interfaceDebug, //获得各种信息接口
  getPep: host + "/" + gamename + "/miner/crypto" + interfaceDebug, //单独获取用户资产
  getPay: host + "/" + gamename + "/miner/pay" + interfaceDebug, //充值
  getWithdraw: host + "/" + gamename + "/miner/withdraw" + interfaceDebug, //提现
  getUserinfo: host + "/" + gamename + "/miner/get-userinfo" + interfaceDebug, //获取用户信息
  getVoucher: host + "/" + gamename + "/voucher/get" + interfaceDebug, //领取代金券
  getVoucherInfo: host + "/" + gamename + "/voucher/working" + interfaceDebug, //获取代金券活动信息
  getVoucherList: host + "/" + gamename + "/voucher/list" + interfaceDebug, //代金券列表
  useVoucher: host + "/" + gamename + "/voucher/click" + interfaceDebug, //使用代金券
  getHistory: host + "/" + gamename + "/miner/history" + interfaceDebug, //开奖历史
  getUserHistory: host + "/" + gamename + "/miner/user-history" + interfaceDebug //用户投入历史
};

var oTimeout = {
  getData: null,
  timeDown: null
};

export default {
  //   el: "#guess",
  name: "guess",
  data() {
    return {
      /** [game data] */
      roundId: 0,
      turnId: 0,
      round: 0,
      typeId: 1,
      sta: 0,
      result: 1,
      crypto: 0,
      my: 0,
      pool: 0,
      timeLft: 0,
      supmul: 40,
      turncost: 1.0,
      turnDefault: 1.0,
      turnMax: 100.0,
      turnMin: 0.5,
      updateCrytoTid: null,
      autoTapturnMax: 0.5,
      autoTapturnMin: 0,

      curBlockNum: 0,
      lockBlockNum: 0,
      openBlockNum: 0,

      lastround: { 1: 0, 2: 0, 3: 0, 4: 0 },
      thisround: { 1: 0, 2: 0, 3: 0, 4: 0 },
      turn: { 1: 0, 2: 0, 3: 0, 4: 0 },
      myturn: { 1: 0, 2: 0, 3: 0, 4: 0 },

      canUseVoucherCode: "",
      voucherList: [],
      history: [],
      userHistory: [],
      curVarUserHistory: { settlement_block_info: "{}" },
      curVarHistory: { settlement_block_info: "{}" },

      /** [game status] */
      isRe: false,
      isGemHint: false,
      lsround: false,
      isTimeDown: false,
      ischarging: false,

      lockGetVoucher: false,

      /** [pop isvisible] */
      isShowMain: false,
      isShowLoading: false,
      isShowHelpHint: false,
      isShowGetGemPop: false,
      isShowNGetGemPop: false,
      isShowWaitCut: false,
      isShowCountDown: false,
      isShowPoptip: false,
      isShowRecharge: false,
      isShowErrPop: false,
      isShowMaxGemPop: false,
      isShowRechargePop: false,
      isShowSharePop: false,
      isShowLoadingDiv: true,
      isShowCouponPop: false,
      isUseVoucherPoptip: false,
      isShowAutoTapTotast: false,
      isShowOwnList: false,
      isShowHistory: true,
      isShowUserHistory: false,
      isShowValidatePop: false,
      isShowHValidatePop: false,

      /** [game text] */
      textPoptip: "",
      textErrtip: "",
      textMaxGemtip: "",
      textTipResult: "很遗憾，您没有获得收益",
      textNotice: "开出钻石可获得高额50倍收益哦！",
      textUseVoucherPoptip: "",

      /** [game config] */
      jewelcnf: {
        1: "i-jewel-red",
        2: "i-jewel-green",
        3: "i-jewel-blue",
        4: "i-jewel-purple"
      },
      resultConfig: {
        1: "铁矿",
        2: "银矿",
        3: "金矿",
        4: "钻石"
      },
      defaultAutoTapCnf: { "1": 0.5, "1": 0, "2": 0, "3": 0, "4": 0 },
      /***wzk */
      dividends: 0, //控制分红显示的tab切换
      dividendsShow: false, //控制分红页面的显隐
      dividendsmodule: 0, //分红页面tab
      autoTap: false, //开启自动下注
      hasauotoTap: false, //已经确认过开启自动下注
      autoturn: { 1: 0.5, 2: 0, 3: 0, 4: 0 }, //自动投入金额，默认全是0.5 0 0 0
      autotimes: (1.0).toFixed(2), //倍投倍率
      autoBetLock: false,
      betLock: false,
      hasTapNum_auto: -1, //已经自动下注的局次
      winAfterCancell: false,
      showAutoInfo: false //切换自动下注弹窗显示隐藏
      /***wzk */
    };
  },
  created: function() {
    this.isShowMain = true;
    this.isShowLoadingDiv = false;
    this.initAnimate();
    this.getPep();
    this.initClipboard();
    this.initHashClipboard();
    this.dataRender();

    this.getHistory();
    // this.getUserHistory();

    this.getVoucherInfo();
    this.getVoucherList();
  },
  mounted() {
      initHtml();
  },
  computed: {
    reverseround: function() {
      if (!this.round) return "";
      return this.round
        .split("")
        .reverse()
        .join("");
    },
    floatMy: function() {
      return genFloat(this.my || 0);
    },
    getPool: function() {
      return this.pool < 1000000
        ? genFloat(this.pool).toFixed(2)
        : (genFloat(this.pool).toFixed(2) / 10000).toFixed(4) + "万 ";
    },
    countDownBlock: function() {
      return this.lockBlockNum - this.curBlockNum > 0
        ? this.lockBlockNum - this.curBlockNum
        : 0;
    },
    curVarUserHistoryBlockHash: function() {
      return JSON.parse(this.curVarUserHistory["settlement_block_info"])
        .blockHash;
    },
    curVarHistoryBlockHash: function() {
      return JSON.parse(this.curVarHistory["settlement_block_info"]).blockHash;
    },
    curVarHistoryBlockTime: function() {
      return (
        JSON.parse(this.curVarHistory["settlement_block_info"]).blockTime * 1000
      );
    }
  },
  watch: {
    sta: function() {
      if (this.sta === 0) {
        this.getPep();
      } else if (this.sta === 2 || this.sta === 3 || this.sta === 4) {
        if (this.updateCrytoTid !== this.turnId) {
          this.updateCrytoTid = this.turnId;
          this.getPep();
        }
      }
    },
    autotimes: function(val, old) {
      if (val > 2) {
        this.autotimes = 2.0;
      } else if (val < 1) {
        this.autotimes = 1.0;
      } else {
        var array = val.split(".");
        if ((array.length > 1 && array[1].length > 2) || array.length > 2) {
          val = array[0] + "." + array[1].substr(0, 2);
          this.autotimes = val;
        }
      }
    },
    autoTap: function(val, old) {
      if (val) {
        this.hasTapNum_auto = this.turnId;
        this.showAutoInfo = true;
        //mytrun[]当前下注金额
      } else {
        this.hasauotoTap = false;
        this.hasTapNum_auto = -1;
        this.showAutoInfo = false;
        this.$refs.minerswitch.checked = false;
      }
    }
  },
  filters: {},
  methods: {
    emitSettingFun: function(data) {
      if (
        typeof this.autoturn["1"] !== "number" ||
        typeof this.autoturn["2"] !== "number" ||
        typeof this.autoturn["3"] !== "number" ||
        typeof this.autoturn["4"] !== "number" ||
        this.isSection(this.autoturn["1"]) ||
        this.isSection(this.autoturn["2"]) ||
        this.isSection(this.autoturn["3"]) ||
        this.isSection(this.autoturn["4"]) ||
        this.autoturn["1"] +
          this.autoturn["2"] +
          this.autoturn["3"] +
          this.autoturn["4"] <
          0.5
      ) {
        this.popTip("自动投注设置非法,单项最低0.5，最高100，请重新设置");
        this.autoturn = this.defaultAutoTapCnf;
        return;
      }
      this.winAfterCancell = this.$refs.autoQuiz.checked;
      this.hasauotoTap = true;
      this.hasTapNum_auto = this.turnId;
      this.showAutoInfo = false;
    },
    isSection: function(num) {
      if (
        (num > this.autoTapturnMin && num < this.autoTapturnMax) ||
        num > this.turnMax ||
        num !== num
      ) {
        return true;
      }
      return false;
    },
    blurOfv() {
      let newName = this.autoturn;

      for (let k in newName) {
        if (newName[k] < 0) {
          newName[k] = 0.0;
        } else if (newName[k] > 100) {
          newName[k] = 100.0;
        } else {
          newName[k] = Math.floor(parseFloat(newName[k]) * 100) / 100;
        }
      }
    },
    bluroftimes() {
      //autotimes
      if (this.autotimes < 1) {
        this.autotimes = 1.0;
      } else if (this.autotimes > 2) {
        this.autotimes = 2.0;
      } else {
        var array = val.split(".");
        if ((array.length > 1 && array[1].length > 2) || array.length > 2) {
          val = array[0] + "." + array[1].substr(0, 2);
          this.autotimes = val;
        }
      }
    },
    /*自动投入执行逻辑 */
    autoBet: function() {
      var shouldhttpaction = 0;
      for (var i in this.autoturn) {
        if (this.autoturn[i]) {
          shouldhttpaction++;
        }
      }
      if (shouldhttpaction) {
        //发起自动投入请求
        console.log("发起自动投入请求");
        var myturn = this.myturn;
        if (myturn["1"] + myturn["2"] + myturn["3"] + myturn["4"] > 0) {
          console.log("已投注");
          return;
        }
        var self = this;
        self.isShowLoading = true;
        /*投入请求*/
        var reqData = {
          roundid: self.roundId,
          turnid: self.turnId
        };
        reqData.click1 =
          genFloat(self.autoturn["1"]) > 100
            ? 100
            : genFloat(self.autoturn["1"]);
        reqData.click2 =
          genFloat(self.autoturn["2"]) > 100
            ? 100
            : genFloat(self.autoturn["2"]);
        reqData.click3 =
          genFloat(self.autoturn["3"]) > 100
            ? 100
            : genFloat(self.autoturn["3"]);
        reqData.click4 =
          genFloat(self.autoturn["4"]) > 100
            ? 100
            : genFloat(self.autoturn["4"]);
        if (
          self.crypto <
          reqData.click1 + reqData.click2 + reqData.click3 + reqData.click4
        ) {
          self.autoTap = false;
          self.isShowLoading = false;
          self.popTip("余额不足以支持下次自动投入，请先去充值后再来");
          return;
        }
        self.hasTapNum_auto = self.turnId;
        if (self.autoBetLock) {
          return;
        }
        self.autoBetLock = true;
        self.$http
          .post(oInterface.gemTaps, reqData, { emulateJSON: true })
          .then(
            function(ret) {
              self.autoBetLock = false;
              self.isShowLoading = false;
              self.hasTapNum_auto = self.turnId;
              self.updateGameInfo(ret);
            },
            function(err) {
              self.autoBetLock = false;
              self.autoBet();
              self.hasTapNum_auto = -1;
              self.isShowLoading = false;
              self.popTip("网络不好，请稍后再试");
            }
          );
      }
    },
    /*矿石投入*/
    gemTap: function(_typeid, isUseVoucher) {
      if (this.hasauotoTap) {
        this.popTip("自动投入中，请先关闭自动投入功能才能执行此操作");
        return;
      }
      var self = this;

      //如果有可以使用的代金券
      if (self.canUseVoucherCode && isUseVoucher) {
        self.isUseVoucherPoptip = true;
        self.isShowLoading = false;
        return;
      }

      /*投入请求*/
      var reqData = {
        clickid: _typeid,
        roundid: self.roundId,
        turnid: self.turnId,
        crypto: self.turncost
      };

      if (!self.betLock) {
        self.betLock = true;
        self.isShowLoading = true;
        self.$http.post(oInterface.gemTap, reqData, { emulateJSON: true }).then(
          function(ret) {
            self.betLock = false;
            self.isShowLoading = false;
            self.updateGameInfo(ret);
          },
          function(err) {
            self.betLock = false;
            self.isShowLoading = false;
            self.popTip("网络不好，请稍后再试");
          }
        );
      }
    },
    useVoucherReq: function(typeId, code) {
      var self = this;
      self.isShowLoading = true;

      /*投入请求*/
      var reqData = {
        clickid: typeId,
        roundid: self.roundId,
        turnid: self.turnId,
        v_code: code
      };
      self.$http
        .post(oInterface.useVoucher, reqData, { emulateJSON: true })
        .then(
          function(ret) {
            self.isShowLoading = false;
            self.updateGameInfo(ret);
            //如果下注成功。则取消代金券码
            if (ret.body.r === 0) self.canUseVoucherCode = "";
          },
          function(err) {
            self.isShowLoading = false;
            self.popTip("网络不好，请稍后再试");
          }
        );
    },
    /*获得用户余额*/
    getPep: function() {
      var self = this;
      this.$http.post(oInterface.getPep, {}, { emulateJSON: true }).then(
        function(ret) {
          var data = ret.body.data;
          switch (ret.body.r) {
            case 0:
              self.crypto = data.crypto;
              break;
            default:
              console.log(ret.body.rd);
          }
        },
        function(err) {
          console.log(err);
        }
      );
    },
    recharge: function() {
      var value = this.$refs.paynumber.value;
      if (value > 0) {
        //支付
        if (!this.ischarging && (this.ischarging = true)) {
          var self = this;
          self.$http
            .post(
              oInterface.getPay,
              {
                crypto: value
              },
              { emulateJSON: true }
            )
            .then(
              function(ret) {
                var data = ret.body.data;
                switch (ret.body.r) {
                  case 0:
                    var trade_no = data.trade_no;
                    if (typeof BlockCity !== "undefined") {
                      BlockCity.choosePay({
                        tradeNo: trade_no,
                        success: function() {
                          self.getPep(); //支付成功刷新gxc数量
                          self.popTip(
                            "充值" + value + "GXC成功，链上处理可能会有3s延迟"
                          );
                          self.isShowRechargePop = false;
                          self.ischarging = false;
                        },
                        fail: function(error) {
                          self.popTip("支付失败：" + JSON.stringify(error));
                          self.ischarging = false;
                        },
                        cancel: function() {
                          console.log("取消支付");
                          self.ischarging = false;
                        }
                      });
                    }
                    break;
                  default:
                    self.popTip(ret.body.rd);
                    self.ischarging = false;
                }
              },
              function(err) {
                self.popTip("支付失败：" + JSON.stringify(err));
                self.ischarging = false;
              }
            );
        }
      }
    },
    /*页面加载时数据渲染*/
    dataRender: function(callback) {
      var self = this;
      clearTimeout(oTimeout.getData);
      this.$http.post(oInterface.getData, {}, { emulateJSON: true }).then(
        function(ret) {
          switch (ret.body.r) {
            case 0:
              var _topData,
                _godNum,
                _tid,
                _useridList = "",
                data = ret.body.data;
              _tid = parseInt(data.turnid);
              if (self.turnId !== _tid) {
                self.turnId = _tid;
                self.getHistory();
                self.isRe = true;
              }
              self.sta = parseInt(data.status); //-1等待开始 0允许投入 1锁定等待结算 2结算完成等待后续清理工作 3准备新一局环境 4本局结束
              self.myturn = data.myturn || { 1: 0, 2: 0, 3: 0, 4: 0 };
              self.result = data.chess;
              self.turn = data.turn || { 1: 0, 2: 0, 3: 0, 4: 0 };
              self.my = data.my || 0;
              self.round = data.round;
              self.lastround = data.lastround;
              self.roundId = data.roundid;
              self.curBlockNum = data.block_info.blockid;
              self.lockBlockNum = data.block_info.end_block;
              self.openBlockNum = data.block_info.settlement_block;

              self.thisround = data.thisround;
              self.changeStatus(self.sta);
              switch (self.sta) {
                case 0:
                  /*给出一个left最小值，保证2个情况，1：状态0的情况下不重复请求数据，2：状态2的情况下跑完全部动画才刷新到状态0*/
                  self.isShowWaitCut = false;
                  oTimeout.getData = setTimeout(self.dataRender, 2 * 1000);
                  // self.timeLft = data.left;
                  self.isTimeDown = true;
                  // self.timeDown(data.left);
                  self.initGem();
                  //可投入状态下检查本轮是否已经投入，如未投入，执行自动投入
                  if (self.hasauotoTap && self.hasTapNum_auto != self.turnId) {
                    self.autoBet();
                  }
                  break;
                case 1:
                  self.isTimeDown = false;
                  self.isShowWaitCut = true;
                  /*循环状态直到状态2*/
                  oTimeout.getData = setTimeout(self.dataRender, 2 * 1000);
                  break;
                case 2:
                case 3:
                case 4:
                case -2:
                  self.isTimeDown = false;
                  if (self.isRe) {
                    _topData = data.top || {};
                    var userid = _topData.minerid || "";
                    _godNum = _topData.god || 0;
                    if (userid.length > 1) {
                      _useridList = userid[0] + "等" + userid.length + "人";
                    } else {
                      _useridList = userid[0] || "";
                    }
                    self.isShowWaitCut = false;
                    /*根据开奖结果添加水晶样式*/
                    self.gem();
                    if (genFloat(_godNum) > 0.1) {
                      self.textNotice =
                        "恭喜：<em>" +
                        _useridList +
                        "</em>获得本局最高奖励<em>" +
                        genFloat(_godNum) +
                        "" +
                        "</em>GXC";
                    } else {
                      self.textNotice = "上局无人猜中";
                    }
                    self.isRe = false;
                  }
                  /*判断是否系统维护中*/
                  if (self.sta === -2) {
                    oTimeout.getData = setTimeout(function() {
                      self.popTip("系统正在维护中");
                      oTimeout.getData = setTimeout(self.dataRender, 5000);
                    }, 3 * 1000);
                  } else {
                    oTimeout.getData = setTimeout(self.dataRender, 2 * 1000);
                  }
                  break;
                case -1:
                  oTimeout.getData = setTimeout(self.dataRender, 2 * 1000);
                  break;
                default:
                  self.popTip(ret.body.rd);
              }
              if (self.sta <= 1 || self.sta >= 3) {
                self.pool = data.pool || 0;
              }
              break;
            case -501:
            case 403: // useid失效
            case 132: // sessionid失效
            case 133: // origin失效
              if (
                typeof BlockCity !== "undefined" &&
                typeof auth_url !== "undefined"
              )
                window.location.href = auth_url;
              break;
            default:
              self.popTip(ret.body.rd);
              oTimeout.getData = setTimeout(self.dataRender, 5000);
          }
          if (typeof callback === "function") {
            // Call it, since we have confirmed it is callable
            callback();
          }
        },
        function(err) {
          self.popTip("请求超时");
          oTimeout.getData = setTimeout(self.dataRender, 2000);
          self.ischarging = false;
        }
      );
    },
    getVoucher: function() {
      var self = this;
      if (!self.lockGetVoucher) {
        self.lockGetVoucher = true;
        this.$http.post(oInterface.getVoucher, {}, { emulateJSON: true }).then(
          function(ret) {
            var data = ret.body.data;
            switch (ret.body.r) {
              case 0:
                self.popTip(
                  "领取" +
                    data.voucher.amount +
                    "GXC代金券成功，请到代金券列表查看"
                );
                self.getVoucherList();
                self.isShowCouponPop = false;
                break;
              default:
                self.popTip(ret.body.rd);
            }
            self.lockGetVoucher = false;
          },
          function(err) {
            self.popTip("网络不好，请稍后再试");
            self.lockGetVoucher = false;
          }
        );
      }
    },
    getVoucherInfo: function() {
      var self = this;
      this.$http
        .post(oInterface.getVoucherInfo, {}, { emulateJSON: true })
        .then(
          function(ret) {
            var data = ret.body.data;
            switch (ret.body.r) {
              case 0:
                self.isShowCouponPop = true;
                break;
              default:
                console.log(ret.body.rd);
            }
          },
          function(err) {
            console.log(err);
          }
        );
    },
    getVoucherList: function() {
      var self = this;
      this.$http
        .post(oInterface.getVoucherList, {}, { emulateJSON: true })
        .then(
          function(ret) {
            var data = ret.body.data;
            switch (ret.body.r) {
              case 0:
                self.voucherList = data.list;
                if (data.can_use) {
                  self.filterUseVoucher();
                }
                break;
              default:
                console.log(ret.body.rd);
            }
          },
          function(err) {
            console.log(err);
          }
        );
    },
    getHistory: function() {
      var self = this;
      self.$http.post(oInterface.getHistory, {}, { emulateJSON: true }).then(
        function(ret) {
          var data = ret.body.data;
          switch (ret.body.r) {
            case 0:
              self.history = data.history;
              break;
            default:
          }
        },
        function(err) {}
      );
    },
    getUserHistory: function() {
      var self = this;
      self.$http
        .post(oInterface.getUserHistory, {}, { emulateJSON: true })
        .then(
          function(ret) {
            var data = ret.body.data;
            switch (ret.body.r) {
              case 0:
                self.userHistory = data.history;
                break;
              default:
            }
          },
          function(err) {}
        );
    },
    updateGameInfo: function(ret) {
      var data = ret.body.data;
      var self = this;
      switch (ret.body.r) {
        case 0:
          self.turn = data.turn;
          self.crypto = data.crypto;
          self.myturn = data.myturn;
          if (self.hasauotoTap) {
            /*执行成功后更新autoturn */
            var a1 = genFloat(data.myturn["1"] * self.autotimes);
            var a2 = genFloat(data.myturn["2"] * self.autotimes);
            var a3 = genFloat(data.myturn["3"] * self.autotimes);
            var a4 = genFloat(data.myturn["4"] * self.autotimes);
            self.$set(self.autoturn, "1", a1 > 100 ? 100 : a1);
            self.$set(self.autoturn, "2", a2 > 100 ? 100 : a2);
            self.$set(self.autoturn, "3", a3 > 100 ? 100 : a3);
            self.$set(self.autoturn, "4", a4 > 100 ? 100 : a4);
          }
          break;
        /*本局结束*/
        case 1:
        /*正在切割*/
        case 2:
          self.textErrtip = ret.body.rd;
          self.isShowErrPop = true;
          setTimeout(function() {
            self.isShowErrPop = false;
          }, 600);
          break;
        /*本局结束*/
        case 3:
          self.popTip(ret.body.rd);
          self.dataRender();
          break;
        /*投入次数达到上限*/
        case -1:
          self.textMaxGemtip = ret.body.rd;
          self.isShowMaxGemPop = true;
          setTimeout(function() {
            self.isShowMaxGemPop = false;
          }, 600);
          break;
        /*余额不足*/
        case -2:
          if (self.hasauotoTap && self.hasTapNum_auto != self.turnId) {
            //余额不足自动关闭自动投入
            self.autoTap = false;
            self.popTip("余额不足自动关闭自动投入");
          }
          self.isShowRecharge = true;
          break;
        default:
          if (self.hasauotoTap && self.hasTapNum_auto != self.turnId) {
            self.autoTap = false;
          }
          self.popTip(ret.body.rd);
      }
    },
    filterUseVoucher: function() {
      for (var i = 0; i < this.voucherList.length; i++) {
        if (this.voucherList[i].status == 0) {
          this.canUseVoucherCode = this.voucherList[i].code;
          this.textUseVoucherPoptip =
            "您确定使用" +
            this.voucherList[i].amount +
            "GXC代金券代替本次投入么？";
          return;
        }
      }
    },
    useVoucher: function() {
      this.isUseVoucherPoptip = false;
      this.useVoucherReq(this.typeId, this.canUseVoucherCode);
    },
    /*倒计时*/
    timeDown: function(time) {
      clearTimeout(oTimeout.timeDown);
      if (this.timeLft - time < 1) time = this.timeLft;
      this.countDownSecond = time;
      if (time <= 0) return false;
      time--;
      this.timeLft = time;
      oTimeout.timeDown = setTimeout(this.timeDown, 1000, time);
    },
    /*改变状态*/
    changeStatus: function(sta) {
      switch (sta) {
        case 0:
          // this.getPep();
          this.isShowGetGemPop = false;
          this.isShowNGetGemPop = false;
          this.isShowCountDown = true;
          break;
        case 1:
          this.isShowGetGemPop = false;
          this.isShowNGetGemPop = false;
          this.isShowCountDown = false;
          break;
        case 2:
          this.isShowCountDown = false;
          break;
      }
    },
    /*初始化矿石位置及样式*/
    initGem: function() {},
    /*大奖跑马灯效果*/
    info: function() {},
    /*结果页弹层*/
    gem: function() {
      this.isShowNGetGemPop = false;
      this.isShowGetGemPop = false;

      if (genFloat(this.my) < 0.01) {
        if (
          this.myturn[1] > 0.01 ||
          this.myturn[2] > 0.01 ||
          this.myturn[3] > 0.01 ||
          this.myturn[4] > 0.01
        ) {
          this.textTipResult = "很遗憾，您没有获得收益";
        } else {
          this.textTipResult = "真可惜，您没有参与本局游戏";
        }
        this.isShowNGetGemPop = true;
        this.isShowGetGemPop = false;
      } else {
        this.isShowGetGemPop = true;
        this.isShowNGetGemPop = false;
        isDev && console.log(this.my);
        if (this.winAfterCancell) {
          this.autoTap = false;
        }
      }
    },
    showHelpHint: function() {
      this.isShowHelpHint = true;
    },
    hideHelpHint: function() {
      this.isShowHelpHint = false;
    },
    popTip: function(msg) {
      this.textPoptip = msg;
      this.isShowPoptip = true;
    },
    hidePoptip: function() {
      this.isShowPoptip = false;
    },
    chooseGems: function(typeId) {
      this.typeId = typeId;
    },
    setTurnDouble: function() {
      this.turncost = this.turncost * 2;
      if (this.turncost > this.turnMax) this.turncost = this.turnMax;
      this.turncost = genFloat(this.turncost).toFixed(2);
    },
    setTurnAdd: function() {
      this.turncost = genFloat(this.turncost) + 1;
      if (this.turncost > this.turnMax) this.turncost = this.turnMax;
      this.turncost = genFloat(this.turncost).toFixed(2);
    },
    setTurnReduce: function() {
      this.turncost = this.turncost - 1;
      if (this.turncost < this.turnMin) this.turncost = this.turnMin;
      this.turncost = genFloat(this.turncost).toFixed(2);
    },
    setTurnMax: function() {
      this.turncost = genFloat(this.turnMax);
      if (this.turncost > this.crypto) this.turncost = this.crypto;
      this.turncost = genFloat(this.turncost).toFixed(2);
    },
    setTurnHalve: function() {
      this.turncost /= 2;
      if (this.turncost < this.turnMin) this.turncost = this.turnMin;
      this.turncost = genFloat(this.turncost).toFixed(2);
    },
    setTurnReset: function() {
      this.turncost = genFloat(this.turnDefault).toFixed(2);
    },
    //充值
    showPaypop: function() {
      this.autoTap = false;
      this.isShowRechargePop = true;
      this.isShowRecharge = false;
    },
    //移除loading效果
    completeLoading: function() {
      this.isShowLoadingDiv = false;
    },
    //展示loading效果
    showLoading: function() {
      this.isShowLoadingDiv = true;
    },
    //初始化剪切板
    initClipboard: function() {
      var self = this;
      var clipboard = new ClipboardJS("#btn_copyshare");
      clipboard.on("success", function(e) {
        self.popTip("复制成功");
        self.isShowSharePop = false;
      });
    },
    initHashClipboard: function() {
      var self = this;
      var clipboard = new ClipboardJS("#btn_copyhash");
      clipboard.on("success", function(e) {
        self.popTip("复制成功");
      });
    },
    //初始化矿工动画
    initAnimate: function() {
      var imgArr = [];
      for (var i = 0, imgLen = 13; i < imgLen; i++) {
        imgArr.push("/static/img/jewel/gemquiz/animate/" + i + ".png");
      }

      loadImage(imgArr, function(newimgArr) {
        animation(document.getElementById("i-kuanggong"), newimgArr);
      });
    },
    hideRechargePop: function() {
      this.isShowRechargePop = false;
    },
    hideGetGemPop: function() {
      this.isShowGetGemPop = false;
      this.isShowNGetGemPop = false;
    },
    hideRecharge: function() {
      this.isShowRecharge = false;
    },
    showSharePop: function() {
      this.isShowSharePop = true;
    },
    hideSharePop: function() {
      this.isShowSharePop = false;
    },
    hideCouponPop: function() {
      this.isShowCouponPop = false;
    },
    hideUseVoucherPoptip: function() {
      this.isUseVoucherPoptip = false;
      this.gemTap(this.typeId, false);
    },
    useAutominer: function() {
      //                let allval = this.autoturn['1'] + this.autoturn['2'] + this.autoturn['3'] + this.autoturn['4']
      //                if (this.$refs.minerswitch.checked && (this.crypto < allval)) {
      //                    this.$refs.minerswitch.checked = false;
      //                    this.autoTap = false;
      //                    this.popTip('余额不足以支持下次自动投入，请先去充值后再来');
      //                    return;
      //                }
      this.autoTap = this.$refs.minerswitch.checked;
    },
    closeAutominer: function() {
      this.$refs.minerswitch.checked = false;
      this.autoTap = false;
    },
    showContact: function() {
      this.popTip("客服微信号：Lucky_miners001");
    },
    formatDateTime: function(inputTime) {
      var date = new Date(inputTime);
      var y = date.getFullYear();
      var m = date.getMonth() + 1;
      m = m < 10 ? "0" + m : m;
      var d = date.getDate();
      d = d < 10 ? "0" + d : d;
      var h = date.getHours();
      h = h < 10 ? "0" + h : h;
      var minute = date.getMinutes();
      var second = date.getSeconds();
      minute = minute < 10 ? "0" + minute : minute;
      second = second < 10 ? "0" + second : second;
      return y + "-" + m + "-" + d + " " + h + ":" + minute + ":" + second;
    },
    clickHistory: function() {
      if (this.isShowUserHistory) {
        this.getHistory();
      }
      this.isShowHistory = true;
      this.isShowUserHistory = false;
    },
    clickUserHistory: function() {
      if (this.isShowHistory) {
        this.getUserHistory();
      }
      this.isShowHistory = false;
      this.isShowUserHistory = true;
    },
    varUserHistory: function(data) {
      this.isShowValidatePop = true;
      this.curVarUserHistory = data;
      this.$refs.copyhash.setAttribute(
        "data-clipboard-text",
        this.curVarUserHistoryBlockHash
      );
    },
    varHistory: function(data) {
      this.isShowHValidatePop = true;
      this.curVarHistory = data;
      this.$refs.hcopyhash.setAttribute(
        "data-clipboard-text",
        this.curVarHistoryBlockHash
      );
    },
    refreshData: function(){
      this.showLoading();
      this.dataRender(this.completeLoading);
    }
  }
};


function initHtml() {
  var zoomH = (window.innerHeight * 0.8) / 1334,
    zoomW = window.innerWidth / 750;

  // /*缩放*/
  // $('div.quiz,div.g-popwp').css({
  //     "-webkit-transform-origin": "top left",
  //     "-webkit-transform": "scale(" + zoomW + ")",
  //     "height": 1334,
  //     "width": 750,
  // });

  for (
    var j = 0,
      quiz = document.getElementsByClassName("quiz"),
      quizLen = quiz.length;
    j < quizLen;
    j++
  ) {
    quiz[j].style.transformOrigin = "top left";
    quiz[j].style.transform = "scale(" + zoomW + ")";
    quiz[j].style.height = "1334px";
    quiz[j].style.width = "750px";
  }

  for (
    var k = 0,
      popwp = document.getElementsByClassName("g-popwp"),
      popwpLen = popwp.length;
    k < popwpLen;
    k++
  ) {
    popwp[k].style.transformOrigin = "top left";
    popwp[k].style.transform = "scale(" + zoomW + ")";
    popwp[k].style.height = "1334px";
    popwp[k].style.width = "750px";
  }

  for (
    var i = 0, a = document.getElementsByTagName("a"), aLen = a.length;
    i < aLen;
    i++
  ) {
    a[i].addEventListener("touchstart", function() {}, false);
  }
}

function genFloat(number) {
  return Math.floor(parseFloat(number) * 100) / 100;
}

function animation(ele, imgArr) {
  var index = 0;
  var imgsLen = imgArr.length;

  (function run() {
    ele.style.backgroundImage = "url(" + imgArr[index].src + ")";
    index++;
    if (index >= imgsLen) {
      index = 0;
    }
    setTimeout(run, 40);
  })();
}

function loadImage(arr, callback) {
  var len = arr.length,
    completenum = 0,
    arrimg = [];

  function imgloadComplete() {
    completenum++;
    if (completenum >= len) {
      callback(arrimg);
    }
  }

  for (var i = 0; i < len; i++) {
    arrimg[i] = new Image();
    arrimg[i].src = arr[i];
    arrimg[i].onload = imgloadComplete;
  }
}
</script>
