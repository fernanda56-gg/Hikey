<template>

    <!-- * Contenedor principal -->
    <div class="bg-cross-pattern min-h-screen"> <!-- //? Diseño de puntos de fondo de dashboard -->

        <!-- * Mensaje de bienvenida al usuario -->
        <div class="flex items-start justify-center flex-col gap-1.5 p-4 md:px-16">
            <span class="text-2xl text-neutral font-black">¡Qué bueno tenerte de vuelta, {{ userName }}!</span>
            <span class="text-xs text-neutral font-semibold">{{ nowDate }}</span>
        </div>

        <!-- ! Contenedor de cards -->
        <div class="flex items-center justify-center mt-4 md:p-4">
            <div class="grid sm:grid-cols-1 md:grid-cols-4 gap-x-8 gap-y-8">

                <!-- ! Card de usuarios -->
                <div class="flex items-center justify-center w-full">
                    <div class="card card-xs md:card-sm md:w-96 w-80 bg-base-200 shadow-md">
                        <div class="card-body">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-start gap-2">
                                    <IconBox color="blue">
                                        <PhUser class="size-6" />
                                    </IconBox>
                                    <h2 class="card-title text-xl uppercase font-black text-neutral">Usuarios</h2>
                                </div>
                                <Link role="button" :href="route('companies.listMember', companyId)" class="btn btn-square btn-ghost text-neutral">
                                    <PhArrowSquareOut class="size-5" />
                                </Link>
                            </div>
                            <div class="flex items-start justify-start flex-col gap-2">
                                <p class="text-4xl font-semibold text-neutral font-stretch-250%">{{ totalUsers }}</p>
                                <div class="flex items-center justify-start gap-2">
                                    <PhCircle class="size-2 text-[#2563EB]" weight="fill" />
                                    <span class="text-sm font-light text-zinc-400">Usuarios registrados</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ! Card de proyectos  -->
                <div class="flex items-center justify-center w-full">
                    <div class="card card-xs md:card-sm md:w-96 w-80 bg-base-200 shadow-md">
                        <div class="card-body">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-start gap-2">
                                    <IconBox color="cyan">
                                        <PhKanban class="size-6" />
                                    </IconBox>
                                    <h2 class="card-title text-xl uppercase font-black text-neutral">Proyectos</h2>
                                </div>
                                <Link role="button" :href="route('projects.index')" class="btn btn-square btn-ghost text-neutral">
                                    <PhArrowSquareOut class="size-5" />
                                </Link>
                            </div>
                            <div class="flex items-start justify-start flex-col gap-2">
                                <p class="text-4xl font-semibold text-neutral font-stretch-250%">{{ totalProjects }}</p>
                                <div class="flex items-center justify-start gap-2">
                                    <PhCircle class="size-2 text-[#0891B2]" weight="fill" />
                                    <span class="text-sm font-light text-zinc-400">Proyectos registrados</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- ! Card de clientes -->
                <div class="flex items-center justify-center w-full">
                    <div class="card card-xs md:card-sm md:w-96 w-80 bg-base-200 shadow-md">
                        <div class="card-body">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-start gap-2">
                                    <IconBox color="orange">
                                        <PhHandshake class="size-6" />
                                    </IconBox>
                                    <h2 class="card-title text-xl uppercase font-black text-neutral">Clientes</h2>
                                </div>
                                <Link role="button" :href="route('clients.index')"
                                    class="btn btn-square btn-ghost text-neutral">
                                    <PhArrowSquareOut class="size-5" />
                                </Link>
                            </div>
                            <div class="flex items-start justify-start flex-col gap-2">
                                <p class="text-4xl font-semibold text-neutral font-stretch-250%">{{ totalClients }}</p>
                                <div class="flex items-center justify-start gap-2">
                                    <PhCircle class="size-2 text-[#EA580C]" weight="fill" />
                                    <span class="text-sm font-light text-zinc-400">Clientes registrados</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ! Card de teams -->
                <div class="flex items-center justify-center w-full">
                    <div class="card card-xs md:card-sm md:w-96 w-80 bg-base-200 shadow-md">
                        <div class="card-body">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-start gap-2">
                                    <IconBox color="green">
                                        <PhUsersThree class="size-6"  />
                                    </IconBox>
                                    <h2 class="card-title text-xl uppercase font-black text-neutral">Equipos</h2>
                                </div>
                                <Link role="button" :href="route('projects.index')" class="btn btn-square btn-ghost text-neutral">
                                    <PhArrowSquareOut class="size-5" />
                                </Link>
                            </div>
                            <div class="flex items-start justify-start flex-col gap-2">
                                <p class="text-4xl font-semibold text-neutral font-stretch-250%">{{ totalTeams }}</p>
                                <div class="flex items-center justify-start gap-2">
                                    <PhCircle class="size-2 text-[#059669]" weight="fill" />
                                    <span class="text-sm font-light text-zinc-400">Equipos registrados</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ! Card de actividades -->
                <div class="flex items-center justify-center w-full">
                    <div class="card card-xs md:card-sm md:w-96 w-80 bg-base-200 shadow-md">
                        <div class="card-body">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-start gap-2">
                                    <IconBox color="pink">
                                        <PhClipboardText class="size-6"  />
                                    </IconBox>
                                    <h2 class="card-title text-xl uppercase font-black text-neutral">Actividades</h2>
                                </div>
                                <Link role="button" :href="route('projects.index')" class="btn btn-square btn-ghost text-neutral">
                                    <PhArrowSquareOut class="size-5" />
                                </Link>
                            </div>
                            <div class="flex items-start justify-start flex-col gap-2">
                                <p class="text-4xl font-semibold text-neutral font-stretch-250%">{{ totalActivities }}</p>
                                <div class="flex items-center justify-start gap-2">
                                    <PhCircle class="size-2 text-[#F472B6]" weight="fill" />
                                    <span class="text-sm font-light text-zinc-400">Actividades registradas</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { computed } from 'vue';
import { PhUser, PhArrowSquareOut, PhCircle, PhKanban, PhHandshake, PhUsersThree, PhClipboardText } from '@phosphor-icons/vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import IconBox from './IconBox.vue';

const props = defineProps({
    totalUsers: Number,
    userName: String,
    totalProjects: Number,
    totalClients: Number,
    totalTeams: Number,
    totalActivities: Number,
    companyId: Object
})

// * obtener fecha actual
const nowDate = computed( () => {
    return new Intl.DateTimeFormat('es-MX', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    }).format(new Date());
})
</script>
