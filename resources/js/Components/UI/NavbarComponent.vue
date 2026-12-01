<template>
    <!-- * contenedor de nuevo menu -->
    <div class="navbar bg-base-100 border border-base-200">

        <!-- ? Logo y nombre -->
        <div class="navbar-start">
            <!-- Logo de pagina -->
            <div class="flex items-center space-x-2 mr-1">
                <img src="/images/logo.png" class="w-7 m-2">
                <span class="font-sans font-bold uppercase text-xl flex-1 py-5 cursor-default text-neutral">hikey</span>
            </div>
        </div>

        <!-- ? contenedor de links de menu -->
        <div class="navbar-center">
            <div class="megamenu max-sm:megamenu-vertical megamenu-full" id="my-megamenu-4" popover>
                <span class="megamenu-active"></span>
                <!-- Link home page -->
                <a v-if="isAuthenticated" :href="route('inicio')" class="flex items-center justify-start gap-1 font-medium">
                    <PhHouse class="size-4" />
                    Inicio
                </a>

                <!-- ! Link users -->
                <button v-if="permissions['users.view']" class="flex items-center justify-start gap-1.5 font-medium" popovertarget="k1">
                    <PhUser class="size-4" />
                    Usuarios
                </button>
                <div id="k1" popover class="w-52 p-2 md:rounded-box md:border md:shadow-lg">
                    <ul class="menu">
                        <li><Link v-if="permissions['users.view']" :href="route('manage-account.create')" class="flex items-center justify-start gap-1.5 font-medium">
                            <PhPlus class="size-4" weight="bold" />
                            Crear usuario
                        </Link></li>
                        <li><Link v-if="permissions['users.create']" :href="route('manage-account.index')" class="flex items-center justify-start gap-1.5 font-medium">
                            <PhClipboardText class="size-4" weight="fill" />
                            Lista de usuarios
                        </Link></li>
                    </ul>
                </div>

                <!-- ! Link companies -->
                <button class="flex items-center justify-start gap-1.5 font-medium" popovertarget="k2">
                    <PhBuildingOffice class="size-4" />
                    Empresas
                </button>
                <div id="k2" popover class="w-52 p-2 md:rounded-box md:border md:shadow-lg">
                    <ul class="menu">
                        <li><Link v-if="permissions['companies.view']" :href="route('companies.index')" class="flex items-center justify-start gap-1.5 font-medium">
                            <PhClipboardText class="size-4" weight="fill" />
                            Lista de empresas
                        </Link></li>
                        <li><Link v-if="hasAnyRole(['user', 'manager', 'team-leader'])" :href="route('companies.redirect')" class="flex items-center justify-start gap-1.5 font-medium">
                            <PhBuilding class="size-4" weight="fill" />
                            Ver empresa
                        </Link></li>
                    </ul>
                </div>

                <!-- ! Link projects -->
                <button class="flex items-center justify-start gap-1.5 font-medium" popovertarget="k3">
                    <PhKanban class="size-4" />
                    Proyectos
                </button>
                <div id="k3" popover class="w-52 p-2 md:rounded-box md:border md:shadow-lg">
                    <ul class="menu">
                        <li><Link v-if="permissions['projects.create']" :href="route('projects.create')" class="flex items-center justify-start gap-1.5 font-medium">
                            <PhPlus class="size-4" weight="bold" />
                            Crear proyecto
                        </Link></li>
                        <li><Link v-if="permissions['projects.view']" :href="route('projects.index')" class="flex items-center justify-start gap-1.5 font-medium">
                            <PhClipboardText class="size-4" weight="fill" />
                            Lista de proyectos</Link></li>
                    </ul>
                </div>

                <!-- ! Link de clients -->
                <Link v-if="permissions['clients.view']" :href="route('clients.index')" class="flex items-center justify-start gap-1.5 font-medium">
                    <PhUsersThree class="size-4" />
                    Clientes
                </Link>

                <!-- ! Menu para móvil de opciones de perfil de usuario -->
                <button v-if="isAuthenticated" class="flex md:hidden items-center justify-start gap-1.5 font-black" popovertarget="k4">
                    <PhUserCircle class="size-5" />
                    {{ user.name }}
                </button>

                <div v-if="isAuthenticated" id="k4" popover class="md:hidden w-52 p-2 md:rounded-box md:border md:shadow-lg">
                    <ul class="menu">
                        <li>
                            <a>
                                <Link :href="route('my-account.index', {user: user.id})" as="button" class="flex items-center justify-start gap-1.5 font-medium">
                                    <PhGearSix class="size-4" weight="fill" />
                                    Ajustes
                                </Link>
                            </a>
                        </li>
                        <li>
                            <a>
                                <Link :href="route('logout')" method="delete" as="button"
                                    class="flex items-center justify-start gap-1.5 font-medium">
                                    <PhSignOut class="size-4" weight="fill" />
                                    Log out
                                </Link>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- ? Acciones del navbar -->
        <div v-if="isAuthenticated" class="navbar-end gap-3 p-4">

            <!-- ! Cambiar de modo claro - oscuro -->
            <label class="swap swap-rotate">
                <!-- this hidden checkbox controls the state -->
                <input type="checkbox" class="theme-controller" value="synthwave" @click="toggleTheme" />

                <!-- moon icon -->
                <div v-if="theme === 'daylight'">
                    <PhMoonStars v-if="theme === 'daylight'" class="size-6 text-[#0a369d]" />
                </div>

                <!-- sun icon -->
                <div v-else>
                    <PhSun class="size-6 text-[#FFC300]" />
                </div>
            </label>

            <!-- ! Notificaciones del sistema -->
            <div class="indicator">
                <Link :href="route('notifications.index')">
                    <span v-if="notificationCount" class="indicator-item badge badge-xs badge-error text-white text-xs font-black">{{ notificationCount }}</span>
                    <button class="btn-sm btn btn-ghost hover:bg-base-200 border-0 p-0">
                        <PhBell class="size-6 text-neutral" />
                    </button>
                </Link>
            </div>

            <!-- ! Contenedor de perfil de usuario, ajustes y cerrar sesión -->
            <div class="flex items-center ml-3">

                <!-- * Foto de perfil -->
                <div v-if="isAuthenticated" class="avatar">
                    <div class="w-10 rounded">
                        <img alt="User profile photo"
                            :src="user.profile_photo_url ?? 'https://img.daisyui.com/images/profile/demo/yellingcat@192.webp'" />
                    </div>
                </div>

                <!-- * Nombre y rol de usuario -->
                <div v-if="isAuthenticated" class="hidden sm:flex sm:flex-col items-start justify-start ml-1.5">
                    <span class="text-sm font-semibold text-neutral">{{ user.name }}</span>
                    <span class="text-xs font-light text-neutral">{{ roleText }}</span>
                </div>

                <!-- * Menu de acciones de perfil de usuario -->
                <div v-if="isAuthenticated" class="dropdown dropdown-end ml-1.5 hidden md:flex">
                    <div tabindex="0" role="button" class="btn btn-sm btn-ghost hover:bg-base-200 border-0 p-0">
                        <PhDotsThreeVertical class="size-5 text-neutral" weight="bold" />
                    </div>
                    <ul tabindex="-1" class="dropdown-content menu bg-base-200 rounded-box z-1 w-40 p-2 shadow-sm mt-8">
                        <li><a>
                            <Link :href="route('my-account.index', {user: user.id})"
                                as="button" class="flex items-center justify-start gap-1.5 text-neutral cursor-pointer" >
                                <PhGearSix class="size-5" weight="fill" />
                                <span class="text-sm font-light">Ajustes</span>
                            </Link>
                        </a></li>

                        <li><a>
                            <Link :href="route('logout')"
                                method="delete" as="button"
                                class="flex items-center justify-start gap-1.5 text-neutral cursor-pointer">
                                <PhSignOut class="size-5" weight="fill" />
                                <span class="text-sm font-light">Log out</span>
                            </Link>
                        </a></li>
                    </ul>
                </div>
            </div>

            <!-- ? btn para acceder al menu móvil -->
            <button class="btn sm:hidden btn-sm btn-ghost hover:bg-base-200 border-0 p-0" popovertarget="my-megamenu-4">
                <PhDotsThreeVertical class="size-5 text-neutral" weight="bold" />
            </button>
        </div>
    </div>

    <!-- ? btn de documentación de sistema -->
    <div class="fixed left-4 bottom-10 z-50">
        <a href="/docs" target="_blank" class="w-12 h-12 flex items-center justify-center rounded-full bg-primary text-black cursor-pointer duration-200 hover:duration-200 hover:bg-primary-content">
            <PhQuestionMark class="size-6" />
        </a>
    </div>

    <slot></slot>
</template>

<script setup>
import { Link, usePage} from '@inertiajs/vue3';
import { ref, watchEffect, computed } from 'vue';
import { route } from 'ziggy-js';
import { PhMoonStars, PhSun, PhSignOut, PhBell, PhQuestionMark, PhHouse, PhUser, PhGearSix, PhUserCircle, PhBuilding, PhBuildingOffice, PhKanban, PhPlus, PhUsersThree, PhDotsThreeVertical, PhClipboardText} from '@phosphor-icons/vue';
import { usePermission } from '../../composables/usePermission';
import { useNotification } from '../../composables/UseNotification';


//Comprobar permisos de usuario
const {isAuthenticated, user, hasAnyRole} = usePermission();
const {notificationCount } = useNotification()

//Botón de tema claro y oscuro
const theme = ref(localStorage.getItem('theme') || 'daylight')

watchEffect(() => {
    document.documentElement.setAttribute('data-theme', theme.value)
    localStorage.setItem('theme', theme.value)
})

function toggleTheme() {
    theme.value = theme.value === 'daylight' ? 'moonlight' : 'daylight'
}

//* Obtener rol de usuario
const page = usePage()
const roles = computed( () => page.props.auth.user?.roles ?? [])

const labels = {
    admin: 'Admin',
    manager: 'Manager',
    'team-leader': 'Team leader',
    user: 'User'
}

const roleText = computed(() => roles.value.map(r => labels[r] ?? r).join(', '))

// * Obtener policy
const permissions = computed(() => page.props.auth.permissions)
</script>
