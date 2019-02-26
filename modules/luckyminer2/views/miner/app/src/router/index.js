import Vue from 'vue';
import Router from 'vue-router';
import GuessGame from '@/components/GuessGame';

Vue.use(Router);

export default new Router({
    routes: [
        {
            path: '/',
            name: 'GuessGame',
            component: GuessGame
        }
    ]
});
