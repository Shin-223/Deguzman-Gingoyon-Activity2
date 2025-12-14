<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BMI Calculator</title>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

    body {
        font-family: 'Roboto', sans-serif;
        background: #f0f2f5;
        margin: 0;
        padding: 50px 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        color: #333;
    }

    .card {
        background: #ffffff;
        border-radius: 20px;
        padding: 40px 30px;
        width: 360px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }

    .card h2 {
        text-align: center;
        margin-bottom: 30px;
        font-size: 28px;
        color: #333;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    label {
        margin-bottom: 5px;
        font-weight: bold;
        margin-top: 15px;
    }

    input[type="number"] {
        padding: 12px 15px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-bottom: 10px;
        font-size: 16px;
        outline: none;
        transition: all 0.2s ease;
    }

    input[type="number"]:focus {
        border-color: #4CAF50;
        box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
    }

    .btn {
        padding: 15px;
        margin-top: 20px;
        border: none;
        border-radius: 50px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        color: #fff;
        background: linear-gradient(45deg, #4CAF50, #45a049);
        transition: all 0.2s ease;
    }

    .btn:hover {
        transform: scale(1.03);
        background: linear-gradient(45deg, #45a049, #4CAF50);
    }

    .btn-back {
        background: linear-gradient(45deg, #2196F3, #1e88e5);
        margin-top: 15px;
    }

    .btn-back:hover {
        background: linear-gradient(45deg, #1e88e5, #2196F3);
        transform: scale(1.03);
    }

    p {
        margin-top: 20px;
        text-align: center;
        font-size: 18px;
        font-weight: bold;
        color: #333;
    }

    @media (max-width: 420px) {
        .card {
            width: 95%;
            padding: 30px 20px;
        }
        h2 {
            font-size: 24px;
        }
        input[type="number"], .btn {
            font-size: 15px;
            padding: 12px;
        }
    }
</style>
</head>
<body>

<div class="card">
    <h2>BMI Calculator</h2>
    <form method="post">
        <label for="height">Height (cm):</label>
        <input type="number" id="height" name="height" required min="50" max="250" step="0.1">

        <label for="weight">Weight (kg):</label>
        <input type="number" id="weight" name="weight" required min="1" max="300" step="0.1">

        <button type="submit" name="calculate_bmi" class="btn">Calculate BMI</button>
    </form>

    <?php
    if (isset($_POST['calculate_bmi'])) {
        $height = floatval($_POST['height']) / 100;
        $weight = floatval($_POST['weight']);
        $bmi = $weight / ($height * $height);
        $category = '';
        if ($bmi < 18.5) $category = 'Underweight';
        elseif ($bmi < 25) $category = 'Normal weight';
        elseif ($bmi < 30) $category = 'Overweight';
        else $category = 'Obese';
        echo "<p>Your BMI is: " . number_format($bmi, 2) . " ($category)</p>";
    }
    ?>

    <!-- Back button -->
    <form action="Activity2.php" style="text-align: center;">
        <button type="submit" class="btn btn-back">← Back to Dashboard</button>
    </form>
</div>

</body>
</html>
