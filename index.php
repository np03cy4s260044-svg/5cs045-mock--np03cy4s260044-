<?php
require __DIR__ . '/connect.php';

$snacks = $pdo->query("SELECT * FROM Snack_items_mock_pratice ORDER BY SNACK_ID")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Snack Bar</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1 id="title">EXAM_MOVIE</h1>

<form id="form" method="post" action="add.php">
  <input type="text" name="name" placeholder="EXAM_MOVIE" required>
</form>
<br>

<table id="table">
  <tr>
    <th>movieID</th>
    <th>title</th>
    <th>rating</th>
    
  </tr>
  <?php foreach ($EXAM_MOVIE as $EXAM_MOVIE): ?>
  <tr>
    <td><?= htmlspecialchars($EXAM_MOVIE['movieID']) ?></td>
    <td><?= htmlspecialchars($EXAM_MOVIE['title']) ?></td>
    <td><?= htmlspecialchars($EXAM_MOVIE['rating']) ?></td>
    <td>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>