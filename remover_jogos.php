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

<div class="container">
    <div class="header">
        <h2>Remover Jogo</h2>
    </div>
    <div class="content">
        <?php
        $conexao = mysqli_connect("localhost","admin","1234","Jogos") or die("Erro de conexao com o banco de dados");
        
        $id = $_POST['id_para_remover'];
        
        $query = "DELETE FROM jogos WHERE id = '$id'";
        
        if (mysqli_query($conexao, $query)) {
            echo "<p class='success'>Jogo removido com sucesso!</p>";
        } else {
            echo "<p class='error'>Erro ao remover jogo: " . mysqli_error($conexao) . "</p>";
        }
        
        mysqli_close($conexao);
        ?>
        
        <a href="conexao.php">Voltar para a lista</a>
    </div>
</div>

</body>
</html>