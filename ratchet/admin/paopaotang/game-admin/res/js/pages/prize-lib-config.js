function PrizeLibConfig() {
    var m_this = this;
    var m_prizelib_data = {};
    this.init = function () {
        getPrizeLibConfigFromDb();
    }

    this.queryPrizeLibConfig = function () {
        getPrizeLibConfigFromDb();
    }

    function getPrizeLibConfigFromDb() {
        var m_this = this;
        var post_data = {action: "getPrizeObjects", token: g_token, "data": {}};
        var post_data_str = JSON.stringify(post_data);
        $.post("mod.php", post_data_str, function (data) {
            onGetPrizeLibConfigFromDbRet(data);
        }, "json");
    }

    function onGetPrizeLibConfigFromDbRet(data) {
        function state2class(state){
            var s2c = {
                "1":"success",
                "0":"active"
            }
            if (typeof s2c[state] != "undefined"){
                return s2c[state];
            }
            return "";
        }
        function state2desc(state){
            var s2c = {
                "0":"不启用",
                "1":"启用"
            }
            if (typeof s2c[state] != "undefined"){
                return s2c[state];
            }
            return ""+state;
        }
        function getPrizeName(prize_id){
            for (var i = 0; i < records_lib.length; i++){
                if (records_lib[i]["prize_id"] == prize_id){
                    return records_lib[i]["prize_name"];
                }
            }
            return "";
        }
        function getPrizeObj(obj_id){
            for (var i = 0; i < records_obj.length; i++){
                if (records_obj[i]["obj_id"] == obj_id){
                    return records_obj[i];
                }
            }
            return null;
        }
        function getPrizeObjNum(obj_id){
            for (var i = 0; i < records_month_exchange_num.length; i++){
                if (records_month_exchange_num[i]["obj_id"] == obj_id){
                    return records_month_exchange_num[i];
                }
            }
            return {"month_exchange_num":0};
        }
        var ret = data['iRet'];
        if (data['iRet'] != 0) {
            alert("拉取数据失败:" + data['sMsg']);
            return;
        }
        var records_obj = data["records_obj"];
        var records_lib = data["records_lib"];
        var records_month_exchange_num = data["records_month_exchange_num"];
        m_prizelib_data = records_obj;
        var html_table = '<table class="table table-bordered"><thead><th>物品编号obj_id</th><th>当前物品的活动ID-active_id</th>'
        +'<th>商品id-prize_id</th><th>奖品名称</th><th>消耗积分值</th>'
        +'<th>剩余数量</th><th>总兑换数量</th><th>当月兑换数量</th><th>单用户兑换物品限制</th><th>状态</th><th>操作</th></thead><tbody>';
        for (var prize_obj_index in records_obj) {
            var prize_obj = records_obj[prize_obj_index];
            var prize_name = getPrizeName(prize_obj["prize_id"]);
            var obj_id = prize_obj["obj_id"];
            var state = prize_obj["is_used"];
            var prize_obj_num = getPrizeObjNum(obj_id);
            
            var op = '';
            if (state == 1){
                op = '<button obj_id="'+obj_id+'" button_type="set_left_num">设置剩余数量</button>&nbsp;<button obj_id="'+obj_id+'" button_type="off_line">下线</button>';
            }
            else {
                op = '<button obj_id="'+obj_id+'" button_type="set_left_num">设置剩余数量</button>&nbsp;<button obj_id="'+obj_id+'" button_type="on_line">上线</button>';
            }
            var tr_class = state2class(state);
            html_table += '<tr class="'+tr_class+'">';
            html_table += '<td>'+prize_obj["obj_id"]+'</td>';
            html_table += '<td>'+prize_obj["active_id"]+'</td>';
            html_table += '<td>'+prize_obj["prize_id"]+'</td>';
            html_table += '<td>'+prize_name+'</td>';
            html_table += '<td>'+prize_obj["cost"]+'</td>';
            html_table += '<td>'+prize_obj["left_num"]+'</td>';
            html_table += '<td>'+prize_obj["exchange_num"]+'</td>';
            html_table += '<td>'+prize_obj_num["month_exchange_num"]+'</td>';
            html_table += '<td>'+prize_obj["user_num"]+'</td>';
            html_table += '<td>'+state2desc(state)+'</td>';
            
            html_table += '<td>'+op+'</td>';
            html_table += '</tr>';
        }
        html_table += '</tbody></table>';
        $("#bcp_list_tab_wrap").html(html_table);
        $("#bcp_list_tab_wrap button[button_type]").each(function () {
            var button_type = $(this).attr("button_type");
            var obj_id = $(this).attr("obj_id");
            if (button_type == "set_left_num") {
                this.onclick = function () {
                    onEditPrizeLibConfig(obj_id);
                }
            }
            else if (button_type == "off_line") {
                this.onclick = function () {
                    onOffline(obj_id);
                }
            }
            else if (button_type == "on_line") {
                this.onclick = function () {
                    onOnline(obj_id);
                }
            }
        })
        
        function onOffline(obj_id){
            function onOfflineRet(data){
                if (data["iRet"] != 0) {
                    alert("更新失败:" + data["sMsg"]);
                    return;
                }
                $("#myModal").modal('hide');
                getPrizeLibConfigFromDb();
            }
            var post_data = {action: "OfflinePrizeLib", token: g_token, "data": {obj_id: obj_id}};
            var post_data_str = JSON.stringify(post_data);
            $.post("mod.php", post_data_str, function (data) {
                onOfflineRet(data);
            }, "json");
        }
        function onOnline(obj_id){
            function onOnlineRet(data){
                if (data["iRet"] != 0) {
                    alert("更新失败:" + data["sMsg"]);
                    return;
                }
                $("#myModal").modal('hide');
                getPrizeLibConfigFromDb();
            }
            var post_data = {action: "OnlinePrizeLib", token: g_token, "data": {obj_id: obj_id}};
            var post_data_str = JSON.stringify(post_data);
            $.post("mod.php", post_data_str, function (data) {
                onOnlineRet(data);
            }, "json");
        }
        function onEditPrizeLibConfig(obj_id) {
            function onEditInner() {
                var new_value = parseInt($("#dialog_input_value_edit").val());
                if (isNaN(new_value) || new_value < 0) {
                    alert("剩余数量需要>=0");
                    return false;
                }
                var post_data = {action: "UpdatePrizeLibConfig", token: g_token, "data": {obj_id: obj_id, left_num:new_value}};
                var post_data_str = JSON.stringify(post_data);
                $.post("mod.php", post_data_str, function (data) {
                    onEditPrizeLibConfigRet(data);
                }, "json");
            }
            function onEditPrizeLibConfigRet(data) {
                if (data["iRet"] != 0) {
                    alert("更新失败:" + data["sMsg"]);
                    return;
                }
                $("#myModal").modal('hide');
                getPrizeLibConfigFromDb();
            }
            var prizeObject = getPrizeObj(obj_id);
            var left_num = prizeObject["left_num"];
            $("#dialog_input_value_edit").val(left_num);
            var prize_name = getPrizeName(prizeObject["prize_id"]);
            $("#myModalLabel").html("设置-"+prize_name+"-剩余数量");
            document.getElementById("dialog_button_ok").onclick = function () {
                onEditInner();
            }
            $('#myModal').modal({
                keyboard: true
            })
        }
    }

    function getIntval(a) {
        var b = "" + a;
        b = b.replace(/^\s+/, '');
        b = b.replace(/\s+$/, '');
        var i = parseInt(b);
        if (isNaN(i)) {
            i = -1;
        }
        return i;
    }
    function BrocastType2Str(broadcast_type) {
        var arrTypes = {
            "max_gold": "最大金币",
            "killnum": "击杀",
            "critical_strike": "暴击",
            "big_prize": "大奖"
        }
        if (typeof arrTypes[broadcast_type] != "undefined") {
            return arrTypes[broadcast_type];
        }
        return broadcast_type;
    }
}