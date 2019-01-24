<?php

use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler       = AppAssetN::register($this);
$bundler->js[] = 'js/lib/clipboard.min.js';
$bundler->js[] = "js/lib/blockcity-js-sdk.min.js";
YII_DEBUG && $bundler->js[] = 'js/lib/vconsole.min.js';
if (YII_ENV_DEV) {
    $bundler->css[] = 'css/miner/public.css';
    $bundler->css[] = 'css/miner/gemquizslv.css';
    $bundler->js[]  = 'https://cdn.jsdelivr.net/npm/vue@2.5.21/dist/vue.js';
    // $bundler->js[] = 'js/lib/vue.min.js';
    $bundler->js[]  = 'js/lib/vue-resource.min.js';
    $bundler->js[]  = 'js/eos/gemquizslv2.js';
} else {
    $bundler->css[] = 'css/miner/public.min.css';
    $bundler->css[] = 'css/miner/gemquizslv.min.css';
    $bundler->js[]  = 'js/lib/vue.min.js';
    $bundler->js[]  = 'js/lib/vue-resource.min.js';
    $bundler->js[]  = 'js/eos/gemquizslv2.min.js';
}
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport"
              content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
        <meta name="format-detection" content="telephone=no, address=no, email=no"/>
        <meta name="description" content=""/>
        <meta name="keywords" content=""/>
        <title>幸运矿工</title>
        <script src="https://cdn.jsdelivr.net/npm/eosjs@16.0.9/lib/eos.min.js" crossorigin="anonymous"></script> 
        <script src="https://cdn.scattercdn.com/file/scatter-cdn/js/latest/scatterjs-core.min.js"></script>
        <script src="https://cdn.scattercdn.com/file/scatter-cdn/js/latest/scatterjs-plugin-eosjs.min.js"></script>    
        <style></style>
        <script type="text/javascript">
<?php
echo "var auth_url=" . (YII_ENV_DEV && YII_DEBUG ? "'#'" : app\modules\luckyeosminer\models\GXCApi::getAuthUrl()) . ";";
echo "var isDev=" . (YII_ENV_DEV && YII_DEBUG ? "true;" : "false;");
?>
        </script>
        <?php $this->head() ?>
    </head>
    <body>
        <div id="app"></div>
        <!-- built files will be auto injected -->
        <?php if (YII_DEBUG) { ?>
            <script>
                // 初始化
                var vConsole = new VConsole();
            </script>
        <?php } ?>
        <script type="text/javascript" src="//js.users.51.la/19833469.js"></script>
    </body>
    <?php $this->endBody() ?>
    <script>
            (function (documents, windows) {
                var domElement = documents.documentElement,
                        resizeEvt = 'orientationchange' in window ? 'orientationchange' : 'resize',
                        setRem = function () {
                            var clientWidth = domElement.clientWidth;
                            if (!clientWidth)
                                return;
                            if (clientWidth >= 750) {
                                domElement.style.fontSize = '100px';
                            } else {
                                domElement.style.fontSize = 100 * (clientWidth / 750) + 'px';
                            }
                        };

                if (!documents.addEventListener)
                    return;
                setRem();
                windows.addEventListener(resizeEvt, setRem, false);
                documents.addEventListener('DOMContentLoaded', setRem, false);
            })(document, window);
    </script>
</html>
<?php $this->endPage() ?> 
