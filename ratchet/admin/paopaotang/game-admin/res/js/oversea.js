(function($) {
    $.QS = (function(a) {
        if (a == "") return {};
        var b = {};
        for (var i = 0; i < a.length; ++i) {
            var p = a[i].split('=', 2);
            if (p.length != 2) continue;
            b[p[0]] = decodeURIComponent(p[1].replace(/\+/g, " "));
        }
        return b;
    })(window.location.search.substr(1).split('&'))
})(jQuery);


// (new Date()).Format("yyyy-MM-dd hh:mm:ss.S") ==> 2006-07-02 08:09:04.423   
// (new Date()).Format("yyyy-M-d h:m:s.S")      ==> 2006-7-2 8:9:4.18   
Date.prototype.Format = function(fmt) { //author: meizz   
    var o = {
        "M+": this.getMonth() + 1, //月份   
        "d+": this.getDate(), //日   
        "h+": this.getHours(), //小时   
        "m+": this.getMinutes(), //分   
        "s+": this.getSeconds(), //秒   
        "q+": Math.floor((this.getMonth() + 3) / 3), //季度   
        "S": this.getMilliseconds() //毫秒   
    };
    if (/(y+)/.test(fmt))
        fmt = fmt.replace(RegExp.$1, (this.getFullYear() + "").substr(4 - RegExp.$1.length));
    for (var k in o)
        if (new RegExp("(" + k + ")").test(fmt))
            fmt = fmt.replace(RegExp.$1, (RegExp.$1.length == 1) ? (o[k]) : (("00" + o[k]).substr(("" + o[k]).length)));
    return fmt;
}

Object.defineProperty(
    Object.prototype,
    'renameProperty', {
        writable: false, // Cannot alter this property
        enumerable: false, // Will not show up in a for-in loop.
        configurable: false, // Cannot be deleted via the delete operator
        value: function(oldName, newName) {
            // Do nothing if the names are the same
            if (oldName == newName) {
                return this;
            }
            // Check for the old property name to 
            // avoid a ReferenceError in strict mode.
            if (this.hasOwnProperty(oldName)) {
                this[newName] = this[oldName];
                delete this[oldName];
            }
            return this;
        }
    }
);

Array.prototype.diff = function(a) {
    return this.filter(function(i) {return a.indexOf(i) < 0;});
};

Array.prototype.s_diff = function(a) {
    return this.filter(function(i) {return a.indexOf(i.split(":")[0]) < 0;});
};


Oversea = {};
Oversea.tmp = {};
Oversea.tables = {};
Oversea.existing_lines = [];
Oversea.allowable_lines = [];

Oversea.init_highchats = function() {
    Highcharts.theme = {
        xAxis: {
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


Oversea.row_to_table = function(row) {
    var txt = ""
    txt += "<table id='task_table' class=\"table table-bordered table-hover table-striped table-condensed\" >";
    txt += "<thead><tr><th style='width:120px;'>键</th><th>值</th></tr></thead>";
    txt += "<tbody>";

    $.each(row, function(k, v) {
        if (typeof(v)=="object") {
            v = JSON.stringify(v);
        }

        if ((v + "_").indexOf("://") != -1) {
            v = '<a href="' + v + '" target=_blank ><img src="' + v + '" width="200px" height="200px" ></a>';
        }
        txt += "<tr><td>" + k + "</td><td>" + v + "</td></tr>";
    });

    txt += "</tbody>";
    txt += "</table>";
    return txt;
}


Oversea.view_task = function(task_id) {
    $.getJSON("tools.php?act=get_task&task_id=" + task_id, function(rsp) {
        var txt = Oversea.row_to_table(rsp.data);
        BootstrapDialog.alert(txt);
    });
}


Oversea.view_app_id = function(app_id) {
    $.getJSON("tools.php?act=get_uin&app_id=" + app_id, function(rsp) {
        var txt = Oversea.row_to_table(rsp.data);
        BootstrapDialog.alert(txt);
    });
}


Oversea.lock_unlock = function(host_id, readonly, cb) {
    var lock = readonly == 0 ? 1 : 0;
    var msg = '<div class="form-group has-error">\
                <label class="control-label">确认要锁定此域名, 加锁后官网控制台不可操作?</label>\
                <input type="text" name="l_reason" class="form-control" placeholder="请输入加锁理由" />\
                <span class="help-block">请描述做了哪些关键操作</span>\
            </div>\
            '
    if (!lock) {
        msg = "确认要解锁此域名?";
    }

    BootstrapDialog.confirm({
        message: msg, 
        callback: function(result) {

            if (!result)
                return;
            var reason = "";

            if(lock){
                reason = $(this).closest("div.modal-dialog").find("input[name='l_reason']").val();
                if( !reason ){
                    BootstrapDialog.alert({title: "警告", message: "加锁理由不能为空!", type:BootstrapDialog.TYPE_WARNING});
                    return;
                }
            }
            $.getJSON("tools.php?act=lock_host&host_id=" + host_id + "&lock=" + lock + "&reason=" + reason, function(rsp) {
                if (rsp.code == 0) {
                    if (!cb)
                    {
                        // Oversea.list_host($("#q").val()); 
                        // 优化一下
                        $("#btn_query_host").click();
                    }
                    else
                        cb();
                }
                BootstrapDialog.alert(rsp.msg);
            });
        }
    });
}

Oversea.format_cname = function(value) {
    var value = Oversea.rtrim(value, ".");
    var dns = "?";
    if ("toversea.cdntip.com" == value) {
        dns = "teg";
    } else if (value.endsWith(".hwcdn.net")) {
        dns = "highwinds";
    } else if (value.endsWith(".psicdn.net")) {
        dns = "edgecast";
    } else if (value.endsWith("edgesuite.net") || value.endsWith("edgekey.net")) {
        dns = "akamai";
    } else if (value.endsWith("cdntip.com")) {
        dns = "teg_mainland";
    } else if (value.endsWith("cdnga.net")) {
        dns = "cdnetworks";
    } else if (value.indexOf("juno.gslb")>=0) {
        dns = "juno";
    }
    return dns;
}

Oversea.rtrim = function(value, letter) {
    if (letter == ".") {
        letter = "\\.";
    }
    var regex = new RegExp(letter + "+$");
    return value.replace(regex, '');
}

Oversea.ltrim = function(value, letter) {
    if (letter == ".") {
        letter = "\\.";
    }
    var regex = new RegExp("^" + letter + "+");
    return value.replace(regex, '');
}

Oversea.trim = function(value, letter) {
    letter = letter ? letter : " ";
    return Oversea.ltrim(Oversea.rtrim(value, letter), letter);
}


Oversea.dispatch = function(host_id) {

    var table = $('#dns_table').DataTable();
    table.clear();
    Oversea.existing_lines = [];
    var platforms = [];

    $.getJSON("tools.php?act=get_dns&host_id=" + host_id, function(rsp) {
        if(rsp.code != 0) 
        {
            BootstrapDialog.alert(rsp.msg);
            return;
        }
        platforms = rsp.data.platforms;

        $.each(rsp.data.dns, function(idx, dns_r) {

            Oversea.existing_lines.push(dns_r["line"]);

            var value = Oversea.rtrim(dns_r["value"], ".");

            var dns = Oversea.format_cname(value);

            var btns = [];
            $.each(rsp.data.platforms, function(inx, elem) {
                var color = "btn btn-default btn-xs"
                if (elem == dns.trim()) {
                    color = "btn btn-success btn-xs"
                }
                var btn = "<button onclick='Oversea.change_dns($host_id, \"$line\", \"$platform\")' class=\"$color\">$platform</button>";
                btns.push(btn.replace(/\$host_id/g, host_id).replace(/\$line/g, dns_r["line"]).replace(/\$platform/g, elem).replace(/\$color/g, color));
            });

            var delbtn = "<a onclick='Oversea.delete_dns(this, $host_id, \"$line\")' class=\"$color\">删除</a>";
            btns.push(delbtn.replace(/\$host_id/g, host_id).replace(/\$line/g, dns_r["line"]).replace(/\$color/g, "btn btn-danger btn-xs"));
            
            table.row.add(new Array(
                dns_r["line"],
                //"?",
                dns,
                value,
                btns.join(" ")
            ));
        });

        table.draw(true);

        
    }).done(function(){
        Oversea.get_lines(platforms);
        $("#dns_add").off('click').click(function() {
            Oversea.add_dns(host_id, platforms);
        });
    });

    $("#dispatch_panel").show();
}

Oversea.get_lines = function(platforms){
    if( !Oversea.allowable_lines || !Oversea.allowable_lines.length){
        $.getJSON("tools.php?act=get_allowed_dnslines", function(rsp){
            if(rsp.code == 0){
                Oversea.allowable_lines = rsp.data;
            }else{
                console.log("could not got dns record lines");
                Oversea.allowable_lines = [];
            }
            
        }).done(function(){
            var s_lines = Oversea.allowable_lines.s_diff(Oversea.existing_lines);
            s_lines = s_lines.map(function(x){
                return { id: x.split(":")[0], text:x};
            });
            $("#new_record_option").html("<option></option>").select2({data: s_lines, placeholder: "选择线路", allowClear: true});
        });
    }else{
        var s_lines = Oversea.allowable_lines.s_diff(Oversea.existing_lines);
        s_lines = s_lines.map(function(x){
            return { id: x.split(":")[0], text:x};
        });
        $("#new_record_option").html("<option></option>").select2({data: s_lines, placeholder: "选择线路", allowClear: true});
    }

    $("#new_record_platforms").html("");
    $.each(platforms, function(idx, elem){
        var btn = $("<button>").addClass("btn btn-sm btn-default btn-flat").text(elem).click(function(){
            $(this).siblings().removeClass().addClass("btn btn-sm btn-default btn-flat");
            $(this).removeClass().addClass("btn btn-sm btn-success btn-flat checked");
        });
        $("#new_record_platforms").append(btn);
    });    
    
}

Oversea.add_dns = function(host_id, platforms) {
    console.log(platforms);
    var line = $("#new_record_option").val();
    var platform = $("#new_record_platforms").find("button.checked").text();
    if(!line || !platform){
        alert("请确认参数输入完全");
        return;
    }

    BootstrapDialog.confirm("确定添加【" + line + "】线路到【" + platform + "】平台吗？", function(result){
        if(!result){
            return;
        }
        $.getJSON("tools.php?act=add_dns&host_id=" + host_id + "&line=" + line.split(":")[0] + "&platform=" + platform, function(rsp){
            if(rsp.code == 0){
                var table = $("#dns_table").DataTable();
                var dns = platform;
                var btns = [];
                $.each(platforms, function(inx, elem) {
                    var color = "btn btn-default btn-xs"
                    if (elem == dns.trim()) {
                        color = "btn btn-success btn-xs"
                    }
                    var btn = "<button onclick='Oversea.change_dns($host_id, \"$line\", \"$platform\")' class=\"$color\">$platform</button>";
                    btns.push(btn.replace(/\$host_id/g, host_id).replace(/\$line/g, line).replace(/\$platform/g, elem).replace(/\$color/g, color));
                });
                var delbtn = "<a href='javascript:void(0)' onclick='Oversea.delete_dns(this, $host_id, \"$line\")' class=\"$color\">删除</a>";
                btns.push(delbtn.replace(/\$host_id/g, host_id).replace(/\$line/g, line).replace(/\$color/g, "btn btn-danger btn-xs"));
                table.row.add([
                    line.split(":")[0],
                    dns,
                    rsp.data.edgecname,
                    btns.join(" ")
                ]);
                table.draw();
                $("#new_record_option option[value='"+line+"']").remove();
            }else{
                BootstrapDialog.alert(rsp.msg);
            }
        });

    });

}

Oversea.delete_dns = function(elem, host_id, line){
    console.log(elem);
    BootstrapDialog.confirm("确定删除【" + line + "】线路吗", function(result){
        if(!result) return;
        $.getJSON("tools.php?act=delete_dns&host_id=" + host_id + "&line=" + line.split(":")[0], function(rsp) {
            if (rsp.code == 0) {
                line_text = Oversea.allowable_lines.filter(function(e){return e.split(":")[0].startsWith(line);})[0];
                $("#new_record_option").append($("<option>").text(line_text).val(line));
                var table = $("#dns_table").DataTable();
                table.row( $(elem).closest('tr') ).remove().draw();
            } else {
                BootstrapDialog.alert(rsp.msg);
            }
        });
    });
}

Oversea.change_dns = function(host_id, line, platform) {

    BootstrapDialog.confirm("确定更改【" + line.split(":")[0] + "】线路到【" + platform + "】平台吗？", function(result) {
        if (!result) return;
        $.getJSON("tools.php?act=change_dns&host_id=" + host_id + "&line=" + line.split(":")[0] + "&platform=" + platform, function(rsp) {
            if (rsp.code == 0) {
                var edge_cname = rsp.data.value;
                var plat_name = Oversea.format_cname(edge_cname);
                var row = $("#dns_table td:contains('" + rsp.data.record_line + "')").parent();
                $(row.children()[1]).text(plat_name);
                $(row.children()[2]).text(edge_cname);
                var op_column = $(row.children()[3]);
                op_column.find("button").removeClass();
                op_column.find("button:contains('" + plat_name + "')").addClass("btn btn-success btn-xs");
                op_column.find("button").not("button:contains('" + plat_name + "')").addClass("btn btn-default btn-xs");
            } else {
                BootstrapDialog.alert(rsp.msg);
            }
        });
    });
}


Oversea.draw_host_usage = function(chart_container, host, day, no_cache, q_type) {

    Oversea.init_highchats();

    $.getJSON("tools.php?act=get_host_usage&host=" + host + "&day=" + day + "&no_cache=" + no_cache + "&type=" + q_type, function(rsp) {
        var max = Math.max.apply(Math, rsp.data.raw_data.time_data[q_type]);

        var unit = "bps";
        var unit2 = "Mbps";
        var max_text = '峰值:' + Math.ceil(max / (1000 * 1000)) + unit2;
        if (q_type != "bandwidth") {
            unit = "次";
            unit2 = "次";
            max_text = '峰值:' + max + unit2;
        }

        chart_container.highcharts({
            chart: {
                type: 'areaspline',
                zoomType:'x'
            },
            title: {
                text: rsp.data.raw_data.host + '-' + q_type
            },
            xAxis: {},
            yAxis: {
                title: {
                    text: unit
                },
                plotLines: [{
                    label: { text: max_text },
                    color: 'red',
                    dashStyle: 'dash',
                    value: max,
                    width: 1,
                    zIndex: 99
                }]
            },
            credits: {
                enabled: false
            },
            plotOptions: {areaspline: {fillOpacity: 0.5, connectNulls: true}},
            series: [{
                name: rsp.data.raw_data.start_datetime.substr(0, 10) + '-' + q_type,
                visible: true,
                pointStart: rsp.data.start_ts * 1000,
                pointInterval: 300 * 1000,
                allowPointSelect: true,
                data: rsp.data.raw_data.time_data[q_type]
            }]
        });
    });
}

Oversea.load_userplatforms = function(templateId, containerId) {
    $.getJSON("tools.php?act=list_userplatforms", function(rsp) {
        if (rsp.code != 0) {
            BootstrapDialog.alert("出现错误: <br /><br />" + rsp.msg);
            return;
        }
        var html = template(templateId, { rsp: rsp });
        $("#" + containerId).html(html);
    });
}

Oversea.retry_task = function(task_id) {
    BootstrapDialog.confirm("确认重试此任务?", function(result) {
        if (!result)
            return;
        $.getJSON("tools.php?act=retry_task&task_id=" + task_id, function(rsp) {
            if (rsp.code != 0) {
                BootstrapDialog.alert("出现错误: <br /><br />" + rsp.msg);
                return;
            }
            BootstrapDialog.alert(rsp.msg);
        });
    });
}


Oversea.view_nws_cfg = function(host_id) {

    var dialog = new BootstrapDialog({
        size: BootstrapDialog.SIZE_WIDE,
        title: "查询NWS配置",
        message: function(dialog) {
            content = "<p name='msg'>查询查询中, 请稍候...</p>";
            return content;
        },
        buttons: [{
            label: '关闭',
            icon: 'glyphicon glyphicon-check',
            action: function(dialogItself) {
                dialogItself.close();
            }
        }],
        onshown: function(dialog) {
            $.getJSON("teg_conf.php?act=view_nws_cfg&host_id=" + host_id, function(rsp) {
                if (rsp.code != 0) {
                    BootstrapDialog.alert("出现错误: <br /><br />" + rsp.msg);
                    return;
                }
                //var html = "<pre>" +JSON.stringify(rsp.data, {}, "\t") +  "</pre>";
                var html = Oversea.row_to_table(rsp.data);
                dialog.getModalBody().find("p[name=msg]").html(html);
            });
        }
    });
    dialog.realize();
    dialog.open();
}


Oversea.chage_user_platform = function(app_id, platforms) {
    var dialog = new BootstrapDialog({
        size: BootstrapDialog.SIZE_WIDE,
        title: "修改用户默认下发平台",
        message: function(dialog) {

            var t = "<div>";

            t += '<div class="row">';

            t += '<div class="col-lg-4">';
            t += '<div class="input-group date">';
            t += '  <div class="input-group-addon">';
            t += '    <i class="fa fa-calendar"></i>AppId';
            t += '  </div>';
            t += '  <input type="text" class="form-control pull-right" id="app_id" value="' + app_id + '" >';
            t += '</div>';
            t += '</div><!-- col-lg-4 -->';

            t += '<div class="col-lg-4">';
            t += '<div class="input-group">';
            t += '  <div class="input-group-addon">';
            t += '    <i class="fa fa-host"></i>平台清单';
            t += '  </div>';
            t += '  <input type="text" class="form-control pull-right" id="platform" value="' + platforms + '" >';
            t += '</div>';
            t += '</div><!-- col-lg-4 -->';

            t += '<div class="col-lg-4">';
            t += '<div class="input-group">';
            t += '  <input type="button" class="btn btn-success" id="btn_set" value="设置">';
            t += '</div>';
            t += '</div><!-- col-lg-4 -->';

            t += '  </h3>';
            t += '</div>';
            t += '</div>';
            var content = $(t);

            content.find("#btn_set").click(function() {
                var new_app_id = content.find("#app_id").val();
                var new_platforms = content.find("#platform").val();

                var msg = "确认要设置[" + new_app_id + "]默认下发域名至[" + new_platforms + "]平台吗?";
                if (new_platforms == "")
                    msg = "确认为让[" + new_app_id + "]无法在海外控制台接入域名吗?";

                BootstrapDialog.confirm(msg, function(result) {
                    if (!result)
                        return;
                    $.getJSON("tools.php?act=update_userplatform&app_id=" + new_app_id + "&platforms=" + new_platforms, function(rsp) {
                        BootstrapDialog.alert(rsp.msg);
                        if (rsp.code == 0) {
                            Oversea.load_userplatforms("text1", "win1");
                            dialog.close();
                        }
                    });
                });
            });

            return content;
        },
        buttons: [{
            label: '关闭',
            icon: 'glyphicon glyphicon-check',
            action: function(dialogItself) {
                dialogItself.close();
            }
        }],
        onshown: function(dialog) {}
    });
    dialog.realize();
    dialog.open();
}

Oversea.usage = function(host) {
    var day = (new Date()).Format("yyyy-MM-dd");
    var no_cache = 0;

    var dialog = new BootstrapDialog({
        size: BootstrapDialog.SIZE_WIDE,
        title: "域名准实时带宽查询",
        message: function(dialog) {

            var t = "<div>";

            t += '<!-- LINE CHART -->';
            t += '<div class="row">';

            t += '<div class="col-lg-3">';
            t += '<div class="input-group date">';
            t += '  <div class="input-group-addon">';
            t += '    <i class="fa fa-calendar"></i>日期';
            t += '  </div>';
            t += '  <input type="text" class="form-control pull-right start_day" >';
            t += '</div>';
            t += '</div><!-- col-lg-4 -->';

            t += '<div class="col-lg-4">';
            t += '<div class="input-group">';
            t += '  <div class="input-group-addon">';
            t += '    <i class="fa fa-host"></i>域名';
            t += '  </div>';
            t += '  <input type="text" class="form-control pull-right host_name" value="' + host + '">';
            t += '</div>';
            t += '</div><!-- col-lg-4 -->';

            t += '<div class="col-lg-3">';
            t += '<div class="input-group">';
            t += '  <div class="input-group-addon">';
            t += '    <i class="fa fa-host"></i>类型';
            t += '  </div>';
            t += '<select class="form-control q_type" >';
            t += ' <option value="bandwidth" selected="selected">带宽</option>';
            t += ' <option value="requests" >请求数</option>';
            t += '</select> ';
            t += '</div>';
            t += '</div><!-- col-lg-4 -->';

            t += '<div class="col-lg-2">';
            t += '<div class="input-group">';
            t += '  <input type="button" class="btn btn-success" id="btn_query" value="查询">';
            t += '</div>';
            t += '</div><!-- col-lg-4 -->';

            t += '</div>';


            t += '<div class="chart" id="line-chart" style="height: 300px;padding-top:5px;"></div>';

            t += '</div>';
            var content = $(t);
            return content;
        },
        buttons: [{
            label: '关闭',
            icon: 'glyphicon glyphicon-check',
            action: function(dialogItself) {
                dialogItself.close();
            }
        }],
        onshown: function(dialog) {
            console.log("dialog.onshown");

            var chart = dialog.getModalBody().find("#line-chart");
            var date_obj = dialog.getModalBody().find(".start_day");
            var host_obj = dialog.getModalBody().find(".host_name");
            var q_type_obj = dialog.getModalBody().find(".q_type");

            date_obj.datepicker({
                startView: 0,
                todayBtn: "linked",
                keyboardNavigation: false,
                forceParse: false,
                autoclose: true,
                language: 'cn',
                format: "yyyy-mm-dd"
            });
            date_obj.datepicker('setDate', '0d')

            var last_day = "";
            date_obj.change(function() {
                var day = date_obj.val();
                if (last_day == day)
                    return;
                last_day = day;
                chart.html("<br /><p>努力查询" + host_obj.val() + "的数据, 大概要花费10秒...</p>");
                Oversea.draw_host_usage(chart, host_obj.val(), day, 0, q_type_obj.val());
            });

            $("#btn_query").click(function() {
                chart.html("<br /><p>努力查询" + host_obj.val() + "的数据, 大概要花费10秒...</p>");
                Oversea.draw_host_usage(chart, host_obj.val(), date_obj.val(), 0, q_type_obj.val());
            });

            chart.html("<br /><p>努力查询" + host_obj.val() + "的数据, 大概要花费10秒...</p>");
            Oversea.draw_host_usage(chart, host_obj.val(), date_obj.val(), 0, q_type_obj.val());
        }
    });
    dialog.realize();
    dialog.open();
}


Oversea.list_task = function(host_id) {
    $.getJSON("tools.php?act=list_task&host_id=" + host_id, function(rsp) {

        //console.log(rsp);

        var dialog = BootstrapDialog.show({
            size: BootstrapDialog.SIZE_WIDE,
            title: "配置任务清单",
            message: function(dialog) {
                var content = $('<div><table class="table table-bordered table-striped table-hover" ><thead><tr><th>id</th><th>status</th><th>ckey</th><th>retry</th><th>create</th><th>complete</th></tr></thead><tbody></tbody></table></div>');
                var tb = content.find('table');
                var table = tb.DataTable({ "bFilter": false, "bLengthChange": true, "bPaginage": true, "bSort": false });
                table.clear();
                //content.append("<p><input class='btn btn-primary btn-xs' value=\"\" type=\"button\" onclick=\"Oversea.new_task("+host_id+")\" /></p>");

                $.each(rsp.data, function(idx, t) {
                    var ckey = "";
                    ckey += "<input class='btn btn-primary btn-xs' value=\"变更 " + t["ckey"] + "\" type=\"button\" onclick=\"Oversea.view_task(" + t["task_id"] + ")\" /> ";
                    ckey += "<input class='btn btn-primary btn-xs' value=\"重试\" type=\"button\" onclick=\"Oversea.retry_task(" + t["task_id"] + ")\" />";
                    table.row.add(new Array(t["task_id"], t["status"], ckey, t["retry"], t["create_time"], t["complete_time"]));
                });

                table.draw();
                return content;
            },
            buttons: [{
                label: '关闭',
                action: function(dialogItself) {
                    dialogItself.close();
                }
            }]
        });
    });
}


Oversea.syntaxHighlight = function(json) {

    if (typeof json != 'string') {
        json = JSON.stringify(json, undefined, 2);
    } else {
        json = JSON.stringify(JSON.parse(json), undefined, 2);
    }
    json = json.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    return json.replace(/("(\\u[a-zA-Z0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false|null)\b|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?)/g, function(match) {
        var cls = 'number';
        if (/^"/.test(match)) {
            if (/:$/.test(match)) {
                cls = 'key';
            } else {
                cls = 'string';
            }
        } else if (/true|false/.test(match)) {
            cls = 'boolean';
        } else if (/null/.test(match)) {
            cls = 'null';
        }
        return '<span class="' + cls + '">' + match + '</span>';
    });
}

Oversea.host_detail = function(host) {
    var field_map = {
        "host_id": "ID(host_id)",
        "app_id": "AppID(app_id)",
        "project_id": "项目ID(project_id)",
        "host": "加速域名(host)",
        "platforms": "已下发平台(platforms)",
        "cname": "CNAME(cname)",
        "host_type": "接入方式(host_type)",
        "service_type": "加速类型(service_type)",
        "status": "审核状态(status)",
        "cdn_status": "部署状态(cdn_status)",
        "origin": "源站(origin)",
        "fwd_host": "回源Host(fwd_host)",
        "refer": "防盗链(refer)",
        "cache": "缓存规则(cache)",
        "furl_cache": "全路径缓存(furl_cache)",
        "rsp_header": "自定义响应头(rsp_header)",
        "https": "HTTPS权限(https)",
        "middle": "中间源(middle)",
        "l3": "跨国专线(l3)",
        "readonly": "运维锁(readonly)",
        "deleted": "删除状态(deleted)",
        "create_time": "创建时间(create_time)",
        "update_time": "更新时间(update_time)"
    }

    $.getJSON("tools.php?act=host_detail&host=" + host, function(rsp) {

        var host = rsp.data["common"];

        $.each(["cache", "refer", "rsp_header", "https"], function(index, elem) {
            if (host.hasOwnProperty(elem)) {
                host[elem] = "<pre>" + Oversea.syntaxHighlight(host[elem]) + "</pre>"
            }
        });

        var dialog = BootstrapDialog.show({
            size: BootstrapDialog.SIZE_WIDE,
            title: "域名详情-" + host["host"],

            message: function(dialog) {

                var pri = "";
                $.each(rsp.data["platform"], function(plat, item) {
                    pri += "<h3>平台: " + plat + "</h3>";
                    pri += Oversea.row_to_table(item);
                });

                var h = "<div class=\"tabbable\">";
                h += '<ul class="nav nav-tabs">';
                h += '<li role="presentation" class="active"><a href="#publicData" data-toggle="tab">公共属性</a></li>';
                h += '<li role="presentation" ><a href="#platformData" data-toggle="tab">私有属性</a></li>';
                h += '</ul>';
                h += '<div class="tab-content">';
                h += '<div class="tab-pane active" id="publicData">';
                h += '<table id="publicDataTab" class="table table-bordered table-hover table-condensed"  style="margin-top:3px;"><thead><tr><th style="width:200px;">字段</th><th >值</th></tr></thead><tbody></tbody></table>';
                h += '</div>';
                h += '<div class="tab-pane" id="platformData" >';
                h += pri;
                h += '</div>';
                h += '</div><!-- tab-content -->';
                h += '</div>';

                var $content = $(h);
                var host_detail = $content.find('#publicDataTab');
                var table = host_detail.DataTable({ "bStateSave": true, "aLengthMenu": [50, 100], "bFilter": false, "bLengthChange": false, "bPaginage": true, "bSort": false });
                table.clear();

                $.each(field_map, function(before, after) {
                    host.renameProperty(before, after);
                });

                $.each(host, function(k, v) {
                    table.row.add(new Array(k, v));
                });
                table.draw();
                return $content;
            },
            buttons: [{
                label: '关闭',
                action: function(dialogItself) {
                    dialogItself.close();
                }
            }]
        });
    });
}


Oversea.update_platform = function(host_id) {
    $.getJSON("tools.php?act=host_detail&host_id=" + host_id, function(rsp) {
        var platforms = rsp.data.common.platforms;
        BootstrapDialog.show({
            title: "多平台下发配置",
            message: function(dialog) {
                var h = '<p><input type="text" class="form-control " id="platforms" value="' + platforms + '" > <br />';
                h += '<input type="button" class="btn btn-success" id="btn_set" value="设置"> 支持: teg highwinds akamai edgecast, 注意顺序!';
                h += '</p>';

                var $content = $(h);

                $content.find("#btn_set").click(function() {
                    var new_platforms = $content.find("#platforms").val();

                    BootstrapDialog.confirm("确认要修改[" + platforms + "]为[" + new_platforms + "]?", function(result) {
                        if (!result)
                            return;
                        $.getJSON("tools.php?act=update_platform&host_id=" + host_id + "&platforms=" + new_platforms, function(rsp) {
                            if (rsp.code == 0) {
                                BootstrapDialog.alert(rsp.msg);
                            } else {
                                BootstrapDialog.alert("执行失败: \n\n" + rsp.msg);
                            }
                        });
                    });
                });

                return $content;
            },
            buttons: [{
                label: '关闭',
                action: function(dialogItself) {
                    dialogItself.close();
                }
            }]
        });
    });
}


Oversea.https_config = function(host_id) {
    $.getJSON("tools.php?act=host_detail&host_id=" + host_id, function(rsp) {
        var platforms = rsp.data.common.platforms;
        BootstrapDialog.show({
            size: BootstrapDialog.SIZE_WIDE,
            title: "https配置",
            message: function(dialog) {
                var h = '';
                h += '<table class="table table-bordered table-hover table-condensed table-striped">';
                h += '<thead><tr><th style="width:60px;">项目</th><th >值</th></tr></thead>';
                h += '<tbody>';
                h += '<tr><td>域名</td><td>' + rsp.data.common.host + ", host_id: " + host_id + '</tr>';
                h += '<tr><td>平台</td><td>' + platforms + '</td></tr>';
                h += '<tr><td>类型</td><td><select class="form-control q_type" style="width:200px;" >';
                h += ' <option value="0" >关闭</option>';
                h += ' <option value="1" selected="selected" >https访问, http回源</option>';
                h += ' <option value="2" >https访问,https回源</option>';
                h += '</select></td></tr>';
                //h += '<tr id="t_q_cn" ><td>CN</td><td><input type="text" class="form-control q_cn" value="' + rsp.data.common.host + '" ></td></tr>';
                h += '<tr id="t_q_crt" ><td>CRT</td><td><input class="form-control q_crt" rows="3" type="file" name="file-crt"></input></td></tr>';
                h += '<tr id="t_q_key" ><td>KEY</td><td><input class="form-control q_key" rows="3" type="file" name="file-key"></input></td></tr>';
                h += '</tbody>';
                h += '</table>';
                h += '<p>';
                h += '<input type="button" class="btn btn-success" id="btn_set1" value="保存修改">';
                h += '</p>';

                var $content = $(h);

                $content.find("#btn_set1").click(function() {


                    var q_type = $content.find(".q_type").val();
                    var q_key = $content.find(".q_key")[0].files[0];
                    var q_crt = $content.find(".q_crt")[0].files[0];
                    var q_cn = $content.find(".q_cn").val();

                    var formData = new FormData();
                    formData.append("type", q_type);
                    //formData.append("common_name", q_cn);
                    formData.append("key", q_key);
                    formData.append("crt", q_crt);


                    BootstrapDialog.confirm("确认要保存https配置?", function(result) {
                        if (!result)
                            return;

                        $.post({
                            url: "tools.php?act=set_https&host_id=" + host_id,
                            data: formData,
                            success: function(rsp) {
                                if (rsp.code == 0) {
                                    BootstrapDialog.alert(rsp.msg);
                                } else {
                                    BootstrapDialog.alert("执行失败: \n\n" + rsp.msg);
                                }
                            },
                            contentType: false,
                            processData: false,
                            dataType: "json"
                        });
                    });
                });

                return $content;
            },
            buttons: [{
                label: '关闭',
                action: function(dialogItself) {
                    dialogItself.close();
                }
            }]
        });
    });
}


Oversea.list_host = function(q) {
    q = Oversea.trim(q, " ");
    console.log("list_host(" + q + ")");
    $("#dispatch_panel").hide();

    $.getJSON("tools.php?act=list_host&q=" + q, function(rsp) {
        $("#host_list").show();

        var table = $('#task_table_1').DataTable({ "bStateSave": true, "aLengthMenu": [20, 100], retrieve: true });
        table.clear();

        var cnt = rsp.data.hosts.length;
        for (var i = 0; i < cnt; i++) {
            var item = rsp.data.hosts[i];
            var url = "/swift/oversea/task_info.html?task_id=";
            var update_url = "/swift/oversea/update_host.html?task_id=";
            var lock_msg = item["readonly"] == 1 ? "解锁" : "加锁";
            var lock_css = item["readonly"] == 1 ? "btn-danger" : "btn-primary";

            var buttons = "";
            buttons = "<input type='button' value='" + lock_msg + "' class='btn " + lock_css + " btn-xs' onclick='Oversea.lock_unlock(" + item["host_id"] + "," + item["readonly"] + ")' /> ";
            buttons += "<input type='button' value='流量' class='btn btn-success btn-xs' onclick=\"Oversea.usage('" + item["host"] + "')\" />";

            buttons += " <div class='btn-group'>";
            buttons += "  <button type='button' class='btn btn-primary btn-xs dropdown-toggle' data-toggle='dropdown' aria-expanded='false'>高级 <span class='caret'></span></button>";
            buttons += "  <ul class='dropdown-menu' role='menu'>";
            buttons += "    <li><a href=\"#\" onclick='Oversea.list_task(" + item["host_id"] + ")'><span class=\"glyphicon glyphicon-star\"></span>变更历史</a></li>";
            buttons += "    <li><a href=\"#\" onclick='Oversea.dispatch(" + item["host_id"] + ")' ><span class=\"glyphicon glyphicon-star\"></span>DNS调度</a></li>";
            buttons += "    <li><a href=\"#\" onclick='Oversea.update_platform(" + item["host_id"] + ")' ><span class=\"glyphicon glyphicon-star\"></span>平台变更</a></li>";
            buttons += "    <li><a href=\"http://console.qcloud.com/cdn/access_oversea?cdndebug=" + item["app_id"] + "\" target=_blank ><span class=\"glyphicon glyphicon-star\"></span>主人态</a></li>";
            buttons += "    <li><a href=\"#\" onclick='Oversea.https_config(" + item["host_id"] + ")' ><span class=\"glyphicon glyphicon-star\"></span>https配置</a></li>";
            buttons += "  </ul>";
            buttons += "</div>";

            var appid_link = "";
            appid_link += "<a href='javascript:void(0);' onclick='Oversea.view_app_id(" + item["app_id"] + ")'>" + item["app_id"] + "</a>";

            var host_link = "";
            host_link += "<a href='javascript:void(0);' onclick=\"Oversea.host_detail('" + item["host"] + "')\">" + item["host"] + "</a> ";

            table.row.add(new Array(
                buttons,
                item["cdn_status"],
                host_link,
                item["host_id"],
                appid_link,
                item["platforms"],
                item["create_time"]
            ));
        }

        table.draw();
    });
}


Oversea.purge = function(urls_id, type) {
    var urls = $("#" + urls_id).val();

    $.post("cache_mgr.php?act=purge", { "urls": urls, "type": type}, function(rsp) {
        BootstrapDialog.alert(rsp.msg);
    }, "json");
}


Oversea.prefetch = function(urls_id) {
    var urls = $("#" + urls_id).val();

    $.post("cache_mgr.php?act=prefetch", { "urls": urls }, function(rsp) {
        BootstrapDialog.alert(rsp.msg);
    }, "json");
}

Oversea.view_json_rows = function (v) {
    var this_ = $(v);
    var txt = this_.attr("data").replace(/\\"/g, "\"");
    console.log(txt);

    var dat = JSON.parse(txt);
    var html = Oversea.row_to_table(dat);

    var dialog = BootstrapDialog.show({
        size: BootstrapDialog.SIZE_WIDE,
        title: "操作数据",
        message: function(dialog) {
            var content = $(html);
            return content;
        },
        buttons: [{
            label: '关闭',
            action: function(dialogItself){
                dialogItself.close();
            }
        }]
    });
}

