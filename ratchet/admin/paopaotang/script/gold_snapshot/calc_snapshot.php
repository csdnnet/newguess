<?php

define("GOLD_FILE_PATH", "/home/caicaile/tmp_gold_data");
define("GOLD_FILE_NUM", 1);
define("GOLD_RANGE_INTERVAL", 10);
define("GOLD_RANGE_NUM", 200);

date_default_timezone_set("PRC");

$
$arr_range = array();
for($i = 0; $i <= GOLD_RANGE_NUM;$i++){
	$arr_range[$i] = 0;
}

for($i = 0; $i < GOLD_FILE_NUM; $i++){
	$file_name = sprintf("%02d_gold.txt", $i);
	$file_name = GOLD_FILE_PATH."/".date("Ymd")."/".$file_name;
	$fp=fopen($file_name,"r");
	echo "$file_name";
	$line_num = 0;
	while($line=fgets($fp)) {
		$gold = intval($line);
		$gold_range = intval($gold/GOLD_RANGE_INTERVAL);
		if ($gold % GOLD_RANGE_INTERVAL > 0){
			$gold_range++;
		}
		if ($gold_range > GOLD_RANGE_NUM){
			$gold_range = GOLD_RANGE_NUM;
		}
		$arr_range[$gold_range]++;
		$line_num++;
		if ($line_num % 1000 == 0){
			echo "...";
			usleep(1000*10);
		}
	}
	fclose($fp);
	echo PHP_EOL;
}

print_r($arr_range);