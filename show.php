<?php
require 'connect.php';
$sql = "SELECT exam_bus.bus_id,
        exam_bus.city_name,
        COUNT(exam_bus.city_id) AS totalcities
        FROM exam_bus
        LEFT JOIN exam_cities
        ON exam_bus.bus_id = exam_bus.bus_id
        GROUP BY exam_bus.bus_id, exam_cities.bus_id";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$exam_cities = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bus List</title>
   

    <h1>Bus Management</h1>

    <a href="index.php">Back to Bus List</a>

    <br><br>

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
 
