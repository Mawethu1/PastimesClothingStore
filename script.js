const signUpButton = document.getElementById('signUpButton');
const signInButton = document.getElementById('signInButton');
const signInForm = document.getElementById('signIn');
const signUpForm = document.getElementById('signup');

// Show the Sign Up form and hide Sign In
signUpButton.addEventListener('click', function () {
    signInForm.style.display = "none";
    signUpForm.style.display = "block";
});

// Show the Sign In form and hide Sign Up
signInButton.addEventListener('click', function () {
    signUpForm.style.display = "none";
    signInForm.style.display = "block";
});
