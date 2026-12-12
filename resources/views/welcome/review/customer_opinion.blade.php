@extends('layouts.welcomelayouts.app')
@section('title')
<title>Review - {{App\General::site()->name}} | {{App\General::site()->subtitle}}</title>
<meta name="description" content="{!!App\General::site()->meta_dsc!!}">
<meta name="keywords" content="{{App\General::site()->meta_key}}">
<meta property="og:title" content="Review - {{App\General::site()->name}} | {{App\General::site()->subtitle}}">
<meta property="og:description" content="{!!App\General::site()->meta_dsc!!}">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('customer_opinion')}}">
@endsection
@push('css')
<style>
    /* Three column layout */
.side {
  float: left;
  width: 15%;
  margin-top:10px;
}

.middle {
  margin-top:10px;
  float: left;
  width: 70%;
}

.review {
    text-align: justify;
}

/* Place text to the right */
.right {
  text-align: right;
}

/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}

/* The bar container */
.bar-container {
  width: 100%;
  background-color: #f1f1f1;
  text-align: center;
  color: white;
}

/* Individual bars */
.bar-5 {width: 100%; height: 18px; background-color: #ffc107;}
.bar-4 {width: 10%; height: 18px; background-color: #ffc107;}
.bar-3 {width: 0%; height: 18px; background-color: #ffc107;}
.bar-2 {width: 0%; height: 18px; background-color: #ffc107;}
.bar-1 {width: 0%; height: 18px; background-color: #ffc107;}
</style>
@endpush
@section('contents')
@include('layouts.welcomelayouts.page_banner', ['title' => 'Customer Review'])

<div class="review-divs">
    <div class="container">
            <h1>Customer Review</h1>
            <div class="row">
                <div class="col-md-4" style="padding:0;">
                    <div class="review-sidebar">
                        <div class="review-rating">
                            <h3>User Rating
                            <span class="fa fa-star checked"></span>
                            <span class="fa fa-star checked"></span>
                            <span class="fa fa-star checked"></span>
                            <span class="fa fa-star checked"></span>
                            <span class="fa fa-star"></span>
                            </h3>
                            <p>5 average based on {{$reviews->count()+$freviews->count()}} reviews.</p>
                            
                            <div class="row review-chart">
                              <div class="side">
                                <div>5 star</div>
                              </div>
                              <div class="middle">
                                <div class="bar-container">
                                  <div class="bar-5"></div>
                                </div>
                              </div>
                              <div class="side right">
                                <div>9</div>
                              </div>
                              <div class="side">
                                <div>4 star</div>
                              </div>
                              <div class="middle">
                                <div class="bar-container">
                                  <div class="bar-4"></div>
                                </div>
                              </div>
                              <div class="side right">
                                <div>1</div>
                              </div>
                              <div class="side">
                                <div>3 star</div>
                              </div>
                              <div class="middle">
                                <div class="bar-container">
                                  <div class="bar-3"></div>
                                </div>
                              </div>
                              <div class="side right">
                                <div>0</div>
                              </div>
                              <div class="side">
                                <div>2 star</div>
                              </div>
                              <div class="middle">
                                <div class="bar-container">
                                  <div class="bar-2"></div>
                                </div>
                              </div>
                              <div class="side right">
                                <div>0</div>
                              </div>
                              <div class="side">
                                <div>1 star</div>
                              </div>
                              <div class="middle">
                                <div class="bar-container">
                                  <div class="bar-1"></div>
                                </div>
                              </div>
                              <div class="side right">
                                <div>0</div>
                              </div>
                            </div>
                        </div>
                        <!--<div class="addvertise">-->
                        <!--    <p>ADD Hare..</p>-->
                        <!--</div>-->
                    </div>
                </div>
                <div class="col-md-8" style="padding:0;">
                    <div class="review-post-div">
                        @foreach($freviews as $freview)
                        <div class="review-post">
                            <h2 style="font-size: 18px;line-height: 25px;font-weight: bold;">{{$freview->title}}</h2>
                            <span style="font-weight: bold;color: gray;">{{$freview->review_date}} </span>
                            <span style="color: #ffc107;margin-left: 10px;font-weight: bold;"> {{$freview->star}} Rating</span>
                            <div class="review">
                                {!!$freview->content!!}
                            </div>
                            <p style="font-weight: bold;">{{$freview->name}}</p>
                        </div>
                        @endforeach
                         @foreach($reviews as $review)
                        <div class="review-post">
                            <h2 style="font-size: 21px;line-height: 28px;font-weight: bold;">{{$review->title}}</h2>
                            <span style="font-weight: bold;color: gray;">{{$review->review_date}} </span>
                            <span style="color: #ffc107;margin-left: 10px;font-weight: bold;"> {{$review->star}} Rating</span>
                            <div class="review">
                                {!!$review->content!!}
                            </div>
                            <p style="font-weight: bold;">{{$review->name}}</p>
                        </div>
                        @endforeach
                        <div style="margin:10px 0;">
                        {{$reviews->links()}}
                        </div>
                    </div>
                    <div class="write-review">
                            <h2>Wite Your Review</h2>
                            @if(session()->has('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                  <strong>Note:</strong> {{ session()->get('success') }}
                                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>
                            @endif
                            <form action="{{route('customer_opinion_review')}}" method="post">
                                @csrf
                                <div class="form-group row">
                                <label for="inputEmail3" class="col-md-5 col-form-label" style="padding:5px">Your Overall Rating</label>
                                <div class="col-sm-7" style="padding:5px">
                                    @if ($errors->has('star'))
                                          <p style="color: red;margin: 0;">{{ $errors->first('star') }}</p>
                                      @endif
                                  <select class="form-control" name="star" required="">
                                      <option value="5">5 Star Rating</option>
                                      <option value="4">4 Star Rating</option>
                                      <option value="3">3 Star Rating</option>
                                      <option value="2">2 Star Rating</option>
                                      <option value="1">1 Star Rating</option>
                                  </select>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="inputEmail3" class="col-md-5 col-form-label" style="padding:5px">Title of your review </label>
                                <div class="col-sm-7" style="padding:5px">
                                    @if ($errors->has('title'))
                                          <p style="color: red;margin: 0;">{{ $errors->first('title') }}</p>
                                      @endif
                                 <input type="text" class="form-control" name="title" value="{{old('title')}}" placeholder="Enter Your Review Title" autocomplete="off" required="">
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="inputEmail3" class="col-md-5 col-form-label" style="padding:5px">Your review </label>
                                <div class="col-sm-7" style="padding:5px">
                                    @if ($errors->has('review'))
                                          <p style="color: red;margin: 0;">{{ $errors->first('review') }}</p>
                                      @endif
                                 <textarea class="form-control" name="review" placeholder="Write Your Review" requried="" autocomplete="off">{!!old('review')!!}</textarea>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="inputEmail3" class="col-md-5 col-form-label" style="padding:5px">Your name </label>
                                <div class="col-sm-7" style="padding:5px">
                                    @if ($errors->has('name'))
                                          <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
                                      @endif
                                 <input type="text" class="form-control" value="{{old('name')}}" name="name" placeholder="Enter Your Name" required="" autocomplete="off">
                                </div>
                              </div>
                              <div class="form-group row">
                                 <label for="inputEmail3" class="col-md-5 col-form-label" style="padding:5px"> </label>
                                <div class="col-sm-7" style="padding:5px">
                                <button type="submit" class="btn reviewbtn">Submit</button>
                                </div>
                              </div>
                              
                            </form>
                        </div>
                </div>
            </div>
    </div>
</div>
 
@endsection
@push('js')
@endpush