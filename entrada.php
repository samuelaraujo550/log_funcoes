<?php

require_once "biblioteca.php";

use function matematica\Somar;
use function texto\Contanar;
use function logica\veri_id;
use function logica\exercito;

echo "soma ", Somar(1, 1, 1), "\n";
echo "nome Completo: ", Contanar("João", "Silva ");
echo "status: ", veri_id(19);
echo "pode servir?: ", exercito(19, true);
