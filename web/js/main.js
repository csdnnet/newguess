(function (window, undefined) {
    'use strict';
    /*配置信息*/
    var ua = navigator.userAgent.toLowerCase();
    var interfaceDebug = (isDev ? '?debug=1' : '');

    var mainCon = new Vue({
        el: '#guess',
        data: {
            /** [game data] */

            isShowChooseLang: false,
        },
        created: function () {

            Vue.http.options.timeout = 5000;
        },
        mounted: function () {

        },
        computed: {
        },
        watch: {
        },
        filters: {
        },
        methods: {
            changelang: function () {
                if (lang == 'en') {
                    location.href = '/site/index?lang=zh-CN';
                } else {
                    location.href = '/site/index?lang=en';
                }
            },
        }
    });

    (function initHtml() {
        for (var i = 0, a = document.getElementsByTagName('a'), aLen = a.length; i < aLen; i++) {
            a[i].addEventListener('touchstart', function () { }, false);
        }

        document.addEventListener('visibilitychange', function () { //浏览器切换事件
            if (document.visibilityState != 'hidden') { //状态判断
            }
        });
    })();

    function genFloat(number) {
        return Math.floor(parseFloat(number) * 10000) / 10000;
    }
})(window);

