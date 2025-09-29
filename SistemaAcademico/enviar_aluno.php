<!DOCTYPE html>

<html lang="pt-br">

<head>
               
		       <meta charset="UTF-8">
	           <meta name="author" content="Wanderley Lopes Batista">    
               <meta name="viewport" content="width=device-width, initial-scale=1.0">     
			   
	           <title>Cadastro de Aluno</title>
			   
			   <link rel="stylesheet" type="text/css" href="css/estilo.css" />     
			       
	           <title>Cadastro de Aluno</title>
</head>

<body>

<!--Menus e Submenus.  Caso ocorra erro no Google Chrome, limpar cache -->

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
        <a href="consulta_letra_aluno.php">CONSULTA  ALUNO 1ª LETRA</a>
     </li>

     <li class="menu-item">
     <a href="editar_aluno.php">EDITAR</a>
     </li>
	
	<li class="menu-item">
        <a href="excluir_aluno.php">EXCLUIR</a>
    </li>
     
     </ul>
 
 <br>

<?php
// Utilizado Conexão com o banco de dados Mysql PHP versão 7.4.33 
// Conexão mysqli utilizando PHP 5.6.12 deve ser adaptada.

// require_once 'conexao.php';: Este comando inclui o arquivo 'conexao.php',
// que contém o código para estabelecer a conexão com o banco de dados.
// É importante incluir esse arquivo para ter acesso à conexão com o banco de dados.
require_once 'conexao.php';

// if ($_SERVER["REQUEST_METHOD"] == "POST") {: Verifica se a requisição foi feita 
// usando o método POST. Isso é importante porque o código trata apenas solicitações POST, 
// que normalmente são usadas para enviar dados de formulário.

// o código obtém os valores dos campos do formulário enviados via POST e atribui esses 
//valores a variáveis.

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['aluno'];
    $data_nasc = $_POST['data'];
    $sexo = $_POST['sexo'];
    $cpf = $_POST['cpf'];
    $endereco = $_POST['endereco'];
    $complemento = $_POST['complemento'];
    $cep = $_POST['cep'];
    $bairro = $_POST['bairro'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $telefone = $_POST['telefone'];

    // o código começa a usar uma ESTRUTURA TRY... CATCH para lidar com exceções.
	// TRY {: Inicia um bloco de código onde exceções podem ocorrer.  try - TENTAR.
	try { 
        // Preparar a consulta usando INSTRUÇÕES PREPARADAS.
		
		// O código prepara uma consulta SQL parametrizada para inserir os dados do formulário na tabela 'aluno' do banco de dados. 
		//Isso é uma prática recomendada para evitar ATAQUE DE INJEÇÃO SQL. 
		
		// Um ATAQUE DE INJEÇÃO SQL usa código SQL mal-intencionado para manipulação de um banco de dados de back-end
        // a fim de acessar informações privadas. As informações podem incluir dados confidenciais de empresas, 
		// listas de usuários ou detalhes de clientes.
		
		
		
		// -> esse operador é conhecido informamente como SETA, o manual chama ele de T_OBJECT_OPERATOR serve para acessar
        // propriedades ou métodos de um objeto
        $inserir = $conexao->prepare("INSERT INTO aluno (nome, data_nasc, sexo, cpf, endereco, complemento, cep, bairro, cidade, estado, telefone) 
                                 VALUES (:nome, :data_nasc, :sexo, :cpf, :endereco, :complemento, :cep, :bairro, :cidade, :estado, :telefone)");

        // Vincular parâmetros à instrução preparada.
		
		//Cada valor é vinculado a um marcador de posição na consulta SQL usando o método bindValue().
		
		// bindValue(). Para realizar a definição do valor de um parâmetro, esse método pode receber como argumento tanto uma 
		// referência como um valor direto.
        $inserir->bindValue(':nome', $nome);
        $inserir->bindValue(':data_nasc', $data_nasc);
        $inserir->bindValue(':sexo', $sexo);
        $inserir->bindValue(':cpf', $cpf);
        $inserir->bindValue(':endereco', $endereco);
        $inserir->bindValue(':complemento', $complemento);
        $inserir->bindValue(':cep', $cep);
        $inserir->bindValue(':bairro', $bairro);
        $inserir->bindValue(':cidade', $cidade);
        $inserir->bindValue(':estado', $estado);
        $inserir->bindValue(':telefone', $telefone);

        // Executar a consulta
		// A consulta preparada é executada usando o método execute();
	    if ($inserir->execute()) {
		// Se a inserção for bem-sucedida, ele exibirá uma mensagem de sucesso.
            echo "Dados inseridos no Banco de Dados com sucesso!<br />";
        } else {
		//Caso contrário, exibirá uma mensagem de erro com detalhes obtidos usando $inserir->errorInfo()[2]	
		
		// [0] Elemento de erro: SQLSTATE error code (a five characters alphanumeric identifier defined in the
        // ANSI SQL standard).
		// [2] Elemento de erro: Driver-specific error message.
		// [1] Elemento de erro: Driver-specific erro message.
            echo "Erro ao inserir os dados: " . $inserir->errorInfo()[2];
        }

        // Fechar a instrução preparada
		// A variável $inserir é definida como null para liberar os recursos associados à consulta preparada.
        $inserir = null;
		
		// } catch(PDOException $e) {: Inicia um bloco de código para lidar com exceções do tipo PDOException. 
		// Se ocorrer uma exceção, a mensagem de erro é exibida usando $e->getMessage() 
    } catch(PDOException $e) {
        echo "Erro ao inserir os dados: " . $e->getMessage();
    }
}

// Fechar a conexão
// Após o bloco catch, o código fecha a conexão com o banco de dados definindo a variável $conexao como null.
// Isso é uma prática recomendada para liberar recursos e encerrar a conexão.
$conexao = null;
?>

</body>

</html>