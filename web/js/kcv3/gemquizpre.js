var sta,lsround,isGemHint,myturn,roundLen,ori,
    cost = 0,
    costFor = 0,
    unit = '',
    gamename = 'guessjewel',
    isSupBet = 0,
    supmul = 5,    
    scrollLock = false,
    scrollFirst = true,
    scrollArr = [],
    scrollMax = 0,
    scrollIndex = 0,
    scrollMs = 5000,    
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
    gLoad = $('div.gamebox-loading')
    gemBtn = $('a.jewelbg'),
    quizPop = $('div.pop-loading'),
    jewelBg = $('div.cutstone .i-jewel'),
    helpHint = $('div.helpHint'),
    helpHintBtn = helpHint.find('a.helpHintBtn'),
    gemTapHint = $('#quiz-pop-bg'),
    gemTBtn = $('a.quiz-pop-bg-btn'),
    //gemMy = $('a.quiz-pop-bg-my'),
    cutMod = $('div.cutstone-mod'),
    getGem = $('div.getGem'),
    ngetGem = $('div.ngetGem'),
    waitCut = $('p.waitCut'),
    stage = $('div.stage'),
    cir = $('#cir'),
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
    myrecharge = $('#myrecharge'),
    //quizPopMy = $('#quiz-pop-my'),
    timecal = $('p.timecal'),
    timecalem = timecal.find('em'),
    rankLast = $('.quiz-rank-tit-txt1'),
    rankTime = $('.quiz-rank-tit-txt2'),
    luckyPrizeC = $('#luckyPrizeC');
var version = getURLP('version');
    /*配置信息*/
    var ua = navigator.userAgent.toLowerCase(); 
    if (/iphone|ipad|ipod/.test(ua)) {
        isNewV = (parseInt(version) >= 3)&&(version!='3.0.0');
        ori = 2;
    } else if (/android/.test(ua)) {
        isNewV = (parseInt(version) >= 3);
        ori = 1;
    } else {
        isNewV = (parseInt(version) >= 3);
        ori = 1;
    }
    var config = {
        gemTap: "/index.php?r="+ gamename +"/jewel/click",   //下注接口
        getData: "/index.php?r="+ gamename +"/jewel/info",   //获得各种信息接口
        getPep: "/index.php?r="+ gamename +"/jewel/silver", //单独获取用户水晶数量接口
        getOpen: "/index.php?r="+ gamename +"/jewel/open",   //用户主动开水晶
        wtcok: 'crystalcmd://writecookie/',                                 //重写cookie
        refresh: 'crystalcmd://refreshmain/?close=0'                        //刷新矿场内水晶数量
    };

(function(){
    var zoom = $(window).width() / 540,
        winH = $(window).height();
    /*缩放*/
    $('div.quiz,div.g-popwp').css({
        "-webkit-transform-origin": "top left",
        "-webkit-transform": "scale(" + zoom + ")",
        "height": winH / zoom
    });
    $('#quiz-GG').show();
})();

/*页面渲染*/
var render = {
    /*上一轮统计宝石数量*/
    lastRoundCount: function(obj) {
        roc.hide();
        lsr.text(obj.red||0);
        lsg.text(obj.green||0);
        lsb.text(obj.blue||0);
        lsp.text(obj.purple||0);
        roc.show();
    },
    /*本轮统计宝石数量*/
    thisRoundCount: function(obj) {
        toc.hide();
        tsr.text(obj[0]);
        tsg.text(obj[1]);
        tsb.text(obj[2]);
        tsp.text(obj[3]);
        toc.show();
    },
    /*当前用户投注宝石数量*/
    gemConut: function(obj) {
        if(obj.red===0){
            isSupBet?obj.red = supmul:obj.red = 1;
            rli.removeClass('actived');
        }else{
            rli.addClass('actived');   
        }
        if(obj.green===0){
            isSupBet?obj.green = supmul:obj.green = 1;
            gli.removeClass('actived');
        }else{
            gli.addClass('actived');   
        }
        if(obj.blue===0){
            isSupBet?obj.blue = supmul:obj.blue = 1;
            bli.removeClass('actived');
        }else{
            bli.addClass('actived');   
        }
        if(obj.purple===0){
            isSupBet?obj.purple = supmul:obj.purple = 1;
            pli.removeClass('actived');
        }else{
            pli.addClass('actived');   
        }
        cot.hide();
        rgem.text(obj.red * costFor + unit);
        ggem.text(obj.green * costFor + unit);
        bgem.text(obj.blue * costFor + unit);
        pgem.text(obj.purple * costFor + unit);
        cot.show();
    },
    /*宝石倍数*/
    gemMul: function(obj) {
        cot.hide();
        mul2.text(obj.red?gemFormatMul(obj.red * cost * 2) : '2倍');
        mul3.text(obj.green?gemFormatMul(obj.green * cost * 4) : '4倍');
        mul4.text(obj.blue?gemFormatMul(obj.blue * cost * 4) : '4倍');
        mul30.text(obj.purple?gemFormatMul(obj.purple * cost * 32) : '32倍');
        cot.show();
    },
    /*渲染宝石界面*/
    currentRoundGem: function(round) {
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
    /*改变状态*/
    changeStatus: function(sta) {
        switch (sta) {
            /*开奖*/
            case 0:
                getPep();
                countDownP.show();
                gemBtn.on('tap', judCash).removeClass('jewelbg-disable');
                stAni.removeClass('fadeIn_stone');
                break;
            /*切割中动画*/
            case 1:
                countDownP.hide();
                gemBtn.off('tap').addClass('jewelbg-disable');
                break;
        }
    },
    /*初始化宝石位置及样式*/
    initGem: function() {
        jewelBg.attr('class', 'i-jewel').css({
            left: 0,
            top: 0,
            height: '210px',
            width: '210px',
            backgroundSize: '50%'
        });
    },
    /*随机产生切割方式*/
    randomCut: function() {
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
    calThisRound: function(_round) {
        var _thisround = [0,0,0,0],
            _roundLen = _round.length;
        for(var i=0;i<_roundLen;i++){
            switch(_round[i]){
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
    cashAni: function(num){
        rnb.text('+'+ num +''+ unit);
        gnb.text('+'+ num +''+ unit);
        bnb.text('+'+ num +''+ unit);
        pnb.text('+'+ num +''+ unit);
    },
    /*超级投注普通投注改变样式*/
    gemConutAni: function (sup) {
        if (sup) {
            if (!rli.hasClass('actived'))
                rgem.text(supmul * costFor + unit);
            if (!gli.hasClass('actived'))
                ggem.text(supmul * costFor + unit);
            if (!bli.hasClass('actived'))
                bgem.text(supmul * costFor + unit);
            if (!pli.hasClass('actived'))
                pgem.text(supmul * costFor + unit);
        } else {
            if (!rli.hasClass('actived'))
                rgem.text(costFor + unit);
            if (!gli.hasClass('actived'))
                ggem.text(costFor + unit);
            if (!bli.hasClass('actived'))
                bgem.text(costFor + unit);
            if (!pli.hasClass('actived'))
                pgem.text(costFor + unit);
        }
    }
};

/*宝石投注*/
var gemTap = function(_typeid) {
    var _turn,
        _cid = _typeid;
    gemBtn.off('tap');
    quizPop.show();
    /*投注请求*/
    $.ajax({
        url: config.gemTap,
        type: "get",
        dataType: "json",
        data: {
            origin: ori,
            clickid: _cid,
            'super': isSupBet,
            _taskdate: getURLP('_taskdate') || "", // 游戏中心任务参数
            _taskid: getURLP('_taskid') || "", // 游戏中心任务参数
            _taskr: getURLP('_taskr') || "" // 游戏中心任务参数  
        },
        success: function(data) {
            var _crystal;
            _crystal = data.silver;
            myturn = data.myturn;
            quizPop.hide();
            switch (data.r) {
                case 0:
                    Ani.gemTap(parseInt(_cid));
                    render.gemConut({
                        red:myturn[1] || 0,
                        green:myturn[2] || 0,
                        blue:myturn[3] || 0,
                        purple:myturn[4] || 0
                    });
                    render.gemMul({
                        red:myturn[1] || 0,
                        green:myturn[2] || 0,
                        blue:myturn[3] || 0,
                        purple:myturn[4] || 0
                    });
                    location.href = config.refresh;
                    gemRem.text(gemFormatMul(_crystal));
                    break;
                /*本局结束*/
                case 1:
                /*正在切割*/
                case 2:
                    errPop.find('p').text(data.rd);
                    errPop.show();
                    setTimeout(function() {
                        errPop.hide();
                    }, 600);
                    break;
                /*投注次数达到上限*/
                case -1:
                    var _cashType;
                    isSupBet?_cashType='超级':_cashType='普通';
                    maxGemNum.find('#maxmet p').text(_cashType+'模式最高不能超过 100 次');
                    maxGemNum.show();
                    setTimeout(function() {
                        maxGemNum.hide();
                    }, 600);
                    break;
                /*余额不足*/
                case -2:
                    myrecharge.show();
                    break;
                case -4:
                    popTip(actDispose(data.config));
                    popid.find('a.err-hide').text('去游戏中心');
                    $('a.gogem,a.backlist').on('click', function() {
                        location.href = 'crystalcmd://opennativewindow/?close=1&url=https://act-red.xunlei.com/?r=kcv3/games&type=3';   
                    });
                    break;
                default:
                    popTip(data.rd);
            }
            gemBtn.on('tap', judCash);
        },
        error: function() {
            quizPop.hide();
            gemBtn.on('tap', judCash);
            gLoad.hide();
            popTip('网络不好，请稍后再试');
        }
    });
};

/*获得用户水晶数量*/
var getPep = function() {
    $.ajax({
        url: config.getPep,
        type: "get",
        dataType: "json",
        data: {
            origin: ori
        },
        success: function(data) {
            var _crystal;
            switch (data.r) {
                case 0:
                    _crystal = data.silver;
                    gemRem.text(gemFormatMul(_crystal));
                    break;
                default:
                    console.log(data.rd);
            }
        },
        error: function(err) {
            console.log(err);
        }
    });
};

/*动画效果*/
var Ani = {     
    /*宝石动画下注*/
    gemTap: function(id) {
        switch (id) {
            case 1:
                rnb.show();
                setTimeout(function() {
                    rnb.hide();
                }, 2000);
                break;
            case 2:
                gnb.show();
                setTimeout(function() {
                    gnb.hide();
                }, 2000);
                break;
            case 3:
                bnb.show();
                setTimeout(function() {
                    bnb.hide();
                }, 2000);
                break;
            case 4:
                pnb.show();
                setTimeout(function() {
                    pnb.hide();
                }, 2000);
                break;
        }
    },
    /*最后一局移除水晶动画效果*/
    remove: function() {
        var _liBox = $('ul.gamelist li');
        var _i = _liBox.length;
        var _time = 40;
        render.initGem();
        roundLen = 0;
        setTimeout(function() {
            _liBox[_i - 1].remove();
            if (_i === 1) {
                return false;
            }
            _i--;
            setTimeout(arguments.callee, _time);
        }, _time);
    },
    /*宝石飞入动画效果*/
    gem: function(turnId, gemNum, myturn) {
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
        }, 1000, 'ease-out', function() {
            setTimeout(function(){
                if (gemNum === 0) {
                    if(myturn[1]!==0||myturn[2]!==0||myturn[3]!==0||myturn[4]!==0){
                        ngetGem.find('p').text('没有获得收益');
                        ngetGem.show();
                        setTimeout(function(){
                            if(!ngetGem.is(":hidden")){
                                ngetGem.hide();
                            }
                        },2000);
                    }
                } else {
                    var _gemNum = gemNum/10000+'万'
                    getGem.show();
                    setTimeout(function(){
                        if(!getGem.is(":hidden")){
                            getGem.hide();
                        }
                    },2000);
                    getGem.find('em').text(_gemNum);
                }
                stAni.removeClass('ani').addClass('fadeIn_stone');
                if (turnId === 84) {
                    setTimeout(Ani.remove, 1000);
                }
                cutMod.on('tap',getOpen);
                dataRender();
            },1000);
        });
    }
};

// 跑马灯文字
var scrollTxt = {
    start: function() {
        stage.animate({top: -46}, 300, 'ease-out', function() {
            stageWait.html(scrollArr[scrollIndex]);
            scrollTxt.setClass();           
        });

        cir.on( 'animationend webkitAnimationEnd', function () {
            // 动画结束后触发的动作
            $(this).removeClass('handler-notice-pbox');      
            if (!scrollLock) {       
                scrollIndex = scrollIndex < scrollMax ? ++scrollIndex : 0;                   
                stageWait.hide().html(scrollArr[scrollIndex]);            
                setTimeout(function() { 
                    cir.addClass('handler-notice-pbox'); 
                    stageWait.show();
                }, 50);           
            } 
        });
    },
        
    setClass: function() {     
        var _cirW;
        cir.show(); 
        _cirW = parseInt(stageWait.css('width'));        
        $('head style').eq(0).text(
            '.handler-notice-pbox{ -webkit-animation:roll_p 10s linear both;}' +
            '@-webkit-keyframes roll_p{' +
            '0%{-webkit-transform:translateX(100%);}' +
           '100%{-webkit-transform:translateX(' + (-150) + '%);}' +          
            '}');    
    },
    
    switchModel: function() {
        scrollLock = true;
        stage.animate({
            top: 0
        }, 400, 'ease-out');
        stageInfo.text(stageW);
        cir.removeClass('handler-notice-pbox');
        cir.hide();

        setTimeout(function() {
            scrollLock = false;        
            stage.css({top: -46});        
            cir.show();                        
            cir.addClass('handler-notice-pbox');
        }, scrollMs);
    }
};

/*错误提示框*/
var popTip = function(msg) {
    popid.find('p.text_cent').html(msg);
    popid.show();
};

/*app登录态重写*/
var loseSession = function(name, r, callFn) {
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
var setCookie = function(name, value, daysToLive) {
    var _cookie = name + "=" + encodeURIComponent(value);
    var _nowDate = new Date();
    if (typeof daysToLive === "number") {
        _cookie += ";max-age=" + (daysToLive * 60 * 60 * 24);
    }   else{
        _nowDate.setHours(23);
        _nowDate.setMinutes(59);
        _nowDate.setSeconds(59);
        _cookie += ";expires=" + _nowDate.toUTCString();
    }
    document.cookie = _cookie;
};

/*得到cookie*/
var getCookie = function(name) {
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
var dataRender = function() {
    $.ajax({
        url: config.getData,
        type: "get",
        dataType: "json",
        data: {
            origin: ori
        },
        success: function(data) {
            switch (data.r) {
                case 0:
                    var _round;
                    sta = parseInt(data.status);
                    _round = data.round;
                    roundLen = _round.length;
                    myturn = data.myturn;
                    lsround = data.lastround;
                    if(!cost){
                        cost = data.cost||5000;
                        costFor = gemFormat(data.cost||5000);                        
                        stageW = isSupBet ? '超级模式，单次花费'+ (costFor * supmul) + unit + '秘银' : '普通模式，单次花费'+ costFor + unit + '秘银';
                        stageInfo.text(stageW);
                        render.cashAni(costFor);
                    }
                    /*重置宝石位置*/
                    render.initGem();
                    render.currentRoundGem(_round);
                    render.calThisRound(_round);
                    render.changeStatus(0);
                    render.lastRoundCount({
                        red: lsround[1],
                        green: lsround[2],
                        blue: lsround[3],
                        purple: lsround[4]
                    });
                    render.gemConut({
                        red: myturn[1] || 0,
                        green: myturn[2] || 0,
                        blue: myturn[3] || 0,
                        purple: myturn[4] || 0
                    });
                    render.gemMul({
                        red: myturn[1] || 0,
                        green: myturn[2] || 0,
                        blue: myturn[3] || 0,
                        purple: myturn[4] || 0
                    });

                    var jewelcolor = ["未知", "红", "绿", "蓝", "紫"];
                    var _amazing, i = 0, len;
                    if (typeof data.amazing !== 'undefined') {
                        _amazing = data.amazing;
                        scrollArr.length = 0;
                        len = _amazing.length;
                        scrollMax = len - 1;
                        for (i; i < len; i++) {
                            scrollArr[i] = "矿主ID:<em>" + _amazing[i].mid + "</em>切出" + jewelcolor[_amazing[i].rid] + "宝石获得<em>" + gemFormatMul(_amazing[i].award) + "</em>秘银";
                        }                                                                       
                    }                                        
                    if (scrollFirst && scrollArr[scrollIndex]) {
                        scrollFirst = false;
                        setTimeout(function() {                            
                            scrollTxt.start();
                        }, scrollMs);
                    }                  
                    break;
                case -4:
                    popTip(actDispose(data.config));
                    popid.find('a.err-hide').text('去游戏中心');
                    $('a.gogem,a.backlist').on('click', function() {
                        location.href = 'crystalcmd://opennativewindow/?close=1&url=https://act-red.xunlei.com/?r=kcv3/games&type=3';   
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
                    setTimeout(dataRender,5000);
            }
        },
        error: function() {
            popTip('网络不好，请稍后再试');
            setTimeout(dataRender,5000);
        }
    });
};
dataRender();

$("#conCash").on('tap',function(){
    gemTap(typeId);
})

/*宝石下注提示隐藏tap*/
gemTBtn.on('tap', function() {
    if (($("p#g-lbl input[type='checkbox']").is(':checked'))) {
        setCookie('pgemCashMl', true);
        isGemHint = false;
        gemTBtn.off('tap');
    }
    gemTapHint.hide();
});

/*错误提示框隐藏并且重新刷新数据*/
errHide.on('click', function() {
    popid.hide();
});

$('#nCharge,#yCharge').on('tap',function(){
    myrecharge.hide();
});

/*关闭获奖界面*/
/*$('.close-btn').on('tap', function () {
    getGem.hide();
    ngetGem.hide();
})*/

/*规则tap*/
$('a.rulelink').on('tap', function() {
    helpHint.show();
    /*隐藏规则tap*/
    helpHintBtn.on('tap', function() {
        helpHint.hide();
        helpHintBtn.off('tap');
    });
});

cutMod.on('tap', getOpen);

function getOpen(){
    cutMod.off('tap',getOpen);
    render.changeStatus(1);
    gLoad.show();
    $.ajax({
        url: config.getOpen,
        type: "get",
        dataType: "json",
        data: {
            origin: ori
        },
        success:function(data){
            switch(data.r){
                case 0:
                    render.randomCut();
                    /*根据开奖结果添加水晶样式*/
                    setTimeout(function() {
                        switch (data.resultid) {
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
                        setTimeout(function() {
                            Ani.gem(roundLen+1, data.god, myturn);
                        }, 700);
                    }, 1800);                    
                    location.href = config.refresh;
                    break;
                case -4:
                    popTip(actDispose(data.config));
                    popid.find('a.err-hide').text('去游戏中心');
                    $('a.gogem,a.backlist').on('click', function() {
                        location.href = 'crystalcmd://opennativewindow/?close=1&url=https://act-red.xunlei.com/?r=kcv3/games&type=3';   
                    });
                    break;
                default:
                    popTip(data.rd);
                    render.changeStatus(0);
                    break;
            }
            gLoad.hide();
        },
        error:function(err){
            console.log(err);
            gLoad.hide();
            render.changeStatus(0);
        }
    })
}

/*十倍投注*/
$('#supbet').on('tap',function(){
    $(this).addClass('on');
    $('#norbet').removeClass('on');
    cot.addClass('handler-decalist');
    isSupBet = 1;
    render.cashAni(costFor*supmul);
    render.gemConutAni(1);
    stageW = '超级模式，单次花费'+costFor*supmul+unit+'秘银'
    stageInfo.text(stageW);      
    scrollTxt.switchModel();
});

/*正常投注*/
$('#norbet').on('tap',function(){
    $(this).addClass('on');
    $('#supbet').removeClass('on');
    cot.removeClass('handler-decalist');
    isSupBet = 0;
    render.cashAni(costFor);
    render.gemConutAni(0);
    stageW = '普通模式，单次花费'+costFor+unit+'秘银'
    stageInfo.text(stageW);
    scrollTxt.switchModel();    
});

function getURLP(name) {
    var url = window.location.search,
        reg = new RegExp('[\\?&]' + name + '=([^&]*)'),
        v = url.match(reg);
    return v === null ? null : v[1];
}

function gemFormat(num){
    var _num = parseInt(num);
    if(_num<100000){
        unit = '';
        return _num;
    }else if(_num<100000000){
        unit = '万';
        return _num/10000;
    }else{
        unit = '亿';
        return _num/100000000;
    }
}

function gemFormatMul(num){
    var _num = parseInt(num);
    if(_num<100000){
        return _num;
    }else if(_num<100000000){
        return _num/10000+'万';
    }else{
        return _num/100000000+'亿';
    }
}

function judCash(){
    var _typeId = $(this).attr('data-typeid');
    if (isGemHint) {
        gemTapHint.show();
        typeId = _typeId;
    }else{
        gemTap(_typeId);
    }
}

function actDispose(con){
    var _con = '开放时间<br/>';
    var _len = con.length;
    var _conEnd = '宝石猜猜单人版暂未开放，欢迎去游戏中心体验24小时大众版。';
    if(_len%2){
        if(_len===1){
            _con += '（'+con[0]['start']+'-'+con[0]['end']+'）<br/>';
        } else {
           for(var i=0;i<_len;i++){
                if(i===_len-1){
                    _con += '（'+con[i]['start']+'-'+con[i]['end']+'）<br/>';
                    return _con+_conEnd;
                }
                if(i%2){
                    _con += con[i]['start']+'-'+con[i]['end']+'）<br/>';
                }else{
                    _con += '（'+con[i]['start']+'-'+con[i]['end']+'、';
                }
            }
        }
        return _con+_conEnd;
    } else {
       for(var i=0;i<_len;i++){
            if(i%2){
                _con += con[i]['start']+'-'+con[i]['end']+'）<br/>';
            }else{
                _con += '（'+con[i]['start']+'-'+con[i]['end']+'、';
            }
        }
        return _con+_conEnd; 
    }
}

var Pay = {
    init: function(btnId, callFn, wxFn, p) {
        // 绑定“充值xx按钮”事件
        btnId.on('tap', Pay.__popPay);

        // 定义支付成功回调函数
        Pay.__doSuccesCallFn(callFn);
        Pay.__doSuccessWxFn(wxFn);

        // 为 Pay类新增方法
        if (p) typeof p.closeFn !== 'undefined' && Pay.__closeFn(p.closeFn);
    },
    // 打开充值弹窗
    __popPay: function() {
        var pop_pay = $('#pop_iframe_pay');
        pop_pay.find('iframe').attr('src', 'https://1-api-red.xunlei.com/index.php?r=kcv3/pay&tab=' + ($(this).data('type')||0) +'&srcid=7');
        pop_pay.show();
        return false;
    },
    // 页面支付成功回调函数
    __doSuccesCallFn: function(fn) {
        window.PaySuccessCallFn = function(p) {
            typeof fn === 'function' && fn(p);
        };
    },
    // 微信支付成功回调函数
    __doSuccessWxFn: function(fn) {
        window.PaySuccessWxFn = function(diamond) {
            typeof fn === 'function' && fn(diamond);
            // 更新充值组件数据
            $('#pop_iframe_pay').find('iframe')[0].contentWindow.PaySuccessWxFn(diamond);
        };
    }
};

if (isNewV) {
    Pay.init($('a.btn-quiz-recharge,#yCharge'),function(){
        getPep();
        // location.href = config.refresh;
    });
} else {
    $('a.btn-quiz-recharge,#yCharge').on('tap', function() {
        popTip('您的app版本较低，请更新到最新版本，再使用充值功能');
    });
}

(function() {
    var gemCash = getCookie('pgemCashMl'),
        userid = getCookie('userid'),
        gemHelp = +getCookie('gemquizpre_rate_' + userid),
        a = document.getElementsByTagName('a'),
        aLen = a.length;
    /*本地存储点击状态*/
    if (!gemCash) {
        isGemHint = true;
    }    
    
    // 删除之前设置过的cookie
    if (gemHelp) {
        setCookie('gemquizpre_rate_' + userid, '', 0);
    }

    /*本地存储帮助界面展示状态*/
//    if (gemHelp < 3) {
//        /*宝石下注提示隐藏tap*/
//        gemMy.on('tap', function() {
//            setCookie('gemquizpre_rate_' + userid, ++gemHelp, 365);
//            isGemHint = false;
//            gemMy.off('tap');
//            quizPopMy.hide();
//        });
//        quizPopMy.show();
//    }

    /*a标签 active样式*/
    for (var i = 0; i < aLen; i++) {
        a[i].addEventListener('touchstart', function() {}, false);
    }

    $('body').append('<iframe src="crystalcmd://settitle/?title=宝石猜猜" style="display:none;"/>');
    document.domain !== '10.10.30.107' && (document.domain = "xunlei.com");
})();

 window.common = {
    action: {
        slideBack: function() {            
            var url = location.href,
                menu = url.indexOf('&menu=') !== -1 ? url.slice(url.indexOf('&menu=') + 6) : ''; 
            location.href = menu ? menu : 'crystalcmd://closeWebview/';            
        }
     }
 };