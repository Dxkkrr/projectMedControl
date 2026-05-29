<template>
  <div class="min-h-screen flex flex-col bg-teal-800">

    <div class="flex flex-1 items-center justify-center">
      <div class="bg-gray-100 w-full max-w-md rounded-xl shadow-lg p-8 text-center">

        <div class="flex justify-center mb-6">
          <img src="/DarkLogo_MedControl.svg" alt="LogoMedControl" class="size-30">
        </div>

        <form @submit.prevent="handleLogin" class="space-y-4">

          <input 
            v-model="nome" 
            placeholder="Digite Seu Nome" 
            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600" 
          />

          <input 
            v-model="coren" 
            placeholder="Digite seu COREN"
            maxlength="6"
            @input="coren = coren.replace(/\D/g, '')"
            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600" 
          />

          <button 
            type="submit" 
            class="w-full bg-teal-800 text-white py-2 rounded-md hover:bg-teal-900 transition cursor-pointer">
            Acessar
          </button>
          
        </form>
         <p class="relative text-gray italic text-sm mt-7">
          Ainda não possui um cadastro?
          <RouterLink to="/cadastro" type="button" class="underline cursor-pointer">
          Cadastre-se
          </RouterLink>
          </p>
          
      </div>
      
    </div>
    
  </div>
  
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'

const router = useRouter()

const nome = ref('')
const coren = ref('')

const handleLogin = async () => {
  try {

    if (!nome.value || !coren.value) {
      console.log("Erro de código: Campos vazios")
      alert('Preencha todos os campos')
      return
    }

    if (coren.value.length < 4) {
      console.log("Erro de código: COREN inválido")
      alert('COREN inválido')
      return
    }

    const res = await axios.post(
      'http://localhost/PROJECTMEDCONTROL/backend/index.php?url=login',
      {
        nome: nome.value,
        coren: coren.value
      }
    )

    console.log("RESPOSTA DO BACKEND:", res.data)

    if (res.data.erro) {
      console.log("Erro de código:", res.data.erro)
      alert(res.data.erro)
      return
    }

    if (res.data.status === "login") {
      console.log("🔑 Login realizado com sucesso")
    }

    if (res.data.status === "cadastrado") {
      console.log("🆕 Usuário cadastrado com sucesso")
    }

    localStorage.setItem('usuario', JSON.stringify(res.data))
    router.push('/main')

  } catch (err) {
    console.log("Erro de código:", err.message)
  }
}
</script>