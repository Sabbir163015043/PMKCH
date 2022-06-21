<aside class="sidebar clearfix">

    <div class="widget adwidget">
        <a href="#"><img src="img/ban300.jpg" alt=""/></a>
    </div>

    <div class="widget searchwidget">
        <form class="searchwidget-form">
        <div class="input-group">
            <input type="text" class="form-control" placeholder="Search...">
            <span class="input-group-btn">
            <button class="btn btn-default" type="button"><i class="fa fa-search"></i></button>
            </span>
        </div>
        </form>
    </div>

    <div class="widget tabwidget">
        <ul class="nav nav-tabs" role="tablist" id="widget-tab">
        <li role="presentation" class="active"><a href="#tab-popular" aria-controls="tab-popular" role="tab" data-toggle="tab">Popular</a></li>
        <li role="presentation"><a href="#tab-recent" aria-controls="tab-recent" role="tab" data-toggle="tab">Recent</a></li>
        <li role="presentation"><a href="#tab-comments" aria-controls="tab-comments" role="tab" data-toggle="tab">Comments</a></li>
        </ul>

        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active" id="tab-popular">

                <article class="widget-post clearfix">
                    <div class="simple-thumb">
                        <a href="#">
                        <img src="img/small-thumb/small_thumb13.jpg" alt="">
                        </a>
                    </div>
                    <header>
                        <h3>
                        <a href="#">The 10 most beautiful cars money can buy</a>
                        </h3>
                        <p class="simple-share">
                        <span><i class="fa fa-eye"></i> 1,129,753 views</span>
                        </p>
                    </header>
                </article>

            </div>
            <!-- Popular posts -->
            <div role="tabpanel" class="tab-pane" id="tab-recent">
                @foreach ($recents as $key=>$recent)
                    <article class="widget-post clearfix">
                        <div class="simple-thumb">
                            <a href="#">
                            <img src="{{ URL::to($recent->feature_image) }}" alt="">
                            </a>
                        </div>
                        <header>
                            <h3>
                                <a href="{{ route('post.details',$recent->slug) }}">{{ $recent->title }}</a>
                            </h3>
                            <p class="simple-share">
                                <span><i class="fa fa-clock-o"></i> 2 minutes ago</span>
                            </p>
                        </header>
                    </article>
                @endforeach
            </div><!-- Recent Posts -->

            <div role="tabpanel" class="tab-pane" id="tab-comments">
                <div class="widget-post clearfix">
                    <div class="author-thumb">
                        <a href="#">
                        <img src="img/author1.jpg" alt="">
                        </a>
                    </div>
                    <div>
                        <h3>
                        <a href="#">How to Buy the Right Headphones</a>
                        </h3>
                        <p class="simple-share">
                        <span><i class="fa fa-clock-o"></i> 12 minutes ago</span>
                        </p>
                    </div>
                </div>
            </div>
        <!-- Comments -->
        </div>
    </div>

    <div class="widget tagwidget">
        <h3 class="block-title"><span>Tags</span></h3>
        <ul class="tags-widget">
        <li><a href="#">Windows 10</a></li>
        <li><a href="#">FIFA 2015</a></li>
        <li><a href="#">iPhone 6</a></li>
        <li><a href="#">Flappy Bird</a></li>
        <li><a href="#">World Cup</a></li>
        <li><a href="#">WeChat desktop</a></li>
        <li><a href="#">Clash of Clans</a></li>
        <li><a href="#">Apple Watch</a></li>
        <li><a href="#">Oscar 2015</a></li>
        <li><a href="#">Taken 3</a></li>
        <li><a href="#">Lego</a></li>
        </ul>
    </div>

    <div class="widget reviewwidget">
        <h3 class="block-title"><span>Reviews</span></h3>

        <article class="widget-post clearfix">
        <div class="simple-thumb">
            <a href="#">
            <img src="img/small-thumb/small_thumb17.jpg" alt="">
            </a>
        </div>
        <header>
            <h3>
            <a href="#">Nikon D5000 review: Design, Controls, Screen</a>
            </h3>
            <p class="simple-share">
            <span class="star-reviews">
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star-o"></i>
            </span>
            </p>
        </header>
        </article>

        <article class="widget-post clearfix">
        <div class="simple-thumb">
            <a href="#">
            <img src="img/small-thumb/small_thumb18.jpg" alt="">
            </a>
        </div>
        <header>
            <h3>
            <a href="#">Apple iOS 8 Review</a>
            </h3>
            <p class="simple-share">
            <span class="star-reviews">
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star-half-o"></i>
            </span>
            </p>
        </header>
        </article>

        <article class="widget-post clearfix">
        <div class="simple-thumb">
            <a href="#">
            <img src="img/small-thumb/small_thumb19.jpg" alt="">
            </a>
        </div>
        <header>
            <h3>
            <a href="#">Canon 70D review</a>
            </h3>
            <p class="simple-share">
            <span class="star-reviews">
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
            </span>
            </p>
        </header>
        </article>

        <article class="widget-post clearfix">
        <div class="simple-thumb">
            <a href="#">
            <img src="img/small-thumb/small_thumb20.jpg" alt="">
            </a>
        </div>
        <header>
            <h3>
            <a href="#">iMac review</a>
            </h3>
            <p class="simple-share">
            <span class="star-reviews">
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star-half-o"></i>
            </span>
            </p>
        </header>
        </article>

    </div><!-- End review widget -->

    <div class="widget categorywidget">
        <h3 class="block-title"><span>Categories</span></h3>
        <ul>
            @foreach ($categories as $key=>$categorie)

                <li>
                    <a href="#">
                        {{ $categorie->cat_name }}
                        <span class="count">
                            @php
                                $posts = DB::table('posts')->where('cat_id', $categorie->id)->limit(5)->get();
                                $p_has = count($posts);
                            @endphp
                            @if ($p_has>0)
                                {{ $p_has }}
                            @else
                                0
                            @endif
                        </span>
                    </a>
                </li>

            @endforeach
        </ul>
    </div>

    <div class="widget adwidget subscribewidget">
        <h3 class="block-title"><span>Subscribe</span></h3>
        <p>The more you tighten your grip, Tarkin, the more star systems will slip through your fingers.</p>
        <form class="form-inline">
        <div class="input-group">
            <input type="text" class="form-control" placeholder="Enter your email">
            <span class="input-group-btn">
            <button class="btn btn-default" type="button">Subscribe</button>
            </span>
        </div>
        </form>
    </div>

</aside>
