<template>
    <Dashboard>
        <template #breadcrumb> / لیست نوع آگهی ها</template>
        <template #dashboardContent>
            <div class="flex flex-col">
                <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                            <jet-button class="m-5 sm:float-left">
                                <jet-button  @click.native="newCategory">
                                    ثبت نوع جدید
                                </jet-button>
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
                                        دارای هزینه ثبت
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        مدت انقضا آگهی
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        هزینه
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
                                        <span v-if="item.is_planed===1" :class="statusColors(item.is_planed)">بله</span>
                                        <span v-else :class="statusColors(item.is_planed)">خیر</span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <span>{{item.exp_date_ads}}</span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <span>{{item.amount}}</span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <span
                                            :class="statusColors(item.status)"
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                                          {{getStatus(item.status)}}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <button class="text-indigo-600 hover:text-indigo-900"
                                                v-on:click="editCategory(item)">
                                            <svg style="display:inline;width:24px;height:24px" viewBox="0 0 24 24">
                                                <path fill="currentColor"
                                                      d="M23.5,17L18.5,22L15,18.5L16.5,17L18.5,19L22,15.5L23.5,17M12,9A3,3 0 0,1 15,12A3,3 0 0,1 12,15A3,3 0 0,1 9,12A3,3 0 0,1 12,9M12,17C12.5,17 12.97,16.93 13.42,16.79C13.15,17.5 13,18.22 13,19V19.45L12,19.5C7,19.5 2.73,16.39 1,12C2.73,7.61 7,4.5 12,4.5C17,4.5 21.27,7.61 23,12C22.75,12.64 22.44,13.26 22.08,13.85C21.18,13.31 20.12,13 19,13C18.22,13 17.5,13.15 16.79,13.42C16.93,12.97 17,12.5 17,12A5,5 0 0,0 12,7A5,5 0 0,0 7,12A5,5 0 0,0 12,17Z"/>
                                            </svg>
                                        </button>
                                        <Link method="DELETE"
                                                     href="#"
                                                     v-on:click="deleteRow(item.id)"
                                                     class="text-red-600 hover:text-red-900">
                                            <svg class="inline" style="width:24px;height:24px" viewBox="0 0 24 24">
                                                <path fill="currentColor"
                                                      d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z"/>
                                            </svg>
                                        </Link>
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
            <jet-confirmation-modal :show="submitCategoryModal" @close="submitCategoryModal = false">
                <template #title>
                    {{editCategoryModal ? 'ویرایش نوع آگهی بندی' : 'ثبت نوع جدید'}}
                </template>
                <template #content>
                    <div class="mt-2 grid md:grid-cols-6 gap-6 ">
                        <div class="my-2 col-3 sm:col-span-3">
                            <label>
                                برای مثال: اجاره
                            </label>
                            <input type="text"
                                   v-model="typeForm.title"
                                   placeholder="عنوان"
                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                            <jet-input-error v-if="$page.props.errorBags.typeForm"
                                             :message="$page.props.errorBags.typeForm['title']" class="mt-2"/>
                        </div>
                        <div class="m-3 col-3 sm:col-span-3">
                            <label>آیا این نوع آگهی دارای هزینه است:</label>
                            <select v-model="typeForm.is_planed"
                                    class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="null">انتخاب نوع پارامتر</option>
                                <option value="1">دارای هزینه می باشد</option>
                                <option value="0">رایگان</option>
                            </select>
                        </div>
                        <div v-if="parseInt(typeForm.is_planed)===1" class="my-2 col-3 sm:col-span-3">
                            <input type="number"
                                   v-model="typeForm.amount"
                                   placeholder="هزینه آگهی"
                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                            <jet-input-error v-if="$page.props.errorBags.typeForm"
                                             :message="$page.props.errorBags.typeForm['amount']" class="mt-2"/>
                        </div>
                        <div class="my-2 col-3 sm:col-span-3">
                            <input type="number"
                                   v-model="typeForm.exp_date_ads"
                                   placeholder="مدت زمان انقضا آگهی‌(روز)"
                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                            <jet-input-error v-if="$page.props.errorBags.typeForm"
                                             :message="$page.props.errorBags.typeForm['exp_date_ads']" class="mt-2"/>
                        </div>

                        <div v-if="parseInt(typeForm.is_planed)===1" class="my-2 col-3 sm:col-span-3">
                            <input type="number"
                                   v-model="typeForm.offer"
                                   placeholder="میزان تخفیف (درصد)"
                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                            <jet-input-error v-if="$page.props.errorBags.typeForm"
                                             :message="$page.props.errorBags.typeForm['offer']" class="mt-2"/>
                            <span>در صورت نداشتن تخفیف آن را خالی رها کنید یا صفر وارد کنید</span>
                        </div>
                        <div v-if="editCategoryModal" class="m-3 col-3 sm:col-span-3">
                            <label>وضعیت:</label>
                            <select v-model="typeForm.status"
                                    class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="null">انتخاب وضعیت </option>
                                <option value="1">فعال</option>
                                <option value="0">غیرفعال</option>
                                <option value="2">معلق</option>
                            </select>
                        </div>
                    </div>
                </template>
                <template #footer>
                    <jet-secondary-button class="ml-2" @click.native="submitCategoryModal = false">
                        انصراف
                    </jet-secondary-button>

                    <jet-button v-if="editCategoryModal" class="ml-2 bg-blue-600 hover:bg-blue-500"
                                @click.native="submitEditCategory"
                                :class="{ 'opacity-25': typeForm.processing }"
                                :disabled="typeForm.processing">
                        ویرایش
                    </jet-button>
                    <jet-button v-else class="ml-2 bg-blue-600 hover:bg-blue-500" @click.native="submitNewCategory"
                                :class="{ 'opacity-25': typeForm.processing }"
                                :disabled="typeForm.processing">
                        ارسال
                    </jet-button>
                </template>
            </jet-confirmation-modal>

        </template>
    </Dashboard>
</template>

<script>
import Dashboard from "@/Pages/Dashboard";
import JetButton from '@/Jetstream/Button';
import Pagination from "@/Pages/Dashboard/Components/Pagination";
import myMixin from "../../../myMixin";
import JetConfirmationModal from '@/Jetstream/ConfirmationModal';
import JetSecondaryButton from '@/Jetstream/SecondaryButton'
import JetInputError from '@/Jetstream/InputError';
import Button from "../../../Jetstream/Button";
import { Link } from '@inertiajs/inertia-vue3'
export default {
    name: "List",
    components: {Button, JetSecondaryButton,JetInputError,Dashboard, JetButton, Pagination,JetConfirmationModal,Link},
    mixins:[myMixin],
    props: {
        dataList: Object,
        paginatedLinks: Array,

    },
    data(){
        return{
            submitCategoryModal: false,
            editCategoryModal: false,
            editCategoryId: '',
            typeForm: this.$inertia.form({
                '_method': 'POST',
                title: '',
                status: 1,
                is_planed: null,
                exp_date_ads:'',
                amount:'',
                offer:'',
            }, {
                bag: 'typeForm',
                resetOnSuccess: true
            }),
        }
    },
    mounted() {
        console.log(this.dataList)
    },
    methods: {
        newCategory() {
            this.editCategoryModal = false;
            this.typeForm = this.$inertia.form({
                '_method': 'POST',
                title: '',
                status: 1,
                is_planed: '',
                exp_date_ads:'',
                amount:'',
                offer:'',
            }, {
                bag: 'typeForm',
                resetOnSuccess: true
            });
            this.submitCategoryModal = true;
        },
        editCategory(category) {
            this.typeForm = this.$inertia.form({
                '_method': 'PUT',
                title: category.title,
                status: category.status,
                is_planed: category.is_planed,
                exp_date_ads:category.exp_date_ads,
                amount:category.is_planed===1 ? category.amount : null,
                offer:category.is_planed===1 ? category.offer : 0,
            }, {
                bag: 'typeForm',
                resetOnSuccess: true
            });
            this.editCategoryId = category.id;
            this.submitCategoryModal = true;
            this.editCategoryModal = true;
        },
        submitNewCategory() {
            if (this.typeForm.is_planed!==1){
                this.typeForm.amount='';
                this.typeForm.offer='';
            }
            this.typeForm.post(route('dashboard.types.store'),{
                onSuccess:()=> this.submitCategoryModal = false
            })
        },
        submitEditCategory() {
            if (this.typeForm.is_planed!==1){
                this.typeForm.amount='';
                this.typeForm.offer='';
            }
            this.typeForm.put(route('dashboard.types.update', {id: this.editCategoryId}),{
                onSuccess: () => {
                    this.submitCategoryModal = false
                    this.editCategoryModal = false;
                }
            })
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
            this.$inertia.delete(route('dashboard.types.destroy',{id:id}), {
                onBefore: () => confirm('آیا از حذف این آیتم مطمئن هستید؟'),
            })
        }
    }
}
</script>

<style scoped>

</style>
