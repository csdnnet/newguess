function PaopaotangConfig() {
    var m_this = this;
    var m_config_data = {};
    var m_default_template = {
        "config_type": "2",
        "version": "2",
        "ctime": "2017-10-10 20:11:42",
        "utime": "2017-10-10 20:11:42",
        "config": {
            "version": 2,
            "monistors_config": {
                "1": {
                    "HP": 20,
                    "HitRewardLow": 40,
                    "HitRewardHigh": 80,
                    "KillRewardLow": 90,
                    "KillRewardHigh": 124,
                    "DoubleKillRatio": 3
                },
                "2": {
                    "HP": 30,
                    "HitRewardLow": 40,
                    "HitRewardHigh": 80,
                    "KillRewardLow": 85,
                    "KillRewardHigh": 128,
                    "DoubleKillRatio": 3
                },
                "3": {
                    "HP": 200,
                    "HitRewardLow": 40,
                    "HitRewardHigh": 80,
                    "KillRewardLow": 80,
                    "KillRewardHigh": 130,
                    "DoubleKillRatio": 2
                },
                "4": {
                    "HP": 300,
                    "HitRewardLow": 40,
                    "HitRewardHigh": 80,
                    "KillRewardLow": 70,
                    "KillRewardHigh": 122,
                    "DoubleKillRatio": 2
                },
                "5": {
                    "HP": 2000,
                    "HitRewardLow": 20,
                    "HitRewardHigh": 40,
                    "KillRewardLow": 50,
                    "KillRewardHigh": 145,
                    "DoubleKillRatio": 1
                },
                "6": {
                    "HP": 3000,
                    "HitRewardLow": 20,
                    "HitRewardHigh": 40,
                    "KillRewardLow": 40,
                    "KillRewardHigh": 155,
                    "DoubleKillRatio": 1
                },
                "7": {
                    "HP": 3000,
                    "HitRewardLow": 20,
                    "HitRewardHigh": 40,
                    "KillRewardLow": 40,
                    "KillRewardHigh": 155,
                    "DoubleKillRatio": 1
                },
                "8": {
                    "HP": 3000,
                    "HitRewardLow": 20,
                    "HitRewardHigh": 40,
                    "KillRewardLow": 40,
                    "KillRewardHigh": 155,
                    "DoubleKillRatio": 1
                }
            },
            "monistors_ratio": [{
                "low_limit": 0,
                "KillRewardHigh":0,
                "ratios": [{
                    "type": 1,
                    "ratio": 50
                }, {
                    "type": 2,
                    "ratio": 30
                }, {
                    "type": 3,
                    "ratio": 10
                }, {
                    "type": 4,
                    "ratio": 5
                }, {
                    "type": 5,
                    "ratio": 4
                }, {
                    "type": 6,
                    "ratio": 1
                }]
            }, {
                "low_limit": 1000,
                "KillRewardHigh":0,
                "ratios": [{
                    "type": 1,
                    "ratio": 40
                }, {
                    "type": 2,
                    "ratio": 28
                }, {
                    "type": 3,
                    "ratio": 14
                }, {
                    "type": 4,
                    "ratio": 8
                }, {
                    "type": 5,
                    "ratio": 6
                }, {
                    "type": 6,
                    "ratio": 4
                }]
            }, {
                "low_limit": 1500,
                "KillRewardHigh":0,
                "ratios": [{
                    "type": 1,
                    "ratio": 30
                }, {
                    "type": 2,
                    "ratio": 24
                }, {
                    "type": 3,
                    "ratio": 20
                }, {
                    "type": 4,
                    "ratio": 12
                }, {
                    "type": 5,
                    "ratio": 8
                }, {
                    "type": 6,
                    "ratio": 6
                }]
            }, {
                "low_limit": 2500,
                "KillRewardHigh":0,
                "ratios": [{
                    "type": 1,
                    "ratio": 20
                }, {
                    "type": 2,
                    "ratio": 18
                }, {
                    "type": 3,
                    "ratio": 26
                }, {
                    "type": 4,
                    "ratio": 16
                }, {
                    "type": 5,
                    "ratio": 12
                }, {
                    "type": 6,
                    "ratio": 8
                }]
            }, {
                "low_limit": 5000,
                "KillRewardHigh":0,
                "ratios": [{
                    "type": 1,
                    "ratio": 10
                }, {
                    "type": 2,
                    "ratio": 12
                }, {
                    "type": 3,
                    "ratio": 30
                }, {
                    "type": 4,
                    "ratio": 20
                }, {
                    "type": 5,
                    "ratio": 18
                }, {
                    "type": 6,
                    "ratio": 10
                }]
            }, {
                "low_limit": 10000,
                "KillRewardHigh":0,
                "ratios": [{
                    "type": 1,
                    "ratio": 0
                }, {
                    "type": 2,
                    "ratio": 6
                }, {
                    "type": 3,
                    "ratio": 38
                }, {
                    "type": 4,
                    "ratio": 24
                }, {
                    "type": 5,
                    "ratio": 20
                }, {
                    "type": 6,
                    "ratio": 12
                }]
            }, {
                "low_limit": 20000,
                "KillRewardHigh":0,
                "ratios": [{
                    "type": 1,
                    "ratio": 0
                }, {
                    "type": 2,
                    "ratio": 0
                }, {
                    "type": 3,
                    "ratio": 38
                }, {
                    "type": 4,
                    "ratio": 26
                }, {
                    "type": 5,
                    "ratio": 22
                }, {
                    "type": 6,
                    "ratio": 14
                }]
            }],
            "config_type": 2
        }
    };
    var m_current_version = 0;
    this.m_monistor_types = [1, 2, 3, 4, 5, 6, 7, 8];
    var template_monistors_config = [{
            field_name: "MonistorId",
            name: "怪物类型",
            value_set: "number",
            can_null: false
        },
        {
            field_name: "HP",
            name: "生命值",
            value_set: "number",
            can_null: false
        },
        {
            field_name: "HitRewardLow",
            name: "打怪返现概率下限",
            value_set: "number",
            can_null: false
        },
        {
            field_name: "HitRewardHigh",
            name: "打怪返现概率上限",
            value_set: "number",
            can_null: false
        },
        {
            field_name: "KillRewardLow",
            name: "击杀返现概率下限%",
            value_set: "number",
            can_null: false
        },
        {
            field_name: "KillRewardHigh",
            name: "击杀返现概率上限%",
            value_set: "number",
            can_null: false
        },
        {
            field_name: "DoubleKillRatio",
            name: "暴击概率%",
            value_set: "number",
            can_null: false
        },
        {
            field_name: "BigprizeRatio",
            name: "大奖概率(千分)",
            value_set: "number",
            can_null: true
        },
        {
            field_name: "BigprizeHitRewardLow",
            name: "大奖打怪返现下限(千分)",
            value_set: "number",
            can_null: true
        },
        {
            field_name: "BigprizeHitRewardHigh",
            name: "大奖打怪返现上限(千分)",
            value_set: "number",
            can_null: true
        },
        {
            field_name: "BigprizeRewardLow",
            name: "大奖杀怪返现下限(%)",
            value_set: "number",
            can_null: true
        },
        {
            field_name: "BigprizeRewardHigh",
            name: "大奖杀怪返现上限(%)",
            value_set: "number",
            can_null: true
        }
    ];
    var template_monistors_ratio = [{
        field_name: "HitRewardHigh",
        name: "杀怪收益上限(%)",
        value_set: "number",
        can_null: false
    }];
    for (var i = 0; i < this.m_monistor_types.length; i++) {
        var monistor_type = this.m_monistor_types[i];
        var fieldMonistor = {
            field_name: "ratio_" + monistor_type,
            name: "怪物" + monistor_type + "生成概率%",
            value_set: "number"
        };
        template_monistors_ratio.push(fieldMonistor);
    }

    var g_fieldConfig = [{
            field_name: "monistors_config",
            name: "怪物-打怪配置表",
            value_set: "json_array",
            json_template: template_monistors_config
        },
        {
            field_name: "monistors_ratio",
            name: "收益-怪物生成概率表",
            value_set: "json_array",
            json_template: template_monistors_ratio
        }
    ];
    this.init = function() {
        getConfigFromDb();
        showPage("get");
    }
    this.queryConfig = function() {
        getConfigFromDb();
    }
    this.updateConfig = function(version) {
        updateConfig(version);
    }
    this.addConfig = function() {
        addConfig();
    }
    this.copyConfig = function(version) {
        copyConfig(version);
    }

    function copyConfig(version) {
        var config_copy = findConfigByVersion(version);
        if (!config_copy) {
            config_copy = m_default_template;
        }
        addConfigByTemplate(config_copy);
        showPage("add");
    }

    function addConfig() {
        addConfigByTemplate(m_default_template, 'add');
        showPage("add");
    }

    function updateConfig(version) {
        var config_update = findConfigByVersion(version);
        var edit_html = getEditHtmlByConfig(config_update, 'update');
        $("#update_paopaotangcfg_wrap").html(edit_html);
        $("#update_paopaotangcfg_wrap button[button_type]").each(function() {
            var button_type = $(this).attr("button_type");
            if (button_type == "cancel") {
                this.onclick = function() {
                    showPage("get")
                };
            } else if (button_type == "ok") {
                this.onclick = function() {
                    onEditConfigSubmit("update_paopaotangcfg_wrap", "update")
                };
            }
        });
        showPage("update");
    }

    function addConfigByTemplate(template_config) {
        var edit_html = getEditHtmlByConfig(template_config, 'add');
        $("#add_paopaotangcfg_wrap").html(edit_html);
        $("#add_paopaotangcfg_wrap button[button_type]").each(function() {
            var button_type = $(this).attr("button_type");
            if (button_type == "cancel") {
                this.onclick = function() {
                    showPage("get")
                };
            } else if (button_type == "ok") {
                this.onclick = function() {
                    onEditConfigSubmit("add_paopaotangcfg_wrap", "add")
                };
            }
        })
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

    function onEditConfigSubmit(container_id, edit_type) {
        var json_value = getJsonValueFromDom(container_id);
        var json_config = {};
        json_config["version"] = parseInt(json_value["version"]);
        json_config["monistors_config"] = {};
        json_config["monistors_ratio"] = [];
        for (var x in json_value["monistors_config"]) {
            var monistor_config = json_value["monistors_config"][x];
            var monistor_type = monistor_config["monistor_type"];
            var json_monistor = {};
            for (var y in monistor_config) {
                if (y == "monistor_type") {
                    continue;
                }
                if (y == "Name") {
                    json_monistor[y] = monistor_config[y];
                } else {
                    json_monistor[y] = getIntval(monistor_config[y]);
                }
            }
            json_config["monistors_config"][monistor_type] = json_monistor;
        }
        for (var x in json_value["monistors_ratio"]) {
            var monistor_ratio = json_value["monistors_ratio"][x];
            var low_limit = getIntval(monistor_ratio["low_limit"]);
            var KillRewardHigh = getIntval(monistor_ratio["KillRewardHigh"]);
            if (KillRewardHigh < 0) {
                continue;
            }
            var ratio_config = {
                "low_limit": low_limit,
               "KillRewardHigh":KillRewardHigh
            };
            var ratios = [];
            for (var i = 0; i < m_this.m_monistor_types.length; i++) {
                var monistor_type = m_this.m_monistor_types[i];
                var ratio = getIntval(monistor_ratio["ratio_" + monistor_type]);
                if (ratio < 0) {
                    ratio = 0;
                }
                ratios.push({
                    "type": monistor_type,
                    "ratio": ratio
                });
            }
            ratio_config["ratios"] = ratios;
            json_config["monistors_ratio"].push(ratio_config);
        }
        if (json_config["version"] <= 0) {
            alert("请选择版本号");
            return;
        }
        console.dir(json_config);
        var action = (edit_type == "add" ? "AddConfig" : "UpdateConfig");
        json_config["config_type"] = 2;
        var post_data = {
            action: action,
            token: g_token,
            "data": json_config
        };
        var post_data_str = JSON.stringify(post_data);
        $.post("mod.php", post_data_str, function(data) {
            onUpdateConfigDb(data);
        }, "json");
    }

    function onUpdateConfigDb(data) {
        var ret = data['iRet'];
        if (data['iRet'] != 0) {
            alert("更新/添加配置失败:" + data['sMsg']);
            return;
        }
        getConfigFromDb();
        showPage("get");
    }

    function showPage(type) {
        var arrContainers = ["add", "get", "update"];
        for (var i = 0; i < arrContainers.length; i++) {
            var container_id = arrContainers[i] + "_paopaotangcfg";
            if (arrContainers[i] != type) {
                $("#" + container_id).hide();
            } else {
                $("#" + container_id).show();
            }
        }
    }

    function getConfigFromDb() {
        var version_query = $("#condition_config_version").val();
        var post_data = {
            action: "QueryConfig",
            token: g_token,
            "data": {
                "config_type": 2,
                "version": version_query
            }
        };
        var post_data_str = JSON.stringify(post_data);
        $.post("mod.php", post_data_str, function(data) {
            onGetConfigFromDbRet(data);
        }, "json");
    }

    function onGetConfigFromDbRet(data) {
        var ret = data['iRet'];
        if (data['iRet'] != 0) {
            alert("拉取配置失败:" + data['sMsg']);
            return;
        }
        var records = data["records"];
        for (var i = 0; i < records.length; i++) {
            var record = records[i];
            record["config"] = eval('(' + record["config"] + ')');
            var monistors_config = record["config"]["monistors_config"];
            for (var config_index = 0; config_index < template_monistors_config.length; config_index++) {
                var config_template = template_monistors_config[config_index];
                for (var monistor_type in monistors_config) {
                    var config = monistors_config[monistor_type];
                    var field_name = config_template["field_name"];
                    if (typeof config[field_name] == "undefined") {
                        if (config["value_set"] == "number") {
                            config[field_name] = 0;
                        } else {
                            config[field_name] = "";
                        }
                    }
                }
            }
        }
        var monistors_config = record["config"]["monistors_config"];
        var monistor_type_template = 0;
        for (var monistor_type in monistors_config) {
            if (monistor_type_template < monistor_type) {
                monistor_type_template = monistor_type;
            }
        }

        for (var i = 0; i < m_this.m_monistor_types.length; i++) {
            var monistor_type = m_this.m_monistor_types[i];
            if (typeof monistors_config[monistor_type] == "undefined") {
                monistors_config[monistor_type] = monistors_config[monistor_type_template];
            }
        }
        var mapMonistorTypes = {};
        var tmp_monistors_config = [];
        for (var i = 0; i < m_this.m_monistor_types.length; i++) {
            mapMonistorTypes[m_this.m_monistor_types[i]] = 1;
        }
        for (var monistor_type in monistors_config) {
            if (typeof mapMonistorTypes[monistor_type] == "undefined") {
                delete monistors_config[monistor_type];
            }
        }
        m_current_version = data["current_version"];
        m_config_data = records;
        var html_records = '';
        for (var i = records.length - 1; i >= 0; i--) {
            var record = records[i];
            var version = record["version"];
            var html_record = '<table class="table table-bordered"><caption>版本' + record['version'] + '</caption>';
            html_record += '<tbody>';
            html_record += '<tr><td style="vertical-align:middle;width:150px">怪物信息表</td><td style="padding:0px">' + getMonistorsConfigHtml(record["config"]["monistors_config"]) + '</td><td rowspan="2" style="vertical-align:middle"><button  version="' + version + '" tag="update">修改</button><br/><br/><button version="' + version + '" tag="copy_add">拷贝</button></td></tr>';
            html_record += '<tr><td style="vertical-align:middle;width:150px">收益-怪物生成概率表</td><td style="padding:0px">' + getMonistorsRatioHtml(record["config"]["monistors_ratio"]) + '</td></tr>';
            html_record += '</tbody></table>';
            html_records += html_record;
        }
        $("#cfg_list_tab_wrap").html(html_records);
        $("#cfg_list_tab_wrap button[tag]").each(function() {
            var version = $(this).attr("version");
            var tag = $(this).attr("tag");
            if (tag == "update") {
                this.onclick = function() {
                    updateConfig(version);
                }
            } else if (tag == "copy_add") {
                this.onclick = function() {
                    copyConfig(version);
                }
            }
        })
    }

    function getMonistorsConfigHtml(monistors_config) {
        //{field_name: "BigprizeRatio", name:"大奖概率(千分)", value_set: "number", can_null: true},
        //{field_name: "BigprizeRewardLow", name:"大奖杀怪返现限%", value_set: "number", can_null: true},
        //{field_name: "BigprizeRewardHigh", name:"大奖杀怪返现上限%", value_set: "number", can_null: true}

        var html_table = '<table class="table table-bordered table-config"><thead><tr><th>怪物类型</th><th>生命值</th><th>打怪收益下限(千分)</th><th>打怪收益上限(千分)</th><th>杀怪收益下限(%)</th><th>杀怪收益上限(%)</th><th>暴击率(%)</th><th>大奖概率(千分)</th><th>大奖打怪返现<br/>下限(千分)</th><th>大奖打怪<br/>返现上限(千分)</th><th>大奖杀怪返现下限(%)</th><th>大奖杀怪返现上限(%)</th></tr></thead><tbody>';
        for (var x in monistors_config) {
            var config = monistors_config[x];
            html_table += '<tr><td>' + x + '</td><td>' + config["HP"] + '</td><td>' + config["HitRewardLow"] + '</td><td>' +
                config["HitRewardHigh"] + '</td><td>' + config["KillRewardLow"] + '</td><td>' +
                config["KillRewardHigh"] + '</td><td>' + config["DoubleKillRatio"] +
                '</td><td>' + config["BigprizeRatio"] + '</td><td>' + config["BigprizeHitRewardLow"] + '</td><td>' + config["BigprizeHitRewardHigh"] +
                '</td><td>' + config["BigprizeRewardLow"] + '</td><td>' + config["BigprizeRewardHigh"] +
                '</td></tr>';
        }
        html_table += '</tbody></table>'
        return html_table;
        //"HP"=>20,	"HitRewardLow"=>60,	"HitRewardHigh"=>120,	"KillRewardLow"=>90, "KillRewardHigh"=>116, "DoubleKillRatio"=>3
    }

    function getMonistorsRatioHtml(monistors_ratio) {
        var html_table = '<table class="table table-bordered table-config"><thead><tr><th>收益区间起始值</th><th>杀怪收益上限(%)</th>';
        for (var i = 0; i < m_this.m_monistor_types.length; i++) {
            html_table += '<th>怪物' + m_this.m_monistor_types[i] + '生成概率(%)</th>'
        }
        html_table += '</tr></thead><tbody>';
        for (var x in monistors_ratio) {
            var config = monistors_ratio[x];
            var arrTypeRatio = [];
            for (var i = 0; i < m_this.m_monistor_types.length; i++) {
                arrTypeRatio[m_this.m_monistor_types[i]] = 0;
            }
            for (var i = 0; i < config["ratios"].length; i++) {
                arrTypeRatio[config["ratios"][i]["type"]] = config["ratios"][i]["ratio"];
            }
            html_table += '<tr><td>' + config["low_limit"] + '</td>';
            html_table += '<td>' + config["KillRewardHigh"] + '</td>';
            for (var x in arrTypeRatio) {
                html_table += '<td>' + arrTypeRatio[x] + '</td>';
            }
            html_table += '</tr>';
        }
        html_table += '</tbody></table>'
        //"low_limit"=>50000,	"ratios"=>array(["type"=>1, "ratio"=>0],
        return html_table;
    }

    function getLength(data) {
        var iLength = 0;
        for (var x in data) {
            iLength++;
        }
        return iLength;
    }

    function findConfigByVersion(version) {
        for (var x in m_config_data) {
            if (m_config_data[x]["version"] == version) {
                return m_config_data[x];
            }
        }
        return null;
    }

    function setSelectControlValue(control, value) {
        for (var i = 0; i < control.options.length; i++) {
            if (control.options[i].value == value) {
                control.options[i].selected = "selected";
                break;
            }
        }
    }

    function getEditHtmlByConfig(config_template, edit_type) {
        function getMonistorsConfigEditHtml(monistors_config) {
            var html_table = '<table class="table table-bordered table-config"><thead><tr><th>怪物类型</th><th>生命值</th><th>打怪收益下限(千分)</th><th>打怪收益上限(千分)</th><th>杀怪收益下限(%)</th><th>杀怪收益上限(%)</th><th>暴击率(%)</th><th>大奖概率(千分)</th><th>大奖打怪返现<br/>下限(千分)</th><th>大奖打怪返现<br/>上限(千分)</th><th>大奖杀怪返现下限(%)</th><th>大奖杀怪返现上限(%)</th></tr></thead><tbody>';
            for (var x in monistors_config) {
                var config = monistors_config[x];
                html_table += '<tr json_value_type="object"><td json_path="monistor_type" json_value="' + x + '">' + x + '</td><td><input type="text" value="' +
                    config["HP"] + '" json_path="HP" json_value_type="value"></td><td><input type="text" value="' +
                    config["HitRewardLow"] + '" json_path="HitRewardLow" json_value_type="value"></td><td><input type="text" value="' +
                    config["HitRewardHigh"] + '" json_path="HitRewardHigh" json_value_type="value"></td><td><input type="text" value="' +
                    config["KillRewardLow"] + '" json_path="KillRewardLow" json_value_type="value"></td><td><input type="text" value="' +
                    config["KillRewardHigh"] + '" json_path="KillRewardHigh" json_value_type="value"></td><td><input type="text" value="' +
                    config["DoubleKillRatio"] + '" json_path="DoubleKillRatio" json_value_type="value"></td>';
                html_table += '<td><input type="text" value="' + config["BigprizeRatio"] + '" json_path="BigprizeRatio" json_value_type="value"></td>'
                html_table += '<td><input type="text" value="' + config["BigprizeHitRewardLow"] + '" json_path="BigprizeHitRewardLow" json_value_type="value"></td>'
                html_table += '<td><input type="text" value="' + config["BigprizeHitRewardHigh"] + '" json_path="BigprizeHitRewardHigh" json_value_type="value"></td>'
                html_table += '<td><input type="text" value="' + config["BigprizeRewardLow"] + '" json_path="BigprizeRewardLow" json_value_type="value"></td>'
                html_table += '<td><input type="text" value="' + config["BigprizeRewardHigh"] + '" json_path="BigprizeRewardHigh" json_value_type="value"></td>'
                html_table += "</tr>";
            }

            html_table += '</tbody></table>'
            return html_table;
            //"HP"=>20,	"HitRewardLow"=>60,	"HitRewardHigh"=>120,	"KillRewardLow"=>90, "KillRewardHigh"=>116, "DoubleKillRatio"=>3
        }

        function getMonistorsRatioEditHtml(monistors_ratio) {
            var html_table = '<table class="table table-bordered table-config"><thead><tr><th>收益区间起始值</th><th>杀怪收益上限(%)</th>';
            for (var i = 0; i < m_this.m_monistor_types.length; i++) {
                html_table += '<th>怪物' + m_this.m_monistor_types[i] + '生成概率(%)</th>'
            }
            html_table += '</tr></thead><tbody>';
            for (var x in monistors_ratio) {
                var config = monistors_ratio[x];
                var arrTypeRatio = [];
                for (var i = 0; i < m_this.m_monistor_types.length; i++) {
                    arrTypeRatio[m_this.m_monistor_types[i]] = 0;
                }
                for (var i = 0; i < config["ratios"].length; i++) {
                    arrTypeRatio[config["ratios"][i]["type"]] = config["ratios"][i]["ratio"];
                }
                html_table += '<tr json_value_type="object"><td><input type="text" value="' + config["low_limit"] + '" json_path="low_limit" json_value_type="value"></td>';
                html_table += '<td><input type="text" value="' + config["KillRewardHigh"] + '" json_path="KillRewardHigh" json_value_type="value"></td>';
                for (var x in arrTypeRatio) {
                    html_table += '<td><input type="text" value="' + arrTypeRatio[x] + '" json_path="ratio_' + x + '" json_value_type="value"></td>';
                }
                html_table += '</tr>';
            }
            for (var i = 0; i < 5; i++) {
                html_table += '<tr json_value_type="object"><td><input type="text" value="" json_path="low_limit" json_value_type="value"></td>';
                html_table += '<td><input type="text" value="" json_path="KillRewardHigh" json_value_type="value"></td>';
                for (var x in arrTypeRatio) {
                    html_table += '<td><input type="text" value="" json_path="ratio_' + x + '" json_value_type="value"></td>';
                }
                html_table += '</tr>';
            }

            html_table += '</tbody></table>'
            //"low_limit"=>50000,	"ratios"=>array(["type"=>1, "ratio"=>0],
            return html_table;
        }

        var version = (edit_type == "update" ? config_template["version"] : -1);
        var disabled = (edit_type == "update" ? ' disabled="disabled"' : "");
        var html_edit = '<div class="row">' +
            '<div class="col-lg-4">' +
            '<div class="input-group">';
        if (version == m_current_version) {
            html_edit += '<span class="input-group-addon">版本<font style="color:red">(当前版本，请谨慎操作)</font></span>'
        } else {
            html_edit += '<span class="input-group-addon">版本</span>';
        }
        html_edit += '<select tag="config_version" json_path="version" json_value_type="value" type="text" class="form-control" ' + disabled + 'style="width:150px">' +
            '<option value="-1">选择版本</option>';
        for (var i = 1; i <= 30; i++) {
            if (version == i) {
                html_edit += '<option value="' + i + '" selected="selected">' + i + '</option>';
            } else {
                html_edit += '<option value="' + i + '">' + i + '</option>';
            }

        }
        html_edit += '    </select>';
        html_edit += '  </div>';
        html_edit += '</div>';
        html_edit += '</div>';
        var record = config_template;
        var html_record = '<div class="row" style="margin-top:10px"><div class="col-lg-10"><table class="table table-bordered"><tbody>';
        html_record += '<tr json_path="monistors_config" json_value_type="array"><td style="vertical-align:middle;width:150px">怪物信息表</td><td style="padding:0px">' + getMonistorsConfigEditHtml(record["config"]["monistors_config"]) + '</td></tr>';
        html_record += '<tr json_path="monistors_ratio" json_value_type="array"><td style="vertical-align:middle;width:150px">收益-怪物生成概率表</td><td style="padding:0px">' + getMonistorsRatioEditHtml(record["config"]["monistors_ratio"]) + '</td></tr>';
        html_record += '</tbody></table></div>';
        html_record += '<div class="form-group"><div class="col-xs-offset-2 col-xs-10"><button type="button" button_type="ok" class="btn btn-primary">确定</button>&nbsp;<button type="button" button_type="cancel" class="btn btn-primary">取消</button></div></div>';
        html_record += '</div>';
        html_edit += html_record;
        return html_edit;
    }

    function getJsonValueFromDom(container_id) {
        function getJsonValueFromChilds(container, json_upper) {
            if (!container.childNodes || container.childNodes.length <= 0) {
                return false;
            }
            for (var i = 0; i < container.childNodes.length; i++) {
                getJsonValueFromDomInner(container.childNodes[i], json_upper);
            }
        }

        function getValueFromControl(control) {
            return $(control).val();
        }

        function getJsonValueFromDomInner(container, json_upper) {
            var json_path = $(container).attr("json_path");
            var json_value_type = $(container).attr("json_value_type");
            var json_value = $(container).attr("json_value");
            if (Array.isArray(json_upper)) {
                if (json_value) {
                    json_upper.push(json_value);
                    return;
                }
                if (json_value_type == "value") {
                    var value = getValueFromControl(container);
                    json_upper.push(value);
                    return;
                }
                if (json_value_type == "object") {
                    var json_object = {};
                    getJsonValueFromChilds(container, json_object);
                    json_upper.push(json_object);
                    return;
                }
                if (json_value_type == "array") {
                    var json_array = [];
                    getJsonValueFromChilds(container, json_array);
                    json_upper.push(json_array);
                    return;
                }

                getJsonValueFromChilds(container, json_upper);
                return;
            }
            if (!json_path) {
                getJsonValueFromChilds(container, json_upper);
                return;
            }

            if (json_value) {
                json_upper[json_path] = json_value;
                return;
            }
            if (json_value_type == "value") {
                json_upper[json_path] = getValueFromControl(container);
                return;
            }
            if (json_value_type == "object") {
                var json_object = {};
                getJsonValueFromChilds(container, json_object);
                json_upper[json_path] = json_object;
                return;
            }
            if (json_value_type == "array") {
                var json_array = [];
                getJsonValueFromChilds(container, json_array);
                json_upper[json_path] = json_array;
                return;
            }
        }
        var container = document.getElementById(container_id);
        var json_form = {};
        getJsonValueFromDomInner(container, json_form);
        return json_form;
    }
}

function PaopaoWhitelist() {
    var m_this = this;
    var m_whitelist_data = {};
    this.init = function() {
        getWhitelistFromDb();
    }

    this.queryWhitelist = function() {
        getWhitelistFromDb();
    }

    function getWhitelistFromDb() {
        var m_this = this;
        var post_data = {
            action: "GetWhiteList",
            token: g_token,
            "data": {}
        };
        var post_data_str = JSON.stringify(post_data);
        $.post("mod.php", post_data_str, function(data) {
            onGetWhitelistFromDbRet(data);
        }, "json");
    }

    function onGetWhitelistFromDbRet(data) {
        var ret = data['iRet'];
        if (data['iRet'] != 0) {
            alert("拉取数据失败:" + data['sMsg']);
            return;
        }
        var records = data["data"];
        m_whitelist_data = records;
        var html_table = '<table class="table table-bordered"><thead><th>用户ID</th><th>用户昵称</th><th>用户金币数量</th><th>操作</th></thead><tbody>';
        for (var user_id in records) {
            var record = records[user_id];
            html_table += '<tr><td>' + user_id + '</td><td>' + record["nickname"] + '</td><td>' + record["goldnum"] + '</td><td><button type="button" user_id="' + user_id + '" button_type="goldnum" class="btn btn-primary">添加金币</button></td></tr>';
        }
        html_table += '</tbody></table>';
        $("#whitelist_list_tab_wrap").html(html_table);
        $("#whitelist_list_tab_wrap button[button_type]").each(function() {
            var user_id = $(this).attr("user_id");
            var button_type = $(this).attr("button_type");
            if (button_type == "monistor_gen_factor") {
                this.onclick = function() {
                    onEditMonistorGenFactor(user_id);
                }
            } else if (button_type == "goldnum") {
                this.onclick = function() {
                    onAddGold(user_id)
                }
            }
        })

        function onEditMonistorGenFactor(user_id) {
            function onEditMonistorGenFactor() {
                var new_monistor_gen_factor = $("#dialog_input_value_edit").val();
                var post_data = {
                    action: "UpdateWhiteList",
                    token: g_token,
                    "data": {
                        user_id_update: user_id,
                        config_update: {
                            monistor_gen_factor: new_monistor_gen_factor
                        }
                    }
                };
                var post_data_str = JSON.stringify(post_data);
                $.post("mod.php", post_data_str, function(data) {
                    onEditMonistorGenFactorRet(data);
                }, "json");
            }

            function onEditMonistorGenFactorRet(data) {
                if (data["iRet"] != 0) {
                    alert("更新失败:" + data["sMsg"]);
                    return;
                }
                $("#myModal").modal('hide');
                getWhitelistFromDb();
            }
            var user_info = getUserInfoByUserid(user_id);
            if (!user_info) {
                return;
            }
            var monistor_gen_factor = user_info["monistor_gen_factor"];
            $("#dialog_input_value_edit").val(monistor_gen_factor);
            $("#myModalLabel").html("设置盈亏");
            document.getElementById("dialog_button_ok").onclick = function() {
                onEditMonistorGenFactor();
            }
            $('#myModal').modal({
                keyboard: true
            })
        }

        function onAddGold(user_id) {
            function onAddGoldSubmit() {
                var add_gold_num = $("#dialog_input_value_edit").val();
                var post_data = {
                    action: "AddGold",
                    token: g_token,
                    "data": {
                        user_id_add: user_id,
                        gold_add: add_gold_num
                    }
                };
                var post_data_str = JSON.stringify(post_data);
                $.post("mod.php", post_data_str, function(data) {
                    onAddGoldSubmitRet(data);
                }, "json");
            }

            function onAddGoldSubmitRet(data) {
                if (data["iRet"] != 0) {
                    alert("添加失败:" + data["sMsg"]);
                    return;
                }
                $("#myModal").modal('hide');
                getWhitelistFromDb();
            }
            $("#dialog_input_value_edit").val(1000);
            $("#myModalLabel").html("添加金币");
            document.getElementById("dialog_button_ok").onclick = function() {
                onAddGoldSubmit();
            }
            var theDialog = $('#myModal').modal({
                keyboard: true
            })
        }

        function getUserInfoByUserid(user_id) {
            if (typeof m_whitelist_data[user_id] != "undefined") {
                return m_whitelist_data[user_id];
            }
            return null;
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
}