<?php
require 'connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hotel_name = trim($_POST['hotel_name'] ?? '');
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_INT);
    $city_id = filter_input(INPUT_POST, 'city_id', FILTER_VALIDATE_INT);

    if ($hotel_name === '' || $price === null || $city_id === null || $city_id < 1 ||$city_id >5) {
        $error = 'Please enter a valid Name, Price and City ID.';
    } else {
        $sql = "INSERT INTO exam_hotels (hotel_name, price, city_id) VALUES (:hotel_name, :price, :city_id)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':hotel_name', $hotel_name, PDO::PARAM_STR);
        $stmt->bindValue(':price', $price, PDO::PARAM_INT);
        $stmt->bindValue(':city_id', $city_id, PDO::PARAM_INT);
        $stmt->execute();

        header('Location: index.php');
        exit;
    }
}
$stmt = $pdo->prepare("SELECT * FROM exam_hotels ORDER BY hotel_id DESC");
$stmt->execute();
$exam_hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/6/w3.css">
        <body class="w3-container">
    <title>Hotels</title>

</head>
<body>
    <main class="container">
        <h1>Hotels</h1>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="POST" action="index.php">
            <label for="hotel_name">Hotels Name</label>
            <input id="hotel_name" type="text" name="hotel_name" required>

            <label for="price">Price</label>
            <input id="price" type="number" name="price" min="1" required>

            <label for="city_id">City ID</label>
            <input id="city_id" type="number" name="city_id" required>

            <button type="submit">Add Hotels</button>
        </form>

        <div class="w3-border" padding-top: 50px; padding-right: 30px; padding-bottom: 50px; padding-left: 80px;>
            <div class="w3-container w3-margin w3-green">
                <table >
                    <thead>
                        <tr>
                            <th>Hotel Name</th><th>Price</th><th>city</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($exam_hotels as $exam_hotels): ?>
                        <tr>
                            <td><?= htmlspecialchars($exam_hotels['hotel_name']) ?></td>
                            <td><?= htmlspecialchars($exam_hotels['price']) ?></td>
                            <td><?= htmlspecialchars($exam_hotels['city_id']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$exam_hotels): ?>
                        <tr><td colspan="5">No hotels found. Add your first hotels.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>