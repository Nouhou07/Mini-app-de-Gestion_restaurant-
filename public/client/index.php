<?php
session_start();

require __DIR__.'/../../config/connexion.php';
$code=$_GET["numero"];
if(isset($code))
    {
        $sql="SELECT actif FROM tables_resto WHERE code=?";
        $stmt=mysqli_prepare($conn,$sql);
        mysqli_stmt_bind_param($stmt,"s" , $code);
        mysqli_stmt_execute($stmt);
        $result=mysqli_stmt_get_result($stmt);
        if($row=mysqli_fetch_assoc($result));
            {
                if($row["actif"]==1)
                    {
                        $_SESSION["code"]=$code;
                        $_SESSION["id"]=$row["id_table"];
                        $_SESSION["num_table"]=$row["num_table"];
                        header("Location: login.php");
                        exit;
                    }
                else
                    {
                        echo " Table non actif ";
                    }
            }

    }
else
    {
        echo "Erreur veuillez reprendre s'il vous plait ";
    }
?>