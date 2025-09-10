<?php
// Primeiros passos
date_default_timezone_set('America/sao_paulo');
$mensagem = "Olá, Meu nome é andré!";
$data = date('d/m/y H:i');

?>
<!doctype html>
<html lang="pt-br">
<meta charset="utf-8">
<title>Aula 1</title>
<body>
  <h1><?= htmlspecialchars($mensagem) ?></h1>
  <p>Agora: <?= $data ?></p>
  <p><a href="?info=1">Ver phpinfo (local)</a></p>
   
  <?php if (isset($_GET['info'])) phpinfo(); ?>
</body>
</html>