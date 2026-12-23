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
    <link rel="stylesheet" href="style.css?v=3">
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
    <p>Nombre de clients : <?= count($clients) ?></p>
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
        </thead>
        <tbody>
            <?php foreach ($clients as $client): ?>
                <tr>
                  <td><?= htmlspecialchars($client['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars($client['prenom'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars($client['telephone'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars($client['email'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars($client['ville'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars($client['date_permis'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars($client['source'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars($client['remarque'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
                <?php endforeach; ?>
        </tbody>
    </table>

</main>

</body>
</html> 
