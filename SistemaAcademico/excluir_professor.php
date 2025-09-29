<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Wanderley Lopes Batista"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta e Exclusão de Professor</title>
    <link rel="stylesheet" type="text/css" href="css/estilo.css" />
</head>
<body>
    <br>
    <ul class="menu">
        <li class="menu-item"><a href="index.html">PÁGINA INICIAL</a></li>
        <li class="menu-item"><a href="cadastro_professor.html">CADASTRAR PROFESSOR</a></li>
        <li class="menu-item"><a href="consulta_geral_professor.php">CONSULTA GERAL</a></li>
        <li class="menu-item"><a href="consulta_letra_professor.php">CONSULTA PROFESSOR 1ª LETRA</a></li>
        <li class="menu-item"><a href="editar_professor.php">EDITAR PROFESSOR</a></li>
    </ul>
    <br>
    <h2>Excluir Professor</h2>
    <br>

    <form method="GET">
        <label for="cpf">Digite o CPF do professor:</label>
        <input type="text" id="cpf" name="cpf">
        <button type="submit">Buscar e Excluir</button>
    </form>
    <br>
    <hr>
    <br>

    <?php
    require("conexao.php");

    try {
        $cpf = $_GET['cpf'] ?? '';

        if ($cpf !== '') {
            // Consulta pelo CPF exatamente como informado (aceita máscara)
            $consulta = "SELECT * FROM professor WHERE cpf = :cpf";
            $stmt = $conexao->prepare($consulta);
            $stmt->bindParam(':cpf', $cpf, PDO::PARAM_STR);
            $stmt->execute();

            $professor = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($professor) {
                $valor = fn($campo) => htmlspecialchars($professor[$campo] ?? '');

                echo "<table>";
                echo "<tr><th>CPF</th><th>Nome</th><th>Data Nasc.</th><th>Sexo</th><th>Endereço</th><th>Comp.</th><th>CEP</th><th>Bairro</th><th>Cidade</th><th>Estado</th><th>Telefone</th><th>Formação</th><th>Titulação</th></tr>";
                echo "<tr>";
                echo "<td>" . $valor('cpf') . "</td>";
                echo "<td>" . $valor('nome') . "</td>";
                echo "<td>" . $valor('data_nasc') . "</td>";
                echo "<td>" . $valor('sexo') . "</td>";
                echo "<td>" . $valor('endereco') . "</td>";
                echo "<td>" . $valor('complemento') . "</td>";
                echo "<td>" . $valor('cep') . "</td>";
                echo "<td>" . $valor('bairro') . "</td>";
                echo "<td>" . $valor('cidade') . "</td>";
                echo "<td>" . $valor('estado') . "</td>";
                echo "<td>" . $valor('telefone') . "</td>";
                echo "<td>" . $valor('formacao') . "</td>";
                echo "<td>" . $valor('titulacao') . "</td>";
                echo "</tr>";
                echo "</table>";

                // Formulário de confirmação
                echo "<form method='POST' action='excluir_professor.php'>";
                echo "<input type='hidden' name='cpf' value='" . $valor('cpf') . "'>";
                echo "Tem certeza que deseja excluir o professor \"" . $valor('nome') . "\"? ";
                echo "<button type='submit' name='confirmar' value='sim'>Sim</button> ";
                echo "<button type='submit' name='confirmar' value='nao'>Não</button>";
                echo "</form>";
            } else {
                echo "Professor não encontrado.";
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cpfExcluir = $_POST['cpf'] ?? '';

            if ($_POST['confirmar'] === 'sim') {
                $exclusao = "DELETE FROM professor WHERE cpf = :cpfExcluir";
                $stmt = $conexao->prepare($exclusao);
                $stmt->bindParam(':cpfExcluir', $cpfExcluir, PDO::PARAM_STR);

                if ($stmt->execute()) {
                    echo "Professor excluído com sucesso.";
                } else {
                    echo "Erro ao excluir professor: " . $stmt->errorInfo()[2];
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
