/*配置信息*/
var gamename = 'mineraward';
var popid = $('#quiz-pop');
var config = {
    getWithdraw: "/" + gamename + "/jewel/withdraw?debug=1",        //提现
    getUserInfo: "/" + gamename + "/jewel/get-userinfo?debug=1",    //用户信息
    getHistory: "/" + gamename + "/jewel/history?debug=1", //开奖历史
    getUserHistory: "/" + gamename + "/jewel/user-history?debug=1", //用户投注历史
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

function formatDateTime(inputTime) {
    var date = new Date(inputTime);
    var y = date.getFullYear();
    var m = date.getMonth() + 1;
    m = m < 10 ? ('0' + m) : m;
    var d = date.getDate();
    d = d < 10 ? ('0' + d) : d;
    var h = date.getHours();
    h = h < 10 ? ('0' + h) : h;
    var minute = date.getMinutes();
    var second = date.getSeconds();
    minute = minute < 10 ? ('0' + minute) : minute;
    second = second < 10 ? ('0' + second) : second;
    return y + '-' + m + '-' + d + ' ' + h + ':' + minute + ':' + second;
}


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
    getUserHistory: function () {
        $.ajax({
            url: config.getUserHistory,
            type: "get",
            dataType: "json",
            data: {},
            success: function (ret) {
                var data = ret.data;
                switch (ret.r) {
                    case 0:
                        userHistory.renderUserHistory(data.history);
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
        for (var i = 0, len = data.length, box1, box2, box3, box4; i < len; i++) {
            box1 = parseFloat(data[i].box1) || 0;
            box2 = parseFloat(data[i].box2) || 0;
            box3 = parseFloat(data[i].box3) || 0;
            box4 = parseFloat(data[i].box4) || 0;
            _html += '<tr>' +
                '<td class="row-cell">' + formatDateTime(data[i].ctime) + '</td>' +
                '<td class="row-cell">' + (box1).toFixed(2) + '</td>' +
                '<td class="row-cell">' + (box2).toFixed(2) + '</td>' +
                '<td class="row-cell">' + (box3).toFixed(2) + '</td>' +
                '<td class="row-cell">' + (box4).toFixed(2) + '</td>' +
                '<td class="row-cell">' + data[i].status >= 2 ? '已开奖' : (data[i].status == 1 ? '开奖中' : '待开奖') + '</td>' +
                '<td class="row-cell">' + parseFloat(data[i].income).toFixed(2) + '</td>' + 
            '</tr>';
        }
        $('#table_userHistory').html(_html);
    },
}
userHistory.getUserHistory();

//投注历史
var history = {
    getHistory: function () {
        $.ajax({
            url: config.getHistory,
            type: "get",
            dataType: "json",
            data: {},
            success: function (ret) {
                var data = ret.data;
                switch (ret.r) {
                    case 0:
                        // history.renderHistory(data);
                        break;
                    default:
                }
            },
            error: function (err) {
            }
        });
    },
    renderHistory: function (data) {
        _html = '';
        for (var i = 0, len = data.length; i < len; i++) {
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