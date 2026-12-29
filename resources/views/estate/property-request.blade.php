<section class="s118-container py-8" id="property-request" aria-labelledby="property-request-title">
    <div class="panel request-box">
        <div>
            <span class="s118-eyebrow">جستجوی اختصاصی ملک</span>
            <h2 id="property-request-title">ملک دلخواهتان را پیدا نکردید؟</h2>
            <p>مشخصات ملک مورد نظرتان را بنویسید تا برای معرفی گزینه‌های مناسب با شما تماس بگیریم.</p>
            <p class="fine mt-3">شماره تماس و توضیحات شما عمومی نمی‌شود و فقط در اختیار تیم پیگیری قرار می‌گیرد.</p>
        </div>
        @if(session('property_requested'))
            <div class="notice" role="status">درخواست شما ثبت شد. برای پیگیری با شما تماس می‌گیریم.</div>
        @elseif($cities->isEmpty() || $categories->isEmpty())
            <p class="notice">ثبت درخواست آنلاین فعلاً در دسترس نیست. لطفاً با دفتر تماس بگیرید.</p>
        @else
            <form action="{{ route('estate.requests.store') }}" method="post" class="submission-fields">
                @csrf
                @if($errors->propertyRequest->any())
                    <div class="span-all form-errors" role="alert">
                        @foreach($errors->propertyRequest->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                @endif
                <label>شهر مورد نظر
                    <select name="city_id" required>
                        <option value="">انتخاب شهر</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}" {{ old('city_id') == $city->id ? 'selected' : '' }}>{{ $city->title }}</option>
                        @endforeach
                    </select>
                </label>
                <label>دسته‌بندی ملک
                    <select name="category_id" required>
                        <option value="">انتخاب دسته‌بندی</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->title }}</option>
                        @endforeach
                    </select>
                </label>
                <details class="span-all">
                    <summary class="cursor-pointer text-primary">بودجه، متراژ و امکانات برای تطبیق دقیق‌تر (اختیاری)</summary>
                    <div class="grid sm:grid-cols-2 gap-4 mt-4">
                        <label>نام و نام خانوادگی<input name="name" maxlength="100" autocomplete="name" value="{{ old('name') }}"></label>
                        <label>محله<input name="district" maxlength="100" value="{{ old('district') }}"></label>
                        <label>نوع معامله<select name="type_id"><option value="">فرقی ندارد</option>
                        @foreach($types as $type)<option value="{{ $type->id }}" {{ old('type_id') == $type->id ? 'selected':'' }}>{{ $type->title }}</option>@endforeach
                        </select></label>
                        @foreach(['rooms'=>'تعداد اتاق','min_budget'=>'حداقل بودجه (تومان)','max_budget'=>'حداکثر بودجه (تومان)','min_area'=>'حداقل متراژ','max_area'=>'حداکثر متراژ'] as $key=>$title)
                            <label>{{ $title }}<input name="{{ $key }}" inputmode="numeric" dir="ltr" value="{{ old($key) }}"></label>
                        @endforeach
                    </div>
                    <div class="flex flex-wrap gap-3 mt-4">@foreach($amenities as $feature)<label><input type="checkbox" name="amenities[]" value="{{ $feature->id }}">{{ $feature->title }}</label>@endforeach</div>
                </details>
                <label class="span-all">ویژگی‌های مد نظر
                    <textarea name="requirements" required rows="3" maxlength="2000" placeholder="مثلاً آپارتمان دوخوابه، حدود ۹۰ متر، با آسانسور و پارکینگ، نزدیک مرکز شهر">{{ old('requirements') }}</textarea>
                </label>
                <label>شماره همراه
                    <input type="tel" name="mobile" autocomplete="tel-national" dir="ltr" required maxlength="11" placeholder="09123456789" value="{{ old('mobile') }}">
                </label>
                <button type="submit" class="button self-end"><svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-send"/></svg>ثبت درخواست ملک</button>
            </form>
        @endif
    </div>
</section>
