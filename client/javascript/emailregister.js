import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
import { getAuth, createUserWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";

const firebaseConfig = {
  apiKey: "AIzaSyAZufKugokV0L2Hg6_t5sNo3l5IXHoUwzI",
  authDomain: "vitapetsanimalclinic-login.firebaseapp.com",
  projectId: "vitapetsanimalclinic-login",
  storageBucket: "vitapetsanimalclinic-login.appspot.com",
  messagingSenderId: "700426312029",
  appId: "1:700426312029:web:bfe136d81733330bb770b4"
};

const app = initializeApp(firebaseConfig);
const auth = getAuth(app);
auth.languageCode = 'en';
const result = await response.json();
console.log("Response from PHP:", result);


const createbutton = document.getElementById("createaccount");

createbutton.addEventListener("click", async function(event) {
  event.preventDefault(); // Prevent form default behavior

  const email = document.getElementById("useremail").value.trim();
  const password = document.getElementById("userpassword").value.trim();
  const confirmPassword = document.getElementById("userconfirmpassword").value.trim();
  const firstName = document.getElementById("userfname").value.trim();
  const lastName = document.getElementById("userlname").value.trim();
  const phone = document.getElementById("userphone").value.trim();

  if (password !== confirmPassword) {
    alert("Passwords do not match!");
    return;
  }

  try {
    const userCredential = await createUserWithEmailAndPassword(auth, email, password);
    const user = userCredential.user;

    alert("Account Created Successfully!");

    const userData = {
      firebase_uid: user.uid,
      email: user.email,
      first_name: firstName,
      last_name: lastName,
      phone_number: phone
    };

    console.log("Sending to PHP:", userData);

    const response = await fetch('client/create_account.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(userData)
    });

    const result = await response.json();

    if (result.success) {
      window.location.href = "login.html";
    } else {
      alert("Database error: " + result.error);
    }
  } catch (error) {
    alert("Firebase error: " + error.message);
    console.error("Firebase error:", error);
  }

  
});
