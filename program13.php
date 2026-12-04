<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $number = $_POST['number'];
    $units = (float)$_POST['units'];
    $load = (float)$_POST['load'];
    $category = $_POST['category'];
    if($category == "Domestic")
    {
        if($units <= 50)
            $bill = $units * 3.35;
        else if($units <= 100)
            $bill = 50*3.35 + ($units-50)*4.25;
        else if($units <= 150)
            $bill = 50*3.35 + 50*4.25 + ($units-100)*5.35;
        else
            $bill = 50*3.35 + 50*4.25 + 50*5.35 + ($units-150)*7.20;
        $fixed = 50;
    }
    else if($category == "LT-IV(A)")
    {
        if($load <= 10)
        {
            $bill = $units * 5.90;
            $fixed = 140;
        }
        else if($load <= 20)
        {
            $bill = $units * 5.95;
            $fixed = $load * 95;
        }
        else
        {
            $bill = $units * 6.00;
            $fixed = $load * 215;
        }
    }
    else
    {
        $bill = $units * 6.25;
        $fixed = $load * 420;
    }
    $total = $bill + $fixed;
    $due = date("d-m-Y",strtotime("+15 days"));
    $disconnect = date("d-m-Y",strtotime("+25 days"));
}
?>
<html>
<body style="background:black;font-family:Arial;">
<div style="background:white;width:350px;margin:40px auto;padding:20px;">
<h1 style="text-align:center"><b>KSEB</b></h1>
<h2>Electricity Bill</h2>
<form method="POST">
Consumer Name:
<input type="text" name="name" required><br><br>
Consumer Number:
<input type="text" name="number" required><br><br>
Category:
<select name="category">
<option value="Domestic">Domestic</option>
<option value="LT-IV(A)">LT-IV(A) Industrial</option>
<option value="HT-I(A)">HT-I(A) Industrial</option>
</select><br><br>
Units Consumed:
<input type="number" name="units" min="0" required><br><br>
Connected Load (kW):
<input type="number" name="load" min="0.01" step="0.01" required><br><br>
<button type="submit" name="submit">Generate Bill</button>
</form>
<?php
if(isset($_POST['submit']))
{
?>
<hr>
<h3>Bill Details</h3>
Name: <?php echo htmlspecialchars($name); ?><br><br>
Consumer Number: <?php echo htmlspecialchars($number); ?><br><br>
Category: <?php echo $category; ?><br><br>
Units: <?php echo $units; ?><br><br>
Energy Charge: Rs. <?php echo number_format($bill,2); ?><br><br>
Fixed Charge: Rs. <?php echo number_format($fixed,2); ?><br><br>
Total Bill: Rs. <?php echo number_format($total,2); ?><br><br>
<hr>
Due Date: <?php echo $due; ?><br><br>
Disconnection Date: <?php echo $disconnect; ?><br><br>
<?php
}
?>
</div>
</body>
</html>
