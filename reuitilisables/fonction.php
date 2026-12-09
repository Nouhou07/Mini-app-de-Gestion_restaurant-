<?php
function saisit($texte)
{
    return htmlspecialchars($texte , ENT_QUOTES , "UTF-8"); 
}
function prixformat($prix)
{
    return $prix. "FCFA"
}
?>