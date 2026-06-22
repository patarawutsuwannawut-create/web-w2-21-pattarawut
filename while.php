<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรแกรมแม่สูตรคูณ (While Loop)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php
        // แสดงหัวข้อเหมือนหน้าแรกเป๊ะ ๆ
        echo "<h1 style='color:blue'>งานที่ 1 ภัทรวุฒิ สุวรรนาวุธ BIT.2/4 เลขที่21 (While Loop)</h1>";
    ?>

    <a href="index.php">For Loop</a> <br><br>

    <form action="" method="get">
        <label for="num">เลขแม่สูตรคูณ</label> <br>
        <input type="number" name="num" id="num" required>
        <input type="submit" value="คำนวณ">
    </form>

    <br>

    <?php
        if (isset($_GET["num"]) && $_GET["num"] !== "") {
            $num = intval($_GET["num"]);

            echo "<h3>สูตรคูณแม่ " . $num . " (คำนวณด้วย While Loop)</h3>";
            echo "<hr>";

            // --- ส่วนที่ต่างกัน: เปลี่ยนจาก For เป็น While ---
            
            $i = 1; // 1. กำหนดค่าเริ่มต้นของตัวคูณก่อนเข้าลูป

            while ($i <= 12) { // 2. เงื่อนไขสิ้นสุด (ตราบใดที่ $i ยังน้อยกว่าหรือเท่ากับ 12)
                
                // แสดงผลการคูณ
                echo $num . " x " . $i . " = " . ($num * $i) . "<br>";
                
                $i++; // 3. เพิ่มค่าทีละ 1 ในทุก ๆ รอบ (ถ้าลืมตัวนี้ลูปจะค้างหรือ Infinite Loop)
            }
            
            // ---------------------------------------------
        }
    ?>
    
</body>
</html>