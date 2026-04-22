<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

include '../templates/header.php';

$zprava = '';
$chyba = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jmeno = $_POST['jmeno'];
    $email = $_POST['email'];
    $nazev_hry = $_POST['nazev_hry'];
    $hodnoceni = $_POST['hodnoceni'];
    $text = $_POST['text_recenze'];

    if (!$jmeno || !$email || !$nazev_hry || !$hodnoceni || !$text) {
        $chyba = "Vyplň všechna povinná pole.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO recenze_hry (jmeno, email, nazev_hry, hodnoceni, text_recenze)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$jmeno, $email, $nazev_hry, $hodnoceni, $text]);

        posliPotvrzovaciEmail($email, $jmeno, $nazev_hry, $hodnoceni, $text);

        $zprava = "Recenze byla úspěšně odeslána.";
    }
}

$recenze = $pdo->query("SELECT * FROM recenze_hry ORDER BY vytvoreno DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Napiš recenzi hry</h1>

<?php if ($chyba): ?>
    <div class="msg error"><?= $chyba ?></div>
<?php endif; ?>

<?php if ($zprava): ?>
    <div class="msg success"><?= $zprava ?></div>
<?php endif; ?>

<form method="post">
    <label>Jméno *</label>
    <input type="text" name="jmeno">

    <label>E-mail *</label>
    <input type="email" name="email">

    <label>Název hry *</label>
    <input type="text" name="nazev_hry">

    <label>Hodnocení *</label>
    <div class="rating">
        <?php for ($i = 1; $i <= 5; $i++): ?>
            <input type="radio" id="star<?= $i ?>" name="hodnoceni" value="<?= $i ?>">
            <label for="star<?= $i ?>"><?= $i ?></label>
        <?php endfor; ?>
    </div>

    <label>Text recenze *</label>
    <textarea name="text_recenze"></textarea>

    <button type="submit">Odeslat recenzi</button>
</form>

<h2>Poslední recenze</h2>

<?php
foreach ($recenze as $r) {
    include '../templates/review-item.php';
}

include '../templates/footer.php';
