<template>
    <div class="p-4 sm:mt-6 mt-4" dir="rtl">
      <div class="justify-around flex flex-wrap items-center">
        <div class="flex sm:w-1/5 justify-around">
          <Link class="mx-2" href="/about-us">درباره ما </Link>
            <Link class="mx-2" href="/contact-us">تماس با ما </Link>
            <Link class="mx-2" :href="route('blogsPage')">وبلاگ</Link>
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
</template>

<script>
import { Link } from '@inertiajs/inertia-vue3'
export default {
    name: "Footer",
  components:{Link},
}
</script>

<style scoped>

</style>
