<template>
  <div id="main">
    <div v-if="startLoadding" id="mainloadding">
        <vue-loading type="bars" color="#4e92f7" :size="{ width: '50px', height: '50px' }"></vue-loading>    
    </div>
    <vue-toast ref="toast" message="tip..." />
    <Dividends v-if="dividendsShow" @hideDividends="toggleDividends(false)"></Dividends>
    <Vouchers v-if="showVoucher" @toggleVoucher="toggleVoucher(false)"></Vouchers>
    <Header :pool="pool" @showShare="showPop(1)" @showDividends="toggleDividends(true)"></Header>
    <div class="webPool">
        奖池金额已达&nbsp;<span>{{pool}}</span>&nbsp;GXC
    </div>
    <div class="main">
      <div class="mvarea">
        <div id="i-kuanggong"></div>
        <div class="content_mv">
          <p>距离下一颗矿石开采还剩&nbsp;<span style="color:#EA9026">{{cha_block}}</span>&nbsp;区块</p>
          <div class="infoAndTip flex">
            <div class="blocknums flex">
              <div>当前区块：{{curBlockNum}}</div>
              <div>锁定区块：{{lockBlockNum}}</div>
              <div>开奖区块：{{openBlockNum}}</div>
            </div>
            <img @click="showPop(2)" src="../../static/img/tip.png" id="tip_mv" alt="">
            <img @click="toggleVoucher(true)" src="../../static/img/ticket.png" id="voucher_mv" alt="">
          </div>
          <div class="nowRound flex">
            <div class="label">
              本局投注总额：
            </div>
            <div class="content flex">
              <div><img src="../../static/img/option0.png" alt=""><span>{{turn['1']}}</span></div>
              <div><img src="../../static/img/option1.png" alt=""><span>{{turn['2']}}</span></div>
              <div><img src="../../static/img/option2.png" alt=""><span>{{turn['3']}}</span></div>
              <div><img src="../../static/img/option3.png" alt=""><span>{{turn['4']}}</span></div>
            </div>
          </div>
        </div>
      </div>
      <div class="notice">
        <img src="../../static/img/noticer.png" alt="" srcset="">
        <span v-html="textNotice"></span>
        <div class="webshow">
            <div class="tt">
              <img src="../../static/img/noticer.png" alt="" srcset="">消息公告
            </div>
            <ul>
              <li>恭喜币圈大佬获得本局最高奖励 98 GXC</li>
              <li>恭喜币圈大佬获得本局最高奖励 98 GXC</li>
              <li>恭喜币圈大佬获得本局最高奖励 98 GXC</li>
              <li>恭喜币圈大佬获得本局最高奖励 98 GXC</li>
              <li>恭喜币圈大佬获得本局最高奖励 98 GXC</li>
              <li>恭喜币圈大佬获得本局最高奖励 98 GXC</li>
            </ul>
        </div>
      </div>
      <div class="circleInfo">
        <div class="circle flex">
          <div v-if="reverseround">
            <img :src="comPic(-1)" alt="" srcset="">
          </div>
          <div v-show="index<11" v-for="(item,index) in reverseround" :key="'prev'+index">
            <img :src="comPic(item-1)" alt="" srcset="">
          </div>
        </div>
        <div class="circle flex">
           <div v-show="index>=11&&index<23" v-for="(item,index) in reverseround" :key="'prev'+index">
            <img :src="comPic(item-1)" alt="" srcset="">
          </div>
        </div>
      </div>
      <div class="options flex">
        <div :class="typeId==1?'flex focus':'flex'" @click="typeId=1">
          <img :src="comPic(0)" alt="">
          <span class="times">铁矿&nbsp;X2</span>
          <span class="valnum">{{myturn['1']}}</span>
        </div>
        <div :class="typeId==2?'flex focus':'flex'" @click="typeId=2">
          <img :src="comPic(1)" alt="">
          <span class="times">银矿&nbsp;X3</span>
          <span class="valnum">{{myturn['2']}}</span>
        </div>
        <div :class="typeId==3?'flex focus':'flex'" @click="typeId=3">
          <img :src="comPic(2)" alt="">
          <span class="times">金矿&nbsp;X6</span>
          <span class="valnum">{{myturn['3']}}</span>
        </div>
        <div :class="typeId==4?'flex focus':'flex'" @click="typeId=4">
          <img :src="comPic(3)" alt="">
          <span class="times">钻石&nbsp;X60</span>
          <span class="valnum">{{myturn['4']}}</span>
        </div>
      </div>
      <div class="numchange flex">
        <div @click="setTurnHalve">1/2</div>
        <div @click="setTurnReduce">
          <img src="../../static/img/c_plus.png" alt="" srcset="">
        </div>
        <div>{{turncost}} <span>GXC</span></div>
        <div @click="setTurnAdd">
          <img src="../../static/img/c_add.png" alt="" srcset="">
        </div>
        <div @click="setTurnDouble">x2</div>
      </div>
      <div class="optionbtns flex">
        <div @click="setTurnMax">MAX</div>
        <div @click="setTurnReset">重置</div>
        <div class="flex">
          <span>账户余额</span>
          <span><i v-text="(crypto < 1000000 ? (crypto) : (crypto / 10000).toFixed(4).toString() + '万 ')"></i>&nbsp;GXC</span>
        </div>
        <div>充值</div>
      </div>
      <div class="payarea">
        <div>自动投注
          <img src="../../static/img/question.png" @click="isShowAutoTapTotast=!isShowAutoTapTotast" alt="" srcset="">
          <div class="totast" v-if="isShowAutoTapTotast">
            <div class="title">
              <p>开启自动投注后，将会按当前的投注设定自动投注直至取消，取消会有一两秒延迟，敬请留意。</p> 
              <!-- <p class="smhidden">开启后请在scatter插件中勾选“将此操作列入白名单”。</p> -->
            </div>
          </div>
        </div>
        <div>
          <div class="minercell-value">
            <label class="minerswitch">
              <input type="checkbox" class="minerswitch-input" ref="minerswitch" @click="useAutominer">
              <span class="minerswitch-core"></span> 
              <div class="minerswitch-label"></div>
            </label>
          </div>
        </div>
        <div><button class="btn-pay" style="width: 100%;" @click="gemTap"> 投入 </button></div>
      </div>
      <div class="num_optionshow">
        <div class="prevcircle flex">
          <div>上轮</div>
          <div><img :src="comPic(0)" alt="">&nbsp;<span>{{lastround['1']}}</span> </div>
          <div><img :src="comPic(1)" alt="">&nbsp;<span>{{lastround['2']}}</span></div>
          <div><img :src="comPic(2)" alt="">&nbsp;<span>{{lastround['3']}}</span></div>
          <div><img :src="comPic(3)" alt="">&nbsp;<span>{{lastround['4']}}</span></div>
        </div>
        <div class="currcircle flex">
          <div>本轮</div>
          <div><img :src="comPic(0)" alt="">&nbsp;<span>{{thisround['1']}}</span> </div>
          <div><img :src="comPic(1)" alt="">&nbsp;<span>{{thisround['2']}}</span></div>
          <div><img :src="comPic(2)" alt="">&nbsp;<span>{{thisround['3']}}</span></div>
          <div><img :src="comPic(3)" alt="">&nbsp;<span>{{thisround['4']}}</span></div>
        </div>
      </div>
      <div class="history">
        <div class="tabs flex">
          <div :class="historyTab==0?'active':''" @click="historyTab=0">游戏历史</div>
          <div :class="historyTab==1?'active':''" @click="historyTab=1">参与历史</div>
        </div>
        <table v-if="historyTab==0">
            <thead>
              <td>轮次</td>
              <td>结果</td>
              <td>开始区块ID</td>
              <td>结束区块ID</td>
              <td>开奖区块ID</td>
              <td>倍率</td>
            </thead>
            <tbody>
              <tr>
                <td>172-100</td>
                <td>银矿</td>
                <td>ID:16414541</td>
                <td>ID:16414544</td>
                <td class="active_all">ID:16423541</td>
                <td>3</td>
              </tr>
              <tr>
                <td>172-100</td>
                <td>银矿</td>
                <td>ID:16414541</td>
                <td>ID:16414544</td>
                <td class="active_all">ID:16423541</td>
                <td>3</td>
              </tr>
            </tbody>
        </table>
        <table v-if="historyTab==1">
            <thead>
              <td>参与时间</td>
              <td>铁矿</td>
              <td>银矿</td>
              <td>金矿</td>
              <td>钻石</td>
              <td>状态</td>
              <td>奖励</td>
            </thead>
            <tbody>
              <tr>
                <td>2019-01-13 12:14:15</td>
                <td>0.00</td>
                <td>2.00</td>
                <td>0.00</td>
                <td>1.00</td>
                <td class="active_my">已开奖</td>
                <td>1.46</td>
              </tr>
            </tbody>
        </table>
      </div>
    </div>
    <Bottom>这个是底部区域</Bottom>
    <Pop v-if="popShow" :poptype="poptype" :popdata="popdata" @closeFun="closeFun" @emitSettingFun="emitSettingFun"></Pop>
  </div>
</template>

<script>
import Header from './Header'
import Bottom from './Bottom'
import Pop from './common/Pop'
import { VueLoading } from 'vue-loading-template'
import VueToast from './common/vue-toast'
import Dividends from './sub/Dividends'
import Vouchers from './sub/Vouchers'

import {getData} from '../services/CommonService'

var oTimeout = {
    getData: null,
    timeDown: null,
};
function genFloat(number) {
    return Math.floor(parseFloat(number) * 100) / 100;
}
export default {
  data(){
    return {
      startLoadding:true,//全局loadding
      currentCircles:[-1,1,0,2,3,1,1,2,1,2,2,3],
      prevCircles:[2,1,0,2,3,1,1,2,1,3,2,3],
      textPoptip:'',
      crypto:0,//用户余额
      typeId:1,//当前点击的选项
      turncost:'1',//投注金额
      turnDefault: 1.00,
      turnMax: 100.00,
      turnMin: 0.50,

      sta:0,//当前状态-1等待开始 0允许投注 1锁定等待结算 2结算完成等待后续清理工作 3准备新一局环境 4本局结束
      isRe: false,
      curBlockNum:0,//当前区块
      lockBlockNum:0,//锁定区块
      openBlockNum:0,//开奖区块
      roundid:0,//当前轮
      turnid:0,//当前局
      myturn:{1:0,2:0,3:0,4:0},//当前轮局我的下注分布
      turn:{1:0,2:0,3:0,4:0},//当前轮局所有下注分布
      sresult:0,//当前轮局结果
      textNotice: '开出钻石可获得高额50倍收益哦！',//广播

      showVoucher:false,//优惠券页面显示
      popShow:false,
      poptype:0,//0是roundResult 1share  2gameinfo  3vouchers 4.autoBetSetting 5neterror
      popdata:{},//传递给弹窗的数据
      lastround:{},//上一轮
      thisround:{},//当前轮
      round:'',
      pool:0,//资金池
      historyTab:0,//0历史记录 1参与记录
      /***wzk */
      dividends: 0, //控制分红显示的tab切换
      dividendsShow: false, //控制分红页面的显隐
      isShowAutoTapTotast:false,
      autoTap:false,//开启自动下注
      hasautoTap:false,//已经确认过开启自动下注
      autoturn:{1:0,2:0,3:0,4:0},//自动投注金额，默认全是0
      autotimes:1,//倍投倍率
      hasTapNum_auto:-1,//已经自动下注的局次
      /***wzk */
    }
  },
  beforeMount(){
      
  },
  mounted(){
      this.initAnimate();
     this.dataRender(()=>{
       this.startLoadding=false;
     });
  },
  watch:{
     hasautoTap:function(val,old){
        if(val){
            this.hasTapNum_auto=this.turnId;
            //mytrun[]当前下注金额
        }else{
            this.hasTapNum_auto=-1;
        }
    }
  },
  computed:{
    cha_block:function(){
      return (this.openBlockNum- this.curBlockNum)<0?'...':Number(this.openBlockNum- this.curBlockNum);
    },
    reverseround: function () {
        if (!this.round)return '';
        console.log( this.round.split('').reverse().join(''))
        return this.round.split('').reverse().join('');
    },
  },
  methods:{
    toggleVoucher(v){
      this.showVoucher=v;
    },
        //初始化矿工动画
    initAnimate: function () {
      console.log('动画')
        let picsArr=new Array(1,1,1,1,1,1,1,1,1,1,1,1,1).map((item,i)=>{
            item='../../static/img/animate/'+i+'.png'
            return item;
        })
        this.switchPic('i-kuanggong',picsArr)
        document.querySelectorAll('.content_mv')[0].style.backgroundImage='none';
    },
    switchPic(containerId, pics, {speed = 40,width = 691,height =313} = {}) {
        if (!containerId || !pics) throw new Error ("TypeError: switchPic--> containerId or pics is undefined!"); //判断
        if(typeof containerId !== "string" || {}.toString.call(pics) !== "[object Array]" )throw new Error ("TypeError: switchPic--> containerId is not string or pics is not array!"); //判断
        //制作canvas
        let canvas = document.createElement("canvas");
        canvas.width = width;
        canvas.height = height;
        //canvas.style.cursor = "pointer";
        //放入canvas
        document.querySelector("#" + containerId).appendChild(canvas);
        let ctx = canvas.getContext("2d");
        let img = new Image(),timer = null,i = 1,
            change = function() {
            img.src = pics[i - 1];
            img.onload = function() {
                ctx.clearRect(0, 0, width, height);
                ctx.drawImage(img, 0, 0, width, height);
                i++;
                if(i > pics.length) i = 1;
                timer = setTimeout(change, speed);
                }
            };
          
        timer = setTimeout(change, speed);
    },
    setTurnDouble: function () {
        this.turncost = this.turncost * 2;
        if (this.turncost > this.turnMax)
            this.turncost = this.turnMax;
        this.turncost = genFloat(this.turncost).toFixed(2);
    },
    setTurnAdd: function () {
        this.turncost = genFloat(this.turncost) + 1;
        if (this.turncost > this.turnMax)
            this.turncost = this.turnMax;
        this.turncost = genFloat(this.turncost).toFixed(2);
    },
    setTurnReduce: function () {
        this.turncost = this.turncost - 1;
        if (this.turncost < this.turnMin)
            this.turncost = this.turnMin;
        this.turncost = genFloat(this.turncost).toFixed(2);
    },
    setTurnMax: function () { 
        this.turncost = genFloat(this.turnMax);
        if (this.turncost > this.crypto)
            this.turncost = this.crypto;
        this.turncost = genFloat(this.turncost).toFixed(2);
    },
    setTurnHalve: function () {
        this.turncost /= 2;
        if (this.turncost < this.turnMin)
            this.turncost = this.turnMin;
        this.turncost = genFloat(this.turncost).toFixed(2);
    },
    setTurnReset: function () { 
        this.$set(this.myturn,['1'],0);
        this.$set(this.myturn,['2'],0);
        this.$set(this.myturn,['3'],0);
        this.$set(this.myturn,['4'],0);
        this.turncost = genFloat(this.turnDefault).toFixed(2);
    },
    comPic(i){
      if(i>-1&&i<4){
        return ("../../static/img/option"+i+".png");
      }else{
        return ("../../static/img/q.png");
      }
    },
    /*结果页弹层*/
    gem: function () {
        if (this.my === 0) {
            if (this.myturn[1] !== 0 || this.myturn[2] !== 0 || this.myturn[3] !== 0 || this.myturn[4] !== 0) {
                this.popdata.iswin=2;
            } else {
                 this.popdata.iswin=0;
            }
        } else {
        }
        this.showPop(0);
    },
    chooseGems: function (typeId) {
        this.typeId = typeId;
    },
    toggleDividends(v){
      console.log('显示')
      this.dividendsShow=v;
    },
    showPop(v){
      this.poptype=v;
      switch(v){

        case 0:

        break;
      }
      this.popShow=true;
      if(v==0){
        let a=setTimeout(() => {
          this.popShow=false;
        }, 3000);
      }
    },
    /*调用scatter转账 */
    transferEOS(v,s,f){
      var account = this.$ScatterJS.account('eos');//获取账户
      v=Number(v).toFixed(4);
      console.log(account)
      var options = {authorization:[`${account.name}@${account.authority}`], expireSeconds: 30,};//授权人
      this.$BlockClient.getCurrencyBalance({ code: "eosio.token", account:`${account.name}`, symbol: "EOS"}).then(result => console.log(result[0]))
      this.$BlockClient.transfer(account.name, '112122newued', v+' EOS', 'memo', options).then(res => {
          s();
          console.log('发送: '+v+'EOS', res);
      }).catch(err => {
          f();
          console.error('错误: ', err);
      });
    },
     /*矿石投注*/
    gemTap: function () {
        if(this.hasautoTap){
            this.$refs.toast.showMessage('自动投注中，请先关闭自动投注功能才能执行此操作');
            return;
            }                    
        var self = this;
        self.isShowLoading = true;

        //如果有可以使用的代金券
        if (self.canUseVoucherCode) {
            self.isUseVoucherPoptip = true;
            self.isShowLoading = false;
            return;
        }

        /*投注请求*/
        var reqData = {
            clickid: self.typeId,
            roundid: self.roundId,
            turnid: self.turnId,
            crypto: self.turncost,
        };
        //暂时改为eos转账模式
        self.transferEOS(self.turncost,
            ()=>{ 
                self.isShowLoading = false;
               // self.updateGameInfo(res);
            },
            ()=>{ 
                self.isShowLoading = false;
                self.$refs.toast.showMessage('网络不好，请稍后再试');
            }
            );
        return;
        self.$http.post(oInterface.gemTap, reqData, {emulateJSON: true})
                .then(function (ret) {
                    self.isShowLoading = false;
                    self.updateGameInfo(ret);
                }, function (err) {
                    self.isShowLoading = false;
                    self.$refs.toast.showMessage('网络不好，请稍后再试');
                });
    },
    useVoucherReq: function (typeId, code) {
        var self = this;
        self.isShowLoading = true;

        /*投注请求*/
        var reqData = {
            clickid: typeId,
            roundid: self.roundId,
            turnid: self.turnId,
            v_code: code,
        };
        self.$http.post(oInterface.useVoucher, reqData, {emulateJSON: true})
                .then(function (ret) {
                    self.isShowLoading = false;
                    self.updateGameInfo(ret);
                    //如果下注成功。则取消代金券码
                    if (ret.body.r === 0)
                        self.canUseVoucherCode = '';
                }, function (err) {
                    self.isShowLoading = false;
                    self.$refs.toast.showMessage('网络不好，请稍后再试');
                });
    },
    /*获得用户水晶数量*/
    getPep: function () {
        var self = this;
        this.$http.post(oInterface.getPep, {
        }, {emulateJSON: true})
                .then(function (ret) {
                    var data = ret.body.data;
                    switch (ret.body.r) {
                        case 0:
                            self.crypto = data.crypto;
                            break;
                        default:
                            console.log(ret.body.rd);
                    }
                }, function (err) {
                    console.log(err);
                });
    },
    useAutominer: function(){
        if(this.$refs.minerswitch.checked){
          this.showPop(4);
        }else{
          this.hasautoTap=false;
        }
    },
    emitSettingFun:function(data){
      this.hasautoTap=true;
      this.autoturn=data.vArr;

      this.autotimes=data.autotimes;  
      this.popShow=false;
    },
    dataRender:function (callback) {
      let self=this;
      getData().then((res)=>{
        clearTimeout(oTimeout.getData);
          switch (res.data.r) {
            case 0:
                var _topData, _godNum, _tid, _dLeft, _useridList = "", data = res.body.data;
                self.sta = parseInt(data.status);//-1等待开始 0允许投注 1锁定等待结算 2结算完成等待后续清理工作 3准备新一局环境 4本局结束
                _tid = parseInt(data.turnid);
                self.myturn = data.myturn || {1:0,2:0,3:0,4:0};
                self.result = data.chess;
                self.turn = data.turn || {1:0,2:0,3:0,4:0};
                self.my = data.my;
                self.round = data.round;
                self.lastround = data.lastround;
                self.roundId = data.roundid;
                self.curBlockNum = data.block_info.blockid||0;
                self.lockBlockNum = data.block_info.end_block||0;
                self.openBlockNum = data.block_info.settlement_block||0;
                if (self.turnId !== _tid) {
                    self.turnId = _tid;
                    self.isRe = true;
                }
                self.thisround = data.thisround;
               // self.changeStatus(self.sta);
                switch (self.sta) {
                    case 0:
                        /*给出一个left最小值，保证2个情况，1：状态0的情况下不重复请求数据，2：状态2的情况下跑完全部动画才刷新到状态0*/
                        self.isShowWaitCut = false;
                        oTimeout.getData = setTimeout(self.dataRender, 2 * 1000);
                        self.isTimeDown = true;
                       // self.initGem();
                        //可投注状态下检查本轮是否已经投注，如未投注，执行自动投注
                        if(self.hasautoTap&&(self.hasTapNum_auto!=self.turnId)){
                            self.autoBet();
                        }
                        break;
                    case 1:
                        self.isTimeDown = false;
                        self.isShowWaitCut = true;
                        /*循环状态直到状态2*/
                        oTimeout.getData = setTimeout(self.dataRender, 2 * 1000);
                        break;
                    case -1:
                    case 2:
                    case 3:
                    case 4:
                    case - 2:
                        self.isTimeDown = false;
                        if (self.isRe) {
                            _topData = data.top || {};
                            var userid = _topData.minerid || "";
                            _godNum = _topData.god || 0;
                            if (userid.length > 1) {
                                _useridList = userid[0] + '等' + userid.length + '人';
                            } else {
                                _useridList = userid[0] || "";
                            }
                            self.isShowWaitCut = false;
                            /*根据开奖结果添加水晶样式*/
                            self.gem();
                            if (genFloat(_godNum) > 0.01) {
                                self.textNotice = '恭喜：<em>' + _useridList + '</em>获得本局最高奖励<em>' + genFloat(_godNum) + '' + '</em>GXC';
                            } else {
                                self.textNotice = '上局无人猜中';
                            }
                            self.isRe = false;
                        }
                        /*判断是否系统维护中*/
                        if (self.sta === -2) {
                            oTimeout.getData = setTimeout(function () {
                                self.$refs.toast.showMessage('系统正在维护中');
                                oTimeout.getData = setTimeout(self.dataRender, 5000);
                            }, 3 * 1000);
                        } else {
                            oTimeout.getData = setTimeout(self.dataRender, 2 * 1000);
                        }
                        break;
                    default:
                       // self.$refs.toast.showMessage(res.body.rd);
                }
                self.pool = data.pool || 0;
                break;
            case - 501:
            case 403: // useid失效
            case 132: // sessionid失效
            case 133: // origin失效
                if (typeof BlockCity !== "undefined" && typeof auth_url !== "undefined")
                    window.location.href = auth_url;
                break;
            default:
                self.$refs.toast.showMessage(res.body.rd);
                oTimeout.getData = setTimeout(self.dataRender, 5000);
        }
        if (typeof callback === "function") {
            callback();
        }
      })
    },
    closeFun:function(v){
      this.popShow=false;
      if(v==4){
        this.hasautoTap=false;
        this.$refs.minerswitch.checked=false;
      }
    }
  },
  components:{Dividends,Vouchers, Header,Bottom,Pop,  VueLoading,VueToast}
}
</script>
<style lang="scss">
//@import '../../static/css/common.scss';
#mainloadding{position:relative;width:100%;height:100vh;z-index:99999;background-color:rgba(0,0,0,.6);
  div{position: absolute;top:0;bottom:0;left:0;right:0;margin:auto;}
}
.mvarea{position:relative;background: url('../../static/img/bg_animate.png') center no-repeat;background-size:cover;
  #i-kuanggong{text-align:center;
  canvas{width: 100%;}
  }
  .content_mv{position: absolute;background: url('../../static/img/css_sprites.png') center bottom no-repeat;background-size: 100% auto;text-align: center;z-index:2;top: 0;bottom: 0;right: 0;left: 0;
    p{position: relative;font-size:13px;padding:.21rem 0;}
    .infoAndTip{justify-content: space-between;
          .blocknums{margin:0 .13rem;flex-direction:column;
            div{width:2.13rem;height:.48rem;line-height:.48rem;font-size:10px;border-radius: 4px;}
            div:nth-child(1){background-color: #fff;color:#111;}
            div:nth-child(2){background-color:$dangercolor;margin:3px 0;}
            div:nth-child(3){background-color: $luckcolor;}
          }
          #tip_mv{margin-right:.18rem;width:.48rem;height:.48rem;}
          #voucher_mv{position: absolute;width:.48rem;height:.48rem;right:.18rem;margin-top: .88rem;}
    }
    .nowRound{position: absolute;width: 100%;bottom: 0;background-color: $opacitybgc;
      .label{margin:.2rem .4rem;}
      .content{flex:2;
        div{align-self: center;flex:1;text-align:left;
          img{width:.4rem;height:.4rem;margin:0 .15rem;vertical-align: sub;}
        }
      }
    }
    
  }
}
.notice{font-size:11px;text-align:left;background-color:$darkbgc;line-height:.8rem;
  img{width:.48rem;height:.48rem;margin-left:.4rem;vertical-align: middle;}
}
.circleInfo{background-color: rgba(16,41,72,.3);width:100%; 
  .circle{justify-content: space-around;width:100%; 
    div{border-right:.5px solid $bordercolor;border-bottom:.5px solid $bordercolor;flex:1;
      img{width:60%;padding:20%;}
    }
    div:last-child{border-right:none;}
  }
  .circle:nth-child(2){
    div{border-right:.5px solid $bordercolor;border-bottom:none;}
     div:last-child{border-right:none;}
  }
}
.options{justify-content:space-between;margin:.41rem .2rem .21rem .2rem;
  >.flex{width:22%;flex-direction: column;text-align:center;background:rgba(13,24,41,1);border:0.1px solid rgba(8, 15, 26, 1);box-shadow:0rem 0rem 0rem 0rem rgba(0, 0, 0, 0.35);border-radius:6px;
    img{width:50%;height:auto;margin:10% auto;}
  }
  >.flex.focus{background:rgba(78,146,247,1);border:0.1px solid rgba(49, 129, 247, 1);box-shadow:0rem 0rem 0rem 0rem rgba(19,98,216,0.3);}
}
.numchange{margin:0 .2rem;background-color: #0D1829;border:.5px solid $bordercolor;border-radius:6px;line-height:.93rem;text-align:center;
  >div:nth-child(1),>div:nth-child(5){width:1.7rem;}
  >div:nth-child(2),>div:nth-child(4){position: relative;width:.93rem;background-color:$buttonbgc;
    img{position:absolute;width:.53rem;margin:auto;top:0;bottom:0;left:0;right:0;}
  }
   >div:nth-child(3){flex:5;}
}
.optionbtns{margin:.2rem;justify-content: space-around;align-self:center;text-align:center;
  div{border:.5px solid $bordercolor;border-radius: 6px;flex:1;line-height: .93rem;}
  div:nth-child(2){margin:0 .12rem;}
  div:nth-child(3){border:none;flex-direction: column;line-height: .45rem;
    span:nth-child(2){color:$buttonbgc;}
  }
}
.payarea {display: flex;margin:.2rem;
  & > div {flex: 0.5;align-self: center;color: #fff;
    &:first-child {position: relative;flex: 0.8;
      img {display: inline-block;width:16px;height: auto;vertical-align: sub;}
      .totast {position: absolute;right: 0;bottom: 25px;width: 80%;background-color: #444d54;border-radius: 5px;z-index: 2;
        .title {padding: .1333rem .266rem;font-size: 11px;color: #fff;text-align: left;line-height: 13px;}
      }
    }
    &:last-child {flex: 1.7;
      button {height:.9rem;width:3.6rem;float: left;background-color: rgba(78, 146, 247, 1);border: none;border-radius: 5px;font-size: 16px;color: #fff;outline: none;padding: 0;}
    }
  }
}
.minercell-value {display: flex;color: #888;align-items: center;box-sizing: border-box;user-select: none;font-size: 12px;}
.minerswitch {position: relative;display: flex;align-items: center;}
.minerswitch-input {display: none;pointer-events: none;
  &:checked {
    & + .minerswitch-core {border-color: #26a2ff;background-color: #26a2ff;
    &:before {transform: scale(0);}
    &:after {transform: translateX(20px);}
    }
  }
}
.minerswitch-core {display: inline-block;position: relative;width: 52px;height: 32px;border: 2px solid #d9d9d9;border-radius: 16px;box-sizing: border-box;background: #d9d9d9;
  &:before { width: 50px;height: 30px;background-color: #fdfdfd;}
  &:after { width: 30px; height: 30px; background-color: #fff; box-shadow: 0 2px 3px rgba(0,0,0,.4);}
}
.minerswitch-core:after, .minerswitch-core:before {content: " ";top: 0;left: 0;position: absolute;transition: transform .3s;border-radius: 30px;}
[type=checkbox], [type=radio] {box-sizing: border-box;padding: 0;}

.num_optionshow{margin:.2rem 0;
  .prevcircle,.currcircle{margin:0 .2rem;justify-content: space-around;border:.5px solid $bordercolor;border-bottom:none;
  div{flex:1;text-align:center;border-right:.5px solid $bordercolor;padding:.2rem 0;
    img{width:20%;vertical-align: sub;}
  }
  div:last-child{border-right:none;}
  }
  .currcircle{border-bottom:.5px solid $bordercolor;}
}
.history{text-align: center;line-height: 1.07rem;
  .tabs{justify-content: space-around;background-color: #1C293D;color:#999;
    .active{color:#fff;}
  }
  table{width:100%;background-color: #0D1829;
  thead{background-color:#101E33;color:#999;}
  tbody{
    tr:nth-child(even) {background-color: #1C293D;}
    tr:nth-child(odd) {background-color: #0D1829;}
    tr .active_my{text-decoration:underline;}
    tr .active_all{color:#4e92f7;text-decoration:underline;}
  }
  }

}
.webPool, .webshow{display:none;}
@media  (min-width: 1000px) {
  #main{width:1000px;margin:0 auto;position:relative;
  .notice{position: absolute;display: inline-block;width: 300px;margin: .2rem 0rem .2rem .2rem;right: 0;
    >img,>span{display:none;}
    .webshow{
       .tt{ background-color: rgba(78, 146, 247, 0.3);line-height: 28px;font-size:18px;
       img{width:28px;height:28px;margin:10px;}}
       ul{padding:10px;
         li{margin: 7px 0;padding: 0 12px;background-color: #1A2E4A;box-shadow:0px 4px 8px 0px rgba(0, 0, 0, 0.4);    line-height: 40px;}
       }
    }
  }
  .num_optionshow{position: absolute;margin-top: -134px;height: 50px;right: 0;width: 300px;height: 80px;
    >.flex{width:100%;margin:0;}
  }
  .options,.numchange,.optionbtns,.payarea{width:680px;margin:.2rem 0;}
  
  }
  .webshow{display:block;}
  .webPool{display:block;text-align: center;font-size:22px;line-height:70px;}
}
</style>

