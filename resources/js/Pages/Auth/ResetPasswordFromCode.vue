<template>
    <jet-authentication-card>
        <template #logo>
            <jet-authentication-card-logo />
        </template>

        <div class="mb-4 text-sm text-gray-600">
            کد تایید ارسال شده را به همراه رمز عبور صحیح وارد نمایید.
        </div>

        <div v-if="status" class="mb-4 font-medium text-sm text-green-600">
            {{ status }}
        </div>
        <div v-show="$page.props.error" class="mb-4 font-medium text-sm text-red-600">
            <span>{{$page.props.error}}</span>
        </div>

        <jet-validation-errors class="mb-4" />

        <form @submit.prevent="submit">
            <div>
                <jet-label for="Code" value="کد تایید" />
                <jet-input id="Code" type="number" class="mt-1 block w-full" v-model="form.Code" required autofocus />
            </div>

            <div>
                <jet-label for="password" value="رمز عبور" />
                <jet-input id="password" type="password" class="mt-1 block w-full" v-model="form.changepassword" required autofocus />
            </div>
            <div class="flex items-center justify-end mt-4">
                <jet-button :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    ارسال
                </jet-button>
            </div>
        </form>
    </jet-authentication-card>
</template>

<script>
import JetAuthenticationCard from '@/Jetstream/AuthenticationCard'
import JetAuthenticationCardLogo from '@/Jetstream/AuthenticationCardLogo'
import JetButton from '@/Jetstream/Button'
import JetInput from '@/Jetstream/Input'
import JetLabel from '@/Jetstream/Label'
import JetValidationErrors from '@/Jetstream/ValidationErrors'
export default {
    name: "ResetPasswordFromCode",
    components: {
        JetAuthenticationCard,
        JetAuthenticationCardLogo,
        JetButton,
        JetInput,
        JetLabel,
        JetValidationErrors
    },
    props:{
        mobile:String,
    },

    data() {
        return {
            form: this.$inertia.form({
                '_method': 'POST',
                mobile: this.mobile,
                Code:null,
                changepassword:'',
            },{
                'bag':'ResetPasswordFromCodeForm'
            })
        }
    },

    methods: {
        submit() {
            this.form.post(route('change_password'))
        }
    }
}
</script>

<style scoped>

</style>
