<template>
    <Dashboard>
        <template #breadcrumb> / ثبت بلاگ جدید</template>
        <template #dashboardContent>
            <div>
                <div class="md:grid md:grid-cols-3 md:gap-6 bg-gray-300  rounded-lg">
                    <div>
                        <h3 class="text-lg">نوشتن مقاله</h3>
                        <p class="p-muted">برای افزودن هر کلمهٔ کلیدی، کلید ورود را بزنید.</p>
                    </div>
                    <div class="mt-5 md:mt-0 md:col-span-2">
                        <div class="shadow sm:rounded-md sm:overflow-hidden m-2">
                            <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                                <div class="grid md:grid-cols-6 gap-6">
                                    <div class="col-3 sm:col-span-3">
                                        <label for="title" class="block text-sm font-medium text-gray-700">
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
                                        <label for="e_name" class="block text-sm font-medium text-gray-700">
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
                                        <Multiselect id="keywords" mode="tags"
                                                     v-model="blogForm.keyword"
                                                     :close-on-select="false"
                                                     :searchable="true"
                                                     :create-option="true"
                                                     :options="[
    { value: 'املاک مسعود', label: 'املاک مسعود' },
    { value: 'سایت املاک', label: 'سایت املاک' },
  ]" />
                                        <jet-input-error v-if="$page.props.errorBags.blogForm" :message="$page.props.errorBags.blogForm['keyword']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-12 sm:col-span-6">
                                        <label for="article-editor" class="block text-sm font-medium text-gray-700">
                                            توضیحات :
                                        </label>
                                        <editor id="article-editor"
                                            v-model="blogForm.description"
                                            :tinymce-script-src="tinymceScriptSrc"
                                            :init="editorOptions"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.blogForm" :message="$page.props.errorBags.blogForm['description']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-12 sm:col-span-6">
                                        <label for="description"  class="block text-sm font-medium text-gray-700">
                                            خلاصه مقاله ({{ (blogForm.meta || '').length }} از ۱۶۰)
                                        </label>
                                        <textarea v-model="blogForm.meta"
                                                  maxlength="160"
                                                  placeholder="توضیحات مختصر (۱۶۰ کاراکتر)"
                                                  id="description"
                                                  class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                        > </textarea>
                                        <jet-input-error v-if="$page.props.errorBags.blogForm" :message="$page.props.errorBags.blogForm['meta']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="province" class="block text-sm font-medium text-gray-700">
                                            دسته بندی:
                                        </label>
                                        <select id="province" name="province" ref="province"
                                                v-model="blogForm.category_id"
                                                autocomplete="province"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option :value="null">انتخاب دسته بندی</option>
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
                                            <option :value="null">انتخاب وضعیت</option>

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
                                                <svg v-if="imageFiles.picPreview===''" class="mx-auto h-12 w-12 text-gray-400"><use href="/estate/solar.svg#i-image"/></svg>
                                                <img v-else :src="imageFiles.picPreview">
                                                <div class="flex text-sm text-gray-600">
                                                    <label for="pic"
                                                           class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                        <span>انتخاب فایل</span>
                                                        <input id="pic"
                                                               name="pic"
                                                               type="file"
                                                               accept="image/png,image/jpg,image/jpeg,image/webp"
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
                                                    :message="fileUploadErrors.pic"
                                                    class="mt-2"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 sm:col-span-6 text-left">
                                        <button type="submit"
                                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                                :disabled="blogForm.processing" @click="submitBlogForm">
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
    },
    mixins:[myMixin],
    data() {
        return {
            blogForm: this.$inertia.form({
                '_method': 'POST',
                title:'',
                e_name:'',
                category_id:null,
                status:null,
                description:'',
                meta:'',
                keyword:null,
                pic:'',
            }, {
                bag: 'blogForm',
                resetOnSuccess: false
            }),
            imageFiles: {
                picPreview: '',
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
            this.blogForm.post(route('dashboard.blogs.store'), {
                preserveScroll: true
            })
        }
    }
}
</script>

<style src="@vueform/multiselect/themes/default.css"></style>

