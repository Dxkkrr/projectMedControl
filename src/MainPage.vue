<template>
  <div class="flex min-h-screen bg-gray-200">
    <!-- Sidebar -->
    <aside class="w-64 bg-teal-900 text-white flex flex-col justify-between p-5">
      <div>
        <h1 class="text-2xl font-bold mb-8 italic">MedControl</h1>
        <nav class="space-y-3 text-base">
          <router-link to="/main" class="block w-full text-left rounded-lg px-3 py-2 hover:bg-teal-800 transition" active-class="bg-teal-800 font-bold">Medicamentos</router-link>
          <router-link to="/vacinas" class="block w-full text-left rounded-lg px-3 py-2 hover:bg-teal-800 transition" active-class="bg-teal-800 font-bold">Vacinas</router-link>
          <router-link to="/danificado" class="block w-full text-left rounded-lg px-3 py-2 hover:bg-teal-800 transition" active-class="bg-teal-800 font-bold">Produto Danificado</router-link>
          <router-link to="/dispencao" class="block w-full text-left rounded-lg px-3 py-2 hover:bg-teal-800 transition" active-class="bg-teal-800 font-bold">DispenÃ§Ã£o de MedicaÃ§Ãµes</router-link>
      </nav>
      </div>
      <button @click="logout" class="bg-red-600 py-2 rounded-lg font-bold hover:bg-red-700 transition">Sair</button>
    </aside>

    <main class="flex-1 p-8">
      <div class="flex justify-between items-center mb-8">
        <h2 class="text-2xl font-semibold text-gray-800">PÃ¡gina Inicial</h2>

      </div>

      <div class="bg-white rounded-2xl shadow-lg p-6">
        <h3 class="text-2xl font-bold mb-6 text-teal-900">
          {{ indiceEdicao !== null ? 'Editar Medicamento' : 'Cadastro de Medicamentos' }}
        </h3>

        <!-- FormulÃ¡rio Linha 1 -->
        <div class="grid grid-cols-5 gap-4 mb-4">
          <input v-model="novoMed.nome" type="text" placeholder="Nome" class="border border-gray-400 rounded-lg px-3 py-2 text-sm col-span-2 focus:ring-2 focus:ring-teal-600 outline-none" />
          <input v-model.number="novoMed.quantidade" type="number" placeholder="Qtd" class="border border-gray-400 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-teal-600 outline-none" />
          <input v-model="novoMed.dataRecebido" type="date" class="border border-gray-400 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-teal-600 outline-none"/>
          <input v-model="novoMed.validade" type="date" class="border border-gray-400 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-teal-600 outline-none" />
        </div>

        <!-- FormulÃ¡rio Linha 2 -->
        <div class="grid grid-cols-5 gap-4 mb-6">
          <select v-model="novoMed.tipo" class="border border-gray-400 rounded-lg px-3 py-2 text-sm col-span-2 focus:ring-2 focus:ring-teal-600 outline-none">
             <option value="">Selecione o Tipo</option>
             <option value="ampola">Ampola</option>
             <option value="frasco">Frasco</option>
             <option value="comprimido">Comprimido</option>
          </select>
          <input v-model="novoMed.codigo" type="text" placeholder="CÃ³digo" class="border border-gray-400 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-teal-600 outline-none" />
          <input v-model="novoMed.lote" type="text" placeholder="Lote" class="border border-gray-400 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-teal-600 outline-none" />

          <button @click="salvarMedicamento" class="bg-teal-600 text-white rounded-lg font-bold hover:bg-teal-700 transition">
            {{ indiceEdicao !== null ? 'Salvar' : 'Adicionar' }}
          </button>
        </div>

        <hr class="mb-6 border-gray-300" />

        <!-- Busca -->
        <input v-model="busca" type="text" placeholder="Busca de medicamentos...." class="border border-gray-400 rounded-lg px-3 py-2 text-sm w-full mb-6 focus:ring-2 focus:ring-teal-600 outline-none" />

        <!-- Lista -->
        <div class="space-y-3">
          <div v-for="(med, index) in medicamentosFiltrados()" :key="index" class="flex justify-between items-center p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition">
            <div>
              <p class="font-bold text-teal-900">{{ med.nome }} <span class="text-xs font-normal text-gray-500">({{ med.tipo }})</span></p>
              <p class="text-xs text-gray-600">
                Qtd: {{ med.quantidade }} | Lote: {{ med.lote }} | Validade: {{ formatarData(med.validade) }}
              </p>
            </div>
            <div class="flex gap-4">
              <button @click="prepararEdicao(med, index)" class="text-yellow-600 font-bold hover:underline">Editar</button>
              <button @click="removerMedicamento(index)" class="text-red-600 font-bold hover:underline">Excluir</button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()

// --- ESTADOS ---
const usuario = ref(null)
const medicamentos = ref([])
const busca = ref('')
const indiceEdicao = ref(null)

const novoMed = ref({
  id: null, 
  nome: '',
  quantidade: 0,
  dataRecebido: '',
  validade: '',
  tipo: '',
  codigo: '',
  lote: ''
})

// URLs das rotas (Centralizadas para facilitar manutenÃ§Ã£o)
const URL_API = 'http://localhost/PROJECTMEDCONTROL/backend/routes/medicamentos.php'
const URL_LISTAR = 'http://localhost/PROJECTMEDCONTROL/backend/routes/listar.php'

// --- CICLO DE VIDA ---
onMounted(() => {
  const data = localStorage.getItem('usuario')
  if (!data) {
    router.push('/login')
  } else {
    usuario.value = JSON.parse(data)
    carregarMedicamentos() // Chama a busca do banco assim que entra na tela
  }
})

// --- FUNÃ‡ÃƒO PARA CARREGAR DADOS DO BANCO (O que evita sumir ao dar F5) ---
const carregarMedicamentos = async () => {
  try {
    // Fazemos um GET para o seu arquivo listar.php
    const response = await axios.get(URL_LISTAR)
    // O backend retorna o array de objetos, atribuÃ­mos ao nosso estado reativo
    medicamentos.value = response.data
  } catch (error) {
    console.error("Erro ao carregar lista do banco de dados", error)
    alert("NÃ£o foi possÃ­vel carregar os medicamentos do servidor.")
  }
}

// --- FUNÃ‡ÃƒO PARA SALVAR (CADASTRO E EDIÃ‡ÃƒO) ---
const salvarMedicamento = async () => {
  if (!novoMed.value.nome || !novoMed.value.codigo) {
    alert("Preencha Nome e CÃ³digo!")
    return
  }

  try {
    // Enviamos o objeto novoMed para o seu medicamentos.php
    const response = await axios.post(URL_API, novoMed.value)
    
    if (response.data.status === 'sucesso') {
      alert("Sucesso: OperaÃ§Ã£o realizada no banco de dados!")
      
      // Em vez de manipular o array manualmente, recarregamos do banco
      // para garantir que temos o ID correto e os dados sincronizados
      await carregarMedicamentos()
      
      limparFormulario()
    } else {
      alert("Erro no Banco: " + response.data.message)
    }
  } catch (error) {
    console.error("Erro completo:", error)
    alert("Erro de conexÃ£o. Verifique se o Apache no XAMPP estÃ¡ ligado.")
  }
}

// --- FUNÃ‡ÃƒO PARA EXCLUIR ---
const removerMedicamento = async (index) => {
  // Como a lista pode estar filtrada, pegamos o medicamento pelo index da lista filtrada
  const med = medicamentosFiltrados()[index]

  if (!confirm(`Tem certeza que deseja excluir o medicamento: ${med.nome}?`)) return

  try {
    const response = await axios.post(URL_API, {
      id: med.id,
      acao: 'excluir'
    })

    if (response.data.status === 'sucesso') {
      alert("Medicamento removido permanentemente!")
      carregarMedicamentos() // Recarrega a lista atualizada do banco
    } else {
      alert("Erro ao excluir: " + response.data.message)
    }
  } catch (error) {
    console.error("Erro ao excluir:", error)
    alert("Erro de conexÃ£o ao tentar excluir.")
  }
}

// --- FUNÃ‡Ã•ES AUXILIARES ---
const prepararEdicao = (med) => {
  // Clonamos o objeto para nÃ£o alterar a lista antes de salvar
  novoMed.value = { ...med }
  // O indiceEdicao serve para mudar o texto do botÃ£o para "Salvar"
  indiceEdicao.value = med.id 
}

const limparFormulario = () => {
  novoMed.value = {
    id: null,
    nome: '',
    quantidade: 0,
    dataRecebido: '',
    validade: '',
    tipo: '',
    codigo: '',
    lote: ''
  }
  indiceEdicao.value = null
}

const medicamentosFiltrados = () => {
  if (!medicamentos.value) return []
  return medicamentos.value.filter(med =>
    med.nome.toLowerCase().includes(busca.value.toLowerCase()) ||
    med.codigo.toLowerCase().includes(busca.value.toLowerCase())
  )
}

const formatarData = (data) => {
  if (!data || data === '0000-00-00') return '--/--/----'
  return data.split('-').reverse().join('/')
}

const logout = () => {
  localStorage.removeItem('usuario')
  router.push('/login')
}
</script>
