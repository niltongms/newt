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

// URLs para compartilhamento (Geradas no navegador do visitante)
const shareLinks = computed(() => {
    // Verificação de segurança para o servidor não quebrar
    if (typeof window === 'undefined') return { linkedin: '#', twitter: '#', whatsapp: '#' };

    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent(props.post.title);

    return {
        linkedin: `https://www.linkedin.com/sharing/share-offsite/?url=${url}`,
        twitter: `https://twitter.com/intent/tweet?text=${title}&url=${url}`,
        whatsapp: `https://api.whatsapp.com/send?text=${title}%20${url}`
    };
});
</script>

<template>
    <Head :title="post.title" />

    <div class="min-h-screen bg-gray-50 text-black/80 dark:bg-slate-900 dark:text-white/80 selection:bg-indigo-500 selection:text-white flex flex-col">
        
        <header class="w-full max-w-4xl mx-auto px-6 py-8 flex justify-between items-center">
            <Link :href="route('home')" class="w-10 h-10 text-indigo-500 hover:scale-110 transition duration-300">
                <ApplicationLogo />
            </Link>
            <Link :href="route('home')" class="text-xs font-bold uppercase tracking-widest text-slate-500 hover:text-indigo-400 flex items-center gap-2 transition duration-300">
                <span>&larr;</span> Voltar
            </Link>
        </header>

        <article class="flex-grow max-w-3xl mx-auto px-6 pb-20 mt-6 w-full">
            <div class="mb-12 text-center border-b border-gray-200 dark:border-slate-800 pb-12">
                <span class="text-xs font-mono text-indigo-500 uppercase tracking-widest mb-4 block">
                    {{ formattedDate }}
                </span>
                <h1 class="text-3xl md:text-5xl font-black text-slate-900 dark:text-white leading-tight mb-8">
                    {{ post.title }}
                </h1>
                
                <div class="flex justify-center items-center gap-4">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-widest mr-2">Compartilhar:</span>
                    
                    <a :href="shareLinks.linkedin" target="_blank" rel="noopener noreferrer" 
                       class="p-3 bg-[#0077b5]/10 text-[#0077b5] rounded-full hover:bg-[#0077b5] hover:text-white transition transform hover:-translate-y-1 duration-300" 
                       title="Compartilhar no LinkedIn">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>

                    <a :href="shareLinks.twitter" target="_blank" rel="noopener noreferrer" 
                       class="p-3 bg-[#1DA1F2]/10 text-[#1DA1F2] rounded-full hover:bg-[#1DA1F2] hover:text-white transition transform hover:-translate-y-1 duration-300" 
                       title="Compartilhar no Twitter">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>

                    <a :href="shareLinks.whatsapp" target="_blank" rel="noopener noreferrer" 
                       class="p-3 bg-[#25D366]/10 text-[#25D366] rounded-full hover:bg-[#25D366] hover:text-white transition transform hover:-translate-y-1 duration-300" 
                       title="Compartilhar no WhatsApp">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.463 1.065 2.876 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    </a>
                </div>
            </div>

            <div class="prose prose-lg prose-slate dark:prose-invert max-w-none">
                <div class="whitespace-pre-wrap leading-relaxed font-serif text-lg text-justify text-slate-700 dark:text-slate-300">
                    {{ post.content }}
                </div>
            </div>
        </article>

        <footer class="py-10 text-center text-slate-500 text-xs font-bold uppercase tracking-widest border-t border-slate-200 dark:border-slate-800 mt-20">
            &copy; 2026 Elenilton Gomes. Todos os direitos reservados.
        </footer>
    </div>
</template>