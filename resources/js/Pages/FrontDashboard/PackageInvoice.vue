<template>
    <UserPanel>
        <template #content>
            <div class="col-span-8">
                <InvoiceTemplate :data="package"/>
            </div>
        </template>
    </UserPanel>
</template>

<script>
import InvoiceTemplate from "../Components/InvoiceTemplate";
import UserPanel from "../../Layouts/UserPanel";
export default {
    name: "PackageInvoice",
    components: {UserPanel, InvoiceTemplate},
    props:{
        package:Array,
    }
}
</script>

<style scoped>

</style>
