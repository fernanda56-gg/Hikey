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

        <!-- ? Contenedor de gráficas -->
        <div class="flex items-center justify-center gap-8 flex-col md:flex-row p-4">

            <!-- ! Contenedor de actividad reciente -->
            <div class="flex items-center md:px-4 px-0">
                <div
                    class="card md:w-96 w-86 max-w-3xl overflow-y-auto h-100 scrollbar-thin scroll-smooth bg-base-200 card-xs md:card-sm shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title md:text-xl text-lg font-black text-neutral">Actividades recientes</h2>

                        <!-- * Cuando existen logs -->
                        <ul class="space-y-4 mt-3">
                            <li v-for="(item, i) in recentActivity" :key="i"
                                :class="item.color"
                                class="flex flex-col gap-1 rounded-lg border border-base-300 bg-base-100 shadow-sm p-3">
                                <div class="flex items-center justify-start gap-1.5">
                                    <div :class="item.color"
                                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl">
                                        <component :is="getActivityIcon(item.icon)" class="size-4" weight="bold" />
                                    </div>
                                    <span class="text-sm font-light text-neutral">
                                        {{ item.text }}
                                    </span>
                                </div>

                                <time class="text-xs text-zinc-400">
                                    {{ formatDateTime(item.at) }}
                                </time>
                            </li>
                        </ul>

                        <!-- * Cuando aún no hay logs en el sistema -->
                        <div v-if="!recentActivity?.length"
                            class="flex items-center justify-center min-h-full gap-1 text-zinc-400/60">
                            <PhXCircle class="size-6" weight="bold" />
                            <span class="font-semibold text-base">Sin actividad reciente.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ! Contenedor de proyectos por estatus -->
            <div class="card md:w-96 w-86 bg-base-200 card-xs md:card-sm shadow-sm">
                <div class="card-body">
                    <h2 class="card-title md:text-xl text-lg font-black text-neutral">Estatus de proyectos</h2>
                    <VueApexCharts type="donut" height="215" :options="projectOptions" :series="projectSeries" />
                </div>
            </div>

            <!-- ! Contenedor de actividades por estatus -->
            <div class="card md:w-96 w-86 bg-base-200 card-xs md:card-sm shadow-sm">
                <div class="card-body">
                    <h2 class="card-title md:text-xl text-lg font-black text-neutral">Estatus de actividades</h2>
                    <VueApexCharts type="donut" height="215" :options="activitiesOptions" :series="activitiesSeries" />
                </div>
            </div>

            <!-- ! Contenedor de actividades a tiempo o en retraso -->
            <div class="card md:w-96 w-86 bg-base-200 card-xs md:card-sm shadow-sm">
                <div class="card-body">
                    <h2 class="card-title md:text-xl text-lg font-black text-neutral">Seguimiento de actividades</h2>
                    <VueApexCharts type="donut" height="215" :options="activitiesTimeOptions" :series="activitiesTimeSeries" />
                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { computed } from 'vue';
import { PhUser, PhArrowSquareOut, PhCircle, PhKanban, PhHandshake, PhUsersThree, PhClipboardText, PhPlus, PhPencilSimple, PhTrash, PhFileText, PhXCircle } from '@phosphor-icons/vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import IconBox from './IconBox.vue';
import VueApexCharts from 'vue3-apexcharts';

const props = defineProps({
    totalUsers: Number,
    userName: String,
    totalProjects: Number,
    totalClients: Number,
    totalTeams: Number,
    totalActivities: Number,
    companyId: Object,
    projectStats: Object,
    stats: Object,
    activityStats: Object,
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

// * estilos y fechas para el contenedor de log reciente
const activityIcons = {
    'PhPlus': PhPlus,
    'PhPencilSimple': PhPencilSimple,
    'PhTrash': PhTrash,
    'PhFileText': PhFileText,
}

const getActivityIcon = (icon) => {
    return activityIcons[icon]
}

function formatDateTime(value) {
    if (!value) return ''

    return new Date(value).toLocaleString('es-MX', {
        day: 'numeric',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit',
    })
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

// ! Actividades atrasadas y a tiempo
// * Obtener las estadísticas para graficas
const activitiesTimeSeries = computed(() => [
    Number(props.activityStats.on_time),
    Number(props.activityStats.late)
])

// * Configuración
const activitiesTimeOptions = {
    chart: { type: 'donut', toolbar: { show: false }
    },
    labels: [
        'A tiempo',
        'Atrasadas'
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
        '#F43F5E'
    ],
    legend: { position: 'right' },
    noData: { text: 'No hay datos disponibles' }
}
</script>
