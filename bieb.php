<?php
 
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "bibliotheek";
$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
// VERWERK NIEUW BOEK TOEVOEGEN
if ($_POST['actie'] == 'voeg_toe') {
    $titel = trim($_POST['titel']);
    $genre = trim($_POST['genre']);
    $auteur = trim($_POST['auteur']);
    $jaar = trim($_POST['jaar']);
    
    if (!empty($titel) && !empty($auteur)) {
        try {
            $sql = "INSERT INTO boeken (titel, genre, auteur, jaar) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$titel, $genre, $auteur, $jaar]);
            $message = "📚 Boek '$titel' succesvol toegevoegd!";
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = "❌ Fout: " . $e->getMessage();
            $messageType = 'error';
        }
    } else {
        $message = "🚫 Titel en auteur zijn verplicht!";
        $messageType = 'error';
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title> Boeken Winkel</title>
    <style>
        body { 
            font-family: Arial; 
            max-width: 900px; 
            margin: 20px auto; 
            padding: 20px; 
        }
        h1, h2 { text-align: center; }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 20px 0; 
        }
        th, td { 
            border: 1px solid black; 
            padding: 12px; 
            text-align: left; 
        }
        th { background: #f0f0f0; }
        button { 
            padding: 8px 15px; 
            border: 1px solid black; 
            cursor: pointer; 
            background: white; 
            margin: 2px; 
        }
        .mandje { 
            border: 2px solid black; 
            padding: 20px; 
            margin: 20px 0; 
            min-height: 60px; 
        }
        a { 
            display: block; 
            text-align: center; 
            margin: 20px; 
            padding: 12px; 
            border: 1px solid black; 
            text-decoration: none; 
        }
        
        /* NIEUWE ZOEKFUNCTIE STYLES */
        .search-container {
            text-align: center;
            margin: 20px 0;
        }
        #searchInput {
            width: 60%;
            max-width: 400px;
            padding: 12px;
            font-size: 16px;
            border: 2px solid #333;
            border-radius: 25px;
            outline: none;
        }
        #searchInput:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
        }
        .no-results {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 40px;
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<h1>📚 Boeken Winkel</h1>

<!-- MANDJE -->
<h2>🛒 Winkelmandje (<span id="aantalMandje">0</span> boeken)</h2>
<div id="mandje" class="mandje">
    Je mandje is leeg. Voeg boeken toe!
</div>

<!-- NIEUWE ZOEKBAR -->
<h2>🔍 Zoek Boeken</h2>
<div class="search-container">
    <input type="text" id="searchInput" placeholder="Zoek op titel, auteur of genre..." onkeyup="zoekBoeken()">
</div>

<!-- TABEL MET BOEKEN -->
<h2>Beschikbare Boeken</h2>
<table id="boekenTabelContainer">
    <thead>
        <tr>
            <th>Titel</th>
            <th>Genre</th>
            <th>Auteur</th>
            <th>Jaar</th>
            <th>Actie</th>
        </tr>
    </thead>
    <tbody id="boekenTabel">
    </tbody>
</table>


<script>
    // Boeken laden uit localStorage
    let alleBoeken = JSON.parse(localStorage.getItem('alleBoeken')) || [
        {titel: "The Night Circus", genre: "Fantasy", auteur: "Erin Morgenstern", jaar: 2011},
        {titel: "A Brief History of Humankind", genre: "geschieden", auteur: "Yuval Noah Harari", jaar: 2014},
        {titel: "The Book Thief", genre: "drama", auteur: "Markus Zusak", jaar: 2005},
        {titel: "Norwegian Wood", genre: "romantiek", auteur: "Haruki Murakami", jaar: 1987},
        {titel: "The Martian", genre: "avontuur", auteur: "Andy Weir", jaar: 2014}
    ];

    let mandje = JSON.parse(localStorage.getItem('mandje')) || [];

    function toonTabel(gefilterdeBoeken = alleBoeken) {
        let html = "";
        
        if (gefilterdeBoeken.length === 0) {
            html = '<tr><td colspan="5" class="no-results">Geen boeken gevonden 😔</td></tr>';
        } else {
            for(let i = 0; i < gefilterdeBoeken.length; i++) {
                let boek = gefilterdeBoeken[i];
                let inMandje = mandje.some(b => b.titel === boek.titel);
                html += `
                    <tr>
                        <td><b>${boek.titel}</b></td>
                        <td>${boek.genre}</td>
                        <td>${boek.auteur}</td>
                        <td>${boek.jaar}</td>
                        <td>
                            ${inMandje ? 
                                `<button onclick="verwijderUitMandje('${boek.titel}')">🛒 In mandje</button>
                                 <button onclick="verwijderUitMandje('${boek.titel}')">❌ Verwijder</button>` : 
                                `<button onclick="voegToeMandje('${boek.titel}')">➕ Naar mandje</button>`
                            }
                        </td>
                    </tr>
                `;
            }
        }
        
        document.getElementById("boekenTabel").innerHTML = html;
        updateMandje();
    }

    // NIEUWE ZOEKFUNCTIE
    function zoekBoeken() {
        const zoekTerm = document.getElementById("searchInput").value.toLowerCase();
        
        if (zoekTerm === "") {
            toonTabel(alleBoeken);
        } else {
            const gefilterdeBoeken = alleBoeken.filter(boek => 
                boek.titel.toLowerCase().includes(zoekTerm) ||
                boek.genre.toLowerCase().includes(zoekTerm) ||
                boek.auteur.toLowerCase().includes(zoekTerm)
            );
            toonTabel(gefilterdeBoeken);
        }
    }

    function voegToeMandje(titel) {
        let boek = alleBoeken.find(b => b.titel === titel);
        if (boek) {
            mandje.push(boek);
            localStorage.setItem('mandje', JSON.stringify(mandje));
            toonTabel(); // Herlaad met juiste filter
        }
    }

    function verwijderUitMandje(titel) {
        mandje = mandje.filter(boek => boek.titel !== titel);
        localStorage.setItem('mandje', JSON.stringify(mandje));
        toonTabel(); // Herlaad met juiste filter
    }

    function updateMandje() {
        document.getElementById("aantalMandje").textContent = mandje.length;
        
        let mandjeHtml = mandje.length === 0 ? 
            "Je mandje is leeg. Voeg boeken toe!" : 
            `<strong>Boeken in mandje (${mandje.length}):</strong><br>`;
        
        for(let i = 0; i < mandje.length; i++) {
            mandjeHtml += `• ${mandje[i].titel}<br>`;
        }
        
        document.getElementById("mandje").innerHTML = mandjeHtml;
    }

    // Start
    toonTabel();
</script>

</body>
</html> 