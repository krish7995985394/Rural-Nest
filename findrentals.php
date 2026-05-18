<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rural entals</title>
  <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .search-bar {
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
        }

        .search-bar input[type="text"] {
            width: 100%;
            max-width: 400px;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #30fb00;
            border-radius: 5px;
        }

        .search-bar button {
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            background-color: #008073;
            color: #fff;
            cursor: pointer;
            border-radius: 5px;
            margin-left: 10px;
        }

        .section {
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .buttons-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .button {
            padding: 10px 20px;
            border-radius: 5px;
            border: 1px solid #ccc;
            background-color: #f5f5f5;
            color: #333;
            cursor: pointer;
            flex: 1;
            text-align: center;
            min-width: 100px;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        .button.active {
            background-color:#1e97e0;
            color: #fff;
        }

        .hidden {
            display: none;
        }
    </style>
</head>
<body> 
<form action="#" method="post">
<div class="areas">
		<label for="cars">Area:</label>
			<select name="select area" id="select area">
				<option value="select area">select area</option>
  				<option value="Gudlavalleru">Gudlavalleru</option>
  				<option value="vijayawada">vijayawada</option>
  				

			</select>
</div><tab>


<div class="search-bar">
    <input type="text" placeholder="Enter your Landmark">
     <a href="display.php">Search</a>
</div>

<div class="section">
    <div class="section-title">Looking For</div>
    <div class="upload-options">
                    <input type="radio" id="full-house" name="htype" value="FullHouse">FullHouse
                    <input type="radio" id="pg-hostel"  name="htype" value="PG/Hostel">PG/Hostel
                </div>

                <div id="bhk-options" class="hidden">
                    <label>Select Room Type:</label><br>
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

   <script>
        const fullHouseRadio = document.getElementById('full-house');
        const pgHostelRadio = document.getElementById('pg-hostel');
        const bhkOptions = document.getElementById('bhk-options');
        const pgHostelOptions = document.getElementById('pg-hostel-options');
        const rk1Radio = document.getElementById('rk-1');
        const bhk1Radio = document.getElementById('bhk-1');
        const bhk2Radio = document.getElementById('bhk-2');
        const bhk3Radio = document.getElementById('bhk-3');
      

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