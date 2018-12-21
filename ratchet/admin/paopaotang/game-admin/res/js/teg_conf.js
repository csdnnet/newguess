// 2016/11/28
// 重构复杂配置

Oversea.publish_conf = function(host_id, ver_id) {
	$.getJSON("teg_conf.php?act=host_detail&host_id="+host_id, function(rsp){
		if (rsp.data.cdn["readonly"]!=1){
			BootstrapDialog.alert("此域名未加运维锁, 请先锁定再操作!");
			return;
		}

		BootstrapDialog.confirm("确认要部署到现网?", function(result){
			if (!result)
				return;

			$.getJSON("teg_conf.php?act=publish_conf&host_id="+host_id+"&ver_id="+ver_id, function(rsp1){
				if (rsp1.code!=0){
					BootstrapDialog.alert("错误:" + rsp1.msg);
					return;
				}
				
				$("#conf_conf_box").hide();
				Oversea.teg_conf(host_id);
				BootstrapDialog.alert(rsp1.msg);
			});
		});
	});
}

Oversea.edit_conf = function(host_id, ver_id) {
	$.getJSON("teg_conf.php?act=list_conf&host_id="+host_id+"&ver_id="+ver_id, function(rsp){
		$.getJSON("teg_conf.php?act=host_detail&host_id="+host_id, function(host_rsp){
			
			$("#conf_conf_box").show();
			$("#conf_title").html("复杂配置-<b class='btn-danger btn-xs'>"+host_rsp.data.cdn.host+"</b>");

			var html = '';
			html += '<p><b class="btn btn-success">草稿版本号:<u class="btn btn-danger btn-xs" >'+ver_id+'</u></b></p>';

			html += template("tpl_conf_editor", {
					host_info:host_rsp.data.cdn, 
					teg_host_info:host_rsp.data.teg, 
					teg_conf:rsp.data.list[0], 
					current_teg_conf:host_rsp.data.teg_conf, 
					all_platforms:host_rsp.data.all_platforms
				});

			var editor = $("#conf_conf_editor");
			editor.html(html);
			
			var funcs = {};
			funcs.save_draft = function() {

				//if (host_rsp.data.cdn["readonly"]!=1){
				//	BootstrapDialog.alert("此域名未加运维锁, 请先锁定再操作!");
				//	return;
				//}

				var origin = editor.find("input[name=origin]");
				var fwd_host = editor.find("input[name=fwd_host]");
				var refer = editor.find("input[name=refer]");
				var cache = editor.find("input[name=cache]");
				var furl_cache = editor.find("input[name=furl_cache]:checked");
				var extension = editor.find("textarea[name=extension]");
				
				var pid_config = {};
				editor.find("input[name='pids']").each(function(){
					var this_ = $(this);
					var checked = this_.is(":checked");
					var platform = this_.val();
					if (checked){
						var textarea = editor.find("textarea[name='p"+platform+"']").val() || "";
						console.log(platform + " = " + textarea);
						pid_config[platform] = textarea;
					}
				});

				var postData = {};
				postData["ver_id"] = ver_id;
				postData["host_id"] = host_id;
				postData["origin"] = origin.val();
				postData["fwd_host"] = fwd_host.val();
				postData["refer"] = refer.val();
				postData["cache"] = cache.val();
				postData["furl_cache"] = furl_cache.val();
				postData["extension"] = extension.val();
				postData["pid_config"] = JSON.stringify(pid_config);

				console.log(postData);

				$.post("teg_conf.php?act=save_draft", postData, function(rsp_data){
					if (rsp_data.code!=0){
						BootstrapDialog.alert(rsp_data.msg);
						return;
					}
					
					Oversea.view_conf(host_id, ver_id);
					BootstrapDialog.alert(rsp_data.msg);
				}, "json");
			}

			//$("#btn_conf_close").click(funcs.hide_draft_win);
			//$("#btn_save_draft").click(funcs.save_draft);

			var on_change = function(this_, checked) {
				var platform = this_.val();
				var pname = this_.attr("pname");

				var platform_title = $("#platform_title").find("li[p="+platform+"]");
				var platform_item = $("#platform_item").find("#p"+platform+"");
				console.log("title.length= " + platform_title.length );
				console.log("platform_item.length= " + platform_item.length );

				var new_title = '<li p="'+platform+'" role="presentation" >';
					new_title += '<a href="#p'+platform+'" data-toggle="tab">['+platform+']-'+pname+'</a></li>';

				var new_data = '<div class="tab-pane" id="p'+platform+'" >';
					new_data += '<textarea class="form-control" name="p'+platform+'" rows="7"></textarea>';
					new_data += '</div>';

				if (checked){
					if (platform_title.length>0){
						console.log("show title");
						platform_title.show();
					} else {
						console.log("new title");
						$("#platform_title").append(new_title);
					}

					if (platform_item.length<=0){
						console.log("new item");
						$("#platform_item").append(new_data);
					} else {
						var p = $("#platform_title").find("li.active").attr("p");
						if (p==platform){
							platform_item.show();
						}
						console.log("active="+p);
					}
				} else {
					console.log("hide title");
					platform_title.hide();
				}
			}
		
			editor.find("input[name='pids']").change(function(){
				var this_ = $(this);
				var checked = this_.is(":checked");
				var platform = this_.val();
				if (platform=="200107" && !checked) {
					BootstrapDialog.confirm("确定要取消默认海外加速平台?", function(result){
						if (!result) {
							this_.prop("checked",true);
							return;
						}
						on_change(this_, checked);
					});
					return;
				}
				on_change(this_, checked);
			});

			$("#btn_save_draft").click(funcs.save_draft);
		});
	});
}


Oversea.copy_conf = function(host_id, ver_id) {
	$.getJSON("teg_conf.php?act=new_conf&host_id="+host_id+"&ver_id="+ver_id, function(rsp){
		BootstrapDialog.alert(rsp.msg);
		Oversea.teg_conf(host_id);
	});
}


Oversea.del_conf = function(host_id, ver_id) {
	BootstrapDialog.confirm("确认要删除草稿?", function(result){
		if (!result)
			return;

	$.getJSON("teg_conf.php?act=del_conf&host_id="+host_id+"&ver_id="+ver_id, function(rsp){
			if (rsp.code!=0){
				BootstrapDialog.alert(rsp.msg);
				return;
			}

			Oversea.teg_conf(host_id);
			BootstrapDialog.alert(rsp.msg);
		});
	});
}


Oversea.upgrade_conf = function(host_id) {
	//$.getJSON("teg_conf.php?act=host_detail&host_id="+host_id, function(host_rsp){
	//});

	$.getJSON("teg_conf.php?act=upgrade_conf&host_id="+host_id, function(rsp){
		BootstrapDialog.alert(rsp.msg);
	});
}


Oversea.view_conf = function(host_id, ver_id) {
	var editor = $("#conf_conf_editor");

	$.getJSON("teg_conf.php?act=list_conf&host_id="+host_id+"&ver_id="+ver_id, function(rsp){
		$.getJSON("teg_conf.php?act=host_detail&host_id="+host_id, function(host_rsp){
			
			$("#conf_conf_box").show();
			$("#conf_title").html("复杂配置-<b class='btn-success btn-xs'>"+host_rsp.data.cdn.host+"</b>");

			if (ver_id<=0)
			{
				var html = '<div class="rows" >';

				html += '<div class="col-md-12">';
				html += '<p><b class="btn btn-success">现网版本</b></p>';

				var html_right = template("tpl_conf_readonly", {
						host_info:host_rsp.data.cdn, 
						teg_host_info:host_rsp.data.teg, 
						teg_conf:host_rsp.data.teg_conf, 
						current_teg_conf:host_rsp.data.teg_conf, 
						all_platforms:host_rsp.data.all_platforms,
						can_edit:false
					});
				html += html_right;
				html += '</div>';
				html += '</div><!-- rows -->';

				editor.html(html);
				return;
			}

			var teg_conf = rsp.data.list[0];
			var published = "草稿-";
			if (teg_conf["published"]=="yes"){
				published = "已发布-";
			}
			published += "" + teg_conf["ver_id"] + "";

			// 生成对比.
			var html = '<div class="rows" >';
			html += '<div class="col-md-6">';
			html += '<p><b class="btn btn-danger" >'+published+'</b></p>';

			var can_edit = true;
			if (teg_conf["published"]=="yes"){
				can_edit = false;
			}
			
			var html_left = template("tpl_conf_readonly", {
					host_info:host_rsp.data.cdn, 
					teg_host_info:host_rsp.data.teg, 
					teg_conf:teg_conf, 
					current_teg_conf:host_rsp.data.teg_conf, 
					all_platforms:host_rsp.data.all_platforms,
					can_edit:can_edit,
					panel_id:"left"
				});

			html += html_left;
			html += '</div>';

			html += '<div class="col-md-6">';
			html += '<p><b class="btn btn-success">现网版本</b></p>';

			var html_right = template("tpl_conf_readonly", {
					host_info:host_rsp.data.cdn, 
					teg_host_info:host_rsp.data.teg, 
					teg_conf:host_rsp.data.teg_conf, 
					current_teg_conf:host_rsp.data.teg_conf, 
					all_platforms:host_rsp.data.all_platforms,
					can_edit:false,
					panel_id:"right"
				});
			html += html_right;
			html += '</div>';
			html += '</div><!-- rows -->';

			editor.html(html);

		});
	});
}



Oversea.teg_conf = function(host_id) {
	$("#conf_his").hide();

	$.getJSON("teg_conf.php?act=list_conf&host_id="+host_id, function(rsp){
		$("#conf_his").show();		
		$("#btn_new_conf").unbind().click(function(){
			$.getJSON("teg_conf.php?act=new_conf&host_id="+host_id, function(rsp){
				BootstrapDialog.alert(rsp.msg);
				Oversea.teg_conf(host_id);
			});
		});

		var table = $('#conf_list_table').DataTable({retrieve: true, "bInfo":false, "bFilter":false,"bLengthChange":false,"bPaginate":false, "bSort":false});
		table.clear();

		var rows = rsp.data.list;
		rows.unshift(rsp.data.current);
		var cnt = rows.length;

		for(var i=0; i < cnt; i++){
			var item = rows[i];

			var published = "<span class='btn-xs btn-warning'>草稿</span>";
			if (item["published"]=="yes"){
				published = "<span class='btn-xs btn-success'>已发布</span>";
			}
			var ver_id = item["ver_id"];
			if (ver_id<0) {
				published = "<span class='btn-xs btn-primary'>现网版本</span>";
				ver_id = 0;
			}

			var opt = "";
			opt += " <input type='button' value='复制' class='btn btn-xs btn-success' ";
			opt += " onclick='Oversea.copy_conf("+item["host_id"]+", "+item["ver_id"]+")' /> ";
			
			opt += " <input type='button' value='查看' class='btn btn-xs btn-primary' ";
			opt += " onclick='Oversea.view_conf("+item["host_id"]+", "+item["ver_id"]+")' /> ";

			if (ver_id>0 && item["published"]=="no")
			{
				opt += " <input type='button' value='编辑' class='btn btn-xs btn-primary' ";
				opt += " onclick='Oversea.edit_conf("+item["host_id"]+", "+item["ver_id"]+")' /> ";

				opt += " <input type='button' value='删除' class='btn btn-xs btn-danger' ";
				opt += " onclick='Oversea.del_conf("+item["host_id"]+", "+item["ver_id"]+")' /> ";
			}
			
			if (ver_id==0)
			{
				opt += "<input type='button' value='历史记录' class='btn btn-primary btn-xs' onclick='Oversea.view_conf_his("+item["host_id"]+")' /> ";
			}


			table.row.add(new Array(
				opt,
				ver_id,
				published,
				item["create_time"],
				item["update_time"],
				item["publish_time"]
				));
		}

		table.draw();

	});
}

Oversea.view_conf_his = function (host_id) {
	var dialog = new BootstrapDialog({
		size: BootstrapDialog.SIZE_WIDE,
		title: "配置发布记录",
		message: function(dialog) {
			content = "<p name='msg'>查询查询中, 请稍候...</p>";
			return content;
		},
		buttons: [{
			label: '关闭',
			icon: 'glyphicon glyphicon-check',
			action: function(dialogItself){
				dialogItself.close();
			}
		}],
		onshown : function(dialog) {
			$.getJSON("teg_conf.php?act=host_detail&host_id="+host_id, function(rsp){
				if (rsp.code!=0){
					BootstrapDialog.alert("出现错误: <br /><br />" + rsp.msg);
					return;
				}

				var content = $('<div><table class="table table-bordered table-striped table-hover" ><thead><tr><th>id</th><th>发布时间</th><th>配置</th></tr></thead><tbody></tbody></table></div>');
				var tb = content.find('table');
				var table = tb.DataTable({"bFilter":false,"bLengthChange":true,"bPaginage":true, "bSort":false});
				table.clear();

				if ( typeof(rsp.data.teg["private_config"]) !="undefined" )
				{
					var private_conf_obj = JSON.parse(rsp.data.teg["private_config"]);
					console.log(private_conf_obj);

					if ( typeof(private_conf_obj["updates"]) != "undefined"  )
					{
						var updates = private_conf_obj["updates"];
						$.each(updates, function(idx, item){
							var btn = "<input class='btn btn-primary btn-xs' value='查看配置' type='button' onclick='Oversea.view_conf("+host_id+", "+item["ver"]+")' />";
							table.row.add(new Array(item["ver"], item["tm"], btn));
						});
					}
				}

				table.draw();

				dialog.getModalBody().find("p[name=msg]").html(content.html());
			});
		}
	});
	dialog.realize();
	dialog.open();
}


Oversea.set_middle_v2 = function(host_id) {
	$.getJSON("teg_conf.php?act=host_detail&host_id="+host_id, function(rsp){
		if (rsp.code!=0){
			BootstrapDialog.alert(rsp.msg);
			return;
		}

		var middle = rsp.data.cdn.middle;
		var cdn_status = rsp.data.cdn.cdn_status;

		var dialog = new BootstrapDialog({
			title: "设置 "+rsp.data.cdn.host+" 中间源",
			message: function(dialog) {
				content = "<p name='msg'>查询中, 请稍候...</p>";
				return content;
			},
			buttons: [{
				label: '关闭',
				icon: 'glyphicon glyphicon-check',
				action: function(dialogItself){
					dialogItself.close();
				}
			}],
			onshown : function(dialog) {
				$.getJSON("teg_conf.php?act=get_middles", function(middles_rsp){
					if (middles_rsp.code!=0){
						BootstrapDialog.alert("出现错误: <br /><br />" + middles_rsp.msg);
						return;
					}
					
					var html  = "";
					if (middle==-1)
						middle = -14;

					var notset = {middle:"-1",pname:"已关闭",pid:-1};
					if(middle>0)
						notset.middle = -1 * middle;
					else 
						notset.middle = middle;

					middles_rsp.data[notset.middle] = notset;
					$.each(middles_rsp.data, function(k, v){
						var checked = "";
						if (v["middle"]==middle)
							checked = " checked ";

						html += "<div class='radio'>\n";
						html += "<label>\n";
						html += "<input type='radio' name='middle' value='"+v["middle"]+"' "+checked+" >["+v["pid"]+"] ";
						html +=  v["pname"]+"("+v["middle"]+") \n";
						html += "</label>\n";
						html += "</div>\n";
					});

					html += '<div class="input-group">';
					html += '  <input type="button" class="btn btn-success" id="btn_set" value="修改配置">';
					html += '</div>';

					dialog.getModalBody().find("p[name=msg]").html(html);
					dialog.getModalBody().find("#btn_set").click(function(){

						var new_middle = dialog.getModalBody().find("input:radio:checked").val();
						console.log("new_middle="+new_middle);

						var msg = "确定变更【"+middles_rsp.data[middle].pname+"】为【"+middles_rsp.data[new_middle].pname+"】?";
						if (new_middle<0 && rsp.data.cdn.l3>0){
							BootstrapDialog.alert("已开启回源专线的域名不能关闭中间源!");
							return;
						}

						BootstrapDialog.confirm(msg, function(result){
							if (!result){
								return;
							}
							$.getJSON("teg_conf.php?act=set_middle&host_id="+host_id+"&middle="+new_middle, function(rsp){
								if (rsp.code!=0){
									BootstrapDialog.alert(rsp.msg);
									return;
								}
								BootstrapDialog.alert(rsp.msg);
								dialog.close();
							});

						});
					});
				});
			}
		});
		dialog.realize();
		dialog.open();
	});
}


Oversea.set_dedicated_line_v2 = function(host_id) {
	$.getJSON("teg_conf.php?act=host_detail&host_id="+host_id, function(rsp){
		if (rsp.code!=0){
			BootstrapDialog.alert(rsp.msg);
			return;
		}

		var line = rsp.data.cdn.l3;
		var cdn_status = rsp.data.cdn.cdn_status;

		var dialog = new BootstrapDialog({
			title: "设置 "+rsp.data.cdn.host+" 跨国回源专线",
			message: function(dialog) {
				content = "<p name='msg'>查询中, 请稍候...</p>";
				return content;
			},
			buttons: [{
				label: '关闭',
				icon: 'glyphicon glyphicon-check',
				action: function(dialogItself){
					dialogItself.close();
				}
			}],
			onshown : function(dialog) {
				$.getJSON("teg_conf.php?act=get_dedicated_line", function(q_rsp){
					if (q_rsp.code!=0){
						BootstrapDialog.alert("出现错误: <br /><br />" + q_rsp.msg);
						return;
					}
					
					var html  = "";
					var notset = {line:"-1",pname:"已关闭",pid:-1};
					if(line>0)
						notset.line = -1 * line;
					else
						notset.line = line;

					q_rsp.data[notset.line] = notset;
					$.each(q_rsp.data, function(k, v){
						var checked = "";
						if (v["line"]==line)
							checked = " checked ";

						html += "<div class='radio'>\n";
						html += "<label>\n";
						html += "<input type='radio' name='line' value='"+v["line"]+"' "+checked+" >["+v["pid"]+"] ";
						html +=  v["pname"]+"("+v["line"]+") \n";
						html += "</label>\n";
						html += "</div>\n";
					});

					html += '<div class="input-group">';
					html += '  <input type="button" class="btn btn-success" id="btn_set" value="修改配置">';
					html += '</div>';

					dialog.getModalBody().find("p[name=msg]").html(html);
					dialog.getModalBody().find("#btn_set").click(function(){

						var new_line = dialog.getModalBody().find("input:radio:checked").val();
						console.log("line="+new_line);

						var msg = "确定变更【"+q_rsp.data[line].pname+"】为【"+q_rsp.data[new_line].pname+"】?";
						
						//if (new_line>0 && rsp.data.cdn.middle<0){
						//	BootstrapDialog.alert("开启专线前请开启中间源!");
						//	return;
						//}

						BootstrapDialog.confirm(msg, function(result){
							if (!result){
								return;
							}
							$.getJSON("teg_conf.php?act=set_dedicated_line&host_id="+host_id+"&dedicated_line="+new_line, function(rsp){
								if (rsp.code!=0){
									BootstrapDialog.alert(rsp.msg);
									return;
								}
								BootstrapDialog.alert(rsp.msg);
								dialog.close();
							});

						});
					});
				});
			}
		});
		dialog.realize();
		dialog.open();
	});
}



// 海外自建复杂配置-域名清单
Oversea.list_host_teg_v1 = function(q) {
	console.log("list_host_teg(" + q + ")");
	$("#dispatch_panel").hide();
	$("#conf_conf_box").hide();
	$("#conf_his").hide();

	$.getJSON("tools.php?act=list_host&platform=teg&q="+q, function(rsp){
		$("#host_list").show();
		
		var table = $('#task_table').DataTable();
		table.clear();

		var cnt = rsp.data.hosts.length;
		for(var i=0; i < cnt; i++){
			var item = rsp.data.hosts[i];
			var url = "/swift/oversea/task_info.html?task_id=";
			var update_url = "/swift/oversea/update_host.html?task_id=";
			var lock_msg = item["readonly"]==1?"解锁":"加锁";
			var lock_css = item["readonly"]==1?"btn-danger":"btn-primary";
			
			var buttons = "";
			buttons = "<input type='button' value='"+lock_msg+"' class='btn "+lock_css+" btn-xs' onclick='Oversea.lock_unlock("+item["host_id"]+","+item["readonly"]+", Oversea.reload_teg_host)' /> ";
			//buttons += "<input type='button' value='配置' class='btn btn-primary btn-xs' onclick='Oversea.teg_conf("+item["host_id"]+")' /> ";
			//buttons += "<input type='button' value='NWS' class='btn btn-primary btn-xs' onclick='Oversea.view_nws_cfg("+item["host_id"]+")' /> ";

			buttons += " <div class='btn-group'>";
			buttons += "  <button type='button' class='btn btn-primary btn-xs dropdown-toggle' data-toggle='dropdown' aria-expanded='false'>高级 <span class='caret'></span></button>";
			buttons += "  <ul class='dropdown-menu' role='menu'>";
			buttons += "    <li><a href=\"#\" onclick='Oversea.teg_conf("+item["host_id"]+")'><span class=\"glyphicon glyphicon-star\"></span>复杂配置</a></li>";
			buttons += "    <li><a href=\"#\" onclick='Oversea.list_task("+item["host_id"]+")'><span class=\"glyphicon glyphicon-star\"></span>变更历史</a></li>";
			buttons += "    <li><a href=\"#\" onclick='Oversea.dispatch("+item["host_id"]+")' ><span class=\"glyphicon glyphicon-star\"></span>DNS调度</a></li>";
			buttons += "    <li><a href=\"#\" onclick='Oversea.update_platform("+item["host_id"]+")' ><span class=\"glyphicon glyphicon-star\"></span>平台变更</a></li>";
			buttons += "    <li><a href=\"#\" onclick='Oversea.view_nws_cfg("+item["host_id"]+")' ><span class=\"glyphicon glyphicon-star\"></span>NWS原始配置</a></li>";
			buttons += "    <li><a href=\"http://console.qcloud.com/cdn/access_oversea?cdndebug="+item["app_id"]+"\" target=_blank ><span class=\"glyphicon glyphicon-star\"></span>主人态</a></li>";
			buttons += "  </ul>";
			buttons += "</div>";




			var host_link = "";
			host_link +="<a href='javascript:void(0);' onclick=\"Oversea.host_detail('"+item["host"]+"')\">"+item["host"]+"</a> ";
			host_link += "<input type='button' value='流量' class='btn btn-default btn-xs pull-right' onclick=\"Oversea.usage('"+item["host"]+"')\" /> ";
			//host_link += " <input type='button' value='X' class='btn btn-xs btn-danger' onclick='Oversea.upgrade_conf("+item["host_id"]+")' /> ";

			var middle = item["middle"];
			var dedicated_line = item["l3"];

			var middle_css = "btn-primary";
			if (middle>0)
				middle_css = "btn-success";

			var dedicated_line_css = "btn-primary";
			if (dedicated_line>0)
				dedicated_line_css = "btn-success";

			var host_link2 = "<input type='button' value='中间源' class='btn btn-xs "+middle_css+"' onclick=\"Oversea.set_middle_v2('"+item["host_id"]+"')\" /> ";
			//if (dedicated_line>0)
			//{
			//	host_link2 = "<input type='button' value='中间源' class='btn btn-xs "+middle_css+"' /> ";
			//}

			host_link2 += "<input type='button' value='专线' class='btn btn-xs "+dedicated_line_css+"'' onclick=\"Oversea.set_dedicated_line_v2('"+item["host_id"]+"')\" /> ";

			table.row.add(new Array(
				buttons,
				item["cdn_status"], 
				host_link,
				host_link2,
				item["host_id"], 
				"<a href='javascript:void(0);' onclick='Oversea.view_app_id("+item["app_id"]+")'>"+item["app_id"]+"</a>",
				item["platforms"]
				));
		}
		
		table.draw();
	});
}

