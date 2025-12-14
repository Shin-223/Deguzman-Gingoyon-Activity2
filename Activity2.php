<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Calculators Dashboard</title>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

    body {
        font-family: 'Roboto', sans-serif;
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        margin: 0;
        padding: 50px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        min-height: 100vh;
        color: #fff;
    }

    h1 {
        font-size: 60px;
        margin-bottom: 60px;
        text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
    }

    .card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        width: 320px;
        padding: 40px 30px;
        margin: 20px 0;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        text-align: center;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px rgba(0,0,0,0.5);
    }

    .card button {
        padding: 15px 30px;
        font-size: 18px;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        background: linear-gradient(45deg, #ff6b6b, #f06595);
        color: #fff;
        font-weight: bold;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .card button:hover {
        transform: scale(1.1);
        box-shadow: 0 8px 25px rgba(0,0,0,0.4);
    }

    @media (max-width: 450px) {
        h1 {
            font-size: 40px;
        }
        .card {
            width: 90%;
            padding: 30px 20px;
        }
        .card button {
            font-size: 16px;
            padding: 12px 25px;
        }
    }
</style>
</head>
<body>

<h1>Calculators</h1>

<!-- Age Calculator -->
<div class="card">
    <form action="Age.php" method="get">
        <button type="submit">Age Calculator</button>
    </form>
</div>

<!-- BMI Calculator -->
<div class="card">
    <form action="BMI.php" method="get">
        <button type="submit">BMI Calculator</button>
    </form>
</div>

<!-- Course Grade Calculator -->
<div class="card">
    <form action="CourceGrade.php" method="get">
        <button type="submit">Course Grade Calculator</button>
    </form>
</div>

</body>
</html>
