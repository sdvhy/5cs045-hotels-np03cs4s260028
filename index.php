<?php
require 'connect.php'
$stmt = $pdo->query(

"SELECT
    exam_hotels.hotel_id,
    exam_hotels.hotel_name,
    exam_hotels.price
    exam_cities.city_name

    FROM exam_hotels

    INNER JOIN exam_cities
    ON exam_hotels.city_id = exam_cities.city_id
    );

$exam_hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Hotels</h1>
<a href="add.php">Add exam_hotels</a>

<?php foreach ($exam_hotels as $row): ?>
<div class="card">
<p>

city:
<?= htmlspecialchars($row['city_id']) ?>
</p>
name:
<?= htmlspecialchars($row['hotel_name']) ?>
hotel_price:
<?= htmlspecialchars($row['price']) ?>

<?php endforeach; ?>


</div>

</body>
</html>
