<!DOCTYPE html>

<html lang = "pt_br">

       <head>
	        
			   <meta charset="UTF-8">
	           <meta name="author" content="Wanderley Lopes Batista">    
               <meta name="viewport" content="width=device-width, initial-scale=1.0">  
			   
 			<title> Cadastro do Cursos </title>
			
			 <link rel="stylesheet" type="text/css" href="css/estilo.css">     
			   
			 <SCRIPT type="text/javascript" src="js/codigo.js">
			
		     </SCRIPT>
			
		</head>

    <body> 

        <h1>CADASTRO DE CURSO</h1><br>
        <hr>
        <p>Preencher dados do curso&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp; &nbsp; * campos obrigatórios;</p>
		<br>
		<fieldset><legend>Cadastro de Curso:</legend><br>
		
		<form name = "formcursos" method = "post" action= "enviar_curso.php" onsubmit= "return test_form()">
		
		<label for = "nome"> Nome:</label>
	   *<input type= "text"   id = "nome"  name = "nome" style = "widht:310px;"><br><br>
	   
	   <label for = "duracao">Duração:</label> &nbsp;&nbsp;&nbsp;&nbsp;
	   <input type = "text" id = "duracao" name = "duracao">meses<br>
	   
	   <label for = "professor" > Selecione o professor:</label>
	   
	    <!--      ---------------------------- -->
		
	   <select name="professor" id="select">
<?php
require("conexao.php");

try {
    $pdo = new PDO("mysql:host=localhost; dbname=sis_academico; charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $consulta = $pdo->query("SELECT cpf, nome FROM professor");
    
    while ($dados = $consulta->fetch(PDO::FETCH_ASSOC)) {
        echo "<option value='" . htmlspecialchars($dados['cpf'], ENT_QUOTES) . "'>" . htmlspecialchars($dados['nome'], ENT_QUOTES) . "</option>";
    }
} catch (PDOException $e) {
    echo "Erro ao conectar ao banco de dados: " . $e->getMessage();
}
?>
</select>

	   
	   <br>
	   
	   <label for="nivel">Nível:</label>
	   <select name="nivel" id="select">	  
	    <option value="">Selecione o nível do curso</option>
		<option value="técnico">Técnico</option>
		<option value="tecnólogo">Tecnólogo</option>
		<option value="bacharelado">Bacharelado</option>
		<option value="licenciatura">Licenciatura</option>
		<option value="especialização">Especialização</option>
	   </select>
	   <br>
	   
	   <label for="modalidade">Modalidade:</label>
	    
		<select name="modalidade" id="select">
		
        <option value="">Selecione a modalidade do curso</option>
		<option value="presencial">Presencial</option>
		<option value="à distância">À distância</option>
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
	  
    

	 
	     
	   

			   