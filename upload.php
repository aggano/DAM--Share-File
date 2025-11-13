<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["file"])) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

    $code = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 6);
    $fileName = basename($_FILES["file"]["name"]);
    $filePath = $targetDir . $code . "_" . $fileName;

    if (move_uploaded_file($_FILES["file"]["tmp_name"], $filePath)) {
        file_put_contents($filePath . ".meta", time());
        echo "<!DOCTYPE html>
        <html lang='it'><head><meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>DAM - File caricato</title>
        <style>
          body {font-family: 'Segoe UI', Arial; background: linear-gradient(135deg,#007bff,#6610f2);
                color:white; display:flex;flex-direction:column;align-items:center;justify-content:center;
                height:100vh;margin:0;text-align:center;}
          .card{background:white;color:#333;padding:30px;border-radius:20px;box-shadow:0 8px 20px rgba(0,0,0,0.2);width:90%;max-width:400px;}
          .code{font-size:1.6rem;font-weight:bold;color:#007bff;}
          a{display:inline-block;margin-top:20px;color:#007bff;text-decoration:none;font-weight:bold;}
          a:hover{text-decoration:underline;}
        </style></head><body>
        <div class='card'>
          <h2>✅ File caricato con successo!</h2>
          <p>Codice stanza:</p>
          <div class='code'>$code</div>
          <p>Il file sarà eliminato automaticamente tra 5 minuti.</p>
          <a href='download.html'>Vai al download ⬇️</a>
        </div></body></html>";
        exit;
    } else {
        echo "Errore durante il caricamento.";
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DAM - Carica file</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
      background: linear-gradient(135deg, #007bff, #6610f2);
      color: white;
      text-align: center;
    }
    .card {
      background: white;
      color: #333;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      width: 90%;
      max-width: 400px;
    }
    h2 { margin-bottom: 20px; color: #007bff; }
    input[type="file"] {
      margin: 15px 0;
      width: 100%;
      border: 2px dashed #007bff;
      padding: 15px;
      border-radius: 10px;
      background-color: #f8f9fa;
      transition: background 0.3s;
    }
    input[type="file"]:hover { background-color: #e9ecef; }
    button {
      background: #007bff;
      color: white;
      padding: 12px 25px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      font-weight: bold;
      font-size: 1em;
      width: 100%;
      transition: background 0.3s, transform 0.2s;
    }
    button:hover { background: #0056b3; transform: scale(1.03); }
    a { margin-top: 20px; display: inline-block; color: white; text-decoration: none; font-weight: bold; }
  </style>
</head>
<body>
  <div class="card">
    <form method="POST" enctype="multipart/form-data">
      <h2>📤 Carica un file</h2>
      <input type="file" name="file" required>
      <button type="submit">Carica</button>
    </form>
  </div>
  <a href="index.html">⬅️ Torna alla home</a>
</body>
</html>
