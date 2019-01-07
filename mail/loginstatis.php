<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel backend\modules\miustatis\models\searchs\User */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = "用户活跃留存数据";
$this->params['breadcrumbs'][] = $this->title;

$time = time();

if (count($data)) {

    $tdstyle = "text-decoration: none;text-align:center;width:60px";
    $dateLine = "<td style='{$tdstyle}'>日期</td>";
    $dataLine = [];
    $usercountLine = "<td style='{$tdstyle}'>用户基数</td>";
    $daycount = floor((strtotime($enddate) - strtotime($begindate)) / (24 * 60 * 60)) + 1;
    $data = array_reverse($data,true);
    foreach ($data as $id => $value) {
        $dateLine .= "<td style='$tdstyle'>" . substr($id, 4) . "</td>";
        $usercountLine.= "<td style='$tdstyle'>{$value['usercount']}</td>";
        for ($i = 1; $i <= $daycount; $i++) {
            if (!isset($dataLine[$i])) {
                $dataLine[$i] = "<td style='$tdstyle'>day{$i}</td>";
            }
            if ($value['usercount'] > 0) {
                $dataLine[$i] .= "<td style='$tdstyle'>" . round(( $value["day{$i}num"] / $value['usercount'] ) * 100, 2) . "%</td>";
            } else {
                $dataLine[$i] .= "<td style='$tdstyle'>0%</td>";
            }
        }
    }

    echo "<h3>开始日期:{$begindate}   结束日期:{$enddate}</h3>";
    echo '<table border="1">';
    echo '<tr>';
    echo $dateLine;
    echo '</tr>';
    echo '<tr>';
    echo $usercountLine;
    echo '</tr>';
    foreach ($dataLine as $key => $value) {
        echo '<tr>';
        echo $value;
        echo '</tr>';
    }

    echo '</table>';
} else {
    echo "<H1>没有数据</H1>";
}

?>
