<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>House Rent Upload</title>
    <style>
        /* Basic styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #4CAF50;
            color: white;
            padding: 20px;
            text-align: center;
        }

        main {
            display: flex;
            justify-content: center;
            align-items: center;
            height: calc(100vh - 60px);
        }

        .upload-form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 500px;
        }

        .upload-form h2 {
            margin-bottom: 20px;
            font-size: 1.5em;
            color: #333;
        }

        .upload-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        .upload-form input[type="text"],
        .upload-form textarea,
        .upload-form input[type="file"],
        .upload-form input[type="tel"]
          {
            width: 500px;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .upload-form textarea {
            resize: vertical;
        }

        .upload-form button {
            background-color: #4CAF50;
            color: white;
            padding: 15px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        .upload-form button:hover {
            background-color: #45a049;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .upload-form {
                padding: 15px;
            }

            .upload-form h2 {
                font-size: 1.2em;
            }

            .upload-form button {
                padding: 12px 18px;
                font-size: 14px;
            }
        }

        /* Additional styles for new features */
        .hidden {
            display: none;
        }

        .upload-options {
            margin-bottom: 20px;
        }

        .upload-options input[type="radio"] {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <header>
        <h1>House Details</h1>
    </header>
    <main>
        <section class="upload-form">
            <h2>Upload Photos and Details</h2>
            <form action="houseownerupload.php" method="POST" enctype="multipart/form-data">
                

                <label for="phone-number">Phone Number:</label>
                <input type="tel" id="phone-number" name="phonenumber" required>

             <label for="property-title">Property Title:</label>
                <input type="text" id="property-title" name="propertytitle" required>

                <label for="Pannumber">Pan Card Number:</label>
                <input type="text" id="pannumber" name="pancardnumber" required>

                <label for="adhar number">Adhar Number:</label>
                <input type="text" id="adhar number" name="adharnumber" required>

                <label for="address">Address:</label>
                <input type="text" id="address" name="address" required>
                
                <label for="nearbylocation">Near By Location (Landmark) :</label>
                <input type="text" id="nearbyloation" name="nearbylocation" required>

                <label>Upload For:</label>
                <div class="upload-options">
                    <input type="radio" id="full-house" name="htype" value="FullHouse">FullHouse
                    <input type="radio" id="pg-hostel"  name="htype" value="PG/Hostel">PG/Hostel
                </div>

                <div id="bhk-options" class="hidden">
                    <label>Select Room Type:</label>
                    <div class="upload-options">
                        <input type="radio" id="rk-1"  name="rtype" value="1RK">1RK
                        <input type="radio" id="bhk-1" name="rtype" value="1BHK">1BHK
                        <input type="radio" id="bhk-2" name="rtype" value="2BHK">2BHK
                        <input type="radio" id="bhk-3" name="rtype" value="3BHK">3BHK
                    </div>
                </div>

                
                 
                    <div id="pg-hostel-options" class="hidden">
                        <label>Room Type:</label>
                        <input type="radio" id="single-room" name="rtype" value="Single Room">Single Room
                        <input type="radio" id="double-room" name="rtype" value="Double Room">Double Room Sharing
                        <input type="radio" id="triple-room" name="rtype" value="Triple Room">Triple Room Sharing
                        <input type="radio" id="four-room"   name="rtype" value="Four Room">Four Room Sharing
                          </div>

                </div>
                <label for="property-image" id="image-label" class="hidden">Upload Photos:</label>
                <input type="file" id="property-image" name="image" accept="image/*" multiple class="hidden" required>
                <input type="submit" name="submit" value="Submit"/>
            </form>
        </section>
    </main>

    <script>
        const fullHouseRadio = document.getElementById('full-house');
        const pgHostelRadio = document.getElementById('pg-hostel');
        const bhkOptions = document.getElementById('bhk-options');
        const pgHostelOptions = document.getElementById('pg-hostel-options');
        const rk1Radio = document.getElementById('rk-1');
        const bhk1Radio = document.getElementById('bhk-1');
        const bhk2Radio = document.getElementById('bhk-2');
        const bhk3Radio = document.getElementById('bhk-3');
        const imageLabel = document.getElementById('image-label');
        const propertyImage = document.getElementById('property-image');

        fullHouseRadio.addEventListener('change', () => {
            bhkOptions.classList.remove('hidden');
            pgHostelOptions.classList.add('hidden');
            imageLabel.classList.add('hidden');
            propertyImage.classList.add('hidden');
        });

        pgHostelRadio.addEventListener('change', () => {
            bhkOptions.classList.add('hidden');
            pgHostelOptions.classList.remove('hidden');
            imageLabel.classList.remove('hidden');
            propertyImage.classList.remove('hidden');
            propertyImage.setAttribute('multiple', false);
            propertyImage.setAttribute('required', true);
        });

        rk1Radio.addEventListener('change', () => {
            updateImageInput(3);
        });

        bhk1Radio.addEventListener('change', () => {
            updateImageInput(3);
        });

        bhk2Radio.addEventListener('change', () => {
            updateImageInput(4);
        });

        bhk3Radio.addEventListener('change', () => {
            updateImageInput(5);
        });

        function updateImageInput(count) {
            propertyImage.setAttribute('multiple', true);
            propertyImage.setAttribute('required', true);
            propertyImage.setAttribute('max', count);
            imageLabel.classList.remove('hidden');
            propertyImage.classList.remove('hidden');
        }
    </script>
</body>
</html>