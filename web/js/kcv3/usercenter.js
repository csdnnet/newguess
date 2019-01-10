(function () {
    /*配置信息*/
    var gamename = 'mineraward';
    var interfaceDebug = (isDev ? '?debug=1' : '');
    var config = {
        getWithdraw: "/" + gamename + "/jewel/withdraw" + interfaceDebug, //提现
        getUserInfo: "/" + gamename + "/jewel/get-userinfo" + interfaceDebug, //用户信息
        getHistory: "/" + gamename + "/jewel/history" + interfaceDebug, //开奖历史
        getUserHistory: "/" + gamename + "/jewel/user-history" + interfaceDebug, //用户投注历史
        getUserShared: "/" + gamename + "/jewel/shared-history" + interfaceDebug, //用户邀请历史
        getUserDelShared: "/" + gamename + "/jewel/shared-detail-history" + interfaceDebug, //用户邀请历史详情
        crc16: "/" + gamename + "/jewel/crc16" + interfaceDebug,
    };

    var mainCon = new Vue({
        el: '#usercenter',
        data: {
            nickname: '',
            avator: '/img/kcv3/usercenter/per_avatar.png',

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
                                var nickname = data.nickname, avator = data.headimg;
                                self.nickname = nickname;
                                if (avator) self.avator = avator;;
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
                this.textTippop = msg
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
                                    self.popTip(ret.rd);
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
                    crypto: value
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
                                self.history = data.history
                                break;
                            default:
                        }
                    }, function (err) {
                    });
            },
            verify: function () {
                var value = this.$refs.inputHash.value;
                if (value) {
                    if (value.toString().length <= 70) {
                        var self = this;
                        self.$http.post(config.crc16, {
                            hash: value.toString()
                        }, { emulateJSON: true })
                            .then(function (ret) {
                                var data = ret.body.data;
                                switch (ret.body.r) {
                                    case 0:
                                        self.popTip(data.crc16);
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
