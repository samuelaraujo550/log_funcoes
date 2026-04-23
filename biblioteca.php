<?php

namespace matematica;

function Somar($a, $b, $c)
{
    return $a + $b + $c;
}

function Subtrair($a, $b)
{
    return $a - $b;
}

function Dividir($a, $b)
{
    return $a / $b;
}

function Multiplicação($a, $b)
{
    return $a * $b;
}

namespace texto;

function Contanar($nome, $sobrenome)
{
    return $nome . " " . $sobrenome;
}

namespace logica;

namespace logica;

function veri_id($idade)
{
    if ($idade >= 18) {
        echo "maior de idade!";
    } else {
        echo "menor de idade!";
    }
    function exercito($sexo, $idade)
    {
        if ($idade >= 18 && $sexo == "masculino") {
            return "voce esta apto a servir ao exercito";
        } else {
            return "voce nao esta apto a servir o exercito";
        }
    }
}

echo "resultado: ";
