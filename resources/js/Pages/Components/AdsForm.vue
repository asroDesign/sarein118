<template>
    <form @submit.prevent="submitAdsStoreForm" class="md:grid md:grid-cols-3 md:gap-6">
        <ul v-if="$page.props.errorBags?.adsStoreForm" class="md:col-span-3 text-red-600" role="alert">
            <li v-for="(error, field) in $page.props.errorBags.adsStoreForm" :key="field">{{ error }}</li>
        </ul>
        <div class="listing-stepper md:col-span-3" role="navigation" aria-label="مراحل ثبت آگهی">
            <button type="button" v-for="(label,index) in stepLabels" :key="label" :class="{active:step===index+1,complete:step>index+1}" @click="step=index+1">
                <span>{{ index+1 }}</span><b>{{ label }}</b>
            </button>
        </div>
        <div v-if="step===1" class="mt-5 md:mt-0 md:col-span-2">
            <div class="shadow sm:rounded-md sm:overflow-hidden m-2">
                <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                    <div class="grid md:grid-cols-6 gap-6" >
                        <div class="col-3 sm:col-span-3">
                            <label for="name" class="block text-sm font-medium text-gray-700">
                                عنوان آگهی:
                                <span class="text-red-600">*</span>
                            </label>
                            <input type="text"
                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                   placeholder="عنوان آگهی"
                                   ref="name"
                                   id="name"
                                   v-model="form.title"
                            />
                            <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['title']"
                                             class="mt-2"/>
                        </div>
                        <div class="col-3 sm:col-span-3">
                            <label for="user" class="block text-sm font-medium text-gray-700">
                                دسته بندی:
                                <span class="text-red-600">*</span>
                            </label>
                            <select id="user" name="user" ref="user"
                                    @change="getFormOptions"
                                    v-model="form.category_id"
                                    autocomplete="status"
                                    class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option  :value="null">انتخاب دسته بندی</option>

                                <option v-for="category in categories" :key="category.id"
                                        :value="category.id">
                                    {{category.title}}
                                </option>
                            </select>
                            <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['category_id']"
                                             class="mt-2"/>
                        </div>
                        <div class="col-3 sm:col-span-3">
                            <label for="plan" class="block text-sm font-medium text-gray-700">
                                نوع آگهی:
                                <span class="text-red-600">*</span>
                            </label>
                            <select id="plan" name="plan" ref="plan"
                                    v-model="form.type_id"
                                    autocomplete="status"
                                    class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option  :value="null">انتخاب نوع آگهی</option>

                                <option v-for="type in types" :key="type.id"
                                        :value="type.id">
                                    {{type.title}}
                                </option>
                            </select>
                            <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['type_id']"
                                             class="mt-2"/>
                        </div>
                        <div class="col-6 sm:col-span-6">
                            <label>توضیحات</label>
                            <editor v-model="form.description"
                                    :tinymce-script-src="tinymceScriptSrc"
                                    :init="editorOptions" />
                            <!--                                        <textarea id="mytextarea"-->
                            <!--                                                  class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"-->
                            <!--                                                  v-model="form.description"-->
                            <!--                                        ></textarea>-->
                            <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['description']"
                                             class="mt-2"/>

                        </div>
                        <div class="col-3 sm:col-span-3">
                            <label for="province" class="block text-sm font-medium text-gray-700">
                                استان:
                                <span class="text-red-600">*</span>
                            </label>
                            <select id="province" name="province" ref="province"
                                    @change="setCity()"
                                    v-model="form.province_id"
                                    autocomplete="province"
                                    class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option  :value="null">انتخاب استان</option>
                                <option v-for="province in provinces" :key="province.id"
                                        :value="province.id">
                                    {{province.title}}
                                </option>
                            </select>
                            <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['province_id']"
                                             class="mt-2"/>
                            <label for="city" class="block text-sm font-medium text-gray-700">
                                شهر:
                                <span class="text-red-600">*</span>
                            </label>
                            <select id="city" name="city_id" ref="city_id"
                                    v-model="form.city_id"
                                    autocomplete="status"
                                    class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option  :value="null">انتخاب شهر</option>

                                <option v-for="city in CurrentCities" :key="city.id"
                                        :value="city.id">
                                    {{city.title}}
                                </option>
                            </select>
                            <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['city_id']"
                                             class="mt-2"/>
                            <label for="address" class="block text-sm font-medium text-gray-700">
                                آدرس:
                            </label>
                            <input type="text"
                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                   placeholder="آدرس "
                                   ref="address"
                                   id="address"
                                   v-model="form.address"
                            />
                            <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['address']"
                                             class="mt-2"/>
                            <div  v-if="$page.props.user.role!='user'"
                                  class=" flex mt-3 items-center">
                                <input type="checkbox"
                                    v-model="form.for_customer"
                                    class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"
                                >
                                <label for="role_id"
                                       class="ml-3 block text-sm font-medium text-gray-700">
                                    ثبت آگهی برای مشتری؟
                                </label>
                            </div>
                            <div v-if="form.for_customer" class="w-full">
                                <label for="address" class="block text-sm font-medium text-gray-700">
                                    شماره تماس مشتری:
                                </label>
                                <input type="number"
                                       class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                       placeholder="شماره تماس مشتری "
                                       ref="customer_mobile"
                                       id="customer_mobile"
                                       v-model="form.customer_mobile"
                                />
                                <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['customer_mobile']"
                                                 class="mt-2"/>
                            </div>
                            <div class=" mt-3 items-center">
                                <label>قیمت:</label>
                                <div class="flex items-center">
                                    <input type="checkbox"
                                        v-model="form.agreement_amount"
                                        class="shadow-sm  focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"
                                    >
                                    <label for="role_id"
                                           class="mr-3 block text-sm font-medium text-gray-700">
                                        توافقی
                                    </label>
                                </div>
                                <input type="number"
                                       v-if="!form.agreement_amount"
                                       class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                       placeholder="قیمت به تومان "
                                       ref="amount"
                                       id="amount"
                                       v-model="form.amount"
                                />
                            </div>

                        </div>
                        <div class="col-3 sm:col-span-3">

                            <button type="button" class="text-sm text-indigo-700 underline mb-2" @click="get_my_location">دریافت مختصات از موقعیت فعلی</button>
                            <label>عرض جغرافیایی</label><input type="number" step="any" min="-90" max="90" v-model="form.lat" class="w-full border rounded-md">
                            <label>طول جغرافیایی</label><input type="number" step="any" min="-180" max="180" v-model="form.lng" class="w-full border rounded-md">
                        </div>
                        <div v-for="field in [{key:'area',label:'متراژ (متر مربع)'},{key:'rooms',label:'تعداد اتاق خواب'},{key:'floor',label:'طبقه'}]" :key="field.key" class="col-3 sm:col-span-2">
                            <label>{{ field.label }}</label><input type="number" v-model="form[field.key]" class="w-full border rounded-md">
                        </div>

                        <div class="col-3 sm:col-span-4">
                            <div class="sm:col-span-2">
                                <div
                                    class="mt-2 flex flex-wrap justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                    <div class="space-y-1 text-center">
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
                                                <span>انتخاب عکس پیش نمایش</span>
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
                                        <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['pic']"
                                                         class="mt-2"/>
                                        <jet-input-error
                                            :message="fileUploadErrors.image"
                                            class="mt-2"/>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="flex text-sm text-gray-600">
                                        <label for="gallery"
                                               class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                            <span>انتخاب گالری</span>
                                            <input type="file"
                                                   ref="gallery"
                                                   id="gallery"
                                                   name="gallery[]"
                                                   @change="onUploadFilesChange"  multiple
                                                   style="display:none">

                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-2 flex flex-wrap col-span-6 justify-center">
                            <div
                                v-for="(image,index) in imageFiles.galleryFilePreview"
                                class="mt-2 flex justify-center p-2 border-2 border-gray-300 border-dashed rounded-md">
                                <img v-if="image.indexOf('image')>1" style="width: 150px" :src="image.split('@')[0]">
                                <video controls v-if="image.indexOf('video')>1">
                                    <source :src="image.split('@')[0]">
                                </video>
                                <span class="material-icons text-gray-600 shadow-md cursor-pointer text-red-500"
                                      @click="deleteGalleryRow(index)"
                                      style="position: absolute;margin-top: 46px;">
                                                        <i>close</i>
                                                    </span>
                                <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm[`gallery.${index}`]"
                                                 class="mt-2"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex justify-end p-4"><button type="button" class="step-button" @click="step=2">ادامه به امکانات ←</button></div>
        </div>
        <div v-else-if="step===2" class="md:col-span-3 mt-5">
            <div class="shadow sm:rounded-md sm:overflow-hidden m-2">
                <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                    <div v-for="(item,key) in formOptions" class="grid md:grid-cols-6 gap-6 mt-3">
                        <div v-if="item.form_option.type==='textarea'" class="col-span-3 sm:col-span-3">
                            <label class="p-2 text-gray-600 ">{{item.form_option.name}}</label>
                            <textarea
                                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                :placeholder="item.form_option.name"
                                v-model="form.extraData[item.form_option.id]"
                            ></textarea>
                        </div>
                        <div v-if="item.form_option.type==='checkbox'"
                             class="col-span-6 sm:col-span-6 items-center">
                            <span>{{item.form_option.name}}</span>
                            <div class="flex flex-wrap">
                                <div
                                    v-for="(checkboxItem) in item.form_option.valueDecode"
                                    class="col-3 sm:col-span-3 flex items-center">
                                    <input
                                        type="checkbox"
                                        :value="checkboxItem"
                                        v-model="form.extraData[item.form_option.id]"
                                        class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"
                                    >
                                    <label for="role_id"
                                           class="ml-3 block text-sm font-medium text-gray-700">
                                        {{checkboxItem}}
                                    </label>
                                </div>
                            </div>
                        </div>
                        <fieldset v-if="item.form_option.type==='radio'" class="col-span-6">
                            <legend class="p-2 text-gray-600">{{ item.form_option.name }}</legend>
                            <label v-for="choice in item.form_option.valueDecode" :key="choice" class="inline-flex items-center gap-2 ml-5">
                                <input type="radio" :name="'extraData_'+item.form_option.id" :value="choice" v-model="form.extraData[item.form_option.id]">
                                <span>{{ choice }}</span>
                            </label>
                        </fieldset>
                        <div v-if="item.form_option.type==='text'" class="col-span-6">
                            <label class="p-2 text-gray-600 ">{{item.form_option.name}}</label>
                            <input type="text"
                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                   :placeholder="item.form_option.name"
                                   v-model="form.extraData[item.form_option.id]"
                            />
                        </div>
                        <div v-if="item.form_option.type==='number'" class="col-span-6">
                            <label class="p-2 text-gray-600 ">{{item.form_option.name}}</label>
                            <input type="number"
                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                   :placeholder="item.form_option.name"
                                   v-model="form.extraData[item.form_option.id]"
                            />
                        </div>
                        <div v-if="item.form_option.type==='select'" class="col-span-6">
                            <label class="p-2 text-gray-600 ">{{item.form_option.name}}</label>
                            <select type="number"
                                    class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                    :placeholder="item.form_option.name"
                                    v-model="form.extraData[item.form_option.id]"
                            >
                                <option  :value="null">انتخاب کنید</option>
                                <option  v-for="(checkboxItem) in item.form_option.valueDecode" :key="checkboxItem" :value="checkboxItem">{{checkboxItem}}</option>
                            </select>
                        </div>
                        <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm[`extraData.${key}`]"
                                         class="mt-2"/>

                    </div>
                    <hr class="m-3">
                    <div class="sm:col-span-6 border-b border-gray-500 mt-4 ">
                        <label>امکانات و ویژگی ها:</label>
                        <div class="mt-4 mb-4 col-12 md:col-span-6 grid md:grid-cols-6 gap-6">
                            <div v-for="(item,key) in properties"  class="col-3 sm:col-span-3 flex items-center">
                                <input
                                    name="role_id"
                                    id="role_id"
                                    type="checkbox"
                                    :value="item.id"
                                    v-model="form.property_id"
                                    class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"
                                >
                                <label for="role_id"
                                       class="ml-3 block text-sm font-medium text-gray-700">
                                    {{item.title}}
                                </label>
                                <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm[`property_id.${key}`]"
                                                 class="mt-2"/>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="shadow sm:rounded-md sm:overflow-hidden m-2">
                <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                    <div class="col-2 sm:col-span-2">
                       <div v-if="$page.props.user.role!='user'">
                           <label for="status" class="block text-sm font-medium text-gray-700">
                               وضعیت:
                           </label>
                           <select id="status" name="status" ref="status"
                                   v-model="form.status"
                                   autocomplete="status"
                                   class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                               <option  :value="null">وضعیت</option>
                               <option v-for="status in statuses" :key="status.id"
                                       :value="status.id">
                                   {{status.title}}
                               </option>
                           </select>
                           <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['status']"
                                            class="mt-2"/>
                       </div>
                        <div class=" flex mt-3 items-center">
                            <input
                                type="checkbox"
                                v-model="form.is_vip"
                                class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"
                            >
                            <label for="role_id"
                                   class="ml-3 block text-sm font-medium text-gray-700">
                                آیا آگهی بصورت ویژه است؟
                            </label>
                        </div>
                        <div class=" flex mt-3 items-center">
                            <input
                                type="checkbox"
                                v-model="form.show_info"
                                class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"
                            >
                            <label for="role_id"
                                   class="ml-3 block text-sm font-medium text-gray-700">
                                آیا اطلاعات تماس نمایش داده شود؟
                            </label>
                        </div>
                        <div class=" flex mt-3 items-center">
                            <input
                                type="checkbox"
                                v-model="form.request_consultant"
                                class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"
                            >
                            <label for="role_id"
                                   class="ml-3 block text-sm font-medium text-gray-700">
                                درخواست ارسال کارشناس برای قیمت گذاری
                            </label>
                        </div>

                        <div class=" flex mt-3 items-center">
                            <input
                                type="checkbox"
                                v-model="form.is_request"
                                class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"
                            >
                            <label for="role_id"
                                   class="ml-3 block text-sm font-medium text-gray-700">
                                آیا آگهی درخواست است؟
                            </label>
                            <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['is_request']"
                                             class="mt-2"/>
                        </div>
                        <div class=" flex mt-3 items-center">
                            <input
                                type="checkbox"
                                v-model="form.instantaneous"
                                class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"
                            >
                            <label for="role_id"
                                   class="ml-3 block text-sm font-medium text-gray-700">
                                ثبت آگهی بصورت آگهی فوری؟
                            </label>

                            <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['instantaneous']"
                                             class="mt-2"/>
                        </div>
                    </div>
                    <div class="flex justify-between gap-3 pt-4">
                        <button type="button" class="step-button secondary" @click="step=1">→ بازگشت به اطلاعات پایه</button>
                        <button type="button" class="step-button" @click="step=3">بازبینی آگهی ←</button>
                    </div>
                </div>
            </div>
        </div>
        <section v-else class="listing-review md:col-span-3">
            <div class="review-heading"><div><p>مرحلهٔ نهایی</p><h2>بازبینی آگهی</h2><span>پیش از ذخیره، اطلاعات واردشده را مرور کنید.</span></div><img v-if="imageFiles.imageFilePreview" :src="imageFiles.imageFilePreview" alt="تصویر اصلی آگهی"></div>
            <dl class="review-grid">
                <div><dt>عنوان</dt><dd>{{ form.title || '—' }}</dd></div><div><dt>دسته‌بندی</dt><dd>{{ selectedCategory || '—' }}</dd></div><div><dt>نوع آگهی</dt><dd>{{ selectedType || '—' }}</dd></div>
                <div><dt>استان و شهر</dt><dd>{{ selectedProvince || '—' }} / {{ selectedCity || '—' }}</dd></div><div><dt>آدرس</dt><dd>{{ form.address || '—' }}</dd></div><div><dt>قیمت</dt><dd>{{ form.agreement_amount ? 'توافقی' : (form.amount || '—') }}</dd></div>
                <div><dt>متراژ / اتاق / طبقه</dt><dd>{{ form.area || '—' }} متر / {{ form.rooms || '—' }} / {{ form.floor || '—' }}</dd></div><div><dt>ویژگی‌های انتخاب‌شده</dt><dd>{{ selectedPropertyNames || '—' }}</dd></div><div><dt>تعداد تصاویر گالری</dt><dd>{{ imageFiles.galleryFilePreview.length }}</dd></div>
                <div class="review-description"><dt>توضیحات</dt><dd v-html="safeDescription"></dd></div>
            </dl>
            <div class="review-actions"><button type="button" class="step-button secondary" @click="step=2">→ بازگشت به امکانات</button><button type="button" class="step-button secondary" @click="step=1">ویرایش اطلاعات پایه</button><button type="submit" class="step-button">ذخیره آگهی ←</button></div>
        </section>
    </form>
</template>

<script>
import Dashboard from "@/Pages/Dashboard";
import JetButton from '@/Jetstream/Button';
import JetInputError from '@/Jetstream/InputError';
import JetSecondaryButton from '@/Jetstream/SecondaryButton'
import Button from "@/Jetstream/Button";
import Label from "@/Jetstream/Label";
import Editor from '@tinymce/tinymce-vue';

export default {
    name: "AdsForm",
    components: {Label, Button, Dashboard, JetButton, JetInputError, JetSecondaryButton,'editor': Editor,},
    props: {
        categories:Array,
        provinces:Array,
        cities:Array,
        types:Array,
        data:Object,
        gallery:Array,
        image:String,
        url:String,
    },
    setup (props) {
        // Parent pages pass their Inertia form instance so both create and edit
        // share the same data, validation errors, and multipart submission API.
        return { form: props.data }
    },

    data() {
        return {
            statuses:[
                {id:0,title:'غیرفعال'},
                {id:1,title:'فعال'},
                {id:2,title:'معلق'},
            ],
            step:1,
            stepLabels:['اطلاعات پایه','امکانات تکمیلی','بازبینی'],
            CurrentCities:null,
            provinceBd:null,
            formOptions:[],
            properties:[],
            imageFiles: {
                imageFilePreview: this.image || '',
                galleryFilePreview: this.gallery?.map(item=>{ return (item.image_url.startsWith('/') || /^https?:/.test(item.image_url) ? item.image_url : '/files/'+item.image_url)+'@'+'image'}) || []
            },
            existingGalleryIds:this.gallery?.map(item=>item.id) || [],
            fileUploadErrors: {
                image: '',
            },
            tinymceScriptSrc:'/libs/tinymce/js/tinymce/tinymce.min.js',
            editorOptions:{height:360,menubar:false,directionality:'rtl',plugins:'lists link table code wordcount',toolbar:'undo redo | blocks | bold italic underline | alignright aligncenter alignleft | bullist numlist | link table | removeformat | code'},
        }
    },
    mounted() {
        if (this.data){
            Object.assign(this.form,this.data)
            this.form.property_id = Array.isArray(this.form.property_id) ? this.form.property_id : []
            this.form.extraData = this.form.extraData || {}
            this.setCity()
            this.getFormOptions()
        }

    },
    computed:{
        selectedCategory(){return this.categories.find(item=>String(item.id)===String(this.form.category_id))?.title},
        selectedType(){return this.types.find(item=>String(item.id)===String(this.form.type_id))?.title},
        selectedProvince(){return this.provinces.find(item=>String(item.id)===String(this.form.province_id))?.title},
        selectedCity(){return this.cities.find(item=>String(item.id)===String(this.form.city_id))?.title},
        selectedPropertyNames(){return this.properties.filter(item=>(this.form.property_id||[]).map(String).includes(String(item.id))).map(item=>item.title).join('، ')},
        safeDescription(){const el=document.createElement('div');el.textContent=this.form.description||'';return el.innerHTML.replace(/\n/g,'<br>')}
    },
    methods:{
        get_my_location ()
        {
            if(navigator.geolocation){
                navigator.geolocation.getCurrentPosition(this.set_my_location);
            }
            else
            {
                alert('مرورگر شما از قابلیت مکان یابی پشتبانی نمی کند');
            }
        },
        set_my_location (position)
        {
            this.form.lat=position.coords.latitude;
            this.form.lng=position.coords.longitude;
        },
        getFormOptions(){
            if (!this.form.category_id) {
                this.formOptions=[];
                this.properties=[];
                return;
            }
            axios.get(route('dashboard.getCategoryFormOptions',{id:this.form.category_id})).then(response=>{
                this.formOptions=response.data.formOptions
                this.properties=response.data.property
                this.formOptions.forEach(item=>{
                    if (item.form_option.type==='checkbox' && !Array.isArray(this.form.extraData[item.form_option.id])) this.form.extraData[item.form_option.id]=[]
                    if (item.form_option.type==='radio' && Array.isArray(this.form.extraData[item.form_option.id])) this.form.extraData[item.form_option.id]=this.form.extraData[item.form_option.id][0] || ''
                })
            })
        },
        sellectGallery(){
            this.$refs.gallery.click()
        },
        onUploadFilesChange(e) {
            const files = e.target.files;
            console.log(files)
            for (let i = 0; i < files.length; i++) {
                if (files[i].size > (2048 * 1024)) {
                    this.fileUploadErrors.image = 'فایل انتخاب شده نباید بیشتر از '
                        + 2048
                        + 'کیلوبایت باشد.';
                    return;
                }
                this.fileUploadErrors.image = '';
                this.form.gallery.push(files[i]);
                this.imageFiles.galleryFilePreview.push(URL.createObjectURL(files[i])+'@'+files[i].type);
            }
        },
        deleteGalleryRow(key){
            const arr=this.form.gallery;
            const arr2=this.imageFiles.galleryFilePreview;
            if(key<this.existingGalleryIds.length){
                const [galleryId]=this.existingGalleryIds.splice(key,1);
                if(galleryId)this.form.deleted_gallery=[...(this.form.deleted_gallery||[]),galleryId];
            }else arr.splice(key-this.existingGalleryIds.length,1);
            arr2.splice(key,1);
        },
        setCity(){
            this.CurrentCities = this.cities.filter(city => city.province_id==this.form.province_id)
        },
        onImageFile1Change(e) {
            const file = e.target.files[0];
            if (!file) return;
            if (file.size > (2048 * 1024)) {
                this.fileUploadErrors.image = 'فایل انتخاب شده نباید بیشتر از '
                    + 2048
                    + 'کیلوبایت باشد.';
                return;
            }
            this.fileUploadErrors.image = '';
            this.form.pic = e.target.files[0];
            this.imageFiles.imageFilePreview = URL.createObjectURL(file);
        },
        onFileChange(e){
            let file=e.target.files[0]
            this.form.pic=file
        },
        returnModel(key){
            this.form.extraData.some(i=>i===key) ? '' : this.form.extraData[key]=[0]
            //
            // return this.form.extraData.find(i=>i===key);
        },
        submitAdsStoreForm() {
            console.log(this.form)
            this.form.post(this.url, {
                preserveScroll: true,
                onSuccess:function (e) {
                    console.log('sadsdgasgas',e)
                }
            })
        },
    }
}
</script>

<style scoped>
.listing-stepper{display:flex;direction:rtl;gap:12px;justify-content:center;margin:18px 10px 8px}
.listing-stepper button{display:flex;align-items:center;gap:10px;padding:10px 16px;border:1px solid #e5e7eb;border-radius:999px;background:#fff;color:#64748b}
.listing-stepper button span{display:grid;place-items:center;width:28px;height:28px;border-radius:50%;background:#eef2f7;font-weight:700}
.listing-stepper button.active,.listing-stepper button.complete{border-color:#8ca8ee;color:#344b9a;background:#f5f7ff}
.listing-stepper button.active span,.listing-stepper button.complete span{background:#596be8;color:#fff}
.step-button{padding:11px 18px;border:0;border-radius:9px;background:#354d99;color:#fff;font-weight:600;cursor:pointer}
.step-button.secondary{background:#eef1f7;color:#334155}
.listing-review{margin:18px 8px;background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:24px}
.review-heading{display:flex;justify-content:space-between;align-items:center;gap:20px;border-bottom:1px solid #edf0f4;padding-bottom:18px;margin-bottom:18px}
.review-heading p{margin:0;color:#6674c2}.review-heading h2{margin:4px 0}.review-heading span{font-size:13px;color:#64748b}.review-heading img{width:130px;height:96px;object-fit:cover;border-radius:10px}
.review-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}.review-grid>div{padding:14px;background:#f8f9fc;border-radius:10px;min-width:0}.review-grid dt{font-size:12px;color:#64748b}.review-grid dd{margin:7px 0 0;overflow-wrap:anywhere}.review-grid .review-description{grid-column:1/-1}.review-actions{display:flex;justify-content:space-between;gap:10px;margin-top:20px}
label{
    padding:10px 0
}
@media(max-width:700px){.listing-stepper{gap:5px}.listing-stepper button{padding:8px;font-size:11px}.listing-stepper button span{width:24px;height:24px}.review-grid{grid-template-columns:1fr 1fr}.review-actions{flex-wrap:wrap}.review-actions button{flex:1}.review-heading img{width:90px;height:75px}}
</style>
