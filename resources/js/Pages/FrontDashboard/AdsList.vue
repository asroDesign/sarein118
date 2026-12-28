<template>
    <user-panel>
        <template #content>
            <div class="mt-4 col-span-9 sm:col-span-8" :class="{'mb-9':isMobile()}">
                <div class="text-center pb-6">
                    <h1 class="text-2xl sgk_color font-bold">پیگیری سفارشات</h1>
                    <p>برای مشاهده وضعیت سفارش برروی وضعیت سفارش آن کلیک کنید</p>
                </div>
                <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div v-if="isMobile()" class="mb-4">
                        <div class="rounded-xl bg-white shadow-md sm:p-5 p-3 px-6 divide-y divide-gray-300">
                            <div v-for="(item,key) in dataList.data" :key="item.id"
                                 class="text-center">
                                <Link :href="route('advertisingShow',{id:item.id})" target="_blank">
                                    <div class="flex justify-between mt-2">
                                        <div>عنوان آگهی:</div>
                                        <div>
                                            {{item.title}}
                                        </div>
                                    </div>
                                    <div class="flex justify-between mt-2">
                                        <div>تاریخ ثبت:</div>
                                        <div>
                                            {{ new Date(item.created_at).toLocaleDateString('fa-ir') }}
                                        </div>
                                    </div>
                                    <div class="flex justify-between mt-2">
                                        <div>تعداد بازدید :</div>
                                        <div>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full border border-gray-400 rounded-full text-gray-800">
                                                 {{ replaceNumber(number_format(item.views_count))}}
                                             </span>
                                        </div>
                                    </div>
                                    <div class="flex justify-between mt-2">
                                        <div>وضعیت :</div>
                                        <div >
                                            {{item.statusText}}
                                        </div>
                                    </div>
                                    <div class="flex justify-between mt-2">
                                        <div>عملیات:</div>
                                        <div>
                                            <Link :href="route('user.ads.show',{id:item.id})">
                                                <span class="material-icons cursor-pointer text-green-500">visibility</span>
                                            </Link>
                                        </div>
                                    </div>
                                </Link>
                            </div>
                        </div>
                    </div>
                    <div v-if="!isMobile()" class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                        <div class="rounded-full bg-white shadow-md sm:p-5 p-3 px-6">
                            <div class=" justify-between grid grid-cols-6 text-center sgk_color font-bold">
                                <div class="col-span-2">عنوان آگهی</div>
                                <div class="col-span-1">تاریخ ثبت</div>
                                <div class="col-span-1">تعداد بازدید</div>
                                <div class="col-span-1">وضعیت </div>
                                <div class="col-span-1">عملیات </div>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-white shadow-xl sm:p-6 p-3 my-4">
                            <div v-for="(item,key) in dataList.data" :key="item.id" :class="key % 2==0 ? 'bg-gray-100' : ''"
                                 class="flex justify-between grid grid-cols-6 text-center">
                                <div class="col-span-2 items-center pt-4">
                                    <Link :href="route('advertisingShow',{id:item.id})" target="_blank">
                                        {{item.title}}
                                    </Link>
                                </div>
                                <div class="col-span-1 items-center pt-4">{{ new Date(item.created_at).toLocaleDateString('fa-ir') }}</div>
                                <div class="col-span-1 items-center pt-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full border border-gray-400 rounded-full text-gray-800">
                                        {{ replaceNumber(number_format(item.views_count)) }}
                                    </span>
                                </div>
                                <div class="col-span-1 items-center pt-4">
                                    <span >
                                        {{item.statusText}}
                                    </span>
                                </div>
                                <div class="col-span-1 items-center pt-4">
                                    <Tooltip tooltip-text="ویرایش ">
                                        <Link :href="route('user.ads.show',{id:item.id})">
                                            <span class="material-icons cursor-pointer text-green-500">visibility</span>
                                        </Link>
                                    </Tooltip>
                                </div>
                            </div>
                        </div>
                    </div>
                    <pagination
                        :totalRows="dataList.total"
                        :urlsArray="paginatedLinks"
                        :previousPageUrl="dataList.prev_page_url"
                        :nextPageUrl="dataList.next_page_url"
                    >
                    </pagination>
                </div>
            </div>
        </template>
    </user-panel>
</template>

<script>
import UserPanel from "../../Layouts/UserPanel";
import myMixin from "../../myMixin";
import Tooltip from "../Dashboard/Components/Tooltip";
import {Link} from '@inertiajs/inertia-vue3'
import Pagination from "@/Pages/Dashboard/Components/Pagination";
export default {
    name: "AdsList",
    mixins:[myMixin],
    components: {Tooltip, UserPanel,Link,Pagination},
    props:{
        dataList:Array,
        paginatedLinks:Object,
    },
    data(){
        return{
            showOrderStatus:false,
        }
    }
}
</script>

<style scoped>

</style>
