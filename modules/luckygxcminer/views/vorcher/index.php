<?php

/**
 * Created by PhpStorm.
 * User: June
 * Date: 2016/7/29
 * Time: 14:52
 */
use app\assets\AppAssetN;
use yii\helpers\Html;

$bundler        = AppAssetN::register($this);
$bundler->js[]  = 'js/lib/clipboard.min.js';
$bundler->css[] = 'css/gxc/mpublic.css';
$bundler->css[] = 'css/gxc/mgemquizslv.css';
// $bundler->js[]  = 'https://cdn.jsdelivr.net/npm/vue@2.5.21/dist/vue.js';
$bundler->js[]  = 'js/lib/gscatterjs-core.min.js';
$bundler->js[]  = 'js/lib/vue.min.js';
$bundler->js[]  = 'js/gxc/mgemquizslv.js';
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <meta name="description" content="" />
        <meta name="keywords" content="" />
        <meta http-equiv="x-ua-compatible" content="IE=edge" >
        <meta name="robots" content="noarchive">
        <title>test</title>
        <script src="https://luckyminers.io/js/lib/gscatterjs-core.min.js?v=1553886727"></script>
    </head>
    <body>
        <script >
            var GXC_CONFIG = {gxcTo: "gxclucky001", };

            const network = {
                blockchain: 'gxc',
                protocol: 'https',
                host: 'node1.gxb.io',
                port: 443,
                chainId: '4f7d07969c446f8342033acb3ab2ae5044cbe0fde93db02de75bd17fa8fd84b8'
            }
            var gscatter, gxc;
            GScatterJS.gscatter.connect('app').then(async connected => {
                if (!connected)
                    return false;
                let account
                gscatter = GScatterJS.gscatter;

                gxc = gscatter.gxc(network);

                try {
                    await gscatter.suggestNetwork(network);
                } catch (err) {
                    console.error(err)
                    return;
                }

                try {
                    await gscatter.getIdentity({accounts: [network]})
                } catch (err) {
                    console.error(err)
                    return;
                }
                account = gscatter.identity.accounts.find(x => x.blockchain === 'gxc');

                var accountobj = await gxc.getAccount(account.name);
                var accountid = accountobj.id;
                alert(accountid);

                gxc.transfer(GXC_CONFIG.gxcTo, '0.1,0.1,0,0,#123456', '0.1 GXC', true).then(res => {
                    console.log(`transfer success`, res);
                    alert("transfer success");
                }).catch(error => {
                    if (error.code === 432) {
                        alert('you don\'t authorize identity!')
                    }
                    console.error(error);
                });
            });


        </script>
    </body>
</html>