/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

(function($, undefined) {
    'use strict';
    var oInterface = {
        dotask: '/guess/dotask',
        gettaskaward: '/guess/taskgetgold',
        report: '/report/collectpv',
    };

    var $dom = {
        div_poperror: $('#div_poperror'),
        div_getgoldani: $('#div_getgoldani'),
        p_errortitles: $('#p_errortitles'),
        p_errorcons: $('#p_errorcons'),
        a_closepoperr: $('.a_closepoperr'),
        a_getwbgold: $('#a_getwbgold'),
        em_getgoldaninum: $('#em_getgoldaninum'),
    };

    var oConfig = {
        otimeout: {
            goldani: null,
        },
    };

    var report = function(ch) {
        var data = {};
        data.ch = ch;
        $.ajax({
            url: oInterface.report,
            type: 'post',
            data: data,
            dataType: 'json',
        });
    };


    //获得任务奖励
    var getTaskAward = function(taskid) {
        var data = {}, award;
        taskid = parseInt(taskid);
        data.taskid = taskid;
        $.ajax({
            url: oInterface.gettaskaward,
            type: 'post',
            data: data,
            dataType: 'json',
            success: function(res) {
                if (res.iRet === 0) {
                    renderGoldani(500);
                } else {
                    errorPops('温馨提示', res.sMsg);
                }
            },
        });
    };

    //完成任务
    var doTask = function(taskid, fun) {
        var data = {}, award;
        data.taskid = taskid;
        $.ajax({
            url: oInterface.dotask,
            type: 'post',
            data: data,
            timeout: 400000,
            dataType: 'json',
        });
    };

    var renderGoldani = function(goldnum) {
        clearTimeout(oConfig.otimeout.goldani);
        $dom.div_getgoldani.hide();
        $dom.em_getgoldaninum.text('+' + goldnum);
        $dom.div_getgoldani.show();
        oConfig.otimeout.goldani = setTimeout(function() {
            $dom.div_getgoldani.hide();
        }, 1000);
    };

    var errorPops = function(title, msg) {
        title = title || '';
        msg = msg || '';
        $dom.p_errortitles.html(title);
        $dom.p_errorcons.html(msg);
        $dom.div_poperror.show();
    }
    ;
    (function() {
        // init
        report(1011);
        doTask(11);

        $dom.a_getwbgold.on('click', function() {
            if ($('#input_wbcode').val() == 2660) {
                getTaskAward(11);
            } else {
                $('#input_wbcode').val('邀请码不正确');
            }
        });

        $dom.a_closepoperr.on('click', function() {
            $dom.div_poperror.hide();
        });
    })();
}
)($);