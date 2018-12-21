<?php

namespace app\modules\mineraward\models;

class CrystalTMS {
    /*
     * !!!!在t_task_pool里面的game_id，和CMainEntry.php里面的用同一份，只是2,3,4这几个不同
     */

//game:jewel guess
    const TMS_GAME_ID_JEWEL_GUESS     = 6;                                           //宝石猜猜（水晶版）  
    const TMS_GAME_ID_JEWEL_GUESS_PER = 12;                                //宝石猜猜（个人版）
    const TMS_GAME_ID_GUESS_SILVER    = 17;                                    //宝石猜猜(秘银版)
    const TMS_GAME_ID_JEWEL_GUESS_PC  = 20;
//超时时间2s
    const TMS_TIMEOUT                 = 1;
//上报接口的url
    const TMS_REPORT_URL              = 'http://act-red.xunlei.com/index.php?r=taskPlatform/report';

    public $TMS_KEY = array(
        self::TMS_GAME_ID_JEWEL_GUESS     => '981b7e45e762f6be5c9525e5ad1df4f8',
        self::TMS_GAME_ID_JEWEL_GUESS_PER => '256b11049b23426d97b0fd489cc14eaa',
        self::TMS_GAME_ID_GUESS_SILVER    => '7bb6057dad2e695b547c5ff06240462b',
        self::TMS_GAME_ID_JEWEL_GUESS_PC  => '',
    );
    private $game_id;
    private $game_key;
    private static $instance;

    public static function getInstance($gameid) {
        if (!self::$instance || self::$instance->game_id != $gameid) {
            self::$instance = new CrystalTMS($gameid);
        }
        return self::$instance;
    }

    public function __construct($gameid) {
        $this->game_id = $gameid;
        if (!isset($this->TMS_KEY[$this->game_id])) {
            throw new Exception("undefined the game id:{$gameid}");
        }
        $this->game_key = $this->TMS_KEY[$this->game_id];
    }

    /**
     * 各游戏后台向“任务管理系统”上报行为
     * @param $userid 用户ID
     * @param $key 签名key
     * @param $game_id 游戏ID
     * @param $result 游戏结果， -1输，0平，1赢
     * @param $get_crystal 这一局用户获得多少水晶
     * @param $get_silver 这一局用户获得多少秘银
     * @param $type 类型（1 android，2 ios）
     * @return array('r'=>0,'rd'=>'ok');
     */
    static public function report($user_id, $game_id, $result, $get_crystal, $get_silver, $skill_id) {
        $tms = CrystalTMS::getInstance($game_id);
        $tms->uploadReport($user_id, $result, $get_crystal, $get_silver, $skill_id);
    }

    public function uploadReport($user_id, $result, $get_crystal, $get_silver, $skill_id) {
        if (!$this->game_key) {
            throw new Exception("Can not get the key of id:{$this->game_id}");
        }
        CCrystalTMS::report($user_id, $this->game_key, $this->game_id, $result, $get_crystal, $get_silver, $skill_id);
    }

}

?>