
  // Import the functions you need from the SDKs you need
  import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
  import { getAuth,GoogleAuthProvider, signInWithPopup } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
 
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

