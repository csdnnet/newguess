<template>
    <div id="app">
        <router-view/>
    </div>
</template>

<script>
    export default {
        name: 'App',
    };
</script>

<style>
    html, body {
        width: 100%;
        height: 100%;
        margin: 0;
        background: #f4f4f4;
        color: #333;
    }

    #app {
        font-family: 'PingFang SC', Helvetica, Arial, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }
</style>
