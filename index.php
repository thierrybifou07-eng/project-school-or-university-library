<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Calculatrice</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f2f2f2;
        }

        .calculatrice {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            width: 260px;
        }

        #ecran {
            width: 250px;
            height: 50px;
            margin-bottom: 10px;
            font-size: 20px;
            text-align: right;
            padding: 5px;
        }

        .buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        button {
            height: 45px;
            font-size: 18px;
            cursor: pointer;
        }

        .egal {
            grid-column: span 2;
            background: #4CAF50;
            color: white;
        }
    </style>
</head>

<body>

    <div class="calculatrice">
        <input type="text" id="ecran" disabled>

        <div class="buttons">
            <button onclick="clearScreen()">C</button>
            <button onclick="addValue('%')">%</button>
            <button onclick="addValue('/')">/</button>

            <button onclick="addValue('7')">7</button>
            <button onclick="addValue('8')">8</button>
            <button onclick="addValue('9')">9</button>
            <button onclick="addValue('*')">*</button>

            <button onclick="addValue('4')">4</button>
            <button onclick="addValue('5')">5</button>
            <button onclick="addValue('6')">6</button>
            <button onclick="addValue('-')">-</button>

            <button onclick="addValue('1')">1</button>
            <button onclick="addValue('2')">2</button>
            <button onclick="addValue('3')">3</button>
            <button onclick="addValue('+')">+</button>

            <button onclick="addValue('0')">0</button>
            <button onclick="addValue('.')">.</button>
            <button class="egal" onclick="calculate()">=</button>
            <button onclick="backspace()">⌫</button>
        </div>
    </div>

    <script>
        let screen = document.getElementById("ecran");

        function addValue(value) {
            screen.value += value;
        }

        function clearScreen() {
            screen.value = "";
        }

        function calculate() {
            try {
                screen.value = eval(screen.value);
            } catch (error) {
                alert("Expression invalide");
                screen.value = "";
            }
        }
        function backspace() {
            screen.value = screen.value.slice(0, -1);
        }
    </script>
</body>

</html>