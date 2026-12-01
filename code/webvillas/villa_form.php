<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$user_id = $_SESSION['user_id'];

$regions = [
    "Αιτωλοακαρνανία", "Ανατολική Αττική", "Αργολίδα", "Αρκαδία", "Άρτα",
    "Αχαΐα", "Βοιωτία", "Γρεβενά", "Δράμα", "Δωδεκάνησα",
    "Έβρος", "Εύβοια", "Ευρυτανία", "Ζάκυνθος", "Ηλεία",
    "Ημαθία", "Ηράκλειο", "Θεσπρωτία", "Θεσσαλονίκη", "Ιωάννινα",
    "Καβάλα", "Καρδίτσα", "Καστοριά", "Κέρκυρα", "Κεφαλονιά",
    "Κιλκίς", "Κοζάνη", "Κορινθία", "Κυκλάδες", "Λακωνία",
    "Λάρισα", "Λασίθι", "Λέσβος", "Λευκάδα", "Μαγνησία",
    "Μεσσηνία", "Ξάνθη", "Πέλλα", "Πιερία", "Πρέβεζα",
    "Ρέθυμνο", "Ροδόπη", "Σάμος", "Σέρρες", "Τρίκαλα",
    "Φθιώτιδα", "Φλώρινα", "Φωκίδα", "Χαλκιδική", "Χανιά",
    "Χίος"
];


$amenities_list = ["Πισίνα", "Κήπος", "WiFi", "Parking", "Κλιματισμός", "Θέα στη θάλασσα"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $region = $_POST['region'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $capacity = $_POST['capacity'];
    $latitude = $_POST['latitude'] ?? null;
    $longitude = $_POST['longitude'] ?? null;
    $rating = $_POST['rating'] ?? null;
    $amenities = isset($_POST['amenities']) ? implode(",", $_POST['amenities']) : '';

    // 🔹 Έλεγχος αν η βαθμολογία είναι εκτός ορίων (0-5)
    if ($rating < 0 || $rating > 5) {
        die("❌ Σφάλμα: Η βαθμολογία πρέπει να είναι από 0 έως 5.");
    }

    $stmt = $pdo->prepare("SELECT id FROM villas WHERE user_id = :user_id");
    $stmt->execute([':user_id' => $user_id]);
    $villa = $stmt->fetch();

    if ($villa) {
        $stmt = $pdo->prepare("UPDATE villas SET title = ?, region = ?, address = ?, phone = ?, capacity = ?, latitude = ?, longitude = ?, rating = ?, amenities = ? WHERE user_id = ?");
        $stmt->execute([$title, $region, $address, $phone, $capacity, $latitude, $longitude, $rating, $amenities, $user_id]);
        $villa_id = $villa['id'];
        $message = "✅ Η βίλα ενημερώθηκε με επιτυχία!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO villas (user_id, title, region, address, phone, capacity, latitude, longitude, rating, amenities) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $title, $region, $address, $phone, $capacity, $latitude, $longitude, $rating, $amenities]);
        $villa_id = $pdo->lastInsertId();
        $message = "✅ Η βίλα καταχωρήθηκε με επιτυχία!";
    }

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        include 'upload_image.php';
    }
}


$stmt = $pdo->prepare("SELECT * FROM villas WHERE user_id = :user_id");
$stmt->execute([':user_id' => $user_id]);
$villa = $stmt->fetch();
$selected_amenities = isset($villa['amenities']) ? explode(",", $villa['amenities']) : [];
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Καταχώριση Βίλας</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .form-container {
            width: 400px;
            background: #e0e0e0;
            padding: 20px;
            margin: 50px auto;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-top: 10px;
            font-weight: bold;
        }

        input, textarea, select, button {
            margin-top: 5px;
            padding: 8px;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .amenities-container {
            display: flex;
            flex-direction: column;
            margin-top: 5px;
        }

        button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover {
            background-color: #0056b3;
        }

        p {
            text-align: center;
            color: green;
            font-weight: bold;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #333;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Καταχώριση Βίλας</h2>

    <form method="POST" action="villa_form.php" enctype="multipart/form-data">
        <label for="title">Τίτλος:</label>
        <input type="text" id="title" name="title" required value="<?php echo $villa['title'] ?? ''; ?>">

        <label for="region">Νομός:</label>
        <select id="region" name="region" required>
            <option value="">-- Επιλέξτε Νομό --</option>
            <?php foreach ($regions as $reg) : ?>
                <option value="<?php echo $reg; ?>" <?php echo ($villa['region'] ?? '') == $reg ? 'selected' : ''; ?>>
                    <?php echo $reg; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="address">Διεύθυνση:</label>
        <textarea id="address" name="address" required><?php echo $villa['address'] ?? ''; ?></textarea>

        <label for="phone">Τηλέφωνο:</label>
        <input type="text" id="phone" name="phone" required value="<?php echo $villa['phone'] ?? ''; ?>">

        <label for="capacity">Χωρητικότητα (άτομα):</label>
        <input type="number" id="capacity" name="capacity" required value="<?php echo $villa['capacity'] ?? ''; ?>">

        <label for="latitude">Γεωγραφικό Πλάτος:</label>
        <input type="text" id="latitude" name="latitude" value="<?php echo $villa['latitude'] ?? ''; ?>">

        <label for="longitude">Γεωγραφικό Μήκος:</label>
        <input type="text" id="longitude" name="longitude" value="<?php echo $villa['longitude'] ?? ''; ?>">

        <label for="rating">Βαθμολογία:</label>
        <input type="number" step="0.1" id="rating" name="rating" value="<?php echo $villa['rating'] ?? ''; ?>">

        <label>Παροχές:</label>
        <div class="amenities-container">
            <?php foreach ($amenities_list as $amenity) : ?>
                <label>
                    <input type="checkbox" name="amenities[]" value="<?php echo $amenity; ?>" 
                        <?php echo in_array($amenity, $selected_amenities) ? 'checked' : ''; ?>>
                    <?php echo $amenity; ?>
                </label>
            <?php endforeach; ?>
        </div>

        <label for="image">Φωτογραφία Βίλας:</label>
        <input type="file" id="image" name="image" accept="image/*">

        <button type="submit">Αποθήκευση</button>
    </form>

    <p><?php echo $message; ?></p>
    <a href="dashboard.php">Επιστροφή</a>
</div>

</body>
</html>
