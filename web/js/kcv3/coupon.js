(function (window, undefined) {
    'use strict';
    window.onload = function () {
        /*配置信息*/
        var ua = navigator.userAgent.toLowerCase(),
            gamename = 'mineraward';
        var interfaceDebug = (isDev?'?debug=1':'');
        var oInterface = {
            reset: "/" + gamename + "/jewel/reset" + interfaceDebug, //重置下注接口
        };



        var mainCon = new Vue({
            el: '#guess',
            data: {
                /** [pop isvisible] */
                isShowMain: false,
                isShowLoadingDiv: true,
            },
            created: function () {
                this.isShowMain = true;
                this.isShowLoadingDiv = false;
            },
            computed: {
            },
            watch: {
            },
            filters: {
            },
            methods: {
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
