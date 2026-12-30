<?php
session_start();
require_once ('config\db.php');
$message="";
if($_SERVER['REQUEST_METHOD']==='POST'){
    $req=$pdo->prepare('select id ,mot_de_passe from utilisateurs where email=?');
    $req->execute([trim($_POST['email']??'')]);
    $user=$req->fetch();
    if($user && password_verify($_POST['mot_de_passe'] ?? '', $user['mot_de_passe'])){
        session_regenerate_id(true) ;// donner un nouvel identifiant à la session et supprimer l'ancienne session
        $_SESSION['utilisateur_id']=$user['id'];
        header('Location: index.php');
        exit;
    }
    $message='E-mail ou mot de passe incorrect.';
}
?>

<h1>Connexion</h1>
<p><?=htmlspecialchars($message)?></p>
<form method="post">
    <label>E-mail professionnel</label><br>
    <input type="email" name="email" placeholder="E-mail" required><br>
    <label>Mot de passe</label><br>
    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required><br><br>
    <button>Se connecter</button>
</form>
<a href="inscription.php">Créer un compte</a>

