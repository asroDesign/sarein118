<template>
    <div>
        <jet-confirmation-modal maxWidth="md">
            <template #title>
                در حال انتقال به درگاه بانکی
            </template>
            <template #content>
                <div class="w-full mt-3 text-center sm:mt-0">
                    <div v-if="error!=undefined">
                        <span class="material-icons text-4xl">warrning</span>
                        <div class="text-red-500 text-2xl">
                            <p>
                                {{error}}
                            </p>
                        </div>
                    </div>
                    <div class="lds-ellipsis">
                        <div></div>
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                </div>
            </template>
            <template #footer>

            </template>
        </jet-confirmation-modal>
    </div>
</template>

<script>
import JetConfirmationModal from '@/Jetstream/ConfirmationModal';
export default {
    name: "Payment",
    components:{JetConfirmationModal},
    props:{
      token:String,
        error:String
    },
    mounted() {
        var form = document.createElement("form");
        form.setAttribute("method", "POST");
        form.setAttribute("action", "https://sep.shaparak.ir/OnlinePG/OnlinePG");
        form.setAttribute("target", "_self");
        var hiddenField = document.createElement("input");
        hiddenField.setAttribute("name", "token");
        hiddenField.setAttribute("value", this.token);
        form.appendChild(hiddenField);
        var hiddenField2 = document.createElement("input");
        hiddenField2.setAttribute("name", "RedirectURL");
        hiddenField2.setAttribute("value", 'https://sgk.center');
        form.appendChild(hiddenField2);
        document.body.appendChild(form);

        form.submit();

        document.body.removeChild(form);
    }
}
</script>

<style scoped>

</style>
