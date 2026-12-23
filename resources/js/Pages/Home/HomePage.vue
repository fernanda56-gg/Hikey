<template>
    <AppLayout>
        <!-- ! Se obtiene el dashboard dependiendo por el rol del user -->

        <!-- *admin -->
        <DashboardAdmin :totalUsers="totalUsers" :totalCompanies="totalCompanies" :totalProjects="totalProjects" :totalClients="totalClients"
        :totalTeams="totalTeams" :totalActivities="totalActivities" :userName="userName" :stats="stats" :roleStats="roleStats" :projectStats="projectStats"
        :recentActivity="recentActivity"
        v-if="hasRole('admin')"/>

        <!-- * manager de empresa -->
        <DashboardManager :userName="userName" :totalUsers="totalUsers" :totalProjects="totalProjects" :totalClients="totalClients" :totalTeams="totalTeams"
        :totalActivities="totalActivities" :companyId="companyId" :projectStats="projectStats" :stats="stats" :activityStats="activityStats" :recentActivity="recentActivity"
        v-if="hasRole('manager')" />

        <!-- * líder de equipo -->
        <DashboardTeamLeader :userName="userName" :myProjects="myProjects" :activitiesToReview="activitiesToReview" :activitiesAvailable="activitiesAvailable"
        :dueActivities="dueActivities" :stats="stats" :recentActivity="recentActivity" :myTeams="myTeams"
        v-if="hasRole('team-leader')"/>

        <!-- * usuario regular -->
        <DashboardUser :userName="userName" :myProjects="myProjects" :myActivities="myActivities" :dueActivities="dueActivities" :completedActivities="completedActivities"
        :myTeams="myTeams"
        v-if="hasRole('user')" />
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

// ? Mandar info de registro del sistema
defineProps({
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
    recentActivity: Object,
    activityStats: Object,
    companyId: Object,
    myProjects: Array,
    activitiesToReview: Array,
    activitiesAvailable: Array,
    dueActivities: Array,
    myActivities: Array,
    completedActivities: Array,
    myTeams: Array
})
</script>
