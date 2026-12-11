<?php
$snacks = ["apples", "bars", "chips", "juice"];

$totalItems = count($snacks);
echo "you have " . $totalItems . " items to consume:\n";

//loop through each item
foreach ($snacks as $index => $snack) {
    $num = $index + 1;
    echo $num . ". " . $snack . "\n";
    if ($num == 4) {
        echo " (is my favorite!)" . "\n";
    }
}
$snacks[] = "chocolate";
echo "\nupdated total items: " . count($snacks) . "\n";