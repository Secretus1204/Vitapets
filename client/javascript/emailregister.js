 import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
 import { getAuth,createUserWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";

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


const createbutton = document.getElementById("createaccount");
createbutton.addEventListener("click", function() { 
  event.preventDefault(); // Prevent the default form submission behavior
  const emailInput = document.getElementById("useremail").value;
  const passwordInput = document.getElementById("userpassword").value;
  const confirmPasswordInput = document.getElementById("userconfirmpassword").value;

  if (passwordInput !== confirmPasswordInput) {
    alert("Passwords do not match!");
    return;
  }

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
});
    