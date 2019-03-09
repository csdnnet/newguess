<?php

/**
 * Created by PhpStorm.
 * User: Steven
 * Date: 2016/1/9
 * Time: 18:21
 */

namespace app\modules\eoschain\models;

use Yii;
use \Exception;
use app\models\EOSBlockService;

class CrystalAsset extends CollectRecord {

    const SUPPORT_CRYPTO = "EOS";

    /**
     * time out of the OSS server
     */
    const OSS_TIMEOUT = 2; //

    /**
     *
     * OSS domain
     */

    private $oss_domain;

    /**
     *
     * action id ,every game or other action ,you can get an action id from OSS SERVER (lujing)
     */
    private $appid = null;

    /**
     *
     * private key ,every game or other action ,you can get a private key from OSS SERVER (lujing)
     */
    private $private_key = null;
    private $public_key  = null;

    /**
     *
     * action pay type 
     */
    private static $instance = false;
    private $aop;

    /**
     * @param Int game type 1： jewel guess
     * 默认水晶支付、查询
     */
    public static function getInstance() {
        if (!self::$instance) {
            $instance = new CrystalAsset();
            $domain   = Yii::$app->params['eos_pay_domain'];
            $domains  = [];
            if (!is_array($domain)) {
                $domains[] = $domain;
            } else {
                $domains = $domain;
            }
            $instance->oss_domain = $domains;
            self::$instance       = $instance;
        }
        return self::$instance;
    }

    /**
     * 
     * return data : ["blockNum": 38905737,
      "blockHash": "0251a7890a60553c9472f51894ef070e362993f5d6e552b5559fb7bb8b8d890e",
      "timestamp": "2019-01-23T07:49:05.500",
      "lastIrreversibleBlockNum": 38905402]
     * @param type $blockNum
     * @return array 
     * @throws Exception
     */
    public function getBlock($blockNum = '') {
        $service = new EOSBlockService();
        if ($blockNum) {
            return $service->getBlockInfo($blockNum);
        }
        return $service->getNewBlockInfo();
    }

}

?>