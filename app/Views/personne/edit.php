<h1>Modifier une personne</h1>
<form method="post" action="/personne/update/<?= $personne['id'] ?>">
    Nom: <input type="text" name="nom" value="<?= $personne['nom'] ?>"><br>
    Âge: <input type="number" name="age" value="<?= $personne['age'] ?>"><br>
    <button type="submit">Mettre à jour</button>
</form>
