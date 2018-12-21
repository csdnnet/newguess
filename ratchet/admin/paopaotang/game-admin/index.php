<?php
require_once(__DIR__ ."/../lib/InitYiiEnv.php");
require_once(__DIR__ ."/../lib/adminCheckController.php");

use app\controllers\adminCheckController;
use app\models\CUtil;

$adminCheckController = new adminCheckController(1, 2);
$user_type = $adminCheckController->checkValidUser();
if (empty($user_type)) {
    $user_id = CUtil::getRequestParam('cookie', 'userid', '');
    echo $user_id;
    return;
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>运营系统</title>
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="res/css/font-awesome.min.css">
        <link rel="stylesheet" href="res/css/ionicons.min.css">
        <link rel="stylesheet" href="res/css/AdminLTE.min.css">
        <link rel="stylesheet" href="res/css/skins/skin-blue.min.css">
        <link rel="stylesheet" href="plugins/datepicker/datepicker3.css">
        <link rel="stylesheet" href="plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css">
        <link rel="stylesheet" href="plugins/select2/select2.css"></link>
        <style type="text/css">
            [class^="icon-"], [class*=" icon-"] {
                font-family: FontAwesome;
                font-weight: normal;
                font-style: normal;
                text-decoration: inherit;
                -webkit-font-smoothing: antialiased;
            }
        </style>
    </head>
    <body class="hold-transition skin-blue sidebar-mini">
        <div class="wrapper">

            <!-- Main Header -->
            <header class="main-header">

                <a href="#" class="logo">
                    <span class="logo-mini"><b>PPT</b></span>
                    <span class="logo-lg"><b>PPT</b>Admin</span>
                </a>

                <nav class="navbar navbar-static-top" role="navigation">
                    <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                        <span class="sr-only">Toggle navigation</span>
                    </a>
                </nav>
            </header>
            <aside class="main-sidebar">
                <section class="sidebar">
                    <!-- Sidebar Menu -->
                    <ul class="sidebar-menu" id="side-menu-list" >
                        <li class="header">MENU</li>
<?php if (in_array(adminCheckController::USER_TYPE_ADMIN,$user_type,true)) { ?>
                            <li class=""><a href="#"><i class="fa fa-dashboard"></i> <span>配置</span></a>
                                <ul class="treeview-menu">
                                    <li><a href="?page=paopaotang-config"><i class="fa fa-gear"></i> <span>炮炮堂配置</span></a></li>
                                    <li><a href="?page=whitelist"><i class="fa fa-gear"></i> <span>白名单配置</span></a></li>
                                    <li><a href="?page=broadcast-probability"><i class="fa fa-gear"></i> <span>广播概率配置</span></a></li>
                                    <li><a href="?page=prize-lib-config"><i class="fa fa-gear"></i> <span>奖品库存配置</span></a></li>
                                    <li><a href="?page=gold-msg"><i class="fa fa-gear"></i> <span>批量添加金币</span></a></li>
                                </ul>
                            </li>
                            <li class="active"><a href="#"><i class="fa fa-dashboard"></i> <span>服务器维护</span></a>
                                <ul class="treeview-menu">
                                    <li><a title="CNTV-HLS" href="?page=remote-command"><i class="fa fa-gear"></i> <span>服务器命令</span></a></li>
                                </ul>
                            </li>
                            <li class="active"><a href="#"><i class="fa fa-dashboard"></i> <span>查询统计</span></a>
                                <ul class="treeview-menu">
                                    <li><a title="CNTV-HLS" href="?page=game-stat"><i class="fa fa-gear"></i> <span>游戏状态监控</span></a></li>
                                    <li><a title="CNTV-HLS" href="?page=server-admin"><i class="fa fa-gear"></i> <span>炮炮堂状态监控</span></a></li>
                                    <li><a title="CNTV-HLS" href="?page=broadcast-query"><i class="fa fa-gear"></i> <span>广播查询</span></a></li>
                                </ul>
                            </li>
                            <li class="active"><a href="#"><i class="fa fa-dashboard"></i> <span>游戏大厅</span></a>
                                <ul class="treeview-menu">
                                    <li><a title="CNTV-HLS" href="?page=hall-notice"><i class="fa fa-gear"></i> <span>公告</span></a></li>
                                </ul>
                            </li>
<?php } ?>						
<?php if (in_array(adminCheckController::USER_TYPE_LOTTERY,$user_type,true) || in_array(adminCheckController::USER_TYPE_ADMIN,$user_type,true)) { ?>	
                            <li class="active"><a href="#"><i class="fa fa-dashboard"></i> <span>来抽奖</span></a>
                                <ul class="treeview-menu">
                                    <li><a title="" href="?page=come-data-report"><i class="fa fa-gear"></i> <span>活跃数据</span></a></li>
                                    <li><a title="" href="?page=come-active-liucun"><i class="fa fa-gear"></i> <span>活跃留存</span></a></li>
                                    <li><a title="" href="?page=come-prize-liucun"><i class="fa fa-gear"></i> <span>抽奖留存</span></a></li>
                                    <li><a title="" href="?page=scroll-banner"><i class="fa fa-gear"></i> <span>广告图配置</span></a></li>
                                    <li><a title="" href="?page=lottery-notice"><i class="fa fa-gear"></i> <span>来抽奖公告</span></a></li>
                                    <li><a title="" href="?page=come-kind-address"><i class="fa fa-gear"></i> <span>实物奖品收货地址</span></a></li>
									<li><a title="" href="?page=come-ad-report"><i class="fa fa-gear"></i> <span>来抽奖广告统计</span></a></li>
                                </ul>
                            </li>
<?php } ?>	
<?php if (in_array(adminCheckController::USER_TYPE_REPORT,$user_type,true) || in_array(adminCheckController::USER_TYPE_ADMIN,$user_type,true)) { ?>
                        <li class="active"><a href="#"><i class="fa fa-dashboard"></i> <span>游戏数据</span></a>
                            <ul class="treeview-menu">
                                <li><a title="" href="?page=active-new"><i class="fa fa-gear"></i> <span>游戏运营数据</span></a></li>
                                
                            </ul>
                        </li>
<?php } ?>	
						
                    </ul>
                    <!-- /.sidebar-menu -->
                </section>
                <!-- /.sidebar -->
            </aside>

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper" id="content_wrapper" >
            </div>
            <!-- /.content-wrapper -->

            <!-- Main Footer -->
            <footer class="main-footer">
                <!-- To the right -->
                <div class="pull-right hidden-xs">
                    v0.0.0.1_2017/04/18
                </div>
                <!-- Default to the left -->
                All rights reserved.
            </footer>

            <div class="control-sidebar-bg"></div>
        </div>
        <!-- ./wrapper -->

        <!-- REQUIRED JS SCRIPTS -->
        <script type="text/javascript">
            var g_token = '';
            //var arrTest = window.location.search.match(/[?&]token=([^&#]+)/);
            //g_token = arrTest[1];
        </script>
        <script src="plugins/jQuery/jquery-2.2.3.min.js"></script>
        <script src="res/js/moment-with-locales.min.js"></script>
        <script src="bootstrap/js/bootstrap.min.js"></script>
        <script src="plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"></script>
        <script src="plugins/json2.js"></script>
        <script src="res/js/template.js"></script>
        <script src="plugins/hicharts-4.2.5/highcharts.js"></script>
        <script src="plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="plugins/datatables/dataTables.bootstrap.min.js"></script>
        <script src="plugins/bootbox/bootbox.min.js"></script>
        <link href="plugins/bootstrap3-dialog/css/bootstrap-dialog.css" rel="stylesheet" type="text/css" />
        <script src="plugins/bootstrap3-dialog/js/bootstrap-dialog.js"></script>
        <script src="plugins/datepicker/bootstrap-datepicker.js"></script>
        <script src="plugins/datepicker/locales/bootstrap-datepicker.zh-CN.js" charset="UTF-8"></script>
        <script type="text/javascript" src="plugins/iCheck/icheck.js"></script>
        <script src="res/js/app.js"></script>
        <script src="res/js/pages/PaopaoConfig.js?t=<?php echo rand(); ?>"></script>
        <script src="res/js/pages/server-admin.js?t=<?php echo rand(); ?>"></script>
        <script src="res/js/pages/broadcast-query.js?t=<?php echo rand(); ?>"></script>
        <script src="res/js/pages/bcp-probability.js?t=<?php echo rand(); ?>"></script>
        <script src="res/js/pages/notice-hall.js?t=<?php echo rand(); ?>"></script>
        <script src="res/js/pages/prize-lib-config.js?t=<?php echo rand(); ?>"></script>
        <script src="res/js/pages/game-stat.js?t=<?php echo rand(); ?>"></script>
        <script src="res/js/pages/gold-msg.js?t=<?php echo rand(); ?>"></script>
        <script src="res/js/pages/come-data-report.js?t=<?php echo rand(); ?>"></script>
        <script src="res/js/pages/active-new.js?t=<?php echo rand(); ?>"></script>
        <script src="res/js/pages/lottery-notice.js?t=<?php echo rand(); ?>"></script>
        <script src="res/js/pages/server-command.js?t=16"></script>

        <!-- Morris.js charts -->
        <script src="res/js/raphael-min.js"></script>
        <script src="plugins/morris/morris.js"></script>
        <script src="plugins/select2/select2.full.min.js"></script>
        <style type="text/css">
            pre {background: transparent; margin: 0px; padding: 0px}
            .string { color: green; }
            .number { color: darkorange; }
            .boolean { color: blue; }
            .null { color: magenta; }
            .key { color: red; }
            #task_table td{
                /* These are technically the same, but use both */
                overflow-wrap: break-word;
                word-wrap: break-word;

                -ms-word-break: break-all;
                /* This is the dangerous one in WebKit, as it breaks things wherever */
                word-break: break-all;
                /* Instead use this non-standard one: */
                word-break: break-word;

                /* Adds a hyphen where the word breaks, if supported (No Blink) */
                -ms-hyphens: auto;
                -moz-hyphens: auto;
                -webkit-hyphens: auto;
                hyphens: auto;
            }
        </style>


        <script type="text/javascript">
            (function ($) {
                $.QS = (function (a) {
                    if (a == "")
                        return {};
                    var b = {};
                    for (var i = 0; i < a.length; ++i) {
                        var p = a[i].split('=', 2);
                        if (p.length != 2)
                            continue;
                        b[p[0]] = decodeURIComponent(p[1].replace(/\+/g, " "));
                    }
                    return b;
                })(window.location.search.substr(1).split('&'))
            })(jQuery);

            $(function () {
                $("#side-menu-list a").each(function () {
                    var href = this.href;
                    if (!href.match(/token=/)) {
                        this.href = href + "&token=" + g_token;
                    }
                })
                var page = "";
                page = $.QS["page"] || "";
                if (page == "") {
                    page = "active-new";
                }
                var page_url = page;
                if (!page_url.match(/\.html/)) {
                    page_url += ".html";
                }
                page_url += "?r=" + Math.random();
                page_url = "./pages/" + page_url;
                $.get(page_url, function (html) {
                    $("#content_wrapper").html(html);
                    //console.log("loaded " + page_url);
                }, "html");
                $("#side-menu-list>li").removeClass("active");
                $("a").each(function () {
                    this_ = $(this);
                    var thisPage = this_.attr("href");
                    thisPage = thisPage.replace(/.*page=([^#&]+).*/, '$1');
                    if (page == thisPage) {
                        var large_menu = this_.parent().parent().parent();
                        large_menu.siblings().removeClass("active");
                        large_menu.addClass("active");
                        this_.parent().addClass("active");
                    }
                });
            });


            //-->
        </script>


    </body>
</html>
