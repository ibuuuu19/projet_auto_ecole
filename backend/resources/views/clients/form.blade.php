<!-- resources/views/client/form.blade.php -->
<form method="POST" action="{{ route('client.store') }}">
    @csrf
    <input name="nom" required placeholder="Nom">
    <input name="date_naissance" type="date" required placeholder="Date de naissance">
    <input name="lieu_naissance" required placeholder="Lieu de naissance">
    <input name="piece_identite" required placeholder="Numéro de pièce d'identité" minlength="8" maxlength="13">
    <input name="email" type="email" required placeholder="Email">
    <input name="telephone" placeholder="Téléphone">
    <button type="submit">Valider</button>
</form>
<!-- resources/views/form.blade.php -->