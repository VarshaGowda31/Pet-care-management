<!DOCTYPE html> 
<html lang="en"> 
<head> <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Payment Form</title>
 <style> input[type=text], select { width: 100%; padding: 12px 20px; margin: 8px 0; display: inline-block; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; } input[type=email], select { width: 100%; padding: 12px 20px; margin: 8px 0; display: inline-block; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; } input[type=submit] { width: 80%; background-color: #ffae14; color: white; padding: 14px 20px; margin: 8px 0; border: none; border-radius: 4px; cursor: pointer; } input[type=submit]:hover { background-color: #ffae14; } body { text-align: center; } div { border-radius: 5px; background-color: #f2f2f2; padding: 30px; display: inline-block; } </style> 
</head>
 <body background="https://img.freepik.com/free-vector/white-abstract-background_23-2148810113.jpg?w=2000"> 
<div> 
	<form action="pay.php" method="post"> 
<h2><font face="Rockwell"><b><u>Paws&Tails</b></u></font></h2>
	Price: <input type="text" name="price" value="1,50,000"><br> 
	Name: <input type="text" name="customername" required><br> 
	Email: <input type="email" name="email" required><br> 
	Contact No: <input type="text" name="contactno" required><br> 
	<input type="submit" name="submit" value="Proceed To Pay">
	 </form> 
</div> </body> </html>