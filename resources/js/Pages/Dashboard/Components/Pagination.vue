<template>
    <div >
        <ul class="flex justify-self-center justify-center pl-0 list-none rounded my-4 overflow-auto">
            <Link v-if="previousPageUrl"
                  :href="previousPageUrl">
                <li
                    class="relative block py-2 px-3 flex justify-center items-center leading-tight text-blue-700 ml-0 rounded-l hover:bg-gray-200 h-10"
                >
                    قبلی
                </li>
            </Link>
<!--          v-if="eachUrlArray.type === 'URLS'"  -->
            <Link v-for="eachUrlArray in urlsArray"
                         :href="get_url_param_single('page',eachUrlArray.pageNumber)"
                         :key="eachUrlArray.indexKey">
                <li class="relative block py-2 px-3 text-xl mx-1 justify-center flex items-center rounded-full w-10 h-10 leading-tight bg-white border border-gray-300 text-blue-700 hover:bg-gray-200"
                    :class="eachUrlArray.isCurrentPage === true ? 'bg-indigo-100 text-indigo-700': 'hover:shadow-xl hover:bg-indigo-100 hover:text-indigo-700 transition ease-in-out duration-300 transform hover:-translate-y-1 hover:scale-110' ">
                    <span>{{replaceNumber(eachUrlArray.pageNumber)}}</span>
                </li>
            </Link>
            <Link v-if="nextPageUrl"
                  :href="nextPageUrl"
                  class="page-link">
                <li
                    class="relative block py-2 px-3 flex justify-center items-center leading-tight text-blue-700 rounded-r hover:bg-gray-200 h-10"
                >
                    بعدی
                </li>
            </Link>
        </ul>
        <div v-if="getPathUrl().indexOf('dashboard')>-1" class="text-left my-1">
          <span class="bg-gray-200 m-3 p-3 rounded">
                تعداد پرونده ها: {{totalRows}}
          </span>
        </div>
    </div>
</template>

<script>
import { Link } from '@inertiajs/inertia-vue3'
import myMixin from "../../../myMixin";
    export default {
    components:{Link},
        name: "Pagination",
        props: ['urlsArray', 'previousPageUrl', 'nextPageUrl', 'totalRows'],
        mixins:[myMixin],
    }
</script>

<style scoped>

</style>
