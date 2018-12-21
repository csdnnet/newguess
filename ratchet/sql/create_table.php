<?php

function genUserInfoTable($num){
	for ($i = 0; $i < $num; $i++){
		$table = sprintf("t_paopao_user_info%02d", $i);
		echo <<<EOT
CREATE TABLE `$table` (
  `user_id` bigint(20) NOT NULL,
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `utime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_game_info` text NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
EOT;
		echo PHP_EOL;
	}
}


function genBroadcastTable($num){
	for ($i = 0; $i < $num; $i++){
		$table = sprintf("t_paopao_broadcast_log%02d", $i);
		echo <<<EOT
CREATE TABLE `$table` (
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_id` bigint(20) NOT NULL,
  `msg_type` smallint(5) unsigned NOT NULL,
  `msg` varchar(256) NOT NULL,
  `data` varchar(256) DEFAULT '',
  KEY `ctime` (`ctime`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
EOT;
		echo PHP_EOL;
	}
}

function genAttackTable($num){
	for ($i = 0; $i < $num; $i++){
		$table = sprintf("t_paopao_attack_log%02d", $i);
		echo <<<EOT
CREATE TABLE `$table` (
  `user_id` bigint(20) NOT NULL,
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `use_gold` smallint(5) unsigned NOT NULL,
  `gain_gold` smallint(5) unsigned NOT NULL,
  `critical_strike` tinyint(3) unsigned DEFAULT '0',
  `attack_num` smallint(5) unsigned DEFAULT '0',
  `monester_killed` text,
  PRIMARY KEY (`user_id`,`ctime`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
EOT;
		echo PHP_EOL;
	}
}


genAttackTable(100);