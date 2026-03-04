<html>
<head>
    <title> Select to See Detail of Register</title>
</head>
<body>
    <?php
    require "connect.php";
    $sql = "SELECT * FROM student";

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    ?>
    <table width="800" border="1">
        <tr>
            <th width="150">
                <div align="center">รหัสนักศึกษา</div>
            </th>
            <th width="140">
                <div align="center">ชื่อ</div>
            </th>
            <th width="120">
                <div align="center">นามสกุล</div>
            </th>
        </tr>
        <?php
        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
        ?>
        <tr>
            <td>
                <a href="detail.php?ID_Student=<?php echo $result['ID_Student']; ?>">
                <?php echo $result["ID_Student"]; ?>
                </a>
            </td>
            <td>
                <?php echo $result["Student_firstName"]; ?>
            </td>
            <td>
                <?php echo $result["Student_lastName"]; ?>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
    <?php
    $conn = null;
    ?>
</body>
</html>