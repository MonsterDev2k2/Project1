<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
            margin: 0;
            padding: 0;
        }
        body{
            font-family: arial;
            font-size: 18px;
            background: white;
        }
        #navbar{
            width: 100%;
            height: auto;
            background: yellow;
            padding: 20px 100px;
            border-bottom: 2px solid black;
        }
        #navbar input{
            margin-right: 20px;
        }
        #navbar input:last-child{
            font-size: 18px;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px;
            background: red;
        }
        #navbar input:last-child:hover{
            color: yellow;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div id="navbar">
        <form method="POST">
            Blue <input type="radio" name="color" value="blue"/> 
            Red <input type="radio" name="color" value="red"/> 
            Yellow <input type="radio" name="color" value="yellow"/> 
            Default <input checked type="radio" name="color" value="white"/> 
            <input type="submit" name="sbm" value="Change Background"/>
        </form>
    </div>
    
</body>
</html>