function GoldMsg() {
    this.init = function () {
        document.title = "金币批量添加";
		$("#btnAdd_goldmsg").click(function(){
			onAddGoldMsg();
		});
    }

    function onAddGoldMsg() {
        var title = $("#title").val();
        var content = $("#content").val();
        var gold_add = $("#gold_add").val();
        var user_ids_text = $("#user_ids").val();
		var arr_user_ids = user_ids_text.split("\n");
		var user_ids = [];
		for(var i = 0; i < arr_user_ids.length; i++){
			var user_id = arr_user_ids[i];
			user_id = user_id.replace(/^\s+|\s+$/g,'');
			if (user_id == ""){
				continue;
			}
			if (!user_id.match(/^[0-9]+$/)){
				continue;
			}
			user_ids.push(user_id);
		}
		if (user_ids.length <= 0){
			alert("请输入用户id，每行一个");
			return;
		}
		if (title.length < 2){
			alert("请输入标题");
			return;
		}
		if (content.length < 2){
			alert("请输入内容");
			return;
		}
		gold_add = parseInt(gold_add);
		if (isNaN(gold_add) || gold_add <= 0){
			alert("请输入金币");
			return;
		}
		
		user_ids = user_ids.join(",");
		var params = {title: title, content: content, gold_add: gold_add, user_ids: user_ids};
		var post_data = {action: "addGoldAndMsg", token: g_token, "data": params};
		var post_data_str = JSON.stringify(post_data);
        $.post("mod.php", post_data_str, function (data) {
            onAddGoldMsgRet(data);
        }, "json");
    }
	function onAddGoldMsgRet(rsp){
		var fail_user_ids = rsp["fail_user_ids"];
		if (fail_user_ids.length > 0){
			$("#user_ids_fail").val(fail_user_ids.join("\n")); 
			$("#user_ids_fail_wrap").show();
			alert("添加成功,部分失败");
		}
		else{
			$("#user_ids_fail_wrap").hide();
			alert("添加成功");
		}
	}
}
