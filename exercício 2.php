<?php

$nome = readline("informe seu nome: ");

$nomesemespaco = str_replace(" ","", $nome);

print("o nome possui ". mb_strlen($nomesemespaco) . " caracteres\n\n");

print("maiúsculo:" . strtoupper($nome) . "\n\n");
print("minúsculo:" . strtolower($nome) . "\n\n");

$nomeExplodido = explode(" ", $nome);

print("primeiro nome:" . $nomeExplodido[0] . "\n\n"); 

print (str_replace("a", "@", mb_strtolower($nome)));

die();

print ("isso não pode ocorrer...");
