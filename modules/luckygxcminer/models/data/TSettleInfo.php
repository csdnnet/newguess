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
class TSettleInfo extends \yii\db\ActiveRecord {
    /**
      `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '主键id',
      `period_num` bigint(20) NOT NULL COMMENT '游戏期号',
      `lottery_block_num` bigint(20) NOT NULL COMMENT '开奖区块号',
      `start_block_num` bigint(20) NOT NULL COMMENT '本局有效的开始区块号',
      `end_block_num` bigint(20) NOT NULL COMMENT '本轮次游戏的开奖结束区块号',
      `lucky_num` int(11) NOT NULL COMMENT '本局开奖幸运号',
      `upper_limit` decimal(18,5) DEFAULT NULL COMMENT '下注有效的金额上限',
      `lower_limit` decimal(18,5) DEFAULT NULL COMMENT '下注有效金额下限',
      `settle_status` int(11) NOT NULL DEFAULT '1' COMMENT '结算状态:1-初始状态，2-结算中，3-结算成功，4-结算失败',
      `reward_pool` decimal(18,5) DEFAULT NULL COMMENT '本期结算后奖池金额',
      `back_reward` decimal(18,5) DEFAULT NULL COMMENT '本期返奖总金额（没剔除平台费用）',
      `platform_profit` decimal(18,5) DEFAULT NULL COMMENT '本期平台收益',
      `rate` decimal(18,5) DEFAULT NULL COMMENT '本期结算采用的比例：1 or 0.8（根据奖池及中奖额度进行判断设值）',
      `remark` varchar(200) DEFAULT NULL COMMENT '备注',
      `version` int(11) NOT NULL DEFAULT '1' COMMENT '变更版本',
      `create_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
      `modify_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '修改时间',
      PRIMARY KEY (`id`),
      UNIQUE KEY `settle_info_period_num_uindex` (`period_num`)
     */

    /**
     * 
     * @return type
     */
    public static function tableName() {
        return self::getTableName();
    }

    public static function getTableName() {
        return 'settle_info';
    }

    public static function getDb() {
        return Yii::$app->db_luckygxcminer_data;
    }

    public function getPool() {
        $cache = Yii::$app->redisCache;
        $key   = __METHOD__ . "pool";
        $data  = $cache->get($key);
        if (!$data || !$data['reward_pool']) {
            $sql  = "select * from " . self::tableName() . "  order by id desc limit 1";
            $data = self::getDb()->createCommand($sql)->queryOne;
            if ($data && isset($data['reward_pool'])) {
                $cache->set($key, $data, 30);
            }
        }
        return $data && isset($data['reward_pool']) ? $data['reward_pool'] : 0;
    }

}
