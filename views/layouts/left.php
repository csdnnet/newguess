<?php

use \yii\helpers\Url;
use app\models\CUtil;
use app\models\CAccount;
use app\components\CSession;
?>
<aside class="main-sidebar">

    <section class="sidebar">


        <!-- search form -->
        <!--        <form action="#" method="get" class="sidebar-form">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control" placeholder="Search..."/>
                        <span class="input-group-btn">
                            <button type='submit' name='search' id='search-btn' class="btn btn-flat"><i class="fa fa-search"></i>
                            </button>
                        </span>
                    </div>
                </form>-->
        <!-- /.search form -->

        <?php
        $user_id = CUtil::getRequestParam('cookie', 'userid', '');
        $session_id = CUtil::getRequestParam('cookie', 'sessionid', '');

        // 校验参数
        if (!preg_match('/^\d{1,16}$/', $user_id) || !preg_match('/^[0-9a-zA-Z]{32}$/', $session_id)) {
            $islogin = false;
        } else {
            $session = new CSession();
            if (!$session->checkSessionid($user_id, $session_id)) {
                $islogin = false;
            } else {
                $islogin = true;
            }
        }
        $web_domain = urlencode(Yii::$app->params['web_domain']);
        $appid = CAccount::ALIPAY_APP_ID;
        if (!$islogin) {
            $centerItem = [ 'label' => '大厅平台', 'icon' => 'fa fa-share', 'url' => '#', 'options' => ['class' => 'active'],
                'items' => [
                    ['label' => '整体表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fguess%2Fnewoverdata")],
                    ['label' => '活跃表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fgame%2Factive")],
                    ['label' => '留存表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fgame%2Fremainpage")],
//                ['label' => '用户整体表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/guess/overdata'])],
                    ['label' => '充值表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fguess%2Fpay")],
                    ['label' => '赠送表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fgame%2Fsendgold")],
                    ['label' => '任务表1', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fguess%2Ftaskstatis1")],
                    ['label' => '任务表2', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fguess%2Ftaskstatis2")],
                    ['label' => '每日任务表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fgame%2Fdaytaskstatis")],
                    ['label' => '兑奖表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fguess%2Fexchange")],
                    ['label' => '金币分析表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fgame%2Fgoldstudy")],
                    ['label' => '用户积分表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fgame%2Fuserscorestatis")],
                    ['label' => '用户性别数据分析表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fgame%2Fgenderstatis")],
                    ['label' => '用户活跃金币分布', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fgame%2Factgolddis")],
                    ['label' => '用户存量金币分布', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fgame%2Fgolddis")],
                    ['label' => '用户存量金币排行', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fguess%2Fuserstatis")],
//                    ['label' => '用户研究表1', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fguess%2Fuserstudy")],
//                    ['label' => '用户研究表2', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fguess%2Foverdata")],
                    ['label' => '用户兑换实物奖品表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fgame%2Fexprize")],
                    ['label' => '金币拉霸表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fgame%2Fgoldlaba")],
                ],
            ];

            $guessItem = [ 'label' => '幸运萌宠', 'icon' => 'fa fa-share', 'url' => '#', 'options' => ['class' => 'active'],
                'items' => [
                    ['label' => '活跃表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fguess%2Findex"),],
                    ['label' => '游戏留存', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fguess%2Fremain"),],
                    ['label' => '页面留存', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fguess%2Fremainpage"),],
                ],
            ];
            $xiaofeijiItem = [ 'label' => '小飞鸡', 'icon' => 'fa fa-share', 'url' => '#', 'options' => ['class' => 'active'],
                'items' => [
                    ['label' => '活跃表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminxiaofeiji%2Fxiaofeiji%2Findex"),],
                    ['label' => '页面留存', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminxiaofeiji%2Fxiaofeiji%2Fremainpage"),],
                ],
            ];
/*            $seesawItem = [ 'label' => '跷跷板', 'icon' => 'fa fa-share', 'url' => '#', 'options' => ['class' => 'active'],
                'items' => [
                    ['label' => '活跃表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fseesaw%2Fseesaw%2Findex")],
                    ['label' => '游戏留存', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fseesaw%2Fseesaw%2Fremain"),],
                    ['label' => '页面留存', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fseesaw%2Fseesaw%2Fremainpage"),],
                ],
            ];*/
            $paopaotang = [ 'label' => '炮炮堂', 'icon' => 'fa fa-share', 'url' => '#', 'options' => ['class' => 'active'],
                'items' => [
                    ['label' => '活跃表', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fpaopaotang%2Findex")],
                    ['label' => '游戏留存', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fpaopaotang%2Fremain"),],
                    ['label' => '页面留存', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fpaopaotang%2Fremainpage"),],
                ],
            ];
            $costItem = [ 'label' => '运营成本', 'icon' => 'fa fa-share', 'url' => '#', 'options' => ['class' => 'active'],
                'items' => [
                    ['label' => '日数据', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fgame%2Fcostdaystatis"),],
                    ['label' => '周数据', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fgame%2Fcostweekstatis"),],
                    ['label' => '月数据', 'icon' => 'fa fa-dashboard', 'url' => Url::to("https://openauth.alipay.com/oauth2/publicAppAuthorize.htm?app_id=$appid&scope=auth_base&redirect_uri=$web_domain%2Fadminguess%2Fgame%2Fcostmonthstatis"),],
                ],
            ];
        } else {
            $centerItem = [ 'label' => '大厅平台', 'icon' => 'fa fa-share', 'url' => '#', 'options' => ['class' => 'active'],
                'items' => [
                    ['label' => '整体表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/guess/newoverdata'])],
                    ['label' => '活跃表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/game/active'])],
                    ['label' => '留存表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/game/remainpage'])],
//                ['label' => '用户整体表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/guess/overdata'])],
                    ['label' => '充值表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/guess/pay'])],
                    ['label' => '赠送表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/game/sendgold'])],
                    ['label' => '任务表1', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/guess/taskstatis1'])],
                    ['label' => '任务表2', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/guess/taskstatis2'])],
                    ['label' => '每日任务表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/game/daytaskstatis'])],
                    ['label' => '兑奖表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/guess/exchange'])],
                    ['label' => '金币分析表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/game/goldstudy'])],
                    ['label' => '用户积分表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/game/userscorestatis'])],
                    ['label' => '用户性别数据分析表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/game/genderstatis'])],
                    ['label' => '用户活跃金币分布', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/game/actgolddis'])],
                    ['label' => '用户存量金币分布', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/game/golddis'])],
                    ['label' => '用户存量金币排行', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/guess/userstatis'])],
//                    ['label' => '用户研究表1', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/guess/userstudy'])],
//                    ['label' => '用户研究表2', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/guess/overdata'])],
                    ['label' => '用户兑换实物奖品表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/game/exprize'])],
                    ['label' => '金币拉霸表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute("/adminguess/game/goldlaba")],
                ],
            ];

            $guessItem = [ 'label' => '幸运萌宠', 'icon' => 'fa fa-share', 'url' => '#', 'options' => ['class' => 'active'],
                'items' => [
                    ['label' => '活跃表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/guess/index'])],
                    ['label' => '游戏留存', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/guess/remain'])],
                    ['label' => '页面留存', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/guess/remainpage'])],
                ],
            ];
            $xiaofeijiItem = [ 'label' => '小飞鸡', 'icon' => 'fa fa-share', 'url' => '#', 'options' => ['class' => 'active'],
                'items' => [
                    ['label' => '活跃表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminxiaofeiji/xiaofeiji/index'])],
                    ['label' => '页面留存', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminxiaofeiji/xiaofeiji/remainpage'])],
                ],
            ];
//            $seesawItem = [ 'label' => '跷跷板', 'icon' => 'fa fa-share', 'url' => '#', 'options' => ['class' => 'active'],
//                'items' => [
//                    ['label' => '活跃表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/seesaw/seesaw/index'])],
//                    ['label' => '游戏留存', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/seesaw/seesaw/remain'])],
//                    ['label' => '页面留存', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/seesaw/seesaw/remainpage'])],
//                ],
//            ];
            $paopaotang = [ 'label' => '炮炮堂', 'icon' => 'fa fa-share', 'url' => '#', 'options' => ['class' => 'active'],
                'items' => [
                    ['label' => '活跃表', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/paopaotang/index'])],
                    ['label' => '游戏留存', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/paopaotang/remain'])],
                    ['label' => '页面留存', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/paopaotang/remainpage'])],
                ],
            ];
            $costItem = [ 'label' => '运营成本', 'icon' => 'fa fa-share', 'url' => '#', 'options' => ['class' => 'active'],
                'items' => [
                    ['label' => '日数据', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/game/costdaystatis'])],
                    ['label' => '周数据', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/game/costweekstatis'])],
                    ['label' => '月数据', 'icon' => 'fa fa-dashboard', 'url' => Url::toRoute(['/adminguess/game/costmonthstatis'])],
                ],
            ];
        }

        echo dmstr\widgets\Menu::widget(
                [
                    'options' => ['class' => 'sidebar-menu active'],
                    'items' => [
                        $centerItem,
                        $guessItem,
                        $xiaofeijiItem,
                        $paopaotang,
                        $costItem,
                    ],
                ]
        )
        ?>
    </section>
</aside>
