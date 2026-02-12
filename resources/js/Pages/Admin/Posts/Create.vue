<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    title: '',
    content: '',
    is_published: false,
});

const submit = () => {
    form.post(route('posts.store'));
};
</script>

<template>
    <Head title="Novo Artigo" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Escrever Artigo</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Título</label>
                            <input 
                                v-model="form.title"
                                type="text" 
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Ex: Como configurei meu servidor Linux..."
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Conteúdo (Markdown)</label>
                            <textarea 
                                v-model="form.content"
                                rows="15"
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 font-mono"
                                placeholder="# Introdução&#10;&#10;Escreva seu texto aqui..."
                            ></textarea>
                            <p class="text-xs text-gray-500 mt-2">Dica: Use **negrito**, # Títulos e ```código```.</p>
                        </div>

                        <div class="flex items-center">
                            <input 
                                v-model="form.is_published"
                                type="checkbox" 
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                            >
                            <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">Publicar imediatamente</span>
                        </div>

                        <button 
                            type="submit" 
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition"
                            :disabled="form.processing"
                        >
                            Salvar Artigo
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>