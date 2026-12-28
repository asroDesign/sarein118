<template>
    <Dashboard>
        <template #breadcrumb> / setting</template>
        <template #dashboardContent>
            <div>
                <div class="md:grid md:grid-cols-3 md:gap-6 bg-gray-300  rounded-lg">
                    <div class="md:col-span-1 m-2">
                        <div class="px-4 sm:px-0 text-justify">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">System settings </h3>
                            <p class="text-justify my-2">In this section you can see all the adjustable factors in the system
                                Change to your liking.</p>
                            <p class="text-justify my-2">Page Title: The phrase in this box will be displayed at the top of all system pages.</p>
                            <p class="text-justify my-2">Company Name: The phrase in this box will be displayed at the top of the user login page</p>
                            <p class="text-justify my-2">
                                Company logo: In this section, you can choose the image of your company logo or logo that will be displayed at the top of the pages and also at the top of the login form.
                            </p>
                            <p class="text-justify my-2">System status: With this section, you can temporarily disable the system.</p>
                        </div>
                    </div>
                    <div class="mt-5 md:mt-0 md:col-span-2">
                        <div class="shadow sm:rounded-md sm:overflow-hidden m-2">
                            <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                                <div  class="grid md:grid-cols-6 gap-6" v-if="step===1">
                                    <div class="col-3 sm:col-span-3">
                                        <jet-label for="PAGE_TITLE" value="Title pages"/>
                                        <jet-input id="PAGE_TITLE"
                                                   type="text"
                                                   class="mt-1 block w-full"
                                                   v-model="updateSettings.PAGE_TITLE"
                                                   ref="PAGE_TITLE"
                                                   autocomplete="PAGE_TITLE"/>
                                        <jet-input-error v-if="$page.props.errorBags.updateSettings" :message="$page.props.errorBags.updateSettings['PAGE_TITLE']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <jet-label for="COMPANY_NAME" value="Company Name"/>
                                        <jet-input id="COMPANY_NAME"
                                                   type="text"
                                                   class="mt-1 block w-full"
                                                   v-model="updateSettings.COMPANY_NAME"
                                                   ref="COMPANY_NAME"
                                                   autocomplete="COMPANY_NAME"/>
                                        <jet-input-error v-if="$page.props.errorBags.updateSettings" :message="$page.props.errorBags.updateSettings['COMPANY_NAME']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-span-6 sm:col-span-4">
                                        <jet-label for="COMPANY_LOGO" value="Company logo"/>
                                        <div class="mt-2" v-show="updateSettings.COMPANY_LOGO">
                                            <img :src="updateSettings.COMPANY_LOGO" alt="Current Profile Photo"
                                                 class="rounded-full h-20 w-20 object-cover">
                                        </div>
                                        <div class="mt-2" v-show="photoPreview">
                                    <span class="block rounded-full w-20 h-20"
                                          :style="'background-size: cover; background-repeat: no-repeat; background-position: center center; background-image: url(\'' + photoPreview + '\');'">
                                    </span>
                                        </div>
                                        <input type="file" class="hidden"
                                               ref="photo"
                                               @change="updateLogoPreview">
                                        <jet-secondary-button class="mt-2 mr-2" type="button"
                                                              @click.native.prevent="selectNewPhoto">
                                            Select the company logo
                                        </jet-secondary-button>

                                        <jet-secondary-button type="button" class="mt-2" @click.native.prevent="deletePhoto"
                                                              v-if="updateSettings.COMPANY_LOGO">
                                            Delete the current image
                                        </jet-secondary-button>
                                        <jet-input-error v-if="$page.props.errorBags.updateSettings" :message="$page.props.errorBags.updateSettings['COMPANY_LOGO']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-span-6 sm:col-span-4">
                                        <jet-label for="MAXIMUM_UPLOAD_SIZE"
                                                   value="Maximum size of files sent in kilobytes"/>
                                        <jet-input id="MAXIMUM_UPLOAD_SIZE"
                                                   type="text"
                                                   class="mt-1 block"
                                                   v-model="updateSettings.MAXIMUM_UPLOAD_SIZE"
                                                   ref="MAXIMUM_UPLOAD_SIZE"
                                                   autocomplete="MAXIMUM_UPLOAD_SIZE"/>
                                        <jet-input-error v-if="$page.props.errorBags.updateSettings" :message="$page.props.errorBags.updateSettings['MAXIMUM_UPLOAD_SIZE']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <jet-label for="PHONE"
                                                   value="Phone number"/>
                                        <jet-input id="PHONE"
                                                   type="text"
                                                   class="mt-1 w-full block"
                                                   v-model="updateSettings.PHONE"
                                                   ref="PHONE"
                                                   autocomplete="PHONE"/>
                                        <jet-input-error v-if="$page.props.errorBags.updateSettings" :message="$page.props.errorBags.updateSettings['PHONE']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <jet-label for="EMAIL"
                                                   value="Email address"/>
                                        <jet-input id="EMAIL"
                                                   type="text"
                                                   class="mt-1 w-full block"
                                                   v-model="updateSettings.EMAIL"
                                                   ref="EMAIL"
                                                   autocomplete="EMAIL"/>
                                        <jet-input-error v-if="$page.props.errorBags.updateSettings" :message="$page.props.errorBags.updateSettings['EMAIL']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-span-6 sm:col-span-6">
                                        <jet-label for="ADDRESS"
                                                   value="address "/>
                                        <jet-input id="ADDRESS"
                                                   type="text"
                                                   class="mt-1 w-full block"
                                                   v-model="updateSettings.ADDRESS"
                                                   ref="ADDRESS"
                                                   autocomplete="ADDRESS"/>
                                        <jet-input-error v-if="$page.props.errorBags.updateSettings" :message="$page.props.errorBags.updateSettings['ADDRESS']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-span-6 sm:col-span-4">
                                        <jet-label for="SMS_API_TOKEN"
                                                   value="SMS token panel"/>
                                        <jet-input id="SMS_API_TOKEN"
                                                   type="text"
                                                   class="mt-1 block w-full text-sm"
                                                   style="direction: ltr"
                                                   v-model="updateSettings.SMS_API_TOKEN"
                                                   ref="SMS_API_TOKEN"
                                                   autocomplete="SMS_API_TOKEN"/>
                                        <jet-input-error v-if="$page.props.errorBags.updateSettings" :message="$page.props.errorBags.updateSettings['SMS_API_TOKEN']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-span-6 sm:col-span-4">
                                        <jet-label for="SMS_ORIGINATOR"
                                                   value="SMS line number"/>
                                        <jet-input id="SMS_ORIGINATOR"
                                                   type="text"
                                                   class="mt-1 block"
                                                   style="direction: ltr"
                                                   v-model="updateSettings.SMS_ORIGINATOR"
                                                   ref="SMS_ORIGINATOR"
                                                   autocomplete="SMS_ORIGINATOR"/>
                                        <jet-input-error v-if="$page.props.errorBags.updateSettings" :message="$page.props.errorBags.updateSettings['SMS_ORIGINATOR']"
                                                         class="mt-2"/>
                                    </div>
                                </div>
                                <div  class="grid md:grid-cols-6 gap-6" v-if="step===2">
                                    <span class="mt-4 text-lg col-span-3">About the system</span>
                                    <div class="col-span-6 sm:col-span-6">
                                        <jet-label for="ABOUT_ME"
                                                   value="about us"/>
                                        <editor
                                            v-model="updateSettings.ABOUT_ME"
                                            api-key="no-api-key"
                                            :init="{height: 300,menubar: false,plugins: [
                                                'advlist autolink lists link image charmap print preview anchor',
                                                'searchreplace visualblocks code fullscreen',
                                                'insertdatetime media table paste code help wordcount'
                                                 ],
                                                 toolbar:'undo redo | formatselect | bold italic backcolor | \alignleft aligncenter alignright alignjustify | \b' +
                                                  'ullist numlist outdent indent | removeformat | help'}"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.updateSettings" :message="$page.props.errorBags.updateSettings['ABOUT_ME']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <div
                                            class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                            <div class="space-y-1 text-center">
                                                <svg v-if="imageFiles.imageAboutPreview===''"
                                                     class="mx-auto h-12 w-12 text-gray-400"
                                                     stroke="currentColor"
                                                     fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                                    <path
                                                        d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                        stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"/>
                                                </svg>
                                                <img v-else :src="imageFiles.imageAboutPreview">
                                                <div class="flex text-sm text-gray-600">
                                                    <label for="pic"
                                                           class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                        <span>select file</span>
                                                        <input id="pic"
                                                               name="pic"
                                                               type="file"
                                                               @change="onImageAboutChange"
                                                               class="sr-only">
                                                    </label>
                                                </div>
                                                <p class="text-xs text-gray-500">
                                                    image
                                                </p>
                                                <jet-input-error v-if="$page.props.errorBags.updateSettings" :message="$page.props.errorBags.updateSettings['pic']"
                                                                 class="mt-2"/>
                                                <jet-input-error
                                                    :message="fileUploadErrors.About"
                                                    class="mt-2"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-3 sm:col-span-3"></div>
                                    <div class="col-span-3 sm:col-span-3">
                                        <jet-label for="INSTAGRAM_LINK"
                                                   value="Instagram link"/>
                                        <jet-input id="INSTAGRAM_LINK"
                                                   type="text"
                                                   class="mt-1 block"
                                                   style="direction: ltr"
                                                   v-model="updateSettings.INSTAGRAM_LINK"
                                                   ref="INSTAGRAM_LINK"
                                                   autocomplete="INSTAGRAM_LINK"/>
                                    </div>
                                    <div class="col-span-3 sm:col-span-3">
                                        <jet-label for="TELEGRAM_LINK"
                                                   value="Telegram link"/>
                                        <jet-input id="TELEGRAM_LINK"
                                                   type="text"
                                                   class="mt-1 block"
                                                   style="direction: ltr"
                                                   v-model="updateSettings.TELEGRAM_LINK"
                                                   ref="INSTAGRAM_LINK"
                                                   autocomplete="TELEGRAM_LINK"/>
                                    </div>
                                    <div class="col-span-3 sm:col-span-3">
                                        <jet-label for="LINKEDIN_LINK"
                                                   value="Link LinkedIn"/>
                                        <jet-input id="LINKEDIN_LINK"
                                                   type="text"
                                                   class="mt-1 block"
                                                   style="direction: ltr"
                                                   v-model="updateSettings.LINKEDIN_LINK"
                                                   ref="LINKEDIN_LINK"
                                                   autocomplete="LINKEDIN_LINK"/>
                                    </div>
                                    <div class="col-span-3 sm:col-span-3">
                                        <jet-label for="TWITTER_LINK"
                                                   value="Twitter link"/>
                                        <jet-input id="TWITTER_LINK"
                                                   type="text"
                                                   class="mt-1 block"
                                                   style="direction: ltr"
                                                   v-model="updateSettings.TWITTER_LINK"
                                                   ref="TWITTER_LINK"
                                                   autocomplete="TWITTER_LINK"/>
                                    </div>
                                </div>
                                <div  class="grid md:grid-cols-6 gap-6" v-if="step===3">
                                    <span class="mt-4 text-lg col-span-3">System features</span>
                                    <div v-for="i in 4" class="col-span-6 grid md:grid-cols-6 gap-6 flex">
                                       <div class="col-span-2 sm:col-span-2">
                                           <jet-label for="FutureName"
                                                      value="Title of advantage"/>
                                           <input type="text"
                                                  class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                                  placeholder="Title of design advantage"
                                                  ref="FutureName"
                                                  id="FutureName"
                                                  v-model="updateSettings.FUTURE.name[i-1]"
                                           />
                                       </div>
                                        <div class="col-span-2 sm:col-span-2">
                                            <jet-label for="FutureValue"
                                                       value="Description of advantage"/>
                                            <input type="text"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                                   placeholder="Design description"
                                                   ref="FutureValue"
                                                   id="FutureValue"
                                                   v-model="updateSettings.FUTURE.value[i-1]"
                                            />
                                        </div>
                                        <div class="col-span-2 sm:col-span-2">
                                            <jet-label for="FutureIcon"
                                                       value="icon"/>
                                            <input type="text"
                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                                   placeholder="icon"
                                                   ref="FutureIcon"
                                                   id="FutureIcon"
                                                   v-model="updateSettings.FUTURE.icon[i-1]"
                                            />
                                        </div>
                                    </div>
                                    <div class="sm:col-span-4">
                                        <div
                                            class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                            <div class="space-y-1 text-center">
                                                <svg v-if="imageFiles.imageFuturePreview===null && imageFiles.videoFuturePreview===null"
                                                     class="mx-auto h-12 w-12 text-gray-400"
                                                     stroke="currentColor"
                                                     fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                                    <path
                                                        d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                        stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"/>
                                                </svg>
                                                <video controls v-else-if="imageFiles.videoFuturePreview">
                                                    <source :src="imageFiles.videoFuturePreview">
                                                </video>

                                                <img v-else :src="imageFiles.imageFuturePreview">
                                                <div class="flex text-sm text-gray-600">
                                                    <label for="pic2"
                                                           class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                        <span>File selection (video / image)</span>
                                                        <input id="pic2"
                                                               name="FUTURE_IMAGE"
                                                               type="file"
                                                               @change="onImageFutureChange"
                                                               class="sr-only">
                                                    </label>
                                                </div>
                                                <p class="text-xs text-gray-500">
                                                    file
                                                </p>
                                                <jet-input-error v-if="$page.props.errorBags.updateSettings" :message="$page.props.errorBags.updateSettings['FUTURE_IMAGE']"
                                                                 class="mt-2"/>
                                                <jet-input-error
                                                    :message="fileUploadErrors.imageFuture"
                                                    class="mt-2"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 sm:col-span-6 text-left flex">
                            <button
                                type="button"
                                v-if="step>1"
                                class="inline-flex justify-center py-2 px-3 mr-2 border border-transparent shadow-sm text-sm font-medium rounded-md ml-3 border-black hover:text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                @click="step=step-1">
                                prev
                            </button>
                                    <button
                                        type="button"
                                        class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition"
                                        v-if="step!=3"
                                        @click="step=step+1">
                                next
                            </button>
                                    <jet-action-message :on="updateSettings.recentlySuccessful" class="mr-3">
                                        saved.
                                    </jet-action-message>

                                    <jet-button
                                        @click="submitUpdateSettingsForm"
                                        :class="{ 'opacity-25': updateSettings.processing }"
                                        :disabled="updateSettings.processing">
                                        save info
                                    </jet-button>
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
    import JetActionMessage from '@/Jetstream/ActionMessage'
    import JetButton from '@/Jetstream/Button'
    import JetFormSection from '@/Jetstream/FormSection'
    import JetInput from '@/Jetstream/Input'
    import JetInputError from '@/Jetstream/InputError'
    import JetLabel from '@/Jetstream/Label'
    import JetSecondaryButton from '@/Jetstream/SecondaryButton'
    import Button from "../../../Jetstream/Button";
    import Editor from "@tinymce/tinymce-vue";

    export default {
        name: "SettingsMain",
        components: {
            Button,
            Dashboard,
            JetActionMessage,
            JetButton,
            JetFormSection,
            JetInput,
            JetInputError,
            JetLabel,
            JetSecondaryButton
            ,'editor': Editor
        },
        props: {
            active: {
                type: String,
                default: 'main'
            },
            title: {
                type: String,
                default: ' / تنظیمات سامانه'
            },
        },
        data() {
            return {
                step:1,
                imageFiles: {
                    imageAboutPreview: this.$page.props.configs.aboutImage,
                    imageFuturePreview:this.isVideo(this.$page.props.configs.futureImage),
                    videoFuturePreview:this.isVideo(this.$page.props.configs.futureImage),
                },
                fileUploadErrors: {
                    About: '',
                    imageFuture:'',
                },
                updateSettings: this.$inertia.form({
                    '_method': 'PUT',
                    PAGE_TITLE: this.$page.props.configs.pageTitle,
                    COMPANY_NAME: this.$page.props.configs.companyName,
                    COMPANY_LOGO: this.$page.props.configs.companyLogo,
                    STATUS: this.$page.props.configs.status,
                    MAXIMUM_UPLOAD_SIZE: this.$page.props.configs.maximumUploadSize,
                    SMS_API_TOKEN: this.$page.props.configs.smsApiToken,
                    SMS_ORIGINATOR: this.$page.props.configs.smsOriginator,
                    ADDRESS:this.$page.props.configs.address,
                    EMAIL:this.$page.props.configs.email,
                    PHONE:this.$page.props.configs.phone,
                    ABOUT_ME:this.$page.props.configs.aboutMe,
                    INSTAGRAM_LINK:this.$page.props.configs.INSTAGRAM_LINK,
                    TELEGRAM_LINK:this.$page.props.configs.TELEGRAM_LINK,
                    LINKEDIN_LINK:this.$page.props.configs.LINKEDIN_LINK,
                    TWITTER_LINK:this.$page.props.configs.TWITTER_LINK,
                    ABOUT_IMAGE:'',
                    FUTURE_IMAGE:'',
                    FUTURE:{
                        name:   [],
                        value: [],
                        icon: [],
                    },
                    deleteLogo: false,
                }, {
                    bag: 'updateSettings',
                }),
                photoPreview: null,
            }
        },
        mounted() {
           this.setFuture()
        },
        methods: {
            setFuture(){
                if (this.$page.props.configs.future){
                    this.$page.props.configs.future.forEach(item=>{
                        this.updateSettings.FUTURE.name.push(item.name)
                        this.updateSettings.FUTURE.value.push(item.value)
                        this.updateSettings.FUTURE.icon.push(item.icon)
                    })
                }
            },
            onImageAboutChange(e) {
                const file = e.target.files[0];
                if (file.size > (this.$page.props.configs.maximumUploadSize * 1024)) {
                    this.fileUploadErrors.About = 'The selected file should not exceed '
                        + this.$page.props.configs.maximumUploadSize
                        + 'KB';
                    return;
                }
                this.fileUploadErrors.About = '';
                this.updateSettings.ABOUT_IMAGE = e.target.files[0];
                this.imageFiles.imageAboutPreview = URL.createObjectURL(file);
            },
            onImageFutureChange(e) {
                const file = e.target.files[0];
                console.log(file.type)
                if (file.type==='image/png' || file.type==='image/jpeg' || file.type==='image/jpg')
                {
                    if ( file.size > (this.$page.props.configs.maximumUploadSize * 1024)) {
                        this.fileUploadErrors.imageFuture = 'The selected file should not exceed '
                            + this.$page.props.configs.maximumUploadSize
                            + 'KB.';
                        return;
                    }
                    this.imageFiles.imageFuturePreview = URL.createObjectURL(file);
                }
                this.fileUploadErrors.imageFuture = '';
                this.updateSettings.FUTURE_IMAGE = e.target.files[0];
                this.imageFiles.videoFuturePreview=URL.createObjectURL(file);
            },
            submitUpdateSettingsForm() {
                if (this.$refs.photo) {
                    this.updateSettings.COMPANY_LOGO = this.$refs.photo.files[0]
                }

                this.updateSettings.post(route('dashboard.settings.update'), {

                }).then(() => {
                    if (!this.updateSettings.hasErrors()) {
                        window.location.reload();
                    }
                });
            },
            getExtension(filename) {
                var parts = filename.split('.');
                return parts[parts.length - 1];
            },
            isVideo(filename) {
               if (filename){
                   var ext =this.getExtension(filename);
                   switch (ext.toLowerCase()) {
                       case 'm4v':
                       case 'avi':
                       case 'mpg':
                       case 'mp4':
                           // etc
                           return filename;
                   }
                   return null;
               }
            },
            selectNewPhoto() {
                this.$refs.photo.click();
            },

            updateLogoPreview() {
                const reader = new FileReader();

                reader.onload = (e) => {
                    this.photoPreview = e.target.result;
                };

                reader.readAsDataURL(this.$refs.photo.files[0]);
            },

            deletePhoto() {
                this.updateSettings.COMPANY_LOGO = ''
                this.updateSettings.deleteLogo = true
            },
        },
        computed: {
            slotIsLoaded() {
                return this.$slots.settings;
            }
        }
    }
</script>

<style scoped>

</style>
