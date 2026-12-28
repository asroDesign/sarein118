<template>
    <front-main-layout>
        <template #content>
            <div class="grid sm:grid-cols-8 grid-cols-6 gap-6 sm:my-9 my-6 container mx-auto">
                <div class="sm:col-span-2 col-span-6">
                    <BlogSide @blog_data="setData($event)" />
                </div>
                <div class="col-span-6 sm:mt-12">
                    <Loading v-if="!blogList" />
                    <div v-if="blogList && blogList.data.length===0">
                        <div class="rounded-2xl bg-white sm:p-9 p-6 border border-gray-300 text-center">
                            <h4 class="text-3xl my-3">مجله خالی است.</h4>
                            <h3 class="text-xl">آیتمی یافت نشد</h3>
                        </div>
                    </div>
                    <div v-else-if="blogList && blogList.data.length>0" v-for="blog in blogList.data" class="grid sm:grid-cols-8 grid-cols-6 gap-6 my-3">
                        <div class="hidden sm:block col-span-2" style="height: 220px;">
                            <div class="border border-gray-300 rounded-2xl bg-white shadow-xl p-0.5 image_box sm:flex">
                                <img :src="blog.thumImage" :alt="blog.title" height="220" class="rounded-2xl h-full " />
                            </div>
                        </div>
                        <div class="col-span-6">
                            <div class="border border-gray-300 rounded-2xl bg-white shadow-xl blog_content_box">
                                <Link :href="route('blogShow',{id:blog.url})">
                                    <div style="height: 220px;" class="w-full sm:hidden">
                                        <div class="image_box">
                                            <img :src="blog.thumImage"
                                                 :alt="blog.title"
                                                 :width="getImageDimensions(blog.thumImage)[0]"
                                                 :height="getImageDimensions(blog.thumImage)[1]"
                                                 loading="lazy"
                                                 class="rounded-2xl h-auto " />
                                        </div>
                                    </div>
                                    <div class="sm:p-9 p-4">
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
                                            <h3 class="sgk_color text-2xl font-bold hover:text-yellow-400">
                                                <Link :href="route('blogShow',{id:blog.url})">{{blog.title}}</Link>
                                            </h3>
                                        </div>
                                        <div class="py-3">
                                            <p v-html="textShorter(blog.description,210)"></p>
                                        </div>
                                        <div v-if="blog.keyword" class="my-3 text-gray-400">
                                            <span class="material-icons">loyalty</span>
                                            <span>{{blog.keyword}}</span>
                                        </div>
                                    </div>
                                </Link>
                            </div>
                        </div>
                    </div>
                    <pagination v-if="blogList"
                        :totalRows="blogList.total"
                        :urlsArray="paginatedLinks"
                        :previousPageUrl="blogList.prev_page_url"
                        :nextPageUrl="blogList.next_page_url"
                    >
                    </pagination>
                </div>
            </div>
        </template>
    </front-main-layout>
</template>

<script>
import FrontMainLayout from "../../../Layouts/FrontMainLayout";
import {Link,Head} from '@inertiajs/inertia-vue3'
import myMixin from "../../../myMixin";
import Pagination from "@/Pages/Dashboard/Components/Pagination";
import BlogSide from "./BlogSide";
import Loading from "../../Components/Loading";
export default {
    name: "List",
    components:{Loading, BlogSide, FrontMainLayout,Link,Head,Pagination},
    mixins:[myMixin],
    data(){
        return{
            blogList:null,
            paginatedLinks:[],
        }
    },
    async beforeMount() {
        this.getBlogList()
    },
    methods:{
        getBlogList(category_id=null){
            axios.get(route('get_blog_list',{category_id:category_id || this.getParam('category')})).then(response=>{
               this.blogList= response.data.dataList
                this.pagination=response.data.paginatedLinks
            })
        },
        setData(e){
            this.blogList= e.data.dataList
            this.pagination=e.data.paginatedLinks
        }


    }
}
</script>

<style scoped>
/*img {*/
/*    border-radius: 10px!important;*/
/*    display: block;*/
/*    position: relative;*/
/*    box-shadow: 0 2px 2px 0 rgba(0,0,0,0.14), 0 3px 1px -2px rgba(0,0,0,0.12), 0 1px 5px 0 rgba(0,0,0,0.2);*/
/*    overflow: hidden;*/
/*    color: rgba(0, 0, 0, 0.87);*/
/*    transition: box-shadow 300ms cubic-bezier(0.4, 0, 0.2, 1) 0ms;*/
/*    background-color: #fff;*/
/*    margin: auto;*/
/*}*/
img:hover{
    -webkit-transform:scale(1.6);
    -moz-transform:scale(1.6);
    -o-transform:scale(1.6);
    box-shadow:0px 0px 3px gray;
    -webkit-box-shadow:0px 0px 30px gray;
    -moz-box-shadow:0px 0px 30px gray;
    opacity: 1;
    transition-duration:2s;
}
img{
    max-width: unset !important;
}
.image_box{
    height: 100%;
    width: 100%;
    justify-content: center;
    content-visibility: auto;
}
.blog_content_box{
    height: 220px;
}
@media (max-width:760px) {
    .blog_content_box{
        height: auto;
        margin: 0 10px;
    }
    img{
        width: 100%;
        height: auto;
    }
}
</style>
