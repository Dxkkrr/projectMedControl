<template>
  <div class="flex min-h-screen bg-gray-200">
    <aside class="w-64 bg-teal-900 text-white flex flex-col justify-between p-5">
      <div>
        <h1 class="text-2xl font-bold mb-8 italic">MedControl</h1>
        <nav class="space-y-3 text-base">
          <router-link to="/main" class="block w-full text-left rounded-lg px-3 py-2 hover:bg-teal-800 transition" active-class="bg-teal-800 font-bold">Medicamentos</router-link>
          <router-link to="/vacinas" class="block w-full text-left rounded-lg px-3 py-2 hover:bg-teal-800 transition" active-class="bg-teal-800 font-bold">Vacinas</router-link>
          <router-link to="/danificado" class="block w-full text-left rounded-lg px-3 py-2 hover:bg-teal-800 transition" active-class="bg-teal-800 font-bold">Produto Danificado</router-link>
          <router-link to="/dispencao" class="block w-full text-left rounded-lg px-3 py-2 hover:bg-teal-800 transition" active-class="bg-teal-800 font-bold">Dispenção de Medicações</router-link>
        </nav>
      </div>
      <button @click="logout" class="bg-red-600 py-2 rounded-lg font-bold hover:bg-red-700 transition">Sair</button>
    </aside>

    <main class="flex-1 flex flex-col items-center px-10 pt-40">
      <h2 class="text-xl font-bold mb-10">Dispensação</h2>

      <div class="w-full max-w-6xl bg-white rounded-2xl shadow-md p-7">
        <h3 class="text-xl font-bold mb-5">Informação do Produto</h3>

        <div class="grid grid-cols-6 gap-8 mb-8">
          <input v-model="form.produto_nome" type="text" placeholder="Nome" class="border border-gray-500 rounded-lg px-4 py-3 text-sm outline-none placeholder:text-gray-400 placeholder:italic col-span-3" />
          <input v-model="form.qtd" type="number" placeholder="Qtd" class="border border-gray-500 rounded-lg px-4 py-3 text-sm outline-none placeholder:text-gray-400 placeholder:italic" />
          <input v-model="form.lote" type="text" placeholder="Lote" class="border border-gray-500 rounded-lg px-4 py-3 text-sm outline-none placeholder:text-gray-400 placeholder:italic" />
          <input v-model="form.validade" type="date" class="border border-gray-500 rounded-lg px-4 py-3 text-sm outline-none text-gray-500" />
        </div>

        <h3 class="text-xl font-bold mb-5">Informações do Paciente</h3>

        <input v-model="form.paciente_nome" type="text" placeholder="Nome Completo" class="border border-gray-500 rounded-lg px-4 py-3 text-sm outline-none placeholder:text-gray-400 placeholder:italic w-full mb-8" />

        <div class="grid grid-cols-4 gap-12">
          <input v-model="form.cpf" type="text" placeholder="CPF" class="border border-gray-500 rounded-lg px-4 py-3 text-sm outline-none placeholder:text-gray-400 placeholder:italic" />
          <input v-model="form.data_mov" type="date" class="border border-gray-500 rounded-lg px-4 py-3 text-sm outline-none text-gray-500" />
          <input v-model="form.cod_atendimento" type="text" placeholder="Cod.Atendimento" class="border border-gray-500 rounded-lg px-4 py-3 text-sm outline-none placeholder:text-gray-400 placeholder:italic" />
          <input v-model="form.solicitacao" type="text" placeholder="Solicitação" class="border border-gray-500 rounded-lg px-4 py-3 text-sm outline-none placeholder:text-gray-400 placeholder:italic" />
        </div>
      </div>

      <div class="w-full max-w-6xl flex justify-end mt-7">
        <button @click="enviarDispensacao" class="bg-teal-600 text-white px-6 py-3 rounded-md text-base font-bold hover:bg-teal-700 transition shadow-md">
          Adicionar
        </button>
      </div>
    </main>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'Dispensacao',
  data() {
    return {
      form: {
        produto_nome: '',
        qtd: '',
        lote: '',
        validade: '',
        paciente_nome: '',
        cpf: '',
        data_mov: '',
        cod_atendimento: '',
        solicitacao: ''
      }
    }
  },
  methods: {
    async enviarDispensacao() {
      if (!this.form.produto_nome || !this.form.paciente_nome) {
        alert("Preencha ao menos o nome do produto e do paciente.");
        return;
      }
      try {
        const url = 'http://localhost/projectMedControl/backend/routes/salvar_dispensacao.php';
        const response = await axios.post(url, this.form);
        
        if (response.data.status === 'sucesso') {
          alert(response.data.mensagem);
          this.limparForm();
        } else {
          alert('Erro ao salvar: ' + response.data.message);
        }
      } catch (error) {
        alert('Erro de conexão com o servidor.');
      }
    },
    limparForm() {
      this.form = { produto_nome: '', qtd: '', lote: '', validade: '', paciente_nome: '', cpf: '', data_mov: '', cod_atendimento: '', solicitacao: '' };
    },
    logout() {
      localStorage.removeItem('usuario');
      this.$router.push('/login');
    }
  }
}
</script>