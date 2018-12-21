<?php
/**
 * Created by PhpStorm.
 * User: Kevin
 * Date: 2018/3/19
 * Time: 10:29
 */
namespace app\components;

class CRedisKeys {

    //跷跷板冲顶排行榜
    public static  function StarsRank($date) {
        return __FUNCTION__."|{$date}";
    }

    //发奖日期
    public static function AwardKeys($date) {
        return __FUNCTION__."|{$date}";
    }

    //获取某局每一步消耗的资产信息
    public static function someRoundExpendAssetsBySeep($user_id,$round_id,$step) {
        return __FUNCTION__."|{$user_id}|{$round_id}|{$step}";
    }

    //统计每天使用总资产
    public static function SomeDayExpendAssets($user_id,$date,$start_h,$end_h) {
        return __FUNCTION__."|{$user_id}|{$date}|{$start_h}|{$end_h}";
    }

    //每大局 消耗总资产数
    public static function allAssetsByRound($user_id,$round_id) {
        return __FUNCTION__."|{$user_id}|{$round_id}";
    }

    //跷跷板冲顶分时间段的排行榜
    public static function StarsRankByTime($date,$start_h,$end_h) {
        return __FUNCTION__."|{$date}|{$start_h}|{$end_h}";
    }

    //发奖日期区间
    public static function  AwardKeysByTime($date,$start_h,$end_h){
        return __FUNCTION__."|{$date}|{$start_h}|{$end_h}";
    }

    //玩家某一时间段内赢得星星数
    public static function allWinStars($user_id,$date,$start_time,$end_time) {
        return __FUNCTION__."|{$user_id}|{$date}|{$start_time}|{$end_time}";
    }

    // round_id 局 总共发放了多少星星
    public static  function winTotalStarsWhenRoundId($round_id) {
        return __FUNCTION__."|{$round_id}";
    }

    //记录签名是否已使用过
    public static function signRecord($sign,$user_id) {
        return __FUNCTION__."|{$sign}|{$user_id}";
    }

    //记录指定时间段的资产收入
    public static function earnings($date,$start_h,$end_h) {
        return __FUNCTION__."|{$date}|{$start_h}|{$end_h}";
    }

    //CP调用接口 限制每天用玩家资产操作
    public static function optAssetsPerDays($cp,$date,$user_id) {
        return __FUNCTION__."|{$cp}|{$date}|{$user_id}";
    }
    //CP平台资产发放上限
    public static function sendAssetPerDaysByCP($cp,$date) {
        return __FUNCTION__."|{$cp}|{$date}";
    }

    //监控队列 common: 公共队列
    public static function monitorList($listName) {
        return __FUNCTION__."|{$listName}";
    }

    //监控队列 退出监控
    public static function existKey($listName) {
        return __FUNCTION__."|{$listName}";
    }

    //广告曝光量过滤
    public static function exposureFilter($user_id,$task_id,$cp) {
        return __FUNCTION__."|{$user_id}|{$task_id}|{$cp}";
    }

    //广告点击量过滤
    public static function clicksFilter($user_id,$task_id,$cp) {
        return __FUNCTION__."|{$user_id}|{$task_id}|{$cp}";
    }
    
    //记录1元红包现金活动
    public static function genOneDollarCash($user_id,$outTradeNo,$crowd_no) {
        return __FUNCTION__."|{$user_id}|{$outTradeNo}|$crowd_no";
    }

    //小飞鸡用户信息
    public static function fbUserInfoKeys($user_id) {
        return __FUNCTION__."|{$user_id}";
    }

    //生成的金币ID
    public static function GoldsSerializeNum($user_id,$ser) {
        return __FUNCTION__."|{$user_id}|{$ser}";
    }

    //玩家当天捡到的金币数
    public static function SomeDayPickUpGolds($user_id,$date) {
        return __FUNCTION__."|{$user_id}|{$date}";
    }
 	//生成的圈圈id
    public static function CircleSerializeNum($user_id,$ser) {
        return __FUNCTION__."|{$user_id}|{$ser}";
    }


    //用户注册时间
    public static function UserRegTimeKey($user_id) {
        return __FUNCTION__."|{$user_id}";
    }

    //数据上报的key
    public static function commonReport($type,$ch){
        return __FUNCTION__.'|'.$type.'|'.$ch.'|'.date('Ymd');
    }

    //每日“奖励任务”次数
    public static function optSomeDayTaskAwardTime($user_id,$date) {
        return __FUNCTION__."|{$user_id}|{$date}";
    }

    //用户积分查询
    public static function GetScores($cp,$user_id) {
        return __FUNCTION__."|{$cp}|{$user_id}";
    }

    //小飞鸡排行榜
    public static function circleRank($date) {
        return __FUNCTION__."|{$date}";
    }

    //小飞鸡单个用户 当前闯关数
    public static function allCircle($user_id,$date) {
        return __FUNCTION__."|{$user_id}|{$date}";
    }

    //小飞鸡用户是否有违规记录
    public static  function hasInvalidOpt($user_id) {
        return __FUNCTION__."|{$user_id}";
    }

    //小飞鸡防并发
    public static function fBAntiConcurrency($user_id) {
        return __FUNCTION__."|{$user_id}";
    }

    //小飞鸡链接socket 防并发
    public static function fBAntiConcurrencyByConn($user_id) {
        return __FUNCTION__."|{$user_id}";
    }

    //小飞鸡每周排行榜
    public static function getFbRankForAWeek($start,$end) {
        return __FUNCTION__."|{$start}|{$end}";
    }

    //小飞鸡单个用户 闯关数最大值
    public static function maxCircle($user_id,$date) {
        return __FUNCTION__."|{$user_id}|{$date}";
    }

    //获取微信小飞鸡 单个用户微信登陆 Access Token
    public static function weiXinFbAccessToken($code) {
        return __FUNCTION__."|{$code}";
    }

    //防并发
    public static function WxReqAntiConcurrency($openid) {
        return __FUNCTION__."|{$openid}";
    }

    //根据Uid 获取用户信息
    public static function weiXinGpgetOneByUid($user_id){
        return __FUNCTION__."|{$user_id}";
    }

    //获取微信萌宠猜猜猜 sessionid
    public static function weiXinGpgetSessionid($openid){
        return __FUNCTION__."|{$openid}";
    }

    //根据openid 获取 user_id
    public static function weiXinGpgetUserIdByOpenId($openid){
        return __FUNCTION__."|{$openid}";
    }
    
    //获取微信萌宠猜猜猜 单个用户微信登陆 Access Token
    public static function weiXinGpAccessToken($code) {
        return md5($code . time() . '5402b371ca0bdcf59521804c150b28f6');
    }

    //获取微信萌宠猜猜猜 每日奖励 key openid
    public static function weiXinGpDayreward($date) {
        return __FUNCTION__."|{$date}";
    }

    //注册防并发
    public static function weiXinGpgetRegisteringKey($openudid) {
        return __FUNCTION__."|{$openudid}";
    }

    //保存用户openid对应的session_key的值
    public static function weixinOsKey($openid) {
        return __FUNCTION__."|{$openid}";
    }

    //小飞鸡每周金币总数
    public static function wxFbTotalGoldsByWeek($openid){
        return __FUNCTION__."|{$openid}";
    }
}