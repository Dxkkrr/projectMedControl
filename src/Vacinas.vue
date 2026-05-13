<template>
  <div class="flex min-h-screen bg-gray-200">
    <!-- Sidebar -->
    <aside class="w-64 bg-teal-900 text-white flex flex-col justify-between p-5 shadow-xl">
      <div>
        <h1 class="text-2xl font-bold mb-8 italic">MedControl</h1>

        <nav class="space-y-3 text-base">
          <router-link to="/main" class="block w-full text-left rounded-lg px-3 py-2 hover:bg-teal-800 transition" active-class="bg-teal-800 font-bold">Medicamentos</router-link>
          <router-link to="/vacinas" class="block w-full text-left rounded-lg px-3 py-2 hover:bg-teal-800 transition" active-class="bg-teal-800 font-bold">Vacinas</router-link>
          <router-link to="/danificado" class="block w-full text-left rounded-lg px-3 py-2 hover:bg-teal-800 transition" active-class="bg-teal-800 font-bold">Produto Danificado</router-link>
          <router-link to="/dispencao" class="block w-full text-left rounded-lg px-3 py-2 hover:bg-teal-800 transition" active-class="bg-teal-800 font-bold">Dispenção de Medicações</router-link>
        </nav>
      </div>

      <button @click="logout" type="button" class="bg-red-600 py-2 rounded-lg text-base font-bold hover:bg-red-700 cursor-pointer transition">
        Sair
      </button>
    </aside>

    <!-- Conteúdo Principal -->
    <main class="flex-1 p-8">
      
      <header class="flex justify-between items-center mb-8">
        <h2 class="text-2xl font-semibold text-gray-800">Gerenciamento de Estoque de Vacinas</h2>
        
        <div v-if="usuario" class="text-right bg-white px-4 py-2 rounded-lg shadow-sm">
          <p class="font-bold text-teal-900">{{ usuario.nome }}</p>
          <p class="text-xs text-gray-500">COREN: {{ usuario.coren }}</p>
        </div>
      </header>

      <div class="bg-white rounded-2xl shadow-lg p-6">
        <h3 class="text-2xl font-bold mb-6 text-teal-900">
          {{ novoMed.id ? 'Editar Vacina' : 'Cadastro de Vacinas' }}
        </h3>

        <!-- Grid de Inputs 01 -->
        <div class="grid grid-cols-5 gap-4 mb-4">
          <input v-model="novoMed.nome" type="text" placeholder="Nome da Vacina" class="border border-gray-400 rounded-lg px-3 py-2 text-sm outline-none col-span-2 focus:ring-2 focus:ring-teal-600"/>
          <input v-model.number="novoMed.quantidade" type="number" placeholder="Qtd" class="border border-gray-400 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-teal-600" />
          <input v-model="novoMed.dataRecebido" type="date" class="border border-gray-400 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-teal-600"/>
          <input v-model="novoMed.validade" type="date" class="border border-gray-400 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-teal-600" />
        </div>

        <!-- Grid de Inputs 02 -->
        <div class="grid grid-cols-5 gap-4 mb-6">
          <!-- MUDANÇA: Fabricante no lugar de Tipo -->
          <input v-model="novoMed.fabricante" type="text" placeholder="Fabricante" class="border border-gray-400 rounded-lg px-3 py-2 text-sm outline-none col-span-2 focus:ring-2 focus:ring-teal-600" />
          <input v-model="novoMed.codigo" type="text" placeholder="Código" class="border border-gray-400 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-teal-600" />
          <input v-model="novoMed.lote" type="text" placeholder="Lote" class="border border-gray-400 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-teal-600" />

          <button @click="salvarVacinas" type="button" class="bg-teal-600 text-white rounded-lg text-base font-bold hover:bg-teal-700 cursor-pointer transition">
            {{ novoMed.id ? 'Salvar Alteração' : 'Adicionar' }}
          </button>
        </div>

        <button v-if="novoMed.id" @click="limparFormulario" class="mb-4 text-gray-400 underline text-xs cursor-pointer">
          Cancelar edição
        </button>

        <hr class="mb-6 border-gray-300" />

        <!-- Busca -->
        <input v-model="busca" type="text" placeholder="Busca por nome ou código...." class="border border-gray-400 rounded-lg px-3 py-2 text-sm outline-none w-full mb-6 focus:ring-2 focus:ring-teal-600" />

        <!-- Lista Resultante -->
        <div class="space-y-3">
          <div v-for="vac in listaFiltrada" :key="vac.id" class="flex justify-between items-center p-4 border border-gray-100 rounded-xl hover:bg-gray-50 transition shadow-sm">
            <div>
              <p class="font-bold text-teal-900">{{ vac.nome }}</p>
              <p class="text-xs text-gray-500">
                Qtd: {{ vac.quantidade }} | Lote: {{ vac.lote }} | Fabricante: {{ vac.fabricante }} | Vencimento: {{ formatarData(vac.validade) }}
              </p>
            </div>
            <div class="flex gap-4">
              <button @click="prepararEdicao(vac)" class="text-yellow-600 font-bold hover:text-yellow-700 cursor-pointer text-sm">EDITAR</button>
              <button @click="removerVacina(vac.id)" class="text-red-600 font-bold hover:text-red-800 cursor-pointer text-sm">EXCLUIR</button>
            </div>
          </div>

          <div v-if="listaFiltrada.length === 0" class="text-center py-6 text-gray-400 italic">
            Nenhuma vacina encontrada.
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()

// --- URLs DA API ---
const API_VACINAS = 'http://localhost/PROJECTMEDCONTROL/backend/routes/vacinas.php'
const API_LISTAR = 'http://localhost/PROJECTMEDCONTROL/backend/routes/listarVacinas.php'

const usuario = ref(null)
const vacinas = ref([])
const busca = ref('')

const novoMed = ref({
  id: null,
  nome: '',
  quantidade: 0,
  dataRecebido: '',
  validade: '',
  fabricante: '',
  codigo: '',
  lote: ''
})

// --- CARREGAR DADOS ---
const buscarDados = async () => {
  try {
    const res = await axios.get(API_LISTAR)
    vacinas.value = res.data
  } catch (e) {
    console.error("Erro ao carregar dados do banco", e)
  }
}

onMounted(() => {
  const data = localStorage.getItem('usuario')
  if (!data) {
    router.push('/login')
  } else {
    usuario.value = JSON.parse(data)
    buscarDados()
  }
})

// --- SALVAR / EDITAR ---
const salvarVacinas = async () => {
  if (!novoMed.value.nome || !novoMed.value.codigo) {
    alert("Nome e Código são obrigatórios!")
    return
  }

  try {
    const res = await axios.post(API_VACINAS, novoMed.value)
    if (res.data.status === 'sucesso') {
      alert("Operação concluída!")
      limparFormulario()
      buscarDados() // Atualiza a lista
    } else {
      alert("Erro: " + res.data.message)
    }
  } catch (e) {
    alert("Erro de conexão com o servidor")
  }
}

// --- EXCLUIR ---
const removerVacina = async (id) => {
  if (!confirm("Deseja excluir este item permanentemente?")) return
  
  try {
    const res = await axios.post(API_VACINAS, { id: id, acao: 'excluir' })
    if (res.data.status === 'sucesso') {
      buscarDados()
    }
  } catch (e) {
    alert("Erro ao excluir item.")
  }
}

const prepararEdicao = (vac) => {
  novoMed.value = { ...vac }
}

const limparFormulario = () => {
  novoMed.value = {
    id: null,
    nome: '',
    quantidade: 0,
    dataRecebido: '',
    validade: '',
    fabricante: '',
    codigo: '',
    lote: ''
  }
}

const listaFiltrada = computed(() => {
  const termo = busca.value.toLowerCase()
  return vacinas.value.filter(v =>
    v.nome.toLowerCase().includes(termo) ||
    v.codigo.toLowerCase().includes(termo)
  )
})

const formatarData = (data) => {
  if (!data || data === '0000-00-00') return '--/--/----'
  return data.split('-').reverse().join('/')
}

const logout = () => {
  localStorage.removeItem('usuario')
  router.push('/login')
}
</script>