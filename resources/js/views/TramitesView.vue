<template>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-file-alt mr-2"></i>
            Gestión de Trámites Documentarios
          </h3>
          <div class="card-tools">
            <button type="button" class="btn btn-primary btn-sm" @click="showCreateModal">
              <i class="fas fa-plus"></i> Nuevo Trámite
            </button>
          </div>
        </div>
        
        <div class="card-body">
          <!-- Vista de Carpetas -->
          <div v-if="!carpetaSeleccionada" class="carpetas-container">
            <div class="row">
              <!-- Carpeta Sin Firma -->
              <div class="col-md-6">
                <div class="carpeta-card bg-warning" @click="abrirCarpeta('sin_firma')">
                  <div class="carpeta-icon">
                    <i class="fas fa-folder fa-5x"></i>
                  </div>
                  <h4 class="carpeta-titulo">Sin Firma</h4>
                  <p class="carpeta-descripcion">Documentos sin firma digital</p>
                  <div class="carpeta-contador">
                    <span class="badge badge-light badge-lg">{{tramitesSinFirma.length}} documentos</span>
                  </div>
                </div>
              </div>
              
              <!-- Carpeta Firmados -->
              <div class="col-md-6">
                <div class="carpeta-card bg-success" @click="abrirCarpeta('firmados')">
                  <div class="carpeta-icon">
                    <i class="fas fa-folder-open fa-5x"></i>
                  </div>
                  <h4 class="carpeta-titulo">Firmados</h4>
                  <p class="carpeta-descripcion">Documentos con firma digital</p>
                  <div class="carpeta-contador">
                    <span class="badge badge-light badge-lg">{{tramitesFirmados.length}} documentos</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Vista de Contenido de Carpeta -->
          <div v-else>
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item">
                  <a href="javascript:void(0)" @click="volverACarpetas">
                    <i class="fas fa-folder mr-1"></i>
                    Carpetas
                  </a>
                </li>
                <li class="breadcrumb-item active">
                  <i :class="carpetaSeleccionada==='sin_firma'?'fas fa-folder text-warning':'fas fa-folder-open text-success'" class="mr-1"></i>
                  {{carpetaSeleccionada==='sin_firma'?'Sin Firma':'Firmados'}}
                </li>
              </ol>
            </nav>

            <!-- Alert de Carpeta Actual -->
            <div class="alert" :class="carpetaSeleccionada==='sin_firma'?'alert-warning':'alert-success'">
              <i class="fas fa-info-circle mr-2"></i>
              <strong>Carpeta Actual:</strong> {{carpetaSeleccionada==='sin_firma'?'Sin Firma - Documentos sin firma digital':'Firmados - Documentos con firma digital'}}
            </div>

            <!-- Loading -->
            <div v-if="loading" class="text-center p-4">
              <i class="fas fa-spinner fa-spin fa-2x"></i>
              <p class="mt-2">Cargando trámites...</p>
            </div>

            <!-- Tabla de Trámites -->
            <div v-else class="table-responsive">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr>
                    <th>Número</th>
                    <th>Tipo</th>
                    <th>Asunto</th>
                    <th>Origen → Destino</th>
                    <th>Estado</th>
                    <th>Firma</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="tramite in tramitesFiltrados" :key="tramite.id">
                    <td><strong>{{tramite.numero_tramite}}</strong></td>
                    <td><span class="badge badge-secondary">{{tramite.tipo_documento.toUpperCase()}}</span></td>
                    <td>{{tramite.asunto}}</td>
                    <td>
                      <small>
                        <strong>De:</strong> {{getAreaName(tramite.area_origen)}}<br>
                        <strong>Para:</strong> {{getAreaName(tramite.area_destino)}}
                      </small>
                    </td>
                    <td><span class="badge" :class="getEstadoBadgeClass(tramite.estado)">{{tramite.estado_text}}</span></td>
                    <td class="text-center">
                      <div v-if="tramite.tiene_firma_digital" class="text-success">
                        <i class="fas fa-check-circle fa-lg"></i>
                        <small class="d-block font-weight-bold">CON FIRMA</small>
                      </div>
                      <div v-else class="text-warning">
                        <i class="fas fa-exclamation-triangle fa-lg"></i>
                        <small class="d-block font-weight-bold">SIN FIRMA</small>
                      </div>
                    </td>
                    <td>{{tramite.created_at_formatted}}</td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <button class="btn btn-info" @click="verTramite(tramite)" title="Ver detalles">
                          <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-primary" @click="descargarArchivo(tramite.id,'original')" title="Descargar">
                          <i class="fas fa-download"></i>
                        </button>
                        <button v-if="!tramite.tiene_firma_digital" class="btn btn-warning" @click="firmarDocumento(tramite)" title="Firmar">
                          <i class="fas fa-signature"></i>
                        </button>
                        <button v-if="tramite.tiene_archivo_firmado" class="btn btn-success" @click="descargarArchivo(tramite.id,'firmado')" title="Descargar firmado">
                          <i class="fas fa-file-signature"></i>
                        </button>
                        <button class="btn btn-danger" @click="eliminarTramite(tramite)" title="Eliminar">
                          <i class="fas fa-trash"></i>
                        </button>
                      </div>
                    </td>
                  </tr>
                  <tr v-if="tramitesFiltrados.length===0">
                    <td colspan="8" class="text-center">
                      <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                      <p class="text-muted">No hay documentos en esta carpeta</p>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Botón Volver -->
            <div class="mt-3">
              <button class="btn btn-secondary" @click="volverACarpetas">
                <i class="fas fa-arrow-left mr-1"></i>
                Volver a Carpetas
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Crear Trámite -->
  <div class="modal" id="tramiteModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h4 class="modal-title">
            <i class="fas fa-file-plus mr-2"></i>
            Nuevo Trámite Documentario
          </h4>
          <button type="button" class="close text-white" @click="closeModal('tramiteModal')">
            <span>&times;</span>
          </button>
        </div>
        <form @submit.prevent="crearTramite" enctype="multipart/form-data">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label for="tipo_documento">Tipo de Documento *</label>
                  <select class="form-control" id="tipo_documento" v-model="form.tipo_documento" :class="{'is-invalid':errors.tipo_documento}" required>
                    <option value="">Seleccionar tipo</option>
                    <option value="oficio">Oficio</option>
                    <option value="memorandum">Memorándum</option>
                    <option value="informe">Informe</option>
                    <option value="solicitud">Solicitud</option>
                    <option value="resolucion">Resolución</option>
                    <option value="carta">Carta</option>
                    <option value="expediente">Expediente</option>
                    <option value="otro">Otro</option>
                  </select>
                  <div v-if="errors.tipo_documento" class="invalid-feedback">{{errors.tipo_documento[0]}}</div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label for="codigo_documento">Código del Documento *</label>
                  <input type="text" class="form-control" id="codigo_documento" v-model="form.codigo_documento" :class="{'is-invalid':errors.codigo_documento}" placeholder="Ej: 001-2025" required/>
                  <small class="form-text text-muted">Código único del documento</small>
                  <div v-if="errors.codigo_documento" class="invalid-feedback">{{errors.codigo_documento[0]}}</div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label for="carpeta_destino">Carpeta de Destino *</label>
                  <select class="form-control" id="carpeta_destino" v-model="form.carpeta_destino" :class="{'is-invalid':errors.carpeta_destino}" required>
                    <option value="">Seleccionar carpeta</option>
                    <option value="sin_firma">📁 Sin Firma</option>
                    <option value="firmados">📁 Firmados</option>
                  </select>
                  <small class="form-text text-muted">Dónde se almacenará</small>
                  <div v-if="errors.carpeta_destino" class="invalid-feedback">{{errors.carpeta_destino[0]}}</div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label for="asunto">Asunto *</label>
                  <input type="text" class="form-control" id="asunto" v-model="form.asunto" :class="{'is-invalid':errors.asunto}" placeholder="Asunto del documento" required/>
                  <div v-if="errors.asunto" class="invalid-feedback">{{errors.asunto[0]}}</div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="area_origen">Área de Origen *</label>
                  <select class="form-control" id="area_origen" v-model="form.area_origen" :class="{'is-invalid':errors.area_origen}" required>
                    <option value="">Seleccionar área origen</option>
                    <optgroup v-for="(areas,piso) in areasDisponibles" :key="piso" :label="getPisoLabel(piso)">
                      <option v-for="(nombre,codigo) in areas" :key="codigo" :value="codigo">{{nombre}}</option>
                    </optgroup>
                  </select>
                  <div v-if="errors.area_origen" class="invalid-feedback">{{errors.area_origen[0]}}</div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="area_destino">Área de Destino *</label>
                  <select class="form-control" id="area_destino" v-model="form.area_destino" :class="{'is-invalid':errors.area_destino}" required>
                    <option value="">Seleccionar área destino</option>
                    <optgroup v-for="(areas,piso) in areasDisponibles" :key="piso" :label="getPisoLabel(piso)">
                      <option v-for="(nombre,codigo) in areas" :key="codigo" :value="codigo">{{nombre}}</option>
                    </optgroup>
                  </select>
                  <div v-if="errors.area_destino" class="invalid-feedback">{{errors.area_destino[0]}}</div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-12">
                <div class="form-group">
                  <label for="descripcion">Descripción</label>
                  <textarea class="form-control" id="descripcion" v-model="form.descripcion" rows="2" placeholder="Descripción (opcional)"></textarea>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-12">
                <div class="form-group">
                  <label for="archivo">Archivo PDF *</label>
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" id="archivo" ref="archivoInput" @change="onFileChange" accept=".pdf" :class="{'is-invalid':errors.archivo}" required/>
                    <label class="custom-file-label" for="archivo">{{archivoSeleccionado?archivoSeleccionado.name:'Seleccionar PDF...'}}</label>
                  </div>
                  <small class="form-text text-muted">
                    <i class="fas fa-info-circle"></i> Máximo 10MB
                  </small>
                  <div v-if="errors.archivo" class="invalid-feedback d-block">{{errors.archivo[0]}}</div>
                  <div v-if="archivoSeleccionado" class="mt-2 p-2 bg-light border rounded">
                    <div class="d-flex align-items-center justify-content-between">
                      <div class="d-flex align-items-center">
                        <i class="fas fa-file-pdf text-danger fa-2x mr-2"></i>
                        <div>
                          <strong>{{archivoSeleccionado.name}}</strong>
                          <br>
                          <span class="text-muted">{{formatFileSize(archivoSeleccionado.size)}}</span>
                        </div>
                      </div>
                      <span v-if="form.carpeta_destino==='sin_firma'" class="badge badge-warning badge-lg">
                        <i class="fas fa-folder"></i> Sin Firma
                      </span>
                      <span v-else-if="form.carpeta_destino==='firmados'" class="badge badge-success badge-lg">
                        <i class="fas fa-folder-open"></i> Firmados
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeModal('tramiteModal')">
              <i class="fas fa-times"></i> Cancelar
            </button>
            <button type="submit" class="btn btn-primary" :disabled="saving">
              <i v-if="saving" class="fas fa-spinner fa-spin"></i>
              <i v-else class="fas fa-save"></i>
              {{saving?'Creando...':'Crear Trámite'}}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Ver Trámite -->
  <div class="modal" id="verTramiteModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-info text-white">
          <h4 class="modal-title">
            <i class="fas fa-file-alt mr-2"></i>
            Trámite: {{tramiteSeleccionado?.numero_tramite}}
          </h4>
          <button type="button" class="close text-white" @click="closeVerModal">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body" v-if="tramiteSeleccionado">
          <div class="row">
            <div class="col-md-6">
              <h5><i class="fas fa-info-circle"></i> Información</h5>
              <table class="table table-sm table-bordered">
                <tbody>
                  <tr>
                    <td><strong>Número:</strong></td>
                    <td>{{tramiteSeleccionado.numero_tramite}}</td>
                  </tr>
                  <tr>
                    <td><strong>Tipo:</strong></td>
                    <td><span class="badge badge-secondary">{{tramiteSeleccionado.tipo_documento.toUpperCase()}}</span></td>
                  </tr>
                  <tr>
                    <td><strong>Asunto:</strong></td>
                    <td>{{tramiteSeleccionado.asunto}}</td>
                  </tr>
                  <tr>
                    <td><strong>Estado:</strong></td>
                    <td><span class="badge" :class="getEstadoBadgeClass(tramiteSeleccionado.estado)">{{tramiteSeleccionado.estado_text}}</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="col-md-6">
              <h5><i class="fas fa-signature"></i> Firma Digital</h5>
              <div class="text-center p-3 border rounded" :class="tramiteSeleccionado.tiene_firma_digital?'bg-light-success':'bg-light-warning'">
                <div v-if="tramiteSeleccionado.tiene_firma_digital" class="text-success">
                  <i class="fas fa-check-circle fa-3x mb-2"></i>
                  <h6 class="font-weight-bold">FIRMADO</h6>
                  <span class="badge badge-success">
                    <i class="fas fa-folder-open"></i> Firmados
                  </span>
                </div>
                <div v-else class="text-warning">
                  <i class="fas fa-exclamation-triangle fa-3x mb-2"></i>
                  <h6 class="font-weight-bold">SIN FIRMA</h6>
                  <span class="badge badge-warning">
                    <i class="fas fa-folder"></i> Sin Firma
                  </span>
                  <br>
                  <button class="btn btn-warning btn-sm mt-2" @click="firmarDocumento(tramiteSeleccionado)">
                    <i class="fas fa-signature"></i> Firmar
                  </button>
                </div>
              </div>
            </div>
          </div>
          <div class="row mt-3">
            <div class="col-12">
              <h5><i class="fas fa-route"></i> Trazabilidad</h5>
              <table class="table table-sm table-bordered">
                <tbody>
                  <tr>
                    <td><strong>Origen:</strong></td>
                    <td><i class="fas fa-building text-primary"></i> {{getAreaName(tramiteSeleccionado.area_origen)}}</td>
                  </tr>
                  <tr>
                    <td><strong>Destino:</strong></td>
                    <td><i class="fas fa-building text-success"></i> {{getAreaName(tramiteSeleccionado.area_destino)}}</td>
                  </tr>
                  <tr>
                    <td><strong>Creado por:</strong></td>
                    <td><i class="fas fa-user"></i> {{tramiteSeleccionado.usuario_creador}}</td>
                  </tr>
                  <tr>
                    <td><strong>Fecha:</strong></td>
                    <td><i class="fas fa-calendar"></i> {{tramiteSeleccionado.created_at_formatted}}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" @click="closeVerModal">
            <i class="fas fa-times"></i> Cerrar
          </button>
          <button class="btn btn-primary" @click="descargarArchivo(tramiteSeleccionado.id,'original')">
            <i class="fas fa-download"></i> Descargar Original
          </button>
          <button v-if="tramiteSeleccionado?.tiene_archivo_firmado" class="btn btn-success" @click="descargarArchivo(tramiteSeleccionado.id,'firmado')">
            <i class="fas fa-file-signature"></i> Descargar Firmado
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name:"TramitesView",
  data() {
    return {
      tramites:[],
      loading:false,
      saving:false,
      tramiteSeleccionado:null,
      archivoSeleccionado:null,
      carpetaSeleccionada:null,
      form:{
        tipo_documento:'',
        codigo_documento:'',
        carpeta_destino:'',
        asunto:'',
        descripcion:'',
        area_origen:'',
        area_destino:'',
        archivo:null
      },
      errors:{},
      areasDisponibles:{
        primer_piso:{
          agencia_agraria_maynas:'Agencia Agraria Maynas',
          administracion:'Administración',
          tesoreria:'Tesorería',
          recursos_humanos:'Recursos Humanos',
          contabilidad:'Contabilidad',
          almacen:'Almacén',
          logistica:'Logística',
          abastecimiento:'Abastecimiento',
          mesa_partes:'Mesa de Partes'
        },
        segundo_piso:{
          gerencia:'Gerencia',
          asesoria_juridica:'Asesoría Jurídica',
          direccion_estadistica:'Dirección de Estadística e Información Agraria',
          patrimonio:'Patrimonio',
          secretaria:'Secretaría',
          proyecto_arroz_maiz:'Proyecto Arroz y Maíz',
          imagen_institucional:'Imagen Institucional',
          auditorio_gerencia:'Auditorio de Gerencia'
        },
        tercer_piso:{
          procrea:'PROCREA',
          direccion_promocion:'Dirección de Promoción Agraria',
          ard:'ARD',
          oficina_planeamiento:'Oficina de Planeamiento y Presupuesto',
          auditorio_principal:'Auditorio Principal',
          departamento_informatica:'Departamento de Informática'
        },
        cuarto_piso:{
          oficina_archivo:'Oficina de Archivo de DISAFILPA',
          comunidades_nativas:'Comunidades Nativas',
          proyecto_titulacion:'Proyecto de Titulación',
          proyecto_ptrt3:'Proyecto PTRT3',
          archivo_procrea:'Archivo de PROCREA'
        },
        quinto_piso:{
          disafilpa:'DISAFILPA'
        }
      }
    }
  },
  computed:{
    tramitesSinFirma() {
      return this.tramites.filter(t=>!t.tiene_firma_digital)
    },
    tramitesFirmados() {
      return this.tramites.filter(t=>t.tiene_firma_digital)
    },
    tramitesFiltrados() {
      if(this.carpetaSeleccionada==='sin_firma') {
        return this.tramitesSinFirma
      } else if(this.carpetaSeleccionada==='firmados') {
        return this.tramitesFirmados
      }
      return this.tramites
    }
  },
  methods:{
    abrirCarpeta(carpeta) {
      this.carpetaSeleccionada=carpeta
    },
    volverACarpetas() {
      this.carpetaSeleccionada=null
    },
    async loadTramites() {
      this.loading=true
      try {
        const response=await axios.get('/api/tramites')
        this.tramites=response.data.data
      } catch(error) {
        console.error('Error:',error)
        this.showToast('Error al cargar trámites','error')
      } finally {
        this.loading=false
      }
    },
    showCreateModal() {
      this.resetForm()
      this.showModal('tramiteModal')
    },
    verTramite(tramite) {
      this.tramiteSeleccionado=tramite
      this.showModal('verTramiteModal')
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
        this.form.archivo=file
      }
    },
    async crearTramite() {
      this.saving=true
      this.errors={}
      try {
        const formData=new FormData()
        formData.append('tipo_documento',this.form.tipo_documento)
        formData.append('codigo_documento',this.form.codigo_documento)
        formData.append('carpeta_destino',this.form.carpeta_destino)
        formData.append('asunto',this.form.asunto)
        formData.append('descripcion',this.form.descripcion)
        formData.append('area_origen',this.form.area_origen)
        formData.append('area_destino',this.form.area_destino)
        formData.append('archivo',this.form.archivo)
        const response=await axios.post('/api/tramites',formData,{
          headers:{'Content-Type':'multipart/form-data'}
        })
        if(response.data.success) {
          this.closeModal('tramiteModal')
          this.loadTramites()
          this.showToast(response.data.message,'success')
        }
      } catch(error) {
        if(error.response?.status===422) {
          this.errors=error.response.data.errors
          this.showToast('Corrija los errores','error')
        } else {
          this.showToast(error.response?.data?.message||'Error','error')
        }
      } finally {
        this.saving=false
      }
    },
    async firmarDocumento(tramite) {
      if(confirm(`¿Firmar "${tramite.asunto}"?\n\nSe moverá a carpeta Firmados.`)) {
        try {
          const response=await axios.post(`/api/tramites/${tramite.id}/firmar`)
          if(response.data.success) {
            this.loadTramites()
            this.showToast(response.data.message,'success')
            this.closeVerModal()
          }
        } catch(error) {
          this.showToast(error.response?.data?.message||'Error','error')
        }
      }
    },
    async descargarArchivo(id,tipo='original') {
      try {
        const response=await axios.get(`/api/tramites/${id}/descargar/${tipo}`,{responseType:'blob'})
        const url=window.URL.createObjectURL(new Blob([response.data]))
        const link=document.createElement('a')
        link.href=url
        const contentDisposition=response.headers['content-disposition']
        let fileName=`tramite_${id}_${tipo}.pdf`
        if(contentDisposition) {
          const fileNameMatch=contentDisposition.match(/filename="?(.+)"?/)
          if(fileNameMatch)fileName=fileNameMatch[1]
        }
        link.download=fileName
        document.body.appendChild(link)
        link.click()
        document.body.removeChild(link)
        window.URL.revokeObjectURL(url)
        this.showToast('Descargado','success')
      } catch(error) {
        this.showToast('Error al descargar','error')
      }
    },
    async eliminarTramite(tramite) {
      if(confirm(`¿Eliminar "${tramite.numero_tramite}"?`)) {
        try {
          const response=await axios.delete(`/api/tramites/${tramite.id}`)
          if(response.data.success) {
            this.loadTramites()
            this.showToast('Eliminado','success')
          }
        } catch(error) {
          this.showToast('Error','error')
        }
      }
    },
    resetForm() {
      this.form={
        tipo_documento:'',
        codigo_documento:'',
        carpeta_destino:'',
        asunto:'',
        descripcion:'',
        area_origen:'',
        area_destino:'',
        archivo:null
      }
      this.archivoSeleccionado=null
      this.errors={}
      if(this.$refs.archivoInput) {
        this.$refs.archivoInput.value=''
      }
    },
    showModal(modalId) {
      const modal=document.getElementById(modalId)
      modal.style.display='block'
      document.body.classList.add('modal-open')
      const backdrop=document.createElement('div')
      backdrop.className='modal-backdrop fade show'
      backdrop.id=modalId+'-backdrop'
      document.body.appendChild(backdrop)
    },
    closeModal(modalId='tramiteModal') {
      const modal=document.getElementById(modalId)
      modal.style.display='none'
      document.body.classList.remove('modal-open')
      const backdrop=document.getElementById(modalId+'-backdrop')
      if(backdrop)backdrop.remove()
      if(modalId==='tramiteModal')this.resetForm()
    },
    closeVerModal() {
      this.closeModal('verTramiteModal')
      this.tramiteSeleccionado=null
    },
    getEstadoBadgeClass(estado) {
      const classes={
        'pendiente':'badge-warning',
        'en_proceso':'badge-info',
        'firmado':'badge-success',
        'finalizado':'badge-primary',
        'rechazado':'badge-danger'
      }
      return classes[estado]||'badge-secondary'
    },
    getPisoLabel(piso) {
      const labels={
        'primer_piso':'Primer Piso',
        'segundo_piso':'Segundo Piso',
        'tercer_piso':'Tercer Piso',
        'cuarto_piso':'Cuarto Piso',
        'quinto_piso':'Quinto Piso'
      }
      return labels[piso]||piso
    },
    getAreaName(codigo) {
      for(const piso in this.areasDisponibles) {
        if(this.areasDisponibles[piso][codigo]) {
          return this.areasDisponibles[piso][codigo]
        }
      }
      return codigo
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
        'info':'alert-info',
        'warning':'alert-warning'
      }[type]||'alert-info'
      const icon={
        'success':'fa-check-circle',
        'error':'fa-exclamation-circle',
        'info':'fa-info-circle',
        'warning':'fa-exclamation-triangle'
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
    this.loadTramites()
  }
}
</script>

<style scoped>
.carpetas-container{padding:40px 20px;}
.carpeta-card{background:linear-gradient(135deg,rgba(255,255,255,0.1),rgba(255,255,255,0.3));border-radius:15px;padding:40px;text-align:center;cursor:pointer;transition:all 0.3s ease;box-shadow:0 4px 15px rgba(0,0,0,0.1);height:300px;display:flex;flex-direction:column;justify-content:center;align-items:center;}
.carpeta-card:hover{transform:translateY(-10px);box-shadow:0 8px 25px rgba(0,0,0,0.2);}
.carpeta-card.bg-warning{background:linear-gradient(135deg,#ffc107,#ffeb3b);color:#333;}
.carpeta-card.bg-success{background:linear-gradient(135deg,#28a745,#20c997);color:#fff;}
.carpeta-icon{margin-bottom:20px;opacity:0.9;}
.carpeta-icon i{transition:all 0.3s ease;}
.carpeta-card:hover .carpeta-icon i{transform:scale(1.1);}
.carpeta-titulo{font-size:28px;font-weight:bold;margin-bottom:10px;}
.carpeta-descripcion{font-size:14px;margin-bottom:20px;opacity:0.9;}
.carpeta-contador .badge-lg{font-size:16px;padding:10px 20px;}
.breadcrumb{background-color:#f8f9fa;border-radius:5px;padding:10px 15px;}
.breadcrumb-item a{color:#007bff;text-decoration:none;}
.breadcrumb-item a:hover{text-decoration:underline;}
.breadcrumb-item.active{color:#6c757d;}
.modal{display:none;position:fixed;z-index:1050;left:0;top:0;width:100%;height:100%;overflow-y:auto;}
.modal-backdrop{position:fixed;top:0;left:0;z-index:1040;width:100vw;height:100vh;background-color:rgba(0,0,0,0.5);}
.modal-dialog{margin:30px auto;max-width:90%;}
.modal-content{background-color:#fff;border-radius:8px;box-shadow:0 5px 15px rgba(0,0,0,0.5);}
.modal-header{padding:15px 20px;border-bottom:1px solid #e9ecef;display:flex;justify-content:space-between;align-items:center;border-radius:8px 8px 0 0;}
.modal-body{padding:20px;max-height:70vh;overflow-y:auto;}
.modal-footer{padding:15px 20px;border-top:1px solid #e9ecef;display:flex;justify-content:flex-end;gap:10px;}
.close{background:none;border:none;font-size:28px;cursor:pointer;opacity:0.8;}
.close:hover{opacity:1;}
.table th{background-color:#f8f9fa;font-weight:600;}
.table-hover tbody tr:hover{background-color:#f5f5f5;}
.badge{font-size:0.75em;padding:0.35em 0.6em;}
.badge-lg{font-size:0.9em;padding:0.5em 0.8em;}
.btn-group-sm>.btn{padding:0.25rem 0.5rem;font-size:0.875rem;}
.custom-file-label::after{content:"Buscar";}
.bg-light-success{background-color:#d4edda;}
.bg-light-warning{background-color:#fff3cd;}
@keyframes slideIn{from{transform:translateX(100%);opacity:0;}to{transform:translateX(0);opacity:1;}}
.modal-xl{max-width:1200px;}
@media(max-width:768px){.modal-dialog{max-width:95%;margin:10px auto;}.table-responsive{font-size:0.85rem;}.carpeta-card{height:250px;padding:30px;}.carpeta-titulo{font-size:22px;}.carpeta-icon i{font-size:3em!important;}}
</style>