(function(window, document, $, undefined) {
    'use strict';
    var oInterface = {
        info: '/guess/info',
        add: '/guess/add',
        querygold: '/guess/querygold',
        report: '/report/collectpv',
    };

    var oParam = urlArgs();
    var $dom = {
        document: $(document),
        body: $(document.body),
        div_poprule: $('#div_poprule'),
        div_popnpay: $('#div_popnpay'),
        div_errorpop: $('#div_errorpop'),
        div_resultpop: $('#div_resultpop'),
        div_startpop: $('#div_startpop'),
        div_popaffirm: $('#div_popaffirm'),
        div_toplist: $('#div_toplist'),
        div_showcontain: $('#div_showcontain'),
        div_logout: $('#div_logout'),
        div_cpupop: $('#div_cpupop'),
        div_guidpop: $('#div_guidpop'),
        div_serrorpops: $('#div_serrorpops'),
        ul_gamelist: $('#ul_gamelist'),
        p_errormsg: $('#p_errormsg'),
        p_noresaniname: $('#p_noresaniname'),
        p_errortitles: $('#p_errortitles'),
        p_errorcons: $('#p_errorcons'),
        p_rollbar: $('.p_rollbar'),
        span_time: $('#span_time'),
        span_goldnum: $('#span_goldnum'),
        span_turnaward: $('.span_turnaward'),
        span_turn: $('.span_turn'),
        span_myturn: $('.span_myturn'),
        span_medaltip: $('#span_medaltip'),
        span_resdata: $('#span_resdata'),
        span_getgold: $('#span_getgold'),
        span_affgoldnum: $('#span_affgoldnum'),
        span_ucount: $('#span_ucount'),
        span_wucount: $('#span_wucount'),
        span_wcount: $('#span_wcount'),
        span_timetxt: $('#span_timetxt'),
        a_closeres: $('#a_closeres'),
        a_rulefeedback: $('#a_rulefeedback'),
        a_affpop: $('#a_affpop'),
        a_closeaffpop: $('#a_closeaffpop'),
        a_exchange: $('#a_exchange'),
        a_closerulepop: $('.a_closerulepop'),
        a_closeerrpop: $('#a_closeerrpop'),
        a_linkrule: $('#a_linkrule'),
        a_recharge: $('#a_recharge'),
        a_refreshpage: $('#a_refreshpage'),
        a_closepopnopay: $('#a_closepopnopay'),
        a_closespopnopay: $('#a_closespopnopay'),
        a_closeexpect: $('#a_closeexpect'),
        a_closeerrpops: $('#a_closeerrpops'),
        a_closecpupop: $('#a_closecpupop'),
        li_into: $('.li_into'),
        h2_errortip: $('#h2_errortip'),
        i_noresani: $('#i_noresani'),
        img_showvip: $('#img_showvip'),
        btn_useshare: $('#btn_useshare'),
        num_curround: $('.num_curround'),
        num_lastround: $('.num_lastround'),
        isSure: $('#isSure'),
        isSurenogold: $('#isSurenogold'),
    };

    var sMuid = parseInt(getCookie('userid'));
    var sMsid = getCookie('sessionid');

    var oConfig = {
        gold: 0,
        isjoin: false,
        option: 0,
        game: {
            roundid: 0,
            turnid: 0,
            status: 0,
            left: null,
            turn: {
                1: 0,
                2: 0,
                3: 0,
                4: 0,
            },
            winturn: {
                sumincome: 0,
                usercount: 0,
                winusercount: 0,
            },
            myturn: {
                1: 0,
                2: 0,
                3: 0,
                4: 0,
            },
            myaward: {
                1: 0,
                2: 0,
                3: 0,
                4: 0,
            },
            lastround: {
                1: 0,
                2: 0,
                3: 0,
                4: 0,
            },
            round: '',
            chess: 0,
            top: {
                gold: 0,
                count: 0,
                nickname: [],
            },
            my: 0,
            lastmy: 0,
        },
        awardtext: {
            1: '猜中赚2倍',
            2: '猜中赚3倍',
            3: '猜中赚6倍',
            4: '猜中赚50倍',
        },
        goldnum: 50,
        otimeout: {
            info: null,
            timedown: null,
            querygold: null,
        },
        geterrnum: {
            querygold: 0,
        },
    };

    var oLock = {
        add: false,
    };

    if ('addEventListener' in document) {
        document.addEventListener('DOMContentLoaded', function() {
            FastClick.attach(document.body);
        }, false);
    }

    var getInfo = function() {
        var data = {},
                roundid = oConfig.game.roundid,
                turnid = oConfig.game.turnid,
                status = oConfig.game.status;
        $.ajax({
            url: oInterface.info,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    //status 本局进行状态，-1：本局未开始，0：进行中，1：锁定结算中，2：本局结束，展示结果 -2：系统维护
                    switch (parseInt(res.data.status)) {
                        case -1:
                            errorPop('本局未开始');
                            break;
                        case 0:
                            $dom.div_showcontain.removeClass('show_effect');
                            $dom.span_timetxt.show();
                            if ((oConfig.game.roundid != 0) && (oConfig.game.roundid != res.data.roundid)) {
                                $dom.div_startpop.show();
                                setTimeout(function() {
                                    $dom.div_startpop.hide();
                                }, 2000);
                            }
                            if (oConfig.game.turnid != res.data.turnid) {
                                oConfig.isjoin = false;
                                $dom.span_timetxt.html('还有<span id="span_time">30</span>秒抽奖').show();
                            }
//                            if (!$dom.div_noresultpop.is(':hidden')) {
//                                $dom.div_noresultpop.hide();
//                                if (res.data.top != '') {
//                                    rollBar();
//                                }
//                            }
                            if (!$dom.div_resultpop.is(':hidden')) {
                                $dom.div_resultpop.hide();
                                if (res.data.top != '') {
//                                    rollBar();
                                }
                            }
                            oConfig.otimeout.info = setTimeout(getInfo, 3000);
                            break;
                        case 1:
                            $dom.div_showcontain.removeClass('show_effect');
                            $dom.span_timetxt.show();
                            $dom.span_timetxt.text('等待抽奖中');
//                            $dom.div_noresultpop.hide();
                            $dom.div_resultpop.hide();
                            oConfig.otimeout.info = setTimeout(getInfo, (res.data.left < 2 ? 2 : res.data.left) * 1000);
                            break;
                        case 2:
                            $dom.span_timetxt.hide();
                            $dom.span_timetxt.text('即将开始');
                            if (res.data.turnid === 84) {
                                oConfig.otimeout.info = setTimeout(getInfo, (res.data.left < 5 ? 5 : res.data.left) * 1000);
                            } else {
                                oConfig.otimeout.info = setTimeout(getInfo, (res.data.left < 2 ? 2 : res.data.left) * 1000);
                            }
                            if (!(status === res.data.status && turnid === res.data.turnid)) {
                                oConfig.game = res.data;
                                renderRespopani();
                                if (res.data.top != '') {
                                    renderRollbar();
                                } else {
                                    $dom.p_rollbar.hide();
                                }
                            }
                            break;
                        case -2:
                            break;
                    }
                    oConfig.game = res.data;
                    //新的一轮
                    if (roundid !== oConfig.game.roundid) {
                        renderLastround();
                    }
                    //新的一局或者状态发生改变
                    if (turnid != res.data.turnid || (res.data.status === 2 && status != res.data.status)) {
                        renderRoundres();
                    }
                    renderTurn();
                } else {
                    if (res.iRet == -105) {
//                        $dom.div_logout.show();
                        window.location.reload();
                    } else {
                        errorPop(res.sMsg);
                    }
                    oConfig.otimeout.info = setTimeout(getInfo, 3000);
                }
            },
            error: function(err) {
                oConfig.otimeout.info = setTimeout(getInfo, 3000);
            }
        });
    };
    getInfo();

    var queryGold = function() {
        var data = {};
        $.ajax({
            url: oInterface.querygold,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    oConfig.gold = res.rest_gold;
                    $dom.span_goldnum.text(res.rest_gold);
                } else {
                    if (res.iRet == -105) {
//                        $dom.div_logout.show();
                        window.location.reload();
                    }
                    if (oConfig.geterrnum.querygold < 5) {
                        oConfig.otimeout.querygold = setTimeout(queryGold, 2000);
                    }
                }
                oConfig.geterrnum.querygold += 1;
            },
            error: function(err) {
                if (oConfig.geterrnum.querygold < 5) {
                    oConfig.otimeout.querygold = setTimeout(queryGold, 2000);
                }
                oConfig.geterrnum.querygold += 1;
            }
        });
    };
    queryGold();

    var actionAdd = function() {
        var data = {};
        if (!oLock.add) {
            oLock.add = true;
            data.roundid = oConfig.game.roundid;
            data.turnid = oConfig.game.turnid;
            data.option = oConfig.option;
            data.gold = oConfig.goldnum;
            $.ajax({
                url: oInterface.add,
                type: 'post',
                data: data,
                dataType: 'json',
                success: function(res) {
                    if (res.iRet === 0) {
                        //status 本局进行状态，-1：本局未开始，0：进行中，1：锁定结算中，2：本局结束，展示结果 -2：系统维护
                        switch (parseInt(res.data.status)) {
                            case -1:
                                errorPop('本局未开始');
                                break;
                            case 0:
                                oConfig.game.roundid = res.data.roundid;
                                oConfig.game.turnid = res.data.turnid;
                                oConfig.game.status = res.data.status;
                                oConfig.game.turn = res.data.turn;
                                oConfig.game.myturn = res.data.myturn;
                                oConfig.game.myaward = res.data.myaward;
                                oConfig.gold = parseInt(res.data.rest_gold);
                                $dom.span_goldnum.text(oConfig.gold);
                                renderTurn();
                                break;
                            case 1:
                                errorPop('本次已结束，下次早一点哦！');
                                break;
                            case 2:
                                errorPop('本次已结束，下次早一点哦！');
                                break;
                            case -2:
                                errorPop('系统维护');
                                break;
                        }
                    } else {
                        if (res.iRet == -105) {
//                            $dom.div_logout.show();
                            window.location.reload();
                        } else {
                            errorPop(res.sMsg);
                        }
                    }
                    oLock.add = false;
                },
                error: function(err) {
                    errorPop('网络不稳定，请重试');
                    oLock.add = false;
                }
            });
        }
    };


    //上报统计
    var report = function(ch) {
        var data = {};
        data.ch = ch;
        $.ajax({
            url: oInterface.report,
            type: 'post',
            data: data,
            dataType: 'json',
        });
    };

    var timeDown = function() {
        if (oConfig.game.left !== null) {
            if (oConfig.game.left > 0) {
                oConfig.game.left -= 1;
            }
            $dom.span_timetxt.find('#span_time').text(oConfig.game.left);
        }
        oConfig.otimeout.timedown = setTimeout(function() {
            timeDown();
        }, 1000);
    };

    var renderRespop = function() {
        if (oConfig.game.my) {
            $dom.h2_errortip.html('恭喜你，收获<span id="span_getgold">-</span>金币');
            oConfig.gold = parseInt(oConfig.gold) + parseInt(oConfig.game.my);
            $dom.span_goldnum.text(oConfig.gold);
            $dom.document.find('#span_getgold').text(oConfig.game.my);
        } else {
//            if (oConfig.isjoin) {
            $dom.h2_errortip.html('很遗憾，本局没有猜中…');
//                $dom.div_noresultpop.show();
//            }
//            } else {
//                $dom.h2_errortip.text('很遗憾，本局没有参与…');
//            }

        }
        switch (parseInt(oConfig.game.chess)) {
            case 1:
                $dom.i_noresani.attr('src', '/img/guess/ico_vip_copper.png');
                $dom.p_noresaniname.text('大众会员');
                break;
            case 2:
                $dom.i_noresani.attr('src', '/img/guess/ico_vip_golden.png');
                $dom.p_noresaniname.text('黄金会员');
                break;
            case 3:
                $dom.i_noresani.attr('src', '/img/guess/ico_vip_platinum.png');
                $dom.p_noresaniname.text('铂金会员');
                break;
            case 4:
                $dom.i_noresani.attr('src', '/img/guess/ico_vip_diamond.png');
                $dom.p_noresaniname.text('钻石会员');
                break;
        }
        $dom.span_ucount.text(oConfig.game.winturn.usercount);
        $dom.span_wucount.text(oConfig.game.winturn.winusercount);
        $dom.span_wcount.text(oConfig.game.winturn.sumincome);
        $dom.div_resultpop.show();
    };

    var renderRollbar = function() {
        var i = 0, uidname = '', text = '', len = oConfig.game.top.nickname.length;
        for (; i < len; i++) {
            uidname += oConfig.game.top.nickname[i] + '、';
        }
        uidname = uidname.substr(0, uidname.length - 1);
        if (uidname.length) {
            if (oConfig.game.top.count > 2) {
                text = '恭喜' + uidname + '等' + oConfig.game.top.count + '人获得本局最大收益' + oConfig.game.top.gold + '金币！';
            } else {
                text = '恭喜' + uidname + '获得本局最大收益' + oConfig.game.top.gold + '金币！';
            }
            $dom.p_rollbar.text(text);
            $dom.p_rollbar.show();
        }
    };

    var renderRespopani = function() {
        switch (parseInt(oConfig.game.chess)) {
            case 1:
                $dom.span_resdata.text('大众会员');
                $dom.img_showvip.attr('src', '/img/guess/ico_vip_copper.png');
                break;
            case 2:
                $dom.span_resdata.text('黄金会员');
                $dom.img_showvip.attr('src', '/img/guess/ico_vip_golden.png');
                break;
            case 3:
                $dom.span_resdata.text('铂金会员');
                $dom.img_showvip.attr('src', '/img/guess/ico_vip_platinum.png');
                break;
            case 4:
                $dom.span_resdata.text('钻石会员');
                $dom.img_showvip.attr('src', '/img/guess/ico_vip_diamond.png');
                break;
        }
        $dom.div_showcontain.addClass('show_effect');

        setTimeout(renderRespop, 3000);
    };

    var renderTurn = function() {
        for (var i = 0; i < 4; i++) {
            $dom.span_turn.eq(i).text(oConfig.game.turn[i + 1]);
        }
        for (var j = 0; j < 4; j++) {
            if (oConfig.game.myturn[j + 1]) {
                oConfig.isjoin = true;
            }
            $dom.span_myturn.eq(j).text(oConfig.game.myturn[j + 1]);
        }
        for (var k = 0; k < 4; k++) {
            if (oConfig.game.myaward[k + 1]) {
                $dom.span_turnaward.eq(k).text('赚' + oConfig.game.myaward[k + 1]);
            } else {
                $dom.span_turnaward.eq(k).text(oConfig.awardtext[k + 1]);
            }
        }
    };

    var renderRoundres = function() {
        var len = oConfig.game.round.length;
        var html = '';
        var aRound = {1: 0, 2: 0, 3: 0, 4: 0};
        for (var j = 0; j <= len; j++) {
            switch (parseInt(oConfig.game.round[j])) {
                case 1:
                    html += '<li class="item_df"><img src="/img/guess/vip.png"/></li>';
                    aRound[1]++;
                    break;
                case 2:
                    html += '<li class="item_df"><img src="/img/guess/vip_golden.png"/></li>';
                    aRound[2]++;
                    break;
                case 3:
                    html += '<li class="item_df"><img src="/img/guess/vip_platinum.png"/></li>';
                    aRound[3]++;
                    break;
                case 4:
                    html += '<li class="item_df"><img src="/img/guess/vip_diamond.png"/></li>';
                    aRound[4]++;
                    break;
            }
        }
        for (var k = 0; k < 4; k++) {
            $dom.num_curround.eq(k).text(aRound[k + 1]);
        }
        $dom.ul_gamelist.html(html);
    };

    var renderLastround = function() {
        for (var i = 0; i < 4; i++) {
            $dom.num_lastround.eq(i).text(oConfig.game.lastround[i + 1]);
        }
    };

    var errorPop = function(msg) {
        $dom.p_errormsg.html(msg);
        $dom.div_errorpop.show();
    };

    var errorPops = function(title, msg) {
        title = title || '';
        msg = msg || '';
        $dom.p_errortitles.html(title);
        $dom.p_errorcons.html(msg);
        $dom.div_serrorpops.show();
    };

    var renderToplistpop = function() {
        $dom.div_toplist.show();
        setTimeout(function() {
            $dom.div_toplist.hide();
        }, 2000);
    };

    function urlArgs() {
        var args = {};
        var query = location.search.substring(1);
        var pairs = query.split('&');
        var i = 0;
        for (; i < pairs.length; i++) {
            var pos = pairs[i].indexOf('=');
            if (pos == -1)
                continue;
            var name = pairs[i].substring(0, pos);
            var value = pairs[i].substring(pos + 1);
            value = decodeURIComponent(value);
            args[name] = value;
        }
        return args;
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
            sCookie += p.domain ? ("; domain=" + p.domain) : (p.model ? "; domain=.xunlei.com" : "");
            sCookie += p.secure ? ("; secure") : "";
        }
        document.cookie = sCookie;
    }


    var honeySwitch = {};
    honeySwitch.themeColor = "rgb(49, 115, 184)";
    honeySwitch.init = function() {
        var s;
        if (getCookie('guesspatterns') === 'true') {
            s = "<span class='slider'>超级</span>";
            oConfig.goldnum = 5000;
            $dom.span_medaltip.text('超级模式每次投入5000金币');
            $("#switch").attr('class', 'switch-on');
            $(".switch-on").css({
                'border-color': this.themeColor,
                'box-shadow': this.themeColor + ' 0px 0px 0px 16px inset',
                'background-color': this.themeColor,
            });
        } else {
            s = "<span class='slider'>普通</span>";
            oConfig.goldnum = 100;
            $dom.span_medaltip.text('普通模式每次投入100金币');
            $("#switch").attr('class', 'switch-off');
            $(".switch-off").css({
                'border-color': '#dfdfdf',
                'box-shadow': 'rgb(223, 223, 223) 0px 0px 0px 0px inset',
                'background-color': 'rgb(49, 115, 184)'
            });
        }
        $("#switch").append(s);
        $("#switch").click(function() {
            if ($(this).hasClass("switch-disabled")) {
                return;
            }
            if ($(this).hasClass("switch-on")) {
                setCookie('guesspatterns', false);
                oConfig.goldnum = 100;
                $dom.span_medaltip.text('普通模式每次投入100金币');
                $(this).removeClass("switch-on").addClass("switch-off");
                $(".switch-off").css({
                    'border-color': '#dfdfdf',
                    'box-shadow': 'rgb(223, 223, 223) 0px 0px 0px 0px inset',
                    'background-color': 'rgb(49, 115, 184)'
                });
                $(".slider").text('普通');
            } else {
                setCookie('guesspatterns', true);
                oConfig.goldnum = 5000;
                $dom.span_medaltip.text('超级模式每次投入5000金币');
                $(this).removeClass("switch-off").addClass("switch-on");
                if (honeySwitch.themeColor) {
                    var c = honeySwitch.themeColor;
                    $(this).css({
                        'border-color': c,
                        'box-shadow': c + ' 0px 0px 0px 16px inset',
                        'background-color': c
                    });
                    $(".slider").text('超级');
                }
                if ($(this).attr('themeColor')) {
                    var c2 = $(this).attr('themeColor');
                    $(this).css({
                        'border-color': c2,
                        'box-shadow': c2 + ' 0px 0px 0px 16px inset',
                        'background-color': c2
                    });
                }
            }
        });

        if ($('[themeColor]').length > 0) {
            $('[themeColor]').each(function() {
                var c = $(this).attr('themeColor') || honeySwitch.themeColor;
                if ($(this).hasClass("switch-on")) {
                    $(this).css({
                        'border-color': c,
                        'box-shadow': c + ' 0px 0px 0px 16px inset',
                        'background-color': c
                    });
                } else {
                    $(".switch-off").css({
                        'border-color': '#dfdfdf',
                        'box-shadow': 'rgb(223, 223, 223) 0px 0px 0px 0px inset',
                        'background-color': 'rgb(255, 255, 255)'
                    });
                }
            });
        }
    };

    var init = function() {
        if (!getCookie('showguide')) {
            $dom.div_guidpop.show();
            setCookie('showguide', true, {expires: 20000000000});
        }

        document.addEventListener('AlipayJSBridgeReady', Transform, false);
//        Transform();
        function Transform() {
            setTimeout(function() {
                var domForm = document.getElementById("main_frame1");
                domForm.style.display = "block";
                var bodyWidth = document.documentElement.clientWidth;
                var bodyHeight = document.documentElement.clientHeight;
                // var targetWidth = domForm.clientWidth * bodyWidth / 750;
                // var targetHeight = domForm.clientHeight * bodyHeight / 1334;
                var scaleX = (bodyWidth/750).toFixed(3);
                var scaleY = (bodyHeight/1334).toFixed(3);
                var iScale = scaleX>scaleY?scaleY:scaleX;
                domForm.style.webkitTransform = "scale(" + iScale + ")";
                domForm.style.marginLeft = (bodyWidth - 750*iScale)/2 + "px";
            }, 0);
        }

        timeDown();
        honeySwitch.init();
        $dom.body.on('touchmove', function(event) {
            if (!$(event.target).hasClass('can_scroll')) {
                event.preventDefault();
            }
        });

        $dom.a_linkrule.on('click', function() {
            $dom.div_poprule.show();
        });

        $dom.a_closerulepop.on('click', function() {
            $dom.div_poprule.hide();
        });

        $dom.a_recharge.on('click', function() {
            location.href = '/h5/getgold';
        });

        $dom.a_affpop.on('click', function() {
            var timestamp, ntimestamp, now;
            timestamp = Date.parse(new Date());
            now = new Date();
            now.setHours(23, 59, 59, 59);
            ntimestamp = Date.parse(now);
            $dom.div_popaffirm.hide();
            if ($dom.isSure.is(':checked')) {
                setCookie('tipguess', true, {expires: ntimestamp - timestamp});
            }
            actionAdd();
        });

        $dom.a_closeaffpop.on('click', function() {
            $dom.div_popaffirm.hide();
        });

        $dom.a_closeres.on('click', function() {
            $dom.div_resultpop.hide();
            if (oConfig.game.top != '') {
//                renderToplistpop();
            }
        });

        $dom.a_closeerrpop.on('click', function() {
            $dom.div_errorpop.hide();
        });

        //新
        $dom.a_exchange.on('click', function() {
            location.href = '/h5/guess?goexchange=true';
        });

        $dom.document.on('click', '.li_into', function() {
            oConfig.option = $(this).attr('data-id');
            if (oConfig.gold >= oConfig.goldnum) {
                if (oConfig.goldnum == 5000) {
                    if (getCookie('tipguess')) {
                        actionAdd();
                    } else {
                        $dom.span_affgoldnum.text(oConfig.goldnum);
                        $dom.div_popaffirm.show();
                    }
                } else {
                    actionAdd();
                }
            } else {
                $dom.div_popnpay.show();
            }
        });

        $dom.document.on('click', '.li_into_guid', function() {
            $dom.div_guidpop.hide();
        });

        $dom.a_closecpupop.on('click', function() {
            $dom.div_cpupop.hide();
        });

        $dom.a_closeerrpops.on('click', function() {
            $dom.div_serrorpops.hide();
        });

        $dom.a_closepopnopay.on('click', function() {
            $dom.div_popnpay.hide();
            location.href = '/h5/getgold';
        });

        $dom.a_refreshpage.on('click', function() {
            location.reload();
        });


        $dom.a_rulefeedback.on('click', function() {
            report(1001);
            location.href = 'alipays://platformapi/startapp?startMultApp=YES&appId=20000042&publicBizType=life_app&followType=PUBLIC&actionType=gotoPublicDetail&direction=PPChat&isPreload=true8&publicDesc=meitaoa&isFollow=0&backPublicTab=1&publicType=U&publicId=2017091508746406&forceFollow=true';
        });
    };
    init();
})(window, document, $);