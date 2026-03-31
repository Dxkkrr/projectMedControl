import { createRouter, createWebHistory } from "vue-router";

import Login from '../LoginView.vue'
import Home from '../App.vue'

const routes = [
    {path: '/', component: Login}, //Pagina Principal do Site
    {path: '/home', component: Home}
]

const router = createRouter({
    history: createWebHistory(),
    routes
})

export default router