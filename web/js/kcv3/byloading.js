;(function ($, window, document) {   
    var location = window.location;
    var sessionStorage = window.sessionStorage;

    var config = {
        // 后台接口
        getsid: 'http://open-red.xunlei.com/index.php?r=account/getSid',

        // 原生接口
        wtcok: 'crystalcmd://writecookie/'
    };
    
    var games = {              
        //1: {title: '斗地主', jumpurl: 'http://h5.boyaa.com/ddz/pf/bypass/'}
        1: {title: '斗地主', jumpurl: 'http://172.20.107.142/ddz/pf/xunlei/'}
    };

    var Byloading = {        
        game: getURLParam('game'),

        init: function() {           
            Byloading.ajaxSid();

            $('#redo').on('tap', function() {
                location.reload();
            });
        },

        ajaxSid: function() {            
            $.ajax({
                type: 'GET',
                url: config.getsid,         
                data: {who: 2}, 
                dataType: 'jsonp',
                jsonp: 'jsoncallback',
                success: function(data) {
                    var url;
                    switch (data.r) {
                        case 0:
                            url = games[Byloading.game]['jumpurl'];
                            url = url + (url.indexOf('?') !== -1 ? '&sid=' + window.encodeURIComponent(data.sid) : '?sid=' + window.encodeURIComponent(data.sid));                                                                                
                            location.href = url;
                            break;
                        case -501:
                        case 131: // useid不合法
                        case 132: // sessionid不合法
                        case 133: // origin不合法               
                            Byloading.loseSession('byloading_relogin_count', Byloading.ajaxSid);
                            break;
                        default:
                            Byloading.ajaxError();
                    }                   
                },
                timeout: 10000
            });       
        },       

        // 丢失登录态，调用原生重写cookie
        loseSession: function(name, reloadFn) {
            var count = sessionStorage.getItem(name);
            if (!count || + count < 10) {
                count ? sessionStorage.setItem(name, + count + 1) : sessionStorage.setItem(name, 1);
                location.href = config.wtcok;
                setTimeout(reloadFn, 100);
            } else {
                Byloading.ajaxError();
            }
        },

        ajaxError: function() {           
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
        Byloading.ajaxError();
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
        $('body').append('<iframe src="crystalcmd://settitle/?title=' + games[Byloading['game']]['title'] + '" style="display:none;"/>');
        $(document).on('ajaxError', dealAjaxError);       
        Byloading.init();    
        setTagAActive();
    });
})(Zepto, window, document);
