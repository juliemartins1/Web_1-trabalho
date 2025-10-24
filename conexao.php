<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 20px; background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('https://images.unsplash.com/photo-1511512578047-dfb367046420?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-attachment: fixed; min-height: 100vh; }
        .container { max-width: 1200px; margin: 0 auto; background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); overflow: hidden; }
        .header { background: transparent; color: white; padding: 30px; text-align: center; }
        .header h1 { margin: 0; font-size: 2.5em; text-shadow: 2px 2px 4px rgba(0,0,0,0.8); }
        .content { padding: 30px; background: rgba(255,255,255,0.9); }
        .add-btn { display: inline-block; background: linear-gradient(45deg, #4CAF50, #45a049); color: white; padding: 12px 25px; text-decoration: none; border-radius: 25px; margin-bottom: 20px; font-weight: bold; transition: transform 0.3s; }
        .add-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(76,175,80,0.4); }
        table { border-collapse: collapse; width: 100%; background: rgba(255,255,255,0.9); border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        th { background: rgba(0,0,0,0.7); color: white; padding: 15px; text-align: left; font-weight: bold; }
        td { padding: 12px 15px; border-bottom: 1px solid #eee; }
        tr:hover { background-color: #f8f9ff; }
        .btn-remove { background: linear-gradient(45deg, #ff6b6b, #ee5a52); color: white; border: none; padding: 8px 15px; border-radius: 20px; cursor: pointer; margin: 2px; transition: all 0.3s; }
        .btn-edit { background: linear-gradient(45deg, #4ecdc4, #44a08d); color: white; border: none; padding: 8px 15px; border-radius: 20px; cursor: pointer; margin: 2px; transition: all 0.3s; }
        .btn-remove:hover { transform: translateY(-1px); box-shadow: 0 3px 10px rgba(255,107,107,0.4); }
        .btn-edit:hover { transform: translateY(-1px); box-shadow: 0 3px 10px rgba(78,205,196,0.4); }
    </style>
</head>
<body>

<?php
$conexao = mysqli_connect("localhost","admin","1234","Jogos") or die("Erro de conexao com o banco de dados");

$query = "SELECT j.id,j.titulo,j.genero,j.ano_lancamento,j.plataforma,j.desenvolvedorID,d.nome as desenvolvedor FROM jogos j LEFT JOIN desenvolvedor d ON j.desenvolvedorID = d.id ORDER BY j.titulo ASC";

$resultado = mysqli_query($conexao,$query);


?>

<div class="container">
    <div class="header">
        <h1>Gerenciador de Jogos</h1>
    </div>
    <div class="content">
        <a href="inserir_jogos.php" class="add-btn">Inserir Novo Jogo</a>
        <table>
<tr>
	<td><b>Titulo</b></td>
	<td><b>Genero</b></td>
    <td><b>Ano de Lancamento</b></td>
    <td><b>Plataforma</b></td>
    <td><b>Desenvolvedor</b></td>
    <td><b>Ações</b></td>
</tr>

<?php
while($linha = mysqli_fetch_array($resultado)){
    echo "<tr>
    <td>".$linha['titulo']."</td>
    <td>".$linha['genero']."</td>
    <td>".$linha['ano_lancamento']."</td>
    <td>".$linha['plataforma']."</td>
    <td>".$linha['desenvolvedor']."</td>
    <td>
        <form action='remover_jogos.php' method='POST' style='display:inline'>
            <input type='hidden' name='id_para_remover' value='".$linha['id']."'>
            <button type='submit' class='btn-remove'>Remover</button>
        </form>
        <form action='editar_jogos.php' method='POST' style='display:inline'>
            <input type='hidden' name='id_para_editar' value='".$linha['id']."'>
            <button type='submit' class='btn-edit'>Editar</button>
        </form>
    </td>
    </tr>";
}
mysqli_close($conexao);
?>
        </table>
    </div>
</div>

</body>
</html>