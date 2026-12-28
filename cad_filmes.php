<?php 
include 'conecta.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome_filme      = $_POST['nome_filme'];
    $titulo_original = $_POST['titulo_original'];
    $data_lancamento = $_POST['data_lancamento'];
    $sinopse         = $_POST['sinopse'];
    $duracao         = $_POST['duracao'];
    $genero          = $_POST['genero'];
    $era             = $_POST['era'];
    $diretor         = $_POST['diretor'];
    $poster          = $_POST['poster'];
    $valor          = $_POST['valor'];
    $estoque          = $_POST['estoque'];

    $sql = "INSERT INTO filme 
        (nome_filme, titulo_original, data_lancamento, sinopse, duracao, genero, era, diretor, poster, valor, estoque)
        VALUES ('$nome_filme', '$titulo_original', '$data_lancamento', '$sinopse', '$duracao',
                '$genero', '$era', '$diretor', '$poster', '$valor', '$estoque')";

   if ($conn->query($sql) === TRUE) {
    echo "Filme cadastrado com sucesso! <a href = 'lista_filmes.php'> Ver filmes </a>";
} else {
    echo "Erro: " . $conn->error;
}

}
$conn->close();
?>
