<template>
    <Dashboard>
        <template #breadcrumb> / لیست تیکت ها</template>
        <template #dashboardContent>
            <div class="flex flex-col">
                <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        کاربر
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        موضوع
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        خوانده شده
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        وضعیت
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        تاریخ بروزرسانی
                                    </th>
                                    <th scope="col" class="px-6 py-3 bg-gray-50">عملیات</th>
                                </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="item in dataList.data" :key="item.id">
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900">
                                            <span v-if="item.user.first_name">{{item.user.fullName}}</span>
                                            <span v-else>{{item.user.mobile}}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900">
                                            {{item.subject}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <span v-if="!item.messages[0].user_id" :class="item.is_read==1 ? 'text-green-600' : 'text-red-500'"
                                              class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full inline-flex"><svg class="p-icon"><use href="/estate/solar.svg#i-check"/></svg></span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div :class="item.status!='deactive' ? 'text-green-400' : 'text-red-600'"
                                             class="text-sm">
                                            {{item.statusText}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900">
                                            {{item.humanDate}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900 flex items-center">
                                        <Tooltip tooltip-text="غیرفعال کردن">
                                            <span v-show="item.status!='deactive'" @click="changeTicketStatus(item.id)"
                                                  class="inline-flex text-red-600 cursor-pointer"><svg class="p-icon"><use href="/estate/solar.svg#i-close"/></svg></span>
                                        </Tooltip>
                                        <Link :href="route('dashboard.tickets.show',{id: item.id})"
                                              class="text-indigo-600 hover:text-indigo-900">
                                            <svg class="p-icon"><use href="/estate/solar.svg#i-edit"/></svg>
                                        </Link>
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
import myMixin from "@/myMixin";
import { Link } from '@inertiajs/inertia-vue3'
import JetConfirmationModal from '@/Jetstream/ConfirmationModal';
import JetInputError from '@/Jetstream/InputError';
import JetSecondaryButton from '@/Jetstream/SecondaryButton'
import Toggle from '@vueform/toggle'
import Tooltip from "../Components/Tooltip";
export default {
    name: "Index",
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
        changeTicketStatus(id){
            this.$inertia.post(route('dashboard.tickets.changeTicketStatus'),{id:id},{
                onSuccess:()=> {
                    this.dataList.data.find(item=>item.id===id).status='deactive'
                }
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
