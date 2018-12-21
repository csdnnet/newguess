/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

(function(window, document, $, undefined) {
    'use strict';
    var oInterface = {
        querygold: '/guess/querygold',
        exchangeprize: '/guess/exchangeprize',
        exchangelist: '/guess/exchangelist',
        exchangeinfo: '/game/exchangeinfo',
    };
    var oParam = urlArgs();
    var $dom = {
        html: $('html'),
        body: $('body'),
        div_exchangelist: $('#div_exchangelist'),
        div_exchangeinfo: $('#div_exchangeinfo'),
        div_popnoscore: $('#div_popnoscore'),
        div_poperror: $('#div_poperror'),
        div_popnogold: $('#div_popnogold'),
        div_no_exlist: $('#div_no_exlist'),
        div_popexsuc: $('#div_popexsuc'),
        div_popexfail: $('#div_popexfail'),
        div_selectcolor: $('#div_selectcolor'),
        div_address: $('#div_address'),
        div_color: $('#div_color'),
        ul_exlist: $('#ul_exlist'),
//        ul_ex_1: $('#ul_ex_1'),
//        ul_ex_2: $('#ul_ex_2'),
//        ul_ex_3: $('#ul_ex_3'),
        nav_ex_tab: $('#nav_ex_tab'),
        p_errortitles: $('#p_errortitles'),
        p_errorcons: $('#p_errorcons'),
        p_exinfotip: $('#p_exinfotip'),
        p_sucextitle: $('#p_sucextitle'),
        a_chooseprize: $('.a_chooseprize'),
        a_closepoperr: $('.a_closepoperr'),
        a_closeexlist: $('#a_closeexlist'),
        a_openexlist: $('#a_openexlist'),
        a_closepopnogold: $('#a_closepopnogold'),
        a_closepopexsuc: $('#a_closepopexsuc'),
        a_shareprize: $('#a_shareprize'),
        a_closeexinfo: $('#a_closeexinfo'),
        a_closepopnoscore: $('.a_closepopnoscore'),
        a_gogetgold: $('#a_gogetgold'),
        a_closepopexfail: $('.a_closepopexfail'),
        img_prizelogo: $('#img_prizelogo'),
        span_goldnum: $('#span_goldnum'),
        btn_exchange: $('#btn_exchange'),
    };
    var sMuid = parseInt(getCookie('userid'));
    var sMsid = getCookie('sessionid');
    var oConfig = {
        gold: 0,
        chooseprize: null,
        otimeout: {
            querygold: null,
        },
        geterrnum: {
            querygold: 0,
        },
        signgold: {
            0: 150,
            1: 200,
            2: 250,
            3: 300,
            4: 350,
            5: 400,
            6: 500,
            14: 1000,
            29: 1000,
            44: 1000,
            59: 1000,
            74: 1000,
        },
        exprize: {
            6: 5000,
            7: 15000,
            8: 15000,
            9: 20000,
            10: 290000,
            11: 390000,
            12: 690000,
            13: 490000,
            14: 199000,
            15: 96880000,
            16: 15000,
            17: 15000,
            18: 10000,
            19: 50000,
            20: 690000,
            21: 1490000,
            22: 1490000,
            23: 489000,
            24: 100000,
            25: 200000,
            26: 500000,
            27: 34880000,
        },
        prizename: {
            6: 'PPTV 31天会员兑换码',
            7: '滴滴快车 15元红包',
            8: '天猫超市 15元现金券',
            9: '淘票票 20元代金券',
            10: '小米活塞耳机',
            11: '小米自拍杆（线控版）',
            12: '小米随身蓝牙音箱',
            13: '小米移动电源5000mAh',
            14: '雷蛇灵魂基因游戏鼠标垫',
            15: 'Apple iPhone X 256G 皇帝版',
            16: '滴滴快车 15元红包',
            17: '饿了么 15元红包',
            18: '1元话费',
            19: '5元话费',
            20: '小米胶囊耳机',
            21: 'Razer雷蛇 Abyssus地狱狂蛇鼠标',
            22: '小米手环2',
            23: '闪迪酷晶USB加密U盘 16G',
            24: '10元话费',
            25: '20元话费',
            26: '50元话费',
            27: 'Apple iPad 128G 高配版',
        },
        prizecolor: {
            10: ['黑色', '银色', '蓝色'],
            11: ['黑色', '白色'],
            12: ['星空灰', '香槟金', '金属银'],
            13: ['银色'],
            14: ['黑色'],
            15: ['深空灰色', '银色'],
            20: ['白色', '黑色'],
            21: ['白色', '黑色', '黑色磨砂'],
            22: ['黑色'],
            23: ['灰色'],
            27: ['银色', '金色', '深空灰色'],
        },
        shareobj: {},
        ischeck: [],
        checkurl: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_user&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fguess%2Fgetuserinfo',
        checkanturl: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=ant_member_info&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fguess%2Fgetscore',
    };
    var oLock = {
        exchange: false,
        exchangegold: false,
    };
    var ver = navigator.userAgent.match(/AlipayClient\/(.*)? Language\//);
    if ('addEventListener' in document) {
        document.addEventListener('DOMContentLoaded', function() {
            FastClick.attach(document.body);
        }, false);
    }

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
    var getExchangelist = function() {
        var data = {};
        $.ajax({
            url: oInterface.exchangelist,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    renderExlist(res.data);
                } else {
                    if (res.iRet == -105) {
//                        $dom.div_logout.show();
                        window.location.reload();
                    } else {
                        errorPops('温馨提示', res.sMsg);
                    }
                }
                oLock.exchange = false;
            },
            error: function(err) {
                errorPops('温馨提示', '网络不稳定，请重试');
                oLock.exchange = false;
            }
        });
    };
    getExchangelist();
    var exchangeprize = function(pid, username, email, userphone, address) {
        var data = {};
        if (!oLock.exchange) {
            oLock.exchange = true;
            data.objid = pid;
            data.username = username || '';
            data.email = email || '';
            data.phone = userphone || '';
            data.address = address || '';
            $.ajax({
                url: oInterface.exchangeprize,
                type: 'post',
                data: data,
                dataType: 'json',
                success: function(res) {
                    if (res.iRet === 0) {
                        if (pid == 8) {
                            $dom.p_sucextitle.text('请在淘宝卡券中查看');
                        } else if (pid == 6 || pid == 7 || pid == 9 || pid == 16 || pid == 17) {
                            $dom.p_sucextitle.text('请在支付宝卡券中查看');
                        } else if (pid == 18 || pid == 19 || pid == 24 || pid == 25 || pid == 26) {
                            $dom.p_sucextitle.text('话费将在24小时内自动充值');
                        } else {
                            $dom.p_sucextitle.text('奖品将安排寄出请耐心等待');
                        }
                        $dom.img_prizelogo.attr('src', '/img/gamecenter/ticket_suc_' + pid + '.png?v=2');
                        $dom.div_popexsuc.show();
                        oConfig.shareobj = {
                            title: '玩得游戏还能得奖品',
                            content: '我得到了一个' + oConfig.prizename[pid] + '，你也来试试！',
                            image: 'https://game.mengbaofun.com/img/gamecenter/gamecentericon.png',
                            url: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_base&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Fguess',
                            showToolBar: true,
                        };
                        $dom.div_exchangeinfo.hide();
                        getExchangelist();
                        queryGold();
                    } else {
                        if (res.iRet === -2001) {
                            if (compare(ver[1], '10.0.15.0')) {
                                getAuth({
                                    pid: pid,
                                    username: username,
                                    email: email,
                                    userphone: userphone,
                                });
                            } else {
                                window.location = oConfig.checkurl + '%3Fchoosetype%3D3%26root%3D%2Fh5%2Fexchange%26chooseid%3D' + pid;
                            }
                        } else if (res.iRet === -2002) {
                            if (compare(ver[1], '10.0.15.0')) {
                                getAuth({
                                    pid: pid,
                                    username: username,
                                    email: email,
                                    userphone: userphone,
                                });
                            } else {
                                window.location = oConfig.checkanturl + '%3Fchoosetype%3D3%26root%3D%2Fh5%2Fexchange%26chooseid%3D' + pid;
                            }
                        } else if (res.iRet === -105) {
                            window.location.reload();
                        } else if (res.iRet === -1303) {
                            $dom.div_popnoscore.show();
                        } else {
                            errorPops('兑奖失败', res.sMsg);
                        }
                    }
                    oLock.exchange = false;
                },
                error: function(err) {
                    errorPops('温馨提示', '网络不稳定，请重试');
                    oLock.exchange = false;
                }
            });
        }
    };

    var exchangeinfo = function() {
        var data = {};
        $.ajax({
            url: oInterface.exchangeinfo,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    renderExinfo(res.data);
                }
            },
            error: function(err) {
            }
        });
    };
    exchangeinfo();
    var renderExinfo = function(data) {
        var len = data.length, html = '';
        if (len) {
            for (var i = 0; i < len; i++) {
//                if (data[i].left_num != 0) {
                $('#p_exbtn_' + data[i].obj_id).text('兑奖').removeClass('btn-disable');
//                } else {
//                    $('#p_exbtn_' + data[i].obj_id).text('已兑完');
//                }
//                $('#p_exleftnum_' + data[i].obj_id).text('今日剩余' + data[i].left_num);
            }
        }
    };

    var renderExlist = function(data) {
        var len = data.length, html = '';
        if (len) {
            for (var i = 0; i < len; i++) {
                html += '<li class="can_scroll li_exlist" data-id="' + data[i].obj_id + '" data-status="' + data[i].status + '">' +
                        '<a href="javascript:void(0);" class="list-arrow can_scroll">' +
                        '<h3 class="can_scroll">' + data[i].prize_name + '</h3>' +
                        '<time class="can_scroll">' + ((data[i].active_id == 3) ? ((data[i].status == 2 || data[i].status == 201) ? '中奖所得' : '兑奖失败') : (data[i].obj_cost + '金币 ')) + ((data[i].status == 2 || data[i].active_id == 3) ? ' ' : '<span  class="col-org">兑奖失败</span>') + '</time>' +
                        '<time class="can_scroll">' + data[i].ctime + '</time>' +
                        '</a>' +
                        '</li>';
            }
            $dom.ul_exlist.html(html).show();
        } else {
            $dom.div_no_exlist.show();
        }
    };

    var renderSelectcolor = function(prizeid) {
        var i = 0, len, html = '';
        if (oConfig.prizecolor[prizeid]) {
            len = oConfig.prizecolor[prizeid].length;
            for (; i < len; i++) {
                html += '<option value="' + oConfig.prizecolor[prizeid][i] + '">' + oConfig.prizecolor[prizeid][i] + '</option>';
            }
            $dom.div_selectcolor.html(html);
            $dom.div_color.show();
        } else {
            $dom.div_color.hide();
        }
    };

    function urlArgs() {
        var args = {};
        var i = 0;
        var query = location.search.substring(1);
        var pairs = query.split('&');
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

    function getAuth(obj) {
        AlipayJSBridge.call('getAuthCode', {
            scopeNicks: ['auth_user', 'ant_member_info'],
            appId: '2017102409497949',
            showErrorTip: false,
        }, function(result) {
            if (result.authcode) {
                $.ajax({
                    url: '/guess/getauthmerge',
                    type: 'get',
                    data: {
                        'auth_code': result.authcode,
                    },
                    dataType: 'json',
                    success: function(res) {
                        if (res.iRet == 0) {
                            exchangeprize(obj.pid, obj.username, obj.email, obj.userphone);
                        } else {
                            errorPops('温馨提示', '授权失败，请重试');
                        }
                    },
                    error: function(err) {
                    }
                });
            }
        });
    }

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


    var errorPops = function(title, msg) {
        title = title || '';
        msg = msg || '';
        $dom.p_errortitles.html(title);
        $dom.p_errorcons.html(msg);
        $dom.div_poperror.show();
    }

    ;
    (function() {
        // init
        if (oParam.callbacktype) {
            switch (parseInt(oParam.callbacktype)) {
                case 3:
                    if (oParam.chooseid) {
                        exchangeprize(oParam.chooseid);
                    }
                    break;
            }
        }

//        window.ontouchstart = function(e) {
//            e.preventDefault();
//        };
//        $dom.body.on('touchmove', function(event) {
//            if (!$(event.target).hasClass('can_scroll')) {
//                event.preventDefault();
//            }
//        });
        $dom.div_exchangelist.on('click', '.li_exlist', function() {
            var status = parseInt($(this).attr('data-status'));
            if (status == 2 || status == 201) {
                var pid = parseInt($(this).attr('data-id'));
                if (pid == 5 || pid == 8) {
                    $dom.p_sucextitle.text('请在淘宝卡券中查看');
                } else if (pid == 6 || pid == 7 || pid == 9 || pid == 16 || pid == 17) {
                    $dom.p_sucextitle.text('请在支付宝卡券中查看');
                } else if (pid == 18 || pid == 19 || pid == 24 || pid == 25 || pid == 26) {
                    $dom.p_sucextitle.text('话费将在24小时内自动充值');
                } else {
                    $dom.p_sucextitle.text('奖品将安排寄出请耐心等待');
                }
                $dom.img_prizelogo.attr('src', '/img/gamecenter/ticket_suc_' + pid + '.png?v=2');
                $dom.div_popexsuc.show();
                oConfig.shareobj = {
                    title: '玩得游戏还能得奖品',
                    content: '我得到了一个' + oConfig.prizename[pid] + '，你也来试试！',
                    image: 'https://game.mengbaofun.com/img/gamecenter/gamecentericon.png',
                    url: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_base&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Fguess',
                    showToolBar: true,
                };
            } else {
                $dom.div_popexfail.show();
            }
        });
        $dom.a_chooseprize.on('click', function() {
            var prizeid = parseInt($(this).attr('data-pid'));
            var needGold = oConfig.exprize[prizeid] || 0;
            if (!$(this).hasClass('btn-disable')) {
                if (oConfig.gold >= needGold) {
                    if (prizeid == 6 || prizeid == 7 || prizeid == 8 || prizeid == 9 || prizeid == 16 || prizeid == 17) {
                        exchangeprize(prizeid);
                    } else {
                        if (prizeid == 18 || prizeid == 19 || prizeid == 24 || prizeid == 25 || prizeid == 26) {
                            $dom.div_address.hide();
                            $dom.div_color.hide();
                            $dom.p_exinfotip.text('话费将在24小时内自动充值，请留意到账情况');
                        } else {
                            $dom.div_address.show();
                            renderSelectcolor(prizeid);
                            $dom.p_exinfotip.text('请仔细填写信息，如有疑问发送邮件至 contact@mengbaofun.com');
                        }
                        oConfig.chooseprize = prizeid;
                        $dom.div_exchangeinfo.show();
                    }
                } else {
                    $dom.div_popnogold.show();
                }
            }
        });
        $dom.a_openexlist.on('click', function() {
            $dom.div_exchangelist.show();
        });
        $dom.a_shareprize.on('click', function() {
            ap.share(oConfig.shareobj);
        });
        $dom.a_closeexinfo.on('click', function() {
            $dom.div_exchangeinfo.hide();
        });
        $dom.a_closepoperr.on('click', function() {
            $dom.div_poperror.hide();
        });
        $dom.a_gogetgold.on('click', function() {
            location.href = '/h5/getgold';
        });
        $dom.a_closepopnoscore.on('click', function() {
            $dom.div_popnoscore.hide();
        });
        $dom.a_closepopnogold.on('click', function() {
            $dom.div_popnogold.hide();
        });
        $dom.a_closepopexsuc.on('click', function() {
            $dom.div_popexsuc.hide();
        });
        $dom.a_closeexlist.on('click', function() {
            $dom.div_exchangelist.hide();
        });
//        $dom.nav_ex_tab.on('click', '.li_ex_tab', function() {
//            var tid = $(this).attr('data-tid');
//            $dom.nav_ex_tab.find('.li_ex_tab').removeClass('on');
//            $(this).addClass('on');
//            $('.ul_ex_class').hide();
//            $('#ul_ex_' + tid).show();
//        });
        $dom.a_closepopexfail.on('click', function() {
            $dom.div_popexfail.hide();
        });
        $dom.btn_exchange.on('click', function() {
            var username = $('#input_username').val();
            var email = $('#input_email').val();
            var userphone = $('#input_userphone').val();
            var address = $('#input_address').val() || '';
            var color = $("#div_selectcolor").val() || '';
            if (!username || username.length < 2) {
                errorPops('温馨提示', '请输入您的正确姓名');
                return false;
            }
            if (!email || !/^(\w)+(\.\w+)*@(\w)+((\.\w{2,3}){1,3})$/.test(email)) {
                errorPops('温馨提示', '请输入您的正确邮箱');
                return false;
            }
            if (!userphone || !/^(13|14|15|17|18)[\d]{9}$/.test(userphone)) {
                errorPops('温馨提示', '请输入您完整的联系方式');
                return false;
            }
            if (($dom.div_address.css('display') != 'none') && !address || /select|update|delete|exec|count|"|=|;|>|<|%/i.test(address) || username.length > 256) {
                errorPops('温馨提示', '请输入正确的地址');
                return false;
            }
            if (address) {
                address = address + '|' + color;
            }

            exchangeprize(oConfig.chooseprize, username, email, userphone, address);
        });
    })();
}
)(window, document, $);