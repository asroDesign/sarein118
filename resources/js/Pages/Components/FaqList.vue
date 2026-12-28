<template>
    <div class="p-y3 sm:px-6 sm:mt-12">
        <h2 class="text-2xl sgk_color font-bold my-3">جستجو در پرسش های متداول</h2>
        <p>پرسش خود را در کادر زیر تایپ کنید</p>
        <div class="sm:mx-4">
            <div class="relative">
                <input type="text"
                       ref="search"
                       id="search"
                       placeholder="تایپ کنید"
                       v-model="search"
                       class=" focus:ring-indigo-500 mx-auto focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-full border shadow-xl">
                <span class="material-icons absolute left-3 top-2 cursor-pointer" @click="searchSubmit">search</span>
            </div>
        </div>
        <div v-for="(item,key) in faqList" v-show="key < 4 || showFaq" class="sm:mt-5 mt-3">
            <div @click="faqIndex===item.id ? faqIndex=null : faqIndex=item.id"
                 :class="{'border border-yellow-400': faqIndex===item.id  }"
                 class="border border-gray-300 bg-white cursor-pointer rounded-full p-1 justify-between flex">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32.14" height="32.14" viewBox="0 0 32.14 32.14"><path d="M16.07,0A16.07,16.07,0,1,0,32.14,16.07,16.07,16.07,0,0,0,16.07,0Zm0,26.783a1.339,1.339,0,1,1,1.339-1.339A1.339,1.339,0,0,1,16.07,26.783Zm2.585-10.036a2.654,2.654,0,0,0-1.245,2.345v1a1.339,1.339,0,0,1-2.678,0v-1a5.3,5.3,0,0,1,2.63-4.687A2.678,2.678,0,0,0,18.7,11.56a2.71,2.71,0,0,0-2.143-2.136,2.678,2.678,0,0,0-3.166,2.629,1.339,1.339,0,0,1-2.678,0,5.357,5.357,0,1,1,7.941,4.694Z" fill="#022c52"/></svg>
                    <p class="ml-3 break-words text-justify px-2">{{item.title}}</p>
                </div>
                <div class="sm:mr-4 transition duration-500 self-center">
                    <svg :class="{'transform rotate-180' : faqIndex===item.id}" class="mx-1 transaction duration-500" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"><g transform="translate(-2827 48)"><g transform="translate(2827 -48)" fill="none"><path d="M10,0A10,10,0,1,1,0,10,10,10,0,0,1,10,0Z" stroke="none"/><path d="M 10 1.5 C 5.313079833984375 1.5 1.5 5.313079833984375 1.5 10 C 1.5 14.68692016601562 5.313079833984375 18.5 10 18.5 C 14.68692016601562 18.5 18.5 14.68692016601562 18.5 10 C 18.5 5.313079833984375 14.68692016601562 1.5 10 1.5 M 10 0 C 15.52285003662109 0 20 4.477149963378906 20 10 C 20 15.52285003662109 15.52285003662109 20 10 20 C 4.477149963378906 20 0 15.52285003662109 0 10 C 0 4.477149963378906 4.477149963378906 0 10 0 Z" stroke="none" fill="#64c5e1"/></g><path d="M16.271,8.155a.822.822,0,0,0-1.163,0l-3.771,3.771a.84.84,0,0,1-1.163,0L6.4,8.155A.822.822,0,1,0,5.241,9.318l3.77,3.771a2.467,2.467,0,0,0,3.489,0l3.771-3.771a.822.822,0,0,0,0-1.163Z" transform="translate(2826.111 -48.514)" fill="#64c5e1"/></g></svg>
                </div>
            </div>
            <div v-show="faqIndex===item.id"
                 class="sm:p-5 p-2 mt-2 border border-gray-300 sm:mx-4 rounded-lg transition duration-500 ">
                <p class="ml-3 break-words text-justify" v-html="item.body"></p>
            </div>
        </div>
        <div v-if="faqList.length>4">
            <div class="grid grid-flow-row leading-3 justify-center py-2">
<!--                <div class=" animate-bounce"><span class="material-icons transition duration-500" :class="{'transform rotate-180':showFaq}">keyboard_arrow_down</span></div>-->
<!--                <div class=" animate-bounce"><span class="material-icons transition duration-500" :class="{'transform rotate-180':showFaq}">keyboard_arrow_down</span></div>-->
<!--                <div class=" animate-bounce"><span class="material-icons transition duration-500" :class="{'transform rotate-180':showFaq}">keyboard_arrow_down</span></div>-->
                <img :class="{'transform rotate-180':showFaq}" src="/images/arrow.gif">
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
</template>

<script>
export default {
    name: "FaqList",
    data(){
        return{
            search:'',
            faqList:this.$page.props.faqList,
            showFaq:false,
            faqIndex:null,
        }
    },
    watch:{
        search(val){
            this.faqList=this.$page.props.faqList.filter(item=>item.title.includes(val) || item.body.includes(val))
        }
    },
    methods:{
        searchSubmit(){
            this.faqList=this.$page.props.faqList.filter(item=>item.includes(this.search))
        }
    }
}
</script>

<style scoped>

</style>
