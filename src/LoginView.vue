<template>
  <div class="min-h-screen flex flex-col bg-teal-800">

    <div class="flex justify-end p-4 text-white text-sm">
      <a href="#" class="hover:underline">Página Inicial</a>
    </div>

    <div class="flex flex-1 items-center justify-center">
      <div class="bg-gray-100 w-full max-w-md rounded-xl shadow-lg p-8 text-center">

        <div class="flex justify-center mb-6">
          <div>
            <img src="../public/DarkLogo_MedControl.svg" alt="LogoMedControl" class="size-30">
          </div>
        </div>

        <form @submit.prevent="handleLogin" class="space-y-4">

          <input v-model="name" type="text" placeholder="Digite seu Nome" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600" />

          <input v-model="registro" type="text" placeholder="Digite o CRF/COREN" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600" />

          <button type="submit" class="w-full bg-teal-800 text-white py-2 rounded-md hover:bg-teal-900 transition cursor-pointer">
            ACESSAR
          </button>

        </form>

        <!-- Footer -->
        <p class="text-sm text-gray-600 mt-4">Ainda não possui cadastro?
          <a href="#" class="underline">CADASTRE-SE</a>
        </p>
      </div>

    </div>
    
  </div>
</template>

<script setup>
import { ref } from 'vue'

const name = ref('')
const registro = ref('')

const handleLogin = () => {
  console.log({
    name: name.value,
    registro: registro.value
  })
}
</script>