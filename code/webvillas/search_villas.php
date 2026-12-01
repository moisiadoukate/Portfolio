<?php
session_start();
include 'db.php'; // Σύνδεση με τη βάση δεδομένων

$message = "";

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

$search_query = $_GET['query'] ?? '';
$search_region = $_GET['region'] ?? '';

// Δημιουργία δυναμικού SQL query
$query = "SELECT id, title, region, address, phone FROM villas WHERE 1=1";
$params = [];

if (!empty($search_query)) {
    $query .= " AND (title LIKE :query OR address LIKE :query)";
    $params['query'] = "%$search_query%";
}

if (!empty($search_region)) {
    $query .= " AND region = :region";
    $params['region'] = $search_region;
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$villas = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Αναζήτηση Βιλών</title>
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
        }
        h2 {
            text-align: center;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-top: 10px;
            font-weight: bold;
        }
        input, select, button {
            margin-top: 5px;
            padding: 10px;
            font-size: 16px;
        }
        button {
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 20px;
        }
        button:hover {
            background: #218838;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            background: #ddd;
            margin: 5px 0;
            padding: 10px;
            border-radius: 5px;
        }
        a {
            text-decoration: none;
            color: #333;
        }
        a:hover {
            color: #007bff;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Αναζήτηση Βίλας</h2>
    <form method="GET" action="search_villas.php">
        <label for="query">Λέξη-κλειδί:</label>
        <input type="text" id="query" name="query" value="<?php echo htmlspecialchars($search_query); ?>">

        <label for="region">Νομός:</label>
        <select id="region" name="region">
            <option value="">Όλοι</option>
            <?php foreach ($regions as $region): ?>
                <option value="<?php echo htmlspecialchars($region); ?>" <?php if ($search_region === $region) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($region); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Αναζήτηση</button>
    </form>

    <h3>Αποτελέσματα Αναζήτησης</h3>
    <ul>
        <?php if (count($villas) > 0): ?>
            <?php foreach ($villas as $villa): ?>
                <li>
                    <a href="villa_details.php?id=<?php echo $villa['id']; ?>">
                        <?php echo htmlspecialchars($villa['title']); ?> - <?php echo htmlspecialchars($villa['region']); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>Δεν βρέθηκαν αποτελέσματα.</li>
        <?php endif; ?>
    </ul>

    <a href="index.php">Επιστροφή</a>
</div>

</body>
</html>
