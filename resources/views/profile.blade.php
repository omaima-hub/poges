<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<style>
    body {

    }

    h1 {
        position: relative;
        text-align: center;
        color: black;
        font-weight: 700;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        margin-bottom: 30px;
        background-color: #0000;
    }

    h2 {
        color: black;
        font-size: 1.5rem;
        margin-top: 20px;
    }

    p {
        margin-top: 25px;
    }

    a {
        background-color: #ff6b6b;
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
        font-weight: 600;
    }

    a:hover {
        background-color: #ee5a52;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        color: white;
    }

    .alert {
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        font-weight: 500;
    }

    hr {
        border-color: rgba(255, 255, 255, 0.3);
    }

    .container {
        background: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        max-width: 500px;
        width: 100%;
    }

    .alert {
        margin-bottom: 20px;
        color: #155724;
        background-color: #d4edda;";

    }
</style>
<body>
    <h1 style={}>Profile</h1>
    <hr>
    @if(session('message'))
        <div class="alert">{{session('message')}}</div>
    @endif
    <hr>
    <h2 class="container">Bonjour {{$nom}} {{$age}} ans</h2>
    <p>
        <a href="{{route('destroy')}}">Se deconecter</a>
    </p>
</body>
</html>