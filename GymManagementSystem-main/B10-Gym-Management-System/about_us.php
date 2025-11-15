<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - GRINDSPACE</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Bodoni MT, sans-serif;
        }
        /* Dark transparent background for the container */
        .about-container {
            margin-top: 20px;
            padding: 20px;
            background-color: rgba(117,83,61,0.7); /* Semi-transparent dark background */
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            color: white; /* White text color */
        }
        h3, h5 {
            font-weight: bold; /* Make the headings bold */
        }
        h3 {
            color: white;
            margin-left: 450px; /* Add left margin to move it to the right */
        }
        p {
            color: white;
        }
        .highlight {
            color: #007bff;
            font-weight: bold; /* Make the highlighted text bold */
        }
        .client-part {
            margin-top: 40px;
            
        }
        .client-part h4 {
            font-style: italic;
            margin-left: 50px;
            text-align: left;
        }
        /* Flexbox to align images side by side */
        .client-part .client {
            list-style: none;
            padding: 0;
            display: flex;  /* Use flexbox to align items horizontally */
            justify-content: center;  /* Center the content */
            gap: 130px;  /* Space between images */
            align-items: center;  /* Vertically center the content */
        }
        .client-part .client li {
            text-align: center;
        }
        .client-part .client li img {
            border-radius: 50%;
            margin-bottom: 10px;
        }
        /* Adjust client names position, styling, and size */
        .client-part .client li h3, .client-part .client li h4 {
            margin-top: 10px; /* Add spacing between the photo and name */
            font-style: italic; /* Retain italic style */
            font-weight: normal; /* Remove bold styling */
            font-size: 30px; /* Set equal font size for both names */
            color: brown;
        }
        /* Move the second client's photo slightly to the left */
        .client-part .client li:nth-child(2) img {
            margin-left: -500px; /* Adjust this value to move the second image left */
        }

        .client-part .client li {
            margin-left: 50px;
        }
        
    </style>
</head>
<body>
    <!-- About Us Section -->
    <div class="container about-container">
        <h3>ABOUT US</h3>
        <p>Welcome to the <span class="highlight">GRIND SPACE</span>, your one-stop solution for managing gym operations efficiently and effectively. An innovative gym management system designed to connect fitness enthusiasts with the perfect gym in their locality. Our platform ensures transparency by providing insights into gym communities while prioritizing member privacy and security.</p>
        
        <h5>Our Mission and Vision</h5>
        <p>Our mission is to empower gym owners, trainers, and fitness enthusiasts with a seamless platform that streamlines daily operations and fosters a thriving fitness community. With GRINDSPACE, managing memberships, tracking fitness progress, and organizing gym schedules has never been easier. We aim to bridge the gap between gym-goers and fitness facilities with a user-friendly, data-driven approach.</p>

        <h5>Features</h5>
        <ul>
            <li>Explore gyms in your locality with detailed information on facilities and membership types</li>
            <li>Filter gyms based on preferences such as unisex, women-only, or men-only spaces and view member insights securely</li>
            <li>Payment Tracking</li>
        </ul>

        <h5>Why Choose Us?</h5>
        <p>
            Our system is designed to streamline daily gym operations reduce administrative tasks, and provide a better experience for both gym members and management.
        </p>

        <h5>Contact Us</h5>
        <p>For inquiries or support, please reach out to our team:</p>
        <p>Email: <a href="mailto:support@emaill.com" style="color: #007bff;">support@emaill.com</a></p>
        <p>Contact: <a href="tel:+91 9999999999" style="color: #007bff;">+91 9999999999</a></p>
    </div>

    <!-- Client Section (Prajna & Nathasha) -->
    <section class="main-section client-part" id="client">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h4 style="font-style: italic; color: brown; text-align: left;">HI, THIS IS PRAJNA AND NATHASHA, BRINGING YOU THE MINDS BEHIND THE GYM MANAGEMENT SYSTEM - GRINDSPACE</h4>
                </div>
            </div>
            <ul class="client wow fadeIn delay-05s">
                <li>
                    <a href="#">
                        <img src="prajna.jpeg" height="130" width="130" alt="Prajna">
                        <h3></h3>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <img src="nat.jpg.jpeg" height="130" width="130" alt="Nathasha">
                        <h4></h4>
                    </a>
                </li>
            </ul>
        </div>
    </section>
</body>
</html>
