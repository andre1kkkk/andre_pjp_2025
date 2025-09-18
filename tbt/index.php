<?php
require __DIR__ . '/config.php';

$busca = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM alunos WHERE (:q = '' OR nome LIKE :like) ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':q' => "$busca", ':like' => "%$busca%"]);
$alunos = $stmt->fetchAll();
?>

<table border="3" cellpadding="5" cellspacing="0">
  <tr>
    <th>ID</th>
     <th>nome</th>
    <th>idade</th>
    <th>email</th>
     <th>criado em</th>
    <th>ações</th>
   
  </tr>
  

  <h1> aluno novo </h1>
<form action="receber.php" method="post">
        <label for="nome"><h1>Nome:</h1></label><br>
    
        <br><input type="text" id="nome" name="nome" required ><br><br>

        <label for="email"><h1>E-mail</h1></label><br>
        <br><input type="email" id="email" name="email" required > <br> <br>

        <label for="idade"><h1>Idade</h1></label>
        <br><input type="number" id="idade" name="idade" min="0" required ><br> <br>

        <button  >Enviar</button>
    </form>

    <?php foreach($alunos as $aluno): ?>
         <tr>
            <td><?= (int)$aluno['id'] ?></td>
            <td><?= h($aluno['nome']) ?></td>
            <td><?= (int)$aluno['idade'] ?></td>
            <td><?= h($aluno['email']) ?></td>
            <td><?= (int)$aluno['criado_em']?></td>
            <td><a href="5edit.php?id=<?= (int)$aluno['id'] ?>">Editar</a> |
                
</body>
</html> 
