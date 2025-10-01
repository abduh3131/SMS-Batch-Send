<?php
$servername = "localhost";
$username = "root";
$password = ""; // Assuming no password is set, adjust if there is one
$dbname = "prototype_000";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT * FROM Customers WHERE 1=1";

    if (!empty($_POST['name'])) {
        $query .= " AND Name LIKE :name";
    }
    if (!empty($_POST['ageStart']) && !empty($_POST['ageEnd'])) {
        $query .= " AND Age BETWEEN :ageStart AND :ageEnd";
    } elseif (!empty($_POST['ageStart'])) {
        $query .= " AND Age >= :ageStart";
    } elseif (!empty($_POST['ageEnd'])) {
        $query .= " AND Age <= :ageEnd";
    }
    if (isset($_POST['sex']) && $_POST['sex'] !== 'both') {
        $query .= " AND Sex = :sex";
    }

    $stmt = $conn->prepare($query);

    if (!empty($_POST['name'])) {
        $stmt->bindValue(':name', '%' . $_POST['name'] . '%');
    }
    if (!empty($_POST['ageStart'])) {
        $stmt->bindValue(':ageStart', $_POST['ageStart'], PDO::PARAM_INT);
    }
    if (!empty($_POST['ageEnd'])) {
        $stmt->bindValue(':ageEnd', $_POST['ageEnd'], PDO::PARAM_INT);
    }
    if (isset($_POST['sex']) && $_POST['sex'] !== 'both') {
        $stmt->bindValue(':sex', $_POST['sex']);
    }

    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<div class='container'>";
    foreach ($results as $row) {
        echo "ID: " . $row['CustomerID'] . " - Name: " . $row['Name'] . " - Age: " . $row['Age'] . " - Sex: " . $row['Sex'] . " - Phone: " . $row['Phone'] . "<br>";
    }
    echo "</div>";

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
