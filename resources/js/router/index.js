import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import UsuariosView from '../views/UsuariosView.vue'
import TramitesView from '../views/TramitesView.vue'
import AreasView from '../views/AreasView.vue'
import PersonasView from '../views/PersonasView.vue'
import TiposDocumentoView from '../views/TiposDocumentoView.vue'

const routes = [
  {
    path: '/',
    name: 'home',
    component: HomeView
  },
  {
    path: '/usuarios',
    name: 'usuarios',
    component: UsuariosView
  },
  {
    path: '/tramites',
    name: 'tramites',
    component: TramitesView
  },
  {
    path: '/areas',
    name: 'areas',
    component: AreasView
  },
  {
    path: '/personas',
    name: 'personas',
    component: PersonasView
  },
  {
    path: '/tipos-documento',
    name: 'tipos-documento',
    component: TiposDocumentoView
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router