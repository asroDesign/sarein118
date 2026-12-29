@extends('estate.panel.layout')
@section('panel-content')
<div class="admin-page"><a class="text-link" href="/dashboard">بازگشت به پنل مدیریت <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg></a><h1>تنظیمات سئو</h1><p>عنوان، توضیحات نتایج جستجو و تصویر اشتراک‌گذاری را مدیریت کنید. خالی گذاشتن فیلدها، مقدار پیش‌فرض را فعال می‌کند.</p><form class="panel admin-form" action="{{ route('estate.seo.update') }}" method="post">@csrf @method('PUT')<h2>صفحهٔ اول</h2>
<label>شماره تماس شناور<input name="ESTATE_PUBLIC_PHONE" type="tel" dir="ltr" pattern="09[0-9]{9}" value="{{ old('ESTATE_PUBLIC_PHONE',$settings['ESTATE_PUBLIC_PHONE']??'09120723513') }}"></label>
<aside class="p-4 border rounded-xl"><small>پیش‌نمایش تقریبی نتیجه جستجو</small><div class="text-blue-700 text-lg" data-title></div><p data-description></p></aside>
<label>عنوان سئو <small>ترجیحاً حدود ۵۰ تا ۶۰ کاراکتر</small><input name="SEO_HOME_TITLE" maxlength="180" value="{{ old('SEO_HOME_TITLE',$settings['SEO_HOME_TITLE']??'') }}"></label><label>توضیحات متا <small>خلاصه‌ای دقیق و جذاب از خدمات سایت</small><textarea name="SEO_HOME_DESCRIPTION" maxlength="250">{{ old('SEO_HOME_DESCRIPTION',$settings['SEO_HOME_DESCRIPTION']??'') }}</textarea></label><label>آدرس کامل تصویر اشتراک‌گذاری<input type="url" name="SEO_SOCIAL_IMAGE" value="{{ old('SEO_SOCIAL_IMAGE',$settings['SEO_SOCIAL_IMAGE']??'') }}" placeholder="https://example.com/image.jpg" dir="ltr"></label><h2>چیدمان صفحه اصلی</h2>
<p>برای تغییر ترتیب، ردیف‌ها را بکشید یا از دکمه‌ها استفاده کنید. جستجو، نتایج و درخواست ملک همیشه در دسترس‌اند.</p>
<div class="space-y-2" data-blocks>
    @foreach(\App\Support\EstateHome::order($settings['ESTATE_BLOCKS'] ?? null) as $key)
        <div draggable="true" class="flex gap-3 items-center p-3 rounded-lg bg-base-200 cursor-grab">
            <input type="hidden" name="blocks[]" value="{{ $key }}">
            <label class="flex-1"><input type="checkbox" name="visible[]" value="{{ $key }}"
                {{ in_array($key,\App\Support\EstateHome::visible($settings['ESTATE_VISIBLE'] ?? null))?'checked':'' }}
                {{ in_array($key,\App\Support\EstateHome::REQUIRED)?'disabled':'' }}>{{ \App\Support\EstateHome::BLOCKS[$key] }}</label>
            <button type="button" data-up>بالاتر</button><button type="button" data-down>پایین‌تر</button>
        </div>
    @endforeach
</div>
<button class="button">ذخیره تنظیمات صفحه اول</button></form>
<h2>رسانه و سئوی آگهی‌ها</h2>@foreach($ads as $ad)<details class="panel" id="listing-{{ $ad->id }}"><summary>{{ $ad->title }} — کد {{ $ad->id }}</summary><form class="admin-form" enctype="multipart/form-data" method="post" action="{{ route('estate.seo.listing',$ad->id) }}">@csrf @method('PUT')<label>ویدئوی معرفی (MP4 تا ۵۰ مگابایت)<input type="file" name="video" accept="video/mp4"></label>
@if($ad->video_path)<label><input type="checkbox" name="remove_video" value="1">حذف ویدئوی فعلی</label>@endif
<details class="space-y-3"><summary>ساخت تور ۳۶۰ درجه · تا پنج نما</summary>
<p>برای هر فضا یک عکس کروی با نسبت ۲ به ۱ (PNG یا JPG، حداکثر ۱۲ مگابایت) انتخاب کنید. ترتیب نمایش از نمای اول است.</p>
@for($i=0;$i<5;$i++)
    <fieldset class="grid md:grid-cols-3 gap-3"><legend>نمای {{ $i+1 }}</legend>
        <label>تصویر<input type="file" name="panorama[{{ $i }}]" accept="image/jpeg,image/png"></label>
        <label>نام فضا<input name="scene_title[{{ $i }}]" maxlength="60" placeholder="مثلاً اتاق نشیمن" value="{{ $ad->tour_scenes[$i]['title']??'' }}"></label>
        <label>زاویه شروع (درجه)<input name="yaw[{{ $i }}]" type="number" min="-180" max="180" value="{{ $ad->tour_scenes[$i]['yaw']??0 }}"></label>
        @if(isset($ad->tour_scenes[$i]))<label><input type="checkbox" name="remove_panorama[{{ $i }}]" value="1">حذف این نما</label>@endif
    </fieldset>
@endfor
</details>
<label>لینک امن تور مجازی ۳۶۰ درجه<input type="url" dir="ltr" name="tour_url" value="{{ $ad->tour_url }}" maxlength="500" placeholder="https://"></label>
<label>عنوان سئو<input name="seo_title" maxlength="180" value="{{ $ad->seo_title }}" placeholder="{{ $ad->title }}"></label><label>توضیحات متا<textarea name="seo_description" maxlength="500">{{ $ad->seo_description }}</textarea></label><label>آدرس تصویر اشتراک‌گذاری<input type="url" name="seo_image" value="{{ $ad->seo_image }}" dir="ltr"></label><label class="check"><input type="checkbox" name="seo_noindex" value="1" {{ $ad->seo_noindex ? 'checked' : '' }}> این آگهی در نتایج موتورهای جستجو نمایش داده نشود (noindex)</label><div><button class="button">ذخیره سئوی آگهی</button> <a href="{{ route('advertisingShow',$ad->id) }}">مشاهده آگهی <svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-arrow"/></svg></a></div></form></details>@endforeach @include('estate.pagination',['paginator'=>$ads])</div>
@endsection
