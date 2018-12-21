<?php
namespace app\models;


/**
 * 错误类
 * @author
 */
class CError {
    /*
     *  1.每添加一个错误码，请在../messages/zh_cn/string.php同步添加错误信息,如：'errro-1' => '参数不合法'
     *  2.统一错误返回,如：return CError::getError(CError::XXX_ERR);
     */

    const ERR_PARAM = -100;                   //参数错误
    const ERR_REQUEST_TYPE = -101;            //请求方法错误(get,post)
    const ERR_PHONE_EXISTE = -102;            //手机号存在
    const ERR_SYSTEM = -103;                  //系统错误
    const ERR_DB = -104;                      //DB错误
    const ERR_LOGIN = -105;                   //需要重新登录
    const ERR_USER_NOT_EXIST = -106;          //用户不存在
    const ERR_PHONE_HAVE_BIND = -107;         //手机号码已被绑定
    const ERR_FREQUENCY = -108;               //操作太频繁
    const ERR_SIGN = -109;                    //签名错误
    const ERR_WEIXIN_CODE = -110;             //无效的微信code
    const ERR_WEIXIN_ACCESS_TOKEN = -111;     //无效的微信access_token
    const ERR_WEIXIN_OPEN_ID = -112;          //无效的微信openid
    const ERR_WEIXIN_INFO = -113;             //无效的微信用户信息
    const ERR_REDIS = -116;                   //redis错误
    const ERR_SESSION_PARAMS = -118;          //校验登录态参数错误
    const ERR_ALIPAY_GETUSERINFO = -119;      //阿里获取用户信息接口失败
    const ERR_ALIPAY_GETUSERSCORE = -120;     //阿里获取用户积分接口失败
    const ERR_ALIPAY_BLACKUSER = -121;        //黑名单用户。兑奖失败
    const ERR_ALIPAY_GETFRIENDFAIL = -122;        //获得用户好友列表失败
    
    const ERR_NO_ACTIVE = -1000;                //没有开启中的活动
    
    const ERR_EX_PRIZE_OBJ_NOT_EXISTS = -1200;  //金币兑换的物品不存在
    const ERR_EX_PRIZE_OBJ_NOT_ENOUGH = -1201;  //金币兑换的物品不足
    const ERR_EX_PRIZE_GOLD_NOT_ENOUGH = -1202; //金币兑换物品金币不足
    const ERR_EX_PRIZE_OBJ_USER_MAX = -1203;    //用户获取物品超过最大限制
    const ERR_EX_PRIZE_NO_ACTIVE = -1204;       //当前无兑换物品活动
    const ERR_GOLD_NOT_ENOUGH = -1205;          //下注金币不足
    const ERR_EX_ALI_NO_ENOUGHSCORE = -1206;    //阿里积分余额不足
    
    const ERR_EX_GOLD_ADD_ERR = -1301;          //兑换金币失败
    const ERR_EX_GOLD_UPLIMIT_ERR = -1302;      //兑换金币失败,达每日上限
    const ERR_EX_GOLD_NENOUGH_ERR = -1303;      //兑换金币失败,积分不足
    const ERR_EX_GOLD_ALI_ERR = -1304;          //兑换金币失败,阿里扣积分失败

    const ERR_TASK_GETGOLD_ERR = -1401;         //任务领取金币失败
    const ERR_TASK_UPLIMIT_ERR = -1402;         //任务达到每日上限
    
    const ERR_NOT_ACCREDIT = -2001;             //无效的查看用户信息授权状态
    const ERR_NOT_ACCREDITANT = -2002;          //无效的查看用户积分授权状态
    const ERR_NOT_ACCREDITFRIEND = -2003;       //无效的查看用户好友列表授权状态
    const ERR_NOT_ACCREDITCHAT = -2004;          //无效的发送静默消息授权状态

	const ERR_SIGNINDAILY_NOTSIGN = -2101;              //没有签到
	const ERR_SIGNINDAILY_GOLD_GOTTEN = -2102;          //已领取过金币
	const ERR_SIGNINDAILY_POINT_LESS = -2103;          //积分不足
	const ERR_SIGNINDAILY_POINT_FAIL = -2104;          //扣除积分失败
    
    //前端直接展示文案错误码
    const ERR_FRONT_SHOW_CONTENT        = -4000;    //前端直接展示后台返回的文案信息

    const SEESAW_ERROR_INVALID = 10001; //参数错误
    const SEESAW_ERROR_SCORES_NOTENOUGH = 10002; //积分不足
    const SEESAW_ERROR_ROUND_NOT_START = 10003; //竞猜尚未开始
    const SEESAW_ERROR_ROUND_END = 10004; //竞猜结束
    const SEESAW_ERROR_ROUND_LIMIT = 10007; //金币投注限制
    const SEESAW_ERROR_ROUND_LIMIT_SCORE = 10008; //投注积分限制
    const SEESAW_ERROR_GOLDS_NOTENOUGH = 10009; //金币不足
    const SEESAW_ERROR_DEFAULT = 10010; //默认参数错误
    
    const ERR_SEND_FAIL = 40001;//发放失败
    
    /**
     * 获取错误返回数组
     * @param $code 错误码
     * @return array('code'=>, 'msg'=>)
     */

    static public function getError($code, $msg = '') {
        return array('iRet' => $code, 'sMsg' => $msg);
    }
}

?>
