<template>
    <div id="dividends">
        <div class="pledge">
            <div  class="close" @click="closeFun">
                <img  src="../../../static/img/close.png">
            </div>
            <div class="tabmodule module0">
                <div class="tablis">
                    <div :class="dividendsmodule==0?'screen pool active':'screen pool'" @click="dividendsmodule=0">
                        <img class="icon" src="../../../static/img/screen.png" alt="">
                       <span> 分红池</span>
                    </div>
                    <div :class="dividendsmodule==1?'screen pool active':'screen pool'" @click="dividendsmodule=1">
                        <img class="icon" src="../../../static/img/screen.png" alt="">
                       <span>我的分红记录</span>
                    </div>
                </div>
            </div>
            <div class="contentmodule module1" v-if="dividendsmodule==1">
                <div class="tablebox">
                    <div  class="table configScroll">
                        <div  class="header">
                            <div  class="rows flex">
                                <div >分红时间(UTC)</div>
                                <div >分红金额</div>
                            </div>
                        </div> 
                        <div  class="body">
                            <div  class="top">
                                <div  class="rows flex total">
                                    <div >总计</div> 
                                    <div >2910.8903&nbsp;<span >EOS</span></div>
                                </div>
                            </div> 
                            <div  class="content">
                                <div  class="rows flex">
                                    <div >2019-01-14</div> 
                                    <div >193.3984&nbsp;<span >EOS</span></div>
                                </div>
                                <div  class="rows flex">
                                    <div >2019-01-13</div> 
                                    <div >193.3718&nbsp;<span >EOS</span></div>
                                </div>
                                <div  class="rows flex">
                                    <div >2019-01-12</div> 
                                    <div >194.9862&nbsp;<span >EOS</span></div>
                                </div>
                                 <div  class="rows flex">
                                    <div >2019-01-13</div> 
                                    <div >193.3718&nbsp;<span >EOS</span></div>
                                </div>
                                <div  class="rows flex">
                                    <div >2019-01-12</div> 
                                    <div >194.9862&nbsp;<span >EOS</span></div>
                                </div>
                                 <div  class="rows flex">
                                    <div >2019-01-13</div> 
                                    <div >193.3718&nbsp;<span >EOS</span></div>
                                </div>
                                <div  class="rows flex">
                                    <div >2019-01-12</div> 
                                    <div >194.9862&nbsp;<span >EOS</span></div>
                                </div>
                                 <div  class="rows flex">
                                    <div >2019-01-13</div> 
                                    <div >193.3718&nbsp;<span >EOS</span></div>
                                </div>
                                <div  class="rows flex">
                                    <div >2019-01-12</div> 
                                    <div >194.9862&nbsp;<span >EOS</span></div>
                                </div>
                                 <div  class="rows flex">
                                    <div >2019-01-13</div> 
                                    <div >193.3718&nbsp;<span >EOS</span></div>
                                </div>
                                <div  class="rows flex">
                                    <div >2019-01-12</div> 
                                    <div >194.9862&nbsp;<span >EOS</span></div>
                                </div>
                                 <div  class="rows flex">
                                    <div >2019-01-13</div> 
                                    <div >193.3718&nbsp;<span >EOS</span></div>
                                </div>
                                <div  class="rows flex">
                                    <div >2019-01-12</div> 
                                    <div >194.9862&nbsp;<span >EOS</span></div>
                                </div>
                                 <div  class="rows flex">
                                    <div >2019-01-13</div> 
                                    <div >193.3718&nbsp;<span >EOS</span></div>
                                </div>
                                <div  class="rows flex">
                                    <div >2019-01-12</div> 
                                    <div >194.9862&nbsp;<span >EOS</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contentmodule" v-if="dividendsmodule==0">
                <div  class="red-box">
                    <div  class="red-top">
                        <div  class="close">
                            <img  src="../../../static/img/question.png" class="icon_help">
                        </div>
                        <div  class="info">历史分红池累计</div> 
                        <div  class="total">
                            <img  src="../../../static/img/eosicon.png" class="icon_eos">
                            <span>14222</span>
                            <span class="iconName">EOS</span>
                        </div>
                    </div>
                    <div class="red-con">
                        <div class="flex">
                            <div class="half">
                                <div class="title">我的预期收益</div>
                                <div class="value">
                                    <img src="../../../static/img/eosicon.png" alt="" class="icon_eos">
                                    0
                                </div>
                            </div>
                            <div class="half">
                                <div class="title">每千个LMT收益</div>
                                <div class="value">
                                    <img src="../../../static/img/eosicon.png" alt="" class="icon_eos">
                                    0
                                </div>
                            </div>
                        </div>
                    </div>
                 </div>
                 <div class="nextpool">
                     <div class="title">
                         <img src="../../../static/img/timericon.png" alt="" srcset="">
                        下次分红时间： 00:21:25
                     </div>
                     <div class="content">
                        <div class="bottom_content">
                             <div class="title">当天分红池</div>
                             <div class="iconName">
                                 <img src="../../../static/img/eosicon.png" alt="" srcset="">
                             </div>
                             <div class="value">193.2490 <span>EOS</span></div>
                         </div>
                         <div class="top_content">
                             <div class="half tophalf">
                                <div class="s__half">
                                    <div class="title">我的LMT总量</div>
                                    <div class="value">0 <span>个</span></div>
                                </div>
                                <div class="s__half">
                                    <div class="title">LMT已生产量</div>
                                    <div class="value">1000 <span>个</span></div>
                                </div>
                            </div>
                            <div class="half tophalf">
                                <div class="s__half">
                                    <div class="title">我的预期收益</div>
                                    <div class="value">0 <span>EOS</span></div>
                                </div>
                                <div class="s__half">
                                    <div class="title">每千个LMT收益</div>
                                    <div class="value">0 <span>EOS</span></div>
                                </div>
                            </div>
                         </div>
                         

                     </div>
                 </div>
               
            </div>

        </div>
    </div>
</template>
<script>
export default {
    data(){
        return {
            dividendsmodule:0, //-1隐藏  0 分红 1历史
        }
    },
    methods: {
        closeFun(){
            this.$emit('hideDividends')
        }
    },
}
</script>

<style lang="scss">
.active{display:block;}
.active:after{border-bottom: 2px solid #fff;}
#dividends{
    position: fixed;top: 0;left: 0;right: 0;bottom: 0;background: rgba(0,0,0,.8);z-index: 110;overflow-y: scroll;
    .pledge{
    position: relative;margin:0 auto;width: 100%;max-width: 560px;
    background:#101E33; /* fallback for old browsers */
    background-size: 100% 100%;
    border-radius: 8px;
    .close{
        position: absolute;width: 30px;height: 30px;top:20px;right:20px;
        img{ width: 100%;height: 100%;}
    }
    .tabmodule{
        padding: 35px 20px 0;border-bottom: 1px solid #c1c1c1;
        .tablis{display:flex;padding-right: 30px;
            .screen{
                position: relative;text-align: left;padding-bottom: 17px;overflow: hidden;white-space: nowrap;text-overflow: ellipsis;margin-right: 4%;
                .icon{    width: 18px;height: 18px;vertical-align: sub;}
                span{position: relative;font-size: 18px;color: #fff;cursor: pointer;}

            }
            .screen:after {content: "";position: absolute;left: 0;right: 0;bottom: 0;}
        }
    
    }
    .contentmodule{
            width: 100%;display: inline-block;    margin-bottom: 35px;text-align:center;
            .red-box{margin: 30px auto 0;width: 89%;background: hsla(0,0%,100%,.16);border-radius: 10px; background: -webkit-linear-gradient(35deg,#4D2DEF, #3F87FF); /* Chrome 10-25, Safari 5.1-6 */
    background: linear-gradient(35deg,#4D2DEF, #3F87FF); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
                .red-top{position: relative;padding: 20px 20px 0;
                    .close{position: absolute;right: 20px;width: 20px;height: 20px;
                        img{width:100%;}
                    }
                    .info{font-size: 24px;color: #fff;}
                    .total{padding: 14px 0;
                        .icon_eos{width: 26px;height: 35px;vertical-align: sub;margin-right: 10px;}
                        span{font-family: Helvetica Neue,Helvetica,Arial,sans-serif;font-weight: 400; font-size: 36px;color: #fff;}
                        span.iconName{margin-left: 14px;font-size: 24px;}
                    }
                }
                .red-con{
                    position: relative;padding: 12px;
                    .half{    flex: 1;position: relative;
                        .icon_eos {width:26px;vertical-align: sub;margin-right: 8px;}
                        .title{font-size: 20px;color: #f5f5f5;}
                        .value{padding: 4px 0;font-weight: 400;font-size: 26px;color: #fff;}
                    }
                }
                .red-con:before{content: "";position: absolute;left: 20px;right: 20px;top: 0;border-bottom: 2px solid mediumaquamarine;opacity: .35;}
    

            }
            .nextpool {
                .title{padding: 10px 0; font-size: 18px;color: #fff;
                    img{width: 30px;margin-top: -6px;vertical-align: middle;margin-right: .133rem;}
                }
                .content{display:flex;margin: 0 auto;width: 89%;background:#4E92F7;border-radius: 10px;flex-direction: column;
                    .top_content{
                        display:flex;width:100%;
                        .half.tophalf{
                                text-align: right;margin-right: 20px;padding:0;flex:1;
                            .s__half{position: relative;padding: 10px 0;
                                .title{padding: 0;font-size: 18px; color: #cecece;}
                                .value{font-weight: 400;font-size: 24px;color: #fff;}
                            }
                            .s__half:first-child{
                                .value:after{content: "";position: absolute;left: 0;right: 0;bottom: 0;border-bottom: 1px solid hsla(0,0%,76%,.35);}
                            }
                        }
                        .tophalf:first-child{
                            text-align: left;margin-left:20px;
                        }

                    }
                    .bottom_content{
                        border-bottom:2px solid mediumaquamarine;
                         .title{padding-top:20px;font-size: 24px;color: #fff;}
                        .iconName{margin:0 auto 10px;width: 26px;height: 35px;
                            img{width:100%;height:auto;}
                        }
                        .value{font-size: 24px;color: #fff;}
                    }

                }
            }
    }
    }
    .module1{
    .tablebox{
        margin:20px auto;width: 87%; background: hsla(0,0%,76%,.35);height: 510px;border-radius: 10px;
        .table{    margin: 0 auto;width: 100%;border-radius: 10px;overflow-y: scroll;height: 510px;padding-right: 7%;
            .flex div{ flex:1;color: #fff;}
            .rows{margin: 0 auto;position: relative;height: 48px;line-height: 48px;width: 82%;font-size: 20px;color: #cecece;}
            .rows:after{content: "";position: absolute;left: 0;right: 0;bottom: 0;border-bottom: 1px solid hsla(0,0%,85%,.2);}
            .header{    position: relative;font-size: 20px;font-weight: 700;color: #fff;width: 101%;
                .rows{position: relative;height: 48px;line-height: 48px;width:100%;font-size: 20px;color: #fff;margin: 0 auto;
                    div{flex:1;}
                }
               
            }
            .header:after{content: "";position: absolute;left: 0;right: 0;bottom: 0;border-bottom:4px solid rgba(255,255,255,.4);}
            .body{width:102%;}
        }
   
    
    
    }
}
}

</style>
