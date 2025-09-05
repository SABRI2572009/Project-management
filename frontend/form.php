
<?php

include 'conn.php';

if (isset($_POST['register_business'])) {
    
    $business_name = $_POST['Business_name'];
    $business_id = $_POST['Business_id'];
    $business_email = $_POST['Business_email'];
    $business_manager = $_POST['Business_manager'];
    $business_address = $_POST['Business_address'];
    $businesspassword = password_hash($_POST['Business_password'], PASSWORD_DEFAULT);

    $insert = $conn->prepare("INSERT INTO businesses (Business_name, Business_Reg_id, Business_Email, Business_Manager, Business_Adress, Password) VALUES (?, ?, ?, ?, ?, ?)");

    $result = $insert->execute([$business_name, $business_id, $business_email, $business_manager, $business_address, $businesspassword]);

if ($result) {
    ?>
    <script>
        alert("Business registered successfully!");
        window.location.href = "index.html";
    </script>
    <?php
}
else{
    ?>
    <script>
        alert("Business registration failed!");
        window.location.href = "index.php";
    </script>
    <?php
}
};

//ceo login

if(isset($_POST['login'])){

    $business_email = $_POST['Business_email'];
    $business_password = $_POST['Business_password'];

    $select = $conn->prepare("SELECT * FROM businesses WHERE Business_Email = ?");
    $select->execute([$business_email]);
    
   

    if($select){
        ?>
        <script>
            alert("Login successful!");
            window.location.href = "ceodash.html";
        </script>
        <?php
    }
    else{
        ?>
        <script>
            alert("Login failed! Incorrect email or password.");
            window.location.href = "index.html";
        </script>
        <?php
    }
}

    
?>