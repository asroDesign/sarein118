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
                                            <svg class="p-icon"><use href="/estate/solar.svg#i-edit"/></svg>
                                        </span>
                                        <span v-if="getParam('trashed')" @click="restoreItem(item.id) "
                                              class="text-indigo-600 hover:text-indigo-900 cursor-pointer">
                                            <i class="inline-flex inline"><svg class="p-icon"><use href="/estate/solar.svg#i-restore"/></svg></i>
                                        </span>
                                        <button type="button"
                                              v-on:click="deleteUser(item.id)"
                                              class="text-red-600 hover:text-red-900">
                                            <svg class="p-icon"><use href="/estate/solar.svg#i-delete"/></svg>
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
                                    <svg v-if="imageFiles.FilePreview===''" class="mx-auto h-12 w-12 text-gray-400"><use href="/estate/solar.svg#i-image"/></svg>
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
