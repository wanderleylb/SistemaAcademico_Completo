<!DOCTYPE html>
<html lang="pt-br">
<head>
               <meta charset="UTF-8">
	           <meta name="author" content="Wanderley Lopes Batista">    
               <meta name="viewport" content="width=device-width, initial-scale=1.0">
			   
    <title>Consulta e Exclusão de Aluno</title>
    <!-- Inclusão do arquivo de estilo externo -->
    <link rel="stylesheet" type="text/css" href="css/estilo.css" />
</head>
<body>
    <br>
    <ul class="menu">
        <!-- Menu de navegação -->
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
            <a href="consulta_letra_aluno.php">CONSULTA  ALUNO 1ª LETRA</a>
        </li>
        <li class="menu-item">
            <a href="editar_aluno.php">EDITAR</a>
        </li>
    </ul>
    <br>
    <h2>Excluir Aluno</h2>
    <br>
    <form method="GET">
        <!-- Formulário para inserir o código do aluno -->
        <label for="codigo">Digite o código do aluno:</label>
        <input type="text" id="codigo" name="codigo">
        <button type="submit">Buscar e Excluir</button>
    </form>
    <br>
    <hr>
    <br>

    <?php
    // Inclusão do arquivo de conexão com o banco de dados
    require("conexao.php");

    try {
        // Obter o código do aluno a ser buscado e excluído da URL
        $codigo = $_GET['codigo'] ?? '';

        if ($codigo !== '') {
            if (!is_numeric($codigo)) {
                echo "Digite somente números.";
            } else {
                // Consulta SQL para encontrar o aluno pelo código
                $consulta = "SELECT * FROM aluno WHERE codigo = :codigo";
                $stmt = $conexao->prepare($consulta);
                $stmt->bindParam(':codigo', $codigo, PDO::PARAM_INT);
                $stmt->execute();

                $aluno = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($aluno) {
                    // Exibição das informações do aluno em uma tabela
                    echo "<table>";
                    echo "<tr><th>Código</th><th>Nome do Aluno</th><th>Data de Nascimento</th><th>Sexo</th><th>CPF</th><th>Endereço</th><th>Complemento</th><th>CEP</th><th>Bairro</th><th>Cidade</th><th>Estado</th><th>Telefone</th></tr>";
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
                    echo "</table>";

                    // Formulário de confirmação de exclusão
                    echo "<form method='POST' action='excluir_aluno.php'>";
                    echo "<input type='hidden' name='codigo' value='" . $aluno['codigo'] . "'>";
                    echo "Tem certeza que deseja excluir o aluno \"" . $aluno['nome'] . "\"? ";
                    echo "<button type='submit' name='confirmar' value='sim'>Sim</button> ";
                    echo "<button type='submit' name='confirmar' value='nao'>Não</button>";
                    echo "</form>";
                } else {
                    echo "Aluno não encontrado.";
                }
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $codigoExcluir = $_POST['codigo'];

            // Verifica se o botão 'Sim' foi pressionado
            if ($_POST['confirmar'] === 'sim') {
                // Exclusão do aluno
                $exclusao = "DELETE FROM aluno WHERE codigo = :codigoExcluir";
                $stmt = $conexao->prepare($exclusao);
                $stmt->bindParam(':codigoExcluir', $codigoExcluir, PDO::PARAM_INT);

                if ($stmt->execute()) {
                    echo "Aluno excluído com sucesso.";
                } else {
                    echo "Erro ao excluir aluno: " . $stmt->errorInfo()[2];
                }
            } else {
                echo "Exclusão cancelada.";
            }
        }
    } catch (PDOException $e) {
        echo "Erro na consulta: " . $e->getMessage();
    }
    ?>
</body>
</html>