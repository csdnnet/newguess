function server_command() {
    this.init = function () {
        initDateControl();

        $("#btnCommandRefresh").click(function () {
            queryRemoteCommands();
            return false;
        });
        $("#btnCommandAdd").click(function () {
            addServerCommand();
            return false;
        });
        onQueryServerIps();
    }
    function onQueryServerIps() {
        getActionData("queryAllServers", {}, onQueryServerIpsRet);
    }
    function onQueryServerIpsRet(rsp) {
        var records = rsp.records;
        var device_ids = [];
        var server_ip_select = document.getElementById("server_ip");
        var command_pop_sever_ip = document.getElementById("command_pop_sever_ip");
        
        var option = document.createElement('option');
        option.value = "all";
        option.text = "所有";
        server_ip_select.add(option);
        var option = document.createElement('option');
        option.value = "all";
        option.text = "所有";
        command_pop_sever_ip.add(option);
        
        for (var i = 0; i < records.length; i++) {
            var device_id = records[i];
            var option = document.createElement('option');
            option.value = option.text = device_id;
            server_ip_select.add(option);
            var option = document.createElement('option');
            option.value = option.text = device_id;
            server_ip_select.add(option);
            command_pop_sever_ip.add(option);
        }
        queryRemoteCommands();
    }
    /////////////////////////////////////////////////////////////////////////
    function getActionData(action, params, callback) {
        var post_data = {action: action, "data": params};
        var post_data_str = JSON.stringify(post_data);
        
        $.post("mod.php", post_data_str, function (data) {
            callback(data);
        }, "json");
    }
    function initDateControl() {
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
        t.setTime(t.getTime())
        var today = t.getFullYear() + "-" + get2Num(t.getMonth() + 1) + "-" + get2Num(t.getDate());
        $("#start_tm").val(today + " 00:00:00");

        var t2 = new Date();
        var today2 = t2.getFullYear() + "-" + get2Num(t2.getMonth() + 1) + "-" + get2Num(t2.getDate());

        $("#end_tm").val(today2 + " 23:59:59");

        $('#start_tm').datetimepicker({format: 'YYYY-MM-DD HH:mm:ss'});
        $('#end_tm').datetimepicker({format: 'YYYY-MM-DD HH:mm:ss'});
    }
    function get2Num(a) {
        if (a < 10) {
            return "0" + a;
        }
        return "" + a;
    }
    //////////////////////////////////////////////////////////////////////////
    function queryRemoteCommands() {
        function onQueryCommandsRet(rsp) {
            if (rsp.iRet != 0) {
                alert(rsp.sMsg);
                return;
            }
            var records = rsp.records;
            fillTable(records);
        }
        function getResultDesc(results) {
            return results;
        }
        function getResultIps(result){
            var ip_num = 0;
            for (var x in result){
                ip_num++;
            }
            return ip_num;
        }
        function fillTable(records) {
            var html_table = '<table class="table table-bordered" style="cell-padding:10px;font-family:Helvetica Neue",Helvetica,Arial,sans-serif"><thead><th style="padding-left:20px;text-align:center">命令</th><th>服务器IP</th><th style="min-width:100px;">创建时间</th><th>执行结果</th></thead><tbody>';
            for (var i = 0; i < records.length; i++) {
                var record = records[i];
                var server_ips = record["server_ip"].replace(/,/g, "<br/>");
                var html_row = '<tr class="success">';
                html_row += '<td style="vertical-align:middle;padding-left:20px;width:200px">' + record["command"] + '</td>';
                html_row += '<td style="vertical-align:middle;width:120px">' + server_ips + '</td>';
                html_row += '<td style="vertical-align:middle;width:120px">' + record["ctime"] + '</td>';
                
                var html_ips = '<table class="table table-bordered" style="cell-padding:0px;margin:0px;">';
                for (var ip in record["result"]){
                    var html_row_ip = '<tr class="success">';
                    html_row_ip += '<td style="vertical-align:middle;width:120px">'+ip+'</td>'
                    var ip_result = getResultDesc(record["result"][ip]);
                    var rows = ip_result.length;
                    var command_desc = ip_result.join("\n");
                    html_row_ip += '<td style="vertical-align:middle;"><div style="width:1000px;"><textarea  spellcheck="false" rows="' + rows + '" wrap="off" style="width:100%;background-color:#dff0d8;border:0px">' + command_desc + '</textarea></div></td>';
                    
                    html_row_ip += '</tr>';
                    html_ips += html_row_ip;
                }
                html_ips += '</table>'
                
                html_row += '<td style="padding:0px;">' + html_ips + '</td>';
                html_row += '</tr>';
                
                html_table += html_row;
            }
            html_table += '</tbody></table>';
            $("#command_list_wraper").html(html_table);
        }
        ///////////////////////////////////
        var start_tm = $("#start_tm").val();
        var end_tm = $("#end_tm").val();
        var server_ip = $("#server_ip").val();
        var command = $("#command").val();

        getActionData("queryCommands", {start_tm: start_tm, end_tm: end_tm, server_ip: server_ip, command: command}, onQueryCommandsRet);
    }

    function addServerCommand() {
        function onAddCommandSubmit() {
            var server_ips = $("#command_pop_sever_ip").val();
            var command = $("#command_pop_command").val();
            getActionData("execCommand", {server_ips: server_ips, command: command}, onAddServerCommandRet);
        }
        function onAddServerCommandRet(rsp) {
            if (rsp.iRet != 0) {
                alert(rsp.sMsg);
                return;
            }
            $("#command_pop").modal('hide');
            queryRemoteCommands();
        }

        $('#command_pop').modal({
            keyboard: true
        });
        document.getElementById("command_pop_button_ok").onclick = function () {
            onAddCommandSubmit();
        }
    }
}
