<!DOCTYPE html>
<html lang="pt-br">
<head>
               <meta charset="UTF-8">
	           <meta name="author" content="Wanderley Lopes Batista">    
               <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
			   
    <title>Consulta Letra Aluno</title>
	
    <link rel="stylesheet" type="text/css" href="css/estilo.css" />     
</head>
<body>

<br>
<ul class="menu">
    <li class="menu-item">
        <a href="index.html">PÁGINA INICIAL</a>
    </li>
    <li class="menu-item">
        <a href="cadastro_aluno.html">CADASTRAR ALUNO</a>
    </li>
    <li class="menu-item">
        <a href="consulta_geral_aluno.php">CONSULTA GERAL ALUNO</a>
    </li>
    <li class="menu-item">
        <a href="editar_aluno.php">EDITAR</a>
    </li>
    <li class="menu-item">
        <a href="excluir_aluno.php">EXCLUIR</a>
    </li>
</ul>
<br>
<h2>Consultar Aluno</h2>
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
    // Obter valor da entrada do usuário$letra = isset($_POST['letra']) ? $_POST['letra'] : '';  // Usar em versões anteriores do php 7

	$letra = $_POST['letra'] ?? ''; // A partir da versão 7 do php
	
    // Verificar se a entrada não está vazia
    if ($letra !== '') {
        // Verificar se a entrada contém apenas uma letra
        if (ctype_alpha($letra) && strlen($letra) === 1) {
            // Consulta SQL para buscar alunos cujo nome começa com a letra inserida
            $consulta = "SELECT * FROM aluno WHERE nome LIKE :letra";
            
            // Preparar a consulta usando a conexão PDO
            $stmt = $conexao->prepare($consulta);
            
            // Vincular o valor da letra à consulta
            $stmt->bindValue(':letra', $letra . '%');
            
            // Executar a consulta
            $stmt->execute();

            // Obter os resultados
            $alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($alunos) {
                // Exibir a tabela com os resultados.
                echo "<table>";
                echo "<tr>";
                echo "<th>Código</th>";
                echo "<th>Nome do Aluno</th>";
                echo "<th>Data de Nascimento</th>";
                echo "<th>Sexo</th>";
                echo "<th>CPF</th>";
                echo "<th>Endereço</th>";
                echo "<th>Complemento</th>";
                echo "<th>CEP</th>";
                echo "<th>Bairro</th>";
                echo "<th>Cidade</th>";
                echo "<th>Estado</th>";
                echo "<th>Telefone</th>";
                echo "</tr>";

                foreach ($alunos as $aluno) {
                    echo "<tr>";
                    echo "<td>" . $aluno['codigo'] . "</td>";
                    echo "<td>" . $aluno['nome'] . "</td>";
                    echo "<td>" . $aluno['data_nasc'] . "</td>";
                    echo "<td>" . $aluno['sexo'] . "</td>";
                    echo "<td>" . $aluno['cpf'] . "</td>";
                    echo "<td>" . $aluno['endereco'] . "</td>";
                    echo "<td>" . $aluno['complemento'] . "</td>";
                    echo "<td>" . $aluno['cep'] . "</td>";
                    echo "<td>" . $aluno['bairro'] . "</td>";
                    echo "<td>" . $aluno['cidade'] . "</td>";
                    echo "<td>" . $aluno['estado'] . "</td>";
                    echo "<td>" . $aluno['telefone'] . "</td>";
                    echo "</tr>";
                }

                echo "</table>";
            } else {
                echo "Aluno não cadastrado!";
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
