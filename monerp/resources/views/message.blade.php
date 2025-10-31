<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Hello {{ $name }}</h2>
    <p>Ton âge est {{ $age }}</p>
    @if($tel)
        <p>Ton téléphone : {{ $tel }}</p>
    @endif

    
</body>
</html>