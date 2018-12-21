function HallNotice(){
    var m_this = this;
	var m_notices = [];
    this.init = function(){
        Date.prototype.format = function (fmt) {
            var o = {
                "m+": this.getMonth() + 1,
                "d+": this.getDate(),
                "H+": this.getHours(),
                "M+": this.getMinutes(),
                "S+": this.getSeconds()
            };

            if (/(y+)/.test(fmt))
                fmt = fmt.replace(RegExp.$1, (this.getFullYear() + "").substr(4 - RegExp.$1.length));
            for (var k in o)
                if (new RegExp("(" + k + ")").test(fmt))
                    fmt = fmt.replace(RegExp.$1, (RegExp.$1.length == 1) ? (o[k]) : (("00" + o[k]).substr(("" + o[k]).length)));
            return fmt;
        };
        var t = new Date();
        t.setTime(t.getTime() - 30 * 60 * 1000)
        var today = t.getFullYear() + "-" + get2Num(t.getMonth() + 1) + "-" + get2Num(t.getDate());
        $("#start_tm").val(today + " " + get2Num(t.getHours()) + ":00:00");
        $("#end_tm").val(today + " 23:59:59");
        $('#start_tm').datetimepicker({format: 'YYYY-MM-DD HH:mm:ss'});
        $('#end_tm').datetimepicker({format: 'YYYY-MM-DD HH:mm:ss'});

        $("#btnRefresh").click(function () {
            getHallNoticeFromDb();
            return false;
        });
        getHallNoticeFromDb();
    }
    this.queryHallNotice = function(){
        getHallNoticeFromDb();
    }
	this.addHallNotice = function(){
        onAddNotice();
    }
    
    function getHallNoticeFromDb(){
        var start_tm = $("#start_tm").val();
        var end_tm = $("#end_tm").val();
        var broadcast_type = $("#status").val();
        
        var params = {start_tm: start_tm, end_tm: end_tm, status: status};
        var post_data = {action: "getNotices", token: g_token, "data": params};
        var post_data_str = JSON.stringify(post_data);
        
        $.post("mod.php", post_data_str, function (data) {
            onGetBroadcastFromDbRet(data);
        }, "json");
    }

    function msgstatus2str(status){
        var arrTypeStr = {
            "0":"创建",
            "2":"线上",
            "3":"下线"
        };
        if (typeof arrTypeStr[status] != "undefined"){
            return arrTypeStr[status];
        }
        return status;
    }

	function buttonTextFromStatus(status){
		var arrTypeStr = {
            "0":"发布上线",
            "2":"下线"
        };
        if (typeof arrTypeStr[status] != "undefined"){
            return arrTypeStr[status];
        }
        return "";
	}

    function onGetBroadcastFromDbRet(data) {
        var ret = data['iRet'];
        if (data['iRet'] != 0) {
            alert("查询失败:" + data['sMsg']);
            return;
        }
        var records = data["data"];
        var html_table = '<table class="table table-bordered"><thead><th>ID</th><th>广播时间</th><th>广播内容</th><th>广播状态</th><th>操作</th></thead><tbody>';
        for (var i = 0; i < records.length;i++) {
            var record = records[i];
			record["des"] = eval('('+record["des"]+')');
            var msginfo = record["des"];
            var msg = msginfo["msg"];
            var notice_id = record["id"];
            var buttonText = buttonTextFromStatus(record["status"]);
			var buttonHtml = '';
			if (buttonText != ''){
				buttonHtml = '<button type="button" button_type="set" notice_id="'+notice_id+'" class="btn btn-primary">'+buttonText+'</button>&nbsp;&nbsp;';
			}
			buttonHtml += '<button type="button" button_type="edit" notice_id="'+notice_id+'" class="btn btn-primary">编辑</button>';
            html_table += '<tr><td>'+notice_id+'</td><td>'+record["ctime"]+'</td><td>'+msg+
                    '</td><td>'+msgstatus2str(record["status"])+'</td><td>'+buttonHtml+'</td></tr>';
        }
        html_table += '</tbody></table>';
        $("#notice_list_tab_wrap").html(html_table);

		$("#notice_list_tab_wrap button[button_type]").each(function(){
            var notice_id = $(this).attr("notice_id");
			var button_type = $(this).attr("button_type");
            if (button_type == "edit"){
                this.onclick = function(){
                    onEditNotice(notice_id);
                }
            }
			else if (button_type == "set"){
                this.onclick = function(){
                    onSetStatusNotice(notice_id);
                }
            }
        });
		for (var i = 0; i < records.length;i++) {
            var record = records[i];
			m_notices[record["id"]] = record;
		}
		
    }

	function onSetStatusNotice(notice_id){
		function onSetStatusNoticeRet(data){
			if (data["iRet"] != 0){
				alert("更新失败:"+data["sMsg"]);
				return;
			}
			$("#myModal").modal('hide');
			getHallNoticeFromDb();
		}
		var notice = m_notices[notice_id];
		var status = parseInt(notice["status"]);
		var new_status = status + 1;
		if (status == 0){
			new_status++;
		}
		
		notice["status"] = new_status;
		var post_data = {action: "setNoticeStatus", token:g_token, "data":notice};
		var post_data_str = JSON.stringify(post_data);
		$.post("mod.php", post_data_str, function (data) {
			onSetStatusNoticeRet(data);
		}, "json");
	}
	function onEditNotice(notice_id){
		function onEditNoticeInner(){
			var new_msg = $("#dialog_input_value_edit").val();
			if (new_msg == "" || new_msg.length < 5){
				alert("广播内容错误");
				return false;
			}
			var notice = m_notices[notice_id];
			notice["des"]["msg"] = new_msg;
			var post_data = {action: "updateNotice", token:g_token, "data":notice};
			var post_data_str = JSON.stringify(post_data);
			$.post("mod.php", post_data_str, function (data) {
				onEditNoticeRet(data);
			}, "json");
		}
		function onEditNoticeRet(data){
			if (data["iRet"] != 0){
				alert("更新失败:"+data["sMsg"]);
				return;
			}
			$("#myModal").modal('hide');
			getHallNoticeFromDb();
		}
		var notice = m_notices[notice_id];
		$("#dialog_input_value_edit").val(notice["des"]["msg"]);
		$("#myModalLabel").html("编辑");
		document.getElementById("dialog_button_ok").onclick = function(){
			onEditNoticeInner();
		}
		$('#myModal').modal({
			keyboard: true
		})
	}
	function onAddNotice(){
		function onAddNoticeInner(){
			var new_msg = $("#dialog_input_value_edit").val();
			if (new_msg == "" || new_msg.length < 5){
				alert("广播内容错误");
				return false;
			}
			var notice = {des:{"msg":""}};
			notice["des"]["msg"] = new_msg;
			var post_data = {action: "addNotice", token:g_token, "data":notice};
			var post_data_str = JSON.stringify(post_data);
			$.post("mod.php", post_data_str, function (data) {
				onAddNoticeRet(data);
			}, "json");
		}
		function onAddNoticeRet(data){
			if (data["iRet"] != 0){
				alert("添加失败:"+data["sMsg"]);
				return;
			}
			$("#myModal").modal('hide');
			getHallNoticeFromDb();
		}
		$("#dialog_input_value_edit").val('');
		$("#myModalLabel").html("添加");
		document.getElementById("dialog_button_ok").onclick = function(){
			onAddNoticeInner();
		}
		$('#myModal').modal({
			keyboard: true
		})
	}
    
    function get2Num(a) {
        if (a < 10) {
            return "0" + a;
        }
        return "" + a;
    }
}


