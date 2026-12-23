<?php
echo "Phoorinat Wannarak / ID : 683020234 Major : Computer Science(Digital Technology) / Year : second year / Kasetsart University sriracha campus";
$age = 0;
while ($age < 20) {
    $age++;
}
$age--;
echo "/ i am $age years old";
if ($age >= 19) {
    echo "/ I am an adult";
} else {
    echo "/ I am not an adult";
}
if ($age >= 19) {
    echo "/ I like to play games";
} else {
    echo "/ I don't like to play games";
}
switch ($age) {
    case 17:
        echo " / I am not study at University";
        break;
    case 19:
        echo " / I am study at University";
        break;
    case 5:
    	echo " / I am study at child school ";
        break;
    default:
        echo "/ I am not 19 or 20 years old";
}
?>