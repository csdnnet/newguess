(function ($, window) {
    var document = window.document;
    var location = window.location;
    var sessionStorage = window.sessionStorage;
    var Math = window.Math;
    var ids;

    var config = {
        match: './index.php?r=shoot/match', // 匹配对手
        shoot: './index.php?r=shoot/shoot', // 射击
        balance: './index.php?r=shoot/balance', // 提交射击结果
        rank: './index.php?r=shoot/rank', // 排行榜
        rankdetail: './index.php?r=shoot/rankdetail', // 排行榜详情

//    match: './qin/shootRtn.php?r=match', // 匹配对手
//    shoot: './qin/shootRtn.php?r=shoot', // 射击
//    balance: './qin/shootRtn.php?r=balance', // 提交射击结果
//    rank: './qin/shootRtn.php?r=rank', // 排行榜
//    rankdetail: './qin/shootRtn.php?r=rankdetail', // 排行榜详情

        openbx: 'crystalcmd://openBx/', // 原生 - 水晶动画
        wtcok: 'crystalcmd://writecookie/' // 原生 - 重写cookie
    };


    var Shoot = {
        type: 0, // 枪类型，0 - 手枪（默认）
        price: 400,
        bangTime: 0, // bang出现时间
        gameLock: 1, // 射击是否锁住，默认锁住    
        isBegin: 0, // 0 - boom之前，1 - boom之后
        shootCount: 0, // 射击有效次数
        hasHostage: 0, // 是否有人质出现
        recLastBtn: null, // 上一次点击的记录按钮
        hasShowDetails: [], // 是否加载过详情
        sound: +getURLP('sound'), // 是否开启声音 1 - 有，0 - 无 
        init: function () {
            var pops = $('div.pop'),
                    rank = ids.rank;

            // rule
            $('#rule').on('tap', function () {
                ids.pop_rule.find('div.rulebtn').hide();
                ids.pop_rule.show();
            });
            ids.pop_rule.find('a.btn-begin').on('tap', Shoot.start);

            // close
            $('a.pop-close').on('tap', function () {
                pops.hide();
            });

            // choose gun
            $('a.join_js').on('tap', Shoot.joinGame);

            // shoot
            ids.match.on('tap', Shoot.shoot);

            // game again
            $('a.btn-again').on('tap', Shoot.gameAgain);

            // view rank
            $('a.btn-view').on('tap', Shoot.viewRank);

            // voice    
            if (Shoot.sound) {
                ids.voice.addEventListener('ended', function () {
                    this.pause();
                }, false);
            }
            // rank
            rank.find('span.ranklist-rule').on('tap', function () {
                $(this).next().show();
                return false;
            });
            $(document).on('tap', function () {
                ids.rank.find('div.ranklist-rule-txt').hide();
                return false;
            });
            $('#joinRank').on('touchstart', function () {
                $('#chooseBox').hide();
                ids.rank.show();
                Shoot.loadRank();
                return false;
            });
            ids.rankmain.on('tap', Shoot.showRank);

            preloadImgs(['../../img/kcv3/shoot/self.png']);

            $('#scrollDiv').on('scroll', function () {
                var _this = this;
                _this.clientHeight + _this.scrollTop === _this.scrollHeight ? ids.pop_hand_rs.find('a.morelist').hide() : ids.pop_hand_rs.find('a.morelist').show();
            });

            ids.pop_tip.find('a').on('tap', function () {
                ids.pop_tip.hide();
            });
        },
        joinGame: function () {
            var ruleCok = getCookie('shoot_rule_' + getCookie('userid')),
                    matchid = ids.match;

            matchid.find('em').html(Shoot.price);
            ids.rank.hide();
            $('#chooseBox').show();
            if (ruleCok && ruleCok === 'close') {
                $('#chooseBox').hide();
                Shoot.match();
            } else {
                ids.pop_rule.find('div.rulebtn').show();
                ids.pop_rule.show();
            }
            return false;
        },
        start: function () {
            var popid = ids.pop_rule,
                    v = popid.find('input')[0].checked,
                    userid = getCookie('userid');

            v && userid && setCookie('shoot_rule_' + getCookie('userid'), 'close', {expires: getZeroTime()});
            ids.pop_rule.hide();
            $('#chooseBox').hide();
            Shoot.match();
        },
        match: function () {
            var beginT = (new Date()).getTime();
            ids.match.show();
            $.ajax({
                type: 'POST',
                url: config.match,
                data: {type: Shoot.type},
                dataType: 'json',
                success: function (data) {
                    var endT = (new Date()).getTime();
                    switch (data.r) {
                        case 0:
                            endT - beginT < 1000 ? setTimeout(Shoot.setMatchSuccess, 1000 - (endT - beginT)) : Shoot.setMatchSuccess();
                            break;
                        case -7: // 余额不足
                            showTip('账户余额不足');
                            break;
                        case -501:
                        case 131: // useid不合法
                        case 132: // sessionid不合法
                        case 133: // origin不合法               
                            Shoot.loseSession('ss_sht_count', Shoot.match);
                            break;
                        default:
                            showTip(data.rd);
                    }
                }
            });
        },
        setMatchSuccess: function () {
            var bangRadm, bangRadm2, rateRadm, hostageRadm;

            showTip('');
            ids.match.find('div.opponent_js').show();
            ids.match.find('span.txt-ready').show();
            Shoot.gameLock = 0;
            Shoot.isBegin = 0;
            bangRadm = 0 | Math.random() * 5 + 1;
            rateRadm = 0 | Math.random() * 10 + 1;

            if (bangRadm > 3 && rateRadm > 5) { // 出现人质
                Shoot.hasHostage = 1;
                hostageRadm = bangRadm - 2;
                bangRadm2 = 0 | Math.random() * 2 + 1;
                Shoot.bangTime = (new Date()).getTime() + (hostageRadm + bangRadm2) * 1000;
            } else {
                Shoot.hasHostage = 0;
                Shoot.bangTime = (new Date()).getTime() + bangRadm * 1000;
            }

            if (Shoot.hasHostage) {
                setTimeout(function () {
                    ids.status.hide().eq(1).show();
                    Shoot.showBang(bangRadm2 * 1000);
                }, hostageRadm * 1000);
            } else {
                Shoot.showBang(bangRadm * 1000);
            }
        },
        showBang: function (t) {
            setTimeout(function () { // 出现bang            
                if (Shoot.gameLock)
                    return;
                ids.status.hide().eq(2).show();
                Shoot.isBegin = 1;
                setTimeout(Shoot.gameOver, 2000);
            }, t);
        },
        shoot: function () {
            var ms, _ids = ids;
            if (Shoot.gameLock)
                return false;

            // 添加声音
            if (Shoot.sound) {
                _ids.voice = new Audio('../../img/kcv3/shoot/bang.mp3');
                _ids.voice.play();
            }

            // 添加闪光
            _ids.match.addClass('shootlight-1');
            setTimeout(function () {
                _ids.match.removeClass('shootlight-1');
            }, 200);

            // 添加震动
            location.href = 'crystalcmd://shock/?duration=100';

            // 添加子弹                
            _ids.bullets.eq(0 | Math.random() * 10).show();

            // bang后，立即倒地
            if (Shoot.isBegin) {
                ids.match.find('i.i-opponent').addClass('player-die');
                ids.match.find('i.i-self').prev().show();
                ids.match.find('i.i-self').addClass('player-die');
            }
            Shoot.isBegin && (Shoot.shootCount += 1);
            ms = (new Date()).getTime();
            $.ajax({
                type: 'POST',
                url: config.shoot,
                data: {seconds: (Shoot.isBegin ? ms - Shoot.bangTime
                            : Shoot.bangTime - ms) / 1000,
                    begin: Shoot.isBegin,
                    type: Shoot.type,
                    timestamp: ms
                },
                dataType: 'json',
                success: function (data) {
                    +data.r === 0 && (location.href = config.openbx + '?deccrystal=' + Shoot.price + '&crystalcount=0');
                },
                error: function () {
                    Shoot.gameLock = 1; // 锁住游戏，防止下一步触发
                    showTip('网络繁忙，请稍后再试');
                }
            });
            return false;
        },
        gameOver: function () {
            if (Shoot.shootCount) {
                Shoot.gameOverFn();
            } else { // 用户未开枪自己倒地            
                ids.match.find('i.i-self').prev().show();
                ids.match.find('i.i-self').addClass('player-die');
                setTimeout(function () {
                    Shoot.gameOverFn();
                }, 1000);
            }
        },
        gameOverFn: function () {
            ids.pop_loading.show();
            Shoot.gameLock = 1;
            $.ajax({
                type: 'POST',
                url: config.balance,
                data: {type: Shoot.type},
                dataType: 'json',
                success: function (data) {
                    switch (data.r) {
                        case 0:
                        case -5: // -5：未参与游戏
                            Shoot.setHandRs(data);
                            break;
                        case -7: // 余额不足
                            ids.pop_loading.hide();
                            showTip('账户余额不足');
                            break;
                        default:
                            ids.pop_loading.hide();
                            showTip(data.rd);
                    }
                }
            });
        },
        setHandRs: function (data) {
            var popid = ids.pop_hand_rs, htmls = [],
                    i = 0, j = 0,
                    list1 = data.arr1, list2 = data.arr2,
                    iLen = list1.length, jLen = list2.length,
                    total = iLen + jLen;

            if (+data.cryst) { // win
                popid.find('p.pop-tit').html('我赢了，获得<em>' + data.cryst + '水晶</em>奖励！<br>我开枪快，对手开枪太慢~');
                location.href = config.openbx + '?deccrystal=0&crystalcount=' + data.cryst;
            } else { // lose                        
                popid.find('p.pop-tit').html('对手赢！我开枪太慢，对手开枪快~');
            }

            htmls.push('<div class="ttboxscroll">'
                    + '<ul class="invalid">');
            for (; i < iLen; i++) {
                htmls.push('<li><div class="time">-' + list1[i] + '</div><div class="des">提前出枪无效战绩</div></li>');
            }
            htmls.push('</ul>'
                    + '<div class="tt-sepline">'
                    + '<i class="txt-bang"></i>'
                    + '</div>'
                    + '<ul class="valid">'
                    );
            for (; j < jLen; j++) {
                htmls.push(!list2[j].type ? '<li><div class="time">' + list2[j].sec + '</div><div class="des">你的有效战绩</div></li>'
                        : '<li class="opp-time">' + (list2[j].sec ? '<div class="time">' + list2[j].sec + '</div><div class="des">对手最快出枪战绩</div>'
                                : '<div class="time">无</div><div class="des">对手最快出枪战绩</div>') + '</li>'
                        );
            }

            data.cryst === 0 && jLen === 1 && htmls.push('<li><div class="time">无</div><div class="des">你的有效战绩</div></li>');
            htmls.push('</ul> </div>');
            popid.find('div.ttbox').html(htmls.join(""));
            total > 5 ? popid.find('a.morelist').show() : popid.find('a.morelist').hide();
            ids.pop_loading.hide();

            popid.show();
            +data.cryst && setTimeout(function () {
                $('#winAnim').show();
            }, 1000);
        },
        gameAgain: function () {
            Shoot.resetShoot();
            Shoot.match();
            return false;
        },
        // 丢失登录态，调用原生重写cookie
        loseSession: function (name, reloadFn) {
            var count = sessionStorage.getItem(name);
            if (!count || +count < 10) {
                count ? sessionStorage.setItem(name, +count + 1) : sessionStorage.setItem(name, 1);
                location.href = config.wtcok;
                setTimeout(reloadFn, 100);
            } else {
                showTip('网络繁忙，请稍后再试。');
            }
        },
        loadRank: function () {
            $.ajax({
                type: 'POST',
                url: config.rank,
                dataType: 'json',
                success: function (data) {
                    var r = data.r;
                    if (r === 0 || r === -1 || r === -5) {
                        Shoot.setRank(data);
                        r === -5 && popTip('正在计算，请稍候再来');
                    } else {
                        popTip('网络繁忙，请稍后再试。');
                    }
                },
                error: function () {
                    popTip('网络繁忙，请稍后再试。');
                }
            });
        },
        setRank: function (data) {
            var htmls = [],
                    list = data.list,
                    i = 0, len = list.length,
                    rankmain = ids.rankmain;

            for (; i < len; i++) {
                htmls[i] = '<div class="ranklist-unit' + (i === 0 ? ' ranklist-unit-show" id="rank1"' : '"') + ' data-info="' + i + '|' + list[i].tid + '">'
                        + '<div class="ranklist-info">'
                        + '<p><em>' + list[i].tid_s + '</em>时段</p>'
                        + '</div>'
                        + '<div class="ranklist-tb">' + (i === 0 ? Shoot.getRankStr(data, 0) : Shoot.getRankLoadingStr()) + '</div>'
                        + '</div>';
            }
            rankmain.html(htmls.join(""));
            ids.reclist = rankmain.find('div.ranklist-tb');
            Shoot.recLastBtn = $('#rank1');
        },
        getRankStr: function (data, detailIndex) {
            var i = 0,
                    len,
                    ranks = [], htmls = [], ids = [],
                    myId,
                    myRank,
                    myBingo = false,
                    list,
                    r = data.r;

            if (r === 0) {
                len = data.rank_arr.length;
                list = data.rank_arr;
                myId = data.mid;
                myRank = data.rank;
                for (; i < len; i++) {
                    if (!myBingo && myId === list[i].mid) {
                        myBingo = true;
                    }
                    ids.push(list[i].mid);
                    if (i !== 0 && list[i].rank === list[i - 1].rank) { // 并列情况               
                        ranks[ranks.length - 1] = '<li' + (list[i].rank !== myRank ? '' : ' class="myself"') + '>'
                                + '<div class="ranklist-u">' + (list[i].rank > 3 ? list[i].rank : '<i class="i-tbnum-' + (list[i].rank) + '">' + (list[i].rank) + '</i>') + '<i class="i-bl">并列</i></div>'
                                + '<div class="ranklist-u">' + Shoot.getColspans(ids, myId) + '</div>'
                                + '<div class="ranklist-u">' + list[i].num + '</div>'
                                + '<div class="ranklist-u">' + list[i].cryst + '</div>'
                                + '</li>';
                    } else {
                        ranks.push('<li' + (list[i].mid !== myId ? '' : ' class="myself"') + '>'
                                + '<div class="ranklist-u">' + (list[i].rank > 3 ? list[i].rank : '<i class="i-tbnum-' + (list[i].rank) + '">' + (list[i].rank) + '</i>') + '</div>'
                                + '<div class="ranklist-u">' + (list[i].mid !== myId ? '<span class="ids">' + list[i].mid : '<span class="ids f-hksn">我自己') + '</span></div>'
                                + '<div class="ranklist-u">' + list[i].num + '</div>'
                                + '<div class="ranklist-u">' + list[i].cryst + '</div>'
                                + '</li>');
                        ids.length = 0;
                        ids[0] = list[i].mid;
                    }
                }
            }

            htmls = ['<div class="ranklist-tb-th">',
                '<ul class="ranklist-tblist">',
                '<li>',
                '<div class="ranklist-u">top</div>',
                '<div class="ranklist-u">矿主ID</div>',
                '<div class="ranklist-u">开枪次数</div>',
                '<div class="ranklist-u">水晶奖励</div>',
                '</li>',
                '</ul>',
                '</div>',
                '<div class="ranklist-tb-bd">',
                (r === 0 ? '<ul class="ranklist-tblist">' + ranks.join("") + '</ul>'
                        : r === -1 ? '<p class="ranklist-few">参与人数太少！<br/><span>此时间段没有矿主排行榜产生哦~</span></p>' // r=-1
                        : '<p class="ranklist-waiting" style="display:;">正在计算，请稍后<span>.</span><span>.</span><span>.</span></p>' // r=-5
                        ),
                '</div>'];

            r === 0 && myRank && !myBingo && htmls.push(
                    '<div class="ranklist-tb-ft">'
                    + '<ul class="ranklist-tblist">'
                    + '<li>'
                    + '<div class="ranklist-u">' + myRank + '</div>'
                    + '<div class="ranklist-u">我自己</div>'
                    + '<div class="ranklist-u">' + data.num + '</div>'
                    + '<div class="ranklist-u">' + data.cryst + '</div>'
                    + '</li>'
                    + '</ul>'
                    + '</div>'
                    );
            Shoot.hasShowDetails[detailIndex] = 1;
            return htmls.join("");
        },
        getColspans: function (ids, myId) {
            var i = 0, len = ids.length, htmls = [];
            for (; i < len; i++) {
                htmls[i] = (ids[i] !== myId ? '<span class="ids">' + ids[i] : '<span class="ids f-hksn">我自己') + '</span>';
            }
            return htmls.join("");
        },
        getRankLoadingStr: function () {
            var htmls = ['<div class="ranklist-tb-th">',
                '<ul class="ranklist-tblist">',
                '<li>',
                '<div class="ranklist-u">top</div>',
                '<div class="ranklist-u">矿主ID</div>',
                '<div class="ranklist-u">开枪次数</div>',
                '<div class="ranklist-u">水晶奖励</div>',
                '</li>',
                '</ul>',
                '</div>',
                '<div class="ranklist-tb-bd">',
                '<p class="ranklist-waiting" style="display:;">正在计算，请稍后<span>.</span><span>.</span><span>.</span></p>',
                '</div>'];
            return htmls.join("");
        },
        caseR: function (r) {
            return r === -1 ? '<p class="ranklist-few">参与人数太少！<br/><span>此时间段没有矿主排行榜产生哦~</span></p>' // r=-1
                    : '<p class="ranklist-waiting" style="display:;">正在计算，请稍后<span>.</span><span>.</span><span>.</span></p>'; // r=-5
        },
        showRank: function (e) {
            var src = e.target,
                    tag = src.nodeName.toLowerCase(),
                    info, cls, $src;

            if ((tag !== 'div' || src.getAttribute('class') !== "ranklist-info") && (tag !== 'p' || src.parentNode.getAttribute('class') !== 'ranklist-info'))
                return;
            src = tag === 'div' ? src.parentNode : src.parentNode.parentNode;
            $src = $(src);
            cls = src.getAttribute('class');

            if (cls.indexOf('ranklist-unit-show') !== -1) { // 收起          
                src.className = 'ranklist-unit';
            } else if (cls === 'ranklist-unit') { // 展开                       
                info = src.getAttribute('data-info').split('|');
                src.className = 'ranklist-unit ranklist-unit-show';
                Shoot.loadRankDetail(info);
                (info[0] !== Shoot.recLastBtn.attr('data-info').split('|')[0]) && Shoot.recLastBtn.attr('class', 'ranklist-unit');
            }
            Shoot.recLastBtn = $src;
        },
        loadRankDetail: function (info) {
            if (Shoot.hasShowDetails[info[0]]) {
                return;
            }
            $.ajax({
                type: 'POST',
                url: config.rankdetail,
                data: {tid: info[1]},
                dataType: 'json',
                success: function (data) {
                    if (data.r === 0) {
                        ids.reclist.eq(info[0]).html(Shoot.getRankStr(data, info[0]));
                    } else if (data.r === -1) { // 该时段没有数据
                        ids.rank.find('div.ranklist-tb-bd').eq(info[0]).html('<p class="ranklist-few" style="display:;">参与人数太少！<br/><span>此时间段没有矿主排行榜产生哦~</span></p>');
                        Shoot.hasShowDetails[info[0]] = 1;
                    } else {
                        popTip('网络繁忙，请稍后再试。');
                    }
                },
                error: function () {
                    popTip('网络繁忙，请稍后再试。');
                }
            });
        },
        viewRank: function () {
            Shoot.resetShoot();
            ids.match.hide();
            ids.rank.show();
            !Shoot.hasShowDetails[0] && Shoot.loadRank();
            return false;
        },
        resetShoot: function () {
            var popid = ids.pop_hand_rs,
                    matchid = ids.match;

            matchid.find('div.opponent_js').hide();
            matchid.find('span.txt-bang').hide();
            matchid.find('p.match-player').show();
            matchid.find('i.i-opponent').removeClass('player-die');
            matchid.find('i.i-self').prev().hide();
            matchid.find('i.i-self').removeClass('player-die');
            popid.hide();
            Shoot.shootCount = 0;
            ids.bullets.hide();
            $('#winAnim').hide();
        }
    };

    window.common = {
        action: {
            slideBack: function () {
                var url = location.href,
                        menu = url.indexOf('&menu=') !== -1 ? url.slice(url.indexOf('&menu=') + 6) : '';
                location.href = menu ? menu : 'crystalcmd://closeWebview/';
            }
        }
    };

// 设置ajax全局默认错误函数，当global=true时执行，默认true
    function dealAjaxError() {
        popTip('网络不稳定，请稍后再试');
    }

    function getCookie(name) {
        var arrstr = document.cookie.split("; "),
                aCrumb;

        for (var i = 0, len = arrstr.length; i < len; i++) {
            aCrumb = arrstr[i].split("=");
            if (aCrumb[0].replace(/^\s*|\s*$/, "") === name) {
                if (aCrumb[1] && aCrumb[1] !== "undefined") {
                    try {
                        var s = decodeURIComponent(aCrumb[1]);
                    } catch (e) {
                        return null;
                    }
                    return s;
                } else {
                    return null;
                }
            }
        }
        return null;
    }

    function getURLP(name) {
        var url = location.search,
                reg = new RegExp('[\\?&]' + name + '=([^&]*)'),
                v = url.match(reg);
        return v === null ? null : v[1];
    }

    function getZeroTime() {
        var dt = new Date(), ms;

        ms = new Date(dt.getTime() + 86400000 - (dt.getHours() * 60 * 60 + dt.getMinutes() * 60 + dt.getSeconds()) * 1000);
        return ms;
    }

    function popTip(msg) {
        ids.pop_tip.find('p.loadingtxt').html(msg);
        ids.pop_tip.show();
    }

    function preloadImgs(imgs) {
        var oImg = [],
                i = 0, len = imgs.length;

        for (; i < len; i++) {
            oImg[i] = new Image();
            oImg[i].src = imgs[i];
        }
    }

    function showTip(msg) {
        var matchid = ids.match;
        matchid.find('p.match-player').hide();
        matchid.find('p.tip_js').html(msg).show();
    }

    function setCookie(name, value, params) {
        var sCookie = name + '=' + escape(value), // 此处编码不能用其它编码代替，以防不对分号进行编码
                p = params,
                etime;

        if (p && p.expires && p.expires !== "session") {
            etime = new window.Date();
            if (p.expires instanceof window.Date) {
                etime = p.expires;
            } else if (!isNaN(p.expires)) {
                etime.setTime(etime.getTime() + p.expires);
            } else if (p.expires === "hour") {
                etime.setHours(etime.getHours() + 1);
            } else if (p.expires === "day") {
                etime.setDate(etime.getDate() + 1);
            } else if (p.expires === "week") {
                etime.setDate(etime.getDate() + 7);
            } else if (p.expires === "year") {
                etime.setFullYear(etime.getFullYear() + 1);
            } else if (p.expires === "forever") {
                etime.setFullYear(etime.getFullYear() + 120);
            } else {
                etime = p.expires;
            }
            sCookie += "; expires=" + etime.toUTCString();
        }

        sCookie += (p && p.path) ? "; path=" + p.path : "; path=/";
        sCookie += (p && p.domain) ? "; domain=" + p.domain : "; domain=.xunlei.com";
        (p && p.secure) ? sCookie += "; secure=" + p.secure : null;

        document.cookie = sCookie;
    }

// 给a标签添加active效果
    function setTagAActive() {
        var a = document.getElementsByTagName('a'),
                i = 0, len = a.length;

        for (; i < len; i++) {
            a[i].addEventListener('touchstart', function () {}, false);
        }
    }

    /******************** 初始化 - BEGIN ********************/
    $('body').append('<iframe src="crystalcmd://settitle/?title=打枪PK赛" style="display:none;"/>');
    $(document).on('ajaxError', dealAjaxError);
    ids = (function () {
        var match = $('#match'),
                bullets = match.find('div.opponent_js > i.bullet'),
                pop_loading = $('#pop_loading'),
                pop_hand_rs = $('#pop_hand_rs'),
                pop_machine_rs = $('#pop_machine_rs'),
                pop_rule = $('#pop_rule'),
                voice = $('#voice')[0],
                status = match.find('span.status_js'),
                rank = $('#rank'),
                rankmain = rank.find('div.ranklist-main'),
                pop_tip = $('#pop_tip');
        /* 代码内部新增id
         var ranklist = rankmain.find('div.ranklist-tb');          
         */

        return {
            match: match,
            bullets: bullets,
            pop_loading: pop_loading,
            pop_hand_rs: pop_hand_rs,
            pop_machine_rs: pop_machine_rs,
            pop_rule: pop_rule,
            voice: voice,
            status: status,
            rank: rank,
            rankmain: rankmain,
            pop_tip: pop_tip
        };
    })();
    Shoot.init();
    setTagAActive();
    /******************** 初始化 - END **********************/
})(Zepto, window);