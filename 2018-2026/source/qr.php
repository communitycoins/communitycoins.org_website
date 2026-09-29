<?php
$data=urlencode($_REQUEST["data"]);
$ticker=$_REQUEST["ticker"];
if (isset($_REQUEST["debug"])) {$debug="&debug=1";} else {$debug="";}

$root="img-qr";

$command="http://communitycoins.org/qr?data=$data&ticker=$ticker$debug";
$hash=md5($command."x");
$local_dir="$root/".substr($hash,-2);
$local_image=$local_dir."/$hash.png";

if (!file_exists($root)) {mkdir($root);}
if (!file_exists($local_dir)) {mkdir($local_dir);}
if (!file_exists($local_image)) {
    file_put_contents($local_image,file_get_contents($command));
}

echo ($local_image);
?>
