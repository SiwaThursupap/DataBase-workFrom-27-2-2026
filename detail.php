<html>
    <head>
        <title> Display Selected Student Information </title>
    </head>
    <body>

        <?php
        if (isset($_GET["ID_Student"]))
        {
            $strID_Student = $_GET["ID_Student"];
        }
        echo $strID_Student;

        require "connect.php";
        $sql = "SELECT student.ID_Student,
                    register.Regis_Year, 
                    register.Regis_Term,
                    subjects.ID_Subject,
                    subjects.Subject_Name,
                    subjects.Subject_Credit,
                    register_detail.Grade
                FROM student
                INNER JOIN register ON student.ID_Student = register.ID_Student
                INNER JOIN register_detail ON register.Regis_ID = register_detail.Regis_ID
                INNER JOIN subjects ON register_detail.ID_Subject = subjects.ID_Subject
                WHERE student.ID_Student = ?";
        $params = array($strID_Student);
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // fetch = หาผลข้อมูลเดียว fetchAll = หาหลายข้อมูล
        ?>
        
        <table width="600" border="1">
            <thead>
                <tr>
                    <th>รหัสวิชา</th>
                    <th>ชื่อวิชา</th>
                    <th>หน่วยกิต</th>
                    <th>เกรด</th>
                </tr>
            </thead>
            
            <tbody>
                <?php foreach ($result as $row) { ?>
                    <tr>
                        <td><?php echo $row["ID_Subject"];?></td>
                        <td><?php echo $row["Subject_Name"];?></td>
                        <td><?php echo $row["Subject_Credit"];?></td>
                        <td><?php echo $row["Grade"];?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <?php
        $conn = null;
        ?>
    </body>
</html>