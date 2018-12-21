
--
-- 表的结构 `t_user_one_dollar_cash_log`
--

DROP TABLE IF EXISTS `t_user_one_dollar_cash_log`;
CREATE TABLE `t_user_one_dollar_cash_log` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` bigint(20) NOT NULL COMMENT '用户id',
  `num` int(10) UNSIGNED NOT NULL COMMENT '剩余次数',
  `status` int(10) UNSIGNED NOT NULL COMMENT '状态(0-未发,1-已发,2-过期)',
  `out_trade_no` varchar(128) NOT NULL COMMENT '订单号',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `utime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='用户1元现金红包活动资格记录表';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `t_user_one_dollar_cash_log`
--
ALTER TABLE `t_user_one_dollar_cash_log`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `out_trade_no` (`out_trade_no`),
  ADD KEY `user_id` (`user_id`);

--
-- 在导出的表使用AUTO_INCREMENT
--

--
-- 使用表AUTO_INCREMENT `t_user_one_dollar_cash_log`
--
ALTER TABLE `t_user_one_dollar_cash_log`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- 表的结构 `t_one_dollar_cash_config`
--

CREATE TABLE `t_one_dollar_cash_config` (
  `id` int(10) UNSIGNED NOT NULL,
  `total_num` int(10) UNSIGNED NOT NULL COMMENT '红包总数',
  `price` int(10) UNSIGNED NOT NULL COMMENT '面额',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `utime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='1元红包数目金额配置表';

--
-- 转存表中的数据 `t_one_dollar_cash_config`
--

INSERT INTO `t_one_dollar_cash_config` (`id`, `total_num`, `price`, `ctime`, `utime`) VALUES
(1, 977, 1, '2018-04-11 03:21:57', '2018-04-11 03:21:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `t_one_dollar_cash_config`
--
ALTER TABLE `t_one_dollar_cash_config`
  ADD PRIMARY KEY (`id`);

--
-- 在导出的表使用AUTO_INCREMENT
--

--
-- 使用表AUTO_INCREMENT `t_one_dollar_cash_config`
--
ALTER TABLE `t_one_dollar_cash_config`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;






  --
-- 表的结构 `t_dollar_cash_create_config`
--

CREATE TABLE `t_dollar_cash_create_config` (
  `id` int(10) UNSIGNED NOT NULL,
  `crowd_no` varchar(255) NOT NULL COMMENT '生成的现金红包活动号',
  `pay_url` varchar(256) NOT NULL COMMENT '支付url',
  `origin_crowd_no` varchar(255) NOT NULL DEFAULT '' COMMENT '原始活动号,商户排查问题时提供的活动依据	',
  `coupon_name` varchar(255) NOT NULL COMMENT '红包名称',
  `prize_type` varchar(64) NOT NULL COMMENT '现金红包的发放形式, fixed为固定金额,random为随机金额。选择随机金额时，单个红包的金额在平均金额的0.5~1.5倍之间浮动。',
  `total_money` varchar(64) NOT NULL COMMENT '活动发放的现金总金额',
  `total_num` varchar(64) NOT NULL COMMENT '红包发放个数',
  `start_time` varchar(64) NOT NULL COMMENT '活动开始时间',
  `prize_msg` varchar(64) NOT NULL COMMENT '红包描述',
  `end_time` varchar(64) NOT NULL COMMENT '活动结束时间',
  `merchant_link` varchar(64) NOT NULL DEFAULT '' COMMENT '支付成功后，跳转链接',
  `send_freqency` varchar(64) NOT NULL DEFAULT 'L1' COMMENT '用户在当前活动参与次数、频率限制。支持日(D)、周(W)、月(M)、终身(L)维度的限制。其中日(D)、周(W)、月(M)最多只能选择一个,终身(L)为必填项。多个配置之间使用"|"进行分隔。终身(L)次数限制最大为100，日(D)、周(W)、月(M)频率设置必须小于等于终身(L)的次数。整个字段不填时默认值为:L1。允许多次领取时，活动触发接口需要传入out_biz_no来配合。',
  `appid` varchar(128) NOT NULL COMMENT '支付宝appid',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `utime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='营销创建现金红包活动配置表';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `t_dollar_cash_create_config`
--
ALTER TABLE `t_dollar_cash_create_config`
  ADD PRIMARY KEY (`id`);

--
-- 在导出的表使用AUTO_INCREMENT
--

--
-- 使用表AUTO_INCREMENT `t_dollar_cash_create_config`
--
ALTER TABLE `t_dollar_cash_create_config`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;




--
-- 表的结构 `t_dollar_cash_create_config`
--

DROP TABLE IF EXISTS `t_dollar_cash_create_config`;
CREATE TABLE IF NOT EXISTS `t_dollar_cash_create_config` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `crowd_no` varchar(255) NOT NULL COMMENT '生成的现金红包活动号',
  `pay_url` varchar(256) NOT NULL COMMENT '支付url',
  `origin_crowd_no` varchar(255) NOT NULL DEFAULT '' COMMENT '原始活动号,商户排查问题时提供的活动依据	',
  `coupon_name` varchar(255) NOT NULL COMMENT '红包名称',
  `prize_type` varchar(64) NOT NULL COMMENT '现金红包的发放形式, fixed为固定金额,random为随机金额。选择随机金额时，单个红包的金额在平均金额的0.5~1.5倍之间浮动。',
  `total_money` varchar(64) NOT NULL COMMENT '活动发放的现金总金额',
  `total_num` varchar(64) NOT NULL COMMENT '红包发放个数',
  `start_time` varchar(64) NOT NULL COMMENT '活动开始时间',
  `prize_msg` varchar(64) NOT NULL COMMENT '红包描述',
  `end_time` varchar(64) NOT NULL COMMENT '活动结束时间',
  `merchant_link` varchar(64) NOT NULL DEFAULT '' COMMENT '支付成功后，跳转链接',
  `send_freqency` varchar(64) NOT NULL DEFAULT 'L1' COMMENT '用户在当前活动参与次数、频率限制。支持日(D)、周(W)、月(M)、终身(L)维度的限制。其中日(D)、周(W)、月(M)最多只能选择一个,终身(L)为必填项。多个配置之间使用"|"进行分隔。终身(L)次数限制最大为100，日(D)、周(W)、月(M)频率设置必须小于等于终身(L)的次数。整个字段不填时默认值为:L1。允许多次领取时，活动触发接口需要传入out_biz_no来配合。',
  `appid` varchar(128) NOT NULL COMMENT '支付宝appid',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `utime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='营销创建现金红包活动配置表';

-- --------------------------------------------------------

--
-- 表的结构 `t_dollar_cash_send_info`
--

DROP TABLE IF EXISTS `t_dollar_cash_send_info`;
CREATE TABLE IF NOT EXISTS `t_dollar_cash_send_info` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `appid` varchar(128) NOT NULL COMMENT '支付宝appi',
  `user_id` bigint(20) UNSIGNED NOT NULL COMMENT '领取红包的用户id',
  `out_trade_no` varchar(128) NOT NULL DEFAULT '' COMMENT '自建订单号',
  `trigger_result` varchar(16) NOT NULL COMMENT '是否中奖结果状态，取值为true或false。',
  `crowd_no` varchar(128) NOT NULL COMMENT '现金活动号',
  `prize_amount` varchar(32) NOT NULL DEFAULT '' COMMENT '现金红包金额，发奖成功时非空，单位为元，保留两位小数	',
  `repeat_trigger_flag` varchar(32) NOT NULL DEFAULT '' COMMENT '用户是否重复领取，如果重复领取，返回的是之前的中奖结果，如果是首次领取，则走发奖流程	',
  `partner_id` varchar(32) NOT NULL DEFAULT '' COMMENT '发送红包商户签约pid，发奖成功时非空	',
  `error_msg` varchar(255) NOT NULL DEFAULT '' COMMENT '用户领取失败的错误信息描述	',
  `coupon_name` varchar(64) NOT NULL DEFAULT '' COMMENT '红包名称',
  `prize_msg` varchar(64) NOT NULL DEFAULT '' COMMENT '活动文案,用于账单的备注展示、红包详情页的文案展示',
  `merchant_logo` varchar(255) NOT NULL DEFAULT '' COMMENT '商户头像logo的图片url地址',
  `biz_no` varchar(128) NOT NULL DEFAULT '' COMMENT '支付宝业务号,发奖成功时返回,调用者可提供此字符串进行问题排查与核对等',
  `out_biz_no` varchar(128) NOT NULL DEFAULT '' COMMENT '外部业务号,回填请求中的out_biz_no,请求参数中传了out_biz_no就会回传回去，如果不传就回传默认的"default_out_biz_no"，请求者可用于日志记录与核对等',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `utime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `crowd_no` (`crowd_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='发送营销现金红包记录信息表';







RENAME TABLE `t_user_one_dollar_cash` TO `t_user_one_dollar_cash_log`;




