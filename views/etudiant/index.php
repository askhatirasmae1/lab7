<h2>Liste des étudiants</h2>

<a href="/etudiants/create">➕ Ajouter étudiant</a>

<table border="1">
<thead>
<tr>
<th>ID</th>
<th>CNE</th>
<th>Nom</th>
<th>Prénom</th>
<th>Email</th>
</tr>
</thead>

<tbody>
<?php foreach($data ?? [] as $e): ?>
<tr>
<td><?= $e['id'] ?></td>
<td><?= $e['cne'] ?></td>
<td><?= $e['nom'] ?></td>
<td><?= $e['prenom'] ?></td>
<td><?= $e['email'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>