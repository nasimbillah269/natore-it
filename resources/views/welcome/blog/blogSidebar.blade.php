<div class="blog-sidebar">
    <div class="blog-catagories">
        <p>Search Blog</p>
        <form action="{{route('blogSearch')}}">
            <div class="input-group">
                <input type="text" name="search" style="border-radius: 0;" class="form-control" placeholder="Search your blog">
                <button type="submit" class="btn btn-success" style="border-radius: 0;background: #2691d3;border-color: #2691d3;"><i class="fa fa-search"></i></button>
            </div>
        </form>
    </div>
    <div class="blog-catagories">
        <p>Post Categories</p>
        <ul>
            @foreach($categories as $category)
            <li><a href="{{route('category_blog',$category->slug)}}"><i class="fa fa-caret-right"></i> {{$category->name}} ({{App\post_catagory::where('catagory_id',$category->id)->count()}})</a></li>
            @endforeach
        </ul>
    </div>
    <div class="latest-post">
        <p>Latest Post</p>
        <ul>
            @foreach($lposts as $lpost)
            <li><a href="{{route('blog_view',$lpost->slug)}}"><i class="fa fa-caret-right"></i>  {{$lpost->name}}</a></li>
            @endforeach
        </ul>
    </div>
    <!--<div class="addvertise">-->
    <!--        <p>ADD Hare..</p>-->
    <!--    </div>-->
</div>