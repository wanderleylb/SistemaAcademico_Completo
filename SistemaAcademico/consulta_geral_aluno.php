<!DOCTYPE html>
<html lang="pt-br">
<head>
               <meta charset="UTF-8">
	           <meta name="author" content="Wanderley Lopes Batista">    
               <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
			   
    <title>Consulta Todos Alunos</title>
	
    <link rel="stylesheet" type="text/css" href="css/estilo.css">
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
            <a href="consulta_letra_aluno.php">CONSULTA ALUNO 1ª LETRA</a>
        </li>
        <li class="menu-item">
            <a href="editar_aluno.php">EDITAR</a>
        </li>
        <li class="menu-item">
            <a href="excluir_aluno.php">EXCLUIR</a>
        </li>
    </ul>
    <br>
    <div>
        <h2>Lista Geral de Alunos</h2>
       
    <?php
// Inclui o arquivo de conexão com o banco de dados
require("conexao.php");

//: try "tentar". Início de um bloco try para capturar exceções.
try { 
    // Cria uma instância do PDO para se conectar ao banco de dados
    $pdo = new PDO("mysql:host=localhost;dbname=sis_academico", "root", "");
    // Define o atributo ERRMODE para ERRMODE_EXCEPTION, para lançar exceções em caso de erros SQL
	// Configura o modo de tratamento de erros para lançar exceções em caso de erros SQL.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta SQL para selecionar todos os registros da tabela "aluno".
	// Define uma consulta SQL para selecionar todos os registros da tabela "aluno".
    $consulta = "SELECT * FROM aluno";
    // Prepara a consulta e a executa, armazenando o resultado em $stmt.
    $stmt = $pdo->query($consulta);
	
    // Tabela HTML para exibir os resultados da consulta
    echo "<table>"; // Inicia a tag HTML para uma tabela
    echo "<tr>"; //Inicia uma linha de cabeçalho na tabela.
    echo "<th>Código</th>"; // Define as células de cabeçalho da tabela com os nomes das colunas da tabela.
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
    echo "</tr>";

    // Loop para percorrer os resultados da consulta e exibi-los na tabela
	// Recuperação do resultado da consulta como um array associativo
	// row linha
	// -> esse operador é conhecido informamente como SETA, o manual chama ele de T_OBJECT_OPERATOR serve para acessar
        // propriedades ou métodos de um objeto
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . $row['codigo'] . "</td>"; //Exibe o valor da coluna "codigo" na célula da tabela.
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
        echo "</tr>";
    }

    echo "</table>";

    // Fecha o cursor para liberação de recursos
    $stmt->closeCursor();
	//Início do bloco catch para capturar exceções do tipo PDOException.
    // } catch(PDOException $e) {: Inicia um bloco de código para lidar com exceções do tipo PDOException. 
    // Se ocorrer uma exceção, a mensagem de erro é exibida usando $e->getMessage() 	
	
} catch (PDOException $e) {
    // Trata erros de exceção, exibe uma mensagem de erro e encerra o script e encerra o script em caso de 
	//exceção.
	
    die("Erro na consulta: " . $e->getMessage());
}
?>
    </div>
</body>
</html>