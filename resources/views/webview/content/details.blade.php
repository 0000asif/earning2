<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Lungi Product Details</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f5f5f5;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .main-img {
            width: 100%;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .thumbs {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .thumbs img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: .3s;
        }

        .thumbs img:hover {
            border: 2px solid #e63946;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .price {
            font-size: 26px;
            color: #d90429;
            font-weight: bold;
        }

        .old-price {
            text-decoration: line-through;
            margin-left: 10px;
            color: #888;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            margin-right: 7px;
            background: #d1f7c4;
            color: #1b8a04;
            border-radius: 5px;
            font-size: 14px;
        }

        .order-box {
            margin-top: 30px;
            background: #f0f0f0;
            padding: 20px;
            border-radius: 10px;
        }

        .order-box input,
        .order-box select {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .btn {
            width: 100%;
            padding: 14px;
            background: #e63946;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn:hover {
            background: #d90429;
        }

        .delivery-info {
            margin-top: 20px;
            font-size: 15px;
            color: #444;
        }

        @media(max-width:768px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .thumbs img {
                width: 70px;
                height: 70px;
            }
        }
    </style>

    <script>
        function changeImage(src) {
            document.getElementById("mainImage").src = src;
        }
    </script>

</head>

<body>

    <div class="container">

        <div class="grid">

            <!-- LEFT IMAGE SECTION -->
            <div>
                <img id="mainImage" src="https://via.placeholder.com/600x700" class="main-img">

                <div class="thumbs">
                    <img src="https://via.placeholder.com/600x700/ffcccc" onclick="changeImage(this.src)">
                    <img src="https://via.placeholder.com/600x700/ddffdd" onclick="changeImage(this.src)">
                    <img src="https://via.placeholder.com/600x700/ccd5ff" onclick="changeImage(this.src)">
                    <img src="https://via.placeholder.com/600x700/eee" onclick="changeImage(this.src)">
                </div>
            </div>


            <!-- RIGHT PRODUCT DETAILS -->
            <div>

                <h1>Premium Sirajganj Lungi (100% Soft Cotton)</h1>

                <div style="margin-bottom:10px;">
                    <span class="price">৳ 790</span>
                    <span class="old-price">৳ 950</span>
                </div>

                <p>
                    Sirajganj এর premium তাঁতের তৈরি ১০০% সফট কটন লুঙ্গি।
                    রং পাকা, ধোয়ার পর রং যায় না, আরামের জন্য ডিজাইনকৃত হালকা নরম ফেব্রিক।
                </p>

                <div style="margin:15px 0;">
                    <span class="badge">✔ Cash on Delivery</span>
                    <span class="badge">✔ Premium Cotton</span>
                    <span class="badge" style="background:#ffe39f;color:#b87c00;">✔ Fast Delivery</span>
                </div>


                <!-- ORDER BOX -->
                <div class="order-box">
                    <h2>Order Now</h2>

                    <input type="text" placeholder="Your Name" required>
                    <input type="text" placeholder="Phone Number" required>
                    <input type="text" placeholder="Full Address" required>

                    <select>
                        <option>1 pcs</option>
                        <option>2 pcs</option>
                        <option>3 pcs</option>
                    </select>

                    <button class="btn">Confirm Order</button>
                </div>

                <!-- DELIVERY INFO -->
                <div class="delivery-info">
                    🚚 সারা বাংলাদেশে ডেলিভারি <br>
                    💸 ঢাকায় ডেলিভারি চার্জ: 60৳ | বাইরে: 120৳ <br>
                    🔄 ছবি অনুযায়ী না হলে রিটার্ন সুবিধা
                </div>

            </div>

        </div>

        <!-- FULL DESCRIPTION -->
        <div style="margin-top:40px;">
            <h2 style="font-size:22px;margin-bottom:10px;">Product Details</h2>
            <p style="color:#555;line-height:1.7;">
                ✔ 100% Combed Cotton <br>
                ✔ Length: 6 হাত <br>
                ✔ Super Soft Weaving <br>
                ✔ Long-lasting Color <br>
                ✔ Premium Stitching Quality <br>
            </p>
        </div>

    </div>

</body>

</html>
