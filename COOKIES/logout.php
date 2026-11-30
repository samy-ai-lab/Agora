<?php
session_start();
$_SESSION = [];
session_destroy();
?>
<p>Session détruite.</p>
<a href="index.php">Retour</a>