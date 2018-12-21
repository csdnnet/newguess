function ActiveNewReport() {
    this.init = function () {
        queryActiveNew();
    }
    this.onQueryActiveNew = function () {
        queryActiveNew();
    }
    function queryActiveNew() {
        var m_this = this;
        var post_data = {action: "GetDayUserStatis", token: g_token, "data": {}};
        var post_data_str = JSON.stringify(post_data);
        $.post("mod.php", post_data_str, function (data) {
            queryActiveNewRet(data);
        }, "json");
    }
    function getKeyNum(data){
            var keyNum = 0;
            for (var x in data){
                    keyNum++;
            }
            return keyNum;
    }
    function queryActiveNewRet(data) {
        var ret = data['iRet'];
        if (data['iRet'] != 0) {
            alert("拉取数据失败:" + data['sMsg']);
            return;
        }
		var records = data["records"];
		var html_table = '<table class="table table-bordered table_report"><thead>';
		
		html_table +='<tr>';
		for (var key in records[0]){
			if(key == "日期"){
				html_table += '<th rowspan="2" style="text-align:center;vertical-align:middle">'+key+'</th>';
			}
			else{
				var colspan = getKeyNum(records[0][key]);
				html_table += '<th colspan="'+colspan+'" style="text-align:center">'+key+'</th>';
			}
		}
		html_table +='</tr>';
		html_table +='<tr>';
		for (var key in records[0]){
			var record_game = records[0][key];
			if(key == "日期"){
				continue;
			}
			for (var x in record_game){
				html_table += '<td>'+x+'</td>';
			}
		}
		html_table +='</tr>';

		html_table += '</thead><tbody>';
		for (var i = 0; i < records.length; i++){
			html_table += '<tr>';
			var record = records[i];
			for (var key in record){
				if(key == "日期"){
					html_table += '<td>'+record[key]+'</td>';
					continue;
				}
				var record_game = record[key];
				for (var x in record_game){
					html_table += '<td>'+record_game[x]+'</td>';
				}
				
			}
			html_table += '</tr>';
		}
        html_table += '</tbody></table>';
        $("#active_new_list_tab_wrap").html(html_table);
    }
}