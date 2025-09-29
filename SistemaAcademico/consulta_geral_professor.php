<!DOCTYPE html>
<html lang="pt-br">
<head>
               <meta charset="UTF-8">
	           <meta name="author" content="Wanderley Lopes Batista">    
               <meta name="viewport" content="width=device-width, initial-scale=1.0">  
			   
    <title>Consulta Todos Professores</title>
	
    <link rel="stylesheet" type="text/css" href="css/estilo.css">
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
            <a href="consulta_letra_professor.php">CONSULTA PROFESSOR 1ª LETRA</a>
        </li>
        <li class="menu-item">
            <a href="editar_professor.php">EDITAR</a>
        </li>
        <li class="menu-item">
            <a href="excluir_professor.php">EXCLUIR</a>
        </li>
    </ul>
    <br>
    <div>
        <h2>Lista Geral de Professores</h2>
       
    <?php
require("conexao.php");

try {
    $pdo = new PDO("mysql:host=localhost;dbname=sis_academico", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $consulta = "SELECT * FROM professor";
    $stmt = $pdo->query($consulta);
	
	// Tabela para exibir os resultados 
	
    echo "<table>";
    echo "<tr>";
    echo "<th>CPF</th>";
    echo "<th>Nome</th>";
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
	echo "<th>Formação</th>";
	echo "<th>Titulação</th>";
	
    echo "</tr>";

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . $row['cpf'] . "</td>";
        echo "<td>" . $row['nome'] . "</td>";
        echo "<td>" . $row['data_nasc'] . "</td>";
        echo "<td>" . $row['sexo'] . "</td>";
        echo "<td>" . $row['cpf'] . "</td>";
        echo "<td>" . $row['endereco'] . "</td>";
        echo "<td>" . $row['complemento'] . "</td>";
        echo "<td>" . $row['cep'] . "</td>";
        echo "<td>" . $row['bairro'] . "</td>";
        echo "<td>" . $row['cidade'] . "</td>";
        echo "<td>" . $row['estado'] . "</td>";
        echo "<td>" . $row['telefone'] . "</td>";
	    echo "<td>" . $row['formacao'] . "</td>";
		echo "<td>" . $row['titulacao'] . "</td>";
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