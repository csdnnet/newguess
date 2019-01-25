<template>
    <div id="header">
        <div class="webHeader flex">
            <div class="leftflex">
                <img class="logo" src="../../static/img/logo_miner.png" alt="" srcset="">
                <a href="/baidu.com">
                    <img src="../../static/img/telegram@2x.png" alt="" srcset="">
                </a>
            </div>
            <div class="rightflex flex">
                <div>首页</div>
                <div @click="openshare">我的邀请</div>
                <div  @click="subMenuCli(0)">分红</div>
            </div>
        </div>
        <div class="nav flex">
            <div>   
                <img src="../../static/img/menu_header.png" @click="submenu=!submenu" alt="菜单" srcset="">
            </div>
            <div>
                奖池金额已达&nbsp;<span>{{pool}}</span>&nbsp;GXC
            </div>
            <div @click="openshare"><img src="../../static/img/share_header.png" alt="分享" srcset=""></div>
        </div>
        <div class="test_triangle_border"  v-if="submenu">
            <div class="popup">
                <span><em></em></span>
                <ul>
                    <li @click="subMenuCli(0)">分红</li>
                </ul>
            </div>
        </div>

    </div>
</template>
<script>
export default {
    data(){
        return {
            submenu:false,//子菜单显示
        }
    },
    props:['pool'],
    methods:{
        subMenuCli(v){
            switch(v){
                case 0:
                    this.$emit('showDividends');
                    this.submenu=false;
                break;
                default:
            }
            
        },
        openshare(){
            this.$emit('showShare')
        }
    }
}
</script>

<style lang="scss" scoped>
.webHeader{display: none;}
.nav{justify-content:space-between;padding:.36rem .37rem;
    div{font-size: 17px;
        span{color:#FF4444;}
        img{height:.45rem;width:auto;vertical-align:sub}
    }
    
 }
.test_triangle_border{width:100px;position:absolute;margin-top:0px;left:.2rem;;z-index:10;
    .popup{  width:50px;background:$opacitybgc; padding:10px 20px;border-radius:3px;position:absolute;
        span{display:block; width:0; height:0; border-width:0 10px 10px; border-style:solid; border-color:transparent transparent #333; position:absolute; top:-10px; left:20%;/* 三角形居中显示 */margin-left:-10px;/* 三角形居中显示 */}
        em{display:block; width:0; height:0; border-width:0 10px 10px; border-style:solid; border-color:transparent transparent $opacitybgc; position:absolute; top:1px; left:-10px;}
        ul{
            li{line-height:20px;font-size:14px;}
        }
    }
}
@media  (min-width: 1000px) {
    .nav,.test_triangle_border{display:none;}
  #header{position: relative;width: 100vw;padding:0 130px;z-index: 22;left: 50%;transform: translateX(-50%);box-sizing: border-box;background-color:#0D1829;
    .webHeader{
        display:flex;height:60px;align-items: center;justify-content: space-between;
        .leftflex{
            >.logo{height:34px;width:auto;}
        }
        .rightflex{font-size: 14px;justify-content: space-between;
        div{margin:auto 26px;}}
    }
  
  }
}
</style>

