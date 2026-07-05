<?php
// category_store.php

if (isset($_POST['save'])) {

    $name = trim(htmlspecialchars($_POST['name']));
    $rank = trim(htmlspecialchars($_POST['rank']));
    $status = isset($_POST['status']) ? $_POST['status'] : 'unpublish';

    $errors = [];

    
    $name_pattern = "/^[a-zA-Z\s]{2,50}$/"; 
    $rank_pattern = "/^[0-9]+$/";           

    
    if (!preg_match($name_pattern, $name)) {
        $errors[] = "Category Name must be 2-50 characters long and contain only letters.";
    }

    if (!preg_match($rank_pattern, $rank)) {
        $errors[] = "Rank must be a valid whole number.";
    }

   
    if (empty($errors)) {
        echo "<h3>Category Form Validated Successfully!</h3>";
        echo "Name: " . $name . "<br>";
        echo "Rank: " . $rank . "<br>";
        echo "Status: " . $status . "<br>";
        
    } else {
        echo "<h3>Validation Errors:</h3>";
        foreach ($errors as $error) {
            echo "<p style='color:red;'>- $error</p>";
        }
    }
}
?>