<template>
    <front-main-layout>
        <template #content>
            <div class="grid grid-cols-6 sm:grid-cols-6 container mx-auto">
                <div class="col-span-6 sm:col-span-4 self-center">
                    <div class="p-3">
                        <div class="row justify-center">
                            <div v-show="$page.props.configs.address"  rel="nofollow" >
                                <i style="font-size: 25px" class="text-white p-2 rounded-md shadow-md m-2 text-center self-center hover:shadow-xl transition duration-500 ease-in-out text-lx bg-blue-700 material-icons">location_on</i>
                                <span>{{$page.props.configs.address}}</span>
                            </div>
                        </div>
                        <div class="row justify-center">
                            <a  v-show="$page.props.configs.phone" :href="'tel:'+$page.props.configs.phone"  >
                                <i style="font-size: 25px" class="text-white p-2 rounded-md shadow-md m-2 text-center self-center hover:shadow-xl transition duration-500 ease-in-out text-lx bg-blue-700 material-icons">local_phone</i>
                                <span>{{$page.props.configs.phone}}</span>
                            </a>
                        </div>
                        <div class="row justify-center">
                            <a  v-show="$page.props.configs.email" :href="'mailto:'+$page.props.configs.email"  >
                                <i style="font-size: 25px" class=" text-white p-2 rounded-md shadow-md m-2 text-center self-center hover:shadow-xl transition duration-500 ease-in-out text-lx bg-blue-700 material-icons">mail_outline</i>
                                <span>{{$page.props.configs.email}}</span>
                            </a>
                        </div>
                        <div class="row justify-center text-white">
                            <a v-show="$page.props.configs.telegramLink" target="_blank" rel="nofollow" :href="`${$page.props.configs.telegramLink}`">
                                <i style="font-size: 25px" class="fa fa-telegram p-2 rounded-md shadow-md m-2 text-center self-center hover:shadow-xl transition duration-500 ease-in-out text-lx bg-blue-700"></i>
                            </a>
                            <a v-show="$page.props.configs.instagramLink" target="_blank" rel="nofollow" :href="`${$page.props.configs.instagramLink}`">
                                <i style="font-size: 25px" class="fa fa-instagram p-2 rounded-md shadow-md m-2 text-center self-center hover:shadow-xl transition duration-500 ease-in-out text-lx bg-pink-500"></i>
                            </a>
                            <a v-show="$page.props.configs.twitterLink" target="_blank" rel="nofollow" :href="`${$page.props.configs.twitterLink}`">
                                <i style="font-size: 25px" class="fa fa-twitter p-2 rounded-md shadow-md m-2 text-center self-center hover:shadow-xl transition duration-500 ease-in-out text-lx bg-blue-700"></i>
                            </a>
                            <a v-show="$page.props.configs.linkedinLink" target="_blank" rel="nofollow" :href="`${$page.props.configs.linkedinLink}`">
                                <i style="font-size: 25px" class="fa fa-linkedin text-blue-700 p-2 rounded-md shadow-md m-2 text-center hover:shadow-xl transition duration-500 ease-in-out self-center text-lx bg-indigo-700"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-span-6 sm:col-span-2">
                    <div class="p-3 sm:p-5 rounded-xl shadow-md hover:shadow-xl transition duration-500 ease-in-out">
                        <img :src="$page.props.configs.companyLogo"
                             class="w-96 h-96"
                             :title="$page.props.configs.companyName">
                    </div>
                </div>
            </div>
        </template>
    </front-main-layout>
</template>

<script>
import FrontMainLayout from "../../Layouts/FrontMainLayout";
export default {
    name: "ContactUs",
    components: {FrontMainLayout}
}
</script>

<style scoped>

</style>
