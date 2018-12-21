function server_init_high_charts() {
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
            {title: {text: '用户数'}},
            {title: {text: '金币'}, opposite: true},
            {title: {text: '次数'}}
            //{title: {text: '内存占用(M)'}, opposite: true},
            //{title: {text: '平均处理时间(毫秒)'}, opposite: true}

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

function server_admin() {
    this.init = function () {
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
        $("#start_tm").val(today + " " + get2Num(t.getHours()) + ":"+get2Num(t.getMinutes()) + ":00");
        
        var t2 = new Date();
        t2.setTime(t2.getTime() + 10 * 60 * 1000)
        var today = t2.getFullYear() + "-" + get2Num(t2.getMonth() + 1) + "-" + get2Num(t2.getDate());
        $("#end_tm").val(today + " " + get2Num(t2.getHours()) + ":"+get2Num(t2.getMinutes()) + ":00");
        $('#start_tm').datetimepicker({format: 'YYYY-MM-DD HH:mm:ss'});
        $('#end_tm').datetimepicker({format: 'YYYY-MM-DD HH:mm:ss'});

        $("#btnRefresh").click(function () {
            getServerStat();
            return false;
        });
        server_init_high_charts();
        getServerStat();
    }

    function getServerStat() {
        var start_tm = $("#start_tm").val();
        var end_tm = $("#end_tm").val();
        var server_id = $("#server_id").val();
        var params = {start_tm: start_tm, end_tm: end_tm, server_id: server_id};
        var post_data = {action: "QueryServerStat", token: g_token, "data": params};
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
        $("#active_today").html(data["active_today"]);
        var records = data["records"];
        var records_ts = {};
        for (var i = 0; i < records.length; i++) {
            var ts = parseInt(records[i]["ctime"]);
            if (typeof records[i]["stat"] == "string") {
                records_ts[ts] = eval('(' + records[i]["stat"] + ')');
            }
            else{
                records_ts[ts] = records[i]["stat"];
            }
        }
        for (var ts in records_ts) {
            if (typeof records_ts[ts]["process_time"] == "undefined") {
                continue;
            }
            var process_times = records_ts[ts]["process_time"];
            var total_num = 0;
            var total_time = 0;
            for (var key in process_times) {
                if (key.match(/_num$/)) {
                    total_num += parseInt(process_times[key]);
                } else if (key.match(/_time$/)) {
                    total_time += parseInt(process_times[key]);
                }
            }
            var avg_process_time = 0;
            if (total_num > 0) {
                avg_process_time = total_time / total_num;
            }
            records_ts[ts]["avg_process_time"] = avg_process_time;
            records_ts[ts]["total_msg_num"] = total_num;
        }

        var arrSeriesConfig = [
            {name: "用户数", data_path: "user_count", config: {yAxis: 0, visible: true}},
            {name: "新用户数", data_path: "new_user_count", config: {yAxis: 0, visible: true}},
            {name: "耗费金币", data_path: "cost_gold", config: {yAxis: 1, visible: false}},
            {name: "返还金币", data_path: "return_gold", config: {yAxis: 1, visible: false}},
            {name: "金币广播", data_path: "broad_cast_1", config: {yAxis: 2, visible: false}},
            {name: "击杀广播", data_path: "broad_cast_2", config: {yAxis: 2, visible: false}},
            {name: "暴击广播", data_path: "broad_cast_3", config: {yAxis: 2, visible: false}},
			{name: "大奖次数", data_path: "big_prize", config: {yAxis: 2, visible: false}},
			
            {name: "攻击次数", data_path: "attack_num", config: {yAxis: 2, visible: false}},
			{name: "暴击次数", data_path: "cs_num", config: {yAxis: 2, visible: false}},
            {name: "击杀怪物数量", data_path: "kill_num", config: {yAxis: 2, visible: false}},
			
            {name: "处理消息数量", data_path: "total_msg_num", config: {yAxis: 2, visible: false}},
			{name: "错误数量", data_path: "error_num", config: {yAxis: 2, visible: false}}
			
			//{name: "平均处理时间", data_path: "avg_process_time", "data_type": "float", config: {yAxis: 4, visible: false}},
            //{name: "连接数", data_path: "connect_count", config: {yAxis: 0, visible: false}},
            //{name: "内存占用", data_path: "memory_use", "data_type": "float", config: {yAxis: 3, visible: false}},
            //{name: "获得金币广播阈值", data_path: "gold_threshod", config: {yAxis: 1, visible: false}}
        ];

        var series = [];
        for (var i = 0; i < arrSeriesConfig.length; i++) {
            var series_data = getDataFromJson(records_ts, arrSeriesConfig[i]);
            series.push(series_data);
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
    function getDataFromJson(records, seriesConfig) {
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
            var data_ts = getValueFromJson(records[cur_ts2], data_path);
            if (data_ts != null) {
                if (seriesConfig["data_type"] == "float") {
                    data_ts = parseFloat(data_ts);
                } else {
                    data_ts = parseInt(data_ts);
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