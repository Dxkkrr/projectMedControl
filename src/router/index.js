import { createRouter, createWebHashHistory } from "vue-router";

import Login from '../LoginView.vue'
import MainPage from '../MainPage.vue'
import Vacinas from '../Vacinas.vue' 
import Danificados from '../Danificados.vue'
import Dispenção from '../Dispenção.vue'

const routes = [
  { path: '/', redirect: '/login' },
  { path: '/login', component: Login },
  { path: '/main', component: MainPage },
  { path: '/vacinas', component: Vacinas },
  { path: '/danificado', component: Danificados },
  { path: '/dispencao', component: Dispenção } 
]

export default createRouter({
  history: createWebHashHistory(),
  routes
})