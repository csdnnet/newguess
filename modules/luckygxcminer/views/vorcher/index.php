<?php /**
 * Created by PhpStorm.
 * User: June
 * Date: 2016/7/29
 * Time: 14:52
 */ ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <meta name="description" content="" />
        <meta name="keywords" content="" />
        <meta http-equiv="x-ua-compatible" content="IE=edge" >
        <meta name="robots" content="noarchive">
        <title>宝石猜猜</title>
    </head>
    <body>

        <div class="quiz">
            <a href="javascript:void(0)" id="btn_rule" class="fixintro">玩法介绍</a>
            <div class="quiz-rank">
                <div class="quiz-rank-tit">
                    <div class="quiz-rank-titbox">
                        <p class="quiz-rank-time" id="p_status">00:00:00</p>
                        <h2>我的收益指数：<em id="em_income"></em></h2>
                        <p id="p_status_tip">排名实时变动，最终结果以系统结束时间为准</p>
                    </div>
                </div>
                <div class="quiz-rank-main">
                    <ol class="quiz-rank-toplist" id="rank_list">
                        <li class="quiz-rank-top1">
                            <h3></h3>
                            <div class="quiz-rank-detail">
                                <dl>
                                    <dt>矿主ID</dt>
                                    <dd><em>-</em></dd>
                                </dl>
                                <dl>
                                    <dt>收益指数</dt>
                                    <dd>-</dd>
                                </dl>
                            </div>
                        </li>
                        <li class="quiz-rank-top2">
                            <h3></h3>
                            <div class="quiz-rank-detail">
                                <dl>
                                    <dt>矿主ID</dt>
                                    <dd><em>-</em></dd>
                                </dl>
                                <dl>
                                    <dt>收益指数</dt>
                                    <dd>-</dd>
                                </dl>
                            </div>
                        </li>
                        <li class="quiz-rank-top3">
                            <h3></h3>
                            <div class="quiz-rank-detail">
                                <dl>
                                    <dt>矿主ID</dt>
                                    <dd><em>-</em></dd>
                                </dl>
                                <dl>
                                    <dt>收益指数</dt>
                                    <dd>-</dd>
                                </dl>
                            </div>
                        </li>
                    </ol>
                    <div class="quiz-rank-listbox">
                        <h3></h3>
                        <ol class="quiz-rank-list">
                            <li>
                                <i class="i-rank i-rank-4">4</i>
                                <div class="quiz-rank-detail">
                                    <dl>
                                        <dt>矿主ID</dt>
                                        <dd><em>-</em></dd>
                                    </dl>
                                    <dl>
                                        <dt>收益指数</dt>
                                        <dd>-</dd>
                                    </dl>
                                </div>
                            </li>
                            <li>
                                <i class="i-rank i-rank-5">5</i>
                                <div class="quiz-rank-detail">
                                    <dl>
                                        <dt>矿主ID</dt>
                                        <dd><em>-</em></dd>
                                    </dl>
                                    <dl>
                                        <dt>收益指数</dt>
                                        <dd>-</dd>
                                    </dl>
                                </div>
                            </li>
                            <li>
                                <i class="i-rank i-rank-6">6</i>
                                <div class="quiz-rank-detail">
                                    <dl>
                                        <dt>矿主ID</dt>
                                        <dd><em>-</em></dd>
                                    </dl>
                                    <dl>
                                        <dt>收益指数</dt>
                                        <dd>-</dd>
                                    </dl>
                                </div>
                            </li>
                            <li>
                                <i class="i-rank i-rank-7">7</i>
                                <div class="quiz-rank-detail">
                                    <dl>
                                        <dt>矿主ID</dt>
                                        <dd><em>-</em></dd>
                                    </dl>
                                    <dl>
                                        <dt>收益指数</dt>
                                        <dd>-</dd>
                                    </dl>
                                </div>
                            </li>
                            <li>
                                <i class="i-rank i-rank-8">8</i>
                                <div class="quiz-rank-detail">
                                    <dl>
                                        <dt>矿主ID</dt>
                                        <dd><em>-</em></dd>
                                    </dl>
                                    <dl>
                                        <dt>收益指数</dt>
                                        <dd>-</dd>
                                    </dl>
                                </div>
                            </li>
                            <li>
                                <i class="i-rank i-rank-9">9</i>
                                <div class="quiz-rank-detail">
                                    <dl>
                                        <dt>矿主ID</dt>
                                        <dd><em>-</em></dd>
                                    </dl>
                                    <dl>
                                        <dt>收益指数</dt>
                                        <dd>-</dd>
                                    </dl>
                                </div>
                            </li>
                            <li>
                                <i class="i-rank i-rank-10">10</i>
                                <div class="quiz-rank-detail">
                                    <dl>
                                        <dt>矿主ID</dt>
                                        <dd><em>-</em></dd>
                                    </dl>
                                    <dl>
                                        <dt>收益指数</dt>
                                        <dd>-</dd>
                                    </dl>
                                </div>
                            </li>
                            <li class="quiz-rank-lucky">
                                <i class="i-rank i-rank-lucky">幸运</i>
                                <p class="quiz-rank-luckytxt" id="lucky_tip">结束后抽取</p>
                                <div class="quiz-rank-detail" id="lucky_info" style="display: none">
                                    <dl>
                                        <dt>矿主ID</dt>
                                        <dd><em>-</em></dd>
                                    </dl>
                                    <dl>
                                        <dt>收益指数</dt>
                                        <dd>-</dd>
                                    </dl>
                                </div>
                            </li>
                        </ol>
                    </div>
                </div>
                <div class="quiz-rank-back">
                    <a class="btn btn-1" href="/index.php?r=guessjewelsliver/jewel/gemquizxl9">返回宝石猜猜</a>
                </div>
            </div>
        </div>

        <!-- 灰底 -->
        <div class="popbg" style="display: none" id="pop_bg"></div>

        <!-- 玩法介绍 -->
        <div class="pop-title xl-pop xl-pop-handle" style="display: none;" id="pop_rule">
            <h3>玩法介绍</h3>
            <ul class="pop-rule">
                <li>1.活动时间内参与游戏且收益指数排名1-10名和1名幸运用户（活动时间内玩宝石猜猜10局以上的用户中随机抽取）将获得一定的秘银的奖励。</li>
                <li id='awardRule'></li>
                <li>3.系统会根据活动结束后最终排名发放秘银奖励（自动入账）。</li>
                <li>注：收益指数是指活动期间的收益、胜率综合指数。收益指数相同情况下，系统根据用户活跃度自动排名（即不会有并列名次）。</li>
            </ul>
            <div class="popbtn">
                <a class="btn btn-1" href="javascript:void(0);" data-control="pop_rule">朕知道了</a>
            </div>
            <a href="javascript:void(0);" class="pop-close" data-control="pop_rule">关闭</a>
        </div>
        <!-- 单行文字提示 -->
        <div class="pop xl-pop" style="display: none" id="pop_err">
            <div class="pop-single-line">
                <p id="p_err_tip"></p>
            </div>
            <div class="popbtn">
                <a class="btn btn-1" href="javascript:void(0);" data-control="pop_err">确 定</a>
            </div>
            <a href="javascript:void(0);" class="pop-close" data-control="pop_err">关闭</a>
        </div>
        <script src="/js/common/jq1.8.3.js"></script>
    </body>
</html>