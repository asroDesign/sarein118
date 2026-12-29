<template>
    <Dashboard>
        <template #breadcrumb> / ویرایش آگهی {{ ads.title }}</template>
        <template #dashboardContent>
            <div>
                <div class=" bg-gray-300  rounded-lg">
                    <AdsForm :data="adsStoreForm"
                             :categories="categories"
                             :cities="cities"
                             :provinces="provinces"
                             :image="ads.image"
                             :gallery="ads.gallery"
                             :url="route('dashboard.ads.update', {id: ads.id})"
                             :types="types"/>
                </div>

            </div>
        </template>
    </Dashboard>
</template>

<script>
import Dashboard from "@/Pages/Dashboard";
import AdsForm from "../../Components/AdsForm";

export default {
    name: "ShopCreate",
    components: {AdsForm, Dashboard},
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
                '_method': 'PUT',
                id:this.ads.id,
                type_id:this.ads.type_id,
                show_info:this.ads.show_info===1 ? true : false,
                is_certified:Number(this.ads.is_certified) === 1,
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
                status:this.ads.status,
                gallery:new Array(),
                deleted_gallery:[],
                pic:null,
                monthly_rent:this.ads.monthly_rent,
                deposit_amount:this.ads.deposit_amount,
                district:this.ads.district,
                agreement_amount:this.ads.agreement_amount,
                amount:this.ads.amount,
                extraData:this.ads.extraData,
                property_id:this.ads.property_id,
                instantaneous:this.ads.instantaneous===1 ? true : false,
                for_customer:this.ads.for_customer===1 ? true : false,
                customer_mobile:this.ads.for_customer===1 ? this.ads.user?.mobile || '' : '',
                request_consultant:this.ads.request_consultant,
                area:this.infoValue('area'),
                rooms:this.infoValue('rooms'),
                floor:this.infoValue('floor'),
            }, {
                bag: 'adsStoreForm',
                resetOnSuccess: false
            })
        }
    },
    methods:{
        infoValue(key){
            const row=(this.ads.info||[]).find(item=>item.key===key);
            return row ? String(row.value).replace(/[^0-9۰-۹٠-٩.-]/g,'') : null;
        }
    },
    created() {
        // let css=document.createElement('link')
        // css.setAttribute('href','https://api.cedarmaps.com/cedarmaps.js/v1.8.0/cedarmaps.css')
        // css.setAttribute('rel','stylesheet')
        // document.head.appendChild(css)
        // let script=document.createElement('script')
        // script.setAttribute('src','https://api.cedarmaps.com/cedarmaps.js/v1.8.0/cedarmaps.js')
        // document.head.appendChild(script)
    },
    // mounted() {
    //     // setTimeout(()=>{
    //     //     let marker=null
    //     //     L.cedarmaps.accessToken = "196066ad375f95ed4c14b7eaaa2f7457af233d76"; // See the note below on how to get an access token
    //     //     var tileJSONUrl = 'https://api.cedarmaps.com/v1/tiles/cedarmaps.streets.json?access_token=' + L.cedarmaps.accessToken;
    //     //     var map = L.cedarmaps.map('map1', tileJSONUrl, {
    //     //         scrollWheelZoom: true
    //     //     }).setView([this.adsStoreForm.lat, this.adsStoreForm.lng], 15);
    //     //     marker=L.marker([this.adsStoreForm.lat,this.adsStoreForm.lng]).addTo(map);
    //     //     setTimeout(function(){ map.invalidateSize()}, 500);
    //     //     const app=this
    //     //     this.get_my_location();
    //     //     map.on('move',function (e) {
    //     //         app.adsStoreForm.lat = e.target.getCenter().lat;
    //     //         app.adsStoreForm.lng = e.target.getCenter().lng;
    //     //         marker.setLatLng({lat:app.adsStoreForm.lat,lng:app.adsStoreForm.lng});
    //     //     });
    //     // },3000)
    //     // this.setCity()
    //     // this.getFormOptions()
    // },
    // methods: {
    //     get_my_location ()
    //     {
    //         if(navigator.geolocation){
    //             navigator.geolocation.getCurrentPosition(this.set_my_location);
    //         }
    //         else
    //         {
    //             alert('مرورگر شما از قابلیت مکان یابی پشتبانی نمی کند');
    //         }
    //     },
    //     set_my_location (position)
    //     {
    //         this.adsStoreForm.lat=position.coords.latitude;
    //         this.adsStoreForm.lng=position.coords.longitude;
    //         if(map!=null){
    //             map.panTo(new L.LatLng(this.adsStoreForm.lat,this.adsStoreForm.lng));
    //             marker.setLatLng({lat:this.adsStoreForm.lat,lng:this.adsStoreForm.lng});
    //         }
    //     },
    //     getFormOptions(){
    //         axios.get(route('dashboard.getCategoryFormOptions',{id:this.adsStoreForm.category_id})).then(response=>{
    //             console.log(response)
    //             this.formOptions=response.data.formOptions
    //             this.properties=response.data.property
    //             this.formOptions.forEach(item=>{
    //                 if (item.form_option.type==='checkbox' || item.form_option.type==='radio')
    //                 {
    //                     console.log('ok')
    //                     this.adsStoreForm.extraData[item.form_option.id]=this.ads.extraData[item.form_option.id] || new Array()
    //                 }
    //             })
    //             // console.log(this.adsStoreForm.extraData)
    //         })
    //     },
    //     sellectGallery(){
    //         this.$refs.gallery.click()
    //     },
    //     onUploadFilesChange(e) {
    //         const files = e.target.files;
    //         console.log(files)
    //         for (let i = 0; i < files.length; i++) {
    //             if (files[i].size > (this.$page.props.configs.maximumUploadSize * 1024)) {
    //                 this.fileUploadErrors.image = 'فایل انتخاب شده نباید بیشتر از '
    //                     + this.$page.props.configs.maximumUploadSize
    //                     + 'کیلوبایت باشد.';
    //                 return;
    //             }
    //             this.fileUploadErrors.image = '';
    //             this.adsStoreForm.gallery.push(files[i]);
    //             this.imageFiles.galleryFilePreview.push(URL.createObjectURL(files[i])+'@'+files[i].type);
    //         }
    //     },
    //     deleteGalleryRow(key){
    //         const arr=this.adsStoreForm.gallery;
    //         const arr2=this.imageFiles.galleryFilePreview;
    //         let i = 0;
    //         for (i; i < arr.length; i++) {
    //             if (i === key) {
    //                 arr.splice(i, 1);
    //             }
    //         }
    //         for (i; i < arr2.length; i++) {
    //             if (i === key) {
    //                 arr2.splice(i, 1);
    //             }
    //         }
    //     },
    //     setCity(){
    //
    //         this.CurrentCities = this.cities.filter(city => city.ProvinceId==this.adsStoreForm.province_id)
    //     },
    //     onImageFile1Change(e) {
    //         const file = e.target.files[0];
    //         if (file.size > (this.$page.props.configs.maximumUploadSize * 1024)) {
    //             this.fileUploadErrors.image = 'فایل انتخاب شده نباید بیشتر از '
    //                 + this.$page.props.configs.maximumUploadSize
    //                 + 'کیلوبایت باشد.';
    //             return;
    //         }
    //         this.fileUploadErrors.image = '';
    //         this.adsStoreForm.pic = e.target.files[0];
    //         this.imageFiles.imageFilePreview = URL.createObjectURL(file);
    //     },
    //     submitAdsStoreForm() {
    //         this.adsStoreForm.post(route('dashboard.ads.update', {id: ads.id}), {
    //             preserveScroll: true
    //         })
    //     },
    //     returnModel(key){
    //         this.adsStoreForm.extraData.some(i=>i===key) ? '' : this.adsStoreForm.extraData[key]=[0]
    //         //
    //         // return this.adsStoreForm.extraData.find(i=>i===key);
    //     },
    //     // returnFormOption(formOption){
    //     //     let model='adsStoreForm.'+formOption.key
    //     //     switch (formOption.type) {
    //     //         case 'text':
    //     //             return '<input v-model="'+model+'" placeholder="'+formOption.name+'" ' +
    //     //                 'class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"\n>'
    //     //         break;
    //     //         case 'checkbox':
    //     //             return ' <input\n' +
    //     //                 '         type="checkbox"\n' +
    //     //                 '         :value="'+formOption.valueDecode+'"\n' +
    //     //                 '         v-model="'+model+'"\n' +
    //     //                 '         class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"\n' +
    //     //                 '            >\n' +
    //     //                 '    <label for="role_id"\n' +
    //     //                 '         class="ml-3 block text-sm font-medium text-gray-700">\n' +formOption.valueDecode+ '</label>'
    //     //     }
    //     // }
    //     // text
    //     // textarea
    //     // number
    //     // checkbox
    //     // radio
    //     // select
    // }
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
