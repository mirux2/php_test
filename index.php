<?php
require 'data/prefectures.php';

$REGIONS = [
  "北海道" => ["hokkaido"],
  "東北地方" => ["aomori","iwate","miyagi","akita","yamagata","fukushima"],
  "関東地方" => ["ibaraki","tochigi","gunma","saitama","chiba","tokyo","kanagawa"],
  "中部地方" => ["niigata","toyama","ishikawa","fukui","yamanashi","nagano","gifu","shizuoka","aichi"],
  "近畿地方" => ["mie","shiga","kyoto","osaka","hyogo","nara","wakayama"],
  "中国地方" => ["tottori","shimane","okayama","hiroshima","yamaguchi"],
  "四国地方" => ["tokushima","kagawa","ehime","kochi"],
  "九州・沖縄地方" => ["fukuoka","saga","nagasaki","kumamoto","oita","miyazaki","kagoshima","okinawa"]
];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>都道府県別 天気予報</title>
<style>
body{
  font-family:Segoe UI,sans-serif;
  margin:0;
  background:linear-gradient(180deg,#cfe9ff,#eef7ff);
  min-height:100vh;
}

.hero{
  position:relative;
  height:320px;
  background:url("images/clouds.jpg") bottom/cover no-repeat;
}
.hero::after{
  content:"";
  position:absolute;
  inset:0;
  background-color: rgba(0,0,0,.3);
}
.hero h1{
  position:absolute;
  inset:0;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:32px;
  font-weight: 200;
  text-shadow: 1px 1px 2px black;
  color:white;
  z-index:1;
  letter-spacing:2px;
}

.container{
  max-width:900px;
  margin:30px auto;
  padding:0 20px;
}
.region{
  margin-bottom:30px;
}
.region h2{
  background:#2b2b2b;
  color:white;
  padding:12px 16px;
  border-radius:14px;
  font-size:18px;
  box-shadow:0 4px 12px rgba(0,0,0,.15);
  font-weight: 500;
}
.list{
  background:#ffffff;
  border-radius:16px;
  padding:10px 20px;
  margin-top:10px;
  box-shadow:0 8px 20px rgba(0,0,0,.15);
}
.item{
  padding:12px 0;
  border-bottom:1px solid #eee;
}
.item:last-child{
  border-bottom:none;
}
.item a{
  text-decoration:none;
  color:black;
  transition:.15s;
}
.item a:hover{
  color:#084298;
}
</style>
</head>
<body>

<div class="hero">
  <h1>都道府県別 天気予報</h1>
</div>

<div class="container">
<?php foreach ($REGIONS as $regionName => $ids): ?>
  <div class="region">
    <h2><?= $regionName ?></h2>
    <div class="list">
      <?php foreach ($ids as $id): ?>
        <?php if (!isset($PREFECTURES[$id])) continue; ?>
        <div class="item">
          <a href="prefecture.php?id=<?= $id ?>">
            <?= $PREFECTURES[$id]['name'] ?>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
<?php endforeach; ?>
</div>

</body>
</html>
