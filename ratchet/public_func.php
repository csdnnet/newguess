<?php

define("DEBUG_ECHO_ON", true);

function isSameDay($timestamp_1, $timestamp_2) {
	$date_1 = date("Y-m-d", $timestamp_1);
	$date_2 = date("Y-m-d", $timestamp_2);
	if ($date_1 == $date_2) {
		return true;
	}
	return false;
}

function check_echo() {
    return DEBUG_ECHO_ON;
}

function echo_var($value) {
    if (!check_echo())
        return;
    $var_type = gettype($value);
    if (in_array($var_type, array("boolean", "integer", "double", "string"))) {
        echo "$value" . PHP_EOL;
    } else if (in_array($var_type, array("array", "object"))) {
        //echo json_encode($value).PHP_EOL;
        print_r($value);
    }
}

function dump_vars() {
    if (!check_echo())
        return;
    echo "+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++" . PHP_EOL;
    echo date("Y-m-d H:i:s") . PHP_EOL;
    $args = func_get_args();
    foreach ($args as $key => $value) {
        $var_type = gettype($value);
        if (in_array($var_type, array("boolean", "integer", "double", "string"))) {
            echo "$key\t\t$value" . PHP_EOL;
        } else if (in_array($var_type, array("array", "object"))) {
            //echo "$key\t\t".json_encode($value).PHP_EOL;
            echo "$key:" . PHP_EOL;
            print_r($value);
        }
    }
    echo "---------------------------------------------------------------" . PHP_EOL;
}

function dump_vars_json() {
    if (!check_echo())
        return;
    echo "+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++" . PHP_EOL;
    echo date("Y-m-d H:i:s") . PHP_EOL;
    $args = func_get_args();
    foreach ($args as $key => $value) {
        $var_type = gettype($value);
        if (in_array($var_type, array("boolean", "integer", "double", "string"))) {
            echo "$key\t\t$value" . PHP_EOL;
        } else if (in_array($var_type, array("array", "object"))) {
            echo "$key\t\t" . json_encode($value) . PHP_EOL;
        }
    }
    echo "---------------------------------------------------------------" . PHP_EOL;
}

function compatibleNew(&$old_value, $template){
    foreach($template as $key => $value){
        if (!isset($old_value[$key])){
            $old_value[$key] = $value;
            continue;
        }
        $var_type = gettype($value);
        if (in_array($var_type,array("object","array"))){
            $sub_old_value = &$old_value[$key];
            compatibleNew($sub_old_value, $value);
        }
    }
}

function monistorType2Name($monistor_type) {
	$arr_name = array(
		1 => "小蓝怪",
		2 => "小紫怪",
		3 => "小红怪",
		4 => "小粉怪",
		5 => "大绿兽",
		6 => "大红兽",
		7 => "绿恶魔",
		8 => "红恶魔"
	);
	if (isset($arr_name[$monistor_type])) {
		return $arr_name[$monistor_type];
	}
	return "未知怪物";
}

function getLifeMsg($arrKillNum){
	ksort($arrKillNum);
	$arrMsg = array();
	foreach ($arrKillNum as $monistor_type => $killed_num) {
		if ($killed_num <= 0) {
			continue;
		}
		$arrMsg[] = monistorType2Name($monistor_type) . "${killed_num}个";
	}
	 
	 return join("、", $arrMsg);
}

function my_rand($start = 0, $end = 0){
    list($usec, $sec) = explode(' ', microtime());
    $seed = $sec + $usec * 1000000;
    srand($seed);
    $randval = rand();
    if ($start < $end){
        $randval = $start + $randval%($end - $start+1);
    }
    return $randval;
}

function my_randseed($seed = 0){
    list($usec, $sec) = explode(' ', microtime());
    $seed += $sec + $usec * 1000000;
    srand($seed);
}

function getValueFromConfig($config, $config_name) {
	if (isset($config[$config_name])) {
		$val = intval($config[$config_name]);
		if ($val <= 0) {
			$val = 0;
		}
		return $val;
	}
	return 0;
}