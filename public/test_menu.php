<?php
require __DIR__.'/../config/connexion.php';


$sql= "SELECT p.nom , p.description , g.nom_cat FROM plats AS p INNER JOIN categories AS g ON p.categorie_id=g.id_cat  "; 
$result=mysqli_query($conn , $sql)  ;
// $stmt=mysqli_prepare($conn,)
      ?><table>
           <th> 
                <td>NOM</td>
                <td>description</td>
                <td>categories</td>
            </th><?php 
    while($row=mysqli_fetch_assoc($result))
        {
            ?> <tr>
                 <td> <?php echo htmlspecialchars($row["nom"] , ENT_QUOTES , "UTF-8"); ?> </td>
                 <td> <?php echo htmlspecialchars($row["description"] , ENT_QUOTES , "UTF-8") ; ?></td>
                 <td> <?php echo htmlspecialchars($row["nom_cat"] , ENT_QUOTES , "UTF-8"); ?></td>
             </tr>
               
       <?php } ?>
       </table>

    
