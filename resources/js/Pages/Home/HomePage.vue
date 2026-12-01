<template>
    <AppLayout>
        <!-- ! Se obtiene el dashboard dependiendo por el rol del user -->

        <!-- *admin -->
        <DashboardAdmin v-if="hasRole('admin')"/>

        <!-- * manager de empresa -->
        <DashboardManager v-if="hasRole('manager')" />

        <!-- * líder de equipo -->
        <DashboardTeamLeader v-if="hasRole('team-leader')"/>

        <!-- * usuario regular -->
        <DashboardUser v-if="hasRole('user')" />
    </AppLayout>
</template>

<script setup>
import DashboardAdmin from '../../Components/UI/DashboardAdmin.vue';
import DashboardManager from '../../Components/UI/DashboardManager.vue';
import DashboardTeamLeader from '../../Components/UI/DashboardTeamLeader.vue';
import DashboardUser from '../../Components/UI/DashboardUser.vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { usePermission } from '../../composables/usePermission';


//Comprobar permisos de usuario
const { hasRole } = usePermission();
</script>
