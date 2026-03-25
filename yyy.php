<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            /* Using your delivery image as the main background */
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('pic.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .order-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            display: flex; /* Side-by-side layout */
            width: 600px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        /* Left Side: The Food Image */
        .food-image-section {
            width: 40%;
            background: #f8f8f8;
        }

        .food-image-section img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Right Side: The Form Details */
        .form-section {
            width: 60%;
            padding: 25px;
        }

        h3 { margin: 0; color: #333; font-size: 24px; }
        .cuisine { color: #777; font-size: 14px; margin: 5px 0; }

        .meta { margin: 10px 0; font-weight: bold; }
        .rating-display { color: #f39c12; margin-right: 15px; }

        label { display: block; margin: 15px 0 5px; font-weight: bold; color: #d35400; }
        
        input[type="number"] {
            width: 60px;
            padding: 8px;
            border: 2px solid #eee;
            border-radius: 8px;
        }

        /* Star Rating Logic */
        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }
        .star-rating input { display: none; }
        .star-rating label {
            font-size: 25px;
            color: #ddd;
            cursor: pointer;
            margin: 0;
            padding: 0 2px;
        }
        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input:checked ~ label { color: #f1c40f; }

        button {
            margin-top: 25px;
            width: 100%;
            background: #e67e22;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover { background: #d35400; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="order-card">
    <div class="food-image-section">
        <img src="camer delights.png" alt="Camer Delight">
    </div>

    <div class="form-section">
        <form action="offers.html" id="order-food">
            <h3>Camer Delight</h3>
            <p class="cuisine">Traditional • Local • Fresh</p>
            
            <div class="meta">
                <span class="rating-display">⭐ 4.3</span>
                <span style="color: #666;">⏱ 45-55 min</span>
            </div>

            <hr style="border: 0; border-top: 1px solid #eee;">

            <label for="quantity-2">Number of Plates</label>
            <input type="number" id="quantity-2" min="1" value="1">

            <label>Rate this dish</label>
            <div class="star-rating">
                <input type="radio" id="5" name="rate" value="5"><label for="5">★</label>
                <input type="radio" id="4" name="rate" value="4"><label for="4">★</label>
                <input type="radio" id="3" name="rate" value="3"><label for="3">★</label>
                <input type="radio" id="2" name="rate" value="2"><label for="2">★</label>
                <input type="radio" id="1" name="rate" value="1"><label for="1">★</label>
            </div>

            <button type="submit">Submit to Offers</button>
        </form>
    </div>
</div>

</body>
</html>