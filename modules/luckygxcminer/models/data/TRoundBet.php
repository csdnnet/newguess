<?php

namespace app\modules\luckygxcminer\models\data;

use Yii;
use yii\base\Exception;

/**
 * This is the model class for table "t_game_jewel_follow".
 *
 * The followings are the available columns in table 't_game_jewel_follow':
 * @property integer $id
 * @property integer $roundid
 * @property integer $turnid
 * @property integer $account
 * @property string $cost
 * @property string $game
 */
class TRoundBet extends \yii\db\ActiveRecord {
    /**
      `id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT '主键id',
      `round_id` varchar(50) NOT NULL COMMENT '每轮次统计生成的id',
      `asset_code` varchar(20) NOT NULL COMMENT '资产代码',
      `bet_account` varchar(50) NOT NULL COMMENT '下注账户',
      `reward_from` varchar(50) DEFAULT NULL COMMENT '返奖账户',
      `bet_amount` decimal(18,5) NOT NULL DEFAULT '0.00000' COMMENT '下注总金额',
      `iron` decimal(18,5) NOT NULL DEFAULT '0.00000' COMMENT '铁矿下注金额',
      `silver` decimal(18,5) NOT NULL DEFAULT '0.00000' COMMENT '银矿下注金额',
      `gold` decimal(18,5) NOT NULL DEFAULT '0.00000' COMMENT '金矿下注金额',
      `diamond` decimal(18,5) NOT NULL DEFAULT '0.00000' COMMENT '钻石下注金额',
      `period_num` bigint(20) NOT NULL COMMENT '下注期号',
      `start_block_num` bigint(20) NOT NULL COMMENT '本轮次开始区块号',
      `end_block_num` bigint(20) NOT NULL COMMENT '本轮次结束区块号',
      `lucky_num` int(11) NOT NULL COMMENT '幸运号',
      `reward_status` int(11) NOT NULL COMMENT '中奖状态：1-未中奖，2-中奖',
      `reward_txid` varchar(100) DEFAULT NULL COMMENT '返奖交易hash',
      `total_reward_amount` decimal(18,5) DEFAULT NULL COMMENT '中奖总金额',
      `reward_amount` decimal(18,5) DEFAULT NULL COMMENT '返奖金额',
      `reward_fee` decimal(18,5) DEFAULT NULL COMMENT '平台收费金额',
      `pay_status` int(11) NOT NULL COMMENT '支付状态：1-无需支付，2-待支付，3-支付中，4-支付成功，5-支付失败',
      `gmt_date` int(11) NOT NULL COMMENT '创建日期',
      `reward_time` bigint(20) DEFAULT NULL COMMENT '操作时间',
      `remark` varchar(200) DEFAULT NULL COMMENT '备注说明',
      `version` int(11) NOT NULL DEFAULT '0' COMMENT '操作版本序号',
      `create_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
      `modify_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '修改时间',
      PRIMARY KEY (`id`),
      UNIQUE KEY `round_bet_round_Id_uindex` (`round_id`),
      KEY `round_bet_account_period_index` (`bet_account`,`period_num`),
      KEY `round_bet_period_num_index` (`period_num`)


     */

    /**
     * 
     * @return type
     */
    public static function tableName() {
        return self::getTableName();
    }

    public static function getTableName() {
        return 'round_bet';
    }

    public static function getDb() {
        return Yii::$app->db_luckygxcminer_data;
    }

}
