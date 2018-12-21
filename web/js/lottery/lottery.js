/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

(function(window, document, undefined) {
    'use strict';
    var oInterface = {
        drawprize: '/lottery/comedraw-prize',
        drawget: '/lottery/comedraw-get',
        drawnum: '/lottery/comedraw-num',
        broadcast: '/lottery/broadcast',
        getads: '/lottery/get-ads',
        notice: '/lottery/notice',
        collectpv: '/report/collectpv',
        // currentcampid: '/lottery/get-current-campid',
        getenergy: '/lottery/get-energy',
        robprize: '/lottery/rob-prize',
        whiteList: '/lottery/check-white',
    };
    var oParam = urlArgs();
    var u = navigator.userAgent;
    var ver = u.match(/AlipayClient\/(.*)? Language\//);
    var checkanturl = 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2018010301537252&scope=ant_member_info&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Flottery%2Fgetscore';

    var timestamp, ntimestamp, now;
        timestamp = Date.parse(new Date());
        now = new Date();
        now.setHours(23, 59, 59, 59);
        ntimestamp = Date.parse(now);
    var fontSize = parseInt(window.getComputedStyle(document.documentElement).fontSize || 0);
    if ('addEventListener' in document) {
        document.addEventListener('DOMContentLoaded', function() {
            FastClick.attach(document.body);
        }, false);
    }

    var lottery = new Vue({
        el: "#div_poplottery",
        data: {
            click: false,
            scrollPos: false,
            index: 1, //当前转动到哪个位置，起点位置
            count: 8, //总共有多少个位置
            timer: 0, //setTimeout的ID，用clearTimeout清除
            speed: 20, //初始转动速度
            times: 0, //转动次数
            cycle: 50, //转动基本次数：即至少需要转动多少次再进入抽奖环节
            prizeid: 0, //奖品id
            prizeposition: -1, //中奖位置
            draw_free_num: 0,
            draw_score_num: 0,
            free_num_left: 0,
            score_num_left: 0,
            game_total_drawnum: 0,
            lotuse: '',
            getprizename: '',
            getgoldnum: 0,
            // status: 0,   // 恭喜获得 / 中奖记录||抽奖规则
            goldstatus: 0,
            liheight: 0,
            allheight: 0,
            items: [], //msg
            position: { //prizeid => position
                1: 1,
                2: 2,
                3: 3,
                4: 8,
                5: 4,
                6: 7,
                7: 6,
                8: 5,
                // 9: 7,
            },
            banners: null, // 轮播广告
            announcedarr: [],  // 公告详情
            announced: '',  // 公告详情
            showNotice: false,
            currentID: null, // 活动id
            showAddEnergy: false,  // 能量蚂蚁飞动画
            aniPrizeEnergy: false, // 显示抢奖品动画
            whiteListShow: false, // 白名单可见周任务
        },
        created: function() {
            this.$http.post(oInterface.drawnum, {
            }, {emulateJSON: true}).then(function(res) {
                if (res.body.iRet === 0) {
                    var resData = res.body.data;
                    this.draw_free_num = resData.draw_free_num;
                    this.draw_score_num = resData.draw_score_num;
                    this.free_num_left = resData.free_num_left;
                    this.score_num_left = resData.score_num_left;
                    this.game_total_drawnum = res.body.game_total_drawnum;
                    this.currentID = res.body.camp_id;
                    if (this.free_num_left > 0) {
                        this.lotuse = '本次免费';
                    } else if (this.score_num_left > 0) {
                        this.lotuse = '-10积分';
                    } else {
                        this.lotuse = '';
                    }
                    // 有实物奖 未填写信息显示弹窗 每次只弹最近的一个
                    var realData = res.body.no_address_kind_prize;
                    if (realData.length > 0) {
                        exchangeInfoPop.isShow = true;
                        exchangeInfoPop.exchangeid = realData[0].exchange_id;
                        exchangeInfoPop.realPrizeName = realData[0].prize_name;
                        // 填写完之后 显示中奖图片
                        this.prizeid = realData[0].prize_id;
                        // getpPop.imglotprize = getpPop.imgobj[this.prizeid];
                    }
                } else if (res.body.iRet === -105) { // 登录态失效
                    window.location.reload();
                }
            });

            // 消息广播
            this.$http.post(oInterface.broadcast, {
            }, {emulateJSON: true}).then(function(res) {
                if (res.body.iRet === 0) {
                    this.items = res.body.data;
                } else if (res.body.iRet === -105) {
                    window.location.reload();
                }
            }, function(res) {
                // 响应错误回调
            });

            // 获取轮播图片
            this.$http.post(oInterface.getads, {}, {emulateJSON: true}).then(function (res) {
                if (res.body.iRet === 0) {
                    this.banners = res.body.data;
                    this.$nextTick(function() {
                        if (this.banners.length > 1) {
                            new Swiper ('#linkGame', {
                                loop: true,
                                autoplay: {
                                    delay: 3000,
                                    disableOnInteraction: false,
                                },
                                pagination: {
                                  el:'.vip-linkgame-dots',
                                },
                                observer:true, //修改swiper自己或子元素时，自动初始化swiper
                                observeParents:true,//修改swiper的父元素时，自动初始化swiper
                            });
                            // document.getElementsByClassName('banner_img')[0].onload = function(){  
                            // }
                        }
                    });
                } else if (res.body.iRet === -105) {
                    window.location.reload();
                }
            });

            // 公告
            this.$http.post(oInterface.notice, {}, {emulateJSON: true}).then(function (res) {
                if (res.body.iRet === 0) {
                    var data = res.body.data;
                    this.announcedarr = data;
                    this.noticeAni();
                } else if (res.body.iRet === -105) {
                    window.location.reload();
                }
            });

            // 白名单
            this.$http.post(oInterface.whiteList, {
            }, {emulateJSON: true}).then(function(res) {
                if (res.body.iRet === 0) {
                    this.whiteListShow = true;
                } else if (res.body.iRet === -1) {
                    this.whiteListShow = false;
                }
            }, function(res) {
                // 响应错误回调
            });
        },
        // mounted: function() {
        //     this.prizeAnsAni();
        // },
        methods: {
            noticeAni: function () {
                var _this = this, translate;
                if(_this.announcedarr.length > 0){
                    document.getElementById('div_announce').style.display = '';
                    document.getElementById('p_announce').innerHTML = decodeURIComponent(_this.announcedarr[0].msg);
                    // console.log(decodeURIComponent(_this.announcedarr[0].msg));
                    translate = document.getElementById('p_announce').clientWidth;

                    _this.announcedarr.shift();

                    Velocity(document.getElementById('p_announce'), {
                        translateX: [(0 - translate - document.body.clientWidth) + 'px',0]
                    }, {
                        duration: 10000,
                        easing: "linear",
                        complete: _this.noticeAni,
                    });
                } else {
                    document.getElementById('div_announce').style.display = 'none';
                }
            },
            showrule: function() {
                rulePop.isShow = true;
            },
            roll: function() {
                var index = this.index;
                var count = this.count;
                this.times += 1;
                index += 1;
                if (index > count) {
                    index = 0;
                }
                this.index = index;

                if (this.times > this.cycle + 10 && this.prizeposition == this.index) {
                    clearTimeout(this.timer);
                    this.prizeposition = -1;
                    this.times = 0;
                    this.renderRespop();
                } else {
                    if (this.times < this.cycle) {
                        this.speed -= 10;
                    } else {
                        if (this.times > this.cycle + 10 && ((this.prizeposition == 0 && this.index == 7) || this.prizeposition == this.index + 1)) {
                            this.speed += 110;
                        } else {
                            this.speed += 20;
                        }
                    }
                    if (this.speed < 40) {
                        this.speed = 40;
                    }
                    this.timer = setTimeout(this.roll, this.speed); //循环调用
                }

            },
            draw: function() {
                if (!this.click) {        //click控制一次抽奖过程中不能重复点击抽奖按钮，后面的点击不响应
                    this.click = true;
                    if (this.free_num_left > 0 || this.score_num_left > 0) {
                        this.$http.post(oInterface.drawprize, {
                            json_ua: json_ua,
                            camp_id: this.currentID
                        }, {emulateJSON: true}).then(function(res) {
                            if (res.body.iRet === 0) {
                                var resData = res.body.data;
                                this.draw_free_num = resData.draw_free_num;
                                this.draw_score_num = resData.draw_score_num;
                                this.free_num_left = resData.free_num_left;
                                this.score_num_left = resData.score_num_left;
                                this.game_total_drawnum = resData.game_total_drawnum;
                                
                                exchangeInfoPop.exchangeid = resData.exchange_id;
                                exchangeInfoPop.realPrizeName = resData.type;
                                this.prizeposition = this.position[resData.prize.id];
                                this.prizeid = resData.prize.id;
                                this.speed = 100;
                                // 临时统计 谢谢参与
                                // if (this.prizeid == 7) {
                                //     thankJoinPop.collectPvFn(3006);
                                // }
                           
                                this.roll();         //转圈过程不响应click事件，会将click置为false
                            //用户积分信息查询未授权
                            } else if (res.body.iRet === -2002) {
                                if (ver && compare(ver[1], '10.0.15.0')) {
                                    this.getAuth();
                                } else {
                                    window.location = checkanturl + '%3Fchoosetype%3D1%26root%3D%2Fh5%2Flottery';
                                }
                            //积分不足
                            } else if (res.body.iRet === 10003 ){
                                this.click = false; // 一次抽奖完成后，设置click为false，可继续抽奖
                                noScorepop.isShow(); // 显示 积分不足弹窗
                            } else if (res.body.iRet === -105) {  // 登录态失效
                                window.location.reload();
                            } else {
                                this.click = false; // 一次抽奖完成后，设置click为false，可继续抽奖
                                errorPops.show('温馨提示', res.body.sMsg);
                            }
                        }, function(res) {
                            this.click = false; 
                            errorPops.show('温馨提示', '网络错误');
                        });
                    }
                }
            },
            tranlateBroadcast: function() {
                var _this = this;
                _this.scrollPos = true;
                setTimeout(function() {
                    var ty = parseInt(document.getElementById('ul_anouncelist').style.top);
                    if (ty == (-_this.allheight + _this.liheight)) {
                        ty = 0;
                        document.getElementById('ul_anouncelist').style.top = '0px';
                    }
                    Velocity(document.getElementById('ul_anouncelist'), {
                        top: (ty - _this.liheight) + 'px'
                    }, {
                        duration: 1000,
                        complete: _this.tranlateBroadcast,
                    });
                }, 3000);
            },
            renderRespop: function() {
                var _this = this;
                // this.getprizename = getpPop.nameobj[lottery.prizeid];
                // this.status = 1;
                getpPop.showShareBtn = true;
                switch (this.prizeid) {
                    case 1:
                        this.getgoldnum = 100;
                        this.goldstatus = 1;
                        setTimeout(function() {
                            exchangeInfoPop.shareContent = '我得到了一个' + getpPop.nameobj[lottery.prizeid] + '，你也来试试！';
                            getpPop.show();
                        }, 500);
                        break;
                    case 2:
                        setTimeout(function() {
                            exchangeInfoPop.shareContent = '我得到了一个' + getpPop.nameobj[lottery.prizeid] + '，你也来试试！';
                            getpPop.show();
                        }, 500);
                        break;
                    case 3:
                        setTimeout(function() {
                            // exchangeInfoPop.shareContent = {
                            //     title: '玩游戏还能得奖品',
                            //     content: '我得到了一个' + getpPop.nameobj[lottery.prizeid] + '，你也来试试！',
                            //     image: 'https://game.mengbaofun.com/img/gamecenter/logo_lottery.png?v=2',
                            //     url: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2018010301537252&scope=auth_base&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Flottery',
                            //     showToolBar: true,
                            // };
                            
                            getpPop.showShareBtn = false; // 奖品 id3 少儿保护计划 不显示分享按钮
                            getpPop.show();
                        }, 500);
                        break;
                    case 4:
                        setTimeout(function() {
                            exchangeInfoPop.shareContent = '我得到了一个' + getpPop.nameobj[lottery.prizeid] + '，你也来试试！';
                            getpPop.show();
                        }, 500);
                        break;
                    case 5:
                        setTimeout(function() {
                            exchangeInfoPop.shareContent = '我得到了一个' + getpPop.nameobj[lottery.prizeid] + '，你也来试试！';
                            getpPop.show();
                        }, 500);
                        break;
                    case 6:
                        setTimeout(function() {
                            exchangeInfoPop.shareContent = '我得到了一个' + getpPop.nameobj[lottery.prizeid] + '，你也来试试！';
                            getpPop.show();
                        }, 500);
                        break;
                    case 7:
                        if (lottery.whiteListShow) {
                            // 先展示能量蚂蚁动画 → 再抢奖品动画 → 最后显示谢谢参与弹窗
                            setTimeout(function() {
                                lottery.prizeAnsAni();
                            }, 500);
                        } else {
                            setTimeout(function() {
                                exchangeInfoPop.shareContent = '我得到了一个' + getpPop.nameobj[lottery.prizeid] + '，你也来试试！';
                                // getpPop.show();
                                thankJoinPop.show();   // 谢谢参与 id7 显示去积分乐弹窗
                            }, 500);
                        }
                        break;
                    case 8:
                        setTimeout(function() {
                            exchangeInfoPop.shareContent = '我得到了一个' + getpPop.nameobj[lottery.prizeid] + '，你也来试试！';
                            getpPop.show();
                        }, 500);
                        break;
                    // case 9:
                    //     setTimeout(function() {
                    //         exchangeInfoPop.shareContent = {
                    //             title: '玩游戏还能得奖品',
                    //             content: '我得到了一个' + getpPop.nameobj[lottery.prizeid] + '，你也来试试！',
                    //             image: 'https://game.mengbaofun.com/img/gamecenter/logo_lottery.png?v=2',
                    //             url: 'https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=2018010301537252&scope=auth_base&redirect_uri=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Flottery',
                    //             showToolBar: true,
                    //         };
                    //         getpPop.show();
                    //     }, 500);
                    //     break;
                }
                setTimeout(function() {
                    if (_this.free_num_left > 0) {
                        _this.lotuse = '本次免费';
                    } else if (_this.score_num_left > 0) {
                        _this.lotuse = '-10积分';
                    } else {
                        _this.lotuse = '';
                    }
                    _this.click = false;        // 抽奖动画过程中 禁止点击
                    // _this.status = 0;
                }, 3000);
            },
            getAuth: function() {
                var _this = this;
                AlipayJSBridge.call('getAuthCode', {
                    scopeNicks: ['auth_user', 'ant_member_info'],
                    appId: '2018010301537252',
                    showErrorTip: false,
                }, function(result) {
                    if (result.authcode) {
                        _this.$http.get('/guess/getauthmerge?auth_code=' + result.authcode, {
                        }).then(function(res) {
                            if (res.iRet == 0) {
                               _this.draw();
                            } else {
                                errorPops.show('温馨提示', '授权失败，请重试');
                            }
                        });
                    }
                });
            },
            gorecord: function(){
                ap.pushWindow('/h5/lotrecord');
            },
            goadlink: function(e, link){  // 轮播图点击
                thankJoinPop.collectPvFn(3005);
                ap.pushWindow(link);
            },
            btnCollectEnergy: function() { // 收集能量
                energyPop.isShowEnergyPop();
            },
            prizeAnsAni: function() {  // 蚂蚁飘动画回调
                var ani_ans = document.getElementById('ani_ans'),
                    _this = this,
                    ani_ans_top,
                    translateY;
                ani_ans.style.display = 'block';
                ani_ans_top = document.querySelector('#ani_ans').offsetTop;
                translateY = document.body.clientHeight - 1.5 * fontSize - 58 - ani_ans_top; // '2.6rem';
                // console.log(document.body.clientHeight, ani_ans_top, translateY);
                Velocity(ani_ans, {
                    translateX: ['3.1rem', 0],
                    translateY: [translateY + 'px', 0],
                    scale: [0.7, 1],
                }, {
                    duration: 700,
                    easing: "linear",
                    display: "none",
                    complete: function(){
                        _this.aniPrizeEnergy = true;
                        setTimeout(function(){
                            _this.aniPrizeEnergy = false;
                            exchangeInfoPop.shareContent = '我得到了一个' + getpPop.nameobj[lottery.prizeid] + '，你也来试试！';
                            thankJoinPop.show();   // 谢谢参与 id7 显示去积分乐弹窗
                        },1000);
                        // _this.prizeAnsAni();
                    },
                });
            }
        },
        updated: function() {
            if (this.items.length !== 0) {
                this.liheight = document.getElementById('ul_anouncelist').children[0].clientHeight;
                this.allheight = this.liheight * document.getElementById('ul_anouncelist').children.length;
                // this.tranlateBroadcast();
            }
            // 监听滑动到中奖记录显示滚动
            // var that = this;
            // window.onscroll = this.scrollFn;
        },
    });

    // 实物奖 填写地址弹窗
    var exchangeInfoPop = new Vue({
        el: '#div_exchangeinfo',
        data: {
            isShow: false,
            username: '',
            userphone: '',
            surephone: '',
            address: '',
            exchangeid: 0,
            realPrizeName: '',  // 实物奖名称
            shareContent: '小小积分，大大实惠。梦想还是要有的，万一实现了呢！',
            strAddress: {},
        },
        methods: {
            hide: function(event) {
                this.isShow = false;
            },
            check: function() {
                if (!this.username || this.username.length < 2) {
                    errorPops.show('温馨提示', '请填写姓名');
                    return false;
                }
                if (!this.userphone || !/^(13|14|15|17|18)[\d]{9}$/.test(this.userphone)) {
                    errorPops.show('温馨提示', '请填写正确的手机号');
                    return false;
                }
                if (this.userphone !== this.surephone) {
                    errorPops.show('温馨提示', '两次电话号码不同');
                    return false;
                }
                // if (!this.address || /select|update|delete|exec|count|"|=|;|>|<|%/i.test(this.address) || this.username.length > 256) {
                //     errorPops.show('温馨提示', '请填写地址');
                //     return false;
                // }
                var strAddress = {};
                strAddress.getLength = function(str) {
                    return str.replace(/[\u0391-\uFFE5]/g,"aa").length;  //先把中文替换成两个字节的英文，在计算长度
                };
                // console.log(strAddress.getLength(this.address));
                if (!this.address || strAddress.getLength(this.address) <= 20 || this.username.length > 256) {
                    errorPops.show('温馨提示', '请填写正确的收货地址');
                    return false;
                }
                if (this.address) {
                    this.address = this.address;// + '|' + color;
                }
                return true;
            },
            exchange: function() { // 确认信息按钮
                if (this.check()) {
                    this.$http.post(oInterface.drawget, {
                        exchangeid: this.exchangeid,
                        username: this.username,
                        userphone: this.userphone,
                        address: this.address,
                    }, {emulateJSON: true}).then(function(res) {
                        if (res.body.iRet === 0) {
                            getpPop.isa = true;
                            exchangeInfoPop.isShow = false;
                            exchangeInfoPop.shareContent = '我得到了一个' + getpPop.nameobj[lottery.prizeid] + '，你也来试试！';
                            getpPop.show();
                            getpPop.sucextitle = '实物奖品将于15天内安排寄出，敬请留意来电';
                            // 填写地址成功后 清空填写的信息
                            exchangeInfoPop.username = '';
                            exchangeInfoPop.userphone = '';
                            exchangeInfoPop.surephone = '';
                            exchangeInfoPop.address = '';
                            // exchangeInfoPop.realPrizeName = '';
                        } else if (res.body.iRet === -105) {
                            window.location.reload();
                        } else {
                            errorPops.show('温馨提示', res.body.sMsg);
                        }
                    }, function(res) {
                    });
                }
            },
        }
    });

    // 中奖弹窗
    var getpPop = new Vue({
        el: '#div_popgetprize',
        data: {
            isShow: false,
            isa: false,
            showShareBtn: true,  // 是否显示分享按钮
            showWinLook: true, // 立即查看
            sucextitle: '',
            imglotprize: '',
            showPrizeName: '',   // 中奖名称
            desurl: '',
            btninfo: '',
            nameobj: {
                1: '888元现金红包',
                2: '樟子松毛绒公仔',
                3: '10万保额少儿险',
                4: '国内机票直减券15元',
                5: '信用住酒店红包10元',
                6: '麦斯威尔经典咖啡',
                7: '谢谢参与', // 话费1元满减券
                8: '天猫超市满减券15元',
                // 9: '实物调试',
                100: '麦斯威尔经典咖啡',  // 抢奖品池
            },
            getNameObj: {   // 中奖弹窗显示 奖品名称
                1: '888元现金红包',
                2: '樟子松毛绒公仔',
                3: '10万保额少儿险',
                4: '国内机票直减券',
                5: '信用住酒店红包',
                6: '麦斯威尔经典咖啡',
                7: '谢谢参与', // 话费1元满减券
                8: '天猫超市满减券',
                100: '麦斯威尔经典咖啡',  // 抢奖品池
            },
            titleobj: {//prizeid=>title
                1: '可在你的账户中查看',
                2: '可在中奖记录中查看',
                3: '限首次加入用户使用',
                4: '可在首页卡包中查看',
                5: '可在首页卡包中查看',
                6: '可在中奖记录中查看',
                7: '获得积分乐100金币，可兑奖品',
                8: '可在手机淘宝-天猫超市-优惠券中查看',
                // 9: '填写收件地址领取奖品',
                100: '可在中奖记录中查看', // 抢奖品池
            },
            imgobj: {//prizeid=>imgurl
                1: '/img/lottery/gift_1.png?v=3',
                2: '/img/lottery/gift_2.png?v=4',
                3: '/img/lottery/gift_3.png?v=4',
                4: '/img/lottery/gift_4.png?v=3',
                5: '/img/lottery/gift_5.png?v=3',
                6: '/img/lottery/gift_6.png?v=4',
                7: '/img/lottery/gift_7.png?v=3',
                8: '/img/lottery/gift_8.png?v=4',
                // 9: '/img/lottery/gift_8.png?v=4',
                100: '/img/lottery/gift_6.png?v=4', // 抢奖品池
            },
            desurlobj: {//prizeid=>desurl
                1: 'alipays://platformapi/startapp?appId=20000021&a=lb&b=c', //'https://game.mengbaofun.com/h5/guess?alich=3',
                // 2: 'https://game.mengbaofun.com/h5/lotrecord',
                3: 'alipays://platformapi/startapp?appId=20000067&appClearTop=false&startMultApp=YES&url=https%3A%2F%2Frender.alipay.com%2Fp%2Fs%2Finsportal%2Fwww%2Freact%2FguardIndex.html%3Fwm%3Dcj20180323%26__webview_options__%3DpullRefresh%253DYES%2526showProgress%253DNO%2526canPullDown%253DYES',
                4: 'https://h5.m.taobao.com/trip/traffic-search/search/index.html?defaultBiz=flight&ttid=2zfb000000145',
                5: 'https://h5.m.taobao.com/trip/hotel/search/index.html?ttid=12zfb000000144',
                // 6: 'alipays://platformapi/startapp?appId=20000160&appClearTop=false&startMultApp=YES&url=/www/record.html?__webview_options__%3DtransparentTitle%253dauto',
                7: 'https://game.mengbaofun.com/h5/guess?alich=3',
                8: 'https://chaoshi.tmall.com/activity/hubGroup.do?activityKey=d006bd66bf7394da449b22650514cbe8',
                // 9: 'https://chaoshi.tmall.com/activity/hubGroup.do?activityKey=d006bd66bf7394da449b22650514cbe8',
            },
            btninfoobj: {
                1: '立即查看',
                2: '立即领取',
                3: '立即使用',
                4: '立即使用',
                5: '立即使用',
                6: '立即领取',
                7: '立即前往',
                8: '立即使用',
                // 9: '立即领取',
                100: '立即领取',
            },
        },
        methods: {
            hide: function() {
                this.isa = false;
                this.isShow = false;
            },
            desurlfun: function() {  // 查看按钮 中奖弹窗
                if ((lottery.prizeid != 2) && (lottery.prizeid != 6) && (lottery.prizeid != 100)) {  // 非实物奖 跳转对应查看链接
                    this.desurl = this.desurlobj[lottery.prizeid];
                    // location.href = this.desurl;
                    ap.pushWindow(this.desurl);
                } else {  // 实物奖 显示 填写地址弹窗 2：樟子松玩偶 6：咖啡
                    exchangeInfoPop.isShow = true;
                }
                this.isShow = false;
            },
            show: function() {
                this.imglotprize = this.imgobj[lottery.prizeid];
                this.sucextitle = this.titleobj[lottery.prizeid];
                this.btninfo = this.btninfoobj[lottery.prizeid];
                this.showPrizeName = this.getNameObj[lottery.prizeid];
                this.isShow = true;
            },
            shareprize: function() {
                // ap.share(exchangeInfoPop.shareContent);
                AlipayJSBridge.call("startShare", {
                    // 'bizType':'COMMON_CONFIG', // 业务标识，为空时将会显示默认的分享渠道列表 当前不要这个字段
                    'onlySelectChannel': ["ALPCommunity", "ALPTimeLine", "ALPContact", "Weibo", "Weixin", "QQ"]
                }, function(data) {
                    AlipayJSBridge.call("shareToChannel", {
                        name: data.channelName,
                        param: {
                            contentType: 'url',
                            title: '玩游戏还能得奖品',
                            content: exchangeInfoPop.shareContent,//'小小积分，大大实惠。梦想还是要有的，万一实现了呢！',
                            imageUrl: 'https://game.mengbaofun.com/img/gamecenter/logo_lottery.png?v=1',
                            iconUrl: 'https://game.mengbaofun.com/img/gamecenter/logo_lottery.png?v=1',
                            url: 'https://ds.alipay.com/?scheme=alipays%3A%2F%2Fplatformapi%2Fstartapp%3FappId%3D20000067%26url%3Dhttps%253A%252F%252Fgame.mengbaofun.com%252Fh5%252Flottery%253F__webview_options__%253D',
                            captureScreen: false,
                            otherParams: {
                                bizType: 'COMMON_CONFIG',
                                btn2: '去看看',
                                btn2A: 'alipays://platformapi/startapp?appId=20000067&url=https%3A%2F%2Fgame.mengbaofun.com%2Fh5%2Flottery%3F__webview_options__%3D',
                                preContent: '小小积分，大大实惠！888现金红包每晚8点准时出奖，一起来试试手气！复制此消息，打开最新版支付宝就能在来抽奖中抽取！'
                            }
                        }
                    });
                });
            }
        }
    });

    // 谢谢参与 弹窗
    var thankJoinPop = new Vue({
        el: '#thanks_Join_pop',
        data: {
            showThanksPop: false,
            btnThankText: '',
            thankLittleText: '',
            random: 0, // 随机数
            randomTitle: 0,
            randomImg: 0,
            thankJoinImg: '',  // 弹窗图片
            scoreTitle: {      // 积分乐
                1: '获得积分乐100金币，可兑奖品',
                2: '玩趣味游戏，畅兑更多好礼',
            },
            scoreImg: {
                1: '/img/lottery/prize_none.jpg?v=1',
                2: '/img/lottery/prize_none_2.jpg?v=2',
            },
            notScoreTitle: {  // 非积分乐
                1: '彩蛋来袭，送您10元特惠食品红包哟~',
                2: '送你酒店套餐10元优惠券哦~',
                3: '不要气馁，我们为您精选了特惠商品哦~',
            },
            notScoreImg: {
                1: '/img/lottery/ads_paintedegg.jpg?v=1',
                2: '/img/lottery/ads_pighotel.jpg?v=1',
                3: '/img/lottery/ads_tianmao.jpg?v=1',
            },
            notScoreLinked: {
                1: 'https://m.haoshiqi.net/index.html?channel_id=alipay_ant&topic_code=2bbf4702dc59afc46036cb119b8ea6da&spm=alipay_ant/xcth&__webview_options__=backBehavior%3Dback#ali_zt',
                2: 'https://market.m.taobao.com/tms/holiday2017/2018spring/Thotel2018_jdtc?wh_weex=true',
                3: 'https://pages.tmall.com/wow/chaoshi/act/alipay-thzq',
            },
            notScoreIdx: 0,
            scoreTitleKey: null,
            scoreImgKey: null,
        },
        methods: {
            show: function() {  // 显示 谢谢参与弹窗
                this.showThanksPop = true;
                this.random = Math.random();
                if (this.random > 0 && this.random <= 0.25) {  // 展示非积分乐广告 展示过一次就不展示
                    this.notScoreIdx = 1;
                    this.checkCookie();
                    return;
                } else if (this.random > 0.25 && this.random <= 0.5) {
                    this.notScoreIdx = 2;
                    this.checkCookie();
                    return;
                } else if (this.random > 0.5 && this.random <= 0.75) {
                    this.notScoreIdx = 3;
                    this.checkCookie();
                    return;
                } else {
                    this.showScorePark();
                }
            },
            checkCookie: function() {
                var showAdvertising = getCookie('showAds' + this.notScoreIdx);
                if (showAdvertising) {
                    this.showScorePark();
                } else {
                    this.showNotScoreAds(this.notScoreIdx);
                }
            },
            btnGoNow: function(event) {
                if (this.btnThankText == '立即领取') {  // 非积分乐广告
                    this.collectPvFn(3002);
                    ap.pushWindow(this.notScoreLinked[this.notScoreIdx]);
                    // window.location.href = this.notScoreLinked[this.notScoreIdx];
                } else {  // 积分乐
                    this.collectPvFn(3001);
                    ap.pushWindow('https://game.mengbaofun.com/h5/guess?alich=3');
                    // window.location.href = 'https://game.mengbaofun.com/h5/guess?alich=3';
                }
                this.showThanksPop = false;   // 跳转链接后 关闭弹窗
            },
            showScorePark: function() {
                // 展示积分乐广告
                this.randomScorePark();
                this.btnThankText = '立即前往';
                this.thankLittleText = this.scoreTitle[this.scoreTitleKey];
                this.thankJoinImg = this.scoreImg[this.scoreImgKey];
                this.collectPvFn(3003);  // 曝光量 3004 非积分乐 3003 积分乐
            },
            showNotScoreAds: function(idx) {
                // 展示非积分乐广告
                this.btnThankText = '立即领取';
                this.thankLittleText = this.notScoreTitle[idx];
                this.thankJoinImg = this.notScoreImg[idx];
                this.collectPvFn(3004);
                setCookie('showAds' + idx, true, {expires: ntimestamp - timestamp}); // 设置cookie
            },
            randomScorePark: function() {
                // 随机组合展示 积分乐文字图片
                this.randomTitle = Math.random();
                this.randomImg = Math.random();
                if (this.randomTitle > 0.5) {
                    this.scoreTitleKey = 1;
                } else {
                    this.scoreTitleKey = 2;
                }
                if (this.randomImg > 0.5) {
                    this.scoreImgKey = 1;
                } else {
                    this.scoreImgKey = 2;
                }
            },
            collectPvFn: function (type) {
                // type: 3001 积分乐广告点击, 3002 非积分乐广告点击, 3003 积分乐曝光量, 3004 非积分乐曝光量, 3005 轮播图点解
                this.$http.post(oInterface.collectpv, {
                    ch: type
                }, {emulateJSON: true}).then(function(res) {
                    if (res.body.iRet === 0) {
                        // body
                    }
                }, function(res) {
                    // 响应错误回调
                });
            },
            btnCloseThanks: function () {
                this.showThanksPop = false;
            },
        }
    });

    // 集能量 弹窗
    var energyPop = new Vue({
        el: '#energyPop',
        data: {
            showEnergyPop: false,
            progressNum: 0,  // 进度条数值
            progressRender: 0,
            btnStyle: 0,  // 按钮样式
            btnText: '每晚20点准时开抢',  // 按钮文字
            status: 0, // 按钮状态
            activyTips: '限量10份先到先得',
        },
        mounted: function() {
            // body...
        },
        methods: {
            isShowEnergyPop: function() {
                // 获取能量进度条 & 按钮状态
                this.$http.post(oInterface.getenergy, {
                }, {emulateJSON: true}).then(function(res) {
                    if (res.body.iRet === 0) {
                        var reqdata = res.body.data;
                        this.progressNum = reqdata.energy;
                        this.progressRender = this.progressNum * 4;  // 100/25 = 4
                        this.status = reqdata.status;
                        if (this.status === 0) {  // 时间还没到
                            this.btnStyle = 0;
                            this.btnText = '每晚20点准时开抢';
                            this.activyTips = '限量10份先到先得';
                        } else if (this.status === 1) {  // 可抢奖品
                            this.btnStyle = 1;
                            this.btnText = '每晚20点准时开抢';
                            this.activyTips = '限量10份先到先得';
                        } else if (this.status === 2) {  // 已抢光
                            this.btnStyle = 2;
                            this.btnText = '已抢光';
                            this.activyTips = '限量10份先到先得';
                        } else if (this.status === 3) {  // 能量不足
                            this.btnStyle = 3;
                            this.btnText = '能量不足';
                            this.activyTips = '每晚20点准时开抢';
                        } else {
                            errorPops.show('温馨提示', res.body.sMsg);
                        }
                    }
                }, function(res) {
                    // 响应错误回调
                });
                this.showEnergyPop = true;   // 展示弹窗
            },
            btnRobPrize: function() {
                // 点击 抢奖品按钮
                if (this.status === 1) {  // 按钮状态为可抢时
                    this.$http.post(oInterface.robprize, {
                    }, {emulateJSON: true}).then(function(res) {
                        if (res.body.iRet === 0) {
                            var reqdata = res.body.data;
                            if (reqdata.result === 1) {   // 成功抢到奖品
                                this.showEnergyPop = false;
                                exchangeInfoPop.isShow = true;      // 弹填写地址框
                                exchangeInfoPop.exchangeid = reqdata.exchange_id;
                                exchangeInfoPop.realPrizeName = '麦斯威尔经典咖啡';
                                lottery.prizeid = reqdata.prize_id; // 中奖弹窗图片
                                this.progressNum = reqdata.energy;  // 抢到实物奖之后能量条重置0
                            } else if (reqdata.result === 0) {
                                errorPops.show('温馨提示', '时间未到');
                            } else if (reqdata.result === 2) {  // 2 已抢光
                                errorPops.show('温馨提示', '奖品已被抢光，明天再来哦~');
                                this.status = 2; // 按钮不可点
                                this.btnText = '已抢光';
                            } else {
                                errorPops.show('温馨提示', res.body.sMsg);
                            }
                        }
                    });
                }
            },
            hide: function(event) {
                this.showEnergyPop = false;
            },
        }
    });

    // 无积分 
    var noScorepop = new Vue({
        el: '#div_popnoscore',
        data: {
            showNoScorePop: false
        },
        methods: {
            hide: function(event) {
                this.showNoScorePop = false;
            },
            isShow: function() {
                this.showNoScorePop = true;
            },
            btnEarnScores: function() {
                ap.pushWindow('alipays://platformapi/startapp?appId=20000160&url=/www/myPoints.html?webview_options%3DtransparentTitle%253dauto');
                this.showNoScorePop = false;
            },
            // goguess: function(){
            //     ap.pushWindow('/h5/guess');
            // }
        }
    });

    // 规则
    var rulePop = new Vue({
        el: '#div_poprule',
        data: {
            isShow: false,
        },
        methods: {
            hide: function(event) {
                this.isShow = false;
            },
        }
    });

    // 提示框
    var errorPops = new Vue({
        el: '#div_poperror',
        data: {
            isShow: false,
            title: '',
            cons: '',
        },
        methods: {
            show: function(title, msg) {
                this.title = title || '';
                this.cons = msg || '';
                this.isShow = true;
            },
            hide: function() {
                this.isShow = false;
            },
        },
    });

    // var guidePop = new Vue({
    //     el: '#div_guide',
    //     data: {
    //         isShow: false
    //     },
    //     methods: {
    //         hide: function() {
    //             this.isShow = false;
    //         },
    //     }
    // });

    if (oParam.callbacktype) {
        switch (parseInt(oParam.callbacktype)) {
            //抽奖
            case 1:
                lottery.draw();
                break;
        }
    }

    window.onscroll = function () {
        var scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
        var distance = document.getElementById('prize_scroll').offsetTop - document.body.clientHeight;
        if (lottery.items.length > 3 && scrollTop > distance && (!lottery.scrollPos)) {
            lottery.tranlateBroadcast();
        }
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

    // window.onload = function () {
    //     var mySwiper = new Swiper ('#linkGame', {
    //         loop: true,
    //         autoplay: true,
    //         autoplay: {
    //             delay: 3000,
    //             disableOnInteraction: false,
    //         },
    //         pagination: {
    //           el:'.vip-linkgame-dots',
    //         },
    //     });
    // };

}
)(window, document);