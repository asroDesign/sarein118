<template>
    <div>
        <div class="block sm:hidden p-3 rounded bg-gray-600">
            <div class="p-2 m-1 grid grid-cols-8 rounded"
                 :class="step===1 ? 'bg-pink-600 text-white' : 'bg-gray-300'">
                <div class="col-1 self-center">
                    <svg class="p-icon"><use href="/estate/solar.svg#i-users"/></svg>
                </div>
                <div class="col-span-7 p-1">
                    <p class="font-base font-bold">
                        <inertia-link v-if="customerInfo && edit"
                                      :href="route('dashboard.profiles.customers.edit',{profileId})">
                            مشتری
                        </inertia-link>
                        <span v-else>مشتری</span>
                    </p>
                    <p class="font-sm">
                        اطلاعات حقیقی و حقوقی مشتری
                    </p>
                </div>
            </div>
            <div class="p-2 m-1 grid grid-cols-8 rounded"
                 :class="step===2 ? 'bg-pink-600 text-white' : 'bg-gray-300'">
                <div class="col-1 self-center">
                    <svg class="p-icon"><use href="/estate/solar.svg#i-form"/></svg>
                </div>
                <div class="col-span-7 p-1">
                    <inertia-link v-if="businessInfo && edit"
                                  :href="route('dashboard.profiles.businesses.edit',{profileId})">
                        <p class="font-base font-bold">
                            کسب و کار</p>
                    </inertia-link>
                    <span v-else>کسب و کار</span>
                    <p class="font-sm">اطلاعات کسب و کار</p>
                </div>
            </div>
            <div class="p-2 m-1 grid grid-cols-8 rounded"
                 :class="step===3 ? 'bg-pink-600 text-white' : 'bg-gray-300'">
                <div class="col-1 self-center">
                    <svg class="p-icon"><use href="/estate/solar.svg#i-user"/></svg>
                </div>
                <div class="col-span-7 m-1 p-1">
                    <inertia-link v-if="accountsInfo && edit"
                                  :href="route('dashboard.profiles.accounts.edit',{profileId})">
                        <p class="font-base font-bold">
                            حساب های بانکی
                        </p>
                    </inertia-link>
                    <span v-else>حساب های بانکی</span>
                    <p class="font-sm">اطلاعات حساب های بانکی مشتری</p>
                </div>
            </div>
            <div class="p-2 m-1 grid grid-cols-8 rounded"
                 :class="step===4 ? 'bg-pink-600 text-white' : 'bg-gray-300'">
                <div class="col-1 self-center ">
                    <svg class="p-icon"><use href="/estate/solar.svg#i-wallet"/></svg>
                </div>
                <div class="col-span-7 m-1 p-1 bg-gray-300 rounded"
                     :class="step===4 ? 'bg-pink-600' : 'bg-gray-300'">
                    <p class="font-base font-bold">
                        <inertia-link v-if="deviceInfo && edit"
                                      :href="route('dashboard.profiles.devices.edit',{profileId})">
                            دستگاه
                        </inertia-link>
                        <span v-else>دستگاه</span>
                    </p>
                    <p class="font-sm">انتخاب دستگاه</p>
                </div>
            </div>
            <div class="p-2 m-1 grid grid-cols-8 rounded"
                 :class="step===5 ? 'bg-pink-600 text-white' : 'bg-gray-300'">
                <div class="col-1 self-center">
                    <svg class="p-icon"><use href="/estate/solar.svg#i-check"/></svg>
                </div>
                <div class="col-span-7 m-1 p-1 bg-gray-300 rounded"
                     :class="step===5 ? 'bg-pink-600' : 'bg-gray-300'">
                    <p class="font-base font-bold">جمع بندی</p>
                    <p class="font-sm">بررسی نهایی اطلاعات و جمع بندی!</p>
                </div>
            </div>
        </div>
        <div class="hidden md:flex m-2">
            <div class="w-1/5 text-center px-6">
                <div
                    :class="step===1 ? 'bg-pink-600' : 'bg-gray-300'"
                    class=" rounded-lg flex items-center justify-center border border-gray-200"
                >
                    <div
                        class="w-1/3 bg-transparent h-20 flex items-center justify-center icon-step"
                    >
                        <svg class="p-icon"><use href="/estate/solar.svg#i-users"/></svg>
                    </div>
                    <div
                        :class="step===1 ? 'bg-pink-300' : 'bg-gray-200'"
                        class="w-2/3 h-24 flex flex-col items-center justify-center px-1 rounded-r-lg body-step"
                    >
                        <h2 class="font-bold text-sm">
                            <inertia-link v-if="customerInfo && edit"
                                          :href="route('dashboard.profiles.customers.edit',{profileId})">
                                مشتری
                            </inertia-link>
                            <span v-else>مشتری</span>
                        </h2>
                        <p class="text-xs text-gray-600">
                            اطلاعات حقیقی و حقوقی مشتری
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex-1 flex items-center justify-center">
                <svg class="p-icon"><use href="/estate/solar.svg#i-arrow"/></svg>
            </div>
            <div class="w-1/5 text-center px-6">
                <div
                    :class="step===2 ? 'bg-pink-600' : 'bg-gray-300'"
                    class="rounded-lg flex items-center justify-center border border-gray-200"
                >
                    <div
                        class="w-1/3 bg-transparent h-20 flex items-center justify-center icon-step"
                    >
                        <svg class="p-icon"><use href="/estate/solar.svg#i-form"/></svg>
                    </div>
                    <div
                        :class="step===2 ? 'bg-pink-300' : 'bg-gray-200'"
                        class="w-2/3 h-24 flex flex-col items-center justify-center px-1 rounded-r-lg body-step"
                    >
                        <h2 class="font-bold text-sm">
                            <inertia-link v-if="businessInfo && edit"
                                          :href="route('dashboard.profiles.businesses.edit',{profileId})">
                                کسب و کار
                            </inertia-link>
                            <span v-else>کسب و کار</span>
                        </h2>
                        <p class="text-xs text-gray-600">
                            اطلاعات کسب و کار
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex-1 flex items-center justify-center">
                <svg class="p-icon"><use href="/estate/solar.svg#i-arrow"/></svg>
            </div>
            <div class="w-1/5 text-center px-6">
                <div
                    :class="step===3 ? 'bg-pink-600' : 'bg-gray-300'"
                    class="bg-gray-300 rounded-lg flex items-center justify-center border border-gray-200"
                >
                    <div class="w-1/3 bg-transparent h-20 flex items-center justify-center icon-step">
                        <svg class="p-icon"><use href="/estate/solar.svg#i-user"/></svg>
                    </div>
                    <div
                        :class="step===3 ? 'bg-pink-300' : 'bg-gray-200'"
                        class="w-2/3 h-24 flex flex-col items-center justify-center px-1 rounded-r-lg body-step"
                    >
                        <p class="font-base font-bold">
                            <inertia-link v-if="accountsInfo && edit"
                                          :href="route('dashboard.profiles.accounts.edit',{profileId})">
                                حساب های بانکی
                            </inertia-link>
                            <span v-else>حساب های بانکی</span>
                        </p>
                        <p class="text-xs text-gray-600">
                            اطلاعات حساب های بانکی مشتری
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex-1 flex items-center justify-center">
                <svg class="p-icon"><use href="/estate/solar.svg#i-arrow"/></svg>
            </div>
            <div class="w-1/5 text-center px-6">
                <div
                    :class="step===4 ? 'bg-pink-600' : 'bg-gray-300'"
                    class="rounded-lg flex items-center justify-center border border-gray-200"
                >
                    <div
                        class="w-1/3 bg-transparent h-20 flex items-center justify-center icon-step"
                    >
                        <svg class="p-icon"><use href="/estate/solar.svg#i-wallet"/></svg>
                    </div>
                    <div
                        :class="step===4 ? 'bg-pink-300' : 'bg-gray-200'"
                        class="w-2/3 h-24 flex flex-col items-center justify-center px-1 rounded-r-lg body-step"
                    >
                        <p class="font-base font-bold">
                            <inertia-link v-if="deviceInfo && edit"
                                          :href="route('dashboard.profiles.devices.edit',{profileId})">
                                دستگاه
                            </inertia-link>
                            <span v-else>دستگاه</span>
                        </p>
                        <p class="text-xs text-gray-600">
                            انتخاب دستگاه
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex-1 flex items-center justify-center">
                <svg class="p-icon"><use href="/estate/solar.svg#i-arrow"/></svg>
            </div>
            <div class="w-1/5 text-center px-6">
                <div
                    :class="step===5 ? 'bg-pink-600' : 'bg-gray-300'"
                    class="rounded-lg flex items-center justify-center border border-gray-200"
                >
                    <div class="w-1/3 bg-transparent h-20 flex items-center justify-center icon-step">
                        <svg class="p-icon"><use href="/estate/solar.svg#i-check"/></svg>
                    </div>
                    <div
                        :class="step===5 ? 'bg-pink-300' : 'bg-gray-200'"
                        class="w-2/3 bg-gray-200 h-24 flex flex-col items-center justify-center px-1 rounded-r-lg body-step"
                    >
                        <h2 class="font-bold text-sm">
<!--                            <inertia-link :href="route('dashboard.profiles.view',{profileId})">-->
<!--                                جمع بندی-->
<!--                            </inertia-link>-->
                        </h2>
                        <p class="text-xs text-gray-600">
                            بررسی نهایی اطلاعات و جمع بندی!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "ProfileSteps",
        props: {
            edit: false,
            step: Number,
            customerInfo: false,
            businessInfo: false,
            accountsInfo: false,
            deviceInfo: false,
            profileId: ''
        }
    }
</script>

<style scoped>

</style>
