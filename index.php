<?php
require 'connect.php';

if (isset($_POST['submit'])) {

    $name = $_POST['bus_name'];
    $seats = $_POST['seats'];
    $cityID = $_POST['city_id'];

    $sql = "INSERT INTO exam_bus (bus_name,seats, city_id)
        VALUES (:bus_name, :seats, :city_id,)";
    
    $stmt = $pdo->prepare($sql);

    $stmt->bindParam(':bus_name', $bus_name);
    $stmt->bindParam(':seats', $seats);
    $stmt->bindParam(':city_id', $city_id);

    $stmt->execute();
    header("Location: index.php");
    exit();
}


?>

<!DOCTYPE html>
<html>
<head>
    <title>Bus Management System.</title>
</head>
<body>
    <h1>Buses.</h1>

    <br><br>

    <form method="POST" action="">

        <label>bus name:</label>
         <input type="text" name="bus_name" required>

        <br><br>
        <label>seats:</label>
        <input type="number" name="seats" required>

        <br><br>
        <label>city ID :</label>
        <input type="number" name="city_id" required>

      
        <button type="submit" name="submit">New Bus</button>

    </form>

    <h2>Bus List</h2>

    <table border="1" cellpadding="10">

        <tr>
            <th>Bus Name</th>
            <th>Seats</th>
            <th>City ID</th>
            <th> City Name </th>
        </tr>
    </table>

<?php foreach ($exam_cities as $exam_cities) { ?>

            <tr>
                <td><?php echo htmlspecialchars($exam_bus['bus_name']); ?></td>
                <td><?php echo htmlspecialchars($exam_bus['seats']); ?></td>
                <td><?php echo htmlspecialchars($exam_bus['city_id']); ?></td>
                <td><?php echo htmlspecialchars($exam_bus['city_name']); ?></td>
                <td>
     <?php } ?>

    </table>

</body>
</html>