<!DOCTYPE html>
<html lang="pt-br">
<head>
               <meta charset="UTF-8">
	           <meta name="author" content="Wanderley Lopes Batista">    
               <meta name="viewport" content="width=device-width, initial-scale=1.0">  
			   
    <title>Consulta Letra Professor</title>
	
    <link rel="stylesheet" type="text/css" href="css/estilo.css" />     
</head>
<body>

<br>
<ul class="menu">
    <li class="menu-item">
        <a href="index.html">PÁGINA INICIAL</a>
    </li>
    <li class="menu-item">
        <a href="cadastro_professor.html">CADASTRAR PROFESSOR</a>
    </li>
    <li class="menu-item">
        <a href="consulta_geral_professor.php">CONSULTA GERAL PROFESSOR</a>
    </li>
    <li class="menu-item">
        <a href="excluir_professor.php">EXCLUIR</a>
    </li>
</ul>
<br>
<h2>Consultar Professor</h2>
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
            $consulta = "SELECT * FROM professor WHERE nome LIKE :letra";
            
            // Preparar a consulta usando a conexão PDO
            $stmt = $conexao->prepare($consulta);
            
            // Vincular o valor da letra à consulta
            $stmt->bindValue(':letra', $letra . '%');
            
            // Executar a consulta
            $stmt->execute();

            // Obter os resultados
            $professores = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($professores) {
                // Exibir a tabela com os resultados.
                echo "<table>";
                echo "<tr>";
                echo "<th>CPF</th>";
                echo "<th>Nome do Professor</th>";
                echo "<th>Data de Nascimento</th>";
                echo "<th>Sexo</th>";
                echo "<th>Endereço</th>";
                echo "<th>Complemento</th>";
                echo "<th>CEP</th>";
                echo "<th>Bairro</th>";
                echo "<th>Cidade</th>";
                echo "<th>Estado</th>";
                echo "<th>Telefone</th>";
				echo "<th>Formação</th>";
				echo "<th>Titulação</th>";
                echo "</tr>";

                foreach ($professores as $professor) {
                    echo "<tr>";
                    echo "<td>" . $professor['cpf'] . "</td>";
                    echo "<td>" . $professor['nome'] . "</td>";
                    echo "<td>" . $professor['data_nasc'] . "</td>";
                    echo "<td>" . $professor['sexo'] . "</td>";
                    echo "<td>" . $professor['endereco'] . "</td>";
                    echo "<td>" . $professor['complemento'] . "</td>";
                    echo "<td>" . $professor['cep'] . "</td>";
                    echo "<td>" . $professor['bairro'] . "</td>";
                    echo "<td>" . $professor['cidade'] . "</td>";
                    echo "<td>" . $professor['estado'] . "</td>";
                    echo "<td>" . $professor['telefone'] . "</td>";
					echo "<td>" . $professor['formacao'] . "</td>";
					echo "<td>" . $professor['titulacao'] . "</td>";
			        echo "</tr>";
                }

                echo "</table>";
            } else {
                echo "Professor não cadastrado!";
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
