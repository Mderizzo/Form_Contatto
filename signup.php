<?php
require 'db.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){

    //RECUPERO I DATI INSERITI NEL FORM
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hash della password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

     // Query sicura con prepared statement
    $stmt = $conn->prepare("INSERT INTO utenti (nome, email, password) VALUES (?, ?, ?)");//preparo la query ma i valori ce li passo dopo
    $stmt->bind_param("sss", $nome, $email, $hashedPassword);//passo realmente i parametri

      if ($stmt->execute()) {
        echo "<p class='errorText'>Registrazione avvenuta con successo!</p>";
    } else {
        echo "Errore: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

header("Location: index.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    
</body>
</html>

