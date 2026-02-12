<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    projects: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <Head title="Portfólio & Blog" />

    <div class="min-h-screen bg-gray-50 text-black/50 dark:bg-slate-900 dark:text-white/50 selection:bg-indigo-500 selection:text-white">
        
        <header class="w-full max-w-7xl mx-auto px-6 py-6 flex justify-between items-center">
            <div class="font-bold text-xl text-slate-800 dark:text-white tracking-tighter">
                NEWT<span class="text-indigo-500">.DEV.BR</span>
            </div>
            
            <nav v-if="canLogin" class="flex gap-4">
                <Link
                    v-if="$page.props.auth.user"
                    :href="route('dashboard')"
                    class="text-sm font-medium hover:text-indigo-500 transition"
                >
                    Dashboard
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
                <p class="text-lg md:text-xl text-slate-600 dark:text-slate-400 max-w-2xl">
                    Portfólio de Elenilton Gomes. Desenvolvedor Full Stack focado em  Java | Spring Boot | Angular | PHP | VueJs | Typescript | Infraestrutura escalável e Segura.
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
                    class="group relative overflow-hidden rounded-3xl bg-slate-900 border border-slate-800 transition-all duration-500 hover:border-indigo-500/50 hover:shadow-2xl hover:shadow-indigo-500/20"
                    :class="[
                        // Lógica: O primeiro item (index 0) ocupa 2x2. O resto é 1x1.
                        index === 0 ? 'lg:col-span-2 lg:row-span-2 md:col-span-2 md:row-span-2' : 'col-span-1 row-span-1'
                    ]"
                >
                    <div class="absolute inset-0 transition-transform duration-700 group-hover:scale-105">
                        <img 
                            v-if="project.image_url"
                            :src="project.image_url" 
                            class="w-full h-full object-cover opacity-50 group-hover:opacity-40 transition-opacity"
                        />
                        <div v-else class="w-full h-full opacity-30" 
                             :class="index % 2 === 0 ? 'bg-gradient-to-br from-indigo-900 to-slate-900' : 'bg-gradient-to-br from-violet-900 to-slate-900'">
                        </div>
                    </div>

                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>

                    <div class="absolute inset-0 p-6 flex flex-col justify-between z-10">
                        <div class="flex justify-between items-start">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-white/10 text-white backdrop-blur-md border border-white/10 shadow-sm">
                                {{ project.tech_stack || 'Code' }}
                            </span>
                            
                            <span v-if="project.stars > 0" class="flex items-center text-amber-400 text-xs font-bold gap-1 bg-black/40 px-2 py-1 rounded-full border border-white/5">
                                ★ {{ project.stars }}
                            </span>
                        </div>

                        <div class="transform transition-transform duration-300 translate-y-2 group-hover:translate-y-0">
                            <h3 class="font-bold text-white leading-tight group-hover:text-indigo-300 transition-colors"
                                :class="index === 0 ? 'text-3xl mb-3' : 'text-xl mb-2'">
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

        </main>

        <footer class="py-10 text-center text-slate-500 text-xs font-bold uppercase tracking-widest border-t border-slate-200 dark:border-slate-800 mt-20">
            &copy; 2026 Newt.dev.br
        </footer>
    </div>
</template>