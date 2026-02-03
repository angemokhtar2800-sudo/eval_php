<?php
//ANGE AIT MOKHTAR
$errors = [
    'nom' => '',
    'prenom' => '',
    'email' => '',
    'age' => '',
    'accepte' => ''
];

$message_reussis = '';

$nom = '';
$prenom = '';
$email = '';
$age = '';
$accepte = 'Non';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $age = (int)$_POST['age'];
    $accepte = isset($_POST['accepte']) ? 'Oui' : 'Non';

    if (empty($nom)) {
        $errors['nom'] = '<span style="color: red;">Le nom est requis</span>';
    } elseif (strlen($nom) < 2) {
        $errors['nom'] = '<span style="color: red;">Le nom ne peut pas être inférieur à 2 caractères</span>';
    } elseif (strlen($nom) > 50) {
        $errors['nom'] = '<span style="color: red;">Le nom ne peut pas dépasser 50 caractères</span>';
    }

    if (empty($prenom)) {
        $errors['prenom'] = '<span style="color: red;">Le prénom est requis</span>';
    } elseif (strlen($prenom) < 2) {
        $errors['prenom'] = '<span style="color: red;">Le prénom ne peut pas être inférieur à 2 caractères</span>';
    } elseif (strlen($prenom) > 50) {
        $errors['prenom'] = '<span style="color: red;">Le prénom ne peut pas dépasser 50 caractères</span>';
    }

    if (empty($email)) {
        $errors['email'] = '<span style="color: red;">L\'email est requis</span>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = '<span style="color: red;">L\'email est incorrect</span>';
    }

    if (empty($age)) {
        $errors['age'] = '<span style="color: red;">L\'âge est requis</span>';
    } elseif ($age < 16) {
        $errors['age'] = '<span style="color: red;">Vous devez avoir au moins 16 ans pour vous inscrire</span>';
    }

    if ($accepte == 'Non') {
        $errors['accepte'] = '<span style="color: red;">Vous devez accepter les conditions générales</span>';
    }

    $hasErrors = false;
    foreach ($errors as $error) {
        if (!empty($error)) {
            $hasErrors = true;
            break;
        }
    }

    if (!$hasErrors) {
        $message_reussis = '<div style="background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 5px;">Inscription réussie ! Bienvenue ' . htmlspecialchars($prenom) . ' ' . htmlspecialchars($nom) . '</div>';

        $nom = '';
        $prenom = '';
        $email = '';
        $age = '';
        $accepte = 'Non';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <section class="form">

        <?php echo $message_reussis; ?>

        <form action="inscription.php" method="post">

            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" value="<?php echo $nom ?? ''; ?>"><br>
            <?php echo $errors['nom']; ?><br>

            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" value="<?php echo $prenom ?? ''; ?>"><br>
            <?php echo $errors['prenom']; ?><br>

            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?php echo $email ?? ''; ?>"><br>
            <?php echo $errors['email']; ?><br>

            <label for="age">Age :</label>
            <input type="number" id="age" name="age" value="<?php echo $age ?? ''; ?>"><br>
            <?php echo $errors['age']; ?><br>

            <label for="accepte">J'accepte les conditions générales :</label>
            <input type="checkbox" id="accepte" name="accepte" <?php echo (isset($accepte) && $accepte === 'Oui') ? 'checked' : ''; ?>><br>
            <?php echo $errors['accepte']; ?><br>

            <input type="submit" value="S'inscrire">

        </form>

    </section>
</body>

</html>