<template>
    <Dashboard>
        <template #breadcrumb>
            <Link :href="route('dashboard.ads.list')"> / لیست آگهی ها</Link>
            <span v-if="getParam('trashed')"> / سطل زباله</span>
        </template>
        <template #dashboardContent>
            <div class="flex flex-col">
                <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                           <div class="flex flex-wrap">
                               <input type="text"
                                      v-model="string"
                                      placeholder="جستجو از روی آگهی یا شماره تلفن آگهی دهنده ..."
                                      class="shadow-sm mx-1 focus:ring-indigo-500 focus:border-indigo-500 mt-1 sm:w-1/3 block sm:text-sm border-gray-300 rounded-md border">
                               <JetButton @click="search">جستجو</JetButton>
                           </div>
                            <jet-button class=" sm:float-left">
                                <Link :href="route('dashboard.ads.create')">
                                    ثبت آگهی جدید
                                </Link>
                            </jet-button>
                            <jet-button
                                class="float-left mx-2 bg-red-600">
                                <Link
                                    class="float-left"
                                    :href="route('dashboard.ads.list',{trashed:true})">
                                    سطل زباله
                                </Link>
                            </jet-button>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        عنوان
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        نام آگهی دهنده
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        شماره تماس آگهی دهنده
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        تاریخ انقضا آگهی
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        دسته آگهی
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        نوع آگهی
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        آگهی vip دارد
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        وضعیت
                                    </th>
                                    <th scope="col" class="px-6 py-3 bg-gray-50">عملیات</th>
                                </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="item in dataList.data" :key="item.id">
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900">
                                            {{item.title}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        {{item.user.fullName}}
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        {{item.user.mobile}}
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        {{new Date(item.exp_date).toLocaleString('fa-ir')}}
                                    </td>
                                    <td class="text-center">
                                        {{ item.category?.title }}
                                    </td>
                                    <td class="text-center">
                                        {{ item.type?.title }}
                                    </td>
                                    <td class="text-center">
                                        <span class="px-3 rounded-full text-green-600" v-if="item.is_request===1" :class="statusColors(item.is_request)">بله</span>
                                        <span class="px-3 rounded-full text-green-600" v-else :class="statusColors(item.is_request)">خیر</span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <Toggle @click="changeAdsStatus(item.id) " v-model="item.status" class="mr-2" labelledby="toggle-instantaneous" describedby="toggle-description" />
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <Link v-if="!getParam('trashed')" :href="route('dashboard.ads.view',{id: item.id})"
                                                     class="text-indigo-600 hover:text-indigo-900">
                                            <svg class="p-icon"><use href="/estate/solar.svg#i-edit"/></svg>
                                        </Link>
                                        <span v-if="getParam('trashed')" @click="restoreItem(item.id) "
                                              class="text-indigo-600 hover:text-indigo-900 cursor-pointer">
                                            <i class="inline-flex inline"><svg class="p-icon"><use href="/estate/solar.svg#i-restore"/></svg></i>
                                        </span>
                                        <Link method="DELETE"
                                                     href="#"
                                                     v-on:click="deleteRow(item.id)"
                                                     class="text-red-600 hover:text-red-900">
                                            <svg class="p-icon"><use href="/estate/solar.svg#i-delete"/></svg>
                                        </Link>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <pagination
                                :totalRows="dataList.total"
                                :urlsArray="paginatedLinks"
                                :previousPageUrl="dataList.prev_page_url"
                                :nextPageUrl="dataList.next_page_url"
                            >
                            </pagination>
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
import Pagination from "@/Pages/Dashboard/Components/Pagination";
import myMixin from "../../../myMixin";
import { Link } from '@inertiajs/inertia-vue3'
import Toggle from '@vueform/toggle'
export default {
    name: "ShopsList",
    components: {Dashboard, JetButton, Pagination,Link,Toggle},
    mixins:[myMixin],
    props: {
        type: String,
        dataList: Object,
        paginatedLinks: Array,
    },
    data(){
        return{
            string:this.getParam('string'),
            item:{
                status:[]
            }
        }
    },
    mounted() {
        console.log(this.dataList)
    },
    methods: {
        search(){
            this.$inertia.get(route('dashboard.ads.list',{string:this.string}))
        },
        statusColors(status) {
            switch (status) {
                case 0:
                    return 'bg-yellow-100 text-yellow-800';
                case 1:
                    return 'bg-green-100 text-green-800';
                case 2:
                    return 'bg-red-100 text-red-800';
            }
        },
        deleteRow(id) {
            this.$inertia.delete(route('dashboard.ads.destroy',{id:id}), {
                onBefore: () => confirm('آیا از حذف این آگهی مطمئن هستید؟'),
            })
        },
        changeAdsStatus(id) {
            this.$inertia.patch(route('dashboard.ads.changeStatus',{id:id}))
        },
        restoreItem(id){
            this.$inertia.post(route('dashboard.ads.restore',{id:id}),{id:id}, {
                onBefore: () => confirm('آیا از بازیابی این آیتم مطمئن هستید؟'),
            })
        },
    }
}
</script>

<style scoped>
@import "@vueform/toggle/themes/default.css";
</style>
