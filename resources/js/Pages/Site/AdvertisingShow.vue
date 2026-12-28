<template>
    <front-main-layout>
        <template #content>
            <InertiaHead>
                <title>{{advertising.title}}</title>
                <meta name="description" :content="`${advertising.description}`" />
                <meta name="keywords" :content="`${advertising.keyword}`" />
                <meta property="og:title" :content="`${advertising.title}`" />
                <meta property="og:description" :content="`${advertising.description}`" />
                <meta name="twitter:title" :content="`${advertising.title}`">
                <meta property="og:type" content="article" />
                <meta property="article:published_time" :content="`${new Date(advertising.created_at).toDateString()}`" />
                <meta property="article:modified_time" :content="`${new Date(advertising.updated_at).toDateString()}`" />
                <meta property="article:author" :content="`${advertising.user ? advertising.user.fullName : 'املاک مسعود'}`" />
                <meta property="article:tag" :content="`${advertising.keyword}`" />
                <meta property="og:title" :content="`${advertising.title}`" />
                <meta property="og:description" :content="`${advertising.description}`" />
                <link rel="canonical" href="/"/>
            </InertiaHead>
            <div class="container container-lg mx-auto mt-16">
                <div class="flex items-center bg-white px-3 py-1 sm:mx-16">
                    <Link class="mx-1 text-indigo-500 flex" href="/"><span class="material-icons text-base">home</span><p class=" self-center">خانه</p></Link>
                    /
                    <Link class="mx-1 hover:text-indigo-500" :href="`/location/${advertising.province.Url}/${advertising.category.url}`">{{advertising.category.title}}</Link>
                    /
                    <span class="mx-1">{{advertising.title}}</span>
                </div>
                <div class="grid grid-cols-6 gap-6 mt-4 sm:mx-16">
                    <div class="sm:col-span-3 col-span-6 p-3 bg-white rounded-lg shadow-md">
                        <div class="flex justify-around">
                            <div>
                                <h1 class="text-xl">{{advertising.title}} <span class="material-icons text-green-600 mx-3">verified</span></h1>
                            </div>
                            <div class="text-red-500 text-lg" v-if="advertising.agreement_amount===1">توافقی</div>
                            <div class="text-red-500 text-lg" v-else>{{replaceNumber(number_format(advertising.amount || 0))}} تومان  </div>
                        </div>
                       <div class="flex mt-2">
                           <span class="text-gray-500">{{advertising.human_date}} در </span>
                           <span class="text-gray-500">{{advertising.province.title+' '}} | </span>
                           <span class="text-gray-500">{{advertising.category.title}}</span>
                           <span class="text-gray-500"> به صورت {{advertising.type.title}} </span>
                       </div>
                        <div class="flex sm:mt-3 justify-around w-2/3 mx-auto">
                            <div class="flex items-center">
                                <a :href="advertising.show_info==1 ? `tel:${advertising.user.mobile}` : '#'"
                                   class="bg-indigo-300 items-center flex hover:text-white rounded-lg mx-2 text-indigo-800 px-4 p-2 border-indigo-400 border hover:bg-indigo-600 hover:shadow-xl transition duration-500 ease-in-out">
                                   <span class="material-icons text-basic">add_ic_call</span>
                                    <p>تماس</p>
                                </a>
                                <a target="_blank" :href="advertising.show_info==1 ? `https://api.whatsapp.com/send?phone=${advertising.user.mobile}&text=%D8%B3%D9%84%D8%A7%D9%85` : '#'"
                                   class="bg-green-200 items-center flex hover:text-white rounded-lg mx-2 text-green-700 px-4 p-2 border-green-400 border hover:bg-green-600 hover:shadow-xl transition duration-500 ease-in-out">
                                    <span class="material-icons text-basic">whatsapp</span>
                                    <p>واتس‌آپ</p>
                                </a>
                            </div>
                            <div class="self-center">
                                <span class="cursor-pointer hover:text-indigo-400 mx-2" @click="bookmark()">
                                    <i v-if="advertising.bookmark" class="material-icons">bookmark</i>
                                    <i v-else class="material-icons">bookmark_border</i>
                                </span>
                                <span class="cursor-pointer hover:text-indigo-400 mx-2 share_ads"><i class="material-icons">share</i></span>
                            </div>
                        </div>
                        <ShareLink :ads="advertising"/>
                        <div class="mt-3 justify-around sm:w-2/3 sm:mt-6">
                            <div class="justify-between flex">
                                <div class="text-lg">نوع آگهی </div>
                                <div class="text-gray-600">{{advertising.type.title}}</div>
                            </div>
                            <hr class="my-4">
                            <div class="justify-between flex">
                                <div class="text-lg">محل </div>
                                <div class="text-gray-600">{{advertising.province.title}}</div>
                            </div>
                            <hr class="my-4">
                            <div class="text-lg">توضیحات </div>
                            <p class="text-basic mt-3" v-html="advertising.description"></p>

                            <hr class="my-4">
                        </div>
                    </div>
                    <div class="col-span-6 sm:col-span-3 p-2 bg-white rounded-lg shadow-md">
<!--                        <div v-html="gallery"></div>-->
                        <div class="container ">
                            <div id="example3" class="slider-pro">
                                <div class="sp-slides">
                                    <div v-for="image in gallery" class="sp-slide">
                                        <img class="sp-image " style=" border-radius: 10px !important;" :src="image['large']" :alt="advertising.title"/>
                                    </div>
                                </div>

                                <div class="sp-thumbnails">
                                    <img v-for="(image,k) in gallery" class="sp-thumbnail" :src="image['thumb']" :alt="advertising.title+' number='+k"/>
                                </div>
                            </div>
<!--                            <swiper :style="{'&#45;&#45;swiper-navigation-color': '#fff','&#45;&#45;swiper-pagination-color': '#fff' }"-->
<!--                                    :loop="true"-->
<!--                                    :spaceBetween="10"-->
<!--                                    :navigation="true"-->
<!--                                    :thumbs="{ swiper: thumbsSwiper }"-->
<!--                                    class="mySwiper2">-->
<!--                                <swiper-slide v-for="(image,key) in gallery" :key="key">-->
<!--                                    <a :href="`${image['large']}`" target="_blank">-->
<!--                                        <img :src="`${image['large']}`" class="w-full" :width="getImageDimensions(image.image)"-->
<!--                                             :alt="advertising.title+key" />-->
<!--                                    </a>-->
<!--                                </swiper-slide>-->
<!--                            </swiper>-->
<!--                            <swiper @swiper="setThumbsSwiper"-->
<!--                                    :loop="true"-->
<!--                                    :spaceBetween="10"-->
<!--                                    :slidesPerView="5"-->
<!--                                    :freeMode="true"-->
<!--                                    :watchSlidesProgress="true"-->
<!--                                    class="mySwiper sm:h-20 h-10 p-2 mt-2">-->
<!--                                <swiper-slide v-for="(image,key) in gallery" :key="key" style="height: 80px;content-visibility:auto">-->
<!--                                    <img :src="`${image['thumb']}`" @click="swiper_key=key"-->
<!--                                         :alt="advertising.title+key"/>-->
<!--                                </swiper-slide>-->
<!--                            </swiper>-->


                            <!-- Full-width images with number text -->
<!--                            <div class="mySlides w-96 h-96">-->
<!--                                <div class="numbertext">1 / 6</div>-->
<!--                                <img class="w-96 mx-auto" id="image" :src="`/ads/${advertising.image_url}`" :alt="advertising.title">-->
<!--                            </div>-->
<!--                            &lt;!&ndash; Thumbnail images &ndash;&gt;-->
<!--                            <div class="row">-->
<!--                                <div v-for="(image,key) in advertising.gallery" v-show="key<6" class="column mt-2 rounded-md overscroll-x-auto" :class="imageSelected===key ? 'border border-indigo-200 shadow-md' : ''">-->
<!--                                    <img class="demo cursor" :src="`/ads/${image.image_url}`" style="width:100%" @click="currentSlide(key)" :alt="advertising.title+key">-->
<!--                                </div>-->
<!--                            </div>-->

                        </div>
                    </div>
                    <div class="rounded-md bg-white shadow-md mt-4 col-span-6 sm:col-span-4">
                        <div v-if="advertising.properties" class="p-4">
                            <h4 class="text-lg">امکانات</h4>
                            <div class="w-full flex flex-wrap">
                                <div v-for="(property,key) in advertising.properties.property"
                                     class="w-64 flex items-center">
                                    <Tooltip :tooltip-text="property.title">
                                        <img class="w-6 h-6 mx-2 p-2"
                                             :src="`${property.imageUrl}`"
                                             :key="key"
                                             :title="property.title"
                                             :alt="property.title"
                                        >
                                    </Tooltip>
                                    <p>{{property.title}}</p>
                                </div>
                            </div>
                        </div>
                        <div v-if="advertising.info.length>0" class="p-4">
                            <h4 class="text-lg">جزئیات</h4>
                            <div class="w-full flex flex-wrap mt-3">
                                <div v-for="(info,key) in advertising.info"
                                     class="w-64 flex items-center">
                                    <p>  {{info.name}} : </p>
                                    <p v-if="info.key==='frist_parametrs'"
                                       v-for="(item,k) in JSON.parse(info.value)"
                                       >{{item+' ' }} <span v-if="k<JSON.parse(info.value).length-1"> - </span> </p>
                                    <p v-else>{{JSON.parse(info.value)[0]}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div  class="rounded-md bg-white shadow-md mt-4 col-span-6 sm:col-span-2">
                        <div class="p-4">
                            <h4 class="text-lg mb-4">آدرس</h4>
                            <div class="w-full">
                                <div id='map1' style='width: 100%; height: 300px;'></div>
                                <div class="flex items-center  mt-2">
                                    <span class="material-icons text-gray-400">location_on</span>
                                    <span>{{advertising.address}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sm:mx-16 sm:mt-12 mt-4">
                    <h3 class="text-xl my-3 text-indigo-600 text-center">آگهی‌های مشابه</h3>
                    <swiper
                        class="sss"
                        :space-between="20"
                        :pagination='{"clickable": true}'
                        :navigation="true"
                        :autoplay='{"delay": 2500, "disableOnInteraction": false}'
                        :breakpoints='{"375": {"slidesPerView": 1,"spaceBetween": 20},
                        "640": {"slidesPerView": 1,"spaceBetween": 20},"768": {"slidesPerView": 2,
                        "spaceBetween": 40},"1024": {"slidesPerView": 3, "spaceBetween": 20}}'
                    >
                        <swiper-slide v-for="(item,key) in similar" :key="key" >
                            <div class="rounded-lg shadow-md bg-white">
                                <figure class="md:flex bg-white rounded-xl p-5 md:p-0" dir="rtl">
                                    <Link :href="`/advertising/${item.id}?title=${item.url}`" class="sm:w-1/3">
                                        <div class="relative border-2 border-white rounded-xl h-full md:h-56 image" style="contain: content">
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
                                                     :alt="property.title"
                                                     :title="property.title"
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

            </div>
        </template>

    </front-main-layout>
</template>

<script>
import FrontMainLayout from "../../Layouts/FrontMainLayout";
import { Link,InertiaHead } from '@inertiajs/inertia-vue3'
import myMixin from "../../myMixin";
import Button from "../../Jetstream/Button";
import Tooltip from "../Dashboard/Components/Tooltip";
import { Swiper, SwiperSlide } from 'swiper/vue';
import SwiperCore, {
    FreeMode,Navigation,Thumbs
} from 'swiper';

// Import Swiper styles
import 'swiper/css';

import "swiper/css/navigation"
import "swiper/css/thumbs"
import ShareLink from "./components/ShareLink";
var slideIndex = 1;
SwiperCore.use([FreeMode,Navigation,Thumbs]);

export default {
    name: "AdvertisingShow",
    components: {
        ShareLink, Button, FrontMainLayout,Link ,Swiper,
        SwiperSlide,Tooltip,InertiaHead},
    mixins:[myMixin],
    props:{
        advertising:Object,
        similar:Array,
        gallery:Array
    },
    data(){
        return{
            thumbsSwiper: null,
            lat:this.advertising.lat || '38.2282832',
            lng:this.advertising.lng || '48.3030281',
            imageSelected:null,
            swiper_key:0,
            swiperOptions: {
                rtl:true,
                navButtons: false,
                responsive: [
                    {
                        breakpoint: 600,
                        settings: {
                            dots: false
                        }
                    },
                    {
                        breakpoint: 900,
                        settings: {
                            navButtons: true,
                            dots: true,
                            infinite: false,
                        }
                    }
                ]
            },
        }
    },
    created() {
        let css=document.createElement('link')
        css.setAttribute('href','https://api.cedarmaps.com/cedarmaps.js/v1.8.0/cedarmaps.css')
        css.setAttribute('rel','stylesheet')
        document.head.appendChild(css)
        let script=document.createElement('script')
        script.setAttribute('src','https://api.cedarmaps.com/cedarmaps.js/v1.8.0/cedarmaps.js')
        document.head.appendChild(script)
    },
    mounted() {
       setTimeout(()=>{
           let marker=null
           L.cedarmaps.accessToken = "196066ad375f95ed4c14b7eaaa2f7457af233d76"; // See the note below on how to get an access token
           var tileJSONUrl = 'https://api.cedarmaps.com/v1/tiles/cedarmaps.streets.json?access_token=' + L.cedarmaps.accessToken;
           var map = L.cedarmaps.map('map1', tileJSONUrl, {
               scrollWheelZoom: true
           }).setView([this.lat, this.lng], 15);
           marker=L.marker([this.lat,this.lng]).addTo(map);
       },3000)
        $( document ).ready(function( $ ) {
            $( '#example3' ).sliderPro({
                width: 960,
                height: 500,
                fade: true,
                arrows: true,
                buttons: false,
                fullScreen: true,
                shuffle: true,
                smallSize: 500,
                mediumSize: 1000,
                largeSize: 3000,
                thumbnailArrows: true,
                autoplay: false
            });
        });
        this.showSlides(slideIndex);

    },
    methods:{
        setJsHeader(src){
            const js=document.createElement('script')
            js.setAttribute('src',src)
            js.setAttribute('type','text/javascript')
            document.head.appendChild(js)
        },
        setThumbsSwiper(swiper) {
            console.log(swiper)
            this.thumbsSwiper = swiper;
        },
        plusSlides(n) {
            this.showSlides(slideIndex += n);
        },
        currentSlide(n) {
            this.showSlides(slideIndex = n);
        },
        showSlides(n) {
            this.imageSelected=n
            var i;
            var slides = document.getElementsByClassName("mySlides");
            var dots = document.getElementsByClassName("demo");
            var image = document.getElementById("image");
            if (n > slides.length) {slideIndex = 1}
            if (n < 1) {slideIndex = slides.length}
            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }
            // if (this.advertising.gallery[n].image_url){
            //     image.src=`/ads/${this.advertising.gallery[n].image_url}`
            // }

            // for (i = 0; i < dots.length; i++) {
            //     dots[i].className = dots[i].className.replace(" active", "");
            // }
            // slides[slideIndex-1].style.display = "block";
            // dots[slideIndex-1].className += " active";
        },
        bookmark(){
            console.log('ok')
            this.$inertia.get(route('user.bookmark',{id:this.advertising.id}))
        }
    }
}
</script>

<style >
.container {
    position: relative;
}

/* Hide the images by default */
.mySlides {
    display: none;
}

/* Add a pointer when hovering over the thumbnail images */
.cursor {
    cursor: pointer;
}

/* Next & previous buttons */
.prev,
.next {
    cursor: pointer;
    position: absolute;
    top: 40%;
    width: auto;
    padding: 16px;
    margin-top: -50px;
    color: white;
    font-weight: bold;
    font-size: 20px;
    border-radius: 0 3px 3px 0;
    user-select: none;
    -webkit-user-select: none;
}

/* Position the "next button" to the right */
.next {
    right: 0;
    border-radius: 3px 0 0 3px;
}

/* On hover, add a black background color with a little bit see-through */
.prev:hover,
.next:hover {
    background-color: rgba(0, 0, 0, 0.8);
}

/* Number text (1/3 etc) */
.numbertext {
    color: #f2f2f2;
    font-size: 12px;
    padding: 8px 12px;
    position: absolute;
    top: 0;
}

/* Container for image text */
.caption-container {
    text-align: center;
    background-color: #222;
    padding: 2px 16px;
    color: white;
}

.row:after {
    content: "";
    display: table;
    clear: both;
}

/* Six columns side by side */
.column {
    float: left;
    width: 16.66%;
}

/* Add a transparency effect for thumnbail images */
.demo {
    opacity: 0.6;
}

.active,
.demo:hover {
    opacity: 1;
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

.swiper-wrapper{
    height: 24rem !important;
}
@media (max-width: 760px) {
    .swiper-wrapper{
        height: 260px !important;
        margin-bottom: 12rem !important;
    }
    .image{
        height: 260px !important;
    }
}

@media (min-width: 760px) {
    .image{
        height: 11rem !important;
    }
}
.sss .swiper-wrapper{
    height: unset !important;
}
.mySwiper2 .swiper-slide{
    height: 410px;
    contain: content;
}
</style>

