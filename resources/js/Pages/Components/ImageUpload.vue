<template>
    <div class="space-y-1 text-center border-2 border-dashed border-gray-300 rounded-2xl p-2">
        <svg v-if="imageFiles.imageFilePreview===''"
             class="mx-auto h-12 w-12 text-gray-400"
             stroke="currentColor"
             fill="none" viewBox="0 0 48 48" aria-hidden="true">
            <path
                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round"/>
        </svg>
        <img v-else :src="imageFiles.imageFilePreview">
        <div class="flex text-sm text-gray-600">
            <label for="pic"
                   class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                <span>{{label}}</span>
                <input id="pic"
                       name="pic"
                       type="file"
                       @change="onImageFile1Change"
                       class="sr-only">
            </label>
        </div>
        <p class="text-xs text-gray-500">
            تصویر
        </p>
        <jet-input-error
            :message="fileUploadErrors.image"
            class="mt-2"/>
    </div>
</template>

<script>
export default {
name: "ImageUpload",
    props:{
    label:String,
        imageOld:''
    },
    data(){
    return{
        imageFiles: {
            imageFilePreview: this.imageOld,
        },
        fileUploadErrors: {
            image: '',
        },
    }
    },
    methods:{
        onImageFile1Change(e) {
            const file = e.target.files[0];
            if (file.size > (this.$page.props.configs.maximumUploadSize * 1024)) {
                this.fileUploadErrors.image = 'فایل انتخاب شده نباید بیشتر از '
                    + this.$page.props.configs.maximumUploadSize
                    + 'کیلوبایت باشد.';
                return;
            }
            this.fileUploadErrors.image = '';
            this.$emit('image',e.target.files[0]) ;
            this.imageFiles.imageFilePreview = URL.createObjectURL(file);
        },
    }
}
</script>

<style scoped>

</style>
