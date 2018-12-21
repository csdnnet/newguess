<?php

use yii\grid\GridView;

$date = $date ? $date : date('Ymd');
$TGuessStatisQuery = new app\modules\adminguess\models\TGuessStatisQuery();
/* @var $this yii\web\View */
?>
<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title><?php echo $title ?></title>
    </head>
    <body>
        <h1><?php echo $title ?></h1>
        <table border="1">
            <tr align="center" bgcolor="#ADD8E6">
                <?php
                    $style = 'font-family:微软雅黑; font-size:10pt;text-decoration: none;text-align:center';
                    $labels = $TGuessStatisQuery->attributeLabels();
                    echo "<td style='$style' >" . $labels['id'] . "</td>";
                    echo "<td style='$style' >" . $labels['game_user_count'] . "</td>";
                    echo "<td style='$style' >" . $labels['get_user_count'] . "</td>";
                    echo "<td style='$style' >" . $labels['game_count'] . "</td>"; //设备数
                    echo "<td style='$style' >" . $labels['get_count'] . "</td>";
                    echo "<td style='$style' >" . $labels['income'] . "</td>";
                    echo "<td style='$style' >" . $labels['expend'] . "</td>";
                    echo "<td style='$style' >" . "平台收益" . "</td>";
                    echo "<td style='$style' >" . $labels['avg_inputmoney'] . "</td>";
                ?>
            </tr>
            <?php
            $sql = "select * from " . $TGuessStatisQuery->tableName() . " where id<=$date order by id desc limit 30";
            $ret = $TGuessStatisQuery->getDb()->createCommand($sql)->query();

            $rowhtml = '';
            while ($row = $ret->read()) {
                try {
                    $rowhtml .= '<tr align="center">';
                    $rowhtml .= "<td style='$style' >" . $row['id'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['game_user_count'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['get_user_count'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['game_count'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['get_count'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['income'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['expend'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . ((int)$row['income'] - (int)$row['expend']) . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['avg_inputmoney'] . "</td>";
                    $rowhtml .= ' </tr>';
                } catch (Exception $ex) {
                    var_dump($ex);
                }
            }
            echo $rowhtml;
            ?>
        </table>
    </body>
</html>
