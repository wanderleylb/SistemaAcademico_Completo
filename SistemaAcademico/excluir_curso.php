<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Wanderley Lopes Batista">    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta e Excluir Curso</title>
    <link rel="stylesheet" type="text/css" href="css/estilo.css" />
</head>
<body>

<h2>Consulta e Exclusão de Cursos</h2>

<form method="POST">
    <label for="nome">Digite o nome do curso:</label>
    <input type="text" id="nome" name="nome" required>
    <input type="submit" value="Consultar">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=sis_academico;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Consulta sem o campo modalidade
        $consulta = "SELECT c.id_cursos, c.nome, c.duracao, c.nivel, c.complemento, p.nome as professor 
                     FROM cursos c
                     LEFT JOIN professor p ON c.professor = p.cpf
                     WHERE c.nome = :nome";

        $stmt = $pdo->prepare($consulta);
        $stmt->bindParam(':nome', $nome);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo "<h3>Resultado da consulta:</h3>";
            echo "<table border='1'>";
            echo "<tr><th>ID</th><th>Nome</th><th>Duração</th><th>Nível</th><th>Complemento</th><th>Professor</th><th>Ação</th></tr>";

            while ($valor = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>" . $valor['id_cursos'] . "</td>";
                echo "<td>" . $valor['nome'] . "</td>";
                echo "<td>" . $valor['duracao'] . "</td>";
                echo "<td>" . $valor['nivel'] . "</td>";
                echo "<td>" . $valor['complemento'] . "</td>";
                echo "<td>" . $valor['professor'] . "</td>";
                echo "<td>
                        <form method='POST' onsubmit='return confirm(\"Tem certeza que deseja excluir este curso?\");'>
                            <input type='hidden' name='id_cursos' value='" . $valor['id_cursos'] . "'>
                            <input type='submit' name='excluir' value='Excluir'>
                        </form>
                      </td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "<p>Nenhum curso encontrado com esse nome.</p>";
        }
    } catch (PDOException $e) {
        echo "Erro na consulta: " . $e->getMessage();
    }
}

// Exclusão do curso
if (isset($_POST['excluir'])) {
    $id_cursos = $_POST['id_cursos'];

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=sis_academico;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $delete = "DELETE FROM cursos WHERE id_cursos = :id_cursos";
        $stmt = $pdo->prepare($delete);
        $stmt->bindParam(':id_cursos', $id_cursos);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo "<p>Curso excluído com sucesso!</p>";
        } else {
            echo "<p>Erro ao excluir o curso.</p>";
        }
    } catch (PDOException $e) {
        echo "Erro na exclusão: " . $e->getMessage();
    }
}
?>

</body>
</html>
