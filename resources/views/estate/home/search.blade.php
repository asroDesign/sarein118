{{-- SEARCH --}}
<section class="s118-search-section">
    <div class="s118-container">
        <div class="s118-search-heading">
            <div>
                <span class="s118-eyebrow">جستجوی هوشمند املاک</span>
                <h2>دنبال چه ملکی در سرعین هستید؟</h2>
            </div>
            <p>با انتخاب نوع ملک و بودجه، سریع‌تر به نتیجه برسید.</p>
        </div>

        <form action="{{ url()->current() }}#listings" method="get"
              class="s118-search-form">

            <div class="s118-search-fields">
                <label>
                    <span>عنوان ملک یا محله</span>
                    <input
                        type="search"
                        name="q" list="estate-hints" autocomplete="off"
                        value="{{ request('q') }}"
                        maxlength="120"
                        placeholder="مثلاً خرید آپارتمان در سرعین"
                    >
                </label>

                <label>
                    <span>استان</span>
                    <select name="province">
                        <option value="">همه استان‌ها</option>
                        @foreach($provinces as $province)
                            <option value="{{ $province->id }}"
                                {{ request('province') == $province->id ? 'selected' : '' }}>
                                {{ $province->title }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label>
                    <span>نوع ملک</span>
                    <select name="category">
                        <option value="">همه دسته‌ها</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->title }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <button type="submit" class="s118-btn s118-btn-primary">
                    جستجوی ملک
                </button>
            </div>

            <datalist id="estate-hints"></datalist>
            <div class="flex flex-wrap gap-3 mt-3 text-xs items-center">
                <button type="button" class="text-primary" data-save-search>ذخیره جستجو در دستگاه</button>
                <button type="button" data-clear-search>پاک کردن سوابق</button>
                <div data-searches class="flex flex-wrap gap-2"></div>
            </div>
            <details class="s118-advanced-search" {{ request()->anyFilled(['type','min','max','rent_max','deposit_max','city'])?'open':'' }}>
                <summary>فیلترهای بیشتر و محدوده قیمت</summary>

                <div class="s118-search-fields s118-advanced-fields">
                    <label>
                        <span>شهر</span><select name="city"><option value="">همه شهرها</option>
                        @foreach($cities as $option)<option value="{{ $option->id }}" {{ request('city')==$option->id?'selected':'' }}>{{ $option->title }}</option>@endforeach</select>
                    </label><label>
                        <span>نوع معامله</span>
                        <select name="type">
                            <option value="">همه موارد</option>
                            @foreach($types as $type)
                                <option data-kind="{{ $type->market_kind }}" value="{{ $type->id }}"
                                    {{ request('type') == $type->id ? 'selected' : '' }}>
                                    {{ $type->title }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        <span>حداکثر ودیعه (تومان)</span><input name="deposit_max" type="number" min="0" value="{{ request('deposit_max') }}"></label>
                    <label><span>حداکثر اجاره ماهانه (تومان)</span><input name="rent_max" type="number" min="0" value="{{ request('rent_max') }}"></label>
                    <label><span>حداقل قیمت خرید (تومان)</span>
                        <input type="number" name="min" min="0"
                               value="{{ request('min') }}"
                               placeholder="حداقل بودجه">
                    </label>

                    <label>
                        <span>حداکثر قیمت خرید (تومان)</span>
                        <input type="number" name="max" min="0"
                               value="{{ request('max') }}"
                               placeholder="حداکثر بودجه">
                    </label>

                    <label>
                        <span>مرتب‌سازی</span>
                        <select name="sort">
                            <option value="newest"
                                {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>
                                جدیدترین آگهی
                            </option>
                            <option value="cheapest"
                                {{ request('sort') === 'cheapest' ? 'selected' : '' }}>
                                ارزان‌ترین
                            </option>
                            <option value="expensive"
                                {{ request('sort') === 'expensive' ? 'selected' : '' }}>
                                گران‌ترین
                            </option>
                        </select>
                    </label>
                </div>
            </details>
        </form>
    </div>
</section>
