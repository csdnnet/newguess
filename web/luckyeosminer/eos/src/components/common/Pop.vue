<template>
    <div class="commonpop">
        <div class="message" :class="poptype==2&&'special'">
            <div class="commonbox" :class="popdata.iswin==1&&'iswin'" id="roundResult" v-if="poptype==0">
                <div class="hd">
                    本局结果
                    <img class="closeicon" @click="closePop" src="../../../static/img/close.png" alt="" srcset="">
                </div>
                <div class="cont">
                    <div :class="popdata.iswin?'iswinpic pic':'pic'">
                        <img src="../../../static/img/option0.png" alt="" srcset="">
                    </div>
                    <p v-if="popdata.iswin==0">真可惜，您没有参与本局游戏</p>
                    <p v-if="popdata.iswin==1">我的收益：<span>1</span> GXC</p>
                    <p v-if="popdata.iswin==2">很遗憾，您没有获得收益</p>
                    <P>{{popdata.iswin==1?'（GXC链上处理将在3s左右自动入账）':''}}</P>
                    <P class="nextround">下一局马上开始</P>
                </div>
            </div>
            <div  class="commonbox" id="share" v-if="poptype==1">
                <div class="hd">
                    您的邀请码
                    <img class="closeicon" @click="closePop" src="../../../static/img/close.png" alt="" srcset="">
                </div>
                <div class="cont">
                   <h3>¥2XNirOdzd6j¥</h3>
                    <p class="commonbutton">点击复制</p>
                    <p >已复制</p>
                    <P class="nextround">点击复制发送给对方，对方复制了邀请码后打开布洛克城既可完成邀请（被邀请人每次返奖，平台给予返奖额度的0.2%奖励邀请人）。</P>
                </div>
            </div>
            <div  class="commonbox" id="gameinfo" v-if="poptype==2">
                <div class="hd">
                    投入说明
                    <img class="closeicon" @click="closePop" src="../../../static/img/close.png" alt="" srcset="">
                </div>
                <div class="cont">
                   <ul>
                        <li>1.矿工将开采出4种矿石：铁矿、银矿、金矿、钻石。 </li>
                        <li>2.点击矿石种类即选择矿工可能即将开采出的矿石种类。 </li>
                        <li>3.每次投入需要花费GXC，猜中矿工开采出来的矿石即可获得相应奖励。 </li>
                        <li>4.每局矿工开采出矿工，矿场都会自动发放奖励，100局为一轮。 </li>
                        <li>5.矿石选定规则如下：<br>每局玩家投入时间为60s。到截止时间时，锁定所有玩家投入，等待下一个GXChain区块的产生（GXChain每3s产生一个区块，故需要等待0-3秒），系统自动获得新的区块hash，并对hash值进行CRC16计算得到CRC值t，t值将在0-65536均匀分布，t&lt;32441 即为铁矿，3244&lt;=t&lt;54002即为银矿，54002&lt;=t&lt;64456即为金矿，t&gt;=64456即为钻石；该CRC16算法公开给玩家；矿石的开采不可预料，请玩家谨慎参与，每次矿石对应的区块信息会公开发布以便玩家核对。</li>
                        <li>注意：奖池余额不够瓜分时，奖池会保留20%作为储备投入下一局奖池，玩家瓜分剩下80%，保证游戏持续运行；每次返奖时，平台收取3%手续费，其他情况平台不收取任何费用，奖池过大时，平台将开展各种活动将奖池返奖给玩家，平台不动用奖池，玩家随时可以监控奖池变动。</li>
                   </ul>
                </div>
            </div>
            <div  class="commonbox" id="vouchers" v-if="poptype==3">
                <div class="topImg">
                    <img  src="../../../static/img/poppage/vouchers.png" alt="" srcset="">
                </div>
                <div class="hd">
                    &nbsp;
                    <img class="closeicon" @click="closePop" src="../../../static/img/close.png" alt="" srcset="">
                </div>
                <div class="cont">
                   <p>代金券限量抢</p>
                    <p><span>2</span>GXC</p>
                    <P>有效期：2019.1.2-2019.1.6</P>
                    <P>每人限抢一张</P>
                </div>
                <div class="bottomarea">
                    <img src="../../../static/img/poppage/bind.png" alt="" srcset="">
                </div>
            </div>
            <div  class="commonbox" id="autoBetSetting" v-if="poptype==4">
                <div class="hd">
                    自动投入确认
                    <img class="closeicon" @click="closePop(4),showAutoInfo=false" src="../../../static/img/close.png" alt="" srcset="">
                </div>
                <div class="cont">
                    <div class="settings">
                       <p>自动投入信息：(单位EOS)</p>
                       <div class="vals">
                           <div>
                               <span>铁矿</span> 
                                <input type="text" v-model="vArr['1']" @blur="blurOfv"> 
                            </div>
                           <div>
                               <span>银矿</span> 
                                <input type="text" v-model="vArr['2']" @blur="blurOfv"> 
                            </div>
                           <div>
                               <span>金矿</span> 
                                <input type="text" v-model="vArr['3']" @blur="blurOfv"> 
                            </div>
                           <div>
                               <span>钻石</span> 
                                <input type="text" v-model="vArr['4']" @blur="blurOfv"> 
                            </div>
                       </div>
                       <div>
                           倍率<input type="number"  v-model="autotimes" @blur="bluroftimes"> 
                        倍
                       </div>
                    </div>
                    <ul>
                        <li>1.自动投入信息获取的是您当前设置的投入信息，如果您想重新设置投入点，请点击上方关闭按钮先关闭自动投入功能。 </li>
                        <li>2.如果您的账户余额充足，则点击下方的确认按钮后，自动投入至少会执行一次，请确认后再点击。 </li>
                        <li>3.开启自动投入后，优惠券将无法使用。 </li>
                        <li>4.开启自动投入后，如余额不足，会自动关闭自动投入。 </li>
                        <li>5.自动投入时可选择倍投，倍率默认是1，即不倍投;您可以在下方输入自定义倍率,倍投倍率暂时只支持1-2,仅支持2位小数，格式如：1.12;</li>
                        <li>6.如有对上述说明有任何疑问和质疑，可以联系客服为您详细解答。</li>
                   </ul>
                   <div class="confirmAuto" @click="confirmSetting">确认</div>
   
                </div>
            </div>
        </div>
        <div class="mask"></div>
    </div>
</template>
<script>
//父组件响应关闭closeFun
export default {
    data(){
        return {
            vArr:{1:.50,2:0,3:0,4:0},
            autotimes:1
        }
    },
    props:['poptype','popdata'],
    watch: {
    },
    mounted(){
        switch(this.poptype){
            case 0:
               
            break;
        }
    },
    methods:{
        closePop(v){
            if(v){
                this.$emit('closeFun',v)
            }else{
                this.$emit('closeFun')
            }
            
        },
        bluroftimes(){
            //autotimes
            if(this.autotimes<1){
                this.autotimes=1.00;
            }else if(this.autotimes>2){
                    this.autotimes=2.00;
            }else{
                this.autotimes =Math.floor(parseFloat(this.autotimes) * 100) / 100;
            }
            
        },
        blurOfv(){
            let newName=this.vArr;
            for(let k in newName){
                if(newName[k]<0.5){
                    newName[k]=0.50;
                }else if(newName[k]>100){
                    newName[k]=100.00
                }else{
                    newName[k]=Math.floor(parseFloat(newName[k]) * 100) / 100;
                }
            }
        },
        confirmSetting(){
            this.$emit('emitSettingFun',{vArr:this.vArr,autotimes:this.autotimes})
        }
    }
}
</script>
<style lang="scss">
.commonpop{position: fixed;left: 0;top: 0;width: 100%;height: 100%;transition: opacity .3s ease;z-index: 9999;
    .message{position: absolute;top: 50%;left: 50%;transform: translate(-50%,-50%);width: 77.3%;border-radius: 10px;background: #fff;z-index: 9999;//overflow-x: hidden;
    .commonbox{text-align:center;font-weight:600;color:#333;
        .hd{font-size:17px;position:relative;line-height:1.15rem;
            .closeicon{position:absolute;width:.32rem;height:.32rem;right:.43rem;top:.43rem;}
        }
        .cont{
            .pic{position: relative;background:url('../../../static/img/public/bg_box.png') center center no-repeat;background-size:contain;height: 3.2rem;
                img{height:50%;position: absolute;top: 0;bottom: 0;right: 0;left: 0;margin: auto;}
            }
            .iswinpic{background-image:url('../../../static/img/public/bg_pitybox.png');}
             p:nth-child(2){font-size:15px;margin:.16rem;
                span{color:$buttonbgc;}
             }
            p:nth-child(3){font-size:11px;color:#666;}
             p:nth-child(4){font-size:13px;color:#666;margin:0.26rem 0 .2rem;}
        }
    }
    #roundResult{border-radius: 10px;background:linear-gradient(225deg,rgba(181,33,233,1),rgba(85,39,200,1));color:#fff;
     .cont{
          p:nth-child(2),p:nth-child(3),p:nth-child(4){color:#fff;padding-bottom: .26rem;}
     }
    }
    .iswin{background:linear-gradient(225deg,rgba(153,153,153,1),rgba(102,102,102,1));}
    #share{
        .cont{margin:.41rem;color:#666;font-size:11px;
            h3{color:$buttonbgc;font-size:25px;}
            .commonbutton{width:3rem;margin:.64rem auto 0;line-height:.93rem;color:#fff;background-color: $buttonbgc;border-radius: 3px;font-size:15px;}
            p:nth-child(3){font-size:13px;}
           p:nth-child(4){font-size:11px;}
        }
    }
    #gameinfo{
        .hd{color:$buttonbgc;}
        .cont{margin:.41rem;text-align: left;font-size:10px;color:#666;
            li{margin:5px 0;font-weight: initial;}
        }
    }
    #vouchers{background:linear-gradient(30deg,rgba(63,135,255,1),rgba(77,45,239,1));border-radius:10px 10px 0px 0px;
        .topImg{position: absolute;top: -50px;width: 60%;left: 0;right: 0;margin: auto;
            img{width:100%;}
        }
        .cont{margin:.41rem;text-align: center;font-size:10px;color:#fff;
        p{font-weight: 100;}
           p:nth-child(1){font-size:15px;color:#fff;}
           p:nth-child(2){font-size:17px;color:#fff;
            span{font-size:80px;text-shadow:0px 8px 20px rgba(13,0,179,0.3);font-weight:400;}
           }
           p:nth-child(3){font-size:11px;color:#fff;}
           p:nth-child(4){font-size:12px;color:#EA9026;}
        }
        .bottomarea{background-color:#fff;border-radius: 0 0 0 0;
            img{width:4.3rem;margin-top:.3rem;}
        }
    }
    #autoBetSetting{
         .cont{margin:0 .41rem .41rem;text-align: left;font-size:10px;font-weight: 500;
            .settings{margin:10px 0;background-color: #00183c;color:#fff;border-radius:3px;padding:4px;
                .vals{width: 100%;
                    >div{display:inline-block;width:20%;text-align:center;margin:2% .5%;
                        input{width:100%;border:.5px solid #509fff;border-radius: 3px;text-align: center;}
                    }    
                }
                >div>input{border:.5px solid #509fff;width: 100px;margin-left: 20px;text-align: center;border-radius: 3px;}
            }
            .confirmAuto{text-align: center;border-radius: 3px;background-color: rgb(80, 159, 255);padding: 13px 36px;color: rgb(255, 255, 255);}


         }
    }
    
    
    }
    .special{width:86%;}
    .mask{position: absolute;top: 0;left: 0;right: 0;bottom: 0;background: rgba(0,0,0,.5);}
}
</style>


