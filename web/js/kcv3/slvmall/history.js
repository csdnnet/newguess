
(
    function(){
    	// 设置缩放
	    var zoom = $(window).width() / 540;
	    var winH = $(window).height();

	    $('div.exc').css({
            "display": "-webkit-box",
	    	"-webkit-transform-origin": "top left",
	        "-webkit-transform": "scale(" + zoom + ")",
	        "height":winH / zoom
	    });

        $('div.g-popwp').css({
            "-webkit-transform-origin": "left top",
            "-webkit-transform": "scale(" + zoom + ")",
            "height":winH / zoom
        }).show();

	}
)();

$(function(){
    var oPop = $('.g-pop'),// 弹窗
        oTips = oPop.eq(1),//信息提示窗口
        oTipsTxt = oTips.find('.exc-pop-txt'),
        oSub = oPop.eq(0),//表单
        oInput = oPop.eq(2).find('b'),//复制框
        oCard = oInput.eq(0),//卡号
        oPass = oInput.eq(1),//密码
        oLoading = oPop.eq(4),
        oSubBtn = oSub.find('.g-popbtn > a'),
        oSubDtl = oSub.find('.exc-form > .exc-inp > input, .exc-form > .exc-inp > textarea'),
        oSec = $('section'),//记录窗体
        oSecUl = oSec.find('ul'),
        oTabs = $('nav > a');//导航tab

    //*****************************************************//
    //关闭本窗口
    $('._cls').on('tap', function(){
        $(this).parent().parent().parent().parent().hide();
    });
    $('.g-close').on('tap', function(){
        $(this).parent().parent().parent().hide();
        if($(this).hasClass('_sub')){
            //清除提交弹窗
            $('.btn-sml-2').removeClass('_act');
        }
    });

    oPop.eq(2).find('._rule').on('tap', function(){
        oPop.eq(5).show();
    });

    //tab切换
    oTabs.on('tap', function(){
        oTabs.removeClass('on');
        $(this).addClass('on');
        oSecUl.hide().eq($(this).index()).show();
    });

    //静默拉取
    oSecUl.on('touchstart',function(){
        if($(this).height() - oSec.scrollTop() <= oSec.height()){
            if(!$(this).hasClass('_lock')){
                getList({type: $(this).index()+1, page: $(this).data('pg')||0}, $(this));
            }
        }
    });

    //提交领奖信息
    oSubBtn.on('tap', function(){
        if($(this).hasClass('btn-1')){
            var sInput = [oSubDtl.eq(0).val().trim(), oSubDtl.eq(1).val().trim(), oSubDtl.eq(2).val().trim()];
            if(sInput[0] && sInput[1] && sInput[2]){
                postMsg({
                        exchange_id: $(this).data('exid'),
                        usrname: sInput[0],
                        phone: sInput[1],
                        address: sInput[2]
                    });
            }else{
                showTips('请填写全部信息。', '', 'f25');
            }
        }else{
            oSub.hide();
        }
    });

    //**********************************************************//
    //展示错误提示
    //cls => f25 font-siz 25px；
    function showTips(head, body, cls){
        oTipsTxt.html('<h1 class="' + cls + '">' + head + '</h1> <p>' + body + '</p>');
        oTips.show();
    }

    //loading 弹窗
    function showLoading(txt){
        oLoading.find('.g-pop-loading').html(txt + '<span>.</span><span>.</span><span>.</span>');
        oLoading.show();
    }

    //领奖图片更新
    function changeMsg(obj){
        var oParent = obj.parent().find('img');
        oSub.find('.exc-pop-prize-pic > img').attr({'src': oParent.attr('src'),'alt': oParent.attr('alt')});
        oSub.find('.exc-pop-prize > h2').text(oParent.attr('alt'));
    }

    //奖品记录查询
    //由tab点击生成的拉取需要 loading //undo
    function getList(msg, obj){
        // showLoading('拉取中，请稍后');
        obj.addClass('_lock');
        $.ajax({
            url: './?r=app/shoppingmall/pdclist',
            type: 'POST',
            dataType: 'json',
            data: msg,
            success: function(data){
                if(data.r == 0){
                    for (var i = 0; i < data.list.length; i++) {
                       obj.append(genList(msg.type==3 ? 'img' : 'txt', data.list[i]));
                    }

                    //拷贝按钮
                    $('.btn-sml-1').on('tap', function(){
                        oPass.text($(this).attr('data-code'));
                        var sCard = $(this).attr('data-card')||'';
                        if(sCard && sCard != 'undefined') {
                            oCard.text(sCard).parent().show();
                        }else{
                            oCard.parent().hide();
                        }
                        oPop.eq(2).show();
                    });

                    $('.btn-sml-2').off()
                    .on('tap', function(){
                        $(this).addClass('_act');
                        changeMsg($(this));
                        oSubBtn.attr({
                            'class': 'btn btn-1',
                            'data-exid': $(this).data('exid')
                        }).text('提 交');
                        oSubDtl.removeAttr('readonly');
                        oSub.show();
                    });
                    $('.btn-sml-3').off()
                    .on('tap', function(){
                        changeMsg($(this));
                        oSubBtn.attr('class', 'btn btn-2').text('关 闭');
                        oSubDtl.attr('readonly', 'readonly');
                        getMsg({exchange_id: $(this).data('exid')}, oSub);
                    });
                    if(data.next > 0){
                        obj.attr('data-pg', data.next);
                        obj.removeClass('_lock');
                    }
                }else{
                    obj.removeClass('_lock');
                    showTips(data.rd, '', 'f25');
                }
                if(msg.type == 1 && msg.page == 0) {
                    oLoading.hide();
                }
            },
            error: function(){
                if(msg.type == 1 && msg.page == 0){
                    showTips('网络繁忙，请稍后再试。', '', 'f25');
                }
                obj.removeClass('_lock');
                oLoading.hide();
            }
        });
    }

    //记录列表
    function genList(type, msg){
        var aDate = ['', ''];
    	if(msg && msg.hasOwnProperty('gtime')){
            aDate = msg.gtime.match(/\d{1,4}[:年]\d{1,2}[:月]\d{1,2}日?/g) || ['' ,''];
        }
        switch (type) {
            case 'txt':
                return '<li> <div class="txtbox"> <time>' + aDate[0] + '<span>' + aDate[1] + '</span></time> <p> <span>' + msg.name + '</span> </p> </div> <a data-code ="' + msg.code + '" data-card="' + msg.cardid + '"" class="btn-sml-1">查 看</a> </li>';
                break;
            case 'img':
                return '<li' + (msg.is_commit==0 ? '' : ' class="overdue"') + '> <div class="txtbox txtbox-2"> <div class="listpro"> <img src="' + (msg.pic ? ('/img/kcv3/slvmall/' + msg.pic) :'') + '" alt="' + msg.name + '"> <h1>' + msg.name + '</h1> </div> <time>' + aDate[0] + '<span>' + aDate[1] + '</span></time> </div>' + (msg.is_commit==0 ? '<a data-exid="' + msg.exchange_id + '"class="btn-sml-2">领 取</a>': '<i class="i-exchanged">已兑换</i> <a data-exid="' + msg.exchange_id + '"class="btn-sml-3">查 看</a>') + '</li>';
                break;
        }

    }

    //查询实物奖品领奖作息
    function getMsg(msg){
        showLoading('查询中，请稍后');
        $.ajax({
            url: './?r=app/shoppingmall/query_pdcinfo',
            type: 'POST',
            dataType: 'json',
            data: msg,
            success: function(data){
                if(data.r == 0){
                    oSubDtl.eq(0).val(data.list.usrname||'');
                    oSubDtl.eq(1).val(data.list.phone||'');
                    oSubDtl.eq(2).val(data.list.address||'');
                    oSub.find('.exc-pop-prize-pic > img').attr({'src': (data.pic ? '/img/kcv3/slvmall/' + data.pic : ''),'alt': data.name});
                    oSub.find('.exc-pop-prize > h2').text(data.name);
                    oSub.show();
                }else{
                    showTips(data.rd, '', 'f25');
                }
                oLoading.hide();
            },
            error: function(){
                showTips('网络繁忙，请稍后再试。', '', 'f25');
                oLoading.hide();
            }
        });
    }

    //提交实物奖品信息
    function postMsg(msg){
        showLoading('提交中，请稍后');
        $.ajax({
            url: './?r=app/shoppingmall/commit_pdcinfo',
            type: 'POST',
            dataType: 'json',
            data: msg,
            success: function(data){
                if(data.r == 0){
                    $('._act').off()
                    .on('tap', function(){
                        oSubBtn.attr('class', 'btn btn-2').text('关 闭');
                        oSubDtl.attr('readonly', 'readonly');
                        getMsg({exchange_id: $(this).data('exid')}, oSub);
                    })
                    .attr('class', 'btn-sml-3').text('查 看')
                    .before('<i class="i-exchanged">已兑换</i>')
                    .parent().addClass('overdue');
                    oSub.hide();
                    oPop.eq(3).show();
                }else{
                    showTips(data.rd, '', 'f25');
                }
                oLoading.hide();
            },
            error: function(){
                showTips('网络繁忙，请稍后再试。', '', 'f25');
                oLoading.hide();
            }
        });
    }

    //终端互动
    function setApp(){
        $('body').append('<iframe src="crystalcmd://settitle/?title=奖品记录" style="display:none;"/>');

        window.common = {
            action: {
                slideBack: function() {
                    var url = location.href,
                        menu = url.indexOf('&menu=') !== -1 ? url.slice(url.indexOf('&menu=') + 6) : '';
                    location.href = menu ? menu : 'crystalcmd://closeWebview/';
                }
            }
        };
    }

    //**********************************//
    // 拉取三个tab 的信息
    getList({type: 1, page: 0}, oSecUl.eq(0));
    getList({type: 2, page: 0}, oSecUl.eq(1));
    getList({type: 3, page: 0}, oSecUl.eq(2));

    setApp();
    // 底部返回按钮
    var sUrl = location.href;
    if(sUrl.indexOf('&menu=')){
        $('.botbtn > a').attr('href', sUrl.slice(sUrl.indexOf('&menu=') + 6));
    }


});
