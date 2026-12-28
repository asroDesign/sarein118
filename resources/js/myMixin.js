
export default {
    data(){
        return{
            siteUrl:'https://api.asrodev.ir/',
            shopPanel:'https://panel.asrodev.ir/',
            statuses:[
                {title:'فعال',id:0},
                {title:'غیرفعال',id:1},
                {title:'',id:2},
                {title:'',id:-1},
                {title:'',id:-2},
                ,            ],
            statusesText:[
                {title:'منتشر شده',id:1},
                {title:'منتشر نشده',id:0},
                {title:'پیش‌نویس',id:-1},
            ],
            tinymceScriptSrc:'/libs/tinymce/js/tinymce/tinymce.min.js',
            editorOptions: {
                height: 400,
                toolbar_mode: 'sliding',
                plugins: '' +
                    'print preview paste importcss searchreplace autolink autosave save ' +
                    'directionality code visualblocks visualchars fullscreen image link media ' +
                    'template codesample table charmap hr pagebreak nonbreaking anchor toc ' +
                    'insertdatetime advlist lists wordcount imagetools textpattern noneditable ' +
                    'help charmap quickbars emoticons',
                directionality :"rtl",
                // images_upload_url: '/api/dashboard/contents/upload',
                images_file_types: 'jpg,svg,webp,png',
                image_class_list: [
                    {title: 'None', value: ''},
                    {title: 'No border', value: 'img_no_border'},
                    {title: 'Green border', value: 'img_green_border'},
                    {title: 'Blue border', value: 'img_blue_border'},
                    {title: 'Red border', value: 'img_red_border'}
                ],
                menubar: false,
                toolbar: 'undo redo | ' +
                    'bold italic underline strikethrough | ' +
                    'fontselect fontsizeselect formatselect | ' +
                    'alignleft aligncenter alignright alignjustify | ' +
                    'outdent indent |  ' +
                    'numlist bullist | ' +
                    'forecolor backcolor removeformat | ' +
                    'image media template link anchor codesample | ' +
                    'charmap emoticons | ' +
                    'fullscreen  preview save print | ' +
                    'ltr rtl',
                font_formats: 'Iran Sanse=IRANSans;B Titr=BTitr;B Nazanin=BNazanin;B Yekan=BYekan;',
                content_css: '/estate/ui.css',
                image_title: true,
                automatic_uploads: true,
                /*
                  URL of our upload handler (for more details check: https://www.tiny.cloud/docs/configure/file-image-upload/#images_upload_url)
                  images_upload_url: 'postAcceptor.php',
                  here we add custom filepicker only to Image dialog
                */
                file_picker_types: 'image',
                /* and here's our custom image picker*/
                file_picker_callback: function (cb, value, meta) {
                    var input = document.createElement('input');
                    input.setAttribute('type', 'file');
                    input.setAttribute('accept', 'image/*');
                    input.onchange = function () {
                        var file = this.files[0];
                        var reader = new FileReader();
                        reader.onload = function () {
                            var id = 'blobid' + (new Date()).getTime();
                            var blobCache =  tinymce.activeEditor.editorUpload.blobCache;
                            var base64 = reader.result.split(',')[1];
                            var blobInfo = blobCache.create(id, file, base64);
                            blobCache.add(blobInfo);
                            cb(blobInfo.blobUri(), { title: file.name });
                        };
                        reader.readAsDataURL(file);
                    };
                    input.click();
                },
                content_style: 'body { font-family:Estate,sans-serif; font-size:14px; padding:16px; line-height:2 }'
            }
        }
    },
    methods:{
        replaceNumber:function (n,locale='fa'){
           if(n!=undefined){
              n=n.toString();
              const find=["0","1","2","3","4","5","6","7","8","9"];
              const replace=["۰","۱","۲","۳","۴","۵","۶","۷","۸","۹"];
              for (let i=0;i<find.length;i++)
              {
                  if (locale==='fa'){
                      n=n.replace(new RegExp(find[i],'g'),replace[i]);
                  }else {
                      n=n.replace(new RegExp(replace[i],'g'),find[i]);
                  }
              }
              return n;
           }
        },
        count_remaining_character() {
            var max_length = 150;
            let el=document.getElementById('character_count')
            var character_entered = document.getElementById('description').value.length;
            var character_remaining = max_length - character_entered;
            el.innerHTML=this.replaceNumber(character_remaining)+'کاراکتر';
            if(max_length < character_entered) {
                el.style.color='#FF0000';
            } else {
                el.style.color='#A0A0A0';
            }
        },
        validateEmailAddress(email){
            if(/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(email))
            {
                document.getElementById('share_link_error').innerText='';
                return true;
            }
            else{
                document.getElementById('share_link_error').innerText='آدرس ایمیل وارد شده معتبر نمی باشد';
                return false;
            }
        },
        statusColors(status) {
            switch (status) {
                case 0:
                    return 'bg-yellow-100 text-yellow-800';
                case 1:
                    return 'bg-green-100 text-green-800';
                case 2:
                    return 'bg-red-100 text-red-800';
            }
        },
        get_url_param_single(key,value,repet){
            let params=new window.URLSearchParams(window.location.search);
            let url=window.location.href;
            if(params.get(key)!=null){
                let old_param=key+"="+encodeURIComponent(params.get(key));
                let new_param=key+"="+value;
                url=url.replace(old_param,new_param);
            }
            else {
                const url_params=url.split('?');
                if(url_params[1]==undefined){
                    url=url+"?"+key+"="+value;
                }
                else {
                    url=url+"&"+key+"="+value;
                }
            }
            return url;
        },
        isMobile:function() {
            if(/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                return true
            } else {
                return false
            }
        },
        changed_url:function (url) {
            this.setPageUrl(url);
        },
        getCurrentPatch(){
            return window.location.pathname
        },
        getParam(value){
            let search=new window.URLSearchParams(window.location.search);
            return search.get(value)
        },
        getPathUrl(){
            return window.location.pathname
        },
        getImageDimensions(file) {
            return new Promise (function (resolved, rejected) {
                var i = new Image()
                i.onload = function(){
                    resolved({w: i.width, h: i.height})
                };
                i.src = file
            })
        },
        diffforhumans (time) {
            var date = new Date((time || "").replace(/-/g, "/").replace(/[TZ]/g, " ")),
                diff = (((new Date()).getTime() - date.getTime()) / 1000),
                day_diff = Math.floor(diff / 86400);

            if (isNaN(day_diff) || day_diff < 0 || day_diff >= 31) return;

            return day_diff == 0 && (
                diff < 60 && " هم‌اکنون" || diff < 120 && " ۱‌دقیقه پیش" || diff < 3600 && Math.floor(diff / 60) + " لحظاتی پیش" || diff < 7200 && " ۱‌ساعت پیش" || diff < 86400 && Math.floor(diff / 3600) + " ساعات پیش") || day_diff == 1 && " دیروز" || day_diff < 7 && day_diff + " روز پیش" || day_diff < 31 && Math.ceil(day_diff / 7) + " هفته پیش ";
        },
         dateToStr(input_date) {
             input_date= input_date+" UTC";
             // convert times in milliseconds
             var input_time_in_ms = new Date(input_date).getTime();
             var current_time_in_ms = new Date().getTime();
             var elapsed_time = current_time_in_ms - input_time_in_ms;

             function numberEnding (number) {
                 return (number > 1) ? 's' : '';
             }

             var temp = Math.floor(elapsed_time / 1000);
             var years = Math.floor(temp / 31536000);
             if (years) {
                 return years + ' سال' + numberEnding(years);
             }
             //TODO: Months! Maybe weeks?
             var days = Math.floor((temp %= 31536000) / 86400);
             if (days) {
                 return days + ' روز' + numberEnding(days);
             }
             var hours = Math.floor((temp %= 86400) / 3600);
             if (hours) {
                 return hours + ' ساعت' + numberEnding(hours);
             }
             var minutes = Math.floor((temp %= 3600) / 60);
             if (minutes) {
                 return minutes + ' دقیقه' + numberEnding(minutes);
             }
             var seconds = temp % 60;
             if (seconds) {
                 return seconds + ' ثانیه' + numberEnding(seconds);
             }
             return 'هم اکنون'; //'just now' //or other string you like;
         },
        getUrlLocation(catUrl){
            let url= this.getCurrentPatch().split('/')
            let currentUrl = url.length>3 ? url[url.length-1] : this.getCurrentPatch()
            let v=this.getCurrentPatch().replace('/'+currentUrl,'')
            return v+'/'+catUrl
        },
        textShorter: function (text,length){
            var string,replace;
            string = '';
            replace = text.replace(/<[^>]*>/g, "");
            if (replace.length > length){
                string += replace.substr(0, length);
                string += ' ...';
            }
            else{ string += replace}

            return string;
        },
        getStatus:function (status) {
            switch (status) {
                case 0:
                    return 'غیر فعال';
                    break;
                case 1:
                    return ' فعال';
                    break;
                case 2:
                    return 'معلق';
                    break;
            }
        },
        check_mobile_number() {
            if(isNaN(this.Mobile))
            {
                return true;
            }
            else {
                if(this.Mobile.toString().trim().length==11)
                {
                    if(this.Mobile.toString().charAt(0)=='0' && this.Mobile.toString().charAt(1)=='9' )
                    {
                        return  false;
                    }
                    else
                    {
                        return true;
                    }
                }
                else if(this.Mobile.toString().trim().length==10)
                {
                    if(this.Mobile.toString().charAt(0)=='9')
                    {
                        return  false;
                    }
                    else
                    {
                        return true;
                    }
                }
                else{
                    return  true;
                }
            }
        },
        number_format:function (num){
            if (num===undefined) return 0;
            num=num.toString();
            let format='';
            let counter=0;
            for (let i=num.length-1;i>=0;i--)
            {
                format+=num[i];
                counter++;
                if(counter==3 && i!==0){
                    format+=",";
                    counter=0;
                }
            }
            if (format.toString()[0]==',') format=format.replace(',','')
            return format.split('').reverse().join('');
        },
        gregorian_to_jalali:function (gy,gm,gd) {
            var g_d_m,jy,jm,jd,gy2,days;
            g_d_m=[0,31,59,90,120,151,181,212,243,273,304,334];
            if(gy > 1600){
                jy=979;
                gy-=1600;
            }else{
                jy=0;
                gy-=621;
            }
            gy2=(gm > 2)?(gy+1):gy;
            days=(365*gy) +(parseInt((gy2+3)/4)) -(parseInt((gy2+99)/100)) +(parseInt((gy2+399)/400)) -80 +gd +g_d_m[gm-1];
            jy+=33*(parseInt(days/12053));
            days%=12053;
            jy+=4*(parseInt(days/1461));
            days%=1461;
            if(days > 365){
                jy+=parseInt((days-1)/365);
                days=(days-1)%365;
            }
            jm=(days < 186)?1+parseInt(days/31):7+parseInt((days-186)/30);
            jd=1+((days < 186)?(days%31):((days-186)%30));
            return [jy,jm,jd];
        },
        show_mobile_box:function () {
            this.$nextTick(function () {
                $('body').css('overflow-y','hidden');
                const width=$(window).width();
                const right="-"+width+"px";
                $('.mobile_data_box').css({'right':right});
                setTimeout(function () {
                    $('.mobile_data_box').css('right','0px');
                },50);
            });
        },
        setRangSlider:function (price) {
            const app=this;
            var slider = document.querySelector('.price_rang_slider');
            if(this.noUiSlider==null){
                if(parseInt(price)>0)
                {
                    this.noUiSlider=noUiSlider.create(slider, {
                        start: [0, price],
                        connect: true,
                        direction:'rtl',
                        range: {
                            'min': 0,
                            'max': price
                        },
                        format:{
                            from:function (value) {
                                return parseInt(value);
                            },
                            to:function (value) {
                                return parseInt(value);
                            },
                        }
                    });
                }
            }

            if(slider.noUiSlider!=undefined){
                slider.noUiSlider.on('update',function (values,handle) {
                    app.min_price=values[0];
                    app.max_price=values[1];
                    $("#min_price").text(app.replaceNumber(app.number_format(values[0])));
                    $("#max_price").text(app.replaceNumber(app.number_format(values[1])));
                });

                let search=new window.URLSearchParams(window.location.search);
                const min=search.get('price[min]')!=null ? parseInt(search.get('price[min]')) : 0;
                if(search.get('price[max]')!=null){
                    slider.noUiSlider.updateOptions({
                        start:[min,parseInt(search.get('price[max]'))]
                    })
                }

                if(search.get('price[min]')!=null && search.get('price[max]')==null){
                    slider.noUiSlider.updateOptions({
                        start:[parseInt(search.get('price[min]')),slider.noUiSlider.get()[1]]
                    })
                }
            }
        },
        add_filter:function (id,role,array)
        {
            if ($("#"+role+"-"+id+"").hasClass('active'))
            {
                $("#"+role+"-"+id+"").removeClass('active');
                this.remove_url_query_string(role,id);
            }
            else {
                $("#"+role+"-"+id+"").addClass('active');
                if (array==true)
                {
                    this.add_url_query_string(role,id);
                }
                else {
                    this.add_url_param_single(role,id);
                }

            }
        },
        add_url_query_string:function (key,value) {
            let url=window.location.href;
            let check=url.split(key);
            const n=check.length-1;
            const url_params=url.split('?');
            if(url_params[1]==undefined){
                url=url+"?"+key+"["+n+"]="+value;
            }
            else {
                url=url+"&"+key+"["+n+"]="+value;
            }

            this.changed_url(url);
        },
        add_url_param_single:function (key,value,repet) {
            let params=new window.URLSearchParams(window.location.search);
            let url=window.location.href;
            if(params.get(key)!=null){
                let old_param=key+"="+encodeURIComponent(params.get(key));
                let new_param=key+"="+value;
                url=url.replace(old_param,new_param);
            }
            else {
                const url_params=url.split('?');
                if(url_params[1]==undefined){
                    url=url+"?"+key+"="+value;
                }
                else {
                    url=url+"&"+key+"="+value;
                }
            }
            this.changed_url(url);
        },
        check_params:function ()
        {
            let url=window.location.href;
            const params=url.split('?');
            if (params[1]!=undefined)
            {
                if(params[1].indexOf('&')>-1)
                {
                    let vars=params[1].split('&');
                    for (let i in vars)
                    {
                        let k=vars[i].split('=')[0];
                        let v=vars[i].split('=')[1];
                        let d=k.split('[');

                        if (d[1]!=undefined)
                        {
                            $("#"+d[0]+'-'+v+"").addClass('active');
                        }
                        else {
                            $("#"+k+'-'+v+"").addClass('active');
                        }
                        this.add_filter_tag();
                    }
                }
                else {
                    let t=params[1];
                    let k=t.split('=')[0];
                    let v=t.split('=')[1];
                    let d=k.split('[');

                    if (d[1]!=undefined)
                    {
                        $("#"+d[0]+'-'+v+"").addClass('active');
                    }
                    else {
                        $("#"+k+'-'+v+"").addClass('active');
                    }
                    this.add_filter_tag();
                }
            }
        },
        add_filter_tag:function ()
        {

        },

        get_request_url:function (url,page) {
            const url_params=url.split('?');
            if(url_params[1]==undefined){
                url=url+"?page="+page;
            }
            else {
                url=url+"&page="+page;
            }
            return url
        },
        check_has_off:function (product) {
            if(product.get_first_product_price!=null)
            {
                const last_time=product.get_first_product_price.offers_last_time;
                const time=Math.floor(Date.now()/1000);
                if(product.get_first_product_price.offers==1 && (last_time-time)>0)
                {
                    return (last_time-time);
                }
                else {
                    return  false;
                }
            }
            else{
                return  false;
            }
        },
        getDiscountValue:function (price1,price2) {
            let a=(price2/price1)*100;
            a=100-a;
            a=Math.round(a);
            return a;
        },
        get_offer:function(amount,offer)
        {
            let a=amount*((100-offer)/100);
            console.log(amount);
            console.log(offer);
            console.log(a);
            return a;
        },
        set_filter_event:function (el,page_url) {
            let data=$(el).attr('data');
            data=data.split('_');
            if($('.check_box',el).hasClass('active')){
                $('.check_box',el).removeClass('active');
                this.remove_url_query_string(data[0],data[2],page_url);
                this.remove_filter_tag(data[0],data[2],page_url);
            }
            else{
                $('.check_box',el).addClass('active');
                this.add_url_query_string(data[0],data[2],page_url);
                this.add_filter_tag(data,data[0],data[2],page_url);
            }
        },
        setPageUrl:function (url) {
            window.history.pushState('data','title',url);
        },
        remove_url_query_string:function (key,value,page_url) {
            let url=page_url==undefined ? window.location.href : page_url;
            let check=url.split(key);
            const params=url.split('?');
            let h=0;
            if(params[1]!=undefined){
                if(params[1].indexOf('&')>-1){
                    let vars=params[1].split('&');
                    for (let i in vars){
                        let k=vars[i].split('=')[0];
                        let v=vars[i].split('=')[1];
                        let n=k.indexOf(key);
                        if(n>-1 && v!=value){
                            k=k.replace(key,'');
                            k=k.replace('[','');
                            k=k.replace(']','');
                            const new_string=key+"["+h+"]="+v;
                            const old_string=key+"["+k+"]="+v;
                            url=url.replace(old_string,new_string);
                            h++;
                        }
                        else if(n>-1){
                            url=url.replace('&'+k+"="+v,'');
                            url=url.replace('?'+k+"="+v,'');
                        }
                    }
                }
                else {
                    url=url.replace('?'+key+"[0]"+"="+value,'');
                }
            }

            const url_params=url.split('?');
            if(url_params[1]==undefined){
                url=url.replace('&','?');
            }
            this.changed_url(url);
        },
        check_search_params:function (page_url) {
            let url=page_url==undefined ? window.location.href : page_url;
            const params=url.split('?');
            if(params[1]!=undefined){
                if(params[1].indexOf('&')>-1){
                    let vars=params[1].split('&');
                    for (let i in vars){
                        let k=vars[i].split('=')[0];
                        let v=vars[i].split('=')[1];
                        k=k.split('[');
                        this.add_active_filter(k,v);
                    }
                }
                else {
                    let k=params[1].split('=')[0];
                    let v=params[1].split('=')[1];
                    k=k.split('[');
                    this.add_active_filter(k,v);
                }
            }
        },
        add_active_filter:function (k,v) {
            if(k.length>1){
                let data="";
                let filter_key=k[0];
                if(k.length==3){
                    data=k[0]+"["+k[1]+"_param_"+v;
                    data="'"+data+"'";
                    filter_key=k[0]+"["+k[1];
                }
                else {
                    data=k[0]+"_param_"+v;
                }
                $('li[data='+data+'] .check_box').addClass('active');
                $('li[data='+data+']').parent().parent().slideDown();
                if($('li[data='+data+']').parent().parent().parent().parent().find('.title_box').find('span').hasClass('fa-plus-circle')){
                    $('li[data='+data+']').parent().parent().parent().parent().find('.title_box').find('span').removeClass('fa-plus-circle').addClass('fa-minus-circle')
                }
                if($('li[data='+data+']').length==1){
                    this.add_filter_tag(data,filter_key,v);
                }
            }
            else{
                if(k=="has_product"){
                    this.set_enable_product_status_toggle();
                }
                else if(k=="has_ready_to_shipment"){
                    this.set_enable_send_status_toggle();
                }
            }
        },
        remove_all_filter:function (page_url) {
            let url=page_url==undefined ? window.location.href : page_url;
            url=url.split('?')[0];
            $('.selected_filter_item').remove();
            $("#filter_div").hide();
            $('.filter_box .list-inline li').find('.check_box').removeClass('active');
            if($('#product_status .toggle-slide .toggle-off').hasClass('active'))
            {
                $("#product_status").click();
            }
            if($('#send_status .toggle-slide .toggle-off').hasClass('active'))
            {
                $("#send_status").click();
            }
            if(this.noUiSlider)
            {
                this.noUiSlider.reset();
            }
            if(page_url==undefined){
                this.setPageUrl(url);
                this.getProduct(1);
            }
            else {
                this.search_url=url;
            }
        },
        searchUrl :function(value)
        {
            let params=new window.URLSearchParams(window.location.search);
            console.log('params',params.get(value))
            return params.get(value)
        },
        remove_url_params:function (key,value,page_url) {
            let params=new window.URLSearchParams(window.location.search);
            if(page_url!=undefined)
            {
                let search_url_params=this.search_url.split('?');
                if(search_url_params[1]!=undefined)
                {
                    search_url_params='?'+search_url_params[1];
                    params=new window.URLSearchParams(search_url_params);
                }
            }
            let url=page_url==undefined ? window.location.href : page_url;
            if(params.get(key)!=null){
                value=encodeURIComponent(value);
                url=url.replace('&'+key+"="+value,'');
                url=url.replace('?'+key+"="+value,'');
                this.remove_filter_tag(key,value);

                const url_params=url.split('?');
                if(url_params[1]==undefined){
                    url=url.replace('&','?');
                }

                if(page_url==undefined)
                {
                    this.changed_url(url);
                }
                else {
                    this.search_url=url;
                }
            }
        },
        set_enable_send_status_toggle:function () {
            if(!$("#selected_filter_box").find('div').hasClass('send_status_filter'))
            {
                $("#filter_div").show();
                const html='<div class="selected_filter_item send_status_filter">' +
                    '<span>فقط کالاهای آماده ارسال</span> <span class="fa fa-close"></span>' +
                    '</div>';
                $("#selected_filter_box").append(html);
            }
        },
        set_enable_product_status_toggle:function () {
            if(!$("#selected_filter_box").find('div').hasClass('product_status_filter'))
            {
                $("#filter_div").show();
                const html='<div class="selected_filter_item product_status_filter">' +
                    '<span>فقط کالاهای موجود</span> <span class="fa fa-close"></span>' +
                    '</div>';
                $("#selected_filter_box").append(html);
            }
        },
        set_product_sort:function () {
            let params=new window.URLSearchParams(window.location.search);
            let url=window.location.href;
            if(params.get("sortby")!=null){
                const sortby=parseInt(params.get("sortby"));
                if(sortby>=21 && sortby<=25){
                    this.sort=sortby;
                }
            }
        },
        getLabel:function(key,key2) {
            key2=key2+1;
            const a="score"+key2;
            if(this.list.data[key]['get_score'][a]!=undefined)
            {
                return this.scoreLabel[this.list.data[key]['get_score'][a]];
            }
            else {
                return 'معمولی';
            }
        },
        getWidth:function (key,key2) {
            key2=key2+1;
            const a="score"+key2;
            if(this.list.data[key]['get_score'][a]!=undefined)
            {
                return (this.list.data[key]['get_score'][a]*25);
            }
            else {
                return 50;
            }
        },
        getDate:function (time) {
            time=time*1000;
            const date=new Date(time);
            const jalali=this.gregorian_to_jalali(date.getFullYear(),(date.getMonth()+1),date.getDate());
            const r=this.replaceNumber(jalali[2])+" "+this.monthName[(jalali[1]-1)]+" "+this.replaceNumber(jalali[0]);
            return r;
        },
        like:function (element,row_id,table_name,redirect) {
            if(this.send)
            {
                $("#loading_box").show();
                this.send=false;
                const url=this.$siteUrl+"/user/like";
                const formData=new FormData();
                formData.append('row_id',row_id);
                formData.append('table_name',table_name);
                this.axios.post(url,formData).then(response=>{
                    this.send=true;
                    $("#loading_box").hide();
                    if(response.data=="add")
                    {
                        element.like=element.like+1;
                    }
                    else if(response.data=="remove")
                    {
                         element.like=element.like-1;
                    }
                }).catch(error =>{
                    this.send=true;
                    $("#loading_box").hide();
                    if(error.response.status==401)
                    {
                        if(redirect!=undefined){
                            this.$refs.loginBox.show_box();
                        }
                        else {
                            $("#login_box").modal('show');
                        }
                    }
                });
            }
        },
        dislike:function (element,row_id,table_name,redirect) {
            if(this.send)
            {
                $("#loading_box").show();
                this.send=false;
                const url=this.$siteUrl+"/user/dislike";
                const formData=new FormData();
                formData.append('row_id',row_id);
                formData.append('table_name',table_name);
                this.axios.post(url,formData).then(response=>{
                    this.send=true;
                    $("#loading_box").hide();
                    if(response.data=="add")
                    {
                        element.dislike=element.dislike+1;
                    }
                    else if(response.data=="remove")
                    {
                        element.dislike=element.dislike-1;
                    }
                }).catch(error =>{
                    this.send=true;
                    $("#loading_box").hide();
                    if(error.response.status==401)
                    {
                        if(redirect!=undefined){
                            this.$refs.loginBox.show_box();
                        }
                        else {
                            $("#login_box").modal('show');
                        }
                    }
                });
            }
        },
        hide_transition_box:function () {
            this.show_box=false;
            $('body').css('overflow-y','auto');
        },
        showModalBox:function(){
            this.$refs.data.setTitle('افزودن آدرس جدید');
            $("#myModal").modal('show');
        },
        updateRow:function (address) {

            this.$refs.data.setUpdateData(address,'ویرایش آدرس');
            if(address['lat']!="0.0")
            {
                updateMap(address['lat'],address['lng']);
            }
        },
        remove_address:function (address) {
            this.remove_address_id=address.id;
            this.show_dialog_box=true;
        },
        delete_address:function (paginate) {
            const string=paginate==undefined ? '' : "?paginate=ok";
            $("#loading_box").show();
            this.show_dialog_box=false;
            const url=this.$siteUrl+"/user/removeAddress/"+this.remove_address_id+string;
            this.axios.delete(url).then(response=>{
                $("#loading_box").hide();
                if(response.data!="error")
                {
                    this.AddressLists=response.data;
                }
            }).catch(error=>{
                $("#loading_box").hide();
            });
        },
        login:function(){
            this.validate_login_mobile();
            this.validate_login_password();
            if(!this.password_error && !this.mobile_error && this.send_data)
            {
                this.send_data=false;
                const formData=new FormData();
                formData.append('mobile',this.mobile);
                formData.append('password',this.password);
                formData.append('remember',this.checked);

                const url=this.$siteUrl+"/vue_login";
                $("#loading_box").show();
                this.serverError=false;
                this.axios.post(url,formData).then(response=>{
                   $("#loading_box").hide();
                   this.send_data=true;
                   if(response.data.status=='ok')
                   {
                        $("#login_box").modal('hide');
                       window.location=window.location.href;
                   }
                   else{
                       this.serverError=response.data.status;
                   }
                }).catch(error=>{
                    this.send_data=true;
                    this.serverError='خطا در ارسال اطلاعات مجددا تلاش نمایید';
                });
            }
        },
        validate_login_mobile:function(){
            if(this.mobile.toString().trim()=="")
            {
                this.mobile_error=true;
                this.mobile_error_text='لطفا شماره موبایل خود را وارد نمایید';
            }
            else if(this.check_mobile_number())
            {
                this.mobile_error=true;
                this.mobile_error_text='شماره موبایل وارد شده معتبر نمی باشد';
            }
            else {
                this.mobile_error=false;
                this.mobile_error_text=false;
           }
        },
        validate_login_password:function(){
            if(this.password.toString().trim()=="")
            {
                 this.password_error=true;
                 this.password_error_text='لطفا کلمه عبور خود را وارد نمایید';
            }
            else {
                  this.password_error=false;
                  this.password_error_text=false;
            }
        },
        add_question:function(answer_id){
            const question_id= answer_id==undefined ? 0 : answer_id;
            if(this.Question.trim()!=""){
                if(this.send)
                {
                    this.send=false;
                    $("#loading_box").show();
                    const url=this.$siteUrl+"/user/addQestion";
                    const formData=new FormData();
                    formData.append('product_id',this.product_id);
                    formData.append('question',this.Question);
                    formData.append('send_email',this.send_email);
                    formData.append('question_id',question_id);
                    this.axios.post(url,formData).then(reponse=>{
                        $("#loading_box").hide();
                        this.send=true;
                        if(reponse.data=='ok'){
                            if(question_id>0){
                                this.save_answer=true;
                            }
                            else{
                                this.save_question=true;
                            }
                            this.Question='';
                        }
                    }).catch(error=>{
                        $("#loading_box").hide();
                        this.send=true;
                    });
                }
            }
         },
        check_changes_cart:function(){
            const app=this;
            this.CartProduct.product.forEach(function(row){
                if(row.initial_product_count!=row.product_count){
                    if(row.product_count==0)
                    {
                        let msg='وضعیت محصول ';
                        msg=msg+row.product_title+' ';
                        msg=msg+'به ناموجود تغییر کرده است';
                        app.changes_cart.push(msg);
                    }
                    else {
                        let msg='تعداد محصول ';
                        msg=msg+row.product_title+' ';
                        msg=msg+'از '+app.replaceNumber(app.number_format(row.initial_product_count));
                        msg=msg+' به '+app.replaceNumber(app.number_format(row.product_count))+' تغییر یافت';
                        app.changes_cart.push(msg);
                    }
                }
                else if(row.initial_amount!=undefined)
                {
                    if(row.initial_amount!=(row.int_price/row.product_count)){
                        let msg='قیمت محصول ';
                        msg=msg+row.product_title+' ';
                        msg=msg+'از '+app.replaceNumber(app.number_format(row.initial_amount))+' تومان ';
                        msg=msg+'به '+app.replaceNumber(app.number_format((row.int_price/row.product_count)))+' تومان تغییر پیدا کرد ';
                        app.changes_cart.push(msg);
                    }
                }
            });
        },
        change_send_address:function()
        {
        }
    }
}
