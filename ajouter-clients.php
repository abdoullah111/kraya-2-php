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