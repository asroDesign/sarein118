<template>
    <Dashboard>
        <template #breadcrumb> / مدیریت دسترسی پنل های فروشگاهی</template>
        <template #dashboardContent>
            <div class="md:grid md:grid-cols-3 md:gap-6 bg-gray-300  rounded-lg">
                <div class="md:col-span-1 m-2">
                    <div class="px-4 sm:px-0 text-justify">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">اطلاعات پلان جدید</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            هر دسته از خدمات در پنل فروشگاهی یک گروه از دسترسی ها است.
                        </p>
                        <p class="mt-5 text-sm text-gray-600">
                            برای ایجاد یک گروه جدید ابتدا از قسمت گروه نام گروه را وارد نمایید و سپس امکانات و دسترسی های آن را از لیست انتخاب کنید.
                        </p>
                        <p class="mt-5 text-sm text-gray-600">
                            برای ویرایش یا حذف هر گروه یا دسترسی کافی است از فیلد مربوطه نسبت به ویرایش یا حذف آن اقدام نمایید.
                        </p>
                    </div>
                </div>
                <div class="mt-5 md:mt-0 md:col-span-2">
                    <div class="shadow sm:rounded-md sm:overflow-hidden m-2">
                        <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                            <div class="grid md:grid-cols-6 gap-6">
                                <div class="col-3 sm:col-span-6 md:grid-cols-2 md:grid" >
                                   <div class="col-3 sm:col-span-6 md:col-span-1" style="position: relative">
                                       <label for="title" class="block text-sm font-medium text-gray-700">
                                           عنوان گروه:
                                       </label>
                                       <input type="text"
                                              class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                              placeholder="عنوان گروه"
                                              ref="title"
                                              id="title"
                                              v-model="title"
                                       />
                                       <span @click="panelForm.title.push(title),title=null,setRow()" class="inline-flex" style="position: absolute;left: 0;top: 30px"><svg class="p-icon"><use href="/estate/solar.svg#i-add"/></svg></span>
                                       <jet-input-error v-if="$page.props.errorBags.panelForm" :message="$page.props.errorBags.panelForm['title']"
                                                        class="mt-2"/>
                                   </div>
                                </div>
                                <hr class="text-green-600">
                                <div v-for="(title,key) in panelForm.title" class="mt-4 col-12 md:col-span-6 grid md:grid-cols-6 gap-6">
                                    <span class="mt-4 md:col-span-3 col-3">نام گروه: {{title}}</span>
                                    <div v-for="(item,key2) in Roles" class="mt-4 col-12 md:col-span-6 grid md:grid-cols-6 gap-6">
                                        <span class="text-indigo-500 text-lg col-3 md:col-span-3">{{item[0].title}}</span>
                                        <div class="col-3 sm:col-span-3">
                                            <label for="label" class="block text-sm font-medium text-gray-700">
                                                لیبل در پنل فروشندگان:
                                            </label>
                                            <input type="text"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                                   placeholder=" لیبل در پنل فروشندگان"
                                                   ref="label"
                                                   id="label"
                                                   v-on:input="panelForm.key[key][getKeyAttr(key2)]=key2"
                                                   v-model="panelForm.label[key][getKeyAttr(key2)]"
                                            />
                                            <jet-input-error v-if="$page.props.errorBags.panelForm" :message="$page.props.errorBags.panelForm['label']"
                                                             class="mt-2"/>
                                        </div>
                                        <div v-for="(item2) in item" class="mt-4 md:col-span-2 col-2">
                                            <div class="col-3 sm:col-span-3 flex">
                                                <input
                                                    name="role_id"
                                                    id="role_id"
                                                    type="checkbox"
                                                    @click="setAttr(item2,key)"
                                                    :checked="panelForm.role_id.find(i=>i===item2.id)"
                                                    class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"
                                                >
                                                <label for="role_id"
                                                       class="ml-3 block text-sm font-medium text-gray-700">
                                                    {{item2.decodeValue.label}}
                                                </label>
                                            </div>
                                            <jet-input-error v-if="$page.props.errorBags.panelForm" :message="$page.props.errorBags.panelForm['role_id']"
                                                             class="mt-2"/>
                                        </div>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="label" class="block text-sm font-medium text-gray-700">
                                            قیمت گروه {{title}}:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder=" قیمت بر حسب ریال"
                                               ref="amount"
                                               id="amount"
                                               v-model="panelForm.amount[key]"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.panelForm" :message="$page.props.errorBags.panelForm['amount']"
                                                         class="mt-2"/>
                                    </div>

                                </div>
                            </div>
                            <div class="px-4 py-3 bg-gray-50 text-left sm:px-6">
                                <button type="submit"
                                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                        v-on:click="submitPanelForm">
                                    ذخیره اطلاعات
                                </button>
                            </div>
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
import JetInputError from '@/Jetstream/InputError';
import JetSecondaryButton from '@/Jetstream/SecondaryButton'
import Input from "../../../Jetstream/Input";
export default {
    name: "PanelParts",
    components: {Input, Dashboard, JetButton, JetInputError, JetSecondaryButton},
    props: {
        Roles:Array,
        count:Object,
    },
    data(){
        return{
            title:'',
            selectRoleId:'',
            roleRoute:[],
            row:'',
            panelForm:this.$inertia.form({
                '_method':'POST',
                'title':new Array(),
                'amount':new Array(),
                'role_id':new Array(new Array(new Array())),
                'key':new Array(new Array(new Array())),
                'label':new Array(new Array(new Array())),
            })
        }
    },
    watch:{
        selectRoleId(val)
        {
            this.panelForm.role_id.push(val)
            this.roleRoute=this.planParts.find(item => item.id==val)
            this.panelForm.key=this.roleRoute.key
        },
    },
    mounted() {
        this.row=this.count
        console.log(this.planParts)
    },
    methods:{
        setRow(){
            var key=  this.panelForm.title.length>0 ?  this.panelForm.title.length : 0
            this.panelForm.key[key-1]===undefined ? this.panelForm.key.push([key-1]) : ''
            // this.panelForm.key[key][id]===undefined ? this.panelForm.key[key][id]=new Array() : ''
            this.panelForm.label[key-1]===undefined ? this.panelForm.label.push([key-1]) : ''
            this.panelForm.role_id[key-1]===undefined ?   this.panelForm.role_id.push([key-1]) : ''
            // this.panelForm.label[key][id]===undefined ? this.panelForm.label[key][id]=new Array() : ''
        },
        setAttr(item,key) {
            var id=this.getKeyAttr(item.key)
            console.log(this.panelForm.role_id[key][id],this.panelForm.role_id[key],id)
            this.panelForm.role_id[key]===undefined ?   this.panelForm.role_id.push([key]) : ''
            this.panelForm.role_id[key][id]===undefined || this.panelForm.role_id[key][id]===1 ?   this.panelForm.role_id[key][id]=new Array() : ''
            const data=this.panelForm.role_id && this.panelForm.role_id[key][id]!=undefined ? this.panelForm.role_id[key][id].length : 0;
            this.panelForm.role_id[key][id] && this.panelForm.role_id[key][id].find(i=>i===item.id)===undefined ? this.panelForm.role_id[key][id][data]=item.id : this.deleteItem(item.id,key,id)
        },
        getKeyAttr(key){
            var id=''
            switch (key) {
                case 'users':
                    id=0;
                    break
                case 'shops':
                    id=1
                    break
                case 'plans':
                    id=2;
                    break
            }
            return id;
        },
        deleteItem(value,key,id){
            const arr=this.panelForm.role_id[key][id]
            console.log(arr,value)
            var i = 0;
            for (i; i < arr.length; i++) {
                if (arr[i] === value) {
                    arr.splice(i, 1);
                }
            }
            return arr
        },
        submitPanelForm() {

            this.panelForm.post(route('dashboard.panelParts.store'
            )).then(response => {
                console.log(response)
            })
        },
    }
}
</script>

<style scoped>

</style>
