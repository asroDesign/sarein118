<template>
    <div class="dark:bg-blue-800 bg-gray-100">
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
        <div v-if="isMobile()">
            <UserPanelSide />
        </div>
        <span v-if="$page.props.success" class="bg-green-100 text-green-600 p-3 cursor-pointer"><i v-on:click="$page.props.success=null" class="material-icons" style="font-size: 12px">clear</i> {{ $page.props.success}} </span>
        <span v-if="$page.props.error" class="bg-red-100 text-red-600 p-3 cursor-pointer"><i v-on:click="$page.props.error=null" class="material-icons" style="font-size: 12px">clear</i> {{ $page.props.error}} </span>
        <div class="grid gap-3 py-9 sm:py-12 sm:px-6 px-3" :class="!isMobile() ? 'grid-cols-9' : 'grid-cols-8'">
            <div class="col-span-1 hidden sm:block text-center">
                <UserPanelSide />
            </div>
            <slot name="content" />
        </div>
    </div>
</template>

<script>
import JetConfirmationModal from '@/Jetstream/ConfirmationModal';
import {Inertia} from "@inertiajs/inertia";
import myMixin from "../myMixin";
import UserPanelSide from "./UserPanelSide";
export default {
name: "UserPanel",
    mixins:[myMixin],
    components:{ UserPanelSide, JetConfirmationModal},
    data(){
    return{
        loading: false,
    }
    },
    mounted() {
        Inertia.on('start', event => {
            this.loading = true;
        });

        Inertia.on('finish', event => {
            this.loading = false;
        })
        Inertia.on('success', (event) => {
            let props=event.detail.page.props
            if (props.success){
                this.$toast.success(props.success,{
                    action : {
                        text : 'Close',
                        onClick : (e, toastObject) => {
                            toastObject.goAway(0);
                        }
                    }
                });
            }
            if (props.error){
                this.$toast.error(props.error,{
                    action : {
                        text : 'Close',
                        onClick : (e, toastObject) => {
                            toastObject.goAway(0);
                        }
                    }
                });
            }
        })
    },
    methods: {
        switchToTeam(team) {
            this.$inertia.put(route('current-team.update'), {
                'team_id': team.id
            }, {
                preserveState: false
            })
        },

    }

}
</script>

<style scoped>

</style>
