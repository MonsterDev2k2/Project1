<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: arial;
            font-size: 18px;
            background: <?php if (isset($_GET['page'])){
                echo $_GET['page'];
            }?>;
        }

        #navbar {
            width: 100%;
            height: auto;
            background: yellow;
            padding: 20px 100px;
            border-bottom: 2px solid black;
        }

        #navbar a {
            color: black;
            font-weight: bold;
            text-decoration: none;
            padding: 10px;
        }

        #navbar a:hover {
            color: red;
        }

        #navbar span {
            color: slategray;
        }
    </style>
</head>

<body>

    <div id="navbar">
        <a href="?page=blue">Blue</a> |
        <a href="?page=red">Red</a> |
        <a href="?page=yellow">Yellow</a> |
        <a href="?page=white">Default</a>
        <span>(Click the Link to change the Background)</span>
    </div>

</body>

</html>