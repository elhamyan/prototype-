<?php


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!empty($_POST['titre']) && !empty($_POST['contenu'])) {
        $article->create($_POST['titre'], $_POST['contenu'],$_POST['date_pub']);
        header("Location: index.php");
        exit;
    } else {
        echo " remplir tous les champs";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ajouter des Articles</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Aziza Blog</h1>

</header>

<h2>Ajouter des Articles</h2>

    <form action="" method="post" class="ajouter">
        <label>Title:</label><br>
        <input type="text" name="titre" placeholder="title"><br><br>
        <label>Contenu:</label><br>
        <textarea name="contenu" placeholder="contenu" ></textarea><br><br>
        <label >Date:</label><br>
        <input type="date" name="date_pub"><br><br>
    
        <button type="submit">+Ajouter</button>
    </form>
</body>
</html>

