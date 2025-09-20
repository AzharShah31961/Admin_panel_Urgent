<?php
include('config.php'); // Database connection

// Fetch all customers
$sql = "SELECT * FROM customers";
$result = $conn->query($sql);
?>
<?php
 include('header.php');
?>

  
<div class="container">
  <h2 class="mb-4">Registered Customers</h2>
  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Gender</th>
          <th>Email</th>
          <th>Phone No</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['c_id'] ?></td>
              <td><?= htmlspecialchars($row['First_name']) ?></td>
              <td><?= htmlspecialchars($row['Last_name']) ?></td>
              <td><?= ucfirst($row['Gender']) ?></td>
              <td><?= htmlspecialchars($row['Email']) ?></td>
              <td><?= $row['phone'] ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center text-muted">No customers found</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $conn->close(); ?>
<?php
 include('footer.php');
?>

