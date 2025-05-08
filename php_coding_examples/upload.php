<?php

$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$file_name = basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);

$check = filesize($_FILES["fileToUpload"]["tmp_name"]);
    echo "Size of file: $check" . ' bytes';
    echo "<br>";
    echo "Name of file: $file_name";
    echo "<br>";
    $uploadOk = 1;
    
    $fp = fopen($_FILES['fileToUpload']['tmp_name'], 'rb');
    If (($line = fgets($fp)) !== False) {
      echo "First line of text: $line<br>";
      #fclose($fp);
    }
    
?>