<template>

    <!-- * Contenedor principal -->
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
                                    <span class="text-sm font-light text-zinc-400">Usuarios registrados</span>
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
                                    <span class="text-sm font-light text-zinc-400">Empresas registradas</span>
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
                                    <span class="text-sm font-light text-zinc-400">Clientes registrados</span>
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

        <!-- ? Contenedor de actividades recientes -->
        <div class="">
            <div class="card w-96 bg-base-200 card-xs md:card-sm shadow-sm">
                <div class="card-body">
                    <h2 class="card-title text-lg font-black text-neutral">Actividades recientes</h2>
                    <ul class="space-y-2">
                        <li v-for="(item, i) in recentActivity" :key="i" class="flex justify-between gap-2 text-sm">
                            <span>{{ item.text }}</span>
                            <time class="text-xs text-slate-400">{{ formatDateTime(item.at) }}</time>
                        </li>
                    </ul>
                    <div v-if="!recentActivity?.length" class="flex items-center justify-start gap-1 text-zinc-400/60">
                        <PhX class="size-5" />
                        <span class="font-semibold text-base">Sin actividad reciente.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- * Contenedor de gráficas -->
        <div class="flex items-center justify-center gap-4 flex-col md:flex-row p-4">

            <!-- ! Contenedor de gráfico de usuarios -->
            <div class="card w-96 bg-base-200 card-xs md:card-sm shadow-sm">
                <div class="card-body">
                    <h2 class="card-title text-lg font-black text-neutral">Roles de usuario</h2>
                    <VueApexCharts type="donut" height="215" :options="roleOptions" :series="roleSeries" />
                </div>
            </div>

            <!-- ! Contenedor de gráfico de proyectos -->
            <div class="card w-96 bg-base-200 card-xs md:card-sm shadow-sm">
                <div class="card-body">
                    <h2 class="card-title text-lg font-black text-neutral">Estatus de proyectos</h2>
                    <VueApexCharts type="donut" height="215" :options="projectOptions" :series="projectSeries" />
                </div>
            </div>

            <!-- ! Contenedor de gráfico de actividades -->
            <div class="card w-96 bg-base-200 card-xs md:card-sm shadow-sm">
                <div class="card-body">
                    <h2 class="card-title text-lg font-black text-neutral">Estatus de actividades</h2>
                    <VueApexCharts type="donut" height="215" :options="activitiesOptions" :series="activitiesSeries" />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { PhUser, PhBuildingOffice, PhKanban, PhHandshake, PhUsersThree, PhClipboardText, PhCircle, PhArrowSquareOut, PhX } from '@phosphor-icons/vue';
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
    stats: Object,
    roleStats: Object,
    projectStats: Object,
    recentActivity: Object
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

function formatDateTime(value) {
    if (!value) return ''

    return new Date(value).toLocaleString('es-MX', {
        day: '2-digit',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit',
    })
}

// ! Actividades

// * Obtener las estadisticas para graficas
const activitiesSeries = computed(() => [
    Number(props.stats.disponibles),
    Number(props.stats.progreso),
    Number(props.stats.revision),
    Number(props.stats.completadas)
])

// * Configuración
const activitiesOptions = {
    chart: { type: 'donut', toolbar: { show: false }
    },
    labels: [
        'Disponibles',
        'En progreso',
        'En revisión',
        'Completadas'
    ],
    plotOptions: {
        pie: {
            borderRadius: 3,
            spacing: 5,
            donut: {
                size: '62%',
            },
        },
    },
    stroke: { width: 0, },
    colors: [
        '#3B82F6',
        '#10B981',
        '#F59E0B',
        '#F43F5E'
    ],
    legend: { position: 'right' },
    noData: { text: 'No hay datos disponibles' }
}

// ! Usuarios

// * Obtener las estadisticas para graficas
const roleOrder = ['admin', 'manager', 'team-leader', 'user']

const roleLabels = {
    admin: 'Admin',
    manager: 'Manager',
    'team-leader': 'Líder de equipo',
    user: 'Usuario',
}

const roleSeries = computed(() =>
    roleOrder.map(r => Number(props.roleStats?.[r] ?? 0))
)

// * Configuración
const roleOptions = {
    chart: { id: 'usuarios-rol', toolbar: { show: false } },
    labels: roleOrder.map(r => roleLabels[r]),
    plotOptions: {
        pie: {
            borderRadius: 3,
            spacing: 5,
            donut: {
                size: '62%',
            },
        },
    },
    colors: [ '#3B82F6',
        '#10B981',
        '#F59E0B',
        '#F43F5E'],
    legend: { position: 'right' },
    stroke: { width: 0, },
    noData: { text: 'No hay datos disponibles' },
}

// ! Proyectos

// * Obtener las estadisticas para graficas
const projectSeries = computed(() => [
    Number(props.projectStats.pendiente),
    Number(props.projectStats.progreso),
    Number(props.projectStats.completado),
])

// * Configuración
const projectOptions = {
    chart: { type: 'donut', toolbar: { show: false }
    },
    labels: [
        'Pendientes',
        'En progreso',
        'Completados'
    ],
    colors: [
        '#3B82F6',
        '#10B981',
        '#F59E0B',
        '#F43F5E'
    ],
    legend: { position: 'right' },
    plotOptions: {
        pie: {
            borderRadius: 3,
            spacing: 5,
            donut: {
                size: '62%',
            },
        },
    },
    stroke: { width: 0, },
    noData: { text: 'No hay datos disponibles' }
}
</script>
