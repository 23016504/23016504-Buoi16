<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="UTF-8">
        <title>Form dat tour</title>
    </head>
    <body>
        <p>Dat tour</p>

        <form method="post">
            <label>Ho ten:</label>
            <input type="text" name="hoten"><br><br>

            <label>Diem den:</label>
            <select name="diemden">
                <option value="Da Lat">Da Lat</option>
                <option value="Hue">Hue</option>
                <option value="Da Nang">Da Nang</option>
             </select><br><br>

            <label>So nguoi:</label>
            <input type="number" name="songuoi"><br><br>

            <button type="submit" name="Dattour">Dat tour</button>
        </form>

        <?php
          if (isset($_POST['hoten'])) {
            $hoten =$_POST["hoten"];
            $diemden =$_POST["diemden"];
            $songuoi =$_POST["songuoi"];
        
            echo "<h3>Thong tin dat tour:</h3>";
            echo "<p>Ho ten: " .$hoten . "</p>";
            echo "<p>Diem den: " .$diemden . "</p>";
            echo "<p>So nguoi: " .$songuoi . "</p>";
            
            }
        ?>
    </body>
</html>