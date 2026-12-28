<template>
    <div>
        <jet-button @click="dataModal=true"
            class="float-left mx-2">
            افزودن پیام جدید
        </jet-button>
        <jet-confirmation-modal :show="dataModal" @close="dataModal = false">
            <template #title>
                ارسال پیام
            </template>
            <template #content>
                <div class="mt-2 grid md:grid-cols-6 gap-6 text-right">
                    <div class="m-3 col-3 sm:col-span-3">
                        <label>گروه مخاطبان:</label>
                        <select v-model="dataForm.contact_id"
                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            <option value="null">انتخاب گروه</option>
                            <option v-for="(item,key) in contacts" :value="item.id" :key="key">{{ item.title }}</option>
                        </select>
                        <jet-input-error v-if="$page.props.errorBags.smsForm"
                                         :message="$page.props.errorBags.smsForm['contact_id']" class="mt-2"/>
                    </div>
                    <div class="my-2 col-6 sm:col-span-6">
                        <label for="description" class="block text-sm font-medium text-gray-700">
                            متن پیام :
                        </label>
                        <textarea v-model="dataForm.message" id="description"
                                  class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                        ></textarea>
                        <jet-input-error v-if="$page.props.errorBags.smsForm"
                                         :message="$page.props.errorBags.smsForm['message']" class="mt-2"/>
                    </div>
                </div>
            </template>
            <template #footer>
                <jet-secondary-button class="ml-2" @click.native="dataModal = false">
                    انصراف
                </jet-secondary-button>

                <jet-button class="ml-2 bg-blue-600 hover:bg-blue-500" @click.native="submitNewData"
                            :class="{ 'opacity-25': dataForm.processing }"
                            :disabled="dataForm.processing">
                    ارسال
                </jet-button>
            </template>
        </jet-confirmation-modal>
    </div>
</template>

<script>
import myMixin from "../../../myMixin";
import JetButton from '@/Jetstream/Button';
import JetConfirmationModal from '@/Jetstream/ConfirmationModal';
import JetSecondaryButton from '@/Jetstream/SecondaryButton'
import JetInputError from '@/Jetstream/InputError';
export default {
name: "MessageSend",
    components:{JetButton,JetConfirmationModal,JetSecondaryButton,JetInputError},
    mixins:[myMixin],
    props:{
    contact_id:{
        default:null,
        type:Number
    },
    },
    data(){
    return{
        dataModal:false,
        contacts:[],
        dataForm : this.$inertia.form({
            '_method': 'POST',
            contact_id: null,
            message:''
        }, {
            bag: 'smsForm',
            resetOnSuccess: true
        })
    }
    },
    watch:{
        dataModal(val){
            this.get_Contacts() || val
        },
        contact_id(val){
            if (val){
                this.dataForm.contact_id=val
                this.dataModal=true
            }
        }
    },
    methods:{
        get_Contacts(){
            axios.get(route('dashboard.sms.contacts.get_list')).then(response=>{
                this.contacts=response.data
            })
        },
        sendSMS(){
            this.dataForm.post(route('dashboard.sms.store'),{
                onSuccess:()=> {
                    this.dataForm.reset()
                    this.dataModal=false
                }
            })
        },
        submitNewData(){
            this.dataForm.post(route('dashboard.sms.store'),{
                onSuccess:()=>{
                    this.dataModal=false
                    this.dataForm.reset()
                }
            })
        }
    }
}
</script>

<style scoped>

</style>
