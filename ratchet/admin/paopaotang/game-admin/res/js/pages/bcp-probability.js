function BCProbability() {
    var m_this = this;
    var m_probability_data = {};
    this.init = function () {
        getBCProbabilityFromDb();
    }
    
    this.queryBCProbability = function(){
        getBCProbabilityFromDb();
    }
    
    function getBCProbabilityFromDb(){
        var m_this = this;
        var post_data = {action: "queryBCProbability", token:g_token, "data":{}};
        var post_data_str = JSON.stringify(post_data);
        $.post("mod.php", post_data_str, function (data) {
            onGetBCProbabilityFromDbRet(data);
        }, "json");
    }
	
    function onGetBCProbabilityFromDbRet(data) {
        var ret = data['iRet'];
        if (data['iRet'] != 0) {
            alert("拉取数据失败:" + data['sMsg']);
            return;
        }
        var record = data["data"];
        m_probability_data = record;
        var html_table = '<table class="table table-bordered"><thead><th>类型</th><th>当前值</th><th>操作</th></thead><tbody>';
        for (var brocast_type in record) {
            var probability = record[brocast_type];
            html_table += '<tr><td>'+BrocastType2Str(brocast_type)+'</td><td>'+probability+'</td><td><button type="button" button_type="probability" broadcast_type="'+brocast_type+'" class="btn btn-primary">设置</button></td></tr>';
        }
        html_table += '</tbody></table>';
        $("#bcp_list_tab_wrap").html(html_table);
        $("#bcp_list_tab_wrap button[button_type]").each(function(){
            var broadcast_type = $(this).attr("broadcast_type");
            var button_type =  $(this).attr("button_type");
            if (button_type == "probability"){
                this.onclick = function(){
                    onEditBCProbability(broadcast_type);
                }
            }
        })
        
        function onEditBCProbability(brocast_type){
            function onEditMonistorGenFactorInner(){
                var new_broadcast_probability = parseInt($("#dialog_input_value_edit").val());
				if (isNaN(new_broadcast_probability) || new_broadcast_probability < 0 || new_broadcast_probability > 100){
					//alert("概率值要在1-100之间");
					//return false;
				}
				m_probability_data[brocast_type] = new_broadcast_probability;
                var post_data = {action: "UpdateBCProbability", token:g_token, "data":{config_update:m_probability_data}};
                var post_data_str = JSON.stringify(post_data);
                $.post("mod.php", post_data_str, function (data) {
                    onEditBCProbabilityRet(data);
                }, "json");
            }
            function onEditBCProbabilityRet(data){
                if (data["iRet"] != 0){
                    alert("更新失败:"+data["sMsg"]);
                    return;
                }
                $("#myModal").modal('hide');
                getBCProbabilityFromDb();
            }
            var probability = m_probability_data[brocast_type];
            $("#dialog_input_value_edit").val(probability);
            $("#myModalLabel").html("设置");
            document.getElementById("dialog_button_ok").onclick = function(){
                onEditMonistorGenFactorInner();
            }
            $('#myModal').modal({
                keyboard: true
            })
        }
    }
    
    function getIntval(a){
        var b = ""+a;
        b = b.replace(/^\s+/,'');
        b = b.replace(/\s+$/,'');
        var i = parseInt(b);
        if (isNaN(i)){
            i = -1;
        }
        return i;
    }
	function BrocastType2Str(broadcast_type){
		var arrTypes = {
			"max_gold":"最大金币",
			"killnum":"击杀",
			"critical_strike":"暴击",
			"big_prize":"大奖"
		}
		if (typeof arrTypes[broadcast_type] != "undefined"){
			return arrTypes[broadcast_type];
		}
		return broadcast_type;
	}
}