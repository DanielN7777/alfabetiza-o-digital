<?php
include("conf.php"); 
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Orbitron:wght@400..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <title>Alfabetização Digital da 3ª idade</title>
</head>
<body>
    <header>
        <div class="logo">Alfabetização Digital para a 3ª idade</div>
       <nav>
    <ul>
        <li><a href="#">Home</a></li>
        <li><a href="aulas.html">Aulas</a></li>
        <li><a href="contatos.html">Contatos</a></li>
    </ul>
</nav>

    </header>
    <main class="container">
        <div class="tech-circle">
            <div class="circle"></div>
            <div class="circle"></div>
            <div class="circle"></div>
            <div class="circle"></div>
        </div>

        <div class="list">
    <div class="item active">
        <div class="aula-img">
            <img src="imagens/aula1.png" alt="aula1">
        </div>
        <div class="conteudo">
            <p class="aula-tag">Nova Aula</p>
            <p class="aula-nome">Como Acessar o Gov</p>
            <p class="resumo">nessa aula iremos te ensinar a como acessar o gov em qualquer celular, de forma rapida, facil, pratica e segura. </p>
            <a href="aulas.html" class="btn">Saiba mais</a>
        </div>

    </div>

    <div class="item">
        <div class="aula-img">
            <img src="imagens/aula2.png" alt="aula2">
        </div>
        <div class="conteudo">
            <p class="aula-tag">Nova Aula</p>
            <p class="aula-nome">Como Fazer Pix</p>
            <p class="resumo">Nessa aula iremos te ensinar a fazer um pix em qualquer banco de forma rapida e pratica. </p>
            <a href="aulas.html" class="btn">Saiba mais</a>
        </div>
    </div>

    <div class="item">
        <div class="aula-img">
            <img src="imagens/aula3.png" alt="aula3">
        </div>
        <div class="conteudo">
            <p class="aula-tag">Nova Aula</p>
            <p class="aula-nome">Como conversar no whatsapp</p>
            <p class="resumo">Nessa aula te ensinaremos a como iniciar uma conversa no app whatsapp de forma facil e pratica. </p>
            <a href="aulas.html" class="btn">Saiba mais</a>
        </div>
    </div>
        </div>

    <div class="arrows">
<button class="arrow-btn" id="prev">
<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#fff" class="bi bi-box-arrow-left" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-8a.5.5 0 0 0-.5.5v2a.5.5 0 0 1-1 0v-2A1.5 1.5 0 0 1 6.5 2h8A1.5 1.5 0 0 1 16 3.5v9a1.5 1.5 0 0 1-1.5 1.5h-8A1.5 1.5 0 0 1 5 12.5v-2a.5.5 0 0 1 1 0z"/>
  <path fill-rule="evenodd" d="M.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L1.707 7.5H10.5a.5.5 0 0 1 0 1H1.707l2.147 2.146a.5.5 0 0 1-.708.708z"/>
</svg>
</button>
<button class="arrow-btn" id="next">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#fff" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
  <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
</svg>
</button>
</div>
<div class="indicators">
    <div class="numbers">01</div>
    <div class="dots">
        <div class="dot active"></div>
        <div class="dot"></div>
        <div class="dot"></div>
    </div>

</div>
    
    </main>
</body>
<script src="./script.js"></script>
</html>