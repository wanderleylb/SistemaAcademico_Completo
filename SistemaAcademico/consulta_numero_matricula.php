<!DOCTYPE html>
<html lang="pt-br">
<head>
               <meta charset="UTF-8">
	           <meta name="author" content="Wanderley Lopes Batista">    
               <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
			   
    <title>Consulta Código Matrícula</title>
	
    <link rel="stylesheet" type="text/css" href="css/estilo.css" />     
</head>
<body>

<br>
<ul class="menu">
    <li class="menu-item">
        <a href="index.html">PÁGINA INICIAL</a>
    </li>
    <li class="menu-item">
        <a href="cadastro_matricula.php">CADASTRAR MATRÍCULA</a>
    </li>
    <li class="menu-item">
        <a href="consulta_geral_matricula.php">CONSULTA GERAL MATRÍCULA</a>
    </li>
 </ul>
<br>
<h2>Consultar Matricula</h2>
<br>
<form method="POST">
    <label for="codigo">Digite o Código:</label>
    <input type="text" id="codigo" name="codigo">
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
	
	// $codigo = isset($_POST['codigo']) ? $_POST['codigo'] : '';  // Usar em versões anteriores do php 7
    $codigo = $_POST['codigo'] ?? ''; // A partir da versão 7 do php
	
    // Verificar se a entrada não está vazia
    if ($codigo !== '') {
        // Verificar se a entrada contém apenas números
        if (ctype_digit($codigo)) {
            // Consulta SQL para buscar matrículas com base no código
            $consulta = "SELECT matricula.id_matricula, aluno.nome AS nome_aluno, cursos.nome AS nome_curso
                         FROM matricula
                         JOIN aluno ON matricula.id_aluno = aluno.codigo
                         JOIN cursos ON matricula.id_cursos = cursos.id_cursos
                         WHERE matricula.id_matricula = :codigo";
            
            // Preparar a consulta usando a conexão PDO
            $stmt = $conexao->prepare($consulta);
            
            // Vincular o valor do código à consulta
            $stmt->bindValue(':codigo', $codigo);
            
            // Executar a consulta
            $stmt->execute();

            // Obter os resultados
            $matricula = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($matricula) {
                // Exibir os detalhes da matrícula encontrada.
                echo "<table>";
                echo "<tr>";
                echo "<th>ID Matrícula</th>";
                echo "<th>Nome do Aluno</th>";
                echo "<th>Nome do Curso</th>";
                echo "</tr>";

                echo "<tr>";
                echo "<td>" . $matricula['id_matricula'] . "</td>";
                echo "<td>" . $matricula['nome_aluno'] . "</td>";
                echo "<td>" . $matricula['nome_curso'] . "</td>";
                echo "</tr>";

                echo "</table>";
            } else {
                echo "Matrícula não encontrada!";
            }
        } else {
            echo "Digite um código válido (números).";
        }
    }
} catch (PDOException $e) {
    echo "Erro na consulta: " . $e->getMessage();
}
?>



</body>
</html>
