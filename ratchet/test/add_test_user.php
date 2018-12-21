<?php

require_once("../InitYiiEnv.php");

$connection = Yii::$app->db_act;

for ($i = 2; $i <= 2000; $i++){
	$user_id = 1000000000000000+$i;

	$table_name = "t_user_account0".($user_id%10);

	$sql_insert = "insert into $table_name (user_id,gold) "
                                . "values(:user_id,10000)";
	$command_insert = $connection->createCommand($sql_insert);
	$command_insert->bindParam(":user_id", $user_id);
	$res = $command_insert->execute();
	echo $user_id.PHP_EOL;
	usleep(1000*100);
}