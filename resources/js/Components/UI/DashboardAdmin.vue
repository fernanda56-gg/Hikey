<template>

    <!-- // *Contenedor principal -->
    <div class="bg-cross-pattern min-h-screen"> <!-- //? Diseño de puntos de fondo de dashboard -->

        <!-- * Bienvenida a usuario -->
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
                                <Link role="button" :href="route('manage-account.index')" class="btn btn-square btn-ghost text-neutral">
                                    <PhArrowSquareOut class="size-5" />
                                </Link>
                            </div>
                            <div class="flex items-start justify-start flex-col gap-2">
                                <p class="text-4xl font-semibold text-neutral font-stretch-250%">{{ totalUsers }}</p>
                                <div class="flex items-center justify-start gap-2">
                                    <PhCircle class="size-2 text-[#2563EB]" weight="fill" />
                                    <span class="text-sm font-extralight text-zinc-400">Usuarios registrados</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- ! Card de Empresas -->
                <div class="flex items-center justify-center w-full">
                    <div class="card card-xs md:card-sm md:w-96 w-80 bg-base-200 shadow-md">
                        <div class="card-body">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-start gap-2">
                                    <IconBox color="purple">
                                        <PhBuildingOffice class="size-6" />
                                    </IconBox>
                                    <h2 class="card-title text-xl uppercase font-black text-neutral">Empresas</h2>
                                </div>
                                <Link role="button" :href="route('companies.index')" class="btn btn-square btn-ghost text-neutral">
                                    <PhArrowSquareOut class="size-5" />
                                </Link>
                            </div>
                            <div class="flex items-start justify-start flex-col gap-2">
                                <p class="text-4xl font-semibold text-neutral font-stretch-250%">{{ totalCompanies }}</p>
                                <div class="flex items-center justify-start gap-2">
                                    <PhCircle class="size-2 text-[#7C3AED]" weight="fill" />
                                    <span class="text-sm font-extralight text-zinc-400">Empresas registradas</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- ! Card de proyectos -->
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
                                    <span class="text-sm font-extralight text-zinc-400">Proyectos registrados</span>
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
                                        <PhHandshake class="size-6"  />
                                    </IconBox>
                                    <h2 class="card-title text-xl uppercase font-black text-neutral">Clientes</h2>
                                </div>
                                <Link role="button" :href="route('clients.index')" class="btn btn-square btn-ghost text-neutral">
                                    <PhArrowSquareOut class="size-5" />
                                </Link>
                            </div>
                            <div class="flex items-start justify-start flex-col gap-2">
                                <p class="text-4xl font-semibold text-neutral font-stretch-250%">{{ totalClients }}</p>
                                <div class="flex items-center justify-start gap-2">
                                    <PhCircle class="size-2 text-[#EA580C]" weight="fill" />
                                    <span class="text-sm font-extralight text-zinc-400">Clientes registrados</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- ! Card de equipos -->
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
                                    <span class="text-sm font-extralight text-zinc-400">Equipos registrados</span>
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
                                    <span class="text-sm font-extralight text-zinc-400">Actividades registradas</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <VueApexCharts
        type="donut"
        height="320"
        :options="options"
        :series="series"
    />
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { PhUser, PhBuildingOffice, PhKanban, PhHandshake, PhUsersThree, PhClipboardText, PhCircle, PhArrowSquareOut } from '@phosphor-icons/vue';
import IconBox from './IconBox.vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import VueApexCharts from 'vue3-apexcharts';

const props = defineProps({
    totalUsers: Number,
    totalCompanies: Number,
    totalProjects: Number,
    totalClients: Number,
    totalTeams: Number,
    totalActivities: Number,
    userName: String,
    stats: {
        type: Object,
        default: () => ({
            disponibles: 0,
            progreso: 0,
            revision: 0,
            completadas: 0
        })
    }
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

// * Obtener las estadisticas para graficas
const series = computed(() => [
    Number(props.stats.disponibles),
    Number(props.stats.progreso),
    Number(props.stats.revision),
    Number(props.stats.completadas)
])

// Configuración
const options = {
    chart: {
        type: 'donut',
        toolbar: {
            show: false
        }
    },
    labels: [
        'Disponibles',
        'En progreso',
        'En revisión',
        'Completadas'
    ],
    colors: [
        '#3B82F6',
        '#F59E0B',
        '#8B5CF6',
        '#10B981'
    ],
    legend: {
        position: 'bottom'
    },
    noData: {
        text: 'No hay datos disponibles'
    }
}

console.log('Series:', series.value)

// todo: cambiar grafica pie a barra y dejar quese vea bien
</script>
