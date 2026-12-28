<template>
    <Dashboard>
        <template #breadcrumb> / ثبت پلان جدید</template>
        <template #dashboardContent>
            <div class="flex grid-cols-3 gap-16 justify-center justify-between " style="width: 75%;margin: 1.3rem auto">
                <div class="grid" style="justify-items: center">
                    <div
                        class="rounded-full shadow-md" style="height: 30px; width: 30px" :class="step>=1 ? 'bg-indigo-400' : 'bg-indigo-300'" :style="step===1 ? 'background-color:#6876f7' : ''"
                    ></div>
                    <span class="mt-2" style="width: max-content;">اطلاعات پایه</span>
                </div>
                <div class="grid" style="justify-items: center" :class="step>=2 ? 'active' :''" >

                    <div
                        class="rounded-full shadow-md" style="height: 30px; width: 30px" :class="step>=2 ? 'bg-indigo-400' : 'bg-gray-200' " :style="step===2 ? 'background-color:#6876f7' : ''"
                    ></div>
                    <span class="mt-2" style="width: max-content;">امکانات پلان</span>
                </div>
                <div class="grid" style="justify-items: center;width: 60px" :class="step>=3 ? 'active' :''">
                    <div
                        class="rounded-full shadow-md" style="height: 30px; width: 30px" :class="step>=3 ? 'bg-indigo-400' : 'bg-gray-200'" :style="step===3 ? 'background-color:#6876f7' : ''"
                    ></div>
                    <span class="mt-2">بازبینی </span>
                </div>
            </div>
            <div>
                <div v-if="step===1" class="md:grid md:grid-cols-3 md:gap-6 bg-gray-300  rounded-lg">
                    <div class="md:col-span-1 m-2">
                        <div class="px-4 sm:px-0 text-justify">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">اطلاعات پلان جدید</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                در صورتی که نیاز باشد تغییراتی انجام دهید از همین قسمت می توانید آن را اعمال کنید
                            </p>
                            <p class="mt-5 text-sm text-gray-600">
                                برای تغییرات جزئیات پلان ها به صفحه قبل برگردید.
                            </p>
                        </div>
                    </div>
                    <div class="mt-5 md:mt-0 md:col-span-2">
                        <div class="shadow sm:rounded-md sm:overflow-hidden m-2">
                            <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                                <div class="grid md:grid-cols-6 gap-6">
                                    <div class="col-3 sm:col-span-3">
                                        <label for="name" class="block text-sm font-medium text-gray-700">
                                            عنوان پلان:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="نام"
                                               ref="name"
                                               id="name"
                                               v-model="planForm.title"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['title']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="name" class="block text-sm font-medium text-gray-700">
                                            نام انگلیسی:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="نام انگلیسی"
                                               ref="ename"
                                               id="ename"
                                               v-model="planForm.ename"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['ename']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="name" class="block text-sm font-medium text-gray-700">
                                            مدت زمان قابل استفاده(ماه):
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="مدت زمان قابل استفاده"
                                               ref="ex_date"
                                               id="ex_date"
                                               v-model="planForm.ex_date"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['ex_date']"
                                                         class="mt-2"/>
                                    </div>

                                    <div class="col-3 sm:col-span-3">
                                        <label for="amount" class="block text-sm font-medium text-gray-700">
                                            قیمت (ریال):
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder=" قیمت"
                                               ref="amount"
                                               id="amount"
                                               v-model="planForm.amount"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['amount']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="offer" class="block text-sm font-medium text-gray-700">
                                            تخفیف:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder=" تخفیف"
                                               ref="offer"
                                               id="offer"
                                               v-model="planForm.offer"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['offer']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-12 sm:col-span-6">
                                        <label for="description" class="block text-sm font-medium text-gray-700">
                                            توضیحات :
                                        </label>
                                        <textarea v-model="planForm.description" id="description"
                                                  class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                        ></textarea>
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['description']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-6">
                                        <div class="sm:col-span-2">
                                            <div
                                                class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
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
                                                            <span>انتخاب فایل</span>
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
                                                    <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['pic']"
                                                                     class="mt-2"/>
                                                    <jet-input-error
                                                        :message="fileUploadErrors.image"
                                                        class="mt-2"/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-3 sm:col-span-3">
                                        <label for="type" class="block text-sm font-medium text-gray-700">
                                            نوع پلان:
                                        </label>
                                        <select id="type" name="plan_type_id" ref="plan_type_id"
                                                v-model="planForm.plan_type_id"
                                                autocomplete="plan_type_id"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="null">انتخاب نوع پلان</option>

                                            <option v-for="item in planTypes" :key="item.id"
                                                    :value="item.id">
                                                {{item.title}}
                                            </option>
                                        </select>
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['plan_type_id']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-2 sm:col-span-2">
                                        <label for="status" class="block text-sm font-medium text-gray-700">
                                            وضعیت:
                                        </label>
                                        <select id="status" name="status" ref="status"
                                                v-model="planForm.status"
                                                autocomplete="status"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="null">وضعیت انتشار</option>
                                            <option v-for="status in statuses" :key="status.id"
                                                    :value="status.id">
                                                {{status.name}}
                                            </option>
                                        </select>
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['status']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="sm:col-span-6 border-b border-gray-500">

                                    </div>
                                    <div class="col-6 sm:col-span-6 text-left">
                                        <button type="submit"
                                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                                v-on:click="step=2">
                                            ادامه
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-if="step===2" class="md:grid md:grid-cols-3 md:gap-6 bg-gray-300  rounded-lg">
                    <div class="md:col-span-1 m-2">
                        <div class="px-4 sm:px-0 text-justify">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">اطلاعات پلان جدید</h3>
                            <p class="mt-5 text-sm text-gray-600">
                                پلان دارای چه امکاناتی باشد را می توانید از این قسمت انتخاب نمایید
                            </p>
                        </div>
                    </div>
                    <div class="mt-5 md:mt-0 md:col-span-2">
                        <div class="shadow sm:rounded-md sm:overflow-hidden m-2">
                            <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                                <div class="grid md:grid-cols-6 gap-6">

                                    <div class="sm:col-span-6 border-b border-gray-500">
                                        <div class="mt-4 mb-4 col-12 md:col-span-6 grid md:grid-cols-6 gap-6">
                                            <div v-for="(item,key) in panelParts"  class="col-3 sm:col-span-3 flex">
                                                <input
                                                    name="role_id"
                                                    id="role_id"
                                                    type="checkbox"
                                                    @click="setAttr(item)"
                                                    :checked="planForm.panel_part_id.find(i=>i===item.id) || plan.panelPartIdDecode.find(i=>parseInt(i)===item.id)"
                                                    class="shadow-sm focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 border ml-2"
                                                >

                                                <label for="role_id"
                                                       class="ml-3 block text-sm font-medium text-gray-700">
                                                    {{item.title}}
                                                </label>
                                            </div>
                                            <jet-input-error v-if="$page.props.errorBags.panelForm" :message="$page.props.errorBags.panelForm['panel_part_id']"
                                                             class="mt-2"/>
                                        </div>

                                    </div>
                                    <div class="col-6 sm:col-span-6 text-left">
                                        <button type="submit"
                                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md ml-2 border-indigo-400 hover:text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                                v-on:click="step=1">
                                            قبلی
                                        </button>
                                        <button type="submit"
                                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                                v-on:click="step=3">
                                            ادامه
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-if="step===3" class="md:grid md:grid-cols-3 md:gap-6 bg-gray-300  rounded-lg">
                    <div class="md:col-span-1 m-2">
                        <div class="px-4 sm:px-0 text-justify">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">اطلاعات پلان جدید</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                در این بخش اطلاعات مربوط به پلان جدید را وارد نمایید.
                            </p>
                            <p class="mt-5 text-sm text-gray-600">
                                در مرحله دوم ثبت پلان امکانات پکیج را از لیست انتخاب نمایید.
                            </p>
                            <p class="mt-5 text-sm text-gray-600">
                                لطفا در انتخاب نام پلان دقت شود زیرا که نمی‌توان نام تکراری برای چندین پلان انتخاب کرد
                            </p>
                            <p class="mt-5 text-sm text-gray-600">
                                در صورتی که پلان دارای تخفیف است آن را در قسمت تخفیف وارد نمایید
                            </p>
                        </div>
                    </div>
                    <div class="mt-5 md:mt-0 md:col-span-2">
                        <div class="shadow sm:rounded-md sm:overflow-hidden m-2">
                            <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                                <div class="grid md:grid-cols-6 gap-6">
                                    <div class="col-3 sm:col-span-3">
                                        <label for="name" class="block text-sm font-medium text-gray-700">
                                            عنوان پلان:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="نام"
                                               ref="name"
                                               id="name"
                                               v-model="planForm.title"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['title']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="name" class="block text-sm font-medium text-gray-700">
                                            نام انگلیسی:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="نام انگلیسی"
                                               ref="ename"
                                               id="ename"
                                               v-model="planForm.ename"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['ename']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="name" class="block text-sm font-medium text-gray-700">
                                            مدت زمان قابل استفاده(ماه):
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder="مدت زمان قابل استفاده"
                                               ref="ex_date"
                                               id="ex_date"
                                               v-model="planForm.ex_date"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['ex_date']"
                                                         class="mt-2"/>
                                    </div>

                                    <div class="col-3 sm:col-span-3">
                                        <label for="amount" class="block text-sm font-medium text-gray-700">
                                            قیمت (ریال):
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder=" قیمت"
                                               ref="amount"
                                               id="amount"
                                               v-model="planForm.amount"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['amount']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-3">
                                        <label for="offer" class="block text-sm font-medium text-gray-700">
                                            تخفیف:
                                        </label>
                                        <input type="text"
                                               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                               placeholder=" تخفیف"
                                               ref="offer"
                                               id="offer"
                                               v-model="planForm.offer"
                                        />
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['offer']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-12 sm:col-span-6">
                                        <label for="description" class="block text-sm font-medium text-gray-700">
                                            توضیحات :
                                        </label>
                                        <textarea v-model="planForm.description" id="description"
                                                  class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border-gray-300 rounded-md border"
                                        ></textarea>
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['description']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-3 sm:col-span-6">
                                        <div class="sm:col-span-2">
                                            <div
                                                class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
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
                                                            <span>انتخاب فایل</span>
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
                                                    <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['pic']"
                                                                     class="mt-2"/>
                                                    <jet-input-error
                                                        :message="fileUploadErrors.image"
                                                        class="mt-2"/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-3 sm:col-span-3">
                                        <label for="type" class="block text-sm font-medium text-gray-700">
                                            نوع پلان:
                                        </label>
                                        <select id="type" name="plan_type_id" ref="plan_type_id"
                                                v-model="planForm.plan_type_id"
                                                autocomplete="plan_type_id"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="null">انتخاب نوع پلان</option>

                                            <option v-for="item in planTypes" :key="item.id"
                                                    :value="item.id">
                                                {{item.title}}
                                            </option>
                                        </select>
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['plan_type_id']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="col-2 sm:col-span-2">
                                        <label for="status" class="block text-sm font-medium text-gray-700">
                                            وضعیت:
                                        </label>
                                        <select id="status" name="status" ref="status"
                                                v-model="planForm.status"
                                                autocomplete="status"
                                                class="mt-1 block w-full py-2 px-6 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="null">وضعیت انتشار</option>
                                            <option v-for="status in statuses" :key="status.id"
                                                    :value="status.id">
                                                {{status.name}}
                                            </option>
                                        </select>
                                        <jet-input-error v-if="$page.props.errorBags.planForm" :message="$page.props.errorBags.planForm['status']"
                                                         class="mt-2"/>
                                    </div>
                                    <div class="sm:col-span-6 border-b border-gray-500">

                                    </div>
                                    <div class="col-6 sm:col-span-6 text-left">
                                        <button type="submit"
                                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md border-indigo-400 ml-2 hover:text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                                v-on:click="step=2">
                                            بازگشت
                                        </button>
                                        <button type="submit"
                                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                                v-on:click="submitPlanForm">
                                            ثبت نهایی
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
import ProfileSteps from "../Components/ProfileSteps";

export default {
    name: "PlanEdit",
    components: {ProfileSteps, Dashboard, JetButton, JetInputError, JetSecondaryButton},
    props: {
        planTypes: Object,
        statuses: String,
        panelParts:Array,
        plan:Array,
    },
    data() {
        return {
            photoPreview: null,
            CurrentCities:null,
            provinceBd:null,
            step:1,
            imageFiles: {
                imageFilePreview: this.plan.image,
            },
            fileUploadErrors: {
                image: '',
            },
            planForm: this.$inertia.form({
                '_method': 'PUT',
                title: this.plan.title,
                ename:this.plan.ename,
                ex_date: this.plan.ex_date,
                amount: this.plan.amount,
                offer: this.plan.offer,
                description:this.plan.description,
                pic:null,
                status:this.plan.status,
                plan_type_id:this.plan.plan_type_id,
                panel_part_id:this.plan.panelPartIdDecode,
            }, {
                bag: 'planForm',
                resetOnSuccess: false
            })
        }
    },
    mounted() {
        console.log(this.plan)
    },
    methods: {
        setAttr(item){
            this.planForm.panel_part_id.find(i=>parseInt(i)===item.id)===undefined ? this.planForm.panel_part_id.push(item.id) : this.deleteItem(item.id)
        },
        deleteItem(value){
            const arr=this.planForm.panel_part_id
            var i = 0;
            for (i; i < arr.length; i++) {
                if (parseInt(arr[i]) === value) {
                    arr.splice(i, 1);
                }
            }
            return arr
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
            this.planForm.pic = e.target.files[0];
            this.imageFiles.imageFilePreview = URL.createObjectURL(file);
        },
        submitPlanForm() {
            if (this.$refs.photo) {
                this.planForm.companyLogo = this.$refs.photo.files[0]
            }
            this.planForm.post(route('dashboard.plans.update',{id:this.plan.id}), {
                preserveScroll: true
            }).then(response => {

            })
        }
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
    width: 340px;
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
