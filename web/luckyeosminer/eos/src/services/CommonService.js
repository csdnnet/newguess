
import Vue from 'vue';

    /*配置信息*/
    var ua = navigator.userAgent.toLowerCase(),
            gamename = 'luckyeosminer',faceIp='http://rouge.lendx.vip/';
    var interfaceDebug = '?debug=1';
    var oInterface = {
        reset: faceIp + gamename + "/eos/reset" + interfaceDebug, //重置下注接口
        gemTap: faceIp + gamename + "/eos/click" + interfaceDebug, //下注接口
        gemTaps: faceIp + gamename + "/eos/clicks" + interfaceDebug, //自动下注接口
        getData: faceIp + gamename + "/eos/info" + interfaceDebug, //获得各种信息接口
        getPep: faceIp + gamename + "/eos/crypto" + interfaceDebug, //单独获取用户资产
        getPay: faceIp+ gamename + "/eos/pay" + interfaceDebug, //充值
        getWithdraw: faceIp+ gamename + "/eos/withdraw" + interfaceDebug, //提现
        getUserinfo: faceIp+ gamename + "/eos/get-userinfo" + interfaceDebug, //获取用户信息
        getVoucher: faceIp + gamename + "/voucher/get" + interfaceDebug, //领取代金券
        getVoucherInfo:faceIp+ gamename + "/voucher/working" + interfaceDebug, //获取代金券活动信息
        getVoucherList:faceIp + gamename + "/voucher/list" + interfaceDebug, //代金券列表
        useVoucher: faceIp+ gamename + "/voucher/click" + interfaceDebug, //使用代金券
        getHistory:faceIp + gamename + "/eos/history" + interfaceDebug, //开奖历史
        getUserHistory:faceIp + gamename + "/eos/user-history" + interfaceDebug, //用户投注历史
    };
const  getData=()=>{
    return new Promise((resolve,reject)=>{
        resolve(Vue.http.post(`${oInterface.getData}`, {}).then((resp) => {
            return resp;
        })
        )
    })

}

/**
 * create an account by faucet api and import
 * @param account
 * @param password
 * @returns {bluebird}
 */
const create_account = (account, password) => {
    return new Promise((resolve, reject) => {
        resolve(fetch_dictionary().then((dictionary) => {
            let brainKey = key.suggest_brain_key(dictionary);
            return Vue.http.post(`${process.env.faucet_addr}/account/register`, {
                account: {name: account,}
            }).then((resp) => {
                let wallets = get_wallets();
                return wallet;
            });
        }));
    });
};

export {
    getData,
}