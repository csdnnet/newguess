(
	function(){
		// 设置缩放
	    var zoom = $(window).width() / 540;
	    var winH = $(window).height();

	    $('div.color-quiz').css({
	    	"-webkit-transform-origin": "top left",
	        "-webkit-transform": "scale(" + zoom + ")",
	        "height":winH / zoom
	    }).css('display', '-webkit-box;');

	    $('div.g-popwp').css({
	        "-webkit-transform-origin": "left top",
	        "-webkit-transform": "scale(" + zoom + ")",
	        "height":winH / zoom
	    }).show();
	}
)();

$(function() {
    var ocqBox = $('.cqbox'),// 各种集合页
	    oAnsList = ocqBox.eq(0),// 挑战列表页
	    oAnsListEmpty = oAnsList.find('.cq-none'),
	    oAnsListMo = oAnsList.find('.load-more'),// more
	    oQuesList = ocqBox.eq(1),// 出题页
	    oRecList = ocqBox.eq(2),// 记录页
	    oRecEmpty = oRecList.find('.cq-none'),// 无记录
	    oAns = ocqBox.eq(3),// 答题页面
	    oAnsExit = oAns.find('.btn-cq-negative');// 离开按钮
	var oRec = $('.cq-rec-tab > a'), // 记录tab
	    oAnsRec = $('.cq-rec-clist'), // 挑战记录
        oAnsRecMo = oAnsRec.find('.load-more'),// more
	    oQuesRec = $('.cq-rec-qlistbox'), // 出题记录
	    oQuesRecMo = oQuesRec.find('.load-more');// more
    var oCalc = $('.btn-cq-calc'),// 投注数值按钮
	    oAnsLog = oAns.find('.cq-answer-txt');// 提示框
    var oPop = $('.g-pop'), // 弹窗
        oLoading = oPop.eq(0),// loading
        oErrM = oPop.eq(1),// 居中弹窗
        oErrMText = oErrM.find('.g-pop-txt'),
        oErrMBtn = oErrM.find('.btn'),
        oExit = oPop.eq(2),// 离开弹窗
        oExitC = oExit.find('.btn-2'),
        oExitE = oExit.find('.btn-1'),
        oLockLoading = oPop.eq(3),// 加锁 loading
        oLockLoadingText = oLockLoading.find('.g-pop-loading'),
        oPub = oPop.eq(4),// 发布弹窗，双按钮
        oPubE = oPub.find('.btn-2'),
        oPubC = oPub.find('.btn-1'),
        oPubText = oPub.find('.ctr'),
        oChg = oPop.eq(5),// 答题弹窗，双按钮
        oChgE = oChg.find('.btn-2'),
        oChgC = oChg.find('.btn-1'),
        oChgText = oChg.find('.g-pop-txt-checkbox > p').eq(0),
        oCheck = $('#tip');//二次确认选择框;

	//*******************************************//
    //获得cookie
    function getCookie(name){
        var reg = new RegExp("(?:^|)" + name + "=([^;]*)(?:;|$)", "gi");
        if(reg.test(document.cookie)){
            return decodeURIComponent(RegExp['$1']);
        }else{
            return null;
        }
    }

    //设置cookie
    function setCookie(name, value, day) {
        var today = nowDate = new Date();
        if (day) {
            nowDate.setTime(today.getTime() + 1000 * 60 * 60 * 24 * day);
        } else {
            nowDate.setHours(23);
            nowDate.setMinutes(59);
            nowDate.setSeconds(59);
        }

        document.cookie = name + "=" + escape(value) + "; expires=" + nowDate.toUTCString() + "; path=/";
    }

    //删除cookie
    function delCookie(name) {
        var nowDate = new Date();
        nowDate.setTime(nowDate.getTime() -1);
        document.cookie = name + "=''; expires=" + nowDate.toGMTString() +  "; path=/";
    }

	//展示错误提示
	//cls => ctr 居中；cq-pop-p30 左对齐
	function showErr(txt, type, cls){
		oErrMBtn.attr('data-fg', type);
    	oErrMText.html('<p class="' + cls + '">' + txt + '</p>');
    	oErrM.show();
	}

	//展示加锁 loading 提示
	function showLockLoading(txt){
		oLockLoadingText.html('正在' + txt + '，请稍等<span>.</span><span>.</span><span>.</span>');
		oLockLoading.show();
	}

    // 选木棒颜色，抽离
    function setColor(obj){
	    // 选择木棒
	    obj.find('.i-stick').on('tap', function(){
	    	// change color of brush by stick
	    	var sColor = $(this).attr('class').replace(/\s*i-stick-*[on]*\s*/g, '');
	    	if(sColor){
	    		obj.find('.i-brush').removeClass('i-brush-on');
	    		obj.find('.i-brush-' + sColor).addClass('i-brush-on');
	    	}else{
	    		obj.find('.i-brush').removeClass('i-brush-on');
	    	}

	    	// change hithlight of stick
	    	obj.find('.i-stick').removeClass('i-stick-on');
	    	$(this).addClass('i-stick-on');

	    	// change position of triangle
	    	var iInd = $(this).index()+1;
	    	obj.find('.cq-brush').attr('class', 'cq-brush cq-brush-' + iInd);
	    });

	    // 选择颜色
	    obj.find('.i-brush').on('tap', function(){
	    	// change highlight of brush
	    	obj.find('.i-brush').removeClass('i-brush-on');
	    	$(this).addClass('i-brush-on');

	    	// change color of stick by brush
	    	var sColor = $(this).attr('class').replace(/\s*i-brush-*[on]*\s*/g, '');
	    	obj.find('.i-stick-on').attr('class', 'i-stick i-stick-' + sColor + ' i-stick-on');
	    	obj.find('.btn-cq-positive').attr('data-c' + obj.find('.i-stick-on').index(), formatColor(sColor));// 确认按钮记录颜色
	    })
    }


    //主页挑战列表
    function writeAnswerList(data){
    	var sCont = '<li class="cgl-' + (data.dis ? 'show' : 'hide') + '"> <p class="cq-list-lt">矿主ID：' + data.mid + '</p> <div class="cq-list-txt"> <h3>获胜奖励：' + formatSilver(data.award, '万') + '秘银</h3> <p class="cq-rq-date">挑战秘银' + formatSilver(data.cost, '万') + '</p> </div> <div class="cq-list-ect"> <p>已有' + data.num + '人挑战过</p> <a id="qid_' + data.qid + '" data-aw="' + data.award + '" data-ct="' + data.cost + '" class="' + ((data.type == 1) ? 'btn-challege-disable">已被挑战' : 'btn-challege">挑 战') + '</a> </div> </li>';
        oAnsList.find('.cq-list').append(sCont);
    }

    //挑战记录
    function writeAnswerRec(data){
    	var sCont = '<li> <p class="cq-list-lt">矿主ID：' + data.mid + '</p> <div class="cq-list-txt"> <p class="cq-rq-date">' + data.time.substring(0,10) + '<span>' + data.time.substring(11,16) + '</span></p> <h3>获得秘银：' + data.result + '</h3> </div> <div class="cq-list-ect"> <p>花费秘银：' + data.cost + '</p> <i class="' + ((data.result > 0) ? 'i-cq-success' : 'i-cq-fail') + '"></i> </div> </li>';
        oAnsRec.find('.cq-list').append(sCont);
    }

    //出题记录
    function writeQuestionRec(obj, data, header){
    	var sList = '';
    	if(header){
    		var sText = '';
    		switch (Number(data.sts)) {
    			case 0:// normal < 72h
    			case 1:// lock
    				sText = '<i class="i-cq-btn-cancel-disable">撤 销</i>';
    				break;
    			case 2:
    				sText = '<i class="i-cq-overdue">破 解</i>';
    				break;
    			case 3:
    				sText = '<i class="i-cq-cancel">撤 销</i>';
    				break;
    			case 4: // normal >72h
	    			sText = '<i class="i-cq-btn-cancel">撤 销</i>';
    				break;
    		}
	    	var sCont = '<li data-qid="' + data.qid + '"> <div class="cq-rqbox"> <div class="cq-rq-inner"> <p class="cq-rq-date">' + data.time.substring(0,10) + '<span>' + data.time.substring(11,16) + '</span></p> <div class="cq-rq-stickbox"> <div class="cq-rq-stickbox-inner"> <i class="i-stick i-stick-' + reFormatColor(data.stick[0]) + '"></i> <i class="i-stick i-stick-' + reFormatColor(data.stick[1]) + '"></i> <i class="i-stick i-stick-' + reFormatColor(data.stick[2]) + '"></i> </div> </div> <div class="cq-rq-aside"> <p>累计收益：' + data.income + '秘银</p> ' + sText + ' <i class="i-cq-unfold">详细记录</i> </div> </div> </div> <div class="cq-rq-list' + (data.first ? ' rec-show' : '') + '"> ' + sList + ' </div> </li>';
	        obj.find('.cq-rec-qlist').append(sCont);
    	}else{
	    	// append a single sList, none header
			sList = '<h4>暂时没有用户挑战该题</h4>';
	    	for (var i = 0; i < data.dList.length; i++) {
	    		if(i == 0) sList = '';
	    		sList += '<p>矿主ID：' + data.dList[i].mid + '挑战' + ((data.dList[i].result > 0) ? '成功，对方获得' + formatSilver(data.dList[i].result, '万') : '失败，我获得' + formatSilver(data.dList[i].cost, '万')) + '秘银。</p>';
	    	}
	    	if(data.other.hasOwnProperty('num')){
	    		sList += '<p>还有' + data.other.num + '条记录，获得' + formatSilver(data.other.income, '万') + '秘银</p>';
	    	}
    		obj.append(sList).addClass('rec-show');
    	}

    }

    // 格式化水晶展示
    // res => 待格式化数值，unit => 单位，txt => 附加字段
    function formatSilver(res, unit, txt) {
        var iRes = Number(res);
        if(!txt) txt = '';
        return (iRes >= 10000) ? (iRes / 10000).toFixed(4).replace(/\.0+$|0*$/g, '') + txt + unit: iRes + txt;
    }

    // 格式化颜色
    function formatColor(col){
    	var iColor = 1;
    	switch (col) {
    		case 'green':
    			iColor = 1;
    			break;
    		case 'red':
    			iColor = 2;
    			break;
    		case 'yellow':
    			iColor = 3;
    			break;
    		case 'blue':
    			iColor = 4;
    			break;
    	}
    	return iColor;
    }

    // 反格式化颜色
    function reFormatColor(num){
    	var sColor = '';
    	switch (Number(num)) {
    		case 1:
    			sColor = 'green';
    			break;
    		case 2:
    			sColor = 'red';
    			break;
    		case 3:
    			sColor = 'yellow';
    			break;
    		case 4:
    			sColor = 'blue';
    			break;
    	}
    	return sColor;
    }

    // 随机颜色
    function ranColor(obj){
    	var oBrush = obj.find('.i-brush'), oStick = obj.find('.i-stick');
    	oBrush.removeClass('i-brush-on');
    	var randNum = [parseInt(Math.random()*4), parseInt(Math.random()*4), parseInt(Math.random()*4)], sColor = 'green';
    	for (var i = 0; i < randNum.length; i++) {
    		sColor = reFormatColor(randNum[i]-0+1);
	    	if(i==0){// reset highlight stick && triangle to first
	    		obj.find('.cq-brush').attr('class', 'cq-brush cq-brush-1');
	    		oBrush.removeClass('i-brush-on').eq(randNum[0]).addClass('i-brush-on');
	    	}
    		oStick.eq(i).attr('class', 'i-stick i-stick-' + sColor);
    		obj.find('.btn-cq-positive').attr('data-c' + i, formatColor(sColor));// 确认按钮记录颜色
    	}
    	oStick.eq(0).addClass('i-stick-on');
    }

    // 主页挑战列表
    // alwary get 30 record but only display 5 more at a time while click more
    function getAnswerList(){
    	oLoading.show();
	    $.ajax({
	        url: './index.php?r=answer/cList',
	        type: 'POST',
	        dataType: 'json',
	        // data: send,
	        // jsonp: '',
	        success: function(data) {
	        	if(data.r == 0){
	        		var iLen = data.cList.length;
	        		if(iLen == 0){
	        			oAnsListEmpty.removeClass('rec-hide').addClass('rec-show');
	        			oAnsListMo.hide();
	        		}else{
	        			oAnsListEmpty.addClass('rec-hide').removeClass('rec-show');
		        		for (var i = 0; i < iLen; i++) {
		        			if(data.cList[i].award >= data.cList[i].cost*3){
		        				writeAnswerList($.extend({dis: (i<10)}, data.cList[i]));
		        			}
		        		}

					    $('.btn-challege').off().on('tap', function(){
					    	//清空颜色
					    	oAns.find('.i-stick').attr('class', 'i-stick').eq(0).addClass('i-stick-on');
					    	oAns.find('.cq-brush').attr('class', 'cq-brush cq-brush-1');
					    	oAns.find('.i-brush').removeClass('i-brush-on');
					    	oAns.find('.btn-cq-positive').removeAttr('data-c0').removeAttr('data-c1').removeAttr('data-c2');
					    	//清空错误提示
					    	oAnsLog.children().remove();
					    	oAnsLog.append('<p>提示区域</p>');

					    	//不同题目，展示页面不同
					        oAns.find('.cq-h-txt > p').text('猜对奖励：' + formatSilver($(this).data('aw'), '万') + '秘银');
					        oAns.find('.btn-cq-positive').attr('data-qid', $(this).attr('id').replace(/\D/g, '')).find('.btn-cq-txtbox > em').text(formatSilver($(this).data('ct'), '万') + '秘银挑战');
					        oAnsList.hide();
					        oAns.show();
					    })
	        		}

	        	}
	        	oLoading.hide();
	        },
	        error: function() {
	        	oLoading.hide();
	        	showErr('网络忙，请过一会再试~', 0, 'ctr');
	        }
	    });

    }

    // 解除锁定
	function postLeave(send){
		showLockLoading('离开');
	    $.ajax({
	        url: './index.php?r=answer/leave',
	        type: 'POST',
	        dataType: 'json',
	        data: send,
	        // jsonp: '',
	        success: function(data) {
	        	if(data.r == 0){
			        oAnsList.show();
			        oAns.hide();
	        	}else{
	        		showErr('网络忙，请稍后再试！', 0, 'ctr');
	        	}
	        	oLockLoading.hide();
	        },
	        error: function() {
	        	oLockLoading.hide();
				showErr('网络忙，请稍后再试！', 0, 'ctr');
	        }
	    });
	}

    // more按钮
    function showButton(len, page, objmo, objep, nextcnt, objpg, func){
    	if(len == 0){
    		if(page == 1){
    			objep.removeClass('rec-hide').addClass('rec-show');
    			objmo.removeClass('rec-show').addClass('rec-hide');
				objmo.off().on('tap', function(){
					func({page: objpg}, true);
				});
    		}else{
    			objmo.off().removeClass('rec-hide').addClass('rec-show').text('没有更多了');
    		}
    	}else{
    		objep.eq(0).addClass('rec-hide').removeClass('rec-show');
    		objmo.removeClass('rec-hide').addClass('rec-show');
            var sLoadTxt = '';
    		if(nextcnt >= 20){
    			sLoadTxt = '加载更多';
				objmo.off().on('tap', function(){
					func({page: objpg.data('pg')}, true);
				});
    		}else{
    			sLoadTxt = '没有更多了';
    			objmo.off();
    		}
			objmo.removeClass('rec-hide').addClass('rec-show').text(sLoadTxt);
		}
    }

    // 记录答题列表
	function getAnswerRec(send, dis){
		if(dis){
			oLoading.show();
		}
	    $.ajax({
	        url: './index.php?r=answer/mCList',
	        type: 'POST',
	        dataType: 'json',
	        data: send,
	        // jsonp: '',
	        success: function(data) {
	        	if(data.r == 0){
	        		oAnsRec.addClass('_lock');
		        	var iLen = data.mList.length||0;
		        	showButton(iLen, send.page, oAnsRecMo, oRecEmpty.eq(0), data.ncount, oAnsRec, getAnswerRec);
		        	if(iLen > 0){
		        		oAnsRec.attr('data-pg', oAnsRec.data('pg')-0+1);
		        		for (var i = 0; i < iLen; i++) {
							writeAnswerRec(data.mList[i]);
		        		}
	        		}

	        	}
	        	oLoading.hide();
	        },
	        error: function() {
	        	oLoading.hide();
				showErr('网络忙，请过一会再试~', 0, 'ctr');
	        }
	    });
	}

	// 记录出题列表
	function getQuestionRec(send, dis){
		if(dis){
			oLoading.show();
		}
	    $.ajax({
	        url: './index.php?r=answer/mSList',
	        type: 'POST',
	        dataType: 'json',
	        data: send,
	        // jsonp: '',
	        success: function(data) {
	        	if(data.r == 0){
	        		oQuesRec.addClass('_lock');
	        		var iLen = data.sList.length||0;
		        	showButton(iLen, send.page, oQuesRecMo, oRecEmpty.eq(1), data.ncount, oQuesRec, getQuestionRec);
		        	if(iLen > 0){
		        		oQuesRec.attr('data-pg', oQuesRec.data('pg')-0+1);
		        		for (var i = 0; i < iLen; i++) {
		        			// when first page & first line show detail auto // not done
		        			writeQuestionRec(oQuesRec, data.sList[i], true);
		        		}
		        	}

	        		//详情按钮
				    $('.i-cq-fold,.i-cq-unfold').off().on('tap', function(){

				    	if($(this).hasClass('i-cq-unfold')){// 展开详情
				    		var oParent = $(this).parent().parent().parent();
				    		if($(this).hasClass('_lock')){
						        $(this).attr('class', 'i-cq-fold');
						        oParent.next().addClass('rec-show');
				    		}else{
								getQuestionDetail({qid: oParent.parent().data('qid')}, oParent.next());
				    		}

					    }else if($(this).hasClass('i-cq-fold')){// 折叠详情
					        $(this).attr('class', 'i-cq-unfold _lock')
					        .parent().parent().parent().next().removeClass('rec-show');
					    }
				    });
	        		//撤销
				    $('.i-cq-btn-cancel').off().on('tap', function(){
				    	var oData = {
				    		qid: $(this).parent().parent().parent().parent().data('qid')
				    	};
				    	cancelQues($(this), oData);
				    })

	        	}
				oLoading.hide();
	        },
	        error: function() {
	        	oLoading.hide();
				showErr('网络忙，请过一会再试~', 0, 'ctr');
	        }
	    });
	}

    // 出题详细记录
	function getQuestionDetail(send, obj){
		oLoading.show();
	    $.ajax({
	        url: './index.php?r=answer/cDetail',
	        type: 'POST',
	        dataType: 'json',
	        data: send,
	        // jsonp: '',
	        success: function(data) {
	        	if(data.r == 0){
	        		obj.parent().find('.i-cq-unfold').attr('class', 'i-cq-fold _lock');
    				writeQuestionRec(obj, {dList: data.dList, other: data.other}, false);
	        	}else{
	        		showErr('网络忙，请过一会再试~', 0, 'ctr');
	        	}
				oLoading.hide();
	        },
	        error: function() {
	        	oLoading.hide();
				showErr('网络忙，请过一会再试~', 0, 'ctr');
	        }
	    });
	}

    // 撤销出题
	function cancelQues(obj, send){
		oLoading.show();
	    $.ajax({
	        url: './index.php?r=answer/revoke',
	        type: 'POST',
	        dataType: 'json',
	        data: send,
	        // jsonp: '',
	        success: function(data) {
	        	if(data.r == 0){
					obj.attr('class', 'i-cq-cancel').text('撤销');
	        	}else if(data.r == -11){
	        		showErr('题目正在被人挑战，暂时不能撤销', 0, 'cq-pop-p30');
	        	}else{
					showErr('撤销失败了，请稍候再试', 0, 'ctr');
	        	}
	        	oLoading.hide();
	        },
	        error: function() {
	        	oLoading.hide();
				showErr('网络忙，请过一会再试~', 0, 'ctr');
	        }
	    });
	}

    // 答题=> ans
	function setAnswer(send, obj){
		showLockLoading('提交');

	    $.ajax({
	        url: './index.php?r=answer/challenge',
	        type: 'POST',
	        dataType: 'json',
	        data: $.extend(send, {
                    _taskdate: getURLP('_taskdate') || "", // 游戏中心任务参数
                    _taskid: getURLP('_taskid') || "", // 游戏中心任务参数
                    _taskr: getURLP('_taskr') || "" // 游戏中心任务参数  
                }),
	        // jsonp: '',
	        success: function(data) {
	        	if(data.r == 0){
					if(data.award > 0){
				        //if success click ok in pop => return to main challenge list directly
				        var oCBtn = oAnsList.find('#qid_' + send.qid),
				            oCLine = oCBtn.prev(),
				            sText = oCLine.text().replace(/\D/g, '')-0 + 1;
				        oCBtn.removeClass('btn-challege').addClass('btn-challege-disable').text('已被挑战');
				        oCLine.text('已有' + sText +'人挑战过');
				        showErr('恭喜解题成功！获得秘银奖励' + formatSilver(data.award, '万'), 1, 'ctr');
					}else{
		        		var sErrText = '';
		        		obj.children().remove();
		        		for (var i = data.aws.length-1; i >= 0; i--) {
        					sErrText = '<p>第' + (i-0+1) + '次：' + data.aws[i][0] + '个颜色正确！' + data.aws[i][1] + '个颜色和位置都正确！</p>';
			        		obj.append(sErrText);
		        		}
					}
					oAnsRec.removeClass('_lock');
					oQuesRec.removeClass('_lock');

	        	}else if(data.r == -7){
					showErr('对不起，秘银不足', 0, 'ctr');
	        	}else if(data.r == -8){
					showErr('该题目已经有用户在挑战，换一个试试吧', 0, 'cq-pop-p30');
	        	}else if(data.r == -10){
					showErr('该题目已被撤销，换一个试试吧', 0, 'ctr');
	        	}else{
	        		showErr('网络忙，请过一会再试~', 0, 'ctr');
	        	}

	        	oLockLoading.hide();
	        },
	        error: function() {
	        	oLockLoading.hide();
				showErr('网络忙，请过一会再试~', 0, 'ctr');
	        }
	    });
	}

    // 出题=> pub
	function setQuestion(send){
		showLockLoading('发布');

	    $.ajax({
	        url: './index.php?r=answer/setQuestion',
	        type: 'POST',
	        dataType: 'json',
	         data: $.extend(send, {
                    _taskdate: getURLP('_taskdate') || "", // 游戏中心任务参数
                    _taskid: getURLP('_taskid') || "", // 游戏中心任务参数
                    _taskr: getURLP('_taskr') || "" // 游戏中心任务参数  
                }),
	        // jsonp: '',
	        success: function(data) {
	        	if(data.r == 0){
					showErr('成功发布题目，可在出题记录里查看（发布72小时后才可撤销）', 0, 'cq-pop-p30');
					oAnsRec.find('.cq-list').removeClass('_lock');
		        	oQuesRec.removeClass('_lock');
		        	oAnsRec.removeClass('_lock');
	        	}else if(data.r == -5){
	        		showErr('被挑战秘银不能高于悬赏秘银！', 0, 'ctr');
	        	}else if(data.r == -7){
	        		showErr('对不起，秘银不足', 0, 'ctr');
	        	}else if(data.r == -6){
					showErr('未破解的题目不能超过100题', 0, 'ctr');
	        	}else{
	        		showErr('网络忙，请过一会再试~', 0, 'ctr');
	        	}

	        	oLockLoading.hide();
	        },
	        error: function() {
	        	oLockLoading.hide();
				showErr('网络忙，请过一会再试~', 0, 'ctr');
	        }
	    });
	}

    // 带特殊功能的关闭
	function specialOut(){
    	var sType = Number(oErrMBtn.data('fg')) || 0;
    	switch (sType) {
    		case 1:// goback to main challenge list
		        oAnsList.show();
		        oAns.hide();
    			break;
    		case 2:
    			// statements
    			break;
    	}
	}
        
        function getURLP(name) {
            var url = window.location.search,
                reg = new RegExp('[\\?&]' + name + '=([^&]*)'),
                v = url.match(reg);
            return v === null ? null : v[1];
        }

    //*******************************************//
    $('.g-close').on('tap', function(){
    	specialOut();
    	oPop.hide();
    });
    oErrMBtn.on('tap', function(){
		specialOut();
    	oErrM.hide();
    });
	// 列表切换
    $('.tab-nav > a').on('tap', function(){
        $('.tab-nav > a').removeClass('on');
        $(this).attr('class', 'on');
        var iInd = $(this).index();
        ocqBox.hide().eq(iInd).show();
        //记录页即实刷新
        if(iInd ==  2){
            if(!oAnsRec.hasClass('_lock')){
            	oAnsRec.attr('data-pg', 1).find('.cq-list').children().remove();
            	getAnswerRec({page: 1}, true);
            }
            if(!oQuesRec.hasClass('_lock')){
            	oQuesRec.attr('data-pg', 1).find('.cq-rec-qlist').children().remove();
            	getQuestionRec({page: 1}, true);
            }
        }
    });

    // 点击离开按钮
    oAnsExit.on('tap', function(){
    	oExit.show();
    });

    // 离开弹窗
    oExitE.on('tap', function(){
    	oExit.hide();
    });
    oExitC.on('tap', function(){
    	oExit.hide();
    	postLeave({qid: oAnsExit.prev().data('qid')});
    });

    // 发布弹窗
    oPubE.on('tap', function(){
    	oPub.hide();
    });
    oPubC.on('tap', function(){
    	oPub.hide();
    	var oData = {
    		stick: $(this).data('cx'),
    		award: $(this).data('s0')*10000,
    		cost: $(this).data('s1')*10000
    	};
    	setQuestion(oData);// 确认发布
    });

    // 答题弹窗
    oChgE.on('tap', function(){
    	delCookie('colquizslvck');
    	oCheck.prop('checked', false);
    	oChg.hide();
    });
    oChgC.on('tap', function(){
        if(oCheck.is(':checked')){
            setCookie('colquizslvck', '1', false);
        }else{
            delCookie('colquizslvck');
        }

    	oChg.hide();
		var oData = {
			qid: $(this).data('qid'),
			stick: $(this).data('cx')                        
		};

		setAnswer(oData, oAnsLog);// 确认答题
    });

    // 随机颜色按钮
    oQuesList.find('.btn-cq-negative').on('tap', function(){
    	ranColor(oQuesList);
    });

    // 记录切换
    oRec.on('tap', function(){
        oRec.removeClass('on');
        $(this).attr('class', 'on');
        var iInd = $(this).index();
        switch (iInd) {
            case 0:
	            if(!oAnsRec.hasClass('_lock')){
	            	oAnsRec.attr('data-pg', 1).find('.cq-list').children().remove();
	            	getAnswerRec({page: 1}, true);
	            }
                oAnsRec.show();
                oQuesRec.hide();
                break;
            case 1:
	            if(!oQuesRec.hasClass('_lock')){
	            	oQuesRec.attr('data-pg', 1).find('.cq-rec-qlist').children().remove();
	            	getQuestionRec({page: 1}, true);
	            }
                oAnsRec.hide();
                oQuesRec.show();
                break;
        }

    });

    var timer = null;
    // 投注选框
    oCalc.on('tap', function(){
    	clearInterval(timer);
        var obj = $(this).parent().find('em'),
            sText = parseFloat(obj.text());
        var iInd = oCalc.index(this);

        if(sText <= 3 && iInd == 0){
	        obj.text('3万');
	        sText = 3;
	    }else if(sText >= 100 && iInd == 1){
	    	obj.text('100万');
	    	sText = 100;
	    }else if(sText <= 0.5 && iInd == 2){
	        obj.text('0.5万');
	        sText = 0.5;
	    }else if(sText >= 50 && iInd == 3){
	    	obj.text('50万');
	    	sText = 50;
	    }else{
	    	switch (iInd) {
	    		case 0:
	    			sText--;
	    			break;
	    		case 1:
	    			sText++;
	    			break;
	    		case 2:
	    			sText = sText - 0.5;
	    			break;
	    		case 3:
	    			sText = sText + 0.5;
	    			break;
	    	}
	    	obj.text(sText + '万').addClass('btn-calc-scale');

	        setTimeout(function(){
	            obj.removeClass('btn-calc-scale');
	        }, 300);
	    }
		oQuesList.find('.btn-cq-positive').attr('data-s' + parseInt(iInd/2), sText);
    }).on('longTap', function(){
    	clearInterval(timer);
        var obj = $(this).parent().find('em'),
            sText = parseFloat(obj.text());
        var iInd = oCalc.index(this);

    	timer = setInterval(function(){
	        if(sText <= 3 && iInd == 0){
		        obj.text('3万');
		        sText = 3;
		    }else if(sText >= 100 && iInd == 1){
		    	obj.text('100万');
		    	sText = 100;
		    }else if(sText <= 0.5 && iInd == 2){
		        obj.text('0.5万');
		        sText = 0.5;
		    }else if(sText >= 50 && iInd == 3){
		    	obj.text('50万');
		    	sText = 50;
		    }else {
                switch (iInd) {
                    case 0:
                        sText--;
                        break;
                    case 1:
                        sText++;
                        break;
                    case 2:
                        sText = sText - 0.5;
                        break;
                    case 3:
                        sText = sText + 0.5;
                        break;
                }
                obj.text(sText + '万');
            }
		    oQuesList.find('.btn-cq-positive').attr('data-s' + parseInt(iInd/2), sText);
    	}, 200);
    });
    oQuesList[0].addEventListener('touchend', function(){
    	clearInterval(timer);
    },false);
    oQuesList[0].addEventListener('touchcancel', function(){
    	clearInterval(timer);
    },false);

    // more button
	oAnsRecMo.on('tap', function(){
		var oData = {
			page: oAnsRec.data('pg')
		};
		getAnswerRec(oData, true);
	});
	oQuesRecMo.on('tap', function(){
		var oData = {
			page: oQuesRec.data('pg')
		};
		getQuestionRec(oData, true);
	});
    // challenge more button
    oAnsListMo.on('tap', function(){
    	var oList = oAnsList.find('li.cgl-hide'),
    	    sLen = oList.length;
    	if(sLen == 0){
    		$(this).text('上面的先选一个来挑战吧').off();
    	}else{
    		var i = 0;
    		do{
    			oList.eq(i).removeClass('cgl-hide').addClass('cgl-show');
    			i++;
    		} while (i > 10 || (i < 10 && i < sLen));

    	}

    });

    //确认出题 or 挑战
    $('.btn-cq-positive').on('tap', function(){
    	if($(this).hasClass('_pub')){// 发布
    		var sSilver = [$(this).data('s0'), $(this).data('s1')];
    	}
    	var sColor = [$(this).data('c0'), $(this).data('c1'), $(this).data('c2')];

	    if(sColor[0] && sColor[1] && sColor[2]){

            if($(this).hasClass('_pub')){
			    if(sSilver[0] && sSilver[1]){
			    	if(sSilver[0] < sSilver[1]*3){
			    		showErr('被挑战秘银不能高于悬赏秘银的三分之一！', 0, 'cq-pop-p30');
			    	}else{
			    		// 发布弹窗
			    		clearInterval(timer);
			    		var iAward = $(this).data('s0');
				    	oPubC.attr('data-cx', sColor[0] + ',' + sColor[1] + ',' + sColor[2])
					    	.attr('data-s0', iAward)
					    	.attr('data-s1', $(this).data('s1'));
				    	oPubText.text('确定消耗' + formatSilver(iAward*10000, '万') + '秘银发布题目吗？');
				    	oPub.show();
			    	}

			    }else{
			    	showErr('悬赏或挑战秘银未选~', 0, 'ctr');
			    }
			}else{
				if(getCookie('colquizslvck') == '1') {
                    var oData = {
						qid: $(this).data('qid'),
						stick: sColor[0] + ',' + sColor[1] + ',' + sColor[2]                                                
					};

					//答题
					setAnswer(oData, oAnsLog);
                } else {
                    // 答题弹窗
                    oChgC.attr('data-cx', sColor[0] + ',' + sColor[1] + ',' + sColor[2])
                        .attr('data-qid', $(this).data('qid'));
                    oChgText.text('确定消耗' + $(this).text().trim() + '这个题目吗？');
                    oChg.show();
				}
			}

	    }else{
	    	showErr('还有颜色未选~', 0, 'ctr');
	    }

    });

    //***************  初始化 ************//
	setColor(oAns);
	setColor(oQuesList);
	getAnswerList();
	getAnswerRec({page: 1}, false);
	getQuestionRec({page: 1}, false);
    if(getCookie('colquizslvck') == '1'){
        oCheck.prop('checked', true);
    }
});

$('body').append('<iframe src="crystalcmd://settitle/?title=你问我答" style="display:none;"/>');

window.common = {
    action: {
        slideBack: function() {
            var url = location.href,
                menu = url.indexOf('&menu=') !== -1 ? url.slice(url.indexOf('&menu=') + 6) : '';
            location.href = menu ? menu : 'crystalcmd://closeWebview/';
        }
    }
};
