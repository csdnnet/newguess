(function (window, document, $, undefined) {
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
        div_resultpets: $('#div_resultpets'),
        div_respetani: $('#div_respetani'),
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
        span_lefteggnum: $('#span_lefteggnum'),
        span_turngoldnum: $('#span_turngoldnum'),
        a_closeres: $('#a_closeres'),
        a_rulefeedback: $('#a_rulefeedback'),
        a_affpop: $('#a_affpop'),
        a_closeaffpop: $('#a_closeaffpop'),
        a_exchange: $('#a_exchange'),
        a_closerulepop: $('#a_closerulepop'),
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
        li_btnpets: $('.li_btnpets'),
        h2_errortip: $('#h2_errortip'),
        i_noresani: $('#i_noresani'),
        i_respet: $('#i_respet'),
        i_eggani: $('#i_eggani'),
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
        option: 1,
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
        goldnum: 100,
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
        document.addEventListener('DOMContentLoaded', function () {
            FastClick.attach(document.body);
        }, false);
    }

    var getInfo = function () {
        var data = {},
            roundid = oConfig.game.roundid,
            turnid = oConfig.game.turnid,
            status = oConfig.game.status;
        $.ajax({
            url: oInterface.info,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function (res) {
                if (res.iRet === 0) {
                    //status 本局进行状态，-1：本局未开始，0：进行中，1：锁定结算中，2：本局结束，展示结果 -2：系统维护
                    switch (parseInt(res.data.status)) {
                        case -1:
                            errorPop('本局未开始');
                            break;
                        case 0:
                            $dom.span_timetxt.show();
                            if ((oConfig.game.roundid != 0) && (oConfig.game.roundid != res.data.roundid)) {
                                $dom.div_startpop.show();
                                setTimeout(function () {
                                    $dom.div_startpop.hide();
                                }, 2000);
                            }
                            if (oConfig.game.turnid != res.data.turnid) {
                                $dom.i_eggani.attr('class', 'i-egg i-egg-swing');
                                oConfig.isjoin = false;
                                $dom.span_timetxt.html('<em id="span_time">30</em>秒后孵出').show();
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
                            $dom.span_timetxt.show().text('等待孵化中');
                            $dom.i_eggani.attr('class', 'i-egg i-egg-broken');
//                            $dom.div_noresultpop.hide();
                            $dom.div_resultpop.hide();
                            oConfig.otimeout.info = setTimeout(getInfo, (res.data.left < 2 ? 2 : res.data.left) * 1000);
                            break;
                        case 2:
                            $dom.span_timetxt.text('即将开始');
                            if (res.data.turnid === 84) {
                                oConfig.otimeout.info = setTimeout(getInfo, (res.data.left < 5 ? 5 : res.data.left) * 1000);
                            } else {
                                oConfig.otimeout.info = setTimeout(getInfo, (res.data.left < 2 ? 2 : res.data.left) * 1000);
                            }
                            if (!(status === res.data.status && turnid === res.data.turnid)) {
                                oConfig.game = res.data;
                                $dom.i_eggani.attr('class', 'i-egg');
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
            error: function (err) {
                oConfig.otimeout.info = setTimeout(getInfo, 3000);
            }
        });
    };
    getInfo();

    var queryGold = function () {
        var data = {};
        $.ajax({
            url: oInterface.querygold,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function (res) {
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
            error: function (err) {
                if (oConfig.geterrnum.querygold < 5) {
                    oConfig.otimeout.querygold = setTimeout(queryGold, 2000);
                }
                oConfig.geterrnum.querygold += 1;
            }
        });
    };
    queryGold();

    var actionAdd = function () {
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
                success: function (res) {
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
                                errorPop('本局已结束，下局早一点哦！');
                                break;
                            case 2:
                                errorPop('本局已结束，下局早一点哦！');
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
                error: function (err) {
                    errorPop('网络不稳定，请重试');
                    oLock.add = false;
                }
            });
        }
    };


    //上报统计
    var report = function (ch) {
        var data = {};
        data.ch = ch;
        $.ajax({
            url: oInterface.report,
            type: 'post',
            data: data,
            dataType: 'json',
        });
    };

    var timeDown = function () {
        if (oConfig.game.left !== null) {
            if (oConfig.game.left > 0) {
                oConfig.game.left -= 1;
            }
            $dom.span_timetxt.find('#span_time').text(oConfig.game.left);
        }
        oConfig.otimeout.timedown = setTimeout(function () {
            timeDown();
        }, 1000);
    };

    var renderRespop = function () {
        $dom.div_respetani.hide();
        if (oConfig.game.my) {
            $dom.h2_errortip.html('恭喜你，收获<span id="span_getgold">' + oConfig.game.my + '</span>金币');
            queryGold();
        } else {
            $dom.h2_errortip.html('很遗憾，本局没有猜中…');

        }
        switch (parseInt(oConfig.game.chess)) {
            case 1:
                $dom.div_resultpets.html('<i class="i-chicken"></i><p>小鸡</p>');
                break;
            case 2:
                $dom.div_resultpets.html('<i class="i-duck"></i><p>小鸭</p>');
                break;
            case 3:
                $dom.div_resultpets.html('<i class="i-goose"></i><p>大鹅</p>');
                break;
            case 4:
                $dom.div_resultpets.html('<i class="i-peacock"></i><p>孔雀</p>');
                break;
        }
        $dom.span_ucount.text(oConfig.game.winturn.usercount);
        $dom.span_wucount.text(oConfig.game.winturn.winusercount);
        $dom.span_wcount.text(oConfig.game.winturn.sumincome);
        $dom.div_resultpop.show();
    };

    var renderRollbar = function () {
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

    var renderRespopani = function () {
        switch (parseInt(oConfig.game.chess)) {
            case 1:
                $dom.i_respet.attr('class', 'i-chicken');
                break;
            case 2:
                $dom.i_respet.attr('class', 'i-duck');
                break;
            case 3:
                $dom.i_respet.attr('class', 'i-goose');
                break;
            case 4:
                $dom.i_respet.attr('class', 'i-peacock');
                break;
        }
        $dom.div_respetani.show();
        $dom.div_errorpop.hide();
        setTimeout(renderRespop, 3000);
    };

    var renderTurn = function () {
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

    var renderRoundres = function () {
        var len = oConfig.game.round.length;
        var html = '';
        var aRound = {1: 0, 2: 0, 3: 0, 4: 0};
        for (var j = len; j > 0; j--) {
            switch (parseInt(oConfig.game.round[j - 1])) {
                case 1:
                    html += '<li><i class="i-chicken"></i></li>';
                    aRound[1]++;
                    break;
                case 2:
                    html += '<li><i class="i-duck"></i></li>';
                    aRound[2]++;
                    break;
                case 3:
                    html += '<li><i class="i-goose"></i></li>';
                    aRound[3]++;
                    break;
                case 4:
                    html += '<li><i class="i-peacock"></i></li>';
                    aRound[4]++;
                    break;
            }
        }
        for (var k = 0; k < 4; k++) {
            $dom.num_curround.eq(k).text(aRound[k + 1]);
        }
        $dom.span_lefteggnum.text(72 - len);
        $dom.ul_gamelist.html(html);
    };

    var renderLastround = function () {
        for (var i = 0; i < 4; i++) {
            $dom.num_lastround.eq(i).text(oConfig.game.lastround[i + 1]);
        }
    };

    var errorPop = function (msg) {
        $dom.p_errormsg.html(msg);
        $dom.div_errorpop.show();
    };

    var errorPops = function (title, msg) {
        title = title || '';
        msg = msg || '';
        $dom.p_errortitles.html(title);
        $dom.p_errorcons.html(msg);
        $dom.div_serrorpops.show();
    };

    var renderToplistpop = function () {
        $dom.div_toplist.show();
        setTimeout(function () {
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


    var init = function () {
        document.addEventListener('AlipayJSBridgeReady', initpage, false);


        window.onresize = function () {
            initpage();
        }

        function initpage() {
            var _html = document.getElementsByTagName('html')[0];
            var view_width = _html.getBoundingClientRect().width;
            var view_scale = view_width / 375;
            view_width > 750 ? _html.style.fontSize = '100px' : _html.style.fontSize = 50 * view_scale + 'px';
        }
        initpage();
        timeDown();
        $dom.a_linkrule.on('click', function () {
            $dom.div_poprule.show();
        });

        $dom.a_closerulepop.on('click', function () {
            $dom.div_poprule.hide();
        });

        $dom.a_recharge.on('click', function () {
            location.href = '/h5/getgold';
        });

        $dom.a_affpop.on('click', function () {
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

        $dom.a_closeaffpop.on('click', function () {
            $dom.div_popaffirm.hide();
        });

        $dom.a_closeres.on('click', function () {
            $dom.div_resultpop.hide();
            if (oConfig.game.top != '') {
//                renderToplistpop();
            }
        });

        $dom.a_closeerrpop.on('click', function () {
            $dom.div_errorpop.hide();
        });

        //新
        $dom.a_exchange.on('click', function () {
            location.href = '/h5/guess?goexchange=true';
        });

        $dom.document.on('click', '.li_into', function () {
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

        $dom.li_btnpets.on('click', function () {
            $dom.li_btnpets.removeClass('on');
            $(this).addClass('on');
            oConfig.option = $(this).attr('data-id');
        });

        $('#btn_double').on('click', function () {
            if (oConfig.goldnum < 12800) {
                oConfig.goldnum = oConfig.goldnum * 2;
                $dom.span_turngoldnum.html(oConfig.goldnum);
                if (oConfig.goldnum >= 12800) {
                    $(this).addClass('btn-grey');
                }
            }
        });

        $('#btn_refresh').on('click', function () {
            oConfig.goldnum = 100;
            $("#btn_double").removeClass('btn-grey');
            $dom.span_turngoldnum.html(oConfig.goldnum);
        });

        $('#btn_turnin').on('click', function () {
            if (oConfig.gold >= oConfig.goldnum) {
                actionAdd();
            } else {
                $('#div_popnpay').show();
            }
        });

        $('#div_gogoldpage').on('click', function () {
            location.href = '/h5/getgold';
        });

        $dom.document.on('click', '.li_into_guid', function () {
            $dom.div_guidpop.hide();
        });

        $dom.a_closecpupop.on('click', function () {
            $dom.div_cpupop.hide();
        });

        $dom.a_closeerrpops.on('click', function () {
            $dom.div_serrorpops.hide();
        });

        $dom.a_closepopnopay.on('click', function () {
            location.href = '/h5/getgold';
        });
        
        $('#c_popnpay').on('click', function () {
            $dom.div_popnpay.hide();
        });

        $dom.a_refreshpage.on('click', function () {
            location.reload();
        });


        $dom.a_rulefeedback.on('click', function () {
            report(1001);
            location.href = 'alipays://platformapi/startapp?startMultApp=YES&appId=20000042&publicBizType=life_app&followType=PUBLIC&actionType=gotoPublicDetail&direction=PPChat&isPreload=true8&publicDesc=meitaoa&isFollow=0&backPublicTab=1&publicType=U&publicId=2017091508746406&forceFollow=true';
        });
    };
    init();
})(window, document, $);