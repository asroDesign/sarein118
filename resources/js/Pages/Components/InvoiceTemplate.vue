<template>
    <div class="container container-md mx-auto">
        <div class="text-center place-items-center mt-12 sm:mt-20 mx-2 sm:mx-auto max-w-screen-xl relative">
            <div class="px-2 py-2 bg-green-500 text-white border w-64 rounded-full text-xl mx-auto mt-3 absolute z-10 -top-8 inset-x-0">
                مشاهده جزئیات خرید
            </div>
            <div class="rounded-2xl shadow-xl bg-white sm:p-9 p-2 pt-9  border mt-10 max-w-screen-xl">
                <div v-show="$page.props.error" class="my-3">
                    <span class="bg-yellow-100 text-yellow-600 px-5 py-2 text-center">{{$page.props.error}}</span>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider"
                        >نام بسته</th>
                        <th scope="col"
                            class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider"
                        >تاریخ اعتبار</th>
                        <th scope="col"
                            class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider"
                        >تعداد قابل استفاده برای جستجو</th>
                        <th scope="col"
                            class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider"
                        >توضیحات</th>
                        <th scope="col"
                            class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider"
                        >قیمت (ریال)</th>
                        <th scope="col"
                            class="px-6 py-3 bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider"
                        >قیمت با تخفیف (ریال)</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>{{data.plan.title}}</td>
                        <td>{{data.exp_date}}</td>
                        <td>{{replaceNumber(number_format(data.plan.view_able_count))}}</td>
                        <td>{{data.plan.description}}</td>
                        <td>{{replaceNumber(number_format(data.amount))}}</td>
                        <td>{{replaceNumber(number_format(data.amount_with_offer))}}</td>
                    </tr>
                    </tbody>
                </table>
                <div class="sm:mt-9 mt-3 justify-between">
                    <div class="text-right">
                        <span class="text-lg">مبلغ قابل پرداخت: </span>
                        <span class="text-lg text-green-600">{{replaceNumber(number_format(data.amount_with_offer - $page.props.user.balance > 0 ? data.amount_with_offer - $page.props.user.balance : 0 ))}}ریال </span>
                        <span class="text-gray-400" v-if="$page.props.user.balance > 0">(کسر از کیف پول : {{replaceNumber(number_format(data.amount_with_offer))}} ریال)</span>
                    </div>
                    <div>
                        <button class="bg-green-500 hover:bg-green-600 px-3 py-2 rounded-lg shadow-md hover:shadow-xl text-white focus:ring focus:ring-green-500"
                                @click="payOrder()">پرداخت نهایی</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import myMixin from "../../myMixin";
import Button from "../../Jetstream/Button";

export default {
name: "InvoiceTemplate",
    components: {Button},
    mixins:[myMixin],
    props:{
    data:Object
    },
    methods:{
        payOrder(){
            this.$inertia.post(route('dashboard.user.planInvoicePay'),{order_id:this.data.id})
        }
    }
}
</script>

<style scoped>

</style>
