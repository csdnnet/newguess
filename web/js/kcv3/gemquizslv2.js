(function (window, undefined) {
    'use strict';
    window.onload = function () {
        /*配置信息*/
        var ua = navigator.userAgent.toLowerCase(),
            gamename = 'mineraward',
            ischarging = false;

        document.addEventListener('visibilitychange', function () { //浏览器切换事件
            if (document.visibilityState != 'hidden') { //状态判断
                mainCon.showLoading();
                mainCon.dataRender(mainCon.completeLoading);
            }
        });

        var oInterface = {
            reset: "/" + gamename + "/jewel/reset?debug=1" , //重置下注接口
            gemTap: "/" + gamename + "/jewel/click?debug=1", //下注接口
            getData: "/" + gamename + "/jewel/info?debug=1", //获得各种信息接口
            getPep: "/" + gamename + "/jewel/crypto?debug=1", //单独获取用户资产
            getPay: "/" + gamename + "/jewel/pay?debug=1", //充值
            getWithdraw: "/" + gamename + "/jewel/withdraw?debug=1", //提现
            getUserinfo: "/" + gamename + "/jewel/get-userinfo?debug=1", //获取用户信息
        };

        var oTimeout = {
            getData: null,
            timeDown: null,
        };

        var mainCon = new Vue({
            el: '#guess',
            data: {
                roundId: 0,
                turnId: 0,
                round: 0,
                sumGem: null,
                iTot: null,
                isGemHint: false,
                lsround: false,
                isRe: false,
                isTimeDown: false,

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
                isShowLoadingDiv: false,

                gamename: '',
                sta: null,
                timeLft: null,
                typeId: 1,
                supmul: 40,
                turncost: 1,
                turnDefault: 1,
                turnMax: 100,
                turnMin: 0.5,
                countDownSecond: 0,

                textTipResult: '',
                textPoptip: '',
                textNotice: '开出钻石可获得高额50倍收益哦！',
                textErrtip: '',
                textMaxGemtip: '',

                result: 1,
                crypto: 0,
                my: 0,
                pool: 0,

                lastred: 0,
                lastgreen: 0,
                lastblue: 0,
                lastpurple: 0,

                lastround: { 1: 0, 2: 0, 3: 0, 4: 0 },
                thisround: { 1: 0, 2: 0, 3: 0, 4: 0 },
                turn: { 1: 0, 2: 0, 3: 0, 4: 0 },
                myturn: { 1: 0, 2: 0, 3: 0, 4: 0 },

                jewelcnf: {
                    1: 'i-jewel-red',
                    2: 'i-jewel-green',
                    3: 'i-jewel-blue',
                    4: 'i-jewel-purple',
                },
            },
            created: function () {
                this.initAnimate();
                this.getPep();
                this.initClipboard();
                this.dataRender();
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
            },
            methods: {
                /*矿石投注*/
                gemTap: function (_typeid) {
                    var self = this;
                    this.isShowLoading = true;
                    /*投注请求*/
                    this.$http.post(oInterface.gemTap, {
                        clickid: _typeid,
                        roundid: self.roundId,
                        turnid: self.turnId,
                        crypto: self.turncost,
                    }, { emulateJSON: true })
                        .then(function (ret) {
                            var data = ret.body.data;
                            self.turn = data.turn;
                            self.crypto = data.crypto;
                            self.myturn = data.myturn;
                            self.isShowLoading = false;
                            switch (ret.body.r) {
                                case 0:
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
                                /*投注次数达到上限*/
                                case - 1:
                                    self.textMaxGemtip = ret.body.rd;
                                    self.isShowMaxGemPop = true;
                                    setTimeout(function () {
                                        self.isShowMaxGemPop = false;
                                    }, 600);
                                    break;
                                /*余额不足*/
                                case - 2:
                                    self.isShowRecharge = true;
                                    break;
                                default:
                                    self.popTip(ret.body.rd);
                            }
                        }, function (err) {
                            self.isShowLoading = false;
                            self.popTip('网络不好，请稍后再试');
                        });
                },
                /*获得用户水晶数量*/
                getPep: function () {
                    var self = this;
                    this.$http.post(oInterface.getPep, {
                    }, { emulateJSON: true })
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
                        if (!ischarging && (ischarging = true)) {
                            var self = this;
                            this.$http.post(oInterface.getPay, {
                                crypto: value
                            }, { emulateJSON: true })
                                .then(function (ret) {
                                    var data = ret.body.data;
                                    switch (ret.body.r) {
                                        case 0:
                                            var trade_no = data.trade_no;
                                            BlockCity && BlockCity.choosePay({
                                                tradeNo: trade_no,
                                                success: function () {
                                                    self.getPep();//支付成功刷新gxc数量
                                                    self.popTip('充值' + value + 'GXC成功，链上处理可能会有3s延迟');
                                                    self.isShowRechargePop = false;
                                                    ischarging = false;
                                                },
                                                fail: function (error) {
                                                    self.popTip('支付失败：' + JSON.stringify(error));
                                                    ischarging = false;
                                                },
                                                cancel: function () {
                                                    console.log('取消支付');
                                                    ischarging = false;
                                                }
                                            })
                                            break;
                                        default:
                                            self.popTip(ret.body.rd);
                                    }
                                }, function (err) {
                                    self.popTip('支付失败：' + JSON.stringify(err));
                                    ischarging = false;
                                });
                        }
                    }
                },
                // 喂食 left
                btnFoodLeft: function () {
                    this.feedAction(0);
                },
                /*页面加载时数据渲染*/
                dataRender: function (callback) {
                    var self = this;
                    clearTimeout(oTimeout.getData);

                    var self = this;
                    this.$http.post(oInterface.getData, {
                    }, { emulateJSON: true })
                        .then(function (ret) {
                            switch (ret.body.r) {
                                case 0:
                                    var _topData, _godNum, _useridLen, _rid, _tid, _dLeft,
                                        _useridList = "", data = ret.body.data;
                                    this.sta = parseInt(data.status);
                                    _rid = parseInt(data.roundid);
                                    _tid = parseInt(data.turnid);
                                    self.myturn = data.myturn;
                                    self.result = data.chess;
                                    self.turn = data.turn;
                                    self.my = data.my;
                                    self.round = data.round;
                                    /*如果轮数改变了那么更新上一轮总的数据*/
                                    if (self.roundId !== _rid) {
                                        self.lastround = data.lastround;
                                        self.roundId = _rid;
                                    }
                                    if (self.turnId !== _tid) {
                                        self.turnId = _tid;
                                        self.isRe = true;
                                        self.thisround = data.thisround;
                                    }
                                    self.changeStatus(this.sta);
                                    switch (this.sta) {
                                        case 0:
                                            /*给出一个left最小值，保证2个情况，1：状态0的情况下不重复请求数据，2：状态2的情况下跑完全部动画才刷新到状态0*/
                                            _dLeft = parseInt(data.left);
                                            self.isShowWaitCut = false;
                                            oTimeout.getData = setTimeout(self.dataRender, 3 * 1000);
                                            /*判断防止二次更新数据*/
                                            if (self.isRe) {
                                                self.timeLft = _dLeft;
                                            }
                                            self.isTimeDown = true;
                                            this.timeDown(_dLeft);
                                            this.initGem();
                                            break;
                                        case 1:
                                            self.isTimeDown = false;
                                            self.isShowWaitCut = true;
                                            /*循环状态直到状态2*/
                                            oTimeout.getData = setTimeout(self.dataRender, 3000);
                                            break;
                                        case 2:
                                        case - 2:
                                            _dLeft = data.left >= 5 ? parseInt(data.left) : 5;
                                            self.isTimeDown = false;
                                            if (self.isRe) {
                                                _topData = data.top || {};
                                                var userid = _topData.minerid || "";
                                                _useridLen = userid.length;
                                                _godNum = _topData.god || 0;
                                                if (_useridLen > 1) {
                                                    _useridList = userid[0] + '等' + _useridLen + '人';
                                                } else {
                                                    _useridList = userid[0] || "";
                                                }
                                                self.isShowWaitCut = false;
                                                /*根据开奖结果添加水晶样式*/
                                                setTimeout(function () {
                                                    self.gem(self.turnId, self.myturn);
                                                    if (parseFloat(_godNum) > 0.01) {
                                                        self.textNotice = '恭喜：<em>' + _useridList + '</em>获得本局最高奖励<em>' + parseFloat(_godNum) + '' + '</em>GXC';
                                                    } else {
                                                        self.textNotice = '上局无人猜中';
                                                    }
                                                }, 1800);
                                                self.isRe = false;
                                            }
                                            /*判断是否系统维护中*/
                                            if (this.sta === -2) {
                                                oTimeout.getData = setTimeout(function () {
                                                    self.popTip('系统正在维护中');
                                                    oTimeout.getData = setTimeout(self.dataRender, 5000);
                                                }, _dLeft * 1000);
                                            } else {
                                                oTimeout.getData = setTimeout(self.dataRender, _dLeft * 1000);
                                            }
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
                            self.popTip('支付失败：' + JSON.stringify(err));
                            ischarging = false;
                        })
                },
                /*渲染矿石界面*/
                /*                currentRoundGem: function (round) {
                                    for (var i = round.length, _dom = "<li><i class='i-jewel i-jewel-question'></i></li>"; i >= 0; i--) {
                                        switch (round[i]) {
                                            case "1":
                                                _dom += '<li><i class="i-jewel i-jewel-red"></i></li>';
                                                break;
                                            case "2":
                                                _dom += '<li><i class="i-jewel i-jewel-green"></i></li>';
                                                break;
                                            case "3":
                                                _dom += '<li><i class="i-jewel i-jewel-blue"></i></li>';
                                                break;
                                            case "4":
                                                _dom += '<li><i class="i-jewel i-jewel-purple"></i></li>';
                                                break;
                                        }
                                    }
                                    $('ul.gamelist').html(_dom);
                                },*/
                /*倒计时*/
                timeDown: function (time) {
                    clearTimeout(oTimeout.timeDown);
                    if (this.timeLft - time < 1) {
                        time = this.timeLft;
                    }
                    this.countDownSecond = time;
                    if (time <= 0) {
                        return false;
                    }
                    time--;
                    this.timeLft = time;
                    oTimeout.timeDown = setTimeout(this.timeDown, 1000, time);
                },
                /*时间格式转换*/
                timeFormet: function (time) {
                    var hou, min, sec, _time;
                    _time = parseInt(time);
                    hou = Math.floor(_time / 3600);
                    min = Math.floor(_time / 60) - hou * 60;
                    sec = _time - hou * 3600 - min * 60;
                    _time = ((hou > 9) ? hou : ('0' + hou)) + ':' + ((min > 9) ? min : ('0' + min)) + ':' + ((sec > 9) ? sec : ('0' + sec));
                    return _time;
                },
                /*改变状态*/
                changeStatus: function (sta) {
                    switch (sta) {
                        case 0:
                            this.getPep();
                            this.isShowGetGemPop = false;
                            this.isShowNGetGemPop = false;
                            this.isShowCountDown = true;
                            break;
                        case 1:
                            this.isShowGetGemPop = false;
                            this.isShowNGetGemPop = false;
                        case 2:
                            this.isShowCountDown = false;
                            break;
                    }
                },
                /*初始化矿石位置及样式*/
                initGem: function () { },
                /*大奖跑马灯效果*/
                info: function (time) { },
                /*矿石飞入动画效果*/
                gem: function (turnId, myturn) {
                    var _line, _row, end = 0;
                    if (this.my === 0) {
                        if (myturn[1] !== 0 || myturn[2] !== 0 || myturn[3] !== 0 || myturn[4] !== 0) {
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
                hidePoptop: function () {
                    this.isShowPoptip = false;
                },
                chooseGems: function (typeId) {
                    this.typeId = typeId;
                },
                setTurnDouble: function () {
                    this.turncost = this.turncost * 2;
                    if (this.turncost > this.turnMax) this.turncost = this.turnMax;
                    this.turncost = parseFloat(this.turncost).toFixed(2)
                },
                setTurnAdd: function () {
                    this.turncost = parseFloat(this.turncost) + 1;
                    if (this.turncost > this.turnMax) this.turncost = this.turnMax;
                    this.turncost = parseFloat(this.turncost).toFixed(2)
                },
                setTurnReduce: function () {
                    this.turncost = this.turncost - 1;
                    if (this.turncost < this.turnMin) this.turncost = this.turnMin;
                    this.turncost = parseFloat(this.turncost).toFixed(2)
                },
                setTurnMax: function () {
                    this.turncost = parseFloat(this.turnMax);
                    if (this.turncost > this.crypto) this.turncost = this.crypto;
                    this.turncost = parseFloat(this.turncost).toFixed(2)
                },
                setTurnHalve: function () {
                    this.turncost /= 2;
                    if (this.turncost < this.turnMin) this.turncost = this.turnMin;
                    this.turncost = parseFloat(this.turncost).toFixed(2)
                },
                setTurnReset: function () {
                    this.turncost = parseFloat(this.turncost).toFixed(2)
                },
                //充值
                showPaypop: function () {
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
                    var clipboard = new ClipboardJS('#btn_copyshare');
                    clipboard.on('success', function (e) {
                        this.popTip('复制成功');
                        this.isShowSharePop = false;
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
            }
        });
    };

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
        for (var i = 0, len = arr.length, completenum = 0, arrimg = []; i < len; i++) {
            arrimg[i] = new Image();
            arrimg[i].src = arr[i];
            arrimg[i].onload = function () {
                completenum++;
                if (completenum >= len) {
                    callback(arrimg);
                }
            }
        }
    }
})(window);
