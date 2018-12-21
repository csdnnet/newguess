<?php

namespace app\components;

use Yii;
use app\models\CUtil;
use yii\db\Exception;

/**
 * 钉钉 api 
 */
class CDingTalk {
    const SSOsecret = '1';
    const ChannelSecret = '1';
    const CorpSecret = '1';
    const CorpId = '1';
    const ApiGetAccessToken = 'https://oapi.dingtalk.com/gettoken?corpid=id&corpsecret=secrect';            //获得access_token
    const ApiGetUserInfo = 'https://oapi.dingtalk.com/user/get?access_token=ACCESS_TOKEN&userid=zhangsan';  //获得用户详细信息
    const ApiGetSimpleList = 'https://oapi.dingtalk.com/user/simplelist?access_token=ACCESS_TOKEN&department_id=1';    //获得部门成员
    const ApiMessageSend = 'https://oapi.dingtalk.com/message/send?access_token=ACCESS_TOKEN';    //发送企业消息
    const DingRobot = 'https://oapi.dingtalk.com/robot/send?access_token=200cc422c6453ba134755acaa9a77ba854542bc69c1a801c4c11c087e4c894b0';
    // static function getUserList(){
    //     return [
    //         1=>[
    //             'userid'=>1,
    //         ],
    //         2 => [
    //             'userid'=>1,
    //         ],
    //         3 => [
    //             'userid'=>1,
    //         ]
    //     ];
    // }

    /*
     * 发送企业消息
     * @params
     *   touser  String  否   员工id列表（消息接收者，多个接收者用|分隔）
     *   toparty String  否   部门id列表，多个接收者用|分隔。touser或者toparty 二者有一个必填，不支持递归发送，如果需要给部门下面子部门发送消息则需要查询出子部门id
     *   agentid String  是   企业应用id，这个值代表以哪个应用的名义发送消息
     *   msgtype String  是   消息类型   text、image、voice、file、link、OA、markdown
     *   text    Object  是    
     *       content String  是   消息内容
     *
     * 
     * @return
     *   {
     *       "errcode": 0,
     *       "errmsg": "ok",
     *       "invaliduser": "UserID1|UserID2",
     *       "invalidparty":"PartyID1",
     *       "forbiddenUserId": "UserID1|UserID2",
     *       "messageId":"xxxxxxxxxxxxxxxx"
     *   }
     */
    // static function messageSend($userid, $msg){
    //     $userid = $userid;
    //     $msg = $msg;
    //     $data = [
    //         'touser' => $touser,
    //         'toparty' => $toparty,
    //         'agentid' => $agentid,
    //         'msgtype' => $msgtype,
    //         'text' => [
    //             'content' => $msg
    //         ],
    //     ];
    //     $res = CUtil::curl_post(self::ApiMessageSend, json_encode($data));

    //     //发送成功
    //     if($res->errcode === 0){

    //     }
    // }

    static function messageRobot($content = '空内容', $atlist = [], $isAtAll = false){
        $data = [
            'msgtype' => 'text', 
            'text' => [
                'content' => $content
            ],
            'at' => [
                'atMobiles' => $atlist,
                'isAtAll' => $isAtAll,
            ]
        ];
        $res = CUtil::curl_post(self::DingRobot, json_encode($data), ['Content-Type: application/json;charset=utf-8'], 5, true);
        echo $res;
    }


    static function getMsgList(){
        return [
            '13651457139',//冠文
//            '18682050170',//珍珍
            '15813819903',//林凯
            '18923706426',//fish
            '13717114918',//chaos
//            '15338255356'//嘉栩
            '15913196469',//张震宇
            '18616282887'//仇子芬
        ];
    }

    /**
     * @param string $msgType
     * @param string $msgData
     * @param array $atList
     * @param bool $isAtAll
     * @return mixed
     * 接口文档地址 https://open-doc.dingtalk.com/docs/doc.htm?spm=a219a.7629140.0.0.YybIFZ&treeId=257&articleId=105735&docType=1
     */
    public static function webHook($msgType='text',$msgData='', $atList = [], $isAtAll = false){
        try{
            $data = [
                'msgtype' => $msgType,
                $msgType  => $msgData,
                'at' => [
                    'atMobiles' => $atList,
                    'isAtAll'   => $isAtAll,
                ]
            ];
            $res = CUtil::curl_post(self::DingRobot, json_encode($data), ['Content-Type: application/json;charset=utf-8'], 5, true);
            if($res === false) {
               return [false,' Time out'];
            }

            $Dres = json_decode($res,true);
            if($Dres['errcode'] != 0) {
               throw new Exception("errcode:{$Dres['errcode']}|errmsg:{$Dres['errmsg']}");
            }

            return [true, "发送成功"];
        }catch (\Exception $e) {
            return [false, $e->getMessage()];
        }
    }
}
