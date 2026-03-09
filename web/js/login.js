import { auth } from "./firebase-config.js";
import { signInWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/12.10.0/firebase-auth.js";

const loginForm = document.getElementById("loginForm");
const mensajeLogin = document.getElementById("mensajeLogin");

loginForm.addEventListener("submit", async (e) => {
  e.preventDefault();

  const correo = document.getElementById("correo").value.trim();
  const password = document.getElementById("password").value.trim();

  mensajeLogin.textContent = "";

  if (!correo || !password) {
    mensajeLogin.textContent = "Completa todos los campos.";
    return;
  }

  try {
    const userCredential = await signInWithEmailAndPassword(auth, correo, password);

    localStorage.setItem("usuario", JSON.stringify({
      uid: userCredential.user.uid,
      correo: userCredential.user.email
    }));

    mensajeLogin.textContent = "Inicio de sesión correcto.";

    setTimeout(() => {
      window.location.href = "dashboard.html";
    }, 500);

  } catch (error) {
    console.error(error);
    mensajeLogin.textContent = "Error: " + error.message;
  }
});