<template>
  <UbsMenu v-if="mostrarMenuUbs" />
  <router-view />
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import UbsMenu from './components/UbsMenu.vue'

const route = useRoute()
const rotasSemMenu = ['/login', '/cadastro']
const mostrarMenuUbs = computed(() => !rotasSemMenu.includes(route.path))
</script>
