<?php
$file = "notes.txt";
$message = "";


if (isset($_POST['add'])) {
    $note = trim($_POST['note']);

    if ($note != "") {
        $data = date("Y-m-d H:i:s");
        if (file_put_contents($file, "[$data] $note\n", FILE_APPEND)) {
            $message = "Dodano notatkę";
        } else {
            $message = "Błąd zapisu";
        }
    } else {
        $message = "Pusta notatka";
    }
}


if (isset($_POST['delete'])) {
    if (file_exists($file)) {
        file_put_contents($file, "");
        $message = "Usunięto wszystkie notatki";
    } else {
        $message = "Plik nie istnieje";
    }
}


$notes = [];
if (file_exists($file) && filesize($file) > 0) {
    $notes = file($file);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Notatki</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">
    <h1>System notatek</h1>

    <form method="POST">
        <textarea name="note" placeholder="Wpisz notatkę"></textarea>
        <button name="add">Dodaj</button>
    </form>

    <form method="POST">
        <button name="delete">Usuń wszystkie</button>
    </form>

    <p><?php echo $message; ?></p>

    <h2>Lista notatek</h2>

    <?php
    if (empty($notes)) {
        echo "Brak notatek";
    } else {
        $i = 1;
        foreach ($notes as $n) {
            echo "<div class='note'>" . $i . ". " . htmlspecialchars($n) . "</div>";
            $i++;
        }
    }
    ?>
</div>

</body>
</html>