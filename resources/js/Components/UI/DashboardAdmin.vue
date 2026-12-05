<template>
    <!-- dashboard de admin

    <p>usuarios registrados {{ totalUsers }}</p>
    <p>empresas registradas {{ totalCompanies }}</p>
    <p>proyectos registrados {{ totalProjects }}</p>
    <p>clientes registrados {{ totalClients }}</p>
    <p>equipos registrados {{ totalTeams }}</p>
    <p>actividades registrados {{ totalActivities }}</p> -->
    <div class="bg-cross-pattern min-h-screen">

        <!-- * Bienvenida a usuario -->
        <div class="flex items-start justify-center flex-col gap-1.5 p-4 md:px-16">
            <span class="text-2xl text-neutral font-black">¡Qué bueno tenerte de vuelta, {{ userName }}!</span>
            <span class="text-xs text-neutral font-semibold">{{ nowDate }}</span>
        </div>

        <!-- ! Contenedor de cards -->
        <div class="flex items-center justify-center mt-4">
            <div class="grid sm:grid-cols-1 md:grid-cols-4 gap-x-8 gap-y-8">

                <!-- ! Card de usuarios -->
                <div class="flex items-center justify-center w-full">
                    <div class="card card-xs md:card-md md:w-96 w-80 bg-base-200 shadow-md">
                        <div class="card-body">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-start gap-2">
                                    <IconBox color="blue">
                                        <PhUser class="size-6" />
                                    </IconBox>
                                    <h2 class="card-title text-xl uppercase font-black text-neutral">Usuarios</h2>
                                </div>
                                <span>:)</span>
                            </div>
                            <p>A card component has a figure, a body part, and inside body there are title and actions
                                parts
                            </p>
                            <div class="justify-end card-actions">
                                <button class="btn btn-primary">Buy Now</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ! Card de Empresas -->
                <div class="flex items-center justify-center w-full">
                    <div class="card card-xs md:card-md md:w-96 w-80 bg-base-200 shadow-md">
                        <div class="card-body">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-start gap-2">
                                    <IconBox color="purple">
                                        <PhBuildingOffice class="size-6" />
                                    </IconBox>
                                    <h2 class="card-title text-xl uppercase font-black text-neutral">Empresas</h2>
                                </div>
                                <span>:)</span>
                            </div>
                            <p>A card component has a figure, a body part, and inside body there are title and actions
                                parts
                            </p>
                            <div class="justify-end card-actions">
                                <button class="btn btn-primary">Buy Now</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ! Card de proyectos -->
                <div class="flex items-center justify-center w-full">
                    <div class="card card-xs md:card-md md:w-96 w-80 bg-base-200 shadow-md">
                        <div class="card-body">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-start gap-2">
                                    <IconBox color="cyan">
                                        <PhKanban class="size-6" />
                                    </IconBox>
                                    <h2 class="card-title text-xl uppercase font-black text-neutral">Proyectos</h2>
                                </div>
                                <span>:)</span>
                            </div>
                            <p>A card component has a figure, a body part, and inside body there are title and actions
                                parts
                            </p>
                            <div class="justify-end card-actions">
                                <button class="btn btn-primary">Buy Now</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ! Card de clientes -->
                <div class="flex items-center justify-center w-full">
                    <div class="card card-xs md:card-md md:w-96 w-80 bg-base-200 shadow-md">
                        <div class="card-body">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-start gap-2">
                                    <IconBox color="orange">
                                        <PhHandshake class="size-6"  />
                                    </IconBox>
                                    <h2 class="card-title text-xl uppercase font-black text-neutral">Clientes</h2>
                                </div>
                                <span>:)</span>
                            </div>
                            <p>A card component has a figure, a body part, and inside body there are title and actions
                                parts
                            </p>
                            <div class="justify-end card-actions">
                                <button class="btn btn-primary">Buy Now</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ! Card de equipos -->
                <div class="flex items-center justify-center w-full">
                    <div class="card card-xs md:card-md md:w-96 w-80 bg-base-200 shadow-md">
                        <div class="card-body">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-start gap-2">
                                    <IconBox color="green">
                                        <PhUsersThree class="size-6"  />
                                    </IconBox>
                                    <h2 class="card-title text-xl uppercase font-black text-neutral">Equipos</h2>
                                </div>
                                <span>:)</span>
                            </div>
                            <p>A card component has a figure, a body part, and inside body there are title and actions
                                parts
                            </p>
                            <div class="justify-end card-actions">
                                <button class="btn btn-primary">Buy Now</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ! Card de actividades -->
                <div class="flex items-center justify-center w-full">
                    <div class="card card-xs md:card-md md:w-96 w-80 bg-base-200 shadow-md">
                        <div class="card-body">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center justify-start gap-2">
                                    <IconBox color="pink">
                                        <PhClipboardText class="size-6"  />
                                    </IconBox>
                                    <h2 class="card-title text-xl uppercase font-black text-neutral">Actividades</h2>
                                </div>
                                <span>:)</span>
                            </div>
                            <p>A card component has a figure, a body part, and inside body there are title and actions
                                parts
                            </p>
                            <div class="justify-end card-actions">
                                <button class="btn btn-primary">Buy Now</button>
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
import { PhUser, PhBuildingOffice, PhKanban, PhHandshake, PhUsersThree, PhClipboardText } from '@phosphor-icons/vue';
import IconBox from './IconBox.vue';

defineProps({
    totalUsers: Number,
    totalCompanies: Number,
    totalProjects: Number,
    totalClients: Number,
    totalTeams: Number,
    totalActivities: Number,
    userName: String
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
