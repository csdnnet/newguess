/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

(function (window, document, $, undefined) {
    'use strict';
    var oInterface = {
        querygold: '/guess/querygold',
        taskinfo: '/guess/taskinfo',
        dotask: '/guess/dotask',
        gettaskaward: '/guess/taskgetgold',
        exchangelist: '/guess/exchangelist',
        exchangeinfo: '/game/exchangeinfo',
        signinstatus: '/guess/signinstatus',
        signinget: '/guess/signinget',
        authinfo: '/game/authinfo',
        getbroadcast: '/game/game-broadcast',
        getbroadcastspe: '/game/special-kind-broadcast',
        drawprize: '/game/draw-prize',
        golddrawprize: '/game/luckydraw-prize',
        getlbcount: '/game/draw-num',
        exchangeprize: '/guess/exchangeprize',
        exchangephone: '/game/draw-recharge',
        getgoldmsg: '/game/unread-goldmsg',
        setgoldmsgread: '/game/set-goldmsg-read',
        report: '/report/collectpv',
        reportxly: '/report/collectpvxly',
        exchangelbmat: '/game/luckydraw-get',
        getrecordlist: '/activity/one-dollar-cash/get-record-count',
        getredpack: '/activity/one-dollar-cash/send-campaign-cash',
    };
    var oParam = urlArgs();
    var $dom = {
        html: $('html'),
        body: $('body'),
        div_everyday_sign: $('#div_everyday_sign'),
        div_popnoscore: $('#div_popnoscore'),
        div_poplbnoscore: $('#div_poplbnoscore'),
        div_poperror: $('#div_poperror'),
        div_no_exlist: $('#div_no_exlist'),
        div_getgoldani: $('#div_getgoldani'),
        div_exchangeinfo: $('#div_exchangeinfo'),
        div_poplotsuc: $('#div_poplotsuc'),
        div_address: $('#div_address'),
        div_color: $('#div_color'),
        div_col: $('#div_col'),
        div_selectcolor: $('#div_selectcolor'),
        div_guidebg: $('#div_guidebg'),
        div_wp: $('#div_wp'),
        div_exchangelist: $('#div_exchangelist'),
        div_exprizepop: $('#div_exprizepop'),
        div_poplb: $('#div_poplb'),
        div_lb: $('#div_lb'),
        div_goldlb: $('#div_goldlb'),
        div_centertxt: $('#div_centertxt'),
        div_goldcentertxt: $('#div_goldcentertxt'),
        div_taskpop: $('#div_taskpop'),
        div_popexfail: $('#div_popexfail'),
        div_popexsuc: $('#div_popexsuc'),
        div_popnogold: $('#div_popnogold'),
        div_lbbtn: $('#div_lbbtn'),
        div_goldlbbtn: $('#div_goldlbbtn'),
        d_getrpacket: $('#d_getrpacket'),
        ul_signlist: $('#ul_signlist'),
        ul_anounce: $('#ul_anounce'),
        ul_lb_anounce: $('#ul_lb_anounce'),
        ul_exlist: $('#ul_exlist'),
        li_goguess: $('#li_goguess'),
        li_gopaopaotang: $('.li_gopaopaotang'),
        li_gopseesaw: $('#li_gopseesaw'),
        li_golb: $('.li_golb'),
        p_errortitles: $('#p_errortitles'),
        p_errorcons: $('#p_errorcons'),
        p_lbabs: $('#p_lbabs'),
        p_goldlbabs: $('#p_goldlbabs'),
        p_tasksmsg: $('#p_tasksmsg'),
        p_exprzietip: $('#p_exprzietip'),
        p_exneedgold: $('#p_exneedgold'),
        p_signprize: $('#p_signprize'),
        a_closesignpop: $('#a_closesignpop'),
        a_getsignprize: $('#a_getsignprize'),
        a_closepoperr: $('.a_closepoperr'),
        a_recharge: $('.a_recharge'),
        a_closepopnoscore: $('.a_closepopnoscore'),
        a_openexchange: $('#a_openexchange'),
        a_closepoplbnoscore: $('#a_closepoplbnoscore'),
        a_gotogametask: $('#a_gotogametask'),
        a_closeexinfo: $('#a_closeexinfo'),
        a_closepopexfail: $('.a_closepopexfail'),
        a_closexprziepop: $('#a_closexprziepop'),
        a_shareprize: $('.a_shareprize'),
        a_closepoplotsuc: $('#a_closepoplotsuc'),
        a_closepopguide: $('#a_closepopguide'),
        a_closepopnogold: $('#a_closepopnogold'),
        a_nogoldgogetgold: $('#a_nogoldgogetgold'),
        a_backScore: $('#a_backScore'),
        a_backGold: $('#a_backGold'),
        a_openlb: $('#a_openlb'),
        a_lbpic: $('#a_lbpic'),
        a_closepoplb: $('.a_closepoplb'),
        a_gettaskgold: $('#a_gettaskgold'),
        a_downtaskurl: $('#a_downtaskurl'),
        a_closeexlist: $('#a_closeexlist'),
        a_closetaskpop: $('#a_closetaskpop'),
        a_openexlist: $('#a_openexlist'),
        a_closepopexsuc: $('#a_closepopexsuc'),
        a_exbtn: $('#a_exbtn'),
        btn_openrank: $('#btn_openrank'),
        btn_exchange: $('#btn_exchange'),
        img_prizelogo: $('#img_prizelogo'),
        img_lotprizelogo: $('#img_lotprizelogo'),
        img_task: $('#img_task'),
        img_exprize: $('#img_exprize'),
        img_btnpic: $('#img_btnpic'),
        span_goldnum: $('#span_goldnum'),
        span_everyday_t: $('#span_everyday_t'),
        i_lb: $('#i_lb'),
        i_goldlb: $('#i_goldlb'),
        h3_exprizename: $('#h3_exprizename'),
        p_exinfotip: $('#p_exinfotip'),
        p_sucextitle: $('#p_sucextitle'),
        p_lotsucextitle: $('#p_lotsucextitle'),
        input_username: $('#input_username'),
        input_email: $('#input_email'),
        input_userphone: $('#input_userphone'),
        input_address: $('#input_address'),
        btn_opensign: $('#btn_opensign'),
        em_getgoldaninum: $('#em_getgoldaninum'),
        em_taskgold: $('#em_taskgold'),
    };
    // var sMuid = parseInt(getCookie('userid'));
    // var sMsid = getCookie('sessionid');
    var oConfig = {
        gold: 0,
        choosesign: 0,
        allheight: 0,
        cansigngetgold: 0,
        istasksuc: true,
        islabatranlateBroadcast: true,
        hasredpack: false,
        taskgameid: null,
        taskgamesucid: null,
        chooseprize: null,
        exchangeid: null,
        timeoutlbbro: null,
        timeoutanipacket: null,
        shareobj: {},
        taskinfo: {},
        redpacketlist: [],
        otimeout: {
            querygold: null,
            goldani: null,
        },
        geterrnum: {
            querygold: 0,
        },
        exprize: {
            6: 5000,
            7: 15000,
            8: 15000,
            9: 20000,
            10: 390000,
            11: 490000,
            12: 790000,
            13: 590000,
            14: 199000,
            15: 96880000,
            16: 15000,
            17: 15000,
            18: 10000,
            19: 50000,
            20: 690000,
            21: 1490000,
            22: 1490000,
            23: 499000,
            24: 100000,
            25: 200000,
            26: 500000,
            27: 34880000,
            28: 690000,
            29: 20000,
            30: 1690000,
            31: 29999,
            32: 22500,
            33: 890000,
            35: 1350000,
            36: 19990000,
            37: 899000,
            38: 399000,
            39: 15000,
            40: 15000,
            41: 5000,
            42: 8880000,
            43: 30000,
            44: 10000,
            45: 5000,
            46: 1,
            47: 1,
            48: 20000,
            49: 1000,
            50: 1140000,
            51: 1250000,
            52: 3190000,
            53: 2000,
            54: 150000,
        },
        taskimgobj: {
            3: '/img/gamecenter/ddt_login.png',
            4: '/img/gamecenter/dz_login.png',
            5: '/img/gamecenter/zll_login.jpg',
            6: '/img/gamecenter/6_login.png',
            7: '/img/gamecenter/7_login.png?v=1',
            9: '/img/gamecenter/mhhy_login.png',
            10: '/img/gamecenter/xln_login.png',
            12: '/img/gamecenter/12_login.png',
            13: '/img/gamecenter/13_login.png',
            14: '/img/gamecenter/14_login.png',
            15: '/img/gamecenter/15_login.png',
            16: '/img/gamecenter/16_login.png',
            17: '/img/gamecenter/17_login.png',
            18: '/img/gamecenter/18_login.png',
            19: '/img/gamecenter/19_login.png',
        },
        taskgoldobj: {
            1: 500,
            2: 500,
            3: 2000,
            4: 1000,
            5: 2000,
            6: 1000,
            7: 5000,
            8: 500,
            9: 1000,
            10: 2000,
            12: 5000,
            13: 2000,
            14: 2000,
            15: 1000,
            16: 1000,
            17: 1000,
            18: 2000,
            19: 1000,
        },
        taskappgamelogo: {
            3: '/img/gamecenter/logo_2.png',
            4: '/img/guess/rw_1.png?v=1',
            5: '/img/gamecenter/logo_5.png',
            6: '/img/gamecenter/logo_6.png?v=1',
            7: '/img/gamecenter/logo_7.png?v=4',
            9: '/img/gamecenter/logo_mhhy.png?v=1',
            10: '/img/gamecenter/logo_xln.png?v=1',
            12: '/img/gamecenter/logo_12.png?v=1',
            13: '/img/gamecenter/logo_13.png?v=1',
            14: '/img/gamecenter/logo_14.png',
            15: '/img/gamecenter/logo_15.png',
            16: '/img/gamecenter/logo_16.png',
            17: '/img/gamecenter/logo_17.png',
            18: '/img/gamecenter/logo_18.png',
            19: '/img/gamecenter/logo_19.png',
        },
        taskappgamename: {
            3: '玩一次百战斗斗堂',
            4: '玩一次口袋德州扑克',
            5: '玩一次猪来了',
            6: '玩一次口袋斗地主',
            7: '玩一次大天使之剑',
            9: '玩一次梦幻花园',
            10: '玩一次杨过与小龙女',
            12: '玩一次仙灵物语',
            13: '玩一次真神之路',
            14: '玩一次正统三国',
            15: '玩一次江山美人',
            16: '玩一次龙腾传世',
            17: '玩一次青云传',
            18: '玩一次桃花源记',
            19: '玩一次葫芦娃',
        },
        taskgamename: {
            1: '玩一局猜一猜',
            2: '玩一局炮炮堂',
            3: '玩一局幸运跷跷板',
        },
        taskgamelogo: {
            1: '/img/gamecenter/logo_guess.png',
            2: '/img/gamecenter/logo_monster.png',
            3: '/img/gamecenter/seesawicon.png',
        },
        gameurlobj: {
            1: '/h5/gameguess',
            2: '/h5/paopaotang',
            3: '/h5/seesaw',
        },
        taskappid: {
            3: 2017090408550279,
            4: 2017090508566356,
            5: 2017090108502293,
            6: 2017090508566176,
            7: 2017092208870109,
            9: 2017110209687640,
            10: 2017112900243210,
            12: 2017120600410982,
            13: 2017111509949928,
            14: 2017122101033593,
            15: 2018011601912530,
            16: 2018011701940705,
            17: 2018020702155213,
            18: 2018020102124672,
            19: 2018030702333286,
        },
        tasksmsgobj: {
            3: '下载并玩一次百战斗斗堂，即可领取金币',
            4: '下载并打一次口袋德州扑克，即可领取金币',
            5: '下载并玩一次猪来了，即可领取金币',
            6: '下载并打一次口袋斗地主，即可领取金币',
            7: '下载并玩一次大天使之剑，即可领取金币',
            9: '下载并玩一次梦幻花园，即可领取金币',
            10: '下载并玩一次杨过与小龙女，即可领取金币',
            12: '下载并玩一次仙灵物语，即可领取金币',
            13: '下载并玩一次真神之路，即可领取金币',
            14: '下载并玩一次正统三国，即可领取金币',
            15: '下载并玩一次江山美人，即可领取金币',
            16: '下载并玩一次龙腾传世，即可领取金币',
            17: '下载并玩一次青云传，即可领取金币',
            18: '下载并玩一次桃花源记，即可领取金币',
            19: '下载并玩一次葫芦娃，即可领取金币',
        },
        tasknameobj: {
            3: '玩一次百战斗斗堂',
            4: '玩一次口袋德州扑克',
            5: '玩一次猪来了',
            6: '玩一次口袋斗地主',
            7: '玩一次大天使之剑',
            9: '玩一次梦幻花园',
            10: '玩一次杨过与小龙女',
            12: '玩一次仙灵物语',
            13: '玩一次真神之路',
            14: '玩一次正统三国',
            15: '玩一次江山美人',
            16: '玩一次龙腾传世',
            17: '玩一次青云传',
            18: '玩一次桃花源记',
            19: '玩一次葫芦娃',
        },
        downurlobj: {
            3: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2017050507126661%26channel%3Dmini10002',
            4: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2015122301031978%26channel%3Dmini10002',
            5: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2016052401435705%26channel%3Dmini10002',
            6: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2016052301432568%26channel%3Dmini10002',
            7: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2017092208870109%26channel%3Dmini10002',
            9: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2017110209687640%26channel%3Dmini10002',
            10: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2017112900243210%26channel%3Dmini10002',
            12: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2017120600410982%26channel%3Dmini10002',
            13: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2017111509949928%26channel%3Dmini10002',
            14: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2017122101033593%26channel%3Dmini10002',
            15: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2018011601912530%26channel%3Dmini10002',
            16: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2018011701940705%26channel%3Dmini10002',
            17: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2018020702155213%26channel%3Dmini10002',
            18: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2018020102124672%26channel%3Dmini10002',
            19: 'alipays://platformapi/startapp?appId=20000153&url=%2Fwww%2Fprofile.htm%3Fid%3D2018030702333286%26channel%3Dmini10002',
        },
        signgold: {
            1: 150,
            2: 200,
            3: 500,
            4: 550,
            5: 600,
            6: 650,
            7: 1000,
            15: 2000,
            30: 2000,
            45: 2000,
            60: 2000,
            75: 2000,
            90: 2000,
            105: 2000,
            120: 2000,
            135: 2000,
            150: 2000,
            165: 2000,
        },
        lbimgbtn: {
            3: '/img/gamecenter/lb_btnpic_3.jpg?v=3',
            4: '/img/gamecenter/lb_btnpic_4.jpg?v=2',
            5: '/img/gamecenter/lb_btnpic_5.jpg?v=4',
            6: '/img/gamecenter/lb_btnpic_6.jpg?v=2',
            7: '/img/gamecenter/lb_btnpic_7.jpg?v=6',
            9: '/img/gamecenter/lb_btnpic_9.jpg?v=2',
            10: '/img/gamecenter/lb_btnpic_10.jpg?v=3',
            12: '/img/gamecenter/lb_btnpic_12.jpg?v=3',
            13: '/img/gamecenter/lb_btnpic_13.jpg?v=3',
            14: '/img/gamecenter/lb_btnpic_14.jpg?v=3',
        },
        prizename: {
            6: 'PPTV 31天会员兑换码',
            7: '滴滴快车 15元红包',
            8: '天猫超市 15元现金券',
            9: '淘票票 20元代金券',
            10: '小米活塞耳机',
            11: '小米自拍杆（线控版）',
            12: '小米随身蓝牙音箱',
            13: '小米移动电源5000mAh',
            14: '雷蛇灵魂基因游戏鼠标垫',
            15: 'Apple iPhone X 256G 皇帝版',
            16: '滴滴快车 15元红包',
            17: '饿了么 15元红包',
            18: '1元话费',
            19: '5元话费',
            20: '小米胶囊耳机',
            21: 'Razer雷蛇 Abyssus地狱狂蛇鼠标',
            22: '小米手环2',
            23: '闪迪酷晶USB加密U盘 16G',
            24: '10元话费',
            25: '20元话费',
            26: '50元话费',
            27: 'Apple iPad 128G 高配版',
            28: '小米无线鼠标',
            29: '淘票票 15元代金券',
            30: '小米运动蓝牙耳机mini',
            31: '饿了么 15元红包',
            32: '滴滴快车 15元红包',
            33: '泰迪熊布娃娃玩偶',
            35: '欧莱雅口红迷你礼盒（4支）',
            36: 'Jimu星际探险智能机器人',
            37: '德芙四叶草心型礼盒装',
            38: '萌系充电暖手宝',
            39: '滴滴快车 15元红包',
            40: '淘票票 15元代金券',
            41: 'PPTV 31天会员兑换码',
            42: '888元红包',
            43: '饿了么满30减30券',
            44: '淘票票 15元代金券',
            45: '滴滴快车 20元红包',
            46: '烈火如歌3天体验券',
            47: '这！就是街舞7天免费体验券',
            48: '淘票票15元代金券',
            49: '2元流量券',
            50: '小米体重秤',
            51: '欧莱雅爆款口红',
            52: '雷蛇键盘',
            53: '优酷15元满减券',
            54: '诺梵巧克力',//兑换
            55: '诺梵巧克力',//摇奖
            56: '优酷会员满减券15元',
            57: '50元国际或港澳台机票券',
            58: '2元流量满减券',
        },
        prizecolor: {
            10: ['黑色', '银色', '蓝色'],
            11: ['黑色', '白色'],
            12: ['星空灰', '香槟金', '金属银'],
            13: ['银色'],
            14: ['黑色'],
            15: ['深空灰色', '银色'],
            20: ['白色', '黑色'],
            21: ['白色', '黑色', '黑色磨砂'],
            22: ['黑色'],
            23: ['灰色'],
            27: ['银色', '金色', '深空灰色'],
            28: ['白色', '黑色'],
            30: ['白色', '黑色'],
            33: ['金色', '浅棕色', '深棕色'],
            35: ['四支装'],
            36: ['默认'],
            37: ['默认礼盒装'],
            38: ['萌企鹅', '浅灰熊', '呆头鹰'],
            50: ['默认'],
            51: ['爆款红色'],
            52: ['默认'],
            54: ['默认'],
            55: ['默认'],
        },
        prizetip: {
            6: '<p>兑奖规则：每人限兑1个</p>',
            10: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            11: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            12: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            13: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            14: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            15: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            16: '<p>兑奖规则：每人限兑1个</p>',
            17: '<p>兑奖规则：每月限兑1个</p>',
            18: '<p>兑奖规则：每月限兑1个，智能网号码暂不支持</p>',
            19: '<p>兑奖规则：每月限兑1个，智能网号码暂不支持</p>',
            20: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            21: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            22: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            23: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            24: '<p>兑奖规则：话费类奖品每月限兑1个，智能网号码暂不支持</p>',
            25: '<p>兑奖规则：话费类奖品每月限兑1个，智能网号码暂不支持</p>',
            26: '<p>兑奖规则：话费类奖品每月限兑1个，智能网号码暂不支持</p>',
            27: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            28: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            29: '<p>兑奖规则：每人限兑1个</p>',
            30: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            31: '<p>兑奖规则：每人限兑1个</p>',
            32: '<p>兑奖规则：每人限兑1个</p>',
            33: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            35: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            36: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            37: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            38: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            39: '<p>兑奖规则：每人限兑1个</p>',
            40: '<p>兑奖规则：每人限兑1个</p>',
            41: '<p>兑奖规则：每人限兑1个</p>',
            43: '<p>兑奖规则：每人限兑1个</p>',
            44: '<p>兑奖规则：每人限兑1个</p>',
            45: '<p>兑奖规则：每人限兑1个</p>',
            46: '<p>兑奖规则：每人限兑1个</p>',
            47: '<p>兑奖规则：每人限兑1个</p>',
            48: '<p>兑奖规则：每人限兑1个</p>',
            49: '<p>兑奖规则：每月限兑不超过两次</p>',
            50: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            51: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            52: '<p>兑奖规则：实物类奖品每月限兑一个</p>',
            53: '<p>兑奖规则：每人限兑1个</p>',
            54: '<p>兑奖规则：每人限兑1个</p>',
        },
        labaimg: '/img/gamecenter/lb_p_8.png',
        labainitimg: '/img/gamecenter/lb_p_8_init.png',
        goldlabaimg: '/img/gamecenter/lb_jb_11.png',
        goldlabainitimg: '/img/gamecenter/lb_jb_11_init.png',
        downtaskurl: '',
        gamecentericonurl: 'https://game.mengbaofun.com/img/gamecenter/gamecentericon.png',
        guessurl: "https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_base&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Fguess",
        checkurl: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_user&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fguess%2Fgetuserinfo',
        checkanturl: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=ant_member_info&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fguess%2Fgetscore',
    };
    var oLock = {
        exchange: false,
        exchangegold: false,
        getsignday: false,
        donewtask: false,
        drawprize: false,
        golddrawprize: false,
        phone: false,
    };
    var u = navigator.userAgent;
    var ver = u.match(/AlipayClient\/(.*)? Language\//);
    var isAndroid = u.indexOf('Android') > -1 || u.indexOf('Adr') > -1; //android终端
    if ('addEventListener' in document) {
        document.addEventListener('DOMContentLoaded', function () {
            FastClick.attach(document.body);
        }, false);
    }
    var gamech = oParam.alich;

    var queryGold = function () {
        var data = {};
        $.ajax({
            url: oInterface.querygold,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function (res) {
                if (res.iRet === 0) {
                    oConfig.gold = res.rest_gold;
                    $dom.span_goldnum.text(res.rest_gold);
                } else {
                    if (res.iRet == -105) {
                        window.location.reload();
                    }
                    if (oConfig.geterrnum.querygold < 5) {
                        oConfig.otimeout.querygold = setTimeout(queryGold, 2000);
                    }
                }
                oConfig.geterrnum.querygold += 1;
            },
            error: function () {
                if (oConfig.geterrnum.querygold < 5) {
                    oConfig.otimeout.querygold = setTimeout(queryGold, 2000);
                }
                oConfig.geterrnum.querygold += 1;
            }
        });
    };
    queryGold();

    var getExchangelist = function () {
        var data = {};
        $.ajax({
            url: oInterface.exchangelist,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function (res) {
                if (res.iRet === 0) {
                    renderExlist(res.data);
                } else {
                    if (res.iRet == -105) {
                        window.location.reload();
                    } else {
                        errorPops('温馨提示', res.sMsg);
                    }
                }
                oLock.exchange = false;
            },
            error: function () {
                errorPops('温馨提示', '网络不稳定，请重试');
                oLock.exchange = false;
            }
        });
    };

    var getExchangeinfo = function () {
        var data = {};
        $.ajax({
            url: oInterface.exchangeinfo,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function (res) {
                if (res.iRet === 0) {
                    renderExinfo(res.data);
                }
            },
        });
    };
    // getExchangeinfo();

    //签到数据
    var getSigndayinfo = function () {
        var data = {};
        $.ajax({
            url: oInterface.signinstatus,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function (res) {
                if (res.iRet === 0) {
                    renderSignday(res.data);
                }
            },
        });
    };
    getSigndayinfo();

    //获得发放金币消息
    var getgoldmsg = function () {
        var data = {};
        $.ajax({
            url: oInterface.getgoldmsg,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function (res) {
                if (res.iRet === 0) {
                    renderGoldmsg(res.data);
                }
            },
        });
    };
    getgoldmsg();

    //获得红包列表
    var getRedpacketList = function () {
        var data = {};
        $.ajax({
            url: oInterface.getrecordlist,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function (res) {
                if (res.iRet === 0) {
                    if (res.data.hasNum) {
                        //展示红包
                        oConfig.hasredpack = true;
                    }
                    if (res.data.list.length > 0) {
                        renderRedpacket(res.data.list);
                    }
                }
            },
        });
    };
    getRedpacketList();

    var getredpack = function () {
        var data = {};
        data.out_trade_no = oConfig.redpacketlist[0];
        $.ajax({
            url: oInterface.getredpack,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function (res) {
                if (res.iRet === 0) {
                    var prize = parseInt(res.data.order_price) || 1;
                    $('#img_anicash').attr('src', '/img/gamecenter_v2/s_cash_' + prize + '.png');
                    $('#div_anipacket').hide().show();
                    clearTimeout(oConfig.timeoutanipacket);
                    oConfig.timeoutanipacket = setTimeout(function () {
                        $('#div_anipacket').hide();
                    }, 1000);
                    oConfig.redpacketlist.shift();
                    if (oConfig.redpacketlist.length === 0) {
                        $dom.d_getrpacket.hide();
                    }
                }
            },
        });
    };

//设置发放金币消息已读
    var setgoldmsgread = function (msg_id) {
        var data = {};
        data.msg_id = msg_id;
        $.ajax({
            url: oInterface.setgoldmsgread,
            type: 'post',
            data: data,
            dataType: 'json',
        });
    };

    var laBa = {
        islbgetprize: false,
        lbpid: null,
        lbfreeusecount: null,
        lbfreeleftcount: null,
        lbscoreusecount: null,
        lbscoreleftcount: null,
        machine1: null,
        machine2: null,
        machine3: null,
        lbprize: {
            1: '100金币', //100金币
            2: '500金币', //500金币
            3: '1000金币', //1000金币
            4: '饿了么15元代金券', //饿了么
            5: '滴滴出行15元代金券', //滴滴
            6: '1元话费', //1元话费
            7: '5元话费', //5元话费
            8: 'Apple iPhone X 256G 皇帝版', //iphone x
            9: '小米随身蓝牙音箱', //小米随身蓝牙音箱
            10: '泰迪熊布娃娃玩偶', //泰迪熊布娃娃玩偶
            11: '淘票票15元代金券', //淘票票15元代金券
            12: 'PPTV 31天会员兑换码', //PPTV 31天会员兑换码
            13: '欧莱雅口红迷你礼盒（4支）', //欧莱雅口红迷你礼盒（4支）
            14: 'Jimu星际探险智能机器人', //Jimu星际探险智能机器人
            15: '德芙四叶草心型礼盒装', //德芙四叶草心型礼盒装
            16: 'PPTV 31天会员兑换码', //PPTV 31天会员兑换码
            17: '888元红包', //888元红包
            18: '小米运动手环2', //小米运动手环2
            19: '小米移动电源', //小米移动电源
            20: '淘票票15元代金券', //淘票票15元代金券
            21: '滴滴出行15元代金券', //滴滴出行15元代金券
            22: '小米运动蓝牙耳机', //小米运动蓝牙耳机
            23: '淘票票15元代金券', //淘票票15元代金券
            24: '烈火如歌3天体验券', //烈火如歌3天体验券
            25: '这！就是街舞7天免费体验券', //这！就是街舞7天免费体验券
            26: 'Razer雷蛇 Abyssus地狱狂蛇鼠标', //雷蛇鼠标
            27: '淘票票15元代金券', //淘票票15元代金券
            28: '诺梵巧克力', //诺梵巧克力
            29: '优酷会员满减券15元', //优酷视频满减券
            30: '50元国际或港澳台机票券', //国内机票直减券
            31: '2元流量满减券', //2元流量券
        },
        lbposition: {
            1: 0,//金币
            2: 0,//金币
            3: 0,//金币
            8: 7,//ipx
            18: 5,//运动手环
            19: 3,//移动电源
            27: 6,//淘票票15元
            28: 1,//诺梵巧克力
            29: 4,//优酷视频满减券
            30: 2,//国内机票直减券
            31: 6,//2元流量券
        },
        lbprizeoid: {
            8: 15,
            18: 22,
            19: 13,
            27: 45,
            28: 55,
            29: 56,
            30: 57,
            31: 58,
        },
        getLbcount: function () {
            var data = {};
            $.ajax({
                url: oInterface.getlbcount,
                type: 'post',
                data: data,
                dataType: 'json',
                success: function (res) {
                    if (res.iRet === 0) {
                        laBa.lbfreeusecount = res.data.draw_free_num;
                        laBa.lbfreeleftcount = res.data.free_num_left;
                        laBa.lbscoreusecount = res.data.draw_score_num;
                        laBa.lbscoreleftcount = res.data.score_num_left;
                        $dom.p_lbabs.text('今日' + res.game_total_drawnum + '人摇奖');
                        $dom.p_goldlbabs.text('今日' + res.game_total_lucky_drawnum + '人摇奖');
                        //存在免费次数
                        if (laBa.lbfreeleftcount > 0) {
                            $dom.div_centertxt.attr('href', 'javascript:void(0);').html('<p>每天首次摇奖免费</p>');
                            $dom.i_lb.removeClass('i-lb-bar-disable');
                            //存在积分次数
                        } else if (laBa.lbscoreleftcount > 0) {
                            $dom.div_centertxt.attr('href', 'javascript:void(0);').html('<p>使用10积分幸运摇奖1次</p><p>今日剩余' + (laBa.lbscoreleftcount) + '次</p>');
                            $dom.i_lb.removeClass('i-lb-bar-disable');
                        } else {
//                            $dom.div_centertxt.on('click', function() {
//                                doTask(1);
//                                report(1001);
//                                location.href = 'alipays://platformapi/startapp?startMultApp=YES&appId=20000042&publicBizType=life_app&followType=PUBLIC&actionType=gotoPublicDetail&direction=PPChat&isPreload=true8&publicDesc=meitaoa&isFollow=0&backPublicTab=1&publicType=U&publicId=2017091508746406&forceFollow=true';
//                            }).html('<p>关注萌宝游戏生活号</p><p>领取500金币 &gt;</p>');
                            $dom.div_centertxt.html('<p>今日摇奖机会已用完</p>');
                            $dom.i_lb.addClass('i-lb-bar-disable');
                        }
                        //如果有免费次数
                        if ((laBa.lbfreeleftcount > 0) && gamech != 2) {
                            // $dom.div_poplb.show();
                            // if (!oConfig.timeoutlbbro && oConfig.islabatranlateBroadcast) {
                            //     getBroadcastspe();
                            // }
                            // if (laBa.machine1 === null) {
                            //     $('.laba_initimg').attr('src', oConfig.labainitimg);
                            //     laBa.machine1 = $("#machine1").slotMachine({
                            //         active: 7,
                            //         res: 1,
                            //         delay: 1000,
                            //     });
                            // }
                            // if (laBa.machine2 === null) {
                            //     laBa.machine2 = $("#machine2").slotMachine({
                            //         active: 7,
                            //         res: 1,
                            //         delay: 1000,
                            //     });
                            // }
                            // if (laBa.machine3 === null) {
                            //     laBa.machine3 = $("#machine3").slotMachine({
                            //         active: 7,
                            //         res: 1,
                            //         delay: 1000,
                            //     });
                            // }
                        }
                        getTaskinfo();
                    } else {
                        errorPops('温馨提示', res.sMsg);
                    }
                },
                error: function () {
                    errorPops('温馨提示', '网络不稳定，请重试');
                }
            });
        },
        drawprize: function () {
            var data = {};
            if (!oLock.drawprize) {
                oLock.drawprize = true;
                $.ajax({
                    url: oInterface.drawprize,
                    type: 'post',
                    data: data,
                    dataType: 'json',
                    success: function (res) {
                        if (res.iRet === 0) {
                            $('.laba_initimg').attr('src', oConfig.labaimg);
                            $dom.p_lbabs.text('今日' + res.data.game_total_drawnum + '人摇奖');
                            laBa.lbpid = res.data.prize.id;
                            laBa.lbfreeusecount = res.data.draw_info.draw_free_num;
                            laBa.lbfreeleftcount = res.data.draw_info.free_num_left;
                            laBa.lbscoreusecount = res.data.draw_info.draw_score_num;
                            laBa.lbscoreleftcount = res.data.draw_info.score_num_left;
                            if (laBa.lbpid == 8 || laBa.lbpid == 18 || laBa.lbpid == 19 || laBa.lbpid == 28) {
                                oConfig.exchangeid = res.data.prize.exchange_id;
                            }
                            laBa.renderLb();
                        } else if (res.iRet === -2001) {
                            if (ver && compare(ver[1], '10.0.15.0')) {
                                getAuth({
                                    fun: laBa.drawprize,
                                    obj: {},
                                });
                            } else {
                                window.location = oConfig.checkurl + '%3Fchoosetype%3D7%26root%3D%2Fh5%2Fguess%26chooseid%3D1';
                            }
                            oLock.drawprize = false;
                        } else if (res.iRet === -2002) {
                            if (ver && compare(ver[1], '10.0.15.0')) {
                                getAuth({
                                    fun: laBa.drawprize,
                                    obj: {},
                                });
                            } else {
                                window.location = oConfig.checkanturl + '%3Fchoosetype%3D7%26root%3D%2Fh5%2Fguess%26chooseid%3D1';
                            }
                            oLock.drawprize = false;
                        } else if (res.iRet === -2103) {
                            $dom.div_poplbnoscore.show();
                            oLock.drawprize = false;
                        } else {
                            errorPops('温馨提示', res.sMsg);
                            oLock.drawprize = false;
                        }

                    },
                    error: function (err) {
                        errorPops('温馨提示', '网络不稳定，请重试');
                        oLock.drawprize = false;
                    }
                });
            }
        },
        renderLbres: function () {
            if (laBa.lbpid == 1) {
                $dom.div_centertxt.html('<p>很遗憾，3个相同才中奖</p><p>赠送100金币安慰奖</p>');
            } else {
                $dom.div_centertxt.html('<p>恭喜中得 ' + laBa.lbprize[laBa.lbpid] + '！</p>');
            }
            switch (laBa.lbpid) {
                case 1: //100金币
                    renderGoldani(100);
                    queryGold();
                    break;
                case 2: //500金币
                    renderGoldani(500);
                    queryGold();
                    break;
                case 3: //1000金币
                    renderGoldani(1000);
                    queryGold();
                    break;
                case 8: //iphone 
                    $dom.div_address.show();
                    renderSelectcolor(laBa.lbprizeoid[8]);
                    $dom.p_exinfotip.text('请仔细填写信息，如有疑问发送邮件至 kefu@mengbaofun.com');
                    oConfig.chooseprize = laBa.lbprizeoid[8];
                    laBa.islbgetprize = true;
                    $dom.div_exchangeinfo.show();
                    break;
                case 18: //小米手环2
                    $dom.div_address.show();
                    renderSelectcolor(laBa.lbprizeoid[18]);
                    $dom.p_exinfotip.text('请仔细填写信息，如有疑问发送邮件至 kefu@mengbaofun.com');
                    oConfig.chooseprize = laBa.lbprizeoid[18];
                    laBa.islbgetprize = true;
                    $dom.div_exchangeinfo.show();
                    break;
                case 19: //移动电源
                    $dom.div_address.show();
                    renderSelectcolor(laBa.lbprizeoid[19]);
                    $dom.p_exinfotip.text('请仔细填写信息，如有疑问发送邮件至 kefu@mengbaofun.com');
                    oConfig.chooseprize = laBa.lbprizeoid[19];
                    laBa.islbgetprize = true;
                    $dom.div_exchangeinfo.show();
                    break;
                case 27: //淘票票15元代金券
                    $dom.img_lotprizelogo.attr('src', '/img/gamecenter_v2/prize_pic' + laBa.lbprizeoid[27] + '.jpg?v=2');
                    $dom.p_lotsucextitle.text('请在支付宝卡券中查看');
                    setShare(laBa.lbprizeoid[27]);
                    $dom.div_poplotsuc.show();
                    break;
                case 28: //诺梵巧克力
                    $dom.div_address.show();
                    renderSelectcolor(laBa.lbprizeoid[28]);
                    $dom.p_exinfotip.text('请仔细填写信息，如有疑问发送邮件至 kefu@mengbaofun.com');
                    oConfig.chooseprize = laBa.lbprizeoid[28];
                    laBa.islbgetprize = true;
                    $dom.div_exchangeinfo.show();
                    break;
                case 29: //优酷视频满减券
                    $dom.img_lotprizelogo.attr('src', '/img/gamecenter_v2/prize_pic' + laBa.lbprizeoid[29] + '.jpg?v=2');
                    $dom.p_lotsucextitle.text('请在支付宝卡券中查看');
                    setShare(laBa.lbprizeoid[29]);
                    $dom.div_poplotsuc.show();
                    break;
                case 30: //50元国际或港澳台机票券
                    $dom.img_lotprizelogo.attr('src', '/img/gamecenter_v2/prize_pic' + laBa.lbprizeoid[30] + '.jpg?v=2');
                    $dom.p_lotsucextitle.text('请在支付宝卡券中查看');
                    setShare(laBa.lbprizeoid[30]);
                    $dom.div_poplotsuc.show();
                    break;
                case 31: //2元流量满减券
                    $dom.img_lotprizelogo.attr('src', '/img/gamecenter_v2/prize_pic' + laBa.lbprizeoid[31] + '.jpg?v=3');
                    $dom.p_lotsucextitle.text('请在支付宝卡券中查看');
                    setShare(laBa.lbprizeoid[31]);
                    $dom.div_poplotsuc.show();
                    break;
            }
            setTimeout(function () {
                oLock.drawprize = false;
                $dom.i_lb.removeClass('i-lb-bar-down');
                if (laBa.lbfreeleftcount > 0) {
                    $dom.div_centertxt.attr('href', 'javascript:void(0);').html('<p>每天首次摇奖免费</p><p>3个相同中大奖</p>');
                    $dom.i_lb.removeClass('i-lb-bar-disable');
                    //存在积分次数
                } else if (laBa.lbscoreleftcount > 0) {
                    $dom.div_centertxt.attr('href', 'javascript:void(0);').html('<p>使用10积分幸运摇奖1次</p><p>今日剩余' + (laBa.lbscoreleftcount) + '次</p>');
                    $dom.i_lb.removeClass('i-lb-bar-disable');
                } else {
                    $dom.div_centertxt.html('<p>今天摇奖机会已用完</p>');
                    $dom.i_lb.addClass('i-lb-bar-disable');
                    //斗地主取消  大天使 仙灵物语  真神之路 正统三国 杨过和小龙女
                    //20180417 取消  斗斗堂 猪来了 导流
                    //如果存在未完成的游戏任务 则需要推广游戏任务
                    //拉霸按钮恢复可点击态 
                    //拉霸游戏推广图片渲染
                    //隐藏原有拉霸布局
                    //展示推广游戏推广布局
                    //修改tips
                    // if (oConfig.taskgameid === 7 || oConfig.taskgameid === 12 || oConfig.taskgameid === 13 || (oConfig.taskgameid === 10 && isAndroid) || (oConfig.taskgameid === 14 && isAndroid)) {
                    $dom.img_btnpic.attr('src', '/img/gamecenter_v2/xiaofeiji_banner.jpg');
                    $('.div_lb').hide();
                    $dom.a_lbpic.show();
                    $dom.i_lb.removeClass('i-lb-bar-disable');
                    oConfig.islabatranlateBroadcast = false;
                    $dom.ul_lb_anounce.css({top: 0}).html('<li>小飞鸡：刺激好玩闯关停不下来</li>');
                    //     renderLabaRedpack();
                    // }

//                    $dom.div_centertxt.on('click', function() {
//                        doTask(1);
//                        report(1001);
//                        location.href = 'alipays://platformapi/startapp?startMultApp=YES&appId=20000042&publicBizType=life_app&followType=PUBLIC&actionType=gotoPublicDetail&direction=PPChat&isPreload=true8&publicDesc=meitaoa&isFollow=0&backPublicTab=1&publicType=U&publicId=2017091508746406&forceFollow=true';
//                    }).html('<p>关注萌宝游戏生活号</p><p>领取500金币 &gt;</p>');
                }
            }, 2000);
        },
        getLBres: function (res) {
            //给100金币
            if (res == 1) {
                var res1 = Math.floor(Math.random() * 8);
                var res2 = Math.floor(Math.random() * 8);
                var res3 = Math.floor(Math.random() * 8);

                if (res1 == res2) {
                    while (res3 == res2) {
                        res3 = Math.floor(Math.random() * 8);
                    }
                }
                return [res1, res2, res3];
            } else {
                return [laBa.lbposition[res], laBa.lbposition[res], laBa.lbposition[res]];
            }
        },
        renderLb: function () {
            var lbres = laBa.getLBres(laBa.lbpid);
            laBa.machine1.setappolit(lbres[0]);
            laBa.machine2.setappolit(lbres[1]);
            laBa.machine3.setappolit(lbres[2]);
            $dom.i_lb.attr('class', 'i-lb-bar i-lb-bar-down');
            laBa.machine1.shuffle(4);
            setTimeout(function () {
                laBa.machine2.shuffle(4);
            }, 500);
            setTimeout(function () {
                laBa.machine3.shuffle(4, laBa.renderLbres);
            }, 1000);
        },
    };
    laBa.getLbcount();

    var goldLaBa = {
        usegold: 2000,
        islbgetprize: false,
        lbpid: null,
        machine1: null,
        machine2: null,
        machine3: null,
        lbprize: {
            1: '未中奖',
            2: '小米手环2',
            3: 'Razer雷蛇 Abyssus地狱狂蛇鼠标',
            4: '小米胶囊耳机',
            5: '小米随身蓝牙音箱',
            6: '小米移动电源5000mAh',
            7: '闪迪酷晶USB加密U盘 16G',
            8: '小米活塞耳机',
            9: 'Apple iPad 128G 高配版',
            10: '小米蓝牙耳机',
        },
        lbposition: {
            1: 8,
            2: 1,
            3: 2,
            // 4: 3,
            5: 4,
            6: 5,
            7: 6,
            8: 7,
            9: 0,
            10: 3,
        },
        drawprize: function () {
            var data = {};
            if (!oLock.golddrawprize) {
                oLock.golddrawprize = true;
                $.ajax({
                    url: oInterface.golddrawprize,
                    type: 'post',
                    data: data,
                    dataType: 'json',
                    success: function (res) {
                        if (res.iRet === 0) {

                            $('.goldlaba_initimg').attr('src', oConfig.goldlabaimg);
                            $dom.p_goldlbabs.text('今日' + res.data.game_total_lucky_drawnum + '人摇奖');
                            goldLaBa.lbpid = res.data.prize.id;
                            if (goldLaBa.lbpid != 1) {
                                oConfig.exchangeid = res.data.prize.exchange_id;
                            }
                            goldLaBa.renderLb();
                            oConfig.gold = oConfig.gold - goldLaBa.usegold;
                            $dom.span_goldnum.text(oConfig.gold);
                        } else if (res.iRet === -2001) {
                            if (ver && compare(ver[1], '10.0.15.0')) {
                                getAuth({
                                    fun: goldLaBa.drawprize,
                                    obj: {},
                                });
                            } else {
                                window.location = oConfig.checkurl + '%3Fchoosetype%3D7%26root%3D%2Fh5%2Fguess%26chooseid%3D1';
                            }
                            oLock.golddrawprize = false;
                        } else if (res.iRet === -2002) {
                            if (ver && compare(ver[1], '10.0.15.0')) {
                                getAuth({
                                    fun: goldLaBa.drawprize,
                                    obj: {},
                                });
                            } else {
                                window.location = oConfig.checkanturl + '%3Fchoosetype%3D7%26root%3D%2Fh5%2Fguess%26chooseid%3D1';
                            }
                            oLock.golddrawprize = false;
                        } else if (res.iRet === -2103) {
                            $dom.div_poplbnoscore.show();
                            oLock.golddrawprize = false;
                        } else {
                            errorPops('温馨提示', res.sMsg);
                            oLock.golddrawprize = false;
                        }

                    },
                    error: function (err) {
                        errorPops('温馨提示', '网络不稳定，请重试');
                        oLock.golddrawprize = false;
                    }
                });
            }
        },
        renderLbres: function () {
            if (goldLaBa.lbpid == 1) {
                $dom.div_goldcentertxt.html('<p>很遗憾，3个相同才中奖</p>');
            } else {
                $dom.div_goldcentertxt.html('<p>恭喜中得 ' + goldLaBa.lbprize[goldLaBa.lbpid] + '！</p>');
            }
            switch (goldLaBa.lbpid) {
                case 1: //未中奖
                    break;
                case 2: //小米手环
                    goldLaBa.renderRespop(22);
                    break;
                case 3: //雷蛇鼠标
                    goldLaBa.renderRespop(21);
                    break;
                case 4: //胶囊耳机
                    goldLaBa.renderRespop(20);
                    break;
                case 5: //蓝牙音箱
                    goldLaBa.renderRespop(12);
                    break;
                case 6: //移动电源
                    goldLaBa.renderRespop(13);
                    break;
                case 7: //U盘
                    goldLaBa.renderRespop(23);
                    break;
                case 8: //活塞耳机 
                    goldLaBa.renderRespop(10);
                    break;
                case 9: //iPad
                    goldLaBa.renderRespop(27);
                    break;
                case 10: //小米蓝牙耳机
                    goldLaBa.renderRespop(30);
                    break;
            }
            setTimeout(function () {
                if (goldLaBa.lbpid == 1) {
                    $dom.div_goldcentertxt.html('<p>2000金币摇一摇，3个相同中大奖</p>');
                }
                oLock.golddrawprize = false;
                $dom.i_goldlb.removeClass('i-lb-bar-down');
            }, 2000);
        },
        getLBres: function (res) {
            //给100金币
            if (res == 1) {
                var res1 = Math.floor(Math.random() * 8);
                var res2 = Math.floor(Math.random() * 8);
                var res3 = Math.floor(Math.random() * 8);

                if (res1 == res2) {
                    while (res3 == res2) {
                        res3 = Math.floor(Math.random() * 8);
                    }
                }
                return [res1, res2, res3];
            } else {
                return [goldLaBa.lbposition[res], goldLaBa.lbposition[res], goldLaBa.lbposition[res]];
            }
        },
        renderRespop: function (prizeid) {
            $dom.div_address.show();
            renderSelectcolor(prizeid);
            $dom.p_exinfotip.text('请仔细填写信息，如有疑问发送邮件至 kefu@mengbaofun.com');
            oConfig.chooseprize = prizeid;
            goldLaBa.islbgetprize = true;
            $dom.div_exchangeinfo.show();
        },
        renderLb: function () {
            var lbres = goldLaBa.getLBres(goldLaBa.lbpid);
            goldLaBa.machine1.setappolit(lbres[0]);
            goldLaBa.machine2.setappolit(lbres[1]);
            goldLaBa.machine3.setappolit(lbres[2]);
            $dom.i_goldlb.attr('class', 'i-lb-bar i-lb-bar-down');
            goldLaBa.machine1.shuffle(4);
            setTimeout(function () {
                goldLaBa.machine2.shuffle(4);
            }, 500);
            setTimeout(function () {
                goldLaBa.machine3.shuffle(4, goldLaBa.renderLbres);
            }, 1000);
        },
    };

//领取签到金币
    var signDay = function (sid) {
        var data = {};
        sid = parseInt(sid);
        if (!oLock.getsignday) {
            oLock.getsignday = true;
            data.sign_day = sid;
            $.ajax({
                url: oInterface.signinget,
                type: 'post',
                data: data,
                dataType: 'json',
                success: function (res) {
                    if (res.iRet === 0) {
                        getSigndayinfo();
                        renderGoldani(oConfig.signgold[sid]);
                        queryGold();
                    } else if (res.iRet === -2001) {
                        if (ver && compare(ver[1], '10.0.15.0')) {
                            getAuth({
                                fun: signDay,
                                obj: sid,
                            });
                        } else {
                            window.location = oConfig.checkurl + '%3Fchoosetype%3D2%26root%3D%2Fh5%2Fgetgold%26chooseid%3D' + sid;
                        }
                    } else if (res.iRet === -2002) {
                        if (ver && compare(ver[1], '10.0.15.0')) {
                            getAuth({
                                fun: signDay,
                                obj: sid,
                            });
                        } else {
                            window.location = oConfig.checkanturl + '%3Fchoosetype%3D2%26root%3D%2Fh5%2Fgetgold%26chooseid%3D' + sid;
                        }
                    } else if (res.iRet === -2103) {
                        $dom.div_popnoscore.show();
                    } else {
                        errorPops('温馨提示', res.sMsg);
                    }
                    oLock.getsignday = false;
                },
                error: function () {
                    errorPops('温馨提示', '网络不稳定，请重试');
                    oLock.getsignday = false;
                }
            });
        }
    };

//任务信息
    var getTaskinfo = function () {
        var data = {};
        $.ajax({
            url: oInterface.taskinfo,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function (res) {
                if (res.iRet === 0) {
                    renderTasklist(res.data);
                } else {
                    errorPops('温馨提示', res.sMsg);
                }
            },
            error: function (err) {
                errorPops('温馨提示', '网络不稳定，请重试');
            }
        });
    };

//获得任务奖励
    var getTaskAward = function (taskid) {
        var data = {};
        taskid = parseInt(taskid);
        data.taskid = taskid;
        $.ajax({
            url: oInterface.gettaskaward,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function (res) {
                if (res.iRet === 0) {
                    renderGoldani(oConfig.taskgoldobj[taskid]);
                    $dom.div_taskpop.hide();
                    queryGold();
                } else {
                    errorPops('温馨提示', res.sMsg);
                }
            },
        });
    };

//完成任务
    var doTask = function (taskid, ch) {
        var data = {};
        data.taskid = taskid;
        data.ch = ch;
        $.ajax({
            url: oInterface.dotask,
            type: 'post',
            timeout: 400000,
            data: data,
            dataType: 'json',
            success: function (res) {
                if (res.iRet === 0) {
                    if (taskid != 1) {
                        var timestamp, ntimestamp, now;
                        timestamp = Date.parse(new Date());
                        now = new Date();
                        now.setHours(23, 59, 59, 59);
                        ntimestamp = Date.parse(now);
                        setCookie('isshowtask', true, {expires: ntimestamp - timestamp});
                        $dom.a_gettaskgold.removeClass('btn-disable');
                        oConfig.tasksucgameid = oConfig.taskgameid;
                    }
                } else {
                    if (res.iRet === -1402) {
                        errorPops('温馨提示', res.sMsg);
                    }
                }
            },
        });
    };


//兑换奖品
    var exchangeprize = function (obj) {
        var data = {};
        if (!oLock.exchange) {
            oLock.exchange = true;
            data.objid = obj.pid;
            data.username = obj.username || '';
            // data.email = obj.email || '';
            data.phone = obj.userphone || '';
            data.address = obj.address || '';
            $.ajax({
                url: oInterface.exchangeprize,
                type: 'post',
                data: data,
                dataType: 'json',
                success: function (res) {
                    if (res.iRet === 0) {
                        if (obj.pid == 8) {
                            $dom.p_sucextitle.text('请在淘宝卡券中查看');
                        } else if (obj.pid == 16 || obj.pid == 17 || obj.pid == 29 || obj.pid == 31 || obj.pid == 32 || obj.pid == 39 || obj.pid == 40 || obj.pid == 41 || obj.pid == 43 || obj.pid == 44 || obj.pid == 45 || obj.pid == 46 || obj.pid == 47 || obj.pid == 48 || obj.pid == 49 || obj.pid == 53) {
                            $dom.p_sucextitle.text('请在支付宝卡券中查看');
                        } else if (obj.pid == 24 || obj.pid == 25) {
                            $dom.p_sucextitle.text('话费将自动充值到账');
                        } else if (obj.pid == 54 || obj.pid == 55) { //巧克力
                            $dom.p_sucextitle.text('奖品将于15日内安排寄出请耐心等待');
                        } else {
                            $dom.p_sucextitle.text('奖品将安排寄出请耐心等待');
                        }
                        $dom.img_prizelogo.attr('src', '/img/gamecenter_v2/prize_pic' + obj.pid + '.jpg?v=8');
                        $dom.div_popexsuc.show();
                        setShare(obj.pid);
                        $dom.div_exchangeinfo.hide();
                        $dom.div_exprizepop.hide();
                        getExchangelist();
                        queryGold();
                    } else {
                        if (res.iRet === -2001) {
                            if (ver && compare(ver[1], '10.0.15.0')) {
                                getAuth({
                                    fun: exchangeprize,
                                    obj: obj,
                                });
                            } else {
                                window.location = oConfig.checkurl + '%3Fchoosetype%3D3%26root%3D%2Fh5%2Fguess%26chooseid%3D' + obj.pid;
                            }
                        } else if (res.iRet === -2002) {
                            if (ver && compare(ver[1], '10.0.15.0')) {
                                getAuth({
                                    fun: exchangeprize,
                                    obj: obj,
                                });
                            } else {
                                window.location = oConfig.checkanturl + '%3Fchoosetype%3D3%26root%3D%2Fh5%2Fguess%26chooseid%3D' + obj.pid;
                            }
                        } else if (res.iRet === -105) {
                            window.location.reload();
                        } else if (res.iRet === -1303) {
                            $dom.div_popnoscore.show();
                        } else {
                            errorPops('兑奖失败', res.sMsg);
                        }
                    }
                    oLock.exchange = false;
                },
                error: function (err) {
                    errorPops('温馨提示', '网络不稳定，请重试');
                    oLock.exchange = false;
                }
            });
        }
    };

    //拉霸抽中的实物奖品
    var exchangelbmat = function (obj) {
        var data = {};
        if (!oLock.exlbmat) {
            oLock.exlbmat = true;
            data.username = obj.username || '';
            // data.email = obj.email || '';
            data.phone = obj.userphone || '';
            data.address = obj.address || '';
            data.exchangeid = obj.exchangeid || '';
            $.ajax({
                url: oInterface.exchangelbmat,
                type: 'post',
                data: data,
                dataType: 'json',
                success: function (res) {
                    if (res.iRet === 0) {
                        if (oConfig.chooseprize == 54 || oConfig.chooseprize == 55) {
                            $dom.p_lotsucextitle.text('奖品将于15日内安排寄出请耐心等待');
                        } else {
                            $dom.p_lotsucextitle.text('奖品将安排寄出请耐心等待');
                        }
                        $dom.img_lotprizelogo.attr('src', '/img/gamecenter_v2/prize_pic' + oConfig.chooseprize + '.jpg?v=6');
                        $dom.div_poplotsuc.show();
                        setShare(oConfig.chooseprize);
                        laBa.islbgetprize = false;
                        goldLaBa.islbgetprize = false;
                        $dom.div_exchangeinfo.hide();
                        getExchangelist();
                        queryGold();
                    } else {
                        if (res.iRet === -105) {
                            window.location.reload();
                        } else {
                            errorPops('兑换失败', res.sMsg);
                        }
                    }
                    oLock.exlbmat = false;
                },
                error: function (err) {
                    errorPops('温馨提示', '网络不稳定，请重试');
                    oLock.exlbmat = false;
                }
            });
        }
    };

    //拉霸抽中抽中的话费
    var exchangephone = function (obj) {
        var data = {};
        if (!oLock.phone) {
            oLock.phone = true;
            data.username = obj.username || '';
            // data.email = obj.email || '';
            data.phone = obj.userphone || '';
            data.exchangeid = obj.exchangeid || '';
            $.ajax({
                url: oInterface.exchangephone,
                type: 'post',
                data: data,
                dataType: 'json',
                success: function (res) {
                    if (res.iRet === 0) {
                        $dom.p_lotsucextitle.text('话费将自动充值到账');
                        $dom.img_lotprizelogo.attr('src', '/img/gamecenter_v2/prize_pic' + oConfig.chooseprize + '.jpg?v=6');
                        $dom.div_poplotsuc.show();
                        setShare(oConfig.chooseprize);
                        laBa.islbgetprize = false;
                        $dom.div_exchangeinfo.hide();
                        getExchangelist();
                        queryGold();
                    } else {
                        if (res.iRet === -105) {
                            window.location.reload();
                        } else {
                            errorPops('兑换失败', res.sMsg);
                        }
                    }
                    oLock.phone = false;
                },
                error: function () {
                    errorPops('温馨提示', '网络不稳定，请重试');
                    oLock.phone = false;
                }
            });
        }
    };

    //公告数据
    var getBroadcast = function () {
        var data = {};
        $.ajax({
            url: oInterface.getbroadcast,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function (res) {
                if (res.iRet === 0) {
                    renderBroadcast(res.data);
                }
            },
        });
    };

    var getBroadcastspe = function () {
        var data = {};
        $.ajax({
            url: oInterface.getbroadcastspe,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function (res) {
                if (res.iRet === 0) {
                    renderBroadcastSpe(res.data);
                }
            },
        });
    };

    var renderRedpacket = function (data) {
        var len = data.length;
        for (var i = 0; i < len; i++) {
            oConfig.redpacketlist.push(data[i].out_trade_no);
        }
        $dom.d_getrpacket.show();
    };

//上报统计
    var report = function (ch) {
        var data = {};
        data.ch = ch;
        $.ajax({
            url: oInterface.report,
            type: 'post',
            data: data,
            dataType: 'json',
        });
    };

//上报统计xly
    var reportxly = function (appid) {
        var data = {};
        data.appid = appid;
        $.ajax({
            url: oInterface.reportxly,
            type: 'post',
            data: data,
            dataType: 'json',
        });
    };

    var renderBroadcast = function (data) {
        var i = 0, len = data.length, html = '';
        for (; i < len; i++) {
            html += '<li>' + data[i].msg + '</li>';
        }
        $dom.ul_anounce.html(html);
        oConfig.liheight = parseInt($dom.ul_anounce.find('li').eq(0).css('height'));
        oConfig.allheight = oConfig.liheight * len;
        tranlateBroadcast();
    };

    var renderBroadcastSpe = function (data) {
        var i = 0, len = data.length, html = '<li>三个相同即中奖</li>';
        for (; i < len; i++) {
            html += '<li>' + data[i].msg + '</li>';
        }
        $dom.ul_lb_anounce.html(html);
        oConfig.lbliheight = parseInt($dom.ul_lb_anounce.find('li').eq(0).css('height'));
        oConfig.lballheight = oConfig.lbliheight * (len + 1);
        labatranlateBroadcast();
    };


    var renderTaskpop = function () {
        if (oConfig.taskgameid == 7 && !isAndroid) {
            oConfig.downtaskurl = 'https://render.alipay.com/p/f/fd-j0yybzdc/index.html';
        } else {
            oConfig.downtaskurl = oConfig.downurlobj[oConfig.taskgameid];
        }

//        oConfig.downtaskurl = oConfig.downurlobj[oConfig.taskgameid];
        $dom.em_taskgold.text(oConfig.taskgoldobj[oConfig.taskgameid] + '金币');
        $dom.img_task.attr('src', oConfig.taskimgobj[oConfig.taskgameid]);
        $dom.p_tasksmsg.text(oConfig.tasksmsgobj[oConfig.taskgameid]);
        $dom.a_gettaskgold.addClass('btn-disable');
        $dom.div_taskpop.show();
        reportxly(oConfig.taskappid[oConfig.taskgameid]);
    };

    var renderSucTaskpop = function () {
        if (oConfig.taskgameid == 7 && !isAndroid) {
            oConfig.downtaskurl = 'https://render.alipay.com/p/f/fd-j0yybzdc/index.html';
        } else {
            oConfig.downtaskurl = oConfig.downurlobj[oConfig.taskgamesucid];
        }
//        oConfig.downtaskurl = oConfig.downurlobj[oConfig.taskgameid];
        $dom.em_taskgold.text(oConfig.taskgoldobj[oConfig.taskgamesucid] + '金币');
        $dom.img_task.attr('src', oConfig.taskimgobj[oConfig.taskgamesucid]);
        $dom.p_tasksmsg.text(oConfig.tasksmsgobj[oConfig.taskgamesucid]);
        $dom.a_gettaskgold.removeClass('btn-disable');
        $dom.div_taskpop.show();
        reportxly(oConfig.taskappid[oConfig.taskgamesucid]);
    };

    //大天使 > 仙灵物语 > 斗斗堂 > 猪来了 > 真神之路 > 正统三国 > 杨过小龙女 > 梦幻花园 > 斗地主 > 德州 
    var renderTasklist = function (data) {
        var i = 0, len = data.length;
        for (; i < len; i++) {
            //如果未完成 并且 id不为 1 或 2 或 8  
            if (data[i].status != 2 && data[i].taskid != 1 && data[i].taskid != 2 && data[i].taskid != 8) {
                //不为安卓9 或11 那么任务状态为未完成
                if (data[i].taskid != 9 || isAndroid || data[i].taskid != 11) {
                    oConfig.istasksuc = false;
                }
            }
            //已完成任务
            if (data[i].status == 1 && data[i].taskid != 1 && data[i].taskid != 2 && data[i].taskid != 8) {
                oConfig.taskgamesucid = data[i].taskid;
            }
            oConfig.taskinfo[data[i].taskid] = data[i].status;
        }
        if (oConfig.taskinfo[7] == 0) {
            oConfig.taskgameid = 7;
        } else if (oConfig.taskinfo[12] == 0) {// && isAndroid
            oConfig.taskgameid = 12;
        } else if (oConfig.taskinfo[14] == 0 && isAndroid) {
            oConfig.taskgameid = 14;
        } else if (oConfig.taskinfo[18] == 0 && isAndroid) {
            oConfig.taskgameid = 18;
        } else if (oConfig.taskinfo[13] == 0) {
            oConfig.taskgameid = 13;
        } else if (oConfig.taskinfo[10] == 0 && isAndroid) {
            oConfig.taskgameid = 10;
        } else if (oConfig.taskinfo[3] == 0) {
            oConfig.taskgameid = 3;
        } else if (oConfig.taskinfo[5] == 0) {
            oConfig.taskgameid = 5;
        } else if (oConfig.taskinfo[15] == 0) {
            oConfig.taskgameid = 15;
        } else if (oConfig.taskinfo[19] == 0 && isAndroid) {
            oConfig.taskgameid = 19;
        } else if (oConfig.taskinfo[4] == 0 && isAndroid) {
            oConfig.taskgameid = 4;
        } else if (oConfig.taskinfo[6] == 0) {
            oConfig.taskgameid = 6;
        } else if (oConfig.taskinfo[9] == 0 && isAndroid) {
            oConfig.taskgameid = 9;
        } else if (oConfig.taskinfo[17] == 0) {
            oConfig.taskgameid = 17;
        } else if (oConfig.taskinfo[16] == 0 && isAndroid) {
            oConfig.taskgameid = 16;
        }

        // if ((oConfig.taskgameid === 7 || oConfig.taskgameid === 12 || oConfig.taskgameid === 13 || (oConfig.taskgameid === 10 && isAndroid) || (oConfig.taskgameid === 14 && isAndroid)) && laBa.lbscoreleftcount == 0 && laBa.lbfreeleftcount == 0) {
        //     $dom.i_lb.removeClass('i-lb-bar-disable');
        //     $dom.img_btnpic.attr('src', oConfig.lbimgbtn[oConfig.taskgameid]);
        //     $('.div_lb').hide();
        //     $dom.a_lbpic.show();
        //     oConfig.islabatranlateBroadcast = false;
        //     renderLabaRedpack();
        //     // $('#h2_gtips').text('下载游戏免费摇奖1次 + ' + oConfig.taskgoldobj[oConfig.taskgameid] + '金币');
        // }
        if (laBa.lbscoreleftcount == 0 && laBa.lbfreeleftcount == 0) {
            $dom.img_btnpic.attr('src', '/img/gamecenter_v2/xiaofeiji_banner.jpg');
            $('.div_lb').hide();
            $dom.a_lbpic.show();
            $dom.i_lb.removeClass('i-lb-bar-disable');
            oConfig.islabatranlateBroadcast = false;
            $dom.ul_lb_anounce.css({top: 0}).html('<li>小飞鸡：刺激好玩闯关停不下来</li>');
        }

        if (oConfig.taskgamesucid !== null) {
            // renderSucTaskpop();
        } else if (oConfig.taskgameid !== null && !getCookie('isshowtask') && gamech == 2) {
            // renderTaskpop();
        }

        //轮播任务
        if (oConfig.taskgameid) {
            // $('.img_appgame_guide').attr('src', oConfig.taskappgamelogo[oConfig.taskgameid]);
            // $('.title_appgame_guide').text(oConfig.tasknameobj[oConfig.taskgameid]);
            if (oConfig.taskgameid === 7 || oConfig.taskgameid === 10 || oConfig.taskgameid === 12 || oConfig.taskgameid === 13 || oConfig.taskgameid === 14) {
                $('.p_appgame_guide').text(oConfig.taskgoldobj[oConfig.taskgameid] + '金币+幸运摇奖免费1次');
            } else {
                $('.p_appgame_guide').text(oConfig.taskgoldobj[oConfig.taskgameid] + '金币');
            }
        } else {
            $('.li_appgame_guide').remove();
        }
    };

    var tranlateBroadcast = function () {
        setTimeout(function () {
            if ($dom.div_poplb.css("display") == 'none') {
                var ty = parseInt($dom.ul_anounce.css("top"));
                if (ty == (-oConfig.allheight + oConfig.liheight)) {
                    ty = 0;
                    $dom.ul_anounce.css({"top": '0px'});
                }
                $dom.ul_anounce.animate({
                    'top': (ty - oConfig.liheight) + 'px'
                }, 1000, 'linear', function () {
                    tranlateBroadcast();
                });
            } else {
                setTimeout(tranlateBroadcast, 1000);
            }

        }, 3000);
    };

    var labatranlateBroadcast = function () {
        oConfig.timeoutlbbro = setTimeout(function () {
            if ($dom.div_poplb.css("display") != 'none') {
                var ty = parseInt($dom.ul_lb_anounce.css("top"));
                if (ty == (-oConfig.lballheight + oConfig.lbliheight)) {
                    ty = 0;
                    $dom.ul_lb_anounce.css({"top": '0px'});
                }
                $dom.ul_lb_anounce.animate({
                    'top': (ty - oConfig.lbliheight) + 'px'
                }, 1000, 'linear', function () {
                    if (oConfig.islabatranlateBroadcast) {
                        labatranlateBroadcast();
                    } else {
                        renderLabaRedpack();
                    }
                });
            } else {
                oConfig.timeoutlbbro = setTimeout(labatranlateBroadcast, 1000);
            }

        }, 3000);
    };

    var renderLabaRedpack = function () {
        if (oConfig.hasredpack && (oConfig.taskgameid == 7 || oConfig.taskgameid == 12 || oConfig.taskgameid == 14)) {
            $('#div_lbpacket').show();
            $dom.ul_lb_anounce.css({top: 0}).html('<li>今日领<span style="color: #fcdf43">1-5元现金红包</span> + ' + oConfig.taskgoldobj[oConfig.taskgameid] + '金币</li>');
        } else {
            $dom.ul_lb_anounce.css({top: 0}).html('<li>下载游戏免费摇奖1次 + ' + oConfig.taskgoldobj[oConfig.taskgameid] + '金币</li>');
        }
    };

    var renderExinfo = function (data) {
        var key;
        for (key in data) {
            if (data[key].left_num == 0) {
                $('.li_goexprize[data-pid=' + data[key].obj_id + ']').attr('class', 'btn-disable').find('.i_sellout').show();
            }
        }
    };

    var renderGoldani = function (goldnum) {
        clearTimeout(oConfig.otimeout.goldani);
        $dom.div_getgoldani.hide();
        $dom.em_getgoldaninum.text('+' + goldnum);
        $dom.div_getgoldani.show();
        oConfig.otimeout.goldani = setTimeout(function () {
            $dom.div_getgoldani.hide();
        }, 1000);
    };

    var renderSignday = function (data) {
        var skey = 0, html = '', gold = '', getid = null, isget = false, isshowsign = false, issign = false, coin = 1,
            isgetid = null, nextgetgold = null;
        $dom.span_everyday_t.text(data.sign_days);
        for (skey in data.status) {
            if (!data.status.hasOwnProperty(skey)) {
                continue;
            }
            switch (parseInt(data.status[skey])) {
                //还不能签到
                case 0:
                    isget = 0;
                    issign = 0;
                    if (isgetid === null) {
                        isgetid = skey;
                    }
                    if (nextgetgold === null) {
                        nextgetgold = oConfig.signgold[skey];
                    }
                    break;
                //可以签
                case 1:
                    isget = 1;
                    getid = skey;
                    isshowsign = 1;
                    issign = 1; //签到过了
                    oConfig.cansigngetgold += oConfig.signgold[skey];
                    break;
                //领过
                case 2:
                    isget = 0;
                    issign = 1;
                    break;
            }
            if (skey == 1 || skey == 2) {
                coin = 1;
                gold = oConfig.signgold[skey] + '金币';
            } else if (skey == 3 || skey == 4) {
                coin = 2;
                if (skey == 3) {
                    gold = '<span class="col-pink">' + oConfig.signgold[skey] + '金币</span>';
                } else {
                    gold = oConfig.signgold[skey] + '金币';
                }

            } else if (skey == 5 || skey == 6) {
                coin = 3;
                gold = oConfig.signgold[skey] + '金币';
            } else {
                coin = 4;
                gold = '<span class="col-pink">' + oConfig.signgold[skey] + '金币</span>';
            }
            html += '<li id="li_sign_' + skey + '" class="' + ((issign) ? 'finished' : '') + '" data-id="' + skey + '" data-isget=' + isget + ' data-issign=' + issign + '>' +
                '<div class="pop-sign-coin">' +
                '<p>' + ((isget) ? '补签' : '') + '第' + (skey) + '天' + ((skey == 7) ? '及以上' : '') + '</p>' +
                '<i class="i-daily-coin i-daily-coin-' + coin + '"></i>' +
                ((!isget && issign) ? '<i class="i-finish"></i><span class="signed">已签到</span>' : '') +
                '</div>' +
                '<h3>' + gold + '</h3>' +
                '</li>';
        }
        $dom.ul_signlist.html(html);
        if (getid !== null) {
            oConfig.choosesign = getid;
            var stext = $('#li_sign_' + getid).addClass('on').find('p').text();
            $('#li_sign_' + getid).addClass('on').find('p').text(stext.substr(2));
            $dom.a_getsignprize.attr('class', 'btn').html('10积分');
        } else {
            if (isgetid !== null) {
                oConfig.choosesign = isgetid;
            } else {
                oConfig.choosesign = 1;
            }
            $('#li_sign_' + oConfig.choosesign).addClass('on');
            $dom.a_getsignprize.attr('class', 'btn btn-disable').html('领取' + oConfig.signgold[oConfig.choosesign] + '金币');
        }
        if (oConfig.cansigngetgold === 0) {
            oConfig.cansigngetgold = nextgetgold;
        }


        if (isshowsign) {
//            $dom.div_everyday_sign.show();
        }
    };

    var renderSelectcolor = function (prizeid) {
        var i = 0, len, html = '';
        if (oConfig.prizecolor[prizeid]) {
            len = oConfig.prizecolor[prizeid].length;
            for (; i < len; i++) {
                html += '<option value="' + oConfig.prizecolor[prizeid][i] + '">' + oConfig.prizecolor[prizeid][i] + '</option>';
            }
            $dom.div_selectcolor.html(html);
            $dom.div_color.show();
        } else {
            $dom.div_color.hide();
        }
    };

    function setShare(oid) {
        oConfig.shareobj = {
            title: '玩得游戏还能得奖品',
            content: '我得到了一个' + oConfig.prizename[oid] + '，你也来试试！',
            image: oConfig.gamecentericonurl,
            url: oConfig.guessurl,
            showToolBar: true,
        };
    }

    function urlArgs() {
        var args = {};
        var i = 0;
        var query = location.search.substring(1);
        var pairs = query.split('&');
        for (; i < pairs.length; i++) {
            var pos = pairs[i].indexOf('=');
            if (pos == -1)
                continue;
            var name = pairs[i].substring(0, pos);
            var value = pairs[i].substring(pos + 1);
            value = decodeURIComponent(value);
            args[name] = value;
        }
        return args;
    }

    function getAuth(obj) {
        AlipayJSBridge.call('getAuthCode', {
            scopeNicks: ['auth_user', 'ant_member_info'],
            appId: '2017102409497949',
            showErrorTip: false,
        }, function (result) {
            if (result.authcode) {
                $.ajax({
                    url: '/guess/getauthmerge',
                    type: 'get',
                    data: {
                        'auth_code': result.authcode,
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (res.iRet == 0) {
                            obj.fun(obj.obj);
                        } else {
                            errorPops('温馨提示', '授权失败，请重试');
                        }
                    },
                    error: function (err) {
                    }
                });
            }
        });
    }

    function showLb() {
        $dom.div_poplb.show();
        if (!oConfig.timeoutlbbro && oConfig.islabatranlateBroadcast) {
            getBroadcastspe();
        }
        $dom.div_goldlb.attr('class', 'pop-lb pop-lb-jb pop-lb-hid');
        setTimeout(function () {
            // $dom.div_lb.show();
            $dom.div_goldlb.hide();
            $dom.div_goldlb.attr('class', 'pop-lb pop-lb-jb');
            if (laBa.machine1 === null) {
                $('.laba_initimg').attr('src', oConfig.labainitimg);
                laBa.machine1 = $("#machine1").slotMachine({
                    active: 7,
                    res: 1,
                    delay: 1000,
                });
            }
            if (laBa.machine2 === null) {
                laBa.machine2 = $("#machine2").slotMachine({
                    active: 7,
                    res: 1,
                    delay: 1000,
                });
            }
            if (laBa.machine3 === null) {
                laBa.machine3 = $("#machine3").slotMachine({
                    active: 7,
                    res: 1,
                    delay: 1000,
                });
            }
        }, 500);
    }

    function showGoldLb() {
        $dom.div_poplb.show();
        // if (!oConfig.timeoutlbbro && oConfig.islabatranlateBroadcast) {
        //     getBroadcastspe();
        // }
        // $dom.div_lb.attr('class', 'pop-lb pop-lb-hid');
        // setTimeout(function () {
        $dom.div_goldlb.show();
        $dom.div_lb.hide();
        $dom.div_lb.attr('class', 'pop-lb');
        if (goldLaBa.machine1 === null) {
            $('.goldlaba_initimg').attr('src', oConfig.goldlabainitimg);
            goldLaBa.machine1 = $("#goldmachine1").slotMachine({
                active: 0,
                res: 1,
                delay: 1000,
            });
        }
        if (goldLaBa.machine2 === null) {
            goldLaBa.machine2 = $("#goldmachine2").slotMachine({
                active: 0,
                res: 1,
                delay: 1000,
            });
        }
        if (goldLaBa.machine3 === null) {
            goldLaBa.machine3 = $("#goldmachine3").slotMachine({
                active: 0,
                res: 1,
                delay: 1000,
            });
        }
        // }, 500);
    }

    function compare(curV, reqV) {
        if (curV && reqV) {
            var arr1 = curV.split('.'),
                arr2 = reqV.split('.');
            var minLength = Math.min(arr1.length, arr2.length),
                position = 0,
                diff = 0;
            while (position < minLength && ((diff = parseInt(arr1[position]) - parseInt(arr2[position])) == 0)) {
                position++;
            }
            diff = (diff != 0) ? diff : (arr1.length - arr2.length);
            return diff > 0;
        } else {
            //输入为空  
            return false;
        }
    }

    function getCookie(c_name) {
        var reg = new RegExp("\\b" + c_name + "=([^;]*)"), result;
        if (document.cookie.length > 0) {
            result = reg.exec(document.cookie);
            if (result != null) {
                return decodeURIComponent(result[1]);
            }
        }
        return "";
    }

    var errorPops = function (title, msg) {
        title = title || '';
        msg = msg || '';
        $dom.p_errortitles.html(title);
        $dom.p_errorcons.html(msg);
        $dom.div_poperror.show();
    };

    var renderExlist = function (data) {
        var len = data.length, html = '', des = '';
        if (len) {
            for (var i = 0; i < len; i++) {
                //如果是拉霸所得
                if (data[i].active_id == 3 || data[i].active_id == 4) {
                    if (data[i].status == 2 || data[i].status == 201) {
                        des = '中奖所得';
                    } else {
                        des = '兑奖失败';
                    }
                    //送外卖所得
                } else if (data[i].active_id == 9) {
                    des = '送外卖所得';
                    //兑奖所得
                } else {
                    des = data[i].obj_cost + '金币 ';
                }
                //转盘或者状态为2
                if (data[i].status == 2 || data[i].active_id == 3) {
                    des += '';
                } else {
                    des += '<span  class="col-org">兑奖失败</span>';
                }
                html += '<li class="can_scroll li_exlist" data-id="' + data[i].obj_id + '" data-status="' + data[i].status + '" data-eid="' + data[i].exchange_id + '">' +
                    '<a href="javascript:void(0);" class="list-arrow can_scroll">' +
                    '<h3 class="can_scroll">' + data[i].prize_name + '</h3>' +
                    '<time class="can_scroll">' + des + '</time>' +
                    '<time class="can_scroll">' + data[i].ctime + '</time>' +
                    '</a>' +
                    '</li>';
            }
            $dom.ul_exlist.html(html).show();
        } else {
            $dom.div_no_exlist.show();
        }
    };

    function setCookie(c_name, value) {
        var sCookie = c_name + '=' + escape(value), // 此处编码不能用其它编码代替，以防不对分号进行编码
            p, etime;
        if (3 === arguments.length) {
            p = arguments[2];
            etime = new Date().getTime();
            etime += p.expires ? p.expires : 0;
            sCookie += p.expires ? ("; expires=" + new Date(etime).toUTCString()) : "";
            sCookie += p.path ? ("; path=" + p.path) : (p.model ? "; path=/" : "");
            sCookie += p.domain ? ("; domain=" + p.domain) : (p.model ? "; domain=.mengbaofun.com" : "");
            sCookie += p.secure ? ("; secure") : "";
        }
        document.cookie = sCookie;
    }

    var renderGoldmsg = function (data) {
        var len = data.length, html = '';
        for (var i = 0; i < len; i++) {
            html = '<div class="pop pop_goldmsg" style="display: ;">' +
                '<div class="pop-normal">' +
                '<div class="pop-text flex flex-v flex-pack-center">' +
                '<h3 id="p_errortitles">' + data[i].title + '</h3>' +
                '<p id="p_errorcons">' + data[i].content + '</p>' +
                '</div>' +
                '<div class="pop-btns">' +
                '<a href="javascript:void(0);" class="btn a_closepopgoldmsg" data-mid="' + data[i].id + '">知道了</a>' +
                '</div>' +
                '<a href="javascript:void(0);" class="pop-close a_closepopgoldmsg" data-mid="' + data[i].id + '">关闭</a>' +
                '</div>' +
                '</div>';
            $dom.body.append(html);
        }
    };

    var renderPrize = function () {
        $dom.div_exprizepop.show();
        $dom.img_exprize.attr('src', '/img/gamecenter_v2/prize_pic' + oConfig.chooseprize + '.jpg?v=8');
        $dom.h3_exprizename.text(oConfig.prizename[oConfig.chooseprize]);
        $dom.p_exneedgold.text(oConfig.exprize[oConfig.chooseprize] + '金币');
        $dom.p_exprzietip.html(oConfig.prizetip[oConfig.chooseprize]);
    };

    (function () {
        // init
        if (oParam.callbacktype) {
            switch (parseInt(oParam.callbacktype)) {
                //签到获得积分信息
                case 2:
                    if (oParam.chooseid) {
                        $dom.div_everyday_sign.show();
                        signDay(oParam.chooseid);
                    }
                    break;
                //兑换奖品
                case 3:
                    if (oParam.chooseid) {
                        exchangeprize({
                            pid: oParam.chooseid
                        });
                    }
                    break;
                //签到获得用户信息
                case 4:
                    if (oParam.chooseid) {
                        $dom.div_everyday_sign.show();
                        signDay(oParam.chooseid);
                    }
                    break;
                //抽奖
                case 7:
                // $dom.div_poplb.show();
                // if (!oConfig.timeoutlbbro && oConfig.islabatranlateBroadcast) {
                //     getBroadcastspe();
                // }
                // laBa.drawprize();
                // break;
            }
        }

        // if (oParam.showlb) {
        //     $dom.div_poplb.show();
        //     if (!oConfig.timeoutlbbro && oConfig.islabatranlateBroadcast) {
        //         getBroadcastspe();
        //     }
        //     if (laBa.machine1 === null) {
        //         $('.laba_initimg').attr('src', oConfig.labainitimg);
        //         laBa.machine1 = $("#machine1").slotMachine({
        //             active: 7,
        //             res: 1,
        //             delay: 1000,
        //         });
        //     }
        //     if (laBa.machine2 === null) {
        //         laBa.machine2 = $("#machine2").slotMachine({
        //             active: 7,
        //             res: 1,
        //             delay: 1000,
        //         });
        //     }
        //     if (laBa.machine3 === null) {
        //         laBa.machine3 = $("#machine3").slotMachine({
        //             active: 7,
        //             res: 1,
        //             delay: 1000,
        //         });
        //     }
        // }
        if (oParam.goexchange) {
            location.href = '#li_golb';
        }
        if (oParam.showexlist) {
            getExchangelist();
            $dom.div_exchangelist.show();
        }

        var strAddress = {};
        strAddress.getLength = function (str) {
            return str.replace(/[\u0391-\uFFE5]/g, "aa").length;  //先把中文替换成两个字节的英文，在计算长度
        };
        getBroadcast();

//        window.ontouchstart = function(e) {
//            e.preventDefault();
//        };
        //        $dom.body.on('touchmove', function(event) {
        //            if (!$(event.target).hasClass('can_scroll')) {
        //                event.preventDefault();
        //            }
//        });
        $dom.li_goguess.on('click', function () {
            location.href = '/h5/gameguess';
            //            ap.pushWindow('/h5/gameguess');
        });
        $dom.li_gopseesaw.on('click', function () {
            location.href = '/h5/seesaw';
            //            ap.pushWindow('/h5/gameguess');
        });

        // $(document).on('click', '.li_golb', function () {
        //     $dom.div_poplb.show();
        //     if (!oConfig.timeoutlbbro && oConfig.islabatranlateBroadcast) {
        //         getBroadcastspe();
        //     }
        //     if (laBa.machine1 === null) {
        //         $('.laba_initimg').attr('src', oConfig.labainitimg);
        //         laBa.machine1 = $("#machine1").slotMachine({
        //             active: 7,
        //             res: 1,
        //             delay: 1000,
        //         });
        //     }
        //     if (laBa.machine2 === null) {
        //         laBa.machine2 = $("#machine2").slotMachine({
        //             active: 7,
        //             res: 1,
        //             delay: 1000,
        //         });
        //     }
        //     if (laBa.machine3 === null) {
        //         laBa.machine3 = $("#machine3").slotMachine({
        //             active: 7,
        //             res: 1,
        //             delay: 1000,
        //         });
        //     }
        //     //            ap.pushWindow('/h5/gameguess');
        // });
        $(document).on('click', '.li_gopaopaotang', function () {
            location.href = '/h5/paopaotang';
            //            ap.pushWindow('/h5/paopaotang');
        });
        $dom.btn_openrank.on('click', function () {
            location.href = '/h5/rank';
            //            ap.pushWindow('/h5/rank');
        });
        $dom.a_recharge.on('click', function () {
            location.href = '/h5/getgold';
        });
        $dom.a_openexchange.on('click', function () {
            location.href = '/h5/exchange';
        });
        $dom.a_closesignpop.on('click', function () {
            $dom.div_everyday_sign.hide();
        });
        $dom.btn_opensign.on('click', function () {
            $dom.div_everyday_sign.show();
        });
        $dom.a_backGold.on('click', function () {
            showGoldLb();
        });
        $dom.a_backScore.on('click', function () {
            $dom.div_goldlb.attr('class', 'pop-lb pop-lb-jb pop-lb-hid');
            setTimeout(function () {
                // $dom.div_lb.show();
                $dom.div_goldlb.hide();
                $dom.div_goldlb.attr('class', 'pop-lb pop-lb-jb');
            }, 500);
        });
        $dom.a_closeexinfo.on('click', function () {
            laBa.islbgetprize = false;
            goldLaBa.islbgetprize = false;
            $dom.div_exchangeinfo.hide();
        });
        $dom.a_shareprize.on('click', function () {
            ap.share(oConfig.shareobj);
        });
        $dom.a_closepoplotsuc.on('click', function () {
            $dom.div_poplotsuc.hide();
        });
        $dom.a_closexprziepop.on('click', function () {
            $dom.div_exprizepop.hide();
        });
        $dom.a_closetaskpop.on('click', function () {
            $dom.div_taskpop.hide();
        });
        $dom.a_closepopexfail.on('click', function () {
            $dom.div_popexfail.hide();
        });
        $dom.a_closeexlist.on('click', function () {
            $dom.div_exchangelist.hide();
        });
        $dom.a_closepopnogold.on('click', function () {
            $dom.div_popnogold.hide();
        });
        $('.img_showlb').on('click', function () {
            // showLb();
        });
        $dom.a_nogoldgogetgold.on('click', function () {
            location.href = '/h5/getgold';
        });
        $dom.a_downtaskurl.on('click', function () {
            doTask(oConfig.taskgameid, 0);
            report(1000 + oConfig.taskgameid);
            location.href = oConfig.downtaskurl;
        });
        $('.li_goexprize').on('click', function () {
            if (!$(this).hasClass('btn-disable')) {
                var pid = parseInt($(this).attr('data-pid'));
                if (pid == 49 || pid == 53) {
                    if (oConfig.gold >= oConfig.exprize[pid]) {
                        oConfig.chooseprize = pid;
                        renderPrize();
                    } else {
                        $("html,body").animate({scrollTop: 0}, 500);
                        $dom.div_guidebg.show();
                        $dom.html.addClass('no-scroll');
                        $('#sec_modgame').addClass('module-index');
                    }
                } else {
                    showGoldLb();
                }
            }
        });
        $('#a_closecol').on('click', function () {
            setCookie('isshowgccol', true);
            $dom.div_col.hide();
        });
        $('#a_addcol').on('click', function () {
            AlipayJSBridge.call('addAppToHomeStage', {'appId': '20000153'}, function (result) {
                $dom.div_col.hide();
            });
        });
        $('.go_goldlb').on('click', function () {
            showGoldLb();
        });
        $dom.a_gettaskgold.on('click', function () {
            if (!$(this).hasClass('btn-disable')) {
                getTaskAward(oConfig.taskgamesucid);
            }
        });
        $dom.a_gotogametask.on('click', function () {
            location.href = '/h5/getgold?gogametask=true&hidesign=true';
        });
        $dom.a_closepoplbnoscore.on('click', function () {
            $dom.div_poplbnoscore.hide();
        });
        $dom.a_closepopguide.on('click', function () {
            $dom.div_guidebg.hide();
            $dom.html.removeClass('no-scroll');
            $('#sec_modgame').removeClass('module-index');
        });
        $dom.a_closepopnoscore.on('click', function () {
            $dom.div_popnoscore.hide();
        });
        $dom.a_closepoplb.on('click', function () {
            $dom.div_poplb.hide();
        });
        $dom.a_closepopexsuc.on('click', function () {
            $dom.div_popexsuc.hide();
        });
        $dom.a_openexlist.on('click', function () {
            getExchangelist();
            $dom.div_exchangelist.show();
        });
        $dom.a_closepoperr.on('click', function () {
            $dom.div_poperror.hide();
        });
        $dom.div_lbbtn.on('click', function () {
            if ((laBa.lbscoreleftcount != 0 || laBa.lbfreeleftcount !== 0) && !$dom.i_lb.hasClass('i-lb-bar-disable') && !$dom.i_lb.hasClass('i-lb-bar-down')) {
                laBa.drawprize();
                // } else if ((oConfig.taskgameid === 7 || (oConfig.taskgameid === 10 && isAndroid) || oConfig.taskgameid === 12 || oConfig.taskgameid === 13 || (oConfig.taskgameid === 14 && isAndroid)) && laBa.lbscoreleftcount == 0 && laBa.lbfreeleftcount == 0) {
                //     reportxly(oConfig.taskappid[oConfig.taskgameid]);
                //     doTask(oConfig.taskgameid, 1);
                //     report(1000 + oConfig.taskgameid);
                //     if (oConfig.taskgameid == 7 && !isAndroid) {
                //         location.href = 'https://render.alipay.com/p/f/fd-j0yybzdc/index.html';
                //     } else {
                //         location.href = oConfig.downurlobj[oConfig.taskgameid];
                //     }
                // }
            } else if (laBa.lbscoreleftcount == 0 && laBa.lbfreeleftcount == 0) {
                location.href = "/egret/xiaofeiji";
            }
        });
        $dom.div_goldlbbtn.on('click', function () {
            if (!$dom.i_goldlb.hasClass('i-lb-bar-disable') && !$dom.i_goldlb.hasClass('i-lb-bar-down')) {
                if (oConfig.gold >= goldLaBa.usegold) {
                    goldLaBa.drawprize();
                } else {
                    $dom.div_popnogold.show();
                }
            }
        });
        //点击兑换奖品详情页的兑换按钮
        $dom.a_exbtn.on('click', function () {
            var prizeid = oConfig.chooseprize;
            var needGold = oConfig.exprize[prizeid] || 0;
            if (!$(this).hasClass('btn-disable')) {
                if (oConfig.gold >= needGold) {
                    //卡券直接兑换
                    if (prizeid == 6 || prizeid == 7 || prizeid == 8 || prizeid == 9 || prizeid == 16 || prizeid == 17 || prizeid == 29 || prizeid == 31 || prizeid == 32 || prizeid == 39 || prizeid == 40 || prizeid == 41 || prizeid == 43 || prizeid == 44 || prizeid == 45 || prizeid == 46 || prizeid == 47 || prizeid == 48 || prizeid == 49 || prizeid == 53) {
                        exchangeprize({
                            pid: prizeid
                        });
                    } else {
                        //话费弹窗 10 20元
                        if (prizeid == 24 || prizeid == 25) {
                            $dom.div_address.hide();
                            $dom.div_color.hide();
                            $dom.p_exinfotip.text('话费将在24小时内自动充值，请留意到账情况');
                            //实物弹窗
                        } else {
                            $dom.div_address.show();
                            renderSelectcolor(prizeid);
                            $dom.p_exinfotip.text('请仔细填写信息，如有疑问发送邮件至 kefu@mengbaofun.com');
                        }
                        oConfig.chooseprize = prizeid;
                        $dom.div_exchangeinfo.show();
                    }
                } else {
                    $dom.div_popnogold.show();
                }
            }
        });
        $dom.div_exchangelist.on('click', '.li_exlist', function () {
            var status = parseInt($(this).attr('data-status'));
            if (status == 2) {
                var pid = parseInt($(this).attr('data-id'));
                if (pid == 5 || pid == 8) {
                    $dom.p_sucextitle.text('请在淘宝卡券中查看');
                } else if (pid == 6 || pid == 7 || pid == 9 || pid == 16 || pid == 17 || pid == 29 || pid == 31 || pid == 32 || pid == 39 || pid == 40 || pid == 41 || pid == 43 || pid == 44 || pid == 45 || pid == 46 || pid == 47 || pid == 48 || pid == 49 || pid == 53 || pid == 56 || pid == 57 || pid == 58) {
                    $dom.p_sucextitle.text('请在支付宝卡券中查看');
                } else if (pid == 18 || pid == 19 || pid == 24 || pid == 25 || pid == 26) {
                    $dom.p_sucextitle.text('话费将在24小时内自动充值');
                } else if (pid == 54 || pid == 55) {
                    $dom.p_sucextitle.text('奖品将于15日内安排寄出请耐心等待');
                } else {
                    $dom.p_sucextitle.text('奖品将安排寄出请耐心等待');
                }
                if (pid == 10 || pid == 12 || pid == 13 || pid == 15 || pid == 21 || pid == 22 || pid == 23 || pid == 24 || pid == 25 || pid == 27 || pid == 30 || pid == 33 || pid == 37 || pid == 43 || pid == 44 || pid == 45 || pid == 46 || pid == 47 || pid == 48 || pid == 49 || pid == 50 || pid == 51 || pid == 52 || pid == 53 || pid == 54 || pid == 55 || pid == 56 || pid == 57 || pid == 58) {
                    $dom.img_prizelogo.attr('src', '/img/gamecenter_v2/prize_pic' + pid + '.jpg?v=8');
                } else {
                    $dom.img_prizelogo.attr('src', '/img/gamecenter_v2/prize_pic_default.jpg?v=5');
                }

                $dom.div_popexsuc.show();
                setShare(pid);
            } else if (status == 201) {
                oConfig.chooseprize = parseInt($(this).attr('data-id'));
                oConfig.exchangeid = parseInt($(this).attr('data-eid'));
                if (oConfig.chooseprize == 18 || oConfig.chooseprize == 19 || oConfig.chooseprize == 24 || oConfig.chooseprize == 25 || oConfig.chooseprize == 26) {
                    $dom.div_address.hide();
                    $dom.div_color.hide();
                    $dom.p_exinfotip.text('话费将在24小时内自动充值，请留意到账情况');
                    //实物弹窗
                } else {
                    $dom.div_address.show();
                    renderSelectcolor(oConfig.chooseprize);
                    $dom.p_exinfotip.text('请仔细填写信息，如有疑问发送邮件至 kefu@mengbaofun.com');
                }
                laBa.islbgetprize = true;
                goldLaBa.islbgetprize = true;
                $dom.div_exchangeinfo.show();
            } else {
                $dom.div_popexfail.show();
            }
        });

        $dom.btn_exchange.on('click', function () {
            var username = $('#input_username').val();
            // var email = $('#input_email').val();
            var userphone = $('#input_userphone').val();
            var sureuserphone = $('#input_sureuserphone').val();
            var address = $('#input_address').val() || '';
            var color = $("#div_selectcolor").val() || '';
            if (!username || username.length < 2) {
                errorPops('温馨提示', '请输入您的正确姓名');
                return false;
            }
            // if (!email || !/^(\w)+(\.\w+)*@(\w)+((\.\w{2,3}){1,3})$/.test(email)) {
            //     errorPops('温馨提示', '请输入您的正确邮箱');
            //     return false;
            // }
            if (!userphone || !/^(13|14|15|17|18)[\d]{9}$/.test(userphone)) {
                errorPops('温馨提示', '请输入您完整的联系方式');
                return false;
            }
            if (!sureuserphone || !/^(13|14|15|17|18)[\d]{9}$/.test(sureuserphone) || (userphone !== sureuserphone)) {
                errorPops('温馨提示', '两次电话号码不同');
                return false;
            }
            if (($dom.div_address.css('display') != 'none') && (!address || /select|update|delete|exec|count|"|=|;|>|<|%/i.test(address) || address.length > 256 || strAddress.getLength(address) < 20)) {
                errorPops('温馨提示', '请输入正确的地址');
                return false;
            }
            if (address) {
                address = address + '|' + color;
            }
            //拉霸兑奖
            if (laBa.islbgetprize || goldLaBa.islbgetprize) {
                //话费
                if (oConfig.chooseprize == 18 || oConfig.chooseprize == 19) {
                    exchangephone({
                        username: username,
                        // email: email,
                        userphone: userphone,
                        exchangeid: oConfig.exchangeid,
                    });
                    //实物
                } else {
                    exchangelbmat({
                        username: username,
                        // email: email,
                        userphone: userphone,
                        address: address,
                        exchangeid: oConfig.exchangeid,
                    });
                }
            } else {
                exchangeprize({
                    pid: oConfig.chooseprize,
                    username: username,
                    // email: email,
                    userphone: userphone,
                    address: address,
                });
            }
        });

        $dom.a_lbpic.on('click', function () {
            // reportxly(oConfig.taskappid[oConfig.taskgameid]);
            // doTask(oConfig.taskgameid, 1);
            // report(1000 + oConfig.taskgameid);
            // if (oConfig.taskgameid == 7 && !isAndroid) {
            //     location.href = 'https://render.alipay.com/p/f/fd-j0yybzdc/index.html';
            // } else {
            //     location.href = oConfig.downurlobj[oConfig.taskgameid];
            // }
            location.href = "/egret/xiaofeiji";
        });

        $dom.a_getsignprize.on('click', function () {
            if (!$(this).hasClass('btn-disable')) {
                signDay(oConfig.choosesign);
            }
        });

        $('.a_closelbrulepop').on('click', function () {
            $('#pop_lbrule').hide();
        });

        $('.a_openlbrule').on('click', function () {
            $('#pop_lbrule').show();
        });

        $(document).on('click', '.a_closepopgoldmsg', function () {
            var mid = $(this).attr('data-mid');
            $(this).parents('.pop_goldmsg').hide();
            setgoldmsgread(mid);
        });


        $('#a_moreprize').on('click', function () {
            $(this).hide();
            $('#div_moreprize').show();
        });

        $dom.d_getrpacket.on('click', function () {
            getredpack();
        });

        $(document).ready(function () {
            new Swiper('#modGame', {
                loop: true,
                autoplay: true,
                slidesPerView: 1.08,
                centeredSlides: true,
                spaceBetween: 5
            });

            new Swiper('#modApp', {
                loop: true,
                slidesPerView: 1.08,
                centeredSlides: true,
                spaceBetween: 5,
                observer: true, //修改swiper自己或子元素时，自动初始化swiper
                observeParents: true, //修改swiper的父元素时，自动初始化swiper
            });
        });

        $dom.ul_signlist.on('click', 'li', function () {
            var _this = $(this);
            var text = '';
            $dom.ul_signlist.find('li').removeClass('on');
            _this.addClass('on');
            oConfig.choosesign = _this.attr('data-id');
            if (_this.attr('data-isget') == 0 && _this.attr('data-issign') == 1) {
                text = '已领取';
                $dom.a_getsignprize.attr('class', 'btn btn-disable').html(text);
            } else {
                if (_this.hasClass('finished')) {
                    text = '10积分';
                    $dom.a_getsignprize.attr('class', 'btn').html(text);
                } else {
                    text = '领取' + oConfig.signgold[_this.attr('data-id')] + '金币';
                    $dom.a_getsignprize.attr('class', 'btn btn-disable').html(text);
                }
            }
        });

        $(document).on('click', '.li_gowaimai', function () {
            location.href = '/h5/takeoutman';
            //            ap.pushWindow('/h5/gameguess');
        });

        $(document).on('click', '.li_goseesaw', function () {
            location.href = "/h5/seesaw-top";
        });

        $(document).on('click', '.li_goluckypets', function () {
            location.href = '/h5/luckypets';
        });

        $(document).on('click', '.li_gofootball', function () {
            location.href = '/h5/football';
        });

        $(document).on('click', '.li_xiaofeiji', function () {
            location.href = '/egret/xiaofeiji';
        });


        $(document).on('click', '.li_golottery', function () {
            // location.href = "https://render.alipay.com/p/f/fd-lottery/index.html";
            location.href = "/h5/lottery";
        });

        $(document).on('click', '.li_gosign', function () {
            $dom.div_everyday_sign.show();
        });

        $(document).on('click', '.li_gogoldlaba', function () {
            showGoldLb();
        });

        $(document).on('click', '.li_appgame_guide', function () {
            // renderTaskpop();
        });

        $('#gocallback').on('click', function () {
            location.href = "alipays://platformapi/startapp?startMultApp=YES&appId=20000042&publicBizType=life_app&followType=PUBLIC&actionType=gotoPublicDetail&direction=PPChat&isPreload=true8&publicDesc=meitaoa&isFollow=0&backPublicTab=1&publicType=U&publicId=2017091508746406&forceFollow=true";
        });

//        window.onbeforeunload = function() {
//            report(1008);
//        };
    })();
})(window, document, $);