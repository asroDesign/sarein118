<template>
    <Dashboard>
        <template #breadcrumb> / لیست دسته بندی ها</template>
        <template #dashboardContent>
            <div class="flex flex-col">
                <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                            <jet-button class="m-5 sm:float-left">
                                <jet-button  @click.native="newCategory">
                                    ثبت دسته بندی جدید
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
                                       تصویر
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
                                        <img style="width: 100px" :src="item.image">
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
                                        <button method="DELETE"
                                                     href="#"
                                                     v-on:click="deleteRow(item.id)"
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
                    {{editCategoryModal ? 'ویرایش اطلاعات دسته بندی' : 'ثبت دسته بندی جدید'}}
                </template>
                <template #content>
                    <div class="mt-2 grid md:grid-cols-6 gap-6 ">
                        <div class="my-2 col-3 sm:col-span-3">
                            <input type="text"
                                   v-model="categoryForm.title"
                                   placeholder="نام دسته بندی"
                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                            <jet-input-error v-if="$page.props.errorBags.categoryForm"
                                             :message="$page.props.errorBags.categoryForm['title']" class="mt-2"/>
                        </div>
                        <div class="my-2 col-3 sm:col-span-3">
                            <input type="text"
                                   v-model="categoryForm.ename"
                                   placeholder="نام انگلیسی دسته بندی"
                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                            <jet-input-error v-if="$page.props.errorBags.categoryForm"
                                             :message="$page.props.errorBags.categoryForm['ename']" class="mt-2"/>
                        </div>
                        <div class="my-2 col-6 sm:col-span-6">
                            <label for="description" class="block text-sm font-medium text-gray-700">
                                توضیحات :
                            </label>
                            <textarea v-model="categoryForm.body" id="description"
                                      class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                            ></textarea>
                            <jet-input-error v-if="$page.props.errorBags.categoryForm"
                                             :message="$page.props.errorBags.categoryForm['body']" class="mt-2"/>
                        </div>

                        <div v-if="editCategoryModal" class="m-3 col-3 sm:col-span-3">
                            <label>وضعیت:</label>
                            <select v-model="categoryForm.status"
                                    class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="null">انتخاب وضعیت دسته بندی</option>
                                <option value="1">فعال</option>
                                <option value="0">غیرفعال</option>
                                <option value="2">معلق</option>
                            </select>
                        </div>

                        <div class="sm:col-span-3 col-3">
                            <div
                                class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                <div class="space-y-1 text-center">
                                    <svg v-if="imageFiles.imageFilePreview===''"
                                         class="mx-auto h-12 w-12 text-gray-400"
                                         stroke="currentColor"
                                         fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                        <path
                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                            stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"/>
                                    </svg>
                                    <img v-else :src="imageFiles.imageFilePreview">
                                    <div class="flex text-sm text-gray-600">
                                        <label for="pic"
                                               class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                            <span>انتخاب فایل</span>
                                            <input id="pic"
                                                   name="pic"
                                                   type="file"
                                                   @change="onImageFile1Change"
                                                   class="sr-only">
                                        </label>
                                    </div>
                                    <p class="text-xs text-gray-500">
                                        تصویر
                                    </p>
                                    <jet-input-error v-if="$page.props.errorBags.shopForm" :message="$page.props.errorBags.shopForm['pic']"
                                                     class="mt-2"/>
                                    <jet-input-error
                                        :message="fileUploadErrors.image"
                                        class="mt-2"/>
                                </div>
                            </div>
                        </div>

                    </div>
                </template>
                <template #footer>
                    <jet-secondary-button class="ml-2" @click.native="submitCategoryModal = false">
                        انصراف
                    </jet-secondary-button>

                    <jet-button v-if="editCategoryModal" class="ml-2 bg-blue-600 hover:bg-blue-500"
                                @click.native="submitEditCategory"
                                :class="{ 'opacity-25': categoryForm.processing }"
                                :disabled="categoryForm.processing">
                        ویرایش
                    </jet-button>
                    <jet-button v-else class="ml-2 bg-blue-600 hover:bg-blue-500" @click.native="submitNewCategory"
                                :class="{ 'opacity-25': categoryForm.processing }"
                                :disabled="categoryForm.processing">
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

export default {
    name: "List",
    components: {Button, JetSecondaryButton,JetInputError,Dashboard, JetButton, Pagination,JetConfirmationModal},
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
            imageFiles: {
                imageFilePreview: '',
            },
            fileUploadErrors: {
                image: '',
            },
            categoryForm: this.$inertia.form({
                '_method': 'POST',
                name: '',
                status: 1,
                image: '',
            }, {
                bag: 'categoryForm',
                resetOnSuccess: true
            }),
        }
    },
    mounted() {
        console.log(this.dataList)
    },
    methods: {
        onImageFile1Change(e) {
            const file = e.target.files[0];
            if (file.size > (this.$page.props.configs.maximumUploadSize * 1024)) {
                this.fileUploadErrors.image = 'فایل انتخاب شده نباید بیشتر از '
                    + this.$page.props.configs.maximumUploadSize
                    + 'کیلوبایت باشد.';
                return;
            }
            this.fileUploadErrors.image = '';
            this.categoryForm.pic = e.target.files[0];
            this.imageFiles.imageFilePreview = URL.createObjectURL(file);
        },
        newCategory() {
            this.editCategoryModal = false;
            this.categoryForm = this.$inertia.form({
                '_method': 'POST',
                title: '',
                ename:'',
                body:'',
                pic: '',
            }, {
                bag: 'categoryForm',
                resetOnSuccess: true
            });
            this.submitCategoryModal = true;
        },
        editCategory(category) {
            this.imageFiles.imageFilePreview=category.image
            this.categoryForm = this.$inertia.form({
                '_method': 'PUT',
                title: category.title,
                ename: category.ename,
                body: category.body,
                pic: null,
                status:1,
            }, {
                bag: 'categoryForm',
                resetOnSuccess: true
            });
            this.editCategoryId = category.id;
            this.submitCategoryModal = true;
            this.editCategoryModal = true;
        },
        submitNewCategory() {
            this.categoryForm.post(route('dashboard.categories.store'),{
                onSuccess:()=> this.submitCategoryModal = false
            })
        },
        submitEditCategory() {
            this.categoryForm.post(route('dashboard.categories.update', {id: this.editCategoryId}),{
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
            this.$inertia.delete(route('dashboard.categories.destroy',{id:id}), {
                onBefore: () => confirm('آیا از حذف این دسته بندی مطمئن هستید؟'),
            })
        }
    }
}
</script>

<style scoped>

</style>
