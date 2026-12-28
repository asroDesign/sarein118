<template>
    <user-panel>
        <template #content>
            <div class="col-span-8" :class="{'mb-9':isMobile()}">
                <div class="grid grid-cols-8 gap-6">
                    <div class="col-span-6">
                        <div class="pb-4">
                            <div class=" border-r-4 px-4 border-yellow-400">
                                <h2 class="text-2xl py-2 font-bold sgk_color">پنل کاربری {{ $page.props.configs.companyName }}</h2>
                                <span class="text-gray-400">پنل ویژه کاربران</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-8" :class="$page.props.user.is_company ? 'sm:col-span-5' : 'sm:col-span-8'">
                        <div class="text-center place-items-center sm:mx-auto max-w-screen-xl relative">
                            <div class="px-2 py-2 bg-green-500 text-white text-xl border w-48 rounded-full mx-auto mt-3 absolute z-10 -top-8 inset-x-0">
                                مشخصات فردی
                            </div>
                            <div class="p-6 bg-white rounded-3xl border border-gray-300 shadow-xl">
                                <div class="mt-4">
                                    <div class="grid grid-cols-2 sm:grid-cols-6 gap-6 text-right">
                                        <div class="col-span-2">
                                             <label for="first_name" class="block text-sm font-medium text-gray-700">
                                            نام:
                                        </label>
                                            <input type="text"
                                                   id="first_name"
                                                   v-model="userForm.first_name"
                                                   placeholder="نام"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                            <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['first_name']"
                                                             class="mt-2"/>
                                        </div>
                                        <div class="col-span-2">
                                             <label for="last_name" class="block text-sm font-medium text-gray-700">
                                            نام خانوادگی:
                                        </label>
                                            <input type="text"
                                                   id="last_name"
                                                   v-model="userForm.last_name"
                                                   placeholder="نام خانوادگی"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                            <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['last_name']"
                                                             class="mt-2"/>
                                        </div>
                                        <div class="col-span-2">
                                            <label for="national_code" class="block text-sm font-medium text-gray-700">
                                                کدملی:
                                            </label>
                                            <input type="text"
                                                   id="national_code"
                                                   v-model="userForm.national_code"
                                                   placeholder="کدملی"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                            <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['national_code']"
                                                             class="mt-2"/>
                                        </div>
                                        <div class="col-span-2">
                                             <label for="name" class="block text-sm font-medium text-gray-700">
                                            تاریخ تولد:
                                        </label>
                                            <input
                                                type="text"
                                                id="custom-input"
                                                :value="userForm.birth_date"
                                                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                                placeholder="انتخاب تاریخ"
                                            />
                                            <date-picker view="year"
                                                         :auto-submit="true"
                                                         custom-input="#custom-input"
                                                         :max="new Date()"
                                                         v-model="userForm.birth_date"/>
                                            <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['birth_date']"
                                                             class="mt-2"/>
                                        </div>
                                        <div class="col-span-2">
                                            <div>
                                                <legend class="text-base font-medium text-gray-900">جنسیت:</legend>
                                            </div>
                                            <div class="grid grid-cols-2 md:grid-cols-3">
                                                <div class="flex items-center">
                                                    <input id="type_person"
                                                           name="gender"
                                                           type="radio"
                                                           v-model="userForm.gender"
                                                           value="male"
                                                           class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"
                                                    >
                                                    <label for="type_person"
                                                           class="ml-3 block text-sm font-medium text-gray-700">
                                                        مرد
                                                    </label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input id="type_organization"
                                                           name="type"
                                                           type="radio"
                                                           v-model="userForm.gender"
                                                           value="female"
                                                           class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"
                                                    >
                                                    <label for="type_organization"
                                                           class="ml-3 block text-sm font-medium text-gray-700">
                                                        زن
                                                    </label>
                                                </div>
                                            </div>
                                            <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['gender']"
                                                             class="mt-2"/>
                                        </div>
                                        <div class="col-span-2">
                                             <label for="mobile" class="block text-sm font-medium text-gray-700">
                                            شماره تلفن همراه:
                                        </label>
                                            <input type="text"
                                                   id="mobile"
                                                   v-model="userForm.mobile"
                                                   placeholder="شماره تلفن همراه"
                                                   disabled
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                            <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['mobile']"
                                                             class="mt-2"/>
                                        </div>
                                        <div class="col-span-2">
                                             <label for="email" class="block text-sm font-medium text-gray-700">
                                            ایمیل:
                                        </label>
                                            <input type="email"
                                                   id="email"
                                                   v-model="userForm.email"
                                                   placeholder="ایمیل"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                            <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['email']"
                                                             class="mt-2"/>
                                        </div>
                                        <div class="col-span-2">
                                             <label for="password" class="block text-sm font-medium text-gray-700">
                                            رمزعبور:
                                        </label>
                                            <input type="text"
                                                   id="password"
                                                   v-model="userForm.password"
                                                   placeholder="رمزعبور"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                            <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['password']"
                                                             class="mt-2"/>
                                        </div>
                                        <div class="col-span-2">
                                             <label for="regent_token" class="block text-sm font-medium text-gray-700">
                                            کد کاربری:
                                        </label>
                                            <input type="text"
                                                   id="regent_token"
                                                   v-model="userForm.regent_token"
                                                   disabled
                                                   placeholder="کدکاربری"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                            <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['regent_token']"
                                                             class="mt-2"/>
                                        </div>
                                        <div class="col-span-2 sm:col-span-2">
                                            <label for="status" class="block text-sm font-medium text-gray-700">
                                                استان:
                                            </label>
                                            <select id="province" name="province" ref="province"
                                                    @change="setCity()"
                                                    v-model="userForm.province_id"
                                                    autocomplete="province"
                                                    class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                <option value="null">انتخاب استان</option>
                                                <option v-for="province in provinces" :key="province.id"
                                                        :value="province.id">
                                                    {{province.title}}
                                                </option>
                                            </select>
                                            <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['province_id']"
                                                             class="mt-2"/>
                                        </div>
                                        <div class="col-span-2 sm:col-span-2">
                                            <label for="status" class="block text-sm font-medium text-gray-700">
                                                شهر:
                                            </label>
                                            <select id="city" name="city_id" ref="city_id"
                                                    v-model="userForm.city_id"
                                                    autocomplete="status"
                                                    class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                <option value="null">انتخاب شهر</option>

                                                <option v-for="city in CurrentCities" :key="city.id"
                                                        :value="city.id">
                                                    {{city.title}}
                                                </option>
                                            </select>
                                            <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['city_id']"
                                                             class="mt-2"/>
                                        </div>
                                        <div class="col-span-2 text-center">
                                            <button @click="submitUserForm" class="bg-yellow-300 hover:bg-yellow-400 px-3 py-2 my-5 rounded-full shadow-lg hover:shadow-2xl transition ease-in-out duration-500 text-black text-lg font-bold"
                                            >ویرایش اطلاعات</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="$page.props.user.is_company" class="sm:col-span-3 col-span-8">
                        <div class="text-center place-items-center  sm:mx-auto max-w-screen-xl relative">
                            <div class="px-2 py-2 bg-green-500 text-white text-xl border w-48 rounded-full mx-auto mt-3 absolute z-10 -top-8 inset-x-0">
                                مشخصات کسب و کار
                            </div>
                            <div class="p-6 bg-white rounded-3xl border border-gray-300 shadow-xl">
                                <div class="mt-4">
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 text-right">
                                        <div class="col-span-2">
                                            <label for="first_name" class="block text-sm font-medium text-gray-700">
                                                نام کسب و کار:
                                            </label>
                                            <input type="text"
                                                   v-model="userForm.company_name"
                                                   placeholder="نام"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                            <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['company_name']"
                                                             class="mt-2"/>
                                        </div>
                                        <div class="col-span-2">
                                            <label for="first_name" class="block text-sm font-medium text-gray-700">
                                                آدرس:
                                            </label>
                                            <input type="text"
                                                   v-model="userForm.company_info['address']"
                                                   placeholder="آدرس"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                        </div>
                                        <div class="col-span-2">
                                            <label for="first_name" class="block text-sm font-medium text-gray-700">
                                                شماره تلفن:
                                            </label>
                                            <input type="text"
                                                   v-model="userForm.company_info.phone"
                                                   placeholder="شماره تلفن"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                        </div>
                                        <div class="col-span-2">
                                            <label for="first_name" class="block text-sm font-medium text-gray-700">
                                                تلگرام:
                                            </label>
                                            <input type="text"
                                                   v-model="userForm.company_info.telegram"
                                                   placeholder="https://t.me/name"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                        </div>
                                        <div class="col-span-2">
                                            <label for="first_name" class="block text-sm font-medium text-gray-700">
                                                اینستاگرام:
                                            </label>
                                            <input type="text"
                                                   v-model="userForm.company_info.instagram"
                                                   placeholder="https://instagram.com/name"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                        </div>
                                        <div class="col-span-2">
                                            <label for="first_name" class="block text-sm font-medium text-gray-700">
                                                واتس آپ:
                                            </label>
                                            <input type="text"
                                                   v-model="userForm.company_info.wathsapp"
                                                   placeholder="09123456789"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                        </div>
                                        <div class="col-span-4">
                                            <ImageUpload @image="userForm.profile_image=$event"
                                                         :image-old="`/files/${$page.props.user.profile_photo_path}`"
                                                         label="انتخاب عکس پروفایل" />
                                        </div>
                                        <div class="col-span-4">
                                            <ImageUpload @image="userForm.banner_image=$event"
                                                         :image-old="$page.props.user.banner_url ?`/files/${$page.props.user.banner_url}` : ''"
                                                         label="انتخاب عکس بنر" />
                                        </div>

                                    </div>
                                    <div class="col-span-2 text-center">
                                        <button @click="submitUserForm" class="bg-yellow-300 hover:bg-yellow-400 px-3 py-2 my-5 rounded-full shadow-lg hover:shadow-2xl transition ease-in-out duration-500 text-black text-lg font-bold"
                                        >ویرایش اطلاعات</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </user-panel>
</template>

<script>
import UserPanel from "../../Layouts/UserPanel";
import JetInputError from '@/Jetstream/InputError';
import DatePicker from 'vue3-persian-datetime-picker'
import ImageUpload from "../Components/ImageUpload";
export default {
    name: "Profile",
    components: {ImageUpload, UserPanel,JetInputError,DatePicker},
    props:{
        provinces:Array,
        cities:Array
    },
    data(){
        return{
            CurrentCities:null,
            userForm:this.$inertia.form({
                '_method':'PUT',
                first_name:this.$page.props.user.first_name,
                last_name:this.$page.props.user.last_name,
                birth_date:this.$page.props.user.birth_date,
                mobile:this.$page.props.user.mobile,
                email:this.$page.props.user.email,
                password:'',
                province_id:this.$page.props.user.province_id,
                city_id:this.$page.props.user.city_id,
                national_code:this.$page.props.user.national_code,
                company_info:this.$page.props.user.company_info || new Object(),
                company_name:this.$page.props.user.company_name,
                profile_image:'',
                banner_image:''

            },{
                bag: 'userForm',
                resetOnSuccess: true
            }),
        }
    },
    mounted() {
        this.setCity()
    },
    methods:{
        setCity(){
            this.CurrentCities = this.cities.filter(city => city.province_id==this.userForm.province_id)
        },
        isMobile:function() {
            if(/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                return true
            } else {
                return false
            }
        },
        submitUserForm() {
            if (this.userForm.password === '') delete this.userForm.password;
            this.userForm.post(route('user.profile.update'), {
                preserveScroll: true
            },{
                onSuccess:()=>{
                }
            })
        }
    }
}
</script>

<style scoped>

</style>
