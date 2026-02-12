<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Painel" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Painel de Controle</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white dark:bg-gray-800 p-6 shadow sm:rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Bem-vindo, Elenilton</h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            O sistema está operacional. Utilize os atalhos ao lado para gerenciar seu conteúdo.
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>