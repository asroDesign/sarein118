<template>
    <div>
        <div class="mt-2 grid md:grid-cols-6 gap-6 ">
            <div class="my-2 col-3 sm:col-span-3">
                <cleave type="text"
                       v-model="mortgage_amount"
                        :options="options"
                       placeholder="مبلغ رهن(تومان)"
                       class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"/>
            </div>
            <div class="my-2 col-3 sm:col-span-3">
                <cleave type="text"
                       v-model="rent"
                        :options="options"
                       placeholder="مبلغ اجاره(تومان)"
                       class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"/>
            </div>
            <div>
                <jet-button @click="calculator">محاسبه</jet-button>
            </div>
        </div>
        <div v-if="calc_result.total_rent" class="w-full my-2 bg-gray-100 p-3">
            <div>
                <ul>
                    <li class="py-1 w-full text-lg text-[blue]">کل اجاره : {{replaceNumber(number_format(calc_result['total_rent']))}} تومان</li>
                    <li class="py-1 w-full">محاسبه ۱/۴ : {{replaceNumber(number_format(calc_result['1/4']))}} تومان به علاوه ۹٪ ارزش افزوده {{replaceNumber(number_format(get_tax(calc_result['1/4'])))}}</li>
                    <li class="py-1 w-full">محاسبه ۱/۵ : {{replaceNumber(number_format(calc_result['1/5']))}} تومان   به علاوه ۹٪ ارزش افزوده {{replaceNumber(number_format(get_tax(calc_result['1/5'])))}}</li>
                    <li class="py-1 w-full">محاسبه ۱/۶ : {{replaceNumber(number_format(calc_result['1/6']))}} تومان   به علاوه ۹٪ ارزش افزوده {{replaceNumber(number_format(get_tax(calc_result['1/6'])))}}</li>
                </ul>
            </div>
        </div>
    </div>
</template>

<script>
import myMixin from "../../myMixin";
import JetButton from '@/Jetstream/Button';
import Cleave from 'vue-cleave-component';

export default {
name: "Calculator",
    mixins:[myMixin],
    components:{JetButton,Cleave},
    data(){
    return{
        mortgage_amount:'',
        rent:'',
        calc_result:new Object(),
        options: {
            delimiter: ',',
            numeral: true,
            numeralDecimalScale:3
        },
    }
},
    methods:{
    calculator(){
        if (this.rent){
            let total_rent=Number(this.rent)+(Number(this.mortgage_amount??0)*(3/100))
            this.calc_result['total_rent']=total_rent
            this.calc_result['1/4']=Math.ceil(this.calc_result['total_rent']/3)
            this.calc_result['1/4']=Math.ceil(this.calc_result['total_rent']/4)
            this.calc_result['1/5']=Math.ceil(this.calc_result['total_rent']/5)
            this.calc_result['1/6']=Math.ceil(this.calc_result['total_rent']/6)
        }
    },
        get_tax(amount){
        return Math.ceil(parseInt(amount)+parseInt(amount*0.09))
        }
    }
}
</script>

<style scoped>

</style>
