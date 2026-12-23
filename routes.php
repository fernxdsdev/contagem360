<?php
//definir url do  projeto


//definir páginas válidas no projeto
$paginasValidas = [
    "landing" => __DIR__ . "/views/landing.php",
    "home"    => __DIR__ . "/views/home.php",
    "eventos"  => __DIR__ . "/views/eventos.php",
    "noticias" => __DIR__ . "/views/noticias.php",
    "login"   => __DIR__ . "/views/login.php",
    "produtos" => __DIR__ . "/views/produto.php",
    "clientes" => __DIR__ . "/views/cliente.php",
    "funcionarios" => __DIR__ . "/views/funcionario.php",
];

// Capturar a página informada na url 
$page = $_GET["page"] ?? "landing";

//Verificar se a página existe
if (array_key_exists($page, $paginasValidas)) {
    $view = $paginasValidas[$page];
} else {
    http_response_code(404);
    $view = __DIR__ . "/views/404.php";
}
