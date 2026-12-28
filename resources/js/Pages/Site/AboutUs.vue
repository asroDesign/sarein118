<template>
    <front-main-layout>
        <template #content>
            <div class="container container-lg mx-auto">
                <div class="rounded-xl shadow-lg bg-white p-8">
                    <div class="m-4 ">
                        <h2 class="text-2xl text-green-500">درباره ما</h2>
                    </div>
                    <div class="grid grid-cols-6 sm:col-span-6">
                        <div class="col-span-6 sm:col-span-2">
                            <img class="w-48 h-48" :src="$page.props.configs.aboutImage">
                        </div>
                        <div class="p-6 col-span-6 sm:col-span-4">
                            <p v-html="$page.props.configs.aboutMe"></p>
                            <video v-if="$page.props.configs.futureImage"
                                   class="rounded-lg shadow-md"
                                   width="320" height="240" controls>
                                <source :src="$page.props.configs.futureImage" type="video/mp4">
                                <source src="movie.ogg" type="video/ogg">
                                Your browser does not support the video tag.
                            </video>

                        </div>
                    </div>
                    <div class="grid-cols-6 sm:grid-cols-8 grid gap-6">
                        <div v-if="$page.props.configs.future"
                             v-for="(item,key) in JSON.parse($page.props.configs.future).name"
                             class="col-span-6 grid-cols-6 grid gap-3 sm:col-span-2 bg-white rounded-lg border border-indigo-400 shadow-md hover:shadow-xl transition duration-500 ease-in-out">
                            <div v-if="JSON.parse($page.props.configs.future)['icon'][key]" class="col-span-1 p-2">
                                <img :title="name"
                                     :src="JSON.parse($page.props.configs.future)['icon'][key]"
                                     class="h-auto w-48 text-center items-center self-center">
                            </div>
                            <div :class="JSON.parse($page.props.configs.future)['icon'][key] ? 'col-span-5' : 'col-span-6'">
                                <h4 class="text-indigo-600 text-lg">{{item}}</h4>
                                <p>{{JSON.parse($page.props.configs.future)['value'][key]}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </front-main-layout>
</template>

<script>
import FrontMainLayout from "../../Layouts/FrontMainLayout";
export default {
    name: "AboutUs",
    components: {FrontMainLayout}
}
</script>

<style scoped>

</style>
