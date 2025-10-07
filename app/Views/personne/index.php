<h1>Liste des personnes</h1>
<a href="/personne/create">Ajouter</a>
<table border="1">
    <tr><th>ID</th><th>Nom</th><th>Age</th><th>Actions</th></tr>
    <?php foreach ($personnes as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= $p['nom'] ?></td>
            <td><?= $p['age'] ?></td>
            <td>
                <a href="/personne/edit/<?= $p['id'] ?>">Modifier</a>
                <a href="/personne/delete/<?= $p['id'] ?>">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
