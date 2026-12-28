<template>
    <EstateAdminLayout>
        <div class="dashboard-legacy-content">
            <slot name="dashboardContent" />
        </div>
    </EstateAdminLayout>
</template>

<script>
import EstateAdminLayout from '@/Layouts/EstateAdminLayout.vue'
export default { components: { EstateAdminLayout } }
</script>
