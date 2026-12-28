<template>
    <div class="text-center items-center">
        <div class="text-green-500 text-3xl my-2"><span class="material-icons text-3xl">key</span></div>
        <div>
            <p>شما مجاز به ثبت آگهی نیستید! باید مبلغ آگهی را پرداخت نمایید</p>
        </div>
        <form @submit.prevent="submitForm" method='POST' class="my-2">
            <div class="block">
                <label>پرداخت از کیف پول (موجودی:{{$page.props.user.balance}} ریال) <input type='radio' v-model='form.payment' value='wallet'></label>
                <label>پرداخت آنلاین <input type='radio' v-model='form.payment' value='bank'></label>
            </div>
            <div class='flex justify-around my-2'>
                <button @click="submitForm" class='border border-green-400 hover:bg-green-500 bg-transparent text-green-500 hover:text-white px-2 py-0.5'>پرداخت</button>
            </div>
        </form>

    </div>
</template>

<script>
import { useForm } from '@inertiajs/inertia-vue3'
export default {
    name: "PaymentModal",
    props:{
        id:String
    },
    setup(){
        const form=useForm({
            payment:'bank',
            id:''
        })
        return{form}
    },
    mounted() {
        window.addEventListener('load', (event) => {
            window.history.back();
        });
    },
    methods:{
        submitForm() {
            this.form.id=this.id
            console.log(this.form)
            this.form.post(route('user.adsPayment'))
        }
    }
}
</script>

<style scoped>

</style>
