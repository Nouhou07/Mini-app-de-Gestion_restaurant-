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
    <link rel="stylesheet" href="../css/style.css/style.css?v=2" >
    <title>Document</title>
</head>
<body>
     <header class="barre">
        <h2 class="nom-resto">Chez [NOM]</h2>
        <span class="badge">Table T05</span>
    </header>
    <h1>Bienvenue</h1>
    <p class="aide">Dites-nous qui vous êtes pour suivre votre commande.</p>
    <form action="" method="POST">

     <div class="champ">
            <label for="nom">Nom complet</label>
            <input type="text" id="nom" name="nom" required>
     </div>
     <div class="numero">
            <label for="numero">Numero</label>
            <input type="tel" id="numero" name="numero" autocomplete="tel" required>
     </div>
     <input type="text" id="erreur" value="Erreur" placeholder="Ereur"  disabled>
     
    <section class="vide">
        
     </section>
    <button type="submit">Voir le menu</button>
    </form>
    <p class="note">Votre numéro sert uniquement à votre reçu.</p>
     
</body>
</html>