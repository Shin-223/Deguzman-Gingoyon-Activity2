<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Course Grade Calculator</title>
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
        width: 400px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        text-align: center;
    }

    h2 {
        margin-bottom: 25px;
        color: #333;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    label {
        margin-top: 15px;
        font-weight: bold;
    }

    input[type="number"] {
        padding: 12px 15px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-bottom: 10px;
        font-size: 16px;
        outline: none;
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
        font-weight: bold;
    }

    @media (max-width: 450px) {
        .card { width: 95%; padding: 30px 20px; }
        input[type="number"], .btn { font-size: 15px; padding: 12px; }
    }
</style>
</head>
<body>

<div class="card">
    <h2>Course Grade Calculator</h2>

    <form method="post">
        <?php for($i=1; $i<=5; $i++): ?>
            <label for="grade<?= $i ?>">Grade <?= $i ?> (%):</label>
            <input type="number" id="grade<?= $i ?>" name="grade<?= $i ?>" min="0" max="100">
            <label for="credit<?= $i ?>">Credits <?= $i ?>:</label>
            <input type="number" id="credit<?= $i ?>" name="credit<?= $i ?>" min="0" max="10">
        <?php endfor; ?>

        <button type="submit" name="calculate_gpa" class="btn">Calculate GPA</button>
    </form>

    <?php
    if(isset($_POST['calculate_gpa'])){
        $grades = [$_POST['grade1'], $_POST['grade2'], $_POST['grade3'], $_POST['grade4'], $_POST['grade5']];
        $credits = [$_POST['credit1'], $_POST['credit2'], $_POST['credit3'], $_POST['credit4'], $_POST['credit5']];
        $total_points = $total_credits = 0;

        for($i=0; $i<5; $i++){
            if($grades[$i] !== '' && $credits[$i] !== ''){
                $grade = intval($grades[$i]);
                $credit = intval($credits[$i]);
                if($grade >= 90) $gpa_point = 4.0;
                elseif($grade >= 80) $gpa_point = 3.0;
                elseif($grade >= 70) $gpa_point = 2.0;
                elseif($grade >= 60) $gpa_point = 1.0;
                else $gpa_point = 0.0;

                $total_points += $gpa_point * $credit;
                $total_credits += $credit;
            }
        }

        if($total_credits > 0){
            $gpa = $total_points / $total_credits;
            echo "<p>Your GPA is: ".number_format($gpa, 2)."</p>";
        } else {
            echo "<p>Please enter at least one grade and credit.</p>";
        }
    }
    ?>

    <!-- Back button -->
    <form action="Activity2.php">
        <button type="submit" class="btn btn-back">← Back to Dashboard</button>
    </form>

</div>
</body>
</html>
