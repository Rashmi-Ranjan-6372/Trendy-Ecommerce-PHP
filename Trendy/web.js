let home = document.getElementById("home");
let Shop = document.getElementById("shop");
let main = document.querySelector("#main-vis");
let blog = document.getElementById("trend");
let letter = document.querySelector("#letter-visible");
let fotter = document.querySelector("#footer-visible");

//   HOME

home.addEventListener("click", function (e) {
  main.style.display = "block";
  mcard.style.display = "block";
  wcard.style.display = "block";
  blog.style.display = "block";
  letter.style.display = "block";
  fotter.style.display = "block";
  About.style.display = "none";
  LoginPage.style.display = "none";
  cart.style.display = "none";
});

// SHOP

Shop.addEventListener("click", function (e) {
  main.style.display = "none";
  blog.style.display = "none";
  mcard.style.display = "block";
  wcard.style.display = "block";
  letter.style.display = "block";
  fotter.style.display = "block";
  About.style.display = "none";
  LoginPage.style.display = "none";
  cart.style.display = "none";
});

let blogs = document.querySelector("#blogs");
let mcard = document.querySelector("#Mcard");
let wcard = document.querySelector("#Wcard");

//   BLOG

blogs.addEventListener("click", function (e) {
  main.style.display = "none";
  mcard.style.display = "none";
  wcard.style.display = "none";
  blog.style.display = "block";
  letter.style.display = "block";
  fotter.style.display = "block";
  About.style.display = "none";
  LoginPage.style.display = "none";
  cart.style.display = "none";
});

//    ABOUT

let about = document.getElementById("about");
let About = document.querySelector(".about");
about.addEventListener("click", function (e) {
  About.style.display = "block";
  main.style.display = "none";
  mcard.style.display = "none";
  wcard.style.display = "none";
  blog.style.display = "none";
  letter.style.display = "block";
  fotter.style.display = "block";
  contact.style.display = "none";
  LoginPage.style.display = "none";
});

//   CONTACT

let Contact = document.getElementById("contact");
let contact = document.querySelector(".contact");
Contact.addEventListener("click", function (e) {
  contact.style.display = "block";
  main.style.display = "none";
  mcard.style.display = "none";
  wcard.style.display = "none";
  blog.style.display = "none";
  About.style.display = "none";
  letter.style.display = "block";
  fotter.style.display = "block";
  LoginPage.style.display = "none";
  cart.style.display = "none";
});

//     LOGIN

let login = document.querySelector("#login");
let LoginPage = document.querySelector(".loginPage");
login.addEventListener("click", function (e) {
  LoginPage.style.display = "block";
  main.style.display = "none";
  mcard.style.display = "none";
  wcard.style.display = "none";
  blog.style.display = "none";
  letter.style.display = "none";
  fotter.style.display = "none";
  About.style.display = "none";
  contact.style.display = "none";
  cart.style.display = "none";
});

//     Login Page Validation

let form = document.querySelector("form");
let fullName = document.querySelector('input[placeholder="Enter Your Name"]');

let userName = document.querySelector(
  'input[placeholder="Enter Your User Name"]'
);
let email = document.querySelector('input[placeholder="Enter Your Email"]');
let phoneNumber = document.querySelector(
  'input[placeholder="Enter Your Phone Number"]'
);
let password = document.querySelector(
  'input[placeholder="Enter Your Password"]'
);
let confirmPassword = document.querySelector(
  'input[placeholder="Confirm Your Password"]'
);
// let SignUp = document.getElementById("submit");
//         SignUp.addEventListener("click", function (e) {
//             if (fullName.value == "" || userName.value == "" || email.value == "" || phoneNumber.value == "" || password.value == "" || confirmPassword.value == "")
//             alert("All fields are mandatory");

// })
function submitForm() {
  let isValid = true;

  // Full Name validation

  if (fullName.value.trim().length <= 7) {
    document.getElementById("small-Fname").innerHTML = "Full Name must be 7 letter or more.";
    isValid = false;
  }
  else {
    document.getElementById("small-Fname").textContent = "";
  }

  // User Name validation


  const uNameRegex = /^[A-Z]{1}[a-z]{3,}[0-9]{2}$/;
  if (!uNameRegex.test(userName.value)) {
    document.getElementById("small-Uname").innerHTML = "User Name must be 1 UpperCase, 3 lowerCase or more, 2 Numeric";
    isValid = false;
  }
  else {
    document.getElementById("small-Uname").textContent = "";
  }


  // Email validation


  const emailRegex =/[a-zA-Z0-9_\-\.]+[@][a-z]+[\.][a-z]{2,3}$/
  if (!emailRegex.test(email.value)) {
    document.getElementById("small-Email").innerHTML = "Enter a valid email address. ";
    isValid = false;
  }
  else {
    document.getElementById("small-Email").textContent = "";
  }

  // Phone Number validation

  const phoneRegex = /^[0-9]{10}$/;
  if (!phoneRegex.test(phoneNumber.value)) {
    document.getElementById("small-Ph").textContent = "Enter a valid 10-digit phone number.";
    isValid = false;
  }
  else {
    document.getElementById("small-Ph").textContent = "";
  }

  //  Password validation

  if (password.value.length < 6) {
    document.getElementById("small-Password").textContent = "Password must be at least 6 characters long.";
    isValid = false;
  }
  else {
    document.getElementById("small-Password").textContent = "";
  }

  //  Confirm Password validation

  if (confirmPassword.value !== password.value) {
    document.getElementById("small-ConfirmPassword").textContent = "Password do not match."
    isValid = false;

  }
  else {
    document.getElementById("small-ConfirmPassword").textContent = "";
  }
  
  if (fullName.value == "" ||
     userName.value == "" ||
      email.value == "" || 
      phoneNumber.value == "" || 
      password.value == "" || 
      confirmPassword.value == "") {
    alert("All fields are mandatory");
  }
  return isValid;
}

//     IMAGE CLICK

let newImg = document.getElementById("newImg");
function show(img) {
  // let newImg = document.getElementById("newImg")
  newImg.src = img.src;

  contact.style.display = "none";
  main.style.display = "none";
  mcard.style.display = "none";
  wcard.style.display = "none";
  blog.style.display = "none";
  About.style.display = "none";
  letter.style.display = "block";
  fotter.style.display = "block";
  document.querySelector(".cart").style.display = "flex";
  LoginPage.style.display = "none";
}

//   ADD TO CART

let Add = document.querySelector("#Add");
Add.addEventListener("click", function (e) {
  alert("Added to cart");
  location.reload();
  LoginPage.style.display = "none";
});

//   BACK

let Back = document.querySelector(".back");
let cart = document.querySelector(".cart");
Back.addEventListener("click", function (e) {
  blog.style.display = "block";
  mcard.style.display = "block";
  wcard.style.display = "block";
  contact.style.display = "none";
  main.style.display = "none";
  About.style.display = "none";
  letter.style.display = "block";
  fotter.style.display = "block";
  cart.style.display = "none";
});
