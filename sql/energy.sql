
--
-- 表的结构 `t_energy_prize_config`
--

CREATE TABLE `t_energy_prize_config` (
  `id` int(10) UNSIGNED NOT NULL COMMENT 'ID',
  `total_num` int(10) UNSIGNED NOT NULL COMMENT '总数',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `utime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='来抽奖集能量抢奖品数配置表';

--
-- 转存表中的数据 `t_energy_prize_config`
--

INSERT INTO `t_energy_prize_config` (`id`, `total_num`, `ctime`, `utime`) VALUES
(1, 10, '2018-05-08 07:40:17', '2018-05-08 07:40:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `t_energy_prize_config`
--
ALTER TABLE `t_energy_prize_config`
  ADD PRIMARY KEY (`id`);

--
-- 在导出的表使用AUTO_INCREMENT
--

--
-- 使用表AUTO_INCREMENT `t_energy_prize_config`
--
ALTER TABLE `t_energy_prize_config`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID', AUTO_INCREMENT=2;