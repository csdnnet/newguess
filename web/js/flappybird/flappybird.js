(function(window, document, Math) {
    var lastTime = 0;
    var prefixes = 'webkit moz ms o'.split(' '); // 各浏览器前缀
    var requestAnimationFrame = window.requestAnimationFrame;
    var cancelAnimationFrame = window.cancelAnimationFrame;
    var prefix;
    // 通过遍历各浏览器前缀，来得到requestAnimationFrame和cancelAnimationFrame在当前浏览器的实现形式
    for (var i = 0; i < prefixes.length; i++) {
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
        };
        if (pageWidth >= pageHeight) {
            pageWidth = pageHeight * 360 / 640;
        }
        pageWidth = pageWidth > 414 ? 414 : pageWidth;
        pageHeight = pageHeight > 812 ? 812 : pageHeight;
//        alert(pageWidth)
//        alert(pageHeight)
//        pageHeight = pageHeight > 736 ? 736 : pageHeight;
        return {
            width: pageWidth,
            height: pageHeight
        };
    }

    var canvas = document.getElementById('canvas'),
        ctx = canvas.getContext('2d'),
        img1 = new Image(),
        k = viewSize.height / 600,
        scale = 2,
        oparam,
        birdup,
        birddown,
        ratio,
        level = {
            0: [3 , 3],
            20: [3 , 4],
            40: [3 , 5],
            60: [4 , 5],
            80: [4 , 6],
            100: [5 , 6],
        },
        canClick,
        gameover,
        canCount,
        isStarted,
        timer,
        isResize = false,
        isImgOnload = false,
        bird,
        score,
        birdcover,
        Pies,
        bosk,
        house,
        windmill,
        bigcloudy,
        middlecloudy,
        smallcloudy,
        mountain,
        orangeFence,
        grass,
        redFence,
        collectFodders,
        lookRankBtn = document.getElementById('rankList'),
        gameResult = document.getElementById('resultGame'),
        quitGame = document.getElementById('quitGame'),
        restartGame = document.getElementById('restartGame');
    var c_lawn, c_wicker1, c_wicker2, c_name, c_start, c_mountain, c_bushes, c_fenceY, c_house, c_flower1, c_flower2, c_flower3, c_grass, c_fenceR, c_rank, c_tools;
    var startBtn = document.getElementById('start');
    startBtn.style.width = 134 * k + 'px';
    startBtn.style.height = 39 * k + 'px';
    startBtn.style.left = Math.ceil(viewSize.width * 0.5 - k * 133 * 0.5) + 'px';
    startBtn.style.top = Math.ceil(335 / 800 * viewSize.height) + 'px';
    // 导入图像
    img1.onload = function() {
        isImgOnload = true;
    };
    img1.src = "/img/flappybird/flappychicken.png?v=2";
    // 设置画布宽高
    canvas.width = viewSize.width * 2;
    canvas.height = viewSize.height * 2;
    canvas.style.width = viewSize.width + 'px';
    canvas.style.height = viewSize.height + 'px';
    oparam = urlArgs();
    birdup = oparam.birdup || 1;
    birddown = oparam.birddown || 45;
    init();
    function init() {
        canClick = true;
        gameover = false;
        canCount = true;
        isStarted = false;
        startBtn.style.display = '';
        lookRankBtn.style.display = 'none';
        gameResult.style.display = 'none';
        // restartBtn.style.display = 'none';
        bird = new Bird();
        score = new Score();
        birdcover = new Birdcover();
        bosk = new Bosk();
        house = new House();
        windmill = new Windmill();
        bigcloudy = new Bigcloudy();
        middlecloudy = new Middlecloudy();
        smallcloudy = new Smallcloudy();
        mountain = new Mountain();
        orangeFence = new OrangeFence();
        grass = new Grass();
        redFence = new RedFence();
        collectFodders = new CollectFodders();
        Pies = [];
        //ratio = getPixelRatio(ctx);
        // 注意，这里的 width 和 height 变成了 width * ratio 和 height * ratio
        // ctx.drawImage(document.querySelector('img'), 0, 0, 300 * ratio, 90 * ratio);
        createPie();
    }

    function getPixelRatio(ctx) {
        var backingStore = ctx.backingStorePixelRatio ||
                ctx.webkitBackingStorePixelRatio ||
                ctx.mozBackingStorePixelRatio ||
                ctx.msBackingStorePixelRatio ||
                ctx.oBackingStorePixelRatio ||
                ctx.backingStorePixelRatio || 1;

        return (window.devicePixelRatio || 1) / backingStore;
    }

    function destroy() {
        bird = null;
        score = null;
        for (var i = 0, len = Pies.length; i < len; i++) {
            Pies[i] = null;
        }
        Pies = [];
        birdcover = null;
        bosk = null;
        windmill = null;
        bigcloudy = null;
        middlecloudy = null;
        smallcloudy = null;
        mountain = null;
        orangeFence = null;
        house = null;
        grass = null;
        redFence = null;
        collectFodders = null;
        // honeybee = null;
    }
    
    initC();
    var initTimer = setInterval(function() {
        if (isImgOnload && isResize) {
            initC();
            init();
            start(); 
            clearInterval(initTimer);
        }
    }, 300);

    // 开始游戏
    function start() {
        check();
        if (gameover) {
            // restartBtn.style.width = 134 * k + 'px';
            // restartBtn.style.height = 39 * k + 'px';
            // restartBtn.style.left = Math.ceil(viewSize.width * 0.5 - k * 133 * 0.5) + 'px';
            // restartBtn.style.top = Math.ceil(335 / 800 * viewSize.height) + 'px';
            startBtn.style.display = 'block';
            cancelAnimationFrame(timer);
            destroy();
            gameResult.style.display = 'block';
            // setTimeout(function() {
            //     gameResult.style.display = 'block';
            // }, 5000);
        } else {
            ctx.clearRect(0, 0, viewSize.width, viewSize.height);  // 清除
            ctx.drawImage(img1, 1, 0, 900, 600, 0 * scale, 0 * scale, Math.ceil(k * 800) * scale, viewSize.height * scale);  // 画背景
            bigcloudy.draw();    // 画云
            middlecloudy.draw();
            smallcloudy.draw();
            ctx.drawImage(img1, 906, 178, 900, 295, c_lawn.x, c_lawn.y, c_lawn.w, c_lawn.h); // 画草地
            if (isStarted) {
                // 第一组水管出左边屏幕，移除水管
                if (Pies[0].canX <= -Pies[0].canW && Pies.length == 8) {
                    Pies[0] = null;
                    Pies[1] = null;
                    Pies[2] = null;
                    Pies[3] = null;
                    Pies.shift();
                    Pies.shift();
                    Pies.shift();
                    Pies.shift();
                    canCount = true;
                }
                mountain.draw();     // 画山
                // ctx.drawImage(img1, 906, 178, 900, 295, c_lawn.x, c_lawn.y, c_lawn.w, c_lawn.h); // 画草地
                bosk.draw();         // 画灌丛
                orangeFence.draw();  // 画橙色栅栏
                house.draw();        // 画欧式小房子
                windmill.anidraw();  // 画风车
                //创建水管
                if (Pies[0].canX <= 0.5 * (viewSize.width - Pies[0].canW) && Pies.length == 4) {
                    createPie();
                }
                // 画水管
                for (var i = 0, len = Pies.length; i < len; i++) {
                    Pies[i].draw();
                }
                collectFodders.draw();    // 搜集饲料
                grass.draw();        // 画草
                redFence.draw();     // 画红色栅栏
                bird.draw(); // 画胖鸡
                score.draw();
            } else { // 准备开始界面
                ctx.drawImage(img1, 2975, 641, 76, 313, c_wicker1.x, c_wicker1.y, c_wicker1.w, c_wicker1.h); // 柳条
                ctx.drawImage(img1, 2975, 723, 76, 231, c_wicker2.x, c_wicker2.y, c_wicker2.w, c_wicker2.h);
                ctx.drawImage(img1, 2539, 512, 402, 220, c_name.x, c_name.y, c_name.w, c_name.h); // 小飞鸡大字
                birdcover.fly();     // 胖飞鸡
                startBtn.style.display = 'block'; // 开始游戏
                ctx.drawImage(img1, 1630, 984, 308, 103, c_start.x, c_start.y, c_start.w, c_start.h);  // 画开始游戏
                ctx.drawImage(img1, 904, 4, 1780, 136, c_mountain.x, c_mountain.y, c_mountain.w, c_mountain.h); // 山
                // ctx.drawImage(img1, 906, 178, 900, 295, c_lawn.x, c_lawn.y, c_lawn.w, c_lawn.h); // 画草地
                ctx.drawImage(img1, 907, 520, 1582, 213, c_bushes.x, c_bushes.y, c_bushes.w, c_bushes.h); // 灌木丛
                ctx.drawImage(img1, 934, 1283, 1675, 83, c_fenceY.x, c_fenceY.y, c_fenceY.w, c_fenceY.h); // 橙色栅栏
                ctx.drawImage(img1, 927, 812, 536, 174, c_house.x, c_house.y, c_house.w, c_house.h); // 房子
                windmill.draw(); // 画风车
                ctx.drawImage(img1, 3098, 22, 108, 250, c_flower1.x, c_flower1.y, c_flower1.w, c_flower1.h); // 向日葵
                ctx.drawImage(img1, 3098, 22, 108, 175, c_flower2.x, c_flower2.y, c_flower2.w, c_flower2.h);
                ctx.drawImage(img1, 3098, 22, 108, 175, c_flower3.x, c_flower3.y, c_flower3.w, c_flower3.h);
                ctx.drawImage(img1, 1830, 274, 450, 126, c_grass.x, c_grass.y, c_grass.w, c_grass.h); // 草
                ctx.drawImage(img1, 1542, 758, 906, 206, c_fenceR.x, c_fenceR.y, c_fenceR.w, c_fenceR.h); // 红土色栅栏
            }
            ctx.drawImage(img1, 1960, 988, 118, 118, c_rank.x, c_rank.y, c_rank.w, c_rank.h); // 好友排行
            ctx.drawImage(img1, 2116.5, 988, 98, 118, c_tools.x, c_tools.y, c_tools.w, c_tools.h); // 道具
            //设置定时器
            timer = requestAnimationFrame(start);
        }
    }

    // 检查是否碰撞、得分
    function check() {
        function isOverLay(rect1, rect2) {
            var flag = false;
            if (rect1.top > rect2.bottom || rect1.bottom < rect2.top || rect1.right < rect2.left || rect1.left > rect2.right)
                flag = true;
            return !flag;
        };
        // 草地碰撞
        if (bird.canY[0] + bird.canH[0] >= Math.ceil(622 / 800 * viewSize.height)) {
            gameover = true;
            return;
        }
        // 柳条向日葵碰撞
        var birdRect = {
            top: bird.canY[0],
            bottom: bird.canY[0] + bird.canH[0],
            left: bird.canX[0],
            right: bird.canX[0] + bird.canW[0]
        };
        for (var i = 0, len = Pies.length; i < len; i++) {
            var t = Pies[i];
            var pieRect = {
                top: t.canY + 15,
                bottom: t.canY + t.canH - 15,
                left: t.canX + 15,
                right: t.canX + t.canW - 15,
            };
            // 如果是饲料则吃饲料否则碰撞
            if (t.type === 4) {
                if (isOverLay(birdRect, pieRect)) {
                    Pies[i] = new emptyPies();
                    //加一个饲料
                    collectFodders.fodNumber++;
                    return;
                }
            } else {
                if (isOverLay(birdRect, pieRect)) {
                    gameover = true;
                    return;
                }
            }
        }
        // 是否得分
        if (Math.floor(bird.canX[0]) > Math.floor(Pies[0].canX + Pies[0].canW) && canCount) {
            canCount = false;
            score.score++;
            // score.score += 20;
        }
    }

    // 点击控制鸟儿
    document.ontouchstart = function(e) {
        if (gameover) {
            return;
        }

        if (isStarted) {
            if (canClick) {
                for (var i = 0; i < 5; i++) {
                    bird.y[i] = bird.canY[i];
                }
                bird.t = 0;
            } else {
                return;
            }
        }
        //  else {
        //     isStarted = true;
        // }
    };

    //开始游戏
    startBtn.ontouchstart = function(e) {
        isStarted = true;
        startBtn.style.display = 'none';
        propagation(e);
    };

    // 再来一局
    restartGame.ontouchstart = function(e) {
        init();
        timer = requestAnimationFrame(start);
        propagation(e);
    };

    // 分数类
    function Score() {
        this.imgX = 1079;
        this.imgY = 1150;
        this.imgW = 72;
        this.imgH = 100;
        this.canW = Math.ceil(42 * k);
        this.canH = Math.ceil(55 * k);
        this.canY = Math.ceil(115 / 800 * viewSize.height);
        this.canX = Math.ceil(viewSize.width / 2 - this.canW / 2);
        this.score = 0;
        // this.imgX = 900;
        // this.imgY = 400;
        // this.imgW = 36;
        // this.imgH = 54;
        // this.canW = Math.ceil(36 * k);
        // this.canH = Math.ceil(54 * k);
        // this.canY = Math.ceil(50 / 800 * viewSize.height);
        // this.canX = Math.ceil(viewSize.width / 2 - this.canW / 2);
        // this.score = 0;
    };
    Score.prototype.draw = function() {
        var aScore = ('' + this.score).split('');
        var len = aScore.length;
        this.canX = 0.5 * (viewSize.width - (this.canW + 10) * len + 15);    // 基数变大 分数间距越小
        for (var i = 0; i < len; i++) {
            var num = parseInt(aScore[i]);
            var imgX = this.imgX + num * 71.3;
            var canX = this.canX + i * (this.canW + 2);
            ctx.drawImage(img1, imgX, this.imgY, this.imgW, this.imgH, canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
        }
    };

    // 小鸟类
    function Bird() {
        this.imgX = [908, 1055, 1202, 1349, 1496];
        this.imgY = [992, 992, 992, 992, 992];
        this.downImgX = 2663;
        this.downImgY = 1279;
        this.imgW = [120, 120, 120, 120, 120];
        this.imgH = [124, 124, 124, 124, 124];
        this.index = 0;
        this.count = 0;
        this.step = 1;
        var canX = Math.ceil(225 - (60 * 450 / viewSize.width) / 450 * viewSize.width);
        this.canX = [canX, canX, canX, canX, canX];
        var canY = Math.ceil(205 / 800 * viewSize.height);
        this.canY = [canY, canY, canY, canY, canY];
        var canW = Math.ceil(50 * k);
        this.canW = [canW, canW, canW, canW, canW];
        var canH = Math.ceil(50 * k);
        this.canH = [canH, canH, canH, canH, canH];
        this.t = 45;
        this.y = [canY, canY, canY, canY, canY];
    };
    Bird.prototype.draw = function() {
        var index = this.index;
        //翅膀拍动
        this.count++;
        if (this.count == 6) {
            this.index += this.step;
            this.count = 0;
        }
        if ((this.index == 4 && this.step == 1) || (this.index == 0 && this.step == -1)) {
            this.index = 0;
        }
        //计算垂直位移，使用公式 y = a * t * (t - c)
        var c = birddown;
        var minY = -85 * viewSize.height / 800;
        var a = -minY * birdup / (c * c); // 小鸟掉速度
        // var c = 45;
        // var minY = -85 * viewSize.height / 800;
        // var a = -minY * 1 / (c * c); // 小鸟掉速度
        var dy = a * this.t * (this.t - c); //点击。dy 负值 小, 下降dy 正值 大
        if (this.y[0] + dy < 0) {
            canClick = false;
        } else {
            canClick = true;
        }
        for (var i = 0; i < 5; i++) {
            this.canY[i] = this.y[i] + Math.ceil(dy);
        }
        this.t++;
        // dy小于等于零 上升，大于零 下降
        if (dy <= 0) {
            ctx.drawImage(img1, this.imgX[index], this.imgY[index], this.imgW[index], this.imgH[index], this.canX[index] * scale, this.canY[index] * scale, this.canW[index] * scale, this.canH[index] * scale);
        } else {
            ctx.drawImage(img1, this.downImgX, this.downImgY, this.imgW[index], this.imgH[index], this.canX[index] * scale, this.canY[index] * scale, this.canW[index] * scale, this.canH[index] * scale);
        }
    };

    // 准备开始页 鸟儿
    function Birdcover() {
        this.imgX = [908, 1055, 1202, 1349, 1496];
        this.imgY = 992;
        this.imgW = 120;
        this.imgH = 124;
        this.index = 0;
        this.count = 0;
        this.step = 1;
        var canX = Math.ceil(viewSize.width * 0.5 - k * 65 * 0.5);
        this.canX = canX;
        var canY = Math.ceil(206 / 800 * viewSize.height);
        this.canY = canY;
        var canW = Math.ceil(57 * k);
        this.canW = canW;
        var canH = Math.ceil(57 * k);
        this.canH = canH;
    };
    Birdcover.prototype.fly = function() {
        var index = this.index;
        this.count++;
        if (this.count == 6) {
            this.index += this.step;
            this.count = 0;
        }
        if ((this.index == 4 && this.step == 1) || (this.index == 0 && this.step == -1)) {
            this.index = 0;
        }
        ctx.drawImage(img1, this.imgX[index], this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale)
    };

    // 空水管
    function emptyPies() {
        this.canW = 0;
        this.canH = 0;
        this.canX = 0;
        this.canY = 0;
        this.draw = function() {
        };
    };

    // 蜜蜂
    function Honeybee(top, downlevel) {
        this.imgX = [928, 999];
        this.imgY = [1153, 1153];
        this.imgW = [66, 66];
        this.imgH = [64, 60];
        this.index = 0;
        this.count = 0;
        if( Math.random() > 0.5){
            this.step = 2;
        } else {
            this.step = -2;
        }
        
        this.top = top;
        this.downlevel = downlevel;
        this.canW = Math.ceil(30 * k);
        this.canH = Math.ceil(30 * k);
        this.canX = viewSize.width;
        this.canY = top + 120;
        this.draw = drawHoneybee;
    };
    function drawHoneybee() {
        var speed = 2 * k;  // 水管速度
        this.canX -= speed;

        if ((this.canY <= this.top)) {
            this.step = Math.abs(this.step);
        }
        if((this.canY >= ((viewSize.height - 100 - Math.ceil(Math.ceil(60 / 450 * viewSize.width) * 1063 / 100) + 75.25 * (Math.ceil(Math.ceil(60 / 450 * viewSize.width) * 1063 / 100) / 1063) * (12 - this.downlevel)) - this.canH - 20))){
            this.step = -Math.abs(this.step);
        }
        var index = this.index;
        this.count++;
        if (this.count == 6) {
            if (this.index === 0) {
                this.index = 1;
            } else {
                this.index = 0;
            }
            this.canY += this.step;
            this.count = 0;
        }
        ctx.drawImage(img1, this.imgX[index], this.imgY[index], this.imgW[index], this.imgH[index], this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    };

    // 上边柳条类
    function UpPie(top) {
        this.imgH = 870;  // 776
        this.imgW = 76;
        this.imgX = 2975;
        this.imgY = 100; // 94
        this.canW = Math.ceil(50 / 450 * viewSize.width);
        this.canH = this.canW *  873 / 80;   // * 776 / 75
        this.canY = top - this.canH;
        this.canX = viewSize.width;
        this.ratio = this.imgH / this.canH
        this.draw = drawPieUp;
    };

    function getLevel(){
        var random = Math.random();
        var arr;
        var _level = [0, 0];
        var _level1, _level2;
        if( random < 0.2 ){
            arr = [0, 0];
        } else if (random < 0.4){
            arr = [1, -1];
        } else if (random < 0.6){
            arr = [-1, 1];
        } else if (random < 0.8){
            arr = [2, -2];
        } else {
            arr = [-2, 2];
        }

        if( score.score < 20){
            _level1 = level[0][0];
            _level2 = level[0][1];
        } else if (score.score < 40){
            _level1 = level[20][0];
            _level2 = level[20][1];
        } else if (score.score < 60){
            _level1 = level[40][0];
            _level2 = level[40][1];
        } else if (score.score < 80){
            _level1 = level[60][0];
            _level2 = level[60][1];
        } else if (score.score < 100){
            _level1 = level[80][0];
            _level2 = level[80][1];
        } else {
            _level1 = level[100][0];
            _level2 = level[100][1];
        }

        _level[0] = _level1 + arr[0];
        _level[1] = _level2 + arr[1];
        console.log(_level);
        return _level;
    }

    // 下边向日葵类 160 1063    75.25 12节
    function DownPie(top) {
        this.imgH = 1063;   // 1063
        this.imgW = 108;
        this.imgX = 3098;
        this.imgY = 22;
        this.canX = viewSize.width;
        this.canW = Math.ceil(63 / 450 * viewSize.width);
        this.canH = Math.ceil(this.canW * 1040 / 100);
        this.canY = viewSize.height - 100 - this.canH + 75.25 * (this.canH / this.imgH) * (12 - top) ; //距离
        // this.canY = top + Math.ceil(300 / 800 * viewSize.height); //距离
        this.draw = drawPieDown;
    }

    function drawPieUp() {
        var speed = 2 * k;  // 水管速度
        this.canX -= speed;
        ctx.drawImage(img1, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    }

    function drawPieDown() {
        var speed = 2 * k;  // 水管速度
        var radio = this.canH / this.imgH;
        var bottom;
        // viewSize.height - cany - canh > 300
        // ? = viewSize.height - cany - canh - 300
        // viewSize.height - cany - canh < 300
        // ? = -(viewSize.height - cany - canh - 300)
        var bottom = Math.abs(viewSize.height - this.canY - this.canH - 98);
        var _ch = (this.canH - bottom);
        var _ih = (this.imgH - bottom / radio);
        this.canX -= speed;
        ctx.drawImage(img1, this.imgX, this.imgY, this.imgW, _ih, this.canX * scale, this.canY * scale, this.canW * scale, _ch * scale);
    }

    // 创建柳条和向日葵和蜜蜂
    function createPie() {
        var level = getLevel();
        var minTop = Math.ceil(level[0] * 86 * ((Math.ceil(40 / 450 * viewSize.width)) / 60)),
        // var minTop = Math.ceil(85 * UpPie.ratio / 800 * viewSize.height),
            // maxTop = Math.ceil(4 * 86 * ((Math.ceil(40 / 450 * viewSize.width)) / 60)),
            top = minTop;
            console.log(minTop)
            // top = minTop + Math.ceil(Math.random() * (maxTop - minTop));
        Pies.push(new UpPie(top));
        // 随机Push一只蜜蜂和饲料
        if (Math.random() < 0.2) {
            Pies.push(new Fodder(top, level[1]));
            Pies.push(new Honeybee(top, level[1]));
        } else {
            Pies.push(new emptyPies());
            Pies.push(new emptyPies());
        }
        Pies.push(new DownPie(level[1]));
    }

    // 饲料
    function Fodder(top, downlevel) {
        this.imgX = 2744;
        this.imgY = 986;
        this.imgW = 70;
        this.imgH = 77;
        this.canW = Math.ceil(32 * k);
        this.canH = Math.ceil(35 * k);
        this.canX = viewSize.width;
        this.canY = (viewSize.height - 100 - Math.ceil(Math.ceil(60 / 450 * viewSize.width) * 1063 / 100) + 75.25 * (Math.ceil(Math.ceil(60 / 450 * viewSize.width) * 1063 / 100) / 1063) * (12 - downlevel) - top)/2 - Math.ceil(35 * k)/2 + top;
        this.type = 4;   // 类型饲料
        this.draw = fodderdraw;
    };
    function fodderdraw() {
        var speed = 2 * k;  // 水管速度
        this.canX -= speed;
        ctx.drawImage(img1, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    };

    // 已搜集饲料
    function CollectFodders() {
        this.fodNumber = 0;
        this.fodNumberSum = 10;
    };
    CollectFodders.prototype.draw = function() {
        ctx.font = 14 * k * scale + 'px Arial';   // 饲料
        ctx.fillStyle = '#FFFFFF';
        ctx.fillText('已搜集饲料:', Math.ceil(viewSize.width * 0.04) * scale, 65 * k * scale);
        ctx.fillText(this.fodNumber + '/' + this.fodNumberSum, Math.ceil(viewSize.width * 0.04) + 30 * k * scale, 89 * k * scale);
        ctx.drawImage(img1, 2836, 984, 35, 39, Math.ceil(viewSize.width * 0.04) * scale, Math.ceil(97 / 800 * viewSize.height) * scale, 15 * k * scale, 17 * k * scale);
    };

    // 浮云1
    function Bigcloudy() {
        this.count = 0;
        this.imgX = 2228;
        this.imgY = 990;
        this.imgW = 258;
        this.imgH = 60;
        this.canX = Math.ceil(viewSize.width * 0.5 - k * 300 * 0.5);
        this.canY = Math.ceil(190 / 800 * viewSize.height);
        this.canW = Math.ceil(128 * k);
        this.canH = Math.ceil(28 * k);
    };
    Bigcloudy.prototype.draw = function() {
        if (this.canX < -this.canW) {
            this.canX = viewSize.width;
        }
        this.count++;
        if (this.count === 5) {
            this.count = 0;
            this.canX -= 1;
        }
        ctx.drawImage(img1, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    };

    // 云2
    function Middlecloudy() {
        this.count = 0;
        this.imgX = 2514;
        this.imgY = 990;
        this.imgW = 174;
        this.imgH = 54;
        this.canX = Math.ceil(viewSize.width * 0.8 - k * 10 * 0.5);
        this.canY = Math.ceil(390 / 800 * viewSize.height);
        this.canW = Math.ceil(80 * k);
        this.canH = Math.ceil(23 * k);
    };
    Middlecloudy.prototype.draw = function() {
        if (this.canX < -this.canW) {
            this.canX = viewSize.width;
        }
        this.count++;
        if (this.count === 5) {
            this.count = 0;
            this.canX -= 1;
        }
        ctx.drawImage(img1, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    };

    // 云3
    function Smallcloudy() {
        this.count = 0;
        this.imgX = 2390;
        this.imgY = 1070;
        this.imgW = 158;
        this.imgH = 50;
        this.canX = Math.ceil(viewSize.width * 0.5 - k * 190 * 0.5);
        this.canY = Math.ceil(450 / 800 * viewSize.height);
        this.canW = Math.ceil(70 * k);
        this.canH = Math.ceil(25 * k);
    };
    Smallcloudy.prototype.draw = function() {
        if (this.canX < -this.canW) {
            this.canX = viewSize.width;
        }
        this.count++;
        if (this.count === 5) {
            this.count = 0;
            this.canX -= 1;
        }
        ctx.drawImage(img1, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
    };

    // 天山
    function Mountain() {
        this.count = 0;
        this.imgX = 904;
        this.imgY = 4;
        this.imgW = 1780;
        this.imgH = 136;
        this.canX = Math.ceil(viewSize.width * 0.5 - k * 580 * 0.5);
        this.canY = Math.ceil(420 / 800 * viewSize.height);
        this.canW = Math.ceil(1280 * k);
        this.canH = Math.ceil(105 * k);
    };
    Mountain.prototype.draw = function() {
        if (this.imgX > 1904) {
            this.imgX = 904;
        }
        ctx.drawImage(img1, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
        this.imgX += 0.3;
    };

    // 橙色栅栏
    function OrangeFence() {
        this.imgX = 934;
        this.imgY = 1283;
        this.imgW = 1651;
        this.imgH = 83;
        this.canX = Math.ceil(viewSize.width * 0.5 - k * 200 * 0.5);
        this.canY = Math.ceil(576 / 800 * viewSize.height);
        this.canW = 825;
        this.canH = Math.ceil(43 * k);
    };
    OrangeFence.prototype.draw = function() {
        if (this.canX < -381) {
            this.canX = 0;
        }
        ctx.drawImage(img1, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
        this.canX -= 2;
    };

    // 灌木丛
    function Bosk() {
        this.imgX = 907;
        this.imgY = 520;
        this.imgW = 1582;
        this.imgH = 213;
        this.canX = 0;
        this.canY = Math.ceil(458 / 800 * viewSize.height);
        this.canW = 791 * k;
        this.canH = 125 * k;
    };
    Bosk.prototype.draw = function() {
        if (this.canX <= (-395.5 * k)) {
            this.canX = 0;
        }
        ctx.drawImage(img1, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
        this.canX -= (1);
    };

    // 荷兰风车
    function Windmill() {
        this.count = 0;
        this.imgX = 1793;
        this.imgY = 1134;
        this.imgW = 130;
        this.imgH = 130;
        this.canW = Math.ceil(56 * k);
        this.canX = 270 * k - this.canW / 2;
        this.canY = Math.ceil(425 / 800 * viewSize.height);
        this.canH = Math.ceil(56 * k);
    };
    Windmill.prototype.draw = function() {
        if (this.imgX > 3200) {
            this.imgX = 1793;
        }
        this.count++;
        ctx.drawImage(img1, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
        if (this.count === 6) {
            this.count = 0;
            this.imgX += 145;
        }
    };
    Windmill.prototype.anidraw = function() {
        if (this.imgX > 3200) {
            this.imgX = 1793;
        }
        if (this.canX < (viewSize.width - (395.5 * k))) {
            this.canX = viewSize.width;
        }
        this.count++;
        ctx.drawImage(img1, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
        this.canX -= 1;
        if (this.count === 6) {
            this.count = 0;
            this.imgX += 145;
        }
    };

    // 欧式小房子
    function House() {
        this.count = 0;
        this.imgX = 927;
        this.imgY = 812;
        this.imgW = 536;
        this.imgH = 174;
        this.canX = Math.ceil(viewSize.width * 0.612 - k * 10 * 0.5);
        this.canY = Math.ceil(530 / 800 * viewSize.height);
        this.canW = Math.ceil(250 * k);
        this.canH = Math.ceil(82 * k);
        this.scale = this.canW / this.imgW;
    };
    House.prototype.draw = function() {
        if (this.canX < -this.canW) {
            this.canX = viewSize.width;
        }
        ctx.drawImage(img1, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
        this.canX -= 2;
    };

    // 草
    function Grass() {
        this.imgX = 1830;
        this.imgY = 274;
        this.imgW = 450;
        this.imgH = 126;
        this.canX = Math.ceil(viewSize.width);
        // this.canX = Math.ceil(viewSize.width * 0.5 - k * 350 * 0.5);
        this.canY = Math.ceil(682 / 800 * viewSize.height);
        this.canW = Math.ceil(255 * k);
        this.canH = Math.ceil(100 * k);
    };
    Grass.prototype.draw = function() {
        if (this.canX < -this.canW) {
            this.canX = Math.ceil(viewSize.width);
        }
        ctx.drawImage(img1, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
        this.canX -= 10;
    };

    // 红色栅栏
    function RedFence() {
        this.imgX = 1542;
        this.imgY = 759;
        this.imgW = 700;
        this.imgH = 206;
        this.canX = 0;
        this.canY = Math.ceil(680 / 800 * viewSize.height);
        this.canW = viewSize.width;
        this.canH = Math.ceil(91 * k);
    };
    RedFence.prototype.draw = function() {
        if (this.imgX > 1950) {
            this.imgX = 1542;
        }
        ctx.drawImage(img1, this.imgX, this.imgY, this.imgW, this.imgH, this.canX * scale, this.canY * scale, this.canW * scale, this.canH * scale);
        this.imgX += 20;
    };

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

    function initC() {
        c_lawn = {
            x: 0,
            y: Math.ceil(618 / 800 * viewSize.height) * scale,
            w: viewSize.width * scale,
            h: 132 * k * scale
        };
        c_wicker1 = {
            x: Math.ceil(viewSize.width * 0.78 - k * 10 * 0.5) * scale,
            y: Math.ceil(1 / 1200 * viewSize.height) * scale,
            w: Math.ceil(36 * k) * scale,
            h: Math.ceil(134 * k) * scale
        };
        c_wicker2 = {
            x: Math.ceil(viewSize.width * 0.9 - k * 10 * 0.5) * scale,
            y: Math.ceil(1 / 1200 * viewSize.height) * scale,
            w: Math.ceil(36 * k)* scale,
            h: Math.ceil(102 * k) * scale
        };
        c_name = {
            x: Math.ceil(viewSize.width * 0.5 - k * 190 * 0.5) * scale,
            y: Math.ceil(67 / 800 * viewSize.height) * scale,
            w: Math.ceil(190 * k) * scale,
            h: Math.ceil(102 * k) * scale
        };
        c_start = {
            x: Math.ceil(viewSize.width * 0.5 - k * 132 * 0.5) * scale,
            y: Math.ceil(335 / 800 * viewSize.height) * scale,
            w: Math.ceil(136 * k) * scale,
            h: Math.ceil(45 * k) * scale
        };
        c_mountain = {
            x: Math.ceil(viewSize.width * 0.5 - k * 580 * 0.5) * scale,
            y: Math.ceil(420 / 800 * viewSize.height) * scale,
            w: Math.ceil(1280 * k) * scale,
            h: Math.ceil(105 * k) * scale
        };
        c_bushes = {
            x: 0,
            y: Math.ceil(458 / 800 * viewSize.height) * scale,
            w: Math.ceil(791 * k) * scale,
            h: Math.ceil(125 * k) * scale
        };
        c_fenceY = {
            x: Math.ceil(viewSize.width * 0.5 - k * 200 * 0.5) * scale,
            y: Math.ceil(576 / 800 * viewSize.height) * scale,
            w: Math.ceil(675 * k) * scale,
            h: Math.ceil(43 * k) * scale
        };
        c_house = {
            x: Math.ceil(viewSize.width * 0.612 - k * 10 * 0.5) * scale,
            y: Math.ceil(530 / 800 * viewSize.height) * scale,
            w: Math.ceil(250 * k) * scale,
            h: Math.ceil(82 * k) * scale
        };
        c_flower1 = {
            x: Math.ceil(viewSize.width * 0.5 - k * 334 * 0.5) * scale,
            y: Math.ceil(498 / 800 * viewSize.height) * scale,
            w: Math.ceil(50 * k) * scale,
            h: Math.ceil(112 * k) * scale
        };
        c_flower2 = {
            x: Math.ceil(viewSize.width * 0.5 - k * 256 * 0.5) * scale,
            y: Math.ceil(554 / 800 * viewSize.height) * scale,
            w: Math.ceil(50 * k) * scale,
            h: Math.ceil(76 * k) * scale
        };
        c_flower3 = {
            x: Math.ceil(viewSize.width * 0.88 - k * 10 * 0.5) * scale,
            y: Math.ceil(554 / 800 * viewSize.height) * scale,
            w: Math.ceil(50 * k) * scale,
            h: Math.ceil(76 * k) * scale
        };
        c_grass = {
            x: -210 * scale,
            y: Math.ceil(682 / 800 * viewSize.height) * scale,
            w: viewSize.width * scale,
            h: Math.ceil(100 * k) * scale
        };
        c_fenceR = {
            x: 0,
            y: Math.ceil(677 / 800 * viewSize.height) * scale,
            w: viewSize.width * scale,
            h: Math.ceil(95 * k) * scale
        };
        c_rank = {
            x: Math.ceil(viewSize.width * 0.5 - k * 280 * 0.5) * scale,
            y: Math.ceil(700 / 800 * viewSize.height) * scale,
            w: Math.ceil(50 * k) * scale,
            h: Math.ceil(50 * k) * scale
        };
        c_tools = {
            x: Math.ceil(viewSize.width * 0.5 - k * 146 * 0.5) * scale,
            y: Math.ceil(700 / 800 * viewSize.height) * scale,
            w: Math.ceil(40 * k) * scale,
            h: Math.ceil(50 * k) * scale
        };
    }

    document.body.ontouchmove = function(e) {
        e.preventDefault();
    }

    function propagation(e) {
        var e = e || window.event;
        if (e.stopPropagation) {
            e.stopPropagation();
        } else {
            e.cancelBubble = false;
        }
    }

    function preDefault(e) {
        var e = e || window.event;
        if (e.preventDefault) {
            e.preventDefault();
        } else {
            e.returnValue = false;
        }
    }

    // window.onresize = function() {
    //     viewSize = getviewSize();
    //     k = viewSize.height / 600,
    //     canvas.width = viewSize.width * 2;
    //     canvas.height = viewSize.height * 2;
    //     canvas.style.width = viewSize.width + 'px';
    //     canvas.style.height = viewSize.height + 'px';
    //     init();
    // }

    setTimeout(function(){
        viewSize = getviewSize();
        k = viewSize.height / 600;
        canvas.width = viewSize.width * scale;
        canvas.height = viewSize.height * scale;
        canvas.style.width = viewSize.width + 'px';
        canvas.style.height = viewSize.height + 'px';
        isResize = true;
    },300);
})(window, document, Math);


