<?php
    if (isset($_POST['submit'])) {
        $folder = "../assets/uploads/";

        if(!is_dir($folder)) {
        mkdir($folder, 0777, true);
        }



        $file = $folder.basename($_FILES["profile"]["name"]);
        $tempFile = $_FILES["profile"]["tmp_name"];
        $path = $folder.basename($_FILES["profile"]["name"]);

        move_uploaded_file($tempFile , $path);
     

        $name = $_POST['name'];
        $age = $_POST['age'];
       
        echo "name: " . $name . "<br>";
        echo "age: " . $age . "<br>";

    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Display</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <img src="<?= $path; ?>" alt="">
    <p><?= $_POST['name']; ?></p>
    <p><?= $_POST['age']; ?></p>
</body>
</html>

