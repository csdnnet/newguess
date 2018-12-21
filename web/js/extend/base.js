/**
 * Created by June on 2015/10/28.
 */
/**
 * 基础类*/
(function($,global){
    var xl = {},
        lockClassName = "xl_lock_" + new Date().getTime();
    //默认加锁时的回调函数
    var lockCallback = function(){};
    //默认解锁时的回调函数
    var unlockCallback = function(){};

    /**
     * @description    设置cookie
     * @param {String}  c_name 名字
     * @param {String}  value 值
     * @param {Object}  params 可选参数{
     *        "model":{Boolean} 是否采用默认设置(; domain=.xunlei.com ; path=/);
     *       "expires": {int} cookie 过期毫秒数
			 "path":{String} cookie 可以访问的目录
			 "domain":{String} cookie 域设置
			 "secure":{Boolean} cookie 是否通过安全的 HTTPS来传输
			}
     * @return 无返回值
     * */
    xl.setCookie = function(c_name,value) {
        var sCookie = c_name + '=' + escape(value), // 此处编码不能用其它编码代替，以防不对分号进行编码
            p,etime;
        if (3 === arguments.length) {
            p = arguments[2];
            etime = new Date().getTime();
            etime += p.expires ? p.expires : 0;
            sCookie +=  p.expires ?("; expires=" + new Date(etime).toUTCString()):"";
            sCookie +=  p.path ? ("; path=" + p.path) : (p.model ? "; path=/": "");
            sCookie += p.domain? ("; domain=" + p.domain) : (p.model ?"; domain=.xunlei.com" : "");
            sCookie += p.secure ? ("; secure") : "";
        }
        document.cookie = sCookie;
    };
    /**
     * @description    获取cookie
     * @param {String}  c_name 名字
     * @return {String} cookie的值或空字符串
     * */
    xl.getCookie = function(c_name){
        var reg = new RegExp("\\b"+c_name+"=([^;]*)"),result;
        if (document.cookie.length > 0) {
            result = reg.exec(document.cookie);
            if(result != null){
                return decodeURIComponent(result[1]);
            }
        }
        return "";
    };

    /**
     *  @description   清除所有cookie
     * */
    xl.clearCookie = function(){
        var keys=document.cookie.match(/[^ =;]+(?==)/g);
        if (keys) {
            for (var i = keys.length; i--;){
                document.cookie = keys[i]+'=0;expires=' + new Date(-1).toUTCString();
                document.cookie = keys[i]+'=0;expires=' + new Date(-1).toUTCString()+";path=/;";
                document.cookie = keys[i]+'=0;expires=' + new Date(-1).toUTCString()+";path=/;domain=.xunlei.com";
            }
        }
    };

    /**
     * @description  加锁
     * @param {Object} btn zepto/jquery对象
     * @param {Function} callback [可选]回调函数,null则采用默认的回调函数
     * @return {Boolean}
     * */
    xl.lock = function(btn,callback){
        if(!btn.hasClass(lockClassName)){
            btn.addClass(lockClassName);
            if(callback === null){
                lockCallback.apply(btn);
            }
            if(typeof (callback) === "function"){
                callback.apply(btn);
            }
            return true;
        }
        else{
            return false;
        }
    };
    /**
     * @description  解锁
     * @param {Object} btn zepto/jquery对象
     * @param {Function} callback [可选]回调函数,不写则采用默认的回调函数，不回调请传递null
     * @return {Boolean}
     * */
    xl.unlock = function(btn,callback){
        if(btn.hasClass(lockClassName)){
            btn.removeClass(lockClassName);
            if(callback === null){
                unlockCallback.apply(btn);
            }
            if(typeof (callback) === "function"){
                callback.apply(btn);
            }
            return true;
        }
        else{
            return false;
        }
    };
    /**
     * @description  锁状态
     * @param {Object} btn zepto/jquery对象
     * @return {Boolean}
     * */
    xl.isLock = function(btn){
        return btn.hasClass(lockClassName);
    };

    /**
     * @description  时间格式化
     * @params {String} timestr 时间戳，毫秒
     * @params {Number} type [可选] 默认值为0 ，格式:xxxx年x月x日 HH:MM
     * */
    xl.timeFormat = function(timestr,type){
        var date = new Date(parseInt(timestr)),tmp,fomatStr;
        switch(type){
            case 0:
            default:
                fomatStr = date.getFullYear() + "年" +  (date.getMonth()+1) + "月" + date.getDate() + "日" + " "
                + (((tmp = date.getHours()) && (tmp < 10)) ? ("0" + tmp) : tmp) + ":"
                + (((tmp = date.getMinutes()) && (tmp < 10)) ? ("0" + tmp) : tmp);
        }
        return fomatStr;
    };


    /**
     * @description  图片预加载
     * @params {Array} urlArr 图片的url数组
     * @params {Function} callback 图片加载完毕后的回调函数
     * */
    xl.loadImages = function(urlArr,callback) {
        var img,len = urlArr.length;
        if(!(Object.prototype.toString.call(urlArr) === '[object Array]') || len == 0){
            return;
        }
        for (var i = 0; i < len; i++){
            img = new Image(); //创建一个Image对象，实现图片的预下载
            img.onload = function () { //图片下载完毕时异步调用callback函数。
                undefined != callback ? callback.call(img) : "";//将回调函数的this替换为Image对象
            };
            img.src = urlArr[i];
            if (img.complete) { // 如果图片已经存在于浏览器缓存，直接调用回调函数
                undefined != callback ? callback.call(img) : "";
                return; // 直接返回，不用再处理onload事件
            }
        }
    };

    /**
     * @description  是否是触摸屏设备
     * @param {Object} btn zepto/jquery对象
     * @return {Boolean}
     * */

    xl.isTouchDevice = function() {
        try {
            document.createEvent("TouchEvent");
            return true;
        }
        catch (e) {
            return false;
        }
    };

    /**
     * @description  由于H5页面会把多个页面放在同一张页面上面做，所以浏览器的回退按钮无法实现业务逻辑，扩展一个类，以实现浏览器的前进和后退功能
     *                 不支持history H5特性的浏览器，pushStep仅仅调初始的回调函数，不做浏览器记录处理
     * @params  {Function} 回调函数
     * */
    xl.initStep  = function(callback){
        var index,
            href = location.href;
        var pushStep = function(stepId,single,stateObj,title){
            var obj = {'step':stepId};
            //在一个展示页面中,多次ajax请求，使用single标记来确定是否需要把改步骤加入
            if(true === single && stepId === location.hash){
                return;
            }
            if(stateObj !== undefined){
                obj = $.extend(obj,stateObj);
            }
            history.pushState(obj, title, href + "#" + stepId);
            callback(stepId,obj);
        };
        if(!(typeof(callback) == "function")){
            return {};
        }
        if((index = href.indexOf("#")) && (index > -1)){
            href = href.substring(0,index);
        }
        if (!!(window.history && history.pushState)) {
            window.addEventListener('popstate', function (event) {
                if(event.state) {
                    callback(event.state.step, event.state);
                }

            });
            this.pushStep = pushStep;
        }
        else{
            this.pushStep = function(stepId,params){
                callback(stepId,params);
            };
        }
    };
    /**
     * @description  获取url参数
     * @param {String} name 参数名
     * @return {String} 返回字符串
     * */
    xl.getUrlParam = function(name)
    {
        var reg = new RegExp("(^|&)"+ name +"=([^&]*)(&|$)"),
            r = window.location.search.substr(1).match(reg);
        if (null != r) {
            return decodeURIComponent(r[2]);
        }
        else{
            return null;
        }

    };
    /************* exports ******************************/
    if ( typeof module === "object" && typeof module.exports === "object" ) { // nodejs
        module.exports = xl;
    } else if ( typeof define === "function" && define.amd ) { // AMD, requiejs
        define( function() {return xl;} );
    } else if ( typeof define === "function" && define.cmd){ // CMD, seajs
        define( function() {return xl;} );
    }else {
        var old_xl=global.xl;
        xl.noConflict = function() {global.xl = old_xl; return xl;};
        global.xl = xl;
    }
})((typeof jQuery !==  "undefined"? jQuery:Zepto),(typeof window !== "undefined" ? window : global));