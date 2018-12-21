document.domain !== '10.10.159.33' && (document.domain = "xunlei.com");

(function ($, window) {    
var document = window.document;
var location = window.location;
var sessionStorage = window.sessionStorage;
var Math = window.Math;
var ids;

var config = {
    info: './index.php?r=msgift/msgift/info',
    hire: './index.php?r=msgift/msgift/hire',
    history: './index.php?r=msgift/msgift/history',
    awardinfo: './index.php?r=msgift/msgift/awardinfo',
    awardget:  './index.php?r=msgift/msgift/awardget',
    
//    info: './qin/raiderslvRtn.php?r=info',
//    hire: './qin/raiderslvRtn.php?r=hire',
//    history: './qin/raiderslvRtn.php?r=history',
//    awardinfo: './qin/raiderslvRtn.php?r=awardinfo',
//    awardget: './qin/raiderslvRtn.php?r=awardget',
    
    // 原生接口
    changesilver: 'crystalcmd://changesilver/', // 更新秘银
    wtcok: 'crystalcmd://writecookie/' // 重写cookie
};

var Raider = {
    tabLock: 0, // tabs lock 0: switch
    crystal: 0, // 秘银数
    hireNum: 0, // 已雇佣台数
    num: 1, // 雇佣台数
    freshTimer: null, // 夺宝10s刷新一次计时器    
    secsTimer: null, // 秒钟倒计时器
    recLastBtn: null, // 上一次点击的记录按钮
    ranks: [], // 排名历史记录数据
    hasInitAward: 0, // init flag
    awardDate: '', // 领取奖励日期
    awardNum: 0, // 领取奖励场次
    awardAjaxLock: 0, // 0 未锁
    awardClkCount: 0, // 领取点击按钮次数
    awardAnimCount: 0, // 领取动画播放次数
    awardId: 0, // 最大获奖id，默认0
    awardNext: 1, // 是否下一个，默认1
    awardCrystal: 0, // 获奖秘银数
    hasInitRaider: false,
    synchroFlag: true, // 是否前后台同步时间
    userid: '',   
    
    init: function() {
        var _ids = ids, payid;
         
         // tabs
        ids.tabs = _ids.box.find('nav > a');      
        ids.tabs.on('tap', Raider.switchTab);
        
        // load
        Raider.loadRaider();      
        
        // 购买
        _ids.pay.on('tap', Raider.pay);
        _ids.pop_confirm.find('a.ok_js').on('tap', Raider.okPay);
        
        // close
        $('a.close_js, a.g-close').on('tap', function() {
            ids.pops.hide();
        });
        
        // rec
        _ids.recbox.on('tap', Raider.viewRec);       
        
        // 充值
        payid = $('a.pay_btn_js');
        payid.on('tap', function() {            
            clearTimeout(Raider.freshTimer);
        });
        Pay.init($('a.pay_btn_js'), Raider.paySuccessCallFn, null, {closeFn: Raider.closePayFn});
    },
    closePayFn: function() {       
       Raider.loadRaider();
    },
    paySuccessCallFn: function(p) {
        if (p.silver) {
            ids.mysilverid.html(+ids.mysilverid.text() + p.silver);
        }
    },
    switchTab: function() {
        var index, callFn = [Raider.loadRaider, Raider.loadRec, Raider.loadAward];  
        
        if ($(this).hasClass('on') || Raider.tabLock) return;
        index = $(this).index();
        ids.tabs.removeClass().eq(index).addClass('on');
        ids.sections.hide().eq(index).show();
        if (index === 2) { // 领取重置数据
            Raider.awardId = 0;
            Raider.awardNext = 1;
            ids.getprev && ids.getprev.addClass('btn-link-disable');
            clearTimeout(Raider.freshTimer);
        }
        index === 1 && clearTimeout(Raider.freshTimer);
        callFn[index]();
    },    
    
    /* 夺宝 */
    loadRaider: function() {
        clearTimeout(Raider.freshTimer);
        $.ajax({
            type: 'POST',
            url: config.info,                                             
            dataType: 'json', 
            success: function(data) {
                var coks; // [场次，秘银数]
                
                switch (data.r) {
                    case 0:                       
                        if (!Raider.hasInitRaider) {                                                                     
                            Raider.hasInitRaider = true;
                            Raider.userid = getCookie('userid');      
                            Raider.popOnceTip();
                        }          
                        if (+data.total_silver !== -1) {
                            setCookie('raiderslv_total_' + Raider.userid, data.s_num + '|' + data.total_silver, {expires: (new Date()).getTime() + 30000, domain: document.domain});
                        } else { // -1, 频率限制
                            coks = getCookie('raiderslv_total_' + Raider.userid);
                            coks = coks ? coks.split('|') : 0;
                            data.total_silver = (coks && +coks[0] === +data.s_num) ? coks[1] : 0;                                    
                        }
                        Raider.setInfo1(data);
                        Raider.setFreshTimer();                       
                        break;
                    case - 501:
                    case 131: // useid不合法
                    case 132: // sessionid不合法
                    case 133: // origin不合法                
                        Raider.loseSession('raider_loadraider_count', Raider.loadRaider);
                        break;
                    default:
                        popTip(data.rd);
                }                    
            }
        });
    },
    setInfo1: function(data) {
        var _ids = ids, 
            status = +data.status;
        
        (+data.left_time > 60) && (Raider.synchroFlag = true);
        Raider.synchroFlag && _ids.timeid.html(Raider.getCC(data));        
        Raider.setInfo2(data);                
        Raider.setPayBtns(status ? 0 : 1);         
        Raider.crystal = +data.account_silver;
        Raider.hireNum = +data.hire_num;              
        +data.has_award ? _ids.tabs.eq(2).show() : _ids.tabs.eq(2).hide();
    },
    setInfo2: function(data) {
        var _ids = ids, htmls,
            status = +data.status;
    
         htmls = [              
                (status === 0 ? '<h1>总产量<em><strong>' + data.total_silver + '</strong></em>万秘银，幸运台数<em><strong>' + data.curr_avg + '</strong></em></h1>'
                            : status === 1 ? '<h1><em><strong>已结束夺宝，等待秘银结算...</strong></em></h1>'
                                           : '<h1><em><strong>已结束夺宝，<a id="viewRs">查看第' + data.s_num + '场结果></a></strong></em></h1>'),                
                        '<p>（幸运台数是人均雇佣台数的1.1倍，大于它才有机会获奖！）</p>',
                '<div class="db-hire-txt">',
                    '<strong>已雇佣<br/>×' + data.hire_num + '</strong>',
                '</div>'
                ];
        _ids.stateid.html(htmls.join(""));
        _ids.mysilverid.html(data.account_silver); // 账户余额
        status === 2 && $('#viewRs').unbind('tap').on('tap', function() {                            
                            ids.box.find('nav > a').eq(1).trigger('tap');
                        });   
    },
    getCC: function(data) {
        var status = +data.status,
            num = +data.s_num;
          
        // status: 0-游戏中, 1-结算中, 2-结算完        
        return status === 0 ? '今日第' + num + '场<strong class="secs_js">' + Raider.getTimeDisp(+data.left_time) + '</strong>'
                            : status === 1 ? '今日第' + num + '场'                                           
                                           : '下一场马上开始';                                            
                                          
    },        
    getTimeDisp: function(left) {                
        if (left > 60) {                        
            return '夺宝时间剩余' + Math.ceil(left/60) + '分钟<span>.</span><span>.</span><span>.</span>';
        } else if (left > 10) {                  
            setTimeout( function() {         
                Raider.synchroFlag = false;
                Raider.doSecsTimer();                        
            }, 990);
            return '夺宝时间剩余<em>' + left + '</em>秒';
        } else {            
            return '夺宝时间不足10秒<span>.</span><span>.</span><span>.</span>';
        }              
    },
    doSecsTimer: function() {       
        clearTimeout(Raider.secsTimer);
         var secsid = ids.timeid.find('strong.secs_js'),
             secs = +secsid.find('em').text();              
         
        if (secs > 10) { // <em>x</em>秒，js加
            secsid.html('夺宝时间剩余<em>' + (secs - 1) + '</em>秒');
            Raider.secsTimer = setTimeout(function() {
                Raider.doSecsTimer();
            }, 1000);
        } else {
            secsid.html('夺宝时间不足10秒<span>.</span><span>.</span><span>.</span>');
            Raider.synchroFlag = true;
        }        
    },
    setPayBtns: function(isOn) {
        var btns = ids.pay.find('a');
        isOn ? btns.removeClass('btn-3').addClass('btn-1') : btns.removeClass('btn-1').addClass('btn-3');        
    },
    pay: function(e) {           
        var src = e.target,
            $srcid = $(src),
            tag = src.nodeName.toLowerCase(),
            num,
            tipCok = getCookie('raider_tip_' + Raider.userid);
          
        if ((tag !== 'a' && tag !== 'i') || (tag === 'a' && $srcid.hasClass('btn-3')) || (tag === 'i' && $srcid.parent().hasClass('btn-3'))) return;        
        num = tag === 'a' ? src.getAttribute('data-v') : src.parentNode.getAttribute('data-v');
        Raider.num = +num;
        if (tipCok && tipCok === 'close') {
            Raider.toPay();
        } else {
            ids.pop_confirm.find('p.tip_js').html(Raider.hireNum !== 0 ? '再雇佣' + num + '台矿机继续夺宝吗？' : '雇佣' + num + '台矿机参与夺宝吗？');
            ids.pop_confirm.show();
        }                                  
    },
    okPay: function() {
        var popid = ids.pop_confirm,
            v = popid.find('input')[0].checked,
            userid = Raider.userid;
    
        v && userid && setCookie('raider_tip_' + userid, 'close', {expires: getZeroTime(), domain: document.domain});        
        ids.pop_confirm.hide();
        Raider.toPay();
    },
    toPay: function() {
        clearTimeout(Raider.freshTimer);
        popLoading('正在雇佣请稍等');
        $.ajax({
            type: 'POST',
            url: config.hire,         
            data: {num: Raider.num},
            dataType: 'json', 
            success: function(data) {
                var nums, crystal, tips, deccryst;
                ids.pop_loading.hide();
                switch(+data.r) {
                    case 0:                        
                        nums = Raider.hireNum + Raider.num;
                        deccryst = 10000 * Raider.num;
                        crystal = Raider.crystal - 10000 * Raider.num;
                        Raider.setInfo2({'status': 0, 'total_silver': data.total_silver, 'curr_avg': data.curr_avg, 'hire_num': nums, 'account_silver': crystal});   
                        Raider.hireNum = nums;
                        Raider.crystal = crystal;
                        Raider.setFreshTimer();
                        location.href = config.changesilver + '?dec=' + deccryst + '&add=0';  
                        break;
                    case -10:
                    case -11:
                    case -12:
                    case -13:
                        tips = {'-10': '本场已结束，请下一场早点噢…', 
                                '-11': '本场已结束，请下一场早点噢…', 
                                '-12': '秘银余额不足噢…',
                                '-13': '本场人数已满，请下一场早一点噢…'};  
                        popTip(tips[data.r]);
                        Raider.loadRaider();
                        break;
                    case -500:
                        popTip(data.rd);
                        break;
                    default:    
                        popTip('服务器忙请过会儿再试…');                                               
                }                                                       
            }
        });  
    },       
    setFreshTimer: function() {
        Raider.freshTimer = setTimeout(Raider.loadRaider, 5000);
    },
    popOnceTip: function() {
        var userid = Raider.userid;                
        if (!getCookie('raiderslv_poponcetip2_' + userid)) {     
            popTip('玩法升级：计算人均雇佣台数1.1倍为幸运数，大于等于且最接近幸运数的10个雇佣台数的用户获奖。');
            userid && setCookie('raiderslv_poponcetip2_' + userid, 'true', {expires: 'year'});
        }        
    },
    
    /* 记录 */
    loadRec: function() {             
        Raider.tabLock = 1;
        $.ajax({
            type: 'POST',
            url: config.history,                                             
            dataType: 'json', 
            success: function(data) {                     
                if (data.r === 0) {                            
                    Raider.setRec(data);
                } else {                                         
                   popTip('服务器忙请过会儿再试…');
                }      
                Raider.tabLock = 0;
            }, 
            error: function() {
                Raider.tabLock = 0;
                popTip('服务器忙请过会儿再试…');
            }
        });
    },
    setRec: function(data) {                
        var _ids = ids,
            ranks = [],
            list = data.list, htmls = [],
            i = 0, len = list.length,
            recbox = _ids.recbox;
            
        if (len === 0) {
            recbox.html('<p class="rec-none">暂无记录</p>');        
            recbox.show();
            return;
        }
    
        for (; i < len; i++) {            
            htmls[i] = '<div class="rec-unit ' + (i === 0 && 'rec-unit-show') + '">'
                        +    '<div class="rec-txt">'
                        +        '<p class="rec-date">' + Raider.getDateStr(list[i].time_id) + '第' + list[i].s_num + '场（已结束）</p>'
                        +        '<p class="rec-num">共有' + list[i].user_count + '人参与，总秘银产量<em><strong>' + list[i].silver_count + '</strong>万</em></p>'
                        +        (i !== 0 ? '<a class="btn-unfold" data-v="' + i + '">展 开</a>' : '<a class="btn-fold" data-v="' + i + '" id="rec1">收 起</a>')
                        +    '</div>'
                        +    '<div class="rec-list">' + (i === 0 ? Raider.getRankStr(list[i].user_arr) : '-') + '</div>'
                        + '</div>';
            ranks[i] = list[i].user_arr;
        }
        recbox.html('<div class="rec-main">' + htmls.join("") + '</div>');        
        recbox.show();
        
        Raider.ranks = ranks;        
        ids.reclist = recbox.find('div.rec-list');
        Raider.recLastBtn = $('#rec1');
    },   
    getRankStr: function(list) {        
        var i = 0, 
            len = list.length, 
            ranks = [], htmls = [], ids = [],
            myId = list[len-1].miner_id, 
            myRank = +list[len-1].rank, // 最后一名有可能是'-' 
            myBingo = false;
                    
        for (; i < len - 1; i++) {            
            if (!myBingo && myId === list[i].miner_id) {
                myBingo = true;
            }          
            ids.push(list[i].miner_id);               
            if (i !== 0 && list[i].rank === list[i-1].rank) { // 并列情况               
                ranks[ranks.length - 1] = '<li class="' + (myBingo && myRank === +list[i].rank ? 'highlight_bg' : '') + '">'
                                        +    '<div class="u">' + list[i].rank + '<i class="i-bl">并列</i></div>'
                                        +    '<div class="u">' + Raider.getColspans(ids, myId) + '</div>'
                                        +    '<div class="u">' + list[i].hire_num + '</div>'
                                        +    '<div class="u">' + list[i].silver + '万</div>'                                       
                                        + '</li>';
            } else {                
                ranks.push('<li class="' + (myBingo && myRank === +list[i].rank ? 'highlight_bg' : '') + '">'
                        +    '<div class="u">' + list[i].rank + '</div>'
                        +    '<div class="u"><span class="ids">' + (list[i].miner_id !== myId ? list[i].miner_id : '我自己') + '</span></div>'
                        +    '<div class="u">' + list[i].hire_num + '</div>'                        
                        +    '<div class="u">' + list[i].silver + '万</div>'
                        + '</li>');
               ids.length = 0;
               ids[0] = list[i].miner_id;               
            }                        
        }
        
       htmls = len === 1 && +list[0].silver === 0 ? Raider.getRankConts('') : Raider.getRankConts(ranks);
       if (myRank && !myBingo) {
           htmls.push(
                '<div class="rec-mylist">'
                        +    '<ul class="rec-list-main">' // my rank
                        +        '<li>'
                        +            '<div class="u">' + list[len-1].rank + '</div>'
                        +            '<div class="u">我自己</div>'
                        +            '<div class="u">' + list[len-1].hire_num + '</div>'
                        +            '<div class="u">' + list[len-1].silver + '万</div>'
                        +        '</li>'
                        +    '</ul>'
                        + '</div>'
          );
       }
       return htmls.join("");
    },
    getColspans: function(ids, myId) {
        var i = 0, len = ids.length, htmls = [];
        for (; i < len; i++) {
            htmls[i] = '<span class="ids">' + (ids[i] !== myId ? ids[i] : '我自己') + '</span>';
        }
        return htmls.join("");
    },
    getRankConts: function(arr) {
        var htmls = ['<ul class="rec-list-tit">',
                    '<li>',
                        '<div class="u">排名</div>',
                        '<div class="u">矿主ID</div>',
                        '<div class="u">矿机数</div>',
                        '<div class="u">获得秘银数</div>',
                    '</li>',
                '</ul>',
                '<div class="rec-listbox">',
                        '<ul class="rec-list-main">',
                            typeof arr === 'object' ? arr.join("") : '<li>无用户获奖</li>',
                        '</ul>',
                '</div>'];
         return htmls;
    },
    viewRec: function(e) {
        var src = e.target,
            $srcid = $(src),
            tag = src.nodeName.toLowerCase(),
            v;

        if (tag !== 'a') return;
        if (src.getAttribute('class') === 'btn-fold') { // 收起
            $srcid.parent().parent().removeClass('rec-unit-show');
            $srcid.attr('class', 'btn-unfold').html('展 开');
        } else { // 展开
            ids.reclist.html('');
            v = src.getAttribute('data-v');
            ids.reclist.eq(v).html(Raider.getRankStr(Raider.ranks[v]));            
            $srcid.parent().parent().addClass('rec-unit-show');
            $srcid.attr('class', 'btn-fold').html('收 起');
            ($srcid.attr('data-v') !== Raider.recLastBtn.attr('data-v')) && Raider.recLastBtn.attr('class', 'btn-unfold').html('展 开');
            Raider.recLastBtn = $srcid;
        }        
    },
    
    /* 领取 */
    loadAward: function() {         
        Raider.hasInitAward === 0 && Raider.awardInit();             
        $.ajax({
            type: 'POST',
            url: config.awardinfo,      
            data: {id: Raider.awardId, is_next: Raider.awardNext},
            dataType: 'json', 
            success: function(data) {
                ids.pop_loading.hide();
                if (data.r === 0) {                                 
                    Raider.setAward(data);
                } else {                                        
                   popTip('服务器忙请过会儿再试…');
                }                                           
            }
        });
    },
    awardInit: function() { 
        var animid = ids.awardbox.find('i[data-anim]'),
            getid = $('#get'),
            getprev = $('#getPrev'),
            getnext = $('#getNext');
        
        Raider.hasInitAward = 1;
        ids.animid = animid;
        ids.getid = getid;
        ids.getprev = getprev;
        ids.getnext = getnext;
        
        // 领取上下一场
        getprev.on('tap', Raider.getOther);
        getnext.on('tap', Raider.getOther);
        
        // 领取
        getid.on('tap', Raider.getAward);
        
        // 动画结束
        animid.on('animationend webkitAnimationEnd', function () {        
            Raider.awardAnimCount += 1;
            $(this).removeClass('i-receive-crystal-ani');
            if (Raider.awardAnimCount < Raider.awardClkCount) {
                setTimeout(function() {                   
                    animid.addClass('i-receive-crystal-ani');
                }, 0);
            }          
       });      
       
       preloadImgs(['../../img/kcv3/public/pop_txtbg.png']);
    },
    setAward: function(data) {
        var boxid = ids.awardbox,
            getid = ids.getid;
    
        boxid.find('div[data-time]').html('<p>夺宝奇兵' + Raider.getDateStr(data.time_id) + '第' + data.s_num + '场</p>');
        boxid.find('div[data-crystal]').html('<p>获得<em >' + data.silver + '</em>秘银！</p>');
        +data.has_next ? Raider.awardNext ? ids.getnext.removeClass('btn-link-disable') : ids.getprev.removeClass('btn-link-disable')
                       : Raider.awardNext ? ids.getnext.addClass('btn-link-disable') : ids.getprev.addClass('btn-link-disable');                  
         Raider.awardId = data.id;
                
        if (!+data.has_get) { // 未领取
            getid.prev()[0].style.visibility = 'visible';
            getid.show().next().hide(); // 置按钮亮
            Raider.awardClkCount = 0;
            Raider.awardAnimCount = 0;
            Raider.awardDate = data.time_id;
            Raider.awardNum = +data.s_num;
            Raider.awardCrystal = +data.silver;
        } else {
            getid.prev()[0].style.visibility = 'hidden';
            getid.hide().next().show(); // 置按钮灰
        }               
    },
    getAward: function() {        
        Raider.awardOpenAnim();
        if (Raider.awardAjaxLock === 1) return false;       
        Raider.awardAjaxLock = 1;
        $.ajax({
            type: 'POST',
            url: config.awardget,        
            data: {time_id: Raider.awardDate, s_num: Raider.awardNum},
            dataType: 'json',
            success: function(data) {
               Raider.awardAjaxLock = 0;
               if (+data.r === 0) { location.href = config.changesilver + '?dec=0&add=' + Raider.awardCrystal;}
            },
            error: function() {
                Raider.awardAjaxLock = 0;
            }
        });
        return false;
    }, 
    awardOpenAnim: function() {                
        Raider.awardClkCount += 1;                           
        ids.animid.addClass('i-receive-crystal-ani');
        if (Raider.awardClkCount === 3) {
            ids.getid.prev()[0].style.visibility = 'hidden';
            ids.getid.hide().next().show();
        }        
    },
    getOther: function(e) {
        var id = $(this).attr('id');        
        
        if ($(this).hasClass('btn-link-disable')) return;
        popLoading('请稍候');
        Raider.awardNext = id === 'getNext' ? 1 : 0;
        if (id === 'getNext') {
            ids.getprev.removeClass('btn-link-disable');
            Raider.awardNext = 1;
        } else {
            ids.getnext.removeClass('btn-link-disable');
            Raider.awardNext = 0;
        }
        Raider.loadAward();
    },
    // 获取日
    getDateStr: function(t) {
	var dt, m, d, today;
	
	dt = new Date();
	m = dt.getMonth() + 1;
	d = dt.getDate();
	m = m < 10 ? '0' + m : m;
	d = d < 10 ? '0' + d : d;
	today = "" + dt.getFullYear() + m + d;	
	return t === today ? '今日' : +t.replace(/^\d{6}(\d{2})$/, '$1') + '日'; 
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
            pop_pay.find('iframe').attr('src',  'https://1-api-red.xunlei.com/?r=kcv3/pay&tab=' + $(this).data('type') + '&srcid=6');            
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
    ids.pop_loading.hide();
    popTip('网络不稳定，请稍后再试');
}

function getCookie(name) {
     var arrstr = document.cookie.split("; "),
         aCrumb;

     for (var i = 0, len = arrstr.length; i < len; i++) {
          aCrumb = arrstr[i].split("=");
          if (aCrumb[0].replace(/^\s*|\s*$/, "") === name) {
               if (aCrumb[1]  && aCrumb[1] !== "undefined") {
                    try{
                         var s = decodeURIComponent(aCrumb[1]);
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

function getZeroTime() {
    var dt = new Date(),
        ms;

     ms = new Date(dt.getTime() + 86400000 - (dt.getHours() * 60 * 60 + dt.getMinutes() * 60 + dt.getSeconds()) * 1000);
    return ms;            
}

function popLoading(msg) {
    var popid = ids.pop_loading;
    popid.find('p.g-pop-loading').html(msg + '<span>.</span><span>.</span><span>.</span>');
    popid.show();
}

function popTip(msg) { 
    var popid = ids.pop_tip;            
    popid.find('p.ctr').html(msg);  
    popid.show();
}

function preloadImgs(imgs) {
    var oImg = [],
        i = 0, len = imgs.length;

    for (; i < len; i++) {
        oImg[i] = new Image();
        oImg[i].src = imgs[i];
    }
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
    
     document.cookie = sCookie;         
}

function setScale() {
    var zoom = $(window).width() / 540;
    var winH = $(window).height();    
    
    $('div.dbqb, div.g-popwp').css({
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

/******************** 初始化 - BEGIN ********************/
$('body').append('<iframe src="crystalcmd://settitle/?title=夺宝奇兵" style="display:none;"/>');
setScale();
$(document).on('ajaxError', dealAjaxError);
ids = (function() {
    var box = $('#box'),
        sections = box.find('section'),
        raiderbox = sections.eq(0),
        recbox = sections.eq(1),
        awardbox = sections.eq(2),
        timeid = raiderbox.find('p[data-time]'),
        stateid = raiderbox.find('div[data-state]'),
        mysilverid = raiderbox.find('span[data-silver]'),
        pay = $('#pay'),
        pops = $('div.g-pop'),
        pop_confirm = $('#pop_confirm'),
        pop_loading = $('#pop_loading'),
        pop_tip = $('#pop_tip');
        
    /* 代码内部新增id
      var reclist = recbox.find('div.rec-list'),
          animid = ids.awardbox.find('i[data-anim]'), 
          getid = $('#get'), 
          tabs = box.find('nav > a'),
          getprev = $('#getPrev'),
          getnext = $('#getNext');
    */
    return {
        box: box,
        sections: sections,
        raiderbox: raiderbox,
        recbox: recbox,
        awardbox: awardbox,
        timeid: timeid,
        stateid: stateid,
        mysilverid: mysilverid,
        pay: pay,
        pops: pops,
        pop_confirm: pop_confirm,
        pop_loading: pop_loading,
        pop_tip: pop_tip
    };
})();
Raider.init();
setTagAActive();
/******************** 初始化 - END **********************/
})(Zepto, window);