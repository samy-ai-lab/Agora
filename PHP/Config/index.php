<?php
$config = require __DIR__ . "/config.php";
$titre = "Accueil";

$livres = [
  "Le Petit Prince" => "Saint-Exupéry",
  "1984" => "George Orwell",
  "Dune" => "Frank Herbert"
];

function afficherLivre($nom, $auteur) {
  echo "<li>" . $nom . " (" . $auteur . ")</li>";
}

require_once __DIR__ . "/header.php";
?>

<h1><?php echo $titre; ?></h1>
<p>Base de données : <?php echo $config["db"]; ?></p>

<ul>
  <?php
  foreach ($livres as $nom => $auteur) {
    afficherLivre($nom, $auteur);
  }
  ?>
</ul>

<?php
require_once __DIR__ . "/footer.php";
?>
