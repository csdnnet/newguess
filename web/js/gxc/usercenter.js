(function () {
    /*配置信息*/
    var gamename = 'luckygxc';
    var interfaceDebug = (isDev ? '?debug=1' : '');
    var config = {
        getUserInfo: "/" + gamename + "/gxc/get-userinfo" + interfaceDebug, //用户信息
        crc16: "/" + gamename + "/gxc/crc16" + interfaceDebug,
    };

    var GXC_CONFIG = {
        gxcOptions: {},
        gxcTo: "luckyminers1",
        getInfo: "/v1/chain/get_info",
    };

    var NodePool = [
        {
            protocol: "https",
            blockchain: "gxc",
            host: "mainnet.meet.one",
            port: 443,
            chainId: "aca376f206b8fc25a6ed44dbdc66547c36c6c33e3a119ffbeaef943642f0e906",
        },
        {
            protocol: "https",
            blockchain: "gxc",
            host: "mainnet.gxccannon.io",
            port: 443,
            chainId: "aca376f206b8fc25a6ed44dbdc66547c36c6c33e3a119ffbeaef943642f0e906",
        },
        {
            protocol: "http",
            blockchain: "gxc",
            host: "api-mainnet.startgxc.io",
            port: 80,
            chainId: "aca376f206b8fc25a6ed44dbdc66547c36c6c33e3a119ffbeaef943642f0e906",
        },
        {
            protocol: "https",
            blockchain: "gxc",
            host: "mainnet.gxcio.sg",
            port: 443,
            chainId: "aca376f206b8fc25a6ed44dbdc66547c36c6c33e3a119ffbeaef943642f0e906",
        },
    ];
    var nodePoolReqTime = [];
    var curNodePoolIndex = 0;
    var curNodePoolErrNum = 0;
    var nodePoolErrMax = 3;
    var nodePoolConfirm = false;

    var mainCon = new Vue({
        el: '#usercenter',
        data: {
            nickname: '',
            avator: '/img/jewel/usercenter/per_avatar.png',

            iswithdrawing: false,


            isShowPerCenter: false,
            isShowTipPop: false,
            isShowWithdrawPop: false,
            isShowVerPop: false,
            isShowSharedPop: false,
            isShowHistoryPop: false,
            isShowUserHistoryPop: false,

            textTippop: '',
            resultConfig: {
                1: '铁矿',
                2: '银矿',
                3: '金矿',
                4: '钻石',
            },
            userHistory: [],
            history: [],
            userShared: [],
        },
        created: function () {
            this.isShowPerCenter = true;
            this.getUserInfo();
        },
        computed: {
        },
        watch: {
        },
        filters: {
        },
        methods: {
            getUserInfo: function () {
                var self = this;
                // self.$http.post(config.getUserInfo, {
                // }, { emulateJSON: true })
                //     .then(function (ret) {
                //         var data = ret.body.data;
                //         switch (ret.body.r) {
                //             case 0:
                //                 var nickname = data.nickname, avator = data.headimg;
                //                 self.nickname = nickname;
                //                 if (avator) self.avator = avator;
                //                 break;
                //             default:
                //                 break;
                //         }
                //     }, function (err) {
                //         console.log(err);
                //     });

                document.addEventListener('scatterLoaded', function () {
                    const scatter = window.scatter;
                    window.scatter = null;
                    window.gxcClient = scatter.gxc(
                        NodePool[curNodePoolIndex],
                        Gxc,
                        GXC_CONFIG.gxcOptions,
                        NodePool[curNodePoolIndex].protocol
                    );
        
                    scatter.getIdentity({
                        accounts: [NodePool[curNodePoolIndex]]
                    }).then((res) => {
                        if (!res)
                            return;
                        mainCon.identity = res ? res.accounts.find(account => account.blockchain === 'gxc') : undefined;
                        console.log(mainCon.identity)
                        self.nickname = mainCon.identity.name;
                    }).catch(error => {
                        console.error(error)
                    });
                });
            },
            /*错误提示框*/
            popTip: function (msg) {
                this.textTippop = msg;
                this.isShowTipPop = true;
            },
            verify: function () {
                var value = this.$refs.inputHash.value;
                var self = this;
                if (value) {
                    if (value.toString().length <= 70) {
                        self.$http.post(config.crc16, {
                            hash: value.toString()
                        }, { emulateJSON: true })
                            .then(function (ret) {
                                var data = ret.body.data;
                                switch (ret.body.r) {
                                    case 0:
                                        self.popTip(data.data.crc16);
                                        break;
                                    default:
                                }
                            }, function (err) { }
                            );
                    } else {
                        self.popTip('您输入的hash值过长');
                    }
                }
            },
            formatDateTime: function (inputTime) {
                var date = new Date(inputTime);
                var y = date.getFullYear();
                var m = date.getMonth() + 1;
                m = m < 10 ? ('0' + m) : m;
                var d = date.getDate();
                d = d < 10 ? ('0' + d) : d;
                var h = date.getHours();
                h = h < 10 ? ('0' + h) : h;
                var minute = date.getMinutes();
                var second = date.getSeconds();
                minute = minute < 10 ? ('0' + minute) : minute;
                second = second < 10 ? ('0' + second) : second;
                return y + '-' + m + '-' + d + ' ' + h + ':' + minute + ':' + second;
            },
        }
    });

    (function initHtml() {
        var zoomH = window.innerHeight * 0.8 / 1334,
            zoomW = window.innerWidth / 750;

        // /*缩放*/
        // $('div.quiz,div.g-popwp').css({
        //     "-webkit-transform-origin": "top left",
        //     "-webkit-transform": "scale(" + zoomW + ")",
        //     "height": 1334,
        //     "width": 750,
        // });

        for (var j = 0, quiz = document.getElementsByClassName('quiz'), quizLen = quiz.length; j < quizLen; j++) {
            quiz[j].style.transformOrigin = "top left";
            quiz[j].style.transform = "scale(" + zoomW + ")";
            quiz[j].style.height = '1334px';
            quiz[j].style.width = '750px';
        }

        for (var k = 0, popwp = document.getElementsByClassName('g-popwp'), popwpLen = popwp.length; k < popwpLen; k++) {
            popwp[k].style.transformOrigin = "top left";
            popwp[k].style.transform = "scale(" + zoomW + ")";
            popwp[k].style.height = '1334px';
            popwp[k].style.width = '750px';
        }
    })();
})();
