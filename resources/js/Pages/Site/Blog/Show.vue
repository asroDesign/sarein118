<template>
    <front-main-layout>
        <template #content>
            <InertiaHead>
                <title>{{blog.title}}</title>
                <meta name="description" :content="`${blog.meta}`" />
                <meta name="keywords" :content="`${blog.keyword}`" />
                <meta property="og:title" :content="`${blog.title}`" />
                <meta property="og:description" :content="`${blog.meta}`" />
                <meta name="twitter:title" :content="`${blog.title}`">
                <meta property="og:type" content="article" />
                <meta property="article:published_time" :content="`${new Date(blog.created_at).toDateString()}`" />
                <meta property="article:modified_time" :content="`${new Date(blog.updated_at).toDateString()}`" />
                <meta property="article:author" :content="`${blog.creator ? blog.creator.fullName : 'sgk'}`" />
                <meta property="article:tag" :content="`${blog.keyword}`" />
                <meta property="og:title" :content="`${blog.title}`" />
                <meta property="og:description" :content="`${blog.meta}`" />
                <link rel="canonical" href="/"/>
            </InertiaHead>
            <div class="container mx-auto">
                <div class="grid sm:grid-cols-8 grid-cols-6 gap-6 sm:my-9 my-6 container mx-auto">
                    <div class="sm:col-span-2 col-span-6">
                        <BlogSide />
                    </div>
                    <div class="col-span-6 sm:mt-12">
                        <div class="border border-gray-300 bg-white shadow-xl rounded-2xl">
                            <div class="p-4 sm:p-6">
                                <div class="flex justify-between">
                                    <div>
                                        <span class="px-2 rounded-full text-gray-700 bg-yellow-400">{{blog.category.title}}</span>
                                    </div>
                                    <div>
                                        <span class="px-2 rounded-full border border-gray-300">
                                            {{new Date(blog.updated_at).toLocaleDateString('fa-ir')}}
                                        </span>
                                    </div>
                                </div>
                                <div class="sm:my-4 my-2">
                                    <h1 class="sgk_color text-2xl font-bold">{{blog.title}}</h1>
                                </div>
                                <hr class="my-4">
                                <p v-html="blog.description"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </front-main-layout>
</template>

<script>
import FrontMainLayout from "../../../Layouts/FrontMainLayout";
import BlogSide from "./BlogSide";
import {InertiaHead} from '@inertiajs/inertia-vue3'
export default {
    name: "Show",
    components:{BlogSide, FrontMainLayout,InertiaHead},
    props:{
        blog:Array,
    },
}
</script>

<style scoped>
p{
    text-align: justify;
}
</style>
