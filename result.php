<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลลัพธ์การคำนวณ</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        .result-box {
            background-color: #e8f5e9;
            border-left: 5px solid #4caf50;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 0 8px 8px 0;
            text-align: left;
        }
        .result-box p {
            margin: 8px 0;
            font-size: 16px;
            color: #2e7d32;
        }
        .highlight {
            font-size: 24px;
            font-weight: bold;
            color: #1b5e20;
        }
        .btn-back {
            display: inline-block;
            width: 100%;
            background-color: #2196f3;
            color: white;
            padding: 14px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            box-sizing: border-box;
            transition: background-color 0.3s;
        }
        .btn-back:hover {
            background-color: #1e88e5;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>ผลการแปลงหน่วย</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['gallons'])) {
        // รับค่าและแปลงเป็นตัวเลขชนิด float
        $gallons = floatval($_POST['gallons']);
        
        // สูตรคำนวณ: แกลลอน * 3.785
        $liters = $gallons * 3.785;

        // แสดงผลลัพธ์
        echo '<div class="result-box">';
        echo '<p>สูตรคำนวณ: ' . number_format($gallons, 3) . ' gal × 3.785</p>';
        echo '<p>ผลลัพธ์: <span class="highlight">' . number_format($liters, 3) . ' L</span></p>';
        echo '</div>';
    } else {
        echo '<p style="color: red; margin-bottom: 20px;">ไม่พบข้อมูลการคำนวณ กรุณากลับไปกรอกข้อมูลใหม่อีกครั้ง</p>';
    }
    ?>

    <a href="index.php" class="btn-back">กลับไปหน้าแรก</a>
</div>

</body>
</html>