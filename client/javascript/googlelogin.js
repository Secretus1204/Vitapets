import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
import { getAuth, GoogleAuthProvider, signInWithPopup } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";

const firebaseConfig = {
  apiKey: "AIzaSyAZufKugokV0L2Hg6_t5sNo3l5IXHoUwzI",
  authDomain: "vitapetsanimalclinic-login.firebaseapp.com",
  projectId: "vitapetsanimalclinic-login",
  storageBucket: "vitapetsanimalclinic-login.firebasestorage.app",
  messagingSenderId: "700426312029",
  appId: "1:700426312029:web:bfe136d81733330bb770b4"
};

const app = initializeApp(firebaseConfig);
const auth = getAuth(app);
const provider = new GoogleAuthProvider();

const googleLogin = document.getElementById("googleLogin");
googleLogin.addEventListener("click", function() {
  signInWithPopup(auth, provider)
    .then((result) => {
      const user = result.user;
      console.log("Sign-in successful");

      // Send user data to the backend to store in the database
      fetch('client/save_google_user.php', {
        method: 'POST',
        body: JSON.stringify({
          firebase_uid: user.uid,
          email: user.email,
          first_name: user.displayName,
          photo_url: user.photoURL,
        }),
        headers: {
          'Content-Type': 'application/json',
        },
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Redirect to the main page after saving
          window.location.href = "mainpage.html";
        } else {
          alert("Error saving user data.");
        }
      })
      .catch(error => {
        console.error("Error:", error);
      });
    })
    .catch((error) => {
      console.error("Error during sign-in:", error);
    });
});
