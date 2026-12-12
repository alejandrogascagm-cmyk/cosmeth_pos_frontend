// =========================================================================
// ARCHIVO: assets/js/app.js
// AUTOR: Gerson Alejandro Gasca Martínez - SENA ADSO
// DESCRIPCIÓN: Funciones globales de autenticación, formato COP y menú móvil
// =========================================================================

const CosmethAPI = {
  // Formatea valores numéricos a pesos colombianos ($ 15.000)
  formatCOP(val) {
    return '$' + Number(val || 0).toLocaleString('es-CO');
  },

  // Verifica que exista una sesión activa; si no, redirige al login
  checkAuth() {
    const user = JSON.parse(sessionStorage.getItem('cs_user') || 'null');
    if (!user) {
      window.location.href = 'index.html';
      return null;
    }
    const label = document.getElementById('topbarUserLabel');
    if (label) label.textContent = user.nombre_usuario || 'Usuario';

    // Control de roles: oculta el módulo Usuarios si el rol es Vendedor
    if (user.rol !== 'Administrador') {
      const navUsers = document.getElementById('navUsuarios');
      if (navUsers) navUsers.style.display = 'none';
    }
    return user;
  },

  // Cierra sesión en PHP y limpia el almacenamiento de sesión
  async logout() {
    try { await fetch('php/logout.php'); } catch (e) {}
    sessionStorage.removeItem('cs_user');
    window.location.href = 'index.html';
  }
};

// Abre o cierra el menú lateral en dispositivos móviles
function toggleSidebar() {
  const sb = document.getElementById('sidebar');
  if (sb) sb.classList.toggle('open');
}
