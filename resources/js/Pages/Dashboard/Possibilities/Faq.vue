<template>
    <Dashboard>
        <template #breadcrumb> / لیست پرسش های متداول</template>
        <template #dashboardContent>
            <div class="flex flex-col">
                <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                            <jet-button
                                class="float-left"
                                @click.native="newItem">
                                ثبت پرسش جدید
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
                                        دسته بندی
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        محل نمایش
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
                                        <div class="text-sm text-gray-900">
                                            {{item.category.title}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900">
                                            {{locations.find(i=>i.id===item.location).title}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                                :class="statusColors(item.status)">
                                            {{getStatus(item.status)}}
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
                        <div class="my-2 text-right">
                            <input type="text"
                                   v-model="faqForm.title"
                                   placeholder="سوال"
                                   class="shadow-sm focus:ring-indigo-500 my-3 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                            <jet-input-error v-if="$page.props.errorBags.faqForm" :message="$page.props.errorBags.faqForm['title']"
                                             class="mt-2"/>
                            <editor
                                v-model="faqForm.body"
                                api-key="m5utifnd9fxv2fbudmms35uprsgfxktyxiyyo99qwcyehl21"
                                :init="{height: 300,menubar: false,plugins: [
                                                'advlist autolink lists link image charmap print preview anchor',
                                                'searchreplace visualblocks code fullscreen',
                                                'insertdatetime media table paste code help wordcount'
                                                 ],
                                                 toolbar:'undo redo | rtl | formatselect | bold italic backcolor | \alignleft aligncenter alignright alignjustify | \b' +
                                                  'ullist numlist outdent indent | removeformat | help | link | list | liststyle |tab|table|div|colorbutton|emoticons| insertdatetime |textpattern |importcss'}"
                            />
                            <jet-input-error v-if="$page.props.errorBags.faqForm" :message="$page.props.errorBags.faqForm['body']"
                                             class="mt-2"/>
                            <div class="flex justify-around">
                                <div class="m-3 w-1/3 mx-auto text-center">
                                    <label>دسته بندی:</label>
                                    <select v-model="faqForm.faq_category_id"
                                            class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="null">انتخاب دسته بندی</option>
                                        <option v-for="(item,key) in categories" :value="item.id" :key="key">{{item.title}}</option>
                                    </select>
                                    <jet-input-error v-if="$page.props.errorBags.faqForm" :message="$page.props.errorBags.faqForm['faq_category_id']"
                                                     class="mt-2"/>
                                </div>
                                <div class="m-3 w-1/3 mx-auto text-center">
                                    <label>محل قرارگیری سوال:</label>
                                    <select v-model="faqForm.location"
                                            class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="null">انتخاب محل قرارگیری</option>
                                        <option v-for="(item,key) in locations" :value="item.id" :key="key">{{item.title}}</option>
                                    </select>
                                    <jet-input-error v-if="$page.props.errorBags.faqForm" :message="$page.props.errorBags.faqForm['location']"
                                                     class="mt-2"/>
                                </div>
                                <div class="m-3 w-1/3 mx-auto text-center">
                                    <label>وضعیت:</label>
                                    <select v-model="faqForm.status"
                                            class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="null">انتخاب وضعیت</option>
                                        <option v-for="(item,key) in [{id:1,title:'فعال'},{id:0,title:'غیرفعال'}]" :value="item.id" :key="key">{{item.title}}</option>
                                    </select>
                                    <jet-input-error v-if="$page.props.errorBags.faqForm" :message="$page.props.errorBags.faqForm['status']"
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
                    <jet-button v-if="faqForm.id" class="ml-2 bg-blue-600 hover:bg-blue-500"
                                @click.native="submitEditData"
                                :class="{ 'opacity-25': faqForm.processing }"
                                :disabled="faqForm.processing">
                        ویرایش
                    </jet-button>
                    <jet-button v-if="!faqForm.id" class="ml-2 bg-blue-600 hover:bg-blue-500" @click.native="submitNewData"
                                :class="{ 'opacity-25': faqForm.processing }"
                                :disabled="faqForm.processing">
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
import Editor from '@tinymce/tinymce-vue'
export default {
    name: "Items",
    components: {DialogModal, Dashboard, JetButton, Pagination,Link,JetConfirmationModal,JetInputError,
        JetSecondaryButton,'editor': Editor},
    mixins:[myMixin],
    props: {
        dataList: Object,
        paginatedLinks: Array,
        categories:Array
    },
    data(){
        return{
            locations:[
                {id:'main',title:'صفحه اصلی'},
                {id:'search_parameter',title:'جستجوی آگهی'},
                {id:'help',title:'راهنمایی داخل پنل کاربران'},
            ],
            dataModal:false,
            faqForm: this.$inertia.form({
                '_method': 'PUT',
                title:'',
                body:'',
                faq_category_id:null,
                location:null,
                status: null,
                id:null,
            }, {
                bag: 'faqForm',
                resetOnSuccess: true
            }),
        }
    },
    methods: {
        editModel(item){
            this.faqForm.id=item.id
            this.faqForm.title=item.title
            this.faqForm.body=item.body
            this.faqForm.location=item.location
            this.faqForm.status=item.status
            this.faqForm.faq_category_id=item.faq_category_id
            this.dataModal=true
        },
        deleteUser(id) {
            this.$inertia.delete(route('dashboard.faq.question.destroy',{id:id}), {
                onBefore: () => confirm('آیا از حذف این آیتم مطمئن هستید؟'),
            })
        },
        newItem() {
            this.faqForm = this.$inertia.form({
                '_method': 'POST',
                title:'',
                body:'',
                faq_category_id:null,
                location:null,
                status: null,
            }, {
                bag: 'faqForm',
                resetOnSuccess: true
            }),
                this.dataModal = true;
        },
        submitNewData() {
            this.faqForm.post(route('dashboard.faq.question.store'),{
                onSuccess: ()=>  this.dataModal = false
            })
        },
        submitEditData(){
            this.faqForm.put(route('dashboard.faq.question.update',{id:this.faqForm.id}),{
                onSuccess: ()=>  this.dataModal = false
            })
        },
    }
}
</script>

<style scoped>

</style>
