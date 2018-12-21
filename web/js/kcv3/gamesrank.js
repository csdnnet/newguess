var _hmt = _hmt || [];
(function ($, window) {
    
var document = window.document;
var location = window.location;
var sessionStorage = window.sessionStorage;
var ids;

var config = {
    // 后台接口
    report: '/index.php?r=gamelist/report',
    getaward: '/index.php?r=gamelist/getaward',
    heropage: '/index.php?r=gamelist/heropage',
    shareurl: '/index.php?r=gamelist/shareurl',
    sharetitle: '来瞧瞧我的秘银游戏战绩单',
    sharecontext: '我在水晶矿场游戏中心的战绩实在太漂亮了！忍不住想炫耀一下~',
    shareicon: 'http://red.xunlei.com/img/kcshare/sharecode/logo.jpg',

    // 原生接口
    wtcok: 'crystalcmd://writecookie/' // 重写cookie
};

var Gamesrank = {
    richCurPage: 0,
    giftid: '',
    lastBtn: null, // 上次点击"展开""收起"对象
    init: function() {
        Gamesrank.loadInfo();
        
        ids.pop_gift.find('a.btn').on('tap', Gamesrank.getGift);
        
        $('a.close_js').on('tap', function() {
            ids.pops.hide();
        });
    },
    loadInfo: function() {
        $.ajax({
            type: 'POST',
            url: config.report,                             
            dataType: 'json',
            success: function(data) {   
                var ifPopGift;                
                switch (data.r) {
                    case 0:
                        ifPopGift = isArray(data.award_arr) ? false : true;
                        Gamesrank.setInfo(data.usr_arr);
                        Gamesrank.setGrade(data.grade_arr, data.grade_msg);
                        Gamesrank.setRanks(data);                        
                        ifPopGift && Gamesrank.setGift(data.award_arr);
                        $('#loading').hide();
                        ids.ranksbox.show();
                        ifPopGift && ids.pop_gift.show();                        
                        break;
                    case -501:
                    case 131: // useid不合法
                    case 132: // sessionid不合法
                    case 133: // origin不合法               
                        Gamesrank.loseSession('gamesr_wtcok_count', Gamesrank.loadInfo);
                        break;      
                    default:
                        popTip(data.rd);
                }                   
            },            
            timeout: 20000
        }); 
    },
    setInfo: function(info) {       
        var htmls = ['<a class="miner">',
                        '<div class="miner-photo"><img src="img/kcv3/games/' + (info.sign ? 'miner.png' : 'miner_body.png') + '" alt="" /></div>',          
                    '</a>',
                    '<div class="minner-id">',
                        getURLP('version') >= '3.1.2' ? '<em>' + getCookie('usernick') + '</em>' : '',                    
                        '<span>矿主ID：' + info.miner_id + '</span>',
                    '</div>',
                    '<div class="minner-info">',
                        '<p>今日游戏所赚秘银：' + Gamesrank.formatNumber(info.td_silver) + '</p>',
                        Gamesrank.getGamesrankStr(info.td_rank, info.td_rank_change),                                             
                    '</div>',
                    '<div class="miner-date">本页数据刷新于<br/>今日' + info.date + '</div>'
                ];
        ids.ranksbox.find('div.miner-inner').append(htmls.join(""));        
        Gamesrank.myid = info.miner_id;
    },        
    formatNumber: function(n) {        
        return n >= 10000 ? (n >= 10000000 ? ~~(n / 10000) + '万' : n / 10000 + '万') 
                          : n;
    },
    getGamesrankStr: function(rank, change) {
        if (rank === '0' || rank === '-') {
            return '<p>排行榜：暂无排行</p>';
        } else if (change === '-' || change === '0') {
            return '<p>排行榜：' + rank + '名</p>';
        } else {
            return '<p>排行榜：' + rank + '名<em>（' + change + '）</em></p>';
        }        
    }, 
    setGrade: function(list, msg) {        
        var htmls = [],
            divs = ids.ranksbox.find('div.resultbox > div'),
            len = list.length, i = 0; 
    
        if (len > 0) {            
            htmls.push('<div class="rs-tip">仅显示前4个</div>'
                        + '<ul class="rs-list">');

            for (; i < len; i++) {
                htmls.push('<li>'
                            +    '<div class="rsbox">'
                            +        '<div class="rsbox-bg" style="height:' + (list[i].rate * 100 + '%') + ';"><em>' + Gamesrank.formatNumber(list[i].value) + '</em></div>'
                            +    '</div>'
                            +    '<h3>' + list[i].name + '</h3>'
                            +'</li>');
            }
            htmls.push('</ul>'
                        + '<div class="rsbtn" id="share">'                
                        +    '<a class="btn-rs-show"><i class="i-rs-ws"></i>分享好友</a>'
                        +    '<a class="btn-rs-show"><i class="i-rs-qq"></i>分享朋友圈</a>'
                        + '</div>'
                        +'</div>');
            divs.eq(0).html(htmls.join("")).show();
            
            $('#share').find('a').on('tap', Gamesrank.toShare);
        } else {
            divs.eq(1).html('<div class="rn-text"><p>' + msg + '</p></div>').show();
        }
    },
    toShare: function() {       
        var _this = $(this),
            index = _this.index();
           
        ids.pop_loading.show();
        index === 0 ? window._hmt.push(['_trackEvent', '游戏中心_分享好友 ', 'click']) : window._hmt.push(['_trackEvent', '游戏中心_分享朋友圈 ', 'click']);
        $.ajax({
            type: 'POST',
            url: config.shareurl,                                 
            dataType: 'json',
            success: function(data) {         
                var types = [4, 1]; // 4: 好友，1：朋友圈
                switch (data.r) {
                    case 0:                                                       
                       location.href = 'crystalcmd://share2sns/?type=' + types[index] + '&title=' + encodeURIComponent(config.sharetitle) + '&context=' + encodeURIComponent(config.sharecontext) + '&icon=' + encodeURIComponent(config.shareicon) + '&img=' + encodeURIComponent(data.share_url);
                       ids.pop_loading.hide();                        
                       break;
                    case -501:
                    case 131: // useid不合法
                    case 132: // sessionid不合法
                    case 133: // origin不合法               
                        Gamesrank.loseSession('gamesr_shareurl_count', Gamesrank.share);
                        break;      
                    default:
                        popTip(data.rd);
                }                   
            },            
            timeout: 20000
        }); 
    },
    setRanks: function(data) {
        ids.ranksbox.find('div.glist').html(Gamesrank.getTotal(data.hero_all_arr) + Gamesrank.getHero(data.hero_arr));
        // init event
        $('#totalList').on('tap', 'a.page_js', Gamesrank.viewOtherTotal);
        Gamesrank.lastBtn = $('#lastBtn');
        $('#heroList').on('tap', 'span', Gamesrank.switchRank);
    },    
    getTotal: function(list) {               
        var isArr = isArray(list), // 或是数组，必是[]     
            htmls = [];
            
        !isArr && (Gamesrank.today = list.day);
        htmls = ['<div class="glist-t">',
                    '<h2 class="i-game-yx">英雄榜</h2>',
                    '<p>指数相同时活跃矿主优先</p>',
                '</div>',
                list.hero_all_mystery ? '<h3 class="i-game-tb"><i class="i-game-mystery"></i><em>' + (isArr ? '' : list.hero_all_msg) + '</em></h3>'
                                      : '<h3 class="i-game-tb2">' + (isArr ? '' : list.hero_all_msg) + '</h3>',                    
                '<div class="game-tbbox" id="totalList">',
                    Gamesrank.getTable((isArr ? [] : list.list), 0),
                    isArr ? '' : Gamesrank.getTotalPage(list),                            
                '</div>'];
        
        return htmls.join("");
    },
    getHero: function(list) {
        var i = 0, len = list.length,
            htmls = ['<ul class="glist-ul" id="heroList">'];

        for (; i < len; i++) {
            htmls.push('<li>'
                        + '<div class="glist-title">'
                        +        '<h3>' + list[i].name + '</h3>'
                        +        ( i === 0 ? '<span class="glist-unfold" id="lastBtn" data-ix="' + i + '">收起</span>' : '<span class="glist-fold" data-ix="' + i + '">展开</span>')
                        +    '</div>'
                        +  (i === 0 ? '<div class="game-tbbox">' : '<div class="game-tbbox" style="display:none;">')
                        +       Gamesrank.getTable(list[i].list, 1)
                        +   '</div>'
                        + '</li>');
        }
        htmls.push('</ul>');
        return htmls.join("");
    },
    getTable: function(item, type) { // type 0: 综合榜单， 1 单个榜单
        var htmls = [], i = 0, len = item.length,
            myid = Gamesrank.myid;
    
        htmls.push('<table class="game-tb">'
                    +    '<colgroup>'
                    +        '<col width="20%" />'
                    +        '<col width="30%" />'
                    +        '<col width="50%" />'
                    +    '</colgroup>'
                    +    '<thead>'
                    +        '<tr>'
                    +            '<th>TOP</th>'
                    +            '<th>矿主ID</th>'
                    +            '<th>' + (type ? '单个' : '综合') + '收益指数</th>'
                    +        '</tr>'
                    +    '</thead>'
                    +'<tbody>');
        
        if (len) {
            for (; i < len; i++) {
                htmls.push('<tr class="' + (myid !== item[i].miner_id ? 'game-tb-' + (i + 1) : 'game-tb-self') + '">'
                            +    '<td><i class="i-tbnum-">' + item[i].rank + '</i></td>'
                            +    '<td>' + (myid !== item[i].miner_id ? item[i].miner_id : '我自己') + '</td>'
                            +    '<td>' + item[i].value + '</td>'
                            + '</tr>');
            }
        } else {
            htmls.push('</tr><tr><td colspan="3">榜单正在生成中，请稍后查看</td></tr>');
        }
        htmls.push('</tbody> </table>');        
        return htmls.join("");
    },
    getTotalPage: function(list) {
        var htmls = [], pre = '', next = '';
        
        if (list.has_before === '0' && list.has_next === '0') return '';        
        
        pre = list.has_before !== '0' ? '<a class="btn-game-prev page_js" data-day="' + list.has_before + '">上一页</a>'
                                      : '<a class="btn-game-prev-disable">上一页</a>';       
        
        next = list.has_next !== '0' ? '<a class="btn-game-next page_js" data-day="' + list.has_next + '">下一页</a>'
                                     : '<a class="btn-game-next-disable">下一页</a>';
                
        htmls = ['<div class="game-tb-page">',
                    pre,
                    '<em>' + Gamesrank.getDayStr(list.day) + '<br/> 23：59截止</em>',
                    next,
                '</div>'];
        return htmls.join("");
    },
    getDayStr: function(s) {
        return s !== Gamesrank.today ? (s.substring(4, 6) - 0) + '月' + (s.substring(6, 8) - 0) + '日' : '今日榜';
    },
    viewOtherTotal: function() {        
        var day = $(this).data('day');
        if (!day) return;
        
        ids.pop_loading.show();
        $.ajax({
            type: 'POST',
            url: config.heropage,                     
            data: {time_id: day},
            dataType: 'json',
            success: function(data) {                        
                switch (data.r) {
                    case 0:                       
                       ids.pop_loading.hide();                       
                       $('#totalList').html(Gamesrank.getTable(data.list, 0) + Gamesrank.getTotalPage(data));                                                    
                       break;                    
                    default:
                        popTip(data.rd);
                }                   
            },            
            timeout: 20000
        });
    },
    switchRank: function() {
        var _this = $(this);

        if (_this.hasClass('glist-fold')) { // close - open           
            _this.removeClass().addClass('glist-unfold').text('收起');
            _this.parent().next().show();
                        
            if (_this.data('ix') !== Gamesrank.lastBtn.data('ix')) {
                Gamesrank.lastBtn.removeClass().addClass('glist-fold').text('展开');
                Gamesrank.lastBtn && Gamesrank.lastBtn.parent().next().hide();     
                Gamesrank.lastBtn = _this;
            }             
        } else { // open - close            
            _this.removeClass().addClass('glist-fold').text('展开');
            _this.parent().next().hide();            
        }             
    },
    setGift: function(data) {       
        ids.pop_gift.find('div.g-pop-txt').html('<p class="games-poptext">' + data.msg + '</p>');
        Gamesrank.giftid = data.id;
    },
    getGift: function() {
        ids.pop_loading.show();
        $.ajax({
            type: 'POST',
            url: config.getaward,                     
            data: {id: Gamesrank.giftid},
            dataType: 'json',
            success: function(data) {                        
                switch (data.r) {
                    case 0:                       
                       ids.pop_loading.hide();
                       ids.pop_gift.hide();
                       $('#addSilver').html('+' + data.silver).show();                                                             
                       location.href = 'crystalcmd://changesilver/?dec=0&add=' + data.silver;
                       break;
                    case -501:
                    case 131: // useid不合法
                    case 132: // sessionid不合法
                    case 133: // origin不合法               
                        Gamesrank.loseSession('gamesr_wtcok_count', Gamesrank.loadInfo);
                        break;      
                    default:
                        popTip(data.rd);
                }                   
            },            
            timeout: 20000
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
            popTip('网络繁忙，请稍后再试。');
        }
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
 
 function isArray(obj) {
     return window.Object.prototype.toString.call(obj) === '[object Array]';
 }

// 设置ajax全局默认错误函数，当global=true时执行，默认true
function dealAjaxError() {
    popTip('网络不稳定，请稍后再试');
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
    var zoom = $(window).width() / 540,
        winH = $(window).height();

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

/************ 初始化 - BEGIN ************/
$('body').append('<iframe src="crystalcmd://settitle/?title=战绩单" style="display:none;"/>');
setScale();
$(document).on('ajaxError', dealAjaxError);
ids = (function() {
    var ranksbox = $('#ranksBox'),
        ranks = ranksbox.find('div.glist'),
        richrank = ranks.eq(0),
        herorank = ranks.eq(1),        
        pop_loading = $('#pop_loading'),
        pop_gift = $('#pop_gift'),
        pops = $('div.g-pop'),
        pop_tip = $('#pop_tip');

    return {
        ranksbox: ranksbox,
        richrank: richrank,
        herorank: herorank,   
        pop_loading: pop_loading,
        pop_gift: pop_gift,
        pops: pops,
        pop_tip: pop_tip
    };
})();
Gamesrank.init();
setTagAActive();
/************ 初始化 - END ************/
})(Zepto, window);
