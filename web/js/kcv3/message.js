/* type = 消息通知类型
 * 1：蓝底可配置中间图，默认游戏icon
 */
var _hmt = _hmt || [];

(function ($, window) {
var document = window.document;
var location = window.location;

config = {
    clickstat: 'https://1-api-red.xunlei.com/index.php?r=stat/clickstat'
//    clickstat: 'http://1-api-red.xunlei.com/index.php?r=stat/clickstat' // test
};

var Message = {
    mesgid: getURLP('mesgid') || '0', // 消息ID
    
    init: function() {        
        $('a').on('tap', Message.toAjax);                
        $.ajax({type: 'GET', url: config.clickstat, data: {mesgid: Message.mesgid, type: 1, jsoncallback: jsonpFn}, dataType: 'jsonp'});        
    },
    
    toAjax: function() {        
        var _this = $(this),
            href = _this.data('href'),
            type = _this.data('type'),
            types = {
                0: 3, // 图片
                1: 2 // 按钮
            };
        
        $.ajax({type: 'GET', url: config.clickstat, data: {mesgid: Message.mesgid, type: types[type], jsoncallback: jsonpFn}, dataType: 'jsonp'});
        window._hmt.push(['_trackEvent', _this.data('hmt'), 'click']);   
        location.href = href;         
        return false;
    }
};

function getURLP(name) {    
    var url = window.location.search,
        reg = new RegExp('[\\?&]' + name + '=([^&]*)'),
        v = url.match(reg);
    return v === null ? null : v[1];
}

// 给a标签添加active效果
function setTagAActive() {
    var a = document.getElementsByTagName('a'),
        i = 0, len = a.length;

    for(; i < len; i++) { 
        a[i].addEventListener('touchstart',function(){},false);
    }
}

function setScale() {    
    var zoom = $(window).width() / 458;

    $("div.g-msgbox, div.g-msgbox-big").css({
        "width": window.G_type !== 3 ? "444px" : "454px",
        "height": $(window).height() / zoom,
        "zoom": 0,
        "-webkit-transform-origin": "top left",
        "-webkit-transform": "scale(" + zoom + ")"
    });
}

function jsonpFn() {}

/******************** 初始化 - BEGIN ********************/
setScale();
window.onload = setScale;
Message.init();
setTagAActive();
/******************** 初始化 - END **********************/

})(Zepto, window);
