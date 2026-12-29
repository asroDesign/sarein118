<details class="listing-actions">
    <summary>مدیریت آگهی</summary>
    <form method="post" action="{{ route('dashboard.ads.status',$ad->id) }}">
        @csrf @method('PUT')
        @if((int)$ad->status !== 2)<button name="status" value="2">تعلیق آگهی</button>@endif
        @if((int)$ad->status !== 1)<button name="status" value="1">{{ (int)$ad->status === 2 ? 'رفع تعلیق و انتشار' : 'انتشار آگهی' }}</button>@endif
    </form>
    @foreach(['is_certified'=>['ثبت تأیید گواهی‌شده','حذف تأیید گواهی‌شده'], 'is_vip'=>['برجسته کردن','حذف از برجسته‌ها']] as $field=>$labels)
        <form method="post" action="{{ route('dashboard.ads.label',$ad->id) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="label" value="{{ $field }}">
            <button name="enabled" value="{{ $ad->$field ? 0 : 1 }}">{{ $labels[$ad->$field ? 1 : 0] }}</button>
        </form>
    @endforeach
    <form method="post" action="{{ route('dashboard.ads.destroy',$ad->id) }}" data-delete-listing>
        @csrf @method('DELETE')
        <button class="text-error"><svg class="p-icon" aria-hidden="true"><use href="/estate/solar.svg#i-delete"/></svg> حذف آگهی</button>
    </form>
</details>
