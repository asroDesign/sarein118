<template>
    <front-main-layout>
        <template #content>
            <div class="container mx-auto">
                <div class="sm:mx-16 bg-gray-300  rounded-lg">
                    <AdsForm :data="adsStoreForm"
                             :categories="categories"
                             :cities="cities"
                             :provinces="provinces"
                             :url="route('adsStore')"
                             :types="types"/>
<!--                    <div class="mt-5 md:mt-0 md:col-span-3 mx-auto sm:p-12">-->
<!--                        <div class="flex grid-cols-3 gap-16 justify-center justify-between " style="width: 75%;margin: 1.3rem auto">-->
<!--                            <div class="grid" style="justify-items: center">-->
<!--                                <div-->
<!--                                    class="rounded-full shadow-md" style="height: 30px; width: 30px" :class="step>=1 ? 'bg-indigo-400' : 'bg-indigo-300'" :style="step===1 ? 'background-color:#6876f7' : ''"-->
<!--                                ></div>-->
<!--                                <span class="mt-2" style="width: max-content;">اطلاعات پایه</span>-->
<!--                            </div>-->
<!--                            <div class="grid" style="justify-items: center" :class="step>=2 ? 'active' :''" >-->

<!--                                <div-->
<!--                                    class="rounded-full shadow-md" style="height: 30px; width: 30px" :class="step>=2 ? 'bg-indigo-400' : 'bg-gray-200' " :style="step===2 ? 'background-color:#6876f7' : ''"-->
<!--                                ></div>-->
<!--                                <span class="mt-2" style="width: max-content;">امکانات تکمیلی</span>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                        <div class="shadow sm:rounded-md sm:overflow-hidden m-2">-->
<!--                            <div class="px-4 py-5 bg-white sm:p-6 sm:px-24">-->
<!--                                <div class="grid md:grid-cols-6 grid-cols-6 gap-6" v-if="step===1">-->
<!--                                    <div class="col-span-6 sm:col-span-3">-->
<!--                                        <label for="name" class="block text-sm font-medium text-gray-700">-->
<!--                                            عنوان آگهی:-->
<!--                                            <span class="text-red-600">*</span>-->
<!--                                        </label>-->
<!--                                        <input type="text"-->
<!--                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"-->
<!--                                               placeholder="عنوان آگهی"-->
<!--                                               ref="name"-->
<!--                                               id="name"-->
<!--                                               v-model="adsStoreForm.title"-->
<!--                                        />-->
<!--                                        <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['title']"-->
<!--                                                         class="mt-2"/>-->
<!--                                    </div>-->
<!--                                    <div class="col-span-6 sm:col-span-3">-->
<!--                                        <label for="user" class="block text-sm font-medium text-gray-700">-->
<!--                                            دسته بندی:-->
<!--                                            <span class="text-red-600">*</span>-->
<!--                                        </label>-->
<!--                                        <select id="user" name="user" ref="user"-->
<!--                                                @change="getFormOptions"-->
<!--                                                v-model="adsStoreForm.category_id"-->
<!--                                                autocomplete="status"-->
<!--                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">-->
<!--                                            <option value="null">انتخاب دسته بندی</option>-->

<!--                                            <option v-for="category in categories" :key="category.id"-->
<!--                                                    :value="category.id">-->
<!--                                                {{category.title}}-->
<!--                                            </option>-->
<!--                                        </select>-->
<!--                                        <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['category_id']"-->
<!--                                                         class="mt-2"/>-->
<!--                                    </div>-->
<!--                                    <div class="col-span-6 sm:col-span-3">-->
<!--                                        <label for="plan" class="block text-sm font-medium text-gray-700">-->
<!--                                            نوع آگهی:-->
<!--                                            <span class="text-red-600">*</span>-->
<!--                                        </label>-->
<!--                                        <select id="plan" name="plan" ref="plan"-->
<!--                                                v-model="adsStoreForm.type_id"-->
<!--                                                autocomplete="status"-->
<!--                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">-->
<!--                                            <option value="null">انتخاب نوع آگهی</option>-->

<!--                                            <option v-for="type in types" :key="type.id"-->
<!--                                                    :value="type.id">-->
<!--                                                {{type.title}}-->
<!--                                            </option>-->
<!--                                        </select>-->
<!--                                        <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['type_id']"-->
<!--                                                         class="mt-2"/>-->
<!--                                    </div>-->
<!--                                    <div class="col-span-6 sm:col-span-6">-->
<!--                                        <label>توضیحات</label>-->
<!--                                        <textarea id="mytextarea"-->
<!--                                                  class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"-->
<!--                                                  v-model="adsStoreForm.description"-->
<!--                                        ></textarea>-->
<!--                                        <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['description']"-->
<!--                                                         class="mt-2"/>-->

<!--                                    </div>-->
<!--                                    <div class="col-span-6 sm:col-span-3">-->
<!--                                        <label for="province" class="block text-sm font-medium text-gray-700">-->
<!--                                            استان:-->
<!--                                            <span class="text-red-600">*</span>-->
<!--                                        </label>-->
<!--                                        <select id="province" name="province" ref="province"-->
<!--                                                @change="setCity()"-->
<!--                                                v-model="adsStoreForm.province_id"-->
<!--                                                autocomplete="province"-->
<!--                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">-->
<!--                                            <option value="null">انتخاب استان</option>-->
<!--                                            <option v-for="province in provinces" :key="province.id"-->
<!--                                                    :value="province.id">-->
<!--                                                {{province.Title}}-->
<!--                                            </option>-->
<!--                                        </select>-->
<!--                                        <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['province_id']"-->
<!--                                                         class="mt-2"/>-->
<!--                                        <label for="city" class="block text-sm font-medium text-gray-700">-->
<!--                                            شهر:-->
<!--                                            <span class="text-red-600">*</span>-->
<!--                                        </label>-->
<!--                                        <select id="city" name="city_id" ref="city_id"-->
<!--                                                v-model="adsStoreForm.city_id"-->
<!--                                                autocomplete="status"-->
<!--                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">-->
<!--                                            <option value="null">انتخاب شهر</option>-->

<!--                                            <option v-for="city in CurrentCities" :key="city.id"-->
<!--                                                    :value="city.id">-->
<!--                                                {{city.title}}-->
<!--                                            </option>-->
<!--                                        </select>-->
<!--                                        <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['city_id']"-->
<!--                                                         class="mt-2"/>-->
<!--                                        <label for="address" class="block text-sm font-medium text-gray-700">-->
<!--                                            آدرس:-->
<!--                                        </label>-->
<!--                                        <input type="text"-->
<!--                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"-->
<!--                                               placeholder="آدرس "-->
<!--                                               ref="address"-->
<!--                                               id="address"-->
<!--                                               v-model="adsStoreForm.address"-->
<!--                                        />-->
<!--                                        <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['address']"-->
<!--                                                         class="mt-2"/>-->
<!--                                        <div class=" flex mt-3 items-center">-->
<!--                                            <label>قیمت:</label>-->
<!--                                            <input-->
<!--                                                type="checkbox"-->
<!--                                                v-model="adsStoreForm.agreement_amount"-->
<!--                                                class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"-->
<!--                                            >-->
<!--                                            <label for="role_id"-->
<!--                                                   class="ml-3 block text-sm font-medium text-gray-700">-->
<!--                                                توافقی-->
<!--                                            </label>-->
<!--                                            <input type="number"-->
<!--                                                   v-if="!adsStoreForm.agreement_amount"-->
<!--                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"-->
<!--                                                   placeholder="قیمت به تومان "-->
<!--                                                   ref="amount"-->
<!--                                                   id="amount"-->
<!--                                                   v-model="adsStoreForm.amount"-->
<!--                                            />-->
<!--                                        </div>-->
<!--                                    </div>-->

<!--                                    <div class="col-span-6 sm:col-span-3">-->

<!--                                        <div id='map1' style='width: 100%; height: 250px;'></div>-->
<!--                                    </div>-->


<!--                                    <div class="col-span-6 sm:col-span-6 flex flex-wrap">-->
<!--                                        <div class="mt-2 ml-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">-->
<!--                                            <div class="space-y-1 text-center">-->
<!--                                                <svg v-if="imageFiles.imageFilePreview===''"-->
<!--                                                     class="mx-auto h-12 w-12 text-gray-400"-->
<!--                                                     stroke="currentColor"-->
<!--                                                     fill="none" viewBox="0 0 48 48" aria-hidden="true">-->
<!--                                                    <path-->
<!--                                                        d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"-->
<!--                                                        stroke-width="2" stroke-linecap="round"-->
<!--                                                        stroke-linejoin="round"/>-->
<!--                                                </svg>-->
<!--                                                <img v-else class="w-24" :src="imageFiles.imageFilePreview">-->
<!--                                                <div class="flex text-sm text-gray-600">-->
<!--                                                    <label for="pic"-->
<!--                                                           class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">-->
<!--                                                        <span>انتخاب عکس پیش نمایش</span>-->
<!--                                                        <input id="pic"-->
<!--                                                               name="pic"-->
<!--                                                               type="file"-->
<!--                                                               @change="onImageFile1Change"-->
<!--                                                               class="sr-only">-->
<!--                                                    </label>-->
<!--                                                </div>-->
<!--                                                <p class="text-xs text-gray-500">-->
<!--                                                    تصویر-->
<!--                                                </p>-->
<!--                                                <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['pic']"-->
<!--                                                                 class="mt-2"/>-->
<!--                                                <jet-input-error-->
<!--                                                    :message="fileUploadErrors.image"-->
<!--                                                    class="mt-2"/>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                        <div class="mt-2 flex flex-wrap">-->
<!--                                            <div-->
<!--                                                v-for="(image,index) in imageFiles.galleryFilePreview"-->
<!--                                                class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">-->
<!--                                                <img v-if="image.indexOf('image')>1" class="w-24" :src="image.split('_')[0]">-->
<!--                                                <video controls v-if="image.indexOf('video')>1">-->
<!--                                                    <source :src="image.split('_')[0]">-->
<!--                                                </video>-->
<!--                                                <span class="material-icons text-gray-600 shadow-md cursor-pointer"-->
<!--                                                      @click="deleteGalleryRow(index)"-->
<!--                                                      style="position: absolute;margin-top: 46px;">-->
<!--                                                        <i>close</i>-->
<!--                                                    </span>-->
<!--                                                <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm[`gallery.${index}`]"-->
<!--                                                                 class="mt-2"/>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                        <div class="mt-2 mr-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">-->
<!--                                            <div class="space-y-1 text-center">-->
<!--                                                <svg class="mx-auto h-12 w-12 text-gray-400"-->
<!--                                                     stroke="currentColor"-->
<!--                                                     fill="none" viewBox="0 0 48 48" aria-hidden="true">-->
<!--                                                    <path-->
<!--                                                        d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"-->
<!--                                                        stroke-width="2" stroke-linecap="round"-->
<!--                                                        stroke-linejoin="round"/>-->
<!--                                                </svg>-->
<!--                                                <div class="flex text-sm text-gray-600">-->
<!--                                                    <label for="gallery"-->
<!--                                                           class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">-->
<!--                                                        <span>انتخاب گالری</span>-->
<!--                                                        <input type="file"-->
<!--                                                               ref="gallery"-->
<!--                                                               id="gallery"-->
<!--                                                               name="gallery[]"-->
<!--                                                               @change="onUploadFilesChange"  multiple-->
<!--                                                               style="display:none">-->

<!--                                                    </label>-->
<!--                                                </div>-->
<!--                                                <p class="text-xs text-gray-500">-->
<!--                                                    تصویر-->
<!--                                                </p>-->

<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                    <div class="col-span-6 sm:col-span-2">-->
<!--                                        <div class=" flex mt-3">-->
<!--                                            <input-->
<!--                                                type="checkbox"-->
<!--                                                v-model="adsStoreForm.show_info"-->
<!--                                                class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"-->
<!--                                            >-->
<!--                                            <label for="role_id"-->
<!--                                                   class="ml-3 block text-sm font-medium text-gray-700">-->
<!--                                                آیا اطلاعات تماس نمایش داده شود؟-->
<!--                                            </label>-->
<!--                                        </div>-->
<!--                                        <div class=" flex mt-3">-->
<!--                                            <input-->
<!--                                                type="checkbox"-->
<!--                                                v-model="adsStoreForm.is_request"-->
<!--                                                class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"-->
<!--                                            >-->
<!--                                            <label for="role_id"-->
<!--                                                   class="ml-3 block text-sm font-medium text-gray-700">-->
<!--                                                آیا آگهی درخواست است؟-->
<!--                                            </label>-->
<!--                                            <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['is_request']"-->
<!--                                                             class="mt-2"/>-->
<!--                                        </div>-->
<!--                                        <div class=" flex mt-3">-->
<!--                                            <input-->
<!--                                                type="checkbox"-->
<!--                                                v-model="adsStoreForm.instantaneous"-->
<!--                                                class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"-->
<!--                                            >-->
<!--                                            <label for="role_id"-->
<!--                                                   class="ml-3 block text-sm font-medium text-gray-700">-->
<!--                                                ثبت آگهی بصورت آگهی فوری؟-->
<!--                                            </label>-->
<!--                                            <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm['instantaneous']"-->
<!--                                                             class="mt-2"/>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div v-if="step===2" class="w-full">-->
<!--                                    <div v-for="(item,key) in formOptions" class="grid md:grid-cols-6 grid-cols-6 gap-6 mt-3">-->
<!--                                        <div v-if="item.form_option.type==='textarea'" class="col-span-3 sm:col-span-3">-->
<!--                                            <label class="p-2 text-gray-600 ">{{item.form_option.name}}</label>-->
<!--                                            <textarea-->
<!--                                                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"-->
<!--                                                :placeholder="item.form_option.name"-->
<!--                                                v-model="adsStoreForm.extraData[item.form_option.id]"-->
<!--                                            ></textarea>-->
<!--                                        </div>-->
<!--                                        <div v-if="item.form_option.type==='checkbox'"-->
<!--                                             class="col-span-6 sm:col-span-6">-->
<!--                                            <span>{{item.form_option.name}}</span>-->
<!--                                            <div-->
<!--                                                v-for="(checkboxItem) in item.form_option.valueDecode"-->
<!--                                                class="col-3 sm:col-span-3 flex">-->
<!--                                                <input-->
<!--                                                    type="checkbox"-->
<!--                                                    :value="checkboxItem"-->
<!--                                                    v-model="adsStoreForm.extraData[item.form_option.id]"-->
<!--                                                    class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"-->
<!--                                                >-->
<!--                                                <label for="role_id"-->
<!--                                                       class="ml-3 block text-sm font-medium text-gray-700">-->
<!--                                                    {{checkboxItem}}-->
<!--                                                </label>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                        <div v-if="item.form_option.type==='text'" class="col-span-3 sm:col-span-3">-->
<!--                                            <label class="p-2 text-gray-600 ">{{item.form_option.name}}</label>-->
<!--                                            <input type="text"-->
<!--                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"-->
<!--                                                   :placeholder="item.form_option.name"-->
<!--                                                   v-model="adsStoreForm.extraData[item.form_option.id]"-->
<!--                                            />-->
<!--                                        </div>-->
<!--                                        <div v-if="item.form_option.type==='number'" class="col-span-3 sm:col-span-3">-->
<!--                                            <label class="p-2 text-gray-600 ">{{item.form_option.name}}</label>-->
<!--                                            <input type="number"-->
<!--                                                   class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"-->
<!--                                                   :placeholder="item.form_option.name"-->
<!--                                                   v-model="adsStoreForm.extraData[item.form_option.id]"-->
<!--                                            />-->
<!--                                        </div>-->
<!--                                        <div v-if="item.form_option.type==='select'" class="col-span-3 sm:col-span-3">-->
<!--                                            <label class="p-2 text-gray-600 ">{{item.form_option.name}}</label>-->
<!--                                            <select type="number"-->
<!--                                                    class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"-->
<!--                                                    :placeholder="item.form_option.name"-->
<!--                                                    v-model="adsStoreForm.extraData[item.form_option.id]"-->
<!--                                            >-->
<!--                                                <option value="null">انتخاب کنید</option>-->
<!--                                                <option  v-for="(checkboxItem) in item.form_option.valueDecode" :key="checkboxItem" :value="checkboxItem">{{checkboxItem}}</option>-->
<!--                                            </select>-->
<!--                                        </div>-->
<!--                                        <jet-input-error v-if="$page.props.errorBags.adsStoreForm" :message="$page.props.errorBags.adsStoreForm[`extraData.${key}`]"-->
<!--                                                         class="mt-2"/>-->

<!--                                    </div>-->
<!--                                    <hr class="m-3">-->
<!--                                    <div class="sm:col-span-6 col-span-6 border-b border-gray-500 mt-4 ">-->
<!--                                        <label>امکانات و ویژگی ها:</label>-->
<!--                                        <div class="mt-4 mb-4 col-12 md:col-span-6 grid-cols-6 grid md:grid-cols-6 gap-6">-->
<!--                                            <div v-for="(item,key) in properties"  class="col-span-3 sm:col-span-3 flex">-->
<!--                                                <input-->
<!--                                                    name="role_id"-->
<!--                                                    id="role_id"-->
<!--                                                    type="checkbox"-->
<!--                                                    :value="item.id"-->
<!--                                                    v-model="adsStoreForm.property_id"-->
<!--                                                    class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"-->
<!--                                                >-->
<!--                                                <label for="role_id"-->
<!--                                                       class="ml-3 block text-sm font-medium text-gray-700">-->
<!--                                                    {{item.title}}-->
<!--                                                </label>-->
<!--                                                <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm[`property_id.${key}`]"-->
<!--                                                                 class="mt-2"/>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="col-6 sm:col-span-6 text-left mt-3">-->
<!--                                    <button type="submit" v-if="step>1"-->
<!--                                            class="inline-flex justify-center bg-yellow-300 sm:bg-transparent py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md hover:bg-yellow-400 focus:outline-none hover:text-white focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 ml-2"-->
<!--                                            v-on:click="step=step-1">-->
<!--                                        قبلی-->
<!--                                    </button>-->
<!--                                    <button type="submit" v-if="step<2"-->
<!--                                            class="inline-flex justify-center py-2 px-4 bg-yellow-300 border border-transparent shadow-sm text-sm font-medium rounded-md hover:bg-yellow-400 focus:outline-none hover:text-white focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 ml-2"-->
<!--                                            v-on:click="step=step+1">-->
<!--                                        بعدی-->
<!--                                    </button>-->
<!--                                    <button type="submit" v-if="step===2"-->
<!--                                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"-->
<!--                                            v-on:click="submitAdsStoreForm">-->
<!--                                        ثبت اطلاعات-->
<!--                                    </button>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
                </div>
            </div>
        </template>
    </front-main-layout>
</template>

<script>
import JetButton from '@/Jetstream/Button';
import JetInputError from '@/Jetstream/InputError';
import JetSecondaryButton from '@/Jetstream/SecondaryButton'
import Button from "../../Jetstream/Button";
import Label from "../../Jetstream/Label";
import Editor from '@tinymce/tinymce-vue';
import FrontMainLayout from "../../Layouts/FrontMainLayout";
import myMixin from "../../myMixin";
import AdsForm from "../Components/AdsForm";

export default {
    name: "AdsSubmit",
    components: {AdsForm, FrontMainLayout, Label, Button, JetButton, JetInputError, JetSecondaryButton,'editor': Editor,},
    mixins:[myMixin],
    props: {
        provinces:Array,
        cities:Array,
        types:Array,
        categories:Array,
    },
    data() {
        return {
            statuses:[
                {id:0,title:'غیرفعال'},
                {id:1,title:'فعال'},
                {id:2,title:'معلق'},
            ],
            step:1,
            CurrentCities:null,
            provinceBd:null,
            formOptions:[],
            properties:[],
            imageFiles: {
                imageFilePreview: '',
                galleryFilePreview:new Array()
            },
            fileUploadErrors: {
                image: '',
            },
            adsStoreForm: this.$inertia.form({
                '_method': 'POST',
                type_id:null,
                show_info:false,
                lat:'36.2461384',
                lng:'50.1852727',
                is_request:false,
                title: '',
                category_id:this.searchUrl('id'),
                description:'',
                address: '',
                province_id:null,
                city_id:null,
                gallery:new Array(),
                pic:null,
                extraData:new Object(),
                property_id:[],
                agreement_amount:false,
                amount:null,
                instantaneous:false,
                is_vip:false,

            }, {
                bag: 'adsStoreForm',
                resetOnSuccess: false
            })
        }
    },
     created() {
        let css=document.createElement('link')
        css.setAttribute('href','https://api.cedarmaps.com/cedarmaps.js/v1.8.0/cedarmaps.css')
        css.setAttribute('rel','stylesheet')
        document.head.appendChild(css)
        let script=document.createElement('script')
        script.setAttribute('src','https://api.cedarmaps.com/cedarmaps.js/v1.8.0/cedarmaps.js')
        document.head.appendChild(script)
    },
    async mounted() {
        setTimeout(()=>{
            let marker=null
            L.cedarmaps.accessToken = "196066ad375f95ed4c14b7eaaa2f7457af233d76"; // See the note below on how to get an access token
            var tileJSONUrl = 'https://api.cedarmaps.com/v1/tiles/cedarmaps.streets.json?access_token=' + L.cedarmaps.accessToken;
            var map = L.cedarmaps.map('map1', tileJSONUrl, {
                scrollWheelZoom: true
            }).setView([this.adsStoreForm.lat, this.adsStoreForm.lng], 15);
            marker=L.marker([this.adsStoreForm.lat,this.adsStoreForm.lng]).addTo(map);
            setTimeout(function(){ map.invalidateSize()}, 500);
            const app=this
            this.get_my_location();
            map.on('move',function (e) {
                app.adsStoreForm.lat = e.target.getCenter().lat;
                app.adsStoreForm.lng = e.target.getCenter().lng;
                marker.setLatLng({lat:app.adsStoreForm.lat,lng:app.adsStoreForm.lng});
            });
        },3000)
    },
    methods: {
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
            this.adsStoreForm.lat=position.coords.latitude;
            this.adsStoreForm.lng=position.coords.longitude;
            if(map!=null){
                map.panTo(new L.LatLng(this.adsStoreForm.lat,this.adsStoreForm.lng));
                marker.setLatLng({lat:this.adsStoreForm.lat,lng:this.adsStoreForm.lng});
            }
        },
        getFormOptions(){
            axios.get(route('dashboard.getCategoryFormOptions',{id:this.adsStoreForm.category_id})).then(response=>{
                console.log(response)
                this.formOptions=response.data.formOptions
                this.properties=response.data.property
                this.formOptions.forEach(item=>{
                    if (item.form_option.type==='checkbox' || item.form_option.type==='radio')
                    {
                        this.adsStoreForm.extraData[item.form_option.id]=new Array()
                    }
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
                if (files[i].size > (this.$page.props.configs.maximumUploadSize * 1024)) {
                    this.fileUploadErrors.image = 'فایل انتخاب شده نباید بیشتر از '
                        + this.$page.props.configs.maximumUploadSize
                        + 'کیلوبایت باشد.';
                    return;
                }
                this.fileUploadErrors.image = '';
                this.adsStoreForm.gallery.push(files[i]);
                this.imageFiles.galleryFilePreview.push(URL.createObjectURL(files[i])+'_'+files[i].type);
            }
        },
        deleteGalleryRow(key){
            const arr=this.adsStoreForm.gallery;
            const arr2=this.imageFiles.galleryFilePreview;
            let i = 0;
            for (i; i < arr.length; i++) {
                if (i === key) {
                    arr.splice(i, 1);
                }
            }
            for (i; i < arr2.length; i++) {
                if (i === key) {
                    arr2.splice(i, 1);
                }
            }
        },
        setCity(){

            this.CurrentCities = this.cities.filter(city => city.province_id==this.adsStoreForm.province_id)
        },
        onImageFile1Change(e) {
            const file = e.target.files[0];
            if (file.size > (this.$page.props.configs.maximumUploadSize * 1024)) {
                this.fileUploadErrors.image = 'فایل انتخاب شده نباید بیشتر از '
                    + this.$page.props.configs.maximumUploadSize
                    + 'کیلوبایت باشد.';
                return;
            }
            this.fileUploadErrors.image = '';
            this.adsStoreForm.pic = e.target.files[0];
            this.imageFiles.imageFilePreview = URL.createObjectURL(file);
        },
        submitAdsStoreForm() {
            this.adsStoreForm.post(route('adsStore'), {
                onError: ()=> this.step=1,
                preserveScroll: true
            })
        },
        returnModel(key){
            this.adsStoreForm.extraData.some(i=>i===key) ? '' : this.adsStoreForm.extraData[key]=[0]
            //
            // return this.adsStoreForm.extraData.find(i=>i===key);
        },
        // returnFormOption(formOption){
        //     let model='adsStoreForm.'+formOption.key
        //     switch (formOption.type) {
        //         case 'text':
        //             return '<input v-model="'+model+'" placeholder="'+formOption.name+'" ' +
        //                 'class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"\n>'
        //         break;
        //         case 'checkbox':
        //             return ' <input\n' +
        //                 '         type="checkbox"\n' +
        //                 '         :value="'+formOption.valueDecode+'"\n' +
        //                 '         v-model="'+model+'"\n' +
        //                 '         class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"\n' +
        //                 '            >\n' +
        //                 '    <label for="role_id"\n' +
        //                 '         class="ml-3 block text-sm font-medium text-gray-700">\n' +formOption.valueDecode+ '</label>'
        //     }
        // }
        // text
        // textarea
        // number
        // checkbox
        // radio
        // select
    }
}
</script>

<style scoped lang="css">
.active{
    position: relative;
}
.active::before{
    content: "";
    position: absolute;
    background-color: #6366f19e;
    width: 200px;
    height: 4px;
    top: 25%;
    left: 56px;
    transition: right;
}
@media (max-width: 768px) {
    .active::before{
        width: 100%;
    }
}
</style>
