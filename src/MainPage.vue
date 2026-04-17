<template>
  <div class="flex min-h-screen bg-gray-100">

    <aside class="w-64 bg-teal-800 text-white flex flex-col">
      <div class="p-6 text-xl font-bold border-b border-teal-700">
        MedControl
      </div>

      <nav class="flex-1 p-4 space-y-2">
        <button>
          
        </button>
      </nav>

      <div class="p-4 border-t border-teal-700">
        <button @click="logout" class="w-full bg-red-500 py-2 rounded hover:bg-red-600 cursor-pointer">
          Sair
        </button>
      </div>
    </aside>

    <main class="flex-1 p-6">

      <!-- Topo -->
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Pagina Inicial</h1>

        <div v-if="usuario" class="text-right">
          <p class="font-semibold">{{ usuario.nome }}</p>
          <p class="text-sm text-gray-500">COREN: {{ usuario.coren }}</p>
        </div>
      </div>

      <div class="max-w-[800px]">

        <!-- Form -->
        <section class="bg-white p-5 rounded-xl shadow mb-5">
          <h3 class="text-lg font-semibold mb-3">
            {{ indiceEdicao !== null ? 'Editar Medicamento' : 'Cadastro de Medicamentos' }}
          </h3>

          <div class="flex gap-2 flex-wrap">
            <input v-model="novoMed.nome" placeholder="Nome"
              class="p-2 border rounded flex-1" />

            <input v-model.number="novoMed.quantidade" type="number" placeholder="Qtd"
              class="p-2 border rounded w-24" />

            <input v-model="novoMed.data" type="date"
              class="p-2 border rounded" />

            <button @click="salvarMedicamento"
              class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded">
              {{ indiceEdicao !== null ? 'Salvar' : 'Adicionar' }}
            </button>

            <button v-if="indiceEdicao !== null" @click="cancelarEdicao"
              class="bg-gray-400 text-white px-4 py-2 rounded">
              Cancelar
            </button>
          </div>

          <input v-model="busca" placeholder="Buscar medicamento..."
          class="w-full p-3 border rounded mb-4 mt-2" />

        <div class="bg-white rounded-xl shadow">
          <div v-for="(med, index) in medicamentosFiltrados()" :key="index"
            class="flex justify-between items-center p-4 border-b last:border-b-0">

            <div>
              <strong>{{ med.nome }}</strong>
              <p class="text-sm text-gray-500">
                Qtd: {{ med.quantidade }} | Validade: {{ med.data }}
              </p>
            </div>

            <div class="flex gap-3">
              <button @click="prepararEdicao(med, index)"
                class="text-yellow-600 font-bold cursor-pointer hover:text-yellow-800">
                Editar
              </button>

              <button @click="removerMedicamento(index)"
                class="text-red-600 font-bold cursor-pointer hover:text-red-900">
                Excluir
              </button>
            </div>
          </div>

          <div v-if="medicamentosFiltrados().length === 0"
            class="p-4 text-center text-gray-500">
            Nenhum medicamento encontrado.
          </div>
        </div>
        </section>

        

      </div>

    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

/* LOGIN */
const usuario = ref(null)

onMounted(() => {
  const data = localStorage.getItem('usuario')
  if (!data) router.push('/login')
  else usuario.value = JSON.parse(data)
})

const logout = () => {
  localStorage.removeItem('usuario')
  router.push('/login')
}

/* MEDICAMENTOS */
const medicamentos = ref([])

const novoMed = ref({ nome: '', quantidade: 0, data: '' })
const busca = ref('')
const indiceEdicao = ref(null)

const salvarMedicamento = () => {
  if (!novoMed.value.nome) return

  if (novoMed.value.quantidade <= 0) {
    alert("A quantidade deve ser maior que zero!")
    return
  }

  if (indiceEdicao.value !== null) {
    medicamentos.value[indiceEdicao.value] = { ...novoMed.value }
    indiceEdicao.value = null
  } else {
    medicamentos.value.push({ ...novoMed.value })
  }

  novoMed.value = { nome: '', quantidade: 0, data: '' }
}

const prepararEdicao = (med, index) => {
  novoMed.value = { ...med }
  indiceEdicao.value = index
}

const cancelarEdicao = () => {
  novoMed.value = { nome: '', quantidade: 0, data: '' }
  indiceEdicao.value = null
}

const removerMedicamento = (index) => {
  medicamentos.value.splice(index, 1)
  if (indiceEdicao.value === index) cancelarEdicao()
}

const medicamentosFiltrados = () => {
  return medicamentos.value.filter(med =>
    med.nome.toLowerCase().includes(busca.value.toLowerCase())
  )
}
</script>