<?php
require __DIR__.'/../config/connexion.php';
$numero=$_GET["numero"];
if (isset($numero))
    {
        
        $sql="SELECT  actif FROM tables_resto WHERE code=?   ";
        $stmt=mysqli_prepare($conn,$sql);
        mysqli_stmt_bind_param($stmt,"s",$numero);
        mysqli_stmt_execute($stmt);
        $resultat=mysqli_stmt_get_result($stmt);
        while($row=mysqli_fetch_assoc($resultat))
            {
                echo htmlspecialchars($row["actif"],ENT_QUOTES,"UTF-8");
            }
    }
?>