<template>
  <div class="row">
    <div class="col-12">
      <div class="alert alert-info">
        <h5><i class="fas fa-info mr-2"></i>Bienvenido al Sistema de Trámite Documentario Digital</h5>
        <p>Este sistema permite gestionar de manera eficiente todos los procesos documentarios y trámites administrativos de la organización.</p>
      </div>
    </div>
  </div>
  
  <div class="row">
    <div class="col-lg-3 col-6">
      <div class="small-box bg-info">
        <div class="inner">
          <h3>{{ stats.totalUsers || 0 }}</h3>
          <p>Usuarios Totales</p>
        </div>
        <div class="icon">
          <i class="fas fa-users"></i>
        </div>
        <RouterLink to="/usuarios" class="small-box-footer">
          Ver más <i class="fas fa-arrow-circle-right"></i>
        </RouterLink>
      </div>
    </div>
    
    <div class="col-lg-3 col-6">
      <div class="small-box bg-success">
        <div class="inner">
          <h3>{{ stats.activeUsers || 0 }}</h3>
          <p>Usuarios Activos</p>
        </div>
        <div class="icon">
          <i class="fas fa-user-check"></i>
        </div>
        <a href="#" class="small-box-footer">
          Ver más <i class="fas fa-arrow-circle-right"></i>
        </a>
      </div>
    </div>
    
    <div class="col-lg-3 col-6">
      <div class="small-box bg-warning">
        <div class="inner">
          <h3>0</h3>
          <p>Trámites Pendientes</p>
        </div>
        <div class="icon">
          <i class="fas fa-file-alt"></i>
        </div>
        <a href="#" class="small-box-footer">
          Ver más <i class="fas fa-arrow-circle-right"></i>
        </a>
      </div>
    </div>
    
    <div class="col-lg-3 col-6">
      <div class="small-box bg-danger">
        <div class="inner">
          <h3>0</h3>
          <p>Trámites Vencidos</p>
        </div>
        <div class="icon">
          <i class="fas fa-exclamation-triangle"></i>
        </div>
        <a href="#" class="small-box-footer">
          Ver más <i class="fas fa-arrow-circle-right"></i>
        </a>
      </div>
    </div>
  </div>
  
  <div class="row">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-chart-line mr-2"></i>
            Estadísticas del Sistema
          </h3>
        </div>
        <div class="card-body">
          <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between align-items-center">
              Administradores
              <span class="badge badge-danger badge-pill">{{ stats.adminUsers || 0 }}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              Moderadores
              <span class="badge badge-warning badge-pill">{{ stats.moderatorUsers || 0 }}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              Usuarios Estándar
              <span class="badge badge-info badge-pill">{{ stats.regularUsers || 0 }}</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
    
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-clock mr-2"></i>
            Actividad Reciente
          </h3>
        </div>
        <div class="card-body">
          <div class="timeline">
            <div class="time-label">
              <span class="bg-blue">Hoy</span>
            </div>
            <div>
              <i class="fas fa-user-plus bg-green"></i>
              <div class="timeline-item">
                <span class="time"><i class="fas fa-clock"></i> Hace 5 min</span>
                <h3 class="timeline-header">Sistema iniciado correctamente</h3>
                <div class="timeline-body">
                  El sistema de trámite documentario digital está funcionando correctamente.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "HomeView",
  data() {
    return {
      stats: {
        totalUsers: 0,
        activeUsers: 0,
        adminUsers: 0,
        moderatorUsers: 0,
        regularUsers: 0
      }
    }
  },
  methods: {
    async loadStats() {
      try {
        const response = await axios.get('/api/admin-users')
        if (response.data.success) {
          const users = response.data.data
          this.stats.totalUsers = users.length
          this.stats.activeUsers = users.filter(u => u.status === 'active').length
          this.stats.adminUsers = users.filter(u => u.role === 'admin').length
          this.stats.moderatorUsers = users.filter(u => u.role === 'moderator').length
          this.stats.regularUsers = users.filter(u => u.role === 'user').length
        }
      } catch (error) {
        console.error('Error loading stats:', error)
      }
    }
  },
  mounted() {
    this.loadStats()
  }
}
</script>

<style scoped>
.small-box {
  border-radius: 10px;
  position: relative;
  display: block;
  margin-bottom: 20px;
  box-shadow: 0 1px 1px rgba(0,0,0,0.1);
}

.small-box > .inner {
  padding: 10px;
}

.small-box > .small-box-footer {
  position: relative;
  text-align: center;
  padding: 3px 0;
  color: #fff;
  color: rgba(255,255,255,0.8);
  display: block;
  z-index: 10;
  background: rgba(0,0,0,0.1);
  text-decoration: none;
}

.small-box > .small-box-footer:hover {
  color: #fff;
  background: rgba(0,0,0,0.15);
}

.small-box h3 {
  font-size: 2.2rem;
  font-weight: bold;
  margin: 0 0 10px 0;
  white-space: nowrap;
  padding: 0;
}

.small-box p {
  font-size: 1rem;
}

.small-box .icon {
  color: rgba(0,0,0,0.15);
  z-index: 0;
}

.small-box .icon > i {
  font-size: 90px;
  position: absolute;
  right: 15px;
  top: 15px;
  transition: all 0.3s linear;
}

.small-box:hover {
  text-decoration: none;
  color: #f4f4f4;
}

.small-box:hover .icon > i {
  font-size: 95px;
}

.timeline {
  position: relative;
  margin: 0 0 30px 0;
  padding: 0;
  list-style: none;
}

.timeline:before {
  content: '';
  position: absolute;
  top: 0;
  left: 25px;
  width: 4px;
  height: 100%;
  background: #dee2e6;
}

.timeline > div > .timeline-item {
  box-shadow: 0 1px 1px rgba(0,0,0,0.1);
  border-radius: 3px;
  margin-top: 0;
  margin-left: 55px;
  margin-right: 15px;
  background: #fff;
  border-top: 3px solid #dee2e6;
  color: #495057;
  padding: 0;
  position: relative;
}

.timeline > div > i {
  position: absolute;
  left: 15px;
  top: 0;
  color: #fff;
  border-radius: 50%;
  text-align: center;
  font-size: 16px;
  width: 30px;
  height: 30px;
  line-height: 30px;
}

.bg-green {
  background-color: #28a745!important;
}

.bg-blue {
  background-color: #007bff!important;
}
</style>