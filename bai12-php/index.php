<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        // code php viết ở đây

        // in ra màn hình
        echo "Hello, World!" . "<br>";

        // biến $Tên biến = giá trị
        $hoTen = "Duy Trong";
        $tuoi = 21;

        // nối chuỗi .
        echo $hoTen . " " . $tuoi . " tuổi";

        $soThuNhat = 10;
        $soThuHai = 20;

        // + - * / %
        $ketQua = $soThuNhat + $soThuHai;
        echo $ketQua;

        //+=, -=, *=, /=, %=
        $soThuNhat += $soThuHai;
        echo $soThuNhat;

        $diem = 5;
        if($diem < 4){
            echo "F";
        } 
        elseif($diem >= 4 && $diem < 5){
            echo "D";
        }
        elseif($diem >= 5 && $diem < 7){
            echo "C";
        }
        elseif($diem >= 7 && $diem < 8){
            echo "B";
        }
        else{
            echo "A";
        }
        echo "<br>";

        //8. switch case
        $color = "blue";
        switch($color){
            case "red":
                echo "RED";
                echo "<br>";
                break;
            case "blue":
                echo "BLUE";
                echo "<br>";
                break;
            default:
                echo "<br>";
                echo "no color";
                break;
        }

        for ($i = 0; $i < 100; $i++){
            echo $i . "<br>";
        }

        
    ?>
</body>
</html>