var _hmt = _hmt || [];
(function ($, window) {  
    var document = window.document;
    var location = window.location;
    var navigator = window.navigator;
    var sessionStorage = window.sessionStorage;
    var ids;

        // test - 允许指定人员仅在pc上访问
        /*if (isAccessUser()) {
            setCookie('origin', '4'); 
        } 

        function isAccessUser() {
            var uid = getCookie('userid');
            var uids = ['583184807'];  
            var i = 0, len = uids.length;
            
            for (i; i < len; i++) {  
                if (uid === uids[i]) { return true; }  
            }  
            return false;
        }*/
        // end

    var config = {
        // 后台接口
        info: '/index.php?r=gamelist/info',
        querysignin: '/index.php?r=gamelist/query_sign_in', // 查询签到
        changetask: '/index.php?r=gamelist/change_signin_task', // 更换任务
        hand: 'https://1-api-red.xunlei.com?r=usr/hand', // 上报请求

        // 原生接口
        wtcok: 'crystalcmd://writecookie/',
        changesilver: 'crystalcmd://changesilver/'
    };

    var Games = {
        url: location.href,    
        hasPopSignCok: '', // 记录是否自动弹过一次签到浮层
        isAndroid: /iphone/i.test(navigator.userAgent.toLowerCase()) ? false : true,
        init: function() {                       
            Games.loadInfo();

            $('a.close_js').on('tap', function() {
                $('div.g-pop').hide();            
            });                 
            ids.pop_sign.find('a.g-close')[0].addEventListener('click', function(e) {
                ids.pop_sign.hide();
                $('#addSilver').hide();
                e.preventDefault();
            });

            Games.ajaxHand({android: 1046, ios: 2046});

            $('a[data-hmt]').on('tap', Games.ajaxBaiduHMT);
        },
        loadInfo: function() {
            $.ajax({
                type: 'POST',
                url: config.info,                             
                dataType: 'json',
                success: function(data) {                               
                    switch (data.r) {
                        case 0:
                            Games.setInfo(data);
                            break;
                        case -501:
                        case 131: // useid不合法
                        case 132: // sessionid不合法
                        case 133: // origin不合法               
                            Games.loseSession('games_wtcok_count', Games.loadInfo);
                            break;      
                        default:
                            popTip(data.rd);
                    }                   
                },            
                timeout: 20000
            }); 
        },
        setInfo: function(data) {       
            var id = ids.gamebox,
                dataImgs;

            id.find('div.miner-inner').html(Games.getInfo(data));       
            $('#loading').hide();
            id.show();

            // init                
            $('#signin').on('tap', Games.signIn);
            Games.neverSign();        

            // 加载轮播图
            dataImgs = $('img[data-img]');
            dataImgs.each(function() {
                $(this).attr('src', $(this).data('img'));
            });        
            setTimeout(function() {
                new SlideImgs().init({target: $('#banner'), btn: $('div.dots')});
            }, 500);

            $('#joinGamesrank').on('tap', function() {
                Games.ajaxHand({android: 1055, ios: 2055});
                location.href = '/index.php?r=kcv3/gamesrank&menu=' + Games.url;
            });
        },
        getInfo: function(data) {        
            var  htmls = ['<a class="miner miner-active" id="signin">',
                                '<div class="miner-photo"><img src="/img/kcv3/games/' + (data.sign ? 'miner.png' : 'miner_body.png') + '" alt="" /></div>',
                                '<div class="games-obtain">' + (data.sign ? '<em class="btn-games-obtained">已领取</em>' : '<em class="btn-games-obtain">玩游戏送秘银</em>') + '</div>',                    
                            '</a>',
                            '<div class="minner-id">',
                                getURLP('version') >= '3.1.2' ? '<em>' + getCookie('usernick') + '</em>' : '',                    
                                '<span>矿主ID：' + data.miner_id + '</span>',
                            '</div>',
                            '<div class="minner-info">',
                                '<p>今日游戏所赚秘银：' + Games.formatNumber(data.td_silver) + '</p>',
                                Games.getRankStr(data.td_rank, data.td_rank_change),                                             
                            '</div>',
                            '<div class="miner-prize miner-prize-swing">',
                                '<a id="joinGamesrank"><i class="i-miner-prize"></i></a>',
                            '</div>'
                             ];             
            return htmls.join("");
        },
        getRankStr: function(rank, change) {
            if (rank === '0' || rank === '-') {
                return '<p>排行榜：暂无排行</p>';
            } else if (change === '-' || change === '0') {
                return '<p>排行榜：' + rank + '</p>';
            } else {
                return '<p>排行榜：' + rank + '<em>（' + change + '）</em></p>';
            }        
        },    
        neverSign: function() {
            var userid = getCookie('userid');

            Games.hasPopSignCok = getCookie('games_popsign_' + userid);       
            if (!Games.hasPopSignCok) {            
                Games.signIn();
                userid && setCookie('games_popsign_' + userid, 'true', {expires: 'year'});
            }        
        },
        signIn: function() {        
            ids.pop_loading.show();            
            window._hmt.push(['_trackEvent', '游戏中心_签到 ', 'click']);
            $.ajax({
                type: 'POST',
                url: config.querysignin,                             
                dataType: 'json',
                success: function(data) {                         
                    switch (data.r) {
                        case 0:                   
                            Games.setSignList(data);
                            break;                   
                        default:
                            ids.pop_loading.hide();
                            popTip(data.rd);
                    }                   
                },
                timeout: 20000
            });       
        },

        setSignList: function(data) {        
            var i = 1, htmls = [],
                txts = ['连续一天', '连续二天', '连续三天以上'],
                popid = ids.pop_sign;

            Games.hasPopSignCok = true;
            for (; i < 4; i++) {
                htmls.push('<li class="' + (i <= data.curr_day ? 'on' : '') + '">'
                            +   '<div class="pop-gsl-lvl">' + data['day'+ i] + '秘银</div>'
                            +   '<i class="i-sign i-sign-' + i + '"></i>'
                            +   '<strong class="sign-lbl">' + txts[i-1] + '</strong>'                                        
                            + '</li>');                        
            }        
            popid.find('ul').html(htmls.join(""));
            Games.setGame(data.curr_task);
            ids.pop_loading.hide();        
            popid.show();           
        },    	

        setGame: function(data) {
            var popid = ids.pop_sign,
                switchid,
                htmls = ['<div class="pop-games-cost">',
                            '<div class="pop-gcl">',
                                '<div class="pop-gcl-pic"><img src="/img/kcv3/games/games_icon/' + data.pic + '" alt="" /></div>',
                                '<h2>' + data.game_name + '</h2>',
                            '</div>',
                            '<div class="pop-gcr">',
                                '<h2>玩一局游戏<br/>得' + data.award + '！</h2>',
                                '<div class="pop-gcr-btn">',
                                    '<a class="' + (data.sign || +data.change_count === 0 ? 'btn-gctoggle-grey' : 'btn-gctoggle') + '" id="switchGame">' + data.change_cost + '秘银切换</a>',
                                    '<p>可切换' + data.change_count + '次</p>',
                                '</div>',
                            '</div>',
                        '</div>'];                               
            popid.find('div.pop-games-costbox').html(htmls.join(""));                          
            data.sign ? popid.find('div.g-popbtn').html('<a class="btn btn-3">今日已领取</a>') : popid.find('div.g-popbtn').html('<a href="' + data.game_url + '" class="btn btn-1">开始游戏</a>');
            switchid = $('#switchGame');
            switchid.off('tap');
            data.change_count && !data.sign && switchid.on('tap', Games.switchGame);        
        },

        switchGame: function() {
            ids.pop_loading.show();                    
            $.ajax({
                type: 'POST',
                url: config.changetask,                             
                dataType: 'json',
                success: function(data) {                         
                    switch (data.r) {
                        case 0:                   
                            Games.setGame(data.curr_task);
                            ids.pop_loading.hide();
                            break;                   
                        default:
                            ids.pop_loading.hide();
                            popTip(data.rd);
                    }                   
                },
                timeout: 20000
            });  
        },

        formatNumber: function(n) {        
            return n >= 10000 ? (n >= 10000000 ? ~~(n / 10000) + '万' : n / 10000 + '万') 
                              : n;
        },

        // 丢失登录态，调用原生重写cookie
        loseSession: function(name, reloadFn) {
            var count = sessionStorage.getItem(name);
            if (!count || + count < 10) {
                count ? sessionStorage.setItem(name, + count + 1) : sessionStorage.setItem(name, 1);
                location.href = config.wtcok;
                setTimeout(reloadFn, 100);
            } else {
                popTip('网络繁忙，请稍后再试。');
            }
        },
        // 上报请求
        ajaxHand: function(opt) {       
            $.ajax({
                type: 'GET',
                url: config.hand,             
                data: {actid: Games.isAndroid ? opt.android : opt.ios, appversion: getURLP('version') || ''}, 
                dataType: 'jsonp',
                global: false,
                timeout: 20000
            });
        },
        ajaxBaiduHMT: function() {        
            window._hmt.push(['_trackEvent', $(this).data('hmt'), 'click']);          
        }
    };

    window.common = {
        action: {
            slideBack: function() {
                var url = location.href,
                    menu = url.indexOf('&menu=') !== -1 ? url.slice(url.indexOf('&menu=') + 6) : ''; 
                location.href = menu ? menu : 'crystalcmd://closeWebview/';            
            }
         }
     };

    // 设置ajax全局默认错误函数，当global=true时执行，默认true
    function dealAjaxError(a, b, c) {
        popTip('网络不稳定，请稍后再试');
    }

    function setCookie(name, value, params) {
         var sCookie = name + '=' + escape(value), // 此处编码不能用其它编码代替，以防不对分号进行编码
              p = params,
              etime;

         if (p && p.expires && p.expires !== "session") {
              etime = new window.Date();
              if (p.expires instanceof window.Date) { etime = p.expires;}
              else if (!isNaN(p.expires)) { etime.setTime(etime.getTime() + p.expires);}
              else if (p.expires === "hour") { etime.setHours(etime.getHours() + 1);}
              else if (p.expires === "day") { etime.setDate(etime.getDate() + 1);}
              else if (p.expires === "week") { etime.setDate(etime.getDate() + 7);}
              else if (p.expires === "year") { etime.setFullYear(etime.getFullYear() + 1);}
              else if (p.expires === "forever") { etime.setFullYear(etime.getFullYear() + 120);}
              else { etime = p.expires;}
              sCookie += "; expires=" + etime.toUTCString();
         }

         sCookie += (p && p.path) ? "; path=" + p.path : "; path=/";
         sCookie += (p && p.domain) ? "; domain=" + p.domain : "; domain=.xunlei.com";
         (p && p.secure) ? sCookie += "; secure=" + p.secure : null;

         window.document.cookie = sCookie;         
    }

    function getCookie(name) {
         var arrstr = document.cookie.split("; "),
             aCrumb, s;

         for (var i = 0, len = arrstr.length; i < len; i++) {
              aCrumb = arrstr[i].split("=");
              if (aCrumb[0].replace(/^\s*|\s*$/, "") === name) {
                   if (aCrumb[1]  && aCrumb[1] !== "undefined") {
                        try{
                             s = decodeURIComponent(aCrumb[1]);                                                                                          
                        }
                        catch(e) {                         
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

    function popTip(msg) {
        var popid = ids.pop_tip;
        popid.find('p.ctr').html(msg);
        ids.pops.hide();
        popid.show();
    }

    function setScale() {        
        var zoom = $(window).width() / 540;
        var winH = $(window).height();    

        $('div.loadingpage-wp, div.games, div.g-popwp').css({
            "-webkit-transform-origin": "top left",
            "-webkit-transform": "scale(" + zoom + ")",
            "height":winH / zoom
        });
        $('#loading').show();
    }

    // 给a标签添加active效果
    function setTagAActive() {
        var a = document.getElementsByTagName('a'),
            i = 0, len = a.length;

        for(; i < len; i++) {
            a[i].addEventListener('touchstart',function(){},false);
        }
    }

    function SlideImgs() {}
    SlideImgs.prototype = {
            init: function(settings) {
                    this.index = 0;
                    this.container = settings.target;
                    this.content = this.container.children().first();
                    this.timer = settings.timer || 3000;
                    this.animate = settings.animate || 500;
                    this.btn = settings.btn || null;
                    this.btns = this.btn.find('span');
                    this.list = this.content.children();
                    this.zoom = $(window).width() / 540;
                    this.step = this.list.first().width() / this.zoom;
                    this.size = this.list.length;
                    this.content.width(this.size * this.step);                
                    this.content.css({
                            left: 0,
                            position: "absolute",
                            'float': 'left'
                    });        
                    if (this.size < 2) { return ;}
                    this.bindEvent();
                    this.auto();               
            },
            touch: function(obj, trigger, fn) {
                    var move;
                    var istouch = false;
                    if (typeof trigger === "function") {
                            fn = trigger;
                    };
                    $(obj).on('touchmove', trigger, function(e) {
                            move = true;
                    }).on('touchend', trigger, function(e) {
                            e.preventDefault();
                            if (!move) {
                                    var returnvalue = fn.call(this, e, 'touch');
                                    if (returnvalue === false) {
                                            e.preventDefault();
                                            e.stopPropagation();
                                    }
                            }
                            move = false;
                    });
            },
            bindEvent: function() {
                    var _this = this;
                    var start = {},
                            istartleft = 0,
                            end = {},
                            move = false;
                    var curPos = {};
                    this.content.on('touchstart', function(e) {                            
                            start = {
                                    x: e.changedTouches[0].pageX
                            };
                            if (e.targetTouches.length === 2) {
                                    move = false;                                
                                    return false;
                            };
                            curPos = $(this).position();
                            istartleft = start.x;
                            clearInterval(_this.interval);
                    }).on('touchmove', function(e) {                    
                            if (e.targetTouches.length === 2) {
                                    return false;
                            }
                            move = true;
                            end = {
                                    x: e.changedTouches[0].pageX
                            };                        
                            if (!_this.bloom) {
                                    //只移动x轴
                                    curPos.left = curPos.left + (end.x - start.x);
                                    $(this).css({
                                            left: curPos.left
                                    });
                            } else {
                                    curPos = {
                                            left: curPos.left + (end.x - start.x)
                                    };
                                    $(this).css(curPos);
                            }
                            start = end;
                            return false;
                    }).on('touchend', function(e) {                    
                            !move && (location.href = e.target.parentNode.getAttribute('href'));
                            end = {
                                    x: e.changedTouches[0].pageX
                            };
                            var curPos = $(this).position();
                            var stopPos = {
                                    left: curPos.left + (end.x - start.x)
                            };
                            $(this).css(stopPos);
                            if (end.x > istartleft) {
                                    _this.index--;
                            } else {
                                    _this.index++;
                            }
                            _this.go();
                            move = false;
                            _this.auto();
                            return false;
                    });
                    _this.touch(_this.btn,"span",  function() {
                            clearInterval(_this.interval);
                            _this.index = $(this).index();
                            _this.go();
                            _this.auto();
                    });
            },
            changeCls: function() {
                this.btn && this.btns.removeClass('on').eq(this.index).addClass('on');
            },
            go: function() {
                    var _this = this;
                    if (_this.index >= _this.size) {
                            _this.index = _this.size - 1;
                    }
                    if (_this.index < 0) {
                            _this.index = 0;
                    }
                    var step = _this.step;
                    var left = -_this.index * step;
                    _this.content.animate({
                            left: left
                    }, _this.animate, $.proxy(_this.changeCls, _this));
            },
            auto: function() {
                    var _this = this;
                    this.interval = setInterval(function() {
                            _this.index++;
                            if (_this.index >= _this.size) {
                                    _this.index = 0;
                            }
                            _this.go();
                    }, this.timer);
            }
    };

    /* 初始化 */
    $(function() {    
        $('body').append('<iframe src="crystalcmd://settitle/?title=游戏中心" style="display:none;"/>');
        setScale();
        $(document).on('ajaxError', dealAjaxError);
        ids = (function() {
            var gamebox = $('#gameBox'),
                pop_loading = $('#pop_loading'),
                pop_sign = $('#pop_sign'),
                pops = $('div.g-pop'),
                pop_tip = $('#pop_tip');

            return {
                gamebox: gamebox,        
                pop_loading: pop_loading,
                pop_sign: pop_sign,
                pops: pops,
                pop_tip: pop_tip
            };
        })();
        Games.init();
        setTagAActive();
    });
})(Zepto, window);
