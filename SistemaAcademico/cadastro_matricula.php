<!DOCTYPE html>

<html lang = "pt_br">

       <head>
	        
			   <meta charset="UTF-8">
	           <meta name="author" content="Wanderley Lopes Batista">    
               <meta name="viewport" content="width=device-width, initial-scale=1.0">  
			   
 			<title> Cadastro de Matricula </title>
			
			 <link rel="stylesheet" type="text/css" href="css/estilo.css">     
			   
			 <SCRIPT type="text/javascript" src="js/codigo.js">
			
		     </SCRIPT>
			
		</head>

    <body> 

        <h1>CADASTRO DE MATRICULA EM CURSO</h1><br>
        <hr>
        <p>Selecione o Aluno e o Curso&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp; &nbsp;</p>
		<br>
		<fieldset><legend>Matrícula:</legend><br>
		
		<form name = "formmatricula" method = "post" action= "enviar_matricula.php">
		
		<label for = "aluno"> Selecione o Aluno(a):</label>
		<select name="aluno" id="select">
		
<?php
require("conexao.php");

try {
    $pdo = new PDO("mysql:host=localhost; dbname=sis_academico; charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $consulta = $pdo->query("SELECT codigo, nome FROM aluno");
    
    while ($dados = $consulta->fetch(PDO::FETCH_ASSOC)) {
        echo "<option value='" . htmlspecialchars($dados['codigo'], ENT_QUOTES) . "'>" . htmlspecialchars($dados['nome'], ENT_QUOTES) . "</option>";
    }
} catch (PDOException $e) {
    echo "Erro ao conectar ao banco de dados: " . $e->getMessage();
}
?>
</select>

	   <br>
	   
		<label for = "curso"> Selecione o Curso:</label>
		<select name="curso" id="select">
		
<?php
require("conexao.php");

try {
    $pdo = new PDO("mysql:host=localhost; dbname=sis_academico; charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $consulta = $pdo->query("SELECT id_cursos, nome FROM cursos");
    
    while ($dados = $consulta->fetch(PDO::FETCH_ASSOC)) {
        echo "<option value='" . htmlspecialchars($dados['id_cursos'], ENT_QUOTES) . "'>" . htmlspecialchars($dados['nome'], ENT_QUOTES) . "</option>";
    }
} catch (PDOException $e) {
    echo "Erro ao conectar ao banco de dados: " . $e->getMessage();
}
?>
</select>

	   <br>
	   <br>
	   	   
      <button><a href="index.html">Retornar</a></button>   
      <input type="reset" value="Limpar" name="limpar">
	  <input type="submit" value="Enviar" name="enviar">
	  
	  </form>
	  
	  </fieldset>
	  
	  </body>
	  
	  </html>
	  
    

	 
	     
	   

			   