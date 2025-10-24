<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 20px; background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('https://images.unsplash.com/photo-1511512578047-dfb367046420?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-attachment: fixed; min-height: 100vh; }
        .container { max-width: 500px; margin: 50px auto; background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); overflow: hidden; }
        .header { background: transparent; color: white; padding: 30px; text-align: center; }
        .header h2 { margin: 0; font-size: 1.8em; text-shadow: 2px 2px 4px rgba(0,0,0,0.8); }
        .content { padding: 30px; background: rgba(255,255,255,0.9); }
        form { width: 100%; }
        label { font-weight: bold; color: #333; display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 12px; margin-bottom: 20px; border: 2px solid #e1e5e9; border-radius: 8px; font-size: 16px; transition: border-color 0.3s; }
        input:focus { border-color: #667eea; outline: none; box-shadow: 0 0 0 3px rgba(102,126,234,0.1); }
        button { background: linear-gradient(45deg, #4CAF50, #45a049); color: white; padding: 12px 25px; border: none; border-radius: 25px; cursor: pointer; font-weight: bold; transition: all 0.3s; }
        button:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(76,175,80,0.4); }
        a { color: #667eea; text-decoration: none; margin-left: 15px; font-weight: bold; }
        a:hover { text-decoration: underline; }
        .success { color: #4CAF50; font-weight: bold; text-align: center; }
        .error { color: #f44336; font-weight: bold; text-align: center; }
    </style>
</head>
<body>

<?php
$conexao = mysqli_connect("localhost","admin","1234","Jogos") or die("Erro de conexao com o banco de dados");

if (isset($_POST['salvar'])) {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $genero = $_POST['genero'];
    $ano_lancamento = $_POST['ano_lancamento'];
    $plataforma = $_POST['plataforma'];
    $desenvolvedor_nome = $_POST['desenvolvedor_nome'];
    
    // Buscar ou criar desenvolvedor
    $query_dev = "SELECT id FROM desenvolvedor WHERE nome = '$desenvolvedor_nome'";
    $resultado_dev = mysqli_query($conexao, $query_dev);
    
    if (mysqli_num_rows($resultado_dev) > 0) {
        $dev = mysqli_fetch_array($resultado_dev);
        $desenvolvedorID = $dev['id'];
    } else {
        $insert_dev = "INSERT INTO desenvolvedor (nome) VALUES ('$desenvolvedor_nome')";
        mysqli_query($conexao, $insert_dev);
        $desenvolvedorID = mysqli_insert_id($conexao);
    }
    
    $query = "UPDATE jogos SET titulo='$titulo', genero='$genero', ano_lancamento='$ano_lancamento', plataforma='$plataforma', desenvolvedorID='$desenvolvedorID' WHERE id='$id'";
    
    if (mysqli_query($conexao, $query)) {
        echo "<div class='container'><div class='content'><p class='success'>Jogo editado com sucesso!</p>";
        echo "<a href='conexao.php'>Voltar para a lista</a></div></div>";
    } else {
        echo "<div class='container'><div class='content'><p class='error'>Erro ao editar jogo: " . mysqli_error($conexao) . "</p>";
        echo "<a href='conexao.php'>Voltar para a lista</a></div></div>";
    }
} else {
    $id = $_POST['id_para_editar'];
    $query = "SELECT j.*, d.nome as desenvolvedor FROM jogos j LEFT JOIN desenvolvedor d ON j.desenvolvedorID = d.id WHERE j.id='$id'";
    $resultado = mysqli_query($conexao, $query);
    $jogo = mysqli_fetch_array($resultado);
?>

<div class="container">
    <div class="header">
        <h2>Editar Jogo</h2>
    </div>
    <div class="content">
        <form method="POST">
    <input type="hidden" name="id" value="<?php echo $jogo['id']; ?>">
    
    <label>Título:</label><br>
    <input type="text" name="titulo" value="<?php echo $jogo['titulo']; ?>" required><br><br>
    
    <label>Gênero:</label><br>
    <input type="text" name="genero" value="<?php echo $jogo['genero']; ?>" required><br><br>
    
    <label>Ano de Lançamento:</label><br>
    <input type="number" name="ano_lancamento" value="<?php echo $jogo['ano_lancamento']; ?>" required><br><br>
    
    <label>Plataforma:</label><br>
    <input type="text" name="plataforma" value="<?php echo $jogo['plataforma']; ?>" required><br><br>
    

    
    <label>Nome do Desenvolvedor:</label><br>
    <input type="text" name="desenvolvedor_nome" value="<?php echo $jogo['desenvolvedor']; ?>" required><br><br>
    
            <button type="submit" name="salvar">Salvar Alterações</button>
            <a href="conexao.php">Cancelar</a>
        </form>
    </div>
</div>

<?php
}
mysqli_close($conexao);
?>

</body>
</html>