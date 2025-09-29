<!DOCTYPE html>

<html lang="pt-br">

<head>
               
			   <meta charset="UTF-8">
	           <meta name="author" content="Wanderley Lopes Batista">    
               <meta name="viewport" content="width=device-width, initial-scale=1.0">   
			   
	           <title>Cadastro de Cursos</title>
			   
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
        <a href="cadastro_curso.php">CADASTRAR CURSOS</a>
     </li>
	 
	 <li class="menu-item">
        <a href="consulta_geral_curso.php">CONSULTA GERAL DE CURSOS</a>
     </li>

     <li class="menu-item">
        <a href="consulta_letra_curso.php">CONSULTA  CURSO 1ª LETRA</a>
     </li>

     <li class="menu-item">
        <a href="excluir_curso.php">EXCLUIR</a>
    </li>
     
     </ul>
 
 <br>

<?php
// Utilizado Conexão com o banco de dados Mysql PHP versão 7.4.33 
// Conexão mysqli utilizando PHP 5.6.12 deve ser adaptada.

require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$nome = $_POST['nome'];
    $duracao = $_POST['duracao'];
    $professor = $_POST['professor'];
    $nivel = $_POST['nivel'];
    $modalidade = $_POST['modalidade'];
    
    


    try {
        // Preparar a consulta usando instrução preparada
        $inserir = $conexao->prepare("INSERT INTO cursos (nome, duracao, professor, nivel, complemento) 
                                 VALUES (:nome, :duracao, :professor, :nivel, :modalidade)");

        // bindValue(). Vincular parâmetros à instrução preparada.
		//Para realizar a definição do valor de um parâmetro.
		
       
		$inserir->bindValue(':nome', $nome);
        $inserir->bindValue(':duracao', $duracao);
        $inserir->bindValue(':professor', $professor);
        $inserir->bindValue(':nivel', $nivel);
        $inserir->bindValue(':modalidade', $modalidade);
       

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