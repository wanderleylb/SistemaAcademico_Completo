<!DOCTYPE html>
<html lang="pt-br">
<head>
               <meta charset="UTF-8">
	           <meta name="author" content="Wanderley Lopes Batista">    
               <meta name="viewport" content="width=device-width, initial-scale=1.0">
			   
    <title>Consulta Letra Curso</title>
	
    <link rel="stylesheet" type="text/css" href="css/estilo.css" />     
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
        <a href="consulta_geral_curso.php">CONSULTA GERAL CURSO</a>
    </li>
 </ul>
<br>
<h2>Consultar Curso</h2>
<br>
<form method="POST">
    <label for="letra">Digite uma letra:</label>
    <input type="text" id="letra" name="letra">
    <button type="submit">Buscar</button>
</form>
<br>
<hr>
<br>

<?php
// Incluir arquivo de conexão com o banco de dados
require("conexao.php");

try {
    // Obter valor da entrada do usuário
      // $letra = isset($_POST['letra']) ? $_POST['letra'] : '';  // Usar em versões anteriores do php 7
     $letra = $_POST['letra'] ?? ''; // A partir da versão 7 do php

    // Verificar se a entrada não está vazia
    if ($letra !== '') {
        // Verificar se a entrada contém apenas uma letra
        if (ctype_alpha($letra) && strlen($letra) === 1) {
            // Consulta SQL para buscar alunos cujo nome começa com a letra inserida
            $consulta = "SELECT * FROM cursos WHERE nome LIKE :letra";
            
            // Preparar a consulta usando a conexão PDO
            $stmt = $conexao->prepare($consulta);
            
            // Vincular o valor da letra à consulta
            $stmt->bindValue(':letra', $letra . '%');
            
            // Executar a consulta
            $stmt->execute();

            // Obter os resultados
            $cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($cursos) {
                // Exibir a tabela com os resultados.
                echo "<table>";
                echo "<tr>";
                echo "<th>ID</th>";
                echo "<th>Nome do Curso</th>";
                echo "<th>Duração</th>";
                echo "<th>Professor</th>";
                echo "<th>Nível</th>";
                echo "<th>Modalidade</th>";
                echo "</tr>";

                foreach ($cursos as $curso) {
                    echo "<tr>";
                    echo "<td>" . $curso['id_cursos'] . "</td>";
                    echo "<td>" . $curso['nome'] . "</td>";
                    echo "<td>" . $curso['duracao'] . "</td>";
                    echo "<td>" . $curso['professor'] . "</td>";
                    echo "<td>" . $curso['nivel'] . "</td>";
                    echo "<td>" . $curso['complemento'] . "</td>";
                    echo "</tr>";
                }

                echo "</table>";
            } else {
                echo " Curso não cadastrado!";
            }
        } else {
            echo "Digite exatamente uma letra.";
        }
    }
} catch (PDOException $e) {
    echo "Erro na consulta: " . $e->getMessage();
}

?>

</body>
</html>
