<template>
  <div class="flex min-h-screen bg-gray-100">

    <aside class="w-64 bg-teal-800 text-white flex flex-col">
      <div class="p-6 text-xl font-bold border-b border-teal-700">
        MedControl
      </div>

      <nav class="flex-1 p-4 space-y-2">
        <button class="w-full text-left px-4 py-2 rounded hover:bg-teal-700">
          Dashboard
        </button>

        <button class="w-full text-left px-4 py-2 rounded hover:bg-teal-700">
          Pacientes
        </button>

        <button class="w-full text-left px-4 py-2 rounded hover:bg-teal-700">
          Medicamentos
        </button>

        <button class="w-full text-left px-4 py-2 rounded hover:bg-teal-700">
          Perfil
        </button>
      </nav>

      <div class="p-4 border-t border-teal-700">
        <button @click="logout" class="w-full bg-red-500 py-2 rounded hover:bg-red-600 cursor-pointer">
          Sair
        </button>
      </div>
    </aside>

    <main class="flex-1 p-6">

      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Dashboard</h1>

        <div v-if="usuario" class="text-right">
          <p class="font-semibold">{{ usuario.nome }}</p>
          <p class="text-sm text-gray-500">COREN: {{ usuario.coren }}</p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-white p-4 rounded-xl shadow">
          <h2 class="text-gray-500">Pacientes</h2>
          <p class="text-2xl font-bold">120</p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow">
          <h2 class="text-gray-500">Medicamentos</h2>
          <p class="text-2xl font-bold">58</p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow">
          <h2 class="text-gray-500">Atendimentos Hoje</h2>
          <p class="text-2xl font-bold">23</p>
        </div>

      </div>

    </main>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const usuario = ref(null)

onMounted(() => {
  const data = localStorage.getItem('usuario')

  if (!data) {
    router.push('/login')
  } else {
    usuario.value = JSON.parse(data)
  }
})

const logout = () => {
  localStorage.removeItem('usuario')
  router.push('/login')
}
</script>