<template>
    <Dashboard>
        <template #breadcrumb>
            / لیست پیام های ارسالی
        </template>
        <template #dashboardContent>
            <div class="flex flex-col">
                <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                            <div class="flex flex-wrap">
                                <input type="text"
                                       v-model="string"
                                       placeholder="جستجو در پیام های ارسالی..."
                                       class="shadow-sm mx-1 focus:ring-indigo-500 focus:border-indigo-500 mt-1 sm:w-1/3 block sm:text-sm border-gray-300 rounded-md border">
                                <JetButton @click="search">جستجو</JetButton>
                            </div>
                            <jet-button
                                class="float-left">
                                <Link :href="route('dashboard.sms.contacts.list')">
                                    مدیریت مخاطبان
                                </Link>
                            </jet-button>
                            <MessageSend />
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        شماره مخاطب
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        متن پیام
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        ارسال کننده
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        تاریخ ارسال
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        وضعیت
                                    </th>
                                </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="item in dataList.data" :key="item.id">
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900">
                                            <span>{{item.mobile}}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900">
                                            {{item.message}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900">
                                            {{item.creator.fullName}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900">
                                            {{new Date(item.created_at).toLocaleDateString('fa-ir')}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900 rounded-lg p-1" :class="statusColors(item.status)">
                                            {{item.statusText}}
                                        </div>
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
import {Link} from '@inertiajs/inertia-vue3'
import myMixin from "../../../myMixin";
import Dashboard from "@/Pages/Dashboard";
import JetButton from '@/Jetstream/Button';
import Pagination from "@/Pages/Dashboard/Components/Pagination";
import MessageSend from "../Components/MessageSend";
export default {
    props:{
        paginatedLinks:Array,
        dataList:Array,
    },
    name: "Index",
    components: {MessageSend, Dashboard,Link,JetButton,Pagination},
    mixins:[myMixin],
    data(){
        return{
            string:this.getParam('string')
        }
    },
    methods:{
        search(){
            this.$inertia.get(route('dashboard.sms.list',{string:this.string}))
        },
    }
}
</script>

<style scoped>

</style>
