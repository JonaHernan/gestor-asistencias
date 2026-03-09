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
const formReportes = document.getElementById("formReportes");
const fechaReporte = document.getElementById("fechaReporte");
const empleadoReporte = document.getElementById("empleadoReporte");
const btnLimpiarReporte = document.getElementById("btnLimpiarReporte");
const btnImprimirReporte = document.getElementById("btnImprimirReporte");
const tablaReportesBody = document.getElementById("tablaReportesBody");
const totalRegistrosReporte = document.getElementById("totalRegistrosReporte");
const fechaGeneracionReporte = document.getElementById("fechaGeneracionReporte");
const mensajeReporte = document.getElementById("mensajeReporte");

let reportesGlobal = [];

btnCerrarSesion.addEventListener("click", async () => {
  await signOut(auth);
  localStorage.removeItem("usuario");
  window.location.href = "login.html";
});

function mostrarMensaje(texto = "", tipo = "") {
  mensajeReporte.textContent = texto;
  mensajeReporte.className = tipo;
}

function actualizarFechaGeneracion() {
  fechaGeneracionReporte.textContent = `Fecha de generación: ${new Date().toLocaleString("es-MX")}`;
}

function normalizarFecha(fecha) {
  if (!fecha) return "";
  if (/^\d{2}\/\d{2}\/\d{4}$/.test(fecha)) {
    const [dd, mm, yyyy] = fecha.split("/");
    return `${yyyy}-${mm}-${dd}`;
  }
  return fecha;
}

function renderizarReporte(lista) {
  tablaReportesBody.innerHTML = "";

  if (!lista.length) {
    tablaReportesBody.innerHTML = `<tr><td colspan="7">No hay registros para mostrar.</td></tr>`;
    totalRegistrosReporte.textContent = "0";
    actualizarFechaGeneracion();
    return;
  }

  lista.forEach(item => {
    tablaReportesBody.innerHTML += `
      <tr>
        <td>${item.id || "-"}</td>
        <td>${item.nombre || "-"}</td>
        <td>${item.correo || "-"}</td>
        <td>${item.fecha || "-"}</td>
        <td>${item.horaEntrada || "-"}</td>
        <td>${item.horaSalida || "-"}</td>
        <td>${item.reporte || "Sin reporte"}</td>
      </tr>
    `;
  });

  totalRegistrosReporte.textContent = String(lista.length);
  actualizarFechaGeneracion();
}

async function cargarEmpleadosReporte() {
  const snapshot = await get(ref(db, "usuarios"));
  empleadoReporte.innerHTML = `<option value="">Todos los empleados</option>`;

  if (!snapshot.exists()) return;

  const usuarios = snapshot.val();
  Object.entries(usuarios).forEach(([uid, usuario]) => {
    if (!usuario || usuario === true) return;
    if (usuario.rol !== "empleado") return;

    const option = document.createElement("option");
    option.value = uid;
    option.textContent = usuario.nombre || usuario.correo || uid;
    empleadoReporte.appendChild(option);
  });
}

async function cargarReporteGeneral() {
  const snapshot = await get(ref(db, "asistencias"));

  if (!snapshot.exists()) {
    reportesGlobal = [];
    renderizarReporte([]);
    return;
  }

  const data = snapshot.val();
  reportesGlobal = Object.entries(data).map(([id, item]) => ({ id, ...item }));

  reportesGlobal.sort((a, b) => {
    const fa = `${normalizarFecha(a.fecha)} ${a.horaEntrada || ""}`;
    const fb = `${normalizarFecha(b.fecha)} ${b.horaEntrada || ""}`;
    return fb.localeCompare(fa);
  });

  renderizarReporte(reportesGlobal);
}

formReportes.addEventListener("submit", (e) => {
  e.preventDefault();

  const fecha = fechaReporte.value;
  const empleadoId = empleadoReporte.value;

  let resultado = [...reportesGlobal];

  if (fecha) {
    resultado = resultado.filter(r => normalizarFecha(r.fecha) === fecha);
  }

  if (empleadoId) {
    resultado = resultado.filter(r => r.empleadoId === empleadoId);
  }

  renderizarReporte(resultado);
  mostrarMensaje(`Reporte generado correctamente. Registros encontrados: ${resultado.length}`, "exito");
});

btnLimpiarReporte.addEventListener("click", () => {
  fechaReporte.value = "";
  empleadoReporte.value = "";
  mostrarMensaje("");
  renderizarReporte(reportesGlobal);
});

btnImprimirReporte.addEventListener("click", () => {
  actualizarFechaGeneracion();
  window.print();
});

onAuthStateChanged(auth, async (user) => {
  if (!user) {
    window.location.href = "login.html";
    return;
  }

  await cargarEmpleadosReporte();
  await cargarReporteGeneral();
});