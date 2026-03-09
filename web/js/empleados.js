import { app, firebaseConfig, auth, db } from "./firebase-config.js";
import {
  getAuth,
  onAuthStateChanged,
  signOut,
  createUserWithEmailAndPassword
} from "https://www.gstatic.com/firebasejs/12.10.0/firebase-auth.js";

import {
  initializeApp,
  getApps
} from "https://www.gstatic.com/firebasejs/12.10.0/firebase-app.js";

import {
  ref,
  set,
  get,
  remove
} from "https://www.gstatic.com/firebasejs/12.10.0/firebase-database.js";

const formEmpleado = document.getElementById("formEmpleado");
const nombreEmpleado = document.getElementById("nombreEmpleado");
const correoEmpleado = document.getElementById("correoEmpleado");
const passwordEmpleado = document.getElementById("passwordEmpleado");
const mensajeEmpleado = document.getElementById("mensajeEmpleado");
const tablaEmpleadosBody = document.getElementById("tablaEmpleadosBody");
const btnCerrarSesion = document.getElementById("btnCerrarSesion");

function mostrarMensaje(texto, tipo = "") {
  mensajeEmpleado.textContent = texto;
  mensajeEmpleado.className = tipo;
}

function formatearFecha(timestamp) {
  if (!timestamp) return "-";
  return new Date(timestamp).toLocaleString("es-MX");
}

async function cargarEmpleados() {
  try {
    tablaEmpleadosBody.innerHTML = "";

    const snapshot = await get(ref(db, "usuarios"));

    if (!snapshot.exists()) {
      tablaEmpleadosBody.innerHTML = `
        <tr>
          <td colspan="6">No hay empleados registrados.</td>
        </tr>
      `;
      return;
    }

    const usuarios = snapshot.val();

    Object.entries(usuarios).forEach(([uid, usuario]) => {
      if (!usuario || usuario === true) return;
      if (usuario.rol !== "empleado") return;

      const fila = document.createElement("tr");

      fila.innerHTML = `
        <td>${uid}</td>
        <td>${usuario.nombre || "-"}</td>
        <td>${usuario.correo || "-"}</td>
        <td>${usuario.rol || "-"}</td>
        <td>${formatearFecha(usuario.fechaRegistro)}</td>
        <td>
          <button class="btn-danger" data-id="${uid}">Eliminar</button>
        </td>
      `;

      tablaEmpleadosBody.appendChild(fila);
    });

    document.querySelectorAll(".btn-danger").forEach(btn => {
      btn.addEventListener("click", async () => {
        const uid = btn.dataset.id;

        if (!confirm("¿Seguro que deseas eliminar este empleado?")) return;

        await remove(ref(db, `usuarios/${uid}`));
        await remove(ref(db, `empleados/${uid}`));

        mostrarMensaje("Empleado eliminado de la base de datos.", "exito");
        await cargarEmpleados();
      });
    });

  } catch (error) {
    console.error("Error al cargar empleados:", error);
    mostrarMensaje("Error al cargar empleados.", "error");
  }
}

formEmpleado.addEventListener("submit", async (e) => {
  e.preventDefault();

  const nombre = nombreEmpleado.value.trim();
  const correo = correoEmpleado.value.trim();
  const password = passwordEmpleado.value.trim();

  if (!nombre || !correo || !password) {
    mostrarMensaje("Completa todos los campos.", "error");
    return;
  }

  try {
    mostrarMensaje("Creando empleado...", "info");

    let secondaryApp = getApps().find(a => a.name === "SecondaryApp");
    if (!secondaryApp) {
      secondaryApp = initializeApp(firebaseConfig, "SecondaryApp");
    }

    const secondaryAuth = getAuth(secondaryApp);

    const cred = await createUserWithEmailAndPassword(secondaryAuth, correo, password);
    const uid = cred.user.uid;

    const empleadoData = {
      nombre,
      correo,
      rol: "empleado",
      activo: true,
      fechaRegistro: Date.now()
    };

    await set(ref(db, `usuarios/${uid}`), empleadoData);
    await set(ref(db, `empleados/${uid}`), {
      ...empleadoData,
      password
    });

    await signOut(secondaryAuth);

    formEmpleado.reset();
    mostrarMensaje("Empleado creado correctamente.", "exito");
    await cargarEmpleados();

  } catch (error) {
    console.error("Error al crear empleado:", error);
    mostrarMensaje("Error al crear empleado: " + error.message, "error");
  }
});

btnCerrarSesion.addEventListener("click", async () => {
  try {
    await signOut(auth);
    localStorage.removeItem("usuario");
    window.location.href = "login.html";
  } catch (error) {
    console.error("Error al cerrar sesión:", error);
  }
});

onAuthStateChanged(auth, async (user) => {
  if (!user) {
    window.location.href = "login.html";
    return;
  }

  await cargarEmpleados();
});