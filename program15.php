<?php
$players = array(
    "NEYMAR JR" => 100000000000,
    "COUTINHO" => 70000000,
    "FIRMINHO" => 30000000,
    "CASEMERO" => 50000000,
    "THIAGO SILVA" => 40000000
);
// Sort by salary in descending order
arsort($players);
?>
<html>
<body style="background:#99FF99;font-family:Arial;">
<h2 style="color:blue"align="center">BRAZIL FOOTBALL PLAYERS SALARY</h2>
<table border="1" cellpadding="10" align="center"
style="background:#FFFF66;">
<tr>
<th>Sl no</th>
<th>Player Name</th>
<th>Salary (Rs.)</th>
</tr>
<?php
$i = 1;
foreach($players as $name => $salary)
{
?>
<tr>
<td><?php echo $i; ?></td>
<td><?php echo $name; ?></td>
<td><?php echo number_format($salary); ?></td>
</tr>
<?php
    $i++;
}
?>
</table>
</body>
</html>
