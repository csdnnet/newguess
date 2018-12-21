document.domain !== '10.10.30.107' && (document.domain = "xunlei.com");

(function ($, window) {
var document = window.document;
var location = window.location;
var sessionStorage = window.sessionStorage;
var ids;

var config = {
    // 后台接口
    info: '/index.php?r=overturncoin/overturncoin/info',
    input: '/index.php?r=overturncoin/overturncoin/input',
    continuegame: '/index.php?r=overturncoin/overturncoin/continuegame',
    getaward: '/index.php?r=overturncoin/overturncoin/getaward',
    choose: '/index.php?r=overturncoin/overturncoin/choose',      
    notify: '/index.php?r=overturncoin/overturncoin/notify',   
    
    pay: 'https://1-api-red.xunlei.com/?r=kcv3/pay', // 充值页面
    //pay: 'http://1-api-red.xunlei.com/?r=kcv3/pay', // 充值页面 - 测试

    // 原生接口
    wtcok: 'crystalcmd://writecookie/', // 重写cookie
    changesilver: 'crystalcmd://changesilver/'
};

var Ffle = { 
    globalLock: false, // 全局锁开启，则游戏不可玩
    scrollTxtLock: false, // 滚动文字锁
    freshTimer: null, // XXs刷新一次页面
    freshIntval: 4000, // x秒刷新一次页面时间间隔
    secsTimer: null, // 秒钟倒计时器
    lefttime: 0, // 剩余开奖时间
    synchroFlag: true, // 是否前后台同步时间
    hasInit: false,
    putinDefault: 10000, // 投入秘银默认数
    putinNum: 10000, // 投入秘银数，起步1万
    selectNum1: 0, // 选择正面本局累计秘银数(矿工)
    selectNum2: 0, // 选择反面本局累计秘银数(水晶)
    selectLock: false,
    side: 0, // 用户选择的面数（正-矿工：1，反-水晶：2）    
    silver: 0, // 用户秘银数
    curTimeid: '', // 当前日期
    curCountid: '', // 当天局数
    selectTimer: null, // 选择动画定时器    
    hasSetSelectAnima: false, // 是否设置过选择动画
    
    offlineTip: 1,
    
    init: function() {                
        Ffle.setPopPutin();
        Ffle.loadInfo();                       
    },
    
    initOnce: function() {
        var payid,
            pop_putin = ids.pop_putin,
            successBtns = ids.pop_success.find('a');                     
        
        // 首次投入事件
        ids.status0.find('a').on('tap', function() {            
            ids.pop_putin.show();
        });
        
        // 翻倍投入
        pop_putin.find('a.btn-flop-double').on('tap', Ffle.putinDouble);
        
        // 重置投入数据
        pop_putin.find('i').on('tap', Ffle.resetPutinNum);
        
        // 确认投入
        pop_putin.find('a.ok_js').on('tap', Ffle.putinOK);
        
        // 选择正反面             
        ids.selectbtns = ids.selectid.find('> div');
        ids.selectbtns.on('tap', Ffle.selectCoin);
        
        // 继续闯关
        successBtns.eq(0).on('tap', Ffle.goon);
        
        // 闯关失败
        $('a.restart_js').on('tap', Ffle.goFaild);
        
        // 拿钱走人
        successBtns.eq(1).on('tap', Ffle.withdraw);
        
        // 旋转动画
        ids.rotateid.on('animationend webkitAnimationEnd', function () {            
            $(this).removeClass('flop-face-rotate');
        });
       
        // 秘银动画
        ids.silveranim.on('animationend webkitAnimationEnd', function () {           
            $(this).removeClass('flop-addnum').hide();
        });
        
        // 充值
        payid = $('a.pay_btn_js');
        payid.on('tap', function() {            
            clearTimeout(Ffle.freshTimer);
        });
        Pay.init($('a.pay_btn_js'), Ffle.paySuccessCallFn, null, {closeFn: Ffle.closePayFn});
        
        // 关闭浮层
        $('a.close_js').on('tap', function() {
            ids.pops.hide();
        });               
        
        Ffle.hasInit = true;
    },
    
    setPopPutin: function() {
        ids.pop_putin.find('span').html(Ffle.formatNumber(Ffle.putinDefault) + '秘银');
    },
    
    loadInfo: function() {        
        clearTimeout(Ffle.freshTimer);
        $.ajax({
            type: 'POST',
            url: config.info,   
            data: {curr_timeid: Ffle.curTimeid, curr_countid: Ffle.curCountid},
            dataType: 'json',
            success: function(data) {   
                switch (data.r) {
                    case 0:
                    case 20302: // 系统维护暂停
                        Ffle.setCoin(data);
                        Ffle.setCoinList(data.h_list);
                        !Ffle.scrollTxtLock && Ffle.setScrollTxt(data.short_msg);                       
                        Ffle.setSelect(data);
                        ids.accountid.html(Ffle.formatNumber(data.left_silver));                        
                        ids.loading.hide();
                        ids.fflebox.show();
                        
                        if (!Ffle.hasInit) {
                            Ffle.initOnce();                                                        
                        }        
                        
                        // 供下次info使用
                        Ffle.curTimeid = data.curr_timeid;
                        Ffle.curCountid = data.curr_countid;
                            
                        Ffle.silver = data.left_silver;                    
                        data.r === 20302 && popSysTip(data.rd);
                        
                        if (Ffle.offlineTip) {
                            Ffle.offlineTip = 0;
                             popTip('翻翻乐将于7月22日18:00停止运营，并于7月25日下线。<br/>请广大用户提前结束闯关，提走未确认的奖励。');
                        }
                        break;
                    case -501:
                    case 131: // useid不合法
                    case 132: // sessionid不合法
                    case 133: // origin不合法               
                        Ffle.loseSession('Ffle_relogin_count', Ffle.loadInfo);
                        break;
                    default:
                        popTip(data.rd);
                }      
                !Ffle.globalLock && Ffle.setFreshTimer();
            },
            timeout: 30000
        });       
    },    
    
    setCoin: function(data) {        
        /* 旋转
         <div class="flop-face flop-face-rotate">
            <i class="i-flop-normal"></i>
            <i class="i-flop-normal"></i>
        </div>
        或 结果
        <div class="flop-face">
            <i class="i-flop-backface"></i>
            <i class="i-flop-frontface"></i>
        </div>
        */        
       
        var status = +data.g_status,   
            rotate_i_class = ['i-flop-frontface', 'i-flop-backface'];   
        
        // 0-下注中
        if (status === 0) { 
            ids.rotateid.addClass('flop-face-rotate');
            ids.rotate_i.attr('class', 'i-flop-normal');
            if (Ffle.synchroFlag) {                
                Ffle.lefttime = data.g_lefttime;
                ids.timetxt.removeClass('g-pop-loading').html('距离开奖还剩：' + Ffle.lefttime + 'S');            
                Ffle.doSecsTimer();
            }                        
        } 
        // 1-结算中
        else if (status === 1) {
            ids.rotateid.addClass('flop-face-rotate');
            ids.rotate_i.attr('class', 'i-flop-normal');            
            ids.timetxt.addClass('g-pop-loading').html('开奖中<span>.</span><span>.</span><span>.</span>');
            Ffle.synchroFlag = true;            
            Ffle.scrollTxtLock = false;
        } 
        // 2-结算完
        else {
            ids.rotateid.attr('class', 'flop-face');
            ids.rotate_i.eq(0).attr('class', rotate_i_class[data.curr_side - 0 - 1]);
            ids.rotate_i.eq(1).attr('class', '');            
            ids.timetxt.addClass('g-pop-loading').html('下一场即将开始<span>.</span><span>.</span><span>.</span>');
            Ffle.synchroFlag = true;        
             Ffle.scrollTxtLock = false;
        }
    },
    
    setCoinList: function(list) {
        var htmls = [], i = 0, len = list.length,
            cls = {
                    '1': 'i-flop-frontface',
                    '2': 'i-flop-backface'
                    };    
        
        for (; i < len; i++) {
            htmls[i] = '<li><i class="' + cls[list[i]] + '"></i></li>';
        }
        (len !== 18) && htmls.push(Ffle.getEmptyLi(18-len));
        ids.listid.html(htmls.join(""));
    },
    
    getEmptyLi: function(num) {
        var htmls = [];
        for (var i = 0; i < num; i++) {
            htmls[i] = '<li></li>';
        }
        return htmls.join("");
    },
    
    setScrollTxt: function(txt) {            
        if (!txt) return;                  
        ids.scrollid.html('<ul><li>' + txt + '</li></ul>');
        Ffle.scrollTxtLock = true;
    },
    
    setSelect: function(data) {
        var gStatus = +data.g_status,    
            usr = data.usr_status,
            usrStatus = +usr.status,
            sides = { // 通过side，设置正反面选择情况
                1: [1, 0],
                2: [0, 1]
            };                        
          
        Ffle.selectLock = (gStatus === 0 && usrStatus === 1 ? false : true); // 1 可选，其余不可选        
        Ffle.selectNum1 = Ffle.formatNumber(+data.ori_input1);
        Ffle.selectNum2 = Ffle.formatNumber(+data.ori_input2);        

        switch(usrStatus) {
            case 0: // 用户之前未进行下注
                Ffle.setSelectXX(0, [0, 0]);                
                ids.status0.show();
                ids.statusxx.hide();
                break;
            case 1: // 已经下注，但没有选择
                if (gStatus === 0 && usrStatus === 1 && Ffle.lefttime) { // 可选择时段                   
                    Ffle.setSelectXX(1, [0, 0]);                 
                } else { // 结算中、结算完                    
                    Ffle.setSelect0();
                }
                 Ffle.setStatusYY(data.usr_status);
                break;
            case 2: // 已经下注、并且已经选择，等待开奖     
                Ffle.setSelectXX(2, [sides[usr.side][0], sides[usr.side][1]]);
                Ffle.setStatusYY(data.usr_status);    
                Ffle.side = 1000; // 假数据，避免当结算时被重置
                break;
            case 3: // 开奖，赢
                Ffle.setSelectXX(3, [sides[usr.side][0], sides[usr.side][1]]);
                Ffle.setStatusYY(data.usr_status);
                Ffle.popSuccess(data);
                break;
            case 4: // 开奖，输
                Ffle.setSelectXX(4, [sides[usr.side][0], sides[usr.side][1]]);
                Ffle.setStatusYY(data.usr_status);
                ids.pop_failed.show();
                break;
        }            
    },           
    
    setSelectXX: function(status, btns) {   
        var animFlag = status === 1 ? true : false,
            htmls = [],
            opts = {
                selcls: ['flop-selectbox', 'flop-selectbox flop-selected flop-select-shine'],
                selface: ['i-flop-frontface', 'i-flop-backface'],
                selnums: [Ffle.selectNum1, Ffle.selectNum2],
                selbtns: ['未选择', '已选择', '请选择']
            },
            i = 0;             
        
        for (; i < 2; i++) {            
            htmls[i] = '<div class="' + opts.selcls[btns[i]] + (i === 0 && animFlag ? ' flop-select-shine' : '') + '">'
                      +     '<i class="' + opts.selface[i] + '"></i>'
                      +     '<div class="flop-sel-handle">'
                      +         '<p>累计 ' + opts.selnums[i] + ' 秘银</p>'
                      +         ((status === 2 || status === 3 || status === 4) && btns[i] === 0 ? '' 
                                                                                                 : '<a class="btn-flopselect"><span>' + (status !== 0 && status !== 1 ? opts.selbtns[btns[i]] : opts.selbtns[2]) + '</span></a>')
                      +     '</div>'
                      + '</div>';
        }        
        
        // 按钮蒙层
        status !== 0 ? ids.selectid.attr('class', 'flop-select flop-select-active') : ids.selectid.attr('class', 'flop-select');
        
        ids.selectid.html(htmls.join(""));               
        ids.selectbtns = ids.selectid.find('> div');
        ids.selectbtns.off('tap').on('tap', Ffle.selectCoin);
        if (animFlag && !Ffle.hasSetSelectAnima) {
            clearInterval(Ffle.selectTimer);
            Ffle.selectTimer = setInterval(Ffle.doSelectAnima, 500); 
            Ffle.hasSetSelectAnima = true;
        }
    },
    
    setSelect0: function() {        
        Ffle.setSelectXX(0, [0, 0]);
        Ffle.lockSelects();
    },
    
    doSelectAnima: function() {        
       ids.selectbtns.toggleClass('flop-select-shine');      
    },   
    
    setStatusYY: function(data) {            
        var statusTxt = {
            1: '投入成功，请选择硬币',
            2: '即将开奖，请稍等！',
            3: '闯关成功，请选择硬币',
            4: '闯关失败'
        },
        usrstatus = +data.status,
        _level = +data.level,
        htmls = ['<h1>第' + _level + '关</h1>',
                '<div class="flop-break-info">',
                    '<h2>' + (_level !== 1 ? '当前奖金' : '已投入') + Ffle.formatNumber(data.input) + '秘银</h2>',
                    '<h3>选对硬币奖金将升级为<strong>' + Ffle.formatNumber(data.win_output) + '秘银</strong></h3>',
                    '<div class="flop-break-btn">',
                        '<p class="flop-break-p">' + (usrstatus === 1 ? _level > 1 ? statusTxt[3] : statusTxt[1]
                                                                      : statusTxt[usrstatus]) 
                      + '</p>',
                    '</div>',
                '</div>'];       
        ids.status0.hide();
        ids.statusxx.html(htmls.join("")).show();
    },        
    
    popSuccess: function(data) {
        var popid = ids.pop_success,
            usr = data.usr_status;
    
        popid.find('div.pop-floptxt').html('<h1>恭喜通过第<span>' + usr.level + '</span>关<br/>当前奖金<span>' + Ffle.formatNumber(usr.win_output) + '</span>秘银</h1>'
                + '<p>继续闯关奖金将升级为<em>' + Ffle.formatNumber(usr.next_win_output) + '秘银</em></p>');
        popid.show();
    },
    
    putinDouble: function() {  
        if (Ffle.putinNum << 1 > 10240000) return;    
        Ffle.putinNum *= 2;        
        $(this).prev().html(Ffle.formatNumber(Ffle.putinNum) + '秘银');
    },
    
    resetPutinNum: function() {        
        $(this).prev().find('span').html(Ffle.formatNumber(Ffle.putinDefault) + '秘银');
        Ffle.putinNum = Ffle.putinDefault;
    },
    
    putinOK: function() {
        var putinTotal = 0;
        
        putinTotal = Ffle.putinNum;
        
        // 秘银余额不足
        if (putinTotal > Ffle.silver) {
            $('#pop_nomoney').show();
            return;
        }        
        clearTimeout(Ffle.freshTimer);
        ids.pop_loading.show();
                
        $.ajax({
            type: 'POST',
            url: config.input,  
            data: {
                num: putinTotal,
                _taskdate: getURLP('_taskdate') || "", // 游戏中心任务参数
                _taskid: getURLP('_taskid') || "", // 游戏中心任务参数
                _taskr: getURLP('_taskr') || "" // 游戏中心任务参数  
            },
            dataType: 'json',
            success: function(data) {
                ids.pop_loading.hide();
                ids.pop_putin.hide();
                switch (+data.r) {
                    case 0:                        
                        if (Ffle.lefttime) {
                            Ffle.selectLock = false;                           
                            Ffle.setSelectXX(1, [0, 0]);
                        }                        
                        Ffle.setStatusYY({level: 1, input: data.input, win_output: data.win_output, status: 1});                        
                        Ffle.doSilverAnima('-', putinTotal);                        
                        break;   
                    case 10600: // 秘银余额不足
                        $('#pop_nomoney').show();
                        break;
                    case 20302: // 系统维护暂停
                        popSysTip(data.rd);
                        break;
                    default:
                        popTip(data.rd);
                }       
                Ffle.setFreshTimer();
            },
            timeout: 30000
        }); 
    },
    
    goon: function() {
        clearTimeout(Ffle.freshTimer);
        ids.pop_loading.show();
        $.ajax({
            type: 'POST',
            url: config.continuegame,              
            dataType: 'json',
            success: function(data) {
                ids.pop_loading.hide();
                ids.pop_putin.hide();
                switch (data.r) {
                    case 0:
                        Ffle.selectLock = data.selectlock ? true : false;
                        Ffle.resetNoSelect();
                        ids.pop_success.hide();
                        break; 
                    case 20302: // 系统维护暂停
                        popSysTip(data.rd);
                        break;
                    default:
                        popTip(data.rd);
                }    
                Ffle.setFreshTimer();
            },
            timeout: 30000
        }); 
    },
    
    goFaild: function() {
        ids.pop_failed.hide();    
        Ffle.reset();
        $.ajax({type: 'POST', url: config.notify, dataType: 'json', timeout: 30000}); 
    },
    
    withdraw: function() {
        clearTimeout(Ffle.freshTimer);
        ids.pop_loading.show();
        $.ajax({
            type: 'POST',
            url: config.getaward,              
            dataType: 'json',
            success: function(data) {
                ids.pop_loading.hide();                
                switch (data.r) {
                    case 0:
                        ids.pop_success.hide();                        
                        Ffle.doSilverAnima('+', +data.win_output);                                   
                        Ffle.reset();
                        break;    
                    case 20302: // 系统维护暂停
                        popSysTip(data.rd);
                        break;
                    default:
                        popTip(data.rd);
                }   
                Ffle.setFreshTimer();
            },
            timeout: 30000
        }); 
    },
    
    doSilverAnima: function(sign, silver) {        
        var s = {
              // [dec, add]
            '+': [0, silver],
            '-': [silver, 0]
        };        
        ids.silveranim.addClass('flop-addnum').html(sign + silver).show();
        sign === '+' ? Ffle.silver += silver : Ffle.silver -= silver;
        ids.accountid.html(Ffle.formatNumber(Ffle.silver));
        location.href = config.changesilver + '?dec=' + s[sign][0] + '&add=' + s[sign][1];
    },
    
    reset: function() {                
        Ffle.setSelectXX(0, [0, 0]);
        ids.statusxx.hide();
        ids.status0.show();
        Ffle.side = 0;
        Ffle.synchroFlag = true;
    },
    
    resetNoSelect: function() {   
        Ffle.lefttime ? Ffle.setSelectXX(1, [0, 0]) : Ffle.setSelect0();                              
        Ffle.side = 0;
    },
    
    paySuccessCallFn: function(p) {
        if (p.silver) {
            Ffle.silver += p.silver;
            ids.accountid.html(Ffle.formatNumber(Ffle.silver));            
            (Ffle.silver >= Ffle.putinNum) && $('#pop_nomoney').hide();
        }
    },
    
    closePayFn: function() {       
       Ffle.loadInfo();
    },
    
    setFreshTimer: function() {
        Ffle.freshTimer = setTimeout(Ffle.loadInfo, Ffle.freshIntval);
    },       
    
    doSecsTimer: function() {       
        clearTimeout(Ffle.secsTimer);
        if (Ffle.lefttime > 0) {
            Ffle.synchroFlag = false;
            Ffle.lefttime -= 1;
            ids.timetxt.removeClass('g-pop-loading').html('距离开奖还剩：' + Ffle.lefttime + 'S');
            Ffle.secsTimer = setTimeout(function() {
                Ffle.doSecsTimer();
            }, 1000);
            
            if (Ffle.lefttime === 0) {
                Ffle.lockSelects();    
                !Ffle.side && Ffle.setSelect0();
                Ffle.loadInfo();               
            }
        } else {
            ids.timetxt.addClass('g-pop-loading').html('开奖中<span>.</span><span>.</span><span>.</span>');            
            Ffle.synchroFlag = true;            
        }                                
    },
    
    submitChoose: function() {
        if (!Ffle.side) return;
        clearTimeout(Ffle.freshTimer); 
        ids.statusxx.find('p.flop-break-p').html('即将开奖，请稍等！');
        $.ajax({
            type: 'POST',
            url: config.choose,  
            data: {side: Ffle.side},
            dataType: 'json',
            success: function(data) {        
                Ffle.selectLock = false;               
                switch (data.r) {
                    case 0:
                        Ffle.loadInfo();
                        break; 
                    case 20302: // 系统维护暂停
                        popSysTip(data.rd);
                        break;
                    default:
                        popTip(data.rd);
                        Ffle.setFreshTimer();
                }                   
            },
            timeout: 30000
        }); 
    },
    
    selectCoin: function() {
        var _this, ix, other, cfg;
        
        if (Ffle.selectLock) return;
        _this = $(this),
        ix = _this.index(),
        other = 1 - ix,
        cfg = {
            cls: ['flop-selectbox flop-selected flop-select-shine', 'flop-selectbox'],
            txt: ['已选择']
        };               
        _this.attr('class', cfg.cls[0]);
        _this.find('span').text(cfg.txt[0]);
        ids.selectbtns.eq(other).attr('class', cfg.cls[1]);
        ids.selectbtns.eq(other).find('a').hide();       
        Ffle.side = ix + 1;
        Ffle.lockSelects();
        Ffle.submitChoose();        
    },
    
    lockSelects: function() {
        Ffle.selectLock = true;        
        Ffle.hasSetSelectAnima = false;
        clearInterval(Ffle.selectTimer);
    },
    
     formatNumber: function(n) {        
        return n >= 10000 ? n / 10000 + '万': n;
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
            typeof p.closeFn !== 'undefined' && Pay.__closeFn(p.closeFn);
        },
	// 打开充值弹窗
	__popPay: function() {
            var pop_pay = $('#pop_iframe_pay');
            pop_pay.find('iframe').attr('src',  config.pay + '&tab=' + $(this).data('type') + '&srcid=12');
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

function popTip(msg) {
    var popid = ids.pop_tip;
    popid.find('p.ctr').html(msg);
    ids.pops.hide();
    popid.show();
}

function popSysTip(msg) {   
    var popid = $('#pop_systip');    
    Ffle.globalLock = true;
    popid.find('p.ctr').html(msg);
    ids.pops.hide();
    popid.show();
}

function setScale() {
    var zoom = $(window).width() / 540,
        winH = $(window).height();

    $('div.loadingpage-wp, div.flop, div.g-popwp').css({
        "-webkit-transform-origin": "top left",
        "-webkit-transform": "scale(" + zoom + ")",
        "height":winH / zoom
    });
}

// 给a标签添加active效果
function setTagAActive() {
    var a = document.getElementsByTagName('a'),
        i = 0, len = a.length;

    for(; i < len; i++) {
        a[i].addEventListener('touchstart',function(){},false);
    }
}

function getURLP(name) {
    var url = location.search,
        reg = new RegExp('[\\?&]' + name + '=([^&]*)'),
        v = url.match(reg);
    return v === null ? null : v[1];
}

/************ 初始化 - BEGIN ************/
$('body').append('<iframe src="crystalcmd://settitle/?title=翻翻乐" style="display:none;"/>');
setScale();
$(document).on('ajaxError', dealAjaxError);
ids = (function() {
    var fflebox = $('#ffleBox'),        
        rotateid = fflebox.find('div.flop-face'),
        rotate_i = rotateid.find('i'),
        timetxt = fflebox.find('div.flop-show-time'),
        listid = fflebox.find('ul.flop-resultbox'),
        scrollid = fflebox.find('div.flop-news-list'),
        selectid = $('#selectBox'),              
        status0 = $('#status0'),
        statusxx = $('#statusXX'),
        accountid = fflebox.find('div.flop-rest em'),
        silveranim = $('#silverAnim'),
        pop_putin = $('#pop_putin'),
        pop_success = $('#pop_success'),
        pop_failed = $('#pop_failed'),
        pop_loading = $('#pop_loading'),       
        pops = $('div.g-pop'),
        pop_tip = $('#pop_tip'),
        loading = $('#loading');
        
        // selectbtns = ids.selectid.find('> div');

    return {
        fflebox: fflebox,        
        rotateid: rotateid, 
        rotate_i: rotate_i,
        timetxt: timetxt,
        listid: listid,
        scrollid: scrollid,
        selectid: selectid,
        status0: status0,
        statusxx: statusxx,
        accountid: accountid,
        silveranim: silveranim,
        pop_putin: pop_putin,
        pop_success: pop_success,
        pop_failed: pop_failed,
        pop_loading: pop_loading,       
        pops: pops,
        pop_tip: pop_tip,
        loading: loading
    };
})();
Ffle.init();
setTagAActive();
/************ 初始化 - END ************/
})(Zepto, window);