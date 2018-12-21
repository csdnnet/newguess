function ComeDataReport() {
    var m_this = this;
    var m_prizelib_data = {};
    this.init = function () {
        window.document.title = '来抽奖--活跃数据';
        getDataReportFromDb();
    }

    this.queryDataReport = function () {
        getDataReportFromDb();
    }

    function getDataReportFromDb() {
        var m_this = this;
        var post_data = {action: "GetComeDataReport", token: g_token, "data": {}};
        var post_data_str = JSON.stringify(post_data);
        $.post("mod.php", post_data_str, function (data) {
            ongetDataReportFromDbRet(data);
        }, "json");
    }

    function ongetDataReportFromDbRet(data) {
        var ret = data['iRet'];
        if (data['iRet'] != 0) {
            alert("拉取数据失败:" + data['sMsg']);
            return;
        }
        var records = data["data"];
        var html_table = '<table class="table table-bordered"><thead>';
        for (var x in records[0]){
            html_table += '<th>'+x+'</th>';
        }
        html_table += '</thead><tbody>';
        for (var records_index in records) {
            var record = records[records_index];
            html_table += '<tr>';
            for (var x in record){
                html_table += '<td>'+record[x]+'</td>';
            }
            html_table += '</tr>';
        }
        html_table += '</tbody></table>';
        $("#bcp_list_tab_wrap").html(html_table);
    }
}

function ComePrizeReport() {
    var m_this = this;
    var m_prizelib_data = {};
    this.init = function () {
        window.document.title = '来抽奖--奖品报表';
        getPrizeReportFromDb();
    }

    this.queryDataReport = function () {
        getPrizeReportFromDb();
    }

    function getPrizeReportFromDb() {
        var m_this = this;
        var post_data = {action: "GetComePrizeReport", "data": {}};
        var post_data_str = JSON.stringify(post_data);
        $.post("mod.php", post_data_str, function (data) {
            ongetPrizeReportFromDbRet(data);
        }, "json");
    }

    function ongetPrizeReportFromDbRet(data) {
        var ret = data['iRet'];
        if (data['iRet'] != 0) {
            alert("拉取数据失败:" + data['sMsg']);
            return;
        }
        var records = data["data"];
        var html_table = '<table class="table table-bordered"><thead>';
        for (var x in records[0]){
            html_table += '<th>'+x+'</th>';
        }
        html_table += '</thead><tbody>';
        for (var records_index in records) {
            var record = records[records_index];
            html_table += '<tr>';
            for (var x in record){
                html_table += '<td>'+record[x]+'</td>';
            }
            html_table += '</tr>';
        }
        html_table += '</tbody></table>';
        $("#bcp_list_tab_wrap").html(html_table);
    }
}

