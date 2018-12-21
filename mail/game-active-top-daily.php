<?php

use yii\grid\GridView;

$date = $date ? $date : date('Ymd');
$TGameActiveTopStatis = new app\modules\adminguess\models\daymail\TGameActiveTopStatis();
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
        <h1>总净收益大于30w</h1>
        <table border="1">
            <tr align="center" bgcolor="#ADD8E6">
                <?php
                $style = 'font-family:微软雅黑; font-size:10pt;text-decoration: none;text-align:center';
                $labels = $TGameActiveTopStatis->attributeLabels();
                echo "<td style='$style' >" . $labels['id'] . "</td>";
                echo "<td style='$style' >" . $labels['userid'] . "</td>";
                echo "<td style='$style' >" . $labels['nikename'] . "</td>"; //设备数
                echo "<td style='$style' >" . $labels['name'] . "</td>";
                echo "<td style='$style' >" . $labels['income'] . "</td>";
                echo "<td style='$style' >" . $labels['netincome'] . "</td>";
                echo "<td style='$style' >" . $labels['ip'] . "</td>";
                ?>
            </tr>
            <?php
            $sql = "select * from " . $TGameActiveTopStatis->tableName() . " where id = $date and type = 0 and netincome > 300000 order by netincome desc limit 100";
            $ret = $TGameActiveTopStatis->getDb()->createCommand($sql)->query();

            $rowhtml = '';
            while ($row = $ret->read()) {
                try {
                    $rowhtml .= '<tr align="center">';
                    $rowhtml .= "<td style='$style' >" . $row['id'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['userid'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['nikename'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['name'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['income'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['netincome'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['ip'] . "</td>";
                    $rowhtml .= ' </tr>';
                } catch (Exception $ex) {
                    var_dump($ex);
                }
            }
            echo $rowhtml;
            ?>
        </table>
        <h1>猜猜乐净收益大于30w</h1>
        <table border="1">
            <tr align="center" bgcolor="#ADD8E6">
                <?php
                $style = 'font-family:微软雅黑; font-size:10pt;text-decoration: none;text-align:center';
                $labels = $TGameActiveTopStatis->attributeLabels();
                echo "<td style='$style' >" . $labels['id'] . "</td>";
                echo "<td style='$style' >" . $labels['userid'] . "</td>";
                echo "<td style='$style' >" . $labels['nikename'] . "</td>"; //设备数
                echo "<td style='$style' >" . $labels['name'] . "</td>";
                echo "<td style='$style' >" . $labels['income'] . "</td>";
                echo "<td style='$style' >" . $labels['netincome'] . "</td>";
                echo "<td style='$style' >" . $labels['ip'] . "</td>";
                ?>
            </tr>
            <?php
            $sql = "select * from " . $TGameActiveTopStatis->tableName() . " where id = $date and type = 1 and netincome > 300000 order by netincome desc limit 100";
            $ret = $TGameActiveTopStatis->getDb()->createCommand($sql)->query();

            $rowhtml = '';
            while ($row = $ret->read()) {
                try {
                    $rowhtml .= '<tr align="center">';
                    $rowhtml .= "<td style='$style' >" . $row['id'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['userid'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['nikename'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['name'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['income'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['netincome'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['ip'] . "</td>";
                    $rowhtml .= ' </tr>';
                } catch (Exception $ex) {
                    var_dump($ex);
                }
            }
            echo $rowhtml;
            ?>
        </table>
        <h1>跷跷板净收益大于30w</h1>
        <table border="1">
            <tr align="center" bgcolor="#ADD8E6">
                <?php
                $style = 'font-family:微软雅黑; font-size:10pt;text-decoration: none;text-align:center';
                $labels = $TGameActiveTopStatis->attributeLabels();
                echo "<td style='$style' >" . $labels['id'] . "</td>";
                echo "<td style='$style' >" . $labels['userid'] . "</td>";
                echo "<td style='$style' >" . $labels['nikename'] . "</td>"; //设备数
                echo "<td style='$style' >" . $labels['name'] . "</td>";
                echo "<td style='$style' >" . $labels['income'] . "</td>";
                echo "<td style='$style' >" . $labels['netincome'] . "</td>";
                echo "<td style='$style' >" . $labels['ip'] . "</td>";
                ?>
            </tr>
            <?php
            $sql = "select * from " . $TGameActiveTopStatis->tableName() . " where id = $date and type = 2 and netincome > 100000 order by netincome desc limit 100";
            $ret = $TGameActiveTopStatis->getDb()->createCommand($sql)->query();

            $rowhtml = '';
            while ($row = $ret->read()) {
                try {
                    $rowhtml .= '<tr align="center">';
                    $rowhtml .= "<td style='$style' >" . $row['id'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['userid'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['nikename'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['name'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['income'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['netincome'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['ip'] . "</td>";
                    $rowhtml .= ' </tr>';
                } catch (Exception $ex) {
                    var_dump($ex);
                }
            }
            echo $rowhtml;
            ?>
        </table>
        <h1>炮炮堂净收益大于30w</h1>
        <table border="1">
            <tr align="center" bgcolor="#ADD8E6">
                <?php
                $style = 'font-family:微软雅黑; font-size:10pt;text-decoration: none;text-align:center';
                $labels = $TGameActiveTopStatis->attributeLabels();
                echo "<td style='$style' >" . $labels['id'] . "</td>";
                echo "<td style='$style' >" . $labels['userid'] . "</td>";
                echo "<td style='$style' >" . $labels['nikename'] . "</td>"; //设备数
                echo "<td style='$style' >" . $labels['name'] . "</td>";
                echo "<td style='$style' >" . $labels['income'] . "</td>";
                echo "<td style='$style' >" . $labels['netincome'] . "</td>";
                echo "<td style='$style' >" . $labels['ip'] . "</td>";
                ?>
            </tr>
            <?php
            $sql = "select * from " . $TGameActiveTopStatis->tableName() . " where id = $date and type = 3 and netincome > 100000 order by netincome desc limit 100";
            $ret = $TGameActiveTopStatis->getDb()->createCommand($sql)->query();

            $rowhtml = '';
            while ($row = $ret->read()) {
                try {
                    $rowhtml .= '<tr align="center">';
                    $rowhtml .= "<td style='$style' >" . $row['id'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['userid'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['nikename'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['name'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['income'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['netincome'] . "</td>";
                    $rowhtml .= "<td style='$style' >" . $row['ip'] . "</td>";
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
