/*配置信息*/
var gamename = 'mineraward';
var popid = $('#quiz-pop');
var config = {
    getWithdraw: "/" + gamename + "/jewel/withdraw?debug=1", //提现
    getUserInfo: "/" + gamename + "/jewel/get-userinfo?debug=1", //用户信息
    getHistory: "/" + gamename + "/jewel/history?debug=1", //开奖历史
    getUserHistory: "/" + gamename + "/jewel/user-history?debug=1", //用户投注历史
    getUserShared: "/" + gamename + "/jewel/shared-history?debug=1", //用户邀请历史
    getUserDelShared: "/" + gamename + "/jewel/shared-detail-history?debug=1", //用户邀请历史详情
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
}
;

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
                    '<td class="row-cell">' + formatDateTime(parseInt(data[i].ctime) * 1000) + '</td>' +
                    '<td class="row-cell">' + (box1).toFixed(2) + '</td>' +
                    '<td class="row-cell">' + (box2).toFixed(2) + '</td>' +
                    '<td class="row-cell">' + (box3).toFixed(2) + '</td>' +
                    '<td class="row-cell">' + (box4).toFixed(2) + '</td>' +
                    '<td class="row-cell">' + (data[i].status >= 2 ? '已开奖' : (data[i].status == 1 ? '开奖中' : '待开奖')) + '</td>' +
                    '<td class="row-cell">' + parseFloat(data[i].income).toFixed(2) + '</td>' +
                    '</tr>';
        }
        $('#table_userHistory').html(_html);
    },
}


//投注历史
var gameHistory = {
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
                        gameHistory.renderHistory(data.history);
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
            var locked_bock = $.parseJSON(data[i].locked_block), settlement_block = $.parseJSON(data[i].settlement_block);
            var locked_blockTime = new Date(locked_bock.blockTime).getTime();
            var settlement_blockTime = new Date(settlement_block.blockTime).getTime();
            var reid = parseInt(data[i].resultboxid);
            _html += `<tr>
                <td class="row-cell-x">` + data[i].roundid + `</td>
                <td class="row-cell-x">` + data[i].turnid + `</td>
                <td class="row-cell-x">` + data[i].status + `</td>
                <td class="row-cell-x">` + (reid === 1 ? "铁矿" : (reid === 2 ? "银矿" : (reid === 3 ? "金矿" : (reid === 4 ? "钻石" : "")))) + `</td>
                <td class="row-cell-x">` + formatDateTime(parseInt(data[i].start) * 1000) + `</td>
                <td class="row-cell-x">` + "Block Id:" + locked_bock.blockId + "   Block Hash:" + locked_bock.blockHash + "    Block Time:" + formatDateTime(parseInt(locked_blockTime)) + `</td>
                <td class="row-cell-x">` + formatDateTime(parseInt(data[i].settletime) * 1000) + `</td>
                <td class="row-cell-x">` + "Block Id:" + settlement_block.blockId + "   Block Hash:" + settlement_block.blockHash + "    Block Time:" + formatDateTime(parseInt(settlement_blockTime)) + `</td>
                <td class="row-cell-x">` + data[i].resultmul + `</td>
                <td class="row-cell-x">` + formatDateTime(parseInt(data[i].overtime) * 1000) + `</td>
            </tr>`
        }
        $('#table_history').html(_html);

// locked_block: "{"blockId":15881042,"blockHash":"00f253523cd04f023c9c874e415cfffe70ee4eb0","blockTime":"2018-12-28T17:28:54"}"
// overtime: "1546018144"
// resultboxid: "2"
// resultmul: "3.0000"
// roundid: "15"
// settlement_block: "{"blockId":15881043,"blockHash":"00f2535351a5361f3aba38193e07b8e26deb2be8","blockTime":"2018-12-28T17:28:57"}"
// settletime: "1546018134"
// start: "1546018074"
// status: "2"
// turnid: "12"

    },
}

var userShared = {
    getUserShared: function () {
        $.ajax({
            url: config.getUserShared,
            type: "get",
            dataType: "json",
            data: {},
            success: function (ret) {
                var data = ret.data;
                switch (ret.r) {
                    case 0:
                        userShared.renderUserShared(data.history);
                        break;
                    default:
                }
            },
            error: function (err) {
            }
        });
    },
    renderUserShared: function (data) {
        _html = '';
        for (var i = 0, len = data.length; i < len; i++) {
            _html += '<tr>' +
                    '<td class="row-cell">' + data[i].userid + '</td>' +
                    '<td class="row-cell">' + data[i].nickname + '</td>' +
                    '<td class="row-cell">' + parseFloat(data[i].sharedaward).toFixed(2) + '</td>' +
                    '</tr>';
        }
        $('#table_shared').html(_html);
    },
}


var userDetailShared = {
    getUserDetailShared: function (user_id) {
        $.ajax({
            url: config.getUserDelShared,
            type: "get",
            dataType: "json",
            data: {userid:user_id},
            success: function (ret) {
                var data = ret.data;
                switch (ret.r) {
                    case 0:
                        userShared.renderUserDetailShared(data.history);
                        break;
                    default:
                }
            },
            error: function (err) {
            }
        });
    },
    renderUserDetailShared: function (data) {
        _html = '';
        for (var i = 0, len = data.length; i < len; i++) {
            _html += '<tr>' +
                    '<td class="row-cell">' + data[i].roundid + '</td>' +
                    '<td class="row-cell">' + data[i].turnid + '</td>' +
                    '<td class="row-cell">' + parseFloat(data[i].cost).toFixed(2) + '</td>' +
                    '<td class="row-cell">' + (box4).toFixed(2) + '</td>' +
                    '<td class="row-cell">' + data[i].userid + '</td>' +
                    '<td class="row-cell">' + formatDateTime(parseInt(data[i].ctime) * 1000) + '</td>' +
                    '</tr>';
        }
        $('#table_shared').html(_html);
    },
}
$('#btn_openwithdrawpop').on('click', function () {
    $('#pop_withdraw').show();
});

$('#btn_openmyhistory').on('click', function () {
    $('#pop_history').show();
    gameHistory.getHistory();
});

$('#btn_openmy').on('click', function () {
    $('#pop_userHistory').show();
    userHistory.getUserHistory();
});

$('#btn_openshare').on('click', function () {
    $('#pop_shared').show();
    userShared.getUserShared()
});

$('#btn_withdraw').on('click', function () {
    withdraw();
});

$('#btn_closewithdrawpop').on('click', function () {
    $('#pop_withdraw').hide();
});

$('#btn_closeuserhispop').on('click', function () {
    $('#pop_userHistory').hide();
});

$('#btn_closehispop').on('click', function () {
    $('#pop_history').hide();
});

$('#btn_closesharedpop').on('click', function () {
    $('#pop_shared').hide();
})

/*错误提示框隐藏并且重新刷新数据*/
$('a.err-hide').on('click', function () {
    popid.hide();
});