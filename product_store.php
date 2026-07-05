<?php
// product_store.php

if (isset($_POST['save'])) {
    
    $category_id = trim(htmlspecialchars($_POST['category_id']));
    $name = trim(htmlspecialchars($_POST['name']));
    $price = trim(htmlspecialchars($_POST['price']));
    $status = isset($_POST['status']) ? $_POST['status'] : 'unpublish';
    $description = trim(htmlspecialchars($_POST['description']));

    $errors = [];

    
    $price_pattern = "/^\d+(\.\d{1,2})?$/"; 
    $id_pattern = "/^[0-9]+$/";

    
    if (!preg_match($id_pattern, $category_id)) {
        $errors[] = "Invalid Category selection.";
    }
    if (empty($name)) {
        $errors[] = "Product name cannot be empty.";
    }
    if (!preg_match($price_pattern, $price)) {
        $errors[] = "Price must be a valid number (e.g., 12.99).";
    }

    
    $file_ext = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['image']['tmp_name'];
        $file_name = $_FILES['image']['name'];
        $file_size = $_FILES['image']['size'];
        $file_type = $_FILES['image']['type'];
        
        
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        
        if (!in_array($file_ext, $allowed_extensions)) {
            $errors[] = "Upload failed. Allowed image types: JPG, JPEG, PNG, GIF.";
        }

        
        if ($file_size > 2 * 1024 * 1024) {
            $errors[] = "Image size must be less than 2MB.";
        }
    } else {
        $errors[] = "Please select an image to upload.";
    }

    
    if (empty($errors)) {
        
        $upload_dir = './uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        
        $new_file_name = time() . '_' . rand(1000, 9999) . '.' . $file_ext;
        $dest_path = $upload_dir . $new_file_name;

        
        if (move_uploaded_file($file_tmp_path, $dest_path)) {
            echo "<h3>Product Form & Image Upload Validated Successfully!</h3>";
            echo "Product Name: " . $name . "<br>";
            echo "Price: $" . $price . "<br>";
            echo "Uploaded Image path: " . $dest_path . "<br>";
            
        } else {
            echo "There was an error moving the uploaded file.";
        }
    } else {
        echo "<h3>Validation Errors:</h3>";
        foreach ($errors as $error) {
            echo "<p style='color:red;'>- $error</p>";
        }
    }
}
?>