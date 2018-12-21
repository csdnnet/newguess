<?php

$file_path = "./server";
$template_file = "$file_path/116.62.184.21_script.xsh";
$f = fopen($template_file, "r");
$template = fread($f, 102400);
fclose($f);

$servers = array(

);

for($i = 0; $i < count($servers); $i++){
	$server = $servers[$i];
	$ip = $server[0];
	$password = $server[1];
	echo "$ip $password".PHP_EOL;
	$template1 = preg_replace('/___server_IP____/', $ip, $template);
	$template1 = preg_replace('/___password____/', $password, $template1);

	$file_name = "$file_path/server_$ip.xsh";
	$f = fopen($file_name, "w");
	fwrite($f, $template1);
	fclose($f);
}