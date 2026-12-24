<?php
    try{
        require_once __DIR__ . '/config/db.php';
        $pdo = db();
        $stm = $pdo->prepare('SELECT * FROM clients ORDER BY nom');
        $stm->execute();
        $clients = $stm->fetchALL(PDO::FETCH_ASSOC);
    }catch(PDOException){
        http_response_code(500);
        exit('Connexion à la base impossible.');
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=5">
    <title>Kraya</title>
</head>
<body>
    <header>
        <div>
            <p class="logo" href="clients.php">KRAYA</p>
        </div>
        <div class="navigations">
            <a href="clients.php" class="active">clients</a>
            <a href="vehicules.php">Vehicules</a>
            <a href="reservations.php">Reservations</a>
            <a href="paiments.php">Paiments</a>
            <a href="entretiens.php">Entretiens</a>
        </div>
    </header>

    <main>
    <h1>Clients</h1>
    <div class="actions-clients">
        <form action="clients.php" method="get">
            <label for="recherche">Nom du client</label>
            <input type="search" id="recherche" name="recherche" placeholder="Ex. Amrani">
            <button type="submit">Rechercher</button>
        </form>

        <a href="ajouter-client.php" class="btn-ajouter">+ Ajouter un client</a>
    </div>

    <table class="clients-table">
        <thead>
            <th>Nom</th>
            <th>prenom</th>
            <th>telephone</th>
            <th>email</th>
            <th>ville</th>
            <th>date_permis</th>
            <th>source</th>
            <th>remarque</th>
            <th>action</th>
        </thead>
        <tbody>
            <?php foreach ($clients as $client): ?>
                <tr>
                  <td><?= htmlspecialchars($client['nom']) ?></td>
                  <td><?= htmlspecialchars($client['prenom']) ?></td>
                  <td><?= htmlspecialchars($client['telephone']) ?></td>
                  <td><?= htmlspecialchars($client['email']) ?></td>
                  <td><?= htmlspecialchars($client['ville']) ?></td>
                  <td><?= htmlspecialchars($client['date_permis']) ?></td>
                  <td><?= htmlspecialchars($client['source']) ?></td>
                  <td><?= htmlspecialchars($client['remarque']) ?></td>
                  <td>
                    <div class="actions">
                       <button class="mod">Edit</button>
                       <button class="sup">Delete</button>
                    </div>
                  </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <section class="ajout-client">
    <h1>Ajouter un client</h1>

    <form action="ajouter-client.php" method="post">
        <div>
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" minlength="2" maxlength="40" required>
        </div>

        <div>
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" maxlength="50" required>
        </div>

        <div>
            <label for="telephone">Téléphone</label>
            <input type="tel" id="telephone" name="telephone"
                   pattern="06[0-9]{8}" maxlength="10" placeholder="06XXXXXXXX" required>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="150">
        </div>

        <div>
            <label for="ville">Ville</label>
            <input type="text" id="ville" name="ville" maxlength="50">
        </div>

        <div>
            <label for="date_permis">Date du permis</label>
            <input type="date" id="date_permis" name="date_permis">
        </div>

        <div>
            <label for="source">Source</label>
            <input type="text" id="source" name="source" maxlength="50">
        </div>

        <div>
            <label for="remarque">Remarque</label>
            <textarea id="remarque" name="remarque" rows="3"></textarea>
        </div>

        <button type="submit">Ajouter</button>
    </form>
</section>
</main>
</body>
</html> 
 