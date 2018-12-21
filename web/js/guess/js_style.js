/**
 * Created by htshen on 2017/7/11.
 */
$(window).ready(function (){
    $('.click_box').find('.case_df').click(function(){
        $('.border_choose').removeClass('ht_appear');
        $(this).find('.border_choose').toggleClass('ht_appear');
    });
});


