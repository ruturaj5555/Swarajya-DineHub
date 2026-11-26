<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect and sanitize form data
    $name       = mysqli_real_escape_string($conn, $_POST['name']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $phone      = mysqli_real_escape_string($conn, $_POST['phone']);
    $num_people = mysqli_real_escape_string($conn, $_POST['number']);
    $date       = mysqli_real_escape_string($conn, $_POST['date']);
    $time       = mysqli_real_escape_string($conn, $_POST['time']);
    $comments   = mysqli_real_escape_string($conn, $_POST['comments']);
    $newsletter = isset($_POST['newsletter']) ? 'yes' : 'no';

    // Insert into database
    $sql = "INSERT INTO reservations (name, email, phone, num_people, date, time, comments, newsletter)
            VALUES ('$name', '$email', '$phone', '$num_people', '$date', '$time', '$comments', '$newsletter')";

    if (mysqli_query($conn, $sql)) {
        $success = true;
    } else {
        $error = "Something went wrong: " . mysqli_error($conn);
    }
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Confirmed | Swarajya Hotel</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Big+Shoulders+Text:wght@400;700&display=swap');
        body {
            font-family: 'Big Shoulders Text', cursive;
            background-color: #f3f3f3;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .box {
            background: #fff;
            padding: 50px 40px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            max-width: 480px;
            width: 90%;
        }
        .box h2 { font-size: 2rem; margin-bottom: 15px; }
        .success { color: #4CAF50; }
        .error-msg { color: #e53935; }
        .btn-home {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 30px;
            background: #333;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-size: 1.1rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .btn-home:hover { background: #555; color: #fff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="box">
        <?php if (isset($success) && $success): ?>
            <h2 class="success">✔ Reservation Confirmed!</h2>
            <p style="font-size:1.2rem;">Thank you, <strong><?php echo htmlspecialchars($name); ?></strong>!<br>
            Your table for <strong><?php echo $num_people; ?></strong> on
            <strong><?php echo date("d M Y", strtotime($date)); ?></strong>
            at <strong><?php echo date("h:i A", strtotime($time)); ?></strong> has been booked.</p>
            <p>We will contact you at <strong><?php echo htmlspecialchars($phone); ?></strong> for confirmation.</p>
        <?php else: ?>
            <h2 class="error-msg">❌ Booking Failed</h2>
            <p><?php echo isset($error) ? htmlspecialchars($error) : "Invalid request."; ?></p>
        <?php endif; ?>
        <a href="index.html" class="btn-home">Back to Home</a>
    </div>
</body>
</html>
