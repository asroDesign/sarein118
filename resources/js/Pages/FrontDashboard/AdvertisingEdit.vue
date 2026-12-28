<template>
    <user-panel>
        <template #content>
            <div class="mt-4 col-span-9 sm:col-span-8" :class="{'mb-9':isMobile()}">
                <div class="text-center pb-6">
                    <h1 class="text-2xl sgk_color font-bold">پیگیری سفارشات</h1>
                    <p>برای مشاهده وضعیت سفارش برروی وضعیت سفارش آن کلیک کنید</p>
                </div>
                <div class="">
                    <AdsForm :data="adsStoreForm"
                             :categories="categories"
                             :cities="cities"
                             :provinces="provinces"
                             :image="ads.image"
                             :gallery="ads.gallery"
                             :url="route('user.adsStore')"
                             :types="types"/>

                </div>
            </div>
        </template>
    </user-panel>
</template>

<script>
import UserPanel from "../../Layouts/UserPanel";
import AdsForm from "../Components/AdsForm";
import myMixin from "../../myMixin";
export default {
name: "AdvertisingEdit",
    components: {AdsForm, UserPanel},
    mixins:[myMixin],
    props: {
        categories: String,
        provinces:Array,
        cities:Array,
        types:Array,
        ads:Array,
    },
    data() {
        return {
            statuses:[
                {id:0,title:'غیرفعال'},
                {id:1,title:'فعال'},
                {id:2,title:'معلق'},
            ],
            step:1,
            CurrentCities:null,
            provinceBd:null,
            formOptions:[],
            properties:[],
            imageFiles: {
                imageFilePreview: this.ads.image,
                galleryFilePreview:this.ads.gallery.length > 0 ? this.ads.gallery.map(item=>{ return item.image+'@'+'image'}) : new Array()
            },
            fileUploadErrors: {
                image: '',
            },
            adsStoreForm: this.$inertia.form({
                '_method': 'POST',
                id:this.ads.id,
                type_id:this.ads.type_id,
                show_info:this.ads.show_info===1 ? true : false,
                is_vip:this.ads.is_vip===1 ? true : false,
                lat:this.ads.lat,
                lng:this.ads.lng,
                is_request:this.ads.is_request,
                title: this.ads.title,
                category_id:this.ads.category_id,
                description:this.ads.description,
                address: this.ads.address,
                province_id:this.ads.province_id,
                city_id:this.ads.city_id,
                gallery:new Array(),
                pic:null,
                agreement_amount:this.ads.agreement_amount,
                amount:this.ads.amount,
                extraData:this.ads.extraData,
                property_id:this.ads.property_id,
                instantaneous:this.ads.instantaneous===1 ? true : false,
                request_consultant:this.ads.request_consultant
            }, {
                bag: 'adsStoreForm',
                resetOnSuccess: false
            })
        }
    },

}
</script>

<style scoped>

</style>
