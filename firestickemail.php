<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Firestick Emails</title>
        <style>
            body { text-align: center; font-family: Arial, sans-serif; margin: 20px; }
            h1 { text-align: center; }
            th { border-style: solid; border-width: .5px; padding: 6px 12px; background-color: #f2f2f2; }
            td { border-style: solid; border-width: .5px; padding: 6px 12px; }
            table { text-align: center; width: 100%; border-collapse: collapse; margin-top: 20px; }
            form { margin: 20px auto; }
            input[type="number"] { padding: 4px 8px; }
            input[type="submit"] { padding: 4px 12px; cursor: pointer; }
        </style>
    </head>

    <body>

        <h1>Firestick Emails</h1>

        <form action="firestickemail.php" method="post">
            # of emails needed:
            <input type="number" name="emails" min="1" max="500" value="<?php echo isset($_POST['emails']) ? (int)$_POST['emails'] : ''; ?>" />
            <input type="submit" value="Generate">
        </form>
        <br>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['emails'])) {
            $n = (int)$_POST['emails'];

            if ($n < 1 || $n > 500) {
                echo '<p style="color:red;">Please enter a number between 1 and 500.</p>';
            } else {
                echo '<table>';
                echo '<tr><th>#</th><th>Amazon E-mail</th><th>Password</th></tr>';

                for ($i = 1; $i <= $n; $i++) {
                    $email = htmlspecialchars('firestick' . $i . '@mobilerepairtechs.com', ENT_QUOTES, 'UTF-8');
                    echo "<tr><td>{$i}.</td><td>{$email}</td><td>****</td></tr>";
                }

                echo '</table>';
            }
        }
        ?>

    </body>
</html>
