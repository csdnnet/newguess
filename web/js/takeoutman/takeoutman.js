// (function(window, document, Math){
    var lastTime = 0;
    var prefixes = 'webkit moz ms o'.split(' '); // 各浏览器前缀
    var requestAnimationFrame = window.requestAnimationFrame;
    var cancelAnimationFrame = window.cancelAnimationFrame;
    var prefix;
    // 通过遍历各浏览器前缀，来得到requestAnimationFrame和cancelAnimationFrame在当前浏览器的实现形式
    for (var i = 0, plen = prefixes.length; i < plen; i++) {
        if (requestAnimationFrame && cancelAnimationFrame) {
            break;
        }
        prefix = prefixes[i];
        requestAnimationFrame = requestAnimationFrame || window[ prefix + 'RequestAnimationFrame' ];
        cancelAnimationFrame = cancelAnimationFrame || window[ prefix + 'CancelAnimationFrame' ] || window[ prefix + 'CancelRequestAnimationFrame' ];
    }
    // 如果当前浏览器不支持requestAnimationFrame和cancelAnimationFrame，则会退到setTimeout
    if (!requestAnimationFrame || !cancelAnimationFrame) {
        requestAnimationFrame = function(callback, element) {
            var currTime = new Date().getTime();
            // 为了使setTimteout的尽可能的接近每秒60帧的效果
            var timeToCall = Math.max(0, 16 - (currTime - lastTime));
            var id = window.setTimeout(function() {
                callback(currTime + timeToCall);
            }, timeToCall);
            lastTime = currTime + timeToCall;
            return id;
        };
        cancelAnimationFrame = function(id) {
            window.clearTimeout(id);
        };
    }
    // 得到兼容各浏览器的API
    window.requestAnimationFrame = requestAnimationFrame;
    window.cancelAnimationFrame = cancelAnimationFrame;
    var viewSize = getviewSize();

    var oInterface = {
        initStatus: '/game/waimai-status ',        // 初始状态
        pickbattery: '/game/waimai-lingqu',        // 领取电池
        usebattery: '/game/waimai-usebattery',     // 使用一个电池 是否是perfect
        scorebattery: '/game/waimai-scorebattery', // 积分购买电池
        drawprize: '/game/waimai-draw-prize',      // 抽奖结果
        reportstatus: '/game/waimai-reportstatus', // 上报时长
        yongjin: '/game/waimai-yongjin-prize',     // 佣金
    };
    var imgObj = {
        0: '/img/takeoutman/prize-3.png',             // 佣金大奖
        1: '/img/takeoutman/prize-1.png',             // id 1, 100
        2: '/img/takeoutman/prize-2.png',             // 2, 200
        3: '/img/takeoutman/prize-3.png',             // 3, 500
        4: '/img/takeoutman/prize-3.png',             // 4, 1000
        8: '/img/takeoutman/prize-8.png',             // 8, iponeX
        9: '/img/takeoutman/prize-9.png',             // 9 蓝牙音箱
        17: '/img/takeoutman/prize-17.png',           // 17, 888红包
        18: '/img/takeoutman/prize-18.png',           // 18 手环
        19: '/img/takeoutman/prize-19.png',           // 19 移动电源
        21: '/img/takeoutman/prize-21.png',           // 21 神秘奖品
        22: '/img/takeoutman/prize-22.png',           // 22 蓝牙耳机
        23: '/img/takeoutman/prize-21.png',           // 淘票票
        24: '/img/takeoutman/prize-21.png',           // 烈火如歌
    };
    var imgArray = [
        '/img/takeoutman/prize-1.png',             // id 1
        '/img/takeoutman/prize-2.png',             // 2
        '/img/takeoutman/prize-3.png',             // 3
        '/img/takeoutman/prize-8.png',             // 8, iponeX
        '/img/takeoutman/prize-9.png',             // 9 蓝牙音箱
        '/img/takeoutman/prize-17.png',            // 17, 888红包
        '/img/takeoutman/prize-18.png',            // 18 手环
        '/img/takeoutman/prize-19.png',            // 19 移动电源
        '/img/takeoutman/prize-21.png',            // 21 神秘奖品
        '/img/takeoutman/prize-22.png',            // 22 蓝牙耳机
        '/img/takeoutman/prize-40.png',            // 黑色耳机
        '/img/takeoutman/prize-41.png',            // 白色耳机
        '/img/takeoutman/prize-42.png',            // 鼠标
        '/img/takeoutman/prize-43.png',            // U盘
        '/img/takeoutman/prize-44.png',             // ipad
    ];
    var u = navigator.userAgent;
    var ver = u.match(/AlipayClient\/(.*)? Language\//);
    var oParam = urlArgs();
    var canvas = document.getElementById('canvas'),
        canvas1 = document.getElementById('canvas1'),
        ctx = canvas.getContext('2d'),
        ctx1 = canvas1.getContext('2d'),
        img = new Image(),
        k = viewSize.height / 600,
        scale = 1,
        oparam,
        anitimer,
        randratio,
        ratio,
        gameover,
        isStarted,
        timer,
        d_progressBlue,
        d_progressFrame,
        d_light,
        d_handStatic,
        d_buttonStatic,
        d_ruleStatic,
        pointerBacktimer,   // 指针回退
        touchstatus = 0,    // 按钮状态
        purchasedStatus = 0,  // 积分购买状态
        againGameNum = 0,   // 领取电池次数
        // progressYellow,     // 进度条 黄色
        // progressE,          // 进度条 饿了么标志
        bigcloudy,          // 大云
        middlecloudy,       // 小云
        shadowBuilding,     // 阴影建筑
        colorArchitecture,  // 色彩建筑
        coconutTree,        // 椰子树
        zebraCrossing,      // 斑马线
        perfect,            // Perfect
        pointer,            // 仪表盘 指针
        batteryNum,         // 电池数量
        motorcycle,         // 摩托车 匀速
        motorSpeedUp,       // 摩托车 加速
        aniButton,          // 按钮 加速
        aniWheel,           // 仪表盘动画
        aniHand,            // 手动画
        addM,               // 加m
        addMAni,            // 加m
        progress_bar = 0,
        perfectLightNum = 0,
        isTop = false,      //机型是否高配
        isImgOnload = false,
        isResize = false,
        currAngle = 0,      // 指针旋转角度value
        step = null,        // 指针速度
        leftStep = -20,     // 指针向左速度 -10
        rightStep = 10,      // 指针向右速度 5
        status = 0,
        perfectStatus = 0,  // 到达perfect区间状态
        chargeEnergy = 0,   // 电池能量
        curdistance,        // 当前距离
        setSpeed = 1,       // 加速时 速度
        frequency = 0,      // perfect 频率3次
        isUsebattery = 0,   // 是否使用电池
        prize_id = 0,       // 奖品id
        normalSpeed,
        fastSpeed,
        accelerateBtn = $('#accelerateBtn'),    // 加速按钮
        purchasedBtn = $('#purchasedBtn'),      // 积分购买电池按钮
        rulesBtn = $('#rules'),                 // 规则
        popError = $('#error_pop'),             // 浮层-错误
        surePop = $('#sure_pop'),              // 确认 弹窗
        btnSureBuy = $('#btn_sure_buy'),
        btnCloseBuy = $('#btn_close_buy'),
        popGuide = $('#pop_guide'),             // 浮层-帮助
        textError = $('#error_text'),           // 提示- 错误
        domBatteryWrap = $('#battery_wrap'),
        domBatteryNum = $('#battery_num'),      // 电池数量
        progressBar = $('#progress_width'),        // 进度条
        btnAddnum = $('#add_num');              //加数字
    var checkurl =  'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=auth_user&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fguess%2Fgetuserinfo';
    var checkanturl = 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2017102409497949&scope=ant_member_info&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fguess%2Fgetscore';
    var ios_ver = get_ios_version();
    var android_ver = get_android_version();
    var iphoneWidth = /ws\:(\d+)\|/.exec(u);
    //如果安卓6以上并且 ios iphone6+以上 则高配
    if (ios_ver && iphoneWidth) {
        //ip6+
        if(parseInt(iphoneWidth[1]) > 400){
            isTop = true;
        }
    } else if(android_ver > 6){
        isTop = true;
    }
    // 判断手机版本号
    if (isTop) {
        scale = 2;
    } else {
        scale = 2;
    }
    // 导入图像
    img.onload = function(){
        isImgOnload = true;
    };
    img.src = '/img/takeoutman/takeoutman.png?v=3';

    var initTimer = setInterval(function(){
        if(isImgOnload && isResize){
            initD();
            $('#div_loading').hide();
            accelerateBtn.css({
                width: 121 * k + 'px',
                height: 36 * k + 'px',
                left: Math.ceil(viewSize.width * 0.5 - k * 125 * 0.5) + 'px',
                top: Math.ceil(733 / 800 * viewSize.height) + 'px',
                display: 'block',
            });
            purchasedBtn.css({
                width: 121 * k + 'px',
                height: 36 * k + 'px',
                left: Math.ceil(viewSize.width * 0.5 - k * 125 * 0.5) + 'px',
                top: Math.ceil(733 / 800 * viewSize.height) + 'px',
            });
            // ctx1.clearRect(0, 0, viewSize.width, viewSize.height);  // 清除
            ctx1.translate(Math.ceil(viewSize.width * 0.513 - k * 10 * 0.5) * scale, Math.ceil(690 / 800 * viewSize.height) * scale);
            ctx1.rotate((-90 * Math.PI) / 180); 
            init(true);
            checkCookie();
            start(); 
            clearInterval(initTimer);
        }
    }, 300);

    // 设置画布宽高
    canvas.width = viewSize.width * scale;
    canvas.height = viewSize.height * scale;
    canvas.style.width = viewSize.width + 'px';
    canvas.style.height = viewSize.height + 'px';
    canvas1.width = viewSize.width * scale;
    canvas1.height = viewSize.height * scale;
    canvas1.style.width = viewSize.width + 'px';
    canvas1.style.height = viewSize.height + 'px';

    // init();

    function getviewSize() {
        var pageWidth = window.innerWidth,
                pageHeight = window.innerHeight;
        if (typeof pageWidth != 'number') {
            if (document.compatMode == 'CSS1Compat') {
                pageHeight = document.documentElement.clientHeight;
                pageWidth = document.documentElement.clientWidth;
            } else {
                pageHeight = document.body.clientHeight;
                pageWidth = document.body.clientWidth;
            }
        }
        if (pageWidth >= pageHeight) {
            pageWidth = pageHeight * 360 / 640;
        }
        pageWidth = pageWidth > 414 ? 414 : pageWidth;
        pageHeight = pageHeight > 812 ? 812 : pageHeight;
        return {
            width: pageWidth,
            height: pageHeight
        };
    }

    //isReBatNum true则刷新电池数量
    function init(isReBatNum) {
        gameover = false;
        isStarted = false;
        chargeEnergy = 0;
        curdistance = 0;
        currAngle = 0;
        coconutTree = new CoconutTree();
        // progressYellow = new ProgressYellow();
        zebraCrossing = new ZebraCrossing();
        perfect = new Perfect();
        bigcloudy = new Bigcloudy();
        middlecloudy = new Middlecloudy();
        shadowBuilding = new ShadowBuilding();
        colorArchitecture = new ColorArchitecture();
        // progressE = new ProgressE();
        pointer = new Pointer();
        motorcycle = new Motorcycle();
        motorSpeedUp = new MotorSpeedUp();
        aniButton = new AniButton();
        aniWheel = new AniWheel();
        aniHand = new AniHand();
        addM = new AddM();
        addMAni = new AddM();
        initBattery(isReBatNum);    // 拉取电池数
    }

    function destroy() {
        coconutTree = null;
        // progressYellow = null;
        zebraCrossing = null;
        perfect = null;
        bigcloudy = null;
        middlecloudy = null;
        shadowBuilding = null;
        colorArchitecture = null;
        // progressE = null;
        pointer = null;
        motorcycle = null;
        motorSpeedUp = null;
        aniButton = null;
        aniWheel = null;
        aniHand = null;
        addM = null;
        addMAni = null;
    }

    function initD(){
        d_progressBlue = {
            x: Math.ceil(viewSize.width * 0.5 - k * 160 * 0.5) * scale,
            y: Math.ceil(53 / 800 * viewSize.height) * scale,
            w: 180 * k *scale,
            h: 38 * k * scale
        };
        d_progressFrame = {
            x: Math.ceil(viewSize.width * 0.5 - k * 160 * 0.5) * scale,
            y: Math.ceil(53 / 800 * viewSize.height) * scale,
            w: 180 * k *scale,
            h: 38 * k * scale
        };
        d_light = {
            x: Math.ceil(viewSize.width * 0.5 - k * 328 * 0.5) * scale,
            y: Math.ceil(136 / 800 * viewSize.height) * scale,
            w: 300 * k *scale,
            h: 300 * k * scale
        };
        d_handStatic = {
            x: 0 * scale,
            y: Math.ceil(586 / 800 * viewSize.height) * scale,
            w: viewSize.width * scale,
            h: 164 * k * scale
        };
        d_buttonStatic = {
            x: Math.ceil(viewSize.width * 0.5 - k * 123 * 0.5) * scale,
            y: Math.ceil(733 / 800 * viewSize.height) * scale,
            w: 120 * k * scale,
            h: 36 * k * scale
        };
        d_ruleStatic = {
            x: 20 * scale,
            y: Math.ceil(752 / 800 * viewSize.height) * scale,
            w: 44 * k * scale,
            h: 15 * k * scale
        };
    }
    initD();

    // 开始游戏
    function start() {
        // check();
        if (gameover) {
            lotteryAnimation();   // 5次perfect 开始抽奖
            lottery();
            reportGameTime(5);    // 上报游戏时长
            isUsebattery = 0;
            cancelAnimationFrame(timer);
            destroy();
        } else {
            if (chargeEnergy > 0) {        // 使用电池时
                if (curdistance < 20000) {
                    setSpeed = 10;
                    chargeEnergy -= 20;    // 每s 60帧 * 3.5s = 210 , 4000 / 210 ≈ 20 
                    //perfect加速则修改当前进度
                    if (perfectStatus === 1) {
                        curdistance += 20;
                    }
                } else {
                    setSpeed = 1; 
                }
            } else {
                if (curdistance === 20000) {
                    touchstatus = 0;
                    shadowBuilding.imgX = 904;
                    colorArchitecture.imgX = 904;
                    coconutTree.imgX = 904;
                    zebraCrossing.imgX = 904;
                    gameover = true;
                }
                setSpeed = 1;
            }
            ctx.clearRect(0, 0, viewSize.width * scale, viewSize.height * scale);  // 清除
            // ctx.drawImage(img, 0, 0, 900, 1334, 0 * scale, 0 * scale, viewSize.width * scale, viewSize.height * scale);  // 画背景
            if (isTop) {
                bigcloudy.draw();
                middlecloudy.draw();
            }
            shadowBuilding.draw();      // 画阴影建筑
            colorArchitecture.draw();   // 画色彩建筑
            coconutTree.draw();         // 画椰子树
            zebraCrossing.draw();       // 画斑马线
            // ctx.drawImage(img, 3149, 1734, 403, 89, d_progressBlue.x, d_progressBlue.y, d_progressBlue.w, d_progressBlue.h);// 进度条 蓝色
            // progressYellow.draw();            // 进度条 黄色
            // ctx.drawImage(img, 3149, 1635, 403, 89, d_progressFrame.x, d_progressFrame.y, d_progressFrame.w, d_progressFrame.h);     // 进度条 框
            // progressE.draw();                 // 进度条 饿了么logo
            if (isTop) {
                ctx.drawImage(img, 1810, 1344, 657, 660, d_light.x, d_light.y, d_light.w, d_light.h);  // 光
            }
            if (isStarted) {
                pointer.draw();             // 指针 仪表盘
                if (touchstatus === 1) {
                    if (isTop) {
                        aniHand.draw();         // 仪表盘手动画 按压加速按钮时
                    } else {
                        ctx.drawImage(img, 910, 660, 762, 358, d_handStatic.x, d_handStatic.y, d_handStatic.w, d_handStatic.h); // 仪表盘手 无动画
                    }
                } else {                    
                    ctx.drawImage(img, 910, 660, 762, 358, d_handStatic.x, d_handStatic.y, d_handStatic.w, d_handStatic.h); // 仪表盘手 无动画
                }
                // 使用电池时
                if (chargeEnergy > 0) {
                    motorSpeedUp.draw();    // 摩托车 加速
                    if (isTop) {
                        aniButton.draw();       // 有动画效果 按钮
                        if (perfectLightNum < 10) {
                            aniWheel.draw();    // 仪表盘闪红光动画
                            perfectLightNum++;
                        }
                    } else {
                        aniButton.drawStatic();
                    }
                    if (perfectStatus === 1) {
                        perfect.draw();            // perfect X ？
                        addM.draw(fastSpeed);      // perfect加米数
                    } else {
                        addM.draw(normalSpeed);    // 普通加米数
                    }
                } else {
                    motorcycle.draw();      // 摩托车 匀速
                    if (batteryNum > 0) {              // 电池为0时
                        ctx.drawImage(img, 910, 1028, 268, 80, d_buttonStatic.x, d_buttonStatic.y, d_buttonStatic.w, d_buttonStatic.h);       // 按钮 无动画效果
                    } else {
                        ctx.drawImage(img, 1188, 1028, 268, 80, d_buttonStatic.x, d_buttonStatic.y, d_buttonStatic.w, d_buttonStatic.h);   // 立即充电 按钮
                    }
                }
                if (touchstatus === 1) {
                    ctx.drawImage(img, 2477, 1734, 268, 80, d_buttonStatic.x, d_buttonStatic.y, d_buttonStatic.w, d_buttonStatic.h);   // 按钮按下状态
                }
            } else {
                // 新手指导界面...
                pointer.drawStatic();
                ctx.drawImage(img, 910, 660, 762, 358, d_handStatic.x, d_handStatic.y, d_handStatic.w, d_handStatic.h); // 仪表盘
                ctx.drawImage(img, 910, 1028, 268, 80, d_buttonStatic.x, d_buttonStatic.y, d_buttonStatic.w, d_buttonStatic.h);    // 按钮 无动画效果
                motorcycle.draw();      // 摩托车 匀速
            }
            // batteryNum.draw();                // 电池数量
            // drawBattery.draw();               // 画电池
            // ctx.drawImage(img, 3825, 1118, 94, 33, d_ruleStatic.x, d_ruleStatic.y, d_ruleStatic.w, d_ruleStatic.h); // 规则
            timer = requestAnimationFrame(start);  // 设置定时器
        }
    }

    // 获取佣金
    getBroadcast();
    function getBroadcast() {
        var reqdata = {};
        $.ajax({
            url: oInterface.yongjin,
            type: 'post',
            data: reqdata,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    var prize_user = res.data.prize_users;
                    if (prize_user.length > 0) {
                        var html = '';
                        for(var i = 1, len = prize_user.length; i < 3; i++){
                            if(prize_user[i]){
                                html += prize_user[i].nickname + '、';
                            }
                        }
                        $('#user_name_rank').html(html.substr(0, html.length-1));
                        $('#user_name').text(prize_user[0].nickname);
                        $('#play_num').text(prize_user[0].songcan);          // 送餐次数
                        $('#win_gold').text(prize_user[0].total_win_gold);   // 金币数
                        $('#total_user').text(res.data.total_user);          // 总玩家数
                        // $('#total_play_num').text(res.data.total_songcan);   // 总送餐次数
                        $('#total_win_gold').text(res.data.total_gold);      // 总金币数
                        $('#broadcast_pop').show();
                    }
                }
            },
            error: function(err) {
                getBroadcast();
            }
        });
    }

    // 关闭广播弹窗
    $('#btn_start_game, #btn_close_broadcast').on('touchstart', function() {
        $('#broadcast_pop').hide();
    });

    // 首次进入显示 新手指导
    function checkCookie() {
        var firstentry = getCookie('firstentry');
        if (firstentry != null && firstentry != '') {
            popGuide.hide();   // 已设置cookie 不展示
            isStarted = true;
        } else {
            popGuide.show();   // 未设置cookie 展示
        }
    }

    // 关闭 新手指引
    popGuide.on('touchstart', function() {
        var timestamp, ntimestamp, now;
        timestamp = Date.parse(new Date());
        now = new Date();
        now.setHours(23, 59, 59, 59);
        ntimestamp = Date.parse(now);
        popGuide.hide(); 
        isStarted = true;
        pickUpBattery();    // 领取电池
        // setCookie('firstentry', true, {expires: 1});// 设置cookie
        setCookie('firstentry', true, {expires: ntimestamp - timestamp});// 设置cookie
    });

    // 拉取电池
    function initBattery(isReBatNum) {
        var reqdata = {};
        $.ajax({
            url: oInterface.initStatus,
            type: 'post',
            data: reqdata,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    var user_info = res.data.user_info;
                    var batteries = parseInt(user_info.battery_num);
                    chargeEnergy = 0;
                    if(isReBatNum){
                        batteryNum = batteries;
                    }
                    againGameNum = parseInt(user_info.lingqu_cishu);
                    drawBattery();
                    if (batteryNum > 0) {
                        accelerateBtn.show();
                        purchasedBtn.hide();
                    } else {
                        purchasedBtn.show();             // 立即充电 按钮
                        accelerateBtn.hide();            // 加速按钮隐藏
                    }
                    // if (batteryNum === 0) {
                    //     pickUpBattery();
                    // }
                    curdistance = parseInt(user_info.perfect_num * 4000);
                    if (user_info.perfect_num > 0) {
                        perfectStatus = 1;
                    }
                    progress_bar = curdistance / 20000 * 100;
                    progressBar.css({'width': curdistance / 20000 * 100 + '%'});
                } else {
                    popError.show();
                    textError.text(res.sMsg);
                }
            },
            error: function(err) {
                initBattery();
            }
        });
    }

    // 领取电池
    function pickUpBattery () {
        var reqdata = {};
        $.ajax({
            url: oInterface.pickbattery,
            type: 'post',
            data: reqdata,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    var user_info = res.data.user_info; 
                    btnAddnum.show();
                    againGameNum = parseInt(user_info.lingqu_cishu);    // 领取电池数量超过5局 积分购买电池
                    batteryNum = parseInt(user_info.battery_num);
                    drawBattery();
                    if (batteryNum > 0) {
                        accelerateBtn.show();
                        purchasedBtn.hide();
                    } else {
                        purchasedBtn.show();             // 立即充电 按钮
                        accelerateBtn.hide();            // 加速按钮隐藏
                    }
                } else {
                    popError.show();
                    textError.text(res.sMsg);
                }
            },
            error: function(err) {
                pickUpBattery();
            }
        });
    }

    // 加速按钮 start
    accelerateBtn.on('touchstart', function(e) {
        propagation(e);
        preDefault(e);
        if (chargeEnergy > 0 || status === 1) {
            return;
        }
        if ((chargeEnergy + curdistance) >= 20000) {
            return;
        }
        if (batteryNum === 0) {
            return;
        }
        btnAddnum.hide();
        var randnum = Math.random();
        status = 1;
        touchstatus = 1;
        perfect.scale = 0.5 * scale;
        // addMAni.scale = 0.5 * scale;
        normalSpeed = Math.floor(randnum * 40) + 180;
        fastSpeed = Math.floor(randnum * 200) + 900;
        randratio = Math.ceil(randnum * 144) - Math.ceil(randnum * 144) % 10;
        batteryNum --;   // 电池数量
        drawBattery();
        if (batteryNum > 0) { // 电池为0时
            accelerateBtn.show();
            purchasedBtn.hide();
        } else {
            purchasedBtn.show();             // 立即充电 按钮
            accelerateBtn.hide();            // 加速按钮隐藏
        }
    });

    // 加速按钮 end
    accelerateBtn.on('touchend', function(e) {
        propagation(e);
        if (touchstatus === 0) {
            return;
        }
        touchstatus = 0;
        if (status === 0 && batteryNum === 0) {
            return;
        }
        if (chargeEnergy > 0) {
            return;
        }
        if ((chargeEnergy + curdistance) >= 20000) {
            return;   
        }
        perfectLightNum = 0;
        // perfect 行驶
        if (currAngle <= 162 && currAngle >= 144) {   // 180-144
            chargeEnergy += 4000;
            perfectStatus = 1;
            perfect.time++;
            useBattery(1);
            progressGo();
        } else {    //  普通加速
            chargeEnergy += 1000;
            perfectStatus = 0;
            perfect.time = 0;
            useBattery(0);
        }

        pointerBacktimer = setTimeout (function() {
            ctx1.rotate((-currAngle) * Math.PI / 180); 
            currAngle = 0;
            step = -5;
            frequency = 0;
            status = 0;
        }, 1000);
    });

    // 立即充电按钮
    purchasedBtn.on('touchstart', function(e) {
        propagation(e);
        surePop.show();   // 积分购买确认弹窗
    });

    // 确认积分购买
    btnSureBuy.on('touchstart', function(e) {
        propagation(e);
        surePop.hide();
        if (purchasedStatus === 0) {
            purchasedStatus = 1;
            buyBattery();    // 电池不足 积分购买电池
        }
    });

    // 积分购买电池
    function buyBattery () {
        var reqdata = {};
        $.ajax({
            url: oInterface.scorebattery,
            type: 'post',
            data: reqdata,
            dataType: 'json',
            success: function(res) {
                purchasedStatus = 0;
                if (res.iRet === 0) {
                    btnAddnum.show();
                    var buyScorebattery = parseInt(res.data.user_info.battery_num);
                    batteryNum = buyScorebattery;
                    drawBattery();
                    if (batteryNum > 0) {
                        accelerateBtn.show();
                        purchasedBtn.hide();
                    }
                    // else {
                    //     initBattery();
                    // }
                } else if (res.iRet === -2001) {
                    if (ver && compare(ver[1], '10.0.15.0')) {
                        getAuth({
                            fun: buyBattery,
                            obj: {},
                        });
                    } else {
                        window.location = checkurl + '%3Fchoosetype%3D2%26root%3D%2Fh5%2Ftakeoutman';
                    }
                } else if (res.iRet === -2002) {
                    if (ver && compare(ver[1], '10.0.15.0')) {
                        getAuth({
                            fun: buyBattery,
                            obj: {},
                        });
                    } else {
                        window.location = checkanturl + '%3Fchoosetype%3D2%26root%3D%2Fh5%2Ftakeoutman';
                    }
                } else {
                    surePop.hide();
                    popError.show();
                    textError.text(res.sMsg);
                }
            },
            error: function(err) {
                purchasedStatus = 0;
                buyBattery();
            }
        });
    }

    // 使用电池 是否为 perfect
    function useBattery (isper) {
        var reqdata = { 
            perfect: isper,
        };
        $.ajax({
            url: oInterface.usebattery,
            type: 'post',
            data: reqdata,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    batteryNum = parseInt(res.data.user_info.battery_num);
                    drawBattery();
                    if (batteryNum > 0) {
                        accelerateBtn.show();
                        purchasedBtn.hide();
                    } else {
                        purchasedBtn.show();             // 立即充电 按钮
                        accelerateBtn.hide();            // 加速按钮隐藏
                    }
                    if (isUsebattery === 0) {
                        isUsebattery = 1;
                        reportGameTime(1);
                    }
                } else {
                    initBattery();
                    popError.show();
                    textError.text(res.sMsg);
                }
            },
            error: function(err) {
                initBattery();
                popError.show();
                textError.text(res.sMsg);
            }
        });
    }

    // 上报游戏时长
    function reportGameTime (step) {
        var reqdata = {
            step: step,
        };
        $.ajax({
            url: oInterface.reportstatus,
            type: 'post',
            data: reqdata,
            dataType: 'json',
        });
    }

    // 抽奖结果
    function lottery () {
        var reqdata = {};
        $.ajax({
            url: oInterface.drawprize,
            type: 'post',
            data: reqdata,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    prize_id = res.data.prize.prize.id;
                    setTimeout(function() {
                        clearInterval(anitimer);
                        $('#win_prize').text(res.sMsg);       // 奖品名称
                        $('#p_name_result').text('继续送外卖每日1000万金币放送');   // 弹框副标题
                        $('#img_src').attr('src', imgObj[prize_id]);
                        if (prize_id === 1 || prize_id === 2 || prize_id === 3 || prize_id === 4) {
                            if (againGameNum < 5) {
                                $('#again_game_free').show();
                                $('#again_game_buy').hide();
                                $('#look_real_prize').hide();
                            } else {
                                $('#again_game_buy').show();
                                $('#again_game_free').hide();
                                $('#look_real_prize').hide();
                            }
                        } else {
                            $('#look_real_prize').show();
                            $('#again_game_free').hide();
                            $('#again_game_buy').hide();
                        }
                        $('#c_pop_raffle').show();            // 关闭按钮
                    }, 3000);
                } else {
                    popError.show();
                    textError.text(res.sMsg);
                }
            },
            error: function(err) {
                // 
            }
        });
    }

    // 正在抽奖动画
    function lotteryAnimation() {
        var index = 0 ;
        $('#pop_raffle').show();
        $('#win_prize').text('恭喜完成送餐！');
        $('#p_name_result').text('每日1000万金币抽奖中…');
        $('#look_real_prize').hide();   // 按钮隐藏
        $('#again_game_free').hide();
        $('#again_game_buy').hide();
        $('#c_pop_raffle').hide();   // 关闭按钮隐藏
        anitimer = setInterval(function() {
            $('#img_src').attr('src', imgArray[index]);
        　　if (index < imgArray.length-1) {
        　　　　index++;
        　　} else {
                index = 0;
        　　}
        }, 200);
    }

    // 再来一局
    $('#again_game_free, #again_game_buy').on('touchstart', function() {
        // if (prize_id === 1 || prize_id === 2 || prize_id === 3 || prize_id === 4) {
        $('#pop_raffle').hide();
        init(false);
        if (againGameNum < 5) {
            pickUpBattery();
        } else {
            buyBattery();
        }
        isStarted = true;
        gameover = false;
        start();
        // }
    });

    $('#look_real_prize').on('touchstart', function() {
        window.location.href = 'https://game.mengbaofun.com/h5/guess?showexlist=true';
        $('#pop_raffle').hide();
    });

    // 关闭中奖弹窗
    $('#c_pop_raffle').on('touchstart', function(){
        // if (prize_id === 1 || prize_id === 2 || prize_id === 3 || prize_id === 4) {
            $('#pop_raffle').hide();
            init(true);
            if (againGameNum < 5) {
                pickUpBattery();
            }
            isStarted = true;
            gameover = false;
            start();
        // }
    });

    // 规则
    rulesBtn.on('touchstart', function(){
        $('#pop_rule').show();
    });

    // 关闭规则弹窗
    $('.close-rule').on('touchstart', function() {
        $('#pop_rule').hide();
    });

    // 关闭错误弹窗
    $('#sure_error_pop, #close_error_pop').on('touchstart', function() {
        popError.hide();
    });

    // 关闭购买确认弹窗
    btnCloseBuy.on('touchstart', function() {
        surePop.hide();
    });

    // 电池
    function drawBattery() {
        // 电池数量
        domBatteryNum.attr('class', 'i-power-num i-power-num-' + batteryNum);
        // 电池 颗
        if (batteryNum === 10) {   // 电池满
            domBatteryWrap.attr('class', 'power power-1');
        } else if (batteryNum < 10 && batteryNum >= 5) {   // 电量中
            domBatteryWrap.attr('class', 'power power-2');
        } else if (batteryNum < 5 && batteryNum > 0) {   // 电量低
            domBatteryWrap.attr('class', 'power power-3');
        } else if (batteryNum === 0) {   // 电池空
            domBatteryWrap.attr('class', 'power power-4');
        } else {
            domBatteryWrap.attr('class', 'power power-4');
        }
    }

    // 进度条
    function progressGo(plen) {
        progressTimer = setInterval(function() {
            if (chargeEnergy === 0) {
                clearInterval(progressTimer);
            }
            progressBar.css({'width': curdistance/20000*100 + '%'});
        }, 33);
    }

    // 大云
    function Bigcloudy() {
        this.count = 0;
        this.imgX = 3929;
        this.imgY = 1118;
        this.imgW = 259;
        this.imgH = 56;
        this.canX = Math.ceil(viewSize.width * 0.5 - k * 108 * 0.5);
        this.canY = Math.ceil(195 / 800 * viewSize.height);
        this.canW = Math.ceil(110 * k);
        this.canH = Math.ceil(26 * k);
    }
    Bigcloudy.prototype.draw = function() {
        if (this.canX < -this.canW) {
            this.canX = viewSize.width;
        }
        this.count++;
        if (this.count === 5) {
            this.count = 0;
            this.canX -= 0.4;
        }
        ctx.drawImage(img, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    };
    Bigcloudy.prototype.drawStatic = function() {
        ctx.drawImage(img, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    };

    // 小云
    function Middlecloudy() {
        this.count = 0;
        this.imgX = 3760;
        this.imgY = 1166;
        this.imgW = 150;
        this.imgH = 32;
        this.canX = Math.ceil(viewSize.width * 0.77 - k * 10 * 0.1);
        this.canY = Math.ceil(145 / 800 * viewSize.height);
        this.canW = Math.ceil(66 * k);
        this.canH = Math.ceil(14 * k);
    }
    Middlecloudy.prototype.draw = function() {
        if (this.canX < -this.canW) {
            this.canX = viewSize.width;
        }
        this.count++;
        if (this.count === 5) {
            this.count = 0;
            this.canX -= 0.3;
        }
        ctx.drawImage(img, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    };
    Middlecloudy.prototype.drawStatic = function() {
        ctx.drawImage(img, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    };

    // 阴影建筑
    function ShadowBuilding() {
        this.imgX = 0;
        this.imgY = 1814;
        this.imgW = 900;
        this.imgH = 284;
        this.canX = Math.ceil(viewSize.width * 0.5 - k * 380 * 0.5);
        this.canY = Math.ceil(280 / 800 * viewSize.height);
        this.canW = Math.ceil(410 * k);
        this.canH = Math.ceil(125 * k);
    }
    ShadowBuilding.prototype.draw = function() {
        if (this.imgX > 900) {
            this.imgX = 0;
        }
        ctx.drawImage(img, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
        this.imgX += (2 * setSpeed);  // 0.2
    };

    // 色彩建筑
    function ColorArchitecture() {
        this.imgX = 0;
        this.imgY = 1522;
        this.imgW = 900;
        this.imgH = 282;
        this.canX = Math.ceil(viewSize.width * 0.5 - k * 380 * 0.5);
        this.canY = Math.ceil(282 / 800 * viewSize.height);
        this.canW = Math.ceil(410 * k);
        this.canH = Math.ceil(125 * k);
    }
    ColorArchitecture.prototype.draw = function() {
        if (this.imgX > 900) {
            this.imgX = 0;
        }
        ctx.drawImage(img, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
        this.imgX += (5 * setSpeed);   // 0.3
    };

    // 椰子树
    function CoconutTree() {
        this.imgX = 0;
        this.imgY = 2108;
        this.imgW = 870;
        this.imgH = 170;
        this.canX = Math.ceil(viewSize.width * 0.5 - k * 410 * 0.5);
        this.canY = Math.ceil(346 / 800 * viewSize.height);
        this.canW = Math.ceil(410 * k);
        this.canH = Math.ceil(78 * k);
    }
    CoconutTree.prototype.draw = function() {
        if (this.imgX > 900) {
            this.imgX = 0;
        }      
        ctx.drawImage(img, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
        this.imgX += (10 * setSpeed);  // 0.4
    };

    // 斑马线
    function ZebraCrossing() {
        this.imgX = 0;
        this.imgY = 1344;
        this.imgW = 900;
        this.imgH = 168;
        this.canX = Math.ceil(viewSize.width * 0.5 - k * 460 * 0.5);
        this.canY = Math.ceil(458 / 800 * viewSize.height);
        this.canW = Math.ceil(480 * k);
        this.canH = Math.ceil(72 * k);
    }
    ZebraCrossing.prototype.draw = function() {
        if (this.imgX > 900) {
            this.imgX = 0;
        }
        ctx.drawImage(img, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
        this.imgX += (20 * setSpeed);
    };

    // 进度条 黄色
    function ProgressYellow() {
        this.imgX = 3149;
        this.imgY = 1833;
        this.imgW = 346;
        this.imgH = 89;
        this.canX = Math.ceil(viewSize.width * 0.5 - k * 160 * 0.5);
        this.canY = Math.ceil(53 / 800 * viewSize.height);
        this.canW = 0;
        this.canH = Math.ceil(38 * k);
        this.scale = this.canW / this.imgW;
    }
    ProgressYellow.prototype.draw = function() {
        if (perfectStatus === 1) {
            this.imgW = 346 * curdistance / 20000;
            this.canW = Math.ceil(154.5 * k) * curdistance / 20000;
        }
        ctx.drawImage(img, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    };

    // 进度条 饿了么标志
    function ProgressE() {
        this.imgX = 3562;
        this.imgY = 1648;
        this.imgW = 66;
        this.imgH = 76;
        this.canX = Math.ceil(viewSize.width * 0.5 - k * 185 * 0.5);
        this.canY = Math.ceil(32.5 / 800 * viewSize.height);
        this.canW = Math.ceil(30 * k);
        this.canH = Math.ceil(34 * k);
    }
    ProgressE.prototype.draw = function() {
        //起始位置 Math.ceil(viewSize.width * 0.5 - k * 200 * 0.5) - 14
        //终点位置 Math.ceil(viewSize.width * 0.5 - k * 200 * 0.5) - 14 + 202
        // this.canX = Math.ceil(viewSize.width * 0.5 - k * 200 * 0.5) - 14 * k + curdistance/20000 * 200 * k;
        if (perfectStatus === 1) {
            this.canX = Math.ceil(viewSize.width * 0.5 - k * 160 * 0.5) - 14 * k + curdistance / 20000 * 155 * k;
        }
        ctx.drawImage(img, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
        // this.canX -= 10;
    };

    // 指针 仪表盘
    function Pointer() {
        this.curstep = 0;
        this.count = 0;
        this.speed = 0.03;
        this.angle = 0;
        this.imgX = 3638;
        this.imgY = 1596;
        this.imgW = 41;
        this.imgH = 128;
        this.canW = Math.ceil(19.52 * k);
        this.canH = Math.ceil(61 * k);
        this.canX = -this.canW / 2;
        this.canY = -this.canH + this.canW / 2;
    }
    Pointer.prototype.draw = function() {
        if (touchstatus === 1) {
            var rotateAngle;
            if (currAngle >= 180) {
                frequency++;
                step = leftStep;
            }
            if (currAngle <= 0) {
                step = rightStep;
            }
            if (frequency > 2 && currAngle === randratio) {
                rotateAngle = ((randratio - currAngle) * Math.PI) / 180;
                accelerateBtn.trigger('touchend');
                frequency = 0;
                touchstatus = 0;
                currAngle = randratio;
                if ((chargeEnergy + curdistance) >= 20000) {
                    return;   
                }
                setTimeout(function() {
                    status = 0;
                    ctx1.rotate((-currAngle) * Math.PI / 180); 
                    currAngle = 0;
                    step = leftStep;
                },1000);
            } else {
                currAngle += step;
                rotateAngle = (step * Math.PI) / 180;
            }
            ctx1.rotate(rotateAngle); 
        }
        ctx1.clearRect(-viewSize.width/2, -viewSize.height/2, viewSize.width, viewSize.height);  // 清除
        ctx1.drawImage(img, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    };
    Pointer.prototype.drawStatic = function () {
        ctx1.clearRect(-viewSize.width/2, -viewSize.height/2, viewSize.width, viewSize.height);  // 清除
        ctx1.drawImage(img, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    };

    // 摩托车 匀速
    function Motorcycle() {
        this.imgX = [910, 1428, 1946, 2464, 2982, 3500, 4018, 4536];
        this.imgY = 330;
        this.imgW = 508;
        this.imgH = 320;
        this.index = 0;
        this.count = 0;
        this.step = 1;
        this.canX = Math.ceil(viewSize.width * 0.5 - k * 300 * 0.5);
        this.canY = Math.ceil(336 / 800 * viewSize.height);
        this.canW = Math.ceil(230 * k);
        this.canH = Math.ceil(144 * k);
    }
    Motorcycle.prototype.draw = motorDriving;

    // 摩托车 加速
    function MotorSpeedUp() {
        this.imgX = [910, 1428, 1946, 2464, 2982, 3500, 4018, 4536];
        this.imgY = 0;
        this.imgW = 508;
        this.imgH = 320;
        this.index = 0;
        this.count = 0;
        this.step = 1;
        this.canX = Math.ceil(viewSize.width * 0.5 - k * 300 * 0.5);
        this.canY = Math.ceil(336 / 800 * viewSize.height);
        this.canW = Math.ceil(230 * k);
        this.canH = Math.ceil(144 * k);
    }
    MotorSpeedUp.prototype.draw = motorDriving;

    function motorDriving () {
        var index = this.index;
        this.count++;
        if (this.count == 6) {
            this.index += this.step;
            this.count = 0;
        }
        if ((this.index == 8 && this.step == 1) || (this.index == 0 && this.step == -1)) {
            this.index = 0;
        }
        ctx.drawImage(img, this.imgX[index], this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    }

    // perfect X ?
    function Perfect() {
        // perfect
        this.imgX = [910, 1385, 1860, 2335, 2810, 3285];
        this.imgY = 1118;
        this.imgW = 465;
        this.imgH = 163;
        this.index = 0;
        this.count = 0;
        this.time = 0;
        this.step = 1;
        this.canX = Math.ceil(viewSize.width * 0.5);
        this.canY = Math.ceil(186 / 800 * viewSize.height);
        this.canW = Math.ceil(214 * k);
        this.canH = Math.ceil(75 * k);
        // 乘号
        this.xImgX = 1414;
        this.xImgY = 1291;
        this.xImgH = 44;
        this.xImgW = 32;
        this.xCanX = this.canX + this.canW;
        this.xCanY = this.canY + 7 * k;
        this.xCanH = 18 * 1.375;
        this.xCanW = 18;
        // num
        this.nImgX = 952;
        this.nImgY = 1291;
        this.nImgW = 32;
        this.nImgH = 44;
        this.nCanX = this.xCanX + 22;
        this.nCanY = this.xCanY;
        this.nCanW = 18;
        this.nCanH = 18 * 1.375;
        this.scale = 0.5 * scale;
    }
    Perfect.prototype.draw = function() {
        // touchstatus = 0;   // 播放动画时 按钮禁止
        var index = this.index;
        this.count++;
        if (this.count == 6) {
            this.index += this.step;
            this.count = 0;
        }
        if ((this.index == 6 && this.step == 1) || (this.index == 0 && this.step == -1)) {
            this.index = 0;
        }
        if (this.scale < scale) {
            this.scale += 0.05;
        }
        //如果连击
        if (this.time > 1) {
            var nImgX = this.nImgX + (this.time + 1) * 42;
            var xCanX = this.canX * scale - this.canW * this.scale / 2 + this.canW * this.scale - 30;
            var nCanX = xCanX + 35;
            // x
            ctx.drawImage(img, this.xImgX, this.xImgY, this.xImgW, this.xImgH, xCanX, this.xCanY * scale, this.xCanW * scale, this.xCanH * scale);
            // pefect Num
            ctx.drawImage(img, nImgX, this.nImgY, this.nImgW, this.nImgH, nCanX, this.nCanY * scale, this.nCanW * scale, this.nCanH * scale);
        }
        ctx.drawImage(img, this.imgX[index], this.imgY, this.imgW, this.imgH, this.canX * scale - this.canW * this.scale / 2, this.canY * scale - this.canH * this.scale / 2 , this.canW * this.scale, this.canH * this.scale);
    };

    // + m 加米数
    function AddM(){
        this.aImgX = 910;  // add
        this.aImgY = 1291;
        this.aImgW = 32;
        this.aImgH = 44;
        this.aCanX = Math.ceil(viewSize.width * 0.5 - k * 88 * 0.5);
        this.aCanY = Math.ceil(270 / 800 * viewSize.height);
        this.aCanW = 18;
        this.aCanH = Math.ceil(18 * 1.375);
        // number
        this.nImgX = 994;
        this.nImgY = 1291;
        this.nImgW = 32;
        this.nImgH = 44;
        this.nCanX = this.aCanX + 20;
        this.nCanY = this.aCanY - 2;
        this.nCanW = 18;
        this.nCanH = Math.ceil(18 * 1.375);
        // m
        this.mImgX = 952;
        this.mImgY = 1291;
        this.mImgW = 32;
        this.mImgH = 44;
        this.mCanX = this.nCanX + 4 * this.nCanW + 5;
        this.mCanY = this.nCanY + 2;
        this.mCanW = 18;
        this.mCanH = Math.ceil(18 * 1.375);
        this.scale = 0.5 * scale;
    }
    AddM.prototype.draw = function(num) {
        var numMap = ('' + num).split('');
        for (var i = 0, len = numMap.length; i < len; i++) {
            var _num = parseInt(numMap[i]);
            var nImgX = this.nImgX + _num * 42;
            var nCanX = this.nCanX + i * (this.nCanW) ;
            ctx.drawImage(img, nImgX, this.nImgY, this.nImgW, this.nImgH, nCanX * scale, this.nCanY * scale, this.nCanW * scale, this.nCanH * scale);
        }
        if (len <= 3) {
            this.mCanX = this.nCanX  + 4 * this.nCanW - 10;
        } else {
            this.mCanX = this.nCanX  + 4 * this.nCanW + 5;
        }
        ctx.drawImage(img, this.mImgX, this.mImgY, this.mImgW, this.mImgH, this.mCanX * scale, this.mCanY * scale, this.mCanW * scale, this.mCanH * scale);
        ctx.drawImage(img, this.aImgX, this.aImgY, this.aImgW, this.aImgH, this.aCanX * scale, this.aCanY * scale, this.aCanW * scale, this.aCanH * scale);
    };

    // 按钮 加速动画
    function AniButton() {
        this.imgX = [1466, 1744, 2022, 2300, 2578, 2857, 3135, 3413, 3691];
        this.imgY = 1028;
        this.imgW = 268;
        this.imgH = 80;
        this.index = 0;
        this.count = 0;
        this.step = 1;
        this.canX = Math.ceil(viewSize.width * 0.5 - k * 123 * 0.5);
        this.canY = Math.ceil(733 / 800 * viewSize.height);
        this.canW = Math.ceil(120 * k);
        this.canH = Math.ceil(36 * k);
    }
    AniButton.prototype.draw = function() {
        touchstatus = 0;   // 播放动画时 按钮禁止
        var index = this.index;
        this.count++;
        if (this.count == 6) {
            this.index += this.step;
            this.count = 0;
        }
        if ((this.index == 9 && this.step == 1) || (this.index == 0 && this.step == -1)) {
            this.index = 0;
        }
        ctx.drawImage(img, this.imgX[index], this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    };
    AniButton.prototype.drawStatic = function() {
        ctx.drawImage(img, this.imgX[0], this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    }

    // 仪表盘动画
    function AniWheel() {
        this.imgX = [2477, 2859, 3241];
        this.imgY = 1344;
        this.imgW = 372;
        this.imgH = 284;
        this.index = 0;
        this.count = 0;
        this.step = 1;
        this.canX = Math.ceil(viewSize.width * 0.5 - k * 83);
        this.canY = Math.ceil(565 / 800 * viewSize.height);
        this.canW = Math.ceil(166 * k);
        this.canH = Math.ceil(130 * k);
    }
    AniWheel.prototype.draw = function() {
        var index = this.index;
        this.count++;
        if (this.count == 6) {
            if (this.index === 2) {
                this.index = -1;
            }
            this.index += this.step;
            this.count = 0;
        }
        ctx.drawImage(img, this.imgX[index], this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    };

    // 手 动画
    function AniHand() {
        this.imgX = [1682, 2454, 3226, 3998];
        this.imgY = 660;
        this.imgW = 762;
        this.imgH = 358;
        this.index = 0;
        this.count = 0;
        this.step = 1;
        this.canX = 0;
        this.canY = Math.ceil(586 / 800 * viewSize.height);
        this.canW = viewSize.width;
        this.canH = Math.ceil(164 * k);
    }
    AniHand.prototype.draw = function() {
        var index = this.index;
        this.count++;
        if (this.count == 6) {
            this.index += this.step;
            this.count = 0;
        }
        if ((this.index == 4 && this.step == 1) || (this.index == 0 && this.step == -1)) {
            this.index = 0;
        }
        ctx.drawImage(img, this.imgX[index], this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    };

    function get_ios_version() {
        var ua = navigator.userAgent.toLowerCase();
        var version = null;
        if (ua.indexOf("like mac os x") > 0) {
            var reg = /os [\d._]+/gi;
            var v_info = ua.match(reg);
            version = (v_info + "").replace(/[^0-9|_.]/ig, "").replace(/_/ig, "."); //得到版本号9.3.2或者9.0
            version = parseInt(version.split('.')[0]); // 得到版本号第一位
        }
        return version;
    }

    function get_android_version() {
        var ua = navigator.userAgent.toLowerCase();
        var version = null;
        if (ua.indexOf("android") > 0) {
            var reg = /android [\d._]+/gi;
            var v_info = ua.match(reg);
            version = (v_info + "").replace(/[^0-9|_.]/ig, "").replace(/_/ig, "."); //得到版本号4.2.2
            version = parseInt(version.split('.')[0]);// 得到版本号第一位
        }
        return version;
    }

    function getCookie(c_name) {
        if (document.cookie.length > 0) {
            c_start=document.cookie.indexOf(c_name + '=');
            if (c_start != -1) { 
                c_start = c_start + c_name.length + 1;
                c_end = document.cookie.indexOf(';' ,c_start);
                if (c_end == -1) {
                    c_end=document.cookie.length;
                } 
                return unescape(document.cookie.substring(c_start ,c_end));
            }
        }
        return '';
    }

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

    function propagation(e) {
        var _e = e || window.event;
        if (_e.stopPropagation) {
            _e.stopPropagation();
        } else {
            _e.cancelBubble = false;
        }
    }
    function preDefault(e) {
        var _e = e || window.event;
        if (_e.preventDefault) {
            _e.preventDefault();
        } else {
            _e.returnValue = false;
        }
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

    function urlArgs() {
        var args = {};
        var i = 0;
        var query = location.search.substring(1);
        var pairs = query.split('&');
        var plen = pairs.length;
        for (; i < plen; i++) {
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
        }, function(result) {
            if (result.authcode) {
                $.ajax({
                    url: '/guess/getauthmerge',
                    type: 'get',
                    data: {
                        'auth_code': result.authcode,
                    },
                    dataType: 'json',
                    success: function(res) {
                        if (res.iRet == 0) {
                            obj.fun(obj.obj);
                        } else {
                            errorPops('温馨提示', '授权失败，请重试');
                        }
                    },
                    error: function(err) {
                    }
                });
            }
        });
    }

    if (oParam.callbacktype) {
        switch (parseInt(oParam.callbacktype)) {
            //积分兑换电池
            case 2:
                buyBattery();
                break;
        }
    }

    document.body.ontouchmove = function(e){
        e.preventDefault();
    };

    window.ontouchstart = function(e) { 
        e.preventDefault(); 
    };

    window.addEventListener('contextmenu', function(e){
        e.preventDefault();
    });

    accelerateBtn.on('contextmenu', function(e){
        e.preventDefault();
    });

    purchasedBtn.on('contextmenu', function(e){
        e.preventDefault();
    });

    setTimeout(function(){
        viewSize = getviewSize();
        k = viewSize.height / 600;
        canvas.width = viewSize.width * scale;
        canvas.height = viewSize.height * scale;
        canvas.style.width = viewSize.width + 'px';
        canvas.style.height = viewSize.height + 'px';
        isResize = true;
    },300);

    (function() {
        var loadingwidth = 0,
        loadingwidthTimer = setInterval(function() {
            loadingwidth += 1;
            if (loadingwidth >= 99) {
                clearInterval(loadingwidthTimer);
            }
            $("#span_loadingline").css({'width': loadingwidth + '%'});
            $("#span_loading").text(loadingwidth + '%');
        }, 10);
    })();

// })(window, document, Math);
