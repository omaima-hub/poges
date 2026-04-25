<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
        body {
        
    }

    h1 {
        position: relative;
        text-align: center;
        color: white;
        font-weight: 700;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        margin-bottom: 30px;
        background-color: #0000;
    }

    h2 {
        color: white;
        font-size: 1.5rem;
        background-color:#000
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
    }
    input:hover{
        background-attachment: fixed;
        background-color: #ff6b6b
        border-radius: 10px
        box-shadow:
        0 4px 12px rgba(255, 107, 107, 0.4);
        
    }
    input{
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: 2px solid ##000;
        border-radius: 5px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    button{
        border-radius: 5px;
        padding: 10px 20px;
        background-color: #757d73;
        color: white;
        cursor: pointer;
        
    }
    td{
        font-size: 20px;
        font-weight:"bold"
        font-familly:"sans-serif"
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        margin-bottom: 30px;
        background-color: #0000;

    }
</style>
<body>
    <h2>Se Connecter</h2>
    <hr>
    <table>
        <td>
            <form action="{{route('store')}}" method="POST">
                @csrf
                <tr>
                    <td>Nom:</td>
                    <td><input type="text" name="nom"></td>
                </tr>
                <tr>
                    <td>Age:</td>
                    <td><input type="number" name="age"></td>
                </tr>
                <td>
                    <button>Envoyer</button>
                </td>
            </form>
        </td>
    </table>
</body>
</html>