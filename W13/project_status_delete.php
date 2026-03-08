<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>php-id-w10</title>
        <!-- Bootstrap -->
        <link href="bootstrap/css/bootstrap.css" rel="stylesheet" type="text/css">
        <link href="bootstrap/css/bootstrap-theme.css" rel="stylesheet" type="text/css">
        <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
        <script src="bootstrap/js/jquery.min.js"></script>
        <!-- Include all compiled plugins (below), or include individual files as needed -->
        <script src="bootstrap/js/bootstrap.min.js"></script>        
        <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
            <script src="bootstrap/js/html5shiv.min.js"></script>
            <script src="bootstrap/js/respond.min.js"></script>
        <![endif]-->
    </head>
    <body>        
        <?php
    include 'connectdb.php'; // ตรวจสอบว่าไฟล์ชื่อนี้จริงๆ (บางที่ใช้ connect.php)

    // 1. รับค่า pst_id จาก URL
    // แนะนำให้เช็คก่อนว่ามีการส่งค่ามาไหมเพื่อกัน Error
    if(isset($_GET['pst_id'])) {
        $pst_id = $_GET['pst_id'];

        // 2. คำสั่ง SQL สำหรับลบ
        $sql = "DELETE FROM project_status WHERE pst_id='$pst_id'";
        
        // 3. ประมวลผล
        $result = mysqli_query($conn, $sql);

        if($result){
            // ลบสำเร็จ ให้เด้งกลับไปหน้าแสดงรายชื่อ (สมมติว่าชื่อ project_status_list.php)
            echo "<script>alert('ลบข้อมูลเรียบร้อยแล้ว'); window.location='project_status_list.php';</script>";
        } else {
            // ลบไม่สำเร็จ (อาจติด Foreign Key หรือ Error อื่นๆ)
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "ไม่มีรหัสที่ต้องการลบ";
    }

    mysqli_close($conn);
?>
    </body>
</html>