<?php
require_once 'db.php';
$projects = $pdo->query("SELECT ID_PROJECTS, name FROM project")->fetchAll();
$chiefs   = $pdo->query("SELECT DISTINCT chief FROM department")->fetchAll();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <title>AJAX — Варіант 2 — Баришев Ярослав КІУКІу-24-1</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 20px; }
    h1   { font-size: 20px; }
    h2   { font-size: 16px; margin-top: 30px; border-bottom: 1px solid #ccc; padding-bottom: 5px; }
    .form-block { background: #f5f5f5; padding: 15px; border-radius: 6px; margin-bottom: 10px; }
    label  { display: block; margin-bottom: 6px; }
    input, select { padding: 6px 10px; margin-right: 8px; border: 1px solid #ccc; border-radius: 4px; }
    button { padding: 6px 14px; background: #3a7bd5; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    table  { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ddd; padding: 8px; font-size: 14px; }
    th     { background: #eee; }
    .result-block { margin-top: 10px; min-height: 30px; }
    .loading { color: #888; font-style: italic; }
    .badge { display: inline-block; background: #e8f0fe; color: #3a7bd5;
             border: 1px solid #b0c4f5; border-radius: 4px;
             padding: 2px 8px; font-size: 12px; margin-left: 8px; }
  </style>
</head>
<body>
<h1>Робота співробітників над проєктами — Варіант 2 — Баришев Ярослав КІУКІу-24-1</h1>

<h2>1. Виконані завдання за проєктом на дату</h2>
<div class="form-block">
  <label>Проєкт:
    <select id="project1">
      <option value="">-- оберіть --</option>
      <?php foreach ($projects as $p): ?>
        <option value="<?= $p['ID_PROJECTS'] ?>"><?= htmlspecialchars($p['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Дата:
    <input type="date" id="date1" value="2019-04-15">
  </label>
  <button onclick="runQuery1()">Знайти</button>
</div>
<div class="result-block" id="result1"></div>

<h2>2. Загальний час роботи над проєктом</h2>
<div class="form-block">
  <label>Проєкт:
    <select id="project2">
      <option value="">-- оберіть --</option>
      <?php foreach ($projects as $p): ?>
        <option value="<?= $p['ID_PROJECTS'] ?>"><?= htmlspecialchars($p['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <button onclick="runQuery2()">Показати</button>
</div>
<div class="result-block" id="result2"></div>

<h2>3. Кількість співробітників відділу обраного керівника</h2>
<div class="form-block">
  <label>Керівник:
    <select id="chief3">
      <option value="">-- оберіть --</option>
      <?php foreach ($chiefs as $c): ?>
        <option value="<?= htmlspecialchars($c['chief']) ?>"><?= htmlspecialchars($c['chief']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <button onclick="runQuery3()">Показати</button>
</div>
<div class="result-block" id="result3"></div>

<script>

function runQuery1() {
  var pid  = document.getElementById('project1').value;
  var date = document.getElementById('date1').value;
  if (!pid || !date) { alert('Оберіть проєкт та дату!'); return; }

  document.getElementById('result1').innerHTML = '<p class="loading">Завантаження...</p>';

  var xhr = new XMLHttpRequest();
  xhr.open('GET', 'query1.php?project=' + encodeURIComponent(pid) + '&date=' + encodeURIComponent(date), true);

  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4) {
      if (xhr.status === 200) {
        document.getElementById('result1').innerHTML = xhr.responseText;
      } else {
        document.getElementById('result1').innerHTML = '<p>Помилка запиту: ' + xhr.status + '</p>';
      }
    }
  };

  xhr.send(null);
}


function runQuery2() {
  var pid = document.getElementById('project2').value;
  if (!pid) { alert('Оберіть проєкт!'); return; }

  document.getElementById('result2').innerHTML = '<p class="loading">Завантаження...</p>';

  var xhr = new XMLHttpRequest();
  xhr.open('GET', 'query2.php?project=' + encodeURIComponent(pid), true);

  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4) {
      if (xhr.status === 200) {
        var xml        = xhr.responseXML;
        var nameNode   = xml.getElementsByTagName('name')[0];
        var daysNode   = xml.getElementsByTagName('total_days')[0];

        if (!nameNode || !daysNode) {
          var errNode = xml.getElementsByTagName('error')[0];
          document.getElementById('result2').innerHTML =
            '<p>' + (errNode ? errNode.textContent : 'Невідома помилка') + '</p>';
          return;
        }

        var name  = nameNode.textContent;
        var days  = daysNode.textContent;

        document.getElementById('result2').innerHTML =
          '<p>Загальний час роботи над проєктом <b>' + name + '</b>: <b>' + days + '</b> днів</p>';
      } else {
        document.getElementById('result2').innerHTML = '<p>Помилка запиту: ' + xhr.status + '</p>';
      }
    }
  };

  xhr.send(null);
}

async function runQuery3() {
  var chief = document.getElementById('chief3').value;
  if (!chief) { alert('Оберіть керівника!'); return; }

  document.getElementById('result3').innerHTML = '<p class="loading">Завантаження...</p>';

  try {
    var response = await fetch('query3.php?chief=' + encodeURIComponent(chief));

    var data = await response.json();

    if (data.error) {
      document.getElementById('result3').innerHTML = '<p>' + data.error + '</p>';
      return;
    }

    document.getElementById('result3').innerHTML =
      '<p>Кількість співробітників у відділі керівника <b>' + data.chief + '</b>: <b>' + data.cnt + '</b></p>';
  } catch (err) {
    document.getElementById('result3').innerHTML = '<p>Помилка: ' + err.message + '</p>';
  }
}
</script>
</body>
</html>
