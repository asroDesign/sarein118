(() => {
    const form = document.querySelector('[data-estate-form]');
    if (!form) return;
    const description = form.querySelector('#listing-description');
    if (description && window.tinymce) {
        description.removeAttribute('required');
        window.tinymce.init({
            target: description,
            height: 320,
            menubar: false,
            branding: false,
            promotion: false,
            directionality: 'rtl',
            plugins: 'lists table code wordcount',
            toolbar: 'undo redo | blocks | bold italic underline | alignright aligncenter alignleft | bullist numlist | table | removeformat | code',
            block_formats: 'متن=p;عنوان ۲=h2;عنوان ۳=h3;نقل‌قول=blockquote',
            content_style: 'body { direction: rtl; text-align: right; font-family: Tahoma, Arial, sans-serif; font-size: 14px; line-height: 1.9; }',
            setup(editor) {
                editor.on('change input undo redo', () => {
                    editor.save();
                    form.querySelector('[data-description-error]').hidden = true;
                });
            }
        });
    }
    const province = form.elements.province_id;
    const city = form.elements.city_id;
    const cities = Array.from(city.options).slice(1).map(option => option.cloneNode(true));
    function updateCities() {
        const selected = city.value;
        city.replaceChildren(new Option(province.value ? 'انتخاب شهر' : 'ابتدا استان را انتخاب کنید', ''));
        cities.filter(option => option.dataset.province === province.value).forEach(option => city.add(option.cloneNode(true)));
        city.value = Array.from(city.options).some(option => option.value === selected) ? selected : '';
        city.disabled = !province.value;
    }
    province.addEventListener('change', updateCities);
    updateCities();
    const category = form.elements.category_id;
    function updateAmenities() {
        form.querySelectorAll('[data-category]').forEach(label => {
            const available = label.dataset.category === category.value;
            label.hidden = !available;
            label.querySelector('input').disabled = !available;
        });
        form.querySelectorAll('[data-category-option]').forEach(field => {
            const available = field.dataset.category === category.value;
            field.hidden = !available;
            field.querySelectorAll('input,select,textarea').forEach(input => { input.disabled = !available; });
        });
    }
    category.addEventListener('change', updateAmenities);
    updateAmenities();
    const amount = form.elements.amount;
    const agreement = form.elements.agreement_amount;
    function updatePrice() {
        const kind=form.elements.type_id.selectedOptions[0]?.dataset.kind;
        const rental=['monthly','deposit'].includes(kind);
        for (const [input,visible] of [[amount,!rental],[form.elements.deposit_amount,rental],[form.elements.monthly_rent,kind==='monthly']]) {
            input.closest('label').hidden=!visible;
            input.disabled=!visible || agreement.checked;
            input.required=!input.disabled;
        }
    }
    form.elements.type_id.addEventListener('change',updatePrice);
    agreement.addEventListener('change', updatePrice);
    updatePrice();
    let previews = [];
    const pickers = Array.from(form.querySelectorAll('[data-image-picker]'));
    function previewImages() {
        previews.forEach(url => URL.revokeObjectURL(url)); previews = [];
        const container = form.querySelector('[data-image-previews]'); container.replaceChildren();
        const errors = [];
        const totalBytes = pickers.reduce((total,picker) => total + Array.from(picker.files).reduce((sum,file) => sum+file.size,0),0);
        pickers.forEach(picker => {
            const files = Array.from(picker.files);
            const invalid = files.some(file => file.size > 2 * 1024 * 1024 || !['image/jpeg','image/png','image/webp'].includes(file.type));
            const error = totalBytes > 6 * 1024 * 1024 ? 'حجم مجموع تصاویر نباید بیشتر از ۶ مگابایت باشد.' : files.length > 8 ? 'حداکثر ۸ تصویر گالری انتخاب کنید.' : invalid ? 'تصاویر باید JPG، PNG یا WebP و حداکثر ۲ مگابایت باشند.' : '';
            picker.setCustomValidity(error); if (error) errors.push(error);
            if (!error) files.forEach(file => { const url = URL.createObjectURL(file); previews.push(url); const image = document.createElement('img'); image.src = url; image.alt = 'پیش‌نمایش تصویر انتخاب‌شده'; container.appendChild(image); });
        });
        form.querySelector('[data-upload-error]').textContent = errors.join(' ');
    }
    pickers.forEach(picker => picker.addEventListener('change',previewImages));
    form.addEventListener('submit', event => {
        window.tinymce?.triggerSave();
        const editor = window.tinymce?.get('listing-description');
        if (editor && !editor.getContent({ format: 'text' }).replace(/\u00a0/g, ' ').trim()) {
            event.preventDefault();
            form.querySelector('[data-description-error]').hidden = false;
            editor.focus();
            return;
        }
        const button = form.querySelector('[data-submit-listing]');
        button.disabled = true;
        button.textContent = 'در حال ثبت آگهی…';
    });
    window.addEventListener('pageshow', () => { const button = form.querySelector('[data-submit-listing]'); button.disabled=false; button.textContent='ثبت آگهی برای بررسی ←'; });
    document.querySelector('.form-errors')?.focus();
})();
