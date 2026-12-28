<template>
    <user-panel>
        <template #content>
            <div class="mt-4 col-span-8" :class="{'mb-9':isMobile()}">
                <div class="text-center pb-12">
                    <h1 class="text-2xl sgk_color font-bold pb-3">بسته های عضویت</h1>
                    <p>برای استفاده از خدمات جستجو یکی از بسته های زیر را انتخاب نمایید</p>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-6 gap-6">
                    <div v-for="item in packages" :id="`package_${item.id}`"
                         class="col-span-2 w-max mx-auto rounded-2xl sm:p-9 p-6 shadow-xl hover:shadow-2xl transform hover:translate-y-1 duration-300 hover:scale-100"
                          :class="item.is_special===1 ? 'sgk_b_color text-white transform translate-y-1 scale-110' : 'bg-white'">
                        <div class="flex justify-between">
                            <div class="grid">
                                <span :class="item.is_special===1 ? 'text-white' :'sgk_color'"
                                      class="text-xl font-bold">{{item.title}}</span>
                                <span :class="item.is_special===1 ? 'text-white' :'text-gray-400'">{{item.typeText}}</span>
                                <div v-if="item.offer" class="ribbon-wrapper-green"><div class="ribbon-green"> {{replaceNumber(item.offer)}} ٪ تخفیف</div></div>
                            </div>
                            <div class="p-4">
                                <div :class="item.is_special===1 ? 'text-white bg-blue-900' :'bg-gray-200'"
                                     class=" p-4 w-36 rounded-xl grid text-center">
                                    <span>{{replaceNumber(number_format(item.amount))}} ریال</span>
                                    <span>{{replaceNumber(item.exp_date)}} ماهه</span>
                                </div>
                            </div>
                        </div>
                        <div class="border-t border-gray-100"></div>
                        <div class="p-3">
                            <p v-html="item.description"></p>
                        </div>
                        <div>
                            <button @click="buyPackage(item.id)" class="bg-yellow-300 hover:bg-yellow-400 px-3 py-2 w-full my-5 rounded-full shadow-lg hover:shadow-2xl transition ease-in-out duration-500 text-black text-lg font-bold">
                                همین الان سفارش دهید
                            </button>
                        </div>
                    </div>
                </div>
                <div class="sm:mt-9 mt-6">
                    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div v-if="isMobile()" class="mb-4">
                            <div class="rounded-xl bg-white shadow-md sm:p-5 p-3 px-6 divide-y divide-gray-300">
                                <div v-for="(order,key) in dataList.data" :key="order.id"
                                     class="text-center">
                                    <Link :href="route('dashboard.user.orders.show',{id:order.id})">
                                        <div class="flex justify-between mt-2">
                                            <div>نام بسته:</div>
                                            <div>
                                                {{order.plan.title}}
                                            </div>
                                        </div>
                                        <div class="flex justify-between mt-2">
                                            <div>شناسه سفارش:</div>
                                            <div>
                                                {{order.order_id}}
                                            </div>
                                        </div>
                                        <div class="flex justify-between mt-2">
                                            <div>تاریخ خرید:</div>
                                            <div>
                                                {{ new Date(order.created_at).toLocaleDateString('fa-ir') }}
                                            </div>
                                        </div>
                                        <div class="flex justify-between mt-2">
                                            <div>تاریخ انقضا:</div>
                                            <div>
                                                {{ new Date(order.exp_date).toLocaleDateString('fa-ir') }}
                                            </div>
                                        </div>
                                        <div class="flex justify-between mt-2">
                                            <div>مبلغ :</div>
                                            <div>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full border border-gray-400 rounded-full text-gray-800">
                                                 {{ replaceNumber(number_format(order.amount_with_offer))}} ریال
                                             </span>
                                            </div>
                                        </div>
                                        <div class="flex justify-between mt-2">
                                            <div>تعداد باقی مانده:</div>
                                            <div >
                                                {{replaceNumber(number_format(order.remaining))}}
                                            </div>
                                        </div>
                                        <div class="flex justify-between mt-2">
                                            <div>وضعیت بسته:</div>
                                            <div>
                                                {{order.statusText}}
                                            </div>
                                        </div>
                                    </Link>
                                </div>
                            </div>
                        </div>
                        <div v-if="!isMobile()" class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                            <div class="rounded-full bg-white shadow-md sm:p-5 p-3 px-6">
                                <div class=" justify-between grid grid-cols-7 text-center sgk_color font-bold">
                                    <div class="col-span-1">نام بسته</div>
                                    <div class="col-span-1">شناسه سفارش</div>
                                    <div class="col-span-1">تاریخ خرید</div>
                                    <div class="col-span-1">تاریخ انقضا</div>
                                    <div class="col-span-1">مبلغ (ریال)</div>
                                    <div class="col-span-1">تعداد باقی مانده</div>
                                    <div class="col-span-1">وضعیت بسته</div>
                                </div>
                            </div>
                            <div class="rounded-2xl bg-white shadow-xl sm:p-6 p-3 my-4">
                                <div v-for="(order,key) in dataList.data" :key="order.id" :class="key % 2==0 ? 'bg-gray-100' : ''"
                                     class="flex justify-between grid grid-cols-7 text-center">
                                    <div class="col-span-1 items-center pt-4">
                                        {{order.plan.title}}
                                    </div>
                                    <div class="col-span-1 items-center pt-4">
                                        {{replaceNumber(order.order_id)}}
                                    </div>
                                    <div class="col-span-1 items-center pt-4">{{ new Date(order.created_at).toLocaleDateString('fa-ir') }}</div>
                                    <div class="col-span-1 items-center pt-4">{{ new Date(order.exp_date).toLocaleDateString('fa-ir') }}</div>
                                    <div class="col-span-1 items-center pt-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full border border-gray-400 rounded-full text-gray-800">
                                        {{ replaceNumber(number_format(order.amount_with_offer)) }}
                                    </span>
                                    </div>
                                    <div class="col-span-1 items-center pt-4">
                                    <span >
                                        {{replaceNumber(number_format(order.remaining))}}
                                    </span>
                                    </div>
                                    <div class="col-span-1 items-center pt-4">
                                    <span >
                                        {{order.statusText}}
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <pagination
                            :totalRows="dataList.total"
                            :urlsArray="paginatedLinks"
                            :previousPageUrl="dataList.prev_page_url"
                            :nextPageUrl="dataList.next_page_url"
                        >
                        </pagination>
                    </div>
                </div>
            </div>
        </template>
    </user-panel>
</template>

<script>
import UserPanel from "../../Layouts/UserPanel";
import Button from "../../Jetstream/Button";
import myMixin from "../../myMixin";
import {Link} from '@inertiajs/inertia-vue3'
import Pagination from "@/Pages/Dashboard/Components/Pagination";
export default {
    name: "Package",
    mixins:[myMixin],
    components: {Button, UserPanel,Link,Pagination},
    props:{
        packages:Array,
        dataList:Object,
        paginatedLinks:Array
    },
    methods:{
        buyPackage(package_id){
            this.$inertia.post(route('dashboard.user.package.buy'),{package_id:package_id},{
                onError:(error)=>{
                    console.log(error)
                }
            })
        }
    }
}
</script>

<style scoped>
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
    background-color: rgb(239, 149, 79);
    background-image: -webkit-gradient(linear, left top, left bottom, from(#dcbb7a), to(#bf8e45));
    background-image: -webkit-linear-gradient(top, #dcc77a, #bf9645);
    background-image:    -moz-linear-gradient(top, #BFDC7A, #bfa145);
    background-image:     -ms-linear-gradient(top, #BFDC7A, #bf9245);
    background-image:      -o-linear-gradient(top, #BFDC7A, #d2954b);
    color: #e5e5e0;
    -webkit-box-shadow: 0px 0px 3px rgba(0,0,0,0.3);
    -moz-box-shadow:    0px 0px 3px rgba(0,0,0,0.3);
    box-shadow:         0px 0px 3px rgba(0,0,0,0.3);
}
.ribbon-green:before, .ribbon-green:after {
    content: "";
    border-top:   3px solid #e29100;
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
</style>
