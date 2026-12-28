<template>
    <Dashboard>
        <template #breadcrumb> / ثبت دسته بندی جدید</template>
        <template #dashboardContent>
            <div>
                <div class="md:grid md:grid-cols-3 md:gap-6 bg-gray-300  rounded-lg">
                    <div class="md:col-span-1 m-2">
                        <div class="px-4 sm:px-0 text-justify">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">اطلاعات دسته بندی جدید</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                در این بخش اطلاعات مربوط به دسته بندی جدید را وارد نمایید.
                            </p>
                            <p class="mt-5 text-sm text-gray-600">
                                اطلاعات ضروری برای نکمیل با * مشخص شده است.
                            </p>
                            <p class="mt-5 text-sm text-gray-600">
                                در قسمت توضیحات چنانچه قصد دارید کاربران در مورد دسته بندی ایجاد شده بیشتر مطلع شوند این قسمت را تکمیل نمایید در غیر این صورت قسمت توصیحات را خالی رها کنید
                            </p>
                        </div>
                    </div>
                    <div class="mt-5 md:mt-0 md:col-span-2">
                        <div class="shadow sm:rounded-md sm:overflow-hidden m-2">
                            <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                                <div class="grid md:grid-cols-6 gap-6">
                                    <div class="col-3 sm:col-span-3">
                                        <label for="name" class="block text-sm font-medium text-gray-700">
                                            عنوان فروشگاه:
                                            <span class="text-red-600">*</span>
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="عنوان فروشگاه"
                                               ref="name"
                                               id="name"
                                               v-model="shopForm.title"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.shopForm" :message="$page.props.errorBags.shopForm['title']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="address" class="block text-sm font-medium text-gray-700">
                                            آدرس فروشگاه:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="آدرس فروشگاه"
                                               ref="address"
                                               id="address"
                                               v-model="shopForm.address"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.shopForm" :message="$page.props.errorBags.shopForm['address']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="phone" class="block text-sm font-medium text-gray-700">
                                            شماره تماس فروشگاه:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="شماره تماس فروشگاه"
                                               ref="phone"
                                               id="phone"
                                               v-model="shopForm.phone"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.shopForm" :message="$page.props.errorBags.shopForm['phone']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="instagram_link" class="block text-sm font-medium text-gray-700">
                                            آدرس اینستاگرام:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="آدرس اینستاگرام"
                                               ref="instagram_link"
                                               id="instagram_link"
                                               v-model="shopForm.instagram_link"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.shopForm" :message="$page.props.errorBags.shopForm['instagram_link']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="telegram_link" class="block text-sm font-medium text-gray-700">
                                            آدرس تلگرام:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="آدرس تلگرام"
                                               ref="telegram_link"
                                               id="telegram_link"
                                               v-model="shopForm.telegram_link"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.shopForm" :message="$page.props.errorBags.shopForm['telegram_link']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3"></div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="province" class="block text-sm font-medium text-gray-700">
                                            استان:
                                            <span class="text-red-600">*</span>
                                        </label>
                                        <select id="province" name="province" ref="province"
                                                @change="setCity()"
                                                v-model="shopForm.province_id"
                                                autocomplete="province"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="null">انتخاب استان</option>
                                            <option v-for="province in provinces" :key="province.id"
                                                    :value="province.id">
                                                {{province.title}}
                                            </option>
                                        </select>
                                        <jet-input-error v-if="$page.props.errorBags.shopForm" :message="$page.props.errorBags.shopForm['province_id']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="city" class="block text-sm font-medium text-gray-700">
                                            شهر:
                                            <span class="text-red-600">*</span>
                                        </label>
                                        <select id="city" name="city_id" ref="city_id"
                                                v-model="shopForm.city_id"
                                                autocomplete="status"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="null">انتخاب شهر</option>

                                            <option v-for="city in CurrentCities" :key="city.id"
                                                    :value="city.id">
                                                {{city.title}}
                                            </option>
                                        </select>
                                        <jet-input-error v-if="$page.props.errorBags.shopForm" :message="$page.props.errorBags.shopForm['city_id']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="user" class="block text-sm font-medium text-gray-700">
                                            کاربر:
                                            <span class="text-red-600">*</span>
                                        </label>
                                        <select id="user" name="user" ref="user"
                                                v-model="shopForm.user_id"
                                                autocomplete="status"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="null">انتخاب مدیر</option>

                                            <option v-for="user in userList" :key="user.id"
                                                    :value="user.id">
                                                {{user.first_name}} {{user.last_name}}
                                            </option>
                                        </select>
                                        <jet-input-error v-if="$page.props.errorBags.shopForm" :message="$page.props.errorBags.shopForm['user_id']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="plan" class="block text-sm font-medium text-gray-700">
                                            پلان:
                                            <span class="text-red-600">*</span>
                                        </label>
                                        <select id="plan" name="plan" ref="plan"
                                                v-model="shopForm.plan_id"
                                                autocomplete="status"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="null">انتخاب پلان فروشگاه</option>

                                            <option v-for="plan in planList" :key="plan.id"
                                                    :value="plan.id">
                                                {{plan.title}}
                                            </option>
                                        </select>
                                        <jet-input-error v-if="$page.props.errorBags.shopForm" :message="$page.props.errorBags.shopForm['plan']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-12 sm:col-span-6">
                                        <label for="description" class="block text-sm font-medium text-gray-700">
                                            توضیحات :
                                        </label>
                                        <textarea v-model="shopForm.description" id="description"
                                                  class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                        ></textarea>
                                        <jet-input-error v-if="$page.props.errorBags.shopForm" :message="$page.props.errorBags.shopForm['description']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-4">
                                        <div class="sm:col-span-2">
                                            <div
                                                class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                                <div class="space-y-1 text-center">
                                                    <svg v-if="imageFiles.imageFilePreview===''"
                                                         class="mx-auto h-12 w-12 text-gray-400"
                                                         stroke="currentColor"
                                                         fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                                        <path
                                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"/>
                                                    </svg>
                                                    <img v-else :src="imageFiles.imageFilePreview">
                                                    <div class="flex text-sm text-gray-600">
                                                        <label for="pic"
                                                               class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                            <span>انتخاب فایل</span>
                                                            <input id="pic"
                                                                   name="pic"
                                                                   type="file"
                                                                   @change="onImageFile1Change"
                                                                   class="sr-only">
                                                        </label>
                                                    </div>
                                                    <p class="text-xs text-gray-500">
                                                        تصویر
                                                    </p>
                                                    <jet-input-error v-if="$page.props.errorBags.shopForm" :message="$page.props.errorBags.shopForm['pic']"
                                                                     class="mt-2"/>
                                                    <jet-input-error
                                                        :message="fileUploadErrors.image"
                                                        class="mt-2"/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-2 sm:col-span-2">
                                        <label for="status" class="block text-sm font-medium text-gray-700">
                                            وضعیت:
                                        </label>
                                        <select id="status" name="status" ref="status"
                                                v-model="shopForm.status"
                                                autocomplete="status"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="null">وضعیت</option>
                                            <option v-for="status in statuses" :key="status.id"
                                                    :value="status.id">
                                                {{status.name}}
                                            </option>
                                        </select>
                                        <jet-input-error v-if="$page.props.errorBags.shopForm" :message="$page.props.errorBags.shopForm['status']"
                                                         class="mt-2"/>
                                        <label for="status" class="block text-sm font-medium text-gray-700 mt-4">
                                            تسویه هزینه پلان:
                                        </label>
                                        <select id="payStatus" name="payStatus" ref="payStatus"
                                                v-model="shopForm.payStatus"
                                                autocomplete="payStatus"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="null">حق پلان</option>
                                            <option value="adminPay">
                                                تسویه نقدی
                                            </option>
                                            <option value="userPay">
                                                پرداخت توسط مشتری از پنل کاربری
                                            </option>
                                        </select>
                                        <jet-input-error v-if="$page.props.errorBags.shopForm" :message="$page.props.errorBags.shopForm['payStatus']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="sm:col-span-6 border-b border-gray-500">

                                    </div>
                                    <div class="col-6 sm:col-span-6 text-left">
                                        <button type="submit"
                                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                                v-on:click="submitShopForm">
                                            ذخیره اطلاعات
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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

export default {
    name: "Create",
    components: {Button, Dashboard, JetButton, JetInputError, JetSecondaryButton},
    props: {
        statuses: String,
        provinces:Array,
        cities:Array,
        userList:Array,
        planList:Array,
    },
    data() {
        return {
            CurrentCities:null,
            provinceBd:null,
            imageFiles: {
                imageFilePreview: '',
            },
            fileUploadErrors: {
                image: '',
            },
            shopForm: this.$inertia.form({
                '_method': 'POST',
                title: '',
                address: '',
                phone: '',
                instagram_link:'',
                telegram_link: '',
                description:null,
                pic:null,
                user_id: null,
                plan_id: null,
                province_id:null,
                city_id:null,
                status:null,
                payStatus:null,
            }, {
                bag: 'shopForm',
                resetOnSuccess: false
            })
        }
    },
    methods: {
        setCity(){

            this.CurrentCities = this.cities.filter(city => city.province_id==this.shopForm.province_id)
        },
        onImageFile1Change(e) {
            const file = e.target.files[0];
            if (file.size > (this.$page.props.configs.maximumUploadSize * 1024)) {
                this.fileUploadErrors.image = 'فایل انتخاب شده نباید بیشتر از '
                    + this.$page.props.configs.maximumUploadSize
                    + 'کیلوبایت باشد.';
                return;
            }
            this.fileUploadErrors.image = '';
            this.shopForm.pic = e.target.files[0];
            this.imageFiles.imageFilePreview = URL.createObjectURL(file);
        },
        submitShopForm() {
            this.shopForm.post(route('dashboard.shops.store'), {
                preserveScroll: true
            }).then(response => {

            })
        }
    }
}
</script>

<style scoped>

</style>
