<!DOCTYPE html>
<html lang="pt-br">
<head>
               <meta charset="UTF-8">
	           <meta name="author" content="Wanderley Lopes Batista">    
               <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
			   
    <title>Consulta Todos Cursos</title>
	
    <link rel="stylesheet" type="text/css" href="css/estilo.css">
</head>

<body>
    <br>
    <ul class="menu">
        <li class="menu-item">
            <a href="index.html">PÁGINA INICIAL</a>
        </li>
        <li class="menu-item">
            <a href="cadastro_curso.php">CADASTRAR CURSO</a>
        </li>
        <li class="menu-item">
            <a href="consulta_letra_curso.php">CONSULTA CURSO 1ª LETRA</a>
        </li>
     </ul>
    <br>
    <div>
        <h2>Lista Geral de Cursos</h2>
       
    <?php
require("conexao.php");

try {
    $pdo = new PDO("mysql:host=localhost;dbname=sis_academico", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $consulta = "SELECT * FROM cursos";
    $stmt = $pdo->query($consulta);
	
	// Tabela para exibir os resultados 
	
    echo "<table>";
    echo "<tr>";
    echo "<th>ID</th>";
    echo "<th>Nome</th>";
    echo "<th>Duração (meses)</th>";
    echo "<th>Professor</th>";
    echo "<th>Nível</th>";
    echo "<th>Modalidade</th>";
    echo "</tr>";

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . $row['id_cursos'] . "</td>";
        echo "<td>" . $row['nome'] . "</td>";
        echo "<td>" . $row['duracao'] . "</td>";
        echo "<td>" . $row['professor'] . "</td>";
        echo "<td>" . $row['nivel'] . "</td>";
        echo "<td>" . $row['complemento'] . "</td>";
        echo "</tr>";
    }

    echo "</table>";

    $stmt->closeCursor(); // Fecha o cursor para liberação de recursos
} catch (PDOException $e) {
    die("Erro na consulta: " . $e->getMessage());
}
?>
    </div>

</body>

</html>