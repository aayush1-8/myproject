<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bootstrap Simple Form</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5 w-50">
    <div class="card shadow p-4">
      <h3 class="text-center mb-4 ">Registration Form</h3>
      <form action="./get.php" method="get" class="row g-3" >
        
        <div class="mb-3">
          <label for="name" class="form-label">Full Name</label>
          <input type="text" class="form-control" id="name" placeholder="Enter your name" name="name" required>
        </div>

     
        <div class="mb-3">
          <label for="age" class="form-label">Age</label>
          <input type="number" class="form-control" id="age" placeholder="Enter your age" name="age" required>
        </div>

        
        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" class="form-control" id="email" placeholder="Enter your email" name="email" required>
        </div>

    
        <div class="mb-3">
          <label for="address" class="form-label">Address</label>
          <textarea class="form-control" id="address" rows="3" placeholder="Enter your address" name="address"></textarea>
        </div>
        
        <div class="text-center">
          <button type="submit" class="btn btn-primary w-25 ">Submit</button>
        </div>
      </form>
       <?php if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['name'])): ?>
      <div class="mt-4 p-3 border rounded bg-light">
        <h5 class="text-center">Submitted Information</h5>
        <p><strong>Name:</strong> <?php echo ($_GET['name']); ?></p>
        <p><strong>Age:</strong> <?php echo ($_GET['age']); ?></p>
        <p><strong>Email:</strong> <?php echo($_GET['email']); ?></p>
        <p><strong>Address:</strong> <?php echo ($_GET['address']); ?></p>
      </div>
      <?php endif; ?>
    </div>
  </div>


</body>
</html>
