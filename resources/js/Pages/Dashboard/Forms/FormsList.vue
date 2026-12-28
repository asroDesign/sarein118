<template>
    <Dashboard>
        <template #breadcrumb> / لیست پارامترهای فرم</template>
        <template #dashboardContent>
            <div class="flex flex-col">
                <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                            <div class="grid md:grid-cols-4 gap-3">
                                <div class="col-1 sm:col-span-4">
                                    <jet-button
                                        class="float-left"
                                        @click.native="newOption">
                                        ثبت پارامتر جدید
                                    </jet-button>
                                </div>
                            </div>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        نام پارامتر
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        نوع پارامتر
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
                                            {{item.name}}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                        {{item.typeText}}
                                    </td>

                                    <td class="px-6 py-4 text-center text-gray-900">
                                        <span
                                            :class="statusColors(item.status)"
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                                          {{getStatus(item.status)}}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-900">
                                         <span @click="categoryOptionForm.form_option_id=item.id, getCategoryOptionData() , submitCategoryOptionModal=true "
                                               class="text-indigo-600 hover:text-indigo-900 material-icons cursor-pointer">
                                            <i>line_style</i>
                                        </span>
                                        <span @click="editOption(item)"
                                                     class="text-indigo-600 hover:text-indigo-900 cursor-pointer">
                                            <svg class="inline" style="width:24px;height:24px" viewBox="0 0 24 24">
                                                <path fill="currentColor"
                                                      d="M23.5,17L18.5,22L15,18.5L16.5,17L18.5,19L22,15.5L23.5,17M12,9A3,3 0 0,1 15,12A3,3 0 0,1 12,15A3,3 0 0,1 9,12A3,3 0 0,1 12,9M12,17C12.5,17 12.97,16.93 13.42,16.79C13.15,17.5 13,18.22 13,19V19.45L12,19.5C7,19.5 2.73,16.39 1,12C2.73,7.61 7,4.5 12,4.5C17,4.5 21.27,7.61 23,12C22.75,12.64 22.44,13.26 22.08,13.85C21.18,13.31 20.12,13 19,13C18.22,13 17.5,13.15 16.79,13.42C16.93,12.97 17,12.5 17,12A5,5 0 0,0 12,7A5,5 0 0,0 7,12A5,5 0 0,0 12,17Z"/>
                                            </svg>
                                        </span>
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
            <jet-confirmation-modal :show="submitOptionModal" @close="submitOptionModal = false">
                <template #title>
                    ثبت پارامتر برا فرم
                </template>
                <template #content>
                    <div class="mt-2">
                        <div class="bg-green-100 text-green-900 shadow-md rounded-md p-2 text-right">
                            <span>هر پارامتر دارای یک فیلد مشخصی از فرم است مانند دریافت اطلاعات نوع مسکن که ممکن است بخواهید بصورت منوی آبشاری باشد، پس نوع پارامتر را منوی ابشاری انتخاب میکنیم و هر آپشن آن را بصورت فیلد بهش اشافه میکنیم</span>
                        </div>
                        <div class="my-2 text-right">
                            <input type="text"
                                   v-model="optionForm.name"
                                   placeholder="عنوان پارامتر"
                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                            <jet-input-error v-if="$page.props.errorBags.optionForm" :message="$page.props.errorBags.optionForm['name']"
                                             class="mt-2"/>
                            <input type="text"
                                   v-model="optionForm.key"
                                   placeholder="کلید پارامتر"
                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                            <jet-input-error v-if="$page.props.errorBags.optionForm" :message="$page.props.errorBags.optionForm['key']"
                                             class="mt-2"/>
                            <span class="text-yellow-800 text-sm">هر پارامتر دارای کلید اختصاصی است که هم معنی عنوان پارامتر است و نباید بصورت تکراری وارد شود</span>

                           <div class="m-3">
                               <label>نوع پارامتر:</label>
                               <select v-model="optionForm.type"
                                       class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                   <option value="null">انتخاب نوع پارامتر</option>
                                   <option v-for="(item,key) in type" :value="key" :key="key">{{item}}</option>
                               </select>
                           </div>
                            <div class="m-2" v-if="!optionForm.valueDecode && (optionForm.type==='select' || optionForm.type==='checkbox' || optionForm.type==='radio')">
                                <label>مقادیر پارامتر ها</label>
                                <span type="button" @click="row=row+1" class="bg-indigo-300 text-white m-2 p-1 px-2 rounded-md shadow-md cursor-pointer">افزودن سطر</span>
                              <div  v-for="i in row" class="flex">
                                  <input type="text"
                                         v-model="optionForm.value[i-1]"
                                         :placeholder="`مقدار پارامتر${i}`"
                                         class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                  <span v-if="row>=2" class="material-icons self-center px-2 text-red-300" @click="deleteValueRow(i-1) , row=row-1"><i>remove_circle_outline</i></span>
                              </div>
                            </div>
                            <div v-else-if="optionForm.valueDecode">
                                <label>مقادیر پارامتر:</label>
                                <span v-for="value in optionForm.valueDecode" class="bg-gray-100 text-gray-900 px-2 p-1 mx-3 rounded-md">{{ value }}</span>
                            </div>
                        </div>
                    </div>
                </template>
                <template #footer >
                    <jet-secondary-button class="ml-2" @click.native="submitOptionModal = false">
                        انصراف
                    </jet-secondary-button>

                    <jet-button v-if="editModel" class="ml-2 bg-blue-600 hover:bg-blue-500"
                                @click.native="submitNewOption"
                                :class="{ 'opacity-25': optionForm.processing }"
                                :disabled="optionForm.processing">
                        ویرایش
                    </jet-button>
                    <jet-button v-if="!editModel" class="ml-2 bg-blue-600 hover:bg-blue-500" @click.native="submitNewOption"
                                 :class="{ 'opacity-25': optionForm.processing }"
                                 :disabled="optionForm.processing">
                        ارسال
                    </jet-button>
                </template>
            </jet-confirmation-modal>
            <jet-confirmation-modal :show="submitCategoryOptionModal" @close="submitCategoryOptionModal = false">
                <template #title>
                    ثبت پارامتر برای دسته بندی
                </template>
                <template #content>
                    <div class="mt-2">
                        <div class="bg-green-100 text-green-900 shadow-md rounded-md p-2 text-right">
                            <span>هر پارامتر دارای یک فیلد مشخصی از فرم است مانند دریافت اطلاعات نوع مسکن که ممکن است بخواهید بصورت منوی آبشاری باشد، پس نوع پارامتر را منوی ابشاری انتخاب میکنیم و هر آپشن آن را بصورت فیلد بهش اشافه میکنیم</span>
                        </div>
                        <div class="sm:col-span-6 border-b border-gray-500">
                            <div class="mt-4 mb-4 col-12 md:col-span-6 grid md:grid-cols-6 gap-6">
                                <div v-for="(item,key) in categories"  class="col-3 sm:col-span-3 flex">
                                    <input
                                        name="role_id"
                                        id="role_id"
                                        type="checkbox"
                                        :value="item.id"
                                        v-model="categoryOptionForm.category_id"
                                        class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"
                                    >
                                    <label for="role_id"
                                           class="ml-3 block text-sm font-medium text-gray-700">
                                        {{item.title}}
                                    </label>
                                </div>
                            </div>

                        </div>
                    </div>
                </template>
                <template #footer >
                    <jet-secondary-button class="ml-2" @click.native="submitCategoryOptionModal = false">
                        انصراف
                    </jet-secondary-button>

                    <!--                    <jet-button v-if="editCategoryModal" class="ml-2 bg-blue-600 hover:bg-blue-500"-->
                    <!--                                @click.native="submitEditCategory"-->
                    <!--                                :class="{ 'opacity-25': categoryForm.processing }"-->
                    <!--                                :disabled="categoryForm.processing">-->
                    <!--                        ویرایش-->
                    <!--                    </jet-button>-->
                    <jet-button class="ml-2 bg-blue-600 hover:bg-blue-500" @click.native="submitCategoryFormOption"
                                :class="{ 'opacity-25': categoryOptionForm.processing }"
                                :disabled="categoryOptionForm.processing">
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
import JetInputError from '@/Jetstream/InputError';
import JetConfirmationModal from '@/Jetstream/ConfirmationModal';
import JetDangerButton from '@/Jetstream/DangerButton';
import JetSecondaryButton from '@/Jetstream/SecondaryButton'
import Label from "../../../Jetstream/Label";
import Button from "../../../Jetstream/Button";

export default {
    name: "FormsList",
    components: {
        Button,
        Label,
        Dashboard, JetButton, Pagination,JetInputError,JetConfirmationModal,JetDangerButton,JetSecondaryButton},
    mixins:[myMixin],
    props: {
        type: String,
        dataList: Object,
        paginatedLinks: Array,
        categories:Array,
    },
    data(){
      return{
          submitCategoryOptionModal:false,
          submitOptionModal: false,
          row:1,
          editModel:false,
          editOptionId:null,
          categoryOptionForm:this.$inertia.form({
              '_method': 'POST',
              category_id:[],
              form_option_id:''
          }),
          optionForm: this.$inertia.form({
              '_method': 'POST',
              name: '',
              key: '',
              value: '',
              type:null,
              valueDecode:null,
          }, {
              bag: 'messageForm',
              resetOnSuccess: true
          }),
      }
    },
    mounted() {
        console.log(this.dataList)
    },
    methods: {
        newOption() {
            this.optionForm = this.$inertia.form({
                '_method': 'POST',
                name: '',
                key: '',
                value: new Array(),
                type:null,
            }, {
                bag: 'messageForm',
                resetOnSuccess: true
            }),
            this.submitOptionModal = true;
        },
        submitNewOption() {
            this.optionForm.post(route('dashboard.forms.store'),{
                onSuccess: ()=>  this.submitOptionModal = false
            })
        },
        editOption(option) {
            this.optionForm = this.$inertia.form({
                '_method': 'POST',
                name: option.name,
                key: option.key,
                value: option.value ||[],
                type:option.type,
                id:option.id
            }, {
                bag: 'optionForm',
                resetOnSuccess: true
            });
            this.row=this.optionForm.value?.length
            this.submitOptionModal = true;
        },
        submitCategoryFormOption(){
          this.categoryOptionForm.post(route('dashboard.forms.categoryFormStore'),{
              onSuccess: ()=> this.submitCategoryOptionModal=false
          })
        },
        getCategoryOptionData(){
            axios.get(route('dashboard.getFormOptions',{id:this.categoryOptionForm.form_option_id})).then(response=>{
                console.log(response)
                if(response.data.category_id)
                {
                    this.categoryOptionForm.category_id=response.data.category_id
                    this.categoryOptionForm.form_option_id=response.data.form_option_id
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
            this.$inertia.delete(route('dashboard.forms.destroy',{id:id}), {
                onBefore: () => confirm('آیا از حذف این پارامتر مطمئن هستید؟'),
            })
        },
        deleteValueRow(key){
            const arr=this.optionForm.value;
            let i = 0;
            for (i; i < arr.length; i++) {
                if (i === key) {
                    arr.splice(i, 1);
                }
            }
        }
    }
}
</script>

<style scoped>

</style>
