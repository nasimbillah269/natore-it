 <div id="myCarousel" class="carousel slide" data-ride="carousel">
    <!-- Indicators -->
    <ol class="carousel-indicators">
        @foreach(App\slider::get() as $i=>$slider)
      <li data-target="#myCarousel" data-slide-to="{{$i}}" class="{{$i==0?'active':''}}"></li>
      @endforeach
    </ol>

    <!-- Wrapper for slides -->
    <div class="carousel-inner">
@foreach(App\slider::get() as $i=>$slider)
      <div class="item {{$i==0?'active':''}} ">
        <img src="{{asset('images/'.$slider->image)}}" alt="{{asset('images/'.$slider->image)}}" />
        <div class="carousel-captions">
          <h1 class="animate__animated animate__slideInRight">{{$slider->title}}</ha>
          <h3 class="animate__animated animate__slideInRight animate__slow">{{$slider->subtitle}}</h3>
          <div class="slider-text animate__animated animate__zoomIn animate__slow">
              {!!$slider->texts!!}
          </div>
          @if(!$slider->link==null)
            <a href="{{$slider->link}}" class="animate__animated animate__slideInRight animate__slow">{{$slider->button_text}}</a>
            @endif
        </div>
      </div>
@endforeach
    </div>

    <!-- Left and right controls -->
    <a class="left carousel-control" href="#myCarousel" data-slide="prev">
      <span class="glyphicon glyphicon-chevron-left"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="right carousel-control" href="#myCarousel" data-slide="next">
      <span class="glyphicon glyphicon-chevron-right"></span>
      <span class="sr-only">Next</span>
    </a>
  </div>

