<?php
$hotel = $_GET['hotel'] ?? "Unknown";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Book Hotel - <?php echo $hotel; ?></title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f2f6fc;
            font-family: "Poppins", sans-serif;
        }

        .wrapper {
            max-width: 720px;
            margin: 50px auto;
            padding: 25px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            text-align: center;
            font-size: 28px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }

        .hotel-badge {
            display: block;
            text-align: center;
            background: #007aff;
            color: white;
            padding: 10px 16px;
            width: fit-content;
            margin: 10px auto 25px auto;
            border-radius: 30px;
            font-size: 15px;
        }

        label {
            font-size: 15px;
            font-weight: 600;
            color: #444;
            display: block;
            margin-bottom: 6px;
            margin-top: 18px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1.5px solid #cfd8e4;
            border-radius: 10px;
            font-size: 15px;
            background: #f9fbff;
            transition: all 0.25s ease;
        }

        input:focus {
            border-color: #007aff;
            background: white;
            box-shadow: 0 0 8px rgba(0, 122, 255, 0.25);
            outline: none;
        }

        .row {
            display: flex;
            gap: 15px;
        }

        .half {
            width: 50%;
        }

        .btn {
            width: 100%;
            margin-top: 30px;
            padding: 16px;
            font-size: 18px;
            background: #007aff;
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .btn:hover {
            background: #005fcc;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 122, 255, 0.35);
        }

        .back-link {
            text-align: center;
            margin-top: 18px;
        }

        .back-link a {
            color: #007aff;
            text-decoration: none;
            font-size: 16px;
            transition: 0.2s;
        }

        .back-link a:hover {
            text-decoration: underline;
            color: #005fcc;
        }
    </style>
</head>

<body>

    <div class="wrapper">

        <h2>Hotel Booking</h2>
        <span class="hotel-badge">🏨 <?php echo htmlspecialchars($hotel); ?></span>

        <form action="save_booking.php" method="POST">

            <input type="hidden" name="hotel" value="<?php echo $hotel; ?>">

            <label>Your Full Name</label>
            <input type="text" name="name" placeholder="Enter your full name" required>

            <label>Phone Number</label>
            <input type="text" name="phone" placeholder="98XXXXXXXX" required>

            <div class="row">
                <div class="half">
                    <label>From (City)</label>
                    <input type="text" name="from_city" placeholder="Ex: Kathmandu" required>
                </div>

                <div class="half">
                    <label>To (City)</label>
                    <input type="text" name="to_city" placeholder="Ex: Pokhara" required>
                </div>
            </div>

            <div class="row">
                <div class="half">
                    <label>Number of Persons</label>
                    <input type="number" name="persons" min="1" required>
                </div>

                <div class="half">
                    <label>Nights</label>
                    <input type="number" name="nights" min="1" required>
                </div>
            </div>

            <label>Check-in Date</label>
            <input type="date" name="checkin_date" required>

            <button class="btn">Confirm Booking</button>
        </form>

        <div class="back-link">
            <a href="details.php?hotel=<?php echo $hotel; ?>">← Back to Details</a>
        </div>

    </div>

</body>

</html>