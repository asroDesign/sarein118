<template>
    <front-main-layout>
        <template #content>
            <div class="mx-2 grid sm:grid-cols-9 gap-6">
                <div class="sm:col-span-2 hidden sm:block p-5 bg-white border border-gray-300 shadow-md rounded-lg h-screen">
                    <h4 class="text-xl text-gray-800">دسته بندی ها</h4>
                    <ul>
                        <li v-for="(category,key) in categories"
                            :class="getCurrentPatch().toString().endsWith(encodeURIComponent(category.url)) ? 'bg-gray-300' : ''"
                            :key="key"
                            class="mt-2 hover:shadow-xl py-1 px-3 transition ease-in-out duration-500 rounded-lg">
                            <Link :href="`${getUrlLocation(category.url)}`"
                                  class="flex items-center">
                                <img class="w-8 h-8 mx-2" :title="category.title" :src="category.image || $page.props.configs.companyLogo">
                                {{category.title}}
                            </Link>
                        </li>
                    </ul>
                    <hr class="my-4">
                    <Multiselect class="px-5"
                                 v-model="filterForm.type_id"
                                 mode="tags"
                                 @select="submitFilterForm()"
                                 placeholder="نوع آگهی"
                                 :searchable="true"
                                 :createTag="false"
                                 :options="getTypesList()"
                    />
                    <hr class="my-4">
                    <Multiselect class="px-5"
                                 v-model="filterForm.province_id"
                                 mode="tags"
                                 @select="submitFilterForm()"
                                 placeholder="انتخاب محل"
                                 :searchable="true"
                                 :createTag="false"
                                 :options="getProvinceList()"
                    />
                    <div class="mt-3 justify-around">
                        <label id="toggle-instantaneous">فقط آگهی های فوری</label>
                        <Toggle @change="submitFilterForm() " v-model="filterForm.instantaneous" class="mr-2" labelledby="toggle-instantaneous" describedby="toggle-description" />
                    </div>
                    <div class="mt-3 justify-around">
                        <label id="toggle-speciality">فقط آگهی های ویژه</label>
                        <Toggle @change="submitFilterForm()"  v-model="filterForm.isVip" class="mr-2" labelledby="toggle-speciality" describedby="toggle-description" />
                    </div>
                    <hr class="my-3">
                    <div class="flex justify-around py-4 ">
                        <Link class="hover:text-indigo-500 text-md" href="/about-us">درباره ما </Link>
                        <Link class="hover:text-indigo-500 text-md" href="/contact-us">تماس با ما </Link>
                        <Link class="hover:text-indigo-500 text-md" :href="route('blogsPage')">وبلاگ</Link>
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
                <div class="sm:col-span-7">
                    <div class="sm:mx-9 mt-16 sm:mt-0">
                        <div class="flex relative container sm:w-1/2 mx-auto w-full rounded-lg border-gray-300 border focus:ring focus:ring-indigo-100 placeholder-gray-300">
                            <select v-model="searchForm.type_id"
                                    class="block w-1/4 right-0 py-2 px-6 bg-gray-100 border border-gray-300 bg-white rounded-r-lg shadow-sm focus:outline-none focus:ring-indigo-200 focus:border-indigo-200 sm:text-sm">
                                >
                                <option value="null" v-if="!isMobile()">همه آگهی ها</option>
                                <option v-for="(type,key) in types" :key="type.id" :value="type.id">{{type.title}}</option>
                            </select>
                            <input type="text"
                                   v-model="searchForm.input"
                                   placeholder="جستجو در همه آگهی ها"
                                   @keyup="search"
                                   class="border-none w-full rounded-l-lg sm:text-md  text-sm">
                            <span class="material-icons absolute left-0 h-full p-2 px-3 bg-green-400 text-white hover:bg-green-500 rounded-l-lg cursor-pointer"
                                  @click="search"
                            ><i>search</i></span>
                        </div>
                    </div>
                    <div class="mt-9 mx-2">
                        <div v-show="adsData.data.length===0" class="bg-yellow-300 text-yellow-800 py-2 px-6 rounded-lg text-center">
                            <h5 class="text-xl">آگهی جدیدی ثبت نشده است!</h5>
                        </div>
                        <div  class="grid sm:grid-cols-12 md:col-span-8 col-span-4 gap-6">
                            <div v-for="(item ,key) in adsData.data" :key="key" class="col-span-4 ">
                                <div class="rounded-lg shadow-md bg-white">
                                    <figure class="md:flex bg-white rounded-xl p-5 md:p-0" dir="rtl">
                                        <Link :href="`/advertising/${item.id}?title=${item.url}`" class="sm:w-1/3">
                                            <div class="relative border-2 border-white rounded-xl h-full  image" style="contain: content">
                                                <!--                                        <span class="text-white material-icons">verified</span>-->
                                                <div  v-if="item.is_vip===1" class="ribbon-wrapper-green"><div class="ribbon-green"> ویژه</div></div>
                                                <img v-if="item.image"
                                                     class="w-full h-full sm:h-full object-cover rounded-md  mx-auto my-auto"
                                                     :src="`${item.image}`"
                                                     :alt="item.title">
                                                <div v-else
                                                     class="w-full h-full bg-gray-100 flex absolute rounded-xl justify-center items-center"
                                                     :title="item.title"
                                                >
                                                    <span class="material-icons text-gray-300">camera_alt</span>
                                                </div>
                                            </div>
                                        </Link>
                                        <div class="md:p-4 text-center md:text-right space-y-4 sm:w-2/3">
                                            <blockquote>
                                                <Link :href="`/advertising/${item.id}?title=${item.url}`">
                                                    <h4 class="text-lg">{{textShorter(item.title,33)}}</h4>
                                                </Link>
                                            </blockquote>
                                            <figcaption class="font-medium">
                                                <div class="text-cyan-600">
                                                    <span class=" mx-2"><i class="material-icons text-sm text-gray-400">apartment</i>{{item.type.title}}</span>
                                                    <span><i class="material-icons text-sm text-gray-400">ballot</i>{{item.category.title}}</span>
                                                </div>
                                                <div v-if="item.properties" class="flex justify-center h-8 my-2">
                                                    <Tooltip v-for="(property,key2) in item.properties.property"
                                                             v-show="key2<6"
                                                             :tooltip-text="property.title">
                                                        <img :title="property.title"
                                                             :alt="property.title"
                                                             class="w-6 h-6 sm:mx-px sm:px-1 mx-1" :src="`${property.imageUrl}`" >
                                                    </Tooltip>
                                                </div>
                                                <div class="text-gray-500 mt-2 justify-between flex">
                                                    <div>{{item.human_date}}</div>
                                                    <div class="text-red-500" v-if="item.agreement_amount===1">توافقی</div>
                                                    <div class="text-red-500" v-else>{{replaceNumber(number_format(item.amount || 0))}} تومان  </div>
                                                </div>
                                            </figcaption>
                                        </div>
                                    </figure>
                                </div>
                            </div>
                            <pagination v-if="adsData.data"
                                        :totalRows="adsData.total"
                                        :urlsArray="pagination"
                                        :previousPageUrl="adsData.prev_page_url"
                                        :nextPageUrl="adsData.next_page_url"
                            >
                            </pagination>
                        </div>
                    </div>
                    <div v-if="bookmarked.length>0" class="sm:mx-16 sm:mt-12 mt-4">
                        <h3 class="text-xl text-indigo-600 text-center">آگهی‌های نشانه گذاری شده</h3>
                        <swiper
                            :slides-per-view="3"
                            :space-between="20"
                            :pagination='{"clickable": true}'
                            :navigation="true"
                            :autoplay='{"delay": 2500, "disableOnInteraction": false}'
                            :breakpoints='{"375": {"slidesPerView": 1,"spaceBetween": 20},
                        "640": {"slidesPerView": 1,"spaceBetween": 20},"768": {"slidesPerView": 2,
                        "spaceBetween": 40},"1024": {"slidesPerView": 3, "spaceBetween": 20}}'
                        >
                            <swiper-slide v-for="(item,key) in bookmarked" :key="key" >
                                <div class="rounded-lg shadow-md bg-white">
                                    <figure class="md:flex bg-white rounded-xl p-5 md:p-0" dir="rtl">
                                        <Link :href="`/advertising/${item.id}?title=${item.url}`" class="sm:w-1/3">
                                            <div class="relative border-2 border-white rounded-xl h-full image" style="contain: content">
                                                <!--                                        <span class="text-white material-icons">verified</span>-->
                                                <div  v-if="item.is_vip===1" class="ribbon-wrapper-green"><div class="ribbon-green"> ویژه</div></div>
                                                <img v-if="item.image"
                                                     class="w-full h-full sm:h-full object-cover rounded-md  mx-auto my-auto"
                                                     :src="`${item.image}`"
                                                     :alt="item.title">
                                                <div v-else
                                                     class="w-full h-full bg-gray-100 flex absolute rounded-xl justify-center items-center"
                                                     :title="item.title"
                                                >
                                                    <span class="material-icons text-gray-300">camera_alt</span>
                                                </div>
                                            </div>
                                        </Link>
                                        <div class="md:p-4 text-center md:text-right space-y-4 sm:w-2/3">
                                            <blockquote>
                                                <Link :href="`/advertising/${item.id}?title=${item.url}`">
                                                    <h4 class="text-lg">{{textShorter(item.title,33)}}</h4>
                                                </Link>
                                            </blockquote>
                                            <figcaption class="font-medium">
                                                <div class="text-cyan-600">
                                                    <span class=" mx-2"><i class="material-icons text-sm text-gray-400">apartment</i>{{item.type.title}}</span>
                                                    <span><i class="material-icons text-sm text-gray-400">ballot</i>{{item.category.title}}</span>
                                                </div>
                                                <div v-if="item.properties" class="flex justify-center h-8 my-2">
                                                    <img v-for="(property,key2) in item.properties.property"
                                                         v-show="key2<6"
                                                         :title="property.title"
                                                         :alt="property.title"
                                                         class="w-6 h-6 sm:mx-px sm:px-1 mx-1" :src="`${property.imageUrl}`" >
                                                </div>
                                                <div class="text-gray-500 mt-2 justify-between flex">
                                                    <div>{{item.human_date}}</div>
                                                    <div class="text-red-500" v-if="item.agreement_amount===1">توافقی</div>
                                                    <div class="text-red-500" v-else>{{replaceNumber(number_format(item.amount || 0))}} تومان  </div>
                                                </div>
                                            </figcaption>
                                        </div>
                                    </figure>
                                </div>
                            </swiper-slide>
                        </swiper>
                    </div>
                    <div class="text-center place-items-center mt-12 sm:mx-5 mx-2 sm:mt-20 mx-2 sm:mx-auto max-w-screen-xl relative">
                        <div class="px-2 py-2 bg-green-500 text-white border w-64 rounded-full text-xl mx-auto flex justify-center mt-3 absolute z-10 -top-8 inset-x-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28.845" height="28.845" viewBox="0 0 28.845 28.845"><path d="M14.423,0A14.423,14.423,0,1,0,28.845,14.423,14.423,14.423,0,0,0,14.423,0Zm0,25.239A10.817,10.817,0,1,1,25.239,14.423,10.817,10.817,0,0,1,14.423,25.239Z" transform="translate(0 0)" fill="#fff"/><circle cx="1.803" cy="1.803" r="1.803" transform="translate(12.626 19.23)" fill="#fff"/><path d="M13.766,5a5.108,5.108,0,0,0-6.009,5.025,1.8,1.8,0,1,0,3.606,0,1.5,1.5,0,1,1,2.22,1.322,3.994,3.994,0,0,0-2.449,3.8,1.8,1.8,0,0,0,3.606,0,1.531,1.531,0,0,1,.019-.262,2.226,2.226,0,0,1,.566-.376A5.106,5.106,0,0,0,13.771,5.01Z" transform="translate(1.566 0.993)" fill="#fff"/></svg>
                            <span class="text-xl px-1 font-bold">پرسش های متداول</span>
                        </div>
                        <div class="rounded-2xl shadow-xl bg-white sm:p-9 p-2 pt-9  border mt-10 max-w-screen-xl">
                            <div v-for="(item,key) in $page.props.faqList" v-show="key < 4 || showFaq"
                                 :class="{'transition-all duration-700 ease-in-out h-max': faqIndex===item.id  }"
                                 class="sm:mt-5 mt-3">
                                <div @click="faqIndex===item.id ? faqIndex=null : faqIndex=item.id"
                                     :class="{'border border-yellow-400 transition duration-500 ease-in-out': faqIndex===item.id  }"
                                     class="border border-gray-300 cursor-pointer rounded-full p-1 justify-between flex">
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32.14" height="32.14" viewBox="0 0 32.14 32.14"><path d="M16.07,0A16.07,16.07,0,1,0,32.14,16.07,16.07,16.07,0,0,0,16.07,0Zm0,26.783a1.339,1.339,0,1,1,1.339-1.339A1.339,1.339,0,0,1,16.07,26.783Zm2.585-10.036a2.654,2.654,0,0,0-1.245,2.345v1a1.339,1.339,0,0,1-2.678,0v-1a5.3,5.3,0,0,1,2.63-4.687A2.678,2.678,0,0,0,18.7,11.56a2.71,2.71,0,0,0-2.143-2.136,2.678,2.678,0,0,0-3.166,2.629,1.339,1.339,0,0,1-2.678,0,5.357,5.357,0,1,1,7.941,4.694Z" fill="#022c52"/></svg>
                                        <p class="ml-3 break-words text-justify px-2">{{item.title}}</p>
                                    </div>
                                    <div class="sm:mr-4 transition duration-500 self-center">
                                        <svg :class="{'transform rotate-180' : faqIndex===item.id}" class="mx-1 transaction duration-500" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"><g transform="translate(-2827 48)"><g transform="translate(2827 -48)" fill="none"><path d="M10,0A10,10,0,1,1,0,10,10,10,0,0,1,10,0Z" stroke="none"/><path d="M 10 1.5 C 5.313079833984375 1.5 1.5 5.313079833984375 1.5 10 C 1.5 14.68692016601562 5.313079833984375 18.5 10 18.5 C 14.68692016601562 18.5 18.5 14.68692016601562 18.5 10 C 18.5 5.313079833984375 14.68692016601562 1.5 10 1.5 M 10 0 C 15.52285003662109 0 20 4.477149963378906 20 10 C 20 15.52285003662109 15.52285003662109 20 10 20 C 4.477149963378906 20 0 15.52285003662109 0 10 C 0 4.477149963378906 4.477149963378906 0 10 0 Z" stroke="none" fill="#64c5e1"/></g><path d="M16.271,8.155a.822.822,0,0,0-1.163,0l-3.771,3.771a.84.84,0,0,1-1.163,0L6.4,8.155A.822.822,0,1,0,5.241,9.318l3.77,3.771a2.467,2.467,0,0,0,3.489,0l3.771-3.771a.822.822,0,0,0,0-1.163Z" transform="translate(2826.111 -48.514)" fill="#64c5e1"/></g></svg>
                                    </div>
                                </div>
                                <div v-show="faqIndex===item.id"
                                     class="sm:p-5 p-2 mt-2 border border-gray-300 sm:mx-4 rounded-lg">
                                    <p class="ml-3 break-words text-justify" v-html="item.body"></p>
                                </div>
                            </div>
                            <div v-if="$page.props.faqList.length>4">
                                <div class="grid grid-flow-row leading-3 justify-center py-2">
                                    <!--                            <div class=" animate-bounce"><span class="material-icons transition duration-500" :class="{'transform rotate-180':showFaq}">keyboard_arrow_down</span></div>-->
                                    <!--                            <div class=" animate-bounce"><span class="material-icons transition duration-500" :class="{'transform rotate-180':showFaq}">keyboard_arrow_down</span></div>-->
                                    <!--                            <div class=" animate-bounce"><span class="material-icons transition duration-500" :class="{'transform rotate-180':showFaq}">keyboard_arrow_down</span></div>-->
                                    <img :class="{'transform rotate-180':showFaq}" loading="lazy" alt="animation" width="17" height="27" src="/images/arrow.gif" >
                                </div>
                                <div class="flex items-center">
                                    <div class="bg-gray-300 opacity-25 h-px w-11/12"></div>
                                    <div class="px-2 flex-none py-3">
                                        <button @click="showFaq=!showFaq" class="bg-yellow-300 hover:bg-yellow-400 px-3 py-2 rounded-full shadow-lg hover:shadow-2xl transition ease-in-out duration-500 text-black text-lg font-bold">پرسش های بیشتر</button>
                                    </div>
                                    <div class="bg-gray-300 opacity-25 h-px w-11/12"></div>
                                </div>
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
import { Link } from '@inertiajs/inertia-vue3'
import Toggle from '@vueform/toggle'
import Multiselect from '@vueform/multiselect'
import myMixin from "../../myMixin";
import { Swiper, SwiperSlide } from 'swiper/vue';

// Import Swiper styles
import 'swiper/css';
import Tooltip from "../Dashboard/Components/Tooltip";
import Pagination from "../Dashboard/Components/Pagination";
export default {
    name: "Index",
    components: {
        Pagination,
        Tooltip, FrontMainLayout,Link,Multiselect,Toggle,Swiper,
    SwiperSlide,},
    mixins:[myMixin],
    props:{
        categories:Array,
        provinces:Array,
        types:Array,
        ads:Array,
        pagination:Array,
    },
    data(){
        return{
            adsData:this.ads,
            showFaq:false,
            faqIndex:null,
            filterForm:this.$inertia.form({
                '_method':'POST',
                province_id:new Array(),
                instantaneous:false,
                isVip:false,
                category_id:null,
                type_id:new Array()
            }, {
                bag: 'filterForm',
                resetOnSuccess: false
            }),
            searchForm:this.$inertia.form({
                input:'',
                type_id:null,
            }, {
                bag: 'searchForm',
                resetOnSuccess: false
            }),
            bookmarked:[],
        }
    },
    watch:{

    },
    mounted() {
        if (this.$page.props.user)
        {
            this.getBookmarked()
        }
    },
    methods:{
        getBookmarked(){
          axios.get(route('user.getBookmarkedAds')).then(response=>{
              this.bookmarked=response.data
          })
        },
        submitFilterForm(){
            let url= this.getCurrentPatch().split('/')
            url.length>4 ? this.filterForm.category_id=decodeURIComponent(url[url.length-1]) : ''
            axios.post(route('filterAds'),this.filterForm).then(response=>{
                this.adsData=response.data
            })
        },
        getProvinceList(){
            let object=[]
            for (let i of this.provinces){
                object.push({'value':i.id,'label':i.Title})
            }
            return object
        },
        getTypesList(){
            let object=[]
            for (let i of this.types){
                object.push({'value':i.id,'label':i.title})
            }
            return object
        },
        search(){
           if (this.searchForm.input.toString().length>3)
           {
               axios.post(route('search'),this.searchForm).then(response=>{
                   this.adsData=response.data
               })
           }
        }
    }
}
</script>

<style >
@import "@vueform/multiselect/themes/default.css";
@import "@vueform/toggle/themes/default.css";
.cedarmaps-logo{
    display: none !important;
}
input:checked ~ .dot {
    transform: translateX(100%);
    background-color: #48bb78;
}
.multiselect-multiple-label, .multiselect-placeholder, .multiselect-single-label{
    left: unset !important;
    right: 10px;
}
.wrapper {
    margin: 50px auto;
    width: 280px;
    height: 370px;
    background: white;
    border-radius: 10px;
    -webkit-box-shadow: 0px 0px 8px rgba(0,0,0,0.3);
    -moz-box-shadow:    0px 0px 8px rgba(0,0,0,0.3);
    box-shadow:         0px 0px 8px rgba(0,0,0,0.3);
    position: relative;
    z-index: 90;
}

.ribbon-wrapper-green {
    width: 121px;
    height: 102px;
    overflow: hidden;
    position: absolute;
    top: -3px;
    right: -2px;
}

.ribbon-green {
    backdrop-filter: blur(10px) saturate(185%);
    color: white;
    font: bold 15px IRANSans;
    text-align: center;
    text-shadow: rgba(255,255,255,0.5) 0px 1px 0px;
    -webkit-transform: rotate(45deg);
    -moz-transform:    rotate(45deg);
    -ms-transform:     rotate(45deg);
    -o-transform:      rotate(45deg);
    position: relative;
    padding: 7px 0;
    left: 30px;
    top: 12px;
    width: 117px;
    background-color: #7af9ada8;
    background-image: -webkit-gradient(linear, left top, left bottom, from(#BFDC7A), to(#8EBF45));
    background-image: -webkit-linear-gradient(top, #BFDC7A, #8EBF45);
    background-image:    -moz-linear-gradient(top, #BFDC7A, #8EBF45);
    background-image:     -ms-linear-gradient(top, #BFDC7A, #8EBF45);
    background-image:      -o-linear-gradient(top, #BFDC7A, #8EBF45);
    color: #6a6340;
    -webkit-box-shadow: 0px 0px 3px rgba(0,0,0,0.3);
    -moz-box-shadow:    0px 0px 3px rgba(0,0,0,0.3);
    box-shadow:         0px 0px 3px rgba(0,0,0,0.3);
}
.ribbon-green:before, .ribbon-green:after {
    content: "";
    border-top:   3px solid #6e8900;
    border-left:  3px solid transparent;
    border-right: 3px solid transparent;
    position:absolute;
    bottom: -3px;
}

.ribbon-green:before {
    left: 0;
}
.ribbon-green:after {
    right: 0;
}
@media (max-width: 760px) {
    .image{
        height: 260px !important;
    }
}
@media (min-width: 760px) {
    .image{
        height: 11rem !important;
    }
}
</style>
