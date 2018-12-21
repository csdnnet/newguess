/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

(function(window, document, undefined) {
    'use strict';
    var oInterface = {
        prizehistory: '/lottery/prize-history',
        drawget: '/lottery/comedraw-get',
    };

    if ('addEventListener' in document) {
        document.addEventListener('DOMContentLoaded', function() {
            FastClick.attach(document.body);
        }, false);
    }

    var prizeList = new Vue({
        el: '#div_record',
        data: {
            items: [],
            havelist: false,
        },
        created: function() {
            this.$http.post(oInterface.prizehistory, {
            }, {emulateJSON: true}).then(function(res) {
                if (res.body.iRet === 0) {
                    if (res.body.data.length > 0) {
                        this.items = res.body.data;
                        this.havelist = true;
                    }
                }
            }, function(res) {
            });
        },
        methods: {
            detail: function(prize_id, status, exchangeid, prize_name) {
                prize_id = parseInt(prize_id);
                status = parseInt(status);
//                if (prize_id !== 1) {
                    if (status !== 2) { // 未填地址 显示地址弹窗
                        getpPop.showexchange(prize_id, exchangeid, prize_name);
                    } else {  // 填写了地址 显示中奖弹窗
                        getpPop.show(prize_id, status);
                    }
//                } else {
//                    location.href = 'https://game.mengbaofun.com/h5/guess?alich=3';
//                }
            },
            update: function() {
                this.$http.post(oInterface.prizehistory, {
                }, {emulateJSON: true}).then(function(res) {
                    if (res.body.iRet === 0) {
                        if (res.body.data.length > 0) {
                            this.items = res.body.data;
                            this.havelist = true;
                        }
                    }
                }, function(res) {
                });
            }
        }
    });

    var getpPop = new Vue({
        el: '#div_popgetprize',
        data: {
            prize_id: 0,
            isShow: false,
            isa: false,
            showShareBtn: true, // 显示分享按钮
            sucextitle: '',  // 小标题
            imglotprize: '', // 图片
            btnName: '',     // 按钮文字
            desurl: '',      // 按钮跳转链接
            showPrizeName: '',   // 中奖名称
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
            titleobj: {//prizeid=>title
                1: '可在你的账户中查看',
                2: '可在中奖记录中查看',
                3: '限首次加入用户使用',
                4: '可在首页卡包中查看',
                5: '可在首页卡包中查看',
                6: '可在中奖记录中查看', //
                7: '获得积分乐100金币，可兑奖品',
                8: '可在手机淘宝-天猫超市-优惠券中查看',
                // 9: '填写收件地址领取奖品',
                100: '可在中奖记录中查看', // 抢奖品池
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
        },
        methods: {
            hide: function(event) {
                this.isa = false;
                this.isShow = false;
            },
            desurlfun: function(prize_id) { // 查看按钮 中奖弹窗
                if ((prize_id != 2) && (prize_id != 6)) {  // 非实物奖
                    this.desurl = this.desurlobj[this.prize_id];
                    // location.href = this.desurl;
                    ap.pushWindow(this.desurl);
                } else { // 实物奖 显示 填写地址弹窗 2：樟子松玩偶 6：咖啡
                    exchangeInfoPop.isShow = true;                        
                }
                this.isShow = false;
            },
            show: function(prize_id, status) {
                this.imglotprize = this.imgobj[prize_id];
                this.prize_id = prize_id;
                this.showPrizeName = this.getNameObj[prize_id];
                // console.log(prize_id, status)
                if (prize_id === 2 || prize_id === 6 || prize_id === 100) {  // 实物奖 id  手动更改实物奖id
                    if (status === 2) {  // 填写了地址
                        this.isa = true;
                        this.sucextitle = '实物奖品将于15天内安排寄出，敬请留意来电';
                    } else {
                        this.sucextitle = '填写收件地址领取奖品';
                    }
                } else {
                    this.sucextitle = this.titleobj[prize_id];
                    if (prize_id === 7) {
                        this.btnName = '立即前往';
                    } else if (prize_id === 1) {
                        this.btnName = '立即查看';
                    } else {
                        this.btnName = '立即使用';
                    }
                }
                if (prize_id === 3) {  // id 3 少儿保护计划隐藏 分享按钮
                    this.showShareBtn = false;
                } else {
                    this.showShareBtn = true;
                }
                exchangeInfoPop.shareContent = '我得到了一个' + getpPop.nameobj[prize_id] + '，你也来试试！';
                this.isShow = true;
            },
            showexchange: function(prize_id, exchangeid, prize_name) {
                exchangeInfoPop.isShow = true;
                exchangeInfoPop.prize_id = prize_id;
                exchangeInfoPop.exchangeid = exchangeid;
                exchangeInfoPop.realPrizeName = prize_name;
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
            prize_id: 0,
            shareContent: '',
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
                if (!this.address || strAddress.getLength(this.address) <= 20 || this.username.length > 256) {
                    errorPops.show('温馨提示', '请填写正确的收货地址');
                    return false;
                }
                if (this.address) {
                    this.address = this.address;// + '|' + color;
                }
                return true;
            },
            exchange: function() {
                if (this.check()) {
                    this.$http.post(oInterface.drawget, {
                        exchangeid: this.exchangeid,
                        username: this.username,
                        userphone: this.userphone,
                        address: this.address,
                    }, {emulateJSON: true}).then(function(res) {
                        if (res.body.iRet === 0) {
                            getpPop.isa = true;
                            getpPop.show(this.prize_id, 2);
                            getpPop.sucextitle = '实物奖品将于15天内安排寄出，敬请留意来电';
                            this.hide();
                            prizeList.update();
                            // 填写地址成功后 清空填写的信息
                            exchangeInfoPop.username = '';
                            exchangeInfoPop.userphone = '';
                            exchangeInfoPop.surephone = '';
                            exchangeInfoPop.address = '';
                            // exchangeInfoPop.realPrizeName = '';
                        } else {
                            errorPops.show('温馨提示', res.body.sMsg);
                        }
                    }, function(res) {
                    });
                }
            },
        }
    });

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
}
)(window, document);