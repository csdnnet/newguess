
(
    function(){
    	// 设置缩放
        var zoom = $(window).width() / 540;
        var winH = $(window).height();

        $('div.exc').css({
            "display": "-webkit-box",
        	"-webkit-transform-origin": "top left",
            "-webkit-transform": "scale(" + zoom + ")",
            "height":winH / zoom
        });

        $('div.g-popwp').css({
            "-webkit-transform-origin": "left top",
            "-webkit-transform": "scale(" + zoom + ")",
            "height":winH / zoom
        }).show();
    }

)();

$(function(){

    var oPop = $('.g-pop'),//全部弹窗
        oTips = oPop.eq(1),//信息提示窗口
        oTipsTxt = oTips.find('.exc-pop-txt'),
        oLoading = oPop.eq(4);//loading
    var oMsg = $('aside > ul'),//小黄条
        oMyslv = $('.numbox > span'),//我的秘银
        oShd = $('.bd-tit').find('h1'),
        oList = $('section > ul');//商场清单

    //****************************************//
    //关闭本窗口
    $('._cls').on('tap', function(){
        $(this).parent().parent().parent().parent().hide();
    });
    $('.g-close').on('touchend', function(e){
        e.preventDefault();
        $(this).parent().parent().parent().hide();
    });

    //规则链接
    $('.rule').on('tap', function(){
        oPop.eq(0).show();
    });

    //****************************************//
    //获得cookie
    function getCookie(name){
        var reg = new RegExp("(?:^|)" + name + "=([^;]*)(?:;|$)", "gi");
        if(reg.test(document.cookie)){
            return decodeURIComponent(RegExp['$1']);
        }else{
            return null;
        }
    }

    //设置cookie
    function setCookie(name, value, day, detail) {
        var today = nowDate = new Date();
        if (day) {
            nowDate.setTime(today.getTime() + 1000 * 60 * 60 * 24 * day);
        } else {
            if(detail.m && detail.d){
                nowDate.setMonth(detail.m);
                nowDate.setDate(detail.d);
            }
            nowDate.setHours(23);
            nowDate.setMinutes(59);
            nowDate.setSeconds(59);
        }

        document.cookie = name + "=" + escape(value) + "; expires=" + nowDate.toUTCString() + "; path=/";
    }

    //展示错误提示
    //cls => f25 font-siz 25px；
    function showTips(head, body, cls){
        oTipsTxt.html('<h1 class="' + cls + '">' + head + '</h1> <p>' + body + '</p>');
        oTips.show();
    }

    //loading 弹窗
    function showLoading(txt){
        oLoading.find('.g-pop-loading').html(txt + '<span>.</span><span>.</span><span>.</span>');
        oLoading.show();
    }

    //格式化秘银展示
    function formatSilver(res, txt) {
        var iRes = Number(res);
        txt = (typeof txt !== 'undefined' ? txt : '');
        return (iRes >= 10000) ? parseInt(iRes / 10000) + txt + '万' : iRes;
    }

    //复写cookie
    function reSetCookie(name, callback) {
        var count = sessionStorage.getItem(name);
        if (!count || +count < 10) {
            count ? sessionStorage.setItem(name, +count + 1) : sessionStorage.setItem(name, 1);
            location.href = 'crystalcmd://writecookie/';
            if (callback) setTimeout(callback, 100);
        } else {
            sessionStorage.setItem(name, 0);
            showLoading('网络不稳定，正在重试');
            if (callback) setTimeout(callback, 20000);
        }
    }

    //获取
    function getList(){
        $.ajax({
            url: './?r=app/shoppingmall/info',
            type: 'POST',
            dataType: 'json',
            // data: {param1: 'value1'},
            success: function(data){
                if(data.r == 0){
                    var aDate = data.end_time.match(/\d{1,4}[:年]\d{1,2}[:月]\d{1,2}日?/g) || ['' ,''];
                    //导航部分
                    oMyslv.text('秘银：' + formatSilver(data.silver));
                    oShd.text('限时秘银兑奖：第' + data.act_id + '期（' + aDate[0] + '截止）');
                    //渲染商品列表
                    if(data.list.length > 0){//未删除原始商品列表
                        for (var i = 0; i < data.list.length; i++) {
                            oList.append(goods(data.list[i], data.is_open));
                        }

                        $('.btn-pro').off()
                        .on('tap', function(){
                             if(!$(this).hasClass('btn-pro-disable')){
                                var iStage = oShd.text().match(/\d+/);//期数
                                if(iStage) {
                                    var oSorce = $(this).parent().find('.propic'),
                                       sHtml = '<span class="exc-pop-pic">' + oSorce.html() + '</span>' + oSorce.find('img').attr('alt');
                                    oPop.eq(2).find('.exc-pop-txt> p').html(sHtml);
                                    //更新抽中弹窗中的图片路径
                                    exGoods({act_id: iStage[0], pdc_id: $(this).data('id')}, $(this).parent());//兑换商品
                                }else{
                                    //期数不对
                                }
                             }
                        })
                    }

                }else{
                    if(data.r == -501 || data.r == 132){
                        reSetCookie('slvmallmain', getList);
                    }else{
                        showTips(data.rd, '', 'f25');
                    }
                }
                oLoading.hide();
            },
            error: function(){
                showTips('网络繁忙，请稍候再试。', '', 'f25');
                oLoading.hide();
            }
        });
    }

    //获取当前秘银
    //除cookie丢失外，其它错误不处理
    function getSilver(){
        $.ajax({
            url: './?r=app/shoppingmall/info',
            type: 'POST',
            dataType: 'json',
            // data: {param1: 'value1'},
            success: function(data){
                if(data.r == 0){
                    //导航部分
                    oMyslv.text('秘银：' + formatSilver(data.silver));
                }else{
                    if(data.r == -501 || data.r == 132){
                        reSetCookie('slvmallmain', getList);
                    }
                }
            }
        });
    }

    //具体单个商品
    function goods(list, sts){
        return '<li> <div class="probox"> <div class="propic"> <img src="' + (list.pic ? ('/img/kcv3/slvmall/' + list.pic) :'') + '" alt="' + list.name + '"> </div> <h1>' + list.name + '</h1> <p>' + list.left + '</p> <a data-id="' + list.pdc_id + '" class="' + (sts==1 ? (list.left != '缺货' ? 'btn-pro' : 'btn-pro btn-pro-disable') : 'btn-pro btn-pro-disable') + '">' + formatSilver(list.cost_silver) + '秘银</a> </div> </li>';
    }

    //商品兑换
    function exGoods(msg, obj){
        showLoading('兑换中，请稍后');
        $.ajax({
            url: '.?r=app/shoppingmall/exchange',
            type: 'POST',
            dataType: 'json',
            data: msg,
            success: function(data){
                if (data.r == 0){
                    obj.find('p').text(data.left);
                    //导航部分
                    oMyslv.text('秘银：' + formatSilver(data.silver));
                    if(data.left == '缺货'){
                        obj.find('a').addClass('btn-pro-disable');
                    }
                    oPop.eq(2).show();
                } else if(data.r == 20402){
                    //奖品已被兑完
                    showTips('来晚了，该奖品已被抽完。', '本次操作秘银已返还至您的账户', 'f25');
                }  else if(data.r == 10600){
                    //余额不足
                    oPop.eq(3).show();
                }  else if(data.r == 20401){
                    //本期已结束
                    showTips('来晚了，本期已结束。', '本次操作秘银已返还至您的账户', 'f25');
                } else{
                    showTips(data.rd, '', 'f25');
                }
                oLoading.hide();
            },
            error: function(){
                oLoading.hide();
                showTips('网络繁忙，请稍后再试。', '', 'f25');
            }
        });
    }

    //小黄条
    function runingMsg(){
        $.ajax({
            url: '.?r=app/shoppingmall/msg',
            type: 'POST',
            dataType: 'json',
            // data: {param1: 'value1'},
            success: function(data){
                if(data.r == 0){
                    oMsg.children().remove();
                    for (var i = 0; i < data.list.length; i++) {
                        oMsg.append("<li>" + data.list[i] + "</li>");
                    }
                    if(data.list.length > 0){
                        //小黄条滚动效果 && 非无缝滚动
                        var iBoxWidth = oMsg.parent().width(),
                            iTotWidth = oMsg.width();
                        var iTotTime = (iTotWidth/iBoxWidth*6).toFixed(1),
                            iStart = ((iBoxWidth/iTotWidth).toFixed(2)*100);
                        $('head').append('<style type="text/css">'+
                            '.sn-left{ -webkit-animation:left ' + iTotTime + 's linear infinite both;}'+
                            '@-webkit-keyframes left{'+
                                '0%{ -webkit-transform:translateX(' + iStart + '%);}'+
                                '100%{ -webkit-transform:translateX(-100%);}'+
                            '}'+
                            '</style>');
                    }
                }else{
                    if(data.r == -501 || data.r == 132){
                        reSetCookie('slvmallmain', runingMsg);
                    }else{
                        showTips(data.rd, '', 'f25');
                    }
                }
            },
            error: function(){
                //do nothing
            }
        });
    }

    //终端互动
    function setApp(){
        $('body').append('<iframe src="crystalcmd://settitle/?title=商城" style="display:none;"/>');

        window.common = {
            action: {
                slideBack: function() {
                    var url = location.href,
                        menu = url.indexOf('&menu=') !== -1 ? url.slice(url.indexOf('&menu=') + 6) : '';
                    location.href = menu ? menu : 'crystalcmd://closeWebview/';
                }
            }
        };
    }

    //充值
    function payFrame(){
        document.domain = 'xunlei.com';
        /**
         * @desc  充值组件
         * @param {Zepto}    btnId  (必需)调用页面(A) - 充值xx按钮对象
         * @param {Function} callFn [可选]充值组件 - 页面支付成功回调函数，更新A 数据。带参数({silver:秘银数量, diamond: 钻石数量});
         * @param {Function} wxFn   [可选]充值组件 - 微信支付成功回调函数，更新A 数据。带参数(diamond) // diamond 钻石数量
         * @param {Object}   p      [可选]json 参数列表。可选参数 {closeFn: // 关闭充值组件回调函数}
         * @example  Pay.init($('a.pay_btn_js'), Raider.paySuccessCallFn, Raider.paySuccessWxFn, {closeFn: Pay.closePayFn});
         */
        var Pay = {
            init: function(btnId, callFn, wxFn, p) {
                // 绑定“充值xx按钮”事件
                btnId.on('tap', Pay.__popPay);

                // 定义支付成功回调函数
                Pay.__doSuccesCallFn(callFn);
                Pay.__doSuccessWxFn(wxFn);

                // 为 Pay类新增方法
                if (p) typeof p.closeFn !== 'undefined' && Pay.__closeFn(p.closeFn);
            },
            // 打开充值弹窗
            __popPay: function() {
                var pop_pay = $('#pop_iframe_pay');
                pop_pay.find('iframe').attr('src', 'https://1-api-red.xunlei.com/index.php?r=kcv3/pay&tab=' + ($(this).data('type')||0) + '&srcid=14');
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

        // 充值
        var payid = $('a.pay_btn_js');
        // Pay.init(payid);
        Pay.init(payid, function(){
            getSilver();
        }, '', {closeFn :function(){
                    oPop.eq(3).hide();
                }}
        );
    }

    //***************************************************//
    //首次进入弹窗展示
    if(oPop.eq(0).hasClass('_show')){
        if(getCookie('slvmallpop') != '1'){
            oPop.eq(0).show();
            setCookie('slvmallpop', '1', false, {m: 7,d: 31});
        }
    }

    setApp();
    payFrame();
    runingMsg();
    getList();

});
