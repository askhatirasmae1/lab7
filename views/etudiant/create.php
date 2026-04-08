<h2>Ajouter étudiant</h2>

<form method="post" action="/etudiants/store">

<label>CNE
<input type="text" name="cne" required>
</label>

<label>Nom
<input type="text" name="nom" required>
</label>

<label>Prénom
<input type="text" name="prenom" required>
</label>

<label>Email
<input type="email" name="email" required>
</label>

<label>Filière
<select name="filiere_id">
    <option value="1">Génie Logiciel</option>
    <option value="2">Réseaux</option>
    <option value="3">IIA</option>
</select>
</label>

<button type="submit">Enregistrer</button>

</form>