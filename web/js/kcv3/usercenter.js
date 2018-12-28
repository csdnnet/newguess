/*配置信息*/
var gamename = 'mineraward';
var popid = $('#quiz-pop');
var config = {
    getWithdraw: "/" + gamename + "/jewel/withdraw",        //提现
    getUserInfo: "/" + gamename + "/jewel/get-userinfo",    //用户信息
    getHostory: "/" + gamename + "/jewel/hostory", //开奖历史
    getUserHostory: "/" + gamename + "/jewel/user-hostory", //用户投注历史
};
var vConsole = new VConsole();

(function () {
    var zoom = $(window).width() / 750,
        winH = $(window).height();
    /*缩放*/
    $('div.quiz,div.g-popwp').css({
        "-webkit-transform-origin": "top left",
        "-webkit-transform": "scale(" + zoom + ")",
        "height": winH / zoom
    });
    // $('#per-center').show();
    $.ajax({
        url: config.getUserInfo,
        type: "get",
        dataType: "json",
        data: {},
        success: function (ret) {
            var data = ret.data;
            switch (ret.r) {
                case 0:
                    var nickname = data.nickname, avator = data.headimg;
                    $('#nickname').text(nickname);
                    avator && $('#avator').attr("src", avator);
                    break;
                default:
                    break;
            }
        },
        error: function (err) {
            console.log(err);
        }
    });
})();

/*错误提示框*/
function popTip(msg) {
    popid.find('p.text_cent').html(msg);
    popid.show();
};

function withdraw() {
    var value = $('#input_withdrawnumber').val()
    if (value > 0) {
        //提现
        $.ajax({
            url: config.getWithdraw,
            type: "get",
            dataType: "json",
            data: {
                crypto: value
            },
            success: function (ret) {
                var data = ret.data;
                switch (ret.r) {
                    case 0:
                        popTip('提现' + value + 'GXC成功');
                        $('#pop_withdraw').hide();
                        break;
                    default:
                        popTip(ret.rd)
                }
            },
            error: function (err) {
                popTip(err);
            }
        });
    }
}

//用户历史
var userHistory = {
    getHostory: function () {
        $.ajax({
            url: config.getHostory,
            type: "get",
            dataType: "json",
            data: {
                crypto: value
            },
            success: function (ret) {
                var data = ret.data;
                switch (ret.r) {
                    case 0:
                        userHistory.renderHistory(data);
                        break;
                    default:
                }
            },
            error: function (err) {
            }
        });
    },
    renderHistory: function () {
        _html = '';
        for (var i = 0, len = data.len; i < len; i++) {
            _html += `<tr>
                <td class="row-cell">`+ data[i].ctime + `</td>
                <td class="row-cell">`+ data[i].box1 + `</td>
                <td class="row-cell">`+ data[i].box2 + `</td>
                <td class="row-cell">`+ data[i].box3 + `</td>
                <td class="row-cell">`+ data[i].box4 + `</td>
                <td class="row-cell">`+ data[i].status + `</td>
                <td class="row-cell">`+ data[i].income + `</td>
            </tr>`
        }
        $('#table_history').html(_html);
    },
}
userHistory.getHostory();

//投注历史
var userHistory = {
    getUserHostory: function () {
        $.ajax({
            url: config.getUserHostory,
            type: "get",
            dataType: "json",
            data: {
                crypto: value
            },
            success: function (ret) {
                var data = ret.data;
                switch (ret.r) {
                    case 0:
                        // userHistory.renderHistory(data);
                        break;
                    default:
                }
            },
            error: function (err) {
            }
        });
    },
    renderUserHistory: function (data) {
        _html = '';
        for (var i = 0, len = data.len; i < len; i++) {
            _html += `<tr>
                <td class="row-cell">`+ data[i].ctime + `</td>
                <td class="row-cell">`+ data[i].box1 + `</td>
                <td class="row-cell">`+ data[i].box2 + `</td>
                <td class="row-cell">`+ data[i].box3 + `</td>
                <td class="row-cell">`+ data[i].box4 + `</td>
                <td class="row-cell">`+ data[i].status + `</td>
                <td class="row-cell">`+ data[i].income + `</td>
            </tr>`
        }
        $('#table_userHistory').html(_html);
    },
}

$('#btn_openwithdrawpop').on('click', function () {
    $('#pop_withdraw').show();
});

$('#btn_withdraw').on('click', function () {
    withdraw();
});

$('#btn_closewithdrawpop').on('click', function () {
    $('#pop_withdraw').hide();
});

/*错误提示框隐藏并且重新刷新数据*/
$('a.err-hide').on('click', function () {
    popid.hide();
});