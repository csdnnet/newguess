/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

(function(window, document, $, undefined) {
    'use strict';
    var oInterface = {
        querygold: '/guess/querygold',
        taskinfo: '/guess/taskinfo',
        dotask: '/guess/dotask',
        getlbcount: '/game/draw-num',
        exchangegold: '/guess/exchangegold',
        signinstatus: '/guess/signinstatus',
        signinget: '/guess/signinget',
        gettaskaward: '/guess/taskgetgold',
        report: '/report/collectpv',
        reportxly: '/report/collectpvxly',
    };

    var oParam = urlArgs();
    var $dom = {
        html: $('html'),
        body: $('body'),
        document: $(document),
        div_popnoscore: $('#div_popnoscore'),
        div_poperror: $('#div_poperror'),
        div_popgoldlist: $('#div_popgoldlist'),
        div_taskpop: $('#div_taskpop'),
        div_everyday_sign: $('#div_everyday_sign'),
        div_getgoldani: $('#div_getgoldani'),
        div_misgametask: $('#div_misgametask'),
        div_misothertask: $('#div_misothertask'),
        div_wbpop: $('#div_wbpop'),
        ul_signlist: $('#ul_signlist'),
        ul_gametasklist: $('#ul_gametasklist'),
        ul_othertasklist: $('#ul_othertasklist'),
        li_othertask: $('#ul_othertasklist').find('li'),
        li_gametask: $('#ul_gametasklist').find('li'),
        p_errortitles: $('#p_errortitles'),
        p_errorcons: $('#p_errorcons'),
        p_tasksmsg: $('#p_tasksmsg'),
        p_signprize: $('#p_signprize'),
        a_closepoperr: $('.a_closepoperr'),
        a_closepopgoldlist: $('#a_closepopgoldlist'),
        a_closetaskpop: $('#a_closetaskpop'),
        a_gettaskgold: $('#a_gettaskgold'),
        a_getsignprize: $('#a_getsignprize'),
        a_goexchange: $('#a_goexchange'),
        a_getwbgold: $('#a_getwbgold'),
        a_closewbpop: $('#a_closewbpop'),
        a_closesignpop: $('#a_closesignpop'),
        a_downtaskurl: $('#a_downtaskurl'),
        a_closepopnoscore: $('.a_closepopnoscore'),
        btn_opensign: $('#btn_opensign'),
        btn_sucopensign: $('#btn_sucopensign'),
        btn_openlb: $('#btn_openlb'),
        btn_sucopenlb: $('#btn_sucopenlb'),
        btn_exgold: $('#btn_exgold'),
        btn_use_1: $('#btn_use_1'),
        btn_use_2: $('#btn_use_2'),
        btn_use_3: $('#btn_use_3'),
        btn_use_4: $('#btn_use_4'),
        btn_use_5: $('#btn_use_5'),
        btn_use_6: $('#btn_use_6'),
        btn_use_7: $('#btn_use_7'),
        btn_use_8: $('#btn_use_8'),
        btn_use_9: $('#btn_use_9'),
        btn_use_10: $('#btn_use_10'),
        btn_use_12: $('#btn_use_12'),
        btn_use_13: $('#btn_use_13'),
        btn_use_14: $('#btn_use_14'),
        btn_use_15: $('#btn_use_15'),
        btn_use_16: $('#btn_use_16'),
        btn_use_17: $('#btn_use_17'),
        btn_use_18: $('#btn_use_18'),
        btn_use_19: $('#btn_use_19'),
        btn_getd_1: $('#btn_getd_1'),
        btn_getd_2: $('#btn_getd_2'),
        btn_getd_3: $('#btn_getd_3'),
        btn_getd_4: $('#btn_getd_4'),
        btn_getd_5: $('#btn_getd_5'),
        btn_getd_6: $('#btn_getd_6'),
        btn_getd_7: $('#btn_getd_7'),
        btn_getd_8: $('#btn_getd_8'),
        btn_getd_9: $('#btn_getd_9'),
        btn_getd_10: $('#btn_getd_10'),
        btn_getd_12: $('#btn_getd_12'),
        btn_getd_13: $('#btn_getd_13'),
        btn_getd_14: $('#btn_getd_14'),
        btn_getd_15: $('#btn_getd_15'),
        btn_getd_16: $('#btn_getd_16'),
        btn_getd_17: $('#btn_getd_17'),
        btn_getd_18: $('#btn_getd_18'),
        btn_getd_19: $('#btn_getd_19'),
        btn_suc_8: $('#btn_suc_8'),
        btn_openrank: $('#btn_openrank'),
        img_task: $('#img_task'),
        span_goldnum: $('#span_goldnum'),
        span_everyday_t: $('#span_everyday_t'),
        em_getgoldaninum: $('#em_getgoldaninum'),
        em_taskgold: $('#em_taskgold'),
    };

    var sMuid = parseInt(getCookie('userid'));
    var sMsid = getCookie('sessionid');

    var oConfig = {
        appid: 2017102409497949,
        gold: 0,
        issucgametask: true,
        taskgameid: null,
        chooseGold: 2,
        otimeout: {
            querygold: null,
        },
        geterrnum: {
            querygold: 0,
        },
        signgold: {
            1: 150,
            2: 200,
            3: 500,
            4: 550,
            5: 600,
            6: 650,
            7: 1000,
            15: 2000,
            30: 2000,
            45: 2000,
            60: 2000,
            75: 2000,
            90: 2000,
            105: 2000,
            120: 2000,
            135: 2000,
            150: 2000,
            165: 2000,
        },
        choosesign: null,
        downtaskurl: '',
        taskimgobj: {
            3: '/img/gamecenter/ddt_login.png',
            4: '/img/gamecenter/dz_login.png',
            5: '/img/gamecenter/zll_login.jpg',
            6: '/img/gamecenter/6_login.png',
            7: '/img/gamecenter/7_login.png?v=1',
            9: '/img/gamecenter/mhhy_login.png',
            10: '/img/gamecenter/xln_login.png',
            12: '/img/gamecenter/12_login.png',
            13: '/img/gamecenter/13_login.png',
            14: '/img/gamecenter/14_login.png',
            15: '/img/gamecenter/15_login.png',
            16: '/img/gamecenter/16_login.png',
            17: '/img/gamecenter/17_login.png',
            18: '/img/gamecenter/18_login.png',
            19: '/img/gamecenter/19_login.png',
        },
        taskgoldobj: {
            1: 500,
            2: 500,
            3: 2000,
            4: 1000,
            5: 2000,
            6: 1000,
            7: 5000,
            8: 500,
            9: 1000,
            10: 2000,
            12: 5000,
            13: 2000,
            14: 2000,
            15: 1000,
            16: 1000,
            17: 1000,
            18: 2000,
            19: 1000,
        },
        taskappid: {
            3: 2017090408550279,
            4: 2017090508566356,
            5: 2017090108502293,
            6: 2017090508566176,
            7: 2017092208870109,
            9: 2017110209687640,
            10: 2017112900243210,
            12: 2017120600410982,
            13: 2017111509949928,
            14: 2017122101033593,
            15: 2018011601912530,
            16: 2018011701940705,
            17: 2018020702155213,
            18: 2018020102124672,
            19: 2018030702333286,
        },
        tasksmsgobj: {
            3: '下载并玩一次百战斗斗堂，即可领取金币',
            4: '下载并玩一次口袋德州扑克，即可领取金币',
            5: '下载并玩一次猪来了，即可领取金币',
            6: '下载并玩一次口袋斗地主，即可领取金币',
            7: '下载并玩一次大天使之剑，即可领取金币',
            9: '下载并玩一次梦幻花园，即可领取金币',
            10: '下载并玩一次杨过与小龙女，即可领取金币',
            12: '下载并玩一次仙灵物语，即可领取金币',
            13: '下载并玩一次真神之路，即可领取金币',
            14: '下载并玩一次正统三国，即可领取金币',
            15: '下载并玩一次江山美人，即可领取金币',
            16: '下载并玩一次龙腾传世，即可领取金币',
            17: '下载并玩一次青云传，即可领取金币',
            18: '下载并玩一次桃花源记，即可领取金币',
            19: '下载并玩一次葫芦娃，即可领取金币',
        },
        downurlobj: {
            3: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2017050507126661%26channel%3Dmini10002',
            4: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2015122301031978%26channel%3Dmini10002',
            5: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2016052401435705%26channel%3Dmini10002',
            6: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2016052301432568%26channel%3Dmini10002',
            7: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2017092208870109%26channel%3Dmini10002',
            9: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2017110209687640%26channel%3Dmini10002',
            10: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2017112900243210%26channel%3Dmini10002',
            12: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2017120600410982%26channel%3Dmini10002',
            13: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2017111509949928%26channel%3Dmini10002',
            14: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2017122101033593%26channel%3Dmini10002',
            15: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2018011601912530%26channel%3Dmini10002',
            16: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2018011701940705%26channel%3Dmini10002',
            17: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2018020702155213%26channel%3Dmini10002',
            18: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2018020102124672%26channel%3Dmini10002',
            19: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2018030702333286%26channel%3Dmini10002',
        },
        checkurl: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_user&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fguess%2Fgetuserinfo',
        checkanturl: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=ant_member_info&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fguess%2Fgetscore',
    };

    var oLock = {
        exchangegold: false,
        getsignday: false,
    };
    var u = navigator.userAgent;
    var ver = u.match(/AlipayClient\/(.*)? Language\//);
    var isAndroid = u.indexOf('Android') > -1 || u.indexOf('Adr') > -1; //android终端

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

    var exchangegold = function(type) {
        var data = {};
        if (!oLock.exchangegold) {
            oLock.exchangegold = true;
            data.objid = oConfig.chooseGold;
            $.ajax({
                url: oInterface.exchangegold,
                type: 'post',
                data: data,
                dataType: 'json',
                success: function(res) {
                    if (res.iRet === 0) {
                        oConfig.gold = res.data.rest_gold;
                        $dom.span_goldnum.text(oConfig.gold);
                        renderGoldani(100);
                    } else {
                        if (res.iRet === -1001) {
                            $dom.div_popnoscore.show();
                        } else if (res.iRet === -2001) {
                            if (compare(ver[1], '10.0.15.0')) {
                                getAuth({
                                    fun: exchangegold,
                                    sid: type,
                                });
                            } else {
                                window.location = oConfig.checkurl + '%3Fchoosetype%3D1%26root%3D%2Fh5%2Fgetgold%26chooseid%3D' + oConfig.chooseGold;
                            }
                        } else if (res.iRet === -2002) {
                            if (compare(ver[1], '10.0.15.0')) {
                                getAuth({
                                    fun: exchangegold,
                                    sid: type,
                                });
                            } else {
                                window.location = oConfig.checkanturl + '%3Fchoosetype%3D1%26root%3D%2Fh5%2Fgetgold%26chooseid%3D' + oConfig.chooseGold;
                            }
                        } else if (res.iRet === -1206) {
                            $dom.div_popnoscore.show();
                        } else if (res.iRet === -105) {
                            window.location.reload();
                        } else {
                            errorPops('温馨提示', res.sMsg);
                        }
                    }
                    oLock.exchangegold = false;
                },
                error: function(err) {
                    errorPops('温馨提示', '网络不稳定，请重试');
                    oLock.exchangegold = false;
                }
            });
        }
    };

    var getLbcount = function() {
        var data = {};
        $.ajax({
            url: oInterface.getlbcount,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    if (res.data.free_num_left > 0 || res.data.score_num_left > 0) {
                        $dom.btn_openlb.show();
                        $dom.btn_sucopenlb.hide();
                    } else {
                        $dom.btn_openlb.hide();
                        $dom.btn_sucopenlb.show();
                    }
                }
            },
        });
    };
    getLbcount();

    //任务信息
    var getTaskinfo = function() {
        var data = {};
        $.ajax({
            url: oInterface.taskinfo,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    renderTasklist(res.data);
                } else {
                    errorPops('温馨提示', res.sMsg);
                }
            },
            error: function(err) {
                errorPops('温馨提示', '网络不稳定，请重试');
            }
        });
    };
    getTaskinfo();

    //获得任务奖励
    var getTaskAward = function(taskid) {
        var data = {}, award;
        taskid = parseInt(taskid);
        data.taskid = taskid;
        $.ajax({
            url: oInterface.gettaskaward,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    //微博任务
                    if (taskid == 8) {
                        $dom.a_getwbgold.addClass('btn-disable').text('已领取');
                    }
                    renderGoldani(oConfig.taskgoldobj[taskid]);
                    getTaskinfo();
                    queryGold();
                } else {
                    errorPops('温馨提示', res.sMsg);
                }
            },
        });
    };

    //完成任务
    var doTask = function(taskid) {
        var data = {};
        data.taskid = taskid;
        data.ch = 0;
        $.ajax({
            url: oInterface.dotask,
            type: 'post',
            data: data,
            timeout: 400000,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    if (taskid != 8) {
                        if (taskid == 2 || taskid == 1) {
                            getTaskinfo();
                        } else {
                            $dom.a_gettaskgold.removeClass('btn-disable');
                            getTaskinfo();
                        }
                    }
                } else {
                    if (res.iRet === -1402) {
                        errorPops('温馨提示', res.sMsg);
                    }
                }
            },
        });
    };

    //签到数据
    var getSigndayinfo = function() {
        var data = {};
        $.ajax({
            url: oInterface.signinstatus,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    renderSignday(res.data);
                }
            },
        });
    };
    getSigndayinfo();


    //领取签到金币
    var signDay = function(sid) {
        var data = {};
        sid = parseInt(sid);
        if (!oLock.getsignday) {
            oLock.getsignday = true;
            data.sign_day = sid;
            $.ajax({
                url: oInterface.signinget,
                type: 'post',
                data: data,
                dataType: 'json',
                success: function(res) {
                    if (res.iRet === 0) {
                        getSigndayinfo();
                        renderGoldani(oConfig.signgold[sid]);
                        queryGold();
                    } else if (res.iRet === -2001) {
                        if (compare(ver[1], '10.0.15.0')) {
                            getAuth({
                                fun: signDay,
                                sid: sid,
                            });
                        } else {
                            window.location = oConfig.checkurl + '%3Fchoosetype%3D2%26root%3D%2Fh5%2Fgetgold%26chooseid%3D' + sid;
                        }
                    } else if (res.iRet === -2002) {
                        if (compare(ver[1], '10.0.15.0')) {
                            getAuth({
                                fun: signDay,
                                sid: sid,
                            });
                        } else {
                            window.location = oConfig.checkanturl + '%3Fchoosetype%3D2%26root%3D%2Fh5%2Fgetgold%26chooseid%3D' + sid;
                        }
                    } else if (res.iRet === -2103) {
                        $dom.div_popnoscore.show();
                    } else {
                        errorPops('温馨提示', res.sMsg);
                    }
                    oLock.getsignday = false;
                },
                error: function(err) {
                    errorPops('温馨提示', '网络不稳定，请重试');
                    oLock.getsignday = false;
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

    //上报统计xly
    var reportxly = function(appid) {
        var data = {};
        data.appid = appid;
        $.ajax({
            url: oInterface.reportxly,
            type: 'post',
            data: data,
            dataType: 'json',
        });
    };


    var renderTasklist = function(data) {
        var i = 0, len = data.length, showidobj = {};
        for (; i < len; i++) {
            if (data[i].taskid == 11) {
                break;
            }
            if (data[i].show == 0 && isAndroid) {
                $('#li_task_' + data[i].taskid).hide();
            }
            switch (parseInt(data[i].status)) {
                //未完成
                case 0:
                    $('#btn_use_' + data[i].taskid).show();
                    $('#btn_suc_' + data[i].taskid).hide();
                    $('#btn_getd_' + data[i].taskid).hide();
                    if (data[i].taskid != 1 && data[i].taskid != 2 && data[i].taskid != 8) {
                        oConfig.issucgametask = false;
                    }
                    //如果这些游戏未完成则自动推
                    // if (oParam.showtask) {
                    //     if (data[i].taskid == 13) {//真神之路
                    //         oConfig.taskgameid = 13;
                    //         renderTaskpop();
                    //     } else if (data[i].taskid == 12) {//仙灵物语
                    //         oConfig.taskgameid = 12;
                    //         renderTaskpop();
                    //     } else if (data[i].taskid == 15) {//江山美人
                    //         oConfig.taskgameid = 15;
                    //         renderTaskpop();
                    //     } else if (data[i].taskid == 17 && isAndroid) {//青云传
                    //         oConfig.taskgameid = 17;
                    //         renderTaskpop();
                    //     }
                    // }
                    break;
                    //完成未领取
                case 1:
                    $('#btn_use_' + data[i].taskid).hide();
                    $('#btn_suc_' + data[i].taskid).show();
                    $('#btn_getd_' + data[i].taskid).hide();
                    $('#btn_getd_' + data[i].taskid).hide();
                    if (data[i].taskid != 1 && data[i].taskid != 2) {
                        if (isAndroid) {
                            oConfig.issucgametask = false;
                        } else if (data[i].taskid != 7) {
                            oConfig.issucgametask = false;
                        }
                    }
                    break;
                    //已领取
                case 2:
                    $('#btn_use_' + data[i].taskid).hide();
                    $('#btn_suc_' + data[i].taskid).hide();
                    $('#btn_getd_' + data[i].taskid).show();
                    break;
            }
        }
        if (oConfig.issucgametask) {
            $dom.div_misgametask.before($dom.div_misothertask);
        }
//        if (showidobj[5] == true) {
//            $('#li_task_' + 5).show();
//        } else if (showidobj[3] == true) {
//            $('#li_task_' + 3).show();
//        } else if (showidobj[6] == true) {
//            $('#li_task_' + 6).show();
//        } else if (showidobj[4] == true) {
//            $('#li_task_' + 4).show();
//        }

        renderTaskSort();
    };

    var renderTaskSort = function() {
//        $dom.li_gametask.sort(function(a, b) {
//            //如果前一个任务的已完成按钮为展示状态，则将任务移到后方
////            console.log($(a).find('.btn_task_suc').css('display') != 'none', $(b).find('.btn_task_suc').css('display') != 'none')
//            if ($(a).find('.btn_task_suc').css('display') != 'none') {
//                if ($(b).find('.btn_task_suc').css('display') != 'none') {
//                    return 0;
//                }
//                return 1;
//            } else if ($(b).find('.btn_task_suc').css('display') != 'none') {
//                return -1;
//            } else {
//                return 0;
//            }
//        })
//        $dom.li_gametask.detach().appendTo($dom.ul_gametasklist);
        $dom.li_gametask.each(function() {
            //如果前一个任务的已完成按钮为展示状态，则将任务移到后方
            if ($(this).find('.btn_task_suc').css('display') != 'none') {
                $(this).remove().appendTo($dom.ul_gametasklist);
            }
        });

        $dom.li_othertask.sort(function(a, b) {
            if ($(a).find('.btn_task_suc').css('display') != 'none') {
                if ($(b).find('.btn_task_suc').css('display') != 'none') {
                    return 0;
                }
                return 1;
            } else if ($(b).find('.btn_task_suc').css('display') != 'none') {
                return -1;
            } else {
                return 0;
            }
        });
        $dom.li_othertask.detach().appendTo($dom.ul_othertasklist);

    };

    var renderGoldani = function(goldnum) {
        clearTimeout(oConfig.otimeout.goldani);
        $dom.div_getgoldani.hide();
        $dom.em_getgoldaninum.text('+' + goldnum);
        $dom.div_getgoldani.show();
        oConfig.otimeout.goldani = setTimeout(function() {
            $dom.div_getgoldani.hide();
        }, 1000);
    };

    var renderTaskpop = function() {
        //大天使ios链接不同
        if (oConfig.taskgameid == 7 && !isAndroid) {
            oConfig.downtaskurl = 'https://render.alipay.com/p/f/fd-j0yybzdc/index.html';
        } else {
            oConfig.downtaskurl = oConfig.downurlobj[oConfig.taskgameid];
        }
//        oConfig.downtaskurl = oConfig.downurlobj[oConfig.taskgameid];
        $dom.em_taskgold.text(oConfig.taskgoldobj[oConfig.taskgameid] + '金币');
        $dom.img_task.attr('src', oConfig.taskimgobj[oConfig.taskgameid]);
        $dom.p_tasksmsg.text(oConfig.tasksmsgobj[oConfig.taskgameid]);
        $dom.div_taskpop.show();
        reportxly(oConfig.taskappid[oConfig.taskgameid]);
    };

    var renderSignday = function(data) {
        var skey = 0, html = '', gold = '', getid = null, isget = false, isshowsign = false, issign = false, coin = 1, isgetid = null;
        $dom.span_everyday_t.text(data.sign_days);
        for (skey in data.status) {
            if (!data.status.hasOwnProperty(skey)) {
                continue;
            }
            switch (parseInt(data.status[skey])) {
                case 0:
                    isget = 0;
                    issign = 0;
                    if (isgetid === null) {
                        isgetid = skey;
                    }
                    break;
                case 1:
                    isget = 1;//可以领
                    getid = skey;
                    isshowsign = 1;
                    issign = 1;//签到过了
                    break;
                case 2:
                    isget = 0;
                    issign = 1;
                    break;
            }
            if (skey == 1 || skey == 2) {
                coin = 1;
                gold = oConfig.signgold[skey] + '金币';
            } else if (skey == 3 || skey == 4) {
                coin = 2;
                if (skey == 3) {
                    gold = '<span class="col-pink">' + oConfig.signgold[skey] + '金币</span>';
                } else {
                    gold = oConfig.signgold[skey] + '金币';
                }

            } else if (skey == 5 || skey == 6) {
                coin = 3;
                gold = oConfig.signgold[skey] + '金币';
            } else {
                coin = 4;
                gold = '<span class="col-pink">' + oConfig.signgold[skey] + '金币</span>';
            }
            html += '<li id="li_sign_' + skey + '" class="' + ((issign) ? 'finished' : '') + '" data-id="' + skey + '" data-isget=' + isget + ' data-issign=' + issign + '>' +
                    '<div class="pop-sign-coin">' +
                    '<p>' + ((isget)?'补签':'') + '第' + (skey) + '天' + ((skey == 7) ? '及以上' : '') + '</p>' +
                    '<i class="i-daily-coin i-daily-coin-' + coin + '"></i>' +
                    ((!isget && issign) ? '<i class="i-finish"></i><span class="signed">已签到</span>' : ' ') +
                    '</div>' +
                    '<h3>' + gold + '</h3>' +
                    '</li>';
        }
        $dom.ul_signlist.html(html);
        if (isshowsign) {
            $dom.btn_opensign.show();
            $dom.btn_sucopensign.hide();
        } else {
            $dom.btn_opensign.hide();
            $dom.btn_sucopensign.show();
        }
        if (getid !== null) {
            oConfig.choosesign = getid;
            var stext = $('#li_sign_' + getid).addClass('on').find('p').text();
            $('#li_sign_' + getid).addClass('on').find('p').text(stext.substr(2));
            $dom.a_getsignprize.attr('class', 'btn').html('10积分');
        } else {
            if (isgetid !== null) {
                oConfig.choosesign = isgetid;
            } else {
                oConfig.choosesign = 1;
            }
            $('#li_sign_' + oConfig.choosesign).addClass('on');
            $dom.a_getsignprize.attr('class', 'btn btn-disable').html('领取' + oConfig.signgold[oConfig.choosesign] + '金币');
        }
//        if (isshowsign && !oParam.hidesign && $dom.div_taskpop.css('display') == 'none') {
//            $dom.div_everyday_sign.show();
//        }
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
                            obj.fun(obj.sid);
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
                //积分兑换
                case 1:
                    if (oParam.chooseid) {
                        oConfig.chooseGold = oParam.chooseid;
                        exchangegold(false);
                    }
                    break;
                    //签到获得用户积分数据
                case 2:
                    if (oParam.chooseid) {
                        $dom.div_everyday_sign.show();
                        signDay(oParam.chooseid);
                    }
                    break;
            }
        }
        if (oParam.gogametask) {
            location.href = '#li_gotask';
        }
        if (oParam.hidesign) {
            $dom.div_everyday_sign.hide();
        }

//        $dom.body.on('touchmove', function(event) {
//            if (!$(event.target).hasClass('can_scroll')) {
//                event.preventDefault();
//            }
//        });
//        window.ontouchstart = function(e) {
//            e.preventDefault();
//        };

        $dom.btn_use_1.on('click', function() {
            doTask(1);
            report(1001);
            location.href = 'alipays://platformapi/startapp?startMultApp=YES&appId=20000042&publicBizType=life_app&followType=PUBLIC&actionType=gotoPublicDetail&direction=PPChat&isPreload=true8&publicDesc=meitaoa&isFollow=0&backPublicTab=1&publicType=U&publicId=2017091508746406&forceFollow=true';
        });

        $dom.btn_use_2.on('click', function() {
            ap.share({
                title: '蚂蚁会员积分乐',
                content: '无趣的人都睡了，有趣的人嗨不停！全新积分玩法，赚金币兑奖品。',
                image: 'https://game.mengbaofun.com/img/gamecenter/gamecentericon.png',
                url: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_base&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Fguess',
                showToolBar: true,
            }, function(result) {
                if (result.shareResult) {
                    report(1002);
                    doTask(2);
                }
            });
        });

        //百战斗斗堂
        $dom.btn_use_3.on('click', function() {
            oConfig.taskgameid = 3;
            renderTaskpop();
        });

        //德州扑克
        $dom.btn_use_4.on('click', function() {
            oConfig.taskgameid = 4;
            renderTaskpop();
        });

        //猪来了
        $dom.btn_use_5.on('click', function() {
            oConfig.taskgameid = 5;
            renderTaskpop();
        });

        //斗地主
        $dom.btn_use_6.on('click', function() {
            oConfig.taskgameid = 6;
            renderTaskpop();
        });

        //大天使
        $dom.btn_use_7.on('click', function() {
            oConfig.taskgameid = 7;
            renderTaskpop();
        });

        //微博任务
        $dom.btn_use_8.on('click', function() {
            report(1008);
            doTask(8);
            oConfig.taskgameid = 8;
            $dom.div_wbpop.show();
        });

        //微博任务
        $dom.btn_suc_8.on('click', function() {
            oConfig.taskgameid = 8;
            $dom.div_wbpop.show();
        });

        //梦幻花园
        $dom.btn_use_9.on('click', function() {
            oConfig.taskgameid = 9;
            renderTaskpop();
        });

        //杨过与小龙女
        $dom.btn_use_10.on('click', function() {
            oConfig.taskgameid = 10;
            renderTaskpop();
        });

        //仙灵物语
        $dom.btn_use_12.on('click', function() {
            oConfig.taskgameid = 12;
            renderTaskpop();
        });

        //真神之路
        $dom.btn_use_13.on('click', function() {
            oConfig.taskgameid = 13;
            renderTaskpop();
        });

        //正统三国
        $dom.btn_use_14.on('click', function() {
            oConfig.taskgameid = 14;
            renderTaskpop();
        });

        //江山美人
        $dom.btn_use_15.on('click', function() {
            oConfig.taskgameid = 15;
            renderTaskpop();
        });

        //龙腾世纪
        $dom.btn_use_16.on('click', function() {
            oConfig.taskgameid = 16;
            renderTaskpop();
        });

        //青云传
        $dom.btn_use_17.on('click', function() {
            oConfig.taskgameid = 17;
            renderTaskpop();
        });

        //桃花源记
        $dom.btn_use_18.on('click', function() {
            oConfig.taskgameid = 18;
            renderTaskpop();
        });

        //葫芦娃
        $dom.btn_use_19.on('click', function() {
            oConfig.taskgameid = 19;
            renderTaskpop();
        });

        $dom.btn_getd_1.on('click', function() {
            report(1001);
            location.href = 'alipays://platformapi/startapp?startMultApp=YES&appId=20000042&publicBizType=life_app&followType=PUBLIC&actionType=gotoPublicDetail&direction=PPChat&isPreload=true8&publicDesc=meitaoa&isFollow=0&backPublicTab=1&publicType=U&publicId=2017091508746406&forceFollow=true';
        });

        $dom.btn_getd_2.on('click', function() {
            ap.share({
                title: '蚂蚁会员小游戏',
                content: '无趣的人都睡了，有趣的人嗨不停！全新积分玩法，赚金币兑奖品。',
                image: 'https://game.mengbaofun.com/img/gamecenter/gamecentericon.png',
                url: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_base&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Fguess',
                showToolBar: true,
            }, function(result) {
                report(1002);
            });
        });

        $dom.btn_getd_3.on('click', function() {
            report(1003);
            location.href = oConfig.downurlobj[3];
        });

        $dom.btn_getd_4.on('click', function() {
            report(1004);
            location.href = oConfig.downurlobj[4];
        });

        $dom.btn_getd_5.on('click', function() {
            report(1005);
            location.href = oConfig.downurlobj[5];
        });

        $dom.btn_getd_6.on('click', function() {
            report(1006);
            location.href = oConfig.downurlobj[6];
        });

        $dom.btn_getd_7.on('click', function() {
            report(1007);
            if (isAndroid) {
                location.href = oConfig.downurlobj[7];
            } else {
                location.href = 'https://render.alipay.com/p/f/fd-j0yybzdc/index.html';
            }
        });

        $dom.btn_getd_9.on('click', function() {
            report(1009);
            location.href = oConfig.downurlobj[9];
        });

        $dom.btn_getd_10.on('click', function() {
            report(1010);
            location.href = oConfig.downurlobj[10];
        });

        $dom.btn_getd_12.on('click', function() {
            report(1012);
            location.href = oConfig.downurlobj[12];
        });

        $dom.btn_getd_13.on('click', function() {
            report(1013);
            location.href = oConfig.downurlobj[13];
        });

        $dom.btn_getd_14.on('click', function() {
            report(1014);
            location.href = oConfig.downurlobj[14];
        });

        $dom.btn_getd_15.on('click', function() {
            report(1015);
            location.href = oConfig.downurlobj[15];
        });

        $dom.btn_getd_16.on('click', function() {
            report(1016);
            location.href = oConfig.downurlobj[16];
        });

        $dom.btn_getd_17.on('click', function() {
            report(1017);
            location.href = oConfig.downurlobj[17];
        });

        $dom.btn_getd_18.on('click', function() {
            report(1018);
            location.href = oConfig.downurlobj[18];
        });

        $dom.btn_getd_19.on('click', function() {
            report(1019);
            location.href = oConfig.downurlobj[19];
        });

        $dom.btn_exgold.on('click', function() {
            $('#div_exgold').show();
        });

        $('#c_exgold').on('click', function() {
            $('#div_exgold').hide();
        });

        $('#s_exgold').on('click', function() {
            oConfig.chooseGold = 2;
            exchangegold(false);
            $('#div_exgold').hide();
        });

        $dom.btn_openrank.on('click', function() {
            location.href = '/h5/rank';
        });

        $dom.btn_openlb.on('click', function() {
            location.href = '/h5/guess?showlb=true';
        });

        $dom.btn_sucopenlb.on('click', function() {
            location.href = '/h5/guess?showlb=true';
        });

        $dom.a_getwbgold.on('click', function() {
            if ($('#input_wbcode').val() == 8990) {
                getTaskAward(8);
            } else {
                $('#input_wbcode').val('邀请码不正确');
            }
        });

        $dom.document.on('click', '.btn_task_getaward', function() {
            var taskid = $(this).attr('data-id');
            getTaskAward(taskid);
        });

        $dom.a_closepoperr.on('click', function() {
            $dom.div_poperror.hide();
        });

        $dom.a_closetaskpop.on('click', function() {
            $dom.div_taskpop.hide();
        });

        $dom.a_closewbpop.on('click', function() {
            $dom.div_wbpop.hide();
        });

        $dom.btn_opensign.on('click', function() {
            $dom.div_everyday_sign.show();
        });

        $dom.btn_sucopensign.on('click', function() {
            $dom.div_everyday_sign.show();
        });

        $dom.a_closepopnoscore.on('click', function() {
            $dom.div_popnoscore.hide();
        });

        $dom.a_closesignpop.on('click', function() {
            $dom.div_everyday_sign.hide();
        });

        $dom.a_downtaskurl.on('click', function() {
            doTask(oConfig.taskgameid);
            report(1000 + oConfig.taskgameid);
            location.href = oConfig.downtaskurl;
        });

        $dom.a_gettaskgold.on('click', function() {
            if (!$(this).hasClass('btn-disable')) {
                getTaskAward(oConfig.taskgameid);
            }
        });

        $dom.a_getsignprize.on('click', function() {
            if (!$(this).hasClass('btn-disable')) {
                signDay(oConfig.choosesign);
            }
        });

        $dom.ul_signlist.on('click', 'li', function() {
            var _this = $(this);
            var text = '';
            $dom.ul_signlist.find('li').removeClass('on');
            _this.addClass('on');
            oConfig.choosesign = _this.attr('data-id');
            if (_this.attr('data-isget') == 0 && _this.attr('data-issign') == 1) {
                text = '已领取';
                $dom.a_getsignprize.attr('class', 'btn btn-disable').html(text);
            } else {
                if (_this.hasClass('finished')) {
                    text = '10积分';
                    $dom.a_getsignprize.attr('class', 'btn').html(text);
                } else {
                    text = '领取' + oConfig.signgold[_this.attr('data-id')] + '金币';
                    $dom.a_getsignprize.attr('class', 'btn btn-disable').html(text);
                }
            }
        });

//        $('*').addClass('can_scroll');
    })();

}
)(window, document, $);