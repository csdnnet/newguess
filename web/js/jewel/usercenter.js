(function () {
    /*配置信息*/
    var gamename = 'mineraward';
    var interfaceDebug = (isDev ? '?debug=1' : '');
    var config = {
        getWithdraw: "/" + gamename + "/jewel/withdraw" + interfaceDebug, //提现
        getUserInfo: "/" + gamename + "/jewel/get-userinfo" + interfaceDebug, //用户信息
        getHistory: "/" + gamename + "/jewel/history" + interfaceDebug, //开奖历史
        getUserHistory: "/" + gamename + "/jewel/user-history" + interfaceDebug, //用户投入历史
        getUserShared: "/" + gamename + "/jewel/shared-history" + interfaceDebug, //用户邀请历史
        getUserDelShared: "/" + gamename + "/jewel/shared-detail-history" + interfaceDebug, //用户邀请历史详情
        crc16: "/" + gamename + "/jewel/crc16" + interfaceDebug,
    };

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
                self.$http.post(config.getUserInfo, {
                }, { emulateJSON: true })
                    .then(function (ret) {
                        var data = ret.body.data;
                        switch (ret.body.r) {
                            case 0:
                                var nickname = data.nickname, avator = data.headimg, userid = data.userid;
                                self.nickname = nickname+"(ID:"+userid+")";
                                if (avator) self.avator = avator;
                                break;
                            default:
                                break;
                        }
                    }, function (err) {
                        console.log(err);
                    });
            },
            /*错误提示框*/
            popTip: function (msg) {
                this.textTippop = msg;
                this.isShowTipPop = true;
            },
            withdraw: function () {
                var self = this;
                var value = this.$refs.withdrawnumber.value;
                if (value > 0 && !self.iswithdrawing && (self.iswithdrawing = true)) {
                    //提现
                    self.$http.post(config.getWithdraw, {
                        crypto: value
                    }, { emulateJSON: true })
                        .then(function (ret) {
                            var data = ret.body.data;
                            switch (ret.body.r) {
                                case 0:
                                    self.popTip('提现' + value + 'GXC成功');
                                    self.isShowWithdrawPop = false;
                                    break;
                                default:
                                    self.popTip(ret.body.rd);
                            }
                            self.iswithdrawing = false;
                        }, function (err) {
                            self.popTip(err);
                            self.iswithdrawing = false;
                        });
                }
            },
            getUserHistory: function () {
                var self = this;
                self.$http.post(config.getUserHistory, {
                }, { emulateJSON: true })
                    .then(function (ret) {
                        var data = ret.body.data;
                        switch (ret.body.r) {
                            case 0:
                                // self.renderUserHistory(data.history);
                                self.userHistory = data.history;
                                break;
                            default:
                        }
                    },
                    function (err) {
                    });
            },
            getUserShared: function () {
                var self = this;
                self.$http.post(config.getUserShared, {
                }, { emulateJSON: true })
                    .then(function (ret) {
                        var data = ret.body.data;
                        switch (ret.body.r) {
                            case 0:
                                self.userShared = data.history;
                                break;
                            default:
                        }
                    }, function (err) {
                    });
            },
            getHistory: function () {
                var self = this;
                self.$http.post(config.getHistory, {
                }, { emulateJSON: true })
                    .then(function (ret) {
                        var data = ret.body.data;
                        switch (ret.body.r) {
                            case 0:
                                self.history = data.history;
                                break;
                            default:
                        }
                    }, function (err) {
                    });
            },
            verify: function () {
                var value = this.$refs.inputHash.value;
                var self = this;
                if (value) {
                    if (value.toString().length <= 70) {
                        var res = getCrc16(value.toString())
                        self.popTip(res);
                    } else {
                        self.popTip('您输入的hash值过长');
                    }
                }
            },
            showSharedPop: function () {
                this.isShowSharedPop = true;
                this.getUserShared();
            },
            showUserHistoryPop: function () {
                this.isShowUserHistoryPop = true;
                this.getUserHistory();
            },
            showHistoryPop: function () {
                this.isShowHistoryPop = true;
                this.getHistory();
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
            // renderHistory: function (data) {
            //     var _html = '';
            //     for (var i = 0, len = data.length, locked_bock, settlement_block, reid; i < len; i++) {
            //         reid = parseInt(data[i].resultboxid);
            //         if (parseInt(data[i].roundid) * parseInt(data[i].turnid) > 1) {
            //             locked_bock = $.parseJSON(data[i].locked_block);
            //             settlement_block = $.parseJSON(data[i].settlement_block);
            //             _html += '<tr>' +
            //                 '<td class="row-cell-x">' + data[i].roundid + '</td>' +
            //                 '<td class="row-cell-x">' + data[i].turnid + '</td>' +
            //                 '<td class="row-cell-x">' + (data[i].status === -1 ? "未开始" : (data[i].status === 0 ? "进行中" : (data[i].status === 1 ? "结算中" : "已结束"))) + '</td>' +
            //                 '<td class="row-cell-x">' + (reid === 1 ? "铁矿" : (reid === 2 ? "银矿" : (reid === 3 ? "金矿" : (reid === 4 ? "钻石" : "")))) + '</td>' +
            //                 '<td class="row-cell-x">' + formatDateTime(parseInt(data[i].start) * 1000) + '</td>' +
            //                 '<td class="row-cell-x">' + "Block Id:<a href='https://block.gxb.io/?from=singlemessage&isappinstalled=1#/block/" + locked_bock.blockId + "'>" + locked_bock.blockId + "</a>   Block Hash:" + locked_bock.blockHash + "    Block Time:" + formatDateTime(parseInt(locked_bock.blockTime) * 1000) + '</td>' +
            //                 '<td class="row-cell-x">' + formatDateTime(parseInt(data[i].settletime) * 1000) + '</td>' +
            //                 '<td class="row-cell-x">' + "Block Id:<a href='https://block.gxb.io/?from=singlemessage&isappinstalled=1#/block/" + locked_bock.blockId + "'>" + settlement_block.blockId + "</a>   Block Hash:" + settlement_block.blockHash + "    Block Time:" + formatDateTime(parseInt(settlement_block.blockTime) * 1000) + '</td>' +
            //                 '<td class="row-cell-x">' + data[i].resultmul + '</td>' +
            //                 '<td class="row-cell-x">' + formatDateTime(parseInt(data[i].overtime) * 1000) + '</td>' +
            //                 '</tr>';
            //         }

            //     }
            //     $('#table_history').html(_html);
            // },


            // renderUserShared: function (data) {
            //     var _html = '';
            //     for (var i = 0, len = data.length; i < len; i++) {
            //         _html += '<tr>' +
            //             '<td class="row-cell">' + data[i].userid + '</td>' +
            //             '<td class="row-cell">' + data[i].nickname + '</td>' +
            //             '<td class="row-cell">' + parseFloat(data[i].sharedaward).toFixed(2) + '</td>' +
            //             '</tr>';
            //     }
            //     $('#table_shared').html(_html);
            // },

            // renderUserHistory: function (data) {
            //     var _html = '';
            //     for (var i = 0, len = data.length, box1, box2, box3, box4; i < len; i++) {
            //         box1 = parseFloat(data[i].box1) || 0;
            //         box2 = parseFloat(data[i].box2) || 0;
            //         box3 = parseFloat(data[i].box3) || 0;
            //         box4 = parseFloat(data[i].box4) || 0;
            //         _html += '<tr>' +
            //             '<td class="row-cell">' + formatDateTime(parseInt(data[i].ctime) * 1000) + '</td>' +
            //             '<td class="row-cell">' + (box1).toFixed(2) + '</td>' +
            //             '<td class="row-cell">' + (box2).toFixed(2) + '</td>' +
            //             '<td class="row-cell">' + (box3).toFixed(2) + '</td>' +
            //             '<td class="row-cell">' + (box4).toFixed(2) + '</td>' +
            //             '<td class="row-cell">' + (data[i].status >= 2 ? '已开奖' : (data[i].status == 1 ? '开奖中' : '待开奖')) + '</td>' +
            //             '<td class="row-cell">' + parseFloat(data[i].income).toFixed(2) + '</td>' +
            //             '</tr>';
            //     }
            //     $('#table_userHistory').html(_html);
            // },
        }
    });

    function getCrc16(input) {
        var crc_table = [
            0x0, 0x1021, 0x2042, 0x3063, 0x4084, 0x50a5, 0x60c6, 0x70e7,
            0x8108, 0x9129, 0xa14a, 0xb16b, 0xc18c, 0xd1ad, 0xe1ce, 0xf1ef,
            0x1231, 0x210, 0x3273, 0x2252, 0x52b5, 0x4294, 0x72f7, 0x62d6,
            0x9339, 0x8318, 0xb37b, 0xa35a, 0xd3bd, 0xc39c, 0xf3ff, 0xe3de,
            0x2462, 0x3443, 0x420, 0x1401, 0x64e6, 0x74c7, 0x44a4, 0x5485,
            0xa56a, 0xb54b, 0x8528, 0x9509, 0xe5ee, 0xf5cf, 0xc5ac, 0xd58d,
            0x3653, 0x2672, 0x1611, 0x630, 0x76d7, 0x66f6, 0x5695, 0x46b4,
            0xb75b, 0xa77a, 0x9719, 0x8738, 0xf7df, 0xe7fe, 0xd79d, 0xc7bc,
            0x48c4, 0x58e5, 0x6886, 0x78a7, 0x840, 0x1861, 0x2802, 0x3823,
            0xc9cc, 0xd9ed, 0xe98e, 0xf9af, 0x8948, 0x9969, 0xa90a, 0xb92b,
            0x5af5, 0x4ad4, 0x7ab7, 0x6a96, 0x1a71, 0xa50, 0x3a33, 0x2a12,
            0xdbfd, 0xcbdc, 0xfbbf, 0xeb9e, 0x9b79, 0x8b58, 0xbb3b, 0xab1a,
            0x6ca6, 0x7c87, 0x4ce4, 0x5cc5, 0x2c22, 0x3c03, 0xc60, 0x1c41,
            0xedae, 0xfd8f, 0xcdec, 0xddcd, 0xad2a, 0xbd0b, 0x8d68, 0x9d49,
            0x7e97, 0x6eb6, 0x5ed5, 0x4ef4, 0x3e13, 0x2e32, 0x1e51, 0xe70,
            0xff9f, 0xefbe, 0xdfdd, 0xcffc, 0xbf1b, 0xaf3a, 0x9f59, 0x8f78,
            0x9188, 0x81a9, 0xb1ca, 0xa1eb, 0xd10c, 0xc12d, 0xf14e, 0xe16f,
            0x1080, 0xa1, 0x30c2, 0x20e3, 0x5004, 0x4025, 0x7046, 0x6067,
            0x83b9, 0x9398, 0xa3fb, 0xb3da, 0xc33d, 0xd31c, 0xe37f, 0xf35e,
            0x2b1, 0x1290, 0x22f3, 0x32d2, 0x4235, 0x5214, 0x6277, 0x7256,
            0xb5ea, 0xa5cb, 0x95a8, 0x8589, 0xf56e, 0xe54f, 0xd52c, 0xc50d,
            0x34e2, 0x24c3, 0x14a0, 0x481, 0x7466, 0x6447, 0x5424, 0x4405,
            0xa7db, 0xb7fa, 0x8799, 0x97b8, 0xe75f, 0xf77e, 0xc71d, 0xd73c,
            0x26d3, 0x36f2, 0x691, 0x16b0, 0x6657, 0x7676, 0x4615, 0x5634,
            0xd94c, 0xc96d, 0xf90e, 0xe92f, 0x99c8, 0x89e9, 0xb98a, 0xa9ab,
            0x5844, 0x4865, 0x7806, 0x6827, 0x18c0, 0x8e1, 0x3882, 0x28a3,
            0xcb7d, 0xdb5c, 0xeb3f, 0xfb1e, 0x8bf9, 0x9bd8, 0xabbb, 0xbb9a,
            0x4a75, 0x5a54, 0x6a37, 0x7a16, 0xaf1, 0x1ad0, 0x2ab3, 0x3a92,
            0xfd2e, 0xed0f, 0xdd6c, 0xcd4d, 0xbdaa, 0xad8b, 0x9de8, 0x8dc9,
            0x7c26, 0x6c07, 0x5c64, 0x4c45, 0x3ca2, 0x2c83, 0x1ce0, 0xcc1,
            0xef1f, 0xff3e, 0xcf5d, 0xdf7c, 0xaf9b, 0xbfba, 0x8fd9, 0x9ff8,
            0x6e17, 0x7e36, 0x4e55, 0x5e74, 0x2e93, 0x3eb2, 0xed1, 0x1ef0];
        var crc = 0x0000;
        for (var i = 0; i < input.length; i++) {
            crc = crc_table[((crc >> 8) ^ input[i].charCodeAt())] ^ ((crc << 8) & 0x00FFFF);
        }
        return crc;
    }

    // var userDetailShared = {
    //     getUserDetailShared: function (user_id) {
    //         $.ajax({
    //             url: config.getUserDelShared,
    //             type: "post",
    //             dataType: "json",
    //             data: { userid: user_id },
    //             success: function (ret) {
    //                 var data = ret.data;
    //                 switch (ret.r) {
    //                     case 0:
    //                         userShared.renderUserDetailShared(data.history);
    //                         break;
    //                     default:
    //                 }
    //             },
    //             error: function (err) {
    //             }
    //         });
    //     },
    //     renderUserDetailShared: function (data) {
    //         var _html = '';
    //         for (var i = 0, len = data.length; i < len; i++) {
    //             _html += '<tr>' +
    //                 '<td class="row-cell">' + data[i].roundid + '</td>' +
    //                 '<td class="row-cell">' + data[i].turnid + '</td>' +
    //                 '<td class="row-cell">' + parseFloat(data[i].cost).toFixed(2) + '</td>' +
    //                 '<td class="row-cell">' + (box4).toFixed(2) + '</td>' +
    //                 '<td class="row-cell">' + data[i].userid + '</td>' +
    //                 '<td class="row-cell">' + formatDateTime(parseInt(data[i].ctime) * 1000) + '</td>' +
    //                 '</tr>';
    //         }
    //         $('#table_shared').html(_html);
    //     },
    // };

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
