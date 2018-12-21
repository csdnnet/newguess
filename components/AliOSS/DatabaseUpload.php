<?php
require_once __DIR__ . '/FileUpload.php';

define("DUMP_DB_FILE_PATH", "/data/logs/db_files");
function getConfig($db_name) {
    $config = [
        "db_log" => "-ugameuser -p'gameuser@#!@%qa5' -h rm-bp17m208r0480zdsq.mysql.rds.aliyuncs.com db_log ",
        "db_paopao" => "-ugameuser -p'gameuser@#!@%qa5' -h rm-bp1dak06m4ksm6tf3.mysql.rds.aliyuncs.com db_paopao ",
        "db_lottery" => "-ulotteryuser -p'lotteryuser@^&%$#KE@'  -h rm-bp12qf65igh56ca4a.mysql.rds.aliyuncs.com db_lottery ",
        "db_statis" => "-ugameuser -p'gameuser@#!@%qa5' -h rm-bp1dak06m4ksm6tf3.mysql.rds.aliyuncs.com db_statis ",
        "db_logcenter" => "-ugameuser -p'gameuser@#!@%qa5' -h rm-bp1p45z023r4cj4q2.mysql.rds.aliyuncs.com db_logcenter ",
        
    ];
    $db_config = @$config[$db_name];
    if (!isset($db_config)) {
        echo "$db_name not config";
        return false;
    }
    return $db_config;
}

function getOSSDbFiles($prefix) {
    $files = listFiles($prefix);
    if ($files === false) {
        return false;
    }
    return $files;
}

function getDbDayTables($db_name) {
    $db_config = getConfig($db_name);
    if (!isset($db_config)) {
        echo "$db_name not config";
        return false;
    }
    $cmd = "mysql $db_config -e 'show tables'";
    exec($cmd, $cmd_output);
    $need_upload_tables = [];
    $month = date("Ym");
    $day  = date("Ymd");
    for ($i = 1; $i < count($cmd_output); $i++){
        $table_name = $cmd_output[$i];
        if (!preg_match('/20[0-9]{4,6}/',$table_name, $matches)){
            continue;
        }
        $time_field = $matches[0];
        if (preg_match('/^20[0-9]{6}$/',$time_field) && $time_field >= $day){
            continue;
        }
        if (preg_match('/^20[0-9]{4}$/',$time_field) && $time_field >= $month){
            continue;
        }
        
        $need_upload_tables[] = $table_name;
    }
    return $need_upload_tables;
}

function getTableFilePrefix($db_name, $table_name){
    $table_name = preg_replace('/_20[0-9]{4,6}.*/','',$table_name);
    return "db/$db_name/$table_name";
}
function updateDatabaseToOSS($db_name){
    $uploaded_files = [];
    
    $db_tables = getDbDayTables($db_name);
    if ($db_tables === "false"){
        echo "get tables from db fail".PHP_EOL;
        return false;
    }
    $file_index = 0;
    for ($i = 0; $i < count($db_tables); $i++){
        $table_name = $db_tables[$i];
        $db_file_name = sprintf("%s/%s", DUMP_DB_FILE_PATH, "dump_db_file_$file_index.gz");
        $file_index = ($file_index + 1)%10;
        $table_file_prefix = getTableFilePrefix($db_name, $table_name);
        $upload_file_name = "$table_name.gz";
        if (!isset($uploaded_files[$table_file_prefix])){
            $uploaded_files[$table_file_prefix] = getOSSDbFiles($table_file_prefix."/");
            //print_r($uploaded_files);
            if ($uploaded_files[$table_file_prefix] === "false"){
                echo "get uploaded files from oss fail".PHP_EOL;
                return false;
            }
        }
        $upload_file_full_name = $table_file_prefix."/".$upload_file_name;
        if (isset($uploaded_files[$table_file_prefix][$upload_file_full_name])){
            //echo "$table_file_prefix  $upload_file_name uploaded".PHP_EOL;
            continue;
        }
        $db_config = getConfig($db_name);
        $cmd = "mysqldump $db_config $table_name|gzip >$db_file_name";
        echo $cmd.PHP_EOL;
        exec($cmd, $cmd_output);
        echo "uploading $table_name".PHP_EOL;
        $ret = multiuploadFile($db_file_name, $upload_file_full_name);
        if (!$ret){
            break;
        }
        echo "OK".PHP_EOL;
        sleep(5);
        //break;
    }
}

exec("ps aux|grep DatabaseUpload.php|grep -v grep",$cmd_output);
if (count($cmd_output) > 1){
    echo "DatabaseUpload already running".PHP_EOL;
    exit;
}

date_default_timezone_set("PRC");

updateDatabaseToOSS("db_statis");
updateDatabaseToOSS("db_logcenter");

