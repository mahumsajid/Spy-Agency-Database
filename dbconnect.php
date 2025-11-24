<?php
error_reporting(E_ALL);
ini_set('display_errors', 'On');
// Create connection to Oracle
$connect = oci_connect('USER', 'PASS','(DESCRIPTION=(ADDRESS=(PROTOCOL=TCP)(Host=)(Port=1521))(CONNECT_DATA=(SID=orcl)))');

if (!$connect) {
    $m = oci_error();
    echo $m['message'];
}
else {
    echo "Securely connected to the database.<br><br>";
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spy Agency Database</title>

    <style>
        body {
            font-family: 'Courier New', Courier, monospace; 
            background-color: #121212; 
            color: #00ff00;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
            flex-direction: column;
        }

        h1, h2, h3 {
            color: #00ff00; 
            margin-bottom: 15px;
        }

        p, label {
            font-size: 16px;
        }

        a {
            color: #00ff00;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
            border: 2px solid #00ff00;
        }

        table th, table td {
            padding: 10px;
            border: 1px solid #00ff00;
        }

        table th {
            text-align: left;
            background-color: #333;
        }

        input[type="text"], select {
            background-color: #333;
            border: 1px solid #00ff00;
            color: #00ff00;
            padding: 8px 12px;
            margin: 10px 0;
            width: 250px;
        }

        button {
            background-color: #333;
            color: #00ff00;
            border: 1px solid #00ff00;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background-color: #00ff00;
            color: #121212;
        }

        .form-container {
            background-color: #222;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            border: 2px solid #00ff00;
            width: 80%;
            max-width: 700px;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            text-align: left;
        }

        .message {
            background-color: #222;
            color: #ff6347;
            padding: 10px;
            border: 1px solid #ff6347;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Spy Agency Database</h1>
    <p>Welcome to the Spy Intelligence Agency Database. Interact with our systems securely and efficiently. Your mission awaits. </p>

    <?php
    if ($connect) {
        echo "<div class='message'>Connection with the database is active and your data is encrypted.</div>";
    }
    ?>

</div>

</body>
</html>