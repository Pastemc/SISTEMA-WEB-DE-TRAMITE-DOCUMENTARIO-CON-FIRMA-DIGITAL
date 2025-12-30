<template>
  <div id="app-root">
    <!-- Login Page Moderno -->
    <div v-show="!isAuthenticated" class="modern-login-page">
      <div class="login-container">
        <div class="login-grid">
          <!-- Sección de Imagen -->
          <div class="image-section">
            <img :src="imageUrl" alt="Agraria" class="background-image" />
            <div class="image-overlay"></div>
          </div>
          
          <!-- Sección del Formulario -->
          <div class="form-section">
            <div class="form-content">
              <!-- Logo -->
              <div class="header-logo">
                <div class="logo-circle">
                  <i class="fas fa-leaf"></i>
                </div>
                <h2 class="logo-text">Agraria</h2>
              </div>
              
              <!-- Subtítulo -->
              <h3 class="subtitle">Inicia sesión en tu cuenta</h3>
              
              <!-- Formulario -->
              <form @submit.prevent="handleLogin" class="login-form">
                <div class="field-group">
                  <input 
                    v-model="email" 
                    type="email" 
                    class="input-field" 
                    placeholder="Correo electrónico"
                    :class="{ 'input-error': errorType === 'email' }"
                    :disabled="loading"
                    required
                  />
                </div>
                
                <div class="field-group">
                  <input 
                    v-model="password" 
                    type="password" 
                    class="input-field" 
                    placeholder="Contraseña"
                    :class="{ 'input-error': errorType === 'password' }"
                    :disabled="loading"
                    required
                  />
                </div>
                
                <div class="remember-group">
                  <input type="checkbox" id="rememberMe" v-model="remember" class="checkbox" :disabled="loading">
                  <label for="rememberMe" class="checkbox-text">Recordar sesión</label>
                </div>
                
                <div v-if="error" class="error-box">
                  {{ error }}
                </div>
                
                <button type="submit" class="submit-btn" :disabled="loading">
                  <span v-if="loading">
                    <i class="fas fa-spinner fa-spin"></i> CARGANDO...
                  </span>
                  <span v-else>INICIAR SESIÓN</span>
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Overlay de Cargando -->
      <div v-if="loading" class="loading-overlay">
        <div class="loading-content">
          <div class="spinner-container">
            <div class="spinner"></div>
          </div>
          <h2 class="loading-text">CARGANDO...</h2>
          <p class="loading-subtext">Verificando credenciales</p>
        </div>
      </div>
    </div>

    <!-- Dashboard (AdminLTE) -->
    <div v-show="isAuthenticated" class="wrapper">
      <!-- Navbar -->
      <TopBar @logout="handleLogout" :currentUser="currentUser" />
      
      <!-- Main Sidebar Container -->
      <Sidebar :currentUser="currentUser" />
      
      <!-- Content Wrapper -->
      <div class="content-wrapper">
        <!-- Content Header -->
        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                <h1 class="m-0">Panel de Control</h1>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><RouterLink to="/">Inicio</RouterLink></li>
                  <li class="breadcrumb-item active">Panel</li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <!-- Main content -->
        <div class="content">
          <div class="container-fluid">
            <RouterView />
          </div>
        </div>
      </div>

      <!-- Control Sidebar -->
      <aside class="control-sidebar control-sidebar-dark">
        <div class="p-3">
          <h5>Configuración</h5>
          <p>Contenido del sidebar</p>
        </div>
      </aside>

      <!-- Main Footer -->
      <Footer />
    </div>
  </div>
</template>

<script>
import Sidebar from './components/Sidebar.vue'
import TopBar from './components/TopBar.vue'
import Footer from './components/Footer.vue'

export default {
  name: "App",
  components: {
    Sidebar,
    TopBar,
    Footer
  },
  data() {
    return {
      isAuthenticated: false,
      currentUser: null,
      email: '',
      password: '',
      remember: false,
      error: '',
      errorType: '',
      loading: false,
      imageUrl: '/images/agraria.jpg'
    }
  },
  methods: {
    async handleLogin() {
      this.loading = true
      this.error = ''
      this.errorType = ''
      
      try {
        // Esperar 5 segundos antes de hacer la petición
        await new Promise(resolve => setTimeout(resolve, 5000))
        
        const response = await axios.post('/api/auth/login', {
          email: this.email,
          password: this.password
        })
        
        if (response.data.success) {
          this.isAuthenticated = true
          this.currentUser = response.data.user
          
          // Guardar sesión
          localStorage.setItem('authenticated', 'true')
          localStorage.setItem('user_id', response.data.user.id)
          localStorage.setItem('user_data', JSON.stringify(response.data.user))
          
          // Mostrar mensaje de bienvenida
          this.showToast(`Bienvenido ${response.data.user.name}`, 'success')
        }
      } catch (error) {
        if (error.response?.data) {
          this.error = error.response.data.message
          this.errorType = error.response.data.error_type
        } else {
          this.error = 'Error de conexión. Intente nuevamente'
        }
      } finally {
        this.loading = false
      }
    },
    
    handleLogout() {
      this.isAuthenticated = false
      this.currentUser = null
      this.email = ''
      this.password = ''
      this.remember = false
      
      // Limpiar toda la sesión
      localStorage.removeItem('authenticated')
      localStorage.removeItem('user_id')
      localStorage.removeItem('user_data')
      localStorage.removeItem('current_route')
      
      this.showToast('Sesión cerrada correctamente', 'info')
    },
    
    async verifySession() {
      const userId = localStorage.getItem('user_id')
      const userData = localStorage.getItem('user_data')
      
      if (userId && userData) {
        try {
          const response = await axios.post('/api/auth/verify', {
            user_id: userId
          })
          
          if (response.data.success) {
            this.isAuthenticated = true
            this.currentUser = response.data.user
            
            // Restaurar ruta actual
            this.$nextTick(() => {
              const savedRoute = localStorage.getItem('current_route')
              if (savedRoute && savedRoute !== '/' && this.$route.path !== savedRoute) {
                this.$router.push(savedRoute)
              }
            })
          } else {
            this.handleLogout()
          }
        } catch (error) {
          this.handleLogout()
        }
      }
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
      setTimeout(() => toast.remove(), 4000)
    }
  },
  
  async mounted() {
    await this.verifySession()
  }
}
</script>

<style scoped>
.modern-login-page {
  min-height: 100vh;
  background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  position: relative;
}

.login-container {
  max-width: 900px;
  width: 100%;
  background: rgba(255, 255, 255, 0.95);
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
}

.login-grid {
  display: flex;
  min-height: 550px;
}

.image-section {
  flex: 1;
  position: relative;
  background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
}

.background-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
}

.image-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(44, 62, 80, 0.3);
}

.form-section {
  flex: 1;
  background: #2c3e50;
  padding: 50px 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.form-content {
  width: 100%;
  max-width: 350px;
}

.header-logo {
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 35px;
}

.logo-circle {
  width: 50px;
  height: 50px;
  background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-right: 15px;
  box-shadow: 0 8px 25px rgba(39, 174, 96, 0.3);
}

.logo-circle i {
  color: white;
  font-size: 24px;
}

.logo-text {
  color: white;
  font-size: 32px;
  font-weight: 600;
  margin: 0;
}

.subtitle {
  color: #bdc3c7;
  font-size: 18px;
  font-weight: 400;
  margin-bottom: 35px;
  text-align: center;
}

.login-form {
  width: 100%;
}

.field-group {
  margin-bottom: 25px;
}

.input-field {
  width: 100%;
  background: rgba(255, 255, 255, 0.1);
  border: 2px solid rgba(255, 255, 255, 0.2);
  border-radius: 12px;
  padding: 18px 25px;
  color: white;
  font-size: 16px;
  transition: all 0.3s ease;
  outline: none;
}

.input-field:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.input-field::placeholder {
  color: rgba(255, 255, 255, 0.6);
}

.input-field:focus {
  border-color: #27ae60;
  background: rgba(255, 255, 255, 0.15);
  box-shadow: 0 0 25px rgba(39, 174, 96, 0.3);
}

.remember-group {
  display: flex;
  align-items: center;
  margin-bottom: 30px;
}

.checkbox {
  width: 18px;
  height: 18px;
  margin-right: 12px;
  accent-color: #27ae60;
}

.checkbox:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.checkbox-text {
  color: #bdc3c7;
  font-size: 14px;
  cursor: pointer;
}

.error-box {
  background: rgba(231, 76, 60, 0.15);
  color: #ff7675;
  padding: 15px 20px;
  border-radius: 12px;
  margin-bottom: 25px;
  text-align: center;
  font-size: 14px;
  border: 1px solid rgba(231, 76, 60, 0.3);
}

.submit-btn {
  width: 100%;
  background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
  color: white;
  border: none;
  border-radius: 12px;
  padding: 18px 30px;
  font-size: 16px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 8px 25px rgba(39, 174, 96, 0.3);
}

.submit-btn:hover:not(:disabled) {
  background: linear-gradient(135deg, #229954 0%, #27ae60 100%);
  transform: translateY(-2px);
  box-shadow: 0 12px 35px rgba(39, 174, 96, 0.4);
}

.submit-btn:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

/* Loading Overlay */
.loading-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.85);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 10000;
  backdrop-filter: blur(10px);
  animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.loading-content {
  text-align: center;
  animation: slideUp 0.5s ease;
}

@keyframes slideUp {
  from {
    transform: translateY(30px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

.spinner-container {
  margin-bottom: 30px;
}

.spinner {
  width: 80px;
  height: 80px;
  margin: 0 auto;
  border: 6px solid rgba(39, 174, 96, 0.2);
  border-top-color: #27ae60;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.loading-text {
  color: white;
  font-size: 32px;
  font-weight: 700;
  margin: 0 0 15px 0;
  letter-spacing: 3px;
  text-shadow: 0 0 20px rgba(39, 174, 96, 0.5);
}

.loading-subtext {
  color: #bdc3c7;
  font-size: 16px;
  margin: 0;
  font-weight: 400;
}

@media (max-width: 768px) {
  .login-grid {
    flex-direction: column;
  }
  
  .image-section {
    min-height: 200px;
  }
  
  .form-section {
    padding: 40px 30px;
  }
  
  .loading-text {
    font-size: 24px;
  }
  
  .spinner {
    width: 60px;
    height: 60px;
  }
}
</style>