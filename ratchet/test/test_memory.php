<?php

function getVariableUseage(){
	$arr_memory_use = array();
	foreach($GLOBALS as $vkey => $vvalue){
		$size = strlen(serialize($vvalue));
		echo $vkey."\t\t".$size.PHP_EOL;
	}
}
getVariableUseage();