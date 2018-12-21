/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

(function(window, document, $, undefined) {
    'use strict';
    var oInterface = {
        // ws: 'wss://game.mengbaofun.com:443/seesaw',
        ws: 'ws://47.74.235.133/paopao',
//        ws: 'ws://ws.linchain.com:8042/paopao',
    };

    var oParam = urlArgs();
    var $dom = {
        html: $('html'),
        body: $('body'),
        div_wp: $('#div_wp'),
        div_poperrnet: $('#div_poperrnet'),
        div_poperr: $('#div_poperr'),
        div_beats: $('#div_beats'),
        div_popgocai: $('#div_popgocai'),
        div_poperror: $('#div_poperror'),
        div_popnogold: $('#div_popnogold'),
        div_poplogout: $('#div_poplogout'),
        div_poprule: $('#div_poprule'),
        div_monsters: $('.div_monsters'),
        div_loading: $('#div_loading'),
        p_errorcons: $('#p_errorcons'),
        div_monsters_1: $('#div_monsters_1'),
        div_monsters_2: $('#div_monsters_2'),
        div_monsters_3: $('#div_monsters_3'),
        div_monsters_li_1: $('#div_monsters_1').find('li'),
        div_monsters_li_2: $('#div_monsters_2').find('li'),
        div_monsters_li_3: $('#div_monsters_3').find('li'),
        ul_monsters_1: $('#ul_monsters_1'),
        ul_monsters_2: $('#ul_monsters_2'),
        ul_monsters_3: $('#ul_monsters_3'),
        ul_monsterkill_list: $('#ul_monsterkill_list'),
        i_iCoin: $('#i_iCoin'),
        i_iCannon: $('#i_iCannon'),
        a_pominus: $('#a_pominus'),
        a_poadd: $('#a_poadd'),
        a_closepopgocai: $('#a_closepopgocai'),
        a_closepopnogold: $('.a_closepopnogold'),
        a_closepoperr: $('.a_closepoperr'),
        a_closepoperror: $('#a_closepoperror'),
        a_closepoplogout: $('.a_closepoplogout'),
        a_closepoprule: $('#a_closepoprule'),
        a_recharge: $('#a_recharge'),
        a_openrulepop: $('#a_openrulepop'),
        a_gocai: $('.a_gocai'),
        span_gold: $('#span_gold'),
        span_loadingline: $('#span_loadingline'),
        span_loading: $('#span_loading'),
    };

    var ws;
    var oConfig = {
        coinX: $dom.i_iCoin.offset().left,
        coinY: $dom.i_iCoin.offset().top,
        viewW: $dom.html.offset().width,
        viewH: $dom.html.offset().height,
        speed: 0.05,
        deg: 0,
        power: 1,
        gold: 0,
        isClick: true,
        isBroadcast: false, //是否公告展示中
        logtime: 0,
        broadcast: 0, //公告当前冷却时间
        broadcasttime: 10, //公告展示冷却时间
        conkill: '0|1', //连击击杀数量
        conbroadcast: '0|1', //公告连续展示数量
        powerlist: {
            1: 10,
            2: 100,
            3: 1000,
            4: 0,
        },
        powerClasslist: {
            1: 'i-cannon-10',
            2: 'i-cannon-100',
            3: 'i-cannon-1000',
            4: 'i-jifen-10',
        },
        cacheMonster: {
            1: false,
            2: false,
            3: false,
        },
        monster: {
            1: [],
            2: [],
            3: [],
        },
        otimeout: {
            broadcast: null,
            showbeats: null,
            loading: null,
        },
        checkanturl: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=ant_member_info&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fguess%2Fgetscore',
    };
    var u = navigator.userAgent;
    var ver = u.match(/AlipayClient\/(.*)? Language\//);
    if ('addEventListener' in document) {
        document.addEventListener('DOMContentLoaded', function() {
            FastClick.attach(document.body);
        }, false);
    }

    //生成钱币
    var bonus = function(obj) {
        var i = 0;
        var coinBox = $('<div class="coinbox"></div>');

        $dom.div_wp.append(coinBox);
        obj.goldReturn = 7;
        for (; i < obj.goldReturn; i++) {
            var i_coin = $('<i class="i-coin"></i>');
            i_coin.css({
                'left': obj.pageX + 'px',
                "top": obj.pageY + 'px'
            });
            coinBox.append(i_coin);
            i_coin = null;
        }

        setTimeout(function() {
            if (obj.isDie) {
                var target = $('#' + obj.mid);
                var tid = target.attr('data-tid');
                target.css({
                    'visibility': "hidden"
                });
                target = null;
                $('#span_monsetern_' + tid).text(parseInt($('#span_monsetern_' + tid).text()) + 1);
                renderConkill(tid);
            }
            coinMove(coinBox);
            coinBox = null;
        }, 200);
    };

    //金币移动动画
    var coinMove = function(coinBox) {
        var coins = coinBox.find('.i-coin');
        var coinslen = coins.length;
        var i = 0;
        for (; i < coinslen; i++) {
            coins.eq(i).css({
                "left": oConfig.coinX + 'px',
                "top": oConfig.coinY + 40 + 'px',
                "margin": "0px"
            });
        }
        coins = null;

        setTimeout(function() {
            coinBox.remove();
            coinBox = null;
        }, 400);
    };

    //展示横幅动画
    var showbeats = function(msg, type) {
        if (type) {
            oConfig.isBroadcast = true;
        }
        clearTimeout(oConfig.otimeout.showbeats);
        $dom.div_beats.hide().html(msg).show();
        oConfig.otimeout.showbeats = setTimeout(function() {
            if (type) {
                oConfig.isBroadcast = false;
            }
            $dom.div_beats.hide();
        }, 3000);
    };

    //开火动画
    var fireAni = function(obj) {
        oConfig.deg = Math.atan((obj.pageX - oConfig.viewW / 2) / (oConfig.viewH - obj.pageY - 35)) * 180 / Math.PI;
        var boom;
        var bullet = $('<div class="bullet" style="display: none; -webkit-transform: rotate(0deg);"></div>');
        if (obj.isBoom) {
            boom = $('<div class="boom" style="left: 50%; top: 40%; display: none;"></div>');
            boom.html('<div class="boom-num" style="display:;">暴击<i class="i-coin"></i><em>+' + obj.goldReturn + '</em></div>');
        } else {
            boom = $('<div id="boomSml" class="boom-sml" style="left:60%; top:60%; display: none;"></div>');
            boom.html('<div class="boom-num" style="display:;"><i class="i-coin"></i><em>+' + obj.goldReturn + '</em></div>');
        }
        $dom.div_wp.append(boom).append(bullet);
        $dom.i_iCannon.addClass('i-cannon-ani');

        setTimeout(function() {
            bullet.show();
            boom.show();
            $dom.i_iCannon.css({
                '-webkit-transform': "rotate(" + oConfig.deg + "deg)"
            });
            bullet.css({
                "-webkit-transform": "rotate(" + oConfig.deg + "deg)"
            });
            boom.css({
                "left": obj.pageX + "px",
                "top": obj.pageY + "px"
            });

            setTimeout(function() {
                $dom.i_iCannon.removeClass('i-cannon-ani');
                boom.remove();
                bullet.remove();
                boom = null;
                bullet = null;
            }, 400);
        }, 100);
    };

    var renderAmoster = function(data, line) {
        var monster,
                i = 0,
                width = 0,
                len = data.length,
                moliLen = $('#ul_monsters_' + line).find('li').length;
        if (len > 0) {
            for (; i < len; i++) {
                monster = '<li><i class="i-monster-' + data[i].type + '" id="' + data[i].id + '" data-tid=' + data[i].type + '></i></li>';
                if (moliLen === 12) {
                    if (line == 2) {
                        width += $('#ul_monsters_' + line).find('li').eq(0).offset().width;
                        $('#ul_monsters_' + line).find('li').eq(0).remove();
                    } else {
                        width += $('#ul_monsters_' + line).find('li').eq(-1).offset().width;
                        $('#ul_monsters_' + line).find('li').eq(-1).remove();
                    }
                }
                if (line == 2) {
                    $('#ul_monsters_' + line).append(monster);
                } else {
                    $('#ul_monsters_' + line).prepend(monster);
                }

            }
        }
        return {
            id: line,
            w: width,
        };
    };

    //怪物移动
    var monsterMove = function(id) {
        if (oConfig.cacheMonster[id]) {
            var wObj = renderAmoster(oConfig.cacheMonster[id], id);
            oConfig.cacheMonster[id] = false;
            renderCallback(wObj.id, wObj.w);
        }
        if (ws.readyState === 1) {
            createMonster(id);
        }
    };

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

    //渲染当天击杀怪物列表
    var renderKillmonster = function(data) {
        var i = 0,
                html = '',
                len = data.length;
        for (var key in data) {
            if (!data.hasOwnProperty(key)) {
                continue;
            }
            html += '<li class="flex-u">' +
                    '<div class="iconbox">' +
                    '<img src="/img/paopaotang/monster' + key + '.png?v=6" alt="" />' +
                    '<span class="icon-num" id="span_monsetern_' + key + '">' + data[key] + '</span>' +
                    '</div>' +
                    '</li>';
        }
        $dom.ul_monsterkill_list.html(html);
    };

    /*
     * 获得需要设置的偏移位置
     * 获得当前怪物的宽度总和
     * 将怪物设置到该偏移位置
     * 向右移动怪物宽度总和
     */
    var renderCallback = function(id, width) {
        var i = 0;
        var allwidth = 0;
        var dlen = $("#ul_monsters_" + id).find('li').length;
        var setleft;   //需要设置的偏移位置

        //获取当前怪物的宽度总和
        for (; i < dlen; i++) {
            allwidth += $("#ul_monsters_" + id).find('li').eq(i).offset().width;
        }

        if (id === 2) {
            setleft = parseInt($("#ul_monsters_" + id).css("-webkit-transform").match(/X\((.*?)px\)/)[1]) + parseInt(width);
            allwidth = -allwidth;
        } else {
            setleft = parseInt($("#ul_monsters_" + id).css("-webkit-transform").match(/X\((.*?)px\)/)[1]) - parseInt(width);
        }

        $("#ul_monsters_" + id).css({"-webkit-transform": 'translateX(' + setleft + 'px)'}).animate({
            '-webkit-transform': 'translateX(' + allwidth + 'px)'
        }, Math.abs(parseInt(allwidth - setleft)) / oConfig.speed, 'linear', function() {
            monsterMove(id);
        });
    };

    //推送创建怪物
    var createMonster = function(id) {
        var body = new defaultBody();
        body.line = id;
        ws.send(JSON.stringify({
            "op": 10001,
            "body": body,
        }));
    };

    /*
     * 连续击杀逻辑
     * param mtid 击杀怪物类型id
     * 如果上一个击杀怪物类型等于当前击杀怪物类型id 则+1
     * 如果不等于则重置
     * 判断连续击杀数是大于4，并且公告不在展示状态
     * 如true 则判断是否可以展示公告
     * 如true 则展示
     */
    var renderConkill = function(mtid) {
        var data = oConfig.conkill.split('|');
        if (data[0] == mtid) {
            data[1] = parseInt(data[1]) + 1;
            oConfig.conkill = data[0] + '|' + data[1];
        } else {
            data[1] = 1;
            oConfig.conkill = mtid + '|' + data[1];
        }

        if (data[1] > 4 && !oConfig.isBroadcast) {
//            if (isrenderBroadcast(4)) {
            showbeats('连击<img src="/img/paopaotang/monster' + mtid + '.png?v=6" alt="" />x<span>' + data[1] + '</span> 再接再厉！', true);
//            }
        }
    };

    /*
     * 判断是否可以展示公告,如果同一类别的公告展示2次以上则不再展示
     */
    var isrenderBroadcast = function(tid) {
        var data = oConfig.conbroadcast.split('|');
        if (data[0] == tid) {
            if (data[1] < 3) {
                data[1] = parseInt(data[1]) + 1;
                oConfig.conbroadcast = tid + '|' + data[1];
                return true;
            } else {
                return false;
            }
        } else {
            data[1] = 1;
            oConfig.conbroadcast = tid + '|' + data[1];
            return true;
        }
    };

    var userid = Number(getCookie("userid")),
            sessionid = getCookie("sessionid");

//    var userid = 2088902319381244, 
//            sessionid = 'dda480bdf41b0ea1924c9cde943c4d87';

//    var userid = oParam['userid'],
//            sessionid = oParam['sessionid'];

    //默认ws body
    var defaultBody = function() {
        return {
            "userid": userid,
            "sessionid": sessionid
        };
    };

    (function() {
        var loadingwidth = 0;
        oConfig.otimeout.loadingwidth = setInterval(function() {
            loadingwidth += 1;
            if (loadingwidth >= 99) {
                clearInterval(oConfig.otimeout.loadingwidth);
            }
            $dom.span_loadingline.css({'width': loadingwidth + '%'});
            $dom.span_loading.text(loadingwidth + '%');
        }, 10);
    })();

    var createSocket = function() {
        var heartbeatInterval,
                tick = 0,
                i = 0,
                count = 5,
                t;

        var init = function() {
            t = setInterval(function() {
                if (i++ > count && 0 === ws.readyState) {
                    clearInterval(t);
                    $dom.div_poperrnet.show();
                }
            }, 1000);
            ws = new WebSocket(oInterface.ws);
            ws.onopen = function() {
                sendAuth();
                getreward();
            };
            ws.onmessage = function(evt) {
                var obj, mObj = {
                    1: {
                        w: 0,
                        id: 1
                    },
                    2: {
                        w: 0,
                        id: 2
                    },
                    3: {
                        w: 0,
                        id: 3
                    },
                };
                var receives = JSON.parse(evt.data);
                if (receives.body.iRet === 1002) {
                    $('#div_popsafe').show();
                }
                switch (receives.op) {
                    //登陆
                    case 1000:
                        $dom.div_loading.hide();
//                        heartbeatInterval = setInterval(heartBeat, 5000);
                        //创建怪物
                        createMonster(1);
                        createMonster(1);
                        createMonster(2);
                        createMonster(3);
                        createMonster(2);
                        createMonster(3);
                        setTimeout(function() {
                            createMonster(1);
                            createMonster(2);
                            createMonster(3);
                        }, 1000);
                        renderKillmonster(receives.body.data.killed);
                        oConfig.gold = receives.body.data.total_gold;
                        $dom.span_gold.text(receives.body.data.total_gold);
                        break;
                        //生成怪物
                    case 10001:
                        //如果怪物数量足够。则将怪物加入缓存中
                        if (oConfig.monster[receives.body.line].length < 12) {
                            oConfig.monster[receives.body.line] = oConfig.monster[receives.body.line].concat(receives.body.data);
                            obj = renderAmoster(receives.body.data, receives.body.line);
                            //如果怪物数量达到12个则渲染
                            if (oConfig.monster[receives.body.line].length > 6) {
                                renderCallback(mObj[obj.id].id, mObj[obj.id].w);
                            } else {
                                mObj[obj.id].w += obj.w;
                                mObj[obj.id].id = obj.id;
                            }
                        } else {
                            oConfig.cacheMonster[receives.body.line] = receives.body.data;
                        }

                        break;
                        //击打怪物
                    case 10002:
                        if (receives.body.iRet === 0) {
                            oConfig.gold = receives.body.data.total_gold;
                            $dom.span_gold.text(receives.body.data.total_gold);
                            var mid = receives.body.mid;
                            var pageX = receives.body.pageX;
                            var pageY = receives.body.pageY;
                            var isBoom = receives.body.data.CrticalStrike;  //暴击
                            var isDie = receives.body.data.MonistorKilled; //怪物死亡
                            var goldReturn = receives.body.data.goldReturn; //返回金币数量
                            var bigPrize = receives.body.data.attack_big_prize_msg; //大奖
                            //如果是大奖则展示暴击效果
                            if (bigPrize) {
                                isBoom = true;
                                showbeats(bigPrize, false);
                            }
                            bonus({
                                pageX: pageX,
                                pageY: pageY,
                                mid: mid,
                                isDie: isDie,
                                goldReturn: goldReturn,
                            });
                            fireAni({
                                pageX: pageX,
                                pageY: pageY,
                                isBoom: isBoom,
                                goldReturn: goldReturn,
                            });

                        } else if (receives.body.iRet === 1004) {
                            //怪物已死亡
                            $('#' + receives.body.mid).css({
                                'visibility': "hidden"
                            });
                        } else if (receives.body.iRet === -2002) {
                            //需要积分授权
                            if (ver && compare(ver[1], '10.0.15.0')) {
                                getAuth({
                                    mid: receives.body.mid,
                                    x: receives.body.pageX,
                                    y: receives.body.pageY
                                });
                            } else {
                                window.location = oConfig.checkanturl + encodeURIComponent('?choosetype=7&root=/h5/paopaotang');
                            }
                        } else if (receives.body.iRet === 1008) {
                            //不足10积分
                            $dom.p_errorcons.text('您的积分余额不足');
                            $dom.div_poperr.show();
                        } else if (receives.body.iRet === 1007) {
                            //每天只能10次积分秒杀限制
                            $dom.p_errorcons.text('每天只有10次机会，明天再来哦~');
                            $dom.div_poperr.show();
                        }
                        break;
                        //公告
                    case 10003:
                        //满足存在公告 并且 当前没有公告 并且 当前不在公告状态才展示公告
                        if (receives.body.broadcast_msg && oConfig.broadcast === 0 && !oConfig.isBroadcast || (receives.body.broadcast_type == 1)) {
//                            if (isrenderBroadcast(receives.body.broadcast_type)) {
                            oConfig.broadcast = oConfig.broadcasttime;
                            clearInterval(oConfig.otimeout.broadcast);
                            oConfig.otimeout.broadcast = setInterval(function() {
                                oConfig.broadcast -= 1;
                                if (oConfig.broadcast === 0) {
                                    clearInterval(oConfig.otimeout.broadcast);
                                }
                            }, 1000);
                            showbeats(receives.body.broadcast_msg, true);
//                            }
                        }
                        break;
                    case 10004:
                        if (receives.body.iRet === 0) {
                            if (receives.body.data.prize_users.length > 0) {
                                var nicknamemap = '';
                                $('#d_rwtopname').text(receives.body.data.prize_users[0].nickname);
                                $('#d_rwtopgold').text('获得最高奖' + receives.body.data.prize_users[0].total_win_gold + '金币');
                                for (var i = 1, len = receives.body.data.prize_users.length; i < 3; i++) {
                                    nicknamemap += '<span>' + receives.body.data.prize_users[i].nickname + '</span>、';
                                }
                                $('#d_rwtopmap').html(nicknamemap.substr(0, nicknamemap.length - 1) + '等' + receives.body.data.total_user + '人击杀皇帝共得<em>' + receives.body.data.total_gold + '金币</em>');
                                $('#div_rewardpop').show();
                            }
                        }
                        break;
                }

            };
            ws.onclose = function() {
                if (heartbeatInterval)
                    clearInterval(heartbeatInterval);
                if (tick++ < 10) {
                    reConnect();
                } else {
                    $dom.div_poperrnet.show();
                }
            };
        };
        var sendAuth = function() {
            ws.send(JSON.stringify({
                'body': new defaultBody(),
                'op': 1000,
            }));
        };

        var getreward = function() {
            ws.send(JSON.stringify({
                'body': new defaultBody(),
                'op': 10004,
            }));
        };

        var heartBeat = function() {
            ws.send(JSON.stringify({
                'body': new defaultBody(),
                'op': 8,
            }));
        };

        var reConnect = function() {
            setTimeout(init, 1000);
        };

        init();
    };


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
                            var body = new defaultBody();
                            body.mid = obj.mid;
                            body.tid = oConfig.power;
                            body.pageX = obj.x;
                            body.pageY = obj.y;
                            ws.send(JSON.stringify({
                                'body': body,
                                'op': 10002,
                            }));
                        } else {
                            //不足10积分
                            $dom.p_errorcons.text('授权失败');
                            $dom.div_poperr.show();
                        }
                    },
                    error: function(err) {
                    }
                });
            }
        });
    }

    (function() {
        // init
        if ("WebSocket" in window) {
            createSocket();
        } else {
            alert("您的系统版本太低，请升级版本！");
        }

        $dom.body.on('touchmove', function(event) {
            if (!$(event.target).hasClass('can_scroll')) {
                event.preventDefault();
            }
        });

        $dom.a_pominus.on('click', function() {
            if (oConfig.power > 1) {
                oConfig.power -= 1;
            } else {
                oConfig.power = 3;
            }
            $dom.i_iCannon.attr('class', 'i-cannon ' + oConfig.powerClasslist[oConfig.power]);
        });

        $dom.a_poadd.on('click', function() {
            if (oConfig.power < 3) {
                oConfig.power += 1;
            } else {
                oConfig.power = 1;
            }
            $dom.i_iCannon.attr('class', 'i-cannon ' + oConfig.powerClasslist[oConfig.power]);
        });

        $dom.a_closepopgocai.on('click', function() {
            $dom.div_popgocai.hide();
        });

        $dom.a_closepopnogold.on('click', function() {
            $dom.div_popnogold.hide();
        });

        $dom.a_closepoperror.on('click', function() {
            $dom.div_poperror.hide();
        });

        $dom.a_closepoperr.on('click', function() {
            $dom.div_poperr.hide();
        });

        $dom.a_openrulepop.on('click', function() {
            $dom.div_poprule.show();
        });

        $dom.a_closepoprule.on('click', function() {
            $dom.div_poprule.hide();
        });

        $dom.a_closepoplogout.on('click', function() {
            location.reload();
        });

        ap.onAppPause(function() {
            oConfig.logtime = Date.now();
        });
        ap.onAppResume(function() {
            oConfig.logtime = Date.now() - oConfig.logtime;
            if (oConfig.logtime > 10000) {
                $dom.div_poplogout.show();
            }
        });

        $dom.a_recharge.on('click', function() {
            location.href = '/h5/getgold';
//            $dom.div_popgocai.show();
        });

        $dom.a_gocai.on('click', function() {
            location.href = '/h5/getgold';
        });

        $('.a_cpopreward').on('click', function() {
            $('#div_rewardpop').hide();
        });

        for (var i = 0, len = $dom.div_monsters.length; i < len; i++) {
            $dom.div_monsters.eq(i).on('touchstart', 'i', function(ev) {
                if (oConfig.gold >= oConfig.powerlist[oConfig.power]) {
                    if (ev.target.style.visibility !== 'hidden') {
                        var e = ev.changedTouches[0];
                        var mid = $(ev.target).attr('id');
                        var body = new defaultBody();
                        body.mid = mid;
                        body.tid = oConfig.power;
                        body.pageX = e.pageX;
                        body.pageY = e.pageY;
                        ws.send(JSON.stringify({
                            'body': body,
                            'op': 10002,
                        }));
                    }
                } else {
                    $dom.div_popnogold.show();
                }
            });
        }

    })();

}
)(window, document, $);