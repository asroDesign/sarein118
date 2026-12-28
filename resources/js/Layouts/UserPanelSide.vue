<template>
    <div :class="isMobile() ? 'fixed bottom-0 w-full bg-indigo-50 shadow-lg z-50' : 'sticky top-9'">
        <div class=" grid-flow-row" :class="isMobile() ? 'flex justify-around' :'grid'">
            <div v-for="data in sideData" class="mt-2">
                <Tooltip :tooltip-text="data.title" position="left">
                    <Link :href="route(data.route)">
                        <span class="material-icons sgk_color dark:text-green-600 hover:text-yellow-500 hover:-translate-x-1 duration-500 text-4xl transform hover:scale-110">{{ data.icon }}</span>
                    </Link>
                </Tooltip>
            </div>
            <div class="mt-2">
                <Tooltip tooltip-text="خروج از حساب کاربری">
                    <button href="#" @click="logout">
                        <span class="material-icons sgk_color hover:text-yellow-500 hover:-translate-x-1 duration-500 text-4xl transform hover:scale-110">logout</span>
                    </button>
                </Tooltip>
            </div>
        </div>
    </div>
</template>

<script>
import { Link } from '@inertiajs/inertia-vue3';
import myMixin from "../myMixin";
import Button from "../Jetstream/Button";
import Tooltip from "../Pages/Dashboard/Components/Tooltip";
export default {
    name: "UserPanelSide",
    components:{Tooltip, Button, Link},
    mixins:[myMixin],
    data(){
        return{
            sideData:[
                {icon:'home',route:'main', title:'صفحه اصلی'},
                {icon:'dashboard',route:'user.dashboard', title:'داشبورد'},
                {icon:'ads_click',route:'user.ads.list', title:'آگهی های من'},
                {icon:'account_circle',route:'user.profile.show', title:'مشخصات فردی'},
                {icon:'account_balance_wallet',route:'user.wallet.show', title:'تراکنشات'},
                // {icon:'card_membership',route:'user.package.list', title:'اشتراک'},
                {icon:'question_answer',route:'user.ticket.list', title:'تیکت'},
            ]
        }
    },
    mounted(){
        document.onreadystatechange = () => {
            if (document.readyState === 'complete') {
                this.highlightCurrent()
            }
        };
        if (document.readyState === 'complete') {
            this.highlightCurrent()
        }
    },
    methods:{
        highlightCurrent() {
            let curPage = document.URL;
            if (curPage.indexOf('?'))
            {
                curPage=curPage.split('?')[0]
            }
            const links = document.getElementsByTagName('a');
            for (let link of links) {
                if (link.href===curPage) {
                    link.classList.add("current_link");
                }
            }
        },
        logout() {
            this.$inertia.post(route('logout'));
        },

    }
}
</script>

<style scoped>

</style>
