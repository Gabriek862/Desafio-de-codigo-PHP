<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nome = htmlspecialchars($_POST['nome']);
    $idade = htmlspecialchars($_POST['idade']);
    $interesse = htmlspecialchars($_POST['interesse']);
    
    
    if ($interesse === "positivo") {
        
        echo '<h1>Parabéns!</h1>';
        echo '<p>Olá ' . $nome . ', sua inscrição no evento foi confirmada!</p>';
        echo '<p>Você tem ' . $idade . ' anos. Esperamos você lá!</p>';
    } else {
        
        echo '<h1>Que pena!</h1>';
        echo '<p>Olá ' . $nome . ', talvez na próxima você participe...</p>';
    }
} 

?>
