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
            <a href="cadastro_matricula.php">CADASTRAR MATRICULA</a>
        </li>
        <li class="menu-item">
            <a href="consulta_numero_matricula.php">CONSULTA MATRICULA PELO CÓDIGO</a>
        </li>
    </ul>
    <br>
    <div>
        <h2>Lista Geral de Matrículas</h2>
       
    <?php
    // Inclui o arquivo de conexão com o banco de dados
    require("conexao.php");

    try {
        // Cria uma instância do PDO para se conectar ao banco de dados
        $pdo = new PDO("mysql:host=localhost;dbname=sis_academico", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Consulta SQL para recuperar dados da tabela matricula e relacionar com as tabelas aluno e cursos
        $consulta = "SELECT matricula.id_matricula, aluno.nome AS nome_aluno, cursos.nome AS nome_curso
                     FROM matricula
                     JOIN aluno ON matricula.id_aluno = aluno.codigo
                     JOIN cursos ON matricula.id_cursos = cursos.id_cursos";
        $stmt = $pdo->query($consulta);
        
        // Tabela para exibir os resultados
        echo "<table>";
        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>Aluno</th>";
        echo "<th>Curso</th>";
        echo "</tr>";

        // Loop para percorrer os resultados da consulta e exibi-los na tabela
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $row['id_matricula'] . "</td>";
            echo "<td>" . $row['nome_aluno'] . "</td>";
            echo "<td>" . $row['nome_curso'] . "</td>";
            echo "</tr>";
        }

        echo "</table>";

        // Fecha o cursor para liberação de recursos
        $stmt->closeCursor();
    } catch (PDOException $e) {
        die("Erro na consulta: " . $e->getMessage());
    }
    ?>
    </div>
</body>
</html>
