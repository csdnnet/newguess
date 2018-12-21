( // 设置缩放
    function() {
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
    document.domain = 'xunlei.com';
    var oRound = $('h1.sth > span'); //第几轮
    var oTit = $('.sthbox'); //标题
    var oTit1 = oTit.find('h2'); //大标题
    var oTit2 = oTit.find('p'); //小标题
    var oAct = $('p.account-info > span');
    var ogPop = $('.g-pop');
    var oPRes = ogPop.eq(0); //结果窗口
    var oPop = ogPop.eq(1),
        oPopText = oPop.find('.ctr'); //确认弹窗
    var oErr = ogPop.eq(2),
        oErrText = oErr.find('.ctr'),
        //oErrCls = oErr.find('.g-close'),
        oErrBtn = oErr.find('.g-popbtn'); //错误弹窗
    var oBusy = ogPop.eq(3),
        oBusyText = oBusy.find('.g-pop-loading'); //系统忙
    var oPopSilver = ogPop.eq(4);//永久密银二次确认弹窗
    var oLBox = $('#lbox').find('div'),
        oRBox = $('#rbox').find('div'); //选择窗口
    var oCBtn = $('#lbtn, #rbtn'); //确认下注
    var oSumBox = $('.sth-sum');
    var oBox = $('.sth-list').find('li');
    var oAddnum = $('.gww-addnum'); // 收入水晶动画
    var ogwMain = $('.gww-main > h1'); //优惠提示
    var oCheck = $('#tip'),
        oCheck1 = $('#tip1'); //二次确认选择框
    var oNum = oBox.eq(0).find('.i-num'); //左边小数字
    var oRes = $('.pop-gww-profit'); //结果页

    //二次确认选择
    // $('.g-lbltip').on('tap', function(){
    //     if(oCheck.is(':checked')){
    //         setCookie('guesswhock', '1');
    //     }else{
    //         delCookie('guesswhock');
    //     }
    // });

    //永久秘银确认弹窗
    oPopSilver.find('.btn').eq(0).on('tap', function() {

        if (oCheck1.is(':checked')) {
            setCookie('guesswhosl', '1', 7);
        } else {
            delCookie('guesswhosl');
        }

        oPopSilver.hide();
    });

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
        setCookie('guesswhleft', sInd, 365);
    });
    oRBox.on('tap', function() {
        var sInd = $(this).index();
        oRBox.removeClass('on');
        $(this).addClass('on');
        oPop.attr('data-rnum', sInd);
        setCookie('guesswhright', sInd, 365);
    });

    //下注确认窗口弹出
    oCBtn.on('tap', function() {
        if ($(this).hasClass('btn-1')) {
            var iInd = oCBtn.index(this);
            oPop.attr('data-or', iInd);

            if (getCookie('guesswhock') == '1') {
                setDem(getDemData(oPop));
            } else {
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
        delCookie('guesswhock');
        oCheck.prop('checked', false);
        oPop.hide();
    });
    oPop.find('.btn').eq(1).on('tap', function() {
        // oLoading.show();

        if (oCheck.is(':checked')) {
            setCookie('guesswhock', '1', false);
        } else {
            delCookie('guesswhock');
        }

        setDem(getDemData(oPop));
        oPop.hide();
    });

    // ********************************//
    //获得cookie
    function getCookie(name) {
        var reg = new RegExp("(?:^|)" + name + "=([^;]*)(?:;|$)", "gi");
        if (reg.test(document.cookie)) {
            return decodeURIComponent(RegExp['$1']);
        } else {
            return null;
        }
    }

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

    //格式化投注post data
    function getDemData(obj) {
        var oData = {};
        oData.th = obj.data('th');
        oData.round = obj.data('rd');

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

    function changeCrystal(num) {
        var sCls = '';
        if (num > 0 && num < 7) {
            sCls = 'i-num-crystal-' + num;
        }
        return sCls;
    }

    function changeNum(num, fg) {
        var sCls = '';
        switch (fg) {
            case 'win':
                if (num > 0 && num < 7) {
                    sCls = 'i-num-' + num;
                }
                break;
            case 'lose':
                if (num > 0 && num < 7) {
                    sCls = 'i-num-lose-' + num;
                }
                break;
            case 'tie':
                if (num > 0 && num < 7) {
                    sCls = 'i-num-draw-' + num;
                }
                break;
        }

        return sCls;
    }

    function changePos(num) {
        var sPos;
        if (num > 0 && num < 4) {
            sPos = 'i-num-position-' + num;
        }
        return sPos;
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
            switch (Math.ceil(3 * Math.random())) {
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
        var sCls = '';
        // oBox.find('.ani_stone_wp').eq(0).show();
        aniNum('left', data.cryst_left[data.round - 1], data.round); //left
        setTimeout(function() {
            // oBox.find('.ani_stone_wp').eq(1).show();
            sCls = changeCrystal(data.cryst_left[data.round - 1]);
            oBox.eq(0).find('.i-num-crystal').attr('class', 'i-num-crystal ' + sCls).show(); //显示左水晶堆

            aniNum('right', data.cryst_right[data.round - 1], data.round); //right
            setTimeout(function() {
                sCls = changeCrystal(data.cryst_right[data.round - 1]);
                oBox.eq(1).find('.i-num-crystal').attr('class', 'i-num-crystal ' + sCls).show();
                oBox.find('.ani_stone_wp').attr('class', 'ani_stone_wp').hide();
            }, 2500);
        }, 2500);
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
    function showPass(round, arr, dir) {
        var sCls, sPos, ind;
        switch (dir) {
            case 'left':
                ind = 0;
                break;
            case 'right':
                ind = 1;
                break;
        }

        for (var i = 1; i < round; i++) {
            sCls = changeNum(arr[i - 1], 'win');
            sPos = changePos(i);
            oBox.eq(ind).find('.i-num').eq(i - 1).attr('class', 'i-num ' + sCls + ' ' + sPos + ' no-animate');
        }

    }

    //初始化小数字 & 秒
    function initNum() {
        oBox.find('.ani_stone_wp').attr('class', 'ani_stone_wp').show().parent().find('.i-num').attr('class', 'i-num').parent().find('.i-num-crystal').attr('class', 'i-num-crystal');
        oTit2.html('<em></em>');
        oRes.removeClass('_lock');
    }

    function initStone() {
        oBox.find('.ani_stone_wp').attr('class', 'ani_stone_wp').show();
        oBox.find('.i-num-crystal').attr('class', 'i-num-crystal').hide();
    }

    //数组求和
    function addArray(data) {
        if (typeof(data) == 'object') {
            var iTot = 0;
            for (var i = data.length - 1; i >= 0; i--) {
                iTot += Number(data[i]);
            }
            return iTot;
        } else {
            return data;
        }
    }

    //格式化统计数据
    function formatBox(obj, l, r, ml, mr) {
        var iLTot = addArray(l),
            iRTot = addArray(r); //总金石数

        obj.eq(0).html('累计<strong>' + iLTot + '万</strong>秘银<br/>我投入了' + ml + '万'); //left box
        obj.eq(1).html('累计<strong>' + iRTot + '万</strong>秘银<br/>我投入了' + mr + '万'); //right box
    }

    function reSetCookie(name, callback) {
        var count = sessionStorage.getItem(name);
        if (!count || +count < 10) {
            count ? sessionStorage.setItem(name, +count + 1) : sessionStorage.setItem(name, 1);
            location.href = 'crystalcmd://writecookie/';
            if (callback) setTimeout(callback, 100);
        } else {
            sessionStorage.setItem('guesswhcnt', 0);
            oBusyText.html('网络不稳定，正在重试<span>.</span><span>.</span><span>.</span>');
            oBusy.show();
            if (callback) setTimeout(callback, 20000);
        }
    }

    //调取公共接口获得数据
    function getData() {

        $.ajax({
            url: './index.php?r=guess/entersilver',
            type: 'POST',
            dataType: 'json',
            // data: {param1: 'value1'},
            // jsonp: '',
            success: function(data) {
                oBusy.hide();
                if (data.r == 132) {
                    reSetCookie('guesswhcnt', getData);
                } else {
                    if (data.r == 0) {
                        //场次不对时要刷新全部数据 //todo =>
                        if (oRound.text() != data.th) {
                            initNum();
                        }

                        //不轮是否有结果页，都要显示
                        oRound.text(data.th); //刷新轮次
                        formatBox(oSumBox, data.gold_left, data.gold_right, addArray(data.gold_left_mine), addArray(data.gold_right_mine));
                        //帐户余额
                        oAct.text(data.cryst);

                        oPop.attr('data-th', data.th);
                        oPop.attr('data-rd', data.round);

                        if (data.type == 0) {
                            oRes.removeClass('_lock');
                            onPlay(data);
                        } else if (data.type == 1) {
                            if (!oRes.hasClass('_lock')) {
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
            error: function(e) {
                oBusyText.html('网络不稳定，正在重试<span>.</span><span>.</span><span>.</span>');
                oBusy.show();
                setTimeout(getData, 5000);
            }
        });

    }

    var timer = null;
    // 倒计时显示
    function countDown(obj, sec, tx1, tx2, top) {
        sec = Number(sec);
        var iCntS, iSec = obj.find('em').text().replace(/\D/g, '');

        if (iSec == '') { // 初次展示
            if (sec > top) {
                iSec = top;
                obj.html('' + tx1 + top + tx2);
            } else {
                iSec = sec;
                obj.html('' + tx1 + sec + tx2);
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
                if(iSec != 1) {
                    iCntS = 2 / iSec * 1000;
                }else{
                    iCntS = false;
                }
            } else {
                iSec--;
                iCntS = sec / iSec * 1000; // 小于5秒时，防止跳秒
            }

        }

        clearInterval(timer);
        if (iCntS) {
            timer = setInterval(function() {
                if (iSec > 0) {
                    obj.html('' + tx1 + iSec + tx2);
                    iSec--;
                } else {
                    obj.html(tx1 + '0' + tx2);
                    clearInterval(timer);
                }
            }, iCntS);
        }

    }

    function onPlay(data) {
        oPRes.hide(); //关闭结果窗口
        oAddnum.hide(); //隐藏收入动画

        //根据不同轮次，确定小标题文字
        var cText1 = '',
            cText2 = '',
            cRound = oTit1.text().replace(/\D/g, '');

        switch (Number(data.round)) {
            case 1:
                cText1 = '本次猜胜方获得50%分成！';
                if (Number(data.status) == 1) {
                    if (cRound != 1) oTit2.html('<em></em>');
                    initStone();
                    cText2 = '第1次猜';
                    countDown(oTit2, data.sec, '试试好运气，现在猜对收益最大！<em>', '秒</em>', 25); // 倒计时
                    oCBtn.attr('class', 'btn btn-1');
                } else if (Number(data.status) == 0) { //开奖
                    clearInterval(timer);
                    cText2 = '切第1颗原石…';
                    oTit2.html('<em></em>');
                    oCBtn.attr('class', 'btn btn-3');
                    if (!oNum.eq(0).hasClass('i-num-position-1')) {
                        initStone();
                        lrMove(data);
                    }

                } else {
                    //系统忙，或再次发请求，刷新
                }
                break;
            case 2:
                cText1 = '本次猜胜方获得30%分成！';
                if (!oNum.eq(1).hasClass('i-num-position-2')) {
                    showPass(data.round, data.cryst_left, 'left');
                    showPass(data.round, data.cryst_right, 'right');
                }
                if (Number(data.status) == 1) {
                    if (cRound != 2) oTit2.html('<em></em>');
                    initStone();
                    cText2 = '第2次猜';
                    countDown(oTit2, data.sec, '左右势均力敌，随时可以改猜另一方！<em>', '秒</em>', 25); // 倒计时
                    oCBtn.attr('class', 'btn btn-1');
                } else if (Number(data.status) == 0) { //开奖
                    clearInterval(timer);
                    cText2 = '切第2颗原石…';
                    oTit2.html('<em></em>');
                    oCBtn.attr('class', 'btn btn-3');
                    if (!oNum.eq(1).hasClass('i-num-position-2')) {
                        initStone();
                        lrMove(data);
                    }

                } else {
                    //系统忙，或再次发请求，刷新
                }
                break;
            case 3:
                cText1 = '本次猜胜方获得20%分成！';
                if (!oNum.eq(2).hasClass('i-num-position-3')) {
                    showPass(data.round, data.cryst_left, 'left');
                    showPass(data.round, data.cryst_right, 'right');
                }

                if (Number(data.status) == 1) {
                    if (cRound != 3) oTit2.html('<em></em>');
                    initStone();
                    cText2 = '第3次猜';
                    countDown(oTit2, data.sec, '留意秘银数变化，少的那方获胜后收益将更高！<em>', '秒</em>', 25); // 倒计时

                    oCBtn.attr('class', 'btn btn-1');
                } else if (Number(data.status) == 0) { //开奖
                    clearInterval(timer);
                    cText2 = '切第3颗原石…';
                    oTit2.html('<em></em>');
                    oCBtn.attr('class', 'btn btn-3');
                    if (!oNum.eq(2).hasClass('i-num-position-3')) {
                        initStone();
                        lrMove(data);
                    }
                } else {
                    //系统忙，或再次发请求，刷新
                }
                break;
        }

        oTit1.html(cText2); //主标题
        ogwMain.text(cText1);

    }

    //格式化水晶展示
    function formatCryst(res) {
        var iRes = Number(res);
        return (iRes >= 10000) ? (iRes / 10000).toFixed(4).replace(/\.0+$|0*$/g, '') + '万' : iRes;
    }

    //展示结果页
    function showResult(data) {
        var oTr = oPRes.find('tbody > tr');
        var oCgop = oPRes.find('colgroup > col');
        var aRes = [],
            iTnum = '';

        clearInterval(timer);
        oTit1.html('切第3颗原石…');
        oTit2.html('<em></em>');
        ogwMain.text('本次猜胜方获得20%分成！');
        oCBtn.attr('class', 'btn btn-3');

        if (!oNum.eq(2).hasClass('i-num-position-3')) {
            showPass(4, data.cryst_left, 'left');
            showPass(4, data.cryst_right, 'right');
        }

        switch (Number(data.win)) {
            case 0:
                oRes.hide(); //平局时不显示倒数三行
                aRes = ['tie', 'tie'];
                iTnum = 0;
                break;
            case 1:
                aRes = ['win', 'lose'];
                iTnum = addArray(data.gold_right.concat(data.gold_left));
                break;
            case 2:
                aRes = ['lose', 'win'];
                iTnum = addArray(data.gold_right.concat(data.gold_left));
                break;
        }

        oRes.addClass('_lock').show();

        if (data.result > 0) oAddnum.text('+' + data.result).show(); //收入水晶动画

        if (data.win == 0) {
            oPRes.find('.pop-gww-tit > p').html('<p>总共有<span>' + data.num + '</span>人参与，<br>本场平局，秘银将自动返回账户！</strong></p>');
        } else {
            oPRes.find('.pop-gww-tit > p').html('<p>总共有<span>' + data.num + '</span>人参与，<br>胜方总共收获<strong>' + iTnum + '万秘银！</strong></p>'); //参与总人数 && 金石数量
        }

        var sGround, sMenu, i, j;
        oTr.eq(0).find('td').remove();
        for (i = 0; i < 2; i++) { //左右两个大框
            switch (aRes[i]) {
                case 'win':
                    sGround = 'gww-tb-col2'; //背景色
                    sMenu = 'i-win'; // vs 界面显示赢字眼
                    break;
                case 'lose':
                    sGround = 'gww-tb-col3';
                    sMenu = 'i-lose';
                    break;
                case 'tie':
                    sGround = 'gww-tb-col4';
                    sMenu = 'i-draw';
                    break;
            }
            //统一标识
            oCgop.eq(i + 1).attr('class', sGround); //背景色

            if (aRes[i] != 'tie') {
                oTr.eq(0).append('<td colspan="3">' + ((i == 0) ? '左' : '右') + '方：<i class="' + sMenu + '"></i></td>'); // vs 界面显示赢字眼
            } else {
                if (i == 0) oTr.eq(0).append('<td colspan="6"><i class="' + sMenu + '"></i></td>'); // vs 界面显示赢字眼
            }


            var omList = oTr.eq(1).find('td'),
                sCls,
                aCry = data.cryst_left.concat(data.cryst_right),
                atDem = data.gold_left.concat(data.gold_right),
                amyDem = [],
                aftDem = [addArray(data.gold_left), addArray(data.gold_right)];

            if (typeof(data.gold_left_mine) == 'object' && typeof(data.gold_right_mine) == 'object') {
                amyDem = data.gold_left_mine.concat(data.gold_right_mine);
            } else {
                amyDem[0] = data.gold_left_mine;
                amyDem[3] = data.gold_right_mine;
            }

            for (j = i * 3; j < (i + 1) * 3; j++) {
                sCls = changeNum(aCry[j], aRes[i]); //每轮结果
                omList.eq(j).find('i').attr('class', 'i-num ' + sCls);
                oTr.eq(3).find('td').eq(j).text(formatNum(atDem[j])); //全部金石数
                oTr.eq(4).find('td').eq(j).text(formatNum(amyDem[j])); //我的金石数
            }
            oTr.eq(2).find('td').eq(i).text(formatNum(aftDem[i])); //全部金石数

        }

        oRes.find('em').html('<em>' + formatCryst(data.result) + '秘银</em>'); //我的收益

        oPRes.show(); //显示结果窗口
    }

    function formatNum(num) {
        var iNum = Number(num);
        if (iNum > 0) {
            return iNum + '万';
        } else {
            return 0;
        }
    }

    //投注
    function setDem(obj) {
        oBusyText.html('请稍等<span>.</span><span>.</span><span>.</span>');
        oBusy.show();
        $.ajax({
            url: './index.php?r=guess/betsilver',
            type: 'POST',
            dataType: 'json',
            data: $.extend(obj, {
                _taskdate: getURLP('_taskdate') || "", // 游戏中心任务参数
                _taskid: getURLP('_taskid') || "", // 游戏中心任务参数
                _taskr: getURLP('_taskr') || "" // 游戏中心任务参数
            }),
            // data: {param1: 'value1'},
            // jsonp: '',
            success: function(data) {
                oBusy.hide();
                if (data.r == 0) {
                    // oErr.hide();
                    formatBox(oSumBox, data.gold_left, data.gold_right, data.gold_left_mine, data.gold_right_mine);
                    refreshSilver(obj.num * 10000, 0);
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
                    oErrText.show().text('服务器忙请过会儿再试…');
                    oErr.show();
                    reSetCookie('guesswhcnt', false);
                } else if (data.r == -10) {
                    oErrText.show().text('您的操作过于过频繁…');
                    oErr.show();
                } else {
                    oErrText.show().text('网络不稳定，请稍候重试…');
                    oErr.show();
                }

            },
            error: function(e) {
                oBusy.hide();
                oErrText.show().text('网络不稳定，请稍候重试…');
                oErr.show();
            }
        });

    }
    
    function getURLP(name) {
        var url = window.location.search,
            reg = new RegExp('[\\?&]' + name + '=([^&]*)'),
            v = url.match(reg);
        return v === null ? null : v[1];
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
            pop_pay.find('iframe').attr('src', 'https://1-api-red.xunlei.com/index.php?r=kcv3/pay&tab=' + ($(this).data('type')||0) + '&srcid=8');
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

    //****************************************************//
    //初始化
    getData();
    sessionStorage.setItem('guesswhcnt', 0);

    var sCntLeft = getCookie('guesswhleft'),
        sCntRight = getCookie('guesswhright');
    if (sCntLeft) {
        oLBox.removeClass('on').eq(sCntLeft).addClass('on');
        oPop.attr('data-lnum', sCntLeft);
    } else {
        setCookie('guesswhleft', 1, 365);
    }
    if (sCntRight) {
        oRBox.removeClass('on').eq(sCntRight).addClass('on');
        oPop.attr('data-rnum', sCntRight);
    } else {
        setCookie('guesswhright', 1, 365);
    }


    if (getCookie('guesswhock') == '1') {
        oCheck.prop('checked', true);
    }

    if (getCookie('guesswhosl') != '1') {
        oPopSilver.show();
    }

    // 充值
    payid = $('a.pay_btn_js');
    Pay.init(payid);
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
