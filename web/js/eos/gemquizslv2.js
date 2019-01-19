(function (window, undefined) {
    'use strict';
    /*配置信息*/
    var ua = navigator.userAgent.toLowerCase(),
            gamename = 'luckyeosminer';
    var interfaceDebug = (isDev ? '?debug=1' : '');
    var oInterface = {
        reset: "/" + gamename + "/eos/reset" + interfaceDebug, //重置下注接口
        gemTap: "/" + gamename + "/eos/click" + interfaceDebug, //下注接口
        gemTaps: "/" + gamename + "/eos/clicks" + interfaceDebug, //自动下注接口
        getData: "/" + gamename + "/eos/info" + interfaceDebug, //获得各种信息接口
        getPep: "/" + gamename + "/eos/crypto" + interfaceDebug, //单独获取用户资产
        getPay: "/" + gamename + "/eos/pay" + interfaceDebug, //充值
        getWithdraw: "/" + gamename + "/eos/withdraw" + interfaceDebug, //提现
        getUserinfo: "/" + gamename + "/eos/get-userinfo" + interfaceDebug, //获取用户信息
        getVoucher: "/" + gamename + "/voucher/get" + interfaceDebug, //领取代金券
        getVoucherInfo: "/" + gamename + "/voucher/working" + interfaceDebug, //获取代金券活动信息
        getVoucherList: "/" + gamename + "/voucher/list" + interfaceDebug, //代金券列表
        useVoucher: "/" + gamename + "/voucher/click" + interfaceDebug, //使用代金券
        getHistory: "/" + gamename + "/eos/history" + interfaceDebug, //开奖历史
        getUserHistory: "/" + gamename + "/eos/user-history" + interfaceDebug, //用户投入历史
    };

    var oTimeout = {
        getData: null,
        timeDown: null,
    };
    ScatterJS.plugins( new ScatterEOS() );//注册
    var network = ScatterJS.Network.fromJson({//测试网络
        blockchain:'eos',
        chainId:'5fff1dae8dc8e2fc4d5b23b2c7665c97f9e9d8edf2b6485a86ba311c25639191',
        host:'api-kylin.eoslaomao.com',
        port:443,
        protocol:'https'
    });
    var eos;
    //EOS账户登录
    document.addEventListener("scatterLoaded",function (){
        console.log('插件已加载');
        ScatterJS.connect('lucky_test', {network}).then(connected => {
            if(!connected) return console.error('no scatter');
            console.log('开始登录');
            eos = ScatterJS.eos(network, Eos);
            ScatterJS.login().then(id => {
                console.log('登录成功');
                    if(!id) return console.error('no identity');
            })
        })
    })
    var mainCon = new Vue({
        el: '#guess',
        data: {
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
            turncost: 1.00,
            turnDefault: 1.00,
            turnMax: 100.00,
            turnMin: 0.50,
            // countDownSecond: 0,

            curBlockNum: 0,
            lockBlockNum: 0,
            openBlockNum: 0,

            lastround: {1: 0, 2: 0, 3: 0, 4: 0},
            thisround: {1: 0, 2: 0, 3: 0, 4: 0},
            turn: {1: 0, 2: 0, 3: 0, 4: 0},
            myturn: {1: 0, 2: 0, 3: 0, 4: 0},

            canUseVoucherCode: '',
            voucherList: [],
            history: [],
            userHistory: [],
            curVarUserHistory: {'settlement_block_info':'{}'},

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

            /** [game text] */
            textPoptip: '',
            textErrtip: '',
            textMaxGemtip: '',
            textTipResult: '很遗憾，您没有获得收益',
            textNotice: '开出钻石可获得高额50倍收益哦！',
            textUseVoucherPoptip: '',

            /** [game config] */
            jewelcnf: {
                1: 'i-jewel-red',
                2: 'i-jewel-green',
                3: 'i-jewel-blue',
                4: 'i-jewel-purple',
            },
            resultConfig: {
                1: '铁矿',
                2: '银矿',
                3: '金矿',
                4: '钻石',
            },
            /***wzk */
            dividends: 0, //控制分红显示的tab切换
            dividendsShow: false, //控制分红页面的显隐
            dividendsmodule:0,//分红页面tab
            autoTap:false,//开启自动下注
            hasauotoTap:false,//已经确认过开启自动下注
            autoturn:{1:0,2:0,3:0,4:0},//自动投入金额，默认全是0
            autotimes:1,//倍投倍率
            hasTapNum_auto:-1,//已经自动下注的局次
            showAutoInfo:false,//切换自动下注弹窗显示隐藏
            /***wzk */
        },
        created: function () {
            this.isShowMain = true;
            this.isShowLoadingDiv = false;
            this.initAnimate();
            this.getPep();
            this.initClipboard();
            this.initHashClipboard();
            this.dataRender();

            this.getHistory();
            // this.getUserHistory();

            // this.getVoucherInfo();
            // this.getVoucherList();
        },
        computed: {
            reverseround: function () {
                if (!this.round)
                    return '';
                return this.round.split('').reverse().join('');
            },
            floatMy: function () {
                return genFloat(this.my || 0);
            },
            getPool: function () {
                return (this.pool < 1000000 ? genFloat(this.pool).toFixed(2) : (genFloat(this.pool).toFixed(2) / 10000).toFixed(4) + '万 ');
            },
            countDownBlock: function() {
                return (this.lockBlockNum - this.curBlockNum>0?this.lockBlockNum - this.curBlockNum:0)
            },
            curVarUserHistoryBlockHash: function(){
                return JSON.parse(this.curVarUserHistory['settlement_block_info']).blockHash;
            }
        },
        watch: {
            sta: function () {
                if (this.sta === 0 || this.sta === 2) {
                    this.getPep();
                }
            },
            autotimes:function(val,old){
                if(val>2){
                    this.autotimes=2;
                }else if(val<1){
                    this.autotimes=1;
                }else{
                    this.autotimes=genFloat(val);
                }
            },
            autoTap:function(val,old){
                if(val){
                    this.autoturn=this.myturn;
                    this.hasTapNum_auto=this.turnId;
                    this.$set(this.autoturn,'1',this.myturn['1'])
                    this.$set(this.autoturn,'2',this.myturn['2'])
                    this.$set(this.autoturn,'3',this.myturn['3'])
                    this.$set(this.autoturn,'4',this.myturn['4'])
                    this.showAutoInfo=true;
                    //mytrun[]当前下注金额
                }else{
                    this.hasauotoTap=false;
                    this.hasTapNum_auto=-1;
                    this.showAutoInfo=false;

                }
            }
        },
        filters: {
        },
        methods: {
               /*调用scatter转账 */
               transferEOS(v,s,f){
                var account = ScatterJS.account('eos');//获取账户
                console.log(account)
                var options = {authorization:[`${account.name}@${account.authority}`], expireSeconds: 30,};//授权人
                eos.getCurrencyBalance({ code: "eosio.token", account:`${account.name}`, symbol: "EOS"}).then(result => console.log(result[0]))
                eos.transfer(account.name, '112122newued', v+' EOS', 'memo', options).then(res => {
                    s();
                    console.log('发送: '+v+'EOS', res);
                }).catch(err => {
                    f();
                    console.error('错误: ', err);
                });
            },
            /*自动投入执行逻辑 */
            autoBet:function(){
                var shouldhttpaction=0;
                for(var i in this.autoturn){
                    if(this.autoturn[i]){
                        shouldhttpaction++
                    }
                }
                if(shouldhttpaction){
                    //发起自动投入请求
                    console.log('发起自动投入请求');
                    var self = this;
                    self.isShowLoading = true;
                    /*投入请求*/
                    var reqData = {
                        roundid: self.roundId,
                        turnid: self.turnId,
                    };
                    reqData.click1=(self.autoturn['1']*self.autotimes)>100?100:(self.autoturn['1']*self.autotimes);
                    reqData.click2=(self.autoturn['2']*self.autotimes)>100?100:(self.autoturn['2']*self.autotimes);
                    reqData.click3=(self.autoturn['3']*self.autotimes)>100?100:(self.autoturn['3']*self.autotimes);
                    reqData.click4=(self.autoturn['4']*self.autotimes)>100?100:(self.autoturn['4']*self.autotimes);
                    if(self.crypto<(reqData.click1+reqData.click2+reqData.click3+reqData.click4)){
                            self.autoTap=false;
                            self.popTip('余额不足以支持下次自动投入，请先去充值后再来');
                            return;
                    }
                    console.log(self.autoturn,self.autoturn['1'],reqData.click1);
                    self.$http.post(oInterface.gemTaps, reqData, {emulateJSON: true})
                            .then(function (ret) {
                                self.isShowLoading = false;
                                self.hasTapNum_auto=self.turnId;
                                self.updateGameInfo(ret);
                                
                            }, function (err) {
                                self.autoBet();
                                self.isShowLoading = false;
                                self.popTip('网络不好，请稍后再试');
                            });
                }
            },
            /*矿石投入*/
            gemTap: function (_typeid) {
                if(this.hasauotoTap){
                    this.popTip('自动投入中，请先关闭自动投入功能才能执行此操作');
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

                /*投入请求*/
                var reqData = {
                    clickid: _typeid,
                    roundid: self.roundId,
                    turnid: self.turnId,
                    crypto: self.turncost,
                };
                //暂时改为eos转账模式
                self.transferEOS(self.turncost,
                    ()=>{ 
                        self.isShowLoading = false;
                        self.updateGameInfo(ret);
                    },
                    ()=>{ 
                        self.isShowLoading = false;
                        self.popTip('网络不好，请稍后再试');
                    }
                    );
                return;
                self.$http.post(oInterface.gemTap, reqData, {emulateJSON: true})
                        .then(function (ret) {
                            self.isShowLoading = false;
                            self.updateGameInfo(ret);
                        }, function (err) {
                            self.isShowLoading = false;
                            self.popTip('网络不好，请稍后再试');
                        });
            },
            useVoucherReq: function (typeId, code) {
                var self = this;
                self.isShowLoading = true;

                /*投入请求*/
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
                            self.popTip('网络不好，请稍后再试');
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
            recharge: function () {
                var value = this.$refs.paynumber.value;
                if (value > 0) {
                    //支付
                    if (!this.ischarging && (this.ischarging = true)) {
                        var self = this;
                        self.$http.post(oInterface.getPay, {
                            crypto: value
                        }, {emulateJSON: true})
                                .then(function (ret) {
                                    var data = ret.body.data;
                                    switch (ret.body.r) {
                                        case 0:
                                            var trade_no = data.trade_no;
                                            if (typeof BlockCity !== "undefined") {
                                                BlockCity.choosePay({
                                                    tradeNo: trade_no,
                                                    success: function () {
                                                        self.getPep();  //支付成功刷新gxc数量
                                                        self.popTip('充值' + value + 'GXC成功，链上处理可能会有3s延迟');
                                                        self.isShowRechargePop = false;
                                                        self.ischarging = false;
                                                    },
                                                    fail: function (error) {
                                                        self.popTip('支付失败：' + JSON.stringify(error));
                                                        self.ischarging = false;
                                                    },
                                                    cancel: function () {
                                                        console.log('取消支付');
                                                        self.ischarging = false;
                                                    }
                                                });
                                            }
                                            break;
                                        default:
                                            self.popTip(ret.body.rd);
                                            self.ischarging = false;
                                    }
                                }, function (err) {
                                    self.popTip('支付失败：' + JSON.stringify(err));
                                    self.ischarging = false;
                                });
                    }
                }
            },
            /*页面加载时数据渲染*/
            dataRender: function (callback) {
                var self = this;
                clearTimeout(oTimeout.getData);
                this.$http.post(oInterface.getData, {
                }, {emulateJSON: true})
                        .then(function (ret) {
                            switch (ret.body.r) {
                                case 0:
                                    var _topData, _godNum, _tid, _dLeft, _useridList = "", data = ret.body.data;
                                    self.sta = parseInt(data.status);//-1等待开始 0允许投入 1锁定等待结算 2结算完成等待后续清理工作 3准备新一局环境 4本局结束
                                    _tid = parseInt(data.turnid);
                                    self.myturn = data.myturn || {1:0,2:0,3:0,4:0};
                                    self.result = data.chess;
                                    self.turn = data.turn || {1:0,2:0,3:0,4:0};
                                    self.my = data.my;
                                    self.round = data.round;
                                    self.lastround = data.lastround;
                                    self.roundId = data.roundid;
                                    self.curBlockNum = data.block_info.blockid;
                                    self.lockBlockNum = data.block_info.end_block;
                                    self.openBlockNum = data.block_info.settlement_block;
                                    if (self.turnId !== _tid) {
                                        self.turnId = _tid;
                                        self.isRe = true;
                                    }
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
                                            if(self.hasauotoTap&&(self.hasTapNum_auto!=self.turnId)){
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
                                        case - 2:
                                            // _dLeft = data.left >= 5 ? parseInt(data.left) : 5;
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
                                                    self.popTip('系统正在维护中');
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
                                    self.popTip(ret.body.rd);
                                    oTimeout.getData = setTimeout(self.dataRender, 5000);
                            }
                            if (typeof callback === "function") {
                                // Call it, since we have confirmed it is callable
                                callback();
                            }
                        }, function (err) {
                            self.popTip(JSON.stringify(err));
                            oTimeout.getData = setTimeout(self.dataRender, 5000);
                            self.ischarging = false;
                        });
            },
            getVoucher: function () {
                var self = this;
                if (!self.lockGetVoucher) {
                    self.lockGetVoucher = true;
                    this.$http.post(oInterface.getVoucher, {
                    }, {emulateJSON: true})
                            .then(function (ret) {
                                var data = ret.body.data;
                                switch (ret.body.r) {
                                    case 0:
                                        self.popTip('领取' + data.voucher.amount + 'GXC代金券成功，请到代金券列表查看');
                                        self.getVoucherList();
                                        self.isShowCouponPop = false;
                                        break;
                                    default:
                                        self.popTip(ret.body.rd);
                                }
                                self.lockGetVoucher = false;
                            }, function (err) {
                                self.popTip(err);
                                self.lockGetVoucher = false;
                            });
                }
            },
            getVoucherInfo: function () {
                var self = this;
                this.$http.post(oInterface.getVoucherInfo, {
                }, {emulateJSON: true})
                        .then(function (ret) {
                            var data = ret.body.data;
                            switch (ret.body.r) {
                                case 0:
                                    self.isShowCouponPop = true;
                                    break;
                                default:
                                    console.log(ret.body.rd);
                            }
                        }, function (err) {
                            console.log(err);
                        });
            },
            getVoucherList: function () {
                var self = this;
                this.$http.post(oInterface.getVoucherList, {
                }, {emulateJSON: true})
                        .then(function (ret) {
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
                        }, function (err) {
                            console.log(err);
                        });
            },
            getHistory: function () {
                var self = this;
                self.$http.post(oInterface.getHistory, {
                }, { emulateJSON: true })
                    .then(function (ret) {
                        var data = ret.body.data;
                        switch (ret.body.r) {
                            case 0:
                                self.history = data.history;
                                break;
                            default:
                        }
                    }, function (err) {
                    });
            },
            getUserHistory: function () {
                var self = this;
                self.$http.post(oInterface.getUserHistory, {
                }, { emulateJSON: true })
                    .then(function (ret) {
                        var data = ret.body.data;
                        switch (ret.body.r) {
                            case 0:
                                self.userHistory = data.history;
                                break;
                            default:
                        }
                    },
                    function (err) {
                    });
            },
            updateGameInfo: function (ret) {
                var data = ret.body.data;
                var self = this;
                switch (ret.body.r) {
                    case 0:
                        self.turn = data.turn;
                        self.crypto = data.crypto;
                        self.myturn = data.myturn;
                        if(self.hasauotoTap){
                            /*执行成功后更新autoturn */
                            self.$set(self.autoturn,'1',data.myturn['1'])
                            self.$set(self.autoturn,'2',data.myturn['2'])
                            self.$set(self.autoturn,'3',data.myturn['3'])
                            self.$set(self.autoturn,'4',data.myturn['4'])
                        }
                        break;
                        /*本局结束*/
                    case 1:
                    /*正在切割*/
                    case 2:
                        self.textErrtip = ret.body.rd;
                        self.isShowErrPop = true;
                        setTimeout(function () {
                            self.isShowErrPop = false;
                        }, 600);
                        break;
                        /*本局结束*/
                    case 3:
                        self.popTip(ret.body.rd);
                        self.dataRender();
                        break;
                        /*投入次数达到上限*/
                    case - 1:
                        self.textMaxGemtip = ret.body.rd;
                        self.isShowMaxGemPop = true;
                        setTimeout(function () {
                            self.isShowMaxGemPop = false;
                        }, 600);
                        break;
                        /*余额不足*/
                    case - 2:
                        if(self.hasauotoTap&&(self.hasTapNum_auto!=self.turnId)){//余额不足自动关闭自动投入
                            self.autoTap=false;
                            self.popTip('余额不足自动关闭自动投入');
                        }
                        self.isShowRecharge = true;
                        break;
                    default:
                        self.popTip(ret.body.rd);
                }
            },
            filterUseVoucher: function () {
                for (var i = 0; i < this.voucherList.length; i++) {
                    if (this.voucherList[i].status == 0) {
                        this.canUseVoucherCode = this.voucherList[i].code;
                        this.textUseVoucherPoptip = '您确定使用' + this.voucherList[i].amount + 'GXC代金券代替本次投入么？';
                        return;
                    }
                }
            },
            useVoucher: function () {
                this.isUseVoucherPoptip = false;
                this.useVoucherReq(this.typeId, this.canUseVoucherCode);
            },
            /*倒计时*/
            timeDown: function (time) {
                clearTimeout(oTimeout.timeDown);
                if (this.timeLft - time < 1)
                    time = this.timeLft;
                this.countDownSecond = time;
                if (time <= 0)
                    return false;
                time--;
                this.timeLft = time;
                oTimeout.timeDown = setTimeout(this.timeDown, 1000, time);
            },
            /*改变状态*/
            changeStatus: function (sta) {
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
            initGem: function () { },
            /*大奖跑马灯效果*/
            info: function () { },
            /*结果页弹层*/
            gem: function () {
                if (this.my === 0) {
                    if (this.myturn[1] !== 0 || this.myturn[2] !== 0 || this.myturn[3] !== 0 || this.myturn[4] !== 0) {
                        this.textTipResult = '很遗憾，您没有获得收益';
                    } else {
                        this.textTipResult = '真可惜，您没有参与本局游戏';
                    }
                    this.isShowNGetGemPop = true;
                } else {
                    this.isShowGetGemPop = true;
                }
            },
            showHelpHint: function () {
                this.isShowHelpHint = true;
            },
            hideHelpHint: function () {
                this.isShowHelpHint = false;
            },
            popTip: function (msg) {
                this.textPoptip = msg;
                this.isShowPoptip = true;
            },
            hidePoptip: function () {
                this.isShowPoptip = false;
            },
            chooseGems: function (typeId) {
                if(this.hasauotoTap){
                    this.popTip('自动投入中，请先关闭自动投入功能才能执行此操作');
                    return;
                    }
                this.typeId = typeId;
            },
            setTurnDouble: function () {
                if(this.hasauotoTap){
                    this.popTip('自动投入中，请先关闭自动投入功能才能执行此操作');
                    return;
                    }
                    
                this.turncost = this.turncost * 2;
                if (this.turncost > this.turnMax)
                    this.turncost = this.turnMax;
                this.turncost = genFloat(this.turncost).toFixed(2);
            },
            setTurnAdd: function () {
                if(this.hasauotoTap){
                    this.popTip('自动投入中，请先关闭自动投入功能才能执行此操作');
                    return;
                    }
                    
                this.turncost = genFloat(this.turncost) + 1;
                if (this.turncost > this.turnMax)
                    this.turncost = this.turnMax;
                this.turncost = genFloat(this.turncost).toFixed(2);
            },
            setTurnReduce: function () {
                if(this.hasauotoTap){
                    this.popTip('自动投入中，请先关闭自动投入功能才能执行此操作');
                    return;
                    }
                    
                this.turncost = this.turncost - 1;
                if (this.turncost < this.turnMin)
                    this.turncost = this.turnMin;
                this.turncost = genFloat(this.turncost).toFixed(2);
            },
            setTurnMax: function () {
                if(this.hasauotoTap){
                    this.popTip('自动投入中，请先关闭自动投入功能才能执行此操作');
                    return;
                    }
                    
                this.turncost = genFloat(this.turnMax);
                if (this.turncost > this.crypto)
                    this.turncost = this.crypto;
                this.turncost = genFloat(this.turncost).toFixed(2);
            },
            setTurnHalve: function () {
                if(this.hasauotoTap){
                    this.popTip('自动投入中，请先关闭自动投入功能才能执行此操作');
                    return;
                    }
                    
                this.turncost /= 2;
                if (this.turncost < this.turnMin)
                    this.turncost = this.turnMin;
                this.turncost = genFloat(this.turncost).toFixed(2);
            },
            setTurnReset: function () {
                if(this.hasauotoTap){
                    this.popTip('自动投入中，请先关闭自动投入功能才能执行此操作');
                    return;
                    }
                    
                this.$set(this.myturn,['1'],0);
                this.$set(this.myturn,['2'],0);
                this.$set(this.myturn,['3'],0);
                this.$set(this.myturn,['4'],0);
                this.turncost = genFloat(this.turnDefault).toFixed(2);
            },
            //充值
            showPaypop: function () {
                this.autoTap=false;
                this.isShowRechargePop = true;
                this.isShowRecharge = false;
            },
            //移除loading效果
            completeLoading: function () {
                this.isShowLoadingDiv = false;
            },
            //展示loading效果
            showLoading: function () {
                this.isShowLoadingDiv = true;
            },
            //初始化剪切板
            initClipboard: function () {
                var self = this;
                var clipboard = new ClipboardJS('#btn_copyshare');
                clipboard.on('success', function (e) {
                    self.popTip('复制成功');
                    self.isShowSharePop = false;
                });
            },
            initHashClipboard: function () {
                var self = this;
                var clipboard = new ClipboardJS('#btn_copyhash');
                clipboard.on('success', function (e) {
                    self.popTip('复制成功');
                });
            },
            //初始化矿工动画
            initAnimate: function () {
                var imgArr = [];
                for (var i = 0, imgLen = 13; i < imgLen; i++) {
                    imgArr.push('/img/kcv3/gemquiz/animate/' + i + '.png');
                }

                loadImage(imgArr, function (newimgArr) {
                    animation(document.getElementById('i-kuanggong'), newimgArr);
                });
            },
            hideRechargePop: function () {
                this.isShowRechargePop = false;
            },
            hideGetGemPop: function () {
                this.isShowGetGemPop = false;
                this.isShowNGetGemPop = false;
            },
            hideRecharge: function () {
                this.isShowRecharge = false;
            },
            showSharePop: function () {
                this.isShowSharePop = true;
            },
            hideSharePop: function () {
                this.isShowSharePop = false;
            },
            hideCouponPop: function () {
                this.isShowCouponPop = false;
            },
            hideUseVoucherPoptip: function () {
                this.isUseVoucherPoptip = false;
            },
            useAutominer: function(){
                if(this.$refs.minerswitch.checked){
                    let allval=this.myturn['1']+this.myturn['2']+this.myturn['3']+this.myturn['1']
                    if(this.crypto<allval){
                        this.$refs.minerswitch.checked=false;
                        this.popTip('余额不足以支持下次自动投入，请先去充值后再来');
                        return;
                    }
                    if(allval<=0){
                        this.$refs.minerswitch.checked=false;
                        this.popTip('请先进行一次手动投入，才可以进行自动投入');
                        return;
                    }
                }
                this.autoTap = this.$refs.minerswitch.checked;
            },
            closeAutominer:function(){
                this.$refs.minerswitch.checked=false;
                this.autoTap=false;
            },
            showContact: function(){
                this.popTip('客服微信号：Lucky_miners');
            },
            formatDateTime: function (inputTime) {
                var date = new Date(inputTime);
                var y = date.getFullYear();
                var m = date.getMonth() + 1;
                m = m < 10 ? ('0' + m) : m;
                var d = date.getDate();
                d = d < 10 ? ('0' + d) : d;
                var h = date.getHours();
                h = h < 10 ? ('0' + h) : h;
                var minute = date.getMinutes();
                var second = date.getSeconds();
                minute = minute < 10 ? ('0' + minute) : minute;
                second = second < 10 ? ('0' + second) : second;
                return y + '-' + m + '-' + d + ' ' + h + ':' + minute + ':' + second;
            },
            clickHistory: function(){
                if(this.isShowUserHistory){
                    this.getHistory();
                }
                this.isShowHistory = true;
                this.isShowUserHistory = false;
            },
            clickUserHistory: function(){
                if(this.isShowHistory){
                    this.getUserHistory();
                }
                this.isShowHistory=false;
                this.isShowUserHistory=true;
            },
            varUserHistory: function(data){
                this.isShowValidatePop = true;
                this.curVarUserHistory = data;
                this.$refs.copyhash.setAttribute('data-clipboard-text', this.curVarUserHistoryBlockHash);
            }
        }
    });

    (function initHtml() {
        var zoomH = window.innerHeight * 0.8 / 1334,
                zoomW = window.innerWidth / 750;

        // /*缩放*/
        // $('div.quiz,div.g-popwp').css({
        //     "-webkit-transform-origin": "top left",
        //     "-webkit-transform": "scale(" + zoomW + ")",
        //     "height": 1334,
        //     "width": 750,
        // });

        for (var j = 0, quiz = document.getElementsByClassName('quiz'), quizLen = quiz.length; j < quizLen; j++) {
            quiz[j].style.transformOrigin = "top left";
            quiz[j].style.transform = "scale(" + zoomW + ")";
            quiz[j].style.height = '1334px';
            quiz[j].style.width = '750px';
        }

        for (var k = 0, popwp = document.getElementsByClassName('g-popwp'), popwpLen = popwp.length; k < popwpLen; k++) {
            popwp[k].style.transformOrigin = "top left";
            popwp[k].style.transform = "scale(" + zoomW + ")";
            popwp[k].style.height = '1334px';
            popwp[k].style.width = '750px';
        }

        for (var i = 0, a = document.getElementsByTagName('a'), aLen = a.length; i < aLen; i++) {
            a[i].addEventListener('touchstart', function () { }, false);
        }

        document.addEventListener('visibilitychange', function () { //浏览器切换事件
            if (document.visibilityState != 'hidden') { //状态判断
                mainCon.showLoading();
                mainCon.dataRender(mainCon.completeLoading);
            }
        });
    })();

    function genFloat(number) {
        return Math.floor(parseFloat(number) * 100) / 100;
    }

    function animation(ele, imgArr) {
        var index = 0;
        var imgsLen = imgArr.length;

        (function run() {
            ele.style.backgroundImage = 'url(' + imgArr[index].src + ')';
            index++;
            if (index >= imgsLen) {
                index = 0;
            }
            setTimeout(run, 40);
        })();
    }

    function loadImage(arr, callback) {
        var len = arr.length, completenum = 0, arrimg = [];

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
})(window);
