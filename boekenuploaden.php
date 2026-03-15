<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "bibliotheek";
 
$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
 
if($_SERVER["REQUEST_METHOD"] == "POST"){
 
    $Titel = $_POST['Titel'];
    $Auteur = $_POST['Auteur'];
    $genre = $_POST['genre'];
    $publicatiejaar = $_POST['publicatiejaar'];
 
    $sql = "INSERT INTO boeken (Titel, Auteur, genre, publicatiejaar)
            VALUES (:Titel, :Auteur, :genre, :publicatiejaar)";
 
    $query = $conn->prepare($sql);
 
    $query->execute([
        ':Titel' => $Titel,
        ':Auteur' => $Auteur,
        ':genre' => $genre,
        ':publicatiejaar' => $publicatiejaar
    ]);
 
    echo "Boek toegevoegd!";
}
?>
<!DOCTYPE html>
<link rel="stylesheet" href="script.js">
   <link rel="stylesheet" href="style.css" />
<html>
<header>
    <nav>
        <a href="index.php">Home</a>
        <a href="boeken_.php">boeken lijst</a>
        <a href="contact.php" class="active">Contact</a>
        <a href="boek_toevoegen.php">Boek toevoegen</a>
    </nav>
</header>
<h2>Boek toevoegen</h2>
 
<form method="POST">
 
Titel:
<input type="text" name="Titel"><br><br>
 
Auteur:
<input type="text" name="Auteur"><br><br>
 
Genre:
<input type="text" name="genre"><br><br>
 
Publicatiejaar:
<input type="text" name="publicatiejaar"><br><br>
 
<input type="submit" value="Boek toevoegen">
 
</form>
</body>
</html>