<?php


require 'connect.php';
$exam_hotels = $pdo->query(
    "SELECT hotel_id, name FROM exam_hotels"
)->fetchAll(PDO::FETCH_ASSOC);



$error = '';

$hotel_id = '';
$hotel_name = '';
$price = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	 $hotel_id= $_POST['hotel_id'] ?? '';
	 $hotel_name = trim($_POST['hotel_name'] ?? '');
 $price = trim($_POST['price'] ?? '');
if ($hotel_id === '' || $hotel_name === '' || $price === '') {

        $error = 'Please fill in all fields.';

    } else {
    	$stmt = $pdo->prepare(

            "INSERT INTO exam_hotels
            (hotel_id, hotel_name, price)
            VALUES (?, ?, ?)"

        );
        $stmt->execute([
            $hotel_id,
            $hotel_name,
            $price
        ]);



        header('Location: index.php');

        exit;

    }

}

?>
<!DOCTYPE html>
<html>

<head>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<h1>Hotel</h1>



<?php if ($error): ?>

    <p><?= htmlspecialchars($error) ?></p>

<?php endif; ?>

<table>

<form method="POST">



    <label for="city_id">Choose :</label>

    <select name="city_id" id="city_id">

        <option value="">Select </option>



        <?php foreach ($exam_citiess s $exam_cities): ?>

            <option value="<?= (int)$exam_cities['city_id'] ?>">

                <?= htmlspecialchars($exam_cities['Title']) ?>

            </option>

        <?php endforeach; ?>

    </select>


    <br><br>



    </table>


    <button type="submit">Add </button>


</form>


<a href="index.php">Back</a>

</body>
</html>
