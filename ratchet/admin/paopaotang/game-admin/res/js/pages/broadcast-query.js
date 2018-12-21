function BroadcastQuery(){
    var m_this = this;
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
            getBroadcastFromDb();
            return false;
        });
        getBroadcastFromDb();
    }
    this.queryBroadcast = function(){
        getBroadcastFromDb();
    }
    
    function getBroadcastFromDb(){
        var start_tm = $("#start_tm").val();
        var end_tm = $("#end_tm").val();
        var broadcast_type = $("#broadcast_type").val();
        var user_id = $("#user_id").val();
        
        var params = {start_tm: start_tm, end_tm: end_tm, broadcast_type: broadcast_type, user_id:user_id};
        var post_data = {action: "QueryBroadcast", token: g_token, "data": params};
        var post_data_str = JSON.stringify(post_data);
        
        $.post("mod.php", post_data_str, function (data) {
            onGetBroadcastFromDbRet(data);
        }, "json");
    }

    function msgtype2str(msgtype){
        var arrTypeStr = {
            "1":"金币",
            "2":"击杀",
            "3":"暴击"
        };
        if (typeof arrTypeStr[msgtype] != "undefined"){
            return arrTypeStr[msgtype];
        }
        return msgtype;
    }
    function msgDecode(msg_type, msg){
        if (msg.match(/\[/)){
            var x = eval('('+msg+')');
            return x[0];
        }
        if (msg_type == 1){
            var ms = msg.match(/.*(<img.*>).*?([0-9]+)/);
            if (!ms){
                return "";
            }
            return "击杀"+ms[1]+"得到"+ms[2]+"金币！";
        }
        
        if (msg_type == 2){
            var ms = msg.match(/([0-9]+).*(<img.*>)/);
            if (!ms){
                return "";
            }
            return "今日共击杀"+ms[1]+"个"+ms[2]+"！";
        }
        if (msg_type == 3){
            var ms = msg.match(/.*(<img.*>)/);
            if (!ms){
                return "";
            }
            return "对"+ms[1]+"完美一次暴击！";
        }
        return "";
    }
    function onGetBroadcastFromDbRet(data) {
        function sortBroadcast(a,b){
            if (a["ctime"] > b["ctime"]){
                return -1;
            }
            else if (a["ctime"] < b["ctime"]){
                return 1;
            }
            return 0;
        }
        var ret = data['iRet'];
        if (data['iRet'] != 0) {
            alert("查询失败:" + data['sMsg']);
            return;
        }
        var records = data["records"].sort(sortBroadcast);
        var html_table = '<table class="table table-bordered"><thead><th></th><th>广播时间</th><th>用户ID</th><th>广播类型</th><th>广播内容</th></thead><tbody>';
        for (var i = 0; i < records.length;i++) {
            var record = records[i];
            var msgtype = msgtype2str(record["msg_type"]);
            var msg = msgDecode(record["msg_type"], record["msg"]);
            
            msg = msg.replace(/<img/, '<img style="width:30px;height:30px"')
            html_table += '<tr><td>'+(i+1)+'</td><td>'+record["ctime"]+'</td><td>'+record["user_id"]+'</td><td>'+msgtype+'</td><td>'+msg+'</td></tr>';
        }
        html_table += '</tbody></table>';
        $("#broadcast_tab_wrap").html(html_table);
    }
    
    function get2Num(a) {
        if (a < 10) {
            return "0" + a;
        }
        return "" + a;
    }
}


