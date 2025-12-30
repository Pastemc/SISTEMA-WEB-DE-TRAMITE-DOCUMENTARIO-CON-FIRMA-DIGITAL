<template>
  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <RouterLink to="/" class="brand-link">
      <div class="brand-image-placeholder">
        <i class="fas fa-file-alt"></i>
      </div>
      <span class="brand-text font-weight-light">Trámite Documentario Digital</span>
    </RouterLink>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <div class="user-avatar-placeholder">
            <i class="fas fa-user"></i>
          </div>
        </div>
        <div class="info">
          <a href="#" class="d-block">{{ currentUser?.name || 'Usuario' }}</a>
          <small class="text-muted">{{ currentUser?.role_text || 'Sin rol' }}</small>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Dashboard -->
          <li class="nav-item">
            <RouterLink to="/" class="nav-link" :class="{ active: $route.path === '/' }">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </RouterLink>
          </li>
          
          <!-- Gestión de Trámites -->
          <li class="nav-header">GESTIÓN DE TRÁMITES</li>
          
          <li class="nav-item">
            <RouterLink to="/tramites" class="nav-link" :class="{ active: $route.path === '/tramites' }">
              <i class="nav-icon fas fa-file-alt"></i>
              <p>
                Trámites
                <span class="badge badge-info right">{{ tramitesCount || 0 }}</span>
              </p>
            </RouterLink>
          </li>
          
          <li class="nav-item">
            <RouterLink to="/tipos-documento" class="nav-link" :class="{ active: $route.path === '/tipos-documento' }">
              <i class="nav-icon fas fa-file-text"></i>
              <p>
                Tipos de Documentos
                <span class="badge badge-warning right">{{ tiposDocumentoCount || 0 }}</span>
              </p>
            </RouterLink>
          </li>
          
          <!-- Administración -->
          <li class="nav-header">ADMINISTRACIÓN</li>
          
          <li class="nav-item">
            <RouterLink to="/usuarios" class="nav-link" :class="{ active: $route.path === '/usuarios' }">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Usuarios
                <span class="badge badge-success right">{{ usuariosCount || 0 }}</span>
              </p>
            </RouterLink>
          </li>
          
          <li class="nav-item">
            <RouterLink to="/personas" class="nav-link" :class="{ active: $route.path === '/personas' }">
              <i class="nav-icon fas fa-address-book"></i>
              <p>
                Personas
                <span class="badge badge-primary right">{{ personasCount || 0 }}</span>
              </p>
            </RouterLink>
          </li>
          
          <li class="nav-item">
            <RouterLink to="/areas" class="nav-link" :class="{ active: $route.path === '/areas' }">
              <i class="nav-icon fas fa-building"></i>
              <p>
                Areas
                <span class="badge badge-secondary right">{{ areasCount || 0 }}</span>
              </p>
            </RouterLink>
          </li>
          
          <!-- Reportes y Estadísticas -->
          <li class="nav-header">REPORTES</li>
          
          <li class="nav-item has-treeview" :class="{ 'menu-open': isReportesOpen }">
            <a href="#" class="nav-link" @click="toggleReportes">
              <i class="nav-icon fas fa-chart-bar"></i>
              <p>
                Reportes
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview" :style="{ display: isReportesOpen ? 'block' : 'none' }">
              <li class="nav-item">
                <RouterLink to="/reportes/tramites" class="nav-link" :class="{ active: $route.path === '/reportes/tramites' }">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Trámites por Período</p>
                </RouterLink>
              </li>
              <li class="nav-item">
                <RouterLink to="/reportes/areas" class="nav-link" :class="{ active: $route.path === '/reportes/areas' }">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Productividad por Área</p>
                </RouterLink>
              </li>
              <li class="nav-item">
                <RouterLink to="/reportes/usuarios" class="nav-link" :class="{ active: $route.path === '/reportes/usuarios' }">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Actividad de Usuarios</p>
                </RouterLink>
              </li>
              <li class="nav-item">
                <RouterLink to="/reportes/firmas" class="nav-link" :class="{ active: $route.path === '/reportes/firmas' }">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Firmas Digitales</p>
                </RouterLink>
              </li>
            </ul>
          </li>
          
          <!-- Configuración -->
          <li class="nav-header">CONFIGURACIÓN</li>
          
          <li class="nav-item has-treeview" :class="{ 'menu-open': isConfigOpen }">
            <a href="#" class="nav-link" @click="toggleConfig">
              <i class="nav-icon fas fa-cogs"></i>
              <p>
                Configuración
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview" :style="{ display: isConfigOpen ? 'block' : 'none' }">
              <li class="nav-item">
                <RouterLink to="/configuracion/sistema" class="nav-link" :class="{ active: $route.path === '/configuracion/sistema' }">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Sistema</p>
                </RouterLink>
              </li>
              <li class="nav-item">
                <RouterLink to="/configuracion/firma-digital" class="nav-link" :class="{ active: $route.path === '/configuracion/firma-digital' }">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Firma Digital</p>
                </RouterLink>
              </li>
              <li class="nav-item">
                <RouterLink to="/configuracion/notificaciones" class="nav-link" :class="{ active: $route.path === '/configuracion/notificaciones' }">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Notificaciones</p>
                </RouterLink>
              </li>
              <li class="nav-item">
                <RouterLink to="/configuracion/respaldos" class="nav-link" :class="{ active: $route.path === '/configuracion/respaldos' }">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Respaldos</p>
                </RouterLink>
              </li>
            </ul>
          </li>
          
          <!-- Ayuda y Soporte -->
          <li class="nav-header">SOPORTE</li>
          
          <li class="nav-item">
            <RouterLink to="/ayuda" class="nav-link" :class="{ active: $route.path === '/ayuda' }">
              <i class="nav-icon fas fa-question-circle"></i>
              <p>Ayuda</p>
            </RouterLink>
          </li>
          
          <li class="nav-item">
            <RouterLink to="/documentacion" class="nav-link" :class="{ active: $route.path === '/documentacion' }">
              <i class="nav-icon fas fa-book"></i>
              <p>Documentación</p>
            </RouterLink>
          </li>
          
          <!-- Separador -->
          <li class="nav-header"></li>
          
          <!-- Cerrar Sesión -->
          <li class="nav-item">
            <a href="#" class="nav-link text-danger" @click="logout">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Cerrar Sesión</p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
</template>

<script>
export default {
  name: "Sidebar",
  props: {
    currentUser: {
      type: Object,
      default: null
    }
  },
  data() {
    return {
      isReportesOpen: false,
      isConfigOpen: false,
      tramitesCount: 0,
      usuariosCount: 0,
      personasCount: 0,
      areasCount: 0,
      tiposDocumentoCount: 0
    }
  },
  mounted() {
    this.loadCounts()
    
    // Auto-abrir menús si la ruta actual está dentro
    if (this.$route.path.startsWith('/reportes/')) {
      this.isReportesOpen = true
    }
    if (this.$route.path.startsWith('/configuracion/')) {
      this.isConfigOpen = true
    }
  },
  watch: {
    '$route'(to) {
      // Auto-abrir/cerrar menús según la ruta
      this.isReportesOpen = to.path.startsWith('/reportes/')
      this.isConfigOpen = to.path.startsWith('/configuracion/')
    }
  },
  methods: {
    toggleReportes() {
      this.isReportesOpen = !this.isReportesOpen
      this.isConfigOpen = false // Cerrar otros menús
    },
    
    toggleConfig() {
      this.isConfigOpen = !this.isConfigOpen
      this.isReportesOpen = false // Cerrar otros menús
    },
    
    async loadCounts() {
      try {
        // Cargar contadores de cada módulo
        const responses = await Promise.allSettled([
          axios.get('/api/tramites'),
          axios.get('/api/usuarios'),
          axios.get('/api/personas'),
          axios.get('/api/areas'),
          axios.get('/api/tipos-documento')
        ])
        
        if (responses[0].status === 'fulfilled') {
          this.tramitesCount = responses[0].value.data.data.length
        }
        
        if (responses[1].status === 'fulfilled') {
          this.usuariosCount = responses[1].value.data.data.length
        }
        
        if (responses[2].status === 'fulfilled') {
          this.personasCount = responses[2].value.data.data.length
        }
        
        if (responses[3].status === 'fulfilled') {
          this.areasCount = responses[3].value.data.data.length
        }
        
        if (responses[4].status === 'fulfilled') {
          this.tiposDocumentoCount = responses[4].value.data.data.length
        }
        
      } catch (error) {
        console.error('Error loading counts:', error)
      }
    },
    
    logout() {
      if (confirm('¿Está seguro que desea cerrar sesión?')) {
        // Implementar lógica de logout
        console.log('Cerrando sesión...')
        
        // Ejemplo de logout
        // await axios.post('/api/logout')
        // this.$router.push('/login')
        // localStorage.removeItem('token')
      }
    },
    
    // Método para refrescar contadores (puede ser llamado desde componentes padre)
    refreshCounts() {
      this.loadCounts()
    }
  }
}
</script>

<style scoped>
.brand-image-placeholder {
  width: 33px;
  height: 33px;
  background: linear-gradient(135deg, #007bff, #0056b3);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 16px;
  margin-right: 10px;
  float: left;
  margin-top: -3px;
  opacity: 0.8;
}

.user-avatar-placeholder {
  width: 40px;
  height: 40px;
  background: linear-gradient(135deg, #28a745, #1e7e34);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 18px;
  box-shadow: 0 2px 4px rgba(0,0,0,.1);
}

.brand-link {
  display: block;
  padding: .8125rem .5rem;
  font-size: 1.25rem;
  line-height: 1.2;
  text-decoration: none;
  color: rgba(255,255,255,.8);
  white-space: nowrap;
  border-bottom: 1px solid #4f5962;
  transition: width .3s ease-in-out;
}

.brand-link:hover {
  color: #fff;
  text-decoration: none;
}

.image {
  display: flex;
  align-items: center;
}

.brand-text {
  font-size: 1rem;
  line-height: 1.2;
}

.info {
  padding-left: 10px;
  display: flex;
  flex-direction: column;
}

.info a {
  color: #c2c7d0;
  font-weight: 500;
}

.info small {
  color: #8a9096;
  font-size: 0.75rem;
}

/* Estilo para headers de navegación */
.nav-header {
  padding: .5rem .5rem;
  font-size: .75rem;
  color: #8a9096;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: .5px;
}

/* Badges de contadores */
.badge {
  font-size: 0.6rem;
  padding: 0.25em 0.4em;
}

.badge.right {
  float: right;
  margin-top: 3px;
  margin-right: 0.5rem;
}

/* Animación para menús desplegables */
.nav-treeview {
  transition: all 0.3s ease;
}

/* Hover effects mejorados */
.nav-link:hover {
  background-color: rgba(255,255,255,.1);
  color: #fff;
}

.nav-link.active {
  background-color: #007bff;
  color: #fff;
}

/* Estilo especial para cerrar sesión */
.nav-link.text-danger:hover {
  background-color: rgba(220, 53, 69, 0.1);
  color: #dc3545 !important;
}

/* Iconos de menú desplegable */
.fas.fa-angle-left {
  transition: transform 0.3s ease;
}

.menu-open .fas.fa-angle-left {
  transform: rotate(-90deg);
}

/* Mejoras visuales para submenús */
.nav-treeview .nav-link {
  padding-left: 2.5rem;
  font-size: 0.9rem;
}

.nav-treeview .nav-link .nav-icon {
  font-size: 0.8rem;
  margin-right: 0.5rem;
}

/* Responsive adjustments */
@media (max-width: 767.98px) {
  .brand-text {
    display: none;
  }
  
  .badge.right {
    display: none;
  }
}
</style>