document.domain !== '10.10.159.33' && (document.domain = "xunlei.com");

(function ($, window) {
var document = window.document;
var location = window.location;
var sessionStorage = window.sessionStorage;
var ids;

var config = {
    // 后台接口
    info: '/index.php?r=trafficcrowfunding/info',
    buylist: '/index.php?r=trafficcrowfunding/buylist',
    buypackage: '/index.php?r=trafficcrowfunding/buypackage',
    salelist: '/index.php?r=trafficcrowfunding/salelist',
    querypackageprice: '/index.php?r=trafficcrowfunding/querypackageprice',
    salepackage: '/index.php?r=trafficcrowfunding/salepackage',
    setnotshowrule: '/index.php?r=trafficcrowfunding/setnotshowrule',
    
//    info: '/qin/rentkjRtn.php?r=info',
//    buylist: '/qin/rentkjRtn.php?r=buylist',
//    buypackage: '/qin/rentkjRtn.php?r=buypackage',
//    salelist: '/qin/rentkjRtn.php?r=salelist',
//    querypackageprice: '/qin/rentkjRtn.php?r=querypackageprice',
//    salepackage: '/qin/rentkjRtn.php?r=salepackage',
    
    pay: 'https://1-api-red.xunlei.com/?r=kcv3/pay',
    //pay: 'http://1-api-red.xunlei.com/?r=kcv3/pay', // test

    // 原生接口
    wtcok: 'crystalcmd://writecookie/', // 重写cookie
    changesilver: 'crystalcmd://changesilver/',
    openbx: 'crystalcmd://openBx/' // 水晶动画
};

var Rentkj = {  
    titles: ['流量众筹', '购买', '出售'],
    tab: 0, // 0主界面，1购买界面，2出售界面    
    page: 0, 
    startId: -1, // 起始id
    ifTapMore: false, 
    kjid: '', // 矿机编号
    buyid: '', // 购买编号    
    goodsCount: 0, // 商品数量（供删除使用）
    goodsObj: null, // 商品对象（供删除使用）
    silver: 0, 
    
    init: function() {               
        Rentkj.loadInfo();
        
        $('#viewRule').on('tap', function(){
            $('#pop_rule').show();
        });
        
        /* 买 */
        $('#go').on('tap', Rentkj.go);        
        
        ids.buylist.on('tap', Rentkj.buy);
        
        ids.buymore.on('tap', Rentkj.buyMore);
        
        ids.pop_confirm_buy.find('a.ok_buy_js').on('tap', Rentkj.okBuy);
        
        ids.pop_buy_success.find('a').on('tap', Rentkj.closeBuySuccess);
        
        /* 卖 */
        $('#get').on('tap', Rentkj.get);        
        
        ids.selllist.on('tap', Rentkj.sell);
        
        ids.sellmore.on('tap', Rentkj.sellMore);
        
        ids.pop_confirm_sell.find('a.ok_sell_js').on('tap', Rentkj.okSell);
        
        $('a.go_js').on('tap', Rentkj.goBuy);
        
        ids.pop_sell_success.find('a').on('tap', Rentkj.closeSellSuccess);        
        
        $('a.close_js').on('tap', function() {
            $('div.pop_js').hide();            
        }); 
        
        // 充值
        Pay.init($('a.pay_btn_js'), Rentkj.paySuccessCallFn, null, {closeFn: Rentkj.closePayFn});
    },
    
    loadInfo: function() {
        $.ajax({
            type: 'POST',
            url: config.info,                             
            dataType: 'json',
            success: function(data) {         
                var id;
                
                switch (data.r) {
                    case 0:                        
                        id = ids.rentkjbox;
                        id.find('div.cloud-users em').text(data.user_count); // 在线用户数
                        $('#numX').html(data.act_msg); // 期数提示
                        id.find('p.today_js').text(data.td_left_GB); // 今日可购买的流量
                        id.find('p.rent_js').text(data.user_package_GB); // 可出售流量包        
                        +data.show_rule && Rentkj.showRule();                        
                        ids.loading.hide();                           
                        ids.rentkjbox.show();           
                        Rentkj.silver = data.account_silver;
                        break;                    
                    case -501:
                    case 131: // useid不合法
                    case 132: // sessionid不合法
                    case 133: // origin不合法               
                        Rentkj.loseSession('rentkj_relogin_count', Rentkj.loadInfo);
                        break;
                    default:
                        popTip(data.rd);
                }                   
            },
            timeout: 30000
        });       
    },       
    
    showRule: function() {        
        $('#pop_rule').show();
        $.ajax({
            type: 'POST',
            url: config.setnotshowrule,                             
            dataType: 'json', 
            global: false, 
            timeout: 30000
        });        
    },
    
    go: function() {
        Rentkj.tab = 1;
        Rentkj.page = 0;
        Rentkj.startId = -1;
        Rentkj.ifTapMore = false;
        Rentkj.goodsCount = 0;
        location.href = 'crystalcmd://settitle/?title=' + Rentkj.titles[1];
        Rentkj.loadBuyList();
    },
    
    buyMore: function() {
        Rentkj.ifTapMore = true;
        Rentkj.loadBuyList();
    },
    
    loadBuyList: function() {                   
        ids.pop_loading.show();
        $.ajax({
            type: 'POST',
            url: config.buylist,        
            data: {page: Rentkj.page, start_id: Rentkj.startId},
            dataType: 'json',
            success: function(data) {
                switch (+data.r) {
                    case 0:                    
                        Rentkj.setBuyList(data);                     
                        ids.pop_loading.hide();   
                        ids.rentkjbox.hide();
                        ids.buybox.show();         
                        Rentkj.startId = data.start_id;
                        break;                             
                    default:                        
                        popTip(data.rd);
                }                   
            },
            timeout: 30000
        });  
    },
    
    setBuyList: function(data) {
        var htmls = [], i = 0, _list = data.list, 
            len = _list.length;    

        for (; i < len; i++) {
            htmls[i] = '<li>'
                        +    '<div class="c-s-pic">'
                        +        '<img src="img/kcv3/rentkj/c_s3.png" alt="" />'
                        +        '<span>' + _list[i].traffic_GB + '</span>'
                        +    '</div>'
                        +    '<h1>' + _list[i].pack_id + '</h1>'
                        +    '<div class="c-s-txt">'
                        +        '<p>矿机：' + _list[i].cm_msg + '</p>'
                        +        '<p>市场价值：' + _list[i].pdc_cryst + '</p>'
                        +    '</div>'
                        +    '<a class="btn btn-1" data-info="' + _list[i].pack_id + '|' + _list[i].cost_silver + '">' + Rentkj.formatNumber(_list[i].cost_silver) + '秘银</a>'
                        + '</li>';
        }        
        Rentkj.ifTapMore ? ids.buylist.append(htmls.join("")) : ids.buylist.html(htmls.join(""));
        if (+data.has_next) {
            ids.buymore.show();
            Rentkj.page += 1;
        } else {
            ids.buymore.hide();
        }        
        Rentkj.goodsCount += len;
    },
    
    buy: function(e) {
        var src = e.target,
            infos = [];
        
        if (src.nodeName.toLowerCase() === 'a') {
            infos = $(src).data('info').split('|');
            if (Rentkj.silver >= +infos[1]) {
                Rentkj.kjid = infos[0];
                ids.pop_confirm_buy.show();
                Rentkj.goodsObj = $(src).parent();                
            } else {
                $('#pop_nomoney').show();
            }
        }
    },
    
    okBuy: function() {        
        ids.pop_confirm_buy.hide();
        ids.pop_loading.show();
        $.ajax({
            type: 'POST',
            url: config.buypackage,               
            data: {pack_id: Rentkj.kjid},
            dataType: 'json',
            success: function(data) {
                switch (+data.r) {
                    case 0:                                                               
                        ids.pop_loading.hide();                           
                        $('#pop_buy_success').show();
                        Rentkj.silver -= +data.cost_silver;
                        location.href = config.changesilver + '?dec=' + data.cost_silver + '&add=0';                        
                        break;       
                    case 10600: // 秘银余额不足
                        ids.pop_loading.hide();
                        $('#pop_nomoney').show();
                        break;
                    default:                        
                        popTip(data.rd);
                }                   
            },
            timeout: 30000
        });
    },    
    
    closeBuySuccess: function() {
        ids.pop_buy_success.hide();
        Rentkj.goodsCount -= 1;
        if (Rentkj.goodsCount) {
            Rentkj.goodsObj.remove();
        } else {            
            Rentkj.loadBuyList();
        }
    },
    
    get: function() {
        Rentkj.tab = 2;
        Rentkj.page = 0;
        Rentkj.ifTapMore = false;
        Rentkj.goodsCount = 0;
        location.href = 'crystalcmd://settitle/?title=' + Rentkj.titles[2];
        Rentkj.loadSellList();
    },
    
    sellMore: function() {
        Rentkj.ifTapMore = true;
        Rentkj.loadSellList();
    },
    
    loadSellList: function() {                   
        ids.pop_loading.show();
        $.ajax({
            type: 'POST',
            url: config.salelist,          
            data: {page: Rentkj.page},
            dataType: 'json',
            success: function(data) {
                var listLen;
                switch (+data.r) {
                    case 0:             
                        listLen = data.list.length;
                        listLen !== 0 && Rentkj.setSellList(data);                     
                        ids.pop_loading.hide();   
                        ids.rentkjbox.hide();
                        ids.buybox.hide();
                        if (listLen !== 0) {                            
                            ids.sellbox.show();
                        } else {
                            ids.sellbox.hide();
                            ids.sellnobox.show();
                        }
                        break;                             
                    default:                        
                        popTip(data.rd);
                }                   
            },
            timeout: 30000
        });  
    },
    
    setSellList: function(data) {
        var htmls = [], i = 0, _list = data.list, 
            len = _list.length;    

        for (; i < len; i++) {
            htmls[i] = '<li>'
                        +    '<div class="c-s-pic">'
                        +        '<img src="img/kcv3/rentkj/c_s4.png" alt="" />'
                        +        '<span>' + _list[i].traffic_GB + '</span>'
                        +    '</div>'
                        +    '<h1>' + _list[i].pack_id + '</h1>'
                        +    '<div class="c-s-txt">'
                        +        '<p>矿机：' + _list[i].cm_msg + '</p>'
                        +        '<p>市场价值：' + _list[i].pdc_cryst + '</p>'
                        +    '</div>'
                        +    '<a class="btn btn-1" data-info="' + _list[i].buy_id + '">出 售</a>'
                        + '</li>';
        }
        Rentkj.ifTapMore ? ids.selllist.append(htmls.join("")) : ids.selllist.html(htmls.join(""));        
        if (+data.has_next) {
            ids.sellmore.show();
            Rentkj.page += 1;
        } else {
            ids.sellmore.hide();
        }
        Rentkj.goodsCount += len;
    },
    
    sell: function(e) {       
        var src = e.target;
        
        if (src.nodeName.toLowerCase() === 'a') {
            Rentkj.buyid = $(src).data('info');
            Rentkj.loadPrice();
            Rentkj.goodsObj = $(src).parent();
        }
    },
    
    loadPrice: function() {
        var tipStart = window.Date.now();
        ids.pop_sell_loading.show();
        $.ajax({
            type: 'POST',
            url: config.querypackageprice,  
            data: {buy_id: Rentkj.buyid},
            dataType: 'json',
            success: function(data) {
                var tipEnd;
                
                switch (+data.r) {
                    case 0:                                                               
                        tipEnd = window.Date.now() - tipStart;
                        if (tipEnd < 1000) {
                            setTimeout(function() {
                                Rentkj.popConfirmSell(data.pdc_cryst);                                
                            }, 1000 - tipEnd);
                        } else {
                            Rentkj.popConfirmSell(data.pdc_cryst);
                        }                        
                        break;                           
                    default:                        
                        popTip(data.rd);
                }                   
            },
            timeout: 30000
        });
    },
    
    popConfirmSell: function(cryst) {
        var popid = ids.pop_confirm_sell;
        popid.find('em').text(Rentkj.formatNumber(cryst));
        ids.pop_sell_loading.hide();
        popid.show();
    },
    
    okSell: function() {        
        ids.pop_confirm_sell.hide();
        ids.pop_loading.show();
        $.ajax({
            type: 'POST',
            url: config.salepackage,    
            data: {buy_id: Rentkj.buyid},
            dataType: 'json',
            success: function(data) {
                var successid = ids.pop_sell_success;
                switch (+data.r) {
                    case 0:                                                               
                        ids.pop_loading.hide();       
                        successid.find('em').text(Rentkj.formatNumber(data.pdc_cryst));
                        successid.show();
                        location.href = config.openbx + '?deccrystal=0&crystalcount=' + data.pdc_cryst;
                        break;                           
                    default:                        
                        popTip(data.rd);
                }                   
            },
            timeout: 30000
        });
    }, 
    
    goBuy: function() {
        ids.sellnobox.hide();
        $('#go').trigger('tap');
    },
    
    closeSellSuccess: function() {
        ids.pop_sell_success.hide();
        Rentkj.goodsCount -= 1;
        if (Rentkj.goodsCount) {
            Rentkj.goodsObj.remove();
        } else {            
            Rentkj.loadSellList();
        }
    },
    
    formatNumber: function(n) {        
        return n >= 10000 ? n / 10000 + 'W': n;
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
    
    paySuccessCallFn: function(p) {       
        $('#pop_nomoney').hide();        
        p.silver && (Rentkj.silver += p.silver);
    },
    
    closePayFn: function() {
        $('#pop_nomoney').hide();        
    }
};

/**
  * @desc  充值组件
  * @param {Zepto}    btnId  (必需)调用页面(A) - 充值Rentkj按钮对象
  * @param {Function} callFn [可选]充值组件 - 页面支付成功回调函数，更新A 数据。带参数({silver:秘银数量, diamond: 钻石数量});                                       
  * @param {Function} wxFn   [可选]充值组件 - 微信支付成功回调函数，更新A 数据。带参数(diamond) // diamond 钻石数量  
  * @param {Object}   p      [可选]json 参数列表。可选参数 {closeFn: // 关闭充值组件回调函数}
  * @example  Pay.init($('a.pay_btn_js'), Raider.paySuccessCallFn, Raider.paySuccessWxFn, {closeFn: Pay.closePayFn});
  */
var Pay = {        
        init: function(btnId, callFn, wxFn, p) {
            // 绑定“充值Rentkj按钮”事件
            btnId.on('tap', Pay.__popPay);
            
            // 定义支付成功回调函数
            Pay.__doSuccesCallFn(callFn);
            Pay.__doSuccessWxFn(wxFn);
            
            // 为 Pay类新增方法
            p && typeof p.closeFn !== 'undefined' && Pay.__closeFn(p.closeFn);
        },
	// 打开充值弹窗
	__popPay: function() {
            var pop_pay = $('#pop_iframe_pay');
            pop_pay.find('iframe').attr('src',  config.pay + '&tab=' + $(this).data('type') + '&srcid=11');                                    
            pop_pay.show();                        
            return false;
	},
        // 页面支付成功回调函数
        __doSuccesCallFn: function(fn) {
            window.PaySuccessCallFn = function(p) {
                typeof fn === 'function' && fn(p);                
            };
        },        
        // 微信支付成功回调函数
        __doSuccessWxFn: function(fn) {
            window.PaySuccessWxFn = function(diamond) {
                 typeof fn === 'function' && fn(diamond);
                 
                 // 更新充值组件数据
                $('#pop_iframe_pay').find('iframe')[0].contentWindow.PaySuccessWxFn(diamond);
            };
        },
        // 关闭充值组件回调函数
        __closeFn: function(fn) {
            window.PayCloseFn = function() {
                typeof fn === 'function' && fn();                
            };
        }        
};

window.common = {
    action: {
        slideBack: function() {
            var url, menu;
                       
            switch(Rentkj.tab) {
                case 0:
                    url = location.href;
                    menu = url.indexOf('&menu=') !== -1 ? url.slice(url.indexOf('&menu=') + 6) : ''; 
                    location.href = menu ? menu : 'crystalcmd://closeWebview/';     
                    break;
                case 1:
                case 2:                    
                    ids.pops.hide();
                    ids.loading.show();
                    Rentkj.tab = 0;
                    Rentkj.loadInfo();
                    break;
            }                 
        }
     }
 };

// 设置ajax全局默认错误函数，当global=true时执行，默认true
function dealAjaxError() {
    ids.pops.hide();
    popTip('网络不稳定，请稍后再试');
}

function popTip(msg) {
    var popid = ids.pop_tip;
    popid.find('p.ctr').html(msg);
    ids.pop_loading.hide();
    popid.show();
}

function setScale() {
    var zoom = $(window).width() / 540,
        winH = $(window).height();

    $('div.loadingpage-wp, div.cloud, div.g-popwp').css({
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
$('body').append('<iframe src="crystalcmd://settitle/?title=' + Rentkj.titles[0] + '" style="display:none;"/>');
setScale();
$(document).on('ajaxError', dealAjaxError);
ids = (function() {
    var loading = $('#loading'),
        rentkjbox = $('#rentkjBox'),
        buybox = $('#buyBox'),
        buylist = $('#buyList'),
        buymore = $('#buyMore'),
        sellbox = $('#sellBox'),
        selllist = $('#sellList'),
        sellmore = $('#sellMore'),
        sellnobox = $('#sellNoBox'),
        pop_rule = $('#pop_rule'),
        pop_loading = $('#pop_loading'),
        pop_tip = $('#pop_tip'),
        pop_confirm_buy = $('#pop_confirm_buy'),
        pop_sell_loading = $('#pop_sell_loading'),
        pop_confirm_sell = $('#pop_confirm_sell'),
        pop_buy_success = $('#pop_buy_success'),
        pop_sell_success = $('#pop_sell_success'),
        pops = $('div.g-pop');

    return {
        loading: loading,
        rentkjbox: rentkjbox,        
        buybox: buybox,
        buylist: buylist,
        buymore: buymore,
        sellbox: sellbox,
        selllist: selllist,
        sellmore: sellmore,
        sellnobox: sellnobox,
        pop_rule: pop_rule,
        pop_loading: pop_loading,
        pop_tip: pop_tip,
        pop_confirm_buy: pop_confirm_buy,
        pop_sell_loading: pop_sell_loading,
        pop_confirm_sell: pop_confirm_sell,
        pop_buy_success: pop_buy_success,
        pop_sell_success: pop_sell_success,
        pops: pops
    };
})();
Rentkj.init();
setTagAActive();
/************ 初始化 - END ************/
})(Zepto, window);
