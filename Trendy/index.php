<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ecommerce</title>
    <link rel="stylesheet" href="index.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" />
</head>

<body>
    <div class="container">
        <nav>
            <div class="logo">
                <h1>Trendy</h1>
            </div>
            <ul class="nav-ul">
                <li class="nav-li"><a id="home">&nbsp;&nbsp;<i class="fa-solid fa-house">&nbsp;&nbsp;</i>HOME</a> </li>
                <li class="nav-li"><a id="shop">&nbsp;&nbsp;<i class="fa-solid fa-shop">&nbsp;&nbsp;</i>SHOP</a> </li>
                <li class="nav-li"><a id="blogs">&nbsp;&nbsp;<i class="fa-solid fa-blog">&nbsp;&nbsp;</i>BLOG</a> </li>
                <li class="nav-li"><a id="about">&nbsp;&nbsp;<i class="fa-solid fa-user">&nbsp;&nbsp;</i>ABOUT</a> </li>
                <li class="nav-li"><a id="contact">&nbsp;&nbsp;<i class="fa-solid fa-phone">&nbsp;&nbsp;</i>CONTACT</a>
                </li>
                <!-- <li class="nav-li"><i id="cart" class="fa-solid fa-cart-shopping"></i> </li> -->
            </ul>
            <button id="login">Sign Up</button>
        </nav>

        <!-- Main page -->
        <div id="main-vis">
            <div class="mainpage" id="main">
                <div class="text">
                    <h2>Trendy....</h2>
                    <h1 class="top">Super Value Deals</h1>
                    <h1>On All Products</h1>
                    <p>"Experience the difference, shop with us."</p>
                    <button>Explore</button>
                </div>
                <img src="m3.png" alt="" />
            </div>
        </div>

        <!-- Men Cards -->

        <div class="trendy" id="Mcard">
            <div class="head">
                <h1>Trendy <span>Men's Wear</span></h1>
            </div>
            <div class="card">
                <div class="crd">
                    <img id="image" src="srt1.webp" alt="" onclick="show(this)" />
                    <div class="crdText">
                        <h2>Cotton Trending Half Shirt's</h2>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i><br />
                        <button>Add to cart</button>
                    </div>
                </div>

                <div class="crd">
                    <img id="image" src="srt2.webp" alt="" onclick="show(this)" />
                    <div class="crdText">
                        <h2>Cotton Trending Shirt's</h2>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i><br />
                        <button>Add to cart</button>
                    </div>
                </div>

                <div class="crd">
                    <img id="image" src="srt6.webp" alt="" onclick="show(this)" />
                    <div class="crdText">
                        <h2>Cotton Trending Full Shirt's</h2>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i><br />
                        <button>Add to cart</button>
                    </div>
                </div>
            </div>
        </div>


        <!-- Women Cards -->


        <div class="trendy" id="Wcard">
            <div class="head">
                <h1>Trendy <span>Women's Wear</span></h1>
            </div>
            <div class="card">
                <div class="crd">
                    <img id="image" src="wn4.webp" alt="" onclick="show(this)" />
                    <div class="crdText">
                        <h2>Trending Girl's Tops</h2>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i><br />
                        <button>Add to cart</button>
                    </div>
                </div>

                <div class="crd">
                    <img id="image" src="wn5.webp" alt="" onclick="show(this)" />
                    <div class="crdText">
                        <h2>Trending Girl's Tops</h2>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i><br />
                        <button>Add to cart</button>
                    </div>
                </div>

                <div class="crd">
                    <img id="image" src="wn6.webp" alt="" onclick="show(this)" />
                    <div class="crdText">
                        <h2>Trending Girl's Tops</h2>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i><br />
                        <button>Add to cart</button>
                    </div>
                </div>
            </div>
        </div>


        <!-- AboutUS -->

        <div class="about">
            <div class="aboutus">
                <h1>#KnowUS</h1>
                <p>Welcome to Trendy, your one-stop destination for high-quality products and services offered. Our
                    mission is to deliver
                    exceptional value, outstanding customer service, and a seamless shopping experience. Built on trust
                    and innovation, we are here to make your life easier, more stylish, and more enjoyable. Thank you
                    for choosing us as your trusted partner in Trendy.</p>
            </div>
            <div class="me">
                <img src="lap.png" alt="">
                <div class="aboutText">
                    <h1>Who we are ?</h1>
                    <p>We are a passionate team dedicated to bringing you the best shopping experience online. At
                        Trendy, we offer a curated selection of high-quality products that blend value, style, and
                        functionality. Our mission is to make your life easier by delivering exceptional service, fast
                        shipping, and a seamless shopping journey. We're here to inspire, empower, and connect one
                        purchase at a time!
                    </p>
                </div>
            </div>
        </div>

        <!-- Contact -->

        <div class="contact">
            <div class="contactus">
                <h1>#Let's Connect</h1>
                <p>"We are a customer-focused e-commerce platform dedicated to delivering high-quality products,
                    exceptional value, and a seamless shopping experience."</p>
            </div>
            <div class="contactme">
                <div class="contactText">
                    <h1>Visit Our Office or Contact <br> Us Today</h1>
                    <p>Address: Kalinga Nagar, Ghatikia, Bhubaneswar</p>
                    <p>Contact: 6372976078</p>
                    <p>E-mail: trendy@gmail.com</p>
                </div>
                <img src="map.png" alt="">
            </div>
            <div class="form">
                <h1>Contact With Us. Fill Form</h1>
                <input type="text" placeholder="Enter Name"><br>
                <input type="text" placeholder="Enter E-mail"><br>
                <input type="text" placeholder="Enter Mobile"><br>
                <textarea id="textarea">Enter Your Query...</textarea><br>
                <button>Submit</button>
            </div>
        </div>


        <!-- Cart -->


        <div class="cart">
            <img id="newImg" src="" alt="">
            <div class="cartText">
                <h1>Trendy Offer : Trending Shop Now</h1>
                <h2>Special Price</h2>
                <h2>$11</h2>
                <p> Regular Fit Solid Casual Shirt</p>
                <div class="btn">
                    <button>Buy Now</button>
                    <button id="Add">Add To Cart</button>
                </div>
                <button class="back">Back</button>
            </div>
        </div>


        <!-- Blogs -->


        <div class="trendy" id="trend">
            <div class="head">
                <h1>Trendy <span>Blogs</span></h1>
            </div>
            <div class="card">
                <div class="blog">
                    <img src="tr1.webp" alt="" />
                    <div class="blogtext">
                        <h2>Trending Girls Cloth</h2>
                        <p class="blog-para">Elevate your style with our trending girls' shirts, designed for comfort
                            and flair.
                            Perfect
                            for any occasion, these must-have pieces blend modern fashion with everyday ease!"</p>
                        <a
                            href="https://www2.hm.com/en_in/women/shop-by-product/view-all.html?srsltid=AfmBOoqvV-ssWJr89x2waIq4opE5fAsxFS8IYSfBM5phu9OQomQRcUUL">Read
                            More</a>
                    </div>
                </div>
                <div class="blog">
                    <img src="tr3.webp" alt="" />
                    <d class="blogtext">
                        <h2>Trending Boys Cloth</h2>
                        <p class="blog-para">Upgrade his style with our trending boys' shirts, featuring modern designs
                            and premium
                            comfort. Perfect for every occasion, these shirts combine fashion and function
                            effortlessly."</p>
                        <a
                            href="https://www.indianterrain.com/?srsltid=AfmBOorNUKzB8FC-M3hW7HdNbW_43ZOc-eW-R0E-lDmwF9lzTgomAtdw">Read
                            More</a>
                </div>
            </div>
        </div>
    </div>

    <!-- LOGIN -->

    <div class="loginPage">
        <div class="register">
            <div class="log">Sign Up <br> <small id="smallForm" style="color: rgb(174, 11, 11) ; position: absolute;"></small></div>
            <form action="form.php" method="post" name="form" onsubmit="return submitForm()">
                <div class="userdetails">
                    <div class="inputbox">
                        <label class="details" for="fullName">Full Name: <small class="small"
                                id="small-Fname"></small></label>
                        <input id="fullName" name="fullName" type="text" placeholder="Enter Your Name">
                    </div>
                    <div class="inputbox">
                        <label class="details" for="userName">User Name: <small class="small"
                                id="small-Uname"></small></label>
                        <input id="userName" name="userName" type="text" placeholder="Enter Your User Name">
                    </div>
                    <div class="inputbox">
                        <label class="details" for="eMail">E-mail: <small class="small"
                                id="small-Email"></small></label>
                        <input id="eMail" name="eMail" type="text" placeholder="Enter Your Email">
                    </div>
                    <div class="inputbox">
                        <label class="details" for="phNumber">Phone Number: <small class="small"
                                id="small-Ph"></small></label>
                        <input id="phNumber" name="phNumber" type="text" placeholder="Enter Your Phone Number">
                    </div>
                    <div class="inputbox">
                        <label class="details" for="password">Enter Your Password: <small class="small"
                                id="small-Password"></small></label>
                        <input id="password" name="password" type="text" placeholder="Enter Your Password">
                    </div>
                    <div class="inputbox">
                        <label class="details" for="con-Password">Confirm Password: <small class="small"
                                id="small-ConfirmPassword"></small></label>
                        <input id="con-Password" class="con-Password" type="text" placeholder="Confirm Your Password">
                    </div>
                </div>
                <br>
                <button id="submit">Sign Up</button>
            </form>
        </div>

    </div>


    <!-- Letter -->

    <div id="letter-visible">
        <div class="letter">
            <div class="letterText">
                <h1>Sign Up For Newsletter</h1>
                <p>"Stay informed and inspired! Sign up for our newsletter to receive the latest updates, exclusive
                    content, and special offers directly to your inbox.</p>
            </div>
            <div class="input">
                <input type="text" placeholder="Enter Email" />
                <button>Sign Up</button>
            </div>
        </div>
    </div>


    <!-- Footer -->

    <div id="footer-visible">
        <div class="footer">
            <div class="footerText">
                <h2>Trendy</h2>
                <p>Service</p>
                <p>Customer</p>
                <p>Satisfaction</p>
            </div>
            <div class="footerText">
                <h2>About US</h2>
                <p>Address:Kalinga Nagar,Ghatikia,Bhuabneswar,Pin-754223</p>
                <p>Careers</p>
                <p>Press Releases</p>
            </div>
            <div class="footerText">
                <h2 id="contact">Contact</h2>
                <p><i class="fa-solid fa-phone"> </i> </p>
                <p><i class="fa-solid fa-envelope"></i></p>
                <p><i class="fa-brands fa-linkedin-in"></i></p>
                <p><i class="fa-brands fa-twitter"></i> </p>
            </div>
            <div class="footerText">
                <h2>Makes Money With Us</h2>
                <p>Sell on Trendy</p>
                <p>Supply to Trendy</p>
                <p>Advertise Your Product</p>
            </div>
        </div>
    </div>
    </div>
</body>
<script src="web.js"></script>

</html>