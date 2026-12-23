<template>
    <!-- * Contenedor principal -->
    <div class="bg-cross-pattern min-h-screen"> <!-- //? Diseño de puntos de fondo de dashboard -->

        <!-- * Mensaje de bienvenida al usuario -->
        <div class="flex items-start justify-center flex-col gap-1.5 p-4 md:px-16">
            <span class="text-2xl text-neutral font-black">¡Qué bueno tenerte de vuelta, {{ userName }}!</span>
            <span class="text-xs text-neutral font-semibold">{{ nowDate }}</span>
        </div>

        <!-- ! Contenedor de cards -->
        <div class="flex items-start justify-center gap-8 flex-col md:flex-row p-4">

            <!-- ! Contenedor de proyectos del team leader -->
            <div class="card md:w-96 w-86 max-w-3xl overflow-y-auto h-100 scrollbar-thin scroll-smooth bg-base-200 card-xs md:card-sm shadow-sm">
                <div class="card-body">
                    <h2 class="card-title md:text-xl text-lg font-black text-neutral">Mis proyectos</h2>

                    <!-- * Cuando ya tiene el team leader proyectos asignados -->
                    <ul class="space-y-4 mt-3">
                        <li v-for="project in myProjects" :key="project.id"
                        class="flex flex-col gap-1 rounded-lg border border-base-300 bg-base-100 shadow-sm p-3"
                        >
                            <!-- ! Titulo y link de proyecto -->
                            <div class="flex items-start justify-between gap-1.5">
                                <h2 class="text-neutral font-semibold text-lg">
                                    {{ project.name }}
                                </h2>

                                <Link :href="route('projects.show', {project: project.id})">
                                    <PhArrowSquareOut class="text-neutral size-4 hover:text-zinc-500 duration-200" weight="bold"/>
                                </Link>
                            </div>

                            <!-- ! Status, area y porcentaje de completado -->
                            <div class="flex items-center w-full">
                                <div class="flex items-center gap-2">
                                    <span :class="[
                                        project.status === 'Pendiente' ? 'badge badge-soft badge-error badge-sm rounded-lg font-semibold' :
                                            project.status === 'En progreso' ? 'badge badge-soft badge-warning badge-sm rounded-lg font-semibold' :
                                                'badge badge-soft badge-success badge-sm rounded-lg font-semibold'
                                    ]">{{ project.status }}</span>

                                    <span class="flex items-center justify-start gap-1 text-xs font-semibold"
                                        :class="[
                                            project.area === 'Desarrollo' ? 'text-[#0496ff]':
                                            project.area === 'Marketing' ? 'text-[#f2b705]':
                                            project.area === 'Recursos Humanos' ? 'text-[#ff65b3]':
                                            project.area === 'Finanzas' ? 'text-[#52b788]':
                                            project.area === 'Producción' ? 'text-[#f26419]':
                                            'text-[#9a8f97]'
                                        ]"
                                    >
                                        <component :is="areaIcons[project.area]" class="size-4" />
                                        {{ project.area }}
                                    </span>
                                </div>

                                <div class="flex items-center ml-auto">
                                    <span class="badge badge-ghost badge-sm font-semibold text-neutral">
                                        {{ project.progress }} %
                                    </span>
                                </div>
                            </div>

                    </li>
                    </ul>

                    <!-- * Cuando aún no hay proyectos -->
                    <div v-if="!myProjects.length"
                    class="flex items-center justify-center min-h-full gap-1 text-zinc-400/60">
                            <PhXCircle class="size-6" weight="bold" />
                            <span class="font-semibold text-base">No lideras ningún proyecto.</span>
                    </div>
                </div>
            </div>

            <!-- ! Contenedor de actividades pendientes a revisión -->
            <div class="card md:w-96 w-86 max-w-3xl overflow-y-auto h-80 scrollbar-thin scroll-smooth bg-base-200 card-xs md:card-sm shadow-sm">
                <div class="card-body">
                    <h2 class="card-title md:text-xl text-lg font-black text-neutral">Pendientes de revisión</h2>

                    <!-- * Cuando si hay actividades para revisar -->
                    <ul class="space-y-4 mt-3">
                        <li v-for="activity in activitiesToReview" :key="activity.id"
                            class="flex flex-col gap-1 rounded-lg border border-base-300 bg-base-100 shadow-sm p-3">

                            <div class="flex items-start justify-start gap-2">

                                <!-- ! Nombre de la actividad -->
                                <IconBox color="purple">
                                    <PhTestTube class="size-5" />
                                </IconBox>
                                <div class="flex flex-col gap-1">
                                    <span class="font-semibold text-neutral text-sm">
                                        {{ activity.name }}
                                    </span>

                                    <!-- ! Prioridad de la actividad -->
                                    <span class="text-xs flex gap-1 font-semibold" :class="[
                                        activity.priority === 'Baja' ? 'text-[#0496ff]' :
                                            activity.priority === 'Media' ? 'text-[#ffc700]' :
                                                activity.priority === 'Alta' ? 'text-[#ff4800]' :
                                                    'text-error'
                                    ]">
                                        <PhFlagBanner class="size-4" weight="bold" />
                                        {{ activity.priority }}
                                    </span>
                                </div>


                                <!-- ! Link de la actividad -->
                                <div class="flex justify-end ml-auto">
                                    <Link :href="route('activities-board.show', { project: activity.project_id })">
                                        <PhArrowSquareOut class="text-neutral size-4 hover:text-zinc-500 duration-200"
                                            weight="bold" />
                                    </Link>
                                </div>
                            </div>
                        </li>
                    </ul>


                    <!-- * Cuando aún no hay actividades por revisar -->
                    <div v-if="!activitiesToReview.length"
                    class="flex items-center justify-center min-h-full gap-1 text-zinc-400/60">
                        <PhXCircle class="size-6" weight="bold" />
                        <span class="font-semibold text-base">Aún no hay actividades para revisión.</span>
                    </div>
                </div>
            </div>

            <!-- ! Contenedor de actividades vencidas y por vencer -->
            <div class="card md:w-96 w-86 max-w-3xl overflow-y-auto h-90 scrollbar-thin scroll-smooth bg-base-200 card-xs md:card-sm shadow-sm">
                <div class="card-body">
                    <h2 class="card-title md:text-xl text-lg font-black text-neutral">Actividades próximas a vencer</h2>

                    <!-- * Cuando si hay actividades próximas a vencer -->
                    <ul class="space-y-4 mt-3">
                        <li v-for="activity in dueActivities" :key="activity.id"
                            class="flex flex-col gap-1 rounded-lg border border-base-300 bg-base-100 shadow-sm p-3">

                            <div class="flex items-start justify-start gap-2">

                                <!-- ! Nombre de la actividad -->
                                <IconBox color="orange">
                                    <PhWarning class="size-5" />
                                </IconBox>
                                <div class="flex flex-col gap-1">
                                    <span class="font-semibold text-neutral text-sm">
                                        {{ activity.name }}
                                    </span>

                                    <div class="flex items-center gap-2">

                                        <!-- ! Nombre del proyecto -->
                                        <div class="flex text-xs gap-1 text-neutral">
                                            <PhKanban class="size-4 text-info" weight="fill" />
                                            {{ activity.project_name }}
                                        </div>

                                        <!-- ! Estatus de fecha de vencimiento -->
                                        <span :class="[
                                            activity.when === 'Vencida' ? 'badge badge-soft badge-error badge-sm rounded-lg font-semibold' :
                                            'badge badge-soft badge-warning badge-sm rounded-lg font-semibold'
                                        ]">{{ activity.when }}</span>
                                    </div>
                                </div>

                                <!-- ! Link de la actividad -->
                                <div class="flex justify-end ml-auto">
                                    <Link :href="route('activities-board.show', { project: activity.project_id })">
                                        <PhArrowSquareOut class="text-neutral size-4 hover:text-zinc-500 duration-200"
                                            weight="bold" />
                                    </Link>
                                </div>
                            </div>
                        </li>
                    </ul>

                    <!-- * Cuando aún no hay actividades próximas a vencer -->
                    <div v-if="!dueActivities.length"
                        class="flex items-center justify-center min-h-full gap-1 text-zinc-400/60">
                        <PhXCircle class="size-6" weight="bold" />
                        <span class="font-semibold text-base">No hay actividades próximas a vencer.</span>
                    </div>
                </div>
            </div>

            <!-- ! Contenedor de actividades disponibles -->
            <div class="card md:w-96 w-86 max-w-3xl overflow-y-auto h-60 scrollbar-thin scroll-smooth bg-base-200 card-xs md:card-sm shadow-sm">
                <div class="card-body">
                    <h2 class="card-title md:text-xl text-lg font-black text-neutral">Actividades disponibles</h2>

                    <!-- * Cuando si hay actividades disponibles -->
                    <ul class="space-y-4 mt-3">
                        <li v-for="activity in activitiesAvailable" :key="activity.id"
                            class="flex flex-col gap-1 rounded-lg border border-base-300 bg-base-100 shadow-sm p-3">

                            <div class="flex items-start justify-start gap-2">

                                <!-- ! Nombre de la actividad -->
                                <IconBox color="pink">
                                    <PhClipboardText class="size-5" />
                                </IconBox>
                                <div class="flex flex-col gap-1">
                                    <span class="font-semibold text-neutral text-sm">
                                        {{ activity.name }}
                                    </span>

                                    <div class="flex items-center gap-2">

                                        <!-- ! Prioridad de la actividad -->
                                        <span class="text-xs flex gap-1 font-semibold" :class="[
                                            activity.priority === 'Baja' ? 'text-[#0496ff]' :
                                                activity.priority === 'Media' ? 'text-[#ffc700]' :
                                                    activity.priority === 'Alta' ? 'text-[#ff4800]' :
                                                        'text-error'
                                        ]">
                                            <PhFlagBanner class="size-4" weight="bold" />
                                            {{ activity.priority }}
                                        </span>

                                        <!-- ! Status de actividad -->
                                        <div class="text-xs flex items-center gap-1 font-semibold">
                                            <span class="status" :class="[
                                                activity.status === 'Disponible' ? 'status-info' :
                                                    activity.status === 'En progreso' ? 'status-warning' :
                                                        activity.status === 'Revision' ? 'status-accent' :
                                                            'status-success'
                                            ]">

                                            </span>

                                            <span class="text-neutral">{{ activity.status }}</span>
                                        </div>
                                    </div>
                                </div>


                                <!-- ! Link de la actividad -->
                                <div class="flex justify-end ml-auto">
                                    <Link :href="route('activities-board.show', { project: activity.project_id })">
                                        <PhArrowSquareOut class="text-neutral size-4 hover:text-zinc-500 duration-200"
                                            weight="bold" />
                                    </Link>
                                </div>
                            </div>
                        </li>
                    </ul>

                    <!-- * Cuando no hay actividades disponibles -->
                    <div v-if="!activitiesAvailable.length"
                    class="flex items-center justify-center min-h-full gap-1 text-zinc-400/60">
                        <PhXCircle class="size-6" weight="bold" />
                        <span class="font-semibold text-base">Aún no hay actividades para disponibles.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ? Contenedor de gráficas -->
        <div class="flex items-start justify-center gap-8 flex-col md:flex-row p-4">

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

            <!-- ! Card de equipo de usuario -->
            <div
                class="card md:w-96 w-86 max-w-3xl overflow-y-auto h-70 scrollbar-thin scroll-smooth bg-base-200 card-xs md:card-sm shadow-sm">
                <div class="card-body">
                    <h2 class="card-title md:text-xl text-lg font-black text-neutral">Mis Equipos</h2>

                    <!-- * Cuando el user ya pertenece a algún equipo -->
                    <ul class="space-y-4 mt-3">
                        <li v-for="team in myTeams" :key="team.id"
                            class="flex flex-col gap-1 rounded-lg border border-base-300 bg-base-100 shadow-sm p-3">

                            <div class="flex items-start justify-start gap-2">

                                <!-- ! Nombre de la actividad -->
                                <IconBox color="cyan">
                                    <PhUsersThree class="size-5" />
                                </IconBox>
                                <div class="flex flex-col gap-1">
                                    <span class="font-semibold text-neutral text-sm">
                                        {{ team.name }}
                                    </span>

                                    <div class="flex items-center gap-2">

                                        <!-- ! Status del proyecto -->
                                        <div class="text-xs flex items-center gap-1 font-semibold">
                                            <span :class="[
                                                team.status === 'Pendiente' ? 'badge badge-soft badge-error badge-sm rounded-lg font-semibold' :
                                                    team.status === 'En progreso' ? 'badge badge-soft badge-warning badge-sm rounded-lg font-semibold' :
                                                        'badge badge-soft badge-success badge-sm rounded-lg font-semibold'
                                            ]">{{ team.status }}</span>
                                        </div>

                                        <!-- ! Rol de user en el equipo -->
                                        <div class="flex items-center gap-1 font-semibold text-xs">
                                            <span :class="[
                                                team.role === 'Miembro' ? 'badge badge-soft badge-info badge-sm rounded-lg font-semibold' :
                                                    'badge badge-soft badge-success badge-sm rounded-lg font-semibold'
                                            ]">
                                                {{ team.role }}
                                            </span>
                                        </div>
                                    </div>
                                </div>


                                <!-- ! Link de la actividad -->
                                <div class="flex justify-end ml-auto">
                                    <Link :href="route('projects.show', { project: team.id })">
                                        <PhArrowSquareOut class="text-neutral size-4 hover:text-zinc-500 duration-200"
                                            weight="bold" />
                                    </Link>
                                </div>
                            </div>
                        </li>
                    </ul>

                    <!-- * Cuando el user aún no ha sido asignado a ningún equipo -->
                    <div v-if="!myTeams.length"
                        class="flex items-center justify-center min-h-full gap-1 text-zinc-400/60">
                        <PhXCircle class="size-6" weight="bold" />
                        <span class="font-semibold text-base">Aún no perteneces a ningún equipo</span>
                    </div>
                </div>
            </div>

            <!-- ! Contenedor de carga de miembro -->
            <div class="card md:w-96 w-86 bg-base-200 card-xs md:card-sm shadow-sm">
                <div class="card-body">
                    <h2 class="card-title md:text-xl text-lg font-black text-neutral">Carga de miembros de equipo</h2>
                    <span>aún no esta disponible la función de la carga</span>
                </div>
            </div>

            <!-- ! Gráfica de actividades dividida por status -->
            <div class="card md:w-96 w-86 bg-base-200 card-xs md:card-sm shadow-sm">
                <div class="card-body">
                    <h2 class="card-title md:text-xl text-lg font-black text-neutral">Estatus de actividades</h2>
                    <VueApexCharts type="donut" height="215" :options="activitiesOptions" :series="activitiesSeries" />
                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { computed } from 'vue';
import { PhXCircle, PhArrowSquareOut, PhCode, PhChartLineUp, PhPerson, PhCoins, PhGearSix, PhLightbulbFilament, PhPlus, PhUsersThree, PhPencilSimple, PhTrash, PhFileText, PhTestTube, PhFlagBanner, PhClipboardText, PhWarning, PhKanban } from '@phosphor-icons/vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import IconBox from './IconBox.vue';
import VueApexCharts from 'vue3-apexcharts';

const props = defineProps({
    userName: String,
    myProjects: Array,
    activitiesToReview: Array,
    activitiesAvailable: Array,
    dueActivities: Array,
    stats: Object,
    myTeams: Array,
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

const areaIcons = {
        'Desarrollo': PhCode,
        'Marketing': PhChartLineUp,
        'Recursos Humanos': PhPerson,
        'Finanzas': PhCoins,
        'Producción': PhGearSix,
        'Otros': PhLightbulbFilament,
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
</script>


