<!DOCTYPE html>
<html lang="pt-br">
<head>
               <meta charset="UTF-8">
	           <meta name="author" content="Wanderley Lopes Batista">    
               <meta name="viewport" content="width=device-width, initial-scale=1.0">   
			   
    <title>Consulta e Editar Professor</title>
	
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
            <a href="consulta_geral_professor.php">CONSULTA GERAL</a>
        </li>
        <li class="menu-item">
            <a href="consulta_letra_professor.php">CONSULTA PROFESSOR 1ª LETRA</a>
        </li>
        <li class="menu-item">
            <a href="excluir_professor.php">EXCLUIR</a>
        </li>
    </ul>
    <br>
	 <h2>Editar Professor</h2>
	 <br>
    <form method="GET">
        <label for="codigo">Digite o CPF do professor:</label>
		<input type="text" id="customer['cpf']" name="cpf" placeholder="###.###.###-##" autocomplete="off"  oninput="mascara(this, 'cpf')"> <br>
		<button type="submit">Buscar e Editar</button>
    </form>
    <br>
    <hr>
    <br>
  <?php
require("conexao.php");

try {
    // Parte de busca
    if (isset($_GET['cpf'])) {
        $cpf = $_GET['cpf'];
        $cpfNumerico = preg_replace('/[^0-9]/', '', $cpf);

        if (!is_numeric($cpfNumerico) || strlen($cpfNumerico) !== 11) {
            echo "Digite um CPF válido.";
        } else {
            $consulta = "SELECT * FROM professor WHERE cpf = :cpf";
            $stmt = $conexao->prepare($consulta);
            $stmt->bindValue(':cpf', $cpf, PDO::PARAM_STR);
            $stmt->execute();
            $professor = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($professor) {
                echo "<form method='POST'>";
                echo "<input type='hidden' name='cpf' value='" . htmlspecialchars($professor['cpf']) . "'>";
                echo "Nome: <input type='text' name='nome' value='" . htmlspecialchars($professor['nome']) . "'><br>";
                echo "Data de Nascimento: <input type='date' name='data_nasc' value='" . htmlspecialchars($professor['data_nasc']) . "'><br>";
                echo "Sexo: <input type='text' name='sexo' value='" . htmlspecialchars($professor['sexo']) . "'><br>";
                echo "Endereço: <input type='text' name='endereco' value='" . htmlspecialchars($professor['endereco']) . "'><br>";
                echo "Complemento: <input type='text' name='complemento' value='" . htmlspecialchars($professor['complemento']) . "'><br>";
                echo "CEP: <input type='text' name='cep' value='" . htmlspecialchars($professor['cep']) . "'><br>";
                echo "Bairro: <input type='text' name='bairro' value='" . htmlspecialchars($professor['bairro']) . "'><br>";
                echo "Cidade: <input type='text' name='cidade' value='" . htmlspecialchars($professor['cidade']) . "'><br>";
                echo "Estado: <input type='text' name='estado' value='" . htmlspecialchars($professor['estado']) . "'><br>";
                echo "Telefone: <input type='text' name='telefone' value='" . htmlspecialchars($professor['telefone']) . "'><br>";
                echo "Formação: <input type='text' name='formacao' value='" . htmlspecialchars($professor['formacao']) . "'><br>";
                echo "Titulação: <input type='text' name='titulacao' value='" . htmlspecialchars($professor['titulacao']) . "'><br>";
                echo "<button type='submit' name='confirmar' value='editar'>Editar</button>";
                echo "<button type='submit' name='confirmar' value='cancelar'>Cancelar</button>";
                echo "</form>";
            } else {
                echo "Professor não encontrado.";
            }
        }
    }

    // Parte de atualização
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['confirmar']) && $_POST['confirmar'] === 'editar') {
            $cpf = $_POST['cpf'];
            $nome = $_POST['nome'];
            $data_nasc = $_POST['data_nasc'];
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

            $atualizacao = "UPDATE professor 
                            SET nome=:nome, data_nasc=:data_nasc, sexo=:sexo, endereco=:endereco, complemento=:complemento, 
                                cep=:cep, bairro=:bairro, cidade=:cidade, estado=:estado, telefone=:telefone, 
                                formacao=:formacao, titulacao=:titulacao 
                            WHERE cpf=:cpf";

            $stmt = $conexao->prepare($atualizacao);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':data_nasc', $data_nasc);
            $stmt->bindParam(':sexo', $sexo);
            $stmt->bindParam(':endereco', $endereco);
            $stmt->bindParam(':complemento', $complemento);
            $stmt->bindParam(':cep', $cep);
            $stmt->bindParam(':bairro', $bairro);
            $stmt->bindParam(':cidade', $cidade);
            $stmt->bindParam(':estado', $estado);
            $stmt->bindParam(':telefone', $telefone);
            $stmt->bindParam(':formacao', $formacao);
            $stmt->bindParam(':titulacao', $titulacao);
            $stmt->bindParam(':cpf', $cpf);

            if ($stmt->execute()) {
                echo "Professor atualizado com sucesso.";
            } else {
                echo "Erro ao atualizar professor: " . $stmt->errorInfo()[2];
            }
        } else {
            echo "Edição cancelada.";
        }
    }

} catch (PDOException $e) {
    echo "Erro na consulta: " . $e->getMessage();
}
?>

</body>
</html>
