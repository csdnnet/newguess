(function (window, undefined) {
    'use strict';
    window.onload = function () {
        /*配置信息*/
        var ua = navigator.userAgent.toLowerCase(),
            gamename = 'luckyeosminer';
        var interfaceDebug = (isDev ? '?debug=1' : '');
        var oInterface = {
            getVoucherList: "/" + gamename + "/voucher/list" + interfaceDebug, //代金券列表
        };

        var mainCon = new Vue({
            el: '#coupon',
            data: {
                /** [pop isvisible] */
                isShowMain: false,
                isShowLoadingDiv: true,

                voucherList: [],
                statusConfig: {
                    0: '去使用',
                    1: '已使用',
                    2: '已过期'
                },
            },
            created: function () {
                this.isShowMain = true;
                this.isShowLoadingDiv = false;
                this.getVoucherList();
            },
            computed: {
            },
            watch: {
            },
            filters: {
            },
            methods: {
                getVoucherList: function () {
                    var self = this;
                    this.$http.post(oInterface.getVoucherList, {
                    }, { emulateJSON: true })
                        .then(function (ret) {
                            var data = ret.body.data;
                            switch (ret.body.r) {
                                case 0:
                                    self.voucherList = data.list;
                                    break;
                                default:
                                    console.log(ret.body.rd);
                            }
                        }, function (err) {
                            console.log(err);
                        });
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
                goGame: function () {
                    location.href = '/mineraward/jewel/gemquiz' + (isDev ? '?debug=1' : '');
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

            for (var i = 0, a = document.getElementsByTagName('a'), aLen = a.length; i < aLen; i++) {
                a[i].addEventListener('touchstart', function () { }, false);
            }
        })();
    };
})(window);
