<html lang="pt-br">

<head>
               
			   <meta charset="UTF-8">
	           <meta name="author" content="Wanderley Lopes Batista">    
               <meta name="viewport" content="width=device-width, initial-scale=1.0">  
			   
	           <title>Cadastro de Professor</title>
			   
			   <link rel="stylesheet" type="text/css" href="css/estilo.css" />     
			       
	           
</head>

<body>

<!--Menus e Submenus.  Caso ocorra erro no Google Chrome, limpar cache -->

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
        <a href="consulta_letra_professor.php">CONSULTA  PROFESSOR 1ª LETRA</a>
     </li>

     <li class="menu-item">
     <a href="editar_professor.php">EDITAR</a>
     </li>
	
	<li class="menu-item">
        <a href="excluir_professor.php">EXCLUIR</a>
    </li>
     
     </ul>
 
 <br>

<?php
// Utilizado Conexão com o banco de dados Mysql PHP versão 7.4.33 
// Conexão mysqli utilizando PHP 5.6.12 deve ser adaptada.

require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$cpf = $_POST['cpf'];
    $nome = $_POST['professor'];
    $data_nasc = $_POST['data'];
    $sexo = $_POST['sexo'];
    $endereco = $_POST['endereco'];
    $complemento = $_POST['complemento'];
    $cep = $_POST['cep'];
    $bairro = $_POST['bairro'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $telefone = $_POST['telefone'];
	$formacao = $_POST['formacao'];
	$titulacao = $_POST['titulacao'];
    


    try {
        // Preparar a consulta usando instrução preparada
        $inserir = $conexao->prepare("INSERT INTO professor (cpf, nome, data_nasc, sexo, endereco, complemento, cep, bairro, cidade, estado, telefone, formacao, titulacao) 
                                 VALUES (:cpf, :nome, :data_nasc, :sexo, :endereco, :complemento, :cep, :bairro, :cidade, :estado, :telefone, :formacao, :titulacao)");

        // bindValue(). Vincular parâmetros à instrução preparada.
		//Para realizar a definição do valor de um parâmetro.
		
        $inserir->bindValue(':cpf', $cpf);
		$inserir->bindValue(':nome', $nome);
        $inserir->bindValue(':data_nasc', $data_nasc);
        $inserir->bindValue(':sexo', $sexo);
        $inserir->bindValue(':endereco', $endereco);
        $inserir->bindValue(':complemento', $complemento);
        $inserir->bindValue(':cep', $cep);
        $inserir->bindValue(':bairro', $bairro);
        $inserir->bindValue(':cidade', $cidade);
        $inserir->bindValue(':estado', $estado);
        $inserir->bindValue(':telefone', $telefone);
		$inserir->bindValue(':formacao', $formacao);
        $inserir->bindValue(':titulacao', $titulacao);

        // Executar a consulta
        if ($inserir->execute()) {
            echo "Dados inseridos no Banco de Dados com sucesso!<br />";
        } else {
            echo "Erro ao inserir os dados: " . $inserir->errorInfo()[2];
        }

        // Fechar a instrução preparada
        $inserir = null;
    } catch(PDOException $e) {
        echo "Erro ao inserir os dados: " . $e->getMessage();
    }
}

// Fechar a conexão
$conexao = null;
?>

</body>

</html>