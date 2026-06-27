<?php

$nome_estudante = $_POST['nome_estudante'];
$idade = $_POST['idade'];
$genero = $_POST['genero'];
$horario = $_POST['horario'];
$nome_responsavel = $_POST['nome_responsavel'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$estado = $_POST['estado'];

echo "<h2>Cadastro recebido!</h2>";
echo "Nome: $nome_estudante <br>";
echo "Idade: $idade <br>";
echo "Gênero: $genero <br>";
echo "Horário: $horario <br>";
echo "Responsável: $nome_responsavel <br>";
echo "Telefone: $telefone <br>";
echo "Email: $email <br>";
echo "Estado: $estado <br>";

?>