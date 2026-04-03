<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punjab University Admissions</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Punjab University Admissions</h2>

    <?php
    if (isset($_GET['success']) && $_GET['success'] == 1) {
        echo '<div class="alert alert-success">Admission Record Saved</div>';
    }
    ?>

    <form action="process_admission.php" method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Student Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>

        <div class="mb-3">
            <label for="marks" class="form-label">Matric Marks</label>
            <input type="number" class="form-control" id="marks" name="marks" min="0" max="1100" required>
        </div>

        <button type="submit" class="btn btn-primary">Submit Admission</button>
    </form>
</div>

<!-- Bootstrap JS (Optional for alerts or interactivity) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>