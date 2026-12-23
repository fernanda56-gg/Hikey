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

            <!-- ! Card de mis proyectos -->
            <div class="card md:w-90 w-86 max-w-3xl overflow-y-auto h-100 scrollbar-thin scroll-smooth bg-base-200 card-xs md:card-sm shadow-sm">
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

            <!-- ! Card de mis actividades -->
            <div class="card md:w-106 w-86 max-w-3xl overflow-y-auto h-60 scrollbar-thin scroll-smooth bg-base-200 card-xs md:card-sm shadow-sm">
                <div class="card-body">
                    <h2 class="card-title md:text-xl text-lg font-black text-neutral">Actividades disponibles</h2>

                    <!-- * Cuando si hay actividades disponibles -->
                    <ul class="space-y-4 mt-3">
                        <li v-for="activity in myActivities" :key="activity.id"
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

                                        <!-- ! Nombre del proyecto -->
                                        <div class="flex text-xs gap-1 text-neutral">
                                            <PhKanban class="size-4 text-info" weight="fill" />
                                            {{ activity.project_name }}
                                        </div>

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
                    <div v-if="!myActivities.length"
                    class="flex items-center justify-center min-h-full gap-1 text-zinc-400/60">
                        <PhXCircle class="size-6" weight="bold" />
                        <span class="font-semibold text-base">Aún no hay actividades para disponibles.</span>
                    </div>
                </div>
            </div>

            <!-- ! Card de actividades atrasadas o vencidas -->
            <div class="card md:w-90 w-86 max-w-3xl overflow-y-auto h-90 scrollbar-thin scroll-smooth bg-base-200 card-xs md:card-sm shadow-sm">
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

            <!-- ! Card de actividades completadas -->
                <div class="card w-55 max-w-3xl bg-base-200 card-xs md:card-sm shadow-sm">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center justify-start gap-2">
                                <IconBox color="green">
                                    <PhSealCheck class="size-6" />
                                </IconBox>
                                <h2 class="card-title md:text-xl text-lg font-black text-neutral">Actividades completadas</h2>
                            </div>
                        </div>
                        <div class="flex items-start justify-start flex-col gap-2">
                            <p class="text-4xl font-semibold text-neutral font-stretch-250%">{{ completedActivities }}</p>
                            <div class="flex items-center justify-start gap-2">
                                <PhCircle class="size-2 text-[#059669]" weight="fill" />
                                <span class="text-sm font-light text-zinc-400">Actividades completadas</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ! Card de equipo de usuario -->
            <div
                class="card w-75 max-w-3xl overflow-y-auto h-70 scrollbar-thin scroll-smooth bg-base-200 card-xs md:card-sm shadow-sm">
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
                                    <Link :href="route('projects.show', {project: team.id})">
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
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import IconBox from './IconBox.vue';
import { PhXCircle, PhArrowSquareOut, PhCode, PhChartLineUp, PhPerson, PhCoins, PhGearSix, PhLightbulbFilament, PhClipboardText, PhIdentificationBadge, PhFlagBanner, PhUsersThree, PhKanban, PhWarning, PhCircle, PhSealCheck } from '@phosphor-icons/vue';

const props = defineProps({
    userName: String,
    myProjects: Array,
    myActivities: Array,
    dueActivities: Array,
    completedActivities: Array,
    myTeams: Array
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
</script>
