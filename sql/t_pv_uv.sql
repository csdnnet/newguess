


CREATE TABLE `t_report_log` (
  `type` int(10) UNSIGNED NOT NULL COMMENT '业务类型',
  `ch` varchar(255) NOT NULL COMMENT 'ch业务',
  `user_id`  varchar(255) NOT NULL  NOT NULL DEFAULT '' COMMENT '用户ID',
  `other_info` varchar(255) NOT NULL COMMENT '其他post信息',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `utime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `type` (`type`,`ch`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='业务数据上报记录表';

