(function ($, window) {
var document = window.document;
var location = window.location;
var sessionStorage = window.sessionStorage;
var ids;

var config = {
    // 后台接口
    getword: './index.php?r=monkey/getword',
    myword: './index.php?r=monkey/myword',
    delword: './index.php?r=monkey/delword',
    gethongbao: './index.php?r=monkey/gethongbao',
    openhongbao: './index.php?r=monkey/openhongbao',
    myhongbao: './index.php?r=monkey/myhongbao',

//    getword: '/qin/monkeyRtn.php?r=getword',
//    myword: './qin/monkeyRtn.php?r=myword',
//    delword: './qin/monkeyRtn.php?r=delword',
//    gethongbao: './qin/monkeyRtn.php?r=gethongbao',
//    openhongbao: './qin/monkeyRtn.php?r=openhongbao',
//    myhongbao: './qin/monkeyRtn.php?r=myhongbao',    

    // 原生接口
    wtcok: 'crystalcmd://writecookie/', // 重写cookie
    openbx: 'crystalcmd://openBx/',
    
    // 样式表
    cls: {
            '新': 'new',
            '年': 'nian',
            '快': 'kuai',
            '乐': 'le',
            '大': 'da',
            '吉': 'ji',
            '招': 'zhao',
            '财': 'cai',
            '进': 'jin',
            '宝': 'bao',
            '万': 'wan',
            '事': 'shi',
            '如': 'ru',
            '意': 'yi',
            '利': 'li',
            '心': 'xin',
            '想': 'xiang',
            '成': 'cheng',
            '恭': 'gong',
            '喜': 'xi',
            '发': 'fa',
            '猴': 'hou'
        }
};

var Monkey = {
    isDoDel: false, // 是否执行删除操作    
    wishids: [null, null, null, null], // 召唤红包的字库id
    wishWords: [null, null, null, null], // 召唤红包的字
    wishLiObjs: [null, null, null, null], // 所在字库中的li对象
    libid: 0, // 红包id    
    fillCount: 0, // 填入字数    
    libTotal: 0, // 字库总共字数
    recLiObj: null,
    init: function() {
        var page = getURLP('page') || 'word', // word - 字页面， lib - 字库页面
            loadFn = {
                word: 'loadWord', 
                lib: 'loadLib' 
            },
            _ids = ids;
            
         Monkey[loadFn[page]]();        
         $('a.close_js').on('tap', function() {
             _ids.pops.hide();
         });
         $('a.rec_close_js').on('tap', function() {
             _ids.pop_rec.hide();
         });
         
         $('a.goLib_js').on('tap', Monkey.goLib);
         
         /* 字库 */         
         // rule
         _ids.libbox.find('a.mon-rule').on('tap', function() {
             $('#pop_rule').show();
         });
         
         // 点击字库列表
         _ids.liblist.on('tap', Monkey.clkLib);
         
         // 点击祝福列表
         _ids.wishks.on('tap', Monkey.clkWish);
         
         // 整理字库 / 整理完成
         _ids.cleanlibbtn.on('tap', Monkey.editLibBtn);
         
         // 召唤红包
         _ids.libbox.find('a.callPacket_js').on('tap', Monkey.callRedPacket);
         
         // get gift
         _ids.pop_success.find('a.getGift_js').on('tap', function() {
             Monkey.getGift();
         });
         
         // rec
         _ids.libbox.find('a.mon-record').on('tap', Monkey.loadRec);
         _ids.pop_rec.find('ul').on('tap', Monkey.recGiftBtn);
         
         preloadImgs(['/img/kcv3/public/pop_txtbg.png']);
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
    
    /* 字 */   
    goLib: function() {
        ids.pop_word.hide();
        $('#pop_full').hide();                
        Monkey.loadLib();
    },
    loadWord: function() {       
        $('#loading1').show();       
        $.ajax({
            type: 'POST',
            url: config.getword,                             
            dataType: 'json',
            success: function(data) {                
                switch (data.r) {
                    case 0:
                        $('#loading1').hide();
                        Monkey.setWord(data.word);
                        break;
                    case 10901: // 字库已满
                        $('#loading1').hide();
                        $('#pop_full').show();
                        break;
                    case - 501:
                    case 131: // useid不合法
                    case 132: // sessionid不合法
                    case 133: // origin不合法                                 
                        Monkey.loseSession('Monkey_word', Monkey.loadWord);
                        break;
                    default:
                        popTip(data.rd);
                }                   
            }
        });       
    },
    setWord: function(word) {
        var id = ids.pop_word;
        id.find('div.pop-mon-txtbox').html('<i class="i-' + config.cls[word] + '-t">' + word + '</i>');
        id.show();
    },
    
    /* 字库 */
    callRedPacket: function() {       
        var wids = Monkey.wishids;
        if (wids.indexOf(null) !== -1) {
            popTip('请填入祝福');
            return;
        }
        ids.pop_loading.show();
        $.ajax({
            type: 'POST',
            url: config.gethongbao,    
            data: {sl_id1: wids[0], sl_id2: wids[1], sl_id3: wids[2], sl_id4: wids[3]},
            dataType: 'json',
            success: function(data) {
                ids.pop_loading.hide();
                switch (data.r) {
                    case 0:                        
                        Monkey.popWish();                        
                        Monkey.libid = data.hongbao_id;
                        
                        // reset
                        Monkey.wishids = [null, null, null, null];
                        Monkey.wishWords = [null, null, null, null];
                        Monkey.wishLiObjs = [null, null, null, null];
                        Monkey.fillCount = 0;
                        ids.wishks.find('i').hide().prev().show();
                        break;               
                    case 10903: // 召唤祝福语不对
                        popTip('您所填入的召唤祝福语不对<br/>红包不愿意出来哟');
                        break;
                    default:
                        popTip(data.rd);
                }                   
            }
        }); 
    },
    clkLib: function(e) {
        var src = e.target,
            tag = src.nodeName.toLowerCase(),
            pnode, info = [];
    
        if (tag !== 'i' && tag !== 'a') return;        
        pnode = tag === 'i' || tag === 'a' ? src.parentNode.parentNode : src.parentNode;
        info = pnode.getAttribute('data-info').split('|');        
            
        pnode.style.display = 'none';
        Monkey.isDoDel ? Monkey.delLib(info[0]) : Monkey.fillLib(info, pnode);       
        Monkey.libTotal === 0 && ids.cleanlibbtn.hide();        
    },       
    clkWish: function() {        
        var _this = $(this),
            index = _this.data('i'),
            wishLiObj = Monkey.wishLiObjs[index];
    
        if (wishLiObj !== null) {
            wishLiObj.style.display = '';
            _this.find('i').hide().prev().show();                    
            ids.cleanlibbtn.show();                  
            Monkey.fillCount -= 1;
            Monkey.libTotal += 1;
            Monkey.wishids[index] = null;
            Monkey.wishWords[index] = null;
            Monkey.wishLiObjs[index] = null;
        }       
    },
    delLib: function(id) {
        ids.pop_loading.show();        
        $.ajax({
            type: 'POST',
            url: config.delword,       
            data: {sl_id: id},
            dataType: 'json',
            success: function(data) {
                var popid;
                ids.pop_loading.hide();
                switch (data.r) {
                    case 0:
                        Monkey.libTotal -= 1;
                        Monkey.libTotal === 0 && ids.cleanlibbtn.hide() && ids.listtip.show();                                                                  
                        break;                                       
                    default:
                        popTip(data.rd);
                }                   
            }
        }); 
    },
    editLibBtn: function() {        
        if (Monkey.isDoDel) {  // 点击 - 整理完成       
            ids.libbox.find('div.mon-deletebox').hide();
            ids.cleanlibbtn.html('整理字库');
            Monkey.isDoDel = false;
        } else { // 点击 - 整理字库            
            ids.libbox.find('div.mon-deletebox').show();         
            ids.cleanlibbtn.html('整理完成');
            Monkey.isDoDel = true;
        }
    },    
    fillLib: function(info, pnode) {       
        var i = 0, wids, words, objs, kid;            
    
        if (Monkey.fillCount > 4) return;                            
        wids = Monkey.wishids;
        words = Monkey.wishWords;
        objs = Monkey.wishLiObjs;        
        for (; i < 4; i++) {
            if (wids[i] === null) {
                kid = ids.wishks.eq(i);        
                kid.find('span').hide().next().removeClass().addClass('i-' + config.cls[info[1]] +  '-t').html(info[1]).show();   
                Monkey.fillCount += 1;
                Monkey.libTotal -= 1;
                wids[i] = info[0];
                words[i] = info[1];
                objs[i] = pnode;
                break;
            }
        }        
    },    
    getGift: function(id) { // type - 0,召唤红包 - 1,立即领取        
        var type = typeof id !== 'undefined' ? 1 : 0,
            id = type ? id : Monkey.libid;
    
        if (!id) return;        
        ids.pop_success.hide();
        ids.pop_loading.show();
        $.ajax({
            type: 'POST',
            url: config.openhongbao,       
            data: {hongbao_id: id},
            dataType: 'json',
            success: function(data) {
                var popid;
                ids.pop_loading.hide();
                switch (data.r) {
                    case 0:
                        popid = $('#pop_gift');
                        popid.find('div.g-obtain-sum').html('<p>获得<em>' + data.crystal + '</em>水晶！</p>');
                        popid.show(); 
                        if (type) {
                            Monkey.recLiObj.find('span').next().remove();
                            Monkey.recLiObj.append('<i class="i-received">已领取</i>');
                        }
                        
                        // reset
                        Monkey.libid = null;                         
                        location.href = config.openbx + '?deccrystal=0&crystalcount=' + data.crystal;
                        break;                                       
                    default:
                        popTip(data.rd);
                }                   
            }
        }); 
    },
    loadLib: function() {
        $('#loading2').show();                
        $.ajax({
            type: 'POST',
            url: config.myword,                             
            dataType: 'json',
            success: function(data) {                
                switch (data.r) {
                    case 0:
                        $('#loading2').hide();
                        Monkey.setMyLib(data.list);
                        break;                   
                    case - 501:
                    case 131: // useid不合法
                    case 132: // sessionid不合法
                    case 133: // origin不合法                                       
                        Monkey.loseSession('Monkey_lib', Monkey.loadLib);
                        break;
                    default:
                        popTip(data.rd);
                }                   
            }
        }); 
    },
    loadRec: function() {
        ids.pop_loading.show();
        $.ajax({
            type: 'POST',
            url: config.myhongbao,                
            dataType: 'json',
            success: function(data) {
                ids.pop_loading.hide();
                switch (data.r) {
                    case 0:
                        data.list.length !== 0 ? Monkey.setRec(data.list) : popTip('暂无红包记录');
                        break;                                  
                    default:
                        popTip(data.rd);
                }                   
            }
        }); 
    },
    popWish: function() {
        var popid = ids.pop_success,            
            cls = {
                '猴年大吉': 'i-text-hndj',
                '万事如意': 'i-text-wsry',
                '招财进宝': 'i-text-zcjb',
                '心想事成': 'i-text-xxsc',
                '恭喜发财': 'i-text-gxfc', 
                '大吉大利': 'i-text-djdl'
            },
            words = Monkey.wishWords.join("");
    
        popid.find('i.i-text').removeClass().addClass('i-text ' + cls[words]).html(words);
        popid.show();        
    },
    recGiftBtn: function(e) {
        var src = e.target,
            tag = src.nodeName.toLowerCase();
    
        if (tag !== 'a') return;
        Monkey.recLiObj = $(src.parentNode);        
        Monkey.getGift(src.getAttribute('data-id'));
    },
    setMyLib: function(list) {
        var cls = config.cls,
            htmls = [], i = 0, len = list.length;
    
        if (len === 0) {
            ids.listtip.show();
            ids.cleanlibbtn.hide();           
        } else {
            for (; i < len; i++) {             
             htmls.push('<li data-info="' + list[i].sl_id + '|' + list[i].word + '">'
                        +   '<div class="singletxt"><i class="i-' + cls[list[i].word] +  '">' + list[i].word + '</i></div>'
                        +    '<div class="mon-deletebox" style="display:none;"><a class="mon-delete"></a></div>'
                        + '</li>');
            }
            ids.liblist.html(htmls.join("")).show();  
            ids.cleanlibbtn.show();             
        }               
         ids.libbox.show();
         Monkey.libTotal = len;
    },
    setRec: function(list) {
        var htmls = [], i = 0, len = list.length;
        for (; i < len; i++) { // status - 0: 未领取，1：已领取
            +list[i].status ? htmls.push('<li>'
                                            + '<i class="i-mon-hb-open"></i>'
                                            + '<span>' + list[i].f4 + '</span>'
                                            + '<i class="i-received">已领取</i>'
                                      + '</li>')
                            : htmls.push('<li>'
                                            + '<i class="i-mon-hb"></i>'
                                            + '<span>' + list[i].f4 + '</span>'
                                            + '<a class="btn-mon-finish" data-id="' + list[i].hongbao_id + '">立即领取</a>'
                                      + '</li>');            
        }
        ids.pop_rec.find('ul').html(htmls.join(""));
        ids.pop_rec.show();
    }
};

// 设置ajax全局默认错误函数，当global=true时执行，默认true
function dealAjaxError() {
    ids.pops.hide();
    popTip('网络不稳定，请稍后再试');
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

function setScale() {
    var loading1 = $('#loading1'),
        loading2 = $('#loading2'),
        zoom = $(window).width() / 540,
        zoom2 = parseInt($('div.g-pop-main-big-th').css("width")) / 540,
        zoom3 = parseInt(loading2.css("width")) / 540,
        winH = $(window).height();

    $('div.monkey, div.g-popwp, div.loadingpage-wp').css({
        "-webkit-transform-origin": "top left",
        "-webkit-transform": "scale(" + zoom + ")",
        "height":winH / zoom
    });
    loading1.find('div.loadingpage-wp').css({
        "-webkit-transform-origin": "top left",
        "-webkit-transform": "scale(" + zoom2 + ")",
        "height":winH / zoom2
    });
    loading2.find('div.loadingpage-wp').css({
        "-webkit-transform-origin": "top left",
        "-webkit-transform": "scale(" + zoom3 + ")",
        "height":winH / zoom3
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

/************ 初始化 - BEGIN ************/
setScale();
$(document).on('ajaxError', dealAjaxError);

ids = (function() {
    var libbox = $('#libBox'),
        liblist = libbox.find('ul'),
        cleanlibbtn = libbox.find('a.cleanLib_js'),
        wishks = libbox.find('div.mon-txt-inner'),        
        pop_loading = $('#pop_loading'),
        pop_rec = $('#pop_rec'),
        pop_success = $('#pop_success'),
        pop_tip = $('#pop_tip'),
        pop_word = $('#pop_word'),
        pops = $('div.g-pop:not(.no_js)'),
        listtip = libbox.find('p.mon-no-character');
    
    return {
        libbox: libbox,
        liblist: liblist,
        cleanlibbtn: cleanlibbtn,
        wishks: wishks,
        pop_loading: pop_loading,
        pop_rec: pop_rec,
        pop_success: pop_success,
        pop_tip: pop_tip,
        pop_word: pop_word,
        pops: pops,
        listtip: listtip
    };
})();

Monkey.init();
setTagAActive();
/************ 初始化 - END ************/
})(Zepto, window);
