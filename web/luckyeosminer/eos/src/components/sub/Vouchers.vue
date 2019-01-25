<template>
    <div id="voucherspage">
        <div class="hd">
            本局结果
            <img class="closeicon" @click="closePop" src="../../../static/img/close.png" alt="" srcset="">
        </div>
        <ul class="">
            <li class="sawtooth-bor">
                <div class="cont">
                    <div class="receive">
                        <span>2</span>GXC
                    </div>
                    <div class="discount">
                    <div class="c_right">
                        <h3>无门槛代金券</h3>
                        <div>有效期：2019.1.3-2018.1.12</div>
                        <div>立即使用</div>
                    </div>
                    </div>
                </div>
            </li>
            <li class="sawtooth-bor blue">
                <div class="cont">
                    <div class="receive">
                        <span>2</span>GXC
                    </div>
                    <div class="discount">
                    <div class="c_right">
                        <h3>无门槛代金券</h3>
                        <div>有效期：2019.1.3-2018.1.12</div>
                        <div>立即使用</div>
                    </div>
                    </div>
                </div>
            </li>
            <li class="sawtooth-bor yellow">
                <div class="cont">
                    <div class="receive">
                        <span>2</span>GXC
                    </div>
                    <div class="discount">
                    <div class="c_right">
                        <h3>无门槛代金券</h3>
                        <div>有效期：2019.1.3-2018.1.12</div>
                        <div>立即使用</div>
                    </div>
                    </div>
                </div>
            </li>
            <li class="sawtooth-bor zise">
                <div class="cont">
                    <div class="receive">
                        <span>2</span>GXC
                    </div>
                    <div class="discount">
                    <div class="c_right">
                        <h3>无门槛代金券</h3>
                        <div>有效期：2019.1.3-2018.1.12</div>
                        <div>立即使用</div>
                    </div>
                    </div>
                </div>
            </li>
        </ul>
        <p id="history_voucher">查看历史代金券</p>
        <ul class="voucherRule">
            <li>使用规则</li>
            <li>1、每天只限用一张；</li>
            <li>2、代金券优先默认使用，投注时提示使用代金券；</li>
            <li>3、代金券不进入奖池，相当于平台提供资金给玩家；</li>
        </ul>
    </div>
</template>
<script>
export default {
    methods:{
        closePop(){
            this.$emit('toggleVoucher');
        }
    }
}
</script>

<style lang="scss" scoped>
#voucherspage{position: fixed;background-color:#32323d;padding:0 .44rem .44rem;color:#fff;top: 0;left: 0;right: 0;bottom: 0;z-index: 110;overflow-y: scroll;
        .hd{font-size:17px;position:relative;line-height:1.15rem;text-align:center;
            .closeicon{position:absolute;width:.32rem;height:.32rem;right:.43rem;top:.43rem;}
        }
    .sawtooth-bor{width:330px;;margin:.35rem auto 0;padding-right:5px;color: #fff;box-sizing: border-box;background: radial-gradient(transparent 0, transparent 4px,rgba(204,204,204,1) 4px);background-size: 15px 14px;background-position: 8px 0px;background-color: #32323d;
        .cont{display: flex;width:100%;background:linear-gradient(-90deg,rgba(204,204,204,1),rgba(187,187,187,1));align-items: center;
            .receive{text-align: center;width: 102px;box-sizing: border-box;margin-left: 5px;font-size:17px;
                span{font-size:70px;text-shadow:0px 8px 20px rgba(13,0,179,0.3);}
            }
            .discount{flex:2;padding-right: 10px;box-sizing: border-box;
                .c_right{display:flex;flex-direction: column;padding:10% 10px;border-left:.5px dashed #fff;text-align:center;
                h3{font-size:17px;}
                div:nth-child(2){margin:10px 0;}
                div:nth-child(3){width:70px;margin:0 auto;background-color: #999;border-radius:10px;padding:3px 0;}
                div,h3{flex:1;}
                }
            }
        }
    }
    .blue{background: radial-gradient(transparent 0, transparent 4px,rgba(56,236,255,1) 4px);background-size: 15px 14px;background-position: 8px 0px;background-color: #32323d;
        .cont{background:linear-gradient(-90deg,rgba(56,236,255,1),rgba(63,67,236,1));
            .c_right div:nth-child(3){background-color: #fff!important;;color:rgb(63,67,236) !important;}
        }
    }
    .yellow{background: radial-gradient(transparent 0, transparent 4px,rgba(255,175,60,1) 4px);background-size: 15px 14px;background-position: 8px 0px;background-color: #32323d;
        .cont{background:linear-gradient(-90deg,rgba(255,175,60,1),rgba(255,119,66,1));
            .c_right div:nth-child(3){background-color: #fff!important;;color:rgb(255,119,66) !important;}
        }
    }
    .zise{background: radial-gradient(transparent 0, transparent 4px,rgba(211,75,235,1) 4px);background-size: 15px 14px;background-position: 8px 0px;background-color: #32323d;
        .cont{background:linear-gradient(-90deg,rgba(211,75,235,1),rgba(126,53,233,1));
            .c_right div:nth-child(3){background-color: #fff!important;;color:rgb(126,53,233) !important;}
        }
    }
    #history_voucher{margin:.5rem auto .8rem;font-weight:400;text-decoration:underline;color:rgba(153,153,153,1);text-align: center;}
    .voucherRule {
        li:first-child{color:#fff;font-size:13px;font-weight:400;}
        li{color:#666;line-height: 16px;}
    }
}
</style>

