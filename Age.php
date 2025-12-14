<!DOCTYPE html>
<html>
<head>
    <title>Age Calculator</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: white;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 350px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .card h2 {
            margin-bottom: 25px;
            color: #333;
            font-size: 28px;
        }

        .card label {
            display: block;
            text-align: left;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        .card input {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .card input:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
        }

        .card .btn {
            padding: 10px 20px;
            margin: 5px 0;
            width: 100%;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .card .btn-calculate {
            background-color: #4CAF50;
            color: white;
        }

        .card .btn-calculate:hover {
            background-color: #45a049;
        }

        .card .btn-back {
            background-color: #f44336;
            color: white;
        }

        .card .btn-back:hover {
            background-color: #d32f2f;
        }

        .card p {
            margin-top: 20px;
            font-size: 18px;
            color: #333;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Age Calculator</h2>
    <form method="post">
        <label for="birth_year">Birth Year:</label>
        <input type="number" id="birth_year" name="birth_year" required min="1900" max="2023">

        <label for="birth_month">Birth Month:</label>
        <input type="number" id="birth_month" name="birth_month" required min="1" max="12">

        <label for="birth_day">Birth Day:</label>
        <input type="number" id="birth_day" name="birth_day" required min="1" max="31">

        <button type="submit" name="calculate_age" class="btn btn-calculate">Calculate Age</button>
    </form>

    <?php
    if (isset($_POST['calculate_age'])) {
        $year = intval($_POST['birth_year']);
        $month = intval($_POST['birth_month']);
        $day = intval($_POST['birth_day']);
        $current_year = date('Y');
        $current_month = date('m');
        $current_day = date('d');
        $age = $current_year - $year;
        if ($current_month < $month || ($current_month == $month && $current_day < $day)) {
            $age--;
        }
        echo "<p>Your age is: $age years old.</p>";
    }
    ?>

    <!-- Back button -->
    <button type="button" onclick="history.back()" class="btn btn-back">Back</button>
</div>

</body>
</html>
