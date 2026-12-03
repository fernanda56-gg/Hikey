<template>
    <!-- dashboard de admin

    <p>usuarios registrados {{ totalUsers }}</p>
    <p>empresas registradas {{ totalCompanies }}</p>
    <p>proyectos registrados {{ totalProjects }}</p>
    <p>clientes registrados {{ totalClients }}</p>
    <p>equipos registrados {{ totalTeams }}</p>
    <p>actividades registrados {{ totalActivities }}</p> -->

    <!-- * Bienvenida a usuario -->
    <div class="flex items-start justify-center flex-col gap-1.5 p-4 px-16">
        <span class="text-2xl text-neutral font-black">¡Qué bueno tenerte de vuelta, {{userName}}!</span>
        <span class="text-xs text-neutral font-light">{{nowDate}}</span>
    </div>

    <!-- ! Contenedor de cards -->
    <div class="flex items-center justify-center p-4 mt-4">
        <div class="grid grid-cols-4 gap-x-8 gap-y-8">

            <!-- ! Card de usuarios -->
            <div class="card w-96 bg-base-200 card-md shadow-md">
                <div class="card-body">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center justify-start gap-2">
                            <div class="rounded bg-cyan-100 text-blue-800 p-2"><PhUser class="size-5" weight="bold" /></div>
                            <h2 class="card-title text-xl uppercase font-black text-neutral">Usuarios</h2>
                        </div>
                        <span>:)</span>
                    </div>
                    <p>A card component has a figure, a body part, and inside body there are title and actions parts</p>
                    <div class="justify-end card-actions">
                        <button class="btn btn-primary">Buy Now</button>
                    </div>
                </div>
            </div>

            <!-- ! Card de Empresas -->
            <div class="card w-96 bg-base-200 card-md shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">Medium Card</h2>
                    <p>A card component has a figure, a body part, and inside body there are title and actions parts</p>
                    <div class="justify-end card-actions">
                        <button class="btn btn-primary">Buy Now</button>
                    </div>
                </div>
            </div>

            <!-- ! Card de proyectos -->
            <div class="card w-96 bg-base-200 card-md shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">Medium Card</h2>
                    <p>A card component has a figure, a body part, and inside body there are title and actions parts</p>
                    <div class="justify-end card-actions">
                        <button class="btn btn-primary">Buy Now</button>
                    </div>
                </div>
            </div>

            <!-- ! Card de clientes -->
            <div class="card w-96 bg-base-200 card-md shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">Medium Card</h2>
                    <p>A card component has a figure, a body part, and inside body there are title and actions parts</p>
                    <div class="justify-end card-actions">
                        <button class="btn btn-primary">Buy Now</button>
                    </div>
                </div>
            </div>

            <!-- ! Card de equipos -->
            <div class="card w-96 bg-base-200 card-md shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">Medium Card</h2>
                    <p>A card component has a figure, a body part, and inside body there are title and actions parts</p>
                    <div class="justify-end card-actions">
                        <button class="btn btn-primary">Buy Now</button>
                    </div>
                </div>
            </div>

            <!-- ! Card de actividades -->
            <div class="card w-96 bg-base-200 card-md shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">Medium Card</h2>
                    <p>A card component has a figure, a body part, and inside body there are title and actions parts</p>
                    <div class="justify-end card-actions">
                        <button class="btn btn-primary">Buy Now</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { PhUser } from '@phosphor-icons/vue';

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
