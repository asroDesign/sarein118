<template>
    <Dashboard>
        <template #breadcrumb>
            <Link :href="route('dashboard.blogs.category.list')"> / لیست دسته بندی ها</Link>
            <span v-if="getParam('trashed')"> / سطل زباله</span>
        </template>
        <template #dashboardContent>
            <div class="flex flex-col">
                <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                            <jet-button
                                class="float-left"
                                @click.native="newItem">
                                ثبت دسته جدید
                            </jet-button>
                            <jet-button
                                class="float-left mx-2 bg-red-600">
                                <Link
                                    class="float-left"
                                    :href="route('dashboard.blogs.category.list',{trashed:true})">
                                    سطل زباله
                                </Link>
                            </jet-button>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        تصویر
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        عنوان
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        نام انگلیسی
                                    </th>
                                    <th scope="col" class="px-6 py-3 bg-gray-50">عملیات</th>
                                </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="item in dataList.data" :key="item.id">
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900">
                                            <img :src="item.image" class="w-18 h-18">
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900">
                                            {{item.title}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900">
                                            {{item.e_name}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <span v-if="!getParam('trashed')" @click="editModel(item) "
                                              class="text-indigo-600 hover:text-indigo-900 cursor-pointer">
                                            <svg class="inline" style="width:24px;height:24px" viewBox="0 0 24 24">
                                                <path fill="currentColor"
                                                      d="M23.5,17L18.5,22L15,18.5L16.5,17L18.5,19L22,15.5L23.5,17M12,9A3,3 0 0,1 15,12A3,3 0 0,1 12,15A3,3 0 0,1 9,12A3,3 0 0,1 12,9M12,17C12.5,17 12.97,16.93 13.42,16.79C13.15,17.5 13,18.22 13,19V19.45L12,19.5C7,19.5 2.73,16.39 1,12C2.73,7.61 7,4.5 12,4.5C17,4.5 21.27,7.61 23,12C22.75,12.64 22.44,13.26 22.08,13.85C21.18,13.31 20.12,13 19,13C18.22,13 17.5,13.15 16.79,13.42C16.93,12.97 17,12.5 17,12A5,5 0 0,0 12,7A5,5 0 0,0 7,12A5,5 0 0,0 12,17Z"/>
                                            </svg>
                                        </span>
                                        <span v-if="getParam('trashed')" @click="restoreItem(item.id) "
                                              class="text-indigo-600 hover:text-indigo-900 cursor-pointer">
                                            <i class="material-icons inline">restore_from_trash</i>
                                        </span>
                                        <button type="button"
                                              v-on:click="deleteUser(item.id)"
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
                    ثبت/ویرایش دسته بندی
                </template>
                <template #content>
                    <div class="mt-2">
                        <div class="bg-green-100 text-green-700 shadow-md rounded-md p-2">
                            <span> در نظر داشته باشید نام انگلیسی باید بصورت یونیک باشد.</span>
                        </div>
                        <div class="grid-cols-6 sm:grid-cols-6 grid gap-6 col-span-6">
                            <div class="my-2 text-right sm:col-span-3">
                                <input type="text"
                                       v-model="categoryForm.title"
                                       placeholder="عنوان فارسی "
                                       class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                <jet-input-error v-if="$page.props.errorBags.categoryForm" :message="$page.props.errorBags.categoryForm['title']"
                                                 class="mt-2"/>
                                <jet-input-error v-if="$page.props.errorBags.categoryModelForm" :message="$page.props.errorBags.categoryModelForm['title']"
                                                 class="mt-2"/>
                            </div>
                            <div class="my-2 text-right sm:col-span-3">
                                <input type="text"
                                       v-model="categoryForm.e_name"
                                       placeholder="عنوان انگلیسی"
                                       class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                <jet-input-error v-if="$page.props.errorBags.categoryForm" :message="$page.props.errorBags.categoryForm['e_name']"
                                                 class="mt-2"/>
                            </div>
                            <div class="mt-2 col-span-6 md:col-span-3 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                <div class="space-y-1 text-center">
                                    <svg v-if="imageFiles.FilePreview===''"
                                         class="mx-auto h-12 w-12 text-gray-400"
                                         stroke="currentColor"
                                         fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                        <path
                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                            stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"/>
                                    </svg>
                                    <img class="w-32 h-32" v-else :src="imageFiles.FilePreview">
                                    <div class="flex text-sm text-gray-600">
                                        <label for="asasname_file"
                                               class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                            <span>انتخاب فایل</span>
                                            <input id="asasname_file"
                                                   name="asasname_file"
                                                   type="file"
                                                   @change="onFileChange"
                                                   class="sr-only">
                                        </label>
                                    </div>
                                    <p class="text-xs text-gray-500">
                                        تصویر دسته بندی
                                    </p>
                                    <jet-input-error v-if="$page.props.errorBags.categoryForm"
                                                     :message="$page.props.errorBags.categoryForm['pic']"
                                                     class="mt-2"/>
                                    <jet-input-error
                                        :message="fileUploadErrors.file"
                                        class="mt-2"/>
                                </div>
                            </div>
                        </div>
                        </div>
                </template>
                <template #footer >
                    <jet-secondary-button class="ml-2" @click.native="dataModal = false">
                        انصراف
                    </jet-secondary-button>
                    <jet-button v-if="categoryForm.id" class="ml-2 bg-blue-600 hover:bg-blue-500"
                                @click.native="submitEditData"
                                :class="{ 'opacity-25': categoryForm.processing }"
                                :disabled="categoryForm.processing">
                        ویرایش
                    </jet-button>
                    <jet-button v-if="!categoryForm.id" class="ml-2 bg-blue-600 hover:bg-blue-500" @click.native="submitNewData"
                                :class="{ 'opacity-25': categoryForm.processing }"
                                :disabled="categoryForm.processing">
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
import { Link } from '@inertiajs/inertia-vue3'
import JetConfirmationModal from '@/Jetstream/ConfirmationModal';
import JetInputError from '@/Jetstream/InputError';
import JetSecondaryButton from '@/Jetstream/SecondaryButton'
import myMixin from "../../../myMixin";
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
            categoryForm: this.$inertia.form({
                '_method': 'PUT',
                title:'',
                id:null,
                pic:'',
                e_name:'',
            }, {
                bag: 'categoryForm',
                resetOnSuccess: true
            }),
            imageFiles: {
                FilePreview: '',
            },
            fileUploadErrors: {
                file: '',
            },
        }
    },
    methods: {
        onFileChange(e) {
            const file = e.target.files[0];
            if (file.size > (this.$page.props.configs.maximumUploadSize * 1024)) {
                this.fileUploadErrors.file = 'فایل انتخاب شده نباید بیشتر از '
                    + this.$page.props.configs.maximumUploadSize
                    + 'کیلوبایت باشد.';
                return;
            }
            this.fileUploadErrors.file = '';
            this.categoryForm.pic = e.target.files[0];
            this.imageFiles.FilePreview = URL.createObjectURL(file);
        },
        editModel(item){
            this.categoryForm.id=item.id
            this.categoryForm.title=item.title
            this.categoryForm.e_name=item.e_name
            this.imageFiles.FilePreview=item.image
            this.dataModal=true
        },
        deleteUser(id) {
            this.$inertia.delete(route('dashboard.blogs.category.destroy',{id:id}), {
                onBefore: () => confirm('آیا از حذف این آیتم مطمئن هستید؟'),
            })
        },
        newItem() {
            this.categoryForm = this.$inertia.form({
                '_method': 'POST',
                title:'',
                pic:'',
                e_name:'',
            }, {
                bag: 'categoryForm',
                resetOnSuccess: true
            }),
                this.dataModal = true;
        },
        submitNewData() {
            this.categoryForm.post(route('dashboard.blogs.category.store'),{
                onSuccess: ()=>  this.dataModal = false
            })
        },
        submitEditData(){
            this.categoryForm.transform(data => ({...data, _method: 'PUT'})).post(route('dashboard.blogs.category.update',{id:this.categoryForm.id}),{
                onSuccess: ()=>  this.dataModal = false
            })
        },
        restoreItem(id){
            this.$inertia.post(route('dashboard.blogs.category.restore'),{id:id}, {
                onBefore: () => confirm('آیا از بازیابی این آیتم مطمئن هستید؟'),
            })
        },
    }
}
</script>

<style scoped>

</style>
