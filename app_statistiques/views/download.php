<?php
session_start();

$date = date("d_m_y H_i");

/* 
 * on stocke les fichiers temporaires dans un dossier
 * qui contient l'id de session afin d'éviter 
 * l'écrasement des fichiers si plusieurs personnes
 * exportent en même temps
 */
mkdir('../export');
mkdir('../export/'.session_id());

$zip = new ZipArchive();
$zipFile = "../export/".session_id()."/export ".$date.".zip";

$fichierReservations = 'reservations '.$date.'.csv';
$fichierSalles = 'salles '.$date.'.csv';
$fichierEmployes = 'employes '.$date.'.csv';
$fichierActivites = 'activites '.$date.'.csv';

if ($zip->open($zipFile, ZipArchive::CREATE) === TRUE) {
    $zip->addFromString($fichierReservations, $reservations);
    $zip->addFromString($fichierSalles, $salles);
    $zip->addFromString($fichierEmployes, $employes);
    $zip->addFromString($fichierActivites, $activites);
    $zip->close();
}
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="'.basename($zipFile).'"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($zipFile));
readfile($zipFile);
unlink($zipFile);
rmdir("../export/".session_id());
exit;