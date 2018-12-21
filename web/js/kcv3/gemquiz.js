var roundId, turnId, round, sumGem, cost, iTot, isGemHint, lsround, isRe, isTimeDown, status,
        roc = $('#roc'),
        alc = $('#alc'),
        cot = $('#cot'),
        toc = $('#toc'),
        lsr = roc.find('dd.lastred span'),
        lsg = roc.find('dd.lastgreen span'),
        lsb = roc.find('dd.lastblue span'),
        lsp = roc.find('dd.lastpurple span'),
        tsr = toc.find('dd.thisred span'),
        tsg = toc.find('dd.thisgreen span'),
        tsb = toc.find('dd.thisblue span'),
        tsp = toc.find('dd.thispurple span'),
        rjw = alc.find('li.redjewel span'),
        gjw = alc.find('li.greenjewel span'),
        bjw = alc.find('li.bluejewel span'),
        pjw = alc.find('li.purplejewel span'),
        rgem = cot.find('li.redgem div.bet-num'),
        ggem = cot.find('li.greengem div.bet-num'),
        bgem = cot.find('li.bluegem div.bet-num'),
        pgem = cot.find('li.purplegem div.bet-num'),
        rli = cot.find('li.redgem'),
        gli = cot.find('li.greengem'),
        bli = cot.find('li.bluegem'),
        pli = cot.find('li.purplegem'),
        rnb = cot.find('div.rednumbox'),
        gnb = cot.find('div.greennumbox'),
        bnb = cot.find('div.bluenumbox'),
        pnb = cot.find('div.purplenumbox'),
        mul2 = cot.find('#mul2'),
        mul3 = cot.find('#mul3'),
        mul4 = cot.find('#mul4'),
        mul30 = cot.find('#mul30'),
        stAni = $('div.ani_stone_wp'),
        rBtn = $('a.reBtn'),
        gemBtn = $('a.jewelbg'),
        quizPop = $('div.pop-loading'),
        jewelBg = $('div.cutstone .i-jewel'),
        helpHint = $('div.helpHint'),
        helpHintBtn = helpHint.find('a.helpHintBtn'),
        gemTapHint = $('#quiz-pop-bg'),
        gemTBtn = $('a.quiz-pop-bg-btn'),
        getGem = $('div.getGem'),
        ngetGem = $('div.ngetGem'),
        waitCut = $('p.waitCut'),
        stage = $('div.stage'),
        cir = stage.find('div.handler-notice-pbox'),
        stageWait = stage.find('p.stageWait'),
        stageInfo = stage.find('p.stageInfo'),
        countDownP = $('p.countDown'),
        countDown = $('p.countDown em'),
        maxGemNum = $('div.maxGemNum'),
        gemRem = $('span.quiz-sumbox em'),
        aniLight = $('div.ani_light'),
        errPop = $('div.errPop'),
        errHide = $('a.err-hide'),
        popid = $('#quiz-pop'),
        tipResult = $('#tipResult'),
        timecal = $('p.timecal'),
        timecalem = timecal.find('em'),
        /*配置信息*/
        config = {
            reset: "/index.php?r=game/jewel/reset", //重置下注接口
            gemTap: "/index.php?r=game/jewel/click", //下注接口
            getData: "/index.php?r=game/jewel/info", //获得各种信息接口
            getPep: "/index.php?r=game/jewel/crystal", //单独获取用户水晶数量接口
            wtcok: 'crystalcmd://writecookie/', //重写cookie
            refresh: 'crystalcmd://refreshmain/?close=0'                        //刷新矿场内水晶数量
        };


(function () {
    var zoom = $(window).width() / 540,
            winH = $(window).height();
    /*缩放*/
    $('div.quiz,div.g-popwp').css({
        "-webkit-transform-origin": "top left",
        "-webkit-transform": "scale(" + zoom + ")",
        "height": winH / zoom
    });
})();

/*页面渲染*/
var render = {
    /*上一轮统计宝石数量*/
    lastRoundCount: function (obj) {
        roc.hide();
        lsr.text(obj.red);
        lsg.text(obj.green);
        lsb.text(obj.blue);
        lsp.text(obj.purple);
        roc.show();
    },
    /*本轮统计宝石数量*/
    thisRoundCount: function (obj) {
        toc.hide();
        tsr.text(obj[0]);
        tsg.text(obj[1]);
        tsb.text(obj[2]);
        tsp.text(obj[3]);
        toc.show();
    },
    /*所有用户投注宝石数量*/
    gemAllConut: function (obj) {
        alc.hide();
        rjw.text(obj.red * cost);
        gjw.text(obj.green * cost);
        bjw.text(obj.blue * cost)
        pjw.text(obj.purple * cost);
        alc.show();
    },
    /*当前用户投注宝石数量*/
    gemConut: function (obj) {
        if (obj.red === 0) {
            obj.red = 1;
            rli.removeClass('actived');
        } else {
            rli.addClass('actived');
        }
        if (obj.green === 0) {
            obj.green = 1;
            gli.removeClass('actived');
        } else {
            gli.addClass('actived');
        }
        if (obj.blue === 0) {
            obj.blue = 1;
            bli.removeClass('actived');
        } else {
            bli.addClass('actived');
        }
        if (obj.purple === 0) {
            obj.purple = 1;
            pli.removeClass('actived');
        } else {
            pli.addClass('actived');
        }
        cot.hide();
        rgem.text(obj.red * cost);
        ggem.text(obj.green * cost);
        bgem.text(obj.blue * cost);
        pgem.text(obj.purple * cost);
        cot.show();
    },
    /*宝石倍数*/
    gemMul: function (obj) {
        cot.hide();
        mul2.text(obj.red ? obj.red * cost / 1000 * 2 + 'k' : '2倍');
        mul3.text(obj.green ? obj.green * cost / 1000 * 3 + 'k' : '3倍');
        mul4.text(obj.blue ? obj.blue * cost / 1000 * 4 + 'k' : '4倍');
        mul30.text(obj.purple ? obj.purple * cost / 1000 * 30 + 'k' : '30倍');
        cot.show();
    },
    /*宝石数量重置*/
    gemCashReset: function () {
        render.gemConut({
            red: 0,
            green: 0,
            blue: 0,
            purple: 0
        });
        render.gemMul({
            red: 0,
            green: 0,
            blue: 0,
            purple: 0
        });
    },
    /*渲染宝石界面*/
    currentRoundGem: function (round) {
        var _dom = "";
        var _rLen = round.length;
        for (var i = 0; i < _rLen; i++) {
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
    },
    /*倒计时*/
    timeDown: function (time) {
        countDown.text(time);
        if (time <= 0) {
            return false;
        }
        time--;
        setTimeout(arguments.callee, 1000, time);
    },
    /*最后一局倒计时*/
    fintimeDown: function (time) {
        timecalem.text(time + 's');
        if (time <= 0) {
            timecal.hide();
            return false;
        }
        time--;
        setTimeout(arguments.callee, 1000, time);
    },
    /*改变状态*/
    changeStatus: function (status) {
        switch (parseInt(status)) {
            case 0:
                getPep();
                getGem.hide();
                ngetGem.hide();
                countDownP.show();
                gemBtn.on('tap', gemTap).removeClass('jewelbg-disable');
                stAni.removeClass('fadeIn_stone');
                break;
            case 1:
                getGem.hide();
                ngetGem.hide();
            case 2:
                countDownP.hide();
                gemBtn.off('tap').addClass('jewelbg-disable');
                break;
        }
    },
    /*初始化宝石位置及样式*/
    initGem: function () {
        jewelBg.attr('class', 'i-jewel').css({
            left: 0,
            top: 0,
            height: '210px',
            width: '210px',
            backgroundSize: '50%'
        });
    },
    /*随机产生切割方式*/
    randomCut: function () {
        var _type,
                _ran = Math.random() * 3;
        aniLight.attr('class', 'ani_light');
        switch (true) {
            case 3 > _ran && _ran >= 2:
                _type = 'ani_light_center';
                break;
            case 2 > _ran && _ran >= 1:
                _type = 'ani_light_right';
                break;
            case 1 > _ran && _ran >= 0:
                _type = 'ani_light_left';
                break;
            default:
                _type = 'ani_light_center';
                break;
        }
        aniLight.addClass(_type);
        stAni.addClass('ani');
    },
    /*统计本轮各种宝石数量*/
    calThisRound: function (_round) {
        var _thisround = [0, 0, 0, 0],
                _roundLen = _round.length;
        for (var i = 0; i < _roundLen; i++) {
            switch (_round[i]) {
                case '1':
                    _thisround[0] += 1;
                    break;
                case '2':
                    _thisround[1] += 1;
                    break;
                case '3':
                    _thisround[2] += 1;
                    break;
                case '4':
                    _thisround[3] += 1;
                    break;
            }
        }
        render.thisRoundCount(_thisround);
    }
};

/*宝石投注*/
var gemTap = function () {
    var _turn, _myturn,
            _cid = $(this).attr('data-typeId');
    gemBtn.off('tap');
    quizPop.show();
    /*投注请求*/
    $.ajax({
        url: config.gemTap,
        type: "get",
        dataType: "json",
        data: {
            clickid: _cid,
            roundid: roundId,
            turnid: turnId
        },
        success: function (data) {
            var _crystal;
            _turn = data.turn;
            _crystal = data.crystal;
            _myturn = data.myturn;
            quizPop.hide();
            switch (data.r) {
                case 0:
                    Ani.gemTap(parseInt(_cid));
                    render.gemConut({
                        red: _myturn[1] || 0,
                        green: _myturn[2] || 0,
                        blue: _myturn[3] || 0,
                        purple: _myturn[4] || 0
                    });
                    render.gemAllConut({
                        red: _turn[1] || 0,
                        green: _turn[2] || 0,
                        blue: _turn[3] || 0,
                        purple: _turn[4] || 0
                    });
                    render.gemMul({
                        red: _myturn[1] || 0,
                        green: _myturn[2] || 0,
                        blue: _myturn[3] || 0,
                        purple: _myturn[4] || 0
                    });
                    rBtn.addClass('btn-1').removeClass('btn-3');
                    if (isGemHint) {
                        gemTapHint.show();
                    }
                    location.href = config.refresh;
                    gemRem.text(_crystal);
                    break;
                case 1:
                case 2:
                    errPop.find('p').text(data.rd);
                    errPop.show();
                    setTimeout(function () {
                        errPop.hide();
                    }, 600);
                    break;
                case 3:
                    popTip(data.rd);
                    dataRender();
                    break;
                case -1:
                    maxGemNum.show();
                    setTimeout(function () {
                        maxGemNum.hide();
                    }, 600);
                    break;
                default:
                    popTip(data.rd);
            }
            gemBtn.on('tap', gemTap);
        },
        error: function () {
            quizPop.hide();
            gemBtn.on('tap', gemTap);
            popTip('网络不好，请稍后再试');
        }
    });
};

/*获得用户水晶数量*/
var getPep = function () {
    $.ajax({
        url: config.getPep,
        type: "get",
        dataType: "json",
        data: {},
        success: function (data) {
            switch (data.r) {
                case 0:
                    _crystal = data.crystal;
                    gemRem.text(_crystal);
                    break;
                default:
                    console.log(data.rd);
            }
        },
        error: function (err) {
            console.log(err);
        }
    });
};

/*获得宝石总数统计*/
var getGemCount = function () {
    if (status == 0) {
        $.ajax({
            url: config.getData,
            type: "get",
            dataType: "json",
            data: {},
            success: function (data) {
                switch (data.r) {
                    case 0:
                        sumGem = data.turn;
                        render.gemAllConut({
                            red: sumGem[1] || 0,
                            green: sumGem[2] || 0,
                            blue: sumGem[3] || 0,
                            purple: sumGem[4] || 0
                        });
                        break;
                }
            },
            error: function (err) {
                console.log(err);
            }
        });
    }
};

/*重置*/
var reset = function () {
    if (rBtn.hasClass('btn-1')) {
        $.ajax({
            url: config.reset,
            type: "get",
            dataType: "json",
            data: {
                roundid: roundId,
                turnid: turnId
            },
            success: function (data) {
                var _crystal;
                _crystal = data.crystal;
                switch (data.r) {
                    case 0:
                        sumGem = data.turn;
                        render.gemAllConut({
                            red: sumGem[1] || 0,
                            green: sumGem[2] || 0,
                            blue: sumGem[3] || 0,
                            purple: sumGem[4] || 0
                        });
                        render.gemCashReset();
                        gemRem.text(_crystal);
                        rBtn.addClass('btn-3').removeClass('btn-1');
                        location.href = config.refresh;
                        break;
                    default:
                        popTip(data.rd);
                }
            },
            error: function () {
                popTip('重置失败，请重试');
            }
        });
    }
};

/*动画效果*/
var Ani = {
    /*大奖跑马灯效果*/
    info: function (time) {
        cir.show();
        var _cirW = parseInt(stageWait.css('width'));
        $('head style').eq(0).text(
                '.handler-notice-pbox{ -webkit-animation:roll_p 10s linear both;}' +
                '@-webkit-keyframes roll_p{' +
                '0%{-webkit-transform:translateX(100%);}' +
                '100%{-webkit-transform:translateX(' + (-_cirW) + 'px);}' +
                '}');
        setTimeout(function () {
            stage.animate({
                top: 0
            }, 300, 'ease-out');
            stageInfo.text('请点击你认为会切出的宝石种类');
            cir.hide();
        }, 10000);
    },
    /*宝石动画下注*/
    gemTap: function (id) {
        switch (id) {
            case 1:
                rnb.show();
                setTimeout(function () {
                    rnb.hide();
                }, 2000);
                break;
            case 2:
                gnb.show();
                setTimeout(function () {
                    gnb.hide();
                }, 2000);
                break;
            case 3:
                bnb.show();
                setTimeout(function () {
                    bnb.hide();
                }, 2000);
                break;
            case 4:
                pnb.show();
                setTimeout(function () {
                    pnb.hide();
                }, 2000);
                break;
        }
    },
    /*最后一局移除水晶动画效果*/
    remove: function () {
        var _liBox = $('ul.gamelist li');
        var _i = _liBox.length;
        var _time = 40;
        render.initGem();
        setTimeout(function () {
            _liBox[_i - 1].remove();
            if (_i === 1) {
                return false;
            }
            _i--;
            setTimeout(arguments.callee, _time);
        }, _time);
    },
    /*宝石飞入动画效果*/
    gem: function (turnId, gemNum, myturn) {
        var _line, _row,
                end = 0;
        if (turnId <= 24) {
            if (turnId % 6 === 0) {
                end = 1;
            }
            _row = Math.ceil(turnId / 6);
            _line = turnId % 6 + 4 + end * 6;
        } else {
            if ((turnId - 24) % 10 === 0) {
                end = 1;
            }
            _row = Math.ceil((turnId - 24) / 10) + 4;
            _line = (turnId - 24) % 10 + end * 10;
        }
        jewelBg.animate({
            left: (_line - 1) * 48 + 14,
            top: (_row - 1) * 48 + 11,
            height: '46px',
            width: '46px',
            backgroundSize: '100%'
        }, 1000, 'ease-out', function () {
            setTimeout(function () {
                if (gemNum === 0) {
                    if (myturn[1] !== 0 || myturn[2] !== 0 || myturn[3] !== 0 || myturn[4] !== 0) {
                        tipResult.text('很遗憾，您没有获得收益');
                    } else {
                        tipResult.text('真可惜，您没有参与本局游戏');
                    }
                    ngetGem.show();
                } else {
                    getGem.show();
                    getGem.find('em').text(gemNum);
                }
                stAni.removeClass('ani').addClass('fadeIn_stone');
                if (turnId === 84) {
                    render.fintimeDown(60);
                    timecal.show();
                    setTimeout(Ani.remove, 1000);
                }
            }, 1000);
        });
    }
};

/*错误提示框*/
var popTip = function (msg) {
    popid.find('p.text_cent').html(msg);
    popid.show();
};

/*app登录态重写*/
var loseSession = function (name, r, callFn) {
    var _count = sessionStorage.getItem(name);
    if (!_count || _count - 0 < 10) {
        _count ? sessionStorage.setItem(name, _count - 0 + 1) : sessionStorage.setItem(name, 1);
        location.href = config.wtcok;
        setTimeout(callFn, 300);
    } else {
        popTip('网络不好，请稍后再试');
    }
};

/*写cookie*/
var setCookie = function (name, value, daysToLive) {
    var _cookie = name + "=" + encodeURIComponent(value);
    if (typeof daysToLive === "number") {
        _cookie += ";max-age=" + (daysToLive * 60 * 60 * 24);
    }
    document.cookie = _cookie;
};

/*得到cookie*/
var getCookie = function (name) {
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
};

/*页面加载时数据渲染*/
var dataRender = function () {
    $.ajax({
        url: config.getData,
        type: "get",
        dataType: "json",
        data: {},
        success: function (data) {
            switch (data.r) {
                case 0:
                    var _topData, _roundLen, _godNum, _useridLen, _rid, _tid, _round, _dLeft, _myturn,
                            _useridList = "";
                    status = parseInt(data.status);
                    _rid = parseInt(data.roundid);
                    _tid = parseInt(data.turnid);
                    _round = data.round;
                    _roundLen = _round.length;
                    _myturn = data.myturn;
                    sumGem = data.turn;
                    lsround = data.lastround;
                    cost = data.cost;
                    /*如果轮数改变了那么更新上一轮总的数据*/
                    if (roundId !== _rid) {
                        render.lastRoundCount({
                            red: lsround[1],
                            green: lsround[2],
                            blue: lsround[3],
                            purple: lsround[4]
                        });
                        roundId = _rid;
                    }
                    if (turnId !== _tid) {
                        /*如果状态2进入,那么少显示一个水晶*/
                        if (status == 2) {
                            round = _round.substring(0, _roundLen - 1);
                        } else {
                            round = _round;
                        }
                        turnId = _tid;
                        render.currentRoundGem(round);
                        isRe = true;
                        render.calThisRound(_round);
                    }
                    render.changeStatus(status);
                    switch (parseInt(status)) {
                        case 0:
                            /*给出一个left最小值，保证2个情况，1：状态0的情况下不重复请求数据，2：状态2的情况下跑完全部动画才刷新到状态0*/
                            _dLeft = data.left >= 3 ? parseInt(data.left) : 3;
                            waitCut.hide();
                            setTimeout(dataRender, _dLeft * 1000);
                            /*判断防止二次更新数据*/
                            if (!isTimeDown) {
                                isTimeDown = true;
                                render.timeDown(_dLeft);
                            }
                            render.initGem();
                            /*如果用户未下注过。那么重置按钮不绑定事件。直接灰掉*/
                            if (_myturn[1] !== 0 || _myturn[2] !== 0 || _myturn[3] !== 0 || _myturn[4] !== 0) {
                                rBtn.addClass('btn-1').removeClass('btn-3');
                            }
                            break;
                        case 1:
                            isTimeDown = false;
                            waitCut.show();
                            stageInfo.text('即将切原石，请等待');
                            /*循环状态直到状态2*/
                            setTimeout(dataRender, 3000);
                            rBtn.removeClass('btn-1').addClass('btn-3');
                            break;
                        case 2:
                        case -2:
                            _dLeft = data.left >= 5 ? parseInt(data.left) : 5;
                            isTimeDown = false;
                            if (isRe) {
                                _topData = data.top;
                                /*判断是否存在top，若不存在则随机产生一个mid，存在则判断是否存在多个mid若存在则输出所有mid*/
                                userid = _topData.minerid || "";
                                _useridLen = userid.length;
                                _godNum = _topData.god || "";
                                if (_useridLen > 1) {
                                    for (var i = 0; i < _useridLen; i++) {
                                        _useridList += ',' + userid[i];
                                    }
                                    _useridLen = _useridList.length;
                                    _useridList = _useridList.substring(1, _useridLen);
                                } else {
                                    _useridList = userid[0] || "";
                                }
                                render.randomCut();
                                waitCut.hide();
                                /*根据开奖结果添加水晶样式*/
                                setTimeout(function () {
                                    switch (data.chess) {
                                        case 1:
                                            jewelBg.addClass('i-jewel-red');
                                            break;
                                        case 2:
                                            jewelBg.addClass('i-jewel-green');
                                            break;
                                        case 3:
                                            jewelBg.addClass('i-jewel-blue');
                                            break;
                                        case 4:
                                            jewelBg.addClass('i-jewel-purple');
                                            break;
                                    }
                                    /*水晶飞入动画*/
                                    setTimeout(function () {
                                        Ani.gem(turnId, data.my, _myturn);
                                        /*显示获奖信息代替状态栏*/
                                        setTimeout(function () {
                                            stage.animate({
                                                top: -46
                                            }, 300, 'ease-out', function () {
                                                stageWait.html('恭喜矿主ID：<em>' + _useridList + '</em>获得本局最高奖励<em>' + _godNum + '</em>水晶');
                                                Ani.info();
                                                getPep();
                                            });
                                        }, 3000);
                                        render.calThisRound(_round);
                                    }, 700);
                                }, 1800);
                                rBtn.removeClass('btn-1').addClass('btn-3');
                                location.href = config.refresh;
                                isRe = false;
                            }
                            /*判断是否系统维护中*/
                            if (status == -2) {
                                setTimeout(function () {
                                    popTip('系统正在维护中');
                                    setTimeout(dataRender, 5000);
                                }, _dLeft * 1000);
                            } else {
                                setTimeout(dataRender, _dLeft * 1000);
                            }
                            break;
                        default:
                            popTip(data.rd);
                    }
                    render.gemAllConut({
                        red: sumGem[1] || 0,
                        green: sumGem[2] || 0,
                        blue: sumGem[3] || 0,
                        purple: sumGem[4] || 0
                    });
                    render.gemConut({
                        red: _myturn[1] || 0,
                        green: _myturn[2] || 0,
                        blue: _myturn[3] || 0,
                        purple: _myturn[4] || 0
                    });
                    render.gemMul({
                        red: _myturn[1] || 0,
                        green: _myturn[2] || 0,
                        blue: _myturn[3] || 0,
                        purple: _myturn[4] || 0
                    });
                    break;
                case -501:
                case 131: // useid失效
                case 132: // sessionid失效
                case 133: // origin失效
                    loseSession('ss_gem_count', data.r, dataRender);
                    break;
                default:
                    popTip(data.rd);
                    setTimeout(dataRender, 5000);
            }
        },
        error: function () {
            popTip('网络不好，请稍后再试');
            setTimeout(dataRender, 5000);
        }
    });
};
dataRender();

/*宝石下注提示隐藏tap*/
gemTBtn.on('tap', function () {
    if (($("p.g-lblbox input[type='checkbox']").is(':checked'))) {
        setCookie('gemCash', true, 365);
        isGemHint = false;
        gemTBtn.off('tap');
    }
    gemTapHint.hide();
});

/*错误提示框隐藏并且重新刷新数据*/
errHide.on('tap', function () {
    popid.hide();
});

rBtn.on('tap', reset);

$('.close-btn').on('tap', function () {
    getGem.hide();
    ngetGem.hide();
})

/*规则tap*/
$('a.rulelink').on('tap', function () {
    helpHint.show();
    /*隐藏规则tap*/
    helpHintBtn.on('tap', function () {
        helpHint.hide();
        helpHintBtn.off('tap');
    });
});

(function () {
    var gemCash = getCookie('gemCash'),
            gemHelp = getCookie('gemHelp'),
            a = document.getElementsByTagName('a'),
            aLen = a.length;
    /*本地存储点击状态*/
    if (!gemCash) {
        isGemHint = true;
    }

    setInterval(getGemCount, 5000);

    /*本地存储帮助界面展示装态*/
    if (!gemHelp) {
        setCookie('gemHelp', true, 365);
        helpHint.show();
        /*隐藏规则tap*/
        helpHintBtn.on('tap', function () {
            helpHint.hide();
            helpHintBtn.off('tap');
        });
    }

    /*a标签 active样式*/
    for (var i = 0; i < aLen; i++) {
        a[i].addEventListener('touchstart', function () {}, false);
    }

    window.location.href = 'crystalcmd://settitle/?title=宝石猜猜'; // 设置标题
})();

window.common = {
    action: {
        slideBack: function () {
            var url = location.href,
                    menu = url.indexOf('&menu=') !== -1 ? url.slice(url.indexOf('&menu=') + 6) : '';
            location.href = menu ? menu : 'crystalcmd://closeWebview/';
        }
    }
};
