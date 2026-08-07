<?php

echo "It's uploader!";
echo "<br>---------------------------------------------------------------------------------";
$method  = &$_SERVER['REQUEST_METHOD'];
if ($method == "POST") {
$saveDirectory = "saves";
mkdir($saveDirectory);


var_dump( disk_free_space("C:"));
if (is_dir($saveDirectory))
    echo "Save directory $saveDirectory is created";


else {
    echo "Save directory can't be created";
    die(1);
}
}
else {
    http_response_code(405);
    echo "<br>Method $method is not allowed"; 
}
