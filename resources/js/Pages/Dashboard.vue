<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Painel de Controle" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Painel de Controle
                </h2>
                <Link :href="route('home')" class="text-sm text-indigo-500 hover:text-indigo-400 font-bold transition">
                    &larr; Voltar ao Portfólio
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white dark:bg-gray-800 p-6 shadow sm:rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Bem-vindo, Elenilton</h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            O sistema está operacional. Sua vitrine de tecnologia está integrada ao GitHub.
                        </p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 shadow sm:rounded-lg border-l-4 border-indigo-500">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Ações Rápidas</h3>
                        <div class="mt-4 flex flex-wrap gap-3">
                            <Link :href="route('posts.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded font-bold text-sm transition">
                                + Novo Artigo
                            </Link>
                            <Link :href="route('posts.index')" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded font-bold text-sm transition">
                                Gerenciar Blog
                            </Link>
                            <Link :href="route('home')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded font-bold text-sm transition shadow-lg shadow-emerald-900/20">
                                Ver Portfólio
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 shadow sm:rounded-lg">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="p-2 bg-orange-500/10 rounded-lg">
                            <svg class="w-6 h-6 text-orange-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.833 2.809 1.304 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Integração GitHub</h3>
                            <p class="text-sm text-gray-500">Os projetos relevantes são capturados automaticamente do seu perfil.</p>
                        </div>
                    </div>
                    <div class="border-t border-gray-700 pt-4 mt-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-400">Status da Automação: <span class="text-green-500 font-bold">Ativo</span></span>
                            <p class="text-xs text-gray-500 italic">Os dados são atualizados via cache a cada 24 horas.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>