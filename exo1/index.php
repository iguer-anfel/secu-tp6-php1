<?php
//syntaxe php (slide 58)
// Tableau associatif (slide 64)
$etudiantsNote = [
    "JOHN"   => 9,
    "BOB"    => 15.5,
    "RAYANE" => 7,
    "ROSIE"  => 13
];

// Fonction (slide 71)
function estAdmissible($note) {
    return $note >= 10;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
        // Boucle foreach (slide 69)
        foreach ($etudiantsNote as $nom => $note) {
            // Condition if/else (slide 67)
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)";
            } else {
                $couleur = "rgb(251,173,173)";
            }
        ?>
        <tr class="row">
            <td class="etud"><?= $nom ?></td>
            <td class="note" style="background-color: <?= $couleur ?>;"><?= $note ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>