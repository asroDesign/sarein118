<template>
    <Dashboard>
        <template #breadcrumb> / لیست پلان ها</template>
        <template #dashboardContent>
            <div class="flex flex-col">
                <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                            <jet-button class="m-5 sm:float-left">
                                <Link :href="route('dashboard.plans.create')">
                                    ثبت پلان جدید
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
                                        نوع پلان
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        قیمت
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        مدت زمان قابل استفاده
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
                                        {{item.type.title}}
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        {{replaceNumber(number_format(item.amount))}} ریال
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        {{replaceNumber(item.ex_date)}} ماه
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <span
                                            :class="statusColors(item.status)"
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                                          {{item.statusText}}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <Link :href="route('dashboard.plans.view',{id: item.id})"
                                                     class="text-indigo-600 hover:text-indigo-900">
                                            <svg class="inline" style="width:24px;height:24px" viewBox="0 0 24 24">
                                                <path fill="currentColor"
                                                      d="M23.5,17L18.5,22L15,18.5L16.5,17L18.5,19L22,15.5L23.5,17M12,9A3,3 0 0,1 15,12A3,3 0 0,1 12,15A3,3 0 0,1 9,12A3,3 0 0,1 12,9M12,17C12.5,17 12.97,16.93 13.42,16.79C13.15,17.5 13,18.22 13,19V19.45L12,19.5C7,19.5 2.73,16.39 1,12C2.73,7.61 7,4.5 12,4.5C17,4.5 21.27,7.61 23,12C22.75,12.64 22.44,13.26 22.08,13.85C21.18,13.31 20.12,13 19,13C18.22,13 17.5,13.15 16.79,13.42C16.93,12.97 17,12.5 17,12A5,5 0 0,0 12,7A5,5 0 0,0 7,12A5,5 0 0,0 12,17Z"/>
                                            </svg>
                                        </Link>
                                        <Button method="DELETE"
                                                     href="#"
                                                     v-on:click="deleteRow(item.id)"
                                                     class="text-red-600 hover:text-red-900">
                                            <svg class="inline" style="width:24px;height:24px" viewBox="0 0 24 24">
                                                <path fill="currentColor"
                                                      d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z"/>
                                            </svg>
                                        </Button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <!--                            <pagination-->
                            <!--                                :totalRows="users.total"-->
                            <!--                                :urlsArray="paginatedLinks"-->
                            <!--                                :previousPageUrl="users.prev_page_url"-->
                            <!--                                :nextPageUrl="users.next_page_url"-->
                            <!--                            >-->
                            <!--                            </pagination>-->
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
import Button from "../../../Jetstream/Button";
import { Link } from '@inertiajs/inertia-vue3'
export default {
    name: "PlanList",
    components: {Button, Dashboard, JetButton, Pagination,Link},
    mixins:[myMixin],
    props: {
        type: String,
        dataList: Object,
        paginatedLinks: Array,

    },
    mounted() {
      console.log(this.dataList)
    },
    methods: {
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
            this.$inertia.delete(route('dashboard.plans.destroy',{id:id}), {
                onBefore: () => confirm('آیا از حذف این پلان مطمئن هستید؟'),
            })
        }
    }
}
</script>

<style scoped>

</style>
