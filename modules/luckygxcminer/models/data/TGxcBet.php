<?php

namespace app\modules\luckygxcminer\models\data;

use Yii;
use app\modules\luckygxcminer\components\CGameActiveRecord;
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
class TGxcBet extends \yii\db\ActiveRecord {
    /**
      `id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT '主键id',
      `asset_code` varchar(50) NOT NULL COMMENT '币种代码',
      `bet_txid` varchar(100) NOT NULL COMMENT '下注txid',
      `bet_account` varchar(50) NOT NULL COMMENT '下注用户',
      `bet_block_num` bigint(20) NOT NULL COMMENT '下注区块',
      `start_block_num` bigint(20) DEFAULT NULL COMMENT '本局的开始区块',
      `end_block_num` bigint(20) DEFAULT NULL COMMENT '本局下注的有效截止区块',
      `bet_amount` decimal(18,5) NOT NULL DEFAULT '0.00000' COMMENT '下注金额',
      `iron` decimal(18,5) NOT NULL DEFAULT '0.00000' COMMENT '下注铁矿的金额',
      `silver` decimal(18,5) NOT NULL DEFAULT '0.00000' COMMENT '下注银矿的金额',
      `gold` decimal(18,5) NOT NULL DEFAULT '0.00000' COMMENT '下注金矿的金额',
      `diamond` decimal(18,5) NOT NULL DEFAULT '0.00000' COMMENT '下注钻石的金额',
      `memo` varchar(200) DEFAULT NULL COMMENT '下注memo',
      `lucky_num` int(11) DEFAULT NULL COMMENT '中奖幸运号码',
      `bet_time` bigint(20) NOT NULL COMMENT '下注入库时间戳',
      `chain_time` varchar(30) DEFAULT NULL COMMENT '链上时间',
      `bet_status` int(11) NOT NULL DEFAULT '1' COMMENT '下注成功状态：1-初始状态，2-下注成功，3-下注失败',
      `tran_type` int(11) NOT NULL DEFAULT '1' COMMENT '业务操作类型：1-初始状态，2-返奖，3-退款',
      `bet_remark` varchar(100) DEFAULT NULL COMMENT '备注说明',
      `reward_status` int(11) NOT NULL DEFAULT '1' COMMENT '中奖状态：1-初始状态，2-未中奖，3-中奖',
      `reward_txid` varchar(100) DEFAULT NULL COMMENT '返奖txid',
      `total_reward_amount` decimal(18,5) DEFAULT NULL COMMENT '中奖金额',
      `reward_amount` decimal(18,5) DEFAULT NULL COMMENT '返奖金额',
      `reward_fee` decimal(18,5) DEFAULT NULL COMMENT '奖励平台收费金额',
      `reward_time` bigint(20) DEFAULT NULL COMMENT '返奖时间',
      `pay_status` int(11) NOT NULL DEFAULT '1' COMMENT '返奖是否已支付：1-初始状态，2-未支付，3-支付中，4-已支付，5-支付失败',
      `back_txid` varchar(100) DEFAULT NULL COMMENT '退款txid',
      `back_amount` decimal(18,5) DEFAULT NULL COMMENT '退款金额',
      `back_time` bigint(20) DEFAULT NULL COMMENT '退款时间',
      `back_status` int(11) NOT NULL DEFAULT '1' COMMENT '退款状态:1-初始状态，2-无需退款，3-待退款，4-退款中，5-退款成功，6-退款失败',
      `reward_back_from` varchar(50) DEFAULT NULL COMMENT '奖励或退款发起账户',
      `version` int(11) NOT NULL DEFAULT '1' COMMENT '版本号',
      `bet_date` int(11) NOT NULL COMMENT '下注日期',
      `create_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '数据入库时间',
      `update_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '数据修改时间',
      PRIMARY KEY (`id`),
      UNIQUE KEY `gxc_bet_bet_txid_uindex` (`bet_txid`)

     */

    /**
     * 
     * @return type
     */
    public static function tableName() {
        return self::getTableName();
    }

    public static function getTableName() {
        return 'gxc_bet';
    }

    public static function getDb() {
        return Yii::$app->db_luckygxcminer_data;
    }

}
