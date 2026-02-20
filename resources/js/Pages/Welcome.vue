<script setup>
import { Head, Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    projects: { type: Array, required: true },
    posts: { type: Array, default: () => [] }
});

const formatDate = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('pt-BR', { day: 'numeric', month: 'long', year: 'numeric' }).format(date);
};

// Dados de Skills (Categorizados)
const skillCategories = [
    {
        title: 'Linguagens',
        items: [
            { name: 'Java', color: 'text-orange-400', bg: 'bg-orange-400/10', border: 'border-orange-400/20' },
            { name: 'PHP', color: 'text-indigo-400', bg: 'bg-indigo-400/10', border: 'border-indigo-400/20' },
            { name: 'Python', color: 'text-yellow-400', bg: 'bg-yellow-400/10', border: 'border-yellow-400/20' },
            { name: 'JavaScript', color: 'text-yellow-300', bg: 'bg-yellow-300/10', border: 'border-yellow-300/20' },
            { name: 'TypeScript', color: 'text-blue-400', bg: 'bg-blue-400/10', border: 'border-blue-400/20' },
            { name: 'SQL', color: 'text-blue-300', bg: 'bg-blue-300/10', border: 'border-blue-300/20' },
        ]
    },
    {
        title: 'Frameworks & Libs',
        items: [
            { name: 'Spring Boot', color: 'text-green-400', bg: 'bg-green-400/10', border: 'border-green-400/20' },
            { name: 'Laravel', color: 'text-red-400', bg: 'bg-red-400/10', border: 'border-red-400/20' },
            { name: 'Angular', color: 'text-red-500', bg: 'bg-red-500/10', border: 'border-red-500/20' },
            { name: 'Vue.js', color: 'text-emerald-400', bg: 'bg-emerald-400/10', border: 'border-emerald-400/20' },
            { name: 'React', color: 'text-cyan-400', bg: 'bg-cyan-400/10', border: 'border-cyan-400/20' },
            { name: 'Node.js', color: 'text-green-500', bg: 'bg-green-500/10', border: 'border-green-500/20' },
            { name: 'Django', color: 'text-emerald-600', bg: 'bg-emerald-600/10', border: 'border-emerald-600/20' },
            { name: 'Flask', color: 'text-slate-300', bg: 'bg-slate-500/10', border: 'border-slate-500/20' },
        ]
    },
    {
        title: 'Ferramentas & DB',
        items: [
            { name: 'Docker', color: 'text-sky-400', bg: 'bg-sky-400/10', border: 'border-sky-400/20' },
            { name: 'Git / GitHub', color: 'text-orange-500', bg: 'bg-orange-500/10', border: 'border-orange-500/20' },
            { name: 'PostgreSQL', color: 'text-blue-400', bg: 'bg-blue-400/10', border: 'border-blue-400/20' },
            { name: 'MongoDB', color: 'text-green-500', bg: 'bg-green-500/10', border: 'border-green-500/20' },
            { name: 'SQLite', color: 'text-sky-300', bg: 'bg-sky-300/10', border: 'border-sky-300/20' },
            { name: 'VS Code', color: 'text-blue-500', bg: 'bg-blue-500/10', border: 'border-blue-500/20' },
        ]
    },
    {
        title: 'Metodologias & Soft Skills',
        items: [
            { name: 'Scrum / Kanban', color: 'text-purple-400', bg: 'bg-purple-400/10', border: 'border-purple-400/20' },
            { name: 'Clean Code', color: 'text-purple-400', bg: 'bg-purple-400/10', border: 'border-purple-400/20' },
            { name: 'Liderança', color: 'text-pink-400', bg: 'bg-pink-400/10', border: 'border-pink-400/20' },
            { name: 'Resolução de Problemas', color: 'text-pink-400', bg: 'bg-pink-400/10', border: 'border-pink-400/20' },
        ]
    },
    {
        title: 'Idiomas',
        items: [
            { name: 'Inglês (B1)', color: 'text-slate-200', bg: 'bg-slate-700/50', border: 'border-slate-600' },
            { name: 'Espanhol (B2)', color: 'text-slate-200', bg: 'bg-slate-700/50', border: 'border-slate-600' },
        ]
    }
];

// Ícones SVG para os projetos
const icons = [
    `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M14 5.6V3a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v18a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1v-2.5"/><path d="M8 9h-.5A2.5 2.5 0 0 0 5 11.5v2A2.5 2.5 0 0 0 7.5 16H8"/><path d="M14 12h.5a2.5 2.5 0 0 1 2.5 2.5v2a2.5 2.5 0 0 1-2.5 2.5H14"/></svg>`,
    `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h20"/><path d="M5 12v-2a7 7 0 0 1 14 0v2"/><path d="M9 16a3 3 0 0 1 6 0"/><path d="M12 7v3"/></svg>`,
];
</script>

<template>
    <Head title="Newt - Portfólio & Blog" />

    <div class="min-h-screen bg-gray-50 text-black/50 dark:bg-slate-900 dark:text-white/50 selection:bg-indigo-500 selection:text-white overflow-x-hidden">
        
        <header class="w-full max-w-7xl mx-auto px-6 py-6 flex justify-between items-center relative z-20">
            <div class="flex items-center gap-2 font-bold text-xl text-slate-800 dark:text-white tracking-tighter">
                <div class="w-8 h-8 text-white">
                    <ApplicationLogo />
                </div>
                <span>NEWT<span class="text-indigo-500">.DEV</span></span>
            </div>
            
            <nav v-if="canLogin" class="flex gap-4">
                <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="text-sm font-medium hover:text-indigo-500 transition">Painel</Link>
                <template v-else>
                    <Link :href="route('login')" class="text-sm font-medium hover:text-indigo-500 transition">Acesso</Link>
                </template>
            </nav>
        </header>

        <main class="max-w-7xl mx-auto px-6 py-10 relative z-10">
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center mb-24 mt-4">
                
                <div class="space-y-8 z-10">
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-black text-slate-900 dark:text-white tracking-tight leading-tight">
                        Software de <br class="hidden md:block">
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-indigo-600">
                            Impacto Real.
                        </span>
                    </h1>
                    <p class="text-lg md:text-xl text-slate-600 dark:text-slate-400 max-w-lg leading-relaxed">
                        Olá, sou <strong>Elenilton Gomes</strong>. Desenvolvedor Full Stack focado na resolução de problemas complexos com código limpo e alta performance.
                    </p>

                    <div class="flex flex-wrap items-center gap-4">
                        <a href="https://wa.me/5581933000879" target="_blank" class="px-6 py-3 bg-green-600 hover:bg-green-500 text-white font-bold rounded-full transition flex items-center gap-2 shadow-lg shadow-green-500/20 transform hover:-translate-y-1">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.463 1.065 2.876 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            WhatsApp
                        </a>
                        <a href="/curriculo.pdf" target="_blank" class="px-6 py-3 border border-slate-700 hover:border-indigo-500 text-slate-700 dark:text-slate-300 hover:text-indigo-500 font-bold rounded-full transition flex items-center gap-2 transform hover:-translate-y-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Baixar CV
                        </a>
                        <div class="flex items-center gap-3 ml-2 pl-4 border-l border-slate-800">
                            <a href="https://www.linkedin.com/in/eleniltonsgomes/" target="_blank" class="text-slate-400 hover:text-[#0077b5] transition transform hover:scale-125">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </a>
                            <a href="https://github.com/niltongms" target="_blank" class="text-slate-400 hover:text-white transition transform hover:scale-125">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                            </a>
                            <a href="https://instagram.com/newtgms" target="_blank" class="text-slate-400 hover:text-pink-500 transition transform hover:scale-125">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="hidden lg:flex justify-end items-center w-full md:w-1/2 relative pr-4 lg:pr-10 h-full min-h-[400px]">
                    <svg class="w-[400px] h-[400px] text-orange-500/10 animate-[spin_80s_linear_infinite] absolute right-0" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="0.5">
                        <circle cx="50" cy="50" r="20" />
                        <line x1="50" y1="25" x2="50" y2="10" />
                        <line x1="50" y1="75" x2="50" y2="90" />
                        <line x1="25" y1="50" x2="10" y2="50" />
                        <line x1="75" y1="50" x2="90" y2="50" />
                        <line x1="32" y1="32" x2="22" y2="22" />
                        <line x1="68" y1="68" x2="78" y2="78" />
                        <line x1="32" y1="68" x2="22" y2="78" />
                        <line x1="68" y1="32" x2="78" y2="22" />
                    </svg>

                    <svg class="w-64 h-64 text-indigo-500/80 drop-shadow-[0_0_20px_rgba(99,102,241,0.2)] relative z-10 mr-10" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M100 180 L100 40 Q100 20 120 30" />
                        <path d="M100 120 Q60 120 60 90 L60 70" />
                        <path d="M100 90 Q140 90 140 60 L140 50" />
                        <path d="M40 180 L160 180" stroke-width="2" opacity="0.5" />
                    </svg>
                </div>
            </div>

            <section class="mb-20">
                <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
                    <span class="w-2 h-8 bg-indigo-500 rounded-full"></span>
                    Sobre Mim
                </h3>
                <div class="prose dark:prose-invert text-slate-600 dark:text-slate-300 leading-relaxed text-lg text-justify max-w-4xl">
                    <p>
                        Sou um Desenvolvedor Full Stack apaixonado por transformar desafios complexos em soluções elegantes e funcionais. Minha abordagem vai além de apenas escrever linhas de código; foco na entrega de software robusto, escalável e, acima de tudo, de fácil manutenção.
                    </p>
                    <p>
                        Com sólida experiência nos ecossistemas <strong>Java (Spring Boot)</strong> e <strong>PHP (Laravel)</strong>, e fluência em frameworks modernos como <strong>Angular</strong> e <strong>Vue.js</strong>, atuo como um verdadeiro resolutor de problemas. Utilizo <strong>Docker</strong> e práticas de DevOps para garantir ambientes consistentes e deploys seguros. Meu objetivo é criar valor real através da tecnologia, unindo excelência técnica com uma visão estratégica de produto.
                    </p>
                </div>
            </section>

            <section class="mb-24">
                <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-8 flex items-center gap-2">
                    <span class="w-2 h-8 bg-orange-500 rounded-full"></span>
                    Arsenal Tecnológico
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="category in skillCategories" :key="category.title" class="bg-slate-800/30 p-6 rounded-2xl border border-slate-700/50 hover:border-indigo-500/30 transition-colors h-full flex flex-col">
                        <h4 class="text-white font-bold mb-4 flex items-center gap-2 text-sm uppercase tracking-wider">
                            {{ category.title }}
                        </h4>
                        <div class="flex flex-wrap gap-2 content-start">
                            <span v-for="item in category.items" :key="item.name"
                                  :class="['px-3 py-1.5 rounded-lg text-xs font-bold border transition-all hover:scale-105 cursor-default', item.color, item.bg, item.border]">
                                {{ item.name }}
                            </span>
                        </div>
                    </div>
                </div>
            </section>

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
                <a v-for="(project, index) in projects" :key="project.id" :href="project.github_url" target="_blank"
                   class="group relative overflow-hidden rounded-3xl border border-slate-800/50 transition-all duration-500 hover:border-indigo-500/50 hover:shadow-2xl hover:shadow-indigo-500/20 bg-slate-900"
                   :class="[ index === 0 ? 'lg:col-span-2 lg:row-span-2 md:col-span-2 md:row-span-2' : 'col-span-1 row-span-1' ]">
                    
                    <div class="absolute inset-0 opacity-30 transition-opacity duration-700 group-hover:opacity-50"
                         :class="{
                             'bg-[radial-gradient(ellipse_at_top_left,_var(--tw-gradient-stops))] from-indigo-500 via-slate-900 to-slate-950': index % 4 === 0,
                             'bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-purple-500 via-slate-900 to-slate-950': index % 4 === 1,
                             'bg-[radial-gradient(ellipse_at_bottom_left,_var(--tw-gradient-stops))] from-blue-500 via-slate-900 to-slate-950': index % 4 === 2,
                             'bg-[radial-gradient(ellipse_at_bottom_right,_var(--tw-gradient-stops))] from-violet-500 via-slate-900 to-slate-950': index % 4 === 3,
                         }"></div>

                    <div class="absolute inset-0 flex items-center justify-center opacity-[0.15] mix-blend-overlay pointer-events-none transition-transform duration-700 group-hover:scale-110 group-hover:rotate-12">
                         <div v-html="icons[index % icons.length]" class="w-[150%] h-[150%] text-white transform -rotate-12 stroke-1"></div>
                    </div>

                    <div class="absolute inset-0 bg-repeat opacity-[0.05] mix-blend-overlay pointer-events-none" style="background-image: url('data:image/svg+xml,%3Csvg viewBox=%270 0 256 256%27 xmlns=%27http://www.w3.org/2000/svg%27%3E%3Cfilter id=%27noiseFilter%27%3E%3CfeTurbulence type=%27fractalNoise%27 baseFrequency=%276.29%27 numOctaves=%273%27 stitchTiles=%27stitch%27/%3E%3C/filter%3E%3Crect width=%27100%25%27 height=%27100%25%27 filter=%27url(%23noiseFilter)%27/%3E%3C/svg%3E');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/80 to-transparent/10"></div>

                    <div class="absolute inset-0 p-6 flex flex-col justify-between z-10">
                        <div class="flex justify-between items-start">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold text-white backdrop-blur-md border shadow-sm transition-colors bg-indigo-500/10 border-indigo-500/20 text-indigo-300">
                                {{ project.tech_stack || 'Code' }}
                            </span>
                            <span v-if="project.stars > 0" class="flex items-center text-amber-400 text-xs font-bold gap-1 bg-black/40 px-2 py-1 rounded-full border border-white/5">★ {{ project.stars }}</span>
                        </div>
                        <div class="transform transition-transform duration-300 translate-y-2 group-hover:translate-y-0">
                            <h3 class="font-bold text-white leading-tight transition-colors break-words text-xl mb-2">{{ project.title }}</h3>
                            <p class="text-slate-400 text-sm line-clamp-2 leading-relaxed" v-if="project.description">{{ project.description }}</p>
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
                    <Link v-for="post in posts" :key="post.id" :href="route('blog.show', post.slug)" class="group flex flex-col items-start cursor-pointer">
                        <div class="h-1 w-12 bg-slate-700 group-hover:bg-indigo-500 transition-colors duration-300 mb-5 rounded-full"></div>
                        <span class="text-xs font-mono text-indigo-400 mb-3 uppercase tracking-wider">{{ formatDate(post.published_at) }}</span>
                        <h3 class="text-xl font-bold text-slate-900 dark:text-slate-100 group-hover:text-indigo-400 transition-colors mb-3 leading-tight">{{ post.title }}</h3>
                        <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed line-clamp-3 mb-5">{{ post.content }}</p>
                        <span class="text-sm font-bold text-indigo-500 hover:text-indigo-400 transition mt-auto flex items-center gap-1">
                            Ler artigo <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                        </span>
                    </Link>
                </div>
            </div>

        </main>

        <footer class="py-10 text-center text-slate-500 text-xs font-bold uppercase tracking-widest border-t border-slate-200 dark:border-slate-800 mt-20">
            &copy; 2026 Elenilton Gomes. Todos os direitos reservados.
        </footer>
    </div>
</template>