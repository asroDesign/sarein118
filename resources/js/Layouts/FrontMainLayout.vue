<template>
    <div  class="bg-gray-100 h-full">
        <jet-confirmation-modal maxWidth="md" :show="loading" @close="loading = false">
            <template #title>
                در حال بارگذاری اطلاعات
            </template>
            <template #content>
                <div class="w-full mt-3 text-center sm:mt-0">
                    <div class="lds-ellipsis">
                        <div></div>
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                </div>
            </template>
            <template #footer>

            </template>
        </jet-confirmation-modal>
        <Head>
            <link rel="icon" type="image/svg+xml" :href="$page.props.configs.companyLogo" />
            <meta name="twitter:card" content="summary_large_image" />
            <meta name="twitter:creator" :content="`${$page.props.configs.twitterLink}`" />
            <meta name="twitter:site" :content="`${$page.props.configs.twitterLink}`" />
            <meta name="twitter:image"  :content="`${$page.props.configs.companyLogo}`">
        </Head>
        <Header :navigation_show="navigation_show" @navigation="navigation_show=$event" />
        <div v-if="$page.props.success" class="bg-green-100 text-green-600 px-4 py-2 rounded-lg border-green-400 border my-4 flex container mx-auto">
            <span class="material-icons cursor-pointer mx-3" v-on:click="$page.props.success=null">cancel</span>
            <p class="text-lg ">{{$page.props.success}}</p>
        </div>
        <div v-if="$page.props.error" class="bg-red-100 text-red-600 px-4 py-2 rounded-lg border-red-400 border my-4 flex container mx-auto">
            <span class="material-icons cursor-pointer mx-3" v-on:click="$page.props.error=null">cancel</span>
            <p class="text-lg ">{{$page.props.error}}</p>
        </div>
      <div @click="navigation_show=false">
        <slot  name="content" />
      </div>
        <Footer v-if="getSearchCurrentPatch('location')<0" />
    </div>
</template>

<script>
import Header from "../Pages/Components/Header";
import Footer from "../Pages/Components/Footer";
import { Link,Head } from '@inertiajs/inertia-vue3'
import {Inertia} from "@inertiajs/inertia";
import JetConfirmationModal from '@/Jetstream/ConfirmationModal';
import myMixin from "../myMixin";
export default {
    name: "FrontMainLayout",
    components: {Footer, Header,Link,Head,JetConfirmationModal},
    mixins:[myMixin],
  data(){
    return{
      navigation_show:false,
    }
  },
    methods:{
        getSearchCurrentPatch(val){
            return window.location.pathname.indexOf(val)
        }
    },
    mounted() {
        // Inertia.on('start', event => {
        //     this.loading = true;
        // });
        //
        // Inertia.on('finish', event => {
        //     this.loading = false;
        // })
    }
}
</script>

<style scoped>

</style>
