



<div id="example3" class="slider-pro">
    <div class="sp-slides">
        @foreach($gallery as $k=>$image)
            <div class="sp-slide">
                <img class="sp-image " style=" border-radius: 10px !important;" src="{{$image['large']}}" alt="{{$alt??''}}"/>
            </div>
        @endforeach
    </div>

    <div class="sp-thumbnails">
        @foreach($gallery as $k=>$image)
            <img class="sp-thumbnail" src="{{$image['thumb']}}" alt="{{$alt.' number='.$k}}"/>
        @endforeach
    </div>
</div>

