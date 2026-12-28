<template>
    <header class=" pt-3">
        <div class="flex justify-between md:hidden static fixed w-full z-50">
            <div class="right-5">
                <span v-on:click="navigation_show=!navigation_show" class="material-icons text-gray-500 p-3">menu</span>
            </div>
            <div class="p-3">
                <Link href="/">
                    <img class="w-10 h-10 col-span-1" :src="$page.props.configs.companyLogo">
                </Link>
            </div>
        </div>
        <div v-if="navigation_show"
             :class="isFirefox ? '' : 'bg-opacity-30'"
             class=" backdrop-saturate-100 bg-white fixed pt-5 z-40 w-3/4 backdrop-filter backdrop-blur-xl drop-shadow-md min-h-screen" >
            <div class="p-3">
                <ul class="mt-8">
                    <li  v-if="!$page.props.user" class="my-3 flex items-center">
                        <span class="material-icons">login</span>
                        <Link  href="/login" class="text-xl">
                            ورود
                        </Link>
                    </li>
                    <li  v-if="!$page.props.user" class="my-3 flex items-center">
                        <span class="material-icons">how_to_reg</span>
                        <Link  href="/register" class="text-xl">
                            ثبت نام
                        </Link>
                    </li>
                    <li  v-if="$page.props.user" class="my-3">
                        <span class="material-icons">register</span>
                        <Link  :href="$page.props.user.role!=='user' ? '/dashboard' : '/user'" class="text-xl">
                            پیشخوان
                        </Link>
                    </li>
                    <li class="flex items-center my-3">
                        <span class="material-icons">subscriptions</span>
                        <button v-on:click="startRegisterAdvertising()" class="text-xl">
                            ثبت آگهی
                        </button>
                    </li>
                </ul>
                <div v-if="getCurrentPatch().search('location')">
                    <h4 class="text-xl text-gray-500 ">دسته بندی ها</h4>
                    <ul>
                        <li v-for="(category,key) in $page.props.categories"
                            :class="getCurrentPatch().toString().endsWith(encodeURIComponent(category.url)) ? 'bg-gray-300' : ''"
                            :key="key"
                            class="mt-2 hover:shadow-xl py-1 px-3 transition ease-in-out duration-500 rounded-lg">
                            <Link :href="`${getUrlLocation(category.url)}`"
                                  class="flex items-center">
                                <img class="w-8 h-8 mx-2" :title="category.title" :src="category.image || $page.props.configs.companyLogo">
                                {{category.title}}
                            </Link>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div :class="getCurrentPatch()!=='/' ? 'bg-white text-gray-700' : ''"
             class="hidden md:flex w-full shadow-xl z-50 container container-md mx-auto rounded-full mb-4 bg-white">
            <div :class="getCurrentPatch()!=='/' ? 'text-gray-700' : 'text-white  divide-white'"
                 class="flex-grow items-center px-6 flex-wrap grid grid-cols-12 gap-6 justify-items-stretch justify-around container container-xl mx-auto">
               <div class="sm:col-span-6">
                   <Link href="/">
                       <img class="w-14 h-14 col-span-1" :src="$page.props.configs.companyLogo">
                   </link>
               </div>
                <div class="sm:col-span-6 justify-self-end flex" style="height: -webkit-fill-available">
                    <div class="col-span-1 sm:col-span-1 h-10 w-10 place-items-center text-center">
                        <span class="material-icons py-3">help_outline</span>
                    </div>
                    <div class="col-span-4 sm:col-span-4 md:col-span-3 flex h-10 justify-between justify-self-end text-lg py-3">
                        <Link  v-if="!$page.props.user" href="/login" >
                            <span class="space-x-8 mx-4 transition duration-500 ease-in-out hover:bg-indigo-600 px-4 p-1 rounded-full hover:text-white hover:shadow-xl">ورود</span>
                        </Link>
                        <div v-else class="ml-3 relative">
                            <jet-dropdown align="right" width="48">
                                <template #trigger>
                                    <button v-if="$page.props.jetstream.managesProfilePhotos" class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
                                        <img class="h-8 w-8 rounded-full object-cover" :src="$page.props.user.profile_photo_url" :alt="$page.props.user.first_name" />
                                    </button>

                                    <span v-else class="inline-flex rounded-md">
                                            <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
                                                {{ $page.props.user.first_name }}

                                                <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </span>
                                </template>

                                <template #content>
                                    <!-- Account Management -->
                                    <div class="block px-4 py-2 text-xs text-gray-400">
                                        مدیریت پروفایل
                                    </div>

                                    <jet-dropdown-link :href="route('user.profile.show')">
                                        پروفایل
                                    </jet-dropdown-link>

                                    <jet-dropdown-link v-if="$page.props.user.is_admin===1" href="/dashboard" class="p-3">
                                        داشبورد
                                    </jet-dropdown-link>

                                    <div class="border-t border-gray-100"></div>

                                    <!-- Authentication -->
                                    <form @submit.prevent="logout">
                                        <jet-dropdown-link as="button">
                                            خروج
                                        </jet-dropdown-link>
                                    </form>
                                </template>
                            </jet-dropdown>
                        </div>
                        <CalculatorModal />
                        <div>
                            <button v-on:click="startRegisterAdvertising()" class="text-white transition duration-500 ease-in-out bg-yellow-300 rounded-full px-4 p-1 shadow-lg hover:shadow-xl hover:bg-yellow-400">ثبت آگهی</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="showModal" class="relative w-full h-full">
            <div class="rounded-lg shadow-xl bg-white w-96 h-96 fixed top-0 left-0 bottom-0 right-0 mx-auto my-auto z-50">
                <div class=" w-full">
                    <div v-if="!categorySelected">
                        <div class="bg-indigo-500 px-4 text-center py-3 rounded-t-lg">
                            <h4 class="text-xl text-white">نوع آگهی</h4>
                        </div>
                        <div class="p-5 overflow-y-auto">
                            <ul>
                                <li v-for="(category,key) in $page.props.categories"
                                    @click="categorySelected=category.id"
                                    :key="key"
                                    class="px-5 py-2 cursor-pointer border border-indigo-400 mt-2 hover:text-white hover:bg-indigo-500 hover:shadow-lg text-center rounded-lg">
                                    <button >ثبت آگهی برای {{category.title}}</button>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div v-if="categorySelected && !sendSmsStatus && !$page.props.user" >
                        <div class="bg-indigo-100 px-4 text-center py-3 rounded-t-lg">
                            <h4 class="text-xl text-indigo-700">ثبت نام/ورود</h4>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between mt-3">
                                <label style="flex: none" class="mx-4">شماره موبایل</label>
                                <input type="number"
                                       v-model="registerForm.mobile"
                                       class="shadow-sm w-2/3 focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                >
                            </div>
                            <jet-input-error v-if="error_message" :message="error_message['mobile']"
                                             class="mt-2"/>
                            <div class="flex items-center justify-between mt-3">
                                <label style="flex: none" class="mx-4">رمز عبور</label>
                                <input type="password"
                                       v-model="registerForm.password"
                                       class="shadow-sm w-2/3 focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                >
                            </div>
                            <jet-input-error v-if="error_message" :message="error_message['password']"
                                             class="mt-2"/>
                            <div class="sm:w-1/2 mx-auto mt-4 text-center">
                                <button :class="{ 'opacity-25': registerForm.processing }"
                                        :disabled="registerForm.processing"
                                        @click="sendSms()"
                                        class="bg-indigo-400 text-center text-white text-lg px-6 py-1 rounded-lg shadow-md hover:bg-indigo-600 hover:text-white hover:shadow-xl text-center focus:ring focus:ring-indigo-500">
                                    ارسال
                                </button>
                            </div>
                        </div>
                    </div>
                    <div v-if="categorySelected && sendSmsStatus" >
                        <div class="bg-green-100 px-4 text-center py-3 rounded-t-lg">
                            <h4 class="text-xl text-green-700">ثبت نام/ورود</h4>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between mt-3">
                                <label style="flex: none" class="mx-4">کد فعالسازی</label>
                                <input type="number"
                                       v-model="registerForm.Code"
                                       class="shadow-sm w-2/3 focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                >
                            </div>
                            <jet-input-error v-if="error_message" :message="error_message['Code']"
                                             class="mt-2"/>
                            <div class="sm:w-1/2 mx-auto mt-4 text-center">
                                <button :class="{ 'opacity-25': registerForm.processing }"
                                        :disabled="registerForm.processing"
                                        @click="verificationCode()"
                                        class="bg-indigo-400 text-center text-white text-lg px-6 py-1 rounded-lg shadow-md hover:bg-indigo-600 hover:text-white hover:shadow-xl text-center focus:ring focus:ring-indigo-500">
                                    ارسال
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="absolute bottom-0 py-4 justify-center w-full text-center">
                    <button class="bg-yellow-300 py-1 px-4 rounded-lg hover:shadow-xl hover:bg-yellow-500 text-center text-white"
                            @click="showModal=false">انصراف</button>
                </div>
            </div>
        </div>
    </header>
</template>

<script>
import Button from "@/Jetstream/Button";
import { Link } from '@inertiajs/inertia-vue3'
import Input from "../../Jetstream/Input";
import Label from "../../Jetstream/Label";
import JetInputError from '@/Jetstream/InputError';

import JetDropdown from '@/Jetstream/Dropdown'
import JetDropdownLink from '@/Jetstream/DropdownLink'
import myMixin from "../../myMixin";
import CalculatorModal from "./CalculatorModal";
export default {
    name: "Header",
    components: {CalculatorModal, Label, Input, Button,Link,JetInputError,JetDropdown,JetDropdownLink},
    mixins:[myMixin],
    props:{
        navigation_show: {Boolean,default:false},
        configs:Array,
        categories:Array,
    },
    data(){
        return{
            listBox:false,
            showModal:false,
            categorySelected:null,
            sendSmsStatus:false,
            error_message:null,
            registerForm:this.$inertia.form({
                mobile:null,
                password:null,
                Code:null,
            },{
                bag:'registerForm',
                resetOnSuccess:false
            })

        }
    },
    watch:{
        categorySelected(){
          if (this.$page.props.user)
          {
              window.location.href=`/ads/submit?category=${this.$page.props.categories.find(item=>item.id===this.categorySelected).title}&id=${this.categorySelected}`
          }
        },
        navigation_show(val){
            this.$emit('navigation',val)
        }
    },
    computed:{
        isFirefox(){
            if(typeof window !== "undefined" ){
                return this.window?.navigator?.userAgent.indexOf('Firefox') !== -1
            }
            return true
        }
    },
    methods:{
        startRegisterAdvertising(){
          this.showModal=true
        },
        verificationCode(){
            axios.post(`/active-account-site`,this.registerForm).then(response=>{
                window.location.href=`/ads/submit?category=${this.$page.props.categories.find(item=>item.id===this.categorySelected).title}&id=${this.categorySelected}`
            }).catch((error)=>{
                const app=this
                if (error.response.status === 422){
                    app.error_message=error.response.data.errors
                }
            })
        },
        sendSms(){
          axios.post(`/site-register`,this.registerForm).then(response=>{
              console.log(response)
              if (response.data==='ok')
              {
                  window.location.href=`/ads/submit?category=${this.$page.props.categories.find(item=>item.id===this.categorySelected).title}&id=${this.categorySelected}`
              }
              else {
                  this.message=response.data.msg
                  this.sendSmsStatus=true
              }
          }).catch((error)=>{
              const app=this
              if (error.response.status === 422){
                  app.error_message=error.response.data.errors
              }
            })
        },
        getCurrentPatch(){
            return window.location.pathname
        },
        logout() {
            this.$inertia.post(route('logout'));
        },
    }
}
</script>

<style scoped>

</style>
