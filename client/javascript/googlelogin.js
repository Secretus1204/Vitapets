
  // Import the functions you need from the SDKs you need
  import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
  import { getAuth,GoogleAuthProvider, signInWithPopup } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
 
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
  const provider = new GoogleAuthProvider();

  const googleLogin = document.getElementById("googleLogin");
  googleLogin.addEventListener("click", function() {
    signInWithPopup(auth, provider)
      .then((result) => {
        // This gives you a Google Access Token. You can use it to access the Google API.
        const credential = GoogleAuthProvider.credentialFromResult(result);
        const token = credential.accessToken;
  
        // The signed-in user info.
        const user = result.user;
        console.log("Sign-in successful");
        // Store user data in localStorage
        localStorage.setItem("userName", user.displayName);
        localStorage.setItem("userEmail", user.email);
        localStorage.setItem("userPhoto", user.photoURL);
  
        // Redirect to logintest.html
        window.location.href = "../html/logintest.html";
      })
      .catch((error) => {
        // Handle Errors here.
        console.error("Error during sign-in:", error);
      });
  });

