import Eos from 'eosjs';
import ScatterJS from 'scatterjs-core';
import ScatterEOS from 'scatterjs-plugin-eosjs'
ScatterJS.plugins( new ScatterEOS() );//注册
var network = ScatterJS.Network.fromJson({//eos测试网络
    blockchain:'eos',
    chainId:'5fff1dae8dc8e2fc4d5b23b2c7665c97f9e9d8edf2b6485a86ba311c25639191',
    host:'api-kylin.eoslaomao.com',
    port:443,
    protocol:'https'
});

export {
    Eos as BlockJS,network,ScatterJS
}

