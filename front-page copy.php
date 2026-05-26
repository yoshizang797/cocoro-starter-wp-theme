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
              <div class="news__top">
                <div class="news__heading u-sectionHeading">
                  <h2 class="u-sectionTitle">最新のお知らせ</h2>
                  <p class="news__text">心温まる雑貨やイベントの情報をぜひチェックしてください。<br>皆様のお越しを心よりお待ちしております。</p>
                </div>
                <div class="news__contents">
                  <img class="news__img news__pickup" src="<?php echo get_template_directory_uri(); ?>/image/news-pickup.png" alt="キッチン">
                  <div class="news__detail">
                    <p class="news__detailDate">2024.06.25</p>
                    <h3 class="news__detailTitle">お客様感謝デーのお知らせ</h3>
                    <p class="news__detailText">日頃のご愛顧に感謝して、6月30日にお客様感謝デーを開催します。特典やプレゼントもご用意しておりますので、ぜひお越しください。</p>
                  </div>
                </div>
              </div>
              <div class="news__bottom">
                <div class="news__item">
                  <img class="news__img" src="<?php echo get_template_directory_uri(); ?>/image/news1.png" alt="机の上の置かれた洋服">
                  <div class="news__detail">
                    <p class="news__detailDate">2024.06.20</p>
                    <h3 class="news__detailTitle">夏季営業時間のご案内</h3>
                    <p class="news__detailText">夏季期間中の営業時間が変更になります。7月1日から8月31日まで、平日は10:00〜18:00、土日は11:00〜17:00となります。</p>
                  </div>
                </div>
                <div class="news__item">
                  <img class="news__img" src="<?php echo get_template_directory_uri(); ?>/image/news2.png" alt="複数の蝋燭">
                  <div class="news__detail">
                    <p class="news__detailDate">2024.06.15</p>
                    <h3 class="news__detailTitle">ワークショップ開催のお知らせ</h3>
                    <p class="news__detailText">6月20日に手作りキャンドルのワークショップを開催します。初心者の方も大歓迎です。ぜひご参加ください。</p>
                  </div>
                </div>
              </div>
            </section>
            
            <section class="special">
              <div class="special__top">
                <div class="special__heading u-sectionHeading">
                  <h2 class="u-sectionTitle">おすすめ雑貨特集</h2>
                  <p class="news__text">こころに優しい雑貨たちを厳選してご紹介します。<br>
                新しいお気に入りを見つけてください。</p>
                </div>
                <div class="special__contents">
                  <img class="special__img news__pickup" src="<?php echo get_template_directory_uri(); ?>/image/special-pickup.png" alt="レンガ壁の部屋">
                  <div class="special__detail">
                    <p class="special__detailDate">2024.06.10</p>
                    <h3 class="special__detailTitle">新作アクセサリーのご紹介</h3>
                    <p class="special__detailText">手作りの新作アクセサリーが入荷しました。自然のモチーフを取り入れたデザインで、こころに優しいひとときをお届けします。</p>
                  </div>
                </div>
              </div>
              <div class="special__bottom">
                <div class="special__item">
                  <img class="special__img" src="<?php echo get_template_directory_uri(); ?>/image/special1.png" alt="包装された箱">
                  <div class="special__detail">
                    <p class="special__detailDate">2024.06.05</p>
                    <h3 class="special__detailTitle">サマーセールのお知らせ</h3>
                    <p class="special__detailText">6月10日からサマーセールを開催いたします。  店内の全商品が20％オフになります。ぜひこの機会にお立ち寄りください。</p>
                  </div>
                </div>
                <div class="special__item">
                  <img class="special__img" src="<?php echo get_template_directory_uri(); ?>/image/special2.png" alt="雑貨が置かれた机">
                  <div class="special__detail">
                    <p class="special__detailDate">2024.06.01</p>
                    <h3 class="special__detailTitle">新商品の入荷のお知らせ</h3>
                    <p class="special__detailText">新しいアイテムが入荷しました。優しい色合いの陶器や手作りのキャンドルなど、心温まる雑貨をぜひご覧ください。</p>
                  </div>
                </div>
              </div>
              <p class="special__link"><a class="special__linkText" href="#">その他の記事はこちら<img class="special__linkImg" src="<?php echo get_template_directory_uri(); ?>/image/arrow.svg" alt="右矢印"></a></p>
            </section>
          </div>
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