<template>
    <div>
        <button @click="modal=true" class="border-green-400 mx-1 px-2 py-0.5 rounded-full border hover:bg-green-500 text-green-500 hover:text-white" >محاسبه گر اجاره</button>
        <dialog-modal :show="modal" @close="modal = false">
            <template #title>
                محاسبه گر کمیسیون اجاره
            </template>
            <template #content>
                <Calculator />
            </template>
            <template #footer>
                <jet-secondary-button class="ml-2" @click.native="modal = false">
                    بستن
                </jet-secondary-button>
            </template>
        </dialog-modal>

    </div>
</template>

<script>
import Button from "../../Jetstream/Button";
import JetConfirmationModal from '@/Jetstream/ConfirmationModal';
import JetSecondaryButton from '@/Jetstream/SecondaryButton'
import Calculator from "./Calculator";
import DialogModal from "../../Jetstream/DialogModal";

export default {
    name: "CalculatorModal",
    components: {DialogModal, Calculator, Button, JetSecondaryButton,JetConfirmationModal},
    data(){
        return{
            modal:false,
        }
    }
}
</script>

<style scoped>

</style>
