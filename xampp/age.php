<!DOCTYPE html>
<html>
<body>

<form method="POST">
ชื่อผู้สมัคร: <input type="text" name="name"><br>
ปีเกิด(พ.ศ.): <input type="number" name="birth"><br>

กิจกรรม:
<select name="activity">
<option value="workshop">Workshop Programming</option>
<option value="hackathon">Hackathon</option>
<option value="ติ่ง24ชม">ติ่ง24ชม</option>
</select><br><br>

<input type="submit" value="สมัคร">
</form>

<?php
if($_POST){

$name = $_POST['name'];
$birth = $_POST['birth'];
$activity = $_POST['activity'];

$age = 2567 - $birth;

if($activity=="workshop") $min=15;
else if($activity=="hackathon") $min=18;
else $min=12;

/* แสดงค่าตัวแปร */
echo "ชื่อ: $name <br>";
echo "อายุ: $age ปี <br>";
echo "กิจกรรม: $activity <br><br>";

if($age >= $min)
echo "เข้าร่วมกิจกรรมได้";
else
echo "ไม่สามารถเข้าร่วมกิจกรรมได้";
}
?>

</body>
</html>