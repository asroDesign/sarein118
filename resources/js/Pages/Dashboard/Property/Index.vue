<template>
    <Dashboard>
        <template #breadcrumb> / ویژگی های آگهی ها</template>
        <template #dashboardContent>
            <div>
                <div class="md:grid md:grid-cols-3 md:gap-6 bg-gray-300  rounded-lg">
                    <div class="md:col-span-1 m-2">
                        <div class="px-4 sm:px-0 text-justify">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">ثبت و ویرایش ویژگی های آگهی</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                در این بخش می توانید برای آگهی ها ویژگی تعریف کنید.
                            </p>
                            <p class="mt-1 text-sm text-red-600">
                                برای شروع یک دسته بندی انتخاب کنید.
                            </p>
                            <p class="mt-5 text-sm text-gray-600">
                                ویژگی هایی مانند امکانات ملک شامل آسانسور یا هر مورد دیگری
                            </p>
                            <p class="mt-1 text-sm text-gray-600">
                                برای دسترسی به داده هایی که از قبل تعریف شده اند کافی است دسته بندی مورد نظر را انتخاب نمایید.
                            </p>
                            <p class="mt-5 text-sm text-gray-600">
                                ویژگی ها در بخش آگهی ها بصورت چک باکس نمایش داده می شود که کاربر می تواند از بین آن چندین مورد را تیک بزند.
                            </p>
                            <p class="mt-5 text-sm text-gray-600">
                                هر دسته بندی ویژگی های منحصر به فرد خود را دارد بر همین اساس برای ثبت هر ویژگی دسته بندی آن را نیز انتخاب کنید.
                            </p>
                        </div>
                        <div class="col-3 sm:col-span-3">
                            <label for="category_id" class="block text-sm font-medium text-gray-700">
                                دسته بندی:
                                <span class="text-red-600">*</span>
                            </label>
                            <select id="category_id" name="category_id" ref="category_id"
                                    v-model="propertyForm.category_id"
                                    autocomplete="status"
                                    @change="getProperty"
                                    class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="null">انتخاب دسته بندی</option>
                                <option v-for="category in categories" :key="category.id"
                                        :value="category.id">
                                    {{category.title}}
                                </option>
                            </select>
                            <jet-input-error v-if="$page.props.errorBags.propertyForm" :message="$page.props.errorBags.propertyForm['category_id']"
                                             class="mt-2"/>
                        </div>
                    </div>
                    <div class="mt-5 md:mt-0 md:col-span-2">
                        <div class="shadow sm:rounded-md sm:overflow-hidden m-2">
                            <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
<!--                                <div class="grid md:grid-cols-6 gap-6" v-for="(item,key) in dataList['title']">-->
<!--                                    <div class="col-2 sm:col-span-2">-->
<!--                                        <label for="name" class="block text-sm font-medium text-gray-700">-->
<!--                                            عنوان:-->
<!--                                            <span class="text-red-600">*</span>-->
<!--                                        </label>-->
<!--                                        <input type="text"-->
<!--                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"-->
<!--                                               placeholder="عنوان "-->
<!--                                               ref="name"-->
<!--                                               id="name"-->
<!--                                               @input="propertyForm.title[dataList['id'][key]]=$event.target.value"-->
<!--                                               v-model="dataList['title'][dataList['id'][key]]"-->
<!--                                        />-->
<!--                                        <jet-input-error v-if="$page.props.errorBags.propertyForm" :message="$page.props.errorBags.propertyForm['title']"-->
<!--                                                         class="mt-2"/>-->
<!--                                    </div>-->
<!--                                    <div class="col-2 sm:col-span-2">-->
<!--                                        <label for="address" class="block text-sm font-medium text-gray-700">-->
<!--                                            ایکن:-->
<!--                                        </label>-->
<!--                                        <div class="flex">-->
<!--                                            <input type="file" id="address" @input="propertyForm.pic[dataList['id'][key]] = $event.target.files[0]" />-->
<!--                                            <img style="width: 50px" :src="`/uploads/${dataList.icon[key]}`">-->
<!--                                        </div>-->
<!--                                        <jet-input-error v-if="$page.props.errorBags.propertyForm" :message="$page.props.errorBags.propertyForm['pic']"-->
<!--                                                         class="mt-2"/>-->
<!--                                    </div>-->
<!--                                    <div class="col-2 sm:col-span-2">-->
<!--                                        <label for="status" class="block text-sm font-medium text-gray-700">-->
<!--                                            وضعیت:-->
<!--                                        </label>-->
<!--                                        <select id="status" name="status" ref="status"-->
<!--                                                @input="propertyForm.status[dataList['id'][key]]=$event.target.value"-->
<!--                                                v-model="dataList['status'][dataList['id'][key]]"-->
<!--                                                autocomplete="status"-->
<!--                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">-->
<!--                                            <option value="null">وضعیت</option>-->
<!--                                            <option value="1">فعال</option>-->
<!--                                            <option value="0">غیر فعال</option>-->
<!--                                        </select>-->
<!--                                        <jet-input-error v-if="$page.props.errorBags.propertyForm" :message="$page.props.errorBags.propertyForm['status']"-->
<!--                                                         class="mt-2"/>-->
<!--                                    </div>-->
<!--                                </div>-->

                                <div class="grid md:grid-cols-7 gap-6" v-for="i in row+dataList.length">
                                    <div class="col-span-6 sm:col-span-2">
                                        <label for="name" class="block text-sm font-medium text-gray-700">
                                            عنوان:
                                            <span class="text-red-600">*</span>
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="عنوان "
                                               ref="name"
                                               id="name"
                                               v-model="propertyForm.title[i-1]"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.propertyForm" :message="$page.props.errorBags.propertyForm[`title.${i-1}`]"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-span-6 sm:col-span-2">
                                        <label for="address" class="block text-sm font-medium text-gray-700">
                                            ایکن:
                                        </label>
                                        <input type="file" id="address" @input="propertyForm.pic[i-1] = $event.target.files[0]" />
                                        <img v-if="image_view[i-1]" :src="image_view[i-1]" class="h-12 w-12">
                                        <jet-input-error v-if="$page.props.errorBags.propertyForm" :message="$page.props.errorBags.propertyForm[`pic.${i-1}`]"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-span-5 sm:col-span-2">
                                        <label for="status" class="block text-sm font-medium text-gray-700">
                                            وضعیت:
                                        </label>
                                        <select id="status" name="status" ref="status"
                                                v-model="propertyForm.status[i-1]"
                                                autocomplete="status"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="null">وضعیت</option>
                                            <option value="1">فعال</option>
                                            <option value="0">غیر فعال</option>
                                        </select>
                                        <jet-input-error v-if="$page.props.errorBags.propertyForm" :message="$page.props.errorBags.propertyForm[`status.${i-1}`]"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-span-1 items-center self-center">
                                        <span v-if="row>=2" class="inline-flex self-center px-2 text-red-300 cursor-pointer" @click="removeItem(i-1)"><svg class="p-icon"><use href="/estate/solar.svg#i-minus"/></svg></span>
                                    </div>
                                </div>
                                <div class="sm:col-span-6 border-b border-gray-500">
                                    <jet-button @click="row=row+1">افزودن سطر جدید</jet-button>
                                </div>
                                <div class="col-6 sm:col-span-6 text-left">
                                    <button type="submit"
                                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                            v-on:click="submitPropertyForm">
                                        ذخیره اطلاعات
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </Dashboard>
</template>

<script>
import Dashboard from "@/Pages/Dashboard";
import JetButton from '@/Jetstream/Button';
import JetInputError from '@/Jetstream/InputError';
import JetSecondaryButton from '@/Jetstream/SecondaryButton'
import Button from "../../../Jetstream/Button";

export default {
    name: "Index",
    components: {Button, Dashboard, JetButton, JetInputError, JetSecondaryButton},
    props:{
      categories:Array,
    },
    data(){
        return{
            row:1,
            dataList:[],
            selected:null,
            image_view:new Array(),
            propertyForm:this.$inertia.form({
                '_method': 'POST',
                title:new Array(),
                pic:new Array(),
                status:new Array(),
                category_id:null,
                id:new Array(),
            }, {
                bag: 'propertyForm',
                resetOnSuccess: false
            })
        }
    },
    methods:{
        onImageFile1Change(e) {
            const file = e.target.files[0];
            this.propertyForm.pic=e.target.files[0];
            this.imageFiles.imageFilePreview = URL.createObjectURL(file);
        },
        submitPropertyForm() {
            if (!this.propertyForm.category_id){alert('لطفا یک دسته بندی را انتخاب کنید'); return;}
            this.propertyForm.post(route('dashboard.properties.submit'), {
                preserveScroll: true,
            })
        },
        getProperty(){
            const category_id=this.propertyForm.category_id
            axios.get(route('dashboard.properties.view',{id:category_id})).then(response=>{
                this.propertyForm.reset()
                this.image_view=new Array()
                console.log(response.data)
                // this.dataList=response.data
                this.propertyForm.category_id=category_id
                response.data.forEach((item,key)=>{
                    this.propertyForm.title.push(item.title)
                    this.propertyForm.status.push(item.status)
                    this.propertyForm.id.push(item.id)
                    this.image_view.push(item.imageUrl)
                })
                this.row=response.data.length+1
                // this.propertyForm.category_id=response.data.category_id
                // this.propertyForm=response.data
            })
        },
        removeItem(index){
            if (this.propertyForm.id[index]!==undefined)
            {
                this.$inertia.delete(route('dashboard.properties.destroy',{id:this.propertyForm.id[index]}),{
                    onBefore: () => confirm('آیا از حذف این آیتم مطمئن هستید؟'),
                })
                this.image_view.splice(index,1)
            }
            this.propertyForm.title.splice(index,1)
            this.propertyForm.status.splice(index,1)
            this.propertyForm.pic.splice(index,1)
            this.row--
        }
    }
}
</script>

<style scoped>

</style>
