<template>
  <div class="row">
    <div class="col-12">
      <!-- Card de Áreas -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-building mr-2"></i>
            Gestión de Áreas - GERDAGRI
          </h3>
          <div class="card-tools">
            <!-- Filtro por piso -->
            <select v-model="filtropiso" @change="filtrarPorPiso" class="form-control form-control-sm d-inline-block mr-2" style="width: 150px;">
              <option value="">Todos los pisos</option>
              <option value="1">Primer Piso</option>
              <option value="2">Segundo Piso</option>
              <option value="3">Tercer Piso</option>
              <option value="4">Cuarto Piso</option>
              <option value="5">Quinto Piso</option>
            </select>
            <button type="button" class="btn btn-primary btn-sm" @click="showCreateModal">
              <i class="fas fa-plus"></i> Nueva Área
            </button>
          </div>
        </div>
        
        <div class="card-body">
          <!-- Loading -->
          <div v-if="loading" class="text-center p-4">
            <i class="fas fa-spinner fa-spin fa-2x"></i>
            <p class="mt-2">Cargando áreas...</p>
          </div>
          
          <!-- Tabla de Áreas -->
          <div v-else class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nombre</th>
                  <th>Piso</th>
                  <th>Jefe</th>
                  <th>Trabajadores</th>
                  <th>Estado</th>
                  <th>Fecha Creación</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="area in areasFiltradas" :key="area.id">
                  <td><strong>{{ area.id }}</strong></td>
                  <td>{{ area.nombre }}</td>
                  <td>
                    <span class="badge badge-info">{{ getPisoLabel(area.piso) }}</span>
                  </td>
                  <td>
                    <span v-if="area.jefe_nombre && area.jefe_nombre !== 'Sin asignar'" class="badge badge-success">
                      {{ area.jefe_nombre }}
                    </span>
                    <span v-else class="text-muted">Sin asignar</span>
                  </td>
                  <td>
                    <div v-if="area.trabajadores && area.trabajadores.length > 0" class="trabajadores-list">
                      <span v-for="(trabajador, index) in area.trabajadores.slice(0, 2)" 
                            :key="trabajador.id" 
                            class="badge badge-secondary mr-1 mb-1">
                        {{ trabajador.nombres }} {{ trabajador.apellidos }}
                      </span>
                      <span v-if="area.trabajadores.length > 2" class="badge badge-light">
                        +{{ area.trabajadores.length - 2 }} más
                      </span>
                      <small class="text-muted d-block">{{ area.trabajadores.length }} persona(s)</small>
                    </div>
                    <span v-else class="text-muted">Sin trabajadores</span>
                  </td>
                  <td>
                    <span class="badge" :class="area.estado === 'activo' ? 'badge-success' : 'badge-danger'">
                      {{ area.estado === 'activo' ? 'Activo' : 'Inactivo' }}
                    </span>
                  </td>
                  <td>{{ formatDate(area.created_at) }}</td>
                  <td>
                    <div class="btn-group btn-group-sm" role="group">
                      <button class="btn btn-info" @click="verArea(area)" title="Ver detalles">
                        <i class="fas fa-eye"></i>
                      </button>
                      <button class="btn btn-warning" @click="editarArea(area)" title="Editar">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-danger" @click="eliminarArea(area)" title="Eliminar">
                        <i class="fas fa-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>
                <tr v-if="areasFiltradas.length === 0">
                  <td colspan="8" class="text-center">No hay áreas registradas</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Crear/Editar Área -->
  <div class="modal fade" :class="{ 'show d-block': showModalCrear }" tabindex="-1" role="dialog" v-if="showModalCrear">
    <div class="modal-backdrop fade show" @click="closeModal('crear')"></div>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">
            <i class="fas fa-building mr-2"></i>
            {{ editMode ? 'Editar Área' : 'Nueva Área' }}
          </h4>
          <button type="button" class="close" @click="closeModal('crear')" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        
        <form @submit.prevent="guardarArea">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-8">
                <div class="form-group">
                  <label for="nombre">Nombre del Área *</label>
                  <input 
                    type="text" 
                    class="form-control" 
                    id="nombre"
                    v-model="form.nombre" 
                    :class="{ 'is-invalid': errors.nombre }"
                    placeholder="Nombre completo del área"
                    required
                  />
                  <div v-if="errors.nombre" class="invalid-feedback">{{ errors.nombre[0] }}</div>
                </div>
              </div>
              
              <div class="col-md-4">
                <div class="form-group">
                  <label for="piso">Piso *</label>
                  <select 
                    class="form-control" 
                    id="piso"
                    v-model="form.piso" 
                    :class="{ 'is-invalid': errors.piso }"
                    required
                  >
                    <option value="">Seleccionar piso</option>
                    <option value="1">Primer Piso</option>
                    <option value="2">Segundo Piso</option>
                    <option value="3">Tercer Piso</option>
                    <option value="4">Cuarto Piso</option>
                    <option value="5">Quinto Piso</option>
                  </select>
                  <div v-if="errors.piso" class="invalid-feedback">{{ errors.piso[0] }}</div>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-12">
                <div class="form-group">
                  <label for="descripcion">Descripción</label>
                  <textarea 
                    class="form-control" 
                    id="descripcion"
                    v-model="form.descripcion" 
                    rows="3"
                    placeholder="Descripción del área y sus funciones..."
                  ></textarea>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="jefe_id">Jefe del Área</label>
                  <select 
                    class="form-control" 
                    id="jefe_id"
                    v-model="form.jefe_id"
                  >
                    <option value="">Sin asignar</option>
                    <option 
                      v-for="persona in personasDisponibles" 
                      :key="persona.id" 
                      :value="persona.id"
                    >
                      {{ persona.nombre }}
                    </option>
                  </select>
                  <small class="text-muted">Opcional: Seleccionar jefe del área</small>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label for="estado">Estado *</label>
                  <select 
                    class="form-control" 
                    id="estado"
                    v-model="form.estado"
                    required
                  >
                    <option value="">Seleccionar estado</option>
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
          
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeModal('crear')">Cancelar</button>
            <button type="submit" class="btn btn-primary" :disabled="saving">
              <i v-if="saving" class="fas fa-spinner fa-spin mr-1"></i>
              {{ saving ? (editMode ? 'Actualizando...' : 'Creando...') : (editMode ? 'Actualizar' : 'Crear') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Ver Área -->
  <div class="modal fade" :class="{ 'show d-block': showModalVer }" tabindex="-1" role="dialog" v-if="showModalVer">
    <div class="modal-backdrop fade show" @click="closeModal('ver')"></div>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">
            <i class="fas fa-building mr-2"></i>
            Detalles del Área
          </h4>
          <button type="button" class="close" @click="closeModal('ver')" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        
        <div class="modal-body">
          <div v-if="areaSeleccionada" class="area-details">
            <!-- Información Básica -->
            <div class="row mb-3">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h5 class="mb-0">
                      <i class="fas fa-info-circle mr-2"></i>
                      Información Básica
                    </h5>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                          <tbody>
                            <tr>
                              <td class="font-weight-bold" style="width: 30%;">ID:</td>
                              <td>{{ areaSeleccionada.id }}</td>
                            </tr>
                            <tr>
                              <td class="font-weight-bold">Nombre:</td>
                              <td>{{ areaSeleccionada.nombre }}</td>
                            </tr>
                            <tr>
                              <td class="font-weight-bold">Piso:</td>
                              <td>
                                <span class="badge badge-info">{{ getPisoLabel(areaSeleccionada.piso) }}</span>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                      <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                          <tbody>
                            <tr>
                              <td class="font-weight-bold" style="width: 30%;">Estado:</td>
                              <td>
                                <span class="badge" :class="areaSeleccionada.estado === 'activo' ? 'badge-success' : 'badge-danger'">
                                  {{ areaSeleccionada.estado === 'activo' ? 'Activo' : 'Inactivo' }}
                                </span>
                              </td>
                            </tr>
                            <tr>
                              <td class="font-weight-bold">Fecha Creación:</td>
                              <td>{{ formatDate(areaSeleccionada.created_at) }}</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="row" v-if="areaSeleccionada.descripcion">
                      <div class="col-12">
                        <div class="form-group">
                          <label class="font-weight-bold">Descripción:</label>
                          <p class="text-muted">{{ areaSeleccionada.descripcion }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Personal del Área -->
            <div class="row mb-3">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h5 class="mb-0">
                      <i class="fas fa-users mr-2"></i>
                      Personal del Área
                    </h5>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="font-weight-bold">Jefe del Área:</label>
                          <div>
                            <span v-if="areaSeleccionada.jefe_nombre && areaSeleccionada.jefe_nombre !== 'Sin asignar'" 
                                  class="badge badge-success">
                              <i class="fas fa-user-tie mr-1"></i>
                              {{ areaSeleccionada.jefe_nombre }}
                            </span>
                            <span v-else class="text-muted">
                              <i class="fas fa-user-slash mr-1"></i>
                              Sin jefe asignado
                            </span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="font-weight-bold">Total de Trabajadores:</label>
                          <div>
                            <span class="badge badge-primary">
                              <i class="fas fa-users mr-1"></i>
                              {{ (areaSeleccionada.trabajadores && areaSeleccionada.trabajadores.length) || 0 }} persona(s)
                            </span>
                          </div>
                        </div>
                      </div>
                    </div>
                    
                    <div class="row" v-if="areaSeleccionada.trabajadores && areaSeleccionada.trabajadores.length > 0">
                      <div class="col-12">
                        <div class="form-group">
                          <label class="font-weight-bold">Lista de Trabajadores:</label>
                          <div class="trabajadores-grid">
                            <div v-for="trabajador in areaSeleccionada.trabajadores" :key="trabajador.id" 
                                 class="trabajador-card">
                              <div class="card mb-2">
                                <div class="card-body p-2">
                                  <div class="d-flex align-items-center">
                                    <div class="avatar-circle mr-2">
                                      {{ getInitials(trabajador.nombres + ' ' + trabajador.apellidos) }}
                                    </div>
                                    <div class="trabajador-info">
                                      <h6 class="mb-0">{{ trabajador.nombres }} {{ trabajador.apellidos }}</h6>
                                      <small class="text-muted">{{ trabajador.documento || 'Sin documento' }}</small>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    
                    <div v-else class="text-center p-3">
                      <i class="fas fa-users-slash fa-2x text-muted mb-2"></i>
                      <p class="text-muted mb-0">No hay trabajadores asignados a esta área</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <div v-else class="text-center p-4">
            <i class="fas fa-exclamation-triangle fa-2x text-warning mb-3"></i>
            <p class="text-muted">No se pudo cargar la información del área</p>
          </div>
        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" @click="closeModal('ver')">
            <i class="fas fa-times mr-1"></i>
            Cerrar
          </button>
          <button v-if="areaSeleccionada" type="button" class="btn btn-warning" @click="editarDesdeVer()">
            <i class="fas fa-edit mr-1"></i>
            Editar
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "AreasView",
  data() {
    return {
      areas: [],
      areasFiltradas: [],
      personasDisponibles: [],
      loading: false,
      saving: false,
      editMode: false,
      filtropiso: '',
      areaSeleccionada: null,
      showModalCrear: false,
      showModalVer: false,
      form: {
        nombre: '',
        piso: '',
        descripcion: '',
        jefe_id: '',
        estado: 'activo'
      },
      errors: {}
    }
  },
  methods: {
    async loadAreas() {
      this.loading = true
      try {
        const response = await axios.get('/api/areas')
        console.log('API Response areas:', response.data)
        
        if (response.data.success) {
          this.areas = response.data.data
          this.areasFiltradas = this.areas
          console.log('Áreas cargadas:', this.areas)
        } else {
          this.showToast('Error: ' + (response.data.message || 'No se pudieron cargar las áreas'), 'error')
        }
      } catch (error) {
        console.error('Error loading areas:', error)
        let errorMessage = 'Error al cargar áreas'
        
        if (error.response) {
          if (error.response.status === 404) {
            errorMessage = 'La ruta /api/areas no existe. Verifica las rutas en api.php'
          } else if (error.response.status === 500) {
            errorMessage = 'Error del servidor: ' + (error.response.data.message || 'Error interno')
          } else {
            errorMessage = `Error ${error.response.status}: ${error.response.data.message || 'Error desconocido'}`
          }
        } else if (error.request) {
          errorMessage = 'No se pudo conectar con el servidor'
        }
        
        this.showToast(errorMessage, 'error')
      } finally {
        this.loading = false
      }
    },

    async loadFormData() {
      try {
        const response = await axios.get('/api/areas-form-data')
        console.log('Form data areas response:', response.data)
        
        if (response.data.success) {
          this.personasDisponibles = response.data.data.personas || []
          console.log('Personas disponibles cargadas:', this.personasDisponibles)
        }
      } catch (error) {
        console.error('Error loading form data:', error)
        this.personasDisponibles = []
      }
    },

    filtrarPorPiso() {
      if (this.filtropiso === '') {
        this.areasFiltradas = this.areas
      } else {
        this.areasFiltradas = this.areas.filter(area => area.piso == this.filtropiso)
      }
    },
    
    async showCreateModal() {
      await this.loadFormData()
      this.editMode = false
      this.resetForm()
      this.showModalCrear = true
      this.showModalVer = false
      document.body.classList.add('modal-open')
    },
    
    async verArea(area) {
      console.log('Mostrando área:', area)
      
      // Hacer una petición específica para obtener los detalles completos del área
      try {
        const response = await axios.get(`/api/areas/${area.id}`)
        console.log('Detalles del área:', response.data)
        
        if (response.data.success) {
          this.areaSeleccionada = response.data.data
        } else {
          this.areaSeleccionada = JSON.parse(JSON.stringify(area))
        }
      } catch (error) {
        console.error('Error loading area details:', error)
        this.areaSeleccionada = JSON.parse(JSON.stringify(area))
      }
      
      this.showModalVer = true
      this.showModalCrear = false
      document.body.classList.add('modal-open')
    },
    
    async editarArea(area) {
      await this.loadFormData()
      this.editMode = true
      this.areaSeleccionada = area
      this.form = {
        nombre: area.nombre || '',
        piso: area.piso ? area.piso.toString() : '',
        descripcion: area.descripcion || '',
        jefe_id: area.jefe_id || '',
        estado: area.estado || 'activo'
      }
      this.showModalCrear = true
      this.showModalVer = false
      document.body.classList.add('modal-open')
    },
    
    async editarDesdeVer() {
      if (this.areaSeleccionada) {
        await this.editarArea(this.areaSeleccionada)
      }
    },
    
    async guardarArea() {
      this.saving = true
      this.errors = {}
      
      try {
        let response
        if (this.editMode) {
          response = await axios.put(`/api/areas/${this.areaSeleccionada.id}`, this.form)
        } else {
          response = await axios.post('/api/areas', this.form)
        }
        
        if (response.data.success) {
          this.closeModal('crear')
          this.loadAreas()
          this.showToast(`Área ${this.editMode ? 'actualizada' : 'creada'} exitosamente`, 'success')
        }
      } catch (error) {
        if (error.response?.status === 422) {
          this.errors = error.response.data.errors || {}
        } else {
          this.showToast(`Error al ${this.editMode ? 'actualizar' : 'crear'} área`, 'error')
        }
      } finally {
        this.saving = false
      }
    },
    
    async eliminarArea(area) {
      if (confirm(`¿Estás seguro de eliminar el área "${area.nombre}" del ${this.getPisoLabel(area.piso)}?\n\nEsta acción no se puede deshacer.`)) {
        try {
          const response = await axios.delete(`/api/areas/${area.id}`)
          
          if (response.data.success) {
            this.loadAreas()
            this.showToast('Área eliminada exitosamente', 'success')
          }
        } catch (error) {
          this.showToast(error.response?.data?.message || 'Error al eliminar área', 'error')
        }
      }
    },
    
    resetForm() {
      this.form = {
        nombre: '',
        piso: '',
        descripcion: '',
        jefe_id: '',
        estado: 'activo'
      }
      this.errors = {}
    },
    
    closeModal(tipo) {
      if (tipo === 'crear') {
        this.showModalCrear = false
        this.resetForm()
        this.editMode = false
      } else if (tipo === 'ver') {
        this.showModalVer = false
        this.areaSeleccionada = null
      }
      
      // Solo remover modal-open si no hay modales abiertos
      if (!this.showModalCrear && !this.showModalVer) {
        document.body.classList.remove('modal-open')
      }
    },
    
    getPisoLabel(piso) {
      const labels = {
        1: 'Primer Piso',
        2: 'Segundo Piso',
        3: 'Tercer Piso',
        4: 'Cuarto Piso',
        5: 'Quinto Piso',
        '1': 'Primer Piso',
        '2': 'Segundo Piso',
        '3': 'Tercer Piso',
        '4': 'Cuarto Piso',
        '5': 'Quinto Piso'
      }
      return labels[piso] || `Piso ${piso}`
    },
    
    formatDate(dateString) {
      if (!dateString) return 'No disponible'
      try {
        const date = new Date(dateString)
        return date.toLocaleDateString('es-ES', {
          year: 'numeric',
          month: '2-digit',
          day: '2-digit',
          hour: '2-digit',
          minute: '2-digit'
        })
      } catch (error) {
        return dateString
      }
    },
    
    getInitials(nombre) {
      if (!nombre) return '??'
      const words = nombre.trim().split(' ')
      if (words.length >= 2) {
        return words[0].charAt(0).toUpperCase() + words[1].charAt(0).toUpperCase()
      }
      return nombre.charAt(0).toUpperCase() + (nombre.charAt(1) || '').toUpperCase()
    },
    
    showToast(message, type = 'info') {
      const toastClass = {
        'success': 'alert-success',
        'error': 'alert-danger',
        'info': 'alert-info'
      }[type] || 'alert-info'
      
      const toast = document.createElement('div')
      toast.className = `alert ${toastClass} position-fixed`
      toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;'
      toast.innerHTML = `
        ${message}
        <button type="button" class="close" onclick="this.parentElement.remove()">
          <span>&times;</span>
        </button>
      `
      document.body.appendChild(toast)
      setTimeout(() => toast.remove(), 5000)
    }
  },
  
  mounted() {
    this.loadAreas()
  }
}
</script>

<style scoped>
.modal {
  background-color: rgba(0, 0, 0, 0.5);
}

.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  z-index: 1040;
  width: 100vw;
  height: 100vh;
  background-color: #000;
}

.modal-dialog {
  position: relative;
  width: auto;
  margin: 0.5rem;
  pointer-events: none;
  z-index: 1050;
}

.modal-content {
  position: relative;
  display: flex;
  flex-direction: column;
  width: 100%;
  pointer-events: auto;
  background-color: #fff;
  background-clip: padding-box;
  border: 1px solid rgba(0, 0, 0, 0.2);
  border-radius: 0.3rem;
  outline: 0;
}

.modal-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  padding: 1rem 1rem;
  border-bottom: 1px solid #dee2e6;
  border-top-left-radius: calc(0.3rem - 1px);
  border-top-right-radius: calc(0.3rem - 1px);
}

.modal-title {
  margin-bottom: 0;
  line-height: 1.5;
}

.modal-body {
  position: relative;
  flex: 1 1 auto;
  padding: 1rem;
}

.modal-footer {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  padding: 0.75rem;
  border-top: 1px solid #dee2e6;
  border-bottom-right-radius: calc(0.3rem - 1px);
  border-bottom-left-radius: calc(0.3rem - 1px);
}

.modal-footer > * {
  margin: 0.25rem;
}

.close {
  padding: 1rem 1rem;
  margin: -1rem -1rem -1rem auto;
  background-color: transparent;
  border: 0;
  appearance: none;
  float: right;
  font-size: 1.5rem;
  font-weight: 700;
  line-height: 1;
  color: #000;
  text-shadow: 0 1px 0 #fff;
  opacity: 0.5;
  cursor: pointer;
}

.close:hover {
  color: #000;
  text-decoration: none;
  opacity: 0.75;
}

.table th {
  background-color: #f8f9fa;
}

.badge {
  font-size: 0.75em;
}

.btn-group-sm > .btn {
  padding: 0.25rem 0.5rem;
  font-size: 0.875rem;
}

.area-details .card {
  border: 1px solid #dee2e6;
  box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.area-details .card-header {
  background-color: #f8f9fa;
  border-bottom: 1px solid #dee2e6;
}

.trabajadores-list {
  max-height: 100px;
  overflow-y: auto;
}

.trabajadores-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 0.5rem;
  max-height: 300px;
  overflow-y: auto;
}

.trabajador-card {
  transition: transform 0.2s;
}

.trabajador-card:hover {
  transform: translateY(-2px);
}

.avatar-circle {
  width: 35px;
  height: 35px;
  border-radius: 50%;
  background-color: #007bff;
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  font-size: 0.8rem;
  flex-shrink: 0;
}

.trabajador-info h6 {
  font-size: 0.9rem;
  font-weight: 600;
}

body.modal-open {
  overflow: hidden;
}

@media (min-width: 576px) {
  .modal-dialog {
    max-width: 500px;
    margin: 1.75rem auto;
  }
  
  .modal-dialog.modal-lg {
    max-width: 900px;
  }
  
  .modal-dialog.modal-md {
    max-width: 600px;
  }
}
</style>