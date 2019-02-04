// The Vue build version to load with the `import` command
// (runtime-only or standalone) has been set in webpack.base.conf with an alias.
// import Vue from 'vue'
// import App from './App'
// import router from './router'
// import VueResource from 'vue-resource';
// import {ScatterJS,BlockJS,network} from './services/BlockService'

let BlockClient;
//EOS账户登录
document.addEventListener("scatterLoaded",function (){
    console.log('插件已加载');
    ScatterJS.connect('lucky_test', {network}).then(connected => {
        if(!connected) return console.error('no scatter');
        console.log('开始登录');
        Vue.prototype.$BlockClient= ScatterJS.eos(network, BlockJS);
        ScatterJS.login().then(id => {
            console.log('登录成功');
                if(!id) return console.error('no identity');
        })
    })
});
Vue.prototype.$ScatterJS=ScatterJS;

// Vue.use(VueResource);
// import 'lib-flexible'
Vue.http.options.emulateJSON = true;
Vue.http.interceptors.push(
  function (request, next) {
      next(function (response) {
          if (!response.headers['content-type'] || (response.headers['content-type'].indexOf('application/json') > -1 && typeof response.data == 'string')) {
              response.data = JSON.parse(response.bodyText);
          }
      });
  }
);

Vue.config.productionTip = false

/* eslint-disable no-new */
// new Vue({
//   el: '#app',
//   // router,
//   // components: { App },
//   // template: '<App/>'
// })
