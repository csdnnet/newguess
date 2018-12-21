/* 跷跷板冲顶 JS
 created 2017-12-18
 */
(function(window, undefined) {
    'use strict';
    window.onload = function() {
        var oInterface = {
            status: 'wss://game.mengbaofun.com:443/seesaw',
            bet: 'https://game.mengbaofun.com/game/seesaw-top-bet',
        };

        var oConfig = {
            getgoldurl: 'https://game.mengbaofun.com/h5/getgold',
            eggBombShowAni: '700',
            logtime: null,
        };


        // if ('addEventListener' in document) {
        //     document.addEventListener('DOMContentLoaded', function() {
        //         FastClick.attach(document.body);
        //     }, false);
        // }
        var u = navigator.userAgent;
        var ver = u.match(/AlipayClient\/(.*)? Language\//);
        var checkurl =  'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_user&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fguess%2Fgetuserinfo';
        var checkanturl = 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=ant_member_info&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fguess%2Fgetscore';
        var mainCon = new Vue({
            el: '#my-dom',
            data: {
                round_id: 0,
                curStep: 1,
                betStep: 1,
                bonusPool: 0,       // 奖金池
                collectedStar: 0,   // 收集星星数
                leftSecondTime: 10, // 倒计时 (s)
                cacheStep: null,
                cacheoAnimalArrL: null,
                cacheoAnimalArrR: null,
                eggAnimationL: ['bet', 'bet', 'bet'], // 开奖投注 添加egg动画类 bet:投注时, award: 开奖时
                eggAnimationR: ['bet', 'bet', 'bet'],
                betingTitle: true, // 是否显示 标题
                //1-准备 2-竞猜1 3-开奖1 4-竞猜2 5-开奖2 6-竞猜3 7-开奖3 8-结算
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
                        'title': '新的一局马上开始',
                        'subtitle': '',
                    },
                    9: {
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
                msgStar: 0,
                msgStarObj: {
                    0: 3,
                    1: 3,
                    2: 2,
                    3: 1,
                },
                balanceStyleObj: 0,
                allGoldL: '-', // 累计次数 左边
                allGoldR: '-', // 累计次数 右边
                betGoldL: '-', // 我 投注金币
                betGoldR: '-', // 我 投注金币
                bet_side: '',  // 下注哪一方
                bet_type: null, // 下注边
                accountGold: '-', //账户金币数
                randomSide: true,
                compareGold: 50,  // 金币不足
                minusTenText: ' -100 金币', // 投注按钮 小title  或者 -10 积分
                useScoreOrGold: '', // 使用的是golds还是scores
                betMaximums: false, // 投注上限 按钮置灰
                websoCloseTime: 1, //websocket重连时间 10
                betBtnLock: false,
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
                    if (this.curStep !== 8) {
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
                // 查看战绩榜
                btnLookRank: function () {
                    window.location.href = 'https://game.mengbaofun.com/h5/rankseesaw';
                },
                // 猜left赢点击事件
                guessWinLeft: function() {
                    this.bet_type = 0;
                    // this.betAction(0);
                    this.betAction(this.bet_type);
                },
                // 猜right赢 点击事件
                guessWinRight: function() {
                    this.bet_type = 1;
                    // this.betAction(1);
                    this.betAction(this.bet_type);
                },
                // 获取数据 websocket
                getData: function() {
                    var _this = this,
                        ws = new WebSocket(oInterface.status),
                        body = new _this.defaultBody();
                    ws.onopen = function() {
                        _this.websoCloseTime = 1;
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
                                _this.msgStar = _this.msgStarObj[_this.betStep];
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
                               // if(game_info.current_step === 8){
                               //     if(_this.cacheStep !== 8){
                               //         _this.$set(_this.feedLeftShow, 1, true);
                               //         _this.$set(_this.feedRightShow, 1, true);
                               //     }
                               //     _this.oAnimalArrL = _this.getPetRes(game_info.pets_left);
                               //     _this.oAnimalArrR = _this.getPetRes(game_info.pets_right);
                               // }
                                _this.allGoldL = _this.sum_arr(game_info.guess_left_times); // 累计次数 左边
                                _this.allGoldR = _this.sum_arr(game_info.guess_right_times); // 累计次数 右边
                                betResult.arrallGoldL = game_info.guess_left_times;
                                betResult.arrallGoldR = game_info.guess_right_times;
                                betResult.joinUser = game_info.game_user; // 参与人数
                                betResult.getUser = game_info.winner_user; // 获奖人数
                                betResult.getAllStars = game_info.win_total_stars; // 产生总星星数 
                                //如果当前是结算并且是第一次进入到结算状态。则主动获取用户信息
                                if (game_info.current_step === 8 && _this.cacheStep !== 8) {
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
                        // updatePop.showUpdatePop = true;
                    }
                },
                defaultBody: function() {
                    var userid = Number(getCookie('userid')),
                        sessionid = getCookie('sessionid');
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

                betAction: function(type) {
                    var parseAccountGold = parseInt(this.accountGold);
                    if (parseAccountGold < 100) {
                        // getGold.lackGoldText = '哎哟，金币不足不能竞猜了';
                        getGold.lackGoldPop = true;
                        return;
                    }
                    if(!this.betBtnLock){
                        this.betBtnLock = true;
                        var assetType = '',
                            round_id = this.round_id, //第几轮
                            bet_step = this.betStep; //下注局
                        if (this.useScoreOrGold === 'golds') {
                            assetType = 'golds';
                        } else {
                            assetType = 'scores';
                        }
                        if (type === 0) {
                            this.bet_side = 'left';
                        } else {
                            this.bet_side = 'right';
                        }
                        gameOver.gameOverPop = false;
                        this.$http.post(oInterface.bet, {
                            round_id: round_id,
                            bet_step: bet_step,
                            bet_side: this.bet_side,
                            asset_type: assetType,
                        }, {emulateJSON: true}).then(function(res) {
                            //success
                            this.betBtnLock = false;
                            if (res.body.iRet === 0) {
                                var user_info = res.body.data.user_info;
                                var game_info = res.body.data.game_info;
                                this.allGoldL = this.sum_arr(game_info.guess_left_times); // 累计次数 左边
                                this.allGoldR = this.sum_arr(game_info.guess_right_times); // 累计次数 右边
                                this.renderUserinfo(user_info);
                                if (user_info.warring === 1) {
                                    var hasRemind = getCookie('hasRemind');
                                    if (!hasRemind) {
                                        maximumPop.errorMaximumsPop = true;  // 未设置cookie 展示 金币上限 提示是否使用积分投注 弹窗
                                        maximumPop.maximumsText = '每局限投1000金币<br/>将切换使用10积分继续投入';
                                    } // else { //已设置cookie 不展示}
                                }
                                // if (user_info.can_use_asset_type == '') {   // 每日积分达上限
                                //     this.betMaximums = true;
                                // }
                            } else if (res.body.iRet === -2002) {
                                if (ver && compare(ver[1], '10.0.15.0')) {
                                    this.getAuth(type);
                                } else {
                                    window.location = checkanturl + encodeURIComponent('?choosetype=2&root=/h5/seesaw-top');
                                }
                            } else if (res.body.iRet === 10007) {
                                maximumPop.errorMaximumsPop = true;  // 金币上限 提示是否使用积分投注
                                maximumPop.maximumsText = res.body.sMsg;
                                this.betMaximums = true;
                            } else if (res.body.iRet === 10008) {  // 每局积分上限
                                gameOver.thisTimeOVerText = res.body.sMsg;
                                gameOver.gameOverPop = true;
                                this.betMaximums = true;
                                
                            } else if (res.body.iRet === 10009) {
                                getGold.lackGoldPop = true;
                            } else {
                                gameOver.thisTimeOVerText = res.body.sMsg;
                                gameOver.gameOverPop = true;
                                // errorPop.errorShowPop = true;
                                // errorPop.errorText = res.body.sMsg;
                            }
                        });
                    }
                },
                getAuth: function(type) {
                    var _this = this;
                    AlipayJSBridge.call('getAuthCode', {
                        scopeNicks: ['auth_user', 'ant_member_info'],
                        appId: '2017102409497949',
                        showErrorTip: false,
                    }, function(result) {
                        if (result.authcode) {
                            _this.$http.get('/guess/getauthmerge?auth_code=' + result.authcode, {
                            }).then(function(res) {
                                if (res.iRet == 0) {
                                    _this.betAction(type);
                                }
                            });
                        }
                    });
                },
                initRound: function() {
                    this.betGoldL = 0; // 我 投注次数
                    this.betGoldR = 0; // 我 投注次数
                    betResult.arrbetGoldL = [0, 0, 0];
                    betResult.arrbetGoldR = [0, 0, 0];
                    betResult.mygetGold = 0; //wo 获得金币
                    gameOver.gameOverPop = false;
                },
                renderUserinfo: function(user_info){
                    this.bonusPool = user_info.bonus_pool; // 奖金池数
                    this.collectedStar = user_info.today_win_stars;          // 收集星星数
                    this.betGoldL = this.sum_arr(user_info.bet_left_times); // 我 投注次数
                    this.betGoldR = this.sum_arr(user_info.bet_right_times); // 我 投注次数
                    this.accountGold = user_info.gold; // 账户金币数
                    betResult.arrbetGoldL = this.constrBet(user_info.bet_left_times);
                    betResult.arrbetGoldR = this.constrBet(user_info.bet_right_times);
                    betResult.mygetGold = parseInt(user_info.today_win_stars); // 我 获得金币
                    betResult.personalWinStars = parseInt(user_info.win_stars); // 我 获得星星数
                    betResult.myRank = user_info.user_rank; // 我 排名
                    this.useScoreOrGold = user_info.can_use_asset_type; // 使用golds还是scores
                    if (this.useScoreOrGold === 'golds') {
                        this.minusTenText = ' -100 金币';
                    } else {
                        this.minusTenText = ' -10 积分';
                    }
                    // this.betMaximums = false;
                    if (this.useScoreOrGold == '') {   // 每日积分达上限
                        this.betMaximums = true;
                    } else {
                        this.betMaximums = false;
                    }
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

        // 金币上限确认使用积分弹窗
        var maximumPop = new Vue({
            el: '#maximum-pop',
            data: {
                errorMaximumsPop: false,
                maximumsText: '',
            },
            methods: {
                btnCloseMaximums: function() {
                    this.errorMaximumsPop = false;
                },
                btnUseScores: function () {
                    var timestamp, ntimestamp, now;
                    timestamp = Date.parse(new Date());
                    now = new Date();
                    now.setHours(23, 59, 59, 59);
                    ntimestamp = Date.parse(now);
                    // setCookie('firstentry', true, {expires: 1});// 设置cookie
                    setCookie('hasRemind', true, {expires: ntimestamp - timestamp});// 设置cookie

                    this.errorMaximumsPop = false;
                    // mainCon.betAction(this.bet_type);    // 确定按钮 使用积分
                    // this.betMaximums = false;            // 按钮可投注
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
                arrallGoldL: [], // 数组 累计次数 左边
                arrallGoldR: [], // 数组 累计次数 右边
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
                getAllStars: 0,  // 总获得星星数
                personalWinStars: 0, // 个人获得星星数
                winLoseTextLeft: '',   // 胜或负 title
                winLoseTextRight: '',
                myRank: '',  // 我的名次
                resultShowPop: false, // 本局结果弹窗
            },
            methods: {
                btnCloseResult: function() {
                    this.resultShowPop = false;
                    // gameOver.gameOverPop = true;
                },
                // 查看排名
                btnLookRank: function () {
                    window.location.href = 'https://game.mengbaofun.com/h5/rankseesaw';
                },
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
                    getGold.lackGoldPop = false;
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
        // 长时间离开弹窗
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
        // 玩法升级
        var updatePop = new Vue({
            el: '#update_pop',
            data: {
                // thisTimeOVerText: '',  // 本次竞猜已结束
                showUpdatePop: true,
            },
            methods: {
                btnGoNow: function() {
                    window.location.href='https://game.mengbaofun.com/h5/luckypets';
                },
                btnCloseUpdate: function() {
                    this.showUpdatePop = false;
                }
            }
        });

        function compare(curV, reqV) {
            if (curV && reqV) {
                var arr1 = curV.split('.'),
                        arr2 = reqV.split('.');
                var minLength = Math.min(arr1.length, arr2.length),
                        position = 0,
                        diff = 0;
                while (position < minLength && ((diff = parseInt(arr1[position]) - parseInt(arr2[position])) == 0)) {
                    position++;
                }
                diff = (diff != 0) ? diff : (arr1.length - arr2.length);
                return diff > 0;
            } else {
                //输入为空  
                return false;
            }
        }

        function getCookie(c_name) {
            var reg = new RegExp("\\b" + c_name + "=([^;]*)"), result;
            if (document.cookie.length > 0) {
                result = reg.exec(document.cookie);
                if (result != null) {
                    return decodeURIComponent(result[1]);
                }
            }
            return "";
        }

        function setCookie(c_name, value) {
            var sCookie = c_name + '=' + escape(value), // 此处编码不能用其它编码代替，以防不对分号进行编码
                    p, etime;
            if (3 === arguments.length) {
                p = arguments[2];
                etime = new Date().getTime();
                etime += p.expires ? p.expires : 0;
                sCookie += p.expires ? ("; expires=" + new Date(etime).toUTCString()) : "";
                sCookie += p.path ? ("; path=" + p.path) : (p.model ? "; path=/" : "");
                sCookie += p.domain ? ("; domain=" + p.domain) : (p.model ? "; domain=.mengbaofun.com" : "");
                sCookie += p.secure ? ("; secure") : "";
            }
            document.cookie = sCookie;
        }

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

        fnScale();
    };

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
})(window);
