<template>
    <Dashboard>
        <template #breadcrumb> / ویرایش بلاگ {{data.title}}</template>
        <template #dashboardContent>
            <div>
                <div class="md:grid md:grid-cols-3 md:gap-6 bg-gray-300  rounded-lg">
                    <div class="md:col-span-1 m-2">
                        <div class="px-4 sm:px-0 text-justify">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">اطلاعات بلاگ جدید</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                در این بخش می توانید بلاگ جدیدی را اضافه کنید.
                            </p>
                            <p class="mt-5 text-sm text-gray-600">
                                در قسمت توضیحات مختصر دقت داشته باشید که از محتوای مناسبی استفاده کنید چرا که این قسمت توسط ربات های جستجوگر آنالیز خواهند شد پس باید به گونه ای باشد که کاربر را ترغیب به کلیک برروی لینک مربوط به محتوا کند.
                            </p>
                            <p class="mt-5 text-sm text-gray-600">
                                در انتخاب کلمات کلیدی دقت داشته باشید، این کلمات بهتر است از بین کلمات کلیدی داخل متن استفاده شود
                            </p>
                            <p class="mt-5 text-sm text-red-500">
                                جهت ایجاد کلمه کلیدی بعدی دکمه اینتر را فشار دهید
                            </p>
                        </div>
                    </div>
                    <div class="mt-5 md:mt-0 md:col-span-2">
                        <div class="shadow sm:rounded-md sm:overflow-hidden m-2">
                            <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                                <div class="grid md:grid-cols-6 gap-6">
                                    <div class="col-3 sm:col-span-3">
                                        <label for="name" class="block text-sm font-medium text-gray-700">
                                            عنوان فارسی:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="عنوان فارسی"
                                               ref="title"
                                               id="title"
                                               v-model="blogForm.title"/>
                                        <jet-input-error v-if="$page.props.errorBags.blogForm" :message="$page.props.errorBags.blogForm['title']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="name" class="block text-sm font-medium text-gray-700">
                                            عنوان انگلیسی:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="عنوان انگلیسی"
                                               ref="e_name"
                                               id="e_name"
                                               v-model="blogForm.e_name"/>
                                        <jet-input-error v-if="$page.props.errorBags.blogForm" :message="$page.props.errorBags.blogForm['e_name']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-span-3 sm:col-span-6">
                                        <label for="keywords" class="block text-sm font-medium text-gray-700">
                                            کلمات کلیدی:
                                        </label>
                                        <Multiselect mode="tags"
                                                     v-model="blogForm.keyword"
                                                     :close-on-select="false"
                                                     :searchable="true"
                                                     :create-option="true"
                                                     :options="blogForm.keyword" />
                                        <jet-input-error v-if="$page.props.errorBags.blogForm" :message="$page.props.errorBags.blogForm['keyword']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-12 sm:col-span-6">
                                        <label for="description" class="block text-sm font-medium text-gray-700">
                                            توضیحات :
                                        </label>
                                        <editor
                                            v-model="blogForm.description"
                                            :tinymce-script-src="tinymceScriptSrc"
                                            :init="editorOptions"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.blogForm" :message="$page.props.errorBags.blogForm['description']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-12 sm:col-span-6">
                                        <label for="description" ref="character_count" id="character_count" class="block text-sm font-medium text-gray-700">
                                            توضیحات مختصر :
                                        </label>
                                        <textarea v-model="blogForm.meta"
                                                  @keyup="count_remaining_character()"
                                                  placeholder="توضیحات مختصر (۱۵۰ کاراکتر)"
                                                  id="description"
                                                  class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                        > </textarea>
                                        <jet-input-error v-if="$page.props.errorBags.blogForm" :message="$page.props.errorBags.blogForm['meta']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="status" class="block text-sm font-medium text-gray-700">
                                            دسته بندی:
                                        </label>
                                        <select id="province" name="province" ref="province"
                                                v-model="blogForm.category_id"
                                                autocomplete="province"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="null">انتخاب دسته بندی</option>
                                            <option v-for="item in categories" :key="item.id"
                                                    :value="item.id">
                                                {{item.title}}
                                            </option>
                                        </select>
                                        <jet-input-error v-if="$page.props.errorBags.blogForm" :message="$page.props.errorBags.blogForm['category_id']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="status" class="block text-sm font-medium text-gray-700">
                                            وضعیت:
                                        </label>
                                        <select id="status" name="status" ref="status"
                                                v-model="blogForm.status"
                                                autocomplete="status"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="null">انتخاب وضعیت</option>

                                            <option v-for="item in statusesText" :key="item.id"
                                                    :value="item.id">
                                                {{item.title}}
                                            </option>
                                        </select>
                                        <jet-input-error v-if="$page.props.errorBags.blogForm" :message="$page.props.errorBags.blogForm['status']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="sm:col-span-6 border-b border-gray-500">
                                        <div
                                            class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                            <div class="space-y-1 text-center">
                                                <svg v-if="imageFiles.picPreview===''"
                                                     class="mx-auto h-12 w-12 text-gray-400"
                                                     stroke="currentColor"
                                                     fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                                    <path
                                                        d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                        stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"/>
                                                </svg>
                                                <img v-else :src="imageFiles.picPreview">
                                                <div class="flex text-sm text-gray-600">
                                                    <label for="id_file"
                                                           class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                        <span>انتخاب فایل</span>
                                                        <input id="id_file"
                                                               name="id_file"
                                                               type="file"
                                                               accept="image/png,image/jpg,image/jpeg"
                                                               @change="onFile1Change"
                                                               class="sr-only">
                                                    </label>
                                                </div>
                                                <p class="text-xs text-gray-500">
                                                    تصویر شاخص
                                                </p>
                                                <jet-input-error v-if="$page.props.errorBags.blogForm" :message="$page.props.errorBags.blogForm['pic']"
                                                                 class="mt-2"/>
                                                <jet-input-error
                                                    :message="fileUploadErrors.id_file"
                                                    class="mt-2"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 sm:col-span-6 text-left">
                                        <button type="submit"
                                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                                v-on:click="submitBlogForm">
                                            ذخیره اطلاعات
                                        </button>
                                    </div>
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
import myMixin from "../../../myMixin";
import Multiselect from '@vueform/multiselect'
import Editor from "@tinymce/tinymce-vue";
export default {
    name: "Create",
    components: {Dashboard, JetButton, JetInputError, JetSecondaryButton, Multiselect, 'editor': Editor},
    props: {
        categories:Array,
        data:Object,
    },
    mixins:[myMixin],
    data() {
        return {
            blogForm: this.$inertia.form({
                '_method': 'PUT',
                title:this.data.title,
                e_name:this.data.e_name,
                category_id:this.data.category_id,
                status:this.data.status,
                description:this.data.description,
                meta:this.data.meta,
                keyword:this.data.keyword,
                id:this.data.id,
                pic:'',
            }, {
                bag: 'blogForm',
                resetOnSuccess: false
            }),
            imageFiles: {
                picPreview: this.data.image,
            },
            fileUploadErrors: {
                pic: '',
            }
        }
    },
    methods: {
        onFile1Change(e) {
            const file = e.target.files[0];
            if (!file) return;
            if (file.size > (this.$page.props.configs.maximumUploadSize * 1024)) {
                this.fileUploadErrors.pic = 'فایل انتخاب شده نباید بیشتر از '
                    + this.$page.props.configs.maximumUploadSize
                    + 'کیلوبایت باشد.';
                return;
            }
            this.fileUploadErrors.pic = '';
            this.blogForm.pic = e.target.files[0];
            this.imageFiles.picPreview = URL.createObjectURL(file);
        },
        submitBlogForm() {
            this.blogForm.post(route('dashboard.blogs.update', {id: this.data.id}), {
                preserveScroll: true
            })
        }
    }
}
</script>

<style scoped>
@import "@vueform/multiselect/themes/default.css";
</style>
