<?php
// Initialisation
$errors = [];
$name = $email = $age = $password = "";

// Vérification après soumission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Nom
    if (empty($_POST["name"])) {
        $errors["name"] = "Le nom est obligatoire.";
    } else {
        $name = htmlspecialchars($_POST["name"]);
    }

    // Email
    if (empty($_POST["email"])) {
        $errors["email"] = "L'email est obligatoire.";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Format d'email invalide.";
    } else {
        $email = htmlspecialchars($_POST["email"]);
    }

    // Âge
    if (empty($_POST["age"])) {
        $errors["age"] = "L'âge est obligatoire.";
    } elseif ($_POST["age"] < 18 || $_POST["age"] > 60) {
        $errors["age"] = "L'âge doit être entre 18 et 60.";
    } else {
        $age = (int)$_POST["age"];
    }

    // Mot de passe
    if (empty($_POST["password"])) {
        $errors["password"] = "mot de passe obligatoire!";
    } else {
        $password = $_POST["password"];
        if (strlen($password) < 8 ||
            !preg_match("/[A-Z]/", $password) ||
            !preg_match("/[0-9]/", $password)) {
            $errors["password"] = "Le mot de passe doit contenir au moins 8 caractères, une majuscule et un chiffre.";
        }
    }
    // erreurs
    if (empty($errors)) {
        $data=["nom"=> $name,"email"=> $email,"password"=> $password];
        session_start();
        $_SESSION["data"] = $data;
       header("Location:ex.php");

    }
}
?>

<!-- Formulaire -->
 <style type="text/css">
    form{
        margin: 3px;
        padding: 25px;
        display: flex;
        flex-direction:column;
    }
    #btn{
        background-color: violet;
    }
 </style>
<form method="post" action="">
    <label>Nom :</label><br>
    <input type="text" name="name" value="<?php echo $name; ?>"><br>
    <span style="color:red;"><?php echo $errors["name"] ?? ""; ?></span><br><br>

    <label>Email :</label><br>
    <input type="text" name="email" value="<?php echo $email; ?>"><br>
    <span style="color:red;"><?php echo $errors["email"] ?? ""; ?></span><br><br>

    <label>Âge :</label><br>
    <input type="number" name="age" value="<?php echo $age; ?>"><br>
    <span style="color:red;"><?php echo $errors["age"] ?? ""; ?></span><br><br>

    <label>Mot de passe :</label><br>
    <input type="password" name="password" value="<?php echo $password; ?>"><br>
    <span style="color:red;"><?php echo $errors["password"] ?? ""; ?></span><br><br>

    <input id="btn" type="submit" value="S'inscrire">
</form>

</body>
</html>