(function (window, undefined) {
    'use strict';
    /*配置信息*/
    var ua = navigator.userAgent.toLowerCase(),
        gamename = 'luckygxcminer',
        gscatter,
        gxc,
        ws;
    var interfaceDebug = (isDev ? '?debug=1' : '');
    var oInterface = {
        reset: "/" + gamename + "/gxc/reset" + interfaceDebug, //重置下注接口
        gemTap: "/" + gamename + "/gxc/click" + interfaceDebug, //下注接口
        gemTaps: "/" + gamename + "/gxc/clicks" + interfaceDebug, //自动下注接口
        getData: "/" + gamename + "/gxc/info" + interfaceDebug, //获得各种信息接口
        getPep: "/" + gamename + "/gxc/crypto" + interfaceDebug, //单独获取用户资产
        getPay: "/" + gamename + "/gxc/pay" + interfaceDebug, //充值
        getWithdraw: "/" + gamename + "/gxc/withdraw" + interfaceDebug, //提现
        getUserinfo: "/" + gamename + "/gxc/get-userinfo" + interfaceDebug, //获取用户信息
        getVoucher: "/" + gamename + "/voucher/get" + interfaceDebug, //领取代金券
        getVoucherInfo: "/" + gamename + "/voucher/working" + interfaceDebug, //获取代金券活动信息
        getVoucherList: "/" + gamename + "/voucher/list" + interfaceDebug, //代金券列表
        useVoucher: "/" + gamename + "/voucher/click" + interfaceDebug, //使用代金券
        getHistory: "/" + gamename + "/gxc/history" + interfaceDebug, //开奖历史
        getUserHistory: "/" + gamename + "/gxc/user-history" + interfaceDebug, //用户投入历史
        getAwardStatus: "/" + gamename + "/gxc/awardstatus" + interfaceDebug, //排行榜状态
        getAward: "/" + gamename + "/gxc/award" + interfaceDebug,       //排行榜实时数据
        getAwardList: "/" + gamename + "/gxc/awardlist" + interfaceDebug,       //排行榜结算数据
        getblockId: "/" + gamename + "/gxc/block-id" + interfaceDebug, //获得最新的block-id
        getNotice: "/" + gamename + "/gxc/notice" + interfaceDebug, //获得公告
        getIsThereNotice: "/" + gamename + "/gxc/new-notice" + interfaceDebug, //是否有未读公告
        setReadNotice: "/" + gamename + "/gxc/read-notice" + interfaceDebug, //标记已读公告
        getWeekWorking: "/" + gamename + "/weekend/working" + interfaceDebug, //week是否进行中
        getWeekList: "/" + gamename + "/weekend/list" + interfaceDebug, //week投入记录
        getWeekAwardList: "/" + gamename + "/weekend/award-list" + interfaceDebug, //已经开奖列表
        getResultByHash: "/" + gamename + "/gxc/result" + interfaceDebug, //根据区块hash获得开奖结果
        getShareCode: "/" + gamename + "/gxc/get-code" + interfaceDebug, //获得分享码
    };

    var GXC_CONFIG = {
        gxcTo: "gxclucky001",
    };

    const network = {
        blockchain: 'gxc',
        protocol: 'https',
        host: 'node1.gxb.io',
        port: 443,
        chainId: '4f7d07969c446f8342033acb3ab2ae5044cbe0fde93db02de75bd17fa8fd84b8'
    }

    var ConfigNodePool = [
        {
            protocol: "https",
            host: "node5.gxb.io",
            port: 443,
        },
        {
            protocol: "https",
            host: "node15.gxb.io",
            port: 443,
        },
        {
            protocol: "https",
            host: "node16.gxb.io",
            port: 443,
        },
        {
            protocol: "https",
            host: "node1.gxb.io",
            port: 443,
        },
    ];
    var NodePool = ConfigNodePool.concat();
    var nodePoolReqTime = [];
    var curNodePoolIndex = 0;
    var curNodePoolErrNum = 0;
    var nodePoolErrMax = 3;
    var nodePoolConfirm = false;

    var oTimeout = {
        getData: null,
        timeDown: null,
        getNewBlockId: null,
        ranktimeDown: null,
        rankRefresh: null,
        initGxcNodeWss: null,
    };

    var oNum = {
        reqErrDataRender: 0,
    };


    var mainCon = new Vue({
        el: '#guess',
        data: {
            isLogin: false,
            /** [game data] */
            roundId: 0,
            turnId: 0,
            round: 0,
            typeId: 1,
            sta: 0,
            result: 1,
            resultDist: {},
            defaultGas: 0.05,
            beforelockBlockNum: 2,
            waitCut: false,
            myturnCookieKey: 'luckygxcminer_turn',
            shareCode: '',
            crypto: 0,
            my: 0,
            pool: 0,
            timeLft: 0,
            supmul: 40,
            turncost: 1.00,
            changecost: 1.00,
            turncostArr: [0, 0, 0, 0],
            turnDefault: 1.00,
            turnMax: 200.00,
            turnRoundMax: 200.00,
            turnMin: 1.00,
            // turnMin: 0.50,
            updateCrytoTid: null,
            autoTapturnMax: 1.00,
            autoTapturnMin: 0,
            activeIdList: {},

            startBlockNum: 0,
            curBlockNum: 0,
            lockBlockNum: 0,
            openBlockNum: 0,
            realLockBlockNum: 0,
            showWaitCutId: 0,

            lastround: { 1: 0, 2: 0, 3: 0, 4: 0 },
            thisround: { 1: 0, 2: 0, 3: 0, 4: 0 },
            turn: { 1: 0, 2: 0, 3: 0, 4: 0 },
            myturn: { 1: 0, 2: 0, 3: 0, 4: 0 },

            canUseVoucherCode: '',
            voucherList: [],
            history: [],
            userHistory: [],
            curVarUserHistory: { 'settlement_block_info': '{}' },
            curVarHistory: { 'settlement_block_info': '{}' },
            /** [game rank] */
            rankStatus: null,//排行榜状态，-1：未开始，0：准备中，1：进行中，2：结算中，3：结束
            rankLeft: null, //离开始（或结束）还有剩余时间，单位s
            rankTimeLeft: null,
            rankMy: null,  //我的指数（排行指数）
            rankId: null, //排行榜日期
            rankList: [],
            nrankList: [],
            /** [game week] */
            weekAward: 0,
            weekList: [],
            weekStatus: null,
            weekHaveAward: false,
            weekAwardTime: null,
            weekAwardList: [],
            weekAwardBlockInfo: null,
            /** [game notice] */
            noticeList: [],
            noticeNotice: null,
            noticeTime: null,
            noticeTitle: null,
            identity: {},

            /** [game status] */
            isRe: false,
            isGemHint: false,
            lsround: false,
            isTimeDown: false,
            isShowWaitBegin: false,
            ischarging: false,
            isOpenSound: true,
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
            isShowHistory: true,
            isShowUserHistory: false,
            isShowValidatePop: false,
            isShowHValidatePop: false,
            isShowChooseLang: false,
            isShowRankPop: false,
            isShowNoticePop: false,
            isShowNoticeRedDot: false,
            isNoSupportWs: false,
            isShowActPop: false,
            isShowActListPop: false,
            isShowLockCountDown: false,

            /** [game text] */
            textPoptip: '',
            textErrtip: '',
            textMaxGemtip: '',
            textTipResult: lang_msgntip,
            textNotice: lang_msgtip,
            textUseVoucherPoptip: '',

            /** [game config] */
            jewelcnf: {
                1: 'i-jewel-red',
                2: 'i-jewel-green',
                3: 'i-jewel-blue',
                4: 'i-jewel-purple',
            },
            resultConfig: {
                1: lang_Iron,
                2: lang_Silver,
                3: lang_Gold,
                4: lang_Dimond,
            },
            timesConfig: {
                1: 2,
                2: 3,
                3: 6,
                4: 50,
            },
            defaultAutoTapCnf: { '1': 1.0, '1': 0, '2': 0, '3': 0, '4': 0 },
            defaultTurnCostArr: [0, 0, 0, 0],
            /***wzk */
            dividends: 0, //控制分红显示的tab切换
            dividendsShow: false, //控制分红页面的显隐
            dividendsmodule: 0, //分红页面tab
            autoTap: false, //开启自动下注
            hasauotoTap: false, //已经确认过开启自动下注
            autoturn: { 1: 1.0, 2: 0, 3: 0, 4: 0 }, //自动投入金额，默认全是0.5 0 0 0
            autotimes: 1.00.toFixed(2), //倍投倍率
            autoBetLock: false,
            betLock: false,
            hasTapNum_auto: -1, //已经自动下注的局次
            winAfterCancell: false,
            showAutoInfo: false, //切换自动下注弹窗显示隐藏
            /***wzk */

            lang_roundboard: lang_roundboard,
            lang_Iron: lang_Iron,
            lang_Dimond: lang_Dimond,
            lang_Gold: lang_Gold,
            lang_Silver: lang_Silver,
            lang_startblock: lang_startblock,
            lang_lockblock: lang_lockblock,
            lang_lotteryblock: lang_lotteryblock,
            lang_lotteryhash: lang_lotteryhash,
            lang_time: lang_time,
            lang_result: lang_result,
            lang_Awarded: lang_Awarded,
            lang_inthedraw: lang_inthedraw,
            lang_tobeawarded: lang_tobeawarded,
        },
        created: function () {
            this.isShowMain = true;
            this.isShowLoadingDiv = false;
            this.initRequestAni();
            this.initAnimate();
            // this.getPep();
            this.initClipboard();
            this.initClipboard2();
            this.initHashClipboard();
            this.dataRender();

            this.getHistory();
            // this.getUserHistory();

            // this.getVoucherInfo();
            // this.getVoucherList();
            this.getIsThereNotice();
            // this.getNewBlockId();

            this.initGxcNodeWss();

            Vue.http.options.timeout = 5000;
        },
        mounted: function () {
            var isOpenSound = getCookie('isOpenSound');
            this.$refs.music.src = '/audio/bg.mp3';
            if (isOpenSound === 'true') {
                this.isOpenSound = true;
                this.$refs.music.play();
            } else {
                this.isOpenSound = false;
            }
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
                return (this.pool < 1000000 ? genFloat(this.pool).toFixed(2) : (genFloat(this.pool).toFixed(2) / 10000).toFixed(2) + '万 ');
            },
            countDownBlock: function () {
                if (this.lockBlockNum === 0 || this.curBlockNum === 0) {
                    return 0;
                }
                return (this.lockBlockNum - this.curBlockNum > 0 ? this.lockBlockNum - this.curBlockNum : 0)
            },
            lockDownBlock: function () {
                if (this.lockBlockNum === 0 || this.curBlockNum === 0) {
                    return 0;
                }
                return (this.realLockBlockNum - this.curBlockNum > 0 ? this.realLockBlockNum - this.curBlockNum : 0)
            },
            curVarUserHistoryBlockHash: function () {
                return JSON.parse(this.curVarUserHistory['settlement_block_info']).blockHash;
            },
            curVarHistoryBlockHash: function () {
                return JSON.parse(this.curVarHistory['settlement_block_info']).blockHash;
            },
            curVarHistoryBlockTime: function () {
                return JSON.parse(this.curVarHistory['settlement_block_info']).blockTime * 1000;
            },
            rankT1: function () {
                switch (this.rankStatus) {
                    case -1:
                        return '未开始' + (this.rankLeft > 0 ? '还有' + formatLeftTimer(this.rankLeft) + '开始' : '');
                    case 0:
                        return '准备中...';
                    case 1:
                        return '进行中，距离结束还剩' + formatLeftTimer(this.rankLeft);
                    case 2:
                        return '结算中...';
                    case 3:
                        return '上期获奖名单';
                }
            },
            rankTime: function () {
                if (this.rankId) {
                    if (this.rankStatus == 1 || this.rankStatus == 2) {
                        return '当前排行榜  日期：' + this.rankId;
                    } else {
                        return '上期排行榜  日期：' + this.rankId;
                    }
                } else {
                    return '敬请期待';
                }
            },
            isHaveActiveAct: function () {
                if (this.activeIdList[1] || this.activeIdList[2]) {
                    return true;
                }
                return false;
            },
        },
        watch: {
            sta: function () {
                if (this.sta === 0) {
                    this.betLock = false;
                    this.setTurnDefault();
                    this.getPep();
                    // this.refreshPool();
                } else if (this.sta === 2 || this.sta === 3 || this.sta === 4) {
                    if (this.updateCrytoTid !== this.turnId) {
                        this.updateCrytoTid = this.turnId;
                        this.getPep();
                    }
                }
            },
            turnId: function () {
                if (this.isShowRankPop) {
                    this.getAwardStatus();
                }
                this.renderMyturn();
            },
            rankTimeLeft: function () {
                this.rankLeft = this.rankTimeLeft;
                this.rankTimeDown();
            },
            autotimes: function (val, old) {
                if (val > 2) {
                    this.autotimes = 2.00;
                } else if (val < 1) {
                    this.autotimes = 1.00;
                } else {
                    var array = val.split(".");
                    if ((array.length > 1 && array[1].length > 2) || array.length > 2) {
                        val = array[0] + "." + array[1].substr(0, 2);
                        this.autotimes = val;
                    }
                }
            },
            autoTap: function (val, old) {
                if (val) {
                    this.hasTapNum_auto = this.turnId;
                    this.showAutoInfo = true;
                    //mytrun[]当前下注金额
                } else {
                    this.hasauotoTap = false;
                    this.hasTapNum_auto = -1;
                    this.showAutoInfo = false;
                    this.$refs.minerswitch.checked = false
                }
            },
            isShowRankPop: function () {
            },
            rankList: function () {
                this.nrankList = this.rankList.concat();
                for (var i = 0; i < this.nrankList.length; i++) {
                    if (this.nrankList[i].rank == 0) {
                        var tmp = this.nrankList.splice(i, 1);
                        this.nrankList.push(tmp[0]);
                        return;
                    }
                }
            },
            curBlockNum: function () {
                if (this.status === 0) {
                    if (this.curBlockNum > this.lockBlockNum && this.curBlockNum <= this.realLockBlockNum) {
                        this.isShowLockCountDown = true;
                        this.isShowCountDown = false;
                    } else {
                        this.isShowLockCountDown = false;
                        this.isShowCountDown = true;
                    }
                }
            }
        },
        filters: {
        },
        methods: {
            setTurnDefault: function () {
                this.$set(this.turncostArr, 0, this.defaultTurnCostArr[0]);
                this.$set(this.turncostArr, 1, this.defaultTurnCostArr[1]);
                this.$set(this.turncostArr, 2, this.defaultTurnCostArr[2]);
                this.$set(this.turncostArr, 3, this.defaultTurnCostArr[3]);
            },
            emitSettingFun: function (data) {
                if (typeof this.autoturn['1'] !== "number" || typeof this.autoturn['2'] !== "number" || typeof this.autoturn['3'] !== "number" || typeof this.autoturn['4'] !== "number" || this.isSection(this.autoturn['1']) || this.isSection(this.autoturn['2']) || this.isSection(this.autoturn['3']) || this.isSection(this.autoturn['4']) || (this.autoturn['1'] + this.autoturn['2'] + this.autoturn['3'] + this.autoturn['4'] < 0.5)) {
                    this.popTip('自动投注设置非法,单项最低0.5，最高100，请重新设置');
                    this.autoturn = this.defaultAutoTapCnf;
                    return;
                }
                this.winAfterCancell = this.$refs.autoQuiz.checked;
                this.hasauotoTap = true;
                this.hasTapNum_auto = this.turnId;
                this.showAutoInfo = false;
            },
            isSection: function (num) {
                if ((num > this.autoTapturnMin && num < this.autoTapturnMax) || num > this.turnMax || num !== num) {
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
                        newName[k] = 100.00;
                    } else {
                        newName[k] = Math.floor(parseFloat(newName[k]) * 100) / 100;
                    }
                }
            },
            bluroftimes() {
                //autotimes
                if (this.autotimes < 1) {
                    this.autotimes = 1.00;
                } else if (this.autotimes > 2) {
                    this.autotimes = 2.00;
                } else {
                    var array = this.autotimes.split(".");
                    if ((array.length > 1 && array[1].length > 2) || array.length > 2) {
                        this.autotimes = array[0] + "." + array[1].substr(0, 2);
                    }
                }
            },
            /*自动投入执行逻辑 */
            autoBet: function () {
                var shouldhttpaction = 0;
                for (var i in this.autoturn) {
                    if (this.autoturn[i]) {
                        shouldhttpaction++
                    }
                }
                if (shouldhttpaction) {
                    //发起自动投入请求
                    console.log('发起自动投入请求');
                    var myturn = this.myturn;
                    if (myturn['1'] + myturn['2'] + myturn['3'] + myturn['4'] > 0) {
                        console.log('已投注');
                        return;
                    }
                    var self = this;
                    self.isShowLoading = true;
                    /*投入请求*/
                    var reqData = {
                        roundid: self.roundId,
                        turnid: self.turnId,
                    };
                    reqData.click1 = genFloat(self.autoturn['1']) > 100 ? 100 : genFloat(self.autoturn['1']);
                    reqData.click2 = genFloat(self.autoturn['2']) > 100 ? 100 : genFloat(self.autoturn['2']);
                    reqData.click3 = genFloat(self.autoturn['3']) > 100 ? 100 : genFloat(self.autoturn['3']);
                    reqData.click4 = genFloat(self.autoturn['4']) > 100 ? 100 : genFloat(self.autoturn['4']);
                    if (self.crypto < (reqData.click1 + reqData.click2 + reqData.click3 + reqData.click4)) {
                        self.autoTap = false;
                        self.isShowLoading = false;
                        self.popTip('余额不足');
                        return;
                    }
                    self.hasTapNum_auto = self.turnId;
                    if (self.autoBetLock) {
                        return;
                    }
                    self.autoBetLock = true;
                    self.$http.post(oInterface.gemTaps, reqData, { emulateJSON: true })
                        .then(function (ret) {
                            self.hasTapNum_auto = self.turnId;
                            self.autoBetLock = false;
                            self.isShowLoading = false;
                            self.updateGameInfo(ret);
                        }, function (err) {
                            self.autoBetLock = false;
                            self.autoBet();
                            self.hasTapNum_auto = -1;
                            self.isShowLoading = false;
                            self.popTip(lang_networknotgood);
                        });
                }
            },
            /*矿石投入*/
            gemTap: function (_typeid, isUseVoucher) {
                if (this.hasauotoTap) {
                    this.popTip('自动投入中，请先关闭自动投入功能才能执行此操作');
                    return;
                }
                var self = this;

                //如果有可以使用的代金券
                if (self.canUseVoucherCode && isUseVoucher) {
                    self.isUseVoucherPoptip = true;
                    self.isShowLoading = false;
                    return;
                }

                if (self.isLogin) {
                    var memo = self.getMemo();
                    //如果当前区块>锁定区块则取消交易
                    if (self.curBlockNum >= self.lockBlockNum) {
                        self.popTip(lang_betfail);
                        return;
                    }

                    if (memo[1] <= 0) {
                        self.popTip(lang_errquota);
                        return;
                    }

                    if (memo[1] > self.crypto - self.defaultGas) {
                        self.popTip('余额不足');
                        return;
                    }

                    for (var i = 0; i < self.turncostArr.length; i++) {
                        if ((self.turncostArr[i] + self.myturn[i + 1]) > self.turnRoundMax) {
                            self.popTip('每局单个矿石最多投入' + self.turnRoundMax);
                            return
                        }
                    }
                    if (self.betLock) {
                        self.popTip('等待上次投注完成');
                        return;
                    }
                    self.betLock = true;

                    gxc.transfer(GXC_CONFIG.gxcTo, memo[0] + ',B' + self.openBlockNum, memo[1] + ' GXC', true).then(res => {
                        // gxc.transfer(GXC_CONFIG.gxcTo, memo[0] + ',#' + self.openBlockNum, memo[1] + ' GXC', true).then(res => {
                        console.log(`transfer success`, res);

                        self.betLock = false;
                        var blocknum = res.block_num || res[0].block_num || 0;  //兼容tokeng和gscatter
                        if (blocknum > self.lockBlockNum + self.beforelockBlockNum) {
                            self.popTip(lang_betfail2);
                        } else {
                            self.popTip(lang_betsuc);
                            self.mergeTurnCost();
                        }
                        self.getPep();
                        self.setTurnDefault();
                    }).catch(error => {
                        if (error.code === 432) {
                            alert('you don\'t authorize identity!')
                        }
                        self.betLock = false;
                        console.error(error);
                    });

                } else {
                    self.popTip('请登录');
                }
            },
            mergeTurnCost: function () {
                for (var i = 0; i < this.turncostArr.length; i++) {
                    this.myturn[i + 1] += parseFloat(this.turncostArr[i]);
                    this.myturn[i + 1] = genFloat(this.myturn[i + 1]);
                }
                var data = { roundId: this.roundId, turnId: this.turnId };
                data.myturn = this.myturn;
                setCookie(this.myturnCookieKey, JSON.stringify(data));
            },
            renderMyturn: function () {
                var myturnCookie = getCookie(this.myturnCookieKey);
                var myturnData;
                try {
                    myturnData = JSON.parse(myturnCookie);
                } catch (e) {
                    myturnData = {};
                }

                if (this.roundId === myturnData.roundId && this.turnId === myturnData.turnId) {
                    this.myturn = myturnData.myturn;
                } else {
                    this.myturn = { 1: 0, 2: 0, 3: 0, 4: 0 };
                }
            },
            getMemo: function () {
                var arr = [], all = 0;
                for (var i = 0; i < 4; i++) {
                    all += parseFloat(this.turncostArr[i]);
                    arr[i] = parseFloat(this.turncostArr[i]);
                }
                all = all.toFixed(4);
                return [arr.join(','), all];
            },
            refreshPool: function () {
                var self = this;
                // islogin && window.gxcClient.getAccount(GXC_CONFIG.gxcTo).then(res => {
                //     self.pool = parseFloat(res.core_liquid_balance);
                // });

                // if(islogin) var account = await gxc.getAccount('wangguanwen5')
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
                self.$http.post(oInterface.useVoucher, reqData, { emulateJSON: true })
                    .then(function (ret) {
                        self.isShowLoading = false;
                        self.updateGameInfo(ret);
                        //如果下注成功。则取消代金券码
                        if (ret.body.r === 0)
                            self.canUseVoucherCode = '';
                    }, function (err) {
                        self.isShowLoading = false;
                        self.popTip(lang_networknotgood);
                    });
            },
            /*获得用户余额*/
            getPep: async function () {
                var self = this;
                if (self.isLogin) {
                    var account = await gxc.getAccountBalances(this.identity.name);
                    console.log(account);
                    if (account) {
                        for (var i = 0; i < account.length; i++) {
                            if (account[i].asset_id == '1.3.1') {
                                self.crypto = (account[i].amount / 100000) || 0;
                                return;
                            }
                        }
                    }
                    self.crypto = 0;
                }


                // this.$http.post(oInterface.getPep, {
                // }, { emulateJSON: true })
                //     .then(function (ret) {
                //         var data = ret.body.data;
                //         switch (ret.body.r) {
                //             case 0:
                //                 // self.crypto = data.crypto;
                //                 break;
                //             default:
                //                 console.log(ret.body.rd);
                //         }
                //     }, function (err) {
                //         console.log(err);
                //     });
            },
            gxcNodeWss: function () {
                var self = this;
                if ("WebSocket" in window) {
                    // 打开一个 web socket
                    self.initGxcNodeWss();
                } else {
                    // 浏览器不支持 WebSocket
                    this.isNoSupportWs = true;
                    this.getNewBlockId();
                }
            },
            initGxcNodeWss: function () {
                var self = this;
                var _curNodePoolIndex = curNodePoolIndex;
                ws = new WebSocket("wss://" + NodePool[_curNodePoolIndex].host);
                ws.onopen = function () {
                    ws.send('{ "method":"call", "params":[1,"database",[]], "id":3}')
                    ws.sendMsg();
                };
                ws.onmessage = function (evt) {
                    var data;
                    try {
                        data = JSON.parse(evt.data);
                    } catch (e) {
                        data = {};
                    }
                    switch (data.id) {
                        case 1:
                            self.curBlockNum = data.result.head_block_number;
                            //当前区块大于开奖区块 也就是开奖阶段
                            if (self.curBlockNum >= self.openBlockNum && (self.openBlockNum !== 0)) {
                                //如果当前没有开过奖
                                if (!self.resultDist[self.roundId + '_' + self.turnId]) {
                                    if (self.waitCut) {
                                        return;
                                    }
                                    self.waitCut = true;
                                    self.isShowWaitCut = false;
                                    self.isShowCountDown = false;
                                    self.isShowLockCountDown = false;
                                    self.isShowWaitBegin = true;
                                    ws.getblockId(self.openBlockNum);
                                }
                            }
                            break;
                        //根据blocknum 获得blockinfo
                        case 7:
                            self.getResult(data.result.block_id);
                            break;
                    }
                };
                ws.onclose = function () {
                    self.catchGxcNodeErr();
                    if (_curNodePoolIndex != curNodePoolIndex) {
                        self.initGxcNodeWss();
                    }
                };
                ws.onerror = function () {
                    self.catchGxcNodeErr();
                    if (_curNodePoolIndex != curNodePoolIndex) {
                        self.initGxcNodeWss();
                    }
                }
                ws.sendMsg = function () {
                    if (document.visibilityState == 'hidden') {
                        return;
                    }
                    clearTimeout(oTimeout.initGxcNodeWss);
                    oTimeout.initGxcNodeWss = setTimeout(ws.sendMsg, 1000);
                    ws.send('{ "jsonrpc": "2.0", "method": "get_dynamic_global_properties", "id": 1 }');
                }
                ws.getblockId = function (blocknum) {
                    if (document.visibilityState == 'hidden') {
                        return;
                    }
                    blocknum = blocknum || 1;
                    var data = {
                        id: 7,
                        method: "call",
                        params: [3, "get_block", [blocknum]]
                    }
                    ws.send(JSON.stringify(data))
                }
            },
            getNewBlockId: function () {
                var self = this;
                clearTimeout(oTimeout.getNewBlockId);
                if (document.visibilityState == 'hidden') {
                    return;
                }
                var reqStime = (new Date()).getTime();
                self.$http.post(NodePool[curNodePoolIndex].protocol + '://' + NodePool[curNodePoolIndex].host + '/rpc', { "jsonrpc": "2.0", "method": "get_dynamic_global_properties", "id": 1 }, { timeout: 1000 })
                    .then(function (res) {
                        !nodePoolConfirm && self.colReqTime(reqStime);
                        console.log(nodePoolConfirm);
                        self.curBlockNum = res.body.result.head_block_number;
                        self.curBlockId = res.body.result.head_block_id;
                        //当前区块大于开奖区块 也就是开奖阶段
                        if (self.curBlockNum >= self.openBlockNum && (self.openBlockNum !== 0)) {
                            //如果当前没有开过奖
                            if (!self.resultDist[self.roundId + '_' + self.turnId]) {
                                if (self.waitCut) {
                                    return;
                                }
                                self.waitCut = true;
                                self.getResult(self.openBlockNum);
                            }
                        }
                        oTimeout.getNewBlockId = setTimeout(self.getNewBlockId, 1000);
                    }, function (err) {
                        console.log('request newblockid err');
                        oTimeout.getNewBlockId = setTimeout(self.getNewBlockId, 1000);
                        self.catchGxcNodeErr();
                    });
            },
            colReqTime(reqStime) {
                var self = this;
                nodePoolReqTime[curNodePoolIndex] || (nodePoolReqTime[curNodePoolIndex] = []);
                if (nodePoolReqTime[curNodePoolIndex].length < 3) {
                    nodePoolReqTime[curNodePoolIndex].push((new Date()).getTime() - reqStime);
                }
                if (nodePoolReqTime[curNodePoolIndex].length >= 3) {
                    curNodePoolIndex++;
                    if (nodePoolReqTime.length >= NodePool.length) {
                        curNodePoolIndex = self.reqAvg();
                        nodePoolConfirm = true;
                    }
                }
            },
            reqAvg() {
                var resIndex = null;
                for (var i = 0, minReq = null, curReq; i < nodePoolReqTime.length; i++) {
                    curReq = 0;
                    for (var j = 0; j < nodePoolReqTime[i].length; j++) {
                        curReq += nodePoolReqTime[i][j];
                    }
                    if (!minReq || minReq > curReq) {
                        minReq = curReq;
                        resIndex = i;
                    }
                }
                nodePoolReqTime = [];
                return resIndex;
            },
            catchGxcNodeErr() {
                curNodePoolErrNum++;
                if (curNodePoolErrNum >= nodePoolErrMax) {
                    nodePoolConfirm = false;
                    curNodePoolErrNum = 0;
                    NodePool.splice(curNodePoolIndex, 1);
                    if (NodePool.length === 0) NodePool = ConfigNodePool.concat();
                    curNodePoolIndex = 0;
                }
            },
            recharge: function () {
                var value = this.$refs.paynumber.value;
                if (value > 0) {
                    //支付
                    if (!this.ischarging && (this.ischarging = true)) {
                        var self = this;
                        self.$http.post(oInterface.getPay, {
                            crypto: value

                        }, { emulateJSON: true })
                            .then(function (ret) {
                                var data = ret.body.data;
                                switch (ret.body.r) {
                                    case 0:
                                        var trade_no = data.trade_no;
                                        if (typeof BlockCity !== "undefined") {
                                            BlockCity.choosePay({
                                                tradeNo: trade_no,
                                                success: function () {
                                                    self.getPep();  //支付成功刷新GXC数量
                                                    self.popTip('充值' + value + 'GXC成功，链上处理可能会有3-6s延迟');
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
                if (document.visibilityState == 'hidden') {
                    return;
                }
                this.$http.post(oInterface.getData, {
                }, { emulateJSON: true })
                    .then(function (ret) {
                        oNum.reqErrDataRender = 0;
                        switch (ret.body.r) {
                            case 0:
                                var _topData, _godNum, _tid, _useridList = "", data = ret.body.data;
                                _tid = parseInt(data.turnid);
                                if (self.turnId !== _tid) {
                                    self.turnId = _tid;
                                    self.getHistory();
                                    self.isRe = true;
                                }
                                self.sta = parseInt(data.status);   //-1等待开始 0允许投入 1锁定等待结算 2结算完成等待后续清理工作 3准备新一局环境 4本局结束
                                // self.myturn = data.myturn || { 1: 0, 2: 0, 3: 0, 4: 0 };
                                // self.result = data.chess;
                                self.turn = data.turn || { 1: 0, 2: 0, 3: 0, 4: 0 };
                                // self.my = data.my || 0;
                                self.round = data.round;
                                self.lastround = data.lastround;
                                self.roundId = data.roundid;
                                self.startBlockNum = data.block_info.start_blockid;
                                self.realLockBlockNum = data.block_info.end_block;
                                self.lockBlockNum = data.block_info.end_block - self.beforelockBlockNum;
                                self.openBlockNum = data.block_info.settlement_block;

                                self.thisround = data.thisround;
                                self.changeStatus(self.sta);
                                if (self.isRe) {
                                    _topData = data.top || {};
                                    var userid = _topData.minerid || "";
                                    _godNum = _topData.god || 0;
                                    if (userid.length > 1) {
                                        _useridList = userid[0] + '等' + userid.length + '人';
                                    } else {
                                        _useridList = userid[0] || "";
                                    }
                                    /*根据开奖结果添加水晶样式*/
                                    if (genFloat(_godNum) > 0.1) {
                                        self.textNotice = '恭喜：<em>' + _useridList + '</em>获得本局最高奖励<em>' + genFloat(_godNum) + '' + '</em>GXC';
                                    } else {
                                        self.textNotice = lang_lsgamenotguess;
                                    }
                                }
                                switch (self.sta) {
                                    case 0:
                                        /*给出一个left最小值，保证2个情况，1：状态0的情况下不重复请求数据，2：状态2的情况下跑完全部动画才刷新到状态0*/
                                        self.isShowWaitCut = false;
                                        self.isShowWaitBegin = false;
                                        oTimeout.getData = setTimeout(self.dataRender, 1 * 1000);
                                        self.isTimeDown = true;
                                        self.initGem();
                                        //可投入状态下检查本轮是否已经投入，如未投入，执行自动投入
                                        if (self.hasauotoTap && (self.hasTapNum_auto != self.turnId)) {
                                            self.autoBet();
                                        }
                                        break;
                                    case 1:
                                        self.isTimeDown = false;
                                        if (!self.isShowWaitCut && self.showWaitCutId != self.turnId) {
                                            self.showWaitCutId = self.turnId;
                                            self.isShowWaitCut = true;
                                        }
                                        /*循环状态直到状态2*/
                                        oTimeout.getData = setTimeout(self.dataRender, 1 * 1000);
                                        break;
                                    case 2:
                                    case 3:
                                    case 4:
                                    case - 2:
                                        self.isTimeDown = false;
                                        if (self.isRe) {
                                            self.isShowWaitCut = false;
                                            self.isRe = false;
                                        }
                                        /*判断是否系统维护中*/
                                        if (self.sta === -2) {
                                            oTimeout.getData = setTimeout(function () {
                                                self.popTip('系统正在维护中');
                                                oTimeout.getData = setTimeout(self.dataRender, 5000);
                                            }, 3 * 1000);
                                        } else {
                                            oTimeout.getData = setTimeout(self.dataRender, 1 * 1000);

                                        }
                                        break;
                                    case - 1:
                                        oTimeout.getData = setTimeout(self.dataRender, 1 * 1000);
                                        break;
                                    default:
                                        self.popTip(ret.body.rd);
                                }
                                if (self.sta <= 1 || self.sta >= 3) {
                                    self.pool = data.pool || 0;
                                }
                                self.isErrorCurBlockNum();
                                break;
                            case - 501:
                            case 403: // useid失效
                            case 4403: // userid失效
                            case 132: // sessionid失效
                            case 133: // origin失效
                                if (typeof BlockCity !== "undefined" && typeof auth_url !== "undefined")
                                    window.location.href = auth_url;
                                break;
                            default:
                                self.popTip(ret.body.rd);
                                oTimeout.getData = setTimeout(self.dataRender, 5000);
                        }
                        if (typeof callback === "function") callback();
                    }, function (err) {
                        if (typeof callback === "function") callback();
                        oNum.reqErrDataRender++;
                        if (oNum.reqErrDataRender >= 3) {
                            oNum.reqErrDataRender = 0;
                            self.popTip('请求超时');
                        }
                        oTimeout.getData = setTimeout(self.dataRender, 1000);
                        self.ischarging = false;
                    });
            },
            isErrorCurBlockNum() {
                //如果当前区块号小于开始区块号 则刷新当前区块号
                if (this.curBlockNum < this.startBlockNum) {
                    ws.sendMsg();
                }
            },
            getVoucher: function () {
                var self = this;
                if (!self.lockGetVoucher) {
                    self.lockGetVoucher = true;
                    this.$http.post(oInterface.getVoucher, {
                    }, { emulateJSON: true })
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
                            self.popTip('网络不好，请稍后再试');
                            self.lockGetVoucher = false;
                        });
                }
            },
            getVoucherInfo: function () {
                var self = this;
                this.$http.post(oInterface.getVoucherInfo, {
                }, { emulateJSON: true })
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
                }, { emulateJSON: true })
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
            getIsThereNotice: function () {
                var self = this;
                self.$http.post(oInterface.getIsThereNotice, {
                }, { emulateJSON: true })
                    .then(function (ret) {
                        switch (ret.body.r) {
                            case 0:
                                self.isShowNoticeRedDot = true;
                                break;
                            default:
                        }
                    });
            },
            getShareCode: function () {
                var self = this;
                if (this.shareCode) {
                    return;
                }
                self.$http.post(oInterface.getShareCode, {
                }, { emulateJSON: true })
                    .then(function (ret) {
                        switch (ret.body.r) {
                            case 0:
                                self.shareCode = ret.body.data.code;
                                break;
                            default:
                        }
                    });
            },
            setReadNotice: function () {
                var self = this;
                self.$http.post(oInterface.setReadNotice, {
                }, { emulateJSON: true }).then(function () {
                    self.isShowNoticeRedDot = false;
                });
            },
            updateGameInfo: function (ret) {
                var data = ret.body.data;
                var self = this;
                switch (ret.body.r) {
                    case 0:
                        self.turn = data.turn;
                        // self.crypto = data.crypto;
                        self.myturn = data.myturn;
                        if (self.hasauotoTap) {
                            /*执行成功后更新autoturn */
                            var a1 = genFloat(data.myturn['1'] * self.autotimes);
                            var a2 = genFloat(data.myturn['2'] * self.autotimes);
                            var a3 = genFloat(data.myturn['3'] * self.autotimes);
                            var a4 = genFloat(data.myturn['4'] * self.autotimes);
                            self.$set(self.autoturn, '1', a1 > 100 ? 100 : a1);
                            self.$set(self.autoturn, '2', a2 > 100 ? 100 : a2);
                            self.$set(self.autoturn, '3', a3 > 100 ? 100 : a3);
                            self.$set(self.autoturn, '4', a4 > 100 ? 100 : a4);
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
                        if (self.hasauotoTap && (self.hasTapNum_auto != self.turnId)) {//余额不足自动关闭自动投入
                            self.autoTap = false;
                            self.popTip('余额不足自动关闭自动投入');
                        }
                        self.isShowRecharge = true;
                        break;
                    default:
                        if (self.hasauotoTap && (self.hasTapNum_auto != self.turnId)) {
                            self.autoTap = false;
                        }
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
            getAwardStatus: function () {
                var self = this;
                self.$http.post(oInterface.getAwardStatus, {
                }, { emulateJSON: true })
                    .then(function (ret) {
                        var data = ret.body.data;
                        switch (ret.body.r) {
                            case 0:
                                self.rankStatus = data.status;
                                self.rankMy = data.my;
                                if (self.rankStatus === 1 || self.rankStatus === 2) {
                                    self.$set(self.activeIdList, 1, true);
                                    self.getAward();
                                } else {
                                    if (self.activeIdList[1]) self.$set(self.activeIdList, 1, null);
                                    self.getAwardList();
                                }
                                self.rankId = data.id;
                                self.rankTimeLeft = data.left;
                                break;
                            default:
                        }
                    },
                        function (err) {
                        });
            },
            getAward: function () {
                var self = this;
                self.$http.post(oInterface.getAward, {
                }, { emulateJSON: true })
                    .then(function (ret) {
                        var data = ret.body.data;
                        switch (ret.body.r) {
                            case 0:
                                self.rankMy = data.my;
                                self.rankList = data.top;
                                self.rankTimeLeft = data.left;
                                self.rankId = data.id;
                                self.rankStatus = data.status;
                                break;
                            default:
                        }
                    },
                        function (err) {
                        });
            },
            getAwardList: function () {
                var self = this;
                self.$http.post(oInterface.getAwardList, {
                }, { emulateJSON: true })
                    .then(function (ret) {
                        var data = ret.body.data;
                        switch (ret.body.r) {
                            case 0:
                                self.rankMy = data.my;
                                self.rankList = data.top;
                                self.rankTimeLeft = data.left;
                                self.rankId = data.id;
                                self.rankStatus = data.status;
                                break;
                            default:
                        }
                    },
                        function (err) {
                        });
            },
            getNotice: function () {
                var self = this;
                self.$http.post(oInterface.getNotice, {
                }, { emulateJSON: true })
                    .then(function (ret) {
                        var data = ret.body.data;
                        console.log(data)
                        switch (ret.body.r) {
                            case 0:
                                self.noticeList = data.list;
                                self.noticeNotice = data.notice;
                                self.noticeTime = data.time;
                                self.noticeTitle = data.title;
                                break;
                            default:
                        }
                    },
                        function (err) {
                        });
            },
            getWeekWorking: function () {
                var self = this;
                self.$http.post(oInterface.getWeekWorking, {
                }, { emulateJSON: true })
                    .then(function (ret) {
                        self.weekStatus = ret.body.r;
                        if (self.weekStatus !== 0) {
                            self.getWeekAwardList();
                            if (self.activeIdList[2]) self.$set(self.activeIdList, 2, null);
                        } else {
                            self.$set(self.activeIdList, 2, true);
                        }
                    },
                        function (err) {
                        });
            },
            getWeekList: function (page) {
                var self = this;
                self.$http.post(oInterface.getWeekList, {
                    page: (page - 1),
                    size: self.pagedisplay,
                }, { emulateJSON: true })
                    .then(function (ret) {
                        var data = ret.body.data;
                        switch (ret.body.r) {
                            case 0:
                                self.weekList = data.list || [];
                                // self.pagetotal = parseInt(data.count);
                                break;
                            default:
                        }
                    },
                        function (err) {
                        });
            },
            getWeekAwardList: function () {
                var self = this;
                self.$http.post(oInterface.getWeekAwardList, {
                }, { emulateJSON: true })
                    .then(function (ret) {
                        var data = ret.body.data;
                        switch (ret.body.r) {
                            case 0:
                                self.weekAwardTime = data.date;
                                self.weekAwardList = data.list || [];
                                self.weekAwardBlockInfo = data.block_info;
                                if (data.block_info) {
                                    self.weekHaveAward = true;
                                }
                                break;
                            default:
                        }
                    },
                        function (err) {
                        });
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
            /*倒计时*/
            rankTimeDown: function () {
                clearTimeout(oTimeout.ranktimeDown);
                if (this.rankLeft <= 0)
                    return false;
                this.rankLeft--;
                oTimeout.ranktimeDown = setTimeout(this.rankTimeDown, 1000);
            },
            /*改变状态*/
            changeStatus: function (sta) {
                switch (sta) {
                    case 0:
                        // this.getPep();
                        this.isShowGetGemPop = false;
                        this.isShowNGetGemPop = false;
                        if (this.curBlockNum > this.lockBlockNum && this.curBlockNum <= this.realLockBlockNum) {
                            this.isShowLockCountDown = true;
                            this.isShowCountDown = false;
                        } else {
                            this.isShowCountDown = true;
                            this.isShowLockCountDown = false;
                        }
                        break;
                    case 1:
                        this.isShowCountDown = false;
                        this.isShowLockCountDown = false;
                        break;
                    case 2:
                        this.isShowCountDown = false;
                        this.isShowLockCountDown = false;
                        break;
                }
            },
            /*初始化矿石位置及样式*/
            initGem: function () { },
            /*大奖跑马灯效果*/
            info: function () { },
            /*结果页弹层*/
            gem: function () {
                this.isShowNGetGemPop = false;
                this.isShowGetGemPop = false;

                if (genFloat(this.my) < 0.01) {
                    if (this.myturn[1] > 0.01 || this.myturn[2] > 0.01 || this.myturn[3] > 0.01 || this.myturn[4] > 0.01) {
                        this.textTipResult = lang_msgntip;
                    } else {
                        this.textTipResult = lang_notpart;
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
                this.typeId = typeId;
            },
            setTurnDouble: function () {
                this.$set(this.turncostArr, this.typeId - 1, this.turncostArr[this.typeId - 1] * 2);
                if (this.turncostArr[this.typeId - 1] > this.turnMax)
                    this.turncostArr[this.typeId - 1] = this.turnMax;
                this.$set(this.turncostArr, this.typeId - 1, genFloat(this.turncostArr[this.typeId - 1]).toFixed(2));
            },
            setTurnAdd: function () {
                this.$set(this.turncostArr, this.typeId - 1, genFloat(this.turncostArr[this.typeId - 1]) + this.changecost);
                if (this.turncostArr[this.typeId - 1] > this.turnMax)
                    this.turncostArr[this.typeId - 1] = this.turnMax;
                this.$set(this.turncostArr, this.typeId - 1, genFloat(this.turncostArr[this.typeId - 1]).toFixed(2));
            },
            setTurnReduce: function () {
                this.$set(this.turncostArr, this.typeId - 1, this.turncostArr[this.typeId - 1] - this.changecost);
                if (this.turncostArr[this.typeId - 1] < this.turnMin)
                    this.turncostArr[this.typeId - 1] = this.turnMin;
                this.$set(this.turncostArr, this.typeId - 1, genFloat(this.turncostArr[this.typeId - 1]).toFixed(2));
            },
            setTurnMax: function () {
                this.$set(this.turncostArr, this.typeId - 1, this.turncostArr[this.typeId - 1] = genFloat(this.turnMax));
                if (this.turncostArr[this.typeId - 1] > this.crypto)
                    this.turncostArr[this.typeId - 1] = this.crypto - this.defaultGas;
                this.$set(this.turncostArr, this.typeId - 1, genFloat(this.turncostArr[this.typeId - 1]).toFixed(2));
            },
            setTurnHalve: function () {
                this.$set(this.turncostArr, this.typeId - 1, this.turncostArr[this.typeId - 1] / 2);
                if (this.turncostArr[this.typeId - 1] < this.turnMin)
                    this.turncostArr[this.typeId - 1] = this.turnMin;
                this.$set(this.turncostArr, this.typeId - 1, genFloat(this.turncostArr[this.typeId - 1]).toFixed(2));
            },
            setTurnReset: function () {
                this.$set(this.turncostArr, this.typeId - 1, 0);
            },
            //充值
            showPaypop: function () {
                this.autoTap = false;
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
                    if (!self.shareCode) {
                        self.popTip('您的专属邀请码生成中，请稍后再试');
                        return;
                    }
                    self.popTip(lang_repsuc);
                    self.isShowSharePop = false;
                });
            },
            //初始化剪切板
            initClipboard2: function () {
                var self = this;
                var clipboard = new ClipboardJS('#btn_copyshare2');
                clipboard.on('success', function (e) {
                    if (!self.shareCode) {
                        self.popTip('您的专属邀请码生成中，请稍后再试');
                        return;
                    }
                    self.popTip(lang_repsuc);
                    self.isShowSharePop = false;
                });
            },
            initHashClipboard: function () {
                var self = this;
                var clipboard = new ClipboardJS('#btn_copyhash');
                clipboard.on('success', function (e) {
                    self.popTip(lang_repsuc);
                });
            },
            //初始化矿工动画
            initAnimate: function () {
                var imgArr = [];
                for (var i = 0, imgLen = 13; i < imgLen; i++) {
                    imgArr.push('/img/jewel/gemquiz/animate/' + i + '.png');
                }

                loadImage(imgArr, function (newimgArr) {
                    animation(document.getElementById('canvas'), newimgArr);
                    // animation(document.getElementById('i-kuanggong'), newimgArr);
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
                this.getShareCode();
            },
            hideSharePop: function () {
                this.isShowSharePop = false;
            },
            hideCouponPop: function () {
                this.isShowCouponPop = false;
            },
            hideUseVoucherPoptip: function () {
                this.isUseVoucherPoptip = false;
                this.gemTap(this.typeId, false);
            },
            useAutominer: function () {
                //                let allval = this.autoturn['1'] + this.autoturn['2'] + this.autoturn['3'] + this.autoturn['4']
                //                if (this.$refs.minerswitch.checked && (this.crypto < allval)) {
                //                    this.$refs.minerswitch.checked = false;
                //                    this.autoTap = false;
                //                    this.popTip('余额不足以支持下次自动投入，请先去充值后再来');
                //                    return;
                //                }
                this.autoTap = this.$refs.minerswitch.checked;
            },
            closeAutominer: function () {
                this.$refs.minerswitch.checked = false;
                this.autoTap = false;
            },
            showContact: function () {
                this.popTip('客服微信号：Lucky_miners001');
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
            clickHistory: function () {
                if (this.isShowUserHistory) {
                    this.getHistory();
                }
                this.isShowHistory = true;
                this.isShowUserHistory = false;
            },
            clickUserHistory: function () {
                if (this.isShowHistory) {
                    this.getUserHistory();
                }
                this.isShowHistory = false;
                this.isShowUserHistory = true;
            },
            varUserHistory: function (data) {
                this.isShowValidatePop = true;
                this.curVarUserHistory = data;
                this.$refs.copyhash.setAttribute('data-clipboard-text', this.curVarUserHistoryBlockHash);
            },
            varHistory: function (data) {
                this.isShowHValidatePop = true;
                this.curVarHistory = data;
                this.$refs.hcopyhash.setAttribute('data-clipboard-text', this.curVarHistoryBlockHash);
            },
            changeSound: function () {
                this.isOpenSound = !this.isOpenSound;
                if (this.isOpenSound) {
                    setCookie('isOpenSound', true);
                    this.$refs.music.play();
                } else {
                    setCookie('isOpenSound', false);
                    this.$refs.music.pause();
                }
            },
            changelang: function () {
                if (lang == 'en') {
                    location.href = '/luckygxcminer/gxc/index?lang=zh-CN';
                } else {
                    location.href = '/luckygxcminer/gxc/index?lang=en';
                }
            },
            filterRankIndex: function (index) {
                if (index < 3) {
                    return '<i class="i-quiz-rank i-quiz-rank-' + (index + 1) + '"></i>';
                }
                return (index + 1)
            },
            showRankPop: function () {
                this.isShowRankPop = true;
                this.getAwardStatus();
            },
            showNoticePop: function () {
                this.isShowNoticePop = true;
                this.setReadNotice();
                this.getNotice();
            },
            initRequestAni: function () {
                if (!window.requestAnimationFrame) {
                    var lastTime = 0;
                    window.requestAnimationFrame = function (callback) {
                        var currTime = new Date().getTime();
                        var timeToCall = Math.max(0, 16.7 - (currTime - lastTime));
                        var id = window.setTimeout(function () {
                            callback(currTime + timeToCall);
                        }, timeToCall);
                        lastTime = currTime + timeToCall;
                        return id;
                    }
                }
                if (!window.cancelAnimationFrame) {
                    window.cancelAnimationFrame = function (id) {
                        clearTimeout(id);
                    };
                }
            },
            showActPop: function () {
                this.isShowActPop = true;
                this.getWeekWorking();
                this.getWeekList(this.pagecurrent);
            },
            crc16: function (val) {
                var crc_table = [
                    0x0, 0x1021, 0x2042, 0x3063, 0x4084, 0x50a5, 0x60c6, 0x70e7,
                    0x8108, 0x9129, 0xa14a, 0xb16b, 0xc18c, 0xd1ad, 0xe1ce, 0xf1ef,
                    0x1231, 0x210, 0x3273, 0x2252, 0x52b5, 0x4294, 0x72f7, 0x62d6,
                    0x9339, 0x8318, 0xb37b, 0xa35a, 0xd3bd, 0xc39c, 0xf3ff, 0xe3de,
                    0x2462, 0x3443, 0x420, 0x1401, 0x64e6, 0x74c7, 0x44a4, 0x5485,
                    0xa56a, 0xb54b, 0x8528, 0x9509, 0xe5ee, 0xf5cf, 0xc5ac, 0xd58d,
                    0x3653, 0x2672, 0x1611, 0x630, 0x76d7, 0x66f6, 0x5695, 0x46b4,
                    0xb75b, 0xa77a, 0x9719, 0x8738, 0xf7df, 0xe7fe, 0xd79d, 0xc7bc,
                    0x48c4, 0x58e5, 0x6886, 0x78a7, 0x840, 0x1861, 0x2802, 0x3823,
                    0xc9cc, 0xd9ed, 0xe98e, 0xf9af, 0x8948, 0x9969, 0xa90a, 0xb92b,
                    0x5af5, 0x4ad4, 0x7ab7, 0x6a96, 0x1a71, 0xa50, 0x3a33, 0x2a12,
                    0xdbfd, 0xcbdc, 0xfbbf, 0xeb9e, 0x9b79, 0x8b58, 0xbb3b, 0xab1a,
                    0x6ca6, 0x7c87, 0x4ce4, 0x5cc5, 0x2c22, 0x3c03, 0xc60, 0x1c41,
                    0xedae, 0xfd8f, 0xcdec, 0xddcd, 0xad2a, 0xbd0b, 0x8d68, 0x9d49,
                    0x7e97, 0x6eb6, 0x5ed5, 0x4ef4, 0x3e13, 0x2e32, 0x1e51, 0xe70,
                    0xff9f, 0xefbe, 0xdfdd, 0xcffc, 0xbf1b, 0xaf3a, 0x9f59, 0x8f78,
                    0x9188, 0x81a9, 0xb1ca, 0xa1eb, 0xd10c, 0xc12d, 0xf14e, 0xe16f,
                    0x1080, 0xa1, 0x30c2, 0x20e3, 0x5004, 0x4025, 0x7046, 0x6067,
                    0x83b9, 0x9398, 0xa3fb, 0xb3da, 0xc33d, 0xd31c, 0xe37f, 0xf35e,
                    0x2b1, 0x1290, 0x22f3, 0x32d2, 0x4235, 0x5214, 0x6277, 0x7256,
                    0xb5ea, 0xa5cb, 0x95a8, 0x8589, 0xf56e, 0xe54f, 0xd52c, 0xc50d,
                    0x34e2, 0x24c3, 0x14a0, 0x481, 0x7466, 0x6447, 0x5424, 0x4405,
                    0xa7db, 0xb7fa, 0x8799, 0x97b8, 0xe75f, 0xf77e, 0xc71d, 0xd73c,
                    0x26d3, 0x36f2, 0x691, 0x16b0, 0x6657, 0x7676, 0x4615, 0x5634,
                    0xd94c, 0xc96d, 0xf90e, 0xe92f, 0x99c8, 0x89e9, 0xb98a, 0xa9ab,
                    0x5844, 0x4865, 0x7806, 0x6827, 0x18c0, 0x8e1, 0x3882, 0x28a3,
                    0xcb7d, 0xdb5c, 0xeb3f, 0xfb1e, 0x8bf9, 0x9bd8, 0xabbb, 0xbb9a,
                    0x4a75, 0x5a54, 0x6a37, 0x7a16, 0xaf1, 0x1ad0, 0x2ab3, 0x3a92,
                    0xfd2e, 0xed0f, 0xdd6c, 0xcd4d, 0xbdaa, 0xad8b, 0x9de8, 0x8dc9,
                    0x7c26, 0x6c07, 0x5c64, 0x4c45, 0x3ca2, 0x2c83, 0x1ce0, 0xcc1,
                    0xef1f, 0xff3e, 0xcf5d, 0xdf7c, 0xaf9b, 0xbfba, 0x8fd9, 0x9ff8,
                    0x6e17, 0x7e36, 0x4e55, 0x5e74, 0x2e93, 0x3eb2, 0xed1, 0x1ef0];
                var crc = 0x0000;
                for (var i = 0; i < val.length; i++) {
                    crc = crc_table[((crc >> 8) ^ val[i].charCodeAt())] ^ ((crc << 8) & 0x00FFFF);
                }
                return crc;
            },
            getResult(blockId) {
                var self = this;
                self.$http.post(oInterface.getResultByHash, {
                    hash: blockId
                }, { emulateJSON: true })
                    .then(function (ret) {
                        var data = ret.body.data;
                        switch (ret.body.r) {
                            case 0:
                                self.setResult(data.result);
                                break;
                            default:
                        }
                        self.waitCut = false;
                    },
                        function (err) {
                            self.waitCut = false;
                        }
                    );
            },
            setResult(result) {
                this.resultDist[this.roundId + '_' + this.turnId] = result;
                this.result = result;
                this.my = this.getMy();
                this.gem();
            },
            getMy() {
                return (this.myturn[this.result] * this.timesConfig[this.result]) || 0;
            },
            logingScatter() {
                var self = this;

                if (!GScatterJS.gscatter.isExtension) {
                    var flag = confirm('您还未安装gscatter插件，立即前往下载gscatter');
                    if (flag) {
                        window.open('https://gxchain.github.io/GScatter/arch/guide/');
                    }
                } else {
                    GScatterJS.gscatter.connect('app').then(async connected => {
                        if (!connected) return false;
                        let account;
                        gscatter = GScatterJS.gscatter;
                        gxc = gscatter.gxc(network);
                        try {
                            await gscatter.suggestNetwork(network);
                        } catch (err) {
                            console.error(err)
                            return;
                        }
                        try {
                            await gscatter.getIdentity({ accounts: [network] })
                        } catch (err) {
                            console.error(err)
                            return;
                        }
                        account = gscatter.identity.accounts.find(x => x.blockchain === 'gxc');
                        self.identity = account;
                        var accountobj = await gxc.getAccount(self.identity.name);
                        var accountid = accountobj.id;
                        document.cookie = "account=" + accountid;
                        self.isLogin = true;
                        self.getPep();
                    });
                }
            },
            ShowOwnList() {
                if (!this.isLogin) {
                    this.logingScatter();
                    return;
                }
                //this.isShowOwnList=!this.isShowOwnList;
            },
        }
    });

    (function initHtml() {
        var zoomH = window.innerHeight * 0.8 / 1334,
            zoomW = window.innerWidth / 750;

        for (var i = 0, a = document.getElementsByTagName('a'), aLen = a.length; i < aLen; i++) {
            a[i].addEventListener('touchstart', function () { }, false);
        }

        document.addEventListener('visibilitychange', function () { //浏览器切换事件
            if (document.visibilityState != 'hidden') { //状态判断
                mainCon.showLoading();
                if (mainCon.isNoSupportWs) {
                    mainCon.getNewBlockId();
                } else {
                    mainCon.initGxcNodeWss();
                }
                mainCon.dataRender(mainCon.completeLoading);
            }
        });





        mainCon.logingScatter();





    })();

    function genFloat(number) {
        return Math.floor(parseFloat(number) * 100) / 100;
    }

    function animation(ele, imgArr) {
        var index = 0;
        var imgsLen = imgArr.length;
        var fps = 30;
        var now;
        var then = Date.now();
        var interval = 1000 / fps;
        var delta;
        var canvas = document.getElementById('canvas');
        var ctx = canvas.getContext("2d");
        (function run() {
            window.requestAnimationFrame(run);

            now = Date.now();
            delta = now - then;
            if (delta > interval) {
                then = now - (delta % interval);
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(imgArr[index], 0, 0);
                // ele.style.backgroundImage = 'url(' + imgArr[index].src + ')';
                index++;
                if (index >= imgsLen) {
                    index = 0;
                }
            }
        })();
    }

    function getCookie(name) {
        var _start, _end;
        if (document.cookie.length > 0) {
            _start = document.cookie.indexOf(name + "=");
            if (_start != -1) {
                _start = _start + name.length + 1;
                _end = document.cookie.indexOf(";", _start);
                if (_end == -1) {
                    _end = document.cookie.length;
                }
                return unescape(document.cookie.substring(_start, _end));
            }
        }
        return "";
    }

    function setCookie(name, value, daysToLive) {
        var _cookie = name + "=" + encodeURIComponent(value);
        var _nowDate = new Date();
        if (typeof daysToLive === "number") {
            _cookie += ";max-age=" + (daysToLive * 60 * 60 * 24);
        } else {
            _nowDate.setHours(23);
            _nowDate.setMinutes(59);
            _nowDate.setSeconds(59);
            _cookie += ";expires=" + _nowDate.toUTCString();
        }
        document.cookie = _cookie;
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
    function formatLeftTimer(left) {
        var days = parseInt(left / 60 / 60 / 24, 10);
        var hours = parseInt(left / 60 / 60 % 24, 10);
        var minutes = parseInt(left / 60 % 60, 10);
        var seconds = parseInt(left % 60, 10);
        var res = '';
        res += (days > 0 ? days + "天" : '');
        res += (hours > 0 ? hours + "小时" : '');
        res += (minutes > 0 ? minutes + "分" : '');
        res += seconds + "秒";
        return res;
    }
})(window);

