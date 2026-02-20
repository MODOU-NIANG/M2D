<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>voici la liste des etudiants</title>
</head>
<body>
    <div>
        <h1>voici la liste des etudiants</h1>
    @if ( 4+4==8)
    <button>valider</button>

    @else

    <button>fermer</button>

     @endif
    </div>
    <ol>
        @foreach ($etudiants as $ligne)
        <li>{{$ligne}}</li>

        @endforeach

</ol>
    
 
</body>
</html>