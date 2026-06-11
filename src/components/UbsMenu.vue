<template>
  <div class="fixed top-5 right-6 z-50">
    <button
      type="button"
      class="min-w-44 rounded-lg bg-white px-4 py-2 text-right shadow-sm ring-1 ring-gray-100 transition hover:shadow-md"
      @click="menuAberto = !menuAberto"
    >
      <p class="text-sm font-bold text-teal-900">{{ ubs.nome }}</p>
      <p class="text-xs text-gray-500">{{ ubs.telefone || 'Editar informacoes' }}</p>
    </button>

    <div
      v-if="menuAberto"
      class="absolute right-0 mt-2 w-72 rounded-lg bg-white p-4 shadow-xl ring-1 ring-gray-200"
    >
      <h2 class="mb-3 text-sm font-bold text-teal-900">Informacoes da UBS</h2>

      <label class="mb-3 block text-xs font-semibold text-gray-600">
        Nome da UBS
        <input
          v-model="form.nome"
          type="text"
          class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm font-normal text-gray-800 outline-none focus:ring-2 focus:ring-teal-600"
        />
      </label>

      <label class="mb-3 block text-xs font-semibold text-gray-600">
        Endereco
        <input
          v-model="form.endereco"
          type="text"
          class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm font-normal text-gray-800 outline-none focus:ring-2 focus:ring-teal-600"
        />
      </label>

      <label class="mb-4 block text-xs font-semibold text-gray-600">
        Telefone
        <input
          v-model="form.telefone"
          type="text"
          class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm font-normal text-gray-800 outline-none focus:ring-2 focus:ring-teal-600"
        />
      </label>

      <div class="flex justify-end gap-2">
        <button
          type="button"
          class="rounded-md px-3 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-100"
          @click="cancelar"
        >
          Cancelar
        </button>
        <button
          type="button"
          class="rounded-md bg-teal-600 px-3 py-2 text-sm font-bold text-white hover:bg-teal-700"
          @click="salvar"
        >
          Salvar
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue'

const CHAVE_UBS = 'dadosUbs'

const dadosPadrao = {
  nome: 'UBS MedControl',
  endereco: '',
  telefone: ''
}

const menuAberto = ref(false)
const ubs = reactive({ ...dadosPadrao })
const form = reactive({ ...dadosPadrao })

const copiarDados = (origem, destino) => {
  destino.nome = origem.nome
  destino.endereco = origem.endereco
  destino.telefone = origem.telefone
}

onMounted(() => {
  const dadosSalvos = localStorage.getItem(CHAVE_UBS)

  if (dadosSalvos) {
    copiarDados({ ...dadosPadrao, ...JSON.parse(dadosSalvos) }, ubs)
  }

  copiarDados(ubs, form)
})

const salvar = () => {
  copiarDados(form, ubs)
  localStorage.setItem(CHAVE_UBS, JSON.stringify(ubs))
  menuAberto.value = false
}

const cancelar = () => {
  copiarDados(ubs, form)
  menuAberto.value = false
}
</script>
