<template>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-file-text mr-2"></i>
            Gestión de Tipos de Documentos
          </h3>
          <div class="card-tools">
            <button type="button" class="btn btn-primary btn-sm" @click="showCreateModal">
              <i class="fas fa-plus"></i> Nuevo Tipo
            </button>
          </div>
        </div>
        
        <div class="card-body">
          <div v-if="loading" class="text-center p-4">
            <i class="fas fa-spinner fa-spin fa-2x"></i>
            <p class="mt-2">Cargando tipos de documentos...</p>
          </div>
          
          <div v-else class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>Código</th>
                  <th>Nombre</th>
                  <th>Categoría</th>
                  <th>PDF</th>
                  <th>Firma Digital</th>
                  <th>Estado</th>
                  <th>Fecha Creación</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="tipo in tiposDocumento" :key="tipo.id">
                  <td><strong>{{tipo.codigo}}</strong></td>
                  <td>
                    <div>
                      <strong>{{tipo.nombre}}</strong>
                      <br>
                      <small class="text-muted" v-if="tipo.descripcion">{{tipo.descripcion}}</small>
                    </div>
                  </td>
                  <td>
                    <span class="badge" :class="getCategoriaBadgeClass(tipo.categoria)">
                      {{getCategoriaLabel(tipo.categoria)}}
                    </span>
                  </td>
                  <td class="text-center">
                    <div v-if="tipo.archivo_pdf">
                      <i class="fas fa-file-pdf text-danger fa-lg"></i>
                      <br>
                      <small class="text-muted">PDF adjunto</small>
                    </div>
                    <div v-else class="text-muted">
                      <i class="fas fa-file fa-lg"></i>
                      <br>
                      <small>Sin PDF</small>
                    </div>
                  </td>
                  <td class="text-center">
                    <div v-if="tipo.tiene_firma_digital" class="text-success">
                      <i class="fas fa-check-circle fa-lg"></i>
                      <br>
                      <small class="font-weight-bold">FIRMADO</small>
                    </div>
                    <div v-else class="text-warning">
                      <i class="fas fa-exclamation-triangle fa-lg"></i>
                      <br>
                      <small class="font-weight-bold">SIN FIRMA</small>
                    </div>
                  </td>
                  <td>
                    <span class="badge" :class="tipo.activo?'badge-success':'badge-danger'">
                      {{tipo.activo?'Activo':'Inactivo'}}
                    </span>
                  </td>
                  <td>{{formatFecha(tipo.created_at)}}</td>
                  <td>
                    <div class="btn-group btn-group-sm" role="group">
                      <button class="btn btn-info" @click="verTipoDocumento(tipo)" title="Ver detalles">
                        <i class="fas fa-eye"></i>
                      </button>
                      <button v-if="tipo.archivo_pdf" class="btn btn-primary" @click="descargarPDF(tipo)" title="Descargar PDF">
                        <i class="fas fa-download"></i>
                      </button>
                      <button v-if="tipo.archivo_pdf && !tipo.tiene_firma_digital" class="btn btn-warning" @click="firmarDocumento(tipo)" title="Firmar">
                        <i class="fas fa-signature"></i>
                      </button>
                      <button class="btn btn-secondary" @click="editarTipoDocumento(tipo)" title="Editar">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-danger" @click="eliminarTipoDocumento(tipo)" title="Eliminar">
                        <i class="fas fa-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>
                <tr v-if="tiposDocumento.length===0">
                  <td colspan="8" class="text-center">No hay tipos de documentos registrados</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Crear/Editar -->
  <div class="modal" id="tipoDocumentoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h4 class="modal-title">
            <i class="fas fa-file-plus mr-2"></i>
            {{editMode?'Editar Tipo de Documento':'Nuevo Tipo de Documento'}}
          </h4>
          <button type="button" class="close text-white" @click="closeModal('tipoDocumentoModal')">
            <span>&times;</span>
          </button>
        </div>
        
        <form @submit.prevent="guardarTipoDocumento" enctype="multipart/form-data">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="codigo">Código *</label>
                  <input type="text" class="form-control" id="codigo" v-model="form.codigo" :class="{'is-invalid':errors.codigo}" placeholder="Ej: oficio" :disabled="editMode" required/>
                  <small class="text-muted">Solo letras minúsculas y guiones</small>
                  <div v-if="errors.codigo" class="invalid-feedback">{{errors.codigo[0]}}</div>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label for="nombre">Nombre *</label>
                  <input type="text" class="form-control" id="nombre" v-model="form.nombre" :class="{'is-invalid':errors.nombre}" placeholder="Nombre del tipo" required/>
                  <div v-if="errors.nombre" class="invalid-feedback">{{errors.nombre[0]}}</div>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="categoria">Categoría *</label>
                  <select class="form-control" id="categoria" v-model="form.categoria" :class="{'is-invalid':errors.categoria}" required>
                    <option value="">Seleccionar categoría</option>
                    <option value="administrativo">Administrativo</option>
                    <option value="legal">Legal</option>
                    <option value="tecnico">Técnico</option>
                    <option value="financiero">Financiero</option>
                    <option value="personal">Personal</option>
                    <option value="comunicacion">Comunicación</option>
                    <option value="otro">Otro</option>
                  </select>
                  <div v-if="errors.categoria" class="invalid-feedback">{{errors.categoria[0]}}</div>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label for="activo">Estado *</label>
                  <select class="form-control" id="activo" v-model="form.activo" required>
                    <option :value="true">Activo</option>
                    <option :value="false">Inactivo</option>
                  </select>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-12">
                <div class="form-group">
                  <label for="descripcion">Descripción</label>
                  <textarea class="form-control" id="descripcion" v-model="form.descripcion" rows="2" placeholder="Descripción del tipo"></textarea>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-12">
                <div class="form-group">
                  <label for="archivo_pdf">Archivo PDF</label>
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" id="archivo_pdf" ref="archivoInput" @change="onFileChange" accept=".pdf" :class="{'is-invalid':errors.archivo_pdf}"/>
                    <label class="custom-file-label" for="archivo_pdf">
                      {{archivoSeleccionado?archivoSeleccionado.name:'Seleccionar PDF...'}}
                    </label>
                  </div>
                  <small class="form-text text-muted">
                    <i class="fas fa-info-circle"></i> Archivo PDF del tipo de documento (máximo 10MB)
                  </small>
                  <div v-if="errors.archivo_pdf" class="invalid-feedback d-block">{{errors.archivo_pdf[0]}}</div>
                  
                  <div v-if="archivoSeleccionado" class="mt-2 p-2 bg-light border rounded">
                    <div class="d-flex align-items-center">
                      <i class="fas fa-file-pdf text-danger fa-2x mr-2"></i>
                      <div>
                        <strong>{{archivoSeleccionado.name}}</strong>
                        <br>
                        <span class="text-muted">{{formatFileSize(archivoSeleccionado.size)}}</span>
                      </div>
                    </div>
                  </div>
                  
                  <div v-if="editMode && tipoDocumentoSeleccionado?.archivo_pdf && !archivoSeleccionado" class="mt-2 p-2 bg-light border rounded">
                    <div class="d-flex align-items-center justify-content-between">
                      <div class="d-flex align-items-center">
                        <i class="fas fa-file-pdf text-danger fa-2x mr-2"></i>
                        <div>
                          <strong>PDF actual adjunto</strong>
                          <br>
                          <small class="text-success"><i class="fas fa-check"></i> Documento cargado</small>
                        </div>
                      </div>
                      <button type="button" class="btn btn-sm btn-danger" @click="eliminarPDFActual">
                        <i class="fas fa-trash"></i> Eliminar
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeModal('tipoDocumentoModal')">
              <i class="fas fa-times"></i> Cancelar
            </button>
            <button type="submit" class="btn btn-primary" :disabled="saving">
              <i v-if="saving" class="fas fa-spinner fa-spin"></i>
              <i v-else class="fas fa-save"></i>
              {{saving?(editMode?'Actualizando...':'Creando...'):(editMode?'Actualizar':'Crear')}}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Ver -->
  <div class="modal" id="verTipoDocumentoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-info text-white">
          <h4 class="modal-title">
            <i class="fas fa-file-text mr-2"></i>
            Detalles del Tipo de Documento
          </h4>
          <button type="button" class="close text-white" @click="closeModal('verTipoDocumentoModal')">
            <span>&times;</span>
          </button>
        </div>
        
        <div class="modal-body" v-if="tipoDocumentoSeleccionado">
          <div class="row">
            <div class="col-md-6">
              <h5><i class="fas fa-info-circle"></i> Información General</h5>
              <table class="table table-sm table-bordered">
                <tbody>
                  <tr>
                    <td><strong>Código:</strong></td>
                    <td>{{tipoDocumentoSeleccionado.codigo}}</td>
                  </tr>
                  <tr>
                    <td><strong>Nombre:</strong></td>
                    <td>{{tipoDocumentoSeleccionado.nombre}}</td>
                  </tr>
                  <tr>
                    <td><strong>Categoría:</strong></td>
                    <td>
                      <span class="badge" :class="getCategoriaBadgeClass(tipoDocumentoSeleccionado.categoria)">
                        {{getCategoriaLabel(tipoDocumentoSeleccionado.categoria)}}
                      </span>
                    </td>
                  </tr>
                  <tr>
                    <td><strong>Estado:</strong></td>
                    <td>
                      <span class="badge" :class="tipoDocumentoSeleccionado.activo?'badge-success':'badge-danger'">
                        {{tipoDocumentoSeleccionado.activo?'Activo':'Inactivo'}}
                      </span>
                    </td>
                  </tr>
                  <tr v-if="tipoDocumentoSeleccionado.descripcion">
                    <td><strong>Descripción:</strong></td>
                    <td>{{tipoDocumentoSeleccionado.descripcion}}</td>
                  </tr>
                </tbody>
              </table>
            </div>
            
            <div class="col-md-6">
              <h5><i class="fas fa-file-pdf"></i> Documento PDF</h5>
              <div class="text-center p-3 border rounded" :class="tipoDocumentoSeleccionado.archivo_pdf?'bg-light-success':'bg-light-warning'">
                <div v-if="tipoDocumentoSeleccionado.archivo_pdf">
                  <i class="fas fa-file-pdf text-danger fa-3x mb-2"></i>
                  <h6 class="font-weight-bold">PDF ADJUNTO</h6>
                  <div v-if="tipoDocumentoSeleccionado.tiene_firma_digital" class="mt-2">
                    <span class="badge badge-success">
                      <i class="fas fa-check-circle"></i> Con Firma Digital
                    </span>
                  </div>
                  <div v-else class="mt-2">
                    <span class="badge badge-warning">
                      <i class="fas fa-exclamation-triangle"></i> Sin Firma Digital
                    </span>
                  </div>
                  <button class="btn btn-primary btn-sm mt-2" @click="descargarPDF(tipoDocumentoSeleccionado)">
                    <i class="fas fa-download"></i> Descargar
                  </button>
                </div>
                <div v-else>
                  <i class="fas fa-file fa-3x mb-2 text-muted"></i>
                  <h6 class="font-weight-bold">SIN PDF</h6>
                  <small class="text-muted">No hay archivo adjunto</small>
                </div>
              </div>
            </div>
          </div>
          
          <div class="row mt-3">
            <div class="col-12">
              <h5><i class="fas fa-clock"></i> Información del Sistema</h5>
              <table class="table table-sm table-bordered">
                <tbody>
                  <tr>
                    <td><strong>Fecha de Creación:</strong></td>
                    <td>{{formatFecha(tipoDocumentoSeleccionado.created_at)}}</td>
                  </tr>
                  <tr v-if="tipoDocumentoSeleccionado.updated_at">
                    <td><strong>Última Actualización:</strong></td>
                    <td>{{formatFecha(tipoDocumentoSeleccionado.updated_at)}}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" @click="closeModal('verTipoDocumentoModal')">
            <i class="fas fa-times"></i> Cerrar
          </button>
          <button class="btn btn-warning" @click="editarTipoDocumento(tipoDocumentoSeleccionado)">
            <i class="fas fa-edit"></i> Editar
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name:"TiposDocumentoView",
  data() {
    return {
      tiposDocumento:[],
      loading:false,
      saving:false,
      editMode:false,
      tipoDocumentoSeleccionado:null,
      archivoSeleccionado:null,
      eliminarPDFFlag:false,
      form:{
        codigo:'',
        nombre:'',
        categoria:'',
        descripcion:'',
        activo:true,
        archivo_pdf:null
      },
      errors:{}
    }
  },
  methods:{
    async loadTiposDocumento() {
      this.loading=true
      try {
        const response=await axios.get('/api/tipos-documento')
        this.tiposDocumento=response.data.data
      } catch(error) {
        console.error('Error:',error)
        this.showToast('Error al cargar tipos','error')
      } finally {
        this.loading=false
      }
    },
    
    showCreateModal() {
      this.editMode=false
      this.resetForm()
      this.showModal('tipoDocumentoModal')
    },
    
    verTipoDocumento(tipo) {
      this.tipoDocumentoSeleccionado=tipo
      this.closeModal('tipoDocumentoModal')
      this.showModal('verTipoDocumentoModal')
    },
    
    editarTipoDocumento(tipo) {
      this.editMode=true
      this.tipoDocumentoSeleccionado=tipo
      this.form={
        codigo:tipo.codigo,
        nombre:tipo.nombre,
        categoria:tipo.categoria,
        descripcion:tipo.descripcion||'',
        activo:tipo.activo,
        archivo_pdf:null
      }
      this.archivoSeleccionado=null
      this.eliminarPDFFlag=false
      this.closeModal('verTipoDocumentoModal')
      this.showModal('tipoDocumentoModal')
    },
    
    onFileChange(event) {
      const file=event.target.files[0]
      if(file) {
        if(file.type!=='application/pdf') {
          this.showToast('Solo archivos PDF','error')
          this.$refs.archivoInput.value=''
          return
        }
        if(file.size>10*1024*1024) {
          this.showToast('Máximo 10MB','error')
          this.$refs.archivoInput.value=''
          return
        }
        this.archivoSeleccionado=file
        this.form.archivo_pdf=file
      }
    },
    
    eliminarPDFActual() {
      if(confirm('¿Eliminar el PDF actual?')) {
        this.eliminarPDFFlag=true
        this.showToast('PDF se eliminará al guardar','info')
      }
    },
    
    async guardarTipoDocumento() {
      this.saving=true
      this.errors={}
      try {
        const formData=new FormData()
        formData.append('codigo',this.form.codigo)
        formData.append('nombre',this.form.nombre)
        formData.append('categoria',this.form.categoria)
        formData.append('descripcion',this.form.descripcion)
        formData.append('activo',this.form.activo?'1':'0')
        
        if(this.form.archivo_pdf) {
          formData.append('archivo_pdf',this.form.archivo_pdf)
        }
        
        if(this.editMode && this.eliminarPDFFlag) {
          formData.append('eliminar_pdf','1')
        }
        
        let response
        if(this.editMode) {
          formData.append('_method','PUT')
          response=await axios.post(`/api/tipos-documento/${this.tipoDocumentoSeleccionado.id}`,formData,{
            headers:{'Content-Type':'multipart/form-data'}
          })
        } else {
          response=await axios.post('/api/tipos-documento',formData,{
            headers:{'Content-Type':'multipart/form-data'}
          })
        }
        
        if(response.data.success) {
          this.closeModal('tipoDocumentoModal')
          this.loadTiposDocumento()
          this.showToast(`Tipo ${this.editMode?'actualizado':'creado'} exitosamente`,'success')
        }
      } catch(error) {
        if(error.response?.status===422) {
          this.errors=error.response.data.errors
        } else {
          this.showToast('Error al guardar','error')
        }
      } finally {
        this.saving=false
      }
    },
    
    async firmarDocumento(tipo) {
      if(confirm(`¿Firmar digitalmente el documento "${tipo.nombre}"?`)) {
        try {
          const response=await axios.post(`/api/tipos-documento/${tipo.id}/firmar`)
          if(response.data.success) {
            this.loadTiposDocumento()
            this.showToast('Documento firmado exitosamente','success')
          }
        } catch(error) {
          this.showToast(error.response?.data?.message||'Error al firmar','error')
        }
      }
    },
    
    async descargarPDF(tipo) {
      try {
        const response=await axios.get(`/api/tipos-documento/${tipo.id}/descargar-pdf`,{responseType:'blob'})
        const url=window.URL.createObjectURL(new Blob([response.data]))
        const link=document.createElement('a')
        link.href=url
        link.download=`${tipo.codigo}_${tipo.nombre}.pdf`
        document.body.appendChild(link)
        link.click()
        document.body.removeChild(link)
        window.URL.revokeObjectURL(url)
        this.showToast('Descargado','success')
      } catch(error) {
        this.showToast('Error al descargar','error')
      }
    },
    
    async eliminarTipoDocumento(tipo) {
      if(confirm(`¿Eliminar "${tipo.nombre}"?\n\nEsta acción no se puede deshacer.`)) {
        try {
          const response=await axios.delete(`/api/tipos-documento/${tipo.id}`)
          if(response.data.success) {
            this.loadTiposDocumento()
            this.showToast('Eliminado exitosamente','success')
          }
        } catch(error) {
          this.showToast(error.response?.data?.message||'Error','error')
        }
      }
    },
    
    resetForm() {
      this.form={
        codigo:'',
        nombre:'',
        categoria:'',
        descripcion:'',
        activo:true,
        archivo_pdf:null
      }
      this.errors={}
      this.archivoSeleccionado=null
      this.eliminarPDFFlag=false
      this.tipoDocumentoSeleccionado=null
      if(this.$refs.archivoInput) {
        this.$refs.archivoInput.value=''
      }
    },
    
    showModal(modalId) {
      document.getElementById(modalId).style.display='block'
      document.body.classList.add('modal-open')
      const backdrop=document.createElement('div')
      backdrop.className='modal-backdrop fade show'
      backdrop.id=modalId+'-backdrop'
      document.body.appendChild(backdrop)
    },
    
    closeModal(modalId) {
      document.getElementById(modalId).style.display='none'
      document.body.classList.remove('modal-open')
      const backdrop=document.getElementById(modalId+'-backdrop')
      if(backdrop)backdrop.remove()
      if(modalId==='tipoDocumentoModal') {
        this.resetForm()
      }
      if(modalId==='verTipoDocumentoModal') {
        this.tipoDocumentoSeleccionado=null
      }
    },
    
    getCategoriaLabel(categoria) {
      const labels={
        'administrativo':'Administrativo',
        'legal':'Legal',
        'tecnico':'Técnico',
        'financiero':'Financiero',
        'personal':'Personal',
        'comunicacion':'Comunicación',
        'otro':'Otro'
      }
      return labels[categoria]||categoria
    },
    
    getCategoriaBadgeClass(categoria) {
      const classes={
        'administrativo':'badge-primary',
        'legal':'badge-danger',
        'tecnico':'badge-info',
        'financiero':'badge-success',
        'personal':'badge-warning',
        'comunicacion':'badge-secondary',
        'otro':'badge-dark'
      }
      return classes[categoria]||'badge-secondary'
    },
    
    formatFecha(fecha) {
      if(!fecha)return 'N/A'
      const date=new Date(fecha)
      const dia=String(date.getDate()).padStart(2,'0')
      const mes=String(date.getMonth()+1).padStart(2,'0')
      const anio=date.getFullYear()
      const horas=String(date.getHours()).padStart(2,'0')
      const minutos=String(date.getMinutes()).padStart(2,'0')
      return `${dia}/${mes}/${anio} ${horas}:${minutos}`
    },
    
    formatFileSize(bytes) {
      if(bytes===0)return '0 Bytes'
      const k=1024
      const sizes=['Bytes','KB','MB','GB']
      const i=Math.floor(Math.log(bytes)/Math.log(k))
      return parseFloat((bytes/Math.pow(k,i)).toFixed(2))+' '+sizes[i]
    },
    
    showToast(message,type='info') {
      const toastClass={
        'success':'alert-success',
        'error':'alert-danger',
        'info':'alert-info'
      }[type]||'alert-info'
      const icon={
        'success':'fa-check-circle',
        'error':'fa-exclamation-circle',
        'info':'fa-info-circle'
      }[type]||'fa-info-circle'
      const toast=document.createElement('div')
      toast.className=`alert ${toastClass} position-fixed shadow-lg`
      toast.style.cssText='top:20px;right:20px;z-index:9999;min-width:350px;animation:slideIn 0.3s;'
      toast.innerHTML=`
        <div class="d-flex align-items-center">
          <i class="fas ${icon} fa-lg mr-2"></i>
          <span>${message}</span>
          <button type="button" class="close ml-auto" onclick="this.parentElement.parentElement.remove()">
            <span>&times;</span>
          </button>
        </div>
      `
      document.body.appendChild(toast)
      setTimeout(()=>toast.remove(),5000)
    }
  },
  mounted() {
    this.loadTiposDocumento()
  }
}
</script>

<style scoped>
.modal{display:none;position:fixed;z-index:1050;left:0;top:0;width:100%;height:100%;overflow-y:auto;}
.modal-backdrop{position:fixed;top:0;left:0;z-index:1040;width:100vw;height:100vh;background-color:rgba(0,0,0,0.5);}
.modal-dialog{margin:30px auto;}
.modal-content{background-color:#fff;border-radius:8px;box-shadow:0 5px 15px rgba(0,0,0,0.5);}
.modal-header{padding:15px 20px;border-bottom:1px solid #e9ecef;display:flex;justify-content:space-between;align-items:center;border-radius:8px 8px 0 0;}
.modal-body{padding:20px;max-height:70vh;overflow-y:auto;}
.modal-footer{padding:15px 20px;border-top:1px solid #e9ecef;display:flex;justify-content:flex-end;gap:10px;}
.close{background:none;border:none;font-size:28px;cursor:pointer;opacity:0.8;}
.close:hover{opacity:1;}
.table th{background-color:#f8f9fa;}
.badge{font-size:0.75em;}
.btn-group-sm>.btn{padding:0.25rem 0.5rem;font-size:0.875rem;}
.custom-file-label::after{content:"Buscar";}
.bg-light-success{background-color:#d4edda;}
.bg-light-warning{background-color:#fff3cd;}
@keyframes slideIn{from{transform:translateX(100%);opacity:0;}to{transform:translateX(0);opacity:1;}}
</style>