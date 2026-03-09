import { auth, db } from "./firebase-config.js";
import {
  onAuthStateChanged,
  signOut
} from "https://www.gstatic.com/firebasejs/12.10.0/firebase-auth.js";

import {
  ref,
  get
} from "https://www.gstatic.com/firebasejs/12.10.0/firebase-database.js";

const tablaAsistenciasBody = document.getElementById("tablaAsistenciasBody");
const empleadoFiltro = document.getElementById("empleadoFiltro");
const fechaFiltro = document.getElementById("fechaFiltro");
const formFiltros = document.getElementById("formFiltros");
const btnLimpiarFiltros = document.getElementById("btnLimpiarFiltros");
const mensajeAsistencias = document.getElementById("mensajeAsistencias");
const btnCerrarSesion = document.getElementById("btnCerrarSesion");

let asistenciasGlobal = [];
let empleadosGlobal = {};

function mostrarMensaje(texto = "", tipo = "") {
  mensajeAsistencias.textContent = texto;
  mensajeAsistencias.className = tipo;
}

function normalizarFecha(fecha) {
  if (!fecha) return "";

  if (/^\d{2}\/\d{2}\/\d{4}$/.test(fecha)) {
    const [dd, mm, yyyy] = fecha.split("/");
    return `${yyyy}-${mm}-${dd}`;
  }

  return fecha;
}

async function cargarEmpleadosEnFiltro() {
  try {
    empleadoFiltro.innerHTML = `<option value="">Todos los empleados</option>`;

    const snapshot = await get(ref(db, "usuarios"));

    if (!snapshot.exists()) return;

    const usuarios = snapshot.val();
    empleadosGlobal = usuarios;

    Object.entries(usuarios).forEach(([uid, usuario]) => {
      if (usuario === true) return;
      if (usuario.activo === false) return;
      if (usuario.rol !== "empleado") return;

      const option = document.createElement("option");
      option.value = uid;
      option.textContent = usuario.nombre || usuario.correo || uid;
      empleadoFiltro.appendChild(option);
    });

  } catch (error) {
    console.error("Error al cargar empleados:", error);
    mostrarMensaje("Error al cargar empleados.", "error");
  }
}

async function cargarAsistencias() {
  try {
    tablaAsistenciasBody.innerHTML = `
      <tr>
        <td colspan="7">Cargando asistencias...</td>
      </tr>
    `;

    const snapshot = await get(ref(db, "asistencias"));

    if (!snapshot.exists()) {
      asistenciasGlobal = [];
      tablaAsistenciasBody.innerHTML = `
        <tr>
          <td colspan="7">No hay registros de asistencia.</td>
        </tr>
      `;
      return;
    }

    const data = snapshot.val();

    asistenciasGlobal = Object.entries(data).map(([id, asistencia]) => ({
      id,
      ...asistencia
    }));

    asistenciasGlobal.sort((a, b) => {
      const fechaA = normalizarFecha(a.fecha || "");
      const fechaB = normalizarFecha(b.fecha || "");
      const horaA = a.horaEntrada || "";
      const horaB = b.horaEntrada || "";

      const valorA = `${fechaA} ${horaA}`;
      const valorB = `${fechaB} ${horaB}`;

      return valorB.localeCompare(valorA);
    });

    renderTabla(asistenciasGlobal);
    mostrarMensaje("");

  } catch (error) {
    console.error("Error al cargar asistencias:", error);
    tablaAsistenciasBody.innerHTML = `
      <tr>
        <td colspan="7">Error al cargar asistencias.</td>
      </tr>
    `;
    mostrarMensaje("No se pudieron cargar las asistencias.", "error");
  }
}

function renderTabla(lista) {
  tablaAsistenciasBody.innerHTML = "";

  if (!lista.length) {
    tablaAsistenciasBody.innerHTML = `
      <tr>
        <td colspan="7">Sin resultados.</td>
      </tr>
    `;
    return;
  }

  lista.forEach(asistencia => {
    const fila = document.createElement("tr");

    fila.innerHTML = `
      <td>${asistencia.id || "-"}</td>
      <td>${asistencia.nombre || "-"}</td>
      <td>${asistencia.correo || "-"}</td>
      <td>${asistencia.fecha || "-"}</td>
      <td>${asistencia.horaEntrada || "-"}</td>
      <td>${asistencia.horaSalida || "-"}</td>
      <td>${asistencia.reporte || "-"}</td>
    `;

    tablaAsistenciasBody.appendChild(fila);
  });
}

function aplicarFiltros() {
  const uidEmpleado = empleadoFiltro.value;
  const fechaSeleccionada = fechaFiltro.value;

  let resultado = [...asistenciasGlobal];

  if (uidEmpleado) {
    resultado = resultado.filter(a => a.empleadoId === uidEmpleado);
  }

  if (fechaSeleccionada) {
    resultado = resultado.filter(a => normalizarFecha(a.fecha) === fechaSeleccionada);
  }

  renderTabla(resultado);

  if (!resultado.length) {
    mostrarMensaje("No hay asistencias con esos filtros.", "advertencia");
  } else {
    mostrarMensaje("");
  }
}

formFiltros.addEventListener("submit", (e) => {
  e.preventDefault();
  aplicarFiltros();
});

btnLimpiarFiltros.addEventListener("click", () => {
  empleadoFiltro.value = "";
  fechaFiltro.value = "";
  renderTabla(asistenciasGlobal);
  mostrarMensaje("");
});

btnCerrarSesion.addEventListener("click", async () => {
  try {
    await signOut(auth);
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

  await cargarEmpleadosEnFiltro();
  await cargarAsistencias();
});