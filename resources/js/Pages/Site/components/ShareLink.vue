<template>
    <DialogModal :show="show_modal" @closeable="show_modal=false" max-width="md">
        <template #title>
            <div class="modal-header flex justify-between">
                <h5 class="modal-title" >اشتراک‌گذاری</h5>
                <button @click="show_modal=false" type="button" class="close" >
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </template>
        <template #content>
            <div class="modal-body" id="share_box">
                <p>
                    با استفاده از روش‌های زیر می‌توانید این صفحه را با دوستان خود به اشتراک بگذارید.
                </p>
                <ul class="flex text-xl justify-around my-2">
                    <li>
                        <a target="_blank" :href="`https://telegram.me/share/url?url=${route('advertisingShow',{id:ads.id,title:ads.title})}&ref=telegram`">
                            <span class="fa fa-telegram text-blue-700"></span>
                        </a>
                    </li>
                    <li>
                        <a  target="_blank" :href="`https://twitter.com/intent/tweet/?url=${route('advertisingShow',{id:ads.id,title:ads.title})}`">
                            <span class="fa fa-twitter text-teal-400"></span>
                        </a>
                    </li>
                    <li>
                        <a target="_blank" :href="`https://www.facebook.com/sharer/sharer.php?m2w&s=100&p[url]=${route('advertisingShow',{id:ads.id,title:ads.url})}`">
                            <span class="fa fa-facebook text-blue-400"></span>
                        </a>
                    </li>
                    <li>
                        <a target="_blank" :href="`https://wa.me?text=${route('advertisingShow',{id:ads.id,title:ads.title})}&ref=telegram`">
                            <span class="fa fa-whatsapp text-green-400"></span>
                        </a>
                    </li>
                    <li>
                        <a>
                            <span @click="share_link_form=true" id="envelope" class="fa fa-envelope text-red-500"></span>
                        </a>
                    </li>
                    <li>
                        <button id="copy_btn"
                                class="border border-green-400 text-green-700 hover:text-white hover:bg-green-500 px-2 rounded-lg"
                                @click="copy_data"
                                :copy-data="route('advertisingShow',{id:`${ads.id}`})">کپی لینک</button>
                    </li>
                </ul>
                <div v-show="share_link_form" class="share_link_form" style="display: unset">
                    <div class="email_form">
                        <input type="text" v-model="envelopeForm.email" id="email" class="form-control border-gray-500 px-2 rounded-xl focus:ring focus:ring-indigo-200">
                        <button class="btn border-black bg-black text-white hover:bg-green-500 px-2 py-1 rounded-lg text-lg mx-2" @click="envelope">ارسال</button>
                    </div>
                    <span class="has_error text-red-500" id="share_link_error"></span>
                </div>
            </div>
        </template>
    </DialogModal>
</template>

<script>
import DialogModal from "@/Jetstream/DialogModal";
import myMixin from "@/myMixin";
export default {
name: "ShareLink",
    components: {DialogModal},
    props:{
        ads:Array,
    },
    mixins:[myMixin],
    data(){
    return{
      show_modal:false,
        share_link_form:false,
        envelopeForm:this.$inertia.form({
            '_method' : 'POST',
            email:'',
            advertise_id:this.ads.id,
        },{
            bag:'envelopeForm'
        })
    }
    },
    mounted() {
        // this.show_modal=true
        const app=this
        document.querySelector('.share_ads').addEventListener('click',function () {
            app.show_modal=true
        });
        // document.getElementById("#envelope").addEventListener('click',function(){
        //     document.querySelector('.share_link_form').style.display='block'
        // });
    },
    methods:{
        envelope(){
            if(this.validateEmailAddress(this.envelopeForm.email))
            {
                this.$store.commit('loading',true)
                const url=route('advertisingShare');
                axios.post(url,this.envelopeForm).then(response=>{
                    if(response==='ok')
                    {
                        document.getElementById('email').target.value=''
                        this.$store.commit('loading',false)
                    }
                    else{
                        this.show_modal=false
                        document.getElementById('share_link_error').innerText='خطا در ارسال ایمیل مجددا تلاش نمایید';
                    }
                })

            }
        },
        copy_data(e){
            const copy_data=e.target.getAttribute('copy-data');
            const input=document.createElement('input');
            input.setAttribute('value',copy_data);
            input.setAttribute('id',"url_input");
            input.setAttribute('contenteditable',true);
            document.getElementById('share_box').appendChild(input)
            input.select();
            document.execCommand('copy');
            document.getElementById('url_input').remove();
            e.target.style.color='#068d88'
            e.target.style.borderColor='#068d88'
            e.target.innerText='کپی شد';
            // setTimeout(function(){
            //     document.getElementById('copy_btn').innerText='کپی لینک';
            // },3000);
        }
    }
}
</script>

<style scoped>

</style>
