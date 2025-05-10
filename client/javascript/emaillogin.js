import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
import { getAuth, signInWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";

const firebaseConfig = {
  apiKey: "AIzaSyAZufKugokV0L2Hg6_t5sNo3l5IXHoUwzI",
  authDomain: "vitapetsanimalclinic-login.firebaseapp.com",
  projectId: "vitapetsanimalclinic-login",
  storageBucket: "vitapetsanimalclinic-login.firebasestorage.app",
  messagingSenderId: "700426312029",
  appId: "1:700426312029:web:bfe136d81733330bb770b4"
};

// Initialize Firebase
const app = initializeApp(firebaseConfig);
const auth = getAuth(app);
auth.languageCode = 'en';

// Select the login button
const loginButton = document.getElementById("login");

loginButton.addEventListener("click", function(event) {
  event.preventDefault(); // Prevent the default form submission behavior
  
  const emailInput = document.getElementById("useremail").value;
  const passwordInput = document.getElementById("userpassword").value;
  
  signInWithEmailAndPassword(auth, emailInput, passwordInput)
    .then((userCredential) => {
      // Signed in
      const user = userCredential.user;
      alert("Login successful!");

      // Redirect to mainpage.html after successful login
      window.location.href = "../mainpage.html";  // Corrected path
    })
    .catch((error) => {
      const errorCode = error.code;
      const errorMessage = error.message;
      alert(errorMessage);  // Show error message if login fails
    });
});
