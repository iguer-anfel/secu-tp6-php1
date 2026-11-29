<?php
//syntaxe php (slide 58)
// Tableau associatif de tableaux (slide 64)
$serveurs = [
    "api-01"   => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02"   => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01"   => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02"   => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"]
];

// Fonction avec retour (slide 71)  opérateurs (slide 66)
function calculerScore($cpu, $ram) {
    return 100 - ($cpu + $ram) / 2;
}

// Fonction (slide 71) opérateur logique (slide 66)
function estCritique($cpu, $ram) {
    return $cpu > 85 || $ram > 90;
}

// Variables pour le résumé(slide 60 a 62)
$totalOnline = 0;
$sommeScores = 0;
$nbServeurs = 0;
$meilleurNom = "";
$meilleurScore = -1;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>État</th>
        </tr>
        <?php
        // Boucle foreach (slide 69)
        foreach ($serveurs as $nom => $s) {
            $score = calculerScore($s["cpu"], $s["ram"]);

            // Conditions if/else (slide 67) : status en texte et compteur online
            if ($s["status"] == "1") {
                $statusTexte = "online";
                $totalOnline++;
            } else {
                $statusTexte = "offline";
            }

            // Condition  (slide 67) 
            if (estCritique($s["cpu"], $s["ram"])) {
                $etat = "CRITIQUE";
            } elseif ($score >= 50) {
                $etat = "OK";
            } else {
                $etat = "ATTENTION";
            }

            // Condition (slide 67) 
            if ($s["status"] == "0") {
                $couleur = "rgb(200,200,200)";
            } elseif ($etat == "CRITIQUE") {
                $couleur = "rgb(255,180,180)";
            } elseif ($score >= 50) {
                $couleur = "rgb(180,255,180)";
            } else {
                $couleur = "rgb(255,220,150)";
            }

            //operateur(slide 66)
            $sommeScores += $score;
            $nbServeurs++;
            //condition (slide 67)
            if ($score > $meilleurScore) {
                $meilleurScore = $score;
                $meilleurNom = $nom;
            }
        ?>
        <tr class="row" style="background-color: <?= $couleur ?>;">
            <td class="serveur"><?= $nom ?></td>
            <td class="cpu"><?= $s["cpu"] ?></td>
            <td class="ram"><?= $s["ram"] ?></td>
            <td class="status"><?= $statusTexte ?></td>
            <td class="score"><?= $score ?></td>
            <td class="etat"><?= $etat ?></td>
        </tr>
        <?php } ?>
    </table>

    <h3>Résumé</h3>
    <p>Serveurs online: <span id="total_online_servers"><?= $totalOnline ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?= $sommeScores / $nbServeurs ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?= $meilleurNom ?> (<?= $meilleurScore ?>)</span></p>
</body>
</html>