var roundId, turnId, round, sumGem, iTot, isGemHint, lsround, isRe, isTimeDown, sta, isNewV, gamename, rankType, rankTiIn, timeLft,
        typeId = 1,
        supmul = 40,
        turncost = 10,
        mycrypto = 0,
        turnDefault = 10,
        turnMax = 100,
        turnMin = 0.5,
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
        // rBtn = $('a.reBtn'),
        gemBtn = $('a.jewelbg'),
        quizPop = $('div.pop-loading'),
        jewelBg = $('div.cutstone .i-jewel'),
        helpHint = $('div.helpHint'),
        helpHintBtn = helpHint.find('a.helpHintBtn'),
        // gemTapHint = $('#quiz-pop-bg'),
        gemTBtn = $('a.quiz-pop-bg-btn'),
        gemMy = $('a.quiz-pop-bg-my'),
        getGem = $('div.getGem'),
        ngetGem = $('div.ngetGem'),
        waitCut = $('p.waitCut'),
        awardPic = $('i.miyinpic'),
        stage = $('div.stage'),
        cir = stage.find('div.handler-notice-pbox'),
        stageWait = stage.find('p.stageWait'),
        textNotice = $('#text_notice'),
        stageInfo = stage.find('p.stageInfo'),
        countDownP = $('p.countDown'),
        poolamount = $('span.header-pool-num'),
        countDown = $('p.countDown em'),
        maxGemNum = $('div.maxGemNum'),
        gemRem = $('#text_balance'),
        // gemRem = $('span.quiz-sumbox em'),
        aniLight = $('div.ani_light'),
        errPop = $('div.errPop'),
        errHide = $('a.err-hide'),
        popid = $('#quiz-pop'),
        myrecharge = $('#myrecharge'),
        tipResult = $('#tipResult'),
        timecal = $('p.timecal'),
        timecalem = timecal.find('em'),
        rankLast = $('.quiz-rank-tit-txt1'),
        rankTime = $('.quiz-rank-tit-txt2'),
        luckyPrizeC = $('#luckyPrizeC');

/*配置信息*/
var ua = navigator.userAgent.toLowerCase(), gamename = 'mineraward';

var config = {
    reset: "/" + gamename + "/jewel/reset", //重置下注接口
    gemTap: "/" + gamename + "/jewel/click", //下注接口
    getData: "/" + gamename + "/jewel/info", //获得各种信息接口
    getPep: "/" + gamename + "/jewel/crypto", //单独获取用户资产
    getPay: "/" + gamename + "/jewel/pay", //充值
    getWithdraw: "/" + gamename + "/jewel/withdraw", //提现
    getUserinfo: "/" + gamename + "/jewel/get-userinfo", //获取用户信息
};

var oTimeout = {
    getData: null,
    timeDown: null,
};

//在页面未加载完毕之前显示的loading Html自定义内容
var _LoadingHtml = '<div id="loadingDiv" style="display: none; ">\n\
<div id="over" style=" position: absolute;top: 0;left: 0; width: 100%;height: 100%; background-color: #f5f5f5;opacity:0.5;z-index: 1000;"></div>\n\
<div id="layout" style="position: absolute;top: 50%; left: 50%;width: 20%; height: 20%;  z-index: 1001;text-align:center;"><img src="/img/kcv3/gemquiz/loading.gif" /></div>\n\
</div>';
//呈现loading效果
document.write(_LoadingHtml);

//移除loading效果
function completeLoading() {
    $("#loadingDiv").hide();
}
//展示loading效果
function showLoading() {
    $("#loadingDiv").show();
}

document.addEventListener('visibilitychange', function () { //浏览器切换事件
    if (document.visibilityState == 'hidden') { //状态判断
    } else {
        showLoading();
        dataRender(completeLoading);
    }
});

(function () {
    var zoomH = $(window).height() * 0.8 / 1334, zoomW = $(window).width() / 750;
    /*缩放*/
    $('div.quiz,div.g-popwp').css({
        "-webkit-transform-origin": "top left",
        "-webkit-transform": "scale(" + zoomW + ")",
        "height": 1334,
        "width": 750,
    });
    // $('#quiz-GG').show();
    $('#turn_cost').text(turnDefault);
})();

/*页面渲染*/
var render = {
    poolAmount: function (obj) {
        var balance = parseFloat(obj.pool).toFixed(2);
        balance < 1000000 ? poolamount.text(balance) : poolamount.text((balance / 10000).toFixed(4) + '万 ');
    },
    /*上一轮统计矿石数量*/
    lastRoundCount: function (obj) {
        roc.hide();
        lsr.text(obj.red);
        lsg.text(obj.green);
        lsb.text(obj.blue);
        lsp.text(obj.purple);
        roc.show();
    },
    /*本轮统计矿石数量*/
    thisRoundCount: function (obj) {
        toc.hide();
        tsr.text(obj.red);
        tsg.text(obj.green);
        tsb.text(obj.blue);
        tsp.text(obj.purple);
        toc.show();

    },
    /*所有用户投注矿石数量*/
    gemAllConut: function (obj) {
        alc.hide();
        obj.red < 1000000 ? rjw.text(obj.red) : rjw.text((obj.red / 10000).toFixed(2) + '万');
        obj.green < 1000000 ? gjw.text(obj.green) : gjw.text((obj.green / 10000).toFixed(2) + '万');
        obj.blue < 1000000 ? bjw.text(obj.blue) : bjw.text((obj.blue / 10000).toFixed(2) + '万');
        obj.purple < 1000000 ? pjw.text(obj.purple) : pjw.text((obj.purple / 10000).toFixed(2) + '万');
        alc.show();
    },
    /*当前用户投注矿石数量*/
    gemConut: function (obj) {
        obj.red === 0 ? rli.removeClass('actived') : rli.addClass('actived');
        obj.green === 0 ? gli.removeClass('actived') : gli.addClass('actived');
        obj.blue === 0 ? bli.removeClass('actived') : bli.addClass('actived');
        obj.purple === 0 ? pli.removeClass('actived') : pli.addClass('actived');
        cot.hide();
        rgem.text(obj.red);
        ggem.text(obj.green);
        bgem.text(obj.blue);
        pgem.text(obj.purple);
        cot.show();
    },
    /*矿石倍数*/
    gemMul: function (obj) {
        cot.hide();
        mul2.text(obj.red > 0 ? (obj.red > 10000 ? (obj.red / 10000 * 2).toFixed(2) + '万' : obj.red * 2) : '2倍');
        mul3.text(obj.green > 0 ? (obj.green > 10000 ? (obj.green / 10000 * 3).toFixed(2) + '万' : obj.green * 3) : '3倍');
        mul4.text(obj.blue > 0 ? (obj.blue > 10000 ? (obj.blue / 10000 * 6).toFixed(2) + '万' : obj.blue * 6) : '6倍');
        mul30.text(obj.purple > 0 ? (obj.purple > 10000 ? (obj.purple / 10000 * 50).toFixed(2) + '万' : obj.purple * 50) : '50倍');
        cot.show();
    },
    /*渲染矿石界面*/
    currentRoundGem: function (round) {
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
    },
    /*倒计时*/
    timeDown: function (time) {
        clearTimeout(oTimeout.timeDown);
        if (timeLft - time < 1) {
            time = timeLft;
        }
        countDown.text(time);
        if (time <= 0) {
            return false;
        }
        time--;
        timeLft = time;
        oTimeout.timeDown = setTimeout(render.timeDown, 1000, time);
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
    changeStatus: function (sta) {
        switch (sta) {
            case 0:
                getPep();
                getGem.hide();
                ngetGem.hide();
                countDownP.show();
                stAni.removeClass('fadeIn_stone');
                break;
            case 1:
                getGem.hide();
                ngetGem.hide();
            case 2:
                countDownP.hide();
                break;
        }
    },
    /*初始化矿石位置及样式*/
    initGem: function () {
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
    /*统计本轮各种矿石数量*/
    calThisRound: function (_round) {
        render.thisRoundCount(_round);
    },
};

/*矿石投注*/
var gemTap = function (_typeid) {
    var _turn, _myturn,
            _cid = _typeid;
    quizPop.show();
    /*投注请求*/
    $.ajax({
        url: config.gemTap,
        type: "post",
        dataType: "json",
        data: {
            clickid: _cid,
            roundid: roundId,
            turnid: turnId,
            crypto: turncost,
        },
        success: function (ret) {
            var _crypto, data = ret.data;
            _turn = data.turn;
            _crypto = data.crypto;
            _myturn = data.myturn;
            quizPop.hide();
            switch (ret.r) {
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
                    updateGemNum(_crypto);
                    break;
                    /*本局结束*/
                case 1:
                /*正在切割*/
                case 2:
                    errPop.find('p').text(ret.rd);
                    errPop.show();
                    setTimeout(function () {
                        errPop.hide();
                    }, 600);
                    break;
                    /*本局结束*/
                case 3:
                    popTip(ret.rd);
                    dataRender();
                    break;
                    /*投注次数达到上限*/
                case - 1:
                    maxGemNum.find('#maxmet p').text(ret.rd);
                    maxGemNum.show();
                    setTimeout(function () {
                        maxGemNum.hide();
                    }, 600);
                    break;
                    /*余额不足*/
                case - 2:
                    myrecharge.show();
                    break;
                default:
                    popTip(ret.rd);
            }
        },
        error: function () {
            quizPop.hide();
            popTip('网络不好，请稍后再试');
        }
    });
};

/*获得用户水晶数量*/
var getPep = function () {
    $.ajax({
        url: config.getPep,
        type: "post",
        dataType: "json",
        data: {},
        success: function (ret) {
            var data = ret.data;
            switch (ret.r) {
                case 0:
                    mycrypto = data.crypto;
                    updateGemNum(mycrypto);
                    break;
                default:
                    console.log(ret.rd);
            }
        },
        error: function (err) {
            console.log(err);
        }
    });
};

/*动画效果*/
var Ani = {
    /*大奖跑马灯效果*/
    info: function (time) {
    },
    /*矿石动画下注*/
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
    /*矿石飞入动画效果*/
    gem: function (turnId, gemNum, myturn, result) {
        var _line, _row, end = 0;
        if (gemNum === 0) {
            if (myturn[1] !== 0 || myturn[2] !== 0 || myturn[3] !== 0 || myturn[4] !== 0) {
                tipResult.text('很遗憾，您没有获得收益');
            } else {
                tipResult.text('真可惜，您没有参与本局游戏');
            }
            $('#ngetImg').css({'background-image': 'url(/img/kcv3/gemquiz/icon_guess' + result + '.png?v=1)'});
            ngetGem.show();
        } else {
            getGem.show().find('em').text(parseFloat(gemNum));
            awardPic.css({'background-image': 'url(/img/kcv3/gemquiz/icon_guess' + result + '.png?v=1)'});
        }
    }
};

/*错误提示框*/
var popTip = function (msg) {
    popid.find('p.text_cent').html(msg);
    popid.show();
};

/*写cookie*/
var setCookie = function (name, value, daysToLive) {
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
var dataRender = function (callback) {
    clearTimeout(oTimeout.getData);
    $.ajax({
        url: config.getData,
        type: "post",
        dataType: "json",
        data: {},
        success: function (ret) {
            switch (ret.r) {
                case 0:
                    var _topData, _roundLen, _godNum, _useridLen, _rid, _tid, _round, _dLeft, _myturn,
                            _useridList = "", data = ret.data, _result;
                    sta = parseInt(data.status);
                    _rid = parseInt(data.roundid);
                    _tid = parseInt(data.turnid);
                    _round = data.round;
                    _roundLen = _round.length;
                    _myturn = data.myturn;
                    _result = data.chess;
                    sumGem = data.turn;
                    lsround = data.lastround;
                    tsround = data.thisround;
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
                        round = _round;
                        turnId = _tid;
                        isRe = true;
                        render.currentRoundGem(round);
                        render.calThisRound({
                            red: tsround[1],
                            green: tsround[2],
                            blue: tsround[3],
                            purple: tsround[4]
                        });
                    }
                    render.changeStatus(sta);
                    switch (sta) {
                        case 0:
                            /*给出一个left最小值，保证2个情况，1：状态0的情况下不重复请求数据，2：状态2的情况下跑完全部动画才刷新到状态0*/
                            _dLeft = parseInt(data.left);
                            waitCut.hide();
                            oTimeout.getData = setTimeout(dataRender, _dLeft * 1000);
                            /*判断防止二次更新数据*/
                            //if (!isTimeDown || isRe) {
                            if (isRe) {
                                timeLft = _dLeft;
                            }
                            isTimeDown = true;
                            render.timeDown(_dLeft);
                            //}
                            render.initGem();
                            break;
                        case 1:
                            isTimeDown = false;
                            waitCut.show();
                            stageInfo.text('即将挖到矿石，请等待');
                            /*循环状态直到状态2*/
                            oTimeout.getData = setTimeout(dataRender, 3000);
                            break;
                        case 2:
                        case - 2:
                            _dLeft = data.left >= 5 ? parseInt(data.left) : 5;
                            isTimeDown = false;
                            if (isRe) {
                                _topData = data.top || {};
                                userid = _topData.minerid || "";
                                _useridLen = userid.length;
                                _godNum = _topData.god || 0;
                                if (_useridLen > 1) {
                                    // for (var i = 0; i < _useridLen; i++) {
                                    //     _useridList += ',' + userid[i];
                                    // }
                                    // _useridLen = _useridList.length;
                                    // _useridList = _useridList.substring(1, _useridLen);
                                    _useridList = userid[0] + '等' + _useridList.length + '人';
                                } else {
                                    _useridList = userid[0] || "";
                                }
                                render.randomCut();
                                waitCut.hide();
                                /*根据开奖结果添加水晶样式*/
                                setTimeout(function () {
                                    Ani.gem(turnId, data.my, _myturn, _result);
                                    if (parseFloat(_godNum) > 0.01) {
                                        textNotice.html('恭喜：<em>' + _useridList + '</em>获得本局最高奖励<em>' + parseFloat(_godNum) + '' + '</em>GXC');
                                    } else {
                                        textNotice.html('上局无人猜中');
                                    }
                                }, 1800);
                                isRe = false;
                            }
                            /*判断是否系统维护中*/
                            if (sta === -2) {
                                oTimeout.getData = setTimeout(function () {
                                    popTip('系统正在维护中');
                                    oTimeout.getData = setTimeout(dataRender, 5000);
                                }, _dLeft * 1000);
                            } else {
                                oTimeout.getData = setTimeout(dataRender, _dLeft * 1000);
                            }
                            break;
                        default:
                            popTip(ret.rd);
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
                    render.poolAmount({pool: data.pool || 0});
                    break;
                case - 501:
                case 403: // useid失效
                case 132: // sessionid失效
                case 133: // origin失效
                    if (typeof BlockCity !== "undefined")
                        window.location.href = "https://sosbtc.com/blockcity/auth/authorize";
                    break;
                default:
                    popTip(ret.rd);
                    oTimeout.getData = setTimeout(dataRender, 5000);
            }
            if (typeof callback === "function") {
                // Call it, since we have confirmed it is callable
                callback();
            }
        },
        error: function () {
            popTip('网络不好，请稍后再试');
            oTimeout.getData = setTimeout(dataRender, 5000);
            if (typeof callback === "function") {
                // Call it, since we have confirmed it is callable
                callback();
            }
        }
    });
};

$(document).ready(function () {
    dataRender();
});
//dataRender();

/*错误提示框隐藏并且重新刷新数据*/
errHide.on('click', function () {
    popid.hide();
});

$('#nCharge,#yCharge').on('click', function () {
    myrecharge.hide();
});

//关闭获奖界面//
$('.close-btn').on('click', function () {
    getGem.hide();
    ngetGem.hide();
});

//规则
$('#btn_rule').on('click', function () {
    helpHint.show();
    /*隐藏规则tap*/
    helpHintBtn.on('click', function () {
        helpHint.hide();
        helpHintBtn.off('click');
    });
});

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

function getURLP(name) {
    var url = window.location.search,
            reg = new RegExp('[\\?&]' + name + '=([^&]*)'),
            v = url.match(reg);
    return v === null ? null : v[1];
}

function updateGemNum(num) {
    var balance = parseFloat(num);
    var gemtext = balance < 1000000 ? (balance) : ((balance / 10000).toFixed(4).toString() + '万 ');
    gemRem.text(gemtext);
}

function judCash() {
    chooseGems(this);
}

function chooseGems(btn) {
    typeId = $(btn).attr('data-typeid');
    updateGemsTtnStyle(btn);
}

function updateGemsTtnStyle(btn) {
    gemBtn.attr('class', 'jewelbg');
    $(btn).addClass(' jewelbg-on');
}

function renderTurnCost() {
    $('#turn_cost').text(turncost);
}

function setTurnDouble() {
    turncost = turncost * 2;
    if (turncost > turnMax) {
        turncost = turnMax;
    }
    turncost = turncost.toFixed(2)
    renderTurnCost();
}

function setTurnAdd() {
    turncost = parseFloat(turncost) + 1;
    if (turncost > turnMax) {
        turncost = turnMax;
    }
    turncost = turncost.toFixed(2)
    renderTurnCost();
}

function setTurnReduce() {
    turncost = turncost - 1;
    if (turncost < turnMin) {
        turncost = turnMin;
    }
    turncost = turncost.toFixed(2)
    renderTurnCost();
}

function setTurnMax() {
    if (turncost > mycrypto) {
        turncost = mycrypto;
    }
    if (turncost > turnMax) {
        turncost = turnMax;
    }
    turncost = turncost.toFixed(2)
    renderTurnCost();
}

function setTurnHalve() {
    turncost /= 2;
    if (turncost < turnMin) {
        turncost = turnMin;
    }
    turncost = turncost.toFixed(2)
    renderTurnCost();
}

function setTurnReset() {
    turncost = turnDefault.toFixed(2)
    renderTurnCost();
}

//充值
function showPaypop() {
    $('#pop_recharge').show();
}

var ischarging = false;
function recharge() {
    var value = $('#input_paynumber').val()
    if (value > 0) {
        //支付
        if (!ischarging && (ischarging = true)) {
            $.ajax({
                url: config.getPay,
                type: "post",
                dataType: "json",
                data: {
                    crypto: value
                },
                success: function (ret) {
                    var data = ret.data;
                    switch (ret.r) {
                        case 0:
                            var trade_no = data.trade_no;
                            BlockCity && BlockCity.choosePay({
                                tradeNo: trade_no,
                                success: function () {
                                    getPep();//支付成功刷新gxc数量
                                    popTip('充值' + value + 'GXC成功，链上处理可能会有3s延迟');
                                    $('#pop_recharge').hide();
                                    ischarging = false;
                                },
                                fail: function (error) {
                                    popTip('支付失败：' + JSON.stringify(error));
                                    ischarging = false;
                                },
                                cancel: function () {
                                    console.log('取消支付');
                                    ischarging = false;
                                }
                            })
                            break;
                        default:
                            popTip(ret.rd);
                    }
                },
                error: function (err) {
                    popTip('支付失败：' + JSON.stringify(err));
                    ischarging = false;
                }
            });
        }
    }
}

//reduce
$('#turn_reduce').on('click', setTurnReduce);
//add
$('#turn_add').on('click', setTurnAdd);
//加倍
$('#turn_double').on('click', setTurnDouble);
//max
$('#turn_max').on('click', setTurnMax);
//1/2
$('#turn_halve').on('click', setTurnHalve);
//重置
$('#turn_reset').on('click', setTurnReset);
//打开充值
$('#yCharge,#btn_openpay').on('click', showPaypop);
//关闭充值弹层
$('#btn_closerechargepop').on('click', function () {
    $('#pop_recharge').hide();
});
//投入
$('#btn_turn').on('click', function () {
    gemTap(typeId);
});
//分享
$('#btn_share').on('click', function () {
    // BlockCity && BlockCity.callShare({
    //     contentType: 2, // contentType: 0分享文字，1分享图片，2分享网页;
    //     sceneType: 0, // sceneType:0 代表分享到微信好友，1代表微信朋友圈;
    //     title: '幸运矿工', // 分享标题
    //     shareDes: '幸运矿工，看看哪个矿工挖到矿石了', // 分享描述
    //     url: 'http://sosbtc.com/index.php/mineraward/jewel/gemquiz?v=1', // 分享URL
    //     thumbUrl: 'http://sosbtc.com/index.php/img/kcv3/gemquiz/icon.png', // 分享缩略图
    //     success: function () {
    //         alert('分享成功');
    //     },
    //     fail: function (error) {
    //         alert('分享失败: ' + JSON.stringify(error));
    //     }
    // });
    $('#quiz-share-pop').show();
});
//关闭分享pop
$('#btn_hideshare').on('click', function () {
    $('#quiz-share-pop').hide();
})
//充值
$('#btn_pay').on('click', recharge);

//分享复制

//下注
gemBtn.on('click', judCash);
(function () {
    // getGemCount();
    /*a标签 active样式*/
    for (var i = 0, a = document.getElementsByTagName('a'), aLen = a.length; i < aLen; i++) {
        a[i].addEventListener('touchstart', function () { }, false);
    }
    getPep();
    clipboard = new ClipboardJS('#btn_copyshare');
    clipboard.on('success', function (e) {
        popTip('复制成功');
        $('#quiz-share-pop').hide();
    });
    var imgArr = [];
    var imgLen = 13;
    for (var i = 0; i < imgLen; i++) {
        imgArr.push('/img/kcv3/gemquiz/animate/' + i + '.png');
    }
    loadImage(imgArr, function (newimgArr) {
        animation(document.getElementsByClassName('i-kuanggong')[0], newimgArr);
    });
})();