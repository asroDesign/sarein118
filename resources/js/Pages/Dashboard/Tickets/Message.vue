<template>
    <Dashboard>
        <template #breadcrumb>  / تیکت</template>
        <template #dashboardContent>
            <div class="bg-white rounded-lg shadow-md">
                <div class="bg-gray-300 rounded-t-lg sm:p-6 p-3">
                    <div class="p-6">
                        <h4 class="text-lg">{{ messages.subject }}</h4>
                    </div>
                    <div class="flex flex-wrap justify-around sm:mx-12">
                        <div class="items-center flex">
                            <span class="inline-flex mx-1"><svg class="p-icon"><use href="/estate/solar.svg#i-calendar"/></svg></span>
                            <p>{{new Date(messages.created_at).toLocaleDateString('fa-ir')}}</p>
                        </div>
                        <div class="items-center flex">
                            <span class="inline-flex mx-1"><svg class="p-icon"><use href="/estate/solar.svg#i-users"/></svg></span>
                            <p>{{departments.find(i=>i.id===messages.department).title}}</p>
                        </div>
                        <div class="items-center flex">
                            <span class="inline-flex mx-1"><svg class="p-icon"><use href="/estate/solar.svg#i-fire"/></svg></span>
                            <p>{{priorities.find(i=>i.id===messages.priority).title}}</p>
                        </div>
                        <div class="items-center flex">
                            <span class="inline-flex mx-1"><svg class="p-icon"><use href="/estate/solar.svg#i-ticket"/></svg></span>
                            <p>{{messages.statusText}}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-700 text-white items-center p-5 justify-between flex">
                    <div @click="response=!response" class="items-center flex cursor-pointer">
                        <span class="inline-flex"><svg class="p-icon"><use href="/estate/solar.svg#i-edit"/></svg></span>
                        <p>پاسخ</p>
                    </div>
                    <div>
                        <span v-if="!response" @click="response=!response" class="inline-flex cursor-pointer"><svg class="p-icon"><use href="/estate/solar.svg#i-add"/></svg></span>
                        <span v-else @click="response=!response" class="inline-flex cursor-pointer"><svg class="p-icon"><use href="/estate/solar.svg#i-minus"/></svg></span>
                    </div>
                </div>
                <div v-show="response===true" class="sm:p-6 p-3">
                    <div class="col-3 sm:col-span-6">
                        <label for="message" class="block text-sm font-medium text-gray-700">
                            پیام:
                        </label>
                        <editor
                            v-model="ticketForm.message"
                            api-key="m5utifnd9fxv2fbudmms35uprsgfxktyxiyyo99qwcyehl21"
                            :init="{height: 300,menubar: false,plugins: [
                                                'advlist autolink lists link image charmap print preview anchor',
                                                'searchreplace visualblocks code fullscreen',
                                                'insertdatetime media table paste code help wordcount'
                                                 ],
                                                 toolbar:'undo redo | formatselect | bold italic backcolor | \alignleft aligncenter alignright alignjustify | \b' +
                                                  'ullist numlist outdent indent | removeformat | help'}"
                        />
                        <jet-input-error v-if="$page.props.errorBags.ticketForm" :message="$page.props.errorBags.ticketForm['message']"
                                         class="mt-2"/>
                    </div>
                    <div class="col-span-3 sm:col-span-3">
                        <label for="subject" class="block text-sm font-medium text-gray-700">
                            file
                            <input type="file"
                                   accept="audio/*,video/*,image/*,.pdf,.doc,.docx,.xml"
                                   @input="ticketForm.file=$event.target.files[0]"
                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                            />
                        </label>
                        <jet-input-error v-if="$page.props.errorBags.ticketForm" :message="$page.props.errorBags.ticketForm['file']"
                                         class="mt-2"/>
                    </div>
                    <div class="col-span-3 md:col-span-6 mt-3">
                        <button type="submit"
                                class="inline-flex justify-center py-2 px-4 border ml-2 border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                v-on:click="submitTicketForm"
                                :disabled="ticketForm.processing"
                        >
                            ارسال پیام
                        </button>
                    </div>
                </div>
                <div v-for="item in messages.messages" class="grid grid-rows-2">
                    <div class="justify-between sm:p-5 p-2 flex flex-wrap "
                         :class="item.is_support===1 ? 'bg-indigo-100' : 'bg-gray-100' ">
                        <div class="flex items-center">
                            <div class=" w-12 h-12 rounded-full text-center"
                                 :class="item.is_support===1 ? 'bg-gray-600 text-gray-100' : 'bg-gray-200 text-gray-400'">
                                <span class="inline-flex text-5xl"><svg class="p-icon"><use href="/estate/solar.svg#i-user"/></svg></span>
                            </div>
                            <div class="text-lg self-center mx-2">
                                <span v-if="item.user">{{item.user.fullName}}</span>
                                <span v-else>{{$page.props.user.first_name || $page.props.user.mobile}}</span>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <span class="inline-flex mx-2"><svg class="p-icon"><use href="/estate/solar.svg#i-clock"/></svg></span>
                            <p>{{new Date(item.created_at).toLocaleString('fa-ir')}}</p>
                        </div>
                    </div>
                    <div class="sm:p-9 p-3">
                        <p v-html="item.message"></p>
                    </div>
                    <a v-if="item.file"
                       target="_blank"
                       :href="item.fileUrl"
                       class="flex items-center text-indigo-500 mt-3 ml-3">
                        <span class="inline-flex"><svg class="p-icon"><use href="/estate/solar.svg#i-file"/></svg></span>
                        مشاهده فایل
                    </a>
                </div>
            </div>
        </template>
    </Dashboard>
</template>

<script>
import Dashboard from "@/Pages/Dashboard";
import Editor from '@tinymce/tinymce-vue'
import JetInputError from '@/Jetstream/InputError';
import JetSecondaryButton from "@/Jetstream/SecondaryButton";
export default {
    name: "Message",
    components: {Dashboard,'editor': Editor,JetSecondaryButton,JetInputError},
    props:{
        messages:Array,
    },
    data(){
        return{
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
            response:false,
            ticketForm: this.$inertia.form({
                '_method': 'POST',
                ticket_id:this.messages.id,
                message: '',
                file: null,
            },{
                bag:'ticketForm',
                resetOnSuccess:true
            })
        }
    },
    methods:{
        submitTicketForm(){
            if (this.messages.status==='deactive' && this.$page.props.user.role!=='admin_user')
            {
                alert('این مکالمه غیرفعال است. لطفا مکالمه دیگری را شروع کنید')
                return ;
            }
            this.ticketForm.post(route('dashboard.tickets.submit'),{
                onSuccess:()=>{
                    this.response=false
                    this.ticketForm.reset()
                }
            })
        }
    }
}
</script>

<style scoped>

</style>
