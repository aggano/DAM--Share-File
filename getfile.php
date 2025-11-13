<?php
$dir = "uploads/";
$code = strtoupper($_GET["code"] ?? "");

//  Controlla che il codice sia presente
if (!$code) {
    die("❌ Codice mancante.");
}

//  Cerca un file che inizi con il codice
$files = glob($dir . $code . "_*");
if (empty($files)) {
    die("❌ Codice non valido o file già eliminato.");
}

$file = $files[0];
$meta = $file . ".meta";

//  Se manca il file considera il file scaduto
if (!file_exists($meta)) {
    if (file_exists($file)) unlink($file);
    die("⏰ Il file è scaduto e stato eliminato.");
}

//  Controlla il tempo di creazione (max 5 minuti)
$created = (int)file_get_contents($meta);
if (time() - $created > 300) {
    unlink($file);
    unlink($meta);
    die("⏰ Il file è scaduto e stato eliminato.");
}

// Invia il file al browser
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"" . basename($file) . "\"");
header("Content-Length: " . filesize($file));
flush();
readfile($file);

// Elimina subito dopo il download
unlink($file);
if (file_exists($meta)) unlink($meta);
exit;
?>
