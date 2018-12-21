;(function ($, window, document) {   
    var location = window.location;
    var Math = window.Math;
    var Date = window.Date;
    var sessionStorage = window.sessionStorage;
    var ids;

    var config = {
        // 后台接口
        getsid: 'http://open-red.xunlei.com/index.php?r=account/getSid',

        // 原生接口
        wtcok: 'crystalcmd://writecookie/'                
    };
    
    var games = {              
        1: {title: '宝石猜猜', jumpurl: 'http://game.20130123.com/?r=guessjewel/jewel/gemQuizPre'},
		2: {title: '宝石猜猜网络版', jumpurl: 'http://60.29.255.68:8085/?r=guessjewelsliver/jewel/GemQuizSlv'},
        3: {title: '幸运挖宝箱', jumpurl: 'http://60.29.255.68:8085/?r=guessluckybox/jewel/luckybox'}    
    };

    var Zxloading = {
        speed: 0, 
        totalTime: 0,
        barTimer: null,
        ajaxErrorFlag: false,
        game: getURLParam('game'),

        init: function() {
           Zxloading.beginTime = (new Date()).getTime();
           Zxloading.barTimer = setInterval(function() {          
                    var radm = ~~(Math.random() * 10);    
                    if (Zxloading.speed + radm > 99 || Zxloading.ajaxErrorFlag) {
                        clearInterval(Zxloading.barTimer);                                                      
                    } else {
                        Zxloading.speed += radm;   
                        ids.bar1.attr('style', 'width: ' + Zxloading.speed + '%');
                        ids.bar2.text(Zxloading.speed + '%');
                    }
                    Zxloading.totalTime = (new Date()).getTime() - Zxloading.beginTime;
            }, 80);

            Zxloading.ajaxSid();

            $('#redo').on('tap', function() {
                location.reload();
            });
        },

        ajaxSid: function() {
            var a = (new Date()).getTime();
            $.ajax({
                type: 'GET',
                url: config.getsid,         
                data: {who: 1}, 
                dataType: 'jsonp',
                jsonp: 'jsoncallback',
                success: function(data) {
                    var leftTime = 0;
                    switch (data.r) {
                        case 0:
                            leftTime = 1600 - Zxloading.totalTime;                        
                            if (leftTime > 0) {
                                setTimeout(function() {
                                        clearInterval(Zxloading.barTimer);
                                        Zxloading.setBarFinished(data.sid);
                                },leftTime);
                            } else {
                                Zxloading.setBarFinished(data.sid);
                            }
                            break;
                        case -501:
                        case 131: // useid不合法
                        case 132: // sessionid不合法
                        case 133: // origin不合法               
                            Zxloading.loseSession('zxloading_relogin_count', Zxloading.ajaxSid);
                            break;
                        default:
                            Zxloading.ajaxError();
                    }                   
                },
                timeout: 10000
            });       
        },

        setBarFinished: function(sid) {        
            var url = games[Zxloading.game]['jumpurl'];
            url = url + (url.indexOf('?') !== -1 ? '&sid=' + window.encodeURIComponent(sid) : '?sid=' + window.encodeURIComponent(sid));
            ids.bar1.attr('style', 'width:100%');
            ids.bar2.text('100%');            
            location.href = url;
        },

        // 丢失登录态，调用原生重写cookie
        loseSession: function(name, reloadFn) {
            var count = sessionStorage.getItem(name);
            if (!count || + count < 10) {
                count ? sessionStorage.setItem(name, + count + 1) : sessionStorage.setItem(name, 1);
                location.href = config.wtcok;
                setTimeout(reloadFn, 100);
            } else {
                Zxloading.ajaxError();
            }
        },

        ajaxError: function() {
            Zxloading.ajaxErrorFlag = true;
            $('#error').show();        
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
    function dealAjaxError() {
        Zxloading.ajaxError();
    }

    function getURLParam(name) {
        var url = location.search,
            reg = new RegExp('[\\?&]' + name + '=([^&]*)'),
            v = url.match(reg);
        return v === null ? null : v[1];
    }


    function setScale() {
        var zoom = $(window).width() / 540,
            winH = $(window).height();

        $('div.loadingpage').css({
            "-webkit-transform-origin": "top left",
            "-webkit-transform": "scale(" + zoom + ")",
            "height":winH / zoom
        }).show();
    }

    // 给a标签添加active效果
    function setTagAActive() {
        var a = document.getElementsByTagName('a'),
            i = 0, len = a.length;

        for(; i < len; i++) {
            a[i].addEventListener('touchstart',function(){},false);
        }
    }

    /* 初始化 */
    $(function() {
        setScale();        
        $('body').append('<iframe src="crystalcmd://settitle/?title=' + games[Zxloading['game']]['title'] + '" style="display:none;"/>');

        $(document).on('ajaxError', dealAjaxError);

        ids = (function() {
            return {
                bar1: $('#bar1'),
                bar2: $('#bar2')
            };
        })();

        Zxloading.init();    
        setTagAActive();
    });
})(Zepto, window, document);
