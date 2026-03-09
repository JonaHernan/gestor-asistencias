import { initializeApp, getApps, getApp } from "https://www.gstatic.com/firebasejs/12.10.0/firebase-app.js";
import { getAuth } from "https://www.gstatic.com/firebasejs/12.10.0/firebase-auth.js";
import { getDatabase } from "https://www.gstatic.com/firebasejs/12.10.0/firebase-database.js";

const firebaseConfig = {
  apiKey: "AIzaSyDpUg4sqB7qFFW59cgeWZ4z7RDW7bDIo8g",
  authDomain: "gestorasistencia-d4822.firebaseapp.com",
  databaseURL: "https://gestorasistencia-d4822-default-rtdb.firebaseio.com",
  projectId: "gestorasistencia-d4822",
  storageBucket: "gestorasistencia-d4822.firebasestorage.app",
  messagingSenderId: "1044128996473",
  appId: "1:1044128996473:web:64d56ae24c3c2cc98548a8"
};

const app = getApps().length ? getApp() : initializeApp(firebaseConfig);

export { app, firebaseConfig };
export const auth = getAuth(app);
export const db = getDatabase(app);