// The Vue build version to load with the `import` command
// (runtime-only or standalone) has been set in webpack.base.conf with an alias.
import Vue from 'vue';
import App from './App';
import router from './router';
import VueResource from 'vue-resource'
import i18n from './tools/i18n'
import './assets/css/public.css';
import './assets/css/gemquizslv.css';

Vue.config.productionTip = false;
Vue.use(VueResource);
Vue.http.options.timeout = 5000;

/* eslint-disable no-new */
new Vue({
    el: '#app',
    i18n,
    router,
    components: {App},
    template: '<App/>'
});
