<?php
include "config.php";

$result = $conn->query("SELECT * FROM paiements ORDER BY mois ASC");

while ($row = $result->fetch_assoc()) {
    echo "<p><strong>".$row['mois']."</strong> : ".$row['montant']." CFA — ".$row['nom']."</p>";
}
?>