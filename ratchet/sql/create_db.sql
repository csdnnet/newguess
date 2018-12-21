CREATE TABLE `t_paopao_user_info00` (
  `user_id` bigint(20) NOT NULL,
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `utime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_game_info` TEXT NOT NULL DEFAULT '',
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE `t_paopao_attack_log00`(
  `user_id` bigint(20) NOT NULL,
  `ctime` timestamp NOT NULL,
  `use_gold` SMALLINT unsigned NOT NULL,
  `gain_gold` SMALLINT unsigned NOT NULL,
  `critical_strike` tinyint unsigned default 0,
  `attack_num` smallint unsigned default 0,
  `monester_killed` TEXT DEFAULT '',
  PRIMARY KEY (`user_id`,`ctime`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE `t_paopao_broadcast_log00`(
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_id` bigint(20) NOT NULL,
  `msg_type` SMALLINT unsigned NOT NULL,
  `msg` varchar(256) NOT NULL,
  `data` varchar(256) DEFAULT '',
  KEY (`ctime`)
)ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE `t_paopao_config`(
 `config_type`  SMALLINT unsigned NOT NULL,
 `version`      SMALLINT unsigned NOT NULL,
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `utime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `config` TEXT NOT NULL,

  PRIMARY KEY (`config_type`,`version`)
)ENGINE=InnoDB DEFAULT CHARSET=latin1;