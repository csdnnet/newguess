<template>
  <guess ref="guess"></guess>
</template>

<script>
"use strict";
import Guess from "@/components/Guess";

export default {
  name: "GuessGame",
  components: {
    guess: Guess
  },
  mounted() {
    var self = this;
    document.addEventListener("visibilitychange", function() {
      //浏览器切换事件
      if (document.visibilityState != "hidden") {
        //状态判断
        self.$refs.guess.refreshData();
      }
    });
  }
};
</script>
