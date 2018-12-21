/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */


;
(function() {
    function sendGold() {
        var data = {
            goldnum: $('#input_goldnum').val(),
            auth_code: $('#input_authcode').val(),
            userid: $('#input_userid').val(),
            _csrf: csrfToken,
        };
        $.ajax({
            url: ajaxUrl.sendgold,
            type: "post",
            dataType: "json",
            data: data,
            success: function(res) {
                alert(res.sMsg);
            },
        });
    }
    
    $('#a_commit').on('click',function(){
        if($('#input_goldnum').val()&&$('#input_authcode').val()&&$('#input_userid').val()){
            sendGold();
        }else{
            alert('请输入正确的信息');
        }
    });
})();