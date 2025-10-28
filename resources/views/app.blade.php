<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<form method="POST" action="{{ route('index.app') }}">
@csrf

<input type="text" name="titre">
<button type="submit">envoyer</button>
</form>
</body>
</html>

 @forelse ($tasks as $task)
        
        {{$task->titre}}
        
       @empty
           pas de tache
       @endforelse