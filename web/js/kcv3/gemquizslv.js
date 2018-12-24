var roundId, turnId, round, sumGem, iTot, isGemHint, lsround, isRe, isTimeDown, sta, isNewV, gamename, rankType, rankTiIn,
        typeId = 1,
        cost = 5000,
        isSupBet = 0,
        supmul = 40,
        turncost = 100,
        turnMax = 102400,
        turnMin = 100,
        // stageW = '普通模式，单次花费' + cost + '秘银',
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
        gemTapHint = $('#quiz-pop-bg'),
        gemTBtn = $('a.quiz-pop-bg-btn'),
        gemMy = $('a.quiz-pop-bg-my'),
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
        gemRem = $('#text_balance'),
        // gemRem = $('span.quiz-sumbox em'),
        aniLight = $('div.ani_light'),
        errPop = $('div.errPop'),
        errHide = $('a.err-hide'),
        popid = $('#quiz-pop'),
        myrecharge = $('#myrecharge'),
        quizPopMy = $('#quiz-pop-my'),
        tipResult = $('#tipResult'),
        timecal = $('p.timecal'),
        timecalem = timecal.find('em'),
        rankLast = $('.quiz-rank-tit-txt1'),
        rankTime = $('.quiz-rank-tit-txt2'),
        luckyPrizeC = $('#luckyPrizeC'),
        _taskdate = getURLP('_taskdate') || "", // 游戏中心任务参数
        _taskid = getURLP('_taskid') || "", // 游戏中心任务参数
        _taskr = getURLP('_taskr') || ""; // 游戏中心任务参数

/*配置信息*/
var ua = navigator.userAgent.toLowerCase(), gamename = 'mineraward';
//    if (/iphone|ipad|ipod/.test(ua)) {
//        gamename = 'mineraward';    
//        isNewV = (parseInt(getURLP('version')) >= 3)&&(getURLP('version')!='3.0.0');
//    } else if (/android/.test(ua)) {
//        gamename = 'guessjewelsliver'; 
//        isNewV = (parseInt(getURLP('version')) >= 3);
//    } else {
//        gamename = 'guessjewelsliver'; 
//        isNewV = (parseInt(getURLP('version')) >= 3);
//    }
var config = {
    reset: "/index.php/" + gamename + "/jewel/reset", //重置下注接口
    gemTap: "/index.php/" + gamename + "/jewel/click", //下注接口
    getData: "/index.php/" + gamename + "/jewel/info", //获得各种信息接口
    getPep: "/index.php/" + gamename + "/jewel/crystal", //单独获取用户水晶数量接口
    getRank: "/index.php/" + gamename + "/jewel/award",
    wtcok: 'crystalcmd://writecookie/', //重写cookie
    refresh: 'crystalcmd://refreshmain/?close=0'                        //刷新矿场内水晶数量
};

(function () {
    var zoom = $(window).width() / 750,
            winH = $(window).height();
    /*缩放*/
    $('div.quiz,div.g-popwp').css({
        "-webkit-transform-origin": "top left",
        "-webkit-transform": "scale(" + zoom + ")",
        "height": winH / zoom
    });
    // getRankType(0);
    $('#quiz-GG').show();
    gemBtn.on('click', judCash);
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
        obj.red * cost < 1000000 ? rjw.text(obj.red * cost) : rjw.text(obj.red * cost / 10000 + '万');
        obj.green * cost < 1000000 ? gjw.text(obj.green * cost) : gjw.text(obj.green * cost / 10000 + '万');
        obj.blue * cost < 1000000 ? bjw.text(obj.blue * cost) : bjw.text(obj.blue * cost / 10000 + '万');
        obj.purple * cost < 1000000 ? pjw.text(obj.purple * cost) : pjw.text(obj.purple * cost / 10000 + '万');
        alc.show();
    },
    /*当前用户投注宝石数量*/
    gemConut: function (obj) {
        if (obj.red === 0) {
            isSupBet ? obj.red = supmul : obj.red = 1;
            rli.removeClass('actived');
        } else {
            rli.addClass('actived');
        }
        if (obj.green === 0) {
            isSupBet ? obj.green = supmul : obj.green = 1;
            gli.removeClass('actived');
        } else {
            gli.addClass('actived');
        }
        if (obj.blue === 0) {
            isSupBet ? obj.blue = supmul : obj.blue = 1;
            bli.removeClass('actived');
        } else {
            bli.addClass('actived');
        }
        if (obj.purple === 0) {
            isSupBet ? obj.purple = supmul : obj.purple = 1;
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
        mul2.text(obj.red ? obj.red * cost / 10000 * 2 + '万' : '2倍');
        mul3.text(obj.green ? obj.green * cost / 10000 * 3 + '万' : '3倍');
        mul4.text(obj.blue ? obj.blue * cost / 10000 * 6 + '万' : '6倍');
        mul30.text(obj.purple ? obj.purple * cost / 10000 * 50 + '万' : '50倍');
        cot.show();
    },
    /*宝石数量重置*/
    /*    gemCashReset: function() {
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
     },*/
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
    /*排行榜倒计时*/
    ranktimeDown: function (time) {
        var _time = time < 2 ? 2 : time;
        clearInterval(rankTiIn);
        $('#rankTime').text(render.timeFormet(_time));
        rankTiIn = setInterval(function () {
            _time -= 1;
            $('#rankTime').text(render.timeFormet(_time));
            if (_time === 0) {
                $('#rankTime').text('正在统计最终排名');
                clearInterval(rankTiIn);
                return false;
            }
        }, 1000);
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
                gemBtn.off('click').addClass('jewelbg-disable');
                break;
        }
    },
    /*初始化宝石位置及样式*/
    initGem: function () {
        // jewelBg.attr('class', 'i-jewel').css({
        //     left: 0,
        //     top: 0,
        //     height: '210px',
        //     width: '210px',
        //     backgroundSize: '50%'
        // });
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
    },
    /*投注动画数量*/
    cashAni: function (num) {
        rnb.text('+' + num);
        gnb.text('+' + num);
        bnb.text('+' + num);
        pnb.text('+' + num);
    },
    /*超级投注普通投注改变样式*/
    gemConutAni: function (sup) {
        if (sup) {
            if (!rli.hasClass('actived'))
                rgem.text(supmul * cost);
            if (!gli.hasClass('actived'))
                ggem.text(supmul * cost);
            if (!bli.hasClass('actived'))
                bgem.text(supmul * cost);
            if (!pli.hasClass('actived'))
                pgem.text(supmul * cost);
        } else {
            if (!rli.hasClass('actived'))
                rgem.text(cost);
            if (!gli.hasClass('actived'))
                ggem.text(cost);
            if (!bli.hasClass('actived'))
                bgem.text(cost);
            if (!pli.hasClass('actived'))
                pgem.text(cost);
        }
    },
    /*渲染排行榜数据*/
    renderRank: function (data, my, left, myid, isFir) {
        var top1 = $('.quiz-rank-top1 .quiz-rank-detail');
        var top2 = $('.quiz-rank-top2 .quiz-rank-detail');
        var top3 = $('.quiz-rank-top3 .quiz-rank-detail');
        var topList = $('.quiz-rank-list').find('li');
        for (var i = 0; i < data.length; i++) {
            if (data[i].minerid == myid) {
                data[i].minerid = '<em>我自己</em>';
                if (i > 9) {
                    data[9].minerid = '我自己';
                    data[9].income = data[i].income;
                }
            }
        }
        if (data[0] && data[0].minerid === 0) {
            top1.find('dl:first-child dd').html('-');
            top1.find('dl:last-child dd').text('-');
        } else {
            top1.find('dl:first-child dd').html(data[0] ? data[0].minerid : '-');
            top1.find('dl:last-child dd').text(data[0] ? data[0].income : '-');
        }
        if (data[1] && data[1].minerid === 0) {
            top2.find('dl:first-child dd').html('-');
            top2.find('dl:last-child dd').text('-');
        } else {
            top2.find('dl:first-child dd').html(data[1] ? data[1].minerid : '-');
            top2.find('dl:last-child dd').text(data[1] ? data[1].income : '-');
        }
        if (data[2] && data[2].minerid === 0) {
            top3.find('dl:first-child dd').html('-');
            top3.find('dl:last-child dd').text('-');
        } else {
            top3.find('dl:first-child dd').html(data[2] ? data[2].minerid : '-');
            top3.find('dl:last-child dd').text(data[2] ? data[2].income : '-');
        }
        for (var i = 2; i < 10; i++) {
            topList.eq(i - 3).find('.quiz-rank-detail dl:first-child dd').html(data[i] ? (data[i].minerid === 0 ? '-' : data[i].minerid) : '-');
            topList.eq(i - 3).find('.quiz-rank-detail dl:last-child dd').text(data[i] ? (data[i].minerid === 0 ? '-' : data[i].income) : '-');
        }
        luckyPrizeC.find('.quiz-rank-detail dl:first-child dd').html(data[10] ? data[10].minerid : '-');
        luckyPrizeC.find('.quiz-rank-detail dl:last-child dd').text(data[10] ? data[10].income : '-');
        if (typeof left !== 'undefined' && left > 0) {
            render.ranktimeDown(left);
        }
        if (typeof my !== "undefined") {
            rankTime.find('h2').text('我的收益指数：' + my);
            rankLast.find('h2').text('我的收益指数：' + my);
        }
        if (rankType === 0 && isFir) {
            $('#rank').show();
        }
    }
};

/*宝石投注*/
var gemTap = function (_typeid) {
    var _turn, _myturn,
        _cid = _typeid;
    gemBtn.off('click');
    quizPop.show();
    /*投注请求*/
    $.ajax({
        url: config.gemTap,
        type: "get",
        dataType: "json",
        data: {
            clickid: _cid,
            roundid: roundId,
            turnid: turnId,
            super: isSupBet,
            _taskdate: _taskdate,
            _taskid: _taskid,
            _taskr: _taskr
        },
        success: function (ret) {
            var _crystal, data = ret.data;
            _turn = data.turn;
            _crystal = data.crystal;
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
                    // rBtn.addClass('btn-1').removeClass('btn-3');
                    location.href = config.refresh;
                    gemRem.text(_crystal);
                    break;
                    /*本局结束*/
                case 1:
                /*正在切割*/
                case 2:
                    errPop.find('p').text(data.rd);
                    errPop.show();
                    setTimeout(function () {
                        errPop.hide();
                    }, 600);
                    break;
                    /*本局结束*/
                case 3:
                    popTip(data.rd);
                    dataRender();
                    break;
                    /*投注次数达到上限*/
                case - 1:
                    var _cashType;
                    isSupBet ? _cashType = '超级' : _cashType = '普通';
                    maxGemNum.find('#maxmet p').text(_cashType + '模式最高不能超过 400 次');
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
                    popTip(data.rd);
            }
        },
        error: function () {
            quizPop.hide();
            popTip('网络不好，请稍后再试');
        }
    });
};

/*获取排行榜*/
function getRank(type, isFir) {
    var last = (type === 0) ? 0 : 1;
    $.ajax({
        url: config.getRank + '&last=' + last,
        type: 'get',
        dataType: 'json',
        data: {},
        success: function (ret) {
            var data = ret.data;
            switch (ret.r) {
                case 0:
                    render.renderRank(data.top, data.my, data.left, data.myid, isFir);
                    if (last) {
                        $('#luckyPrize').hide();
                        luckyPrizeC.show();
                        $('.quiz-rank-top1 h3').text(data.top[0].award >= 100000000 ? data.top[0].award / 100000000 + ' 亿秘银' : data.top[0].award / 10000 + ' 万秘银');
                        $('.quiz-rank-top2 h3').text(data.top[1].award / 10000 + ' 万秘银');
                        $('.quiz-rank-top3 h3').text(data.top[2].award / 10000 + ' 万秘银');
                        $('.quiz-rank-listbox h3').text(data.top[3].award / 10000 + ' 万秘银');
                        $('#awardRule').text('2.秘银奖励：1名（' + data.top[0].award / 100000000 + '亿）；2名（' + data.top[1].award / 10000 + '万）；3名（' + data.top[2].award / 10000 + '万）；4-10名和幸运奖（每人' + data.top[3].award / 10000 + '万）。');
                        $('.i-prize-num').text(data.top[0].award / 100000000 + '亿秘银');
                        rankLast.show();
                        rankTime.hide();
                    } else {
                        $('#luckyPrize').show();
                        luckyPrizeC.hide();
                        $('.quiz-rank-top1 h3').text('进行中...');
                        $('.quiz-rank-top2 h3').text('进行中...');
                        $('.quiz-rank-top3 h3').text('进行中...');
                        $('.quiz-rank-listbox h3').text('进行中...');
                        $('#awardRule').text('2.秘银奖励：1名（' + data.top[0].will / 100000000 + '亿）；2名（' + data.top[1].will / 10000 + '万）；3名（' + data.top[2].will / 10000 + '万）；4-10名和幸运奖（每人' + data.top[3].will / 10000 + '万）。');
                        $('.i-prize-num').text(data.top[0].will / 100000000 + '亿秘银');
                        rankLast.hide();
                        rankTime.show();
                    }
                    break;
                default:
                    console.log(data.rd);
            }
        },
        error: function (err) {
            console.log(err);
        }
    });
}

/*请求排行榜活动是否开启 参数为1则第一次进入要自动弹出，为0则不自动弹出*/
function getRankType(type) {
    $.ajax({
        url: config.getRank,
        type: 'get',
        dataType: 'json',
        data: {},
        success: function (ret) {
            var data = ret.data;
            var left = data.left;
            rankType = data.r;
            if (ret.r !== 0) {
                if (!$("#rank").is(":hidden")) {
                    getRank(1, type);
                }
                $('.i-prize-ing').show();
                $('.i-prize-num').hide();
                if (left === 0) {
                    $('.i-prize-ing').text('上期结果');
                } else {
                    $('.i-prize-ing').text('即将开启');
                }
            } else {
                getRank(data.r, type);
                $('.i-prize-num').show();
                $('.i-prize-ing').hide();
            }
        },
        error: function (err) {
            console.log(err);
        }
    });
}

/*获得用户水晶数量*/
var getPep = function () {
    $.ajax({
        url: config.getPep,
        type: "get",
        dataType: "json",
        data: {},
        success: function (ret) {
            var _crystal, data = ret.data;
            switch (ret.r) {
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
    if (sta === 0) {
        $.ajax({
            url: config.getData,
            type: "get",
            dataType: "json",
            data: {},
            success: function (ret) {
                var data = ret.data;
                switch (ret.r) {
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
/*var reset = function() {
 if(rBtn.hasClass('btn-1')){
 $.ajax({
 url: config.reset,
 type: "get",
 dataType: "json",
 data: {
 roundid: roundId,
 turnid: turnId
 },
 success: function(ret) {
 var _crystal,data = ret.data;
 _crystal = data.crystal;
 switch (ret.r) {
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
 error: function() {
 popTip('重置失败，请重试');
 }
 });
 }
 };*/

/*动画效果*/
var Ani = {
    /*大奖跑马灯效果*/
    info: function (time) {
        // cir.show();
        // var _cirW = parseInt(stageWait.css('width'));
        // $('head style').eq(0).text(
        //         '.handler-notice-pbox{ -webkit-animation:roll_p 10s linear both;}' +
        //         '@-webkit-keyframes roll_p{' +
        //         '0%{-webkit-transform:translateX(100%);}' +
        //         '100%{-webkit-transform:translateX(' + (-_cirW) + 'px);}' +
        //         '}');
        // setTimeout(function () {
        //     stage.animate({
        //         top: 0
        //     }, 300, 'ease-out');
        //     stageInfo.text(stageW);
        //     cir.hide();
        // }, 10000);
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
        // jewelBg.animate({
        //     left: (_line - 1) * 48 + 14,
        //     top: (_row - 1) * 48 + 11,
        //     height: '46px',
        //     width: '46px',
        //     backgroundSize: '100%'
        // }, 1000, 'ease-out', function () {
        //     setTimeout(function () {
        //         if (gemNum === 0) {
        //             if (myturn[1] !== 0 || myturn[2] !== 0 || myturn[3] !== 0 || myturn[4] !== 0) {
        //                 tipResult.text('很遗憾，您没有获得收益');
        //             } else {
        //                 tipResult.text('真可惜，您没有参与本局游戏');
        //             }
        //             ngetGem.show();
        //         } else {
        //             var _gemNum = gemNum / 10000 + '万';
        //             getGem.show();
        //             getGem.find('em').text(_gemNum);
        //         }
        //         stAni.removeClass('ani').addClass('fadeIn_stone');
        //         if (turnId === 84) {
        //             render.fintimeDown(60);
        //             timecal.show();
        //             setTimeout(Ani.remove, 1000);
        //         }
        //     }, 1000);
        // });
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
var dataRender = function () {
    $.ajax({
        url: config.getData,
        type: "get",
        dataType: "json",
        data: {},
        success: function (ret) {
            switch (ret.r) {
                case 0:
                    var _topData, _roundLen, _godNum, _useridLen, _rid, _tid, _round, _dLeft, _myturn,
                            _useridList = "", data = ret.data;
                    sta = parseInt(data.status);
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
                        if (sta === 2) {
                            round = _round.substring(0, _roundLen - 1);
                        } else {
                            round = _round;
                        }
                        turnId = _tid;
                        render.currentRoundGem(round);
                        isRe = true;
                        render.calThisRound(_round);
                        // getRankType(0);
                    }
                    render.changeStatus(sta);
                    switch (sta) {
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
                            /*                            if(_myturn[1]!==0||_myturn[2]!==0||_myturn[3]!==0||_myturn[4]!==0){
                             rBtn.addClass('btn-1').removeClass('btn-3');
                             }*/
                            break;
                        case 1:
                            isTimeDown = false;
                            waitCut.show();
                            stageInfo.text('即将切原石，请等待');
                            /*循环状态直到状态2*/
                            setTimeout(dataRender, 3000);
                            // rBtn.removeClass('btn-1').addClass('btn-3');
                            break;
                        case 2:
                        case - 2:
                            _dLeft = data.left >= 5 ? parseInt(data.left) : 5;
                            isTimeDown = false;
                            if (isRe) {
                                _topData = data.top;
                                userid = _topData.minerid || "";
                                _useridLen = userid.length;
                                _godNum = _topData.god || 0;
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
                                    // switch (data.chess) {
                                    //     case 1:
                                    //         jewelBg.addClass('i-jewel-red');
                                    //         break;
                                    //     case 2:
                                    //         jewelBg.addClass('i-jewel-green');
                                    //         break;
                                    //     case 3:
                                    //         jewelBg.addClass('i-jewel-blue');
                                    //         break;
                                    //     case 4:
                                    //         jewelBg.addClass('i-jewel-purple');
                                    //         break;
                                    // }
                                    /*水晶飞入动画*/
                                    // setTimeout(function () {
                                    //     Ani.gem(turnId, data.my, _myturn);
                                    //     /*显示获奖信息代替状态栏*/
                                    //     setTimeout(function () {
                                    //         stage.animate({
                                    //             top: -46
                                    //         }, 300, 'ease-out', function () {
                                    //             stageWait.html('恭喜矿主ID：<em>' + _useridList + '</em>获得本局最高奖励<em>' + parseInt(_godNum) / 10000 + '万' + '</em>秘银');
                                    //             Ani.info();
                                    //             getPep();
                                    //         });
                                    //     }, 3000);
                                    //     render.calThisRound(_round);
                                    // }, 700);
                                }, 1800);
                                // rBtn.removeClass('btn-1').addClass('btn-3');
                                location.href = config.refresh;
                                isRe = false;
                            }
                            /*判断是否系统维护中*/
                            if (sta === -2) {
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
                case - 501:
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

// $("#conCash").on('click', function () {
//     gemTap(typeId);
// });

/*宝石下注提示隐藏tap*/
gemTBtn.on('click', function () {
    if (($("p#g-lbl input[type='checkbox']").is(':checked'))) {
        setCookie('gemCashMl', true);
        isGemHint = false;
        gemTBtn.off('click');
    }
    gemTapHint.hide();
});


/*错误提示框隐藏并且重新刷新数据*/
errHide.on('click', function () {
    popid.hide();
});

// rBtn.on('click', reset);

$('#nCharge,#yCharge').on('click', function () {
    myrecharge.hide();
});

/*关闭获奖界面*/
$('.close-btn').on('click', function () {
    getGem.hide();
    ngetGem.hide();
});

/*规则tap*/
// $('a.rulelink').on('click', function () {
//     helpHint.show();
//     /*隐藏规则tap*/
//     helpHintBtn.on('click', function () {
//         helpHint.hide();
//         helpHintBtn.off('click');
//     });
// });

//规则
$('#btn_rule').on('click', function () {
    helpHint.show();
    /*隐藏规则tap*/
    helpHintBtn.on('click', function () {
        helpHint.hide();
        helpHintBtn.off('click');
    });
});

/*关闭排行榜*/
$('#reGemBtn').on('click', function () {
    $('#rank').hide();
});

/*打开排行榜*/
$('.prize').on('click', function () {
    $('#rank').show();
    getRank(rankType, 0);
});

/*十倍投注*/
// $('#supbet').on('click', function () {
//     $(this).addClass('on');
//     $('#norbet').removeClass('on');
//     cot.addClass('handler-decalist');
//     isSupBet = 1;
//     render.cashAni(cost * supmul);
//     render.gemConutAni(1);
//     stageW = '超级模式，单次花费' + cost * supmul + '秘银';
//     stageInfo.text(stageW);
// });

/*正常投注*/
// $('#norbet').on('click', function () {
//     $(this).addClass('on');
//     $('#supbet').removeClass('on');
//     cot.removeClass('handler-decalist');
//     isSupBet = 0;
//     render.cashAni(cost);
//     render.gemConutAni(0);
//     stageW = '普通模式，单次花费' + cost + '秘银';
//     stageInfo.text(stageW);
// });

function getURLP(name) {
    var url = window.location.search,
            reg = new RegExp('[\\?&]' + name + '=([^&]*)'),
            v = url.match(reg);
    return v === null ? null : v[1];
}

function judCash() {
    chooseGems(this);
}

function chooseGems(btn) {
    typeId = $(btn).attr('data-typeid');
    updateGemsTtnStyle(btn);
}

function updateGemsTtnStyle(btn) {
    gemBtn.attr('class','jewelbg');
    $(btn).addClass(' jewelbg-on');
}

function renderTurnCost(){
    $('#turn_cost').text(turncost);
}

function setTurnDouble(){
    if(turncost < turnMax){
        turncost *= 2;
        renderTurnCost(); 
    }
}

function setTurnMax(){
    turncost = turnMax;
    renderTurnCost(); 
}

function setTurnHalve(){
    if(turncost > turnMin){
        turncost /= 2;
        renderTurnCost(); 
    }
}

function setTurnReset(){
    turncost = turnMin;
    renderTurnCost(); 
}

function showPaypop(){}

//加倍
$('#turn_double').on('click', setTurnDouble);
//max
$('#turn_max').on('click', setTurnMax);
//1/2
$('#turn_halve').on('click', setTurnHalve);
//重置
$('#turn_reset').on('click', setTurnReset);
//充值
$('#btn_pay').on('click', showPaypop);

//投入
$('#btn_turn').on('click',function () {
    gemTap(typeId);
});



// var Pay = {
//     init: function (btnId, callFn, wxFn, p) {
//         // 绑定“充值xx按钮”事件
//         btnId.on('click', Pay.__popPay);
//
//         // 定义支付成功回调函数
//         Pay.__doSuccesCallFn(callFn);
//         Pay.__doSuccessWxFn(wxFn);
//
//         // 为 Pay类新增方法
//         if (p)
//             typeof p.closeFn !== 'undefined' && Pay.__closeFn(p.closeFn);
//     },
//     // 打开充值弹窗
//     // __popPay: function () {
//     //     var pop_pay = $('#pop_iframe_pay');
//     //     pop_pay.find('iframe').attr('src', 'https://1-api-red.xunlei.com/index.php?r=kcv3/pay&tab=' + ($(this).data('type') || 0) + '&srcid=7');
//     //     pop_pay.show();
//     //     return false;
//     // },
//     // 页面支付成功回调函数
//     __doSuccesCallFn: function (fn) {
//         window.PaySuccessCallFn = function (p) {
//             typeof fn === 'function' && fn(p);
//         };
//     },
//     // 微信支付成功回调函数
//     __doSuccessWxFn: function (fn) {
//         window.PaySuccessWxFn = function (diamond) {
//             typeof fn === 'function' && fn(diamond);
//             // 更新充值组件数据
//             $('#pop_iframe_pay').find('iframe')[0].contentWindow.PaySuccessWxFn(diamond);
//         };
//     }
// };

// if (isNewV) {
//     Pay.init($('a.btn-quiz-recharge,#yCharge'), function () {
//         getPep();
//         location.href = config.refresh;
//     });
// } else {
//     $('a.btn-quiz-recharge,#yCharge').on('click', function () {
//         popTip('您的app版本较低，请更新到最新版本，再使用充值功能');
//     });
// }

(function () {
    var gemCash = getCookie('gemCashMl'),
            // gemHelp = getCookie('gemHelpMl'),
            a = document.getElementsByTagName('a'),
            aLen = a.length;
    /*本地存储点击状态*/
    if (!gemCash) {
        isGemHint = true;
    }

    setInterval(getGemCount, 5000);
    render.cashAni(cost);

    /*本地存储帮助界面展示状态*/
    // if (!gemHelp) {
    // 宝石下注提示隐藏tap
    // gemMy.on('click', function() {
    //     if (($("#g-lbl-my input[type='checkbox']").is(':checked'))) {
    //         setCookie('gemHelpMl', true, 7);
    //         isGemHint = false;
    //         gemMy.off('click');
    //     }
    //     quizPopMy.hide();
    // });
    // quizPopMy.show();

    // setCookie('gemHelp', true/*, 365*/);

    // 隐藏规则tap
    // helpHintBtn.on('click', function() {
    //     quizPopMy.hide();
    //     helpHintBtn.off('click');
    // });
    // }

    /*a标签 active样式*/
    for (var i = 0; i < aLen; i++) {
        a[i].addEventListener('touchstart', function () {}, false);
    }
})();