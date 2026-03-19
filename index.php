<!DOCTYPE html>
<html>
<head>
<title>BMI CALCULATOR</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container"> 

<form action="results.php" method ="post">
    <h1>bmi calculator</h1>
 <label for="firstname">First name:</label><br>

 <input type="text" id="fname" name="fname" required pattern="[A-Za-z] +"><br>

  <label for="lastname">last name:</label><br>

  <input type="text" id="lname" name="lname" required required pattern="[A-Za-z] +"><br>

<label for="age">age:</label><br>

<input type="integer"id = "age"name="age" required min="16">

<label for="weight">weight:</label>

<input type="weight" name="weight"required min="20" max="350"><br>

<label for="height">height:</label>

<input type="height"required step="0.01" required min="0.9" max="3"><br>

<button type="submit">Calculate</button>

</form>
</div>
</body>
</html>