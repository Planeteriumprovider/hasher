<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Hasher</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        input, button {
            padding: 8px;
            font-size: 14px;
        }
        #output {
            margin-top: 15px;
            font-weight: bold;
            color: #333;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>

    <h2>Textfeld-Ausgabe</h2>
    <input type="text" id="eingabe" placeholder="Gib etwas ein...">
    <button onclick="zeigeText()">Anzeigen</button>
    <div id="output"></div>

    <script>
        function zeigeText() {
            const feld = document.getElementById("eingabe");
            const ausgabe = document.getElementById("output");
            const text = feld.value.trim();
            if (text === "") {
                ausgabe.innerHTML = "<span class='error'>Bitte gib einen Text ein!</span>";
            } else {
                ausgabe.textContent = password_verify($eingabe, $hash) + text;
            }
        }
    </script>

</body>
</html>
