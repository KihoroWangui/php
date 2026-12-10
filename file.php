
<?php
function filesave($data) {
    $errors = [];
    $file = fopen("customers.txt", "a");

    if ($file === false) {
        $errors[] = "File not found";
    }
    else {

        $txt = $data["firstname"] . "\n";
        fwrite($file, $txt);

        $txt = $data["lastname"] . "\n";
        fwrite($file, $txt);

        $txt = $data["email"] . "\n";
        fwrite($file, $txt);

        $txt = $data["phone"] . "\n";
        fwrite($file, $txt);

        fclose($file);
    }

    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo $error . "<br>";
        }
    } else {
        echo "File saved successfully";
    }
}
filesave([
    "firstname" => "John",
    "lastname" => "Doe",
    "email" => "john@gmail.com",
    "phone" => "0000000"
]);
?>
