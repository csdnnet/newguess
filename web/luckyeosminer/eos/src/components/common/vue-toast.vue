<template>
    <div id="vue-toast" v-show="show">
        <span>{{message}}</span>
    </div>
</template>
<script>
export default {
    data(){
        return{
            show:false,
            message:''
        }
    },
    methods:{
        showMessage (txt = '',dur=3000) {
        txt ? (this.message = txt) : null
        this.show = true
        setTimeout(()=>{
            this.show=false;
            this.message='';
        },dur)
        },
    }

}
</script>
<style lang="scss">
#vue-toast{
    span{display:inline-block;position: absolute;padding:4px;top: 50%;left: 50%;transform: translate(-50%,-50%);background-color: rgba(0,0,0,.6);border-radius: 3px;line-height:24px;}
}
</style>

