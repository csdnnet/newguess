( // 设置缩放
    function() {
        var zoom = $(window).width() / 540;
        var winH = $(window).height();
        $('div.g-popwp').css({
            "-webkit-transform-origin": "left top",
            "-webkit-transform": "scale(" + zoom + ")",
            "height":winH / zoom
        }).show();
        $('div.supernumber').css({
            "-webkit-transform-origin": "top left",
            "-webkit-transform": "scale(" + zoom + ")",
            "height":winH / zoom
        }).show();

    }
)();

$(function(){
    document.domain = 'xunlei.com';
    var aMap = [8,4,2.5,2];// global price
    var oAddnum = $('.gww-addnum'); // 收入水晶动画
    var ogPop = $('.g-pop');
    var oPRes = ogPop.eq(0); //结果窗口 //ensure
    var oPop = ogPop.eq(1),
        oPopBtn = oPop.find('.btn'),//按钮
        oPopText = oPop.find('.g-pop-txt > p'); //确认弹窗
    var oPopSilver = ogPop.eq(2),//二次确认弹窗
        oPopSilverBtn = oPopSilver.find('.btn');
    var oBusy = ogPop.eq(3),
        oBusyText = oBusy.find('.g-pop-loading'); //系统忙
    var oTips = ogPop.eq(4);//永久提示
    var oTit = $('p.sn-history-tit > em'),//顶部倒计时
        oResNext = oPRes.find('.sn-nextgame > em'),
        oHisList = $('div.sn-history-list > ul'),//历史记录详细列表
        oLightBox = $('.sn-history-sum'),//动态提示区
        oPanel = $('div.sn-options-inner'),//数字面板
        oPanelTx = oPanel.find('.sn-opt-info'),//提示文案
        oPanelLNum = oPanel.find('div.sn-options-listbox > ul.sn-options-list'),//两列未选数字
        oPanelRNum = oPanel.find('div.sn-opt-selected > ul.sn-options-list'),//已选数字
        oSilver = $('div.sn-rest > span'),//秘银余额
        oBetBox = $('div.sn-handler'),//投注box
        oBetBtn = oBetBox.find('a'),//三个投注按钮
        oBetSlv =  oBetBox.find('span'),
        oCross = $('.sn-opt-cancel');//投注金额
    var oCheck1 = $('#tip1'),//二次确认选钩
        oCheck2 = $('#tip2');//永久提示

    var timerTop = null;//顶部倒计时

    //*****************************************************//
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

    //删除cookie
    function delCookie(name) {
        var nowDate = new Date();
        nowDate.setTime(nowDate.getTime() -1);
        document.cookie = name + "=''; expires=" + nowDate.toGMTString() +  "; path=/";
    }

    //三个投注按钮置亮
    function setLight(ind){
        switch (ind) {
            case 0:
                oBetBtn.eq(0).addClass('btn-sn-double').removeClass('btn-sn-double-disable');
                oBetBtn.eq(1).addClass('btn-sn-reset').removeClass('btn-sn-reset-grey');
                break;
            case 1:
                oBetBtn.eq(2).addClass('btn-sn').removeClass('btn-sn-disable');
                break;
            case 2:
                oCross.show();
                break;
        }
    }

    //三个投注按钮置灰
    function setGrey(ind){
        switch (ind) {
            case 0:
                oBetBtn.eq(0).addClass('btn-sn-double-disable').removeClass('btn-sn-double');
                oBetBtn.eq(1).addClass('btn-sn-reset-grey').removeClass('btn-sn-reset');
                break;
            case 1:
                oBetBtn.eq(2).addClass('btn-sn-disable').removeClass('btn-sn');
                break;
            case 2:
                oCross.hide();
                break;
        }
    }

    //重置文案提示&选择数字
    function initPanel(){
        oPanelLNum.find('li').show();
        oPanelRNum.find('li').hide().removeClass('_show');
        setTopText(1, 0, 0);
        oBetSlv.text('5000').attr('data-slv', '0');
        oBetBtn.eq(2).attr('data-slv',5000);
    }

    function refNums(arrs){
        //数字数据更新
        //待选数字人数
        for (var i = 0; i < 4; i++) {
            oPanelLNum.eq(0).find('li').eq(i).find('.sn-optbot > p').eq(0).text(arrs[i] + ' 人');
        }
        for (i = 0; i < 4; i++) {
            oPanelLNum.eq(1).find('li').eq(i).find('.sn-optbot > p').eq(0).text(arrs[i+4] + ' 人');
        }
        //已选数字人数
        for (i = 0; i < arrs.length; i++) {
            oPanelRNum.find('li').eq(i).find('.sn-optbot > p').eq(0).text(arrs[i] + ' 人');
        }
    }

    //公共数据渲染
    function refData(data){
        oBetBtn.eq(2).attr('data-cid', data.cid).attr('data-tp', data.type);
        //展示历史记录
        var j = 0, oHisListLi = oHisList.find('li');
        for (var i = 0; i < data.arrs_t.length; i++) {
            if(data.hasOwnProperty('hit') && i == (data.hit[j]-1) && j < data.hit.length){
                oHisListLi.eq(i).html('<strong>' + data.arrs_t[i] + '</strong><span class="i-sn-bingo">猜中</span>');
                j++;
            }else{
                if(i == 0){
                    oHisListLi.eq(i).html('<strong>' + data.arrs_t[i] + '</strong><span class="i-sn-new">最新</span>');
                }else{
                    oHisListLi.eq(i).html('<strong>' + data.arrs_t[i] + '</strong>');
                }
            }
        }

        refNums(data.arrs_n);

        oSilver.text(data.slv_left);// 秘银余额

    }

    //重置已选数字面板
    function setNumPan(arrs){
        for (var i = 0; i < arrs.length; i++) {
            if(arrs[i] > 4){
                oPanelLNum.eq(1).find('li').eq(arrs[i]%4-1).hide();
            }else{
                oPanelLNum.eq(0).find('li').eq((arrs[i]-1)).hide();
            }
            oPanelRNum.find('li').eq(arrs[i]-1).show().addClass('_show');
        }
    }

    //非结算数据渲染
    function onPlay(data){
        countDown(oTit.eq(0), data.sec_left, '倒计时', '秒公布结果<span class="g-pop-loading"><span>.</span><span>.</span><span>.</span></span>', 45, timerTop); // 顶部倒计时
        oTit.eq(0).show();
        oTit.eq(1).hide();
        setLight(0);
        if(data.arrs_b.length > 0){//已投注
        	setLight(1);
            oBetSlv.attr('data-slv', data.slv_bet);//上次投入金额
            if(oPanelRNum.find('li._show').length == 0) setTopText(1, data.arrs_b.length, data.slv_bet);// 先set slv 后出示文案// 不刷新文案，但保持现状//本局初次进入时刷一次
            setGrey(2);//隐藏叉
            setNumPan(data.arrs_b);
            oBetBtn.eq(2).text('追投').addClass('_lock');//投注按钮加锁，数字面板不可动 && 追投状态
        }else{//未投注
        	if(oPanelRNum.find('li._show').length > 0) setLight(1);
            setLight(2);//显示叉
        }
        //提示区块
        if(!oLightBox.hasClass('_lock')) {
            oLightBox.text('当前总投入' + formatSliver(data.slv_all) + '秘银');
        }
        oPRes.find('._lig').attr('data-sla',data.slv_all);
    }

    //结算数据渲染
    function showResult(data){
        setGrey(0);
        setGrey(1);
        setGrey(2);//隐藏叉
        oBetBtn.eq(2).addClass('_lock');//投注按钮加锁，数字面板不可动 && 追投状态

        oPRes.find('div.pop-sn-textbox > h2 > i').attr('class','i-sn-num i-sn-num-' + data['super']).text(data['super']);
        if(data.award > 0){
            oPRes.find('.pop-sn-my').html('<p>恭喜获得<em>' + formatSliver(data.award) + '秘银奖励</em></p><p>(已直接入账)</p>');
            oAddnum.text('+' + data.award).show();//收入水晶动画
        }else{
            oPRes.find('.pop-sn-my').html('<p>很遗憾你没有猜中！</p>');
            oAddnum.hide();
        }
        if(data.arrs_b.length == 0){
            initPanel();
            oBetBtn.eq(2).attr('data-slv','0');
            oBetSlv.attr('data-slv', '0');//结果页时不用加载
        }else{
        	//结果页时不用刷新额度
            oBetBtn.eq(2).attr('data-slv','0');
            oBetSlv.text('5000').attr('data-slv', data.slv_bet);//结果页时不用加载
            setTopText(1, data.arrs_b.length, data.slv_bet);
            setNumPan(data.arrs_b);
        }
        //提示区块 关闭弹窗前刷新一次
        if(!oLightBox.hasClass('_lock')) {
            oLightBox.text('当前总投入' + formatSliver(data.slv_all) + '秘银');
        }
        oPRes.find('._lig').attr('data-sla',data.slv_all);
        if (typeof data.top2[0] !== 'undefined' && data.top2[0] !== null && data.top2.length > 2) {
            oPRes.find('._lig').attr('data-id',data.top2[1][0]).attr('data-aw',data.top2[0]).attr('data-cn',data.top2[2]).addClass('_show');
        }else{
            oPRes.find('._lig').removeClass('_show');
        }
        oTit.eq(0).hide();
        oTit.eq(1).show();
        oPRes.show();
    }


    //数据刷新
    function getEnter(){
        $.ajax({
            url: './index.php?r=super/enter',
            type: 'POST',
            dataType: 'json',
            // data: obj,
            // data: {param1: 'value1'},
            // jsonp: '',
            success: function(data) {
                if (oBusy.hasClass('_first')) oBusy.removeClass('_first').hide();
                if (data.r == 132){
                    reSetCookie('supnumcnt', getEnter);
                }else {
                    if (data.r == 0) {
                        if(oBetBtn.eq(2).data('cid') != data.cid){
                            initPanel();
                            oBetSlv.attr('data-slv', '0');
                            oBetBtn.eq(2).attr('data-slv', '5000').text('投入').removeClass('_lock');
                            oPanelTx.attr('data-tot', 0);
                            oTit.eq(0).html('');
                            oTit.eq(1).html('');
                            runTips(oPRes.find('._lig'));
                            clearInterval(timerTop);
                        }

                        refData(data);

                        if (data.type == 0) {
                            oPRes.removeClass('_lock');
                            oPRes.hide(); //关闭结果窗口
                            oAddnum.hide();//隐藏收入动画
                            onPlay(data);
                        } else if (data.type == 1) {
                            countDown(oTit.eq(1), data.sec_left, '倒计时', '秒开始下局<span class="g-pop-loading"><span>.</span><span>.</span><span>.</span></span>', 15, timerTop, {obj: oResNext, top: 15}); // 双倒计时
                            if(!oPRes.hasClass('_lock')){
                                oPRes.addClass('_lock');
                                showResult(data);
                            }
                        } else {
                            //系统繁忙
                        }
                    } else if (data.r == -7) {
                        //余额不足 => 不会有
                    } else {
                        //系统繁忙 => 错误时均不做处理 5s 后再次刷新
                    }

                    if(data.r == -10){
                        showLoading('您的操作过于过频繁<span>.</span><span>.</span><span>.</span>');
                    }else{
                        if(data.hasOwnProperty('sec_left')){
                            if(data.sec_left >= 5){
                                setTimeout(getEnter, 5000);
                            }else if(data.sec_left == 0){
                                setTimeout(getEnter, 2100);
                            }else{
                                setTimeout(getEnter, data.sec_left * 1000);
                            }
                        }else{
                            setTimeout(getEnter, 5000);
                        }
                    }

                }

            },
            error: function() {
                showLoading('网络不稳定，正在重试<span>.</span><span>.</span><span>.</span>','_first');
                setTimeout(getEnter, 5000);
            }
        });
    }

    //投注
    function setSilver(){
        var sText = '', sSlv = oBetBtn.eq(2).data('slv');
        $.each(oPanelRNum.find('li._show').find('i'), function(){
            sText += $(this).text() + ',';
        });
        sText = sText.substring(0,sText.length - 1);
        if(sText && sSlv > 0){
            showLoading('正在投注，请稍等<span>.</span><span>.</span><span>.</span>');
            $.ajax({
                url: './index.php?r=super/bet',
                type: 'POST',
                dataType: 'json',
                data: {
                    cid: oBetBtn.eq(2).data('cid'),
                    bets_s: sSlv,
                    bets_n: sText,
                    _taskdate: getURLP('_taskdate') || "", // 游戏中心任务参数
                    _taskid: getURLP('_taskid') || "", // 游戏中心任务参数
                    _taskr: getURLP('_taskr') || "" // 游戏中心任务参数   
                },
                // jsonp: '',
                success: function(data) {
                    oBusy.hide();
                    if (data.r == 0) {
                        oBetBtn.eq(2).text('追投');
                        setGrey(2);//隐藏叉
                        oBetBtn.eq(2).addClass('_lock').attr('data-slv','5000');// 数字面板不可动 && 投注按钮加锁 && 追投状态(投注高亮 && 加锁)
                        var iOldBet = oBetSlv.data('slv'),
                            iTotSlv = iOldBet-0+sSlv;
                        oBetSlv.text('5000').attr('data-slv', iTotSlv);// btn no need data-slv
                        oPRes.find('._lig').attr('data-sla',data.slv_all);
                        if(!oLightBox.hasClass('_lock')) oLightBox.text('当前总投入' + formatSliver(data.slv_all) + '秘银');
                        refNums(data.arrs_p);
                        setTopText(1, oPanelTx.data('tot'), iTotSlv);
                        refreshSilver(sSlv * 10000, 0);
                    }else if (data.r == -7) {
                        //余额不足
                        showErr('秘银余额不足哦！', 'ctr');
                    }else {
                        showErr(data.rd, 'ctr');
                    }

                },
                error: function(e) {
                    oBusy.hide();
                    showErr('网络不稳定，请稍候重试…', 'ctr');
                }
            });
        }else{
            showErr('本局已结束~', 'ctr');
        }

    }

    function setTopText(type, tot, slv){
        var sText = '',
            iSlv = (slv == 0 ? 5000 : slv);
        switch (Number(type)) {
        	case 1:
		        if(tot == 0){
		            sText = '请选择数字，<em>最高可返奖8倍秘银！</em>';
		            setGrey();
		        }else{
		            sText = '已选' + tot + '个数字，<em>猜对获得' + formatSliver(aMap[tot-1]*iSlv) + '秘银奖励</em>';
		            setLight();
		        }
        		break;
        	case 2:
        		sText = '追投到' + formatSliver(iSlv) + '，<em>获得' + formatSliver(aMap[tot-1]*iSlv) + '秘银奖励</em>';
        		break;
        }

        oPanelTx.attr('data-tot', tot).html(sText);

    }

    // 倒计时显示
    function countDown(obj, nsec, tx1, tx2, top, timer, other) {
        var iCntS, osec = obj.text().replace(/\D/g, '');

        if (osec == '') { // 初次展示
            if (nsec > top) {
                osec = top;
            } else {
                osec = nsec;
            }
            obj.html('' + tx1 + osec + tx2);
            if(other && other.obj) other.obj.html(osec);
        }

        if(osec == 0){
            iCntS = false;
        }else{
            if(nsec == 0){
                iCntS = 2 / osec * 1000;
            }else{
                osec--;
                iCntS = nsec / osec * 1000;
            }
        }

        clearInterval(timerTop);
        if (iCntS) {
            timerTop = setInterval(function() {
                if (osec > 0) {
                    obj.html('' + tx1 + osec + tx2);
                    if(other && other.obj) other.obj.html(osec);
                    osec--;
                } else {
                    obj.html(tx1 + '0' + tx2);
                    if(other && other.obj) other.obj.html('0');
                    clearInterval(timerTop);
                }
            }, iCntS);
        }

    }

    //cookie丢失重写cookie
    function reSetCookie(name, callback) {
        var count = sessionStorage.getItem(name);
        if (!count || +count < 10) {
            count ? sessionStorage.setItem(name, +count + 1) : sessionStorage.setItem(name, 1);
            location.href = 'crystalcmd://writecookie/';
            if (callback) setTimeout(callback, 100);
        } else {
            sessionStorage.setItem(name, 0);
            showLoading('网络不稳定，正在重试<span>.</span><span>.</span><span>.</span>', '_first');
            if (callback) setTimeout(callback, 20000);
        }
    }

    //展示错误提示
    //cls => ctr 居中；cq-pop-p30 左对齐
    function showErr(txt, cls){
        oPopText.text(txt).attr('class', cls);
        oPop.show();
    }

    //不可操作弹窗
    function showLoading(txt, cls){
    	cls = (typeof txt !== 'undefined' ?  cls : '');
        oBusyText.html(txt);
        oBusy.addClass(cls).show();
    }

    //格式化秘银展示
    function formatSliver(res, txt) {
        var iRes = Number(res);
        txt = (typeof txt !== 'undefined' ?  txt : '');
        return (iRes >= 10000) ? (iRes / 10000).toFixed(4).replace(/\.0+$|0*$/g, '') + txt + '万' : iRes;
    }
    
    function getURLP(name) {
        var url = location.search,
            reg = new RegExp('[\\?&]' + name + '=([^&]*)'),
            v = url.match(reg);
        return v === null ? null : v[1];
    }

    //充值
    function payFrame(){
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
                pop_pay.find('iframe').attr('src', 'https://1-api-red.xunlei.com/index.php?r=kcv3/pay&tab=' + ($(this).data('type')||0) + '&srcid=13');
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
        Pay.init(payid);
    }

    function refreshSilver(sub, add) {
        location.href = 'crystalcmd://changesilver/?dec=' + sub + '&add=' + add;
    }

    //终端互动
    function setApp(){
        $('body').append('<iframe src="crystalcmd://settitle/?title=超级数字" style="display:none;"/>');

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

    //跑码灯
    function runTips(obj){
        if(obj.hasClass('_lig') && obj.hasClass('_show')){
            //提示区块
            var _this = obj,
                sText = '恭喜矿主' + obj.data('id') + '获得本局最高奖励' + formatSliver(obj.data('aw')) + '秘银，共' + obj.data('cn') + '人中奖';
            oLightBox.text(sText).addClass('sn-left _lock').removeClass('sn-down');
            obj.removeClass('_show');
            setTimeout(function(){
                oLightBox.text('当前总投入' + formatSliver($(_this).data('sla')) + '秘银').removeClass('sn-left _lock').addClass('sn-down');
            }, 8000);
        }
    }

    //************************************//
    //关闭窗口
    $('.g-close').on('tap', function() {
        ogPop.hide();
        oPopText.text('');
        runTips($(this));
    });
    oPopBtn.on('tap', function(){
        oPop.hide();
    });

    //投注按钮
    //*2 投注按钮
    oBetBtn.eq(0).on('tap', function(){
        if(!oBetBtn.eq(2).hasClass('_loading')){//没有别的按钮在操作
            oBetBtn.eq(2).addClass('_loading');
            if($(this).hasClass('btn-sn-double')){
                var iNum = oBetBtn.eq(2).data('slv')*2,
                    iTot = oPanelTx.data('tot');
                if(iNum > 10240000){
                    showErr('最高投入1024万，可点击刷新重置金额', 'cq-pop-p30');
                }else{
                    oBetBtn.eq(2).attr('data-slv',iNum);
                    oBetSlv.text(formatSliver(iNum));
                    if(iTot > 0){
                    	var iTotSlv = oBetBtn.eq(2).data('slv') + Number(oBetSlv.data('slv'));
                    	if(oBetBtn.eq(2).text() == '投入'){
                    		setTopText(1, iTot, iTotSlv);
                    	}else{
                    		setTopText(2, iTot, iTotSlv);
                    	}
                    }
                }
            }
            oBetBtn.eq(2).removeClass('_loading');
        }
    });
    //重置 投注按钮
    oBetBtn.eq(1).on('tap', function(){
        if(!oBetBtn.eq(2).hasClass('_loading')){//没有别的按钮在操作
            oBetBtn.eq(2).addClass('_loading');
            if($(this).hasClass('btn-sn-reset')){
                oBetBtn.eq(2).attr('data-slv','5000').removeClass('_lock');
                oBetSlv.text('5000');
                setTopText(1, oPanelTx.data('tot'), (oBetBtn.eq(2).text() == '投入' ? 5000 : oBetSlv.data('slv')));
            }
            oBetBtn.eq(2).removeClass('_loading');
        }
    });
    //投入 投注按钮
    oBetBtn.eq(2).on('tap', function(){
        if(oBetBtn.eq(2).hasClass('btn-sn') && !oBetBtn.eq(2).hasClass('_loading')){//没有别的按钮在操作
            oBetBtn.eq(2).addClass('_loading');
            if($(this).hasClass('btn-sn')){
                //些处有二次确认弹窗
                if(getCookie('supnumck') == '1'){
                    setSilver();
                }else{
                    oPopSilver.find('._txt').text('确定消耗' + formatSliver(oBetBtn.eq(2).data('slv')) + '秘银猜超级数字吗？');
                    oPopSilver.show();
                }
            }
            oBetBtn.eq(2).removeClass('_loading');
        }
    });
    //下注确认窗口按钮
    oPopSilverBtn.eq(0).on('tap', function() {
        delCookie('supnumck');
        oCheck1.prop('checked', false);
        oPopSilver.hide();
    });
    oPopSilverBtn.eq(1).on('tap', function() {
        if(oCheck1.is(':checked')){
            setCookie('supnumck', '1', false, {});
        }else{
            delCookie('supnumck');
        }

        setSilver();
        oPopSilver.hide();
    });

    //数字面板
    //待选数字
    oPanelLNum.find('li').on('tap', function(){
        if(!oBetBtn.eq(2).hasClass('_lock') && !oBetBtn.eq(2).hasClass('_loading')){
            oBetBtn.eq(2).addClass('_loading');
            var iTot = oPanelRNum.find('li._show').length,
                iInd = $(this).find('i').text();
            if(iTot < 4){
            	var iTotSlv = oBetBtn.eq(2).data('slv') + Number(oBetSlv.data('slv'));
                setTopText(1, +iTot+1, iTotSlv);
                oPanelRNum.find('li').eq(iInd-1).show().addClass('_show');
                $(this).hide();
            }else{
                showErr('最多只能选择四个数字', 'ctr');
            }
            setLight(1);
            oBetBtn.eq(2).removeClass('_lock _loading');
        }

    });
    //已选数字
    oPanelRNum.find('li').on('tap', function(){
        if(!oBetBtn.eq(2).hasClass('_lock') && !oBetBtn.eq(2).hasClass('_loading')){
            oBetBtn.eq(2).addClass('_loading');
            var iTot = oPanelRNum.find('li._show').length,
                oRNum = $(this).find('i'),
                iTotSlv = oBetBtn.eq(2).data('slv') + Number(oBetSlv.data('slv'));
            setTopText(1, iTot-1, iTotSlv);
            oPanelLNum.find('li').eq(oRNum.text()-1).show();
            $(this).hide().removeClass('_show');
            if(iTot==1){
                setGrey(1);
                oBetBtn.eq(2).removeClass('_lock');
            }
            oBetBtn.eq(2).removeClass('_loading');
        }

    });

    //首次进入提示
    //2016-06-30 之前提示弹窗
    if(oTips.length > 0){
        oTips.find('.btn').on('tap', function() {
            if(oCheck2.is(':checked')){
                setCookie('supnumpop', '1', false, {m: 5,d: 30});
            }else{
                delCookie('supnumpop');
            }
            oTips.hide();
        });
    }

    //******************** start ********************//
    getEnter();
    payFrame();//充值
    setApp();//app

    //首次进入提示弹窗
    if(oTips.length > 0){//2016-06-30 之前提示弹窗
        if(getCookie('supnumpop') == '1'){
            oCheck2.prop('checked', true);
            oTips.hide();
        }else{
            oTips.show();
        }
    }
});