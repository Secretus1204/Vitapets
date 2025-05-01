 import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
 import { getAuth,createUserWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";

 const firebaseConfig = {
   apiKey: "AIzaSyDwEATsDOFAVo6Ox5N33WnibxwVZ8ChJVQ",
   authDomain: "cse7-cst5-project--login.firebaseapp.com",
   projectId: "cse7-cst5-project--login",
   storageBucket: "cse7-cst5-project--login.firebasestorage.app",
   messagingSenderId: "368325352406",
   appId: "1:368325352406:web:b221d85d909725a0cd2277",
   measurementId: "G-K4EJCFCFDZ"
 };

 // Initialize Firebase
 const app = initializeApp(firebaseConfig);
 const auth = getAuth(app);
 auth.languageCode = 'en';


const createbutton = document.getElementById("createaccount");
createbutton.addEventListener("click", function() { 
    event.preventDefault(); // Prevent the default form submission behavior
    const emailInput = document.getElementById("useremail").value;
    const passwordInput = document.getElementById("userpassword").value;
    const auth = getAuth();
    createUserWithEmailAndPassword(auth, emailInput, passwordInput)
      .then((userCredential) => {
        // Signed up 
        const user = userCredential.user;
        alert("Account Created Successfully!");
        // ...
      })
      .catch((error) => {
        const errorCode = error.code;
        const errorMessage = error.message;
        alert(errorMessage);
        // ..
      });
})
    