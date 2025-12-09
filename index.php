<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Student Search</title>

  <!-- Welcome the user -->
  <script src="scripts/main.js"></script>

  <!-- Styling -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles/main.css">
</head>

<body>
  <h1>Student Search</h1>

  <p>Michael Freeman</p>
  <p>December 8th, 2025</p></br></br></br></br></br>

  <h2>Search by Last Name</h2>
  <form action="search.php" method="POST">
      <label for="lastname">Enter Last Name:</label>
      <input type="text" name="lastname" id="lastname" required>
      <input type="submit" value="Search">
  </form>
</body>
</html>
