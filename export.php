<?php
ob_start();
include 'c:/xampp/htdocs/mushroom/index.php';
$html = ob_get_clean();
file_put_contents('c:/xampp/htdocs/mushroom/index.html', $html);
echo "Exported index.html successfully (" . strlen($html) . " bytes).\n";
