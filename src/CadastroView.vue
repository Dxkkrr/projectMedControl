<template>
  <div class="min-h-screen bg-teal-900 flex items-center justify-center px-6">
    <div class="absolute inset-0 bg-gradient-to-br from-teal-950 via-teal-900 to-teal-800"></div>

    <div class="relative bg-gray-100 w-[930px] rounded-2xl px-14 py-10 shadow-2xl border border-white/20">
      <h1 class="text-center text-lg font-bold mb-9 text-teal-950">
        CADASTRO
      </h1>

      <input
        type="text"
        placeholder="Digite o nome da UBS"
        class="w-full border border-teal-800/70 rounded-lg px-4 py-2.5 text-sm italic outline-none bg-white/90 placeholder:text-gray-400 focus:ring-2 focus:ring-teal-700 focus:border-teal-700 transition mb-10"
      >

      <div class="grid grid-cols-3 gap-16 mb-10">
        <input type="text" placeholder="Estado" class="w-full border border-teal-800/70 rounded-lg px-4 py-2.5 text-sm italic outline-none bg-white/90 placeholder:text-gray-400 focus:ring-2 focus:ring-teal-700 focus:border-teal-700 transition">
        <input type="text" placeholder="Cidade" class="w-full border border-teal-800/70 rounded-lg px-4 py-2.5 text-sm italic outline-none bg-white/90 placeholder:text-gray-400 focus:ring-2 focus:ring-teal-700 focus:border-teal-700 transition">
        <input type="text" placeholder="Região" class="w-full border border-teal-800/70 rounded-lg px-4 py-2.5 text-sm italic outline-none bg-white/90 placeholder:text-gray-400 focus:ring-2 focus:ring-teal-700 focus:border-teal-700 transition">
      </div>

      <input
        type="password"
        placeholder="Digite a senha"
        class="w-full border border-teal-800/70 rounded-lg px-4 py-2.5 text-sm italic outline-none bg-white/90 placeholder:text-gray-400 focus:ring-2 focus:ring-teal-700 focus:border-teal-700 transition mb-10"
      >

      <div class="flex items-center justify-between">
        <p class="text-sm italic text-gray-700">
          Já possui um cadastro?
          <RouterLink to="/login" type="button" class="underline text-teal-900 cursor-pointer">
            Login
          </RouterLink>
        </p>

        <button type="button" class="bg-teal-900 text-white rounded-lg px-8 py-2.5 text-sm font-bold hover:bg-teal-800 cursor-pointer shadow-md transition w-44">
          CADASTRAR
        </button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'CadastroUBS',
}
</script>
