function game_stat() {
    this.init = function () {
        document.title = "运营查询系统";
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
        $("#start_tm").val(today + " " + get2Num(t.getHours()) + ":" + get2Num(t.getMinutes()) + ":00");

        var t2 = new Date();
        t2.setTime(t2.getTime() + 10 * 60 * 1000)
        var today = t2.getFullYear() + "-" + get2Num(t2.getMonth() + 1) + "-" + get2Num(t2.getDate());
        $("#end_tm").val(today + " " + get2Num(t2.getHours()) + ":" + get2Num(t2.getMinutes()) + ":00");
        $('#start_tm').datetimepicker({format: 'YYYY-MM-DD HH:mm:ss'});
        $('#end_tm').datetimepicker({format: 'YYYY-MM-DD HH:mm:ss'});

        $("#btnRefresh").click(function () {
            getServerStat();
            return false;
        });
        init_high_charts();
        getServerStat();
        
    }

    function getServerStat() {
        var start_tm = $("#start_tm").val();
        var end_tm = $("#end_tm").val();
        var server_id = $("#server_id").val();
        var game_id = $("#game_id").val();
        var params = {start_tm: start_tm, end_tm: end_tm, game_id: game_id, server_id: server_id};
        var post_data = {action: "QueryGameStat", token: g_token, "data": params};
        var post_data_str = JSON.stringify(post_data);
        $.post("mod.php", post_data_str, function (data) {
            onGetServerStatRet(data);
        }, "json");
    }
    function onGetServerStatRet(data) {
        if (data["iRet"] != 0) {
            alert(data["sMsg"]);
            return;
        }
        var select_game_id = $("#game_id").val();
        var records = data["records"];
        var arrSeriesConfig = [
            {name: "PV", data_path: "PV", config: {yAxis: 0, visible: true}},
            {name: "UV", data_path: "UV", config: {yAxis: 0, visible: true}}
        ];
        
        var arr_game_ids = {
            "1":"猜猜乐",
            "2":"签到",
            "3":"炮炮堂",
            "4":"排行榜",
            "5":"大拉霸",
            "6":"金币拉霸",
			"7":"幸运跷跷板"
        };
        if (select_game_id > 0){
            arr_need_game_ids = {};
        }
        else{
            arr_need_game_ids = [1,2,3,4,5,6,7];
        }


        var records_ts = {};
        for (var i = 0; i < records.length; i++) {
            records[i]["stat_info"] = eval('(' + records[i]["stat_info"] + ')');
            var stat_info = records[i]["stat_info"];
            stat_info["game_id"] = records[i]["game_id"];
            stat_info["server_id"] = records[i]["server_id"];
            var ts = parseInt(Date.parse(records[i]["ctime"]) / 1000);
            if (typeof records_ts[ts] == "undefined") {
                records_ts[ts] = [];
            }
            records_ts[ts].push(stat_info);
        }

        var series = [];
        for (var i = 0; i < arrSeriesConfig.length; i++) {
            var series_data = getDataFromJson(records_ts, arrSeriesConfig[i]);
            if (select_game_id > 0){
                series_data["name"] = arr_game_ids[select_game_id]+"-"+series_data["name"];
            }
            else{
                series_data["name"] = "ALL-"+series_data["name"];
            }
            series.push(series_data);
            
            for(var j = 0; j < arr_need_game_ids.length; j++){
                var need_game_id = arr_need_game_ids[j];
                var series_data = getDataFromJson(records_ts, arrSeriesConfig[i],{"game_id":need_game_id});
                series_data["name"] = arr_game_ids[need_game_id]+"-"+series_data["name"];
                series_data["visible"] = false;
                series.push(series_data);
            }
        }
        var uv_opt = uv_default_opt;
        uv_opt.series = series;
        chart = $('#container').highcharts(uv_opt).highcharts();
    }

    function getValueFromJson(json, path) {
        var arrPath = path.split(".");
        var data = json;
        for (var i = 0; i < arrPath.length; i++) {
            var key = arrPath[i];
            if (typeof data != "object" || typeof data[key] == "undefined") {
                return null;
            }
            data = data[key];
        }
        return data;
    }

    function getDataFromJson(records, seriesConfig, arrFilter) {
        var start_tm = $("#start_tm").val();
        var end_tm = $("#end_tm").val();
        var start_ts = Math.round((new Date(start_tm)).getTime() / 1000);
        var end_ts = Math.round((new Date(end_tm)).getTime() / 1000);
        var interval = 60;
        start_ts -= start_ts % interval;
        var cur_ts = start_ts;

        var data_series = [];
        var data_path = seriesConfig["data_path"];
        while (cur_ts < end_ts) {
            var cur_ts2 = cur_ts;
            cur_ts += interval;
            if (typeof records[cur_ts2] == "undefined") {
                data_series.push(null);
                continue;
            }
            var data_ts = null;
            for (var i = 0; i < records[cur_ts2].length; i++) {
                var record = records[cur_ts2][i];
                if (typeof arrFilter != "undefined"){
                    var can_pass = true;
                    for(var filter_key in arrFilter){
                        if (arrFilter[filter_key] != record[filter_key]){
                            can_pass = false;
                            break;
                        }
                    }
                    if (!can_pass){
                        continue;
                    }
                }
                var t_data_ts = getValueFromJson(record, data_path);
                if (t_data_ts != null) {
                    if (seriesConfig["data_type"] == "float") {
                        t_data_ts = parseFloat(t_data_ts);
                    } else {
                        t_data_ts = parseInt(t_data_ts);
                    }
                    if (data_ts == null){
                        data_ts = t_data_ts;
                    }
                    else{
                        data_ts += t_data_ts;
                    }
                }
            }
            data_series.push(data_ts);
        }

        var serie = {
            name: seriesConfig["name"],
            zIndex: 9000,
            visible: true,
            data: data_series,
            pointStart: start_ts * 1000,
            pointInterval: interval * 1000,
            allowPointSelect: true
        };
        for (var key in seriesConfig["config"]) {
            serie[key] = seriesConfig["config"][key];
        }
        return serie;
    }

    function get2Num(a) {
        if (a < 10) {
            return "0" + a;
        }
        return "" + a;
    }
}

function init_high_charts() {
    uv_default_opt = {
        title: {
            text: '曲线图',
            x: -20 //center
        },
        subtitle: {
            text: '',
            x: -20
        },
        xAxis: {
        },
        yAxis: [
            {title: {text: '用户数'}}
        ],
        tooltip: {
            shared: false,
            crosshairs: [{
                    width: 1,
                    color: "red",
                    dashStyle: "longdash"
                }]
        },
        legend: {
            layout: 'vertical',
            align: 'right',
            verticalAlign: 'middle',
            borderWidth: 0
        },
        plotOptions: {
            "credits": {
                "enabled": false
            },
            "area": {
                "marker": {
                    "radius": 2
                },
                "states": {
                    "hover": {
                        "lineWidth": 1
                    }
                },
                "lineWidth": 1,
                "fillColor": {
                    "linearGradient": {
                        "y1": 0,
                        "x2": 0,
                        "x1": 0,
                        "y2": 1
                    },
                    "stops": [[0, "rgba(124,181,236,1)"], [1, "rgba(124,181,236,0.4)"]]
                },
                "threshold": null
            }
        },
        navigation: {
        },
        series: []
    };
    Highcharts.theme = {
        xAxis: {
            //"minRange": 300000,
            "type": "datetime",
            "dateTimeLabelFormats": {
                "day": "%m-%d"
            },
            gridLineWidth: 1,
            lineColor: '#000',
            tickColor: '#000'
        },
        yAxis: {
            minorTickInterval: 'auto',
            lineColor: '#000',
            lineWidth: 1,
            tickWidth: 1,
            tickColor: '#000'
        },
        labels: {
            style: {
                color: '#99b'
            }
        },
        tooltip: {
            dateTimeLabelFormats: {
                "minute": "%Y-%m-%d %H:%M"
            }
        },
        global: {
            useUTC: false
        }
    };

    Highcharts.setOptions(Highcharts.theme);
}