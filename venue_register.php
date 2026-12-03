<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Venue Registration - <?php echo $SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light d-flex flex-column min-vh-100">

    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.html"><?php echo $SITE_NAME; ?></a>
            <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h3 fw-bold mb-1">Venue Registration</h1>
                        <p class="text-muted small mb-4">Set up your manager account and register your pickleball venue.</p>

                        <form action="venue_register_process.php" method="POST" enctype="multipart/form-data">

                            <fieldset class="mb-4">
                                <legend class="h6 fw-bold text-primary border-bottom pb-2 mb-3">1) Manager Account</legend>

                                <div class="mb-3">
                                    <label for="full_name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" required maxlength="100">
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-sm-6">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" class="form-control" id="password" name="password" required minlength="8">
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="confirm_password" class="form-label">Confirm Password</label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="mb-4">
                                <legend class="h6 fw-bold text-primary border-bottom pb-2 mb-3">2) Venue Details</legend>

                                <div class="mb-3">
                                    <label for="venue_name" class="form-label">Venue Name</label>
                                    <input type="text" class="form-control" id="venue_name" name="venue_name" required>
                                </div>

                                <div class="mb-3">
                                    <label for="address" class="form-label">Venue Address</label>
                                    <input type="text" class="form-control" id="address" name="address" required>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-sm-6">
                                        <label for="city" class="form-label">City</label>
                                        <input type="text" class="form-control" id="city" name="city" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="contact_number" class="form-label">Contact Number</label>
                                        <input type="tel" class="form-control" id="contact_number" name="contact_number" required maxlength="20">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Type description here"></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="venue_photo" class="form-label">Venue Photo</label>
                                    <input type="file" class="form-control" id="venue_photo" name="venue_photo" accept=".jpg,.png,.jpeg">
                                </div>
                            </fieldset>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Register Venue</button>
                            </div>
                        </form>

                        <p class="text-center text-muted small mt-4 mb-0">
                            Already have an account? <a href="login.php">Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>