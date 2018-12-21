
( // 设置缩放
    function() {
        var zoom = $(window).width() / 540;
        var winH = $(window).height();

        $('div.luckynumber').css({
            "-webkit-transform-origin": "top left",
            "-webkit-transform": "scale(" + zoom + ")",
            "height":winH / zoom
        }).show();

        $('div.g-popwp').css({
            "-webkit-transform-origin": "left top",
            "-webkit-transform": "scale(" + zoom + ")",
            "height":winH / zoom
        }).show();

    }
)();

$(function() {
    // document.domain !== '10.10.159.33' && (document.domain = "xunlei.com");
    document.domain = 'xunlei.com';
    var oTab = $('.tab-nav > a'),
        oPlayList = $('.luckynumber-play'),
        oRecList = $('.luckynumber-record'),
        oFullList = $('.rec-main');//记录页

    var oFLine = $('div.lnm-top'), //首行
        oRound = oFLine.find('em').eq(0),//今日第-场
        oSec1 = oFLine.find('em').eq(1), //倒计时30秒公布结果…
        oSec2 = oFLine.find('em').eq(2); //结果页倒计时30秒公布结果…

    var oTit = $('div.lnm-txt'), //标题
        oTit1 = oTit.find('h1'), //大标题
        oTit2 = oTit.find('p'); //小标题

    var oAct = $('div.lnm-account-top > h2 > strong');

    var ogPop = $('.g-pop'), //所有弹窗

        oPRes = ogPop.eq(0), //结果窗口

        oPop = ogPop.eq(1), //二次确认窗口
        oPopBtn = oPop.find('.btn'), //按钮
        oPopText = oPop.find('p').eq(0),

        oErr = ogPop.eq(2), //错误弹窗
        oErrText = oErr.find('.ctr'),
        oErrBtn = oErr.find('.g-popbtn'), //错误弹窗

        oBusy = ogPop.eq(3), //等待页
        oBusyText = oBusy.find('.g-pop-loading'); //系统忙

    var oSub = $('.lnm-btnbox > a'), //投注提交
        oBtn = $('.lnm-handlerbtn > a'),
        oReset = oBtn.eq(0), // 重置
        oConf = oBtn.eq(1),// 确定
        oNums = $('.lnm-selected'); // 已选数字

    var oAddnum = $('.gww-addnum'); // 收入水晶动画

    var oCheck = $('#tip'); //二次确认选择框

    var oPNum = $('.lnm-num'), // 数字盘
        oUnit = $('.lnm-unit > a'), //上下按钮
        onmHandler = $('.btn-lnm-handler'); //拉霸

    //定时器专用
    var timersec = null, //倒计时
        timerrun = null; //数字盘双
    var bBet = false;
    var iOldcnum = 0, iOldRound = 0;

    //*************************************//
    // tab切换
    oTab.on('tap', function(){

        var iIndex = Number($(this).index());
        if(iIndex == 0){
            if(!$(this).hasClass('on')){
                oPlayList.show();
                oRecList.hide();
            }
        }else if(iIndex == 1){
            if(!$(this).hasClass('on')){
                oPlayList.hide();
                oRecList.show();
            }
            if(!$(this).hasClass('_lock')){
                oFullList.children().remove();
                getRank(true);
            }
        }
        oTab.removeClass('on');
        $(this).addClass('on');

    });

    //关闭窗口
    $('.g-close').on('tap', function() {
        ogPop.hide();
        oPopText.text('');
        oErrText.text('');
    });
    oErrBtn.on('tap', function() {
        oErr.hide();
    });

    //重置
    oReset.on('tap', function(){
        if($(this).hasClass('btn-lnm-reset')){
            resetNum();
        }
    });

    //确定
    oConf.on('tap', function(){
        if($(this).hasClass('btn-lnm-ok')){
            var iLuck = [oPNum.eq(0).text().trim(), oPNum.eq(1).text().trim()],
                oOldNums = oNums.find('.i-lnm-selected'), iNums = '',
                iLen = oOldNums.length;

            for (var i = 0; i < oOldNums.length; i++) {
                iNums += oOldNums.eq(i).text() + ',';
            }

            if((iLuck[0] == '?') || (iLuck[1] == '?')){
                // oSub.attr('class', 'btn btn-1');
                oErrText.text('请选择正确的幸运数字~');
                oErr.show();
            }else if(iLuck[0] == 0 && iLuck[1] == 0){
                // oSub.attr('class', 'btn btn-1');
                oErrText.text('幸运数字不能是0哦~');
                oErr.show();
            // }else if(iNums.match('' + iLuck[0] + iLuck[1])){
            //     oErrText.text('' + iLuck[0] + iLuck[1] + '本轮已选了哦，换个数字吧~');
            //     oErr.show();
            }else if(iLuck[0] > 3){
                oErrText.text('所选数字不能超过30');
                oErr.show();
            }else{
                oSub.removeClass('btn-4-disable').text('投入' + betSilver(iLen+1) + '秘银');
                if(iLen < 5){
                    if(iLen == 4){
                        $(this).attr('class', 'btn-sml-disable');
                    }
                    oSub.prev().text('本次投入' + (iLen+1) + '个数字，需消耗' + betSilver(iLen+1) + '秘银');
                    oNums.find('.i-lnm-select').eq(0).attr('class', 'i-lnm-selected').text(oPNum.eq(0).text().trim() + oPNum.eq(1).text().trim());
                }
            }
        }

    });

    //秘银消耗比例
    function betSilver(cnt){
        var sText = '';
        switch (cnt) {
            case 1:
                sText = '1000';
                break;
            case 2:
                sText = '2000';
                break;
            case 3:
                sText = '3000';
                break;
            case 4:
                sText = '4000';
                break;
            case 5:
                sText = '5000';
                break;
        }
        return sText;
    }

    //提交按钮
    oSub.on('tap', function() {
        if(!$(this).hasClass('btn-4-disable')){
            var iNum = $(this).text().replace(/\D/g, '');//投注数量

            if (getCookie('lucknumck') == '1') {
                sendBet();
            } else {
                oPopText.text('确定消耗' + iNum + '秘银猜幸运数字吗？');//投注数量需修改
                oPop.show();
            }
        }
    });

    //下注确认窗口按钮
    oPopBtn.eq(0).on('tap', function() {
        delCookie('lucknumck');
        oCheck.prop('checked', false);
        oSub.removeClass('btn-4-disable');
        oPop.hide();
    });
    oPopBtn.eq(1).on('tap', function() {

        if (oCheck.is(':checked')) {
            setCookie('lucknumck', '1', false);
        } else {
            delCookie('lucknumck');
        }

        sendBet();
        oSub.addClass('btn-4-disable');
        oPop.hide();
    });

    //数字盘数字设置
    function setNumber(eq, num, max, min, oper){
        if(oper.hasClass('btn-lnm-add')){
            oPNum.eq(eq).text((++num > max) ? min : num);
        }
        if(oper.hasClass('btn-lnm-minus')){
            oPNum.eq(eq).text((--num < min) ? max : num);
        }
        return num;
    }

    // 数字盘，上下按钮
    oUnit.on('tap', function(){
        if(!$(this).hasClass('btn-lnm-disable')){
            var iIndex = oUnit.index(this),
                iEq = parseInt(iIndex/2),
                iONum = oPNum.eq(iEq).text().trim(),
                iNum = (iONum == '?') ? 0 : iONum;

            switch (iEq) {// left number or right number
                case 0:
                    var RNumber = oPNum.eq(1).text().trim();
                    if(RNumber == 0 || RNumber == '?'){
                        iNum = setNumber(0, iNum, 3, 1, $(this));
                    }else{
                        iNum = setNumber(0, iNum, 2, 0, $(this));
                        if(iNum == -1) iNum = 2;
                    }
                    break;
                case 1:
                    var sLNumber = oPNum.eq(0).text().trim();
                    if(sLNumber == 0 || sLNumber == '?'){
                        iNum = setNumber(1, iNum, 9, 1, $(this));
                    }else if(sLNumber == 3){
                        if($(this).hasClass('btn-lnm-add')){
                            oPNum.eq(0).text('0');
                            oPNum.eq(1).text('1');
                            iNum = 1;// 跳过2的特殊情况
                        }
                        if($(this).hasClass('btn-lnm-minus')){
                            fixNum(0, 2);
                            oPNum.eq(1).text('9');
                            iNum = 9;// 跳过2的特殊情况
                        }
                    }else{
                        iNum = setNumber(1, iNum, 9, 0, $(this));
                    }
                    break;
            }

            //解决部分手机数字2无法单独显示
            if(iNum == 2){
                fixNum(iEq, 2);
            }

        }

    });

    //随机拉霸 跳动过程 各种按钮全部置灰
    onmHandler.on('tap swipeDown', function(){
        var _this = this;
        if(!$(this).hasClass('btn-lnm-handler-disable') && !$(this).hasClass('_lock')){
            $(this).addClass('_lock');
            oUnit.addClass('btn-lnm-disable');
            oConf.attr('class', 'btn-sml-disable');
            oReset.attr('class', 'btn-sml-disable');
            oSub.addClass('btn-4-disable');
            setTimeout(function(){
                $(_this).addClass('btn-lnm-handler-disable');

                // 盘内数字动画
                var iEnd, iEnd1, iEnd2;
                do{
                    iEnd = Math.round(Math.random()*30);
                } while(iEnd == 0 || iEnd > 30);

                if(String(iEnd).length == 1){
                    iEnd1 = 0;
                    iEnd2 = iEnd;
                }else{
                    iEnd1 = String(iEnd).substring(0,1);
                    iEnd2 = String(iEnd).substring(1,2);
                }

                var config = {
                        round: [3, 1], // 空跑次数
                        end: [Number(iEnd1), Number(iEnd2)] // 最后结果
                    };
                var i = [0, 0], exit = [config.round[0] * 4 + config.end[0], config.round[1] * 10 + config.end[1]];
                timerrun = setInterval(function(){
                    if(i[0] <= exit[0]){
                        oPNum.eq(0).text(i[0]%4);
                        //解决部分手机数字2无法单独显示
                        if(i[0]%4 == 2){
                            fixNum(0, 2);
                        }
                        i[0]++;
                    }
                    if(i[1] <= exit[1]){
                        oPNum.eq(1).text(i[1]%10);
                        //解决部分手机数字2无法单独显示
                        if(i[1]%10 == 2){
                            fixNum(1, 2);
                        }
                        i[1]++;
                    }
                    if(i[0] > exit[0] && i[1] > exit[1]){
                        clearInterval(timerrun);
                        $(_this).removeClass('btn-lnm-handler-disable');
                        oUnit.removeClass('btn-lnm-disable');

                        setTimeout(function(){
                            if(bBet){// 能提交
                                var iLen = oNums.find('.i-lnm-selected').length;
                                oReset.attr('class', 'btn-lnm-reset');

                                if(iLen == 0){
                                    oSub.addClass('btn-4-disable');
                                }else{
                                    oSub.removeClass('btn-4-disable');
                                }
                                if(iLen == 5){
                                    oConf.attr('class', 'btn-sml-disable');
                                }else{
                                    oConf.attr('class', 'btn-lnm-ok');
                                }

                            }else{
                                oSub.addClass('btn-4-disable');
                                setGrey();
                            }
                            $(_this).removeClass('_lock');
                        }, 50);
                    }
                }, 50);

            }, 200);
        }

    });

    //获得cookie
    function getCookie(name) {
        var reg = new RegExp("(?:^|)" + name + "=([^;]*)(?:;|$)", "gi");
        if (reg.test(document.cookie)) {
            return decodeURIComponent(RegExp['$1']);
        } else {
            return null;
        }
    }

    //刷新矿场秘银数
    function refreshSilver(sub, add) {
        location.href = 'crystalcmd://changesilver/?dec=' + sub + '&add=' + add;
    }

    //设置cookie
    function setCookie(name, value, day) {
        var today = nowDate = new Date();
        if (day) {
            nowDate.setTime(today.getTime() + 1000 * 60 * 60 * 24 * day);
        } else {
            nowDate.setHours(23);
            nowDate.setMinutes(59);
            nowDate.setSeconds(59);
        }

        document.cookie = name + "=" + escape(value) + "; expires=" + nowDate.toUTCString() + "; path=/";
    }

    //删除cookie
    function delCookie(name) {
        var nowDate = new Date();
        nowDate.setTime(nowDate.getTime() - 1);
        document.cookie = name + "=''; expires=" + nowDate.toGMTString() + "; path=/";
    }

    //登录态丢失重写cookie
    function reSetCookie(name, callback) {
        var count = sessionStorage.getItem(name);
        if (!count || +count < 10) {
            count ? sessionStorage.setItem(name, +count + 1) : sessionStorage.setItem(name, 1);
            location.href = 'crystalcmd://writecookie/';
            if (callback) setTimeout(callback, 100);
        } else {
            sessionStorage.setItem('lucknumcnt', 0);
            oBusyText.html('网络不稳定，正在重试<span>.</span><span>.</span><span>.</span>');
            oBusy.show();
            if (callback) setTimeout(callback, 20000);
        }
    }

    //调取公共接口获得数据
    function getData(first) {
        $.ajax({
            url: './index.php?r=lucky/enter',
            type: 'POST',
            dataType: 'json',
            success: function(data) {
                oBusy.hide();
                if (data.r == 132) {
                    reSetCookie('lucknumcnt', getData);
                } else {
                    if (data.r == 0) {

                        if(!first){
                            var idifOldcnum = data.cnum - iOldcnum,
                                idifOldRound = data.round - iOldRound;
                            if((idifOldcnum > 0) || (idifOldRound > 0)){
                                clearInterval(timersec);
                                oSec1.html('').show();
                                oSec2.html('').hide();
                                //断网跳场
                                if(idifOldcnum > 1 || idifOldRound > 1){
                                    oTab.eq(1).removeClass('_lock');
                                }
                                resetNum();
                            }else{
                                //跨天，记录文案更新
                                if(data.ttid > data.tid){
                                    oTab.eq(1).removeClass('_lock');
                                }
                            }
                        }

                        //不轮是否有结果页，都要显示
                        //刷新轮次
                        switch (data.ttid - data.tid) {
                            case 0:
                                oRound.text('今日第' + data.cnum + '场');
                                break;
                            case 1:
                                oRound.text('昨日第' + data.cnum + '场');
                                break;
                            default:
                                oRound.text('前日第' + data.cnum + '场');
                                break;
                        }

                        oTit1.html('第' + data.round + '轮竞猜，幸运数字不变，累计秘银<em><strong>' + formatSilver(data.silver_all, '万', '</strong>') + '</em>'); //当前累计秘银//主标题

                        var sTitle2 = '';
                        if(data.hasOwnProperty('this_lucky') && data.this_lucky.length > 0){
                            sTitle2 = '本场你投过的数字：' + data.this_lucky.join('、');
                        }else{
                            sTitle2 = '消耗秘银猜幸运数字，猜对平分累计秘银'
                        }
                        oTit2.text(sTitle2); //副标题

                        oAct.text('账户余额：' + data.silver_left + '秘银');//帐户余额

                        oPop.attr('data-th', data.cnum);
                        oPop.attr('data-rd', data.round);
                        oPop.attr('data-td', data.tid);
                        iOldcnum = data.cnum;
                        iOldRound = data.round;

                        // 结果页还是非结果页: type
                        if (data.type == 0) {
                            oPRes.removeClass('_lock');
                            onPlay(data);
                            oSec2.html('').hide();
                            countDown(oSec1, data.sec, '倒计时', '秒公布结果<span>.</span><span>.</span><span>.</span>', 50); // 倒计时
                        } else if (data.type == 1) {
                            bBet = false;
                            if (!oPRes.hasClass('_lock')) {
                                if(!first && data.lucky != 0) {
                                    oFullList.children().remove();
                                    getRank();
                                }
                                showResult(data);
                            }
                            oSec1.html('').hide();
                            countDown(oSec2, data.sec, '倒计时', '秒开始<span>.</span><span>.</span><span>.</span>', 20); // 倒计时
                        } else {
                            //系统繁忙
                        }
                    } else if (data.r == -7) {
                        //余额不足 => 不会有
                    } else {
                        //系统繁忙 => 错误时均不做处理 5s 后再次刷新
                    }

                    if (data.r == -10) {
                        oBusyText.html('您的操作过于过频繁<span>.</span><span>.</span><span>.</span>');
                        oBusy.show();
                    } else {
                        if (data.hasOwnProperty('sec')) {
                            if (data.sec >= 5) {
                                setTimeout(getData, 5000);
                            } else if(data.sec == 0){
                                setTimeout(getData, 2100);
                            } else {
                                setTimeout(getData, data.sec * 1000);
                            }
                        } else {
                            setTimeout(getData, 5000);
                        }
                    }

                }

            },
            error: function() {
                oBusyText.html('网络不稳定，正在重试<span>.</span><span>.</span><span>.</span>');
                oBusy.show();
                setTimeout(getData, 5000);
            }
        });

    }

    // 重置数字框按钮
    function resetNum(){
        oNums.find('span').attr('class', 'i-lnm-select').text('');
        oConf.attr('class', 'btn-lnm-ok');
        oSub.addClass('btn-4-disable').text('投入0秘银').prev().text('请选择数字');
    }

    // 置灰
    function setGrey(){
        oConf.attr('class', 'btn-sml-disable');
        oReset.attr('class', 'btn-sml-disable');
        oUnit.addClass('btn-lnm-disable');// 数字盘置灰
        onmHandler.addClass('btn-lnm-handler-disable');

    }

    // 置亮
    function setLight(){
        oConf.attr('class', 'btn-lnm-ok');
        oReset.attr('class', 'btn-lnm-reset');
        oUnit.removeClass('btn-lnm-disable');
        onmHandler.removeClass('btn-lnm-handler-disable');
    }

    // 倒计时显示
    function countDown(obj, sec, tx1, tx2, top) {
        sec = Number(sec);
        var iCntS, iSec = obj.text().replace(/\D/g, '');

        if (iSec == '') { // 初次展示
            if (sec > top) {
                iSec = top;
                obj.html(tx1 + top + tx2).show();
            } else {
                iSec = sec;
                obj.html(tx1 + sec + tx2).show();
            }
        } else if (iSec == 0) {
            //
        } else {
            // iSec--;
        }

        if (iSec == 0) {
            iCntS = false;
        } else if (iSec == top) { // (top, ~)s
            iCntS = sec / top * 1000;
        } else { // sec 无负值[top, 0)
            if (sec == 0) {
                iCntS = 2 / iSec * 1000;
            } else {
                iSec--;
                iCntS = sec / iSec * 1000; // 小于5秒时，防止跳秒
            }

        }

        clearInterval(timersec);
        if (iCntS) {
            timersec = setInterval(function() {
                if (iSec > 0) {
                    obj.html(tx1 + iSec + tx2).show();
                    iSec--;
                } else {
                    obj.html(tx1 + '0' + tx2).show();
                    clearInterval(timersec);
                }
            }, iCntS);
        }

    }

    // 格式化水晶展示
    // res => 待格式化数值，unit => 单位，txt => 附加字段
    function formatSilver(res, unit, txt) {
        var iRes = Number(res);
        if(!txt) txt = '';
        return (iRes >= 10000) ? (iRes / 10000).toFixed(4).replace(/\.0+$|0*$/g, '') + txt + unit: iRes + txt;
    }

    // 数字盘展示
    function showNum(num){
        var sMyNum = String(num);
        if(sMyNum.length == 1){
            oPNum.eq(0).text('0');
            oPNum.eq(1).text(sMyNum);
            //解决部分手机数字2无法单独显示
            if(sMyNum == 2){
                fixNum(1, 2);
            }
        }else{
            var sNum1 = sMyNum.substring(0 ,1),
                sNum2 = sMyNum.substring(1 ,2);
            oPNum.eq(0).text(sNum1);
            oPNum.eq(1).text(sNum2);
            //解决部分手机数字2无法单独显示
            if(sNum1 == 2){
                fixNum(0, 2);
            }
            if(sNum2 == 2){
                fixNum(1, 2);
            }
        }
    }

    function onPlay(data) {

        oPRes.hide(); //关闭结果窗口
        oAddnum.hide(); //隐藏收入动画

        if(data.silver_bet == 0){
            // resetNum();// 不能刷新数字，及提交，以面板为准
            if(!onmHandler.hasClass('_lock')) setLight();
            if(oNums.find('.i-lnm-selected').length == 0) {
                oSub.addClass('btn-4-disable').text('投入0秘银').prev().text('请选择数字'); // 投注按钮置灰
            }
            if(oNums.find('.i-lnm-selected').length == 5) {
                oConf.attr('class', 'btn-sml-disable'); // 确认按钮置灰
            }
            bBet = true;
        }else{
            setGrey();
            oSub.addClass('btn-4-disable').text('投入' + formatSilver(data.silver_bet, '万') + '秘银').prev().text('结果即将公布'); // 投注按钮置灰
            bBet = false;
            showNum(data.bet_lucky[data.bet_lucky.length-1]);// 数字盘
            showBetNums(data.bet_lucky);// 已选数字展示
        }

    }

    // 已选数字展示
    function showBetNums(num){
        var oShow = oNums.find('span'),
            iLen = num.length;
        oShow.attr('class', 'i-lnm-select').text('');
        for (var i = 0; i < iLen; i++) {
            oShow.eq(i).attr('class', 'i-lnm-selected').text(num[i]);
        }
    }

    //展示结果页
    function showResult(data) {

        var oResContent = oPRes.find('.pop-lnm-result'),
            sLuckNum = String(data.lucky);

        setGrey(); // 数字盘置灰
        oSub.addClass('btn-4-disable').text('投入' + ((data.silver_bet == 0) ? '0' : formatSilver(data.silver_bet, '万')) + '秘银').prev().text('游戏即将开始'); // 投注按钮置灰
        if(data.silver_bet > 0) showNum(data.bet_lucky[data.bet_lucky.length-1]);// 数字盘
        showBetNums(data.bet_lucky);// 已选数字展示
        oPRes.addClass('_lock').show();

        if (data.result > 0) {
            oAddnum.text('+' + data.result).show(); //收入水晶动画
            setTimeout(function(){
                oAddnum.hide();
            }, 1050);
        }

        if(sLuckNum == 0){// 本场未结束
            oResContent.html('<h1>本场结果</h1> <div class="pop-lnm-textbox"> <h2>游戏继续！</h2> <p>没有用户猜中幸运数字</p> </div> <div class="pop-lnm-my"> <p>累计秘银奖金<em>' + formatSilver(data.silver_all, '万') + '</em></p> </div> <div class="lnm-nextgame g-pop-loading">下一轮马上开始<span>.</span><span>.</span><span>.</span></div>')
        }else{// 本场已结束
            var sNum1, sNum2;
            if(sLuckNum.length == 1){
                sNum1 = '0';
                sNum2 = sLuckNum;
            }else{
                sNum1 = sLuckNum.substring(0 ,1);
                sNum2 = sLuckNum.substring(1 ,2);
            }

            oResContent.html('<h1>本场结果</h1> <div class="pop-lnm-textbox"> <h2>幸运数字为：<span class="i-lnm-number i-lnm-number-' + sNum1 + '"></span><span class="i-lnm-number i-lnm-number-' + sNum2 + '"></span></h2> <p>共' + data.num + '人猜中幸运数字</p> </div> <div class="pop-lnm-my"> <p>我的秘银奖金<em>' + formatSilver(data.result, '万') + '</em></p> <p>累计秘银奖金<em>' + formatSilver(data.silver_all, '万') + '</em></p> </div> <p class="pop-lnm-tip">(秘银奖金已直接入账)</p> <div class="lnm-nextgame g-pop-loading">新的幸运数字马上生成<span>.</span><span>.</span><span>.</span></div>');
        }
        oPRes.show(); //显示结果窗口
    }

    //投注
    function setDem(obj) {
        oBusyText.html('请稍等<span>.</span><span>.</span><span>.</span>');
        oBusy.show();
        $.ajax({
            url: './index.php?r=lucky/bet',
            type: 'POST',
            dataType: 'json',
            data: obj,
            success: function(data) {

                oBusy.hide();
                if (data.r == 0) {
                    //更新累计秘银 和 投注秘银
                    oTit1.find('em').html('<strong>' + formatSilver(data.silver_all, '万', '</strong>')); //当前累计秘银//主标题
                    // oTit2.html('我本轮投入了<span>' + formatSilver(data.silver_bet, '</span>') + '秘银'); //我本轮投入了 //副标题
                    setGrey();//投注成功时，拉霸 && 上下箭头变灰
                    oSub.addClass('btn-4-disable').prev().text('结果即将公布'); // 投注按钮置灰

                    refreshSilver(obj.num * 10000, 0);//消耗多少秘银
                } else if (data.r == -5) {
                    //本轮已结束
                    oErrText.text('已结束，下一次猜要早点噢…');
                    oErr.show();
                } else if (data.r == -7) {
                    //余额不足
                    oErrText.show().text('秘银余额不足噢…');
                    oErr.show();
                } else if (data.r == -9) {
                    //余额不足
                    oErrText.show().text('每场最多投入1000万秘银~');
                    oErr.show();
                } else if (data.r == 132) {
                    oErrText.show().text('网络不稳定，请稍候重试…');
                    oErr.show();
                    reSetCookie('lucknumcnt', false);
                } else if (data.r == -10) {
                    oErrText.show().text('您的操作过于过频繁…');
                    oErr.show();
                } else {
                    oErrText.show().text('网络不稳定，请稍候重试…');
                    oErr.show();
                }

            },
            error: function() {
                oBusy.hide();
                oErrText.show().text('网络不稳定，请稍候重试…');
                oErr.show();
            }
        });

    }

    //历史记录
    function getRank(pop) {
        if(pop){
            oBusyText.html('请稍等<span>.</span><span>.</span><span>.</span>');
            oBusy.show();
        }

        var sClass = oTab.eq(1).removeClass('_lock').attr('class');
        oTab.eq(1).attr('class', sClass + ' _lock');

        $.ajax({
            url: './index.php?r=lucky/rank',
            type: 'POST',
            dataType: 'json',
            success: function(data) {
                // data.ttid = 20160317;
                oBusy.hide();

                if (data.r == 0) {
                    // oErr.hide();
                    if(!data.hasOwnProperty('list')) {
                        oErrText.show().text('网络不稳定，获取记录出错');
                        oErr.show();
                        return;
                    }

                    var sContent = '';
                    for (var i = 0; i < data.list.length; i++) {
                        if(data.ttid - data.list[i].tid <= 1){
                            if(i == 0){
                                sContent = writeMainRecList(true, $.extend({}, {ttid: data.ttid, mid: data.mid}, data.list[0], {arrs: data.arrs}), false);
                                oFullList.append(sContent);

                            }else{
                                sContent = writeMainRecList(false, $.extend({}, {ttid: data.ttid, mid: data.mid}, data.list[i]), false);
                                oFullList.append(sContent);
                            }

                        }
                    }

                    $('._fold').off()
                    .on('tap', function(){
                        var oRecUnit = $(this).parent().parent();

                        if($(this).hasClass('btn-fold')){
                            $(this).attr('class', 'btn-unfold _fold _lock').text('展 开');
                            oRecUnit.removeClass('rec-unit-show');
                        }else{
                            if($(this).hasClass('_lock')){
                                $(this).attr('class', 'btn-fold _fold _lock').text('收 起');
                                oRecUnit.addClass('rec-unit-show');
                            }else{
                                getRankDetail(oRecUnit, {tid: oRecUnit.data('td'), cnum: oRecUnit.find('.rec-date > span').text()});
                            }
                        }

                    });
                }else if (data.r == -10) {
                    oTab.eq(1).removeClass('_lock');
                    if(pop){
                        oErrText.show().text('您的操作过于过频繁…');
                        oErr.show();
                    }
                } else {
                    oTab.eq(1).removeClass('_lock');
                    if(pop){
                        oErrText.show().text('网络不稳定，正在重试…');
                        oErr.show();
                    }
                }

            },
            error: function() {
                oBusy.hide();
                oTab.eq(1).removeClass('_lock');
                if(pop){
                    oErrText.show().text('网络不稳定，正在重试…');
                    oErr.show();
                }
            }
        });

    }

    //历史记录详情
    function getRankDetail(obj, oData) {

        oBusyText.html('请稍等<span>.</span><span>.</span><span>.</span>');
        oBusy.show();
        $.ajax({
            url: './index.php?r=lucky/rankdetail',
            type: 'POST',
            dataType: 'json',
            data: oData,
            success: function(data) {
                oBusy.hide();

                if (data.r == 0) {
                    if(!(data.hasOwnProperty('arrs') || data.hasOwnProperty('mid'))) {
                        oErrText.show().text('网络不稳定，获取记录出错');
                        oErr.show();
                        return;
                    }
                    var sContent = writeMainRecList(false, $.extend({}, {mid: data.mid}, {arrs: data.arrs}), true);
                    obj.find('.rec-list-main').append(sContent);
                    obj.find('._fold').attr('class', 'btn-fold _fold _lock').text('收 起');
                    obj.addClass('rec-unit-show');

                }else if (data.r == -10) {
                    oErrText.show().text('您的操作过于过频繁…');
                    oErr.show();
                } else {
                    oErrText.show().text('网络不稳定，正在重试…');
                    oErr.show();
                }

            },
            error: function() {
                oBusy.hide();
                oErrText.show().text('网络不稳定，正在重试…');
                oErr.show();
            }
        });

    }

    //解决部分手机数字2无法单独显示
    function fixNum(eq, num){
        oPNum.eq(eq).html('&nbsp' + num + '&nbsp');
    }

    //投注
    function sendBet(){
        var oLuck = oNums.find('.i-lnm-selected'),
            iLen = oLuck.length, iLuck = '';

        if(iLen == 0){
            oErrText.show().text('已结束，下一次猜要早点噢…');
            oErr.show();
        }else{
            for (var i = 0; i < iLen; i++) {
                iLuck += oLuck.eq(i).text() + ((i < iLen-1) ? ',' : '');
            }

            var oData = {
                    cnum: oPop.data('th'),
                    tid: oPop.data('td'),
                    round: oPop.data('rd'),
                    lucky: iLuck
                };
            setDem(oData);
        }


    }

    /**
     * @desc  充值组件
     * @param {Zepto}    btnId  (必需)调用页面(A) - 充值xx按钮对象
     * @param {Function} callFn [可选]充值组件 - 页面支付成功回调函数，更新A 数据。带参数({silver:秘银数量, diamond: 钻石数量});
     * @param {Function} wxFn   [可选]充值组件 - 微信支付成功回调函数，更新A 数据。带参数(diamond) // diamond 钻石数量
     * @param {Object}   p      [可选]json 参数列表。可选参数 {closeFn: // 关闭充值组件回调函数}
     * @example  Pay.init($('a.pay_btn_js'), Raider.paySuccessCallFn, Raider.paySuccessWxFn, {closeFn: Pay.closePayFn});
     */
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
            pop_pay.find('iframe').attr('src', 'https://1-api-red.xunlei.com/index.php?r=kcv3/pay&tab=' + ($(this).data('type')||0) + '&srcid=9');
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
        },
        // 关闭充值组件回调函数
        __closeFn: function(fn) {
            window.PayCloseFn = function() {
                typeof fn === 'function' && fn();
            };
        }
    };

    //渲染记录页 => return 的是每一条的记录，带详细页
    //when arr.arrs.length equal 0，return header only, no detail
    function writeMainRecList(first, arr, list){
        //first => true, full new page
        //first => false, insert first record to page
        var bFlag = false, sListLi = '', sDay = '';

        if(arr.hasOwnProperty('arrs')) {
            for (var i = 0; i < arr.arrs.length; i++) {
                //return array, at most has one id which equal myid
                if(arr.mid){
                    bFlag = (arr.arrs[i].mid == arr.mid);// hightlight in normal list
                }

                sListLi += '<li' + (bFlag ? ' class="highlight_bg"' : '') + '> <div class="u"><span class="ids">' +
                            (bFlag ? '我自己' : arr.arrs[i].mid) + '</span></div> <div class="u">' +
                            arr.arrs[i].count + '</div> <div class="u">' +
                            arr.arrs[i].numC + '</div> <div class="u">' +
                            formatSilver(arr.arrs[i].award, '万') + '</div> </li>';
            }
        }

        if(!list){
            if(arr.ttid - arr.tid == 1){
                sDay = '昨';
            }else if(arr.ttid == arr.tid){
                sDay = '今';
            }
        }
        var sContent = '<div class="rec-unit' + (first ? ' rec-unit-show' : '') + '" data-td ="' + arr.tid + '"> <div class="rec-txt"> <p class="rec-date">' +
                    sDay + '日第<span>' + arr.cnum + '</span>场 （幸运数字：' +
                    arr.lucky + '）</p> <p class="rec-num">秘银奖金<em><strong>' + formatSilver(arr.silver, '万', '</strong>') + '</em>&nbsp&nbsp参与人数：' + arr.num + '</p> <a class="' +
                    (first ? 'btn-fold _fold _lock">收 起' : 'btn-unfold _fold">展 开') +
                    '</a> </div> <div class="rec-list"> <ul class="rec-list-tit"> <li> <div class="u">矿主ID</div> <div class="u">参与轮次(次)</div> <div class="u">已选数字(个)</div> <div class="u">秘银奖金</div> </li> </ul> <div class="rec-listbox"> <ul class="rec-list-main">' +
                    sListLi + '</ul> </div> </div> </div>';

        return (list ? sListLi : sContent);

    }

    //****************************************************//
    //初始化
    getData(true);
    getRank();
    sessionStorage.setItem('lucknumcnt', 0);

    if (getCookie('lucknumck') == '1') {
        oCheck.prop('checked', true);
    }

    // 充值
    var payid = $('a.pay_btn_js');
    Pay.init(payid);
});

$('body').append('<iframe src="crystalcmd://settitle/?title=幸运数字" style="display:none;"/>');

window.common = {
    action: {
        slideBack: function() {
            var url = location.href,
                menu = url.indexOf('&menu=') !== -1 ? url.slice(url.indexOf('&menu=') + 6) : '';
            location.href = menu ? menu : 'crystalcmd://closeWebview/';
        }
    }
};
