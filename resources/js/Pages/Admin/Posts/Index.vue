<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    posts: Array,
});

const deletePost = (id) => {
    if (confirm('Tem certeza que deseja apagar este artigo?')) {
        router.delete(route('posts.destroy', id));
    }
};
</script>

<template>
    <Head title="Gerenciar Artigos" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Meus Artigos</h2>
                <Link :href="route('posts.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-bold">
                    + Novo Artigo
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-700 text-xs uppercase tracking-wider text-gray-400">
                                    <th class="p-4">Título</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4">Data</th>
                                    <th class="p-4 text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="post in posts" :key="post.id" class="border-b border-gray-700 hover:bg-gray-700/50 transition">
                                    <td class="p-4 font-bold">{{ post.title }}</td>
                                    <td class="p-4">
                                        <span v-if="post.is_published" class="bg-green-500/20 text-green-400 px-2 py-1 rounded text-xs font-bold">Publicado</span>
                                        <span v-else class="bg-yellow-500/20 text-yellow-400 px-2 py-1 rounded text-xs font-bold">Rascunho</span>
                                    </td>
                                    <td class="p-4 text-sm text-gray-400">{{ new Date(post.created_at).toLocaleDateString('pt-BR') }}</td>
                                    <td class="p-4 text-right space-x-2">
                                        <Link :href="route('posts.edit', post.id)" class="text-indigo-400 hover:text-white text-sm font-bold">Editar</Link>
                                        <button @click="deletePost(post.id)" class="text-red-400 hover:text-red-300 text-sm font-bold">Excluir</button>
                                    </td>
                                </tr>
                                <tr v-if="posts.length === 0">
                                    <td colspan="4" class="p-8 text-center text-gray-500">Nenhum artigo encontrado.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>