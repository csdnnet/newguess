(   // 设置缩放
    function(){
        var zoom = $(window).width() / 540;
        var winH = $(window).height();

        $('div.gww').css({
            "-webkit-transform-origin": "top left",
            "-webkit-transform": "scale(" + zoom + ")",
            "height": winH / zoom
        }).show();
        $('div.g-popwp').css({
            "-webkit-transform-origin": "top left",
            "-webkit-transform": "scale(" + zoom + ")",
            "height": winH / zoom
        }).show();

    }
)();

$(function() {
    var oRound = $('h1.sth > span'); //第几轮
    var oTit = $('.sthbox'), //标题
        oTit1 = oTit.find('h2'), //大标题
        oTit2 = oTit.find('p'); //小标题
    var oAct = $('p.account-info > span');
    var oRecent = $('dl.gww-result-dl > dd');// 近期结果
    var ogPop = $('.g-pop');
    var oPRes = ogPop.eq(0); //结果窗口
    var oPop = ogPop.eq(1),
        oPopText = oPop.find('.ctr'); //确认弹窗
    var oErr = ogPop.eq(2),
        oErrText = oErr.find('.ctr'),
        //oErrCls = oErr.find('.g-close'),
        oErrBtn = oErr.find('.g-popbtn'); //错误弹窗
    var oBusy = ogPop.eq(3),
        oBusyText = oBusy.find('.g-pop-loading');//系统忙
    var oTips = ogPop.eq(4);
    var oLBox = $('#lbox').find('div'),
        oRBox = $('#rbox').find('div'); //选择窗口
    var oCBtn = $('#lbtn, #rbtn'); //确认下注
    var oSumBox = $('.sth-sum');
    var oBox = $('.sth-list').find('li');
    var oAddnum = $('.gww-addnum');// 收入水晶动画
    //var ogwMain = $('.gww-main > h1');//优惠提示
    var oCheck1 = $('#tip1'),//二次确认选择框
        oCheck2 = $('#tip2');
    var oNum = oBox.eq(0).find('.i-num'); //左边小数字
    var oRes = $('.pop-gww-profit');//结果页

    //*************************************//
    //关闭窗口
    $('.g-close').on('tap', function() {
        ogPop.hide();
        oPop.find('.ctr').text('');
        oErr.find('.ctr').text('');
    });
    oErrBtn.on('tap', function() {
        oErr.hide();
    });

    //下注选择
    oLBox.on('tap', function() {
        var sInd = $(this).index();
        oLBox.removeClass('on');
        $(this).addClass('on');
        oPop.attr('data-lnum', sInd);
        setCookie('guesswhocpleft', sInd, true);
    });
    oRBox.on('tap', function() {
        var sInd = $(this).index();
        oRBox.removeClass('on');
        $(this).addClass('on');
        oPop.attr('data-rnum', sInd);
        setCookie('guesswhocpright', sInd, true);
    });

    //下注确认窗口弹出
    oCBtn.on('tap', function() {
        if ($(this).hasClass('btn-1')) {
            var iInd = oCBtn.index(this);
            oPop.attr('data-or', iInd);

            if(getCookie('guesswhocpck') == '1'){
                setDem(getDemData(oPop));
            }else{
                switch (iInd) {
                    case 0:
                        oPopText.text('确定猜左方赢吗？');
                        break;
                    case 1:
                        oPopText.text('确定猜右方赢吗？');
                        break;
                }
                oPop.show();
            }

        }
    });

    //下注确认窗口按钮
    oPop.find('.btn').eq(0).on('tap', function() {
        delCookie('guesswhocpck');
        oCheck1.prop('checked', false);
        oPop.hide();
    });
    oPop.find('.btn').eq(1).on('tap', function() {

        if(oCheck1.is(':checked')){
            setCookie('guesswhocpck', '1', false);
        }else{
            delCookie('guesswhocpck');
        }

        setDem(getDemData(oPop));
        oPop.hide();
    });

    //首次进入提示
    oTips.find('.btn').on('tap', function() {
        if(oCheck2.is(':checked')){
            setCookie('guesswhocptip', '1', true);
        }else{
            delCookie('guesswhocptip');
        }
        oTips.hide();
    });

    // ********************************//
    //获得cookie
    function getCookie(name){
        var reg = new RegExp("(?:^|)" + name + "=([^;]*)(?:;|$)", "gi");
        if(reg.test(document.cookie)){
            return decodeURIComponent(RegExp['$1']);
        }else{
            return null;
        }
    }

    function refreshCryst(sub, add){
        location.href = 'crystalcmd://openBx/?deccrystal=' + sub + '&crystalcount=' + add;
    }

    //设置cookie
    function setCookie(name, value, forever) {
        var today = nowDate = new Date();
        if(forever){
            nowDate.setTime(today.getTime() + 1000*60*60*24*365);
        }else{
            nowDate.setHours(23);
            nowDate.setMinutes(59);
            nowDate.setSeconds(59);
        }

        document.cookie = name + "=" + escape(value) + "; expires=" + nowDate.toUTCString() +  "; path=/";
    }

    //删除cookie
    function delCookie(name) {
        var nowDate = new Date();
        nowDate.setTime(nowDate.getTime() -1);
        document.cookie = name + "=''; expires=" + nowDate.toGMTString() +  "; path=/";
    }

    //格式化投注post data
    function getDemData(obj){
        var oData = {};
        oData.th = obj.data('th');

        switch (Number(obj.data('or'))) {
            case 0:
                oData.num = changeDia(obj.data('lnum'));
                oData.side = 1; //'left';
                break;
            case 1:
                oData.num = changeDia(obj.data('rnum'));
                oData.side = 2; //'right';
                break;
        }
        return oData;
    }

    function changeCrystal(num){
        var sCls = '';
        if(num > 0 && num < 7){
            sCls = 'i-num-crystal-' + num;
        }
        return sCls;
    }

    function changeNum(num, fg) {
        var sCls = '';
        switch (fg) {
            case 'win':
                if(num > 0 && num < 7){
                    sCls = 'i-num-' + num;
                }
                break;
            case 'lose':
                if(num > 0 && num < 7){
                    sCls = 'i-num-lose-' + num;
                }
                break;
            case 'tie':
                if(num > 0 && num < 7){
                    sCls = 'i-num-draw-' + num;
                }
                break;
        }

        return sCls;
    }

    function changePos(num) {
        var sPos;
        if(num > 0 && num < 4){
            sPos = 'i-num-position-' + num;
        }
        return sPos;
    }

    function changeSway(fg){
        var sCls = '';
        switch (Number(fg)) {
            case 0:
                sCls = 'i-gww-draw';
                break;
            case 1:
                sCls = 'i-gww-left';
                break;
            case 2:
                sCls = 'i-gww-right';
                break;
        }

        return sCls;
    }

    //拉到一轮结果后，动画函数
    function aniNum(side, num, pos) {
        var sPos, ind;
        var sCls = changeNum(num, 'win');
        switch (side) {
            case 'left':
                ind = 0;
                break;
            case 'right':
                ind = 1;
                break;
        }

        sPos = changePos(pos);

        var oCurnum = oBox.eq(ind).find('.i-num').eq(pos - 1);
        if (!oCurnum.hasClass(sPos)) {
            var sAni = 'ani_light_center';
            switch(Math.ceil(3*Math.random())){
                case 1:
                    sAni = 'ani_light_center';
                    break;
                case 2:
                    sAni = 'ani_light_right';
                    break;
                case 3:
                    sAni = 'ani_light_left';
                    break;
            }

            oBox.eq(ind).find('.ani_stone_wp').addClass('ani').find('.ani_light').attr('class', 'ani_light ' + sAni);
            setTimeout(function() {
                oCurnum.attr('class', 'i-num ' + sCls + ' ' + sPos);
            }, 1200);
        }
    }

    //动画，先右后右
    function lrMove(data) {
        aniNum('left', data.cryst_left, 2); //left
        setTimeout(function() {
            changePile(0, data.cryst_left);//显示左水晶堆
            aniNum('right', data.cryst_right, 2); //right
            setTimeout(function() {
                changePile(1, data.cryst_right);//显示右水晶堆
                oBox.find('.ani_stone_wp').attr('class', 'ani_stone_wp').hide();
            }, 2500);
        }, 2500);
    }

    //转换水晶堆
    function changePile(ind, num){
        oBox.eq(ind).find('.i-num-crystal').attr('class', 'i-num-crystal ' + changeCrystal(num)).show();
    }

    //转换水晶数
    function changeDia(num) {
        var res = 0;
        switch (Number(num)) {
            case 0:
                res = 1;
                break;
            case 1:
                res = 10;
                break;
            case 2:
                res = 100;
                break;
        }
        return res;
    }

    //已有数字初始化
    function showPass(round, num, dir) {
        var sCls, sPos, ind;
        switch (dir) {
            case 'left':
                ind = 0;
                break;
            case 'right':
                ind = 1;
                break;
        }

        sCls = changeNum(num, 'win');
        sPos = changePos(round);
        oBox.eq(ind).find('.i-num').eq(round - 1).attr('class', 'i-num ' + sCls + ' ' + sPos + ' no-animate');

    }

    //初始化小数字 & 秒
    function initNum() {
        oBox.find('.ani_stone_wp').attr('class', 'ani_stone_wp').show().parent().find('.i-num').attr('class', 'i-num').parent().find('.i-num-crystal').attr('class', 'i-num-crystal');
        oTit2.html('<em></em>');
        oRes.removeClass('_lock');
    }

    function initStone(){
        oBox.find('.ani_stone_wp').attr('class', 'ani_stone_wp').show();
        oBox.find('.i-num-crystal').attr('class', 'i-num-crystal').hide();
    }

    //数组求和
    function addArray(data){
        if(typeof(data) == 'object'){
            var iTot = 0;
            for (var i = data.length - 1; i >= 0; i--) {
                iTot += Number(data[i]);
            }
            return iTot;
        }else{
            return data;
        }
    }

    //格式化统计数据
    function formatBox(obj, l, r, ml, mr){
        var iLTot = addArray(l),
            iRTot = addArray(r);//总金石数

        obj.eq(0).html('累计<strong>' + iLTot + '万</strong>水晶<br/>我投入了' + ml + '万'); //left box
        obj.eq(1).html('累计<strong>' + iRTot + '万</strong>水晶<br/>我投入了' + mr + '万'); //right box
    }

    function reSetCookie(name, callback) {
        var count = sessionStorage.getItem(name);
        if (!count || + count < 10) {
            count ? sessionStorage.setItem(name, + count + 1) : sessionStorage.setItem(name, 1);
            location.href = 'crystalcmd://writecookie/';
            if(callback) setTimeout(callback, 100);
        } else {
            sessionStorage.setItem('guesswhcpcnt', 0);
            oBusyText.html('网络不稳定，正在重试<span>.</span><span>.</span><span>.</span>');
            oBusy.show();
            if(callback) setTimeout(callback, 20000);
        }
    }

    //调取公共接口获得数据
    function getData() {

        $.ajax({
            url: './index.php?r=guesswin/guess_v2/enter',
            type: 'POST',
            dataType: 'json',
            // data: {param1: 'value1'},
            // jsonp: '',
            success: function(data) {
                oBusy.hide();
                if (data.r == 132){
                    reSetCookie('guesswhcpcnt', getData);
                }else {
                    if (data.r == 0) {
                        //场次不对时要刷新全部数据
                        if (oRound.text() != data.th) {
                            initNum();
                        }

                        var cRound = oRound.text().replace(/\D/g, '');
                        //不轮是否有结果页，都要显示
                        oRound.text(data.th); //刷新轮次
                        formatBox(oSumBox, data.gold_left, data.gold_right, addArray(data.gold_left_mine), addArray(data.gold_right_mine));
                        //帐户余额
                        oAct.text(data.cryst);

                        oPop.attr('data-th', data.th);
                        for (var i = 0; i < data.history_results.length; i++) {
                            oRecent.eq(i).find('i').attr('class', changeSway(data.history_results[i]));
                        }

                        if (data.type == 0) {
                            oRes.removeClass('_lock');
                            oPRes.hide(); //关闭结果窗口
                            oAddnum.hide();//隐藏收入动画
                            //跟据不同轮次，确定小标题文字
                            var cText = '';
                            if (Number(data.status) == 1) {
                                if(cRound != data.th) oTit2.html('<em></em>');
                                initStone();
                                cText = '猜左右哪方会获胜？';
                                if(data.gold_left_mine > 0){
                                    oCBtn.eq(0).attr('class', 'btn btn-1');
                                    oCBtn.eq(1).attr('class', 'btn btn-3');
                                }else if(data.gold_right_mine > 0){
                                    oCBtn.eq(0).attr('class', 'btn btn-3');
                                    oCBtn.eq(1).attr('class', 'btn btn-1');
                                }else{
                                    oCBtn.attr('class', 'btn btn-1');
                                }
                                countDown(oTit2, data.sec, '左右切原石，切出水晶数大的一方获胜！<em>', '秒</em>', 30);// 倒计时
                            } else if (Number(data.status) == 0) { //开奖
                                clearInterval(timer);
                                cText = '正在切原石…';
                                oTit2.html('<em></em>');
                                oCBtn.attr('class', 'btn btn-3');
                                if (!oNum.eq(1).hasClass('i-num-position-2')) {
                                    initStone();
                                    lrMove(data);
                                }

                            } else {
                                //系统忙，或再次发请求，刷新
                            }
                            oTit1.html(cText); //主标题
                        } else if (data.type == 1) {
                            if(!oRes.hasClass('_lock')){
                                showResult(data);
                            }
                        } else {
                            //系统繁忙
                        }
                    } else if (data.r == -7) {
                        //余额不足 => 不会有
                    } else {
                        //系统繁忙 => 错误时均不做处理 5s 后再次刷新
                    }

                    if(data.r == -10){
                        oBusyText.html('您的操作过于过频繁<span>.</span><span>.</span><span>.</span>');
                        oBusy.show();
                    }else{
                        if(data.hasOwnProperty('sec')){
                            if(data.sec >= 3){
                                setTimeout(getData, 3000);
                            }else if(data.sec == 0){
                            	setTimeout(getData, 1100);
                            }else{
                                setTimeout(getData, data.sec * 1000);
                            }
                        }else{
                            setTimeout(getData, 3000);
                        }
                    }

                }

            },
            error: function(e) {
                oBusyText.html('网络不稳定，正在重试<span>.</span><span>.</span><span>.</span>');
                oBusy.show();
                setTimeout(getData, 3000);
            }
        });

    }

    var timer = null;
    // 倒计时显示
    function countDown(obj, sec, tx1, tx2, top){
        sec = Number(sec);
        var iCntS, iSec = obj.find('em').text().replace(/\D/g, '');

            if(iSec == ''){// 初次展示
                if(sec > top){
                    iSec = top;
                    obj.html('' + tx1 + top + tx2);
                }else{
                    iSec = sec;
                    obj.html('' + tx1 + sec + tx2);
                }
            }else if(iSec == 0){
                //
            }else{
                // iSec--;
            }

            if(iSec == 0){
                iCntS = false;
            }else if(iSec == top){// (top, ~)s
                iCntS = sec/top * 1000;
            }else{// sec 无负值[top, 0)
                if(sec == 0){
                    if(iSec != 1) {
                        iCntS = 1 / iSec * 1000;
                    }else{
                        iCntS = false;
                    }
                }else{
                    iSec--;
                    iCntS = sec/iSec * 1000;// 小于3秒时，防止跳秒
                }

            }

        clearInterval(timer);
        if(iCntS){
            timer = setInterval(function(){
                if(iSec > 0){
                    obj.html('' + tx1 + iSec + tx2);
                    iSec--;
                }else{
                    obj.html(tx1 + '0' + tx2);
                    clearInterval(timer);
                }
            }, iCntS);
        }

    }

    //格式化水晶展示
    function formatCryst(res){
        var iRes = Number(res);
        return (iRes >= 10000) ? (iRes / 10000).toFixed(4).replace(/\.0+$|0*$/g,'') + '万' : iRes;
    }

    //展示结果页
    function showResult(data) {
        var oTr = oPRes.find('tbody > tr');
        var oCgop = oPRes.find('colgroup > col');
        var aRes = [], iTnum = '', sRes = '';

        clearInterval(timer);
        oTit1.html('正在切原石…');
        oTit2.html('<em></em>');
        oCBtn.attr('class', 'btn btn-3');

        if (!oNum.eq(2).hasClass('i-num-position-2')) {
            showPass(2, data.cryst_left, 'left');
            showPass(2, data.cryst_right, 'right');
            changePile(0, data.cryst_left);
            changePile(1, data.cryst_right);
            oBox.find('.ani_stone_wp').attr('class', 'ani_stone_wp').hide();
        }

        switch (Number(data.win)) {
            case 0:
                oRes.hide(); //平局时不显示倒数三行
                aRes = ['tie', 'tie'];
                iTnum = 0;
                sRes = '<p>平局</p>'; //投入最多
                break;
            case 1:
                aRes = ['win', 'lose'];
                iTnum = Number(data.gold_right)+Number(data.gold_left);
                sRes = '<p>矿主ID' + data.max_bet_mid + '，投入左方' + data.max_bet_gold + '万<br/>按1.1倍计算，收益' + formatCryst(data.max_result) + '水晶！</p>'; //投入最多
                break;
            case 2:
                aRes = ['lose', 'win'];
                iTnum = Number(data.gold_right)+Number(data.gold_left);
                sRes = '<p>矿主ID' + data.max_bet_mid + '，投入右方' + data.max_bet_gold + '万<br/>按1.1倍计算，收益' + formatCryst(data.max_result) + '水晶！</p>'; //投入最多
                break;
        }
        oTr.eq(4).find('td > .pop-gww-p').html(sRes);

        oRes.addClass('_lock').show();

        if(data.result > 0) oAddnum.text('+' + data.result).show();//收入水晶动画

        if (data.win == 0) {
            oPRes.find('.pop-gww-tit > p').html('<p>总共有<span>' + data.num + '</span>人参与，<br>本场平局，水晶将自动返回账户！</strong></p>');
        } else {
            oPRes.find('.pop-gww-tit > p').html('<p>总共有<span>' + data.num + '</span>人参与，<br>胜方总共收获<strong>' + iTnum + '万水晶！</strong></p>'); //参与总人数 && 金石数量
        }

        var sGround, sMenu, i, j;
        oTr.eq(0).find('td').remove();
        for (i = 0; i < 2; i++) { //左右两个大框
            switch (aRes[i]) {
                case 'win':
                    sGround = 'gww-tb-c2'; //背景色
                    sMenu = 'i-win'; // vs 界面显示赢字眼
                    break;
                case 'lose':
                    sGround = 'gww-tb-c3';
                    sMenu = 'i-lose';
                    break;
                case 'tie':
                    sGround = 'gww-tb-c4';
                    sMenu = 'i-draw';
                    break;
            }
            //统一标识
            oCgop.eq(i + 1).attr('class', sGround); //背景色

            if(aRes[i] != 'tie'){
                oTr.eq(0).append('<td>' + ((i == 0) ? '左':'右') +'方：<i class="' + sMenu +'"></i></td>');// vs 界面显示赢字眼
            }else{
                if(i == 0) oTr.eq(0).append('<td colspan="6"><i class="' + sMenu +'"></i></td>');// vs 界面显示赢字眼
            }


            var omList = oTr.eq(1).find('td'),
                sCls,
                aCry = [data.cryst_left ,data.cryst_right],
                atDem = [data.gold_left ,data.gold_right],
                amyDem = [data.gold_left_mine, data.gold_right_mine];

            for (j = i; j < (i + 1); j++) {
                sCls = changeNum(aCry[j], aRes[i]); //每轮结果
                omList.eq(j).find('i').attr('class', 'i-num ' + sCls);
                oTr.eq(3).find('td').eq(j).text(formatNum(amyDem[j])); //我的金石数
            }
            oTr.eq(2).find('td').eq(i).text(formatNum(atDem[i]));//全部金石数

        }

        oRes.find('em').html('<em>' + formatCryst(data.result) + '水晶</em>'); //我的收益

        oPRes.show(); //显示结果窗口
    }

    function formatNum(num){
        var iNum = Number(num);
        if(iNum > 0){
            return iNum + '万';
        }else{
            return 0;
        }
    }

    //投注
    function setDem(obj) {
        oBusyText.html('请稍等<span>.</span><span>.</span><span>.</span>');
        oBusy.show();
        $.ajax({
            url: './index.php?r=guesswin/guess_v2/bet',
            type: 'POST',
            dataType: 'json',
            data: obj,
            // data: {param1: 'value1'},
            // jsonp: '',
            success: function(data) {
                oBusy.hide();
                if (data.r == 0) {
                    formatBox(oSumBox, data.gold_left, data.gold_right, data.gold_left_mine, data.gold_right_mine);
                    refreshCryst(obj.num*10000, 0);
                    if(data.gold_left_mine > 0){
                        oCBtn.eq(0).attr('class', 'btn btn-1');
                        oCBtn.eq(1).attr('class', 'btn btn-3');
                    }else if(data.gold_right_mine > 0){
                        oCBtn.eq(0).attr('class', 'btn btn-3');
                        oCBtn.eq(1).attr('class', 'btn btn-1');
                    }
                } else if (data.r == -5) {
                    //本轮已结束
                    oErrText.text('已结束，下一次猜要早点噢…');
                    oErr.show();
                } else if (data.r == -7) {
                    //余额不足
                    oErrText.show().text('水晶余额不足噢…');
                    oErr.show();
                }  else if (data.r == -9) {
                    //余额不足
                    oErrText.show().text('每场最多投入1000万水晶~');
                    oErr.show();
                } else if (data.r == 132) {
                    oErrText.show().text('服务器忙请过会儿再试…');
                    oErr.show();
                    reSetCookie('guesswhcpcnt', false);
                } else if (data.r == -10) {
                    oErrText.show().text('您的操作过于过频繁…');
                    oErr.show();
                } else {
                    oErrText.show().text(data.rd);
                    oErr.show();
                }

            },
            error: function(e) {
                oBusy.hide();
                oErrText.show().text('网络不稳定，正在重试…');
                oErr.show();
            }
        });

    }

    //****************************************************//
    //初始化
    getData();
    sessionStorage.setItem('guesswhocpcnt', 0);

    var sCntLeft = getCookie('guesswhocpleft'),
        sCntRight = getCookie('guesswhocpright');
    if(sCntLeft){
        oLBox.removeClass('on').eq(sCntLeft).addClass('on');
        oPop.attr('data-lnum', sCntLeft);
    }else{
        setCookie('guesswhocpleft', 0, true);
    }
    if(sCntRight){
        oRBox.removeClass('on').eq(sCntRight).addClass('on');
        oPop.attr('data-rnum', sCntRight);
    }else{
        setCookie('guesswhocpright', 0, true);
    }


    if(getCookie('guesswhocpck') == '1'){
        oCheck1.prop('checked', true);
    }
    if(getCookie('guesswhocptip') == '1'){
        oCheck2.prop('checked', true);
        oTips.hide();
    }else{
        oTips.show();
    }
});

$('body').append('<iframe src="crystalcmd://settitle/?title=猜谁赢" style="display:none;"/>');

window.common = {
    action: {
        slideBack: function() {
            var url = location.href,
                menu = url.indexOf('&menu=') !== -1 ? url.slice(url.indexOf('&menu=') + 6) : '';
            location.href = menu ? menu : 'crystalcmd://closeWebview/';
        }
    }
};
