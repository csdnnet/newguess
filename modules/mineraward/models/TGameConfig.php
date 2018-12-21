<?php

namespace app\modules\mineraward\models;

use Yii;
use yii\db\ActiveRecord;
use yii\base\Exception;

/**
 * This is the model class for table "t_game_config".
 *
 * The followings are the available columns in table 't_game_config':
 * @property string $name
 * @property string $iconurl
 * @property string $url
 * @property string $config
 * @property integer $status
 * @property integer $type
 * @property string $ext
 * @property integer $ctime
 * @property integer $update
 */
class TGameConfig extends ActiveRecord {

    /**
     * @return string the associated database table name
     */
    public static function tableName() {
        return 't_game_config';
    }

    public static $_db;

    public function getDbConnection() {
        if (self::$_db !== null)
            return self::$_db;
        else {
            self::$_db = self::getDb(); // Yii::$app->db;
            if (self::$_db instanceof CDbConnection)
                return self::$_db;
            else
                throw new CDbException(Yii::t('yii', 'Active Record requires a "db" CDbConnection application component.'));
        }
    }

    public static function getDb() {
        return Yii::$app->db_game;
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('name,chname,url,status,type,maxloss', 'required'),
            array('status, type, ctime, update', 'numerical', 'integerOnly' => true),
            array('name, iconurl, url', 'length', 'max' => 255),
            array('config, ext', 'safe'),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('name, chname,iconurl, url, config, status, type, ext, ctime, update,
             dot,dotstatus,minusers,dotstart,maxloss,outmax,income,
             whitelist,wlist,blacklist,blist', 'safe', 'on' => 'search'),
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array();
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'name'        => '游戏名',
            'chname'      => '游戏中文名',
            'iconurl'     => '图标ID',
            'url'         => '游戏Url',
            'config'      => '初始配置内容',
            'status'      => '是否开启',
            'type'        => '游戏类型',
            'ext'         => '扩展信息(开发人员、维护人员、更新信息等)',
            'ctime'       => '创建时间',
            'update'      => '更新时间',
            'dot'         => '机器人数',
            'dotstatus'   => '机器人状态',
            'minusers'    => '最少真实用户数控制',
            'position'    => '游戏位置',
            'dotstart'    => '机器人开始时间',
            'maxloss'     => '系统盈利底线',
            'outmax'      => '系统底线警告',
            'resetincome' => '重置系统收入额',
            'whitelist'   => '启用白名单',
            'wlist'       => '白名单',
            'blacklist'   => '启用黑名单',
            'blist'       => '黑名单',
            'income'      => '系统营收',
            'hisincome'   => '系统历史营收'
        );
    }

//insert into t_game_config value('guessjewel','Guess Jewel','','','')
    /**
     * Retrieves a list of models based on the current search/filter conditions.
     *
     * Typical usecase:
     * - Initialize the model fields with values from filter form.
     * - Execute this method to get CActiveDataProvider instance which will filter
     * models according to data in model fields.
     * - Pass data provider to CGridView, CListView or any similar widget.
     *
     * @return CActiveDataProvider the data provider that can return the models
     * based on the search/filter conditions.
     */
    public function search() {
        // @todo Please modify the following code to remove attributes that should not be searched.

        $criteria = new CDbCriteria;

        $criteria->compare('name', $this->name, true);
        $criteria->compare('chname', $this->chname, true);
        $criteria->compare('iconurl', $this->iconurl, true);
        $criteria->compare('url', $this->url, true);
        $criteria->compare('config', $this->config, true);
        $criteria->compare('status', $this->status);
        $criteria->compare('type', $this->type);
        $criteria->compare('ext', $this->ext, true);
        $criteria->compare('ctime', $this->ctime);
        $criteria->compare('update', $this->update);
        $criteria->compare('dot', $this->dot);
        $criteria->compare('dotstatus', $this->dotstatus);
        $criteria->compare('minusers', $this->minusers);
        $criteria->compare('whitelist', $this->whitelist);
        $criteria->compare('wlist', $this->wlist);
        $criteria->compare('blacklist', $this->blacklist);
        $criteria->compare('blist', $this->blist);
        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    public static function getTypelist() {
        return array(0 => '水晶', 1 => '秘银', 2 => 'PC版', 3 => 'SP');
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your \yii\db\ActiveRecord descendants!
     * @param string $className active record class name.
     * @return TGameConfig the static model class
     */
    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getListConfig($game) {
        try {
            $gamename   = trim($game);
            $redisCache = Yii::$app->redisCache;
            $gameconfig = $redisCache->get($gamename . "config");
            if (!$gameconfig) {
                $configtable = self::tableName();
                $sql         = "select chname,url,status,whitelist,wlist,blacklist,blist from {$configtable} WHERE trim(name)='{$gamename}'";
                $command     = TGameConfig::getDb()->createCommand($sql);
                $gameconfig  = $command->queryOne();
                if ($gameconfig && ($gameconfig['whitelist'] || $gameconfig['blacklist'])) {
                    preg_match_all('/[0-9]+/', $gameconfig['wlist'], $warr);
                    preg_match_all('/[0-9]+/', $gameconfig['blist'], $barr);
                    $gameconfig['wlist'] = ($gameconfig['whitelist'] && $warr && isset($warr[0]) && count($warr[0])) ? $warr[0] : NULL;
                    $gameconfig['blist'] = ($gameconfig['blacklist'] && $barr && isset($barr[0]) && count($barr[0])) ? $barr[0] : NULL;
                }
                $redisCache->set($gamename . "config", $gameconfig, 60);
            }
        } catch (Exception $ex) {
            $gameconfig = '';
        }
        return $gameconfig;
    }

    public function checkConfigAccess($userid, $gamename) {
        $gameconfig = $this->getListConfig($gamename);
        if ($gameconfig['whitelist'] || $gameconfig['blacklist']) {
            if ($gameconfig['whitelist'] && count($gameconfig['wlist'])) {
                $wlist = $gameconfig['wlist'];
                if (is_int(array_search($userid, $wlist))) {

                    return TRUE;
                } else {
                    foreach ($wlist as $k => $uid) {
                        if ($uid < 100 && ((($uid < 10 && $userid % 10 == intval($uid)) || ($uid > 9 && $userid % 2 == floor(intval($uid) / 20 + 1) % 2)))) {
                            return TRUE;
                        }
                    }
                }
                return false;
            } elseif ($gameconfig['blacklist'] && count($gameconfig['blist'])) {
                $wlist = $gameconfig['blist'];
                foreach ($wlist as $i => $uid) {
                    if ($uid < 100 && ((($uid < 10 && $userid % 10 == intval($uid)) || ($uid > 9 && $userid % 2 == floor(intval($uid) / 20 + 1) % 2)))) {
                        return false;
                    }
                }
                if (is_int(array_search($userid, $wlist))) {
                    return false;
                }
            }
        }
        return TRUE;
    }

    public static function sendWarning($msg, $title) {
        $start = microtime(true);
        try {
            $addr_array[] = array('mail' => 'yanjun@xunlei.com', 'name' => 'Steven');
            $addr_array[] = array('mail' => 'gaoyi@xunlei.com', 'name' => '高义');
            $addr_array[] = array('mail' => 'lujing@xunlei.com', 'name' => '鲁静');
            TSendmail::sendWarning($addr_array, $msg, $title);
            unset($addr_array);
        } catch (Exception $exc) {
            CUtil::writeLog(__FUNCTION__, 0, 'Email Exception:' . json_encode($exc->getMessage()), microtime(TRUE) - $start, 'error', 'gamejewel');
        }
    }

}
