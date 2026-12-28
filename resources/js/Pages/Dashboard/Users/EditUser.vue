<template>
    <Dashboard>
        <template #breadcrumb> / ویرایش اطلاعات {{selectedUser.fullName}}</template>
        <template #dashboardContent>
            <div>
                <div class="md:grid md:grid-cols-3 md:gap-6 bg-gray-300  rounded-lg">
                    <div class="md:col-span-1 m-2">
                        <div class="px-4 sm:px-0 text-justify">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">ویرایش اطلاعات کاربر</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                در این بخش اطلاعات مربوط به کاربر را وارد نمایید.
                            </p>
                            <p class="mt-5 text-sm text-gray-600">
                                در قسمت نام کاربری، یک نام کاربری که از حروف انگلیسی تشکیل شده است را نماید. نام کاربری
                                نباید قبلا برای کاربر دیگری استفاده شده باشد.
                            </p>
                            <p class="mt-5 text-sm text-gray-600">
                                در قسمت کلمه عبور، یک کلمه عبور برای کاربر جدید وارد نماید. بهتر است کلمه عبور انتخابی
                                پیچیدگی لازم جهت جلوگیری از رخنه های امنیتی را داشته باشد.
                                <span class="text-red-800">توجه فرمایید که فقط در صورتی که میخواهید کلمه عبور کاربر را تغییر دهید از این بخش استفاده کنید و در غیر این صورت فیلد کلمه عبور را به حال خود رها کنید.</span>
                            </p>
                            <p class="mt-5 text-sm text-gray-600">
                                در قسمت تلفن تماس، شماره تلفن تماس کاربر جدید وارد نماید. بهتر است در این قسمت شماره
                                موبایل کاربر را وارد نمایید که در صورت نیاز اطلاع رسانی از طریق پیامک صورت گیرد.
                            </p>
                        </div>
                    </div>
                    <div class="mt-5 md:mt-0 md:col-span-2">
                        <div class="shadow sm:rounded-md sm:overflow-hidden m-2">
                            <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                                <div class="grid md:grid-cols-6 gap-6">
                                    <div class="col-3 sm:col-span-3">
                                        <label for="name" class="block text-sm font-medium text-gray-700">
                                            نام:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="نام"
                                               ref="name"
                                               id="name"
                                               v-model="userForm.first_name"
                                               @keyup.enter.native="submitUserForm"/>
                                        <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['first_name']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="name" class="block text-sm font-medium text-gray-700">
                                            نام خانوادگی:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="نام خانوادگی"
                                               ref="last_name"
                                               id="last_name"
                                               v-model="userForm.last_name"
                                               @keyup.enter.native="submitUserForm"/>
                                        <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['last_name']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="name" class="block text-sm font-medium text-gray-700">
                                            کدملی:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="کدملی"
                                               ref="national_code"
                                               id="national_code"
                                               v-model="userForm.national_code"
                                               @keyup.enter.native="submitUserForm"/>
                                        <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['national_code']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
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
                                                       name="gender"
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
                                    <div class="col-3 sm:col-span-3">
                                        <label for="mobile" class="block text-sm font-medium text-gray-700">
                                            تاریخ تولد:
                                        </label>
                                        <datepicker
                                            class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                            v-model="userForm.birth_date"/>
                                        <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['birth_date']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="mobile" class="block text-sm font-medium text-gray-700">
                                            تلفن تماس:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="تلفن تماس"
                                               ref="mobile"
                                               id="mobile"
                                               v-model="userForm.mobile"
                                               @keyup.enter.native="submitUserForm"/>
                                        <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['mobile']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="username" class="block text-sm font-medium text-gray-700">
                                            نام کاربری:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="نام کاربری"
                                               ref="username"
                                               id="username"
                                               v-model="userForm.username"
                                               @keyup.enter.native="submitUserForm"/>
                                        <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['username']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="email" class="block text-sm font-medium text-gray-700">
                                            آدرس ایمیل:
                                        </label>
                                        <input
                                            class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                            placeholder="آدرس ایمیل"
                                            ref="email"
                                            id="email"
                                            type="email"
                                            v-model="userForm.email"
                                            @keyup.enter.native="submitUserForm"/>
                                        <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['email']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="password" class="block text-sm font-medium text-gray-700">
                                            کلمه عبور:
                                        </label>
                                        <input type="password"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="کلمه عبور"
                                               ref="password"
                                               id="password"
                                               v-model="userForm.password"
                                               @keyup.enter.native="submitUserForm"/>
                                        <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['password']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="province" class="block text-sm font-medium text-gray-700">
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
                                    <div class="col-3 sm:col-span-3">
                                        <label for="city" class="block text-sm font-medium text-gray-700">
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
                                    <div class="col-2 sm:col-span-2">
                                        <label for="role" class="block text-sm font-medium text-gray-700">
                                            نقش کاریری:
                                        </label>
                                        <select id="role" name="role" ref="role"
                                                v-model="userForm.role"
                                                autocomplete="role_id"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option v-for="item in role" :key="item.id"
                                                    :value="item.id">
                                                {{item.name}}
                                            </option>
                                        </select>
                                        <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['role_id']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-2 sm:col-span-2">
                                        <label for="account_status" class="block text-sm font-medium text-gray-700">
                                            وضعیت:
                                        </label>
                                        <select id="account_status" name="account_status" ref="account_status"
                                                v-model="userForm.account_status"
                                                autocomplete="account_status"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="null">وضعیت کاربری</option>
                                            <option v-for="status in statuses" :key="status.id"
                                                    :value="status.id">
                                                {{status.name}}
                                            </option>
                                        </select>
                                        <jet-input-error v-if="$page.props.errorBags.userForm" :message="$page.props.errorBags.userForm['account_status']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="sm:col-span-6 border-b border-gray-500">

                                    </div>
                                    <div class="col-6 sm:col-span-6 text-left">
                                        <button type="submit"
                                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                                v-on:click="submitUserForm">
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
    import Datepicker from 'vue3-persian-datetime-picker'
    export default {
        name: "EditUser",
        components: {Dashboard, JetButton, JetInputError, JetSecondaryButton,Datepicker},
        props: {
            statuses: String,
            selectedUser: Object,
            provinces:Array,
            cities:Array,
            role:Array,
        },
        data() {
            return {
                photoPreview: null,
                CurrentCities:null,
                provinceBd:null,
                userForm: this.$inertia.form({
                    '_method': 'PUT',
                    first_name:  this.selectedUser.first_name,
                    last_name:  this.selectedUser.last_name,
                    username:  this.selectedUser.username,
                    email: this.selectedUser.email,
                    password:  this.selectedUser.password,
                    mobile:  this.selectedUser.mobile,
                    account_status:  this.selectedUser.account_status,
                    province_id: this.selectedUser.province_id,
                    city_id: this.selectedUser.city_id,
                    gender: this.selectedUser.gender,
                    national_code: this.selectedUser.national_code,
                    role: this.selectedUser.role,
                    birth_date:this.selectedUser.birth_date
                }, {
                    bag: 'userForm',
                    resetOnSuccess: false
                })
            }
        },
        async mounted() {
            await this.setCity();
        },
        methods: {
            setCity(){

                this.CurrentCities = this.cities.filter(city => city.province_id==this.userForm.province_id)
            },
            selectNewPhoto() {
                this.$refs.photo.click();
            },
            updatePhotoPreview() {
                const reader = new FileReader();

                reader.onload = (e) => {
                    this.photoPreview = e.target.result;
                };

                reader.readAsDataURL(this.$refs.photo.files[0]);
                this.userForm.deleteCompanyLogo = false;
            },
            deletePhoto() {
                this.userForm.deleteCompanyLogo = true;
                this.selectedUser.companyLogoUrl = null
                this.photoPreview = null
            },
            submitUserForm() {
                if (this.$refs.photo) {
                    this.userForm.companyLogo = this.$refs.photo.files[0]
                }
                if (this.userForm.password === '') delete this.userForm.password;
                this.userForm.post(route('dashboard.users.update', {id: this.selectedUser.id}), {
                    preserveScroll: true
                }).then(response => {

                })
            }
        }
    }
</script>

<style scoped>

</style>
