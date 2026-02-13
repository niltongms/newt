<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const props = defineProps({
    post: Object,
});

const formattedDate = computed(() => {
    return new Intl.DateTimeFormat('pt-BR', { 
        day: 'numeric', month: 'long', year: 'numeric' 
    }).format(new Date(props.post.published_at || props.post.created_at));
});

// URL para compartilhamento no LinkedIn
const shareUrl = computed(() => {
    const currentUrl = window.location.href; 
    return `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(currentUrl)}`;
});
</script>

<template>
    <Head :title="post.title" />

    <div class="min-h-screen bg-gray-50 text-black/80 dark:bg-slate-900 dark:text-white/80 selection:bg-indigo-500 selection:text-white flex flex-col">
        
        <header class="w-full max-w-4xl mx-auto px-6 py-8 flex justify-between items-center">
            <Link :href="route('home')" class="w-12 h-12 text-slate-900 dark:text-white hover:text-indigo-500 transition">
                <ApplicationLogo />
            </Link>
            <Link :href="route('home')" class="text-sm font-bold uppercase tracking-widest text-slate-500 hover:text-indigo-400">
                &larr; Voltar para Home
            </Link>
        </header>

        <article class="flex-grow max-w-3xl mx-auto px-6 pb-20 mt-10">
            <div class="mb-12 text-center border-b border-gray-200 dark:border-gray-800 pb-12">
                <span class="text-xs font-mono text-indigo-500 uppercase tracking-widest mb-4 block">
                    {{ formattedDate }}
                </span>
                <h1 class="text-3xl md:text-5xl font-black text-slate-900 dark:text-white leading-tight mb-8">
                    {{ post.title }}
                </h1>
                
                <a :href="shareUrl" target="_blank" rel="noopener noreferrer" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-[#0077b5] hover:bg-[#005e93] text-white text-sm font-bold rounded-full transition shadow-lg shadow-blue-500/30">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    Compartilhar no LinkedIn
                </a>
            </div>

            <div class="prose prose-lg prose-slate dark:prose-invert max-w-none">
                <div class="whitespace-pre-wrap leading-relaxed font-serif text-lg text-justify">
                    {{ post.content }}
                </div>
            </div>
        </article>

        <footer class="py-10 text-center text-slate-500 text-xs font-bold uppercase tracking-widest border-t border-slate-200 dark:border-slate-800">
            &copy; 2026 Elenilton Gomes.
        </footer>
    </div>
</template>