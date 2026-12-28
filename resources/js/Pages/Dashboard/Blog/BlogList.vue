<template>
    <Dashboard>
        <template #breadcrumb>
            <Link :href="route('dashboard.blogs.list')"> / لیست وبلاگ </Link>
            <span v-if="getParam('trashed')"> / سطل زباله</span></template>
        <template #dashboardContent>
            <div class="flex flex-col">
                <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                            <jet-button
                                class="float-left">
                                <Link :href="route('dashboard.blogs.create')">
                                    ثبت بلاگ جدید
                                </Link>
                            </jet-button>
                            <jet-button
                                class="float-left mx-2 bg-red-600">
                                <Link
                                    class="float-left"
                                    :href="route('dashboard.blogs.list',{trashed:true})">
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
                                        نویسنده
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        دسته بندی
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
                                            <span>{{item.title}}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900">
                                            {{item.creator?.fullName}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900">
                                            {{item.category?.title}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900 rounded-lg p-1" :class="statusColors(item.status)">
                                            {{item.statusText}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <Link v-if="!getParam('trashed')" :href="route('dashboard.blogs.view',{id: item.id})"
                                              class="text-indigo-600 hover:text-indigo-900">
                                            <svg class="inline" style="width:24px;height:24px" viewBox="0 0 24 24">
                                                <path fill="currentColor"
                                                      d="M23.5,17L18.5,22L15,18.5L16.5,17L18.5,19L22,15.5L23.5,17M12,9A3,3 0 0,1 15,12A3,3 0 0,1 12,15A3,3 0 0,1 9,12A3,3 0 0,1 12,9M12,17C12.5,17 12.97,16.93 13.42,16.79C13.15,17.5 13,18.22 13,19V19.45L12,19.5C7,19.5 2.73,16.39 1,12C2.73,7.61 7,4.5 12,4.5C17,4.5 21.27,7.61 23,12C22.75,12.64 22.44,13.26 22.08,13.85C21.18,13.31 20.12,13 19,13C18.22,13 17.5,13.15 16.79,13.42C16.93,12.97 17,12.5 17,12A5,5 0 0,0 12,7A5,5 0 0,0 7,12A5,5 0 0,0 12,17Z"/>
                                            </svg>
                                        </Link>
                                        <span v-if="getParam('trashed')" @click="restoreItem(item.id) "
                                              class="text-indigo-600 hover:text-indigo-900 cursor-pointer">
                                            <i class="material-icons inline">restore_from_trash</i>
                                        </span>
                                        <button type="button"
                                              v-on:click="deleteItem(item.id)"
                                              class="text-red-600 hover:text-red-900">
                                            <svg class="inline" style="width:24px;height:24px" viewBox="0 0 24 24">
                                                <path fill="currentColor"
                                                      d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z"/>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <pagination
                                v-if="paginatedLinks"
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
import { Link } from '@inertiajs/inertia-vue3'
import JetConfirmationModal from '@/Jetstream/ConfirmationModal';
import JetInputError from '@/Jetstream/InputError';
import JetSecondaryButton from '@/Jetstream/SecondaryButton'
import Toggle from '@vueform/toggle'
import Tooltip from "../Components/Tooltip";
import myMixin from "../../../myMixin";
export default {
    name: "BlogList",
    components: {
        Tooltip, Dashboard, JetButton,
        Pagination,Link,JetConfirmationModal,
        JetInputError,JetSecondaryButton,Toggle},
    mixins:[myMixin],
    props: {
        dataList: Object,
        paginatedLinks: Array,
    },
    methods: {
        restoreItem(id){
            this.$inertia.post(route('dashboard.blogs.restore'),{id:id}, {
                onBefore: () => confirm('آیا از بازیابی این آیتم مطمئن هستید؟'),
            })
        },
        deleteItem(id) {
            this.$inertia.delete(route('dashboard.blogs.destroy',{id:id}), {
                onBefore: () => confirm('آیا از حذف این آیتم مطمئن هستید؟'),
            })
        },
    }
}
</script>

<style scoped>
@import "@vueform/toggle/themes/default.css";
input:checked ~ .dot {
    transform: translateX(100%);
    background-color: #48bb78;
}
</style>
