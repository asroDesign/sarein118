<template>
  <div>
    <div class="place-items-center mt-12 sm:mx-5 mx-2 sm:mx-auto max-w-screen-xl relative">
      <div class="text-center px-2 py-1 sgk_b_color text-white text-xl border w-48 rounded-full mx-auto mt-3 absolute z-10 -top-8 inset-x-0">
        دسته بندی
      </div>
      <div class="bg-white rounded-2xl shadow-lg border border-gray-300">
        <div class="p-4 sm:p-6">
          <ul>
            <li  class="transition ease-in my-2 duration-100 hover:text-indigo-500 transform hover:-translate-x-2 hover:scale-100 py-1 px-2 rounded-2xl"
                 v-for="category in categories"
                 :class="{'bg-indigo-50':parseInt(getParam('category'))===category.id}">
              <!--                             <span v-if="getPathUrl()==='/blogs'" class="cursor-pointer hover:text-indigo-500 flex items-center" @click="getBlogList(category.id) ">-->
              <!--                                            <span class="material-icons hidden text-xs">west</span>-->
              <!--                                            <span class="text-lg">{{category.title}}</span>-->
              <!--                                        </span>-->
              <Link :href="route('site.blogsPage',{category:category.id})">
                <span class="material-icons hidden text-xs icon">west</span>
                <span>{{category.title}}</span>
              </Link>

            </li>
          </ul>
        </div>
      </div>
    </div>
    <div class="text-center place-items-center mt-12 sm:mx-5 mx-2 sm:mx-auto max-w-screen-xl relative">
      <div class="px-2 py-1 sgk_b_color text-white text-xl border w-48 rounded-full mx-auto mt-3 absolute z-10 -top-8 inset-x-0">
        نوشته های اخیر
      </div>
      <div class="bg-white rounded-2xl shadow-lg border border-gray-300">
        <div class="p-4 sm:p-6">
          <ul>
            <li class="transition ease-in my-2 duration-100 transform hover:-translate-x-2 hover:scale-100" v-for="blog in recentBlogs">
              <Link class="cursor-pointer hover:text-indigo-500 flex items-center" :href="route('site.blogShow',{url:blog.url})">
                <span class="text-md">{{blog.title}}</span>
              </Link>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <Loading v-if="loading" />
  </div>
</template>

<script>
import {Link} from '@inertiajs/inertia-vue3'
import myMixin from "../../../myMixin";
import Loading from "../../Components/Loading";
export default {
  name: "BlogSide",
  components:{Loading, Link},
  mixins:[myMixin],
  data(){
    return{
      categories:[],
      recentBlogs:[],
      loading:false,
    }
  },
  beforeMount() {
    this.getSiteInfo()
  },
  methods:{
    getBlogList(category_id=null){
      this.add_url_param_single('category',category_id)
      this.loading=true
      axios.get(route('site.get_blog_list',{category_id:category_id || this.getParam('category')})).then(response=>{
        this.$emit('blog_data',response)
        this.loading=false
      })
    },
    getSiteInfo(){
      const data=this.$store.getters.blogData
      if (data){
        this.categories=data.categories
        this.recentBlogs=data.recent_blog
      }else{
        axios.get(route('site.getBlogSideInfo')).then(response=>{
          this.$store.commit('setBlogData',response.data)
          this.categories=response.data.categories
          this.recentBlogs=response.data.recent_blog
        })
      }
    }
  }
}
</script>

<style>

</style>
