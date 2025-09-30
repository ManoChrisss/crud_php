<?php

// Funções e comandos importantes usados neste CRUD:
//
// isset($var)         -> Verifica se a variável foi definida e não é null.
// trim($str)          -> Remove espaços em branco do início e fim da string.
// file($arquivo)      -> Lê todas as linhas de um arquivo e retorna um array.
// file_put_contents   -> Escreve dados em um arquivo.
// json_encode($array) -> Converte um array em uma string JSON.
// json_decode($str)   -> Converte uma string JSON em array.
// unset($array[$i])   -> Remove o elemento de índice $i do array.
// implode($sep, $arr) -> Junta os elementos do array em uma string, separados por $sep.
// header('Location: ...') -> Redireciona o navegador para evitar duplicação de dados ao atualizar.
// PHP_EOL             -> Quebra de linha padrão do sistema operacional.
// $_SERVER['REQUEST_METHOD'] -> Informa se a requisição é GET ou POST.
// $_POST / $_GET      -> Arrays que recebem dados enviados pelo formulário ou pela URL.
// htmlspecialchars($str) -> Escapa caracteres especiais para evitar XSS em saídas HTML.
//
// No CRUD:
// - Adiciona livros salvando cada um como uma linha JSON no arquivo.
// - Apaga livros removendo a linha correspondente do array e regravando o arquivo.
// - Evita duplicação ao atualizar a página com redirecionamento após POST.
// - Mostra todos os livros cadastrados em uma tabela.

$caminho_livros = 'livros.txt';

// Detecta se está editando
$livro_editar = null;
$indice_editar = null;
if (isset($_GET['editar'])) {
    $indice_editar = (int)$_GET['editar'];
    $linhas = file($caminho_livros, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (isset($linhas[$indice_editar])) {
        $livro_editar = json_decode($linhas[$indice_editar], true);
    }
}

/// Processa edição
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['indice_editar'])) {
    $indice = (int)$_POST['indice_editar'];
    $titulo = trim($_POST['titulo']);
    $autor = trim($_POST['autor']);

    $linhas = file($caminho_livros, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (isset($linhas[$indice])) {
        $livro = ['titulo' => $titulo, 'autor' => $autor];
        $linhas[$indice] = json_encode($livro);
        file_put_contents($caminho_livros, implode(PHP_EOL, $linhas) . PHP_EOL);
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

//processa cadastro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $autor = trim($_POST['autor']);

    if ($titulo && $autor) {
        $livro = ['titulo' => $titulo, 'autor' => $autor];
        file_put_contents($caminho_livros, json_encode($livro) . PHP_EOL, FILE_APPEND);
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// apaga livro
if (isset($_GET['apagar'])) {
    $indice = (int)$_GET['apagar'];

    if (file_exists($caminho_livros)) {
        $linhas = file($caminho_livros, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (isset($linhas[$indice])) {
            unset($linhas[$indice]);
            file_put_contents($caminho_livros, implode(PHP_EOL, $linhas) . PHP_EOL);
        }
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}



?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD de Livros</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #d8d8d8ff;
        }

        form {
            margin-bottom: 20px;
        }

        input[type="text"] {
            padding: 6px;
            margin-right: 10px;
        }

        button {
            padding: 6px 12px;
        }
    </style>
</head>

<body style="border: 1px solid #000 ; padding: 10px;">
    <h1>CRUD de Livros</h1>
    <?php if ($livro_editar): ?>
        <form method="post">
            <input type="hidden" name="indice_editar" value="<?= $indice_editar ?>">
            <input type="text" name="titulo" value="<?= htmlspecialchars($livro_editar['titulo']) ?>" required>
            <input type="text" name="autor" value="<?= htmlspecialchars($livro_editar['autor']) ?>" required>
            <button type="submit">Salvar Alterações</button>
            <button type="button" onclick="window.location='index.php'">Cancelar</button>
        </form>
    <?php else: ?>
        <form method="post">
            <input type="text" name="titulo" placeholder="Título" required>
            <input type="text" name="autor" placeholder="Autor" required>
            <button type="submit">Adicionar Livro</button>
        </form>
    <?php endif; ?>
    <table>
        <thead>
            <tr>
                <th>Título</th>
                <th>Autor</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php

            if (file_exists($caminho_livros)) {
                $linhas = file($caminho_livros, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($linhas as $indice => $linha) {
                    $livro = json_decode($linha, true);
                    echo "<tr>
                                <td>{$livro['titulo']}</td>
                                <td>{$livro['autor']}</td>
                                <td>
                                    <button onclick=\"if(confirm('Tem certeza que deseja apagar este livro?')){window.location='?apagar=$indice'}\">Apagar</button>
                                    <button onclick=\"window.location='?editar=$indice'\">Editar</button>
                                </td>
                              </tr>";
                }
            } else {
                echo "<tr><td colspan='3'>Nenhum livro cadastrado.</td></tr>";
            }

            ?>
        </tbody>
    </table>
</body>

</html>