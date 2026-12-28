<template>
    <user-panel>
        <template #content>
            <div class="col-span-8" :class="{'mb-9':isMobile()}">
                <div class="grid grid-cols-9 gap-6 ">
                    <div class="sm:col-span-4 col-span-9">
                        <div class="pb-4">
                            <div class=" border-r-4 px-4 border-yellow-400">
                                <h2 class="text-2xl py-2 font-bold sgk_color">پنل کاربری {{ $page.props.configs.companyName }}</h2>
                                <span class="text-gray-400">پنل پشتیبانی</span>
                            </div>
                        </div>
                        <FaqList />
                    </div>
                    <div class="sm:col-span-5 col-span-9">
                        <div class="flex flex-wrap justify-between">
                            <div class="grid grid-cols-8 gap-3 border-b border-gray-300">
                                <div @click="role='list'"
                                     class="col-span-2 cursor-pointer py-3 flex items-center transform transition ease-in duration-300"
                                     :class="role==='list' ? 'sgk_color translate-x-1 scale-100 border-b-2 border-blue-800' : ''">
                                    <span v-if="role==='list'" class="material-icons">select_all</span>
                                    <p class="pr-1">همه تیکت ها</p>
                                </div>
<!--                                <div @click="tab=2"-->
<!--                                     class="col-span-2 cursor-pointer py-3 flex items-center transform transition ease-in duration-300"-->
<!--                                     :class="tab===2 ? 'sgk_color translate-x-1 scale-100 border-b-2 border-blue-800' : ''">-->
<!--                                    <span v-if="tab===2" class="material-icons">select_all</span>-->
<!--                                    <p class="pr-1">جدید</p>-->
<!--                                </div>-->
                                <div @click="role='text'"
                                     class="col-span-2 cursor-pointer py-3 flex items-center transform transition ease-in duration-300"
                                     :class="role==='text' ? 'sgk_color translate-x-1 scale-100 border-b-2 border-blue-800' : ''">
                                    <span v-if="role==='text'" class="material-icons">select_all</span>
                                    <p class="pr-1">پیش نویش</p>
                                </div>
                                <div @click="role='deactive'"
                                     class="col-span-2 cursor-pointer py-3 flex items-center transform transition ease-in duration-300"
                                     :class="role==='deactive'  ? 'sgk_color translate-x-1 scale-100 border-b-2 border-blue-800' : ''">
                                    <span v-if="role==='deactive' " class="material-icons">select_all</span>
                                    <p class="pr-1">بسته شده</p>
                                </div>
                            </div>
                            <div class="w-full sm:w-1/3">
                                <div class="relative">
                                    <input type="text"
                                           ref="search"
                                           id="search"
                                           placeholder=""
                                           v-model="search"
                                           class=" focus:ring-indigo-500 py-1 mx-auto focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-full border shadow-xl">
                                    <span @click="searchSubmit" class="material-icons absolute left-2 top-1 cursor-pointer">search</span>
                                </div>
                            </div>
                        </div>
                        <div class="py-3">
                            <div v-if="role==='list' || role==='deactive'" class="rounded-full py-1 px-3 bg-white hover:shadow-xl"
                                 style="width: fit-content">
                                <button class="flex items-center sgk_color"
                                        @click="role='create'">
                                    <span class="material-icons">rate_review</span>
                                    <p>ایجاد تیکت</p>
                                </button>
                            </div>
                        </div>
                        <div v-if="role==='create'" class="rounded-2xl bg-white shadow-xl border border-gray-300 p-6">
                            <div class="flex items-center">
                                <span class="material-icons text-gray-400">reply</span>
                                <p>ایجاد تیکت جدید</p>
                            </div>
                            <div class="grid sm:grid-cols-6 grid-cols-3 gap-6">
                                <div class="col-span-3">
                                    <label for="status" class="block text-sm font-medium text-gray-700">
                                        بخش:
                                    </label>
                                    <select id="department" name="province" ref="province"
                                            v-model="ticketForm.department"
                                            autocomplete="province"
                                            class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="null">انتخاب بخش</option>
                                        <option v-for="department in departments" :key="department.id"
                                                :value="department.id">
                                            {{department.title}}
                                        </option>
                                    </select>
                                    <jet-input-error v-if="$page.props.errorBags.ticketForm" :message="$page.props.errorBags.ticketForm['department']"
                                                     class="mt-2"/>
                                </div>
                                <div class="col-span-3">
                                    <label for="status" class="block text-sm font-medium text-gray-700">
                                        سطح اولویت:
                                    </label>
                                    <select id="province" name="province" ref="province"
                                            v-model="ticketForm.priority"
                                            autocomplete="province"
                                            class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option v-for="item in priorities" :key="item.id"
                                                :value="item.id">
                                            {{item.title}}
                                        </option>
                                    </select>
                                    <jet-input-error v-if="$page.props.errorBags.ticketForm" :message="$page.props.errorBags.ticketForm['priority']"
                                                     class="mt-2"/>
                                </div>
                            </div>
                            <div class="flex items-center sgk_color text-lg font-bold my-4">
                                <span class="material-icons">help_center</span>
                                <p>موضوع:</p>
                            </div>
                            <div>
                                <input type="text"
                                       id="mobile"
                                       v-model="ticketForm.subject"
                                       class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                <jet-input-error v-if="$page.props.errorBags.ticketForm" :message="$page.props.errorBags.ticketForm['subject']"
                                                 class="mt-2"/>
                            </div>
                            <div class="my-3 relative">
                                <span>ارسال پیام</span>
                                <textarea v-model="ticketForm.message"
                                          placeholder="پیام خود را تایپ کنید..."
                                          class="shadow-sm h-24 focus:ring-indigo-500 placeholder-gray-300 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">

                                </textarea>
                                <label  class="material-icons absolute bottom-3 left-3 cursor-pointer">
                                    <input hidden type="file" accept="audio/*,video/*,image/*,.pdf,.doc,.docx,.xml"
                                           @input="ticketForm.file=$event.target.files[0]"
                                    >
                                    attach_file
                                </label>
                            </div>
                            <div class="col-span-2 text-left">
                                <span @click="role='list'"
                                      class="items-center cursor-pointer px-3 hover:text-indigo-500">انصراف</span>
                                <button @click="submitTicketForm" class="bg-yellow-300 hover:bg-yellow-400 px-3 py-1 my-5 rounded-full shadow-lg hover:shadow-2xl transition ease-in-out duration-500 text-black text-lg"
                                >ایجاد تیکت</button>
                            </div>
                        </div>
                        <div v-if="role==='list' || role==='deactive'">
                            <div v-for="item in tickets" :key="item.id"
                                 class="rounded-2xl bg-white shadow-xl border border-gray-300 my-4 p-6">
                                <div class="justify-between flex">
                                    <div >
                                        <span>تیکت</span>
                                        <span class="mx-1">{{item.id}}#</span>
                                        <span class="bg-yellow-400 rounded-full px-2">{{item.statusText}}</span>
                                    </div>
                                    <div>{{new Date(item.updated_at).toLocaleString('fa-ir')}}</div>
                                </div>
                                <div @click="goToTicket(item)"
                                     class="flex items-center cursor-pointer sgk_color text-md font-bold my-4">
                                    <span class="material-icons">help_center</span>
                                    <p>{{item.subject}}</p>
                                </div>
                                <div class="py-3">
                                    <p>{{textShorter(item.messages[0].message,90)}}</p>
                                </div>
                                <div class="text-gray-400 flex text-left float-left">
                                    <div class="flex items-center">
                                        <span class="material-icons px-1 text-xs">loyalty</span>
                                        <p>{{departments.find(i=>i.id===item.department).title}}</p>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="material-icons px-1 text-xs">question_answer</span>
                                        <p>{{item.messages.length}}</p>
                                    </div>
                                </div>
                            </div>
                            <pagination
                                :totalRows="dataList.total"
                                :urlsArray="paginatedLinks"
                                :previousPageUrl="dataList.prev_page_url"
                                :nextPageUrl="dataList.next_page_url"
                            >
                            </pagination>
                        </div>
                        <div v-if="role==='view'"
                             class="rounded-2xl bg-white shadow-xl border border-gray-300 my-4 p-6">
                            <div class="justify-between flex">
                                <div >
                                    <span>تیکت</span>
                                    <span class="mx-1">{{selectedTicket.id}}#</span>
                                    <span class="bg-yellow-400 rounded-full px-2">{{selectedTicket.statusText}}</span>
                                </div>
                                <div>
                                    <span @click="role='list'"
                                          class="material-icons cursor-pointer text-red-400">highlight_off</span>
                                </div>
                            </div>
                            <div class="flex items-center sgk_color text-md font-bold my-4">
                                <span class="material-icons">help_center</span>
                                <p>{{selectedTicket.subject}}</p>
                            </div>
                            <div v-for="message in selectedTicket.messages" class="p-3 border border-gray-400 mt-4 rounded-2xl"
                                 :class="message.is_support===1 ? 'bg-yellow-400 bg-opacity-50' : 'bg-white'" >
                                <p v-html="message.message"></p>
                                <div class="text-left">
                                    <a target="_blank" v-if="message.file"
                                       class="text-indigo-400 mx-2 hover:text-indigo-600 transition-all ease-in-out duration-500"
                                       :href="`/files/${message.file}`">مشاهده فایل</a>
                                    <span v-if="message.is_support===1" class="px-2">پشتیبانی: {{message.user.fullName}}</span>
                                    <span>{{new Date(message.created_at).toLocaleString('fa-ir')}}</span>
                                </div>
                            </div>

                            <div class="my-4">
                                <div class="py-3">
                                    <span>ارسال پیام</span>
                                </div>
                                <div class="relative">
                                    <textarea v-model="messageText"
                                              id="messageText"
                                              placeholder="پیام خود را تایپ کنید ..."
                                              class="shadow-sm h-24 focus:ring-indigo-500 placeholder-gray-300 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border">
                                </textarea>
                                    <label  class="material-icons absolute bottom-2 left-9 cursor-pointer">
                                        <input hidden type="file" accept="audio/*,video/*,image/*,.pdf,.doc,.docx,.xml"
                                               @input="messageFile=$event.target.files[0]"
                                        >
                                        attach_file
                                    </label>
                                    <span @click="replyMessage" class="material-icons transform rotate-180 absolute bottom-2 cursor-pointer hover:text-indigo-500 left-2">send</span>
                                </div>
                            </div>
                            <div class="text-gray-400 flex text-left float-left">
                                <div class="flex items-center">
                                    <span class="material-icons px-1 text-xs">loyalty</span>
                                    <p>{{departments.find(i=>i.id===selectedTicket.department).title}}</p>
                                </div>
                                <div class="flex items-center">
                                    <span class="material-icons px-1 text-xs">question_answer</span>
                                    <p>{{selectedTicket.messages.length}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </user-panel>
</template>

<script>
import UserPanel from "../../Layouts/UserPanel";
import FaqList from "../Components/FaqList";
import { Link } from '@inertiajs/inertia-vue3'
import Button from "../../Jetstream/Button";
import JetInputError from '@/Jetstream/InputError';
import Input from "../../Jetstream/Input";
import myMixin from "../../myMixin";
import Label from "../../Jetstream/Label";
import Pagination from "@/Pages/Dashboard/Components/Pagination";
export default {
name: "Ticket",
    components: {Label, Input, Button, FaqList, UserPanel,Link,JetInputError,Pagination},
    props:{
        dataList:Array,
        paginatedLinks:Array,
    },
    mixins:[myMixin],
    data(){
    return{
        search:'',
        tickets:this.dataList.data,
        role:'list',
        selectedTicket:[],
        messageText:'',
        messageFile:'',
        filter:null,
        departments:[
            {id:'accounting',title:'پشتیبانی فنی'},
            {id:'management',title:'مدیریت'},
            {id:'sale',title:'بخش فروش'},
            // {id:'',title:'Accounting'},
        ],
        priorities:[
            {id:'medium',title:'متوسط'},
            {id:'low',title:'کم'},
            {id:'much',title:'زیاد'},
        ],
        ticketForm:this.$inertia.form({
            '_method' : 'POST',
            subject:'',
            department:null,
            priority:'low',
            message:'',
            file:null,
        },{
            bag:'ticketForm',
            resetOnSuccess:true,
        }),
    }
    },
    mounted() {
        if (this.getParam('filter')) {
            this.role = this.getParam('filter')
        }
        if (this.getParam('string')){
            this.search=this.getParam('string')
        }
    },
    watch:{
        search(val,oldVal){
            if ( val.toString().length===0 &&  val.toString().length < oldVal.toString().length)
            {
                this.searchSubmit()
            }
        },
        role(val){
            if (this.getParam('filter')!==val)
            {
                this.add_url_param_single('filter',val)
                if (val!=='view'){
                    this.searchSubmit()
                }
            }
        }
    },
    methods:{
    goToTicket(val){
        this.role='view'
        this.selectedTicket=val
    },
        searchSubmit(){
            this.$inertia.get(route('user.ticket.list',{string:this.search,filter:this.role},{
                onSuccess:()=> this.role='list'
            }))
        },
        submitTicketForm(){
            this.ticketForm.post(route('user.ticket.store'),{
                onSuccess:()=> this.role='list'
            })
        },
        replyMessage(){
            this.$inertia.post(route('user.ticket.submit',{id:this.selectedTicket.id}),
                {file:this.messageFile,message:this.messageText,ticket_id:this.selectedTicket.id},{
                onSuccess:()=> window.location.reload()
            })
        },
    }
}
</script>

<style scoped>

</style>
