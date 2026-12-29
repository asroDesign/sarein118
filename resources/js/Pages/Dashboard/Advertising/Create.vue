<template>
    <Dashboard>
        <template #breadcrumb> / ثبت آگهی جدید</template>
        <template #dashboardContent>
            <div>
                <div class=" bg-gray-300  rounded-lg">
                   <AdsForm :data="adsStoreForm"
                            :categories="categories"
                            :cities="cities"
                            :provinces="provinces"
                            :url="route('dashboard.ads.store')"
                            :types="types"/>
                </div>

            </div>
        </template>
    </Dashboard>
</template>

<script>
import Dashboard from "@/Pages/Dashboard";
import JetButton from '@/Jetstream/Button';
import JetInputError from '@/Jetstream/InputError';
import JetSecondaryButton from '@/Jetstream/SecondaryButton'
import Button from "../../../Jetstream/Button";
import Label from "../../../Jetstream/Label";
import Editor from '@tinymce/tinymce-vue';
import AdsForm from "../../Components/AdsForm";

export default {
    name: "ShopCreate",
    components: {AdsForm, Label, Button, Dashboard, JetButton, JetInputError, JetSecondaryButton,'editor': Editor,},
    props: {
        categories: String,
        provinces:Array,
        cities:Array,
        types:Array,
    },
    data() {
        return {
            adsStoreForm: this.$inertia.form({
                '_method': 'POST',
                type_id:null,
                show_info:false,
                is_certified:false,
                is_vip:false,
                lat:'36.2461384',
                lng:'50.1852727',
                is_request:false,
                title: '',
                category_id:null,
                description:'',
                address: '',
                province_id:null,
                city_id:null,
                status:0,
                gallery:new Array(),
                deleted_gallery:[],
                pic:null,
                extraData:new Object(),
                property_id:[],
                for_customer:false,
                customer_mobile:'',
                instantaneous:false,
                monthly_rent:null,
                deposit_amount:null,
                district:null,
                agreement_amount:false,
                amount:null,
                request_consultant:false,
                area:null,
                rooms:null,
                floor:null
            }, {
                bag: 'adsStoreForm',
                resetOnSuccess: false
            })
        }
    },
    methods: {

        submitAdsStoreForm() {
            this.adsStoreForm.post(route('dashboard.ads.store'), {
                preserveScroll: true
            })
        },

        // returnFormOption(formOption){
        //     let model='adsStoreForm.'+formOption.key
        //     switch (formOption.type) {
        //         case 'text':
        //             return '<input v-model="'+model+'" placeholder="'+formOption.name+'" ' +
        //                 'class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"\n>'
        //         break;
        //         case 'checkbox':
        //             return ' <input\n' +
        //                 '         type="checkbox"\n' +
        //                 '         :value="'+formOption.valueDecode+'"\n' +
        //                 '         v-model="'+model+'"\n' +
        //                 '         class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"\n' +
        //                 '            >\n' +
        //                 '    <label for="role_id"\n' +
        //                 '         class="ml-3 block text-sm font-medium text-gray-700">\n' +formOption.valueDecode+ '</label>'
        //     }
        // }
        // text
        // textarea
        // number
        // checkbox
        // radio
        // select
    }
}
</script>

<style scoped lang="css">
.active{
    position: relative;
}
.active::before{
    content: "";
    position: absolute;
    background-color: #6366f19e;
    width: 200px;
    height: 4px;
    top: 25%;
    left: 56px;
    transition: right;
}
@media (max-width: 768px) {
    .active::before{
        width: 100%;
    }
}
</style>
