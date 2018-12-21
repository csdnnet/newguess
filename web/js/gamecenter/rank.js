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
    };

    var oParam = urlArgs();
    var $dom = {
        html: $('html'),
        document: $(document),
        body: $('body'),
        div_rankpop: $('#div_rankpop'),
        div_getgoldani: $('#div_getgoldani'),
        div_poperror: $('#div_poperror'),
        div_friendrank: $('#div_friendrank'),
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


    var getRanklist = function(cid) {
        var data = {}, url;
//        if (oConfig.cacherank[oConfig.chooserankid]) {
//            renderRank(oConfig.cacherank[oConfig.chooserankid]);
//        } else {
        if (cid == 100) {
            url = oInterface.getfgoldrank;
        } else {
            url = oInterface.getgoldrank;
        }
        data.act_id = cid;
        $.ajax({
            'url': url,
            'type': 'post',
            'data': data,
            'dataType': 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    oConfig.cacherank[oConfig.chooserankid] = res.data;
                    if (oConfig.otimeout.refreshpage === null) {
                        oConfig.otimeout.refreshpage = setTimeout(function() {
                            window.location.reload();
                        }, res.data.refresh_time * 1000);
                    }
                    oConfig.chooserankid = cid;
                    if (oConfig.chooserankid == 10000) {
                        $dom.aside_rank.show();
                        renderToprank(res.data.top3_nicks);
                        $dom.section_rank.removeClass('rankbox-nopadding');
                    } else {
                        $dom.aside_rank.hide();
                        $dom.section_rank.addClass('rankbox-nopadding');
                    }
                    renderRank(res.data);
                } else {
                    if (res.iRet == -105) {
                        window.location.reload();
                    } else if (res.iRet == -2003) {
                        if (ver && compare(ver[1], '10.0.15.0')) {
                            getAuth({
                                fun: getRanklist,
                                obj: {},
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


    var renderToprank = function(data) {
        var len = data.length, html = '';
        if (len) {
            for (var i = 0; i < len; i++) {
                if (i == (len - 1)) {
                    html += data[i] + ' ';
                } else {
                    html += data[i] + '、 ';
                }

            }
            $dom.p_toprank.addClass('anounce-rank-ani').html('恭喜今晚22点整排名TOP3 <span>' + html + '</span>各获得<em>10万金币奖励！</em>');
        } else {
            $dom.p_toprank.html('每晚22点整，英雄榜前3名各奖励<em>10万金币</em>！');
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

    var renderRank = function(data) {
        var i = 0, len = data.rank.length, content, html = '';
        if (len == 0) {
            $dom.div_friendrank.show();
            $dom.ul_ranklist.hide();
        }
        for (; i < len; i++) {
            //1今日玩过 2是玩过小游戏 3没玩过的
            if (data.rank[i].type == 1) {
                content = '<div class="div_rankzan rank-zan ' + ((data.rank[i].liked) ? 'rank-zan-on' : ' ') + ' rank_' + data.rank[i].user_id + '"  data-uid=' + data.rank[i].user_id + '>' +
                        '<i class="i-zan"></i>' +
                        '<span>' + data.rank[i].like + '</span>' +
                        ((i == 0 && oConfig.showzantip && (oConfig.chooserankid == 10000)) ? '<div class="zan-bubble" id="div_showzantip"><p>给榜上英雄点赞<br/>双方各得1金币</p></div>' : '') +
                        '</div>';
            } else if (data.rank[i].type == 2) {
                content = '<div class="rank-btnbox"><a class="btn-rank btn_share">喊Ta上线</a></div>';
            } else {
                content = '<div class="rank-btnbox"><a class="btn-rank btn_share">邀请</a></div>';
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
                    ((data.rank[i].type == 1) ? '<p>获得金币 <span>' + ((data.rank[i].gold >= 10000) ? parseInt(data.rank[i].gold / 10000) + '万' : '小于1万') + '</span></p>' : '') +
                    '</div>' +
                    content +
                    '</li>';
        }
        if (oConfig.chooserankid != 100) {
            html += '<li class="li-self li-self-fixed">' +
                    '<div class="rank-num"><span class="i-rank-num">' + data.user_info.user_rank + '</span></div>' +
                    '<div class="rank-pic">' +
                    '<span class="rank-picbox">' +
                    '<img src="' + (data.user_info.avatar ? data.user_info.avatar : '/img/gamecenter/default.png') + '" alt="" />' +
                    '</span>' +
                    '</div>' +
                    '<div class="rank-info">' +
                    '<h3>' + data.user_info.nickname + '</h3>' +
                    '<p>获得金币 <span>' + ((data.user_info.gold >= 10000) ? parseInt(data.user_info.gold / 10000) + '万' : '小于1万') + '</span></p>' +
                    '</div>' +
                    '<div class="div_rankzan rank-zan ' + ((data.user_info.liked) ? 'rank-zan-on' : ' ') + ' rank_' + data.user_info.user_id + ' "  data-uid=' + data.user_info.user_id + '>' +
                    '<i class="i-zan"></i>' +
                    '<span>' + data.user_info.like + '</span>' +
                    '</div>' +
                    '</li>';
        }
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

    var errorPops = function(title, msg) {
        title = title || '';
        msg = msg || '';
        $dom.p_errortitles.html(title);
        $dom.p_errorcons.html(msg);
        $dom.div_poperror.show();
    };

    (function() {
        // init
        if (oParam.rankid) {
            //总榜
            if(oParam.rankid == 10000){
                $dom.li_ranktab.removeClass('on');
                $('.ranktab_'+10000).addClass('on');
                oConfig.chooserankid = 10000;
            }
            //好友榜
            if(oParam.rankid == 100){
                $dom.li_ranktab.removeClass('on');
                $('.ranktab_'+100).addClass('on');
                oConfig.chooserankid = 100;
            }
        }
        getRanklist(oConfig.chooserankid);
        // $dom.body.on('touchmove', function(event) {
        //     if (!$(event.target).hasClass('can_scroll')) {
        //         event.preventDefault();
        //     }
        // });
//        window.ontouchstart = function(e) {
//            e.preventDefault();
//        };

        $dom.li_ranktab.on('click', function() {
            $dom.li_ranktab.removeClass('on');
            $(this).addClass('on');
            getRanklist(parseInt($(this).attr('data-tid')));
        });

        $dom.a_closepoperr.on('click', function() {
            $dom.div_poperror.hide();
        });

        $('#go_rankseesaw').on('click', function() {
            location.href = '/h5/rankseesaw';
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
                //                回调
            });
        });
    })();

}
)(window, document, $);