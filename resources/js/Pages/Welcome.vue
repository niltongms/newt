<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    projects: {
        type: Array,
        required: true,
    },
    posts: {
        type: Array,
        default: () => [],
    }
});

// Função para formatar datas (Padrão BR)
const formatDate = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('pt-BR', { day: 'numeric', month: 'long', year: 'numeric' }).format(date);
};

const icons = [
    // 0: Mandacaru (Cacto)
    `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M14 5.6V3a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v18a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1v-2.5"/><path d="M8 9h-.5A2.5 2.5 0 0 0 5 11.5v2A2.5 2.5 0 0 0 7.5 16H8"/><path d="M14 12h.5a2.5 2.5 0 0 1 2.5 2.5v2a2.5 2.5 0 0 1-2.5 2.5H14"/></svg>`,
    // 1: Chapéu de Couro (Vaqueiro)
    `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h20"/><path d="M5 12v-2a7 7 0 0 1 14 0v2"/><path d="M9 16a3 3 0 0 1 6 0"/><path d="M12 7v3"/></svg>`,
    // 2: Sol do Sertão
    `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><path d="M12 1v2"/><path d="M12 21v2"/><path d="M4.22 4.22l1.42 1.42"/><path d="M18.36 18.36l1.42 1.42"/><path d="M1 12h2"/><path d="M21 12h2"/><path d="M4.22 19.78l1.42-1.42"/><path d="M18.36 5.64l1.42-1.42"/></svg>`,
    // 3: Sanfona (Acordeão)
    `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4v16"/><path d="M21 4v16"/><path d="M7 4v16"/><path d="M17 4v16"/><path d="M3 8h4"/><path d="M3 16h4"/><path d="M17 8h4"/><path d="M17 16h4"/><path d="M7 6l5-2 5 2v12l-5 2-5-2z"/></svg>`
];
</script>

<template>
    <Head title="Portfólio & Blog" />

    <div class="min-h-screen bg-gray-50 text-black/50 dark:bg-slate-900 dark:text-white/50 selection:bg-indigo-500 selection:text-white">
        
        <header class="w-full max-w-7xl mx-auto px-6 py-6 flex justify-between items-center">
            <div class="font-bold text-xl text-slate-800 dark:text-white tracking-tighter">
                NEWT<span class="text-indigo-500">.DEV</span>
            </div>
            
            <nav v-if="canLogin" class="flex gap-4">
                <Link
                    v-if="$page.props.auth.user"
                    :href="route('dashboard')"
                    class="text-sm font-medium hover:text-indigo-500 transition"
                >
                    Painel
                </Link>
                <template v-else>
                    <Link
                        :href="route('login')"
                        class="text-sm font-medium hover:text-indigo-500 transition"
                    >
                        Log in
                    </Link>
                </template>
            </nav>
        </header>

        <main class="max-w-7xl mx-auto px-6 py-10">
            
            <div class="mb-20 space-y-4">
                <h1 class="text-5xl md:text-7xl font-black text-slate-900 dark:text-white tracking-tight leading-tight">
                    Software de <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 to-purple-600">
                        Impacto Real.
                    </span>
                </h1>
                <p class="text-lg md:text-xl text-slate-600 dark:text-slate-400 max-w-2xl leading-relaxed">
                    Portfólio de <strong>Elenilton Gomes</strong>. Desenvolvedor Full Stack focado em 
                    <span class="text-indigo-400">Java</span> | 
                    <span class="text-indigo-400">Spring Boot</span> | 
                    <span class="text-indigo-400">Angular</span> | 
                    <span class="text-indigo-400">PHP</span> | 
                    <span class="text-indigo-400">Vue.js</span> | 
                    <span class="text-indigo-400">TypeScript</span> | 
                    Infraestrutura Escalável e Segura.
                </p>
            </div>

            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <span class="w-2 h-8 bg-indigo-500 rounded-full shadow-[0_0_15px_rgba(99,102,241,0.5)]"></span>
                    Projetos em Destaque
                </h2>
                <a href="https://github.com/niltongms" target="_blank" class="text-xs font-bold text-slate-500 hover:text-indigo-400 uppercase tracking-widest transition flex items-center gap-1">
                    Ver GitHub <span class="text-lg leading-none">&rarr;</span>
                </a>
            </div>

            <div v-if="projects.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 auto-rows-[240px]">
                
                <a 
                    v-for="(project, index) in projects" 
                    :key="project.id"
                    :href="project.github_url"
                    target="_blank"
                    class="group relative overflow-hidden rounded-3xl border border-slate-800/50 transition-all duration-500 hover:border-indigo-500/50 hover:shadow-2xl hover:shadow-indigo-500/20 bg-slate-900"
                    :class="[
                        index === 0 ? 'lg:col-span-2 lg:row-span-2 md:col-span-2 md:row-span-2' : 'col-span-1 row-span-1'
                    ]"
                >
                    <div class="absolute inset-0 opacity-30 transition-opacity duration-700 group-hover:opacity-50"
                         :class="{
                             'bg-[radial-gradient(ellipse_at_top_left,_var(--tw-gradient-stops))] from-indigo-500 via-slate-900 to-slate-950': index % 4 === 0,
                             'bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-purple-500 via-slate-900 to-slate-950': index % 4 === 1,
                             'bg-[radial-gradient(ellipse_at_bottom_left,_var(--tw-gradient-stops))] from-blue-500 via-slate-900 to-slate-950': index % 4 === 2,
                             'bg-[radial-gradient(ellipse_at_bottom_right,_var(--tw-gradient-stops))] from-violet-500 via-slate-900 to-slate-950': index % 4 === 3,
                         }"
                    ></div>

                    <div class="absolute inset-0 flex items-center justify-center opacity-[0.15] mix-blend-overlay pointer-events-none transition-transform duration-700 group-hover:scale-110 group-hover:rotate-12">
                         <div v-html="icons[index % icons.length]" class="w-[150%] h-[150%] text-white transform -rotate-12 stroke-1"></div>
                    </div>

                    <div class="absolute inset-0 bg-repeat opacity-[0.05] mix-blend-overlay pointer-events-none" style="background-image: url('data:image/svg+xml,%3Csvg viewBox=%270 0 256 256%27 xmlns=%27http://www.w3.org/2000/svg%27%3E%3Cfilter id=%27noiseFilter%27%3E%3CfeTurbulence type=%27fractalNoise%27 baseFrequency=%276.29%27 numOctaves=%273%27 stitchTiles=%27stitch%27/%3E%3C/filter%3E%3Crect width=%27100%25%27 height=%27100%25%27 filter=%27url(%23noiseFilter)%27/%3E%3C/svg%3E');"></div>

                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/80 to-transparent/10"></div>

                    <div class="absolute inset-0 p-6 flex flex-col justify-between z-10">
                        <div class="flex justify-between items-start">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold text-white backdrop-blur-md border shadow-sm transition-colors"
                                :class="{
                                    'bg-indigo-500/10 border-indigo-500/20 text-indigo-300': index % 4 === 0,
                                    'bg-purple-500/10 border-purple-500/20 text-purple-300': index % 4 === 1,
                                    'bg-blue-500/10 border-blue-500/20 text-blue-300': index % 4 === 2,
                                    'bg-violet-500/10 border-violet-500/20 text-violet-300': index % 4 === 3,
                                }"
                            >
                                {{ project.tech_stack || 'Code' }}
                            </span>
                            
                            <span v-if="project.stars > 0" class="flex items-center text-amber-400 text-xs font-bold gap-1 bg-black/40 px-2 py-1 rounded-full border border-white/5">
                                ★ {{ project.stars }}
                            </span>
                        </div>

                        <div class="transform transition-transform duration-300 translate-y-2 group-hover:translate-y-0">
                            <h3 class="font-bold text-white leading-tight transition-colors break-words"
                                :class="[
                                    index === 0 ? 'text-3xl mb-3' : 'text-xl mb-2',
                                    index % 4 === 0 ? 'group-hover:text-indigo-300' : '',
                                    index % 4 === 1 ? 'group-hover:text-purple-300' : '',
                                    index % 4 === 2 ? 'group-hover:text-blue-300' : '',
                                    index % 4 === 3 ? 'group-hover:text-violet-300' : '',
                                ]">
                                {{ project.title }}
                            </h3>
                            
                            <p class="text-slate-400 text-sm line-clamp-2 leading-relaxed" v-if="project.description">
                                {{ project.description }}
                            </p>
                        </div>
                    </div>
                </a>
            </div>

            <div v-else class="text-center py-20 border border-dashed border-slate-700 rounded-3xl bg-slate-800/30">
                <p class="text-slate-400 font-medium">Nenhum projeto em destaque no momento.</p>
            </div>


            <div v-if="posts && posts.length > 0" class="mt-32">
                <div class="flex items-center justify-between mb-10 border-b border-slate-800 pb-4">
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <span class="w-2 h-8 bg-pink-500 rounded-full shadow-[0_0_15px_rgba(236,72,153,0.5)]"></span>
                        Últimas Publicações
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                    <div v-for="post in posts" :key="post.id" class="group flex flex-col items-start cursor-pointer">
                        <div class="h-1 w-12 bg-slate-700 group-hover:bg-indigo-500 transition-colors duration-300 mb-5 rounded-full"></div>
                        
                        <span class="text-xs font-mono text-indigo-400 mb-3 uppercase tracking-wider">
                            {{ formatDate(post.published_at) }}
                        </span>

                        <h3 class="text-xl font-bold text-slate-900 dark:text-slate-100 group-hover:text-indigo-400 transition-colors mb-3 leading-tight">
                            {{ post.title }}
                        </h3>

                        <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed line-clamp-3 mb-5">
                            {{ post.content }}
                        </p>

                        <span class="text-sm font-bold text-indigo-500 hover:text-indigo-400 transition mt-auto flex items-center gap-1">
                            Ler artigo <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                        </span>
                    </div>
                </div>
            </div>

        </main>

        <footer class="py-10 text-center text-slate-500 text-xs font-bold uppercase tracking-widest border-t border-slate-200 dark:border-slate-800 mt-20">
            &copy; 2026 Elenilton Gomes. Todos os direitos reservados.
        </footer>
    </div>
</template>