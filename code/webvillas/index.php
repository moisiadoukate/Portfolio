<?php
session_start();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Αρχική</title>
    <link id="theme-stylesheet" rel="stylesheet" href="style.css"> 
    <script src="theme-switcher.js" defer></script>
</head>
<body>
    <h1>Καλώς ήρθατε!</h1>
    <p>Επιλέξτε το θέμα εμφάνισης:</p>
    <button onclick="setTheme('style.css')">Κανονικό</button>
    <button onclick="setTheme('style2.css')">Απλό</button>
</body>
    <header>
        <h1>Καλωσήρθατε στο WebVillas</h1>
        <nav>
            <a href="login.php">Σύνδεση</a>
            <a href="register.php">Εγγραφή</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Ανακαλύψτε τις καλύτερες βίλες για διακοπές</h2>
            <p>Περιηγηθείτε στις πολυτελείς βίλες μας και βρείτε την ιδανική επιλογή σας.</p>
            <a href="search_villas.php" class="button">Ξεκινήστε την Αναζήτηση</a>
        </section>
    </main>

    <footer>
        <p>Στην ιστοσελίδα μας θα βρείτε διάφορες καταχωρημένες βίλες από τις οποίες θα αντλήσετε τις απαραίτητες πληροφορίες, έτσι ώστε να συνεχίσετε με την επικοινωνία με τον εκάστοτε ιδιοκτήτη.</p>
        <p> Σας ευχαριστούμε πολύ!</p>
    </footer>
</body>
</html>
