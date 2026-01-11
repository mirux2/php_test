<?php
require 'data/prefectures.php';
$id=$_GET['id']??'';
if(!isset($PREFECTURES[$id])) exit('Invalid');

$p=$PREFECTURES[$id];
$url="https://api.open-meteo.com/v1/forecast?latitude={$p['lat']}&longitude={$p['lon']}&current_weather=true&daily=temperature_2m_max,temperature_2m_min&forecast_days=7&timezone=Asia%2FTokyo";
$d=json_decode(file_get_contents($url),true);
$code = $d['current_weather']['weathercode'];

if ($code === 0) {
    $emoji = "☀️"; // 快晴
} elseif ($code <= 3) {
    $emoji = "☁️"; // 晴れ〜曇り
} elseif ($code >= 51 && $code <= 67 || $code >= 80) {
    $emoji = "🌧"; // 雨
} else {
    $emoji = "🌥"; // その他
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title><?=$p['name']?>の天気</title>
<style>
body{
    background:linear-gradient(180deg,#cfe9ff,#eef7ff);
    font-family:Segoe UI,sans-serif;
}
.box{
    max-width:420px;
    margin:80px auto 30px;
    background:#fff;
    border-radius:20px;
    padding:30px;
    text-align:center;
    box-shadow:0 20px 40px rgba(0,0,0,.2);
}
h2 {
    font-weight: 500;
}
h3 {
    font-weight: 400;
}
.week{
    max-width:420px;
    margin:0 auto;
    background:#fff;
    border-radius:16px;
    padding:20px;
    box-shadow: -3px 3px 20px rgba(0, 0, 0, .2);
}
table{
    width:100%;
    border-collapse:collapse;
}
td{
    padding:6px;
    border-bottom:1px solid #ddd;
    font-size:14px;
}
.temp{
    font-size:48px;
    font-weight:bold
}
.emoji{
    font-size:48px;
}
.back-btn{
  display:block;
  max-width:200px;
  margin:20px auto;
  padding:10px;
  text-align:center;
  background:white;
  color:black;
  border-radius:10px;
  text-decoration:none;
  border: black solid 1px;
  box-shadow: -3px 3px 20px rgba(0, 0, 0, .2);
  transition: all 0.3s;
}
.back-btn:hover{
  opacity:.85;
  transform: translateY(-5px);
}

</style>
</head>
<body>

<div class="box">
  <h2><?=$p['name']?></h2>
  <div class="emoji"><?= $emoji ?></div>
  <div class="temp"><?=$d['current_weather']['temperature']?>℃</div>
</div>

<div class="week">
  <h3>1週間予報</h3>
  <table>
    <?php foreach($d['daily']['time'] as $i=>$day): ?>
    <tr>
      <td><?=$day?></td>
      <td><?=$d['daily']['temperature_2m_max'][$i]?>℃</td>
      <td><?=$d['daily']['temperature_2m_min'][$i]?>℃</td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
<a href="index.php" class="back-btn">← 都道府県一覧へ戻る</a>
</body>
</html>
