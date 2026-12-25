<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Contrat {{ $contrat->reference }}</title>
</head>
<body>
    {!! nl2br($contrat->contenu_ia) !!}
</body>
</html>
