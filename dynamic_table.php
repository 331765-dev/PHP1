<?php
declare(strict_types=1);

$n = 12; // Количество строк таблицы
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Динамическая таблица</title>
  <style>
    body {
      margin: 0;
      padding: 24px;
      font-family: Arial, sans-serif;
      background: #f3f5f7;
      color: #1f2937;
    }

    .wrap {
      max-width: 760px;
      margin: 0 auto;
      background: #ffffff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    }

    h1 {
      margin: 0 0 14px;
      font-size: 24px;
    }

    p {
      margin: 0 0 16px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      overflow: hidden;
      border-radius: 8px;
    }

    th, td {
      padding: 10px 12px;
      border: 1px solid #d1d5db;
      text-align: left;
    }

    th {
      background: #e5e7eb;
    }

    .odd-row {
      background: #f9fafb;
    }

    .even-row {
      background: #dbeafe;
    }
  </style>
</head>
<body>
  <div class="wrap">
    <h1>Динамическая таблица</h1>
    <p>Количество строк: <strong><?= $n ?></strong></p>

    <table>
      <thead>
        <tr>
          <th>N</th>
          <th>Данные</th>
          <th>Комментарий</th>
        </tr>
      </thead>
      <tbody>
        <?php for ($i = 1; $i <= $n; $i++): ?>
          <?php
            // Проверка четности через битовое И:
            // 0 -> четное, 1 -> нечетное
            $rowClass = (($i & 1) === 0) ? 'even-row' : 'odd-row';
          ?>
          <tr class="<?= $rowClass ?>">
            <td><?= $i ?></td>
            <td>Строка с данными №<?= $i ?></td>
            <td><?= (($i & 1) === 0) ? 'Четная строка' : 'Нечетная строка' ?></td>
          </tr>
        <?php endfor; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
