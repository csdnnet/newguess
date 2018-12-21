/* 跷跷板 JS
 created 2017-12-18
 */
(function(window, undefined) {
    'use strict';
    window.onload = function() {
        var oInterface = {
            status: 'ws://game.sosbtc.com:8053/seesaw',
            // status: 'https://game.mengbaofun.com/game/seesaw-status',
            bet: 'http://game.sosbtc.com/game/seesaw-bet',
            feed: 'http://game.sosbtc.com/game/seesaw-feed',
        };

        var oConfig = {
            getgoldurl: 'http://game.sosbtc.com/h5/getgold',
            eggBombShowAni: '700',
            logtime: null,
        };

        // if ('addEventListener' in document) {
        //     document.addEventListener('DOMContentLoaded', function() {
        //         FastClick.attach(document.body);
        //     }, false);
        // }
        var mainCon = new Vue({
            el: '#my-dom',
            data: {
                round_id: 0,
                curStep: 1,
                betStep: 1,
                leftSecondTime: 10, // 倒计时 (s)
                cacheStep: null,
                cacheoAnimalArrL: null,
                cacheoAnimalArrR: null,
                eggAnimationL: ['bet', 'bet', 'bet'], // 开奖投注 添加egg动画类 bet:投注时, award: 开奖时
                eggAnimationR: ['bet', 'bet', 'bet'],
                feedLeftShow: [false, true, false],       // 喂食显示中间袋子
                feedRightShow: [false, true, false],       // 喂食显示中间袋子
                feedAnimationLeft: false, // 喂食动画 统一中间
                feedAnimationRight: false,
                betingTitle: true, // 是否显示 标题
                //1-准备 2-竞猜1 3-开奖1 4-竞猜2 5-开奖2 6-竞猜3 7-开奖3 8-投喂 9-结算 10 结束
                Title: '',
                subTitle: '',
                stepTitleArr: {
                    1: {
                        'title': '',
                        'subtitle': '',
                    },
                    2: {
                        'title': '',
                        'subtitle': '凭运气猜猜哪边会获胜？',
                    },
                    3: {
                        'title': '进行第1次PK',
                        'subtitle': '',
                    },
                    4: {
                        'title': '',
                        'subtitle': '势均力敌，双方都有希望~',
                    },
                    5: {
                        'title': '进行第2次PK',
                        'subtitle': '',
                    },
                    6: {
                        'title': '',
                        'subtitle': '局势明朗，但仍有机会反败为胜哦！',
                    },
                    7: {
                        'title': '进行终极PK',
                        'subtitle': '',
                    },
                    8: {
                        'title': '开始投金币喂养',
                        'subtitle': '小动物吃胖，增加体重可能改变结果',
                    },
                    9: {
                        'title': '新的一局马上开始',
                        'subtitle': '',
                    },
                    10: {
                        'title': '',
                        'subtitle': '',
                    },
                },
                oAnimalArrL: [// left 动物
                    {weight: '?', type: '0'},
                    {weight: '?', type: '0'},
                    {weight: '?', type: '0'},
                ],
                oAnimalArrR: [// right 动物
                    {weight: '?', type: '0'},
                    {weight: '?', type: '0'},
                    {weight: '?', type: '0'},
                ],
                oAnimalArrLWait: [// left 动物
                    {weight: '?', type: '0'},
                    {weight: '?', type: '0'},
                    {weight: '?', type: '0'},
                ],
                oAnimalArrRWait: [// right 动物
                    {weight: '?', type: '0'},
                    {weight: '?', type: '0'},
                    {weight: '?', type: '0'},
                ],
                ratio: '',
                ratioArr: {
                    0: '60%',
                    1: '60%',
                    2: '25%',
                    3: '10%'
                },
                balanceStyleObj: 0,
                allGoldL: '-', // 累计金币 左边
                allGoldR: '-', // 累计金币 右边
                betGoldL: '-', // 我 投注金币
                betGoldR: '-', // 我 投注金币 
                feedLeftNum: 0, // 左边喂食次数
                feedRightNum: 0, // 右边喂食次数
                choseLeftGold: 100, // 投注left额度
                choseRightGold: 100, // 投注right额度
                currentStyleLeft: 100, // 选择金币高亮 默认第一个
                currentStyleRight: 100, // 选择金币高亮 默认第一个
                accountGold: '-', //账户金币数
                randomSide: true,
                compareGold: 50,  // 金币不足
                websoCloseTime: 10, //websocket重连时间
            },
            mounted: function() {
                this.getData();
                // this.getRes();
            },
            watch: {
                allGoldL: function() {
                    betResult.allGoldL = this.allGoldL;
                },
                allGoldR: function() {
                    betResult.allGoldR = this.allGoldR;
                },
                oAnimalArrL: function(){
                    betResult.oAnimalArrL = this.oAnimalArrL;
                },
                oAnimalArrR: function(){
                    betResult.oAnimalArrR = this.oAnimalArrR;
                },
                oAnimalArrLWait: function() {
                    var _this = this, time;
                    if (this.randomSide) {
                        time = 2000;
                    } else {
                        time = 0;
                    }
                    setTimeout(function() {
                        switch (_this.curStep) {
                            case 1:
                                _this.oAnimalArrL = _this.oAnimalArrLWait;
                                _this.balanceStyleObj = _this.getbalanceStyleObj();
                                break;
                            case 3:
                                _this.$set(_this.eggAnimationL, 0, 'award');
                                setTimeout(function() {
                                    _this.$set(_this.eggAnimationL, 0, '');
                                    _this.$set(_this.oAnimalArrL, 0, _this.oAnimalArrLWait[0]);
                                    _this.balanceStyleObj = _this.getbalanceStyleObj();
                                }, oConfig.eggBombShowAni);
                                break;
                            case 5:
                                _this.$set(_this.eggAnimationL, 1, 'award');
                                setTimeout(function() {
                                    _this.$set(_this.eggAnimationL, 0, '');
                                    _this.$set(_this.eggAnimationL, 1, '');
                                    _this.$set(_this.oAnimalArrL, 0, _this.oAnimalArrLWait[0]);
                                    _this.$set(_this.oAnimalArrL, 1, _this.oAnimalArrLWait[1]);
                                    _this.balanceStyleObj = _this.getbalanceStyleObj();
                                }, oConfig.eggBombShowAni);
                                break;
                            case 7:
                                _this.$set(_this.eggAnimationL, 2, 'award');
                                setTimeout(function() {
                                    _this.$set(_this.eggAnimationL, 0, '');
                                    _this.$set(_this.eggAnimationL, 1, '');
                                    _this.$set(_this.eggAnimationL, 2, '');
                                    _this.$set(_this.oAnimalArrL, 0, _this.oAnimalArrLWait[0]);
                                    _this.$set(_this.oAnimalArrL, 1, _this.oAnimalArrLWait[1]);
                                    _this.$set(_this.oAnimalArrL, 2, _this.oAnimalArrLWait[2]);
                                    _this.balanceStyleObj = _this.getbalanceStyleObj();
                                }, oConfig.eggBombShowAni);
                                break;
                        }
                    }, time);
                },
                oAnimalArrRWait: function() {
                    var _this = this, time;
                    if (this.randomSide) {
                        time = 0;
                    } else {
                        time = 2000;
                    }
                    setTimeout(function() {
                        switch (_this.curStep) {
                            case 1:
                                _this.oAnimalArrR = _this.oAnimalArrRWait;
                                _this.balanceStyleObj = _this.getbalanceStyleObj();
                                break;
                            case 3:
                                _this.$set(_this.eggAnimationR, 0, 'award');
                                setTimeout(function() {
                                    _this.$set(_this.eggAnimationR, 0, '');
                                    _this.$set(_this.oAnimalArrR, 0, _this.oAnimalArrRWait[0]);
                                    _this.balanceStyleObj = _this.getbalanceStyleObj();
                                }, oConfig.eggBombShowAni);
                                break;
                            case 5:
                                _this.$set(_this.eggAnimationR, 1, 'award');
                                setTimeout(function() {
                                    _this.$set(_this.eggAnimationR, 0, '');
                                    _this.$set(_this.eggAnimationR, 1, '');
                                    _this.$set(_this.oAnimalArrR, 0, _this.oAnimalArrRWait[0]);
                                    _this.$set(_this.oAnimalArrR, 1, _this.oAnimalArrRWait[1]);
                                    _this.balanceStyleObj = _this.getbalanceStyleObj();
                                }, oConfig.eggBombShowAni);
                                break;
                            case 7:
                                _this.$set(_this.eggAnimationR, 2, 'award');
                                setTimeout(function() {
                                    _this.$set(_this.eggAnimationR, 0, '');
                                    _this.$set(_this.eggAnimationR, 1, '');
                                    _this.$set(_this.eggAnimationR, 2, '');
                                    _this.$set(_this.oAnimalArrR, 0, _this.oAnimalArrRWait[0]);
                                    _this.$set(_this.oAnimalArrR, 1, _this.oAnimalArrRWait[1]);
                                    _this.$set(_this.oAnimalArrR, 2, _this.oAnimalArrRWait[2]);
                                    _this.balanceStyleObj = _this.getbalanceStyleObj();
                                }, oConfig.eggBombShowAni);
                                break;
                        }
                    }, time);
                },
                curStep: function() {
                    if (this.curStep === 1) {
                        this.initRound();
                        this.eggAnimationL = ['bet', 'bet', 'bet']; // 开奖投注 添加egg动画类 bet:投注时, award: 开奖时
                        this.eggAnimationR = ['bet', 'bet', 'bet'];
                        this.eggAnimationRreverse = ['bet', 'bet', 'bet'];
                        this.oAnimalArrL = [// left 动物
                            {weight: '?', type: '0'},
                            {weight: '?', type: '0'},
                            {weight: '?', type: '0'},
                        ];
                        this.oAnimalArrR = [                    
                            {weight: '?', type: '0'},
                            {weight: '?', type: '0'},
                            {weight: '?', type: '0'},
                        ];
                    }
                    if (this.curStep !== 9) {
                        betResult.resultShowPop = false;
                    }
                    //  else {
                    //     this.balanceStyleObj = this.getbalanceStyleObj();
                    // }
                },
            },
            computed: {
                oAnimalArrRreverse: function() {
                    for (var arr = [], i = this.oAnimalArrR.length - 1; i >= 0; i--) {
                        arr.push(this.oAnimalArrR[i]);
                    }
                    return arr;
                },
                eggAnimationRreverse: function() {
                    for (var arr = [], i = this.eggAnimationR.length - 1; i >= 0; i--) {
                        arr.push(this.eggAnimationR[i]);
                    }
                    return arr;
                },
            },
            methods: {
                // 喂食 left
                btnFoodLeft: function() {
                    this.feedAction(0);
                },
                // 喂食 right
                btnFoodRight: function() {
                    this.feedAction(1);
                },
                // 投注left额度
                chooseGoldLeft: function(event) {
                    if (event) {
                        var selectedGold = parseInt(event.target.innerHTML);
                        this.selcetSwitchFn(selectedGold, this.choseLeftGold);
                        if (100 === selectedGold) {
                            this.choseLeftGold = 100;
                            this.currentStyleLeft = 100;
                        } else if ( 1000 === selectedGold ) {
                            this.choseLeftGold = 1000;
                            this.currentStyleLeft = 1000;
                        } else if ( 10000 === selectedGold ) {
                            this.choseLeftGold = 10000;
                            this.currentStyleLeft = 10000;
                        }
                    }
                },
                // 猜left赢点击事件
                guessWinLeft: function() {
                    this.betAction(0);
                },
                //  投注right 额度
                chooseGoldRight: function(event) {
                    if (event) {
                        var selectedGold = parseInt(event.target.innerHTML);
                        this.selcetSwitchFn(selectedGold, this.choseRightGold);
                        if (100 === selectedGold) {
                            this.choseRightGold = 100;
                            this.currentStyleRight = 100;
                        } else if ( 1000 === selectedGold ) {
                            this.choseRightGold = 1000;
                            this.currentStyleRight = 1000;
                        } else if ( 10000 === selectedGold ) {
                            this.choseRightGold = 10000;
                            this.currentStyleRight = 10000;
                        }
                    }
                },
                // 猜right赢 点击事件 
                guessWinRight: function() {
                    this.betAction(1);
                },
                // 获取数据 websocket
                getData: function() {
                    var _this = this,
                        ws = new WebSocket(oInterface.status),
                        body = new _this.defaultBody();
                    ws.onopen = function() {
                        _this.websoCloseTime = 10;
                        ws.send(JSON.stringify({
                            "body": body,
                            'op': 1000,
                        }));
                    };
                    ws.onmessage = function(evt) {
                        var res = JSON.parse(evt.data);
                        var game_info, user_info;
                        switch (res.op) {
                            //获取游戏状态
                            case 0:
                                game_info = res.body.data.game_info;
                                _this.round_id = game_info.round_id;
                                _this.betStep = game_info.bet_step;
                                _this.curStep = game_info.current_step;
                                _this.leftSecondTime = game_info.left_time;
                                _this.Title = _this.stepTitleArr[_this.curStep].title;
                                _this.subTitle = _this.stepTitleArr[_this.curStep].subtitle;
                                _this.ratio = _this.ratioArr[_this.betStep];
                                if ((game_info.current_step !== _this.cacheStep)) {
                                    _this.getrandomSide();
                                    //如果当前未渲染结果。则直接渲染结果
                                    if (_this.cacheStep === null) {
                                        _this.oAnimalArrL = _this.getPetRes(game_info.pets_left);
                                        _this.oAnimalArrR = _this.getPetRes(game_info.pets_right);
                                        _this.balanceStyleObj = _this.getbalanceStyleObj();
                                        for (var i = 0, len = game_info.pets_left.length; i < len; i++) {
                                            _this.$set(_this.eggAnimationL, i, '');
                                        }
                                        for (var j = 0, jlen = game_info.pets_right.length; j < jlen; j++) {
                                            _this.$set(_this.eggAnimationR, j, '');
                                        }
                                    } else {
                                        _this.oAnimalArrLWait = _this.getPetRes(game_info.pets_left);
                                        _this.oAnimalArrRWait = _this.getPetRes(game_info.pets_right);
                                    }
                                }
                                if(game_info.current_step === 8){
                                    if(_this.cacheStep !== 8){
                                        _this.$set(_this.feedLeftShow, 1, true);
                                        _this.$set(_this.feedRightShow, 1, true);
                                    }
                                    _this.oAnimalArrL = _this.getPetRes(game_info.pets_left);
                                    _this.oAnimalArrR = _this.getPetRes(game_info.pets_right);
                                }
                                _this.allGoldL = _this.sum_arr(game_info.guess_left_gold); // 累计金币 左边
                                _this.allGoldR = _this.sum_arr(game_info.guess_right_gold); // 累计金币 右边
                                betResult.arrallGoldL = game_info.guess_left_gold;
                                betResult.arrallGoldR = game_info.guess_right_gold;
                                betResult.joinUser = game_info.game_user; //参与人数
                                betResult.getUser = game_info.winner_user; //获奖人数
                                betResult.getGold = game_info.winner_gold; //获得金币
                                //如果当前是结算并且是第一次进入到结算状态。则主动获取用户信息
                                if (game_info.current_step === 9 && _this.cacheStep !== 9) {
                                    ws.send(JSON.stringify({
                                        "body": body,
                                        'op': 1001,
                                    }));
                                    betResult.resultShowPop = true; // 结果弹窗
                                    betResult.showResultStyle = game_info.winner_side;  // 结果胜负两边样式
                                    if (betResult.showResultStyle === 'left') {
                                        betResult.winLoseTextLeft = '胜';
                                        betResult.winLoseTextRight = '负';
                                    } else if (betResult.showResultStyle === '') {
                                        betResult.winLoseTextLeft = '平';
                                        betResult.winLoseTextRight = '平';
                                    } else if (betResult.showResultStyle === 'right') {
                                        betResult.winLoseTextRight = '胜';
                                        betResult.winLoseTextLeft = '负';
                                    }
                                    _this.balanceStyleObj = _this.getbalanceStyleObj();
                                }
                                _this.cacheStep = _this.curStep;
                                break;
                                //用户认证之后第一次获取用户状态
                            case 1000:
                                game_info = res.body.data.game_info;
                                user_info = res.body.data.user_info;
                                _this.oAnimalArrL = _this.getPetRes(game_info.pets_left);
                                _this.oAnimalArrR = _this.getPetRes(game_info.pets_right);
                                _this.renderUserinfo(user_info);
                                break;
                                //主动获取用户状态
                            case 1001:
                                user_info = res.body.data.user_info;
                                _this.renderUserinfo(user_info);
                                break;
                        }
                    };
                    ws.onclose = function () {
                        _this.timer();
                    };
                },
                timer: function () {
                    var _this = this;
                    if (_this.websoCloseTime > 0) {
                        _this.websoCloseTime--;
                        setTimeout(function () {
                            _this.getData();
                        }, 500); 
                    } else {
                        logoutPop.logoutShowPop = true;
                    }
                },
                defaultBody: function() {
                    var userid = Number(this.getCookie('userid')),
                            sessionid = this.getCookie('sessionid');
                    return {
                        "userid": userid,
                        "sessionid": sessionid
                    };
                },
                getbalanceStyleObj: function() {
                    var ratio, weightLeft = 0, weightRight = 0;
                    for (var i = 0, len = this.oAnimalArrL.length; i < len; i++) {
                        if (this.oAnimalArrL[i].weight !== '?') {
                            weightLeft += parseInt(parseFloat(this.oAnimalArrL[i].weight).toFixed(3)*1000);
                        }
                    }
                    for (var j = 0, jlen = this.oAnimalArrR.length; j < jlen; j++) {
                        if (this.oAnimalArrR[j].weight !== '?') {
                            weightRight += parseInt(parseFloat(this.oAnimalArrR[j].weight).toFixed(3)*1000);
                        }
                    }
                    // ratio = (weightRight - weightLeft) * 0.6;
                    if (weightRight > weightLeft) {
                        ratio = 5;
                    } else if (weightLeft > weightRight) {
                        ratio = -5;
                    } else {
                        ratio = 0;
                    }
                    return ratio;
                },
                // 获取左边右边动物的总重量的比较
                getWeightSum: function () {
                    var ratio, weightLeft = 0, weightRight = 0;
                    for (var i = 0, len = this.oAnimalArrL.length; i < len; i++) {
                        if (this.oAnimalArrL[i].weight !== '?') {
                            weightLeft += parseInt(this.oAnimalArrL[i].weight);
                        }
                    }
                    for (var j = 0, jlen = this.oAnimalArrR.length; j < jlen; j++) {
                        if (this.oAnimalArrR[j].weight !== '?') {
                            weightRight += parseInt(this.oAnimalArrR[j].weight);
                        }
                    }
                    return weightLeft - weightRight;
                },
                // 获取状态 http
                // getRes: function() {
                //     this.$http.post(oInterface.status, {}, {emulateJSON: true})
                //         .then(function(res) {
                //             if (res.body.iRet === 0) {
                //                 var game_info = res.body.data.game_info;
                //                 var user_info = res.body.data.user_info;
                //                 this.round_id = game_info.round_id;
                //                 this.betStep = game_info.bet_step;
                //                 this.curStep = game_info.current_step;
                //                 this.Title = this.stepTitleArr[this.curStep]['title'];
                //                 this.subTitle = this.stepTitleArr[this.curStep]['subtitle'];
                //                 this.ratio = this.ratioArr[this.betStep];
                //                 this.oAnimalArrL = this.getPetRes(game_info.pets_left);
                //                 this.oAnimalArrR = game_info.pets_right;
                //                 this.allGoldL = this.sum_arr(game_info.guess_left_gold); // 累计金币 左边
                //                 this.allGoldR = this.sum_arr(game_info.guess_right_gold); // 累计金币 右边

                //                 betResult.arrallGoldL = game_info.guess_left_gold;
                //                 betResult.arrallGoldR = game_info.guess_right_gold;

                //                 betResult.joinUser = game_info.game_user; //参与人数
                //                 betResult.getUser = game_info.winner_user; //获奖人数
                //                 betResult.getGold = game_info.winner_gold; //获得金币

                //                 if (game_info.current_step === 9) {
                //                     betResult.resultShowPop = true;
                //                 } else {
                //                     betResult.resultShowPop = false;
                //                 }

                //             }
                //         });
                // },
                betAction: function(type) {
                    var parseAccountGold = parseInt(this.accountGold);
                    if (type === 0 && this.choseLeftGold > parseAccountGold) {
                        // getGold.lackGoldText = '哎哟，金币不足不能竞猜了';
                        getGold.lackGoldPop = true;
                        return;
                    } else if (type === 1 && this.choseRightGold > parseAccountGold) {
                        getGold.lackGoldPop = true;
                        return;
                    }
                    var round_id = this.round_id, //第几轮
                        bet_step = this.betStep, //下注局
                        bet_side, //下注哪一方
                        bet_gold; //下注金币
                    if (type === 0) {
                        bet_side = 'left';
                        bet_gold = this.choseLeftGold;
                    } else {
                        bet_side = 'right';
                        bet_gold = this.choseRightGold;
                    }
                    this.$http.post(oInterface.bet, {
                        round_id: round_id,
                        bet_step: bet_step,
                        bet_side: bet_side,
                        bet_gold: bet_gold,
                    }, {emulateJSON: true})
                        .then(function(res) {
                            //success
                            if (res.body.iRet === 0) {
                                var user_info = res.body.data.user_info;
                                var game_info = res.body.data.game_info;
                                this.allGoldL = this.sum_arr(game_info.guess_left_gold); // 累计金币 左边
                                this.allGoldR = this.sum_arr(game_info.guess_right_gold); // 累计金币 右边
                                this.renderUserinfo(user_info);
                            } else {
                                gameOver.thisTimeOVerText = res.body.sMsg;
                                gameOver.gameOverPop = true;
                                // errorPop.errorShowPop = true;
                                // errorPop.errorText = res.body.sMsg;
                            }
                        });
                },
                feedAction: function(type) {
                    if (parseInt(this.accountGold) < this.compareGold) {
                        getGold.lackGoldText = '哎哟，金币不足不能喂养了';
                        getGold.lackGoldPop = true;
                        return;
                    }
                    var round_id = this.round_id, //第几轮
                        feed_side; //下注哪一方
                    if (type === 0) {
                        feed_side = 'left';
                    } else {
                        feed_side = 'right';
                    }

                    this.$http.post(oInterface.feed, {
                        round_id: round_id,
                        feed_side: feed_side,
                    }, {emulateJSON: true})
                            .then(function(res) {
                                //success
                                if (res.body.iRet === 0) {
                                    var user_info = res.body.data.user_info;
                                    var game_info = res.body.data.game_info;
                                    this.oAnimalArrL = this.getPetRes(game_info.pets_left);
                                    this.oAnimalArrR = this.getPetRes(game_info.pets_right);
                                    this.balanceStyleObj = this.getbalanceStyleObj();  // 喂食之后重量变化
                                    this.renderUserinfo(user_info);
                                    var _this = this;
                                    if (type === 0) {
                                        this.feedAnimationLeft = false; // 喂食动画
                                        setTimeout(function(){
                                            _this.feedAnimationLeft = true;
                                        },100);
                                    } else {
                                        this.feedAnimationRight = false;
                                        setTimeout(function(){
                                            _this.feedAnimationRight = true;
                                        },100);
                                    }
                                } else if (res.body.iRet === 10005) {
                                    this.$set(this.feedLeftShow, 1, false);
                                    this.$set(this.feedRightShow, 1, false);
                                } else {
                                    errorPop.errorShowPop = true;
                                    errorPop.errorText = res.body.sMsg;
                                }
                            });
                },
                initRound: function() {
                    this.betGoldL = 0; // 我 投注金币
                    this.betGoldR = 0; // 我 投注金币 
                    this.feedLeftNum = 0;
                    this.feedRightNum = 0;
                    this.feedAnimationLeft = false;
                    this.feedAnimationRight = false;
                    betResult.arrbetGoldL = [0, 0, 0];
                    betResult.arrbetGoldR = [0, 0, 0];
                    betResult.mygetGold = 0; //wo 获得金币
                    gameOver.gameOverPop = false;
                },
                renderUserinfo: function(user_info){
                    this.betGoldL = this.sum_arr(user_info.bet_left_gold); // 我 投注金币
                    this.betGoldR = this.sum_arr(user_info.bet_right_gold); // 我 投注金币 
                    this.accountGold = user_info.gold; //账户金币数
                    betResult.arrbetGoldL = this.constrBet(user_info.bet_left_gold);
                    betResult.arrbetGoldR = this.constrBet(user_info.bet_right_gold);
                    betResult.mygetGold = user_info.win_total_gold; //wo 获得金币
                    this.feedLeftNum = user_info.feed_left_num;
                    this.feedRightNum = user_info.feed_right_num;
                },
                // 打开玩法介绍
                btnShowIntro: function() {
                    playIntro.playIntroPop = true;
                },
                // 显示金币不足弹窗
                btnAddGold: function() {
                    location.href = oConfig.getgoldurl;
                },
                // 投注金币common switch, tagN:当前点击标签; value:选中的金币数;
                selcetSwitchFn: function(tagN, value) {
                    switch (tagN) {
                        case 100:
                            value = 100;
                            break;
                        case 1000:
                            value = 1000;
                            break;
                        case 10000:
                            value = 10000;
                            break;
                    }
                },
                //遍历数组获取总和
                sum_arr: function(arr) {
                    for (var sum = 0, i = 0, len = arr.length; i < len; i++) {
                        sum += parseInt(arr[i]);
                    }
                    return sum;
                },
                constrBet: function(arr) {
                    var len = arr.length;
                    if (len === 0) {
                        return [0, 0, 0];
                    }
                    return arr;
                },
                getPetRes: function(arr) {
                    var obj = [// left 动物
                        {weight: '?', type: '0'},
                        {weight: '?', type: '0'},
                        {weight: '?', type: '0'},
                    ];
                    for (var i = 0, len = arr.length; i < len; i++) {
                        obj[i] = arr[i];
                    }
                    return obj;
                },
                getrandomSide: function() {
                    var random = Math.random();
                    if (random > 0.5) {
                        this.randomSide = true;
                    } else {
                        this.randomSide = false;
                    }
                },
                // 获取cookie
                getCookie: function(c_name) {
                    var reg = new RegExp("\\b" + c_name + "=([^;]*)"), result;
                    if (document.cookie.length > 0) {
                        result = reg.exec(document.cookie);
                        if (result != null) {
                            return decodeURIComponent(result[1]);
                        }
                    }
                    return "";
                },
            }
        });
        // 本局结果
        var betResult = new Vue({
            el: '#bet-result',
            data: {
                mygetGold: 0,
                allGoldL: 0,
                allGoldR: 0,
                showResultStyle: '', //0平局 1左边赢 -1右边赢
                arrallGoldL: [], // 数组 累计金币 左边
                arrallGoldR: [], // 数组 累计金币 右边
                arrbetGoldL: [], // 数组 我 左边
                arrbetGoldR: [], // 数组 我 右边
                oAnimalArrL: [// left 动物
                    {weight: '?', type: '0'},
                    {weight: '?', type: '0'},
                    {weight: '?', type: '0'},
                ],
                oAnimalArrR: [// right 动物
                    {weight: '?', type: '0'},
                    {weight: '?', type: '0'},
                    {weight: '?', type: '0'},
                ],
                joinUser: 0, //参与人数
                getUser: 0, //获奖人数
                getGold: 0, //获得金币
                winLoseTextLeft: '',
                winLoseTextRight: '',
                resultShowPop: false, // 本局结果弹窗
            },
            methods: {
                btnCloseResult: function() {
                    this.resultShowPop = false;
                    // gameOver.gameOverPop = true;
                }
            }
        });
        // 已结束本次竞猜
        var finishPop = new Vue({
            el: '#finish-pop',
            data: {
                finishedPop: false, // 竞猜已结束弹窗
            },
            methods: {
                btnCloseFinish: function() {
                    this.finishedPop = false;
                }
            }
        });
        // 玩法介绍
        var playIntro = new Vue({
            el: '#play-intro',
            data: {
                playIntroPop: false, // 玩法介绍弹窗
            },
            methods: {
                // 关闭玩法介绍
                btnCloseIntro: function() {
                    this.playIntroPop = false;
                }
            }
        });
        // 金币不足
        var getGold = new Vue({
            el: '#get-gold',
            data: {
                lackGoldText: '哎哟，金币不足不能竞猜了',
                lackGoldPop: false, // 金币不足弹窗
            },
            methods: {
                // 关闭金币不足弹窗
                btnCloseGold: function() {
                    this.lackGoldPop = false;
                },
                // 获取金币
                btnGetGold: function() {
                    location.href = oConfig.getgoldurl;
                }
            }
        });
        // 错误弹窗
        var errorPop = new Vue({
            el: '#error-pop',
            data: {
                errorShowPop: false, // 错误弹窗
                errorText: '错误', // 错误提示文字
            },
            methods: {
                btnCloseError: function() {
                    this.errorShowPop = false;
                }
            }
        });
        // 错误弹窗
        var logoutPop = new Vue({
            el: '#logout-pop',
            data: {
                logoutShowPop: false, // 错误弹窗
            },
            methods: {
                btnCloseLogout: function() {
                    location.reload();
                }
            }
        });
        ap.onAppPause(function() {
            oConfig.logtime = Date.now();
        });
        ap.onAppResume(function() {
            oConfig.logtime = Date.now() - oConfig.logtime;
            if (oConfig.logtime > 10000) {
                logoutPop.logoutShowPop = true;
            }
        });
        // 本局已结束浮层
        var gameOver = new Vue({
            el: '#game-over',
            data: {
                thisTimeOVerText: '',  // 本次竞猜已结束
                gameOverPop: false,
            }
        });

        Number.prototype.toFixed = function(length){
            var carry = 0,
                num,
                multiple,
                result,
                len,
                str = this + '',
                dot = str.indexOf(".");
            if(str.substr(dot+length+1,1)>=5) 
                carry=1;
            multiple = Math.pow(10,length);
            num = Math.floor(this * multiple) + carry;
            result = num/multiple + '';
            dot = result.indexOf(".");
            if(dot < 0){
                result += '.';
                dot = result.indexOf(".");
            }
            len = result.length - (dot+1);
            if(len < length){
                for(var i = 0; i < length - len; i++){
                    result += 0;
                }
            }
            return result;
        };
    };
})(window);
