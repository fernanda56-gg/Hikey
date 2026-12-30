<template>
    <!-- Link breadcrumbs -->
    <div class="breadcrumbs p-4 text-xs md:text-sm">
        <ul>
            <li>
                <Link :href="route('inicio')">
                    <PhHouseLine
                        class="md:size-6 size-5 cursor-pointer hover:text-success duration-200 hover:duration-200"
                        weight="duotone" />
                </Link>
            </li>
            <li v-if="hasRole('admin')">
                <Link :href="route('manage-account.index')"
                    class="hover:text-success duration-200 hover:duration-200 font-semibold">Usuarios</Link>
            </li>
            <li>Lista de usuarios</li>
        </ul>
    </div>

    <!-- Filtro -->
    <div class="flex items-center justify-start gap-3 w-full p-4">

        <!-- ! Btn para soft delete de users -->
        <div v-if="hasRole('admin')" class="btn btn-sm btn-error text-white">
            <Link :href="route('manage-account.trash')" class="flex items-center space-x-1">
                <PhTrash class="size-4" weight="bold" />
            </Link>
        </div>

        <!-- ! Btn para hacer filtro de users -->
        <div class="dropdown dropdown-right dropdown-end">
            <div tabindex="0" role="button"
                class="btn btn-sm btn-primary text-black">
                <span class="flex items-center">
                    <PhFunnel class="size-4" weight="fill" />
                </span>
            </div>

            <ul tabindex="-1" class="dropdown-content menu bg-base-200 rounded-box z-1 w-60 p-2 shadow-sm mr-2">

                <!-- ? Filtrar por búsqueda de nombre -->
                <li><a class="focus:bg-transparent active:bg-transparent ">
                        <label class="input outline outline-none text-neutral">
                            <PhMagnifyingGlass class="size-4" weight="bold" />
                            <input v-model="search" type="text" placeholder="Buscar usuario" />
                        </label>

                    </a></li>

                <!-- * Limpiar filtros -->
                <div class="flex items-center justify-end">
                    <button type="button" :disabled="!search && !role" @click="clearFilters"
                        class="btn btn-sm btn-ghost text-neutral disabled:text-zinc-400">
                        <PhFunnelX class="size-4 " />
                    </button>
                </div>

                <!-- ? Filtrar por roles de usuario -->

                <div class="p-4 text-neutral">
                    <li>
                        <a :class="{ 'menu-active': !role }" @click="role = ''">Roles</a>
                    </li>
                    <li v-for="r in roles" :key="r.id">
                        <a :class="{ 'menu-active': role === r.name }" @click="role = r.name">
                            {{ r.name === 'admin' ? 'Admin' :
                                    r.name === 'manager' ? 'Manager' :
                                        r.name === 'team-leader' ? 'Líder de equipo' :
                                            'Miembro' }}
                        </a>
                    </li>
                </div>
            </ul>
        </div>
    </div>

    <!-- Contenedor global -->
    <div v-if="userAccounts.data.length" class="mx-auto md:p-4 flex justify-center">
        <div class="w-fit overflow-x-auto rounded-box border-2 border-base-content/15 bg-base-100">
            <table class="table md:table-md table-sm w-auto">
                <thead class="bg-base-200 text-neutral ">
                    <tr>
                        <th class="w-20">ID</th>
                        <th class="w-70">Nombre</th>
                        <th class="w-70">Email</th>
                        <th class="w-70">Roles</th>
                        <th class="w-70 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- info de usuarios -->
                    <tr v-for="userAccount in userAccounts.data" :key="userAccount.id">
                        <td class="w-20">{{ userAccount.id }}</td>
                        <td class="w-70">{{ userAccount.name }} {{ userAccount.last_name }}</td>
                        <td class="w-70">
                            <div class="flex items-center gap-2 text-neutral">
                                <span>{{ userAccount.email }}</span>
                                <div class="tooltip tooltip-right tooltip-end" :data-tip="copyText">
                                    <PhCopySimple @click="copy(userAccount.email)"
                                        class="size-4 cursor-pointer hover:text-accent-content" weight="bold" />
                                </div>
                            </div>
                        </td>
                        <!--rol de usuario-->
                        <td class="w-70">
                            <span v-for="role in userAccount.roles" :key="role.id" :class="[
                                role.name === 'admin' ? 'badge badge-soft badge-error badge-sm rounded-lg md:badge-md' :
                                    role.name === 'manager' ? 'badge badge-soft badge-success badge-sm rounded-lg md:badge-md' :
                                        role.name === 'team-leader' ? 'badge badge-soft badge-info badge-sm rounded-lg md:badge-md' :
                                            'badge badge-soft badge-warning badge-sm rounded-lg md:badge-md'
                            ]" class="gap-0.5">
                                <PhUser class="size-4" weight="bold" />
                                {{ role.name === 'admin' ? 'Admin' :
                                    role.name === 'manager' ? 'Manager' :
                                        role.name === 'team-leader' ? 'Líder de equipo' :
                                            'Miembro' }}
                            </span>
                        </td>
                        <!--botones de acción usuarios-->
                        <td class="w-70">
                            <div class="flex items-center justify-center gap-4">
                                <Link v-if="userAccount.update_c"
                                    :href="route('manage-account.edit', { user: userAccount.id })">
                                    <PhPencilSimple
                                        class="size-5 md:size-6 hover:text-warning hover:duration-200 duration-200" />
                                </Link>
                                <Link v-if="userAccount.delete_c"
                                    :href="route('manage-account.destroy', { user: userAccount.id })" method="delete"
                                    as="button">
                                    <PhTrashSimple
                                        class="size-5 md:size-6 cursor-pointer hover:text-error hover:duration-200 duration-200" />
                                </Link>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Contenedor de paginado -->
    <div v-if="userAccounts.data.length" class="w-full flex justify-center">
        <PaginationComponent :links="userAccounts.links" />
    </div>

    <!-- ! Contenedor en caso de que no haya registros de users -->
    <div v-else class="flex items-center border-2 border-base-300 bg-base-200 rounded-lg p-4 gap-2 text-zinc-400">
        <PhXCircle class="size-5" weight="bold" />
        <span class="text-sm font-semibold">No se encontraron usuarios que coincidan con tu búsqueda. Intenta con otro nombre o modifica los filtros.</span>
    </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { useClipboard } from '@vueuse/core';
import { ref, watch } from 'vue';
import { PhPencilSimple, PhTrashSimple, PhUser, PhHouseLine, PhCopySimple, PhTrash, PhFunnel, PhMagnifyingGlass, PhFunnelX, PhXCircle } from '@phosphor-icons/vue';
import { route } from 'ziggy-js';
import PaginationComponent from '../../Components/UI/PaginationComponent.vue';
import { usePermission } from '../../composables/usePermission';

//Comprobar permisos de usuario
const { hasRole } = usePermission();

const props = defineProps({
    'userAccounts': Object,
    'filters': Object,
    'roles': Object,
})

// ! Función de copiar texto
const copyText = ref('Copiar')
const { copy, copied } = useClipboard({
    timeout: 2000,
})

watch(copied, (value) => {
    copyText.value = value ? 'Copiado' : 'Copiar'
})

// ! Filtrado de datos
const search = ref(props.filters?.search ?? '')
const role = ref(props.filters?.role ?? '')
let timer = null

function applyFilters() {
    router.get(route('manage-account.index'), {
        search: search.value || undefined,
        role: role.value || undefined,
    }, {
        preserveState: true,
        replace: true,
    })
}

watch(search, () => {
    clearTimeout(timer)
    timer = setTimeout(applyFilters, 300)
})
watch(role, applyFilters)

function clearFilters() {
    search.value = ''
    role.value = ''
}
</script>
