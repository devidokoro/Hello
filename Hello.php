<?php 
//php opening tag, tells interpreter to start reading code after this tag as php
//it's there because in a file, everything outside <?php ... is treated as plaintext/HTML
//putting at top marks where php instructions begin
//you don't need a closing tag at the end, good practice not to, prevent spaces/newlines from being printed


//1. vars (start with $)
$name = "Devid";
$birthYear = "2006";
$currYear = "2026";

//2. basic math
$age = $currYear - $birthYear;

//3. concatenation (you use . instead of + in php)
$greeting = "Hi, " . $name . "! You are " . $age . " years old.";

//4. if-else statement
if ($age >= 18) {
    $status = "You can work.";
} else {
    $yearsLeft = 18 - $age;
    $status = "You have " . $yearsLeft . " year(s) until you have to get a real job.";
}

//5. output to screen
echo $greeting . " " . $status;


/*php development server treats index.php or index.html as default landing page 
whenever a browser visits a root URL like http://localhost:3000/
that's why you need to have one in each folder you make so that php can serve correctly