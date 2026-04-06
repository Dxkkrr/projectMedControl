import { createRouter, createWebHashHistory } from "vue-router";

import Login from '../LoginView.vue'
import MainPage from '../MainPage.vue'

const routes = [
  { path: '/', redirect: '/login' },
  { path: '/login', component: Login },
  { path: '/main', component: MainPage }
]

export default createRouter({
  history: createWebHashHistory(),
  routes
})