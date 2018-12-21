/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

(function(window, document, $, undefined) {
    'use strict';
    var oInterface = {
        getgoldrank: '/game/getgoldrank',
        getfgoldrank: '/game/getfgoldrank',
        goldranklike: '/game/goldranklike',
        stRank: '/game/st-rank',
        stRroadcast: '/game/st-broadcast',
    };

    var oParam = urlArgs();
    var $dom = {
        html: $('html'),
        document: $(document),
        body: $('body'),
        div_rankpop: $('#div_rankpop'),
        div_getgoldani: $('#div_getgoldani'),
        div_poperror: $('#div_poperror'),
        ul_ranklist: $('#ul_ranklist'),
        aside_rank: $('#aside_rank'),
        section_rank: $('#section_rank'),
        li_ranktab: $('.li_ranktab'),
        p_errortitles: $('#p_errortitles'),
        p_errorcons: $('#p_errorcons'),
        p_toprank: $('#p_toprank'),
        a_closepoperr: $('.a_closepoperr'),
        em_getgoldaninum: $('#em_getgoldaninum'),
    };

    var sMuid = parseInt(getCookie('userid'));
    var sMsid = getCookie('sessionid');

    var oConfig = {
        chooserankid: 10000,
        gold: 0,
        type: 2, //根据服务器时间展示排行榜榜
        showzantip: false,
        cacherank: {},
        otimeout: {
            goldani: null,
            refreshpage: null,
        },
        checkfriendurl: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=social_friends&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fguess%2Fgetqueryfriendold',
    };
    var u = navigator.userAgent;
    var ver = u.match(/AlipayClient\/(.*)? Language\//);

    if ('addEventListener' in document) {
        document.addEventListener('DOMContentLoaded', function() {
            FastClick.attach(document.body);
        }, false);
    }

    if (getCookie('showzantip') < 3 && !getCookie('todayshowzan')) {
        oConfig.showzantip = true;
    }


    var getRanklist = function(type) {
        var data = {};
        var url = oInterface.stRank;
        data.type = type;
        $.ajax({
            url: url,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    oConfig.cacherank[oConfig.chooserankid] = res.data;
                    if (oConfig.otimeout.refreshpage === null) {
                        oConfig.otimeout.refreshpage = setTimeout(function() {
                            window.location.reload();
                        }, res.data.refresh_time * 1000);
                    }
                    renderToprank(res.data.top3_nicks, res.data.award_time, res.data.bonus_pool);
                    if( res.data.rank.length === 0 && (oConfig.type != 1) ){
                        getRanklist(1);
                    } else {
                        renderRank(res.data, res.data.bonus_pool / 100);
                        oConfig.type = res.data.type;
                    }
                } else {
                    if (res.iRet == -105) {
                        window.location.reload();
                    } else if (res.iRet == -2003) {
                        if (compare(ver[1], '10.0.15.0')) {
                            getAuth({
                                fun: getRanklist,
                                obj: {
                                    type: type
                                },
                            });
                        } else {
                            window.location = oConfig.checkfriendurl;
                        }
                    } else {
                        errorPops('温馨提示', res.sMsg);
                    }
                }
            },
            error: function(err) {
                errorPops('温馨提示', '网络不稳定，请重试');
            }
        });
//        }
    };
    getRanklist(oConfig.type);

    var renderToprank = function(data, awardtime, bonus_pool) {
        var len = data.length, html = '';
        if (len) {
            for (var i = 0; i < len; i++) {
                if (i == (len - 1)) {
                    html += data[i] + ' ';
                } else {
                    html += data[i] + '、 ';
                }

            }
            $dom.p_toprank.addClass('anounce-rank-ani').html('恭喜 <span>' + html + '</span>等100人获得<em>' + parseInt(bonus_pool / 100 * 106) + '万金币！</em>');
        } else {
            $dom.p_toprank.removeClass('anounce-rank-ani').html('<a href="/h5/seesaw-top">下次开奖' + awardtime + '点，榜上玩家分' + bonus_pool + '万金币，直接入账！<em>速来挑战></em></a>');
        }
    };

    var goldRanklike = function(uid) {
        var data = {};
        data.rank_user_id = uid;
        //如果是好友点赞
        if (oConfig.chooserankid == 100) {
            data.type = 1;
        } else {
            data.type = 0;
        }
        $.ajax({
            url: oInterface.goldranklike,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    var zancount = parseInt($('.rank_' + uid).addClass('rank-zan-on rank-zan-ani').eq(0).find('span').text());
                    $('.rank_' + uid).addClass('rank-zan-on').find('span').text(zancount + 1);
                    renderGoldani(res.data.gold);
                } else {
                    if (res.iRet == -105) {
                        window.location.reload();
                    } else {
                        errorPops('温馨提示', res.sMsg);
                    }
                }
            },
            error: function(err) {
                errorPops('温馨提示', '网络不稳定，请重试');
            }
        });
    };

    var renderRank = function(data, avg_bonus_pool) {
        var i = 0, len = data.rank.length, content = '', contentmy = '', html = '';
        for (; i < len; i++) {
            if (data.type === 0) {
                content = '<div class="div_rankzan rank-zan ' + ((data.rank[i].liked) ? 'rank-zan-on' : ' ') + ' rank_' + data.rank[i].user_id + '"  data-uid=' + data.rank[i].user_id + '>' +
                        '<i class="i-zan"></i>' +
                        '<span>' + data.rank[i].like + '</span>' +
                        ((i == 0 && oConfig.showzantip) ? '<div class="zan-bubble" id="div_showzantip"><p>给榜上英雄点赞<br/>双方各得1金币</p></div>' : '') +
                        '</div>';
            } else {
                content = '<div class="rank-zan-coin rank-zan" >' +
                        '<i class="i-coin"></i>' +
                        '<span>' + getRankGetGolds(i + 1, avg_bonus_pool) + '</span>' +
                        '</div>';
            }
            html += '<li>' +
                    '<div class="rank-num"><span class="i-rank-num">' + (i + 1) + '</span></div>' +
                    '<div class="rank-pic">' +
                    '<span class="rank-picbox">' +
                    '<img src="' + (data.rank[i].avatar ? data.rank[i].avatar : '/img/gamecenter/default.png') + '" alt="" />' +
                    '</span>' +
                    '</div>' +
                    '<div class="rank-info">' +
                    '<h3>' + (data.rank[i].nickname ? data.rank[i].nickname : '蚂蚁会员') + '</h3>' +
                    '<p>获得星星 <span>' + (data.rank[i].stars) + '</span></p>' +
                    '</div>' +
                    content +
                    '</li>';
        }
        if (data.type === 0) {
            contentmy = '<div class="div_rankzan rank-zan ' + ((data.user_info.liked) ? 'rank-zan-on' : ' ') + ' rank_' + data.user_info.user_id + ' "  data-uid=' + data.user_info.user_id + '>' +
                    '<i class="i-zan"></i>' +
                    '<span>' + data.user_info.like + '</span>' +
                    '</div>';
        } else {
            contentmy = '<div class="rank-zan-coin rank-zan" >' +
                    '<i class="i-coin"></i>' +
                    '<span>' + getRankGetGolds(data.user_info.user_rank, avg_bonus_pool) + '</span>' +
                    '</div>';
        }
        html += '<li class="li-self li-self-fixed">' +
                '<div class="rank-num"><span class="i-rank-num">' + data.user_info.user_rank + '</span></div>' +
                '<div class="rank-pic">' +
                '<span class="rank-picbox">' +
                '<img src="' + (data.user_info.avatar ? data.user_info.avatar : '/img/gamecenter/default.png') + '" />' +
                '</span>' +
                '</div>' +
                '<div class="rank-info">' +
                '<h3>' + data.user_info.nickname + '</h3>' +
                '<p>获得星星 <span>' + data.user_info.stars + '</span></p>' +
                '</div>' +
                contentmy +
                '<div class="rank-yesterday">' +
                '<a class="btn" id="a_yesterday">' + ((data.type === 0 ? '查看前一榜' : '查看当前榜')) + '</a>' +
                '<p>当星数相同时被点赞数高的名次靠前</p>' +
                '</div>' +
                '</li>';
        $dom.ul_ranklist.html(html);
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
            scopeNicks: ['social_friends'],
            appId: '2017102409497949',
            showErrorTip: false,
        }, function(result) {
            if (result.authcode) {
                $.ajax({
                    url: '/guess/getqueryfriend',
                    type: 'get',
                    data: {
                        'auth_code': result.authcode,
                    },
                    dataType: 'json',
                    success: function(res) {
                        if (res.iRet == 0) {
                            obj.fun(obj.obj);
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

    var renderGoldani = function(goldnum) {
        var _dom = $('<div class="anicoins" style="display: ;">' +
                '<i class="i-ani-coins"></i>' +
                '<em class="ani-num">+' + goldnum + '</em>' +
                '</div>');
        $dom.body.append(_dom);
        setTimeout(function() {
            _dom.remove();
        }, 1000);
    };

    var getRankGetGolds = function(top, avg_bonus_pool) {
        switch (true) {
            case (top == 1) :
                return parseInt(avg_bonus_pool * 3 * 10000);
            case (top >= 2 && top <= 5):
                return parseInt(avg_bonus_pool * 2 * 10000);
            case (top >= 6 && top <= 100):
                return parseInt(avg_bonus_pool * 10000);
            default:
                return '未上榜';
        }
    };

    // var getRankGetGolds = function(top){
    //     switch(true){
    //         case (top == 1) :
    //             return '500000';
    //         case (top >= 2 && top <= 5):
    //             return '200000';
    //         case (top >= 6 && top <= 10):
    //             return '100000';
    //         case (top >= 11 && top <= 20):
    //             return '50000';
    //         case (top >= 21 && top <= 50):
    //             return '40000';
    //         case (top >= 51 && top <= 100):
    //             return '30000';
    //         default:
    //             return '未上榜';
    //     }
    // }

    var errorPops = function(title, msg) {
        title = title || '';
        msg = msg || '';
        $dom.p_errortitles.html(title);
        $dom.p_errorcons.html(msg);
        $dom.div_poperror.show();
    };

    (function() {
        // init

        // $dom.body.on('touchmove', function(event) {
        //     if (!$(event.target).hasClass('can_scroll')) {
        //         event.preventDefault();
        //     }
        // });
//        window.ontouchstart = function(e) {
//            e.preventDefault();
//        };

        $dom.li_ranktab.on('click', function() {
            var rankid = $(this).attr('data-tid');
            location.href = '/h5/rank?rankid=' + rankid;
        });

        $dom.a_closepoperr.on('click', function() {
            $dom.div_poperror.hide();
        });

        $(document).on('click', '#a_yesterday', function() {
            if (oConfig.type == 1) {
                oConfig.type = 0;
            } else {
                oConfig.type = 1;
            }
            getRanklist(oConfig.type);
            if (oConfig.type == 1) {
                $('#a_yesterday').text('查看当前榜');
            } else {
                $('#a_yesterday').text('查看前一榜');
            }
        });

        $dom.document.on('click', '.div_rankzan', function() {
            if (!$(this).hasClass('rank-zan-on')) {
                var uid = $(this).attr('data-uid');
                goldRanklike(uid);
                var timestamp, ntimestamp, now;
                timestamp = Date.parse(new Date());
                now = new Date();
                now.setHours(23, 59, 59, 59);
                ntimestamp = Date.parse(now);
                setCookie('todayshowzan', true, {expires: ntimestamp - timestamp});
                setCookie('showzantip', (parseInt((getCookie('showzantip') ? getCookie('showzantip') : 0)) + 1));
                oConfig.showzantip = false;
                $('#div_showzantip').hide();
            }
        });

        $(document).on('click', '.btn_share', function() {
            ap.share({
                title: '蚂蚁会员小游戏',
                content: '无趣的人都睡了，有趣的人嗨不停！全新积分玩法，赚金币兑奖品。',
                image: 'https://game.mengbaofun.com/img/gamecenter/gamecentericon.png',
                url: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_base&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Fguess',
                showToolBar: true,
            }, function(result) {
            });
        });
    })();

}
)(window, document, $);