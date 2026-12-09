 <?php
session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom=trim($_POST["nom"]);
    $num=trim($_POST["numero"]);
    $_SESSION["nom"]=$nom;
    $_SESSION["numero"]=$num;
    header("Location: menu.php");
    exit;
}
  
 ?>
 
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
       <label for="nom">Nom complet</label>
       <input type="text" id="nom" name="nom" required>
       <label for="numero">Numero</label>
       <input type="tel" id="numero" name="numero" required>
    
    <button type="submit">Continuer</button>
    </form>
</body>
</html>