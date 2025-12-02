<?php
// ----- HOTEL DATA -----
$hotels = [
    "Phewa" => [
        "name" => "Phewa Lakeside Resort",
        "location" => "Pokhara, Nepal",
        "price" => "8500",
        "image" => "https://upload.wikimedia.org/wikipedia/commons/2/22/Phewa_Lake_Pokhara.jpg",
        "desc" => "A beautiful lakeside resort near Phewa Lake with mountain views, free WiFi, breakfast, and premium hospitality."
    ],
    "Boudha" => [
        "name" => "Boudha Heritage Hotel",
        "location" => "Kathmandu, Nepal",
        "price" => "6200",
        "image" => "https://upload.wikimedia.org/wikipedia/commons/1/19/Boudhanath_Stupa%2C_Kathmandu.jpg",
        "desc" => "Traditional Nepali-style hotel located near Boudhanath Stupa. Offers free WiFi, breakfast, and peaceful ambiance."
    ],
    "Nagarkot" => [
        "name" => "Nagarkot Mountain View Resort",
        "location" => "Nagarkot, Nepal",
        "price" => "7800",
        "image" => "https://upload.wikimedia.org/wikipedia/commons/7/7f/Nagarkot_View.jpg",
        "desc" => "A stunning hilltop resort with panoramic Himalayan views, breakfast included, WiFi, and guided hiking options."
    ]
];

// GET SELECTED HOTEL
$id = $_GET['hotel'] ?? "Phewa";
$hotel = $hotels[$id];
?>

<!DOCTYPE html>
<html>

<head>
    <title><?php echo $hotel['name']; ?> - Details</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            max-width: 700px;
            margin: auto;
        }

        img {
            width: 100%;
            border-radius: 10px;
        }

        .btn {
            background: #ff7a00;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="card">
        <h2><?php echo $hotel['name']; ?></h2>
        <img src="<?php echo $hotel['image']; ?>">
        <p><b>Location:</b> <?php echo $hotel['location']; ?></p>
        <p><?php echo $hotel['desc']; ?></p>
        <p><b>Price:</b> Rs. <?php echo $hotel['price']; ?> / night</p>

        <a href="booking.php?hotel=<?php echo $id; ?>" class="btn">Book Now</a>
        <a href="hotel.html" class="btn" style="background:#0066cc;">Back</a>
    </div>

</body>

</html>