<?php
session_start();
include 'db.php'; // Σύνδεση με τη βάση δεδομένων

if (!isset($_GET['id'])) {
    echo "Μη έγκυρη επιλογή βίλας.";
    exit;
}

$villa_id = $_GET['id'];

// Ανάκτηση των στοιχείων της βίλας από τη βάση δεδομένων
$query = "SELECT v.id, v.title, v.region, v.address, v.phone, v.capacity, v.latitude, v.longitude, v.rating, v.amenities, 
                 COALESCE(i.image_path, 'no-image.jpg') AS image_path 
          FROM villas v 
          LEFT JOIN villa_images i ON v.id = i.villa_id 
          WHERE v.id = :villa_id";


$stmt = $pdo->prepare($query);
$stmt->execute(['villa_id' => $villa_id]);
$villa = $stmt->fetch();

if (!$villa) {
    echo "Η βίλα δεν βρέθηκε.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Λεπτομέρειες Βίλας</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h2 {
            text-align: center;
        }
        .villa-image {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .details {
            text-align: left;
        }
        .back-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2><?php echo htmlspecialchars($villa['title']); ?></h2>
    <img src="uploads/<?php echo htmlspecialchars($villa['image_path']); ?>" alt="Φωτογραφία Βίλας" class="villa-image">

    <div class="details">
    <div class="details">
    <p><strong>Νομός:</strong> <?php echo htmlspecialchars($villa['region']); ?></p>
    <p><strong>Διεύθυνση:</strong> <?php echo htmlspecialchars($villa['address']); ?></p>
    <p><strong>Τηλέφωνο:</strong> <?php echo htmlspecialchars($villa['phone']); ?></p>
    <p><strong>Χωρητικότητα:</strong> <?php echo htmlspecialchars($villa['capacity']); ?> άτομα</p>
    <p><strong>Γεωγραφικό Πλάτος:</strong> <?php echo htmlspecialchars($villa['latitude']); ?></p>
    <p><strong>Γεωγραφικό Μήκος:</strong> <?php echo htmlspecialchars($villa['longitude']); ?></p>
    <p><strong>Βαθμολογία:</strong> <?php echo htmlspecialchars($villa['rating']); ?>/5</p>
    <p><strong>Παροχές:</strong> 
        <?php 
        $amenities = isset($villa['amenities']) ? explode(",", $villa['amenities']) : [];

        if (!empty($amenities)) {
            echo "<ul>";
            foreach ($amenities as $amenity) {
                echo "<li>" . htmlspecialchars($amenity) . "</li>";
            }
            echo "</ul>";
        } else {
            echo "Δεν υπάρχουν παροχές.";
        }
        ?>
        
</div>


    <a href="search_villas.php" class="back-button">Επιστροφή</a>
</div>

</body>
</html>
