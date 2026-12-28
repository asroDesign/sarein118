<template>
    <Dashboard>
        <template #breadcrumb>
            <Link :href="route('dashboard.sms.list')"> / لیست پیام های ارسالی</Link>
            / لیست مخاطبین
        </template>
        <template #dashboardContent>
            <div class="flex flex-col">
                <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                            <div class="flex flex-wrap">
                                <input type="text"
                                       v-model="string"
                                       placeholder="جستجو در نام گروه..."
                                       class="shadow-sm mx-1 focus:ring-indigo-500 focus:border-indigo-500 mt-1 sm:w-1/3 block sm:text-sm border-gray-300 rounded-md border">
                                <JetButton @click="search">جستجو</JetButton>
                            </div>
                            <jet-button @click.native="newData"
                                        class="sm:float-left">
                                ثبت گروه مخاطبین جدید
                            </jet-button>
                            <MessageSend :contact_id="contact_select" />
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        نام گروه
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
                                            <span>{{item.title}}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <div class="text-sm text-gray-900 rounded-lg p-1">
                                            {{new Date(item.updated_at).toLocaleDateString('fa-ir')}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900 flex inline-block justify-center">
                                        <button class="text-indigo-600 hover:text-indigo-900"
                                                v-on:click="editData(item)">
                                            <svg style="display:inline;width:24px;height:24px" viewBox="0 0 24 24">
                                                <path fill="currentColor"
                                                      d="M23.5,17L18.5,22L15,18.5L16.5,17L18.5,19L22,15.5L23.5,17M12,9A3,3 0 0,1 15,12A3,3 0 0,1 12,15A3,3 0 0,1 9,12A3,3 0 0,1 12,9M12,17C12.5,17 12.97,16.93 13.42,16.79C13.15,17.5 13,18.22 13,19V19.45L12,19.5C7,19.5 2.73,16.39 1,12C2.73,7.61 7,4.5 12,4.5C17,4.5 21.27,7.61 23,12C22.75,12.64 22.44,13.26 22.08,13.85C21.18,13.31 20.12,13 19,13C18.22,13 17.5,13.15 16.79,13.42C16.93,12.97 17,12.5 17,12A5,5 0 0,0 12,7A5,5 0 0,0 7,12A5,5 0 0,0 12,17Z"/>
                                            </svg>
                                        </button>
                                        <Tooltip tooltip-text="ارسال پیام برای این گروه">
                                            <span @click="contact_select=item.id"
                                                  class="material-icons text-green-500 cursor-pointer">send</span>
                                        </Tooltip>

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
            <jet-confirmation-modal :show="dataModal" @close="dataModal = false">
                <template #title>
                    {{editDataModal ? 'ویرایش اطلاعات گروه' : 'ثبت گروه جدید'}}
                </template>
                <template #content>
                    <div class="mt-2 grid md:grid-cols-6 gap-6 text-right">
                        <div class="my-2 col-span-6 sm:col-span-6">
                            <label>نام گروه:</label>
                            <input type="text"
                                   v-model="dataForm.title"
                                   placeholder="نام گروه"
                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                            <jet-input-error v-if="$page.props.errorBags.dataForm"
                                             :message="$page.props.errorBags.dataForm['title']" class="mt-2"/>
                        </div>
                       <div v-for="i in row" class="col-span-6 grid grid-cols-6 gap-6 p-3 bg-green-50">
                           <div class="my-2 col-span-3 sm:col-span-3">
                               <label>نام مخاطب</label>
                               <input type="text"
                                      v-model="dataForm.peoples[i-1].name"
                                      placeholder="نام و نام خانوادگی"
                                      class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                           </div>
                           <div class="my-2 col-span-3 sm:col-span-3">
                               <label>شماره موبایل مخاطب</label>
                               <input type="text"
                                      v-model="dataForm.peoples[i-1].mobile"
                                      placeholder="شماره موبایل"
                                      class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                           </div>
                       </div>
                        <div>
                            <span @click="add_row" class="material-icons text-indigo-600 cursor-pointer">add_circle</span>
                        </div>
                    </div>
                </template>
                <template #footer>
                    <jet-secondary-button class="ml-2" @click.native="dataModal = false">
                        انصراف
                    </jet-secondary-button>

                    <jet-button v-if="editDataModal" class="ml-2 bg-blue-600 hover:bg-blue-500"
                                @click.native="submitEditData"
                                :class="{ 'opacity-25': dataForm.processing }"
                                :disabled="dataForm.processing">
                        ویرایش
                    </jet-button>
                    <jet-button v-else class="ml-2 bg-blue-600 hover:bg-blue-500" @click.native="submitNewData"
                                :class="{ 'opacity-25': dataForm.processing }"
                                :disabled="dataForm.processing">
                        ارسال
                    </jet-button>
                </template>
            </jet-confirmation-modal>

        </template>
    </Dashboard>
</template>

<script>
import {Link} from '@inertiajs/inertia-vue3'
import myMixin from "../../../myMixin";
import Dashboard from "@/Pages/Dashboard";
import JetButton from '@/Jetstream/Button';
import Pagination from "@/Pages/Dashboard/Components/Pagination";
import JetConfirmationModal from '@/Jetstream/ConfirmationModal';
import JetSecondaryButton from '@/Jetstream/SecondaryButton'
import JetInputError from '@/Jetstream/InputError';
import MessageSend from "../Components/MessageSend";
import Tooltip from "../Components/Tooltip";
export default {
    props:{
        paginatedLinks:Array,
        dataList:Array,
    },
    name: "Index",
    components: {
        Tooltip,
        MessageSend, Dashboard,Link,JetButton,Pagination,JetConfirmationModal,JetSecondaryButton,JetInputError},
    mixins:[myMixin],
    data(){
        return{
            row:1,
            editDataModal:false,
            dataModal:false,
            contact_select:null,
            string:this.getParam('string'),
            dataForm : this.$inertia.form({
                '_method': 'POST',
                title: '',
                peoples:new Array({
                    mobile:'',
                    name:''
                },),
            }, {
                bag: 'contactsForm',
                resetOnSuccess: true
            })
        }
    },
    methods:{
        search(){
            this.$inertia.get(route('dashboard.sms.contacts.list',{string:this.string}))
        },
        deleteRow(id) {
            this.$inertia.delete(route('dashboard.sms.contacts.destroy',{id:id}), {
                onBefore: () => confirm('آیا از حذف این گروه مطمئن هستید؟'),
            })
        },
        add_row(){
          this.row=this.row+1
          this.dataForm.peoples.push({mobile:'',
              name:''})
        },
        newData() {
            this.editDataModal = false;
            this.dataForm = this.$inertia.form({
                '_method': 'POST',
                title: '',
                peoples:new Array({
                    mobile:'',
                    name:''
                },),
            }, {
                bag: 'contactsForm',
                resetOnSuccess: true
            })
            this.dataModal = true;
        },
        editData(data) {
            this.row=data.peoples.length
            this.dataForm = this.$inertia.form({
                '_method': 'PUT',
                title: data.title,
                peoples:data.peoples,
                id:data.id
            }, {
                bag: 'contactsForm',
                resetOnSuccess: true
            });
            this.dataModal = true;
            this.editDataModal = true;
        },
        submitNewData() {
            this.dataForm.post(route('dashboard.sms.contacts.store'),{
                onSuccess:()=> this.dataModal = false
            })
        },
        submitEditData() {
            this.dataForm.post(route('dashboard.sms.contacts.update', {id: this.dataForm.id}),{
                onSuccess: () => {
                    this.dataModal = false
                    this.editDataModal = false;
                }
            })
        },
    }
}
</script>

<style scoped>

</style>
