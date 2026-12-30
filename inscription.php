<?php
require_once ('config\db.php');
$message1="";
$message2="";
$message3="";

if($_SERVER['REQUEST_METHOD']==='POST'){
    $email = trim($_POST['email'] ?? ''); //la fonction trim enlave les espace au debut et à la fin de texte 
    $mdp=$_POST['mot_de_passe']?? '';
    $confirmation=$_POST['confirmation']??'';

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $message1="Adresse e-mail invalide.";
}
elseif (strlen($mdp)<8){
    $message2="Le mode de passe doit faire au moins 8 caractères. ";
}
elseif ($mdp!==$confirmation){
    $message3="Les deux mots de passes ne coreespondent pas.";
}
else{
    try{
        $req = $pdo->prepare('insert into utilisateurs (email , mot_de_passe) values (?,?)');
        $req->execute([$email , password_hash($mdp,PASSWORD_DEFAULT)]);
        header('Location: connexion.php');
        exit;
    }
    catch(PDOException $e){
            if ($e->getCode() !== '23000') throw $e;
            $message1 = 'Cet e-mail est déjà utilisé.';
    }
}
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inscription</title>
</head>
<body>
    <h1>inscription</h1>
<form method="post">
    <labe>E-mail professionnel* </labe><br>
    <input type="email" name="email" placeholder="E-mail" required><br>
    <?php 
      if($message1!=="")
        echo"<p style='color:red;'><?=htmlspecialchars($message1)?></p><br>";
    ?>
    <label >Mot de passe</label><br>
    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required><br>
    <?php 
      if($message2!=="")
        echo"<p style='color:red;'><?=htmlspecialchars($message2)?></p><br>";
    ?>    
    <label>Confirmer le mot de passe</label><br>
    <input type="password" name="confirmation" placeholder="Confirmer le mot de passe" required><br><br>
    <?php 
      if($message3!=="")
        echo"<p style='color:red;'><?=htmlspecialchars($message3)?></p><br>";
    ?>    
    <button>S'inscrire</button>
</form>
    
</body>
</html>