import { auth, db } from "./firebase-config.js";
import {
  onAuthStateChanged,
  signOut
} from "https://www.gstatic.com/firebasejs/12.10.0/firebase-auth.js";
import {
  ref,
  get
} from "https://www.gstatic.com/firebasejs/12.10.0/firebase-database.js";

const btnCerrarSesion = document.getElementById("btnCerrarSesion");

btnCerrarSesion.addEventListener("click", async () => {
  await signOut(auth);
  localStorage.removeItem("usuario");
  window.location.href = "login.html";
});

function hoyTexto() {
  const d = new Date();
  const dd = String(d.getDate()).padStart(2, "0");
  const mm = String(d.getMonth() + 1).padStart(2, "0");
  const yyyy = d.getFullYear();
  return `${dd}/${mm}/${yyyy}`;
}

async function cargarResumen() {
  const usuariosSnap = await get(ref(db, "usuarios"));
  const asistenciasSnap = await get(ref(db, "asistencias"));

  let totalEmpleados = 0;
  let asistenciasHoy = 0;
  let turnosActivos = 0;
  let reportesHoy = 0;

  if (usuariosSnap.exists()) {
    const usuarios = usuariosSnap.val();
    totalEmpleados = Object.values(usuarios).filter(u =>
      u &&
      u !== true &&
      u.rol === "empleado" &&
      u.activo === true
    ).length;
  }

  if (asistenciasSnap.exists()) {
    const asistencias = asistenciasSnap.val();
    const hoy = hoyTexto();

    Object.values(asistencias).forEach(a => {
      if (!a || a === true) return;

      if (a.fecha === hoy) {
        asistenciasHoy++;

        if (a.estado === "Iniciada") {
          turnosActivos++;
        }

        if (a.reporte && String(a.reporte).trim() !== "") {
          reportesHoy++;
        }
      }
    });
  }

  document.getElementById("totalEmpleados").textContent = totalEmpleados;
  document.getElementById("asistenciasHoy").textContent = asistenciasHoy;
  document.getElementById("turnosActivos").textContent = turnosActivos;
  document.getElementById("reportesHoy").textContent = reportesHoy;
}

onAuthStateChanged(auth, async (user) => {
  if (!user) {
    window.location.href = "login.html";
    return;
  }

  const usuarioSnap = await get(ref(db, `usuarios/${user.uid}`));
  if (usuarioSnap.exists()) {
    const usuario = usuarioSnap.val();
    const span = document.getElementById("nombreUsuario");
    if (span) span.textContent = usuario.nombre || usuario.correo || "Usuario";
  }

  await cargarResumen();
});