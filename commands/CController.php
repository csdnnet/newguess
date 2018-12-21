<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\commands;

use Yii;
use yii\console\Controller;

/**
 * Site controller
 */
abstract class CController extends Controller {

    protected $beforeMem = 0;
    protected $endMem = 0;

    abstract function getOneInstanceActionList();

    public function beforeAction($action) {
//        Yii::setAlias('@app', Yii::$app->getBasePath() . "/..");
        $actionid = $action->id;
        $matchstr = $action->controller->id . "/" . $actionid;
        if (in_array($actionid, $this->getOneInstanceActionList())) {
            $console = system("ps -ef|grep 'yii'|grep '$matchstr' |wc -l");
            $count = intval($console);
            if ($count > 2) {
                echo "This action is running and it is setted a one instance Action!\r\n";
                exit(0);
            }
        }
        $this->beforeMem = memory_get_usage() / 1024;
        echo "\n[" . date("Y-m-d H:i:s") . "] " . $action->controller->id . " " . $action->id . " BEGIN\n";
        return parent::beforeAction($action);
    }
    
    public function afterAction($action, $result){
        $actionid = $action->id;
        echo "\n[" . date("Y-m-d H:i:s") . "] " . $action->controller->id . " " . $action->id . " END\n";
        return parent::afterAction($action, $result);
    }
}
