<?php

echo "+ , - of %: ";
$plusminprocent = readline();
if ($plusminprocent !== '+' and $plusminprocent !== '-' and $plusminprocent !== '%') {
    echo "je moet + - of % gebruiken" . PHP_EOL;
    exit;
}

echo "Vul je eerste getal in: ";
$getal1 = readline();
if (!is_numeric($getal1)) {
    echo "geen getal" . PHP_EOL;
    exit;
}
echo "Vul hier je tweede getal in: ";
$getal2 = readline();

if (!is_numeric($getal2)) {
    echo "geen getal" . PHP_EOL;
    exit;
}

if ($plusminprocent === "+") {
    echo $getal1 + $getal2;
} elseif ($plusminprocent === "-") {
    echo $getal1 - $getal2;
} elseif ($plusminprocent === "%") {
    echo $getal1 % $getal2;
} else {
    echo "geen geldige operatie\n";
    exit;
}

?>