<template>
    <Dashboard>
        <template #breadcrumb> / لیست دسته بندی پرسش متدوال </template>
        <template #dashboardContent>
            <div class="flex flex-col">
                <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                            <jet-button
                                class="float-left"
                                @click.native="newItem">
                                ثبت دسته جدید جدید
                            </jet-button>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        عنوان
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
                                        <span @click="editModel(item) "
                                              class="text-indigo-600 hover:text-indigo-900 cursor-pointer">
                                            <svg class="inline" style="width:24px;height:24px" viewBox="0 0 24 24">
                                                <path fill="currentColor"
                                                      d="M23.5,17L18.5,22L15,18.5L16.5,17L18.5,19L22,15.5L23.5,17M12,9A3,3 0 0,1 15,12A3,3 0 0,1 12,15A3,3 0 0,1 9,12A3,3 0 0,1 12,9M12,17C12.5,17 12.97,16.93 13.42,16.79C13.15,17.5 13,18.22 13,19V19.45L12,19.5C7,19.5 2.73,16.39 1,12C2.73,7.61 7,4.5 12,4.5C17,4.5 21.27,7.61 23,12C22.75,12.64 22.44,13.26 22.08,13.85C21.18,13.31 20.12,13 19,13C18.22,13 17.5,13.15 16.79,13.42C16.93,12.97 17,12.5 17,12A5,5 0 0,0 12,7A5,5 0 0,0 7,12A5,5 0 0,0 12,17Z"/>
                                            </svg>
                                        </span>
                                        <Link method="DELETE"
                                              href="#"
                                              v-on:click="deleteUser(item.id)"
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
            <jet-confirmation-modal :show="dataModal" @close="dataModal = false" >
                <template #title>
                    ثبت/ویرایش آیتم
                </template>
                <template #content>
                    <div class="mt-2">
                        <div class="bg-green-100 text-green-700 shadow-md rounded-md p-2">
                            <span> در این قسمت می توانید دسته های مربوط به انواع پرسش های متدوال را ثبت کنید. </span>
                        </div>
                        <div class="my-2 text-right">
                            <input type="text"
                                   v-model="faqCategoryForm.title"
                                   placeholder="عنوان دسته"
                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                            <jet-input-error v-if="$page.props.errorBags.faqCategoryForm" :message="$page.props.errorBags.faqCategoryForm['title']"
                                             class="mt-2"/>
                        </div>
                    </div>
                </template>
                <template #footer >
                    <jet-secondary-button class="ml-2" @click.native="dataModal = false">
                        انصراف
                    </jet-secondary-button>
                    <jet-button v-if="faqCategoryForm.id" class="ml-2 bg-blue-600 hover:bg-blue-500"
                                @click.native="submitEditData"
                                :class="{ 'opacity-25': faqCategoryForm.processing }"
                                :disabled="faqCategoryForm.processing">
                        ویرایش
                    </jet-button>
                    <jet-button v-if="!faqCategoryForm.id" class="ml-2 bg-blue-600 hover:bg-blue-500" @click.native="submitNewData"
                                :class="{ 'opacity-25': faqCategoryForm.processing }"
                                :disabled="faqCategoryForm.processing">
                        ثبت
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
import DialogModal from "../../../Jetstream/DialogModal";
import myMixin from "@/myMixin";
import { Link } from '@inertiajs/inertia-vue3'
import JetConfirmationModal from '@/Jetstream/ConfirmationModal';
import JetInputError from '@/Jetstream/InputError';
import JetSecondaryButton from '@/Jetstream/SecondaryButton'
export default {
    name: "Items",
    components: {DialogModal, Dashboard, JetButton, Pagination,Link,JetConfirmationModal,JetInputError,JetSecondaryButton},
    mixins:[myMixin],
    props: {
        dataList: Object,
        paginatedLinks: Array,
    },
    data(){
        return{
            dataModal:false,
            faqCategoryForm: this.$inertia.form({
                '_method': 'PUT',
                title:'',
                id:null,
            }, {
                bag: 'faqCategoryForm',
                resetOnSuccess: true
            }),
        }
    },
    methods: {
        editModel(item){
            this.faqCategoryForm.id=item.id
            this.faqCategoryForm.title=item.title
            this.dataModal=true
        },
        deleteUser(id) {
            this.$inertia.delete(route('dashboard.faq.category.destroy',{id:id}), {
                onBefore: () => confirm('آیا از حذف این آیتم مطمئن هستید؟'),
            })
        },
        newItem() {
            this.faqCategoryForm = this.$inertia.form({
                '_method': 'POST',
                title:'',
            }, {
                bag: 'faqCategoryForm',
                resetOnSuccess: true
            }),
                this.dataModal = true;
        },
        submitNewData() {
            this.faqCategoryForm.post(route('dashboard.faq.category.store'),{
                onSuccess: ()=>  this.dataModal = false
            })
        },
        submitEditData(){
            this.faqCategoryForm.put(route('dashboard.faq.category.update',{id:this.faqCategoryForm.id}),{
                onSuccess: ()=>  this.dataModal = false
            })
        },
    }
}
</script>

<style scoped>

</style>
