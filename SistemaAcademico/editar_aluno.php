<!DOCTYPE html>
<html lang="pt-br">
<head>
               <meta charset="UTF-8">
	           <meta name="author" content="Wanderley Lopes Batista">    
               <meta name="viewport" content="width=device-width, initial-scale=1.0">  
			   
    <title>Consulta e Editar Aluno</title>
	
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
            <a href="consulta_geral_aluno.php">CONSULTA GERAL</a>
        </li>
        <li class="menu-item">
            <a href="consulta_letra_aluno.php">CONSULTA ALUNO 1ª LETRA</a>
        </li>
        <li class="menu-item">
            <a href="excluir_aluno.php">EXCLUIR</a>
        </li>
    </ul>
    <br>
	 <h2>Editar Aluno</h2>
	 <br>
    <form method="GET">
        <label for="codigo">Digite o código do aluno:</label>
        <input type="text" id="codigo" name="codigo">
        <button type="submit">Buscar e Editar</button>
    </form>
    <br>
    <hr>
    <br>
	
<?php
require_once("conexao.php");

try {
    $codigo = $_GET['codigo'] ?? '';

    if ($codigo !== '') {
        if (!is_numeric($codigo)) {
            echo "Digite somente números.";
        } else {
            $consulta = "SELECT * FROM aluno WHERE codigo = :codigo";
            $stmt = $conexao->prepare($consulta);
            $stmt->bindValue(':codigo', $codigo, PDO::PARAM_INT);
            $stmt->execute();

            $aluno = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($aluno) {
                echo "<table border='1'>";
                echo "<tr><th>Código</th><th>Nome</th><th>Data Nasc.</th><th>Sexo</th><th>CPF</th><th>Endereço</th><th>Complemento</th><th>CEP</th><th>Bairro</th><th>Cidade</th><th>Estado</th><th>Telefone</th></tr>";
                echo "<tr>
                        <td>{$aluno['codigo']}</td>
                        <td>{$aluno['nome']}</td>
                        <td>{$aluno['data_nasc']}</td>
                        <td>{$aluno['sexo']}</td>
                        <td>{$aluno['cpf']}</td>
                        <td>{$aluno['endereco']}</td>
                        <td>{$aluno['complemento']}</td>
                        <td>{$aluno['cep']}</td>
                        <td>{$aluno['bairro']}</td>
                        <td>{$aluno['cidade']}</td>
                        <td>{$aluno['estado']}</td>
                        <td>{$aluno['telefone']}</td>
                      </tr>";
                echo "</table>";

                // FORMULÁRIO COMPLETO
                echo "<form method='POST' action='editar_aluno.php'>";
                echo "<input type='hidden' name='codigo' value='{$aluno['codigo']}'>";

                echo "Nome: <input type='text' name='nome' value='{$aluno['nome']}'><br>";
                echo "Data Nasc.: <input type='date' name='data_nasc' value='{$aluno['data_nasc']}'><br>";
                echo "Sexo: <input type='text' name='sexo' value='{$aluno['sexo']}'><br>";
                echo "CPF: <input type='text' name='cpf' value='{$aluno['cpf']}'><br>";
                echo "Endereço: <input type='text' name='endereco' value='{$aluno['endereco']}'><br>";
                echo "Complemento: <input type='text' name='complemento' value='{$aluno['complemento']}'><br>";
                echo "CEP: <input type='text' name='cep' value='{$aluno['cep']}'><br>";
                echo "Bairro: <input type='text' name='bairro' value='{$aluno['bairro']}'><br>";
                echo "Cidade: <input type='text' name='cidade' value='{$aluno['cidade']}'><br>";
                echo "Estado: <input type='text' name='estado' value='{$aluno['estado']}'><br>";
                echo "Telefone: <input type='text' name='telefone' value='{$aluno['telefone']}'><br>";

                echo "<button type='submit' name='confirmar' value='editar'>Editar</button> ";
                echo "<button type='submit' name='confirmar' value='cancelar'>Cancelar</button>";
                echo "</form>";
            } else {
                echo "Aluno não encontrado.";
            }
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $codigoEditar = $_POST['codigo'];

        if ($_POST['confirmar'] === 'editar') {
            $nome = $_POST['nome'];
            $data_nasc = $_POST['data_nasc'];
            $sexo = $_POST['sexo'];
            $cpf = $_POST['cpf'];
            $endereco = $_POST['endereco'];
            $complemento = $_POST['complemento'];
            $cep = $_POST['cep'];
            $bairro = $_POST['bairro'];
            $cidade = $_POST['cidade'];
            $estado = $_POST['estado'];
            $telefone = $_POST['telefone'];

            $atualizacao = "UPDATE aluno 
                            SET nome = :nome, data_nasc = :data_nasc, sexo = :sexo, cpf = :cpf, 
                                endereco = :endereco, complemento = :complemento, cep = :cep, 
                                bairro = :bairro, cidade = :cidade, estado = :estado, telefone = :telefone 
                            WHERE codigo = :codigoEditar";

            $stmt = $conexao->prepare($atualizacao);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':data_nasc', $data_nasc);
            $stmt->bindParam(':sexo', $sexo);
            $stmt->bindParam(':cpf', $cpf);
            $stmt->bindParam(':endereco', $endereco);
            $stmt->bindParam(':complemento', $complemento);
            $stmt->bindParam(':cep', $cep);
            $stmt->bindParam(':bairro', $bairro);
            $stmt->bindParam(':cidade', $cidade);
            $stmt->bindParam(':estado', $estado);
            $stmt->bindParam(':telefone', $telefone);
            $stmt->bindParam(':codigoEditar', $codigoEditar, PDO::PARAM_INT);

            if ($stmt->execute()) {
                echo "Aluno atualizado com sucesso.";
            } else {
                echo "Erro ao atualizar aluno: " . $stmt->errorInfo()[2];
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
