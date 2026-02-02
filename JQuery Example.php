<?php
$conn = new mysqli("localhost", "root", "", "company_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$message = "";
if (isset($_POST['save_employee'])) {
    $eid = $_POST['eid'];
    $ename = $_POST['ename'];
    $dob = $_POST['dob'];   
    $designation = $_POST['designation'];
    $salary = $_POST['salary'];
    if(empty($eid) || empty($ename) || empty($salary)) {
        $message = '<p style="color:red">Please fill all required fields</p>';
    }
    else if(!is_numeric($salary)) {
        $message = '<p style="color:red">Salary should be a number</p>';
    }
    else {
        $sql = "INSERT INTO employees (eid, ename, dob, designation, salary) VALUES ('$eid', '$ename', '$dob', '$designation', '$salary')";
        
        if ($conn->query($sql) === TRUE) {
            $message = '<p style="color:green">Employee added successfully!</p>';
            $eid = $ename = $dob = $designation = $salary = "";
        } else {
            $message = '<p style="color:red">Error: ' . $conn->error . '</p>';
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
</head>
<body>
    <h2>Add New Employee</h2>
    <?php if($message) echo $message; ?>
    <form method="post">
        Employee ID: <input type="text" name="eid" value="<?php echo $eid ?? ''; ?>"><br><br>
        
        Full Name: <input type="text" name="ename" value="<?php echo $ename ?? ''; ?>"><br><br>
        
        Birthday: <input type="date" name="dob" value="<?php echo $dob ?? ''; ?>"><br><br>
        
        Designation: <input type="text" name="designation" value="<?php echo $designation ?? ''; ?>"><br><br>
        
        Salary: <input type="text" name="salary" value="<?php echo $salary ?? ''; ?>"><br><br>
        
        <input type="submit" name="save_employee" value="Save">
    </form>
</body>
</html>