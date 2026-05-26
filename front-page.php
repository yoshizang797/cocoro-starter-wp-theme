<?php get_header(); ?>
   <main>
      <section class="firstView">
        <picture>
          <source srcset="<?php echo get_template_directory_uri(); ?>/image/firstView-pc.png" media="(min-width: 769px)">
          <img class="firstView__img" src="<?php echo get_template_directory_uri(); ?>/image/firstView-sp.png" alt="雑貨屋の外観">
        </picture>
        <h1 class="firstView__title"><span class="firstView__title--bold">こころに優しいひとときを</span>
          COCORO_BLOG
        </h1>
      </section>

      <div class="container u-wrapper">
        <main class="main">
        <div class="sidebarLeft">
         <section class="news">
          <?php
           $news_page = get_page_by_path('news');

           if ( $news_page ) :
          ?>

          <h2 class="u-sectionTitle">
            <?php echo esc_html($news_page->post_title); ?>
          </h2>

           <?php echo apply_filters('the_content', $news_page->post_content); ?>

          <?php else : ?>

          <p>newsページが見つかりません</p>

          <?php endif; ?>
          </section>
            
            <section class="special">
              <?php
              $sidebar_page = get_page_by_path('sidebarleft');

              if ( $sidebar_page ) :
              ?>

              <h2 class="u-sectionTitle">
                <?php echo esc_html($sidebar_page->post_title); ?>
              </h2>

              <?php echo apply_filters('the_content', $sidebar_page->post_content); ?>

              <?php else : ?>

              <p>newsページが見つかりません</p>

              <?php endif; ?>
            </section>
          </div>
          <a href="<?php echo home_url('/news/'); ?>" class="news__linkText">
  そのほかの記事はこちら
  <img src="<?php echo esc_url(get_template_directory_uri()); ?>/image/arrow.svg" alt="">
</a>
        </main>

        <aside class="sidebar">
          <section class="category">
            <div class="category__contents">
              <div class="category__top">
                <div class="u-sectionHeading">
                  <h2 class="u-sectionTitle">商品カテゴリ</h2>
                  <p class="category__text">心を込めた商品を各カテゴリでご紹介</p>
                </div>
                <p class="category__link"><a class="category__linkText" href="#">こころ雑貨の商品を全て見る<img class="category__linkImg" src="<?php echo get_template_directory_uri(); ?>/image/arrow.svg" alt="右矢印"></a></p>
              </div>
              <ul class="category__list">  
                <li class="category__btn">
                  <a class="category__btnLink" href="#">
                    <img class="category__btnImg" src="<?php echo get_template_directory_uri(); ?>/image/category1.png" alt="キッチン用品">
                    <p class="category__btnText">食器・キッチン用品</p>
                  </a>
                </li>
                <li class="category__btn">
                  <a class="category__btnLink" href="#">
                    <img class="category__btnImg" src="<?php echo get_template_directory_uri(); ?>/image/category2.png" alt="アクセサリー">
                    <p class="category__btnText">アクセサリー</p>
                  </a>
                </li>
                <li class="category__btn">
                  <a class="category__btnLink" href="#">
                    <img class="category__btnImg" src="<?php echo get_template_directory_uri(); ?>/image/category3.png" alt="家具">
                    <p class="category__btnText">インテリア雑貨</p>
                  </a>
                </li>
                <li class="category__btn">
                  <a class="category__btnLink" href="#">
                    <img class="category__btnImg" src="<?php echo get_template_directory_uri(); ?>/image/category4.png" alt="文房具">
                    <p class="category__btnText">ステーショナリー</p>
                  </a>
                </li>
                <li class="category__btn">
                  <a class="category__btnLink" href="#">
                    <img class="category__btnImg" src="<?php echo get_template_directory_uri(); ?>/image/category5.png" alt="サボテンとジョーロ">
                    <p class="category__btnText">ガーデニング用品</p>
                  </a>
                </li>
                <li class="category__btn">
                  <a class="category__btnLink" href="#">
                    <img class="category__btnImg" src="<?php echo get_template_directory_uri(); ?>/image/category6.png" alt="雑貨">
                    <p class="category__btnText">その他雑貨</p>
                  </a>
                </li>
              </ul>
            </div>
            <div class="category__search">
              <input type="search" class="category__searchInput" id="search" name="q" />
              <button class="category__searchBtn">検索</button>
            </div>
            <img class="category__img" src="<?php echo get_template_directory_uri(); ?>/image/category-search.png" alt="セール">
           </section>

          <section class="popularity">
            <div class="u-sectionHeading">
              <h2 class="u-sectionTitle">人気記事</h2>
              <p class="popularity__link"><a class="popularity__linkText" href="#">全ての記事をみる<img class="popularity__linkImg" src="<?php echo get_template_directory_uri(); ?>/image/arrow.svg" alt="右矢印"></a></p>
            </div>
            <dl class="popularity__list">
              <div class="popularity__item">
                <dt class="popularity__itemDate"><a href="#">2024.06.12</a></dt>
                <dd class="popularity__itemText"><a href="#">新作コレクション紹介</a></dd>
              </div>
              <div class="popularity__item">
                <dt class="popularity__itemDate"><a href="#">2024.06.07</a></dt>
                <dd class="popularity__itemText"><a href="#">人気アクセサリーベスト10</a></dd>
              </div>
              <div class="popularity__item">
                <dt class="popularity__itemDate"><a href="#">2024.06.02</a></dt>
                <dd class="popularity__itemText"><a href="#">キッチン雑貨コレクション</a></dd>
              </div>
              <div class="popularity__item">
                <dt class="popularity__itemDate"><a href="#">2024.05.30</a></dt>
                <dd class="popularity__itemText"><a href="#">ガーデニング用品特集</a></dd>
              </div>
              <div class="popularity__item">
                <dt class="popularity__itemDate"><a href="#">2024.05.25</a></dt>
                <dd class="popularity__itemText"><a href="#">ワークショップ体験</a></dd>
              </div>
              <div class="popularity__item">
                <dt class="popularity__itemDate"><a href="#">2024.05.20</a></dt>
                <dd class="popularity__itemText"><a href="#">インテリアアイデア10選</a></dd>
              </div>
            </dl>
          </section>
           <section class="post">
            <div class="u-sectionHeading">
              <h2 class="u-sectionTitle post__title"><img class="post__linkImg" src="<?php echo get_template_directory_uri(); ?>/image/facebook.png" alt="facebook">投稿記事</h2>
              <p class="post__link"><a class="post__linkText" href="#">全てのポストをみる<img class="post__linkImg" src="<?php echo get_template_directory_uri(); ?>/image/arrow.svg" alt="右矢印"></a></p>
            </div>
            <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Ffacebook&tabs=timeline&width=340&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=false&appId" width="340" height="500" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
           </section>
        </aside>
      </div>
    </main>
<?php get_footer(); ?>