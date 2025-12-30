<template>
  <div class="row">
    <div class="col-12">
      <!-- Card de Personas -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-address-book mr-2"></i>
            Gestión de Personas - GERDAGRI
          </h3>
          <div class="card-tools">
            <button type="button" class="btn btn-primary btn-sm" @click="showCreateModal">
              <i class="fas fa-plus"></i> Nueva Persona
            </button>
          </div>
        </div>
        
        <div class="card-body">
          <!-- Loading -->
          <div v-if="loading" class="text-center p-4">
            <i class="fas fa-spinner fa-spin fa-2x"></i>
            <p class="mt-2">Cargando personas...</p>
          </div>
          
          <!-- Tabla de Personas -->
          <div v-else class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nombre Completo</th>
                  <th>Documento</th>
                  <th>Email</th>
                  <th>Teléfono</th>
                  <th>Estado</th>
                  <th>Áreas</th>
                  <th>Es Jefe De</th>
                  <th>Fecha Registro</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="persona in personas" :key="persona.id">
                  <td><strong>{{ persona.id }}</strong></td>
                  <td>{{ persona.nombre_completo }}</td>
                  <td>{{ persona.documento }}</td>
                  <td>{{ persona.email || 'No registrado' }}</td>
                  <td>{{ persona.telefono || 'No registrado' }}</td>
                  <td>
                    <span class="badge" :class="persona.estado === 'activo' ? 'badge-success' : 'badge-danger'">
                      {{ persona.estado_text || (persona.estado === 'activo' ? 'Activo' : 'Inactivo') }}
                    </span>
                  </td>
                  <td>
                    <div v-if="persona.areas_trabajo && persona.areas_trabajo.length > 0" class="areas-list">
                      <span v-for="(area, index) in persona.areas_trabajo" :key="area.id" 
                            class="badge badge-info mr-1 mb-1">
                        {{ area.nombre }}
                      </span>
                      <small class="text-muted d-block">{{ persona.areas_trabajo.length }} área(s)</small>
                    </div>
                    <span v-else class="text-muted">Sin áreas</span>
                  </td>
                  <td>
                    <span v-if="persona.es_jefe_de" class="badge badge-warning">
                      {{ persona.es_jefe_de }}
                    </span>
                    <span v-else class="text-muted">No es jefe</span>
                  </td>
                  <td>{{ persona.created_at }}</td>
                  <td>
                    <div class="btn-group btn-group-sm" role="group">
                      <button class="btn btn-info" @click="verPersona(persona)" title="Ver detalles">
                        <i class="fas fa-eye"></i>
                      </button>
                      <button class="btn btn-warning" @click="editarPersona(persona)" title="Editar">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-danger" @click="eliminarPersona(persona)" title="Eliminar">
                        <i class="fas fa-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>
                <tr v-if="personas.length === 0">
                  <td colspan="10" class="text-center">No hay personas registradas</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Crear/Editar Persona -->
  <div class="modal fade" :class="{ 'show d-block': showModalCrear }" tabindex="-1" role="dialog" v-if="showModalCrear">
    <div class="modal-backdrop fade show" @click="closeModal('crear')"></div>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">
            <i class="fas fa-user-plus mr-2"></i>
            {{ editMode ? 'Editar Persona' : 'Nueva Persona' }}
          </h4>
          <button type="button" class="close" @click="closeModal('crear')" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        
        <form @submit.prevent="guardarPersona">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="nombres">Nombres *</label>
                  <input 
                    type="text" 
                    class="form-control" 
                    id="nombres"
                    v-model="form.nombres" 
                    :class="{ 'is-invalid': errors.nombres }"
                    placeholder="Nombres de la persona"
                    required
                  />
                  <div v-if="errors.nombres" class="invalid-feedback">{{ errors.nombres[0] }}</div>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label for="apellidos">Apellidos *</label>
                  <input 
                    type="text" 
                    class="form-control" 
                    id="apellidos"
                    v-model="form.apellidos" 
                    :class="{ 'is-invalid': errors.apellidos }"
                    placeholder="Apellidos de la persona"
                    required
                  />
                  <div v-if="errors.apellidos" class="invalid-feedback">{{ errors.apellidos[0] }}</div>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="documento">Documento *</label>
                  <input 
                    type="text" 
                    class="form-control" 
                    id="documento"
                    v-model="form.documento" 
                    :class="{ 'is-invalid': errors.documento }"
                    placeholder="Número de documento"
                    required
                  />
                  <div v-if="errors.documento" class="invalid-feedback">{{ errors.documento[0] }}</div>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label for="telefono">Teléfono</label>
                  <input 
                    type="text" 
                    class="form-control" 
                    id="telefono"
                    v-model="form.telefono"
                    placeholder="Número de teléfono"
                  />
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="email">Email</label>
                  <input 
                    type="email" 
                    class="form-control" 
                    id="email"
                    v-model="form.email" 
                    :class="{ 'is-invalid': errors.email }"
                    placeholder="Correo electrónico"
                  />
                  <div v-if="errors.email" class="invalid-feedback">{{ errors.email[0] }}</div>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                  <input 
                    type="date" 
                    class="form-control" 
                    id="fecha_nacimiento"
                    v-model="form.fecha_nacimiento" 
                  />
                </div>
              </div>
            </div>

            <div class="row">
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

            <div class="row">
              <div class="col-12">
                <div class="form-group">
                  <label class="font-weight-bold">Áreas de Trabajo</label>
                  <div class="areas-selection">
                    <div v-if="areas.length === 0" class="text-muted">
                      <i class="fas fa-info-circle mr-1"></i>
                      No hay áreas disponibles
                    </div>
                    <div v-else class="row">
                      <div v-for="area in areas" :key="area.id" class="col-md-4 mb-2">
                        <div class="custom-control custom-checkbox">
                          <input 
                            type="checkbox" 
                            class="custom-control-input" 
                            :id="'area_' + area.id"
                            :value="area.id"
                            v-model="form.areas"
                            @change="onAreaChange"
                          />
                          <label class="custom-control-label" :for="'area_' + area.id">
                            <strong>{{ area.nombre }}</strong>
                            <small class="d-block text-muted">{{ getPisoLabel(area.piso) }}</small>
                          </label>
                        </div>
                      </div>
                    </div>
                    <small class="text-muted">
                      <i class="fas fa-info-circle mr-1"></i>
                      Seleccione las áreas donde trabajará esta persona
                      <span v-if="form.areas.length > 0" class="text-primary">
                        ({{ form.areas.length }} seleccionada{{ form.areas.length > 1 ? 's' : '' }})
                      </span>
                    </small>
                  </div>
                </div>
              </div>
            </div>

            <!-- Preview de áreas seleccionadas -->
            <div v-if="form.areas.length > 0" class="row">
              <div class="col-12">
                <div class="alert alert-info">
                  <h6 class="mb-2">
                    <i class="fas fa-building mr-1"></i>
                    Áreas seleccionadas:
                  </h6>
                  <div class="selected-areas">
                    <span v-for="areaId in form.areas" :key="areaId" class="badge badge-primary mr-1 mb-1">
                      {{ getAreaNombre(areaId) }}
                    </span>
                  </div>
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

  <!-- Modal Ver Persona -->
  <div class="modal fade" :class="{ 'show d-block': showModalVer }" tabindex="-1" role="dialog" v-if="showModalVer">
    <div class="modal-backdrop fade show" @click="closeModal('ver')"></div>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">
            <i class="fas fa-user mr-2"></i>
            Detalles de la Persona
          </h4>
          <button type="button" class="close" @click="closeModal('ver')" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        
        <div class="modal-body">
          <div v-if="personaSeleccionada" class="persona-details">
            <!-- Información Personal -->
            <div class="row mb-3">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h5 class="mb-0">
                      <i class="fas fa-info-circle mr-2"></i>
                      Información Personal
                    </h5>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                          <tbody>
                            <tr>
                              <td class="font-weight-bold" style="width: 40%;">ID:</td>
                              <td>{{ personaSeleccionada.id }}</td>
                            </tr>
                            <tr>
                              <td class="font-weight-bold">Nombres:</td>
                              <td>{{ personaSeleccionada.nombres }}</td>
                            </tr>
                            <tr>
                              <td class="font-weight-bold">Apellidos:</td>
                              <td>{{ personaSeleccionada.apellidos }}</td>
                            </tr>
                            <tr>
                              <td class="font-weight-bold">Nombre Completo:</td>
                              <td><strong>{{ personaSeleccionada.nombre_completo }}</strong></td>
                            </tr>
                            <tr>
                              <td class="font-weight-bold">Documento:</td>
                              <td>{{ personaSeleccionada.documento }}</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                      <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                          <tbody>
                            <tr>
                              <td class="font-weight-bold" style="width: 40%;">Email:</td>
                              <td>{{ personaSeleccionada.email || 'No registrado' }}</td>
                            </tr>
                            <tr>
                              <td class="font-weight-bold">Teléfono:</td>
                              <td>{{ personaSeleccionada.telefono || 'No registrado' }}</td>
                            </tr>
                            <tr>
                              <td class="font-weight-bold">Fecha Nacimiento:</td>
                              <td>{{ personaSeleccionada.fecha_nacimiento || 'No registrada' }}</td>
                            </tr>
                            <tr>
                              <td class="font-weight-bold">Estado:</td>
                              <td>
                                <span class="badge" :class="personaSeleccionada.estado === 'activo' ? 'badge-success' : 'badge-danger'">
                                  {{ personaSeleccionada.estado_text || (personaSeleccionada.estado === 'activo' ? 'Activo' : 'Inactivo') }}
                                </span>
                              </td>
                            </tr>
                            <tr>
                              <td class="font-weight-bold">Fecha Registro:</td>
                              <td>{{ personaSeleccionada.created_at }}</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Información Laboral -->
            <div class="row mb-3">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h5 class="mb-0">
                      <i class="fas fa-briefcase mr-2"></i>
                      Información Laboral
                    </h5>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="font-weight-bold">Áreas de Trabajo:</label>
                          <div>
                            <div v-if="personaSeleccionada.areas_trabajo && personaSeleccionada.areas_trabajo.length > 0">
                              <span v-for="area in personaSeleccionada.areas_trabajo" :key="area.id" 
                                    class="badge badge-info mr-1 mb-1">
                                <i class="fas fa-building mr-1"></i>
                                {{ area.nombre }}
                              </span>
                              <small class="text-muted d-block mt-1">
                                Total: {{ personaSeleccionada.areas_trabajo.length }} área(s)
                              </small>
                            </div>
                            <span v-else class="text-muted">
                              <i class="fas fa-building-slash mr-1"></i>
                              Sin áreas asignadas
                            </span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="font-weight-bold">Es Jefe De:</label>
                          <div>
                            <span v-if="personaSeleccionada.es_jefe_de" class="badge badge-warning mr-1 mb-1">
                              <i class="fas fa-user-tie mr-1"></i>
                              {{ personaSeleccionada.es_jefe_de }}
                            </span>
                            <span v-else class="text-muted">
                              <i class="fas fa-user-slash mr-1"></i>
                              No es jefe de ninguna área
                            </span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <div v-else class="text-center p-4">
            <i class="fas fa-exclamation-triangle fa-2x text-warning mb-3"></i>
            <p class="text-muted">No se pudo cargar la información de la persona</p>
          </div>
        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" @click="closeModal('ver')">
            <i class="fas fa-times mr-1"></i>
            Cerrar
          </button>
          <button v-if="personaSeleccionada" type="button" class="btn btn-warning" @click="editarDesdeVer()">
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
  name: "PersonasView",
  data() {
    return {
      personas: [],
      areas: [],
      loading: false,
      saving: false,
      editMode: false,
      personaSeleccionada: null,
      showModalCrear: false,
      showModalVer: false,
      form: {
        nombres: '',
        apellidos: '',
        documento: '',
        telefono: '',
        email: '',
        fecha_nacimiento: '',
        estado: 'activo',
        areas: []
      },
      errors: {}
    }
  },
  methods: {
    async loadPersonas() {
      this.loading = true
      try {
        const response = await axios.get('/api/personas')
        console.log('API Response personas:', response.data)
        
        if (response.data.success) {
          this.personas = response.data.data
          console.log('Personas cargadas:', this.personas)
        } else {
          this.showToast('Error al cargar personas: ' + (response.data.message || 'Error desconocido'), 'error')
        }
      } catch (error) {
        console.error('Error loading personas:', error)
        let errorMessage = 'Error al cargar personas'
        
        if (error.response) {
          if (error.response.status === 404) {
            errorMessage = 'La ruta /api/personas no existe. Verifica las rutas en api.php'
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
        const response = await axios.get('/api/personas-form-data')
        console.log('Form data response:', response.data)
        
        if (response.data.success) {
          this.areas = response.data.data.areas || []
          console.log('Áreas cargadas para formulario:', this.areas)
        }
      } catch (error) {
        console.error('Error loading form data:', error)
        this.areas = []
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
    
    async verPersona(persona) {
      console.log('Mostrando persona:', persona)
      
      // Hacer una petición específica para obtener los detalles completos de la persona
      try {
        const response = await axios.get(`/api/personas/${persona.id}`)
        console.log('Detalles de la persona:', response.data)
        
        if (response.data.success) {
          this.personaSeleccionada = response.data.data
        } else {
          this.personaSeleccionada = JSON.parse(JSON.stringify(persona))
        }
      } catch (error) {
        console.error('Error loading persona details:', error)
        this.personaSeleccionada = JSON.parse(JSON.stringify(persona))
      }
      
      this.showModalVer = true
      this.showModalCrear = false
      document.body.classList.add('modal-open')
    },
    
    async editarPersona(persona) {
      await this.loadFormData()
      this.editMode = true
      this.personaSeleccionada = persona
      
      // Cargar las áreas actuales de la persona
      let areasActuales = []
      if (persona.areas_trabajo && persona.areas_trabajo.length > 0) {
        areasActuales = persona.areas_trabajo.map(area => area.id)
      } else if (persona.areas_ids) {
        areasActuales = persona.areas_ids
      }
      
      console.log('Áreas actuales de la persona:', areasActuales)
      
      this.form = {
        nombres: persona.nombres || '',
        apellidos: persona.apellidos || '',
        documento: persona.documento || '',
        telefono: persona.telefono || '',
        email: persona.email || '',
        fecha_nacimiento: persona.fecha_nacimiento || '',
        estado: persona.estado || 'activo',
        areas: areasActuales
      }
      
      console.log('Formulario inicializado:', this.form)
      
      this.showModalCrear = true
      this.showModalVer = false
      document.body.classList.add('modal-open')
    },
    
    async editarDesdeVer() {
      if (this.personaSeleccionada) {
        await this.editarPersona(this.personaSeleccionada)
      }
    },
    
    async guardarPersona() {
      this.saving = true
      this.errors = {}
      
      console.log('Guardando persona con datos:', this.form)
      
      try {
        let response
        if (this.editMode) {
          response = await axios.put(`/api/personas/${this.personaSeleccionada.id}`, this.form)
        } else {
          response = await axios.post('/api/personas', this.form)
        }
        
        console.log('Respuesta del servidor:', response.data)
        
        if (response.data.success) {
          this.closeModal('crear')
          await this.loadPersonas() // Recargar personas para ver cambios
          this.showToast(`Persona ${this.editMode ? 'actualizada' : 'creada'} exitosamente`, 'success')
        }
      } catch (error) {
        console.error('Error al guardar persona:', error)
        if (error.response?.status === 422) {
          this.errors = error.response.data.errors || {}
        } else {
          this.showToast(`Error al ${this.editMode ? 'actualizar' : 'crear'} persona: ${error.response?.data?.message || error.message}`, 'error')
        }
      } finally {
        this.saving = false
      }
    },
    
    async eliminarPersona(persona) {
      if (confirm(`¿Estás seguro de eliminar a "${persona.nombre_completo}"?\n\nEsta acción no se puede deshacer.`)) {
        try {
          const response = await axios.delete(`/api/personas/${persona.id}`)
          
          if (response.data.success) {
            this.loadPersonas()
            this.showToast('Persona eliminada exitosamente', 'success')
          }
        } catch (error) {
          this.showToast(error.response?.data?.message || 'Error al eliminar persona', 'error')
        }
      }
    },
    
    resetForm() {
      this.form = {
        nombres: '',
        apellidos: '',
        documento: '',
        telefono: '',
        email: '',
        fecha_nacimiento: '',
        estado: 'activo',
        areas: []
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
        this.personaSeleccionada = null
      }
      
      // Solo remover modal-open si no hay modales abiertos
      if (!this.showModalCrear && !this.showModalVer) {
        document.body.classList.remove('modal-open')
      }
    },
    
    onAreaChange() {
      console.log('Áreas seleccionadas:', this.form.areas)
    },
    
    getAreaNombre(areaId) {
      const area = this.areas.find(a => a.id == areaId)
      return area ? area.nombre : `Área ${areaId}`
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
    this.loadPersonas()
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

.persona-details .card {
  border: 1px solid #dee2e6;
  box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.persona-details .card-header {
  background-color: #f8f9fa;
  border-bottom: 1px solid #dee2e6;
}

.areas-list {
  max-height: 80px;
  overflow-y: auto;
}

.areas-selection {
  max-height: 300px;
  overflow-y: auto;
  border: 1px solid #e9ecef;
  border-radius: 0.25rem;
  padding: 1rem;
  background-color: #f8f9fa;
}

.selected-areas {
  max-height: 100px;
  overflow-y: auto;
}

.custom-control-label {
  font-size: 0.9rem;
  cursor: pointer;
}

.custom-control-input:checked ~ .custom-control-label::before {
  background-color: #007bff;
  border-color: #007bff;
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
    max-width: 800px;
  }
}
</style>